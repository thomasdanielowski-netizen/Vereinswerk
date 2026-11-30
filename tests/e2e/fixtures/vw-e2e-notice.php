<?php
/**
 * Nur Testumgebung: ein Hinweis wie von einem fremden Plugin, um den Hinweisbereich der
 * Verwaltung zu prüfen (Q4.05). Erscheint nur mit dem Parameter `vw_e2e_notice=1`.
 *
 * @package WirMittendrin
 */

add_action(
	'admin_notices',
	static function (): void {
		if ( empty( $_GET['vw_e2e_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Testumgebung.
			return;
		}
		echo '<div class="notice notice-warning is-dismissible"><p>Hinweis eines anderen Plugins (Test)</p></div>';
	}
);
