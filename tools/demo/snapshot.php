<?php
/**
 * Zustand einer WordPress-Installation für den Rest-Vergleich (tools/demo/check.mjs).
 *
 * Aufruf: WPDIR=… php tools/demo/snapshot.php [set]
 * Ausgabe (JSON): Inhalte je Typ und Status, Meta-Einträge, Begriffe, Optionen (Name → Prüfsumme,
 * ohne flüchtige Einträge wie Transients und Cron), Wir-mittendrin-Einstellungen; mit `set`
 * zusätzlich die IDs der Demo-Inhalte dieses Sets (für die Editor-Prüfung).
 *
 * @package WirMittendrin
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.DB.DirectDatabaseQuery, WordPress.PHP.DevelopmentFunctions -- Kommandozeilen-Werkzeug.

$wpdir = getenv( 'WPDIR' );
if ( ! $wpdir || ! is_readable( $wpdir . '/wp-load.php' ) ) {
	fwrite( STDERR, "WPDIR fehlt.\n" );
	exit( 1 );
}
define( 'WP_USE_THEMES', false );
require $wpdir . '/wp-load.php';
global $wpdb;

$volatile = '/^(_site_transient_|_transient_|cron$|rewrite_rules$|recently_activated$|recovery_|.*_last_run$|can_compress_scripts$|auto_updater|wp_mittendrin_usage|wir_mittendrin_usage)/';
$options  = array();
foreach ( $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options}", ARRAY_A ) as $row ) {
	if ( preg_match( $volatile, $row['option_name'] ) ) {
		continue;
	}
	$options[ $row['option_name'] ] = md5( (string) $row['option_value'] );
}
ksort( $options );

$posts = array();
foreach ( $wpdb->get_results( "SELECT post_type, post_status, COUNT(*) AS n FROM {$wpdb->posts} GROUP BY post_type, post_status", ARRAY_A ) as $row ) {
	$posts[ $row['post_type'] . '/' . $row['post_status'] ] = (int) $row['n'];
}
ksort( $posts );

$out = array(
	'posts'    => $posts,
	'postmeta' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta}" ),
	'terms'    => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->terms}" ),
	'termmeta' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->termmeta}" ),
	'options'  => $options,
	'uploads'  => count( glob( wp_upload_dir()['basedir'] . '/*/*/*' ) ?: array() ),
);
$set = $argv[1] ?? '';
if ( '' !== $set && class_exists( '\WirMittendrin\Core\Demo\DemoSets' ) ) {
	$out['items'] = array_map(
		static fn( WP_Post $p ): array => array(
			'id'   => $p->ID,
			'type' => $p->post_type,
		),
		array_values(
			array_filter(
				\WirMittendrin\Core\Demo\DemoSets::items( $set, false ),
				static fn( WP_Post $p ): bool => in_array( $p->post_type, array( 'page', 'post', 'vw_project', 'vw_event', 'vw_person', 'vw_partner', 'wp_block' ), true )
			)
		)
	);
}
echo wp_json_encode( $out, JSON_PRETTY_PRINT ), "\n";
