<?php
/**
 * Schlüsselbund für gespeicherte Formulardaten (ADR-017, E07).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms\Crypto;

defined( 'ABSPATH' ) || exit;

/**
 * Umschlagverschlüsselung: Daten werden mit einem Datenschlüssel (DEK, 256 Bit, XChaCha20-Poly1305)
 * verschlüsselt; die Datenschlüssel liegen mit dem Schlüssel-Verschlüsselungsschlüssel (KEK)
 * verpackt in der Option `wir_mittendrin_keyring`.
 *
 * - KEK aus der Konstante `WIR_MITTENDRIN_ENCRYPTION_KEY` (bzw. dem Filter
 *   `wir_mittendrin_encryption_key`), sonst aus einer eigenen Option (mit Warnung im Cockpit).
 *   Nie aus `wp_salt()`: Ein Wechsel der WordPress-Sicherheitsschlüssel macht nichts unlesbar.
 * - Ein Prüfwert erkennt einen falschen KEK; dann wird nichts gespeichert und nichts gelöscht.
 * - Wechsel des KEK: Der bisherige Schlüssel (Konstante `WIR_MITTENDRIN_ENCRYPTION_KEY_PREVIOUS`
 *   oder die Option) öffnet den Schlüsselbund, die Datenschlüssel werden neu verpackt.
 * - Wiederherstellung: Jeder Datenschlüssel wird zusätzlich für einen öffentlichen Schlüssel
 *   versiegelt (`crypto_box_seal`); der geheime Teil ist der Wiederherstellungsschlüssel, den
 *   nur die Administration hat. Er bleibt nach einer Rotation gültig.
 */
final class Keyring {

	public const OPTION    = 'wir_mittendrin_keyring';
	public const FALLBACK  = 'wir_mittendrin_kek';
	public const CONSTANT  = 'WIR_MITTENDRIN_ENCRYPTION_KEY';
	public const PREVIOUS  = 'WIR_MITTENDRIN_ENCRYPTION_KEY_PREVIOUS';
	public const SCHEMA    = 1;
	public const PREFIX    = 'wm1';
	private const CHECK    = 'wir-mittendrin-keyring-check';
	private const RECOVERY = 'WMR1-';

	/**
	 * Entsperrter KEK dieser Anfrage.
	 *
	 * @var string|null
	 */
	private static ?string $kek = null;

	/**
	 * Steht die Verschlüsselung zur Verfügung (sodium mit XChaCha20)?
	 */
	public static function supported(): bool {
		return function_exists( 'sodium_crypto_aead_xchacha20poly1305_ietf_encrypt' ) && function_exists( 'sodium_crypto_box_seal' );
	}

	/**
	 * Herkunft des KEK.
	 *
	 * @return string constant|option|none
	 */
	public static function source(): string {
		if ( ! self::supported() ) {
			return 'none';
		}
		return null !== self::configured_secret() ? 'constant' : 'option';
	}

	/**
	 * Status für Cockpit, Werkzeuge und WP-CLI.
	 *
	 * @return array{supported:bool,source:string,initialized:bool,unlocked:bool,active:string,keys:int,recovery:bool,rotation:array<string,mixed>|null}
	 */
	public static function status(): array {
		$data = self::data();
		return array(
			'supported'   => self::supported(),
			'source'      => self::source(),
			'initialized' => '' !== $data['check'],
			'unlocked'    => self::supported() && ( '' === $data['check'] || null !== self::unlock() ),
			'active'      => $data['active'],
			'keys'        => count( $data['keys'] ),
			'recovery'    => '' !== $data['recovery_pk'],
			'rotation'    => $data['rotation'],
		);
	}

