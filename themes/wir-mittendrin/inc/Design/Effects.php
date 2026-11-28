<?php
/**
 * Bewegung und Bildfokus (ADR-032): Animationen und Smartphone-Bildfokus als Erweiterung von
 * Core-Blöcken, ausgegeben beim Rendern.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Gespeichert wird nur im Block-Kommentar:
 * - `wirMittendrinAnimation` (string): Effekt, z. B. `fade`, `slide-up`, `zoom`, `lift`
 * - `wirMittendrinFocalMobile` (`{x,y}` 0…1): Bildfokus auf Smartphones
 * - `wirMittendrinMobileImage` (`{id,url}`): eigenes Bild für Smartphones
 *
 * Ohne Theme bleiben die Blöcke gültig; nur Bewegung und Smartphone-Fokus fallen weg.
 */
final class Effects {

	public const SECTION = 'effects';

	/** Effekte beim Erscheinen (Skript-Modul nötig). */
	public const ENTRANCE = array( 'fade', 'slide-up' );

	/** Effekte bei Mausberührung (nur CSS). */
	public const HOVER = array( 'zoom', 'lift' );

	/** Blöcke mit Animationsauswahl. */
	public const ANIMATED_BLOCKS = array( 'core/group', 'core/columns', 'core/column', 'core/image', 'core/cover', 'core/media-text', 'core/gallery', 'core/heading', 'core/buttons' );

