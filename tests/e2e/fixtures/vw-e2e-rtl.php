<?php
/**
 * Nur Testumgebung: Schreibrichtung von rechts nach links wie bei einer RTL-Sprache, ohne ein
 * Sprachpaket zu laden (T-VIS-RTL, A41.12). Wirkt nur mit dem Parameter `wm_rtl=1`.
 *
 * @package WirMittendrin
 */

add_action(
	'after_setup_theme',
	static function (): void {
		if ( empty( $_GET['wm_rtl'] ) || ! isset( $GLOBALS['wp_locale'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Testumgebung.
			return;
		}
		$GLOBALS['wp_locale']->text_direction = 'rtl';
	},
	0
);