	/**
	 * Daten verschlüsseln.
	 *
	 * @param string $plain Klartext.
	 * @param string $aad   Zusätzliche Daten (Formular- und Einsendungs-ID), werden mit geprüft.
	 * @return string|null Chiffrat `wm1:<key_id>:<base64>` oder null, wenn gesperrt.
	 */
	public static function encrypt( string $plain, string $aad ): ?string {
		$kek = self::unlock( true );
		if ( null === $kek ) {
			return null;
		}
		$data = self::data();
		$id   = $data['active'];
		$dek  = self::unwrap( $data['keys'][ $id ]['wrapped'] ?? '', $kek, $id );
		if ( null === $dek ) {
			return null;
		}
		$nonce  = random_bytes( SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES );
		$cipher = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt( $plain, $aad, $nonce, $dek );
		sodium_memzero( $dek );
		return self::PREFIX . ':' . $id . ':' . sodium_bin2base64( $nonce . $cipher, SODIUM_BASE64_VARIANT_ORIGINAL );
	}

	/**
	 * Daten entschlüsseln.
	 *
	 * @param string $blob Chiffrat.
	 * @param string $aad  Zusätzliche Daten wie beim Verschlüsseln.
	 * @return string|null Klartext oder null (gesperrt, falscher Schlüssel, verändert).
	 */
	public static function decrypt( string $blob, string $aad ): ?string {
		$parts = explode( ':', $blob, 3 );
		if ( 3 !== count( $parts ) || self::PREFIX !== $parts[0] ) {
			return null;
		}
		$kek = self::unlock();
		if ( null === $kek ) {
			return null;
		}
		$data = self::data();
		$dek  = self::unwrap( $data['keys'][ $parts[1] ]['wrapped'] ?? '', $kek, $parts[1] );
		$raw  = self::b64decode( $parts[2] );
		if ( null === $dek || null === $raw || strlen( $raw ) <= SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES ) {
			return null;
		}
		$nonce = substr( $raw, 0, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES );
		$plain = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt( substr( $raw, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES ), $aad, $nonce, $dek );
		sodium_memzero( $dek );
		return false === $plain ? null : $plain;
	}

	/**
	 * Schlüssel-ID eines Chiffrats.
	 *
	 * @param string $blob Chiffrat.
	 */
	public static function key_id( string $blob ): string {
		$parts = explode( ':', $blob, 3 );
		return 3 === count( $parts ) ? $parts[1] : '';
	}

	/**
	 * Aktiver Datenschlüssel (ID).
	 */
	public static function active(): string {
		return self::data()['active'];
	}

	/**
	 * Neuen Datenschlüssel anlegen und aktiv setzen. Vorhandene Daten verschlüsselt der
	 * Aufrufer stapelweise neu (`Submissions::reencrypt_batch()`); danach `prune()`.
	 *
	 * @return string|null Neue Schlüssel-ID oder null, wenn gesperrt.
	 */
	public static function rotate_dek(): ?string {
		$kek = self::unlock( true );
		if ( null === $kek ) {
			return null;
		}
		$data             = self::data();
		$old              = array_keys( $data['keys'] );
		$id               = self::add_key( $data, $kek );
		$data['rotation'] = array(
			'from'    => $old,
			'to'      => $id,
			'started' => time(),
			'done'    => 0,
		);
		self::save( $data );
		return $id;
	}

	/**
	 * Fortschritt der Rotation vermerken.
	 *
	 * @param int  $done     Anzahl neu verschlüsselter Einträge in diesem Stapel.
	 * @param bool $finished Keine Einträge mit altem Schlüssel mehr.
	 */
	public static function rotation_progress( int $done, bool $finished ): void {
		$data = self::data();
		if ( null === $data['rotation'] ) {
			return;
		}
		$data['rotation']['done'] = (int) $data['rotation']['done'] + $done;
		if ( $finished ) {
			$data['rotation'] = null;
		}
		self::save( $data );
	}

