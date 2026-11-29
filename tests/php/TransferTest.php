<?php
/**
 * Export und Import (A36, E02.23): Dateiformat, Prüfung, Vorschau, Übernehmen /
 * Zusammenführen / Überspringen, Sicherungen, Verweise, Design und Muster, Rechte
 * (T-UNIT-EXPORT-FORMAT, T-UNIT-IMPORT-VALIDATION, T-UNIT-BACKUP-SETTINGS, T-SEC-IMPORT).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Kernel\V1\Transfer\Envelope;
use WirMittendrin\Kernel\V1\Transfer\SettingsTransfer;
use WirMittendrin\Theme\Design\DesignManager;

/**
 * @covers \WirMittendrin\Kernel\V1\Transfer\Envelope
 * @covers \WirMittendrin\Kernel\V1\Transfer\SettingsTransfer
 * @covers \WirMittendrin\Theme\Admin\TransferController
 * @covers \WirMittendrin\Theme\Admin\PatternTransfer
 */
class TransferTest extends WP_Test_REST_TestCase {

	private int $admin;
	private int $editor;

	public function set_up(): void {
		parent::set_up();
		$this->admin  = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$this->editor = self::factory()->user->create( array( 'role' => 'editor' ) );
		do_action( 'rest_api_init' );
		wp_set_current_user( $this->admin );
	}

	private function transfer(): SettingsTransfer {
		return new SettingsTransfer( Kernel::instance()->registry, Kernel::instance()->store );
	}

	private function publish( string $section, array $values ): void {
		$store = Kernel::instance()->store;
		$store->publish( $section, $store->save_draft( $section, $values, $store->etag( $section ) ) );
	}

	private function rest( string $method, string $path, array $body = array() ): WP_REST_Response {
		$request = new WP_REST_Request( $method, '/wir-mittendrin/v1/transfer' . $path );
		if ( 'GET' === $method ) {
			$request->set_query_params( $body );
		} else {
			$request->set_header( 'Content-Type', 'application/json' );
			$request->set_body( (string) wp_json_encode( $body ) );
		}
		return rest_get_server()->dispatch( $request );
	}

	public function test_envelope_has_version_generator_and_checksum(): void {
		$file = Envelope::create(
			Envelope::SETTINGS,
			array(
				'sections' => array(
					'b' => 1,
					'a' => array(
						'y' => 2,
						'x' => 1,
					),
				),
			)
		);
		$this->assertSame( 'wir-mittendrin-settings', $file['format'] );
		$this->assertSame( 1, $file['schema_version'] );
		$this->assertSame( 'Wir-mittendrin', $file['generator']['name'] );
		$this->assertMatchesRegularExpression( '/^sha256:[0-9a-f]{64}$/', $file['checksum'] );
		$this->assertSame(
			Envelope::checksum(
				array(
					'sections' => array(
						'a' => array(
							'x' => 1,
							'y' => 2,
						),
						'b' => 1,
					),
				)
			),
			$file['checksum'],
			'Reihenfolge der Schlüssel egal'
		);
		$parsed = Envelope::parse( (string) wp_json_encode( $file ) );
		$this->assertIsArray( $parsed );
		$this->assertSame( $file['payload'], $parsed['payload'] );
	}

	public function test_damaged_or_foreign_files_are_rejected(): void {
		$file = Envelope::create( Envelope::SETTINGS, array( 'sections' => array( 'organization' => array( 'name' => 'A' ) ) ) );

		$changed = $file;
		$changed['payload']['sections']['organization']['name'] = 'B';
		$this->assertSame( 'wir_mittendrin_import_checksum', Envelope::parse( (string) wp_json_encode( $changed ) )->get_error_code() );

		$newer                   = $file;
		$newer['schema_version'] = 2;
		$this->assertSame( 'wir_mittendrin_import_version', Envelope::parse( (string) wp_json_encode( $newer ) )->get_error_code() );

		$this->assertSame( 'wir_mittendrin_import_not_json', Envelope::parse( 'a:1:{s:1:"a";s:1:"b";}' )->get_error_code(), 'serialisierte PHP-Daten werden nie gelesen' );
		$this->assertSame( 'wir_mittendrin_import_format', Envelope::parse( '{"format":"other","schema_version":1,"payload":{}}' )->get_error_code() );
		$this->assertSame( 'wir_mittendrin_import_format', Envelope::parse( (string) wp_json_encode( $file ), Envelope::DESIGN )->get_error_code() );
		$this->assertSame( 'wir_mittendrin_import_too_large', Envelope::parse( str_repeat( ' ', Envelope::MAX_BYTES + 1 ) )->get_error_code() );
		$deep = str_repeat( '[', 40 ) . str_repeat( ']', 40 );
		$this->assertSame( 'wir_mittendrin_import_not_json', Envelope::parse( $deep )->get_error_code(), 'Tiefe begrenzt' );
	}

