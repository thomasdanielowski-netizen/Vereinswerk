<?php
/**
 * Deinstallation: Es werden **keine** Inhalte oder Einstellungen gelöscht, solange
 * der Administrator das nicht ausdrücklich gewählt hat (Plan §7, Option
 * `wir_mittendrin_delete_data_on_uninstall`, Oberfläche folgt in Phase 4).
 *
 * @package WirMittendrinCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( true !== get_option( 'wir_mittendrin_delete_data_on_uninstall', false ) ) {
	return;
}
// Phase 6: gezieltes Löschen der Plugin-Daten nach ausdrücklicher Bestätigung.
