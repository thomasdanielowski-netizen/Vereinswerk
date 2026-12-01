<?php
/**
 * Kind-Theme für den E2E-Test T-E2E-CHILD-THEME: lädt das eigene Stylesheet wie ein übliches
 * Kind-Theme eines Block-Themes.
 *
 * @package WirMittendrinKind
 */

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		wp_enqueue_style( 'wir-mittendrin-kind', get_stylesheet_uri(), array(), '1.0.0' );
	}
);
