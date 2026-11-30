<?php
/**
 * REST: Demo-Webseiten importieren und entfernen (`wir-mittendrin/v1/demo`).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Demo;

use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Nur mit `manage_options` (Webseite verwalten).
 */
final class DemoRest {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
		add_filter( 'display_post_states', array( self::class, 'post_state' ), 10, 2 );
	}

	/**
	 * Kennzeichnung „Beispiel“ in den Listen der Verwaltung (A37.19).
	 *
	 * @param array<string,string> $states Zustände.
	 * @param \WP_Post             $post   Eintrag.
	 * @return array<string,string>
	 */
	public static function post_state( array $states, \WP_Post $post ): array {
		if ( '' !== (string) get_post_meta( $post->ID, Fingerprint::META, true ) ) {
			$states['wir_mittendrin_demo'] = __( 'Example', 'wir-mittendrin-core' );
		}
		return $states;
	}

	/**
	 * Routen.
	 */
	public static function routes(): void {
		$perm = static fn(): bool => current_user_can( 'manage_options' );
		$set  = '(?P<set>[a-z0-9-]{2,40})';
		register_rest_route(
			'wir-mittendrin/v1',
			'/demo',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn(): WP_REST_Response => self::respond(
					array(
						'sets'   => DemoSets::overview(),
						'design' => class_exists( '\WirMittendrin\Theme\Design\DesignManager' ) ? \WirMittendrin\Theme\Design\DesignManager::active() : '',
					)
				),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/demo/' . $set,
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static function ( WP_REST_Request $request ) {
					$result = Importer::run( (string) $request['set'], (bool) $request['design'] );
					return is_wp_error( $result ) ? $result : self::respond( $result, 201 );
				},
				'permission_callback' => $perm,
				'args'                => array(
					'design' => array(
						'type'    => 'boolean',
						'default' => true,
					),
				),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/demo/' . $set . '/removal',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn( WP_REST_Request $request ): WP_REST_Response => self::respond( Remover::preview( (string) $request['set'] ) ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/demo/' . $set . '/remove',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static fn( WP_REST_Request $request ): WP_REST_Response => self::respond( Remover::remove( (string) $request['set'] ) ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/demo/' . $set . '/remove-media',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static fn( WP_REST_Request $request ): WP_REST_Response => self::respond( Remover::remove_media( (string) $request['set'] ) ),
				'permission_callback' => $perm,
				'args'                => array(
					'confirm' => array(
						'type'     => 'boolean',
						'required' => true,
						'enum'     => array( true ),
					),
				),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/demo/entries/adopt',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static fn( WP_REST_Request $request ): WP_REST_Response => self::respond( array( 'adopted' => Remover::adopt( (array) $request['ids'] ) ) ),
				'permission_callback' => $perm,
				'args'                => array(
					'ids' => array(
						'type'     => 'array',
						'items'    => array(
							'type'    => 'integer',
							'minimum' => 1,
						),
						'required' => true,
						'maxItems' => 500,
					),
				),
			)
		);
	}

	/**
	 * Antwort ohne Zwischenspeicher.
	 *
	 * @param array<string,mixed> $data   Daten.
	 * @param int                 $status Status.
	 */
	private static function respond( array $data, int $status = 200 ): WP_REST_Response {
		$response = new WP_REST_Response( $data, $status );
		$response->header( 'Cache-Control', 'private, no-store' );
		return $response;
	}
}
