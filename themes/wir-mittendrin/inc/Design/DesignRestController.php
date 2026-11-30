<?php
/**
 * REST-Schnittstelle des Design-Managers (`wir-mittendrin/v1/designs`).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Theme\Admin\Capabilities;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Nur für Nutzer mit dem Recht „Webseite gestalten“ (Standard `edit_theme_options`,
 * serverseitig geprüft, `Capabilities::cap( 'design' )`).
 */
final class DesignRestController {

	/**
	 * Hooks.
	 */
	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	/**
	 * Routen.
	 */
	public function routes(): void {
		$perm = static fn() => Capabilities::can( 'design' );
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'index' ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/switch',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => fn( WP_REST_Request $r ) => $this->respond( DesignManager::switch_to( (string) $r['design'] ) ),
				'permission_callback' => $perm,
				'args'                => array(
					'design' => array(
						'type'     => 'string',
						'required' => true,
						'pattern'  => '^[a-z0-9-]+$',
					),
				),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/(?P<design>[a-z0-9-]+)/reset',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => fn( WP_REST_Request $r ) => $this->respond( DesignManager::reset( (string) $r['design'] ) ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/draft',
			array(
				array(
					'methods'             => 'PATCH',
					'callback'            => function ( WP_REST_Request $r ) {
						$changes = array();
						foreach ( (array) $r['changes'] as $path => $value ) {
							if ( preg_match( '/^(settings|styles)(\.[A-Za-z0-9:_-]+)+$/', (string) $path ) ) {
								$changes[ (string) $path ] = $value;
							}
						}
						DesignManager::save_draft( $changes );
						return $this->index();
					},
					'permission_callback' => $perm,
					'args'                => array(
						'changes' => array(
							'type'     => 'object',
							'required' => true,
						),
					),
				),
				array(
					'methods'             => WP_REST_Server::DELETABLE,
					'callback'            => function () {
						DesignManager::discard_draft();
						return $this->index();
					},
					'permission_callback' => $perm,
				),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/draft/publish',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => function ( WP_REST_Request $r ) {
					$result = DesignManager::publish_draft( (bool) $r['force'] );
					if ( is_wp_error( $result ) ) {
						return $result;
					}
					$response = $this->index();
					$data     = $response->get_data();
					$data['merged'] = $result['merged'];
					$response->set_data( $data );
					return $response;
				},
				'permission_callback' => $perm,
				'args'                => array(
					'force' => array(
						'type'    => 'boolean',
						'default' => false,
					),
				),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/(?P<design>[a-z0-9-]+)/summary',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn( WP_REST_Request $r ) => DesignManager::summary( (string) $r['design'] ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/versions',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn() => rest_ensure_response( DesignManager::versions() ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/versions/(?P<id>\\d+)/restore',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => fn( WP_REST_Request $r ) => $this->respond( DesignManager::restore_version( (int) $r['id'] ) ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/backups',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => fn() => rest_ensure_response( $this->backups() ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/designs/backups/(?P<id>[a-f0-9-]{36})/restore',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => fn( WP_REST_Request $r ) => $this->respond( DesignManager::restore_backup( (string) $r['id'] ) ),
				'permission_callback' => $perm,
			)
		);
	}

	/**
	 * Übersicht.
	 */
	public function index(): WP_REST_Response {
		$state   = DesignManager::state();
		$designs = array();
		foreach ( DesignManager::designs() as $slug => $design ) {
			$manifest  = Manifest::get( $slug ) ?? array();
			$designs[] = array(
				'slug'          => $slug,
				'title'         => $manifest['title'] ?? $design['title'],
				'description'   => $manifest['description'] ?? '',
				'suitableFor'   => $manifest['suitableFor'] ?? array(),
				'recommended'   => $manifest['recommended'] ?? false,
				'header'        => $manifest['header'] ?? null,
				'footer'        => $manifest['footer'] ?? null,
				'options'       => $manifest['options'] ?? array(),
				'colorSets'     => $manifest['colorSets'] ?? array(),
				'fontPairs'     => $manifest['fontPairs'] ?? array(),
				'palette'       => $manifest['palette'] ?? array(),
				'paletteNames'  => $manifest['paletteNames'] ?? array(),
				'image'         => $manifest['image'] ?? '',
				'active'        => $slug === $state['active'],
				'hasSnapshot'   => isset( $state['snapshots'][ $slug ] ),
				'snapshotSaved' => isset( $state['snapshots'][ $slug ]['saved_at'] ) ? mysql_to_rfc3339( (string) $state['snapshots'][ $slug ]['saved_at'] ) : null,
				'previewUrl'    => DesignManager::preview_url( $slug ),
			);
		}//end foreach
		$response = new WP_REST_Response(
			array(
				'active'          => $state['active'],
				'designs'         => $designs,
				'draft'           => array(
					'changes'  => (array) ( $state['draft']['changes'] ?? array() ),
					'modified' => isset( $state['draft']['modified'] ) ? mysql_to_rfc3339( (string) $state['draft']['modified'] ) : null,
				),
				'draftPreviewUrl' => DesignManager::preview_url( $state['active'], true ),
				'custom'          => self::custom_values(),
				'variants'        => array(
					'header' => Manifest::header_labels(),
					'footer' => Manifest::footer_labels(),
				),
			)
		);
		$response->header( 'Cache-Control', 'private, no-store' );
		return $response;
	}

	/**
	 * Veröffentlichte Anpassungen von Farben und Schriften (Benutzerebene der Global Styles).
	 *
	 * @return array{palette: array<int,array<string,string>>|null, fontFamilies: array<int,mixed>|null}
	 */
	private static function custom_values(): array {
		$data    = DesignManager::current_user_data();
		$palette = $data['settings']['color']['palette']['theme'] ?? null;
		$fonts   = $data['settings']['typography']['fontFamilies']['theme'] ?? null;
		return array(
			'palette'      => is_array( $palette ) ? array_values( $palette ) : null,
			'fontFamilies' => is_array( $fonts ) ? array_values( $fonts ) : null,
		);
	}

	/**
	 * Sicherungen ohne die gespeicherten Daten selbst.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	private function backups(): array {
		$items = array();
		foreach ( DesignManager::backups() as $backup ) {
			$user     = get_userdata( (int) ( $backup['user'] ?? 0 ) );
			$manifest = Manifest::get( (string) ( $backup['design'] ?? '' ) );
			$items[]  = array(
				'id'          => (string) $backup['id'],
				'design'      => (string) $backup['design'],
				'designTitle' => $manifest['title'] ?? (string) $backup['design'],
				'reason'      => (string) ( $backup['reason'] ?? '' ),
				'created'     => isset( $backup['created'] ) ? mysql_to_rfc3339( (string) $backup['created'] ) : null,
				'user'        => $user ? $user->display_name : null,
			);
		}
		return $items;
	}

	/**
	 * Ergebnis in Antwort umwandeln.
	 *
	 * @param mixed $result Ergebnis.
	 * @return WP_REST_Response|WP_Error
	 */
	private function respond( $result ) {
		return is_wp_error( $result ) ? $result : $this->index();
	}
}
