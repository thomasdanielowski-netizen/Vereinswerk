<?php
/**
 * Weiche Sperre: zeigt, wer gerade denselben Bereich bearbeitet (Q3.05, ADR-022).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Über die WordPress-Heartbeat-API meldet die App den geöffneten Bildschirm. Andere Personen auf
 * demselben Bildschirm sehen einen Hinweis. Es wird nichts gesperrt: Konflikte beim Speichern
 * fängt die ETag-Prüfung ab (409 mit Zusammenführungsangebot).
 */
final class EditingLock {

	public const KEY     = 'wir_mittendrin_editing';
	public const TIMEOUT = 75;

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'heartbeat_received', array( self::class, 'received' ), 10, 2 );
	}

	/**
	 * Heartbeat verarbeiten.
	 *
	 * @param array<string,mixed> $response Antwort.
	 * @param array<string,mixed> $data     Gesendete Daten.
	 * @return array<string,mixed>
	 */
	public static function received( array $response, array $data ): array {
		if ( ! isset( $data[ self::KEY ] ) || ! Capabilities::can( 'overview' ) ) {
			return $response;
		}
		$screen                = sanitize_key( (string) $data[ self::KEY ] );
		$response[ self::KEY ] = '' === $screen ? array() : self::touch( $screen, get_current_user_id() );
		return $response;
	}

	/**
	 * Anwesenheit vermerken und andere Personen auf dem Bildschirm zurückgeben.
	 *
	 * @param string $screen  Bildschirm (z. B. gestalten-farben).
	 * @param int    $user_id Benutzer.
	 * @return array<int,array{name: string, since: int}>
	 */
	public static function touch( string $screen, int $user_id ): array {
		$key                 = self::KEY . '_' . md5( $screen );
		$now                 = time();
		$present             = get_transient( $key );
		$present             = is_array( $present ) ? $present : array();
		$present             = array_filter( $present, static fn( $time ): bool => is_int( $time ) && $now - $time < self::TIMEOUT );
		$present[ $user_id ] = $now;
		set_transient( $key, $present, self::TIMEOUT );
		$others = array();
		foreach ( $present as $other => $time ) {
			if ( (int) $other === $user_id ) {
				continue;
			}
			$user = get_userdata( (int) $other );
			if ( $user ) {
				$others[] = array(
					'name'  => (string) $user->display_name,
					'since' => (int) $time,
				);
			}
		}
		return $others;
	}
}
