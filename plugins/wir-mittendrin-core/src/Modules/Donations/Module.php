<?php
/**
 * Modul Spenden (A23, ADR-008, ADR-015).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Donations;

use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Spendenbox mit Bankverbindung aus den Vereinsdaten, „IBAN kopieren“, Überweisungs-QR-Code,
 * Beispielbeträgen als Hinweis, PayPal und Spendenplattformen als Links. Das Plugin verarbeitet
 * **keine** Zahlungsdaten (A23.16); externe Spendenlösungen binden sich über den Filter
 * `wir_mittendrin_donation_providers` ein.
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
		return array( 'donation' );
	}

	/**
	 * Start.
	 */
	public static function boot(): void {
	}
}
