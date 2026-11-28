<?php
/**
 * Plugin Name:       Vereinswerk – Beispielinhalte (nur Testinstallation)
 * Description:       Legt einmalig die Beispielinhalte des fiktiven „Beispielverein Sonnenseite e. V.“ an (Seiten, Beiträge, Bilder, Menü, Vereinsdaten). Nur für Testinstallationen – überschreibt Titel, Logo und Vereinsdaten der Seite. Danach deaktivieren und löschen.
 * Version:           0.3.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Vereinswerk-Projekt
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vereinswerk-beispielinhalte
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;

register_activation_hook(
	__FILE__,
	static function (): void {
		update_option( 'vereinswerk_demo_pending', 1, false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		if ( ! get_option( 'vereinswerk_demo_pending' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		delete_option( 'vereinswerk_demo_pending' );
		if ( ! class_exists( '\Vereinswerk\Kernel\V1\Kernel' ) ) {
			set_transient( 'vereinswerk_demo_result', 'Bitte zuerst das Theme „Vereinswerk“ aktivieren und das Plugin danach erneut aktivieren.', 120 );
			return;
		}
		define( 'VW_REVIEW_SITE_DIR', __DIR__ . '/review-site' );
		ob_start();
		try {
			include __DIR__ . '/seed-review-site.php';
			$result = trim( (string) ob_get_clean() );
		} catch ( Throwable $e ) {
			ob_end_clean();
			$result = 'Fehler: ' . $e->getMessage();
		}
		set_transient( 'vereinswerk_demo_result', $result, 120 );
	}
);

add_action(
	'admin_notices',
	static function (): void {
		$result = get_transient( 'vereinswerk_demo_result' );
		if ( ! $result ) {
			return;
		}
		delete_transient( 'vereinswerk_demo_result' );
		printf(
			'<div class="notice notice-info is-dismissible"><p>%s</p><p>%s</p></div>',
			esc_html( (string) $result ),
			esc_html( 'Das Plugin „Vereinswerk – Beispielinhalte“ wird nicht mehr gebraucht und kann deaktiviert und gelöscht werden.' )
		);
	}
);