	/**
	 * Nicht mehr benutzte Datenschlüssel entfernen. Der aktive bleibt immer.
	 *
	 * @param string[] $used Schlüssel-IDs, die noch in Daten vorkommen.
	 * @return list<string> Entfernte IDs.
	 */
	public static function prune( array $used ): array {
		$data    = self::data();
		$removed = array();
		foreach ( array_keys( $data['keys'] ) as $id ) {
			if ( $id !== $data['active'] && ! in_array( $id, $used, true ) ) {
				unset( $data['keys'][ $id ] );
				$removed[] = (string) $id;
			}
		}
		if ( $removed ) {
			self::save( $data );
		}
		return $removed;
	}

	/**
	 * KEK wechseln: alle Datenschlüssel mit dem aktuellen KEK neu verpacken. Bei der Option wird
	 * dafür ein neuer Zufallsschlüssel erzeugt; bei der Konstante öffnet die bisherige Konstante
	 * (`…_PREVIOUS`) bzw. die Option den Schlüsselbund (siehe `unlock()`).
	 *
	 * @return bool Erfolg.
	 */
	public static function rotate_kek(): bool {
		$old = self::unlock();
		if ( null === $old ) {
			return false;
		}
		$data = self::data();
		$keys = array();
		foreach ( $data['keys'] as $id => $key ) {
			$raw = self::unwrap( $key['wrapped'], $old, (string) $id );
			if ( null === $raw ) {
				return false;
			}
			$keys[ $id ] = $raw;
		}
		if ( 'option' === self::source() ) {
			update_option( self::FALLBACK, sodium_bin2base64( random_bytes( SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES ), SODIUM_BASE64_VARIANT_ORIGINAL ), false );
		}
		$new = self::primary();
		if ( null === $new ) {
			return false;
		}
		self::rewrap( $data, $keys, $new );
		return true;
	}

	/**
	 * Wiederherstellungsschlüssel erzeugen (ersetzt einen vorhandenen). Einmalig anzeigen.
	 *
	 * @return string|null Schlüssel `WMR1-…` oder null, wenn gesperrt.
	 */
	public static function create_recovery_key(): ?string {
		$kek = self::unlock( true );
		if ( null === $kek ) {
			return null;
		}
		$pair   = sodium_crypto_box_keypair();
		$secret = sodium_crypto_box_secretkey( $pair );
		$public = sodium_crypto_box_publickey( $pair );
		$data   = self::data();
		foreach ( $data['keys'] as $id => $key ) {
			$raw = self::unwrap( $key['wrapped'], $kek, (string) $id );
			if ( null === $raw ) {
				return null;
			}
			$data['keys'][ $id ]['sealed'] = sodium_bin2base64( sodium_crypto_box_seal( $raw, $public ), SODIUM_BASE64_VARIANT_ORIGINAL );
		}
		$data['recovery_pk'] = sodium_bin2base64( $public, SODIUM_BASE64_VARIANT_ORIGINAL );
		self::save( $data );
		$out = self::RECOVERY . sodium_bin2base64( $secret . substr( sodium_crypto_generichash( $secret ), 0, 4 ), SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING );
		sodium_memzero( $secret );
		return $out;
	}

