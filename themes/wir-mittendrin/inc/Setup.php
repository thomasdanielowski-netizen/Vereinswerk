<?php
/**
 * Theme-Grundeinstellungen.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Theme-Supports, Text-Domain, Body-Klassen.
 */
final class Setup {

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_action( 'after_setup_theme', array( self::class, 'setup' ) );
		add_action( 'change_locale', array( self::class, 'reload_textdomain' ) );
	}

	/**
	 * Nach `switch_to_locale()` die Theme-Übersetzung der neuen Sprache laden. WordPress lädt
	 * Theme-Dateien (`languages/de_DE.mo`) dabei nicht von selbst nach; gebraucht wird das z. B.,
	 * wenn der Assistent Seiten in der Sprache der Webseite anlegt (Phase 4b-2).
	 *
	 * @param string $locale Neue Sprache.
	 */
	public static function reload_textdomain( string $locale ): void {
		unload_textdomain( 'wir-mittendrin', true );
		$file = Theme::path( 'languages/' . $locale . '.mo' );
		if ( is_readable( $file ) ) {
			load_textdomain( 'wir-mittendrin', $file, $locale );
		}
	}

	/**
	 * Theme einrichten.
	 */
	public static function setup(): void {
		load_theme_textdomain( 'wir-mittendrin', Theme::path( 'languages' ) );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/base.css' );
		add_editor_style( 'assets/css/modules.css' );
		remove_theme_support( 'core-block-patterns' );
	}
}
