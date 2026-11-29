<?php
/**
 * Schutz vor Spam und Missbrauch ohne externe Dienste (A25.24–26, A25.34, A25.35).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

defined( 'ABSPATH' ) || exit;

/**
 * Honeypot, Token (Gültigkeit, einmalige Verwendung), Mindestausfüllzeit, Herkunft der Anfrage,
 * Rate Limit je Formular und gehashter IP sowie optional Proof-of-Work. IP-Adressen werden nie
 * gespeichert, nur ein täglich wechselnder HMAC. Weitere Prüfungen über den Filter
 * `wir_mittendrin_form_spam_checks`.
 */
final class Guard {

	public const HONEYPOT  = 'wm_website';
	public const MIN_TIME  = 3;
	public const WINDOW    = 10 * MINUTE_IN_SECONDS;
	public const SITE_RATE = 30;

	/**
	 * Anfrage prüfen.
	 *
	 * @param int                 $form_id Formular.
	 * @param array<string,mixed> $post    Formulardaten (`$_POST`, ungefiltert).
	 * @param array<string,mixed> $server  Server-Angaben (`$_SERVER`).
	 * @param int|null            $now     Zeitpunkt (Tests).
	 * @return array{ok:bool,code:string,silent:bool,token:array<string,mixed>}
	 */
	public static function check( int $form_id, array $post, array $server, ?int $now = null ): array {
		$now   = $now ?? time();
		$token = Token::verify( (string) ( $post['wm_token'] ?? '' ), $form_id, $now );
		$fail  = static fn( string $code, bool $silent = false ): array => array(
			'ok'     => false,
			'code'   => $code,
			'silent' => $silent,
			'token'  => $token,
		);

		// Ausgefülltes unsichtbares Feld: Für Bots sieht es wie ein Erfolg aus.
		if ( '' !== trim( (string) ( $post[ self::HONEYPOT ] ?? '' ) ) ) {
			return $fail( 'honeypot', true );
		}
		if ( ! self::same_origin( $server ) ) {
			return $fail( 'origin' );
		}
		if ( ! $token['valid'] ) {
			return $fail( 'expired' === $token['reason'] || 'reused' === $token['reason'] ? 'expired' : 'token' );
		}
		if ( $token['fresh'] && $now - (int) $token['issued'] < self::MIN_TIME ) {
			return $fail( 'too_fast' );
		}
		$bits = Settings::pow_bits();
		$pow  = (string) ( $post['wm_pow'] ?? '' );
		// Ohne JavaScript fehlt die Lösung; dann gelten nur die übrigen Prüfungen (Freigabe 13).
		if ( $bits > 0 && '' !== $pow && ! self::pow_valid( (string) ( $post['wm_token'] ?? '' ), $pow, $bits ) ) {
			return $fail( 'pow' );
		}
		if ( ! self::within_rate( $form_id, $server, $now ) ) {
			return $fail( 'rate' );
		}
		/**
		 * Weitere Spamprüfungen (z. B. ein eigener Dienst). Ein `WP_Error` lehnt die Einsendung ab.
		 *
		 * @param true|\WP_Error      $result  Ergebnis bisher.
		 * @param int                 $form_id Formular.
		 * @param array<string,mixed> $post    Formulardaten.
		 */
		$extra = apply_filters( 'wir_mittendrin_form_spam_checks', true, $form_id, $post );
		if ( is_wp_error( $extra ) ) {
			return $fail( 'filter' );
		}
		return array(
			'ok'     => true,
			'code'   => '',
			'silent' => false,
			'token'  => $token,
		);
	}

	/**
	 * Einsendung zählen (nach erfolgreicher Prüfung).
	 *
	 * @param int                 $form_id Formular.
	 * @param array<string,mixed> $server  Server-Angaben.
	 * @param int|null            $now     Zeitpunkt.
	 */
	public static function count( int $form_id, array $server, ?int $now = null ): void {
		$now = $now ?? time();
		foreach ( self::rate_keys( $form_id, $server, $now ) as $key ) {
			$hits   = get_transient( $key );
			$hits   = is_array( $hits ) ? $hits : array();
			$hits[] = $now;
			set_transient( $key, array_values( array_filter( $hits, static fn( $t ): bool => $now - (int) $t < self::WINDOW ) ), self::WINDOW );
		}
	}

