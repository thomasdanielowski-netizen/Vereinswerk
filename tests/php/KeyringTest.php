<?php
/**
 * Schlüsselbund der Formulardaten (T-UNIT-CRYPTO-KEYRING, ADR-017, E07).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Forms\Crypto\Keyring;

/**
 * Ver- und Entschlüsselung, Prüfwert, KEK- und DEK-Wechsel, Wiederherstellung, Salt-Wechsel.
 */
class KeyringTest extends WP_UnitTestCase {

	/**
	 * Konfigurierter Schlüssel für den Filter.
	 *
	 * @var string|null
	 */
	private ?string $secret = null;

	/**
	 * Bisheriger Schlüssel für den Filter.
	 *
	 * @var string|null
	 */
	private ?string $previous = null;

	public function set_up(): void {
		parent::set_up();
		delete_option( Keyring::OPTION );
		delete_option( Keyring::FALLBACK );
		Keyring::reset();
		add_filter( 'wir_mittendrin_encryption_key', fn() => $this->secret );
		add_filter( 'wir_mittendrin_encryption_key_previous', fn() => $this->previous );
	}

	public function tear_down(): void {
		Keyring::reset();
		parent::tear_down();
	}

	/**
	 * Neuer Zufallsschlüssel als Base64.
	 */
	private function key(): string {
		return sodium_bin2base64( random_bytes( 32 ), SODIUM_BASE64_VARIANT_ORIGINAL );
	}

	public function test_round_trip_with_fallback_option(): void {
		$this->assertSame( 'option', Keyring::source() );
		$blob = Keyring::encrypt( 'Hallo Verein', 'form:1|sub:2' );
		$this->assertIsString( $blob );
		$this->assertStringStartsWith( 'wm1:d1:', $blob );
		$this->assertStringNotContainsString( 'Hallo', $blob );
		Keyring::reset();
		$this->assertSame( 'Hallo Verein', Keyring::decrypt( $blob, 'form:1|sub:2' ) );
		$this->assertNotEmpty( get_option( Keyring::FALLBACK ) );
		$status = Keyring::status();
		$this->assertTrue( $status['initialized'] );
		$this->assertTrue( $status['unlocked'] );
		$this->assertSame( 'd1', $status['active'] );
	}

	public function test_additional_data_and_tampering_are_detected(): void {
		$blob = (string) Keyring::encrypt( 'geheim', 'form:1|sub:2' );
		$this->assertNull( Keyring::decrypt( $blob, 'form:1|sub:3' ), 'Andere Einsendungs-ID darf nicht entschlüsseln' );
		$parts    = explode( ':', $blob, 3 );
		$raw      = sodium_base642bin( $parts[2], SODIUM_BASE64_VARIANT_ORIGINAL );
		$raw[30]  = chr( ord( $raw[30] ) ^ 1 );
		$tampered = $parts[0] . ':' . $parts[1] . ':' . sodium_bin2base64( $raw, SODIUM_BASE64_VARIANT_ORIGINAL );
		$this->assertNull( Keyring::decrypt( $tampered, 'form:1|sub:2' ) );
		$this->assertNull( Keyring::decrypt( 'kaputt', 'x' ) );
		$this->assertNull( Keyring::decrypt( 'wm1:d9:' . $parts[2], 'form:1|sub:2' ), 'Unbekannter Schlüssel' );
		$this->assertNull( Keyring::decrypt( 'wm1:d1:@@@', 'form:1|sub:2' ) );
	}

	public function test_wrong_kek_locks_without_deleting(): void {
		$this->secret = $this->key();
		$blob         = (string) Keyring::encrypt( 'Daten', 'a' );
		$before       = get_option( Keyring::OPTION );
		Keyring::reset();
		$this->secret = $this->key();
		$this->assertNull( Keyring::encrypt( 'neu', 'a' ), 'Mit falschem Schlüssel wird nichts gespeichert' );
		$this->assertNull( Keyring::decrypt( $blob, 'a' ) );
		$this->assertFalse( Keyring::status()['unlocked'] );
		$this->assertSame( $before, get_option( Keyring::OPTION ), 'Schlüsselbund bleibt unverändert' );
	}

