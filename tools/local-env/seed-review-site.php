<?php
/**
 * Legt die Demo-Inhalte für die Bewertung der Designs an (Phase 3, Q6).
 *
 * Aufruf: node tools/local-env/seed-review-site.mjs
 * (führt `wp eval-file` mit diesem Skript in der lokalen Umgebung aus)
 *
 * Idempotent: Frühere Demo-Inhalte (Meta `_wir_mittendrin_fixture`) werden vorher entfernt.
 * Nur für Test- und Entwicklungsumgebungen gedacht.
 *
 * @package WirMittendrin
 */

// phpcs:disable WordPress.WP.AlternativeFunctions -- Entwicklungswerkzeug.

use WirMittendrin\Kernel\V1\Kernel;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

// Auch vom Test-Plugin „Beispielinhalte“ genutzt (docs/testinstallation): dort mit eigenem Verzeichnis.
$vw_dir  = defined( 'VW_REVIEW_SITE_DIR' ) ? (string) VW_REVIEW_SITE_DIR : dirname( __DIR__, 2 ) . '/tests/fixtures/review-site';
$vw_fail = static function ( string $message ): void {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		fwrite( STDERR, $message . "\n" );
		exit( 1 );
	}
	throw new RuntimeException( esc_html( $message ) );
};
$vw_site = json_decode( (string) file_get_contents( $vw_dir . '/site.json' ), true );
if ( ! is_array( $vw_site ) ) {
	$vw_fail( 'site.json fehlt oder ist ungültig.' );
}
wp_set_current_user( 1 );
// Pattern-Liste neu einlesen (WordPress puffert sie je Theme-Version).
wp_get_theme()->delete_pattern_cache();
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

// 1. Alte Demo-Inhalte und WordPress-Beispielinhalte entfernen.
$vw_old = get_posts(
	array(
		'post_type'      => array( 'page', 'post', 'attachment', 'wp_navigation' ),
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'meta_key'       => '_wir_mittendrin_fixture', // phpcs:ignore WordPress.DB.SlowDBQuery
		'fields'         => 'ids',
	)
);
foreach ( $vw_old as $vw_id ) {
	wp_delete_post( $vw_id, true );
}
foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page', 'privacy-policy' => 'page' ) as $vw_slug => $vw_type ) {
	$vw_post = get_page_by_path( $vw_slug, OBJECT, $vw_type );
	if ( $vw_post ) {
		wp_delete_post( $vw_post->ID, true );
	}
}

// 2. Medien.
$vw_media = array();
foreach ( array_merge( array_keys( $vw_site['media'] ), array( 'logo' ) ) as $vw_key ) {
	$vw_ext  = 'logo' === $vw_key ? 'png' : 'jpg';
	$vw_tmp  = wp_tempnam( $vw_key . '.' . $vw_ext );
	$vw_file = $vw_dir . '/media/' . $vw_key . '.' . $vw_ext;
	copy( $vw_file, $vw_tmp );
	$vw_id = media_handle_sideload(
		array(
			'name'     => 'vw-demo-' . $vw_key . '.' . $vw_ext,
			'tmp_name' => $vw_tmp,
		),
		0,
		'logo' === $vw_key ? 'Platzhalter-Logo' : $vw_site['media'][ $vw_key ]
	);
	if ( is_wp_error( $vw_id ) ) {
		$vw_fail( $vw_key . ': ' . $vw_id->get_error_message() );
	}
	update_post_meta( $vw_id, '_wir_mittendrin_fixture', 1 );
	update_post_meta( $vw_id, '_wp_attachment_image_alt', 'logo' === $vw_key ? '' : $vw_site['media'][ $vw_key ] );
	$vw_media[ $vw_key ] = array(
		'id'  => $vw_id,
		'url' => (string) wp_get_attachment_image_url( $vw_id, 'large' ),
	);
}
$vw_render = static function ( ?string $file ) use ( $vw_dir, $vw_media ): string {
	if ( null === $file ) {
		return '';
	}
	$content = (string) file_get_contents( $vw_dir . '/content/' . $file );
	return (string) preg_replace_callback(
		'/\{\{(img|id):([a-z0-9-]+)\}\}/',
		static fn( array $m ): string => 'img' === $m[1] ? $vw_media[ $m[2] ]['url'] : (string) $vw_media[ $m[2] ]['id'],
		$content
	);
};

