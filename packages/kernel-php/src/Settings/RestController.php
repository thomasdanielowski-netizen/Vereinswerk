<?php
/**
 * REST-Schnittstelle der Einstellungs-Registry (`wir-mittendrin/v1`).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Settings;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Routen:
 * - GET    /settings-index                    Such- und Hilfeindex (nur sichtbare Bereiche)
 * - GET    /settings/{section}                Werte, Entwurf, Schema, ETag
 * - PATCH  /settings/{section}                Entwurf ändern (If-Match erforderlich)
 * - POST   /settings/{section}/publish        Entwurf veröffentlichen (If-Match)
 * - POST   /settings/{section}/discard        Entwurf verwerfen (If-Match)
 * - POST   /settings/{section}/reset          Einstellungen im Entwurf auf Standard (If-Match)
 */
final class RestController {

	public const NAMESPACE = 'wir-mittendrin/v1';

	/**
	 * Konstruktor.
	 *
	 * @param Registry $registry Registry.
	 * @param Store    $store    Speicher.
	 */
	public function __construct( private readonly Registry $registry, private readonly Store $store ) {}

	/**
	 * Hooks registrieren.
	 */
	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Routen registrieren.
	 */
	public function register_routes(): void {
		register_rest_route(
			self::NAMESPACE,
			'/settings-index',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => fn() => $this->no_store( new WP_REST_Response( $this->registry->search_index() ) ),
				'permission_callback' => static fn() => current_user_can( 'edit_posts' ),
			)
		);
		$section_arg = array(
			'section' => array(
				'type'    => 'string',
				'pattern' => '^[a-z0-9-]{2,40}$',
			),
		);
		register_rest_route(
			self::NAMESPACE,
			'/settings/(?P<section>[a-z0-9-]{2,40})',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_section' ),
					'permission_callback' => array( $this, 'can_manage' ),
					'args'                => $section_arg,
				),
				array(
					'methods'             => 'PATCH',
					'callback'            => array( $this, 'update_draft' ),
					'permission_callback' => array( $this, 'can_manage' ),
					'args'                => $section_arg + array(
						'values' => array(
							'type'     => 'object',
							'required' => true,
						),
					),
				),
			)
		);
		register_rest_route(
			self::NAMESPACE,
			'/settings/(?P<section>[a-z0-9-]{2,40})/backups',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'list_backups' ),
				'permission_callback' => array( $this, 'can_manage' ),
				'args'                => $section_arg,
			)
		);
		register_rest_route(
			self::NAMESPACE,
			'/settings/(?P<section>[a-z0-9-]{2,40})/restore',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'restore' ),
				'permission_callback' => array( $this, 'can_manage' ),
				'args'                => $section_arg + array(
					'index' => array(
						'type'     => 'integer',
						'minimum'  => 0,
						'required' => true,
					),
				),
			)
		);
		foreach ( array( 'publish', 'discard', 'reset' ) as $action ) {
			register_rest_route(
				self::NAMESPACE,
				'/settings/(?P<section>[a-z0-9-]{2,40})/' . $action,
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, $action ),
					'permission_callback' => array( $this, 'can_manage' ),
					'args'                => $section_arg + ( 'reset' === $action ? array(
						'keys' => array(
							'type'    => 'array',
							'items'   => array( 'type' => 'string' ),
							'default' => array(),
						),
					) : array() ),
				)
			);
		}
	}

	/**
	 * Berechtigung je Bereich – serverseitig durchgesetzt (E7).
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return bool|WP_Error
	 */
	public function can_manage( WP_REST_Request $request ) {
		$section = $this->registry->section( (string) $request['section'] );
		if ( null === $section ) {
			return new WP_Error( 'wir_mittendrin_unknown_section', __( 'This settings area does not exist.', 'wir-mittendrin-kernel' ), array( 'status' => 404 ) );
		}
		return current_user_can( $section['capability'] );
	}

	/**
	 * GET: Bereich lesen.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 */
	public function get_section( WP_REST_Request $request ): WP_REST_Response {
		return $this->section_response( (string) $request['section'] );
	}

	/**
	 * PATCH: Entwurf ändern.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public function update_draft( WP_REST_Request $request ) {
		$section = (string) $request['section'];
		$values  = $this->validate( $section, (array) $request['values'] );
		if ( is_wp_error( $values ) ) {
			return $values;
		}
		return $this->guarded( $request, fn( string $etag ) => $this->store->save_draft( $section, $values, $etag ) );
	}

	/**
	 * POST: veröffentlichen.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public function publish( WP_REST_Request $request ) {
		$section = (string) $request['section'];
		return $this->guarded( $request, fn( string $etag ) => $this->store->publish( $section, $etag ) );
	}

	/**
	 * POST: Entwurf verwerfen.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public function discard( WP_REST_Request $request ) {
		$section = (string) $request['section'];
		return $this->guarded( $request, fn( string $etag ) => $this->store->discard( $section, $etag ) );
	}

	/**
	 * POST: zurücksetzen.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public function reset( WP_REST_Request $request ) {
		$section = (string) $request['section'];
		$keys    = array_map( 'sanitize_key', (array) $request['keys'] );
		return $this->guarded( $request, fn( string $etag ) => $this->store->reset( $section, $keys, $etag ) );
	}

	/**
	 * GET: Sicherungen eines Bereichs (ohne Werte; neueste zuerst).
	 *
	 * @param WP_REST_Request $request Anfrage.
	 */
	public function list_backups( WP_REST_Request $request ): WP_REST_Response {
		$items = array();
		foreach ( $this->store->backups( (string) $request['section'] ) as $index => $backup ) {
			$user    = get_userdata( (int) ( $backup['modified_by'] ?? 0 ) );
			$items[] = array(
				'index'      => (int) $index,
				'revision'   => (int) ( $backup['revision'] ?? 0 ),
				'modified'   => ! empty( $backup['modified'] ) ? mysql_to_rfc3339( (string) $backup['modified'] ) : null,
				'modifiedBy' => $user ? $user->display_name : null,
			);
		}
		$response = new WP_REST_Response( $items );
		$response->header( 'Cache-Control', 'private, no-store' );
		return $response;
	}

	/**
	 * POST: Sicherung in den Entwurf übernehmen.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public function restore( WP_REST_Request $request ) {
		$section = (string) $request['section'];
		$index   = (int) $request['index'];
		if ( ! isset( $this->store->backups( $section )[ $index ] ) ) {
			return new WP_Error( 'wir_mittendrin_unknown_backup', __( 'This backup no longer exists.', 'wir-mittendrin-kernel' ), array( 'status' => 404 ) );
		}
		return $this->guarded( $request, fn( string $etag ) => $this->store->restore( $section, $index, $etag ) );
	}

	/**
	 * Schreibvorgang mit If-Match-Prüfung; Konflikte werden als 409 gemeldet.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @param callable        $write   Schreibvorgang; erhält den erwarteten ETag.
	 * @return WP_REST_Response|WP_Error
	 */
	private function guarded( WP_REST_Request $request, callable $write ) {
		$section = (string) $request['section'];
		$etag    = trim( (string) $request->get_header( 'if_match' ), "\" \t" );
		if ( '' === $etag ) {
			return new WP_Error(
				'wir_mittendrin_precondition_required',
				__( 'The current state of the settings is missing. Please reload the page and try again.', 'wir-mittendrin-kernel' ),
				array( 'status' => 428 )
			);
		}
		try {
			$write( $etag );
		} catch ( ConflictException $conflict ) {
			$user = $conflict->changed_by ? get_userdata( $conflict->changed_by ) : false;
			$name = $user ? $user->display_name : __( 'Someone else', 'wir-mittendrin-kernel' );
			return new WP_Error(
				'wir_mittendrin_conflict',
				sprintf(
					/* translators: %s: name of the person who changed the settings. */
					__( '%s has changed these settings in the meantime. Your changes were not saved so that nothing is overwritten. Review the changes and save again.', 'wir-mittendrin-kernel' ),
					$name
				),
				array(
					'status'      => 409,
					'currentEtag' => $conflict->current_etag,
					'changedBy'   => $name,
					'changedAt'   => mysql_to_rfc3339( $conflict->changed_at ),
					'changes'     => $conflict->changes,
				)
			);
		}//end try
		return $this->section_response( $section );
	}

	/**
	 * Werte gegen das Registry-Schema prüfen und bereinigen.
	 *
	 * @param string              $section Bereich.
	 * @param array<string,mixed> $values  Werte.
	 * @return array<string,mixed>|WP_Error
	 */
	private function validate( string $section, array $values ) {
		$schema = $this->registry->schema( $section );
		$valid  = rest_validate_value_from_schema( $values, $schema, 'values' );
		if ( is_wp_error( $valid ) ) {
			$valid->add_data( array( 'status' => 400 ) );
			return $valid;
		}
		$clean = rest_sanitize_value_from_schema( $values, $schema, 'values' );
		if ( is_wp_error( $clean ) ) {
			return $clean;
		}
		/**
		 * Zusätzliche, bereichsspezifische Bereinigung bzw. Prüfung.
		 *
		 * @param array<string,mixed>|WP_Error $clean   Bereinigte Werte.
		 * @param string                       $section Bereich.
		 */
		return apply_filters( 'wir_mittendrin_settings_sanitize', $clean, $section );
	}

	/**
	 * Antwort für einen Bereich.
	 *
	 * @param string $section Bereich.
	 */
	private function section_response( string $section ): WP_REST_Response {
		$draft    = $this->store->draft( $section );
		$etag     = $this->store->etag( $section );
		$response = new WP_REST_Response(
			array(
				'section'   => $section,
				'meta'      => $this->registry->section( $section ),
				'settings'  => $this->registry->settings( $section ),
				'published' => $this->store->published( $section ),
				'draft'     => $draft['changes'],
				'effective' => $this->store->effective( $section, true ),
				'hasDraft'  => array() !== $draft['changes'],
				'etag'      => $etag,
			)
		);
		$response->header( 'ETag', '"' . $etag . '"' );
		return $this->no_store( $response );
	}

	/**
	 * Keine Zwischenspeicherung vertraulicher Antworten.
	 *
	 * @param WP_REST_Response $response Antwort.
	 */
	private function no_store( WP_REST_Response $response ): WP_REST_Response {
		$response->header( 'Cache-Control', 'private, no-store' );
		return $response;
	}
}
