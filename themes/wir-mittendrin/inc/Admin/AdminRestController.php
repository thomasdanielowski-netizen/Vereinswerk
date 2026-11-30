<?php
/**
 * REST-Schnittstelle der Verwaltung: Übersicht und Verwendungsanzeige (Phase 4b).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WirMittendrin\Kernel\V1\Editor\UsageIndex;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\DesignManager;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Routen unter `wir-mittendrin/v1`. Jede Route prüft ihr Recht serverseitig.
 */
final class AdminRestController {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
	}

	/**
	 * Routen.
	 */
	public static function routes(): void {
		register_rest_route(
			'wir-mittendrin/v1',
			'/cockpit',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn() => self::no_store( Cockpit::data() ),
				'permission_callback' => static fn() => Capabilities::can( 'overview' ),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/cockpit/preferences',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static fn( WP_REST_Request $r ) => self::no_store(
					Cockpit::save_preferences(
						array(
							'hiddenChecks'   => (array) $r['hiddenChecks'],
							'hiddenSections' => (array) $r['hiddenSections'],
						)
					)
				),
				'permission_callback' => static fn() => Capabilities::can( 'overview' ),
				'args'                => array(
					'hiddenChecks'   => array(
						'type'    => 'array',
						'items'   => array( 'type' => 'string' ),
						'default' => array(),
					),
					'hiddenSections' => array(
						'type'    => 'array',
						'items'   => array( 'type' => 'string' ),
						'default' => array(),
					),
				),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/drafts',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn() => self::no_store( self::drafts() ),
				'permission_callback' => static fn() => Capabilities::can( 'overview' ),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/usage',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn() => self::no_store( self::usage() ),
				'permission_callback' => static fn() => Capabilities::can( 'design' ),
			)
		);
	}

	/**
	 * Antwort, die nicht zwischengespeichert wird.
	 *
	 * @param mixed $data Daten.
	 */
	public static function no_store( $data ): WP_REST_Response {
		$response = new WP_REST_Response( $data );
		$response->header( 'Cache-Control', 'private, no-store' );
		return $response;
	}

	/**
	 * Unveröffentlichte Entwürfe, die der Benutzer veröffentlichen darf (Statusband der Kopfzeile).
	 *
	 * @return array{total: int, design: int, sections: array<string,int>}
	 */
	public static function drafts(): array {
		$sections = array();
		try {
			$kernel = Kernel::instance();
			foreach ( $kernel->registry->sections() as $id => $section ) {
				if ( ! current_user_can( (string) $section['capability'] ) ) {
					continue;
				}
				$count = count( (array) ( $kernel->store->draft( (string) $id )['changes'] ?? array() ) );
				if ( $count > 0 ) {
					$sections[ (string) $id ] = $count;
				}
			}
		} catch ( \LogicException $e ) {
			$sections = array();
		}
		$design = Capabilities::can( 'design' ) ? count( (array) ( DesignManager::state()['draft']['changes'] ?? array() ) ) : 0;
		return array(
			'total'    => $design + array_sum( $sections ),
			'design'   => $design,
			'sections' => $sections,
		);
	}

	/**
	 * Verwendung der Kartenstile und individuelle Überschreibungen (Vererbungsanzeige, ADR-019).
	 * Nur Lesen: Inhalte werden hier nie verändert.
	 *
	 * @return array<string,mixed>
	 */
	public static function usage(): array {
		$summary = UsageIndex::summary();
		$cards   = array(
			'karte'          => __( 'Card', 'wir-mittendrin' ),
			'karte-rahmen'   => __( 'Card: outlined', 'wir-mittendrin' ),
			'karte-schatten' => __( 'Card: elevated', 'wir-mittendrin' ),
			'karte-flaeche'  => __( 'Card: tinted', 'wir-mittendrin' ),
		);
		$styles  = array();
		foreach ( $cards as $name => $label ) {
			$posts    = array();
			$elements = 0;
			$pages    = 0;
			foreach ( array( 'core/group', 'core/column' ) as $block ) {
				$key       = $block . '/' . $name;
				$elements += (int) ( $summary['styles'][ $key ]['count'] ?? 0 );
				$pages     = max( $pages, (int) ( $summary['styles'][ $key ]['posts'] ?? 0 ) );
				foreach ( UsageIndex::posts_overriding_style( $key ) as $post_id => $props ) {
					if ( ! current_user_can( 'edit_post', $post_id ) ) {
						continue;
					}
					$posts[ $post_id ] = array(
						'id'         => $post_id,
						'title'      => get_the_title( $post_id ),
						'type'       => get_post_type( $post_id ),
						'properties' => array_values( array_unique( array_merge( $posts[ $post_id ]['properties'] ?? array(), array_keys( $props ) ) ) ),
						'editUrl'    => add_query_arg(
							array(
								'vw_panel' => 'gestaltung',
								'vw_style' => $name,
							),
							(string) get_edit_post_link( $post_id, 'raw' )
						),
					);
				}
			}//end foreach
			$styles[] = array(
				'style'      => $name,
				'label'      => $label,
				'elements'   => $elements,
				'pages'      => $pages,
				'overridden' => array_values( $posts ),
			);
		}//end foreach
		return array( 'cards' => $styles );
	}
}