	public function test_export_contains_only_allowed_sections_with_published_values(): void {
		$this->publish( 'organization', array( 'name' => 'Export e. V.' ) );
		$file = $this->transfer()->export( array( 'organization', 'gibt-es-nicht' ) );
		$this->assertSame( array( 'organization' ), array_keys( $file['payload']['sections'] ) );
		$this->assertSame( 'Export e. V.', $file['payload']['sections']['organization']['name'] );

		wp_set_current_user( $this->editor );
		$this->assertSame( array(), $this->transfer()->sections(), 'Redakteure dürfen keine Einstellungsbereiche übertragen' );
	}

	public function test_apply_merge_and_skip(): void {
		$this->publish(
			'organization',
			array(
				'name'  => 'Hier e. V.',
				'email' => '',
				'phone' => '0123',
			)
		);
		$payload = array(
			'sections' => array(
				'organization' => array(
					'name'  => 'Dort e. V.',
					'email' => 'info@example.org',
				),
			),
		);
		$preview = $this->transfer()->preview( $payload )['sections']['organization'];
		$this->assertSame( 'changed', $preview['status'] );
		$this->assertContains( 'name', array_column( $preview['changes']['apply'], 'key' ) );
		$this->assertNotContains( 'name', array_column( $preview['changes']['merge'], 'key' ), 'Zusammenführen lässt geänderte Werte stehen' );

		$merge = $this->transfer()->import( $payload, array( 'organization' => 'merge' ) );
		$this->assertSame( 'merged', $merge['organization']['status'] );
		$org = Kernel::instance()->store->published( 'organization' );
		$this->assertSame( 'Hier e. V.', $org['name'] );
		$this->assertSame( 'info@example.org', $org['email'] );
		$this->assertSame( '0123', $org['phone'] );

		$apply = $this->transfer()->import( $payload, array( 'organization' => 'apply' ) );
		$this->assertSame( 'applied', $apply['organization']['status'] );
		$org = Kernel::instance()->store->published( 'organization' );
		$this->assertSame( 'Dort e. V.', $org['name'] );
		$this->assertSame( '', $org['phone'], 'Übernehmen: fehlende Werte auf den Standard' );

		$this->assertSame( 'skipped', $this->transfer()->import( $payload, array() )['organization']['status'] );
	}

	public function test_import_creates_backup_and_can_be_restored(): void {
		$this->publish( 'organization', array( 'name' => 'Vorher e. V.' ) );
		$before = count( Kernel::instance()->store->backups( 'organization' ) );
		$this->transfer()->import( array( 'sections' => array( 'organization' => array( 'name' => 'Nachher e. V.' ) ) ), array( 'organization' => 'apply' ) );
		$store   = Kernel::instance()->store;
		$backups = $store->backups( 'organization' );
		$this->assertCount( $before + 1, $backups );
		$this->assertSame( 'Vorher e. V.', $backups[0]['values']['name'] );
		$store->publish( 'organization', $store->restore( 'organization', 0, $store->etag( 'organization' ) ) );
		$this->assertSame( 'Vorher e. V.', $store->published( 'organization' )['name'] );
	}

	public function test_references_unknown_keys_drafts_and_invalid_values(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->publish( 'organization', array( 'imprint_page' => $page ) );
		$payload = array(
			'sections' => array(
				'organization' => array(
					'name'          => 'Neu e. V.',
					'imprint_page'  => 999,
					'gibt_es_nicht' => 'x',
				),
			),
		);
		$preview = $this->transfer()->preview( $payload )['sections']['organization'];
		$this->assertCount( 2, $preview['warnings'], wp_json_encode( $preview['warnings'] ) );
		$this->transfer()->import( $payload, array( 'organization' => 'apply' ) );
		$org = Kernel::instance()->store->published( 'organization' );
		$this->assertSame( $page, $org['imprint_page'], 'Verweis auf eine Seite dieser Webseite bleibt' );
		$this->assertArrayNotHasKey( 'gibt_es_nicht', $org );

		$store = Kernel::instance()->store;
		$store->save_draft( 'organization', array( 'name' => 'Entwurf' ), $store->etag( 'organization' ) );
		$this->assertSame( 'error', $this->transfer()->import( $payload, array( 'organization' => 'apply' ) )['organization']['status'], 'offener Entwurf' );
		$store->discard( 'organization', $store->etag( 'organization' ) );

		$invalid = array( 'sections' => array( 'organization' => array( 'iban' => 'DE00 1234' ) ) );
		$this->assertSame( 'error', $this->transfer()->preview( $invalid )['sections']['organization']['status'] );
		$this->assertSame( 'error', $this->transfer()->import( $invalid, array( 'organization' => 'apply' ) )['organization']['status'] );

		$unknown = $this->transfer()->preview( array( 'sections' => array( 'gibt-es-nicht' => array( 'a' => 1 ) ) ) )['sections']['gibt-es-nicht'];
		$this->assertSame( 'unknown', $unknown['status'] );
	}