	/**
	 * Mit dem Wiederherstellungsschlüssel alle Datenschlüssel zurückholen und mit dem aktuellen
	 * KEK neu verpacken (z. B. nach Verlust der Konstante).
	 *
	 * @param string $recovery Wiederherstellungsschlüssel.
	 * @return int|\WP_Error Anzahl wiederhergestellter Datenschlüssel.
	 */
	public static function restore( string $recovery ) {
		$recovery = trim( $recovery );
		$raw      = 0 === strpos( $recovery, self::RECOVERY ) ? self::b64decode( substr( $recovery, strlen( self::RECOVERY ) ), SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING ) : null;
		if ( null === $raw || SODIUM_CRYPTO_BOX_SECRETKEYBYTES + 4 !== strlen( $raw ) ) {
			return new \WP_Error( 'wir_mittendrin_recovery_format', __( 'This is not a valid recovery key.', 'wir-mittendrin-core' ) );
		}
		$secret = substr( $raw, 0, SODIUM_CRYPTO_BOX_SECRETKEYBYTES );
		if ( ! hash_equals( substr( sodium_crypto_generichash( $secret ), 0, 4 ), substr( $raw, -4 ) ) ) {
			return new \WP_Error( 'wir_mittendrin_recovery_checksum', __( 'The recovery key contains a typing error (checksum does not match).', 'wir-mittendrin-core' ) );
		}
		$data   = self::data();
		$public = sodium_crypto_box_publickey_from_secretkey( $secret );
		if ( '' === $data['recovery_pk'] || ! hash_equals( (string) self::b64decode( $data['recovery_pk'] ), $public ) ) {
			return new \WP_Error( 'wir_mittendrin_recovery_mismatch', __( 'This recovery key does not belong to this website.', 'wir-mittendrin-core' ) );
		}
		$pair = sodium_crypto_box_keypair_from_secretkey_and_publickey( $secret, $public );
		$keys = array();
		foreach ( $data['keys'] as $id => $key ) {
			$sealed = self::b64decode( (string) ( $key['sealed'] ?? '' ) );
			$plain  = null === $sealed ? false : sodium_crypto_box_seal_open( $sealed, $pair );
			if ( false === $plain ) {
				return new \WP_Error( 'wir_mittendrin_recovery_key', __( 'A data key could not be recovered.', 'wir-mittendrin-core' ) );
			}
			$keys[ $id ] = $plain;
		}
		sodium_memzero( $secret );
		$kek = self::primary();
		if ( null === $kek ) {
			return new \WP_Error( 'wir_mittendrin_recovery_kek', __( 'No encryption key is available on this website.', 'wir-mittendrin-core' ) );
		}
		self::rewrap( $data, $keys, $kek );
		return count( $keys );
	}

	/**
	 * Neuen KEK als Zeile für die wp-config.php erzeugen (für WP-CLI und Werkzeuge).
	 */
	public static function generate_constant(): string {
		return "define( '" . self::CONSTANT . "', '" . sodium_bin2base64( random_bytes( SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES ), SODIUM_BASE64_VARIANT_ORIGINAL ) . "' );";
	}

	/**
	 * Zwischengespeicherten KEK verwerfen (Tests, nach Änderungen).
	 */
	public static function reset(): void {
		self::$kek = null;
	}

	/**
	 * KEK ermitteln, der den Schlüsselbund öffnet. Öffnet ein anderer als der aktuelle (bisherige
	 * Konstante, Option), werden die Datenschlüssel sofort mit dem aktuellen neu verpackt.
	 *
	 * @param bool $create Schlüsselbund anlegen, wenn noch keiner besteht.
	 * @return string|null KEK oder null (nicht verfügbar oder kein passender Schlüssel).
	 */
	private static function unlock( bool $create = false ): ?string {
		if ( null !== self::$kek ) {
			return self::$kek;
		}
		$primary = self::primary();
		if ( null === $primary ) {
			return null;
		}
		$data = self::data();
		if ( '' === $data['check'] ) {
			if ( ! $create ) {
				return null;
			}
			$data['check'] = self::wrap( self::CHECK, $primary, 'check' );
			self::add_key( $data, $primary );
			self::save( $data );
			self::$kek = $primary;
			return $primary;
		}
		if ( self::opens( $data, $primary ) ) {
			self::$kek = $primary;
			return $primary;
		}
		foreach ( self::other_candidates() as $candidate ) {
			if ( ! self::opens( $data, $candidate ) ) {
				continue;
			}
			$keys = array();
			foreach ( $data['keys'] as $id => $key ) {
				$keys[ $id ] = (string) self::unwrap( $key['wrapped'], $candidate, (string) $id );
			}
			self::rewrap( $data, $keys, $primary );
			if ( null !== self::configured_secret() ) {
				delete_option( self::FALLBACK );
			}
			self::$kek = $primary;
			return $primary;
		}
		return null;
	}

