<?php
/**
 * Modul Mitgliedschaft (A24.10–13).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Membership;

use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Mitgliedschaftsanfrage (unverbindlich) und Beitrittsantrag (verbindlich) sind Formulararten
 * des Formularmoduls; dieses Modul schaltet sie frei. Mitgliedsarten und Beiträge stehen als
 * Vorlagen bereit (Phase 5). Eine Mitgliederverwaltung, SEPA oder Beitragseinzug gibt es bewusst
 * nicht (Plan §3); spezialisierte Plugins übernehmen über `wir_mittendrin_membership_providers`.
 */
final class Module implements ModuleInterface {

	/**
	 * Inhaltstypen.
	 *
	 * @return list<string>
	 */
	public static function post_types(): array {
		return array();
	}

	/**
	 * Blöcke.
	 *
	 * @return list<string>
	 */
	public static function blocks(): array {
		return array();
	}

	/**
	 * Start.
	 */
	public static function boot(): void {
	}
}
