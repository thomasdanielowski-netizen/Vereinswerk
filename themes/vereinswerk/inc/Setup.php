<?php
/**
 * Theme-Grundeinstellungen.
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme;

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
	}

	/**
	 * Theme einrichten.
	 */
	public static function setup(): void {
		load_theme_textdomain( 'vereinswerk', Theme::path( 'languages' ) );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/base.css' );
		remove_theme_support( 'core-block-patterns' );
	}
}
