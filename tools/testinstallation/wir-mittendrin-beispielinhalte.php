<?php
/**
 * Plugin Name:       Wir-mittendrin – Beispielinhalte und Startzustand (nur Testinstallation)
 * Description:       Legt die Beispielinhalte des fiktiven „Beispielverein Sonnenseite e. V.“ an und stellt für Nutzertests einen definierten Startzustand her („Leer“ oder „Beispielverein“, Werkzeuge › Wir-mittendrin-Startzustand). Nur für Testinstallationen – überschreibt Titel, Logo und Vereinsdaten der Seite.
 * Version:           0.10.1
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Wir-mittendrin-Projekt
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wir-mittendrin-beispielinhalte
 *
 * Sicherheit: Das Werkzeug arbeitet nicht, wenn WP_ENVIRONMENT_TYPE „production“ ist. Es löscht
 * ausschließlich Inhalte, die als Beispielinhalt (`_wir_mittendrin_fixture`) oder vom Assistenten bzw.
 * Schnellstart (`_wir_mittendrin_setup_page`) angelegt wurden – nie andere Seiten, Beiträge oder Bilder.
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Darf das Werkzeug hier arbeiten?
 */
function wir_mittendrin_demo_allowed(): bool {
	return 'production' !== wp_get_environment_type() && current_user_can( 'manage_options' );
}

/**
 * Beispielinhalte anlegen (Seed der Review-Site) und für die Nutzertest-Szenarien ergänzen.
 */
function wir_mittendrin_demo_seed(): string {
	if ( ! class_exists( '\WirMittendrin\Kernel\V1\Kernel' ) ) {
		return 'Bitte zuerst das Theme „Wir-mittendrin“ aktivieren.';
	}
	if ( ! defined( 'VW_REVIEW_SITE_DIR' ) ) {
		define( 'VW_REVIEW_SITE_DIR', __DIR__ . '/review-site' );
	}
	ob_start();
	try {
		include __DIR__ . '/seed-review-site.php';
		$result = trim( (string) ob_get_clean() );
	} catch ( Throwable $e ) {
		ob_end_clean();
		return 'Fehler: ' . $e->getMessage();
	}

	// Szenario 08 (Navigation): eine veröffentlichte Seite, die noch nicht im Menü steht.
	wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Mitmachen',
			'post_name'    => 'mitmachen',
			'post_content' => "<!-- wp:paragraph -->\n<p>Wir freuen uns über alle, die mitmachen möchten.</p>\n<!-- /wp:paragraph -->",
			'meta_input'   => array( '_wir_mittendrin_fixture' => 1 ),
		)
	);

	// Szenario 11 (Inhalte wiederherstellen): „Über uns“ wurde versehentlich geändert und gespeichert.
	$about = get_page_by_path( 'ueber-uns' );
	if ( $about instanceof WP_Post ) {
		wp_save_post_revision( $about->ID );
		// Ursprüngliche Fassung als frühere Version.
		wp_update_post(
			array(
				'ID'           => $about->ID,
				'post_content' => wp_slash( "<!-- wp:paragraph -->\n<p>Hier stand ein langer Text über den Verein. Er wurde versehentlich gelöscht.</p>\n<!-- /wp:paragraph -->" ),
			)
		);
	}

	// Der Assistent gilt als erledigt (für Szenario 01 gibt es den Zustand „Leer“).
	update_option(
		'wir_mittendrin_setup',
		array(
			'status' => 'done',
			'step'   => 0,
		),
		false
	);
	return $result . ' Ergänzt: Seite „Mitmachen“ (nicht im Menü), geänderte Fassung von „Über uns“ mit früherer Version.';
}

/**
 * Startzustand „Leer“: wie eine frisch eingerichtete WordPress-Seite mit aktivem Theme.
 */
function wir_mittendrin_demo_empty(): string {
	$removed = 0;
	$ids     = get_posts(
		array(
			'post_type'      => array( 'page', 'post', 'attachment', 'wp_navigation', 'wp_block' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array( 'key' => '_wir_mittendrin_fixture' ),
				array( 'key' => '_wir_mittendrin_setup_page' ),
				array( 'key' => '_wir_mittendrin_front_candidate' ),
			),
		)
	);
	foreach ( $ids as $id ) {
		if ( wp_delete_post( $id, true ) ) {
			++$removed;
		}
	}
	update_option( 'show_on_front', 'posts' );
	update_option( 'page_on_front', 0 );
	update_option( 'page_for_posts', 0 );
	update_option( 'blogname', 'Meine WordPress-Website' );
	update_option( 'blogdescription', '' );
	delete_option( 'site_logo' );
	delete_option( 'wir_mittendrin_setup' );

	$store = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
	foreach ( array( 'organization', 'layout' ) as $section ) {
		$keys = array_keys( $store->effective( $section ) );
		$etag = $store->reset( $section, $keys, $store->etag( $section ) );
		$store->publish( $section, $etag );
	}
	if ( class_exists( '\WirMittendrin\Theme\Design\DesignManager' ) ) {
		$manager = '\WirMittendrin\Theme\Design\DesignManager';
		$manager::discard_draft();
		$manager::switch_to( $manager::DEFAULT );
		$manager::reset( $manager::DEFAULT );
	}
	return sprintf( 'Startzustand „Leer“ hergestellt: %d Test- und Assistentinhalte entfernt, Vereinsdaten und Gestaltung zurückgesetzt. Andere Inhalte blieben unverändert.', $removed );
}