	public function test_wordpress_salt_change_keeps_data_readable(): void {
		$blob = (string) Keyring::encrypt( 'Daten', 'a' );
		add_filter( 'salt', static fn() => 'ganz-anderer-salt' );
		Keyring::reset();
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ) );
	}

	public function test_moving_from_option_to_constant_rewraps(): void {
		$blob = (string) Keyring::encrypt( 'Daten', 'a' );
		Keyring::reset();
		$this->secret = $this->key();
		$this->assertSame( 'constant', Keyring::source() );
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ) );
		$this->assertFalse( get_option( Keyring::FALLBACK ), 'Option entfällt nach dem Umzug' );
		Keyring::reset();
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ) );
	}

	public function test_kek_change_with_previous_constant(): void {
		$old          = $this->key();
		$this->secret = $old;
		$blob         = (string) Keyring::encrypt( 'Daten', 'a' );
		Keyring::reset();
		$this->secret   = $this->key();
		$this->previous = $old;
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ) );
		Keyring::reset();
		$this->previous = null;
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ), 'Nach dem Wechsel genügt der neue Schlüssel' );
	}

	public function test_kek_rotation_with_option(): void {
		$blob = (string) Keyring::encrypt( 'Daten', 'a' );
		$old  = get_option( Keyring::FALLBACK );
		$this->assertTrue( Keyring::rotate_kek() );
		$this->assertNotSame( $old, get_option( Keyring::FALLBACK ) );
		Keyring::reset();
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ) );
	}

	public function test_dek_rotation_and_prune(): void {
		$old = (string) Keyring::encrypt( 'alt', 'a' );
		$this->assertSame( 'd2', Keyring::rotate_dek() );
		$this->assertSame( 'd2', Keyring::active() );
		$new = (string) Keyring::encrypt( 'neu', 'b' );
		$this->assertSame( 'd2', Keyring::key_id( $new ) );
		$this->assertSame( 'alt', Keyring::decrypt( $old, 'a' ), 'Alte Daten bleiben bis zur Neuverschlüsselung lesbar' );
		$this->assertIsArray( Keyring::status()['rotation'] );
		Keyring::rotation_progress( 1, false );
		$this->assertSame( 1, Keyring::status()['rotation']['done'] );
		$this->assertSame( array(), Keyring::prune( array( 'd1', 'd2' ) ) );
		Keyring::rotation_progress( 0, true );
		$this->assertNull( Keyring::status()['rotation'] );
		$this->assertSame( array( 'd1' ), Keyring::prune( array( 'd2' ) ) );
		$this->assertNull( Keyring::decrypt( $old, 'a' ) );
		$this->assertSame( 1, Keyring::status()['keys'] );
	}

	public function test_recovery_key_restores_after_lost_kek(): void {
		$this->secret = $this->key();
		$blob         = (string) Keyring::encrypt( 'Daten', 'a' );
		$recovery     = (string) Keyring::create_recovery_key();
		$this->assertStringStartsWith( 'WMR1-', $recovery );
		$this->assertSame( 'd2', Keyring::rotate_dek(), 'Neue Datenschlüssel werden ebenfalls versiegelt' );
		$second = (string) Keyring::encrypt( 'Zweite', 'b' );
		Keyring::reset();
		$this->secret = $this->key();
		$this->assertNull( Keyring::decrypt( $blob, 'a' ) );

		$this->assertWPError( Keyring::restore( 'WMR1-abc' ) );
		$broken = substr( $recovery, 0, -2 ) . ( 'AA' === substr( $recovery, -2 ) ? 'BB' : 'AA' );
		$this->assertWPError( Keyring::restore( $broken ) );
		$this->assertWPError( Keyring::restore( 'falsch' ) );

		$this->assertSame( 2, Keyring::restore( $recovery ) );
		Keyring::reset();
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ) );
		$this->assertSame( 'Zweite', Keyring::decrypt( $second, 'b' ) );
	}

	public function test_recovery_key_of_other_site_is_rejected(): void {
		Keyring::encrypt( 'x', 'a' );
		$recovery = (string) Keyring::create_recovery_key();
		delete_option( Keyring::OPTION );
		Keyring::reset();
		Keyring::encrypt( 'y', 'a' );
		Keyring::create_recovery_key();
		$error = Keyring::restore( $recovery );
		$this->assertWPError( $error );
		$this->assertSame( 'wir_mittendrin_recovery_mismatch', $error->get_error_code() );
	}

	public function test_short_secret_is_derived_and_constant_line_is_valid(): void {
		$this->secret = 'ein langer zufälliger Satz aus der wp-config';
		$blob         = (string) Keyring::encrypt( 'Daten', 'a' );
		Keyring::reset();
		$this->assertSame( 'Daten', Keyring::decrypt( $blob, 'a' ) );
		$this->assertMatchesRegularExpression( "/^define\\( 'WIR_MITTENDRIN_ENCRYPTION_KEY', '[A-Za-z0-9+\\/=]{44}' \\);$/", Keyring::generate_constant() );
	}

	public function test_not_initialized_without_writes(): void {
		$this->assertNull( Keyring::decrypt( 'wm1:d1:AAAA', 'a' ) );
		$this->assertFalse( get_option( Keyring::OPTION ), 'Lesen legt keinen Schlüsselbund an' );
		$this->assertFalse( Keyring::status()['initialized'] );
		$this->assertFalse( Keyring::rotate_kek(), 'Ohne Schlüsselbund nichts zu wechseln' );
		$this->assertFalse( Keyring::status()['recovery'] );
	}
}
