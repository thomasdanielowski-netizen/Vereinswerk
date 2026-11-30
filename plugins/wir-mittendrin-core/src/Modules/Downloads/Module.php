<?php
/**
 * Modul Downloads (A26, A03.35).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Downloads;

use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Der Block `wir-mittendrin/downloads` (Phase 5b) hängt am Modulschalter. Ohne Modul bleibt die
 * gespeicherte Linkliste lesbar (ADR-031); die Angaben aus der Mediathek entfallen.
 */
final class Module implements ModuleInterface {

	/**
	 * Start (keine eigenen Inhaltstypen).
	 */
	public static function boot(): void {}

	/**
	 * Blöcke.
	 *
	 * @return list<string>
	 */
	public static function blocks(): array {
		return array( 'downloads' );
	}

	/**
	 * Inhaltstypen.
	 *
	 * @return list<string>
	 */
	public static function post_types(): array {
		return array();
	}
}
