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
		$known    = '' !== $layout && self::known_pattern( $layout );
		$content  = $known ? Assistant::in_site_locale( static fn() => PatternLibrary::content( $layout ) ) : '';
		$template = $known ? self::page_template( $layout ) : '';
		$id       = Assistant::create_page( $title, $content, '', $template );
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
	 * Seiten-Template, das eine Vorlage mitbringt (z. B. „Seite ohne Titel“ für die Landingpage),
	 * falls das aktive Theme es kennt.
	 *
	 * @param string $layout Vorlagenname.
	 */
	public static function page_template( string $layout ): string {
		$template = (string) ( PatternLibrary::meta()[ $layout ]['template'] ?? '' );
		return '' !== $template && isset( wp_get_theme()->get_page_templates( null, 'page' )[ $template ] ) ? $template : '';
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

	/** Darstellungen der ersten Bildergalerie (A07.24). */
	public const GALLERY_LAYOUTS = array( 'raster', 'kacheln', 'masonry', 'collage', 'waagerecht', 'slideshow' );

	/**
	 * Seite mit Bildergalerie aus der Mediathek (A07.24, Phase 5a): Titel, Bilder, Darstellung.
	 *
	 * @param array<string,mixed> $input title, ids, layout.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function gallery( array $input ) {
		$title = sanitize_text_field( (string) ( $input['title'] ?? '' ) );
		if ( '' === $title ) {
			return new WP_Error( 'wir_mittendrin_missing_title', __( 'Please enter a title.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$ids = array_values( array_filter( array_map( 'absint', (array) ( $input['ids'] ?? array() ) ), 'wp_attachment_is_image' ) );
		if ( array() === $ids ) {
			return new WP_Error( 'wir_mittendrin_missing_images', __( 'Please choose at least one image.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$layout = (string) ( $input['layout'] ?? 'raster' );
		$layout = in_array( $layout, self::GALLERY_LAYOUTS, true ) ? $layout : 'raster';
		if ( 'slideshow' === $layout && ! \WP_Block_Type_Registry::get_instance()->is_registered( 'wir-mittendrin/slider' ) ) {
			$layout = 'raster';
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => $title,
				'post_content' => wp_slash( self::gallery_content( $ids, $layout ) ),
				'meta_input'   => array( Assistant::PAGE_META => 1 ),
			),
			true
		);
		return is_wp_error( $id ) ? $id : self::result( $id );
	}

	/**
	 * Blockmarkup der Galerie bzw. Slideshow (gleich dem, was der Editor speichert).
	 *
	 * @param int[]  $ids    Bilder.
	 * @param string $layout Darstellung.
	 */
	public static function gallery_content( array $ids, string $layout ): string {
		$image = static function ( int $id, bool $lightbox ): string {
			$attrs = array(
				'id'              => $id,
				'sizeSlug'        => 'large',
				'linkDestination' => 'none',
			);
			if ( $lightbox ) {
				$attrs['lightbox'] = array( 'enabled' => true );
			}
			$url = (string) wp_get_attachment_image_url( $id, 'large' );
			$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			return '<!-- wp:image ' . wp_json_encode( $attrs ) . " -->\n" . '<figure class="wp-block-image size-large"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure>' . "\n<!-- /wp:image -->";
		};
		if ( 'slideshow' === $layout ) {
			$slides = array_map( static fn( int $id ): string => "<!-- wp:wir-mittendrin/slide -->\n<div class=\"wp-block-wir-mittendrin-slide\">" . $image( $id, false ) . "</div>\n<!-- /wp:wir-mittendrin/slide -->", $ids );
			return "<!-- wp:wir-mittendrin/slider {\"type\":\"images\",\"align\":\"wide\"} -->\n<div class=\"wp-block-wir-mittendrin-slider alignwide is-type-images\"><div class=\"wp-block-wir-mittendrin-slider__track\">" . implode( "\n\n", $slides ) . "</div></div>\n<!-- /wp:wir-mittendrin/slider -->";
		}
		$attrs = array( 'linkTo' => 'none' );
		$class = 'wp-block-gallery has-nested-images columns-default is-cropped';
		if ( 'raster' !== $layout ) {
			$attrs['className'] = 'is-style-' . $layout;
			$class             .= ' is-style-' . $layout;
		}
		$images = array_map( static fn( int $id ): string => $image( $id, true ), $ids );
		return '<!-- wp:gallery ' . wp_json_encode( $attrs ) . " -->\n" . '<figure class="' . esc_attr( $class ) . '">' . implode( "\n\n", $images ) . "</figure>\n<!-- /wp:gallery -->";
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
	 * Kontaktseite (A07.28): legt ein Kontaktformular mit Empfänger an und eine Seite, die es
	 * zeigt (Vorlage „Kontakt mit Formular“). Beides braucht das Formularmodul des Plugins.
	 *
	 * @param array<string,mixed> $input Eingabe (title, recipient, addToMenu).
	 * @return array<string,mixed>|WP_Error
	 */
	public static function contact_page( array $input ) {
		if ( ! class_exists( '\\WirMittendrin\\Core\\Modules\\Forms\\Kinds' ) || ! post_type_exists( 'vw_form' ) ) {
			return new WP_Error( 'wir_mittendrin_module_off', __( 'The forms module is switched off.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$title     = sanitize_text_field( (string) ( $input['title'] ?? '' ) );
		$raw       = trim( (string) ( $input['recipient'] ?? '' ) );
		$recipient = sanitize_email( $raw );
		if ( '' === $title ) {
			return new WP_Error( 'wir_mittendrin_missing_title', __( 'Please enter a title.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		if ( '' !== $raw && ( '' === $recipient || ! is_email( $recipient ) ) ) {
			return new WP_Error( 'wir_mittendrin_invalid_email', __( 'Please enter a valid email address.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$form = \WirMittendrin\Core\Modules\Forms\Kinds::create( 'contact', Assistant::in_site_locale( static fn() => __( 'Contact form', 'wir-mittendrin' ) ) );
		if ( is_wp_error( $form ) ) {
			return $form;
		}
		if ( '' !== $recipient ) {
			update_post_meta( (int) $form, 'wm_recipients', $recipient );
		}
		$content = Assistant::in_site_locale( static fn() => PatternLibrary::content( 'wir-mittendrin/seite-kontakt-formular' ) );
		$content = str_replace( '<!-- wp:wir-mittendrin/form {"kind":"contact"} /-->', '<!-- wp:wir-mittendrin/form {"formId":' . (int) $form . ',"kind":"contact"} /-->', $content );
		$id      = Assistant::create_page( $title, $content, '', self::page_template( 'wir-mittendrin/seite-kontakt-formular' ) );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$menu = ! empty( $input['addToMenu'] ) && current_user_can( 'edit_theme_options' ) && self::add_to_menu( array( $id ) );
		return array_merge(
			self::result( $id ),
			array(
				'addedToMenu' => $menu,
				'formId'      => (int) $form,
			)
		);
	}

	/**
	 * Spendenseite (A07.27): Seite mit Spendenbox (Vorlage „Spenden mit Spendenbox“); die
	 * Bankverbindung kommt aus den Vereinsdaten.
	 *
	 * @param array<string,mixed> $input Eingabe (title, purpose, amounts, addToMenu).
	 * @return array<string,mixed>|WP_Error
	 */
	public static function donation_page( array $input ) {
		if ( ! \WP_Block_Type_Registry::get_instance()->is_registered( 'wir-mittendrin/donation' ) ) {
			return new WP_Error( 'wir_mittendrin_module_off', __( 'The donations module is switched off.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$title = sanitize_text_field( (string) ( $input['title'] ?? '' ) );
		if ( '' === $title ) {
			return new WP_Error( 'wir_mittendrin_missing_title', __( 'Please enter a title.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$attrs   = array(
			'purpose' => sanitize_text_field( (string) ( $input['purpose'] ?? '' ) ),
			'amounts' => sanitize_text_field( (string) ( $input['amounts'] ?? '' ) ),
		);
		$content = Assistant::in_site_locale( static fn() => PatternLibrary::content( 'wir-mittendrin/seite-spenden-online' ) );
		$attrs   = array_filter( $attrs );
		$json    = $attrs ? (string) wp_json_encode( $attrs ) : '{}';
		$content = (string) preg_replace( '#<!-- wp:wir-mittendrin/donation \{[^}]*\} /-->#', '<!-- wp:wir-mittendrin/donation ' . str_replace( array( '\\', '$' ), array( '\\\\', '\\$' ), $json ) . ' /-->', $content, 1 );
		$id      = Assistant::create_page( $title, $content, '', self::page_template( 'wir-mittendrin/seite-spenden-online' ) );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$menu = ! empty( $input['addToMenu'] ) && current_user_can( 'edit_theme_options' ) && self::add_to_menu( array( $id ) );
		return array_merge( self::result( $id ), array( 'addedToMenu' => $menu ) );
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
			'startseite'   => array( array( self::class, 'front_page' ), static fn(): bool => Capabilities::can( 'manage' ) && current_user_can( 'publish_pages' ) ),
			'seite'        => array( array( self::class, 'page' ), static fn(): bool => Capabilities::can( 'content' ) && current_user_can( 'edit_pages' ) ),
			'beitrag'      => array( array( self::class, 'post' ), static fn(): bool => Capabilities::can( 'content' ) && current_user_can( 'edit_posts' ) ),
			'navigation'   => array( array( self::class, 'navigation' ), static fn(): bool => Capabilities::can( 'design' ) ),
			'galerie'      => array( array( self::class, 'gallery' ), static fn(): bool => Capabilities::can( 'content' ) && current_user_can( 'edit_pages' ) && current_user_can( 'upload_files' ) ),
			// phpcs:ignore WordPress.WP.Capabilities.Unknown -- Recht des Inhaltstyps „Formular“ (Plugin).
			'kontaktseite' => array( array( self::class, 'contact_page' ), static fn(): bool => Capabilities::can( 'content' ) && current_user_can( 'edit_pages' ) && current_user_can( 'publish_vw_forms' ) ),
			'spendenseite' => array( array( self::class, 'donation_page' ), static fn(): bool => Capabilities::can( 'content' ) && current_user_can( 'edit_pages' ) ),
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