	/**
	 * Öffnet der Schlüssel den Prüfwert?
	 *
	 * @param array<string,mixed> $data Schlüsselbund.
	 * @param string              $kek  KEK.
	 */
	private static function opens( array $data, string $kek ): bool {
		return self::CHECK === self::unwrap( (string) $data['check'], $kek, 'check' );
	}

	/**
	 * Aktueller KEK (Konstante bzw. Filter, sonst Option; die Option wird bei Bedarf angelegt).
	 */
	private static function primary(): ?string {
		if ( ! self::supported() ) {
			return null;
		}
		$secret = self::configured_secret();
		if ( null !== $secret ) {
			return self::derive( $secret );
		}
		$stored = get_option( self::FALLBACK, '' );
		if ( ! is_string( $stored ) || '' === $stored ) {
			$stored = sodium_bin2base64( random_bytes( SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES ), SODIUM_BASE64_VARIANT_ORIGINAL );
			add_option( self::FALLBACK, $stored, '', false );
		}
		return self::derive( $stored );
	}

	/**
	 * Weitere Schlüssel, die den Schlüsselbund öffnen dürfen (bisherige Konstante, Option).
	 *
	 * @return list<string>
	 */
	private static function other_candidates(): array {
		$out = array();
		/**
		 * Bisheriger Schlüssel beim Wechsel (statt der Konstante WIR_MITTENDRIN_ENCRYPTION_KEY_PREVIOUS).
		 *
		 * @param string|null $previous Wert der Konstante oder null.
		 */
		$previous = apply_filters( 'wir_mittendrin_encryption_key_previous', defined( self::PREVIOUS ) ? (string) constant( self::PREVIOUS ) : null );
		if ( is_string( $previous ) && '' !== $previous ) {
			$out[] = self::derive( $previous );
		}
		$stored = get_option( self::FALLBACK, '' );
		if ( null !== self::configured_secret() && is_string( $stored ) && '' !== $stored ) {
			$out[] = self::derive( $stored );
		}
		return $out;
	}

	/**
	 * Konfigurierter Schlüssel (Konstante oder Filter).
	 */
	private static function configured_secret(): ?string {
		/**
		 * Schlüssel für die Verschlüsselung der Einsendungen (statt der Konstante WIR_MITTENDRIN_ENCRYPTION_KEY).
		 *
		 * @param string|null $secret Wert der Konstante oder null.
		 */
		$secret = apply_filters( 'wir_mittendrin_encryption_key', defined( self::CONSTANT ) ? (string) constant( self::CONSTANT ) : null );
		return is_string( $secret ) && '' !== $secret ? $secret : null;
	}

	/**
	 * 32-Byte-Schlüssel aus dem konfigurierten Wert: Base64 mit 32 Byte direkt, sonst über
	 * BLAKE2b abgeleitet (für zufällige Zeichenketten; erzeugt am besten mit `generate_constant()`).
	 *
	 * @param string $secret Wert.
	 */
	private static function derive( string $secret ): string {
		$raw = self::b64decode( $secret );
		if ( null !== $raw && SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES === strlen( $raw ) ) {
			return $raw;
		}
		return sodium_crypto_generichash( 'wir-mittendrin-kek|' . $secret, '', SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES );
	}

	/**
	 * Datenschlüssel anlegen und aktiv setzen (ohne Speichern).
	 *
	 * @param array<string,mixed> $data Schlüsselbund (wird geändert).
	 * @param string              $kek  KEK.
	 */
	private static function add_key( array &$data, string $kek ): string {
		$max = 0;
		foreach ( array_keys( $data['keys'] ) as $id ) {
			$max = max( $max, (int) substr( (string) $id, 1 ) );
		}
		$id     = 'd' . ( $max + 1 );
		$raw    = random_bytes( SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES );
		$key    = array(
			'wrapped' => self::wrap( $raw, $kek, $id ),
			'sealed'  => '',
			'created' => time(),
		);
		$public = '' === $data['recovery_pk'] ? null : self::b64decode( $data['recovery_pk'] );
		if ( null !== $public ) {
			$key['sealed'] = sodium_bin2base64( sodium_crypto_box_seal( $raw, $public ), SODIUM_BASE64_VARIANT_ORIGINAL );
		}
		sodium_memzero( $raw );
		$data['keys'][ $id ] = $key;
		$data['active']      = $id;
		return $id;
	}

