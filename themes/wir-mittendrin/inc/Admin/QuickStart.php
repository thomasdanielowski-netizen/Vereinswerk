<?php
/**
 * Schnellstart: geführte Abläufe, die in einem Entwurf mit passender Vorlage enden (A07.20–30, ADR-028).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WirMittendrin\Theme\Editor\PatternLibrary;
use WP_Error;
use WP_Post;
use WP_REST_Request;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Vier Abläufe in Phase 4b: Startseite, Unterseite, Beitrag, Navigation. Weitere (Galerie,
 * Projekt, Veranstaltung …) folgen mit Phase 5 und 6. Alles entsteht als Entwurf; nur das
 * Menü wird sofort gespeichert – Links auf Entwürfe zeigt WordPress erst nach dem Veröffentlichen.
 */
final class QuickStart {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
	}

	/**
	 * Editor-Adresse nach einem Schnellstart (Seitenaufbau offen, Hinweise einmalig).
	 *
	 * @param int $id Beitrag.
	 */
	public static function edit_url( int $id ): string {
		return add_query_arg(
			array(
				'post'     => $id,
				'action'   => 'edit',
				'vw_panel' => 'page' === get_post_type( $id ) ? 'seitenaufbau' : '',
				'vw_tour'  => 1,
			),
			admin_url( 'post.php' )
		);
	}

	/**
	 * Erlaubte Vorlagen für eine Unterseite (Abschnitte und Startseiten-Aufbauten).
	 *
	 * @param string $name Vorlagenname.
	 */
	private static function known_pattern( string $name ): bool {
		foreach ( PatternLibrary::items() as $item ) {
			if ( $item['name'] === $name && $item['available'] ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Neue Startseite als Entwurf.
	 *
	 * @param array<string,mixed> $input layout.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function front_page( array $input ) {
		$layout = (string) ( $input['layout'] ?? '' );
		if ( ! self::known_pattern( $layout ) ) {
			return new WP_Error( 'wir_mittendrin_unknown_layout', __( 'Please choose a layout.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$id = Assistant::in_site_locale( static fn() => Assistant::create_page( __( 'Home', 'wir-mittendrin' ), PatternLibrary::content( $layout ), 'startseite' ) );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		update_post_meta( $id, Assistant::FRONT_META, 1 );
		return self::result( $id );
	}

	/**
	 * Unterseite mit Vorlage, optional im Menü.
	 *
	 * @param array<string,mixed> $input title, layout, addToMenu.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function page( array $input ) {
		$title  = sanitize_text_field( (string) ( $input['title'] ?? '' ) );
		$layout = (string) ( $input['layout'] ?? '' );
		if ( '' === $title ) {
			return new WP_Error( 'wir_mittendrin_missing_title', __( 'Please enter a title.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$content = '' !== $layout && self::known_pattern( $layout ) ? Assistant::in_site_locale( static fn() => PatternLibrary::content( $layout ) ) : '';
		$id      = Assistant::create_page( $title, $content );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$menu = false;
		if ( ! empty( $input['addToMenu'] ) && current_user_can( 'edit_theme_options' ) ) {
			$menu = self::add_to_menu( array( $id ) );
		}
		return array_merge( self::result( $id ), array( 'addedToMenu' => $menu ) );
	}

	/**
	 * Beitrag mit Titel, Beitragsbild und Kategorie.
	 *
	 * @param array<string,mixed> $input title, image, category.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function post( array $input ) {
		$title = sanitize_text_field( (string) ( $input['title'] ?? '' ) );
		if ( '' === $title ) {
			return new WP_Error( 'wir_mittendrin_missing_title', __( 'Please enter a title.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$category = absint( $input['category'] ?? 0 );
		$id       = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'draft',
				'post_title'    => $title,
				'post_content'  => wp_slash( "<!-- wp:paragraph -->\n<p></p>\n<!-- /wp:paragraph -->" ),
				'post_category' => $category && term_exists( $category, 'category' ) ? array( $category ) : array(),
				'meta_input'    => array( Assistant::PAGE_META => 1 ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$image = absint( $input['image'] ?? 0 );
		if ( $image && wp_attachment_is_image( $image ) ) {
			set_post_thumbnail( $id, $image );
		}
		return self::result( $id );
	}

	/**
	 * Seiten ans Menü anhängen (in der gewählten Reihenfolge).
	 *
	 * @param array<string,mixed> $input ids.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function navigation( array $input ) {
		$ids = array_values( array_filter( array_map( 'absint', (array) ( $input['ids'] ?? array() ) ) ) );
		$ids = array_values( array_filter( $ids, static fn( int $id ): bool => 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) );
		if ( array() === $ids ) {
			return new WP_Error( 'wir_mittendrin_no_pages', __( 'Please choose at least one page.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		self::add_to_menu( $ids );
		$menu = Assistant::menu_info();
		return array(
			'menu' => $menu,
		);
	}

	/**
	 * Seiten an das verwendete Menü anhängen; ohne Menü wird eines angelegt.
	 *
	 * @param int[] $ids Seiten.
	 */
	public static function add_to_menu( array $ids ): bool {
		$menu  = Assistant::menu_info();
		$have  = $menu ? (string) get_post_field( 'post_content', $menu['id'] ) : '';
		$links = '';
		foreach ( $ids as $id ) {
			if ( ! str_contains( $have, '"id":' . $id . ',' ) && ! str_contains( $have, '"id":' . $id . '}' ) ) {
				$links .= Assistant::nav_link( $id );
			}
		}
		if ( '' === $links ) {
			return false;
		}
		if ( $menu ) {
			wp_update_post(
				array(
					'ID'           => $menu['id'],
					'post_content' => wp_slash( rtrim( $have ) . "\n" . $links ),
				)
			);
			return true;
		}
		wp_insert_post(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_title'   => Assistant::in_site_locale( static fn() => __( 'Main menu', 'wir-mittendrin' ) ),
				'post_content' => wp_slash( $links ),
				'meta_input'   => array( Assistant::PAGE_META => 1 ),
			)
		);
		return true;
	}

	/**
	 * Seiten für die Menüauswahl (mit Kennzeichen „schon im Menü“).
	 *
	 * @return array<string,mixed>
	 */
	public static function pages(): array {
		$menu  = Assistant::menu_info();
		$have  = $menu ? (string) get_post_field( 'post_content', $menu['id'] ) : '';
		$posts = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft' ),
				'posts_per_page' => 100,
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
			)
		);
		return array(
			'menu'  => $menu,
			'pages' => array_map(
				static fn( WP_Post $p ): array => array(
					'id'     => (int) $p->ID,
					'title'  => get_the_title( $p ),
					'status' => (string) $p->post_status,
					'inMenu' => str_contains( $have, '"id":' . $p->ID . ',' ) || str_contains( $have, '"id":' . $p->ID . '}' ),
				),
				$posts
			),
		);
	}

	/**
	 * Ergebnis.
	 *
	 * @param int $id Beitrag.
	 * @return array{id: int, editUrl: string, title: string}
	 */
	private static function result( int $id ): array {
		return array(
			'id'      => $id,
			'title'   => get_the_title( $id ),
			'editUrl' => self::edit_url( $id ),
		);
	}

	/**
	 * REST-Routen.
	 */
	public static function routes(): void {
		$routes = array(
			'startseite' => array( array( self::class, 'front_page' ), static fn(): bool => Capabilities::can( 'manage' ) && current_user_can( 'publish_pages' ) ),
			'seite'      => array( array( self::class, 'page' ), static fn(): bool => Capabilities::can( 'content' ) && current_user_can( 'edit_pages' ) ),
			'beitrag'    => array( array( self::class, 'post' ), static fn(): bool => Capabilities::can( 'content' ) && current_user_can( 'edit_posts' ) ),
			'navigation' => array( array( self::class, 'navigation' ), static fn(): bool => Capabilities::can( 'design' ) ),
		);
		foreach ( $routes as $name => [ $callback, $permission ] ) {
			register_rest_route(
				'wir-mittendrin/v1',
				'/quickstart/' . $name,
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => static function ( WP_REST_Request $request ) use ( $callback ) {
						$result = call_user_func( $callback, (array) $request->get_json_params() );
						return is_wp_error( $result ) ? $result : AdminRestController::no_store( $result );
					},
					'permission_callback' => $permission,
				)
			);
		}
		register_rest_route(
			'wir-mittendrin/v1',
			'/library',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn() => AdminRestController::no_store( PatternLibrary::editor_data() ),
				'permission_callback' => static fn(): bool => current_user_can( 'edit_posts' ),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/quickstart/pages',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static fn() => AdminRestController::no_store( self::pages() ),
				'permission_callback' => static fn(): bool => Capabilities::can( 'design' ),
			)
		);
	}
}
