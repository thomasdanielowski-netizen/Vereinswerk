<?php
/**
 * Konflikt beim optimistischen Sperren (ADR-022).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Wird geworfen, wenn sich der gespeicherte Stand seit dem Lesen geändert hat.
 */
final class ConflictException extends \RuntimeException {

	/**
	 * Konstruktor.
	 *
	 * @param string              $current_etag Aktueller Stand.
	 * @param int                 $changed_by   Benutzer-ID der letzten Änderung (0 = unbekannt).
	 * @param string              $changed_at   Zeitpunkt der letzten Änderung (GMT, MySQL-Format).
	 * @param array<string,mixed> $changes      Werte, die die Gegenseite geändert hat.
	 * @param string              $reason       Art des Konflikts (stale, base-changed).
	 */
	public function __construct(
		public readonly string $current_etag,
		public readonly int $changed_by,
		public readonly string $changed_at,
		public readonly array $changes,
		public readonly string $reason = 'stale'
	) {
		parent::__construct( 'The settings were changed by someone else in the meantime.' );
	}
}