	public function test_fresh_export_is_identical_and_types_survive_saving(): void {
		$attachment = self::factory()->attachment->create_object(
			array(
				'file'           => 'logo.png',
				'post_mime_type' => 'image/png',
			)
		);
		$this->publish(
			'organization',
			array(
				'logo_dark'     => $attachment,
				'opening_hours' => "Di 15–18 Uhr\nDo 15–18 Uhr",
			)
		);
		$org = Kernel::instance()->store->published( 'organization' );
		$this->assertSame( $attachment, $org['logo_dark'], 'Logo-ID bleibt eine Zahl (vorher: Text)' );
		$this->assertSame( "Di 15–18 Uhr\nDo 15–18 Uhr", $org['opening_hours'], 'Zeilenumbrüche der Öffnungszeiten bleiben' );
		$this->assertSame( "Zeile 1\nZeile 2", Kernel::instance()->registry->validate( 'organization', array( 'description' => "Zeile 1\nZeile 2<script>x</script>" ) )['description'] );

		$file    = $this->transfer()->export();
		$decoded = json_decode( (string) wp_json_encode( $file ), true );
		foreach ( $this->transfer()->preview( $decoded['payload'] )['sections'] as $id => $section ) {
			$this->assertSame( 'same', $section['status'], "$id: frischer Export ist identisch" );
		}
	}

	public function test_every_id_setting_is_marked_as_reference(): void {
		$registry = Kernel::instance()->registry;
		foreach ( array_keys( $registry->sections() ) as $section ) {
			foreach ( $registry->settings( $section ) as $key => $setting ) {
				$int = 'integer' === $setting['type'] || 'integer' === ( $setting['schema']['items']['type'] ?? '' );
				if ( $int && preg_match( '/(logo|_page|image|media|_id$|_ids$)/', $key ) ) {
					$this->assertNotSame( '', $setting['ref'], "$section.$key verweist auf Inhalte und braucht 'ref'" );
				}
			}
		}
		$this->assertSame( 'attachment', $registry->references( 'organization' )['logo_dark'] );
		$this->assertSame( 'attachment', $registry->references( 'layout' )['footer_partner_logos'] );
	}

	public function test_design_export_and_import_with_backup(): void {
		$slug = DesignManager::active();
		$file = DesignManager::export( $slug );
		$this->assertSame( $slug, $file['design'] );
		$this->assertArrayNotHasKey( 'header_button_url', $file['layout'], 'Button im Kopfbereich gehört nicht zum Design' );

		$payload = $file;
		$payload['data']['styles']['color']['background'] = '#fafafa';
		$payload['data']['styles']['css']                 = 'body{background:url(javascript:alert(1))}';
		$payload['parts'][]                               = array(
			'slug'    => 'header',
			'title'   => 'Kopf',
			'area'    => 'header',
			'content' => '<!-- wp:paragraph --><p>Kopf<script>alert(1)</script></p><!-- /wp:paragraph -->',
		);
		$preview = DesignManager::import_preview( $payload );
		$this->assertSame( 'changed', $preview['status'] );
		$this->assertContains( 'styles.color.background', $preview['changes'] );

		$backups = count( DesignManager::backups() );
		$this->assertTrue( DesignManager::import( $payload ) );
		$this->assertCount( $backups + 1, DesignManager::backups() );
		$this->assertSame( 'import', DesignManager::backups()[0]['reason'] );
		$this->assertSame( '#fafafa', DesignManager::current_user_data()['styles']['color']['background'] );
		$parts = DesignManager::custom_parts();
		$this->assertCount( 1, $parts );
		$this->assertStringNotContainsString( '<script', $parts[0]['content'] );

		$this->assertSame( 'wir_mittendrin_unknown_design', DesignManager::import( array( 'design' => 'gibt-es-nicht' ) )->get_error_code() );
	}