// 3. Seiten und Beiträge.
$vw_menu = array();
foreach ( $vw_site['pages'] as $vw_page ) {
	$vw_id = wp_insert_post(
		array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_name'     => $vw_page['slug'],
			'post_title'    => $vw_page['title'],
			'post_content'  => wp_slash( $vw_render( $vw_page['file'] ) ),
			// Festes Datum: Suchergebnisse zeigen es (visuelle Referenzbilder sonst je Tag anders).
			'post_date'     => '2026-05-01 10:00:00',
			'post_date_gmt' => get_gmt_from_date( '2026-05-01 10:00:00' ),
			'meta_input'    => array( '_wir_mittendrin_fixture' => 1 ),
		),
		true
	);
	if ( is_wp_error( $vw_id ) ) {
		$vw_fail( $vw_id->get_error_message() );
	}
	if ( ! empty( $vw_page['front'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $vw_id );
	}
	if ( ! empty( $vw_page['posts'] ) ) {
		update_option( 'page_for_posts', $vw_id );
	}
	if ( ! empty( $vw_page['privacy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $vw_id );
	}
	if ( ! empty( $vw_page['menu'] ) ) {
		$vw_menu[ (int) $vw_page['menu'] ] = array( $vw_id, $vw_page['title'] );
	}
}
foreach ( $vw_site['posts'] as $vw_post ) {
	$vw_id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_name'     => $vw_post['slug'],
			'post_title'    => $vw_post['title'],
			'post_excerpt'  => $vw_post['excerpt'],
			'post_date'     => $vw_post['date'],
			'post_date_gmt' => get_gmt_from_date( $vw_post['date'] ),
			'post_content'  => wp_slash( $vw_render( $vw_post['file'] ) ),
			'meta_input'    => array( '_wir_mittendrin_fixture' => 1 ),
		),
		true
	);
	if ( ! is_wp_error( $vw_id ) ) {
		set_post_thumbnail( $vw_id, $vw_media[ $vw_post['image'] ]['id'] );
	}
}

// 4. Navigation (Kopf- und Fußbereich nutzen das zuletzt angelegte Menü als Standard).
ksort( $vw_menu );
$vw_links = array();
foreach ( $vw_menu as $vw_item ) {
	$vw_links[] = sprintf(
		'<!-- wp:navigation-link {"label":%s,"type":"page","id":%d,"url":%s,"kind":"post-type"} /-->',
		wp_json_encode( $vw_item[1] ),
		$vw_item[0],
		wp_json_encode( (string) get_permalink( $vw_item[0] ) )
	);
}
wp_insert_post(
	array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_title'   => 'Hauptmenü (Demo)',
		'post_content' => wp_slash( implode( "\n", $vw_links ) ),
		'meta_input'   => array( '_wir_mittendrin_fixture' => 1 ),
	)
);

// 5. Website, Vereinsdaten, Kopfbereich-Button, Logo.
update_option( 'blogname', $vw_site['title'] );
update_option( 'blogdescription', $vw_site['tagline'] );
update_option( 'site_logo', $vw_media['logo']['id'] );
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules();

$vw_store = Kernel::instance()->store;
foreach ( array( 'organization' => $vw_site['organization'], 'layout' => $vw_site['layout'] ) as $vw_section => $vw_values ) {
	$vw_values = array_merge( $vw_store->effective( $vw_section ), $vw_values );
	$vw_etag   = $vw_store->save_draft( $vw_section, $vw_values, $vw_store->etag( $vw_section ) );
	$vw_store->publish( $vw_section, $vw_etag );
}

echo 'Demo-Inhalte angelegt: ' . count( $vw_site['pages'] ) . ' Seiten, ' . count( $vw_site['posts'] ) . ' Beiträge, ' . count( $vw_media ) . " Medien.\n";
