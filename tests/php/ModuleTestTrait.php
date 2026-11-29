<?php
/**
 * Hilfe für Tests der Inhaltsmodule: Die WordPress-Testsuite entfernt nach jedem Test alle
 * registrierten Metadaten. Vor jedem Test werden die Module deshalb wieder registriert (wie
 * beim Start von WordPress).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\ModuleRegistry;

trait ModuleTestTrait {

	/**
	 * Module neu registrieren, falls die Testsuite sie entfernt hat.
	 */
	protected function boot_modules(): void {
		// Die Testsuite meldet nach jedem Test alle Metadaten ab (unregister_all_meta_keys) und
		// löscht nach jeder Testklasse alle Begriffe (_delete_all_data); die Kennung der festen
		// Begriffe bleibt dabei stehen.
		if ( ! term_exists( 'laufend', 'vw_project_status' ) ) {
			foreach ( array( 'vw_project_status', 'vw_person_group' ) as $taxonomy ) {
				delete_option( 'wir_mittendrin_terms_' . $taxonomy );
			}
		} elseif ( post_type_exists( 'vw_project' ) && registered_meta_key_exists( 'post', 'wm_start', 'vw_event' ) && registered_meta_key_exists( 'post', 'wm_recipients', 'vw_form' ) ) {
			return;
		}
		foreach ( ModuleRegistry::active() as $class ) {
			call_user_func( array( $class, 'boot' ) );
		}
		// REST-Routen der neu registrierten Typen.
		$GLOBALS['wp_rest_server'] = null;
	}
}
