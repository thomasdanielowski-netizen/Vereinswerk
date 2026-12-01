<?php
/**
 * Stylesheets des Themes.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme;

use WirMittendrin\Theme\Design\DesignManager;

defined( 'ABSPATH' ) || exit;

/**
 * Lädt nur ein kleines Basis-Stylesheet; Block-spezifisches CSS wird ab Phase 3
 * pro Block über `wp_enqueue_block_style` nur bei Verwendung geladen (Plan §16).
 */
final class Assets {

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'init', array( self::class, 'block_styles' ) );
		add_action( 'wp_head', array( self::class, 'preload_fonts' ), 1 );
		add_action( 'after_setup_theme', array( self::class, 'editor_styles' ), 20 );
	}

	/**
	 * Basis-Stylesheet.
	 */
	public static function enqueue(): void {
		wp_enqueue_style( 'wir-mittendrin-base', Theme::url( 'assets/css/base.css' ), array(), WIR_MITTENDRIN_THEME_VERSION );
		// Kleine Stylesheets mit Pfad: WordPress bettet sie im Rahmen von `styles_inline_size_limit`
		// direkt ein – jede blockierende Anfrage kostet mobil eine Verbindungslatenz (Phase 8-3).
		if ( defined( 'WIR_MITTENDRIN_CORE_VERSION' ) ) {
			wp_enqueue_style( 'wir-mittendrin-modules', Theme::url( 'assets/css/modules.css' ), array( 'wir-mittendrin-base' ), WIR_MITTENDRIN_THEME_VERSION );
			wp_style_add_data( 'wir-mittendrin-modules', 'path', Theme::path( 'assets/css/modules.css' ) );
		}
		$design = self::design_css();
		if ( null !== $design ) {
			wp_enqueue_style( 'wir-mittendrin-design', Theme::url( $design ), array( 'wir-mittendrin-base' ), WIR_MITTENDRIN_THEME_VERSION );
			wp_style_add_data( 'wir-mittendrin-design', 'path', Theme::path( $design ) );
		}
	}

	/**
	 * CSS des wirksamen Designs (relativ zum Theme), falls vorhanden.
	 */
	public static function design_css(): ?string {
		$slug = DesignManager::effective();
		$file = 'designs/' . $slug . '/design.css';
		return is_readable( Theme::path( $file ) ) ? $file : null;
	}

	/**
	 * CSS des aktiven Designs auch im Editor (Inhalt und Site Editor).
	 */
	public static function editor_styles(): void {
		$file = 'designs/' . DesignManager::active() . '/design.css';
		if ( is_readable( Theme::path( $file ) ) ) {
			add_editor_style( $file );
		}
	}

	/**
	 * Haupt-Textschrift des wirksamen Designs vorladen (Plan §16: kein Layoutsprung, schnelle Darstellung),
	 * nur die Latin-Teilmenge (Freigabe 21, Teil).
	 */
	public static function preload_fonts(): void {
		$families = wp_get_global_settings( array( 'typography', 'fontFamilies', 'theme' ) );
		$urls     = array();
		foreach ( is_array( $families ) ? $families : array() as $family ) {
			if ( ! in_array( $family['slug'] ?? '', array( 'body', 'heading' ), true ) ) {
				continue;
			}
			foreach ( (array) ( $family['fontFace'] ?? array() ) as $face ) {
				if ( 'italic' === ( $face['fontStyle'] ?? 'normal' ) ) {
					continue;
				}
				$src = (array) ( $face['src'] ?? array() );
				$src = (string) reset( $src );
				// Nur die Latin-Teilmenge vorladen; Latin-Ext lädt bei Bedarf über unicode-range.
				if ( str_ends_with( $src, '-ext.woff2' ) ) {
					continue;
				}
				if ( str_starts_with( $src, 'file:./' ) ) {
					$urls[ $src ] = Theme::url( substr( $src, 7 ) );
				}
			}
		}
		foreach ( array_slice( array_values( $urls ), 0, 2 ) as $url ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $url ) );
		}
	}

	/**
	 * CSS pro Block (nur wenn der Block auf der Seite vorkommt).
	 */
	public static function block_styles(): void {
		$files = glob( Theme::path( 'assets/css/blocks/*.css' ) );
		foreach ( false === $files ? array() : $files as $file ) {
			$block = str_replace( '--', '/', basename( $file, '.css' ) );
			wp_enqueue_block_style(
				$block,
				array(
					'handle' => 'wir-mittendrin-block-' . sanitize_key( $block ),
					'src'    => Theme::url( 'assets/css/blocks/' . basename( $file ) ),
					'path'   => $file,
					'ver'    => WIR_MITTENDRIN_THEME_VERSION,
				)
			);
		}
	}
}
