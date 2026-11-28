<?php
/**
 * REST-Schnittstelle des Design-Managers (`vereinswerk/v1/designs`).
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme\Design;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Nur für Nutzer mit `edit_theme_options` (serverseitig geprüft).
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
		$perm = static fn() => current_user_can( 'edit_theme_options' );
		register_rest_route(
			'vereinswerk/v1',
			'/designs',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'index' ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'vereinswerk/v1',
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
			'vereinswerk/v1',
			'/designs/(?P<design>[a-z0-9-]+)/reset',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => fn( WP_REST_Request $r ) => $this->respond( DesignManager::reset( (string) $r['design'] ) ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'vereinswerk/v1',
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
			'vereinswerk/v1',
			'/designs/draft/publish',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => fn() => $this->respond( DesignManager::publish_draft() ),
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
			$designs[] = array(
				'slug'          => $slug,
				'title'         => $design['title'],
				'active'        => $slug === $state['active'],
				'hasSnapshot'   => isset( $state['snapshots'][ $slug ] ),
				'snapshotSaved' => isset( $state['snapshots'][ $slug ]['saved_at'] ) ? mysql_to_rfc3339( (string) $state['snapshots'][ $slug ]['saved_at'] ) : null,
				'previewUrl'    => DesignManager::preview_url( $slug ),
			);
		}
		$response = new WP_REST_Response(
			array(
				'active'          => $state['active'],
				'designs'         => $designs,
				'draft'           => array(
					'changes'  => (array) ( $state['draft']['changes'] ?? array() ),
					'modified' => isset( $state['draft']['modified'] ) ? mysql_to_rfc3339( (string) $state['draft']['modified'] ) : null,
				),
				'draftPreviewUrl' => DesignManager::preview_url( $state['active'], true ),
			)
		);
		$response->header( 'Cache-Control', 'private, no-store' );
		return $response;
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