	public function test_patterns_are_added_never_overwritten_and_sanitized(): void {
		$existing = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_title'   => 'Spendenaufruf',
				'post_content' => '<!-- wp:paragraph --><p>Alt</p><!-- /wp:paragraph -->',
			)
		);
		$file     = Envelope::create(
			Envelope::PATTERNS,
			array(
				'patterns' => array(
					array(
						'title'      => 'Spendenaufruf',
						'content'    => '<!-- wp:paragraph --><p onclick="x()">Neu<script>alert(1)</script></p><!-- /wp:paragraph -->',
						'sync'       => 'unsynced',
						'categories' => array( 'Aufrufe' ),
					),
					array(
						'title'   => 'Ohne Blöcke',
						'content' => '<p>Nur Text</p>',
					),
				),
			)
		);
		$preview  = $this->rest( 'POST', '/preview', array( 'file' => wp_json_encode( $file ) ) );
		$this->assertSame( 200, $preview->get_status() );
		$this->assertCount( 1, $preview->get_data()['items']['patterns']['items'] );
		$this->assertTrue( $preview->get_data()['items']['patterns']['items'][0]['exists'] );

		$import = $this->rest(
			'POST',
			'/import',
			array(
				'file'    => wp_json_encode( $file ),
				'choices' => array( 'patterns' => 'apply' ),
			)
		);
		$this->assertSame( 1, $import->get_data()['results']['patterns']['changed'] );
		$this->assertSame( '<!-- wp:paragraph --><p>Alt</p><!-- /wp:paragraph -->', get_post( $existing )->post_content, 'vorhandenes Muster unverändert' );
		$new = get_posts(
			array(
				'post_type' => 'wp_block',
				'title'     => 'Spendenaufruf (imported)',
			)
		);
		$this->assertCount( 1, $new );
		$this->assertStringNotContainsString( '<script', $new[0]->post_content );
		$this->assertStringNotContainsString( 'onclick', $new[0]->post_content );
		$this->assertSame( 'unsynced', get_post_meta( $new[0]->ID, 'wp_pattern_sync_status', true ) );
		$this->assertSame( array( 'Aufrufe' ), wp_get_post_terms( $new[0]->ID, 'wp_pattern_category', array( 'fields' => 'names' ) ) );
	}

	public function test_rest_round_trip_and_permissions(): void {
		$this->publish( 'organization', array( 'name' => 'Rundweg e. V.' ) );
		$index = $this->rest( 'GET', '' );
		$this->assertSame( 200, $index->get_status() );
		$this->assertArrayHasKey( 'organization', $index->get_data()['sections'] );
		$this->assertSame( 'private, no-store', $index->get_headers()['Cache-Control'] );

		$export = $this->rest(
			'GET',
			'/export',
			array(
				'type'     => 'settings',
				'sections' => array( 'organization' ),
			)
		);
		$this->assertSame( 200, $export->get_status() );
		$file = (string) wp_json_encode( $export->get_data() );

		$this->publish( 'organization', array( 'name' => 'Geändert e. V.' ) );
		$preview = $this->rest( 'POST', '/preview', array( 'file' => $file ) );
		$this->assertSame( 'changed', $preview->get_data()['items']['organization']['status'] );
		$import = $this->rest(
			'POST',
			'/import',
			array(
				'file'    => $file,
				'choices' => array( 'organization' => 'apply' ),
			)
		);
		$this->assertSame( 'applied', $import->get_data()['results']['organization']['status'] );
		$this->assertSame( 'Rundweg e. V.', Kernel::instance()->store->published( 'organization' )['name'] );

		$this->assertSame( 400, $this->rest( 'POST', '/preview', array( 'file' => '{}' ) )->get_status() );
		$this->assertSame(
			400,
			$this->rest(
				'POST',
				'/import',
				array(
					'file'    => $file,
					'choices' => array( 'organization' => 'drop' ),
				)
			)->get_status()
		);

		wp_set_current_user( $this->editor );
		$this->assertSame( 403, $this->rest( 'GET', '' )->get_status() );
		$this->assertSame( 403, $this->rest( 'POST', '/import', array( 'file' => $file ) )->get_status() );
		wp_set_current_user( 0 );
		$this->assertSame( 401, $this->rest( 'GET', '/export', array( 'type' => 'settings' ) )->get_status() );
	}
}
