<?php
/**
 * Deinstallation: Es werden **keine** Inhalte oder Einstellungen gelöscht, solange
 * der Administrator das nicht ausdrücklich gewählt hat (Plan §7, Option
 * `vereinswerk_delete_data_on_uninstall`, Oberfläche folgt in Phase 4).
 *
 * @package VereinswerkCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( true !== get_option( 'vereinswerk_delete_data_on_uninstall', false ) ) {
	return;
}
// Phase 6: gezieltes Löschen der Plugin-Daten nach ausdrücklicher Bestätigung.
