<?php
/**
 * Deinstallation: Es werden **keine** Inhalte oder Einstellungen gelöscht, solange der
 * Administrator das nicht ausdrücklich gewählt hat (Plan §7, Option
 * `wir_mittendrin_delete_data_on_uninstall`). Mit dieser Wahl werden die Einträge der Module
 * (Projekte, Veranstaltungen, Personen, Partner, Formulare und Einsendungen) samt Metadaten und
 * Begriffen, die Termin-Tabelle, die Rechte, die Schlüssel des Formularmoduls und die Optionen
 * des Plugins entfernt. Medien bleiben in der Mediathek.
 *
 * Einsendungen sind personenbezogene Daten: Nach der Deinstallation löscht sie keine Frist mehr.
 * Deshalb gehen sie mit, ebenso die Schlüssel (Sicherheitsaudit Phase 8-2).
 *
 * @package WirMittendrinCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( true !== get_option( 'wir_mittendrin_delete_data_on_uninstall', false ) ) {
	return;
}

global $wpdb;
$wir_mittendrin_types = array( 'vw_project', 'vw_event', 'vw_person', 'vw_partner', 'vw_submission', 'vw_form' );
foreach ( $wir_mittendrin_types as $wir_mittendrin_type ) {
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- einmalige Deinstallation.
	$wir_mittendrin_ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", $wir_mittendrin_type ) );
	foreach ( $wir_mittendrin_ids as $wir_mittendrin_id ) {
		wp_delete_post( (int) $wir_mittendrin_id, true );
	}
}
foreach ( array( 'vw_project_category', 'vw_project_status', 'vw_event_category', 'vw_person_group', 'vw_partner_category' ) as $wir_mittendrin_tax ) {
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- einmalige Deinstallation.
	$wir_mittendrin_terms = $wpdb->get_col( $wpdb->prepare( "SELECT term_id FROM {$wpdb->term_taxonomy} WHERE taxonomy = %s", $wir_mittendrin_tax ) );
	foreach ( $wir_mittendrin_terms as $wir_mittendrin_term ) {
		// Taxonomie ist nicht registriert: direkt entfernen.
		$wpdb->delete( $wpdb->term_relationships, array( 'term_taxonomy_id' => (int) $wir_mittendrin_term ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	$wpdb->delete( $wpdb->term_taxonomy, array( 'taxonomy' => $wir_mittendrin_tax ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	delete_option( 'wir_mittendrin_terms_' . $wir_mittendrin_tax );
}
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}vw_event_occurrences" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.DirectDatabaseQuery.SchemaChange -- Deinstallation.
foreach ( wp_roles()->role_objects as $wir_mittendrin_role ) {
	foreach ( array_keys( $wir_mittendrin_role->capabilities ) as $wir_mittendrin_cap ) {
		if ( 'wir_mittendrin_manage_submissions' === $wir_mittendrin_cap || preg_match( '/_vw_(projects|events|people|partners|forms)$/', (string) $wir_mittendrin_cap ) ) {
			$wir_mittendrin_role->remove_cap( $wir_mittendrin_cap );
		}
	}
}
foreach ( array( 'wir_mittendrin_core_caps', 'wir_mittendrin_occurrences_schema', 'wir_mittendrin_modules_rewrite', 'wir_mittendrin_core_settings', 'wir_mittendrin_keyring', 'wir_mittendrin_kek', 'wir_mittendrin_form_secret', 'wir_mittendrin_form_mail_failed' ) as $wir_mittendrin_option ) {
	delete_option( $wir_mittendrin_option );
}
foreach ( array( 'wir_mittendrin_extend_occurrences', 'wir_mittendrin_form_retention', 'wir_mittendrin_form_reencrypt' ) as $wir_mittendrin_hook ) {
	wp_clear_scheduled_hook( $wir_mittendrin_hook );
}
