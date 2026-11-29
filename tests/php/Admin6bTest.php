<?php
/**
 * Verwaltung der Teilphase 6b: Datenschutz-Checkliste, Hinweise im Cockpit, Schnellstart
 * „Kontaktseite“ und „Spendenseite“ (A07.27/28, A08, Plan §14).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Forms\Crypto\Keyring;
use WirMittendrin\Core\Modules\Forms\Kinds;
use WirMittendrin\Core\Modules\Forms\Mailer;
use WirMittendrin\Core\Modules\Privacy\Checklist;
use WirMittendrin\Theme\Admin\AdminShell;
use WirMittendrin\Theme\Admin\QuickStart;

require_once __DIR__ . '/ModuleTestTrait.php';

/**
 * Verwaltung 6b.
 */
class Admin6bTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
		delete_option( Keyring::OPTION );
		delete_option( Keyring::FALLBACK );
		delete_option( Mailer::FAILED );
		Keyring::reset();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	public function tear_down(): void {
		Keyring::reset();
		parent::tear_down();
	}

	public function test_checklist_items(): void {
		$ids = array_column( Checklist::items(), 'status', 'id' );
		foreach ( array( 'fonts', 'embeds', 'privacy-page', 'form-storage', 'spam', 'mail', 'people', 'comments' ) as $id ) {
			$this->assertArrayHasKey( $id, $ids );
		}
		$this->assertSame( 'ok', $ids['embeds'], 'Zwei Klicks als Standard' );
		$this->assertSame( 'ok', $ids['form-storage'], 'Ohne gespeicherte Nachrichten' );
		$this->assertSame( 'info', $ids['mail'] );

		$form = Kinds::create( 'contact' );
		update_post_meta( $form, 'wm_store', true );
		$this->assertSame( 1, Checklist::forms_with_storage() );
		$items = array_column( Checklist::items(), null, 'id' );
		$this->assertSame( 'warn', $items['form-storage']['status'], 'Schlüssel noch nicht in wp-config.php' );

		$request  = new WP_REST_Request( 'GET', '/wir-mittendrin/v1/privacy/checklist' );
		$response = rest_get_server()->dispatch( $request );
		$this->assertSame( 200, $response->get_status() );
		$this->assertArrayHasKey( 'integrations', $response->get_data() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertSame( 403, rest_get_server()->dispatch( $request )->get_status() );
	}

	public function test_cockpit_checks_and_card(): void {
		$this->assertSame( array(), Checklist::cockpit_checks( array() ), 'Ohne Speicherung keine Hinweise' );
		$form = Kinds::create( 'contact' );
		update_post_meta( $form, 'wm_store', true );
		Keyring::encrypt( 'x', 'y' );
		$ids = array_column( Checklist::cockpit_checks( array() ), 'id' );
		$this->assertContains( 'keyring-constant', $ids );
		$this->assertContains( 'keyring-recovery', $ids );

		Keyring::create_recovery_key();
		update_option( Mailer::FAILED, time() );
		$checks = array_column( Checklist::cockpit_checks( array() ), null, 'id' );
		$this->assertArrayNotHasKey( 'keyring-recovery', $checks );
		$this->assertSame( 'todo', $checks['mail-failed']['status'] );
		$this->assertSame( 'system', $checks['mail-failed']['group'] );

		Keyring::reset();
		add_filter( 'wir_mittendrin_encryption_key', static fn() => sodium_bin2base64( random_bytes( 32 ), SODIUM_BASE64_VARIANT_ORIGINAL ) );
		delete_option( Keyring::FALLBACK );
		$this->assertContains( 'keyring-locked', array_column( Checklist::cockpit_checks( array() ), 'id' ) );

		$data = Checklist::cockpit_data( array() );
		$this->assertSame( 0, $data['submissions']['total'] );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertArrayNotHasKey( 'submissions', Checklist::cockpit_data( array() ), 'Nur mit Recht' );
	}

	public function test_quick_start_contact_and_donation_page(): void {
		$this->assertContains( 'forms', AdminShell::creatable_modules() );
		$this->assertContains( 'donations', AdminShell::creatable_modules() );
		$result = QuickStart::contact_page(
			array(
				'title'     => 'Kontakt',
				'recipient' => 'verein@example.org',
			)
		);
		$this->assertIsArray( $result );
		$page = get_post( $result['id'] );
		$this->assertSame( 'draft', $page->post_status );
		$this->assertStringContainsString( '"formId":' . $result['formId'], $page->post_content );
		$this->assertSame( 'verein@example.org', get_post_meta( $result['formId'], 'wm_recipients', true ) );
		$this->assertSame( 'contact', get_post_meta( $result['formId'], 'wm_form_kind', true ) );
		$this->assertWPError( QuickStart::contact_page( array( 'title' => '' ) ) );
		$this->assertWPError(
			QuickStart::contact_page(
				array(
					'title'     => 'x',
					'recipient' => 'kaputt',
				)
			)
		);

		$donation = QuickStart::donation_page(
			array(
				'title'   => 'Spenden',
				'purpose' => 'Spende Jugend',
				'amounts' => '10, 20',
			)
		);
		$this->assertIsArray( $donation );
		$content = get_post( $donation['id'] )->post_content;
		$this->assertStringContainsString( '<!-- wp:wir-mittendrin/donation {"purpose":"Spende Jugend","amounts":"10, 20"} /-->', $content );
		$this->assertWPError( QuickStart::donation_page( array( 'title' => '' ) ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'author' ) ) );
		$this->assertNotContains( 'forms', AdminShell::creatable_modules(), 'Autoren legen keine Formulare an' );
	}
}
