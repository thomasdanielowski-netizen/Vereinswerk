<?php
/**
 * Stylesheets des Themes.
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme;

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
	}

	/**
	 * Basis-Stylesheet.
	 */
	public static function enqueue(): void {
		wp_enqueue_style( 'vereinswerk-base', Theme::url( 'assets/css/base.css' ), array(), VEREINSWERK_THEME_VERSION );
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
					'handle' => 'vereinswerk-block-' . sanitize_key( $block ),
					'src'    => Theme::url( 'assets/css/blocks/' . basename( $file ) ),
					'path'   => $file,
					'ver'    => VEREINSWERK_THEME_VERSION,
				)
			);
		}
	}
}