	/** Blöcke mit Smartphone-Bildfokus. */
	public const FOCAL_BLOCKS = array( 'core/cover', 'core/image', 'core/media-text' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ) );
		add_action( 'init', array( self::class, 'register_module' ) );
		add_filter( 'render_block', array( self::class, 'render' ), 10, 2 );
		add_filter( 'wir_mittendrin_motion_allowed', array( self::class, 'motion_allowed' ) );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'inline_styles' ), 20 );
		add_filter( 'render_block_core/cover', array( self::class, 'video_toggle' ), 10, 2 );
	}

	/**
	 * Einstellungen „Bewegung“ (global, gilt für alle Designs; A27.09, A27.12, A17.37).
	 *
	 * @param Kernel $kernel Kern.
	 */
	public static function register_settings( Kernel $kernel ): void {
		$registry = $kernel->registry;
		if ( $registry->has_section( self::SECTION ) ) {
			return;
		}
		$registry->register_section(
			self::SECTION,
			array(
				'label'       => __( 'Motion', 'wir-mittendrin' ),
				'description' => __( 'Gentle animations when sections appear and when the mouse moves over cards and images. Visitors who have reduced motion in their system settings never see animations.', 'wir-mittendrin' ),
				'capability'  => 'edit_theme_options',
				'owner'       => 'theme',
				'area'        => 'design',
			)
		);
		$registry->register(
			self::SECTION,
			'animations',
			array(
				'type'     => 'boolean',
				'default'  => true,
				'label'    => __( 'Allow animations', 'wir-mittendrin' ),
				'help'     => __( 'Switch off to show all content without any motion, on every page.', 'wir-mittendrin' ),
				'keywords' => array( 'animation', 'motion', 'effect', 'reduced motion', 'accessibility' ),
			)
		);
		$registry->register(
			self::SECTION,
			'animations_mobile',
			array(
				'type'     => 'boolean',
				'default'  => false,
				'label'    => __( 'Animations on smartphones too', 'wir-mittendrin' ),
				'help'     => __( 'Off by default: on small screens content appears immediately, which saves battery and is calmer.', 'wir-mittendrin' ),
				'keywords' => array( 'animation', 'mobile', 'smartphone' ),
			)
		);
	}

	/**
	 * Aktuelle Werte (veröffentlicht; in der geprüften Vorschau auch der Entwurf).
	 *
	 * @return array{animations:bool,animations_mobile:bool}
	 */
	public static function settings(): array {
		$defaults = array(
			'animations'        => true,
			'animations_mobile' => false,
		);
		$preview  = DesignManager::requested_preview();
		$draft    = null !== $preview && ! empty( $_GET[ DesignManager::PREVIEW_DRAFT ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce in requested_preview() geprüft.
		try {
			$values = $draft
				? Kernel::instance()->store->effective( self::SECTION, true )
				: Kernel::instance()->store->published( self::SECTION );
		} catch ( \LogicException $e ) {
			$values = array();
		}
		$values = array_merge( $defaults, array_intersect_key( $values, $defaults ) );
		return array(
			'animations'        => (bool) $values['animations'],
			'animations_mobile' => (bool) $values['animations_mobile'],
		);
	}

	/**
	 * Filter `wir_mittendrin_motion_allowed` (auch für die Blöcke des Plugins).
	 *
	 * @param bool $allowed Bisheriger Wert.
	 */
	public static function motion_allowed( bool $allowed ): bool {
		return $allowed && self::settings()['animations'];
	}

	/**
	 * Klassen am `body`: Bewegung aus bzw. auch auf Smartphones.
	 *
	 * @param string[] $classes Klassen.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		$settings = self::settings();
		if ( ! $settings['animations'] ) {
			$classes[] = 'wm-no-motion';
		} elseif ( $settings['animations_mobile'] ) {
			$classes[] = 'wm-motion-mobile';
		}
		return $classes;
	}

	/**
	 * Skript-Modul für Effekte beim Erscheinen (nur geladen, wenn ein Block es braucht).
	 */
	public static function register_module(): void {
		wp_register_script_module( 'wir-mittendrin/animations', Theme::url( 'assets/js/animations.js' ), array(), WIR_MITTENDRIN_THEME_VERSION );
		wp_register_script_module( 'wir-mittendrin/video', Theme::url( 'assets/js/video.js' ), array(), WIR_MITTENDRIN_THEME_VERSION );
	}

	/**
	 * Regeln mit dem Smartphone-Breakpoint (Media Queries kennen keine CSS-Variablen).
	 */
	public static function inline_styles(): void {
		$bp  = self::mobile_breakpoint();
		$css = '@media (max-width: ' . $bp . '){'
			. '.wm-focal-mobile>.wp-block-cover__image-background,.wm-focal-mobile .wp-block-cover__image-background,'
			. '.wm-focal-mobile.wp-block-image img,.wm-focal-mobile .wp-block-media-text__media img{object-position:var(--wm-focal-mobile)!important}'
			. 'body:not(.wm-motion-mobile) .wm-anim{animation:none!important;transition:none!important;opacity:1!important;transform:none!important}'
			. '}';
		wp_add_inline_style( 'wir-mittendrin-base', $css );
	}

	/**
	 * Smartphone-Breakpoint aus `settings.viewport.mobile` (Core 7.1), sonst 480 px.
	 */
	public static function mobile_breakpoint(): string {
		$viewport = function_exists( 'wp_get_global_settings' ) ? wp_get_global_settings( array( 'viewport' ) ) : array();
		$mobile   = is_array( $viewport ) ? ( $viewport['mobile'] ?? '' ) : '';
		return is_string( $mobile ) && preg_match( '/^\d+(\.\d+)?(px|em|rem)$/', $mobile ) ? $mobile : '480px';
	}

	/**
	 * Fokus als CSS-Wert „x% y%“.
	 *
	 * @param mixed $focal `{x,y}` 0…1.
	 */
	public static function focal_css( $focal ): ?string {
		if ( ! is_array( $focal ) || ! isset( $focal['x'], $focal['y'] ) || ! is_numeric( $focal['x'] ) || ! is_numeric( $focal['y'] ) ) {
			return null;
		}
		$x = max( 0, min( 1, (float) $focal['x'] ) );
		$y = max( 0, min( 1, (float) $focal['y'] ) );
		return sprintf( '%s%% %s%%', self::number( $x * 100 ), self::number( $y * 100 ) );
	}

	/**
	 * Zahl ohne überflüssige Nachkommastellen.
	 *
	 * @param float $value Wert.
	 */
	private static function number( float $value ): string {
		return rtrim( rtrim( number_format( $value, 2, '.', '' ), '0' ), '.' );
	}

	/**
	 * Klassen, Variablen und ggf. Smartphone-Bild an den gerenderten Block setzen.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render( string $content, array $block ): string {
		$name  = (string) ( $block['blockName'] ?? '' );
		$attrs = is_array( $block['attrs'] ?? null ) ? $block['attrs'] : array();
		if ( '' === $content || ( ! isset( $attrs['wirMittendrinAnimation'] ) && ! isset( $attrs['wirMittendrinFocalMobile'] ) && ! isset( $attrs['wirMittendrinMobileImage'] ) ) ) {
			return $content;
		}
		if ( in_array( $name, self::FOCAL_BLOCKS, true ) ) {
			$content = self::apply_focal( $content, $attrs );
		}
		if ( in_array( $name, self::ANIMATED_BLOCKS, true ) ) {
			$content = self::apply_animation( $content, (string) ( $attrs['wirMittendrinAnimation'] ?? '' ) );
		}
		return $content;
	}

	/**
	 * Animation: Klasse am äußeren Element; Effekte beim Erscheinen laden das Skript-Modul.
	 *
	 * @param string $content HTML.
	 * @param string $effect  Effekt.
	 */
	public static function apply_animation( string $content, string $effect ): string {
		$entrance = in_array( $effect, self::ENTRANCE, true );
		if ( ! $entrance && ! in_array( $effect, self::HOVER, true ) ) {
			return $content;
		}
		if ( ! self::settings()['animations'] ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag() ) {
			return $content;
		}
		$tags->add_class( 'wm-anim' );
		$tags->add_class( 'wm-anim--' . $effect );
		if ( $entrance ) {
			wp_enqueue_script_module( 'wir-mittendrin/animations' );
		}
		return $tags->get_updated_html();
	}

	/**
	 * Bildfokus und eigenes Bild für Smartphones.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $attrs   Attribute.
	 */
	public static function apply_focal( string $content, array $attrs ): string {
		$focal = self::focal_css( $attrs['wirMittendrinFocalMobile'] ?? null );
		$image = $attrs['wirMittendrinMobileImage'] ?? null;
		$id    = is_array( $image ) ? absint( $image['id'] ?? 0 ) : 0;
		if ( null === $focal && 0 === $id ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag() ) {
			return $content;
		}
		if ( null !== $focal ) {
			$tags->add_class( 'wm-focal-mobile' );
			$style = (string) $tags->get_attribute( 'style' );
			$tags->set_attribute( 'style', ltrim( rtrim( $style, '; ' ) . ';--wm-focal-mobile:' . $focal, ';' ) );
		}
		$html = $tags->get_updated_html();
		return $id ? self::mobile_picture( $html, $id ) : $html;
	}

	/**
	 * Erstes Bild in `<picture>` mit Smartphone-Quelle einbetten.
	 *
	 * @param string $html HTML.
	 * @param int    $id   Anhang.
	 */
	public static function mobile_picture( string $html, int $id ): string {
		$src = wp_get_attachment_image_src( $id, 'large' );
		if ( ! $src || ! preg_match( '/<img\b[^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		$srcset = wp_get_attachment_image_srcset( $id, 'large' );
		$source = sprintf(
			'<source media="(max-width: %s)" srcset="%s" sizes="100vw">',
			esc_attr( self::mobile_breakpoint() ),
			esc_attr( $srcset ? $srcset : $src[0] )
		);
		$img    = $match[0][0];
		return substr_replace( $html, '<picture class="wm-picture">' . $source . $img . '</picture>', $match[0][1], strlen( $img ) );
	}

	/**
	 * Hintergrundvideo im Titelbild: Schaltfläche zum Anhalten (A11.11, WCAG 2.2.2).
	 * Ohne JavaScript bleibt sie verborgen; bei „Bewegung reduzieren“ blendet CSS das Video aus.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function video_toggle( string $content, array $block ): string {
		if ( 'video' !== ( $block['attrs']['backgroundType'] ?? '' ) || str_contains( $content, 'wm-video-toggle' ) ) {
			return $content;
		}
		$pos = strrpos( $content, '</div>' );
		if ( false === $pos ) {
			return $content;
		}
		$button = sprintf(
			'<button type="button" class="wm-video-toggle" hidden data-label-play="%1$s" data-label-pause="%2$s">%2$s</button>',
			esc_attr__( 'Play video', 'wir-mittendrin' ),
			esc_attr__( 'Pause video', 'wir-mittendrin' )
		);
		wp_enqueue_script_module( 'wir-mittendrin/video' );
		return substr_replace( $content, $button, $pos, 0 );
	}
}
