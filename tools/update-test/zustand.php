<?php
/**
 * Update-Test: Zustand der Daten als JSON auf STDOUT (vor und nach dem Austausch des Codes).
 *
 * Erfasst, was ein Verein verlieren könnte: Optionen von Theme, Plugin und Kernel, veröffentlichte
 * Einstellungen je Bereich (gelesen durch den Code der jeweiligen Version), alle Inhalte mit
 * Meta-Daten, Begriffe und Zuordnungen sowie die entschlüsselte Formular-Einsendung.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;

// phpcs:disable WordPress.DB.DirectDatabaseQuery -- Werkzeug für die Kommandozeile, nur lesend.

require_once ABSPATH . 'wp-admin/includes/plugin.php';

global $wpdb;
$wm_state = array(
	'versionen'    => array(
		'theme'  => wp_get_theme( 'wir-mittendrin' )->get( 'Version' ),
		'plugin' => get_plugin_data( WP_PLUGIN_DIR . '/wir-mittendrin-core/wir-mittendrin-core.php', false, false )['Version'] ?? '',
	),
	'optionen'     => array(),
	'einstellungen' => array(),
	'standards'    => array(),
	'inhalte'      => array(),
	'begriffe'     => array(),
	'einsendungen' => array(),
);

$wm_names = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE (option_name LIKE 'wir\\_mittendrin%' OR option_name LIKE 'wm\\_%') ORDER BY option_name" );
foreach ( array_merge( $wm_names, array( 'show_on_front', 'page_on_front', 'page_for_posts', 'blogname', 'stylesheet', 'template', 'nav_menu_locations', 'sidebars_widgets' ) ) as $wm_name ) {
	$wm_state['optionen'][ $wm_name ] = get_option( $wm_name );
}

$wm_kernel = Kernel::instance();
foreach ( array_keys( $wm_kernel->registry->sections() ) as $wm_section ) {
	$wm_state['einstellungen'][ $wm_section ] = $wm_kernel->store->published( $wm_section );
	$wm_state['standards'][ $wm_section ]     = $wm_kernel->registry->defaults( $wm_section );
}

$wm_posts = $wpdb->get_results( "SELECT ID, post_type, post_status, post_title, post_name, post_content, post_excerpt, post_parent, menu_order, post_mime_type FROM {$wpdb->posts} WHERE post_type NOT IN ('revision') AND post_status <> 'auto-draft' ORDER BY ID", ARRAY_A );
foreach ( $wm_posts as $wm_post ) {
	$wm_meta = array();
	foreach ( (array) get_post_meta( (int) $wm_post['ID'] ) as $wm_key => $wm_values ) {
		if ( in_array( $wm_key, array( '_edit_lock', '_edit_last' ), true ) ) {
			continue;
		}
		$wm_meta[ $wm_key ] = array_map( 'maybe_unserialize', $wm_values );
	}
	ksort( $wm_meta );
	$wm_post['post_content']                       = md5( $wm_post['post_content'] ) . ' (' . strlen( $wm_post['post_content'] ) . ' Zeichen)';
	$wm_post['meta']                               = $wm_meta;
	$wm_state['inhalte'][ 'post-' . $wm_post['ID'] ] = $wm_post;
	if ( 'vw_submission' === $wm_post['post_type'] && class_exists( '\WirMittendrin\Core\Modules\Forms\Submissions' ) ) {
		$wm_state['einsendungen'][ 'post-' . $wm_post['ID'] ] = \WirMittendrin\Core\Modules\Forms\Submissions::read( (int) $wm_post['ID'] );
	}
}

$wm_terms = $wpdb->get_results( "SELECT t.term_id, t.name, t.slug, tt.taxonomy, tt.parent, tt.description FROM {$wpdb->terms} t JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id ORDER BY t.term_id", ARRAY_A );
foreach ( $wm_terms as $wm_term ) {
	$wm_term['objekte'] = array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT object_id FROM {$wpdb->term_relationships} tr JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id WHERE tt.term_id = %d ORDER BY object_id", $wm_term['term_id'] ) ) );
	$wm_state['begriffe'][ 'term-' . $wm_term['term_id'] ] = $wm_term;
}

echo wp_json_encode( $wm_state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), "\n";
