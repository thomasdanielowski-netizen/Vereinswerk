<?php
/**
 * Formularmodul: Definition, Prüfung, Spamschutz, Versand, Speicherung, Datenschutz
 * (T-UNIT-FORM-VALIDATION, T-UNIT-FORM-SPAM, T-UNIT-FORM-RATELIMIT, T-UNIT-FORM-RETENTION,
 * T-UNIT-MAIL-HEADER, T-UNIT-PRIVACY-API, T-UNIT-MEMBERSHIP, T-SEC-FORMS, T-SEC-UPLOAD).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Forms\Crypto\Keyring;
use WirMittendrin\Core\Modules\Forms\Definition;
use WirMittendrin\Core\Modules\Forms\Guard;
use WirMittendrin\Core\Modules\Forms\Handler;
use WirMittendrin\Core\Modules\Forms\Kinds;
use WirMittendrin\Core\Modules\Forms\Mailer;
use WirMittendrin\Core\Modules\Forms\Render;
use WirMittendrin\Core\Modules\Forms\Settings;
use WirMittendrin\Core\Modules\Forms\Submissions;
use WirMittendrin\Core\Modules\Forms\Token;
use WirMittendrin\Core\Modules\Forms\Validator;

require_once __DIR__ . '/ModuleTestTrait.php';

/**
 * Formulare.
 */
class FormsTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	/**
	 * Abgefangene E-Mails.
	 *
	 * @var list<array<string,mixed>>
	 */
	private array $mails = array();

	/**
	 * Versand schlägt fehl.
	 *
	 * @var bool
	 */
	private bool $mail_fails = false;

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
		delete_option( Keyring::OPTION );
		delete_option( Keyring::FALLBACK );
		Keyring::reset();
		$this->mails      = array();
		$this->mail_fails = false;
		add_filter(
			'pre_wp_mail',
			function ( $result, array $atts ) {
				$this->mails[] = $atts;
				return ! $this->mail_fails;
			},
			10,
			2
		);
	}

	public function tear_down(): void {
		Keyring::reset();
		Handler::set_result( 0, null );
		parent::tear_down();
	}

	/**
	 * Formular einer Art anlegen.
	 *
	 * @param string              $kind Art.
	 * @param array<string,mixed> $meta Metadaten.
	 */
	private function form( string $kind = 'contact', array $meta = array() ): WP_Post {
		$id = Kinds::create( $kind, 'Test ' . $kind );
		$this->assertIsInt( $id );
		foreach ( $meta as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		return get_post( $id );
	}

	/**
	 * Gültige Anfrage.
	 *
	 * @param int                 $form_id Formular.
	 * @param array<string,mixed> $values  Werte.
	 * @param array<string,mixed> $extra   Weitere Felder.
	 * @return array<string,mixed>
	 */
	private function post( int $form_id, array $values = array(), array $extra = array() ): array {
		return array_merge(
			array(
				'wm_form'  => (string) $form_id,
				'wm_token' => Token::issue( $form_id ),
				'wm'       => array_merge(
					array(
						'name'    => 'Anna Beispiel',
						'email'   => 'anna@example.org',
						'message' => 'Hallo Verein',
						'privacy' => '1',
					),
					$values
				),
			),
			$extra
		);
	}

	/**
	 * Server-Angaben.
	 *
	 * @param string $ip Adresse.
	 * @return array<string,string>
	 */
	private function server( string $ip = '203.0.113.7' ): array {
		return array(
			'REMOTE_ADDR' => $ip,
			'HTTP_ORIGIN' => home_url(),
		);
	}

	public function test_kinds_have_their_own_required_fields(): void {
		$names = static fn( string $kind ): array => array_column( array_filter( Definition::from_content( Kinds::content( $kind ) ), static fn( $f ) => $f['required'] ), 'name' );
		$this->assertSame( array( 'name', 'email', 'message', 'privacy' ), $names( 'contact' ) );
		$this->assertSame( array( 'name', 'email', 'privacy' ), $names( 'membership' ), 'Anfrage: unverbindlich, wenig Pflicht' );
		$application = $names( 'application' );
		foreach ( array( 'first_name', 'last_name', 'birth_date', 'street', 'postal_code', 'city', 'email', 'membership_type', 'statutes', 'privacy' ) as $required ) {
			$this->assertContains( $required, $application );
		}
		$this->assertStringContainsString( 'binding', Kinds::content( 'application' ) );
		$this->assertStringContainsString( 'non-binding', Kinds::content( 'membership' ) );
		foreach ( array_keys( Kinds::all() ) as $kind ) {
			$this->assertNotEmpty( Definition::from_content( Kinds::content( $kind ) ), $kind );
		}
		$this->assertSame( 'contact', Kinds::sanitize( 'unbekannt' ) );
	}

	public function test_definition_normalizes_and_rejects_unknown_types(): void {
		$content = serialize_blocks(
			array(
				array(
					'blockName'    => Definition::BLOCK,
					'attrs'        => array(
						'type'  => 'upload',
						'label' => 'Datei',
					),
					'innerBlocks'  => array(),
					'innerHTML'    => '',
					'innerContent' => array(),
				),
				array(
					'blockName'    => 'core/group',
					'attrs'        => array(),
					'innerBlocks'  => array(
						array(
							'blockName'    => Definition::BLOCK,
							'attrs'        => array(
								'type'    => 'select',
								'label'   => '<b>Wahl</b>',
								'name'    => 'x',
								'options' => array( 'A', 'A', '', 'B' ),
							),
							'innerBlocks'  => array(),
							'innerHTML'    => '',
							'innerContent' => array(),
						),
						array(
							'blockName'    => Definition::BLOCK,
							'attrs'        => array(
								'type' => 'text',
								'name' => 'x',
							),
							'innerBlocks'  => array(),
							'innerHTML'    => '',
							'innerContent' => array(),
						),
						array(
							'blockName'    => Definition::BLOCK,
							'attrs'        => array(
								'type' => 'date',
								'min'  => 'gestern',
							),
							'innerBlocks'  => array(),
							'innerHTML'    => '',
							'innerContent' => array(),
						),
					),
					'innerHTML'    => '<div></div>',
					'innerContent' => array( '<div>', null, null, null, '</div>' ),
				),
			)
		);
		$fields  = Definition::from_content( $content );
		$this->assertCount( 3, $fields, 'Kein Upload-Feld (E10.09)' );
		$this->assertSame( 'Wahl', $fields[0]['label'] );
		$this->assertSame( array( 'A', 'B' ), $fields[0]['options'] );
		$this->assertSame( 'x-2', $fields[1]['name'], 'Doppelte Namen werden eindeutig' );
		$this->assertSame( 'field-4', $fields[2]['name'] );
		$this->assertSame( '', $fields[2]['min'] );
		$this->assertNotContains( 'upload', Definition::types() );
		$this->assertSame( array(), Definition::fields( self::factory()->post->create() ) );
	}

	public function test_validation_of_all_field_types(): void {
		$field = static fn( string $type, array $extra = array() ): array => Definition::normalize( array( 'type' => $type ) + $extra, 1 );
		$this->assertSame( 'Please fill in this field.', Validator::check( $field( 'text', array( 'required' => true ) ), '' ) );
		$this->assertNull( Validator::check( $field( 'text' ), '' ) );
		$this->assertNotNull( Validator::check( $field( 'text', array( 'maxLength' => 3 ) ), 'abcd' ) );
		$this->assertNotNull( Validator::check( $field( 'email' ), 'kaputt' ) );
		$this->assertNotNull( Validator::check( $field( 'email' ), 'a@b.de Bcc: x@y.de' ) );
		$this->assertNull( Validator::check( $field( 'email' ), 'anna@example.org' ) );
		$this->assertNull( Validator::check( $field( 'phone' ), '+49 (0)30 / 123-45' ) );
		$this->assertNotNull( Validator::check( $field( 'phone' ), 'ruf an' ) );
		$select = $field( 'select', array( 'options' => array( 'Rot', 'Blau' ) ) );
		$this->assertNull( Validator::check( $select, 'Rot' ) );
		$this->assertNotNull( Validator::check( $select, 'Grün' ) );
		$choices = $field(
			'choices',
			array(
				'options'  => array( 'A', 'B' ),
				'required' => true,
			)
		);
		$this->assertNull( Validator::check( $choices, array( 'A', 'B' ) ) );
		$this->assertNotNull( Validator::check( $choices, array( 'C' ) ) );
		$this->assertSame( 'Please choose an option.', Validator::check( $choices, array() ) );
		$this->assertNotNull( Validator::check( $field( 'checkbox', array( 'required' => true ) ), '' ) );
		$this->assertNotNull( Validator::check( $field( 'privacy' ), '' ), 'Datenschutz immer Pflicht' );
		$date = $field(
			'date',
			array(
				'min' => '2026-01-01',
				'max' => '2026-12-31',
			)
		);
		$this->assertNull( Validator::check( $date, '2026-06-01' ) );
		$this->assertNotNull( Validator::check( $date, '2025-12-31' ) );
		$this->assertNotNull( Validator::check( $date, '2027-01-01' ) );
		$this->assertNotNull( Validator::check( $date, '2026-02-30' ) );
		$this->assertNotNull( Validator::check( $date, '1.6.2026' ) );

		$this->assertSame( array( 'A' ), Validator::clean( $choices, array( 'A', 'A', '' ) ) );
		$this->assertSame( '', Validator::clean( $field( 'text' ), array( 'x' ) ), 'Array statt Text wird verworfen' );
		$this->assertSame( '1', Validator::clean( $field( 'checkbox' ), 'on' ) );
		$this->assertSame( 'a@b.deBcc: x', Validator::clean( $field( 'email' ), "a@b.de\r\nBcc: x" ) );
		$this->assertSame( 'Hallo', Validator::clean( $field( 'text' ), '<script>x</script>Hallo' ) );
		$this->assertSame( "Zeile 1\nZeile 2", Validator::clean( $field( 'textarea' ), "Zeile 1\nZeile 2 " ) );
	}

	public function test_tokens(): void {
		$now   = 1_800_000_000;
		$page  = Token::issue( 5, false, $now );
		$fresh = Token::issue( 5, true, $now );
		$this->assertTrue( Token::verify( $page, 5, $now + 100 )['valid'] );
		$this->assertSame( Token::issue( 5, false, $now + 60 ), Token::issue( 5, false, $now ), 'Seiten-Token je Stunde gleich (Cache)' );
		$this->assertFalse( Token::verify( $page, 6, $now )['valid'], 'Anderes Formular' );
		$this->assertSame( 'expired', Token::verify( $page, 5, $now + 8 * DAY_IN_SECONDS )['reason'] );
		$this->assertSame( 'expired', Token::verify( $fresh, 5, $now + 3 * HOUR_IN_SECONDS )['reason'] );
		$this->assertSame( 'invalid', Token::verify( $page . 'x', 5, $now )['reason'] );
		$this->assertSame( 'invalid', Token::verify( 'v1.5.1.0', 5, $now )['reason'] );
		$check = Token::verify( $fresh, 5, $now + 10 );
		$this->assertTrue( $check['valid'] );
		$this->assertTrue( $check['fresh'] );
		Token::consume( $check['nonce'] );
		$this->assertSame( 'reused', Token::verify( $fresh, 5, $now + 20 )['reason'], 'Frisches Token nur einmal' );
		$this->assertSame( 'expired', Token::verify( Token::issue( 5, true, $now + 3600 ), 5, $now )['reason'], 'Zukunft' );
	}

	public function test_guard_checks(): void {
		$form = $this->form();
		$ok   = Guard::check( $form->ID, $this->post( $form->ID ), $this->server() );
		$this->assertTrue( $ok['ok'] );

		$hp = Guard::check( $form->ID, $this->post( $form->ID, array(), array( Guard::HONEYPOT => 'http://spam' ) ), $this->server() );
		$this->assertSame( 'honeypot', $hp['code'] );
		$this->assertTrue( $hp['silent'] );

		$evil = Guard::check( $form->ID, $this->post( $form->ID ), array( 'HTTP_ORIGIN' => 'https://evil.example' ) );
		$this->assertSame( 'origin', $evil['code'] );
		$this->assertTrue( Guard::same_origin( array() ), 'Ohne Origin und Referer nicht ablehnen' );
		$this->assertTrue( Guard::same_origin( array( 'HTTP_REFERER' => home_url( '/kontakt/' ) ) ) );
		$this->assertFalse( Guard::same_origin( array( 'HTTP_REFERER' => 'https://evil.example/' ) ) );

		$this->assertSame( 'token', Guard::check( $form->ID, array( 'wm_token' => 'x' ) + $this->post( $form->ID ), $this->server() )['code'] );
		$fast = $this->post( $form->ID, array(), array( 'wm_token' => Token::issue( $form->ID, true ) ) );
		$this->assertSame( 'too_fast', Guard::check( $form->ID, $fast, $this->server() )['code'] );
		$this->assertTrue( Guard::check( $form->ID, $fast, $this->server(), time() + 10 )['ok'] );

		add_filter( 'wir_mittendrin_form_spam_checks', static fn() => new WP_Error( 'x', 'nein' ) );
		$this->assertSame( 'filter', Guard::check( $form->ID, $this->post( $form->ID ), $this->server() )['code'] );
		foreach ( array( 'expired', 'too_fast', 'rate', 'pow', 'origin', 'filter' ) as $code ) {
			$this->assertNotSame( '', Guard::message( $code ) );
		}
	}

	public function test_rate_limit_per_hashed_ip(): void {
		update_option( 'wir_mittendrin_settings_forms', array( 'values' => array( 'rate_limit' => 2 ) ) );
		$form = $this->form();
		$now  = time();
		foreach ( range( 1, 2 ) as $i ) {
			$this->assertTrue( Guard::check( $form->ID, $this->post( $form->ID ), $this->server(), $now + $i )['ok'], "Versuch $i" );
			Guard::count( $form->ID, $this->server(), $now + $i );
		}
		$this->assertSame( 'rate', Guard::check( $form->ID, $this->post( $form->ID ), $this->server(), $now + 3 )['code'] );
		$this->assertTrue( Guard::check( $form->ID, $this->post( $form->ID ), $this->server( '198.51.100.1' ), $now + 3 )['ok'], 'Andere Adresse' );
		$this->assertTrue( Guard::check( $form->ID, $this->post( $form->ID ), $this->server(), $now + Guard::WINDOW + 5 )['ok'], 'Nach dem Zeitfenster' );
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$this->assertSame( '0', (string) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_value LIKE %s OR option_name LIKE %s", '%203.0.113.7%', '%203.0.113.7%' ) ), 'IP wird nicht gespeichert' );
		delete_option( 'wir_mittendrin_settings_forms' );
	}

	public function test_proof_of_work(): void {
		$token = 'v1.1.2.abc.def';
		$bits  = 8;
		$n     = 0;
		while ( ! Guard::pow_valid( $token, (string) $n, $bits ) ) {
			++$n;
		}
		$this->assertTrue( Guard::pow_valid( $token, (string) $n, $bits ) );
		$this->assertSame( 0, ord( hash( 'sha256', $token . ':' . $n, true )[0] ) );
		$this->assertFalse( Guard::pow_valid( $token, 'x1', $bits ) );
		$this->assertTrue( Guard::pow_valid( $token, '5', 0 ) );

		update_option( 'wir_mittendrin_settings_forms', array( 'values' => array( 'proof_of_work' => 'high' ) ) );
		$this->assertSame( 16, Settings::pow_bits() );
		$form = $this->form();
		$post = $this->post( $form->ID, array(), array( 'wm_pow' => '1' ) );
		$this->assertSame( 'pow', Guard::check( $form->ID, $post, $this->server() )['code'] );
		$this->assertTrue( Guard::check( $form->ID, $this->post( $form->ID ), $this->server() )['ok'], 'Ohne JavaScript (keine Lösung) angenommen' );
		delete_option( 'wir_mittendrin_settings_forms' );
		$this->assertSame( 0, Settings::pow_bits() );
	}

	public function test_mail_headers_cannot_be_injected(): void {
		$this->assertSame( '', Mailer::header_value( "anna@example.org\r\nBcc: spam@example.org" ) );
		$this->assertSame( '', Mailer::header_value( 'a%0ABcc:x' ) );
		$this->assertSame( 'ok', Mailer::header_value( "ok\x07" ) );
		$this->assertSame( array( 'a@example.org', 'b@example.org' ), Mailer::parse_addresses( "a@example.org, kaputt; b@example.org\na@example.org" ) );

		$form   = $this->form( 'contact', array( 'wm_recipients' => 'verein@example.org' ) );
		$result = Handler::process(
			$form->ID,
			$this->post(
				$form->ID,
				array(
					'name'  => "Anna\r\nBcc: spam@example.org",
					'email' => "anna@example.org\r\nBcc: spam@example.org",
				)
			),
			$this->server()
		);
		$this->assertSame( 'invalid', $result['status'] );
		$this->assertArrayHasKey( 'email', $result['errors'] );
		$this->assertSame( array(), $this->mails );
	}

	public function test_successful_submission_sends_mail_only(): void {
		$form   = $this->form(
			'contact',
			array(
				'wm_recipients'        => 'verein@example.org',
				'wm_confirmation_mail' => true,
				'wm_confirmation_text' => 'Danke!',
			)
		);
		$result = Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		$this->assertSame( 'sent', $result['status'] );
		$this->assertFalse( $result['stored'], 'Speichern ist standardmäßig aus' );
		$this->assertCount( 2, $this->mails );
		$this->assertSame( array( 'verein@example.org' ), $this->mails[0]['to'] );
		$this->assertContains( 'Reply-To: anna@example.org', $this->mails[0]['headers'] );
		$this->assertStringContainsString( 'Hallo Verein', $this->mails[0]['message'] );
		$this->assertStringContainsString( 'not stored', $this->mails[0]['message'] );
		$this->assertSame( array( 'anna@example.org' ), $this->mails[1]['to'] );
		$this->assertSame( 'Danke!', $this->mails[1]['message'], 'Bestätigung ohne Eingaben' );
		$this->assertSame( 0, (int) wp_count_posts( Submissions::TYPE )->private );
		$this->assertSame( 'Thank you! Your message has been sent.', $result['message'] );
	}

	public function test_failures_keep_entries(): void {
		$form             = $this->form();
		$this->mail_fails = true;
		$result           = Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		$this->assertSame( 'error', $result['status'] );
		$this->assertSame( 'Anna Beispiel', $result['values']['name'] );
		$this->assertNotFalse( get_option( Mailer::FAILED ) );

		$this->mail_fails = false;
		$expired          = Handler::process( $form->ID, array( 'wm_token' => Token::issue( $form->ID, false, time() - 9 * DAY_IN_SECONDS ) ) + $this->post( $form->ID ), $this->server() );
		$this->assertSame( 'blocked', $expired['status'] );
		$this->assertSame( 'Hallo Verein', $expired['values']['message'], 'Abgelaufenes Token: nichts geht verloren' );
		$this->assertStringContainsString( 'send the form again', $expired['message'] );

		$this->mails = array();
		$hp          = Handler::process( $form->ID, $this->post( $form->ID, array(), array( Guard::HONEYPOT => 'x' ) ), $this->server() );
		$this->assertSame( 'sent', $hp['status'], 'Bots sehen einen Erfolg' );
		$this->assertSame( array(), $this->mails );

		$this->assertSame( 'error', Handler::process( 999999, array(), $this->server() )['status'] );
		wp_update_post(
			array(
				'ID'          => $form->ID,
				'post_status' => 'draft',
			)
		);
		$this->assertSame( 'error', Handler::process( $form->ID, $this->post( $form->ID ), $this->server() )['status'] );
	}

	public function test_storage_is_encrypted_and_expires(): void {
		$form   = $this->form(
			'contact',
			array(
				'wm_store'          => true,
				'wm_retention_days' => 30,
			)
		);
		$result = Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		$this->assertTrue( $result['stored'] );
		$ids = get_posts(
			array(
				'post_type'   => Submissions::TYPE,
				'post_status' => 'any',
				'fields'      => 'ids',
			)
		);
		$this->assertCount( 1, $ids );
		$id = (int) $ids[0];
		$this->assertSame( 'private', get_post_status( $id ) );
		$this->assertSame( $form->ID, wp_get_post_parent_id( $id ) );
		$raw = (string) get_post_meta( $id, '_wm_payload', true );
		$this->assertStringStartsWith( 'wm1:', $raw );
		$this->assertStringNotContainsString( 'Anna', $raw );
		$this->assertStringNotContainsString( 'anna@example.org', (string) wp_json_encode( get_post_meta( $id ) ) );
		$fields = Submissions::read( $id );
		$this->assertSame( 'Anna Beispiel', $fields[0]['value'] );
		$this->assertNotContains( 'privacy', array_column( $fields, 'name' ) );
		$expires = (int) get_post_meta( $id, '_wm_expires', true );
		$this->assertEqualsWithDelta( time() + 30 * DAY_IN_SECONDS, $expires, 5 );
		$this->assertStringContainsString( 'stored encrypted', $this->mails[0]['message'] );

		$this->assertSame( 0, Submissions::purge_expired( $expires - 10 ) );
		$this->assertSame( 1, Submissions::purge_expired( $expires + 10 ) );
		$this->assertNull( get_post( $id ) );
	}

	public function test_storage_locked_sends_mail_and_keeps_nothing(): void {
		$form = $this->form( 'contact', array( 'wm_store' => true ) );
		$key  = sodium_bin2base64( random_bytes( 32 ), SODIUM_BASE64_VARIANT_ORIGINAL );
		add_filter(
			'wir_mittendrin_encryption_key',
			static function () use ( &$key ) {
				return $key;
			}
		);
		Keyring::encrypt( 'x', 'y' );
		Keyring::reset();
		$key = sodium_bin2base64( random_bytes( 32 ), SODIUM_BASE64_VARIANT_ORIGINAL );
		$this->assertFalse( Submissions::can_store() );
		$result = Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		$this->assertSame( 'sent', $result['status'], 'Per E-Mail versendet' );
		$this->assertFalse( $result['stored'] );
		$this->assertSame( 0, (int) wp_count_posts( Submissions::TYPE )->private );
		$this->assertWPError( Submissions::store( $form, Definition::fields( $form->ID ), array() ) );
	}

	public function test_dek_rotation_reencrypts_submissions(): void {
		$form = $this->form( 'contact', array( 'wm_store' => true ) );
		Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		Handler::process( $form->ID, $this->post( $form->ID, array( 'name' => 'Bernd' ) ), $this->server( '198.51.100.9' ) );
		$this->assertSame( array( 'd1' ), Submissions::used_keys() );
		Keyring::rotate_dek();
		$this->assertSame( 2, Submissions::reencrypt_batch() );
		$this->assertSame( array( 'd2' ), Submissions::used_keys() );
		$this->assertSame( 1, Keyring::status()['keys'], 'Alter Schlüssel entfernt' );
		$this->assertNull( Keyring::status()['rotation'] );
		$names = array();
		foreach ( Submissions::list( $form->ID )['items'] as $item ) {
			$this->assertTrue( $item['readable'] );
			$names[] = $item['fields'][0]['value'];
		}
		sort( $names );
		$this->assertSame( array( 'Anna Beispiel', 'Bernd' ), $names );
	}

	public function test_privacy_exporter_and_eraser(): void {
		$form = $this->form( 'contact', array( 'wm_store' => true ) );
		Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		Handler::process( $form->ID, $this->post( $form->ID, array( 'email' => 'bernd@example.org' ) ), $this->server( '198.51.100.9' ) );
		$this->assertArrayHasKey( 'wir-mittendrin-forms', apply_filters( 'wp_privacy_personal_data_exporters', array() ) );
		$this->assertArrayHasKey( 'wir-mittendrin-forms', apply_filters( 'wp_privacy_personal_data_erasers', array() ) );
		$export = Submissions::export( 'ANNA@example.org' );
		$this->assertCount( 1, $export['data'] );
		$this->assertContains( 'Hallo Verein', array_column( $export['data'][0]['data'], 'value' ) );
		$erase = Submissions::erase( 'anna@example.org' );
		$this->assertTrue( $erase['items_removed'] );
		$this->assertSame( array(), Submissions::by_email( 'anna@example.org' ) );
		$this->assertCount( 1, Submissions::by_email( 'bernd@example.org' ) );
		$this->assertFalse( Submissions::erase( 'niemand@example.org' )['items_removed'] );
	}

	public function test_submissions_are_never_public(): void {
		$form = $this->form( 'contact', array( 'wm_store' => true ) );
		Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		$id     = (int) get_posts(
			array(
				'post_type'   => Submissions::TYPE,
				'post_status' => 'any',
				'fields'      => 'ids',
			)
		)[0];
		$object = get_post_type_object( Submissions::TYPE );
		$this->assertFalse( $object->public );
		$this->assertFalse( $object->publicly_queryable );
		$this->assertFalse( $object->show_in_rest );
		$this->assertTrue( $object->exclude_from_search );
		$this->assertFalse( $object->can_export );
		$this->assertFalse( $object->query_var );
		$this->assertArrayNotHasKey( Submissions::TYPE, wp_sitemaps_get_server()->registry->get_provider( 'posts' )->get_object_subtypes() );

		foreach ( array( 0, self::factory()->user->create( array( 'role' => 'contributor' ) ), self::factory()->user->create( array( 'role' => 'author' ) ), self::factory()->user->create( array( 'role' => 'editor' ) ) ) as $user ) {
			wp_set_current_user( $user );
			$this->assertFalse( current_user_can( 'read_post', $id ), "Rolle $user" );
			$this->assertFalse( current_user_can( 'wir_mittendrin_manage_submissions' ) ); // phpcs:ignore WordPress.WP.Capabilities.Unknown -- eigenes Recht.
			$request  = new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/submissions' );
			$response = rest_get_server()->dispatch( $request );
			$this->assertContains( $response->get_status(), array( 401, 403 ) );
			$this->assertSame( 404, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wp/v2/' . Submissions::TYPE ) )->get_status() );
			$search = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wp/v2/search' ) );
			$this->assertNotContains( $id, array_column( (array) $search->get_data(), 'id' ) );
			$query = new WP_Query(
				array(
					'p'         => $id,
					'post_type' => 'any',
				)
			);
			$this->assertSame( 0, $query->post_count );
			$this->go_to( '/?p=' . $id );
			$this->assertFalse( is_singular( Submissions::TYPE ) );
			$this->go_to( '/?post_type=' . Submissions::TYPE );
			$this->assertSame( 0, $GLOBALS['wp_query']->post_count );
		}
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$response = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/submissions' ) );
		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'no-store, private, max-age=0', $response->get_headers()['Cache-Control'] );
		$this->assertSame( 1, $response->get_data()['total'] );
		$this->assertSame( 'Anna Beispiel', $response->get_data()['items'][0]['fields'][0]['value'] );
		$one = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/submissions/' . $id ) );
		$this->assertSame( $id, $one->get_data()['id'] );
		$this->assertSame( 404, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/submissions/' . $form->ID ) )->get_status() );
		$this->assertSame( 200, rest_get_server()->dispatch( new WP_REST_Request( 'DELETE', '/wir-mittendrin/v1/forms/submissions/' . $id ) )->get_status() );
		$this->assertNull( get_post( $id ) );
	}

	public function test_forms_are_only_readable_by_editors(): void {
		$form = $this->form( 'contact', array( 'wm_recipients' => 'geheim@example.org' ) );
		foreach ( array(
			0             => 401,
			'contributor' => 403,
			'author'      => 403,
		) as $role => $status ) {
			wp_set_current_user( $role ? self::factory()->user->create( array( 'role' => $role ) ) : 0 );
			$this->assertSame( $status, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wp/v2/vw_form/' . $form->ID ) )->get_status(), (string) $role );
			$this->assertSame( $status, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wp/v2/vw_form' ) )->get_status(), (string) $role );
			$this->assertFalse( current_user_can( 'edit_post', $form->ID ) );
		}
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$response = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wp/v2/vw_form/' . $form->ID ) );
		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'geheim@example.org', $response->get_data()['meta']['wm_recipients'] );
		$this->assertSame( 404, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wp/v2/vw_form/999999' ) )->get_status() );
		$this->assertFalse( get_post_type_object( 'vw_form' )->public );
	}

	public function test_rest_routes_for_forms(): void {
		$form = $this->form();
		$tok  = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/' . $form->ID . '/token' ) );
		$this->assertSame( 200, $tok->get_status() );
		$this->assertTrue( Token::verify( $tok->get_data()['token'], $form->ID )['fresh'] );
		$this->assertStringContainsString( 'no-store', $tok->get_headers()['Cache-Control'] );
		$draft = self::factory()->post->create(
			array(
				'post_type'   => 'vw_form',
				'post_status' => 'draft',
			)
		);
		$this->assertContains( rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/' . $draft . '/token' ) )->get_status(), array( 401, 403 ) );

		$this->assertSame( 401, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms' ) )->get_status() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'author' ) ) );
		$list = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms' ) );
		$this->assertSame( 200, $list->get_status() );
		$this->assertSame( '', $list->get_data()['forms'][0]['edit'], 'Autoren sehen Formulare, dürfen sie nicht bearbeiten' );
		$this->assertCount( 6, $list->get_data()['kinds'] );
		$create = new WP_REST_Request( 'POST', '/wir-mittendrin/v1/forms' );
		$create->set_param( 'kind', 'volunteer' );
		$this->assertSame( 403, rest_get_server()->dispatch( $create )->get_status() );
		$this->assertSame( 403, rest_get_server()->dispatch( new WP_REST_Request( 'POST', '/wir-mittendrin/v1/forms/' . $form->ID . '/test' ) )->get_status() );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$created = rest_get_server()->dispatch( $create );
		$this->assertSame( 201, $created->get_status() );
		$this->assertSame( 'volunteer', get_post_meta( $created->get_data()['id'], 'wm_form_kind', true ) );
		$test = rest_get_server()->dispatch( new WP_REST_Request( 'POST', '/wir-mittendrin/v1/forms/' . $form->ID . '/test' ) );
		$this->assertTrue( $test->get_data()['sent'] );
		$this->assertStringContainsString( 'test message', $this->mails[0]['message'] );
	}

	public function test_render_is_accessible(): void {
		$form = $this->form( 'volunteer' );
		$html = Render::form( array( 'formId' => $form->ID ) );
		$this->assertStringContainsString( 'id="wm-form-' . $form->ID . '"', $html );
		$this->assertStringContainsString( 'method="post"', $html );
		$this->assertStringContainsString( '<label for="wm-' . $form->ID . '-name">', $html );
		$this->assertStringContainsString( 'autocomplete="email"', $html );
		$this->assertMatchesRegularExpression( '/<fieldset class="wm-field wm-field--choices"[^>]*><legend>/', $html );
		$this->assertStringContainsString( 'name="' . Guard::HONEYPOT . '"', $html );
		$this->assertStringContainsString( 'aria-hidden="true"', $html );
		$this->assertStringContainsString( 'name="wm_token" value="v1.' . $form->ID . '.', $html );
		$this->assertStringContainsString( 'aria-live="polite"', $html );
		$this->assertStringNotContainsString( 'type="file"', $html );

		Handler::set_result(
			$form->ID,
			array(
				'status'  => 'invalid',
				'message' => 'Bitte prüfen',
				'errors'  => array( 'email' => 'Ungültig' ),
				'values'  => array(
					'name'  => 'Anna <b>',
					'areas' => array( 'Events' ),
				),
			)
		);
		$html = Render::form( array( 'formId' => $form->ID ) );
		$this->assertStringContainsString( 'role="alert"', $html );
		$this->assertStringContainsString( 'href="#wm-' . $form->ID . '-email"', $html );
		$this->assertStringContainsString( 'aria-invalid="true"', $html );
		$this->assertStringContainsString( 'aria-describedby="wm-' . $form->ID . '-email-error"', $html );
		$this->assertStringContainsString( 'value="Anna &lt;b&gt;"', $html );
		$this->assertMatchesRegularExpression( '/value="Events" checked/', $html );

		// Fehlerübersicht: kurze Beschriftungen, bei der Einwilligung nur der Fehler.
		$this->assertSame(
			'Fehler',
			Render::summary_text(
				array(
					'type'  => 'privacy',
					'label' => 'Ich habe gelesen.',
				),
				'Fehler'
			)
		);
		$this->assertSame(
			'E-Mail: Fehler',
			Render::summary_text(
				array(
					'type'  => 'email',
					'label' => 'E-Mail:',
				),
				'Fehler'
			)
		);
		$this->assertSame(
			'eins zwei drei vier fünf sechs sieben acht …: Fehler',
			Render::summary_text(
				array(
					'type'  => 'checkbox',
					'label' => 'eins zwei drei vier fünf sechs sieben acht neun zehn.',
				),
				'Fehler'
			)
		);

		Handler::set_result(
			$form->ID,
			array(
				'status'  => 'sent',
				'message' => 'Danke',
				'errors'  => array(),
				'values'  => array(),
			)
		);
		$html = Render::form( array( 'formId' => $form->ID ) );
		$this->assertStringContainsString( 'role="status"', $html );
		$this->assertStringNotContainsString( '<form', $html );
		Handler::set_result( $form->ID, null );

		$this->assertSame( '', Render::form( array( 'formId' => 0 ) ) );
		add_filter( 'wir_mittendrin_membership_providers', static fn() => '<p>Extern</p><script>x</script>' );
		$member = $this->form( 'membership' );
		$html   = Render::form( array( 'formId' => $member->ID ) );
		$this->assertStringContainsString( '<p>Extern</p>', $html );
		$this->assertStringNotContainsString( '<script>', $html );
		$this->assertStringContainsString(
			'type="text"',
			Render::field(
				array(
					'type'  => 'text',
					'label' => 'Frei',
				)
			)
		);
	}

	public function test_allowed_blocks_and_default_content(): void {
		$context = new WP_Block_Editor_Context( array( 'post' => get_post( $this->form()->ID ) ) );
		$this->assertContains( Definition::BLOCK, \WirMittendrin\Core\Modules\Forms\Module::allowed_blocks( true, $context ) );
		$this->assertNotContains( 'core/image', \WirMittendrin\Core\Modules\Forms\Module::allowed_blocks( true, $context ) );
		$page = new WP_Block_Editor_Context( array( 'post' => get_post( self::factory()->post->create( array( 'post_type' => 'page' ) ) ) ) );
		$this->assertNotContains( Definition::BLOCK, \WirMittendrin\Core\Modules\Forms\Module::allowed_blocks( true, $page ) );
		$this->assertSame( array( 'core/paragraph' ), \WirMittendrin\Core\Modules\Forms\Module::allowed_blocks( array( 'core/paragraph', Definition::BLOCK ), $page ) );
		$this->assertStringContainsString( Definition::BLOCK, \WirMittendrin\Core\Modules\Forms\Module::default_content( '', get_post( $this->form()->ID ) ) );
		$this->assertSame( 'x', \WirMittendrin\Core\Modules\Forms\Module::default_content( 'x', get_post( $this->form()->ID ) ) );
	}

	public function test_privacy_policy_text_and_hook(): void {
		$seen = array();
		add_action(
			'wir_mittendrin_form_submitted',
			function ( $id, $values ) use ( &$seen ) {
				$seen = array( $id, $values['name'] );
			},
			10,
			2
		);
		$form = $this->form();
		Handler::process( $form->ID, $this->post( $form->ID ), $this->server() );
		$this->assertSame( array( $form->ID, 'Anna Beispiel' ), $seen );
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-privacy-policy-content.php';
		set_current_screen( 'options-privacy' );
		$GLOBALS['wp_current_filter'][] = 'admin_init';
		Submissions::privacy_policy();
		array_pop( $GLOBALS['wp_current_filter'] );
		set_current_screen( 'front' );
		$this->assertStringContainsString( 'not legal advice', (string) wp_json_encode( WP_Privacy_Policy_Content::get_suggested_policy_text() ) );
	}
}