	/**
	 * Verständliche Meldung zu einem Ablehnungsgrund.
	 *
	 * @param string $code Grund.
	 */
	public static function message( string $code ): string {
		switch ( $code ) {
			case 'expired':
			case 'token':
				return __( 'The form was open for a long time. Your entries are still here – please send the form again.', 'wir-mittendrin-core' );
			case 'too_fast':
				return __( 'That was very fast. Please check your entries and send the form again.', 'wir-mittendrin-core' );
			case 'rate':
				return __( 'Many messages have been sent from your connection in a short time. Please try again in a few minutes.', 'wir-mittendrin-core' );
			case 'pow':
				return __( 'The automatic spam check in your browser did not finish. Please send the form again.', 'wir-mittendrin-core' );
			case 'origin':
				return __( 'The form could not be sent from this address. Please open the page again and send the form from there.', 'wir-mittendrin-core' );
			default:
				return __( 'The message could not be accepted. Please try again later.', 'wir-mittendrin-core' );
		}
	}

	/**
	 * Proof-of-Work prüfen: SHA-256( Token + ":" + Lösung ) beginnt mit `$bits` Null-Bits.
	 *
	 * @param string $token    Token.
	 * @param string $solution Lösung (Zahl).
	 * @param int    $bits     Schwierigkeit.
	 */
	public static function pow_valid( string $token, string $solution, int $bits ): bool {
		if ( 1 !== preg_match( '/^\d{1,12}$/', $solution ) ) {
			return false;
		}
		$hash = hash( 'sha256', $token . ':' . $solution, true );
		$full = intdiv( $bits, 8 );
		for ( $i = 0; $i < $full; $i++ ) {
			if ( "\0" !== $hash[ $i ] ) {
				return false;
			}
		}
		$rest = $bits % 8;
		return 0 === $rest || 0 === ( ord( $hash[ $full ] ) >> ( 8 - $rest ) );
	}

	/**
	 * Stammt die Anfrage von dieser Webseite? Fehlen Origin und Referer (Datenschutz-Einstellungen
	 * im Browser), wird nicht abgelehnt.
	 *
	 * @param array<string,mixed> $server Server-Angaben.
	 */
	public static function same_origin( array $server ): bool {
		$home   = wp_parse_url( home_url() );
		$host   = strtolower( (string) ( $home['host'] ?? '' ) );
		$source = (string) ( $server['HTTP_ORIGIN'] ?? '' );
		if ( '' === $source || 'null' === $source ) {
			$source = (string) ( $server['HTTP_REFERER'] ?? '' );
		}
		if ( '' === $source ) {
			return true;
		}
		$parts = wp_parse_url( $source );
		return is_array( $parts ) && strtolower( (string) ( $parts['host'] ?? '' ) ) === $host;
	}

	/**
	 * Unter dem Rate Limit?
	 *
	 * @param int                 $form_id Formular.
	 * @param array<string,mixed> $server  Server-Angaben.
	 * @param int                 $now     Zeitpunkt.
	 */
	private static function within_rate( int $form_id, array $server, int $now ): bool {
		$limits = array( max( 1, (int) Settings::get( 'rate_limit' ) ), self::SITE_RATE );
		foreach ( self::rate_keys( $form_id, $server, $now ) as $i => $key ) {
			$hits = get_transient( $key );
			$hits = is_array( $hits ) ? array_filter( $hits, static fn( $t ): bool => $now - (int) $t < self::WINDOW ) : array();
			if ( count( $hits ) >= $limits[ $i ] ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Schlüssel für das Rate Limit: je Formular und für die ganze Webseite, aus einem täglich
	 * wechselnden HMAC der IP-Adresse (keine Speicherung der Adresse).
	 *
	 * @param int                 $form_id Formular.
	 * @param array<string,mixed> $server  Server-Angaben.
	 * @param int                 $now     Zeitpunkt.
	 * @return list<string>
	 */
	private static function rate_keys( int $form_id, array $server, int $now ): array {
		/**
		 * IP-Adresse für das Rate Limit (z. B. hinter einem Proxy aus einem vertrauenswürdigen Header).
		 *
		 * @param string $ip Adresse aus REMOTE_ADDR.
		 */
		$ip   = (string) apply_filters( 'wir_mittendrin_form_client_ip', (string) ( $server['REMOTE_ADDR'] ?? '' ) );
		$hash = substr( hash_hmac( 'sha256', $ip . '|' . gmdate( 'Y-m-d', $now ), Token::secret() ), 0, 24 );
		return array( 'wm_form_rate_' . $form_id . '_' . $hash, 'wm_form_rate_site_' . $hash );
	}
}
