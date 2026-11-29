<?php
/**
 * Spenden: EPC-Inhalt, QR-Code, Ausgabe, keine Zahlungsdaten (T-UNIT-DONATION, T-SEC-PAYMENT).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Donations\Epc;
use WirMittendrin\Core\Modules\Donations\Qr;
use WirMittendrin\Core\Modules\Donations\Render;
use WirMittendrin\Core\Modules\Donations\Settings;

require_once __DIR__ . '/ModuleTestTrait.php';

/**
 * Spendenbox.
 */
class DonationsTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
		update_option(
			'wir_mittendrin_settings_organization',
			array(
				'values' => array(
					'name'           => 'Förderverein Grünfläche e. V.',
					'account_holder' => 'Förderverein Grünfläche e. V.',
					'iban'           => 'DE02 1203 0000 0000 2020 51',
					'bic'            => 'BYLADEM1001',
					'bank_name'      => 'Beispielbank',
				),
			)
		);
	}

	public function tear_down(): void {
		delete_option( 'wir_mittendrin_settings_organization' );
		delete_option( 'wir_mittendrin_settings_donations' );
		parent::tear_down();
	}

	public function test_epc_payload(): void {
		$payload = Epc::payload( 'Verein e. V.', 'de89 3704 0044 0532 0130 00', 'cobadeffxxx', "Spende\r\nBcc" );
		$this->assertSame( "BCD\n002\n1\nSCT\nCOBADEFFXXX\nVerein e. V.\nDE89370400440532013000\n\n\n\nSpende Bcc", $payload );
		$this->assertNull( Epc::payload( 'Verein', 'DE89370400440532013001' ), 'Falsche Prüfziffer' );
		$this->assertNull( Epc::payload( '', 'DE89370400440532013000' ) );
		$this->assertSame( "BCD\n002\n1\nSCT\n\nVerein\nDE89370400440532013000", Epc::payload( 'Verein', 'DE89370400440532013000', 'kaputt' ), 'Ungültige BIC entfällt; leere Zeilen am Ende entfallen' );
		$this->assertStringContainsString( "\nEUR25.50", (string) Epc::payload( 'Verein', 'DE89370400440532013000', '', '', 2550 ) );
		$this->assertSame( 70, mb_strlen( explode( "\n", (string) Epc::payload( str_repeat( 'ä', 90 ), 'DE89370400440532013000' ) )[5] ) );
		$this->assertLessThanOrEqual( Epc::MAX_BYTES, strlen( (string) Epc::payload( str_repeat( 'ä', 70 ), 'DE89370400440532013000', 'COBADEFFXXX', str_repeat( 'ü', 140 ) ) ) );
		$this->assertNull( Epc::payload( str_repeat( 'ä', 70 ), 'MT84MALT011000012345MTLCAST001S', 'COBADEFFXXX', str_repeat( '€', 140 ) ), 'Über 331 Byte: kein Code' );
	}

	public function test_qr_matrix_matches_reference(): void {
		$cases = json_decode(
			(string) file_get_contents( __DIR__ . '/../js/fixtures/epc-qr.json' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
			true
		);
		$this->assertCount( 2, $cases );
		foreach ( $cases as $case ) {
			$payload = Epc::payload( ...$case['input'] );
			$this->assertSame( $case['payload'], $payload );
			$rows = array_map( static fn( array $r ): string => implode( '', array_map( static fn( bool $b ): string => $b ? '1' : '0', $r ) ), (array) Qr::matrix( (string) $payload ) );
			$this->assertSame( $case['rows'], $rows, 'Matrix wie die mit jsQR geprüfte Referenz (Vitest donation-qr)' );
		}
		$svg = Qr::svg( (string) $cases[0]['payload'], 'QR <Test>' );
		$this->assertStringStartsWith( '<svg class="wm-donation__qr-code"', $svg );
		$this->assertStringContainsString( 'role="img"', $svg );
		$this->assertStringContainsString( '<title id="', $svg );
		$this->assertStringContainsString( 'QR &lt;Test&gt;', $svg );
		$this->assertSame( $svg, Qr::svg( (string) $cases[0]['payload'], 'QR <Test>' ), 'Aus dem Zwischenspeicher gleich' );
	}

	public function test_render_shows_bank_details_qr_and_notes(): void {
		update_option(
			'wir_mittendrin_settings_donations',
			array(
				'values' => array(
					'default_purpose' => 'Spende',
					'paypal_url'      => 'https://www.paypal.com/donate/?hosted_button_id=TEST',
					'platforms'       => "betterplace | https://www.betterplace.org/de/projects/1\nkaputt | http://unsicher.example\nohne Adresse",
					'receipt_note'    => 'Ab 300 € schicken wir dir eine Bescheinigung.',
					'charity_note'    => 'Wir sind als gemeinnützig anerkannt.',
					'supporting_url'  => '/mitglied-werden/',
				),
			)
		);
		$html = Render::render( array( 'amounts' => '25, 50.5; 100, abc, 25' ) );
		$this->assertStringContainsString( 'DE02 1203 0000 0000 2020 51', $html );
		$this->assertStringContainsString( 'data-wm-copy="DE02120300000000202051"', $html );
		$this->assertStringContainsString( '<button type="button" class="wm-donation__copy" hidden', $html, 'Kopieren nur mit JavaScript' );
		$this->assertStringContainsString( 'BYLADEM1001', $html );
		$this->assertStringContainsString( '<dd>Spende</dd>', $html );
		$this->assertStringContainsString( '<svg class="wm-donation__qr-code"', $html );
		$this->assertStringContainsString( 'you enter the amount yourself', $html );
		$this->assertStringContainsString( 'For example 25 €, 50.50 €, 100 €', $html );
		$this->assertStringContainsString( 'Donate with PayPal', $html );
		$this->assertStringContainsString( 'Donate via betterplace', $html );
		$this->assertStringNotContainsString( 'unsicher.example', $html );
		$this->assertStringContainsString( 'Bescheinigung', $html );
		$this->assertStringContainsString( 'href="/mitglied-werden/"', $html );
		$this->assertCount( 1, Settings::platforms() );

		$plain = Render::render(
			array(
				'showQr'    => false,
				'showLinks' => false,
				'showNotes' => false,
				'purpose'   => 'Jugendarbeit',
			)
		);
		$this->assertStringNotContainsString( '<svg', $plain );
		$this->assertStringNotContainsString( 'PayPal', $plain );
		$this->assertStringNotContainsString( 'Bescheinigung', $plain );
		$this->assertStringContainsString( '<dd>Jugendarbeit</dd>', $plain );
	}

	public function test_project_purpose_and_link(): void {
		$project = self::factory()->post->create(
			array(
				'post_type'   => 'vw_project',
				'post_title'  => 'Schulhof',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $project, 'wm_donation_url', 'https://spenden.example/schulhof' );
		$block = new WP_Block(
			array(
				'blockName' => 'wir-mittendrin/donation',
				'attrs'     => array(),
			),
			array(
				'postId'   => $project,
				'postType' => 'vw_project',
			)
		);
		$this->assertSame( 'Donation Schulhof', Render::purpose( array(), $block ) );
		$this->assertSame( 'Eigener Zweck', Render::purpose( array( 'purpose' => 'Eigener Zweck' ), $block ) );
		$html = Render::render( array(), '', $block );
		$this->assertStringContainsString( 'https://spenden.example/schulhof', $html );
		$this->assertStringContainsString( 'Donate online for this project', $html );
	}

	public function test_without_bank_details_and_with_provider(): void {
		delete_option( 'wir_mittendrin_settings_organization' );
		$this->assertSame( '', Render::render( array( 'showNotes' => false ) ), 'Ohne Angaben keine leere Box' );
		$this->assertSame( array(), Render::amounts( '0, -5, abc' ) );
		add_filter( 'wir_mittendrin_donation_providers', static fn() => '<div class="givewp">Formular</div><script>x</script>' );
		$html = Render::render( array() );
		$this->assertStringContainsString( 'givewp', $html );
		$this->assertStringNotContainsString( '<script', $html );
	}

	public function test_no_payment_data_is_processed(): void {
		$dir   = dirname( __DIR__, 2 ) . '/plugins/wir-mittendrin-core/src';
		$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
		foreach ( $files as $file ) {
			if ( 'php' !== $file->getExtension() || str_contains( $file->getPathname(), '/kernel/' ) ) {
				continue;
			}
			$code = (string) file_get_contents( $file->getPathname() ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
			$this->assertDoesNotMatchRegularExpression( '/\b(card_?number|credit_?card|cvv|cvc|kreditkarte|sepa_mandate)\b/i', $code, $file->getPathname() );
		}
		$this->assertNotContains( 'payment', \WirMittendrin\Core\Modules\Forms\Definition::types() );
	}
}
