<?php
/**
 * Herkunftsprüfung von Updates (Spike S5, ADR-018, T-SEC-UPDATE-SIGNATURE).
 * Schlüssel werden nur im Test erzeugt; im Repository liegen keine echten Schlüssel.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Updates\SignatureVerifier;

/**
 * Test-IDs (Testkatalog): T-UNIT-UPDATE-SIGNATURE.
 *
 * @covers \WirMittendrin\Kernel\V1\Updates\SignatureVerifier
 */
class SignatureVerifierTest extends WP_UnitTestCase {

	private string $secret;
	private string $public;
	private string $zip;

	public function set_up(): void {
		parent::set_up();
		$pair         = sodium_crypto_sign_keypair();
		$this->secret = sodium_crypto_sign_secretkey( $pair );
		$this->public = base64_encode( sodium_crypto_sign_publickey( $pair ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
		$this->zip    = wp_tempnam( 'vw-test.zip' );
		file_put_contents( $this->zip, 'ZIP-INHALT ' . wp_generate_password( 32 ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		add_filter( 'wir_mittendrin_update_trusted_keys', fn() => array( 'test-2026' => $this->public ) );
	}

	public function tear_down(): void {
		wp_delete_file( $this->zip );
		parent::tear_down();
	}

	private function manifest( array $override = array() ): string {
		return (string) wp_json_encode(
			array_merge(
				array(
					'slug'    => 'wir-mittendrin',
					'version' => '0.2.0',
					'sha256'  => hash_file( 'sha256', $this->zip ),
				),
				$override
			)
		);
	}

	private function sign( string $manifest, ?string $secret = null ): string {
		return base64_encode( sodium_crypto_sign_detached( $manifest, $secret ?? $this->secret ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
	}

	public function test_valid_package_is_accepted(): void {
		$manifest = $this->manifest();
		$result   = SignatureVerifier::verify( $this->zip, $manifest, $this->sign( $manifest ), 'wir-mittendrin' );
		$this->assertIsArray( $result );
		$this->assertSame( '0.2.0', $result['version'] );
	}

	public function test_modified_zip_is_rejected(): void {
		$manifest = $this->manifest();
		file_put_contents( $this->zip, 'manipuliert', FILE_APPEND ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		$result = SignatureVerifier::verify( $this->zip, $manifest, $this->sign( $manifest ), 'wir-mittendrin' );
		$this->assertWPError( $result );
		$this->assertSame( 'wir_mittendrin_update_hash_mismatch', $result->get_error_code() );
	}

	public function test_modified_manifest_and_foreign_key_are_rejected(): void {
		$manifest  = $this->manifest();
		$signature = $this->sign( $manifest );
		$tampered  = $this->manifest( array( 'version' => '9.9.9' ) );
		$this->assertSame( 'wir_mittendrin_update_bad_signature', SignatureVerifier::verify( $this->zip, $tampered, $signature, 'wir-mittendrin' )->get_error_code() );

		$foreign = sodium_crypto_sign_secretkey( sodium_crypto_sign_keypair() );
		$this->assertSame( 'wir_mittendrin_update_bad_signature', SignatureVerifier::verify( $this->zip, $manifest, $this->sign( $manifest, $foreign ), 'wir-mittendrin' )->get_error_code() );
		$this->assertSame( 'wir_mittendrin_update_bad_signature', SignatureVerifier::verify( $this->zip, $manifest, 'kein-base64!', 'wir-mittendrin' )->get_error_code() );
	}

	public function test_manifest_of_other_package_is_rejected(): void {
		$manifest = $this->manifest( array( 'slug' => 'wir-mittendrin-core' ) );
		$this->assertSame( 'wir_mittendrin_update_manifest_mismatch', SignatureVerifier::verify( $this->zip, $manifest, $this->sign( $manifest ), 'wir-mittendrin' )->get_error_code() );
	}

	public function test_without_trusted_keys_updates_are_refused(): void {
		remove_all_filters( 'wir_mittendrin_update_trusted_keys' );
		$manifest = $this->manifest();
		$result   = SignatureVerifier::verify( $this->zip, $manifest, $this->sign( $manifest ), 'wir-mittendrin' );
		$this->assertSame( 'wir_mittendrin_update_no_keys', $result->get_error_code() );
	}

	public function test_foreign_packages_and_local_uploads_are_not_touched(): void {
		$this->assertFalse( SignatureVerifier::pre_download( false, 'https://downloads.wordpress.org/plugin/akismet.zip', null, array( 'plugin' => 'akismet/akismet.php' ) ) );
		$this->assertFalse( SignatureVerifier::pre_download( false, '/tmp/upload.zip', null, array( 'theme' => 'wir-mittendrin' ) ) );
		$this->assertSame( 'already', SignatureVerifier::pre_download( 'already', 'https://example.org/x.zip', null, array( 'theme' => 'wir-mittendrin' ) ) );
		$this->assertSame( 'wir-mittendrin', SignatureVerifier::own_slug( array( 'theme' => 'wir-mittendrin' ) ) );
		$this->assertSame( 'wir-mittendrin-core', SignatureVerifier::own_slug( array( 'plugin' => 'wir-mittendrin-core/wir-mittendrin-core.php' ) ) );
		$this->assertNull( SignatureVerifier::own_slug( array( 'theme' => 'twentytwentyfive' ) ) );
	}

	public function test_own_packages_over_plain_http_are_refused(): void {
		$result = SignatureVerifier::pre_download( false, 'http://releases.example.org/wir-mittendrin-9.0.0.zip', null, array( 'theme' => 'wir-mittendrin' ) );
		$this->assertWPError( $result );
		$this->assertSame( 'wir_mittendrin_update_insecure', $result->get_error_code() );
		$this->assertFalse( SignatureVerifier::pre_download( false, 'http://example.org/akismet.zip', null, array( 'plugin' => 'akismet/akismet.php' ) ), 'fremde Pakete unberührt' );
	}

	public function test_older_signed_release_is_refused(): void {
		$this->mock_release( $this->manifest( array( 'version' => '0.0.1' ) ) );
		$result = SignatureVerifier::pre_download( false, 'https://releases.example.org/wir-mittendrin-0.0.1.zip', null, array( 'theme' => 'wir-mittendrin' ) );
		$this->assertWPError( $result );
		$this->assertSame( 'wir_mittendrin_update_downgrade', $result->get_error_code() );
	}

	/**
	 * HTTP-Antworten für Manifest, Signatur und Paket vortäuschen.
	 *
	 * @param string $manifest Manifest.
	 */
	private function mock_release( string $manifest ): void {
		$signature = $this->sign( $manifest );
		$zip_body  = (string) file_get_contents( $this->zip ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		add_filter(
			'pre_http_request',
			static function ( $pre, $args, $url ) use ( $manifest, $signature, $zip_body ) {
				$body = str_ends_with( $url, '.zip.json.sig' ) ? $signature : ( str_ends_with( $url, '.zip.json' ) ? $manifest : $zip_body );
				if ( ! empty( $args['filename'] ) ) {
					file_put_contents( $args['filename'], $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
				}
				return array(
					'headers'  => array(),
					'body'     => $body,
					'response' => array(
						'code'    => 200,
						'message' => 'OK',
					),
					'cookies'  => array(),
					'filename' => $args['filename'] ?? null,
				);
			},
			10,
			3
		);
	}

	public function test_full_download_flow_with_mocked_http(): void {
		// Neuer als die installierte Version (Zurückstufen ist gesperrt).
		$manifest  = $this->manifest( array( 'version' => '99.0.0' ) );
		$signature = $this->sign( $manifest );
		$zip_body  = (string) file_get_contents( $this->zip ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		add_filter(
			'pre_http_request',
			static function ( $pre, $args, $url ) use ( $manifest, $signature, $zip_body ) {
				$body = str_ends_with( $url, '.zip.json.sig' ) ? $signature : ( str_ends_with( $url, '.zip.json' ) ? $manifest : $zip_body );
				if ( ! empty( $args['filename'] ) ) {
					file_put_contents( $args['filename'], $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
				}
				return array(
					'headers'  => array(),
					'body'     => $body,
					'response' => array(
						'code'    => 200,
						'message' => 'OK',
					),
					'cookies'  => array(),
					'filename' => $args['filename'] ?? null,
				);
			},
			10,
			3
		);
		$file = SignatureVerifier::pre_download( false, 'https://releases.example.org/wir-mittendrin-99.0.0.zip', null, array( 'theme' => 'wir-mittendrin' ) );
		$this->assertIsString( $file, is_wp_error( $file ) ? $file->get_error_message() : '' );
		$this->assertSame( hash_file( 'sha256', $this->zip ), hash_file( 'sha256', $file ) );
		wp_delete_file( $file );
	}

	public function test_incompatible_combination_is_blocked_before_install(): void {
		$manifest = $this->manifest( array( 'requires' => array( 'wir-mittendrin-core' => '99.0.0' ) ) );
		$verified = new ReflectionProperty( SignatureVerifier::class, 'verified' );
		$verified->setValue( null, array( 'wir-mittendrin' => json_decode( $manifest, true ) ) );
		$this->assertTrue( SignatureVerifier::pre_install( true, array( 'theme' => 'twentytwentyfive' ) ), 'Fremde Pakete bleiben unberührt.' );
		$result = SignatureVerifier::pre_install( true, array( 'theme' => 'wir-mittendrin' ) );
		$this->assertWPError( $result, 'Installiertes Wir-mittendrin Core 0.1.0 erfüllt die Mindestversion 99.0.0 nicht.' );
		$this->assertSame( 'wir_mittendrin_update_incompatible', $result->get_error_code() );
		$this->assertStringContainsString( 'Wir-mittendrin Core', $result->get_error_message() );
		$verified->setValue( null, array() );
	}
}