	/**
	 * Alle Datenschlüssel mit einem KEK neu verpacken und speichern.
	 *
	 * @param array<string,mixed>  $data Schlüsselbund.
	 * @param array<string,string> $keys Datenschlüssel im Klartext.
	 * @param string               $kek  Neuer KEK.
	 */
	private static function rewrap( array $data, array $keys, string $kek ): void {
		foreach ( $keys as $id => $raw ) {
			$data['keys'][ $id ]['wrapped'] = self::wrap( $raw, $kek, (string) $id );
		}
		$data['check'] = self::wrap( self::CHECK, $kek, 'check' );
		self::save( $data );
		self::$kek = $kek;
	}

	/**
	 * Mit dem KEK verpacken.
	 *
	 * @param string $plain Klartext.
	 * @param string $kek   KEK.
	 * @param string $id    Zweck (Schlüssel-ID), geht als AAD ein.
	 */
	private static function wrap( string $plain, string $kek, string $id ): string {
		$nonce = random_bytes( SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES );
		return sodium_bin2base64( $nonce . sodium_crypto_aead_xchacha20poly1305_ietf_encrypt( $plain, 'kek:' . $id, $nonce, $kek ), SODIUM_BASE64_VARIANT_ORIGINAL );
	}

	/**
	 * Mit dem KEK entpacken.
	 *
	 * @param string $wrapped Verpackt (Base64).
	 * @param string $kek     KEK.
	 * @param string $id      Zweck (Schlüssel-ID).
	 */
	private static function unwrap( string $wrapped, string $kek, string $id ): ?string {
		$raw = self::b64decode( $wrapped );
		if ( null === $raw || strlen( $raw ) <= SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES ) {
			return null;
		}
		$plain = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt( substr( $raw, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES ), 'kek:' . $id, substr( $raw, 0, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES ), $kek );
		return false === $plain ? null : $plain;
	}

	/**
	 * Base64 lesen, ohne Ausnahme bei ungültigen Zeichen.
	 *
	 * @param string $value   Base64.
	 * @param int    $variant Variante.
	 */
	private static function b64decode( string $value, int $variant = SODIUM_BASE64_VARIANT_ORIGINAL ): ?string {
		if ( '' === $value ) {
			return null;
		}
		try {
			return sodium_base642bin( $value, $variant );
		} catch ( \SodiumException $e ) {
			return null;
		}
	}

	/**
	 * Schlüsselbund lesen.
	 *
	 * @return array{schema:int,check:string,active:string,keys:array<string,array{wrapped:string,sealed:string,created:int}>,recovery_pk:string,rotation:array<string,mixed>|null}
	 */
	private static function data(): array {
		$data = get_option( self::OPTION, array() );
		$data = is_array( $data ) ? $data : array();
		return array(
			'schema'      => (int) ( $data['schema'] ?? self::SCHEMA ),
			'check'       => (string) ( $data['check'] ?? '' ),
			'active'      => (string) ( $data['active'] ?? '' ),
			'keys'        => is_array( $data['keys'] ?? null ) ? $data['keys'] : array(),
			'recovery_pk' => (string) ( $data['recovery_pk'] ?? '' ),
			'rotation'    => is_array( $data['rotation'] ?? null ) ? $data['rotation'] : null,
		);
	}

	/**
	 * Schlüsselbund speichern (nicht automatisch geladen).
	 *
	 * @param array<string,mixed> $data Schlüsselbund.
	 */
	private static function save( array $data ): void {
		$data['schema'] = self::SCHEMA;
		if ( false === get_option( self::OPTION, false ) ) {
			add_option( self::OPTION, $data, '', false );
			return;
		}
		update_option( self::OPTION, $data, false );
	}
}