register_activation_hook(
	__FILE__,
	static function (): void {
		update_option( 'wir_mittendrin_demo_pending', 1, false );
	}
);

// Beim ersten Aufruf der Verwaltung nach der Aktivierung: Beispielinhalte anlegen.
add_action(
	'admin_init',
	static function (): void {
		if ( ! get_option( 'wir_mittendrin_demo_pending' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		delete_option( 'wir_mittendrin_demo_pending' );
		set_transient( 'wir_mittendrin_demo_result', wir_mittendrin_demo_seed(), 120 );
	}
);

// Werkzeuge › Wir-mittendrin-Startzustand (für Nutzertests, Plan §20).
add_action(
	'admin_menu',
	static function (): void {
		if ( ! wir_mittendrin_demo_allowed() ) {
			return;
		}
		add_management_page(
			'Wir-mittendrin-Startzustand',
			'Wir-mittendrin-Startzustand',
			'manage_options',
			'wir-mittendrin-startzustand',
			'wir_mittendrin_demo_page'
		);
	}
);

add_action(
	'admin_post_wir_mittendrin_startzustand',
	static function (): void {
		if ( ! wir_mittendrin_demo_allowed() ) {
			wp_die( esc_html( 'Nicht erlaubt.' ), 403 );
		}
		check_admin_referer( 'wir_mittendrin_startzustand' );
		$state = isset( $_POST['state'] ) ? sanitize_key( wp_unslash( $_POST['state'] ) ) : '';
		if ( empty( $_POST['confirm'] ) ) {
			$result = 'Bitte bestätige, dass dies eine Testseite ist.';
		} elseif ( 'leer' === $state ) {
			$result = wir_mittendrin_demo_empty();
		} elseif ( 'beispielverein' === $state ) {
			wir_mittendrin_demo_empty();
			$result = wir_mittendrin_demo_seed();
		} else {
			$result = 'Unbekannter Zustand.';
		}
		set_transient( 'wir_mittendrin_demo_result', $result, 120 );
		wp_safe_redirect( admin_url( 'tools.php?page=wir-mittendrin-startzustand' ) );
		exit;
	}
);

/**
 * Seite des Werkzeugs.
 */
function wir_mittendrin_demo_page(): void {
	?>
	<div class="wrap">
		<h1>Wir-mittendrin-Startzustand (Nutzertest)</h1>
		<p>Stellt vor jeder Testperson denselben Ausgangszustand her. <strong>Nur auf Testseiten verwenden.</strong> Gelöscht werden ausschließlich Beispielinhalte und Inhalte, die der Assistent oder der Schnellstart angelegt hat.</p>
		<?php
		foreach ( array(
			'leer'           => array( 'Leer', 'Für Szenario 01 (Webseite erstmals einrichten): keine Vereinsdaten, kein Logo, Standarddesign, keine Wir-mittendrin-Seiten.' ),
			'beispielverein' => array( 'Beispielverein', 'Für alle übrigen Szenarien: Beispielverein mit Startseite, Seiten, Beiträgen, Menü und einer versehentlich geänderten Seite „Über uns“.' ),
		) as $state => $text ) :
			?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="border:1px solid #c3c4c7;padding:12px 16px;margin:16px 0;max-width:720px;background:#fff">
				<h2>Zustand „<?php echo esc_html( $text[0] ); ?>“</h2>
				<p><?php echo esc_html( $text[1] ); ?></p>
				<input type="hidden" name="action" value="wir_mittendrin_startzustand">
				<input type="hidden" name="state" value="<?php echo esc_attr( $state ); ?>">
				<?php wp_nonce_field( 'wir_mittendrin_startzustand' ); ?>
				<p><label><input type="checkbox" name="confirm" value="1"> Dies ist eine Testseite.</label></p>
				<p><button class="button button-primary" type="submit">Zustand „<?php echo esc_html( $text[0] ); ?>“ herstellen</button></p>
			</form>
		<?php endforeach; ?>
	</div>
	<?php
}

add_action(
	'admin_notices',
	static function (): void {
		$result = get_transient( 'wir_mittendrin_demo_result' );
		if ( ! $result ) {
			return;
		}
		delete_transient( 'wir_mittendrin_demo_result' );
		printf(
			'<div class="notice notice-info is-dismissible"><p>%s</p></div>',
			esc_html( (string) $result )
		);
	}
);
