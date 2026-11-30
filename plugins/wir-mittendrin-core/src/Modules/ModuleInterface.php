<?php
/**
 * Schnittstelle der Inhaltsmodule (ADR-034).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Ein Modul registriert beim Start (init, Priorität 5) seine Inhaltstypen, Taxonomien,
 * Metadaten und Hooks. Es wird nur geladen, wenn es eingeschaltet ist.
 */
interface ModuleInterface {

	/**
	 * Hooks und Registrierungen des Moduls.
	 */
	public static function boot(): void;

	/**
	 * Eigene Blöcke des Moduls (Namen ohne Präfix, z. B. `progress`).
	 *
	 * @return list<string>
	 */
	public static function blocks(): array;

	/**
	 * Inhaltstypen des Moduls (für Rechte und Fallback-Templates).
	 *
	 * @return list<string>
	 */
	public static function post_types(): array;
}
