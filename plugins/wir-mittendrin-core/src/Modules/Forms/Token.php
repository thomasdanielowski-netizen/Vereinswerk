<?php
/**
 * Cachefeste Formular-Token (Plan §13.3, A25.25).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

defined( 'ABSPATH' ) || exit;

/**
 * HMAC-signierte Zeit-Token statt Nonces: WordPress-Nonces hängen an der Sitzung und laufen in
 * gecachten Seiten ab. Zwei Arten:
 *
 * - **Seiten-Token** (in der HTML-Ausgabe, auch aus dem Seiten-Cache): 7 Tage gültig, für alle
 *   Besucher gleich, daher mehrfach verwendbar. Schutz zusätzlich durch Honeypot, Rate Limit
 *   und Herkunftsprüfung.
 * - **Frisches Token** (per JavaScript aus einer ungecachten REST-Route): 2 Stunden gültig,
 *   einmal verwendbar; trägt den Zeitpunkt des ersten Eingebens (Mindestausfüllzeit).
 *
 * Das Geheimnis liegt in einer eigenen Option, nicht in `wp_salt()`.
 */
final class Token {

	public const SECRET    = 'wir_mittendrin_form_secret';
	public const PAGE_TTL  = 7 * DAY_IN_SECONDS;
	public const FRESH_TTL = 2 * HOUR_IN_SECONDS;

	/**
	 * Geheimnis (32 Byte), bei Bedarf angelegt.
	 */
	public static function secret(): string {
		$stored = get_option( self::SECRET, '' );
		if ( ! is_string( $stored ) || 64 !== strlen( $stored ) ) {
			$stored = bin2hex( random_bytes( 32 ) );
			update_option( self::SECRET, $stored, true );
		}
		return (string) hex2bin( $stored );
	}

	/**
	 * Token ausstellen.
	 *
	 * @param int      $form_id Formular.
	 * @param bool     $fresh   Frisches, einmaliges Token.
	 * @param int|null $now     Zeitpunkt (Tests).
	 */
	public static function issue( int $form_id, bool $fresh = false, ?int $now = null ): string {
		$now = $now ?? time();
		// Seiten-Token je Stunde gleich, damit gecachte und frisch erzeugte Seiten übereinstimmen.
		$issued  = $fresh ? $now : $now - ( $now % HOUR_IN_SECONDS );
		$nonce   = $fresh ? bin2hex( random_bytes( 8 ) ) : '0';
		$payload = 'v1.' . $form_id . '.' . $issued . '.' . $nonce;
		return $payload . '.' . self::sign( $payload );
	}

	/**
	 * Token prüfen.
	 *
	 * @param string   $token   Token.
	 * @param int      $form_id Erwartetes Formular.
	 * @param int|null $now     Zeitpunkt (Tests).
	 * @return array{valid:bool,reason:string,issued:int,fresh:bool,nonce:string}
	 */
	public static function verify( string $token, int $form_id, ?int $now = null ): array {
		$now    = $now ?? time();
		$result = array(
			'valid'  => false,
			'reason' => 'invalid',
			'issued' => 0,
			'fresh'  => false,
			'nonce'  => '',
		);
		$parts  = explode( '.', $token );
		if ( 5 !== count( $parts ) || 'v1' !== $parts[0] ) {
			return $result;
		}
		$payload = implode( '.', array_slice( $parts, 0, 4 ) );
		if ( ! hash_equals( self::sign( $payload ), $parts[4] ) || (string) $form_id !== $parts[1] ) {
			return $result;
		}
		$issued           = (int) $parts[2];
		$fresh            = '0' !== $parts[3];
		$result['issued'] = $issued;
		$result['fresh']  = $fresh;
		$result['nonce']  = $fresh ? $parts[3] : '';
		$ttl              = $fresh ? self::FRESH_TTL : self::PAGE_TTL;
		if ( $issued > $now + 60 || $now - $issued > $ttl ) {
			$result['reason'] = 'expired';
			return $result;
		}
		if ( $fresh && false !== get_transient( self::used_key( $parts[3] ) ) ) {
			$result['reason'] = 'reused';
			return $result;
		}
		$result['valid']  = true;
		$result['reason'] = '';
		return $result;
	}

	/**
	 * Frisches Token als verbraucht vermerken.
	 *
	 * @param string $nonce Zufallsteil des Tokens.
	 */
	public static function consume( string $nonce ): void {
		if ( '' !== $nonce ) {
			set_transient( self::used_key( $nonce ), 1, self::FRESH_TTL + 60 );
		}
	}

	/**
	 * Signatur.
	 *
	 * @param string $payload Inhalt.
	 */
	private static function sign( string $payload ): string {
		return substr( hash_hmac( 'sha256', $payload, self::secret() ), 0, 32 );
	}

	/**
	 * Transient-Name eines verbrauchten Tokens.
	 *
	 * @param string $nonce Zufallsteil.
	 */
	private static function used_key( string $nonce ): string {
		return 'wm_form_used_' . preg_replace( '/[^a-f0-9]/', '', $nonce );
	}
}
