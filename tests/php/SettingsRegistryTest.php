<?php
/**
 * Einstellungs-Registry und Speicher (T-UNIT-REGISTRY, T-UNIT-SETTINGS-DRAFT, ADR-022).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Kernel\V1\Settings\ConflictException;
use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;

/**
 * Test-IDs (Testkatalog): T-UNIT-REGISTRY-OWNER.
 *
 * @covers \WirMittendrin\Kernel\V1\Settings\Registry
 * @covers \WirMittendrin\Kernel\V1\Settings\Store
 */
class SettingsRegistryTest extends WP_UnitTestCase {

	private Registry $registry;
	private Store $store;

	public function set_up(): void {
		parent::set_up();
		$this->registry = new Registry();
		$this->registry->register_section( 'demo', array( 'label' => 'Demo' ) );
		$this->registry->register(
			'demo',
			'title',
			array(
				'default' => 'Standard',
				'label'   => 'Titel',
			)
		);
		$this->registry->register(
			'demo',
			'enabled',
			array(
				'type'    => 'boolean',
				'default' => false,
				'label'   => 'Aktiv',
				'mode'    => Registry::MODE_EXPERT,
			)
		);
		$this->store = new Store( $this->registry );
	}

	public function test_duplicate_key_is_rejected_in_debug_mode(): void {
		$this->expectException( LogicException::class );
		$this->registry->register( 'demo', 'title', array( 'label' => 'Noch einmal' ) );
	}

	public function test_invalid_keys_and_unknown_sections_are_rejected(): void {
		$this->expectException( InvalidArgumentException::class );
		$this->registry->register( 'unbekannt', 'x', array() );
	}

	public function test_schema_and_defaults(): void {
		$schema = $this->registry->schema( 'demo' );
		$this->assertFalse( $schema['additionalProperties'] );
		$this->assertSame( 'boolean', $schema['properties']['enabled']['type'] );
		$this->assertSame(
			array(
				'title'   => 'Standard',
				'enabled' => false,
			),
			$this->registry->defaults( 'demo' )
		);
	}

	public function test_kernel_registry_has_no_duplicate_keys_and_known_owners(): void {
		$registry = Kernel::instance()->registry;
		foreach ( $registry->sections() as $id => $section ) {
			$this->assertContains( $section['owner'], array( 'kernel', 'theme', 'plugin' ), $id );
			foreach ( $registry->settings( $id ) as $key => $setting ) {
				$this->assertNotSame( '', $setting['label'], "$id.$key braucht eine Bezeichnung" );
			}
		}
		$this->assertTrue( $registry->has_section( 'organization' ) );
		$this->assertTrue( $registry->has_section( 'modules' ) );
	}

	public function test_search_index_only_contains_visible_sections(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertSame( array(), $this->registry->search_index() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->assertCount( 2, $this->registry->search_index() );
	}

	public function test_draft_is_not_published_until_publish(): void {
		$etag = $this->store->etag( 'demo' );
		$etag = $this->store->save_draft( 'demo', array( 'title' => 'Neu' ), $etag );

		$this->assertSame( 'Standard', $this->store->published( 'demo' )['title'] );
		$this->assertSame( 'Neu', $this->store->effective( 'demo', true )['title'] );
		$this->assertSame( array( 'title' => 'Neu' ), $this->store->draft( 'demo' )['changes'] );

		$this->store->publish( 'demo', $etag );
		$this->assertSame( 'Neu', $this->store->published( 'demo' )['title'] );
		$this->assertSame( array(), $this->store->draft( 'demo' )['changes'] );
		$this->assertCount( 1, $this->store->backups( 'demo' ) );
	}

	public function test_draft_only_stores_differences(): void {
		$etag = $this->store->save_draft( 'demo', array( 'title' => 'Standard' ), $this->store->etag( 'demo' ) );
		$this->assertSame( array(), $this->store->draft( 'demo' )['changes'] );
		$this->assertNotSame( '', $etag );
	}

	/**
	 * T-UNIT-REGISTRY-DRAFT (8-1): Der Entwurf merkt sich die veröffentlichte Revision, auf der er
	 * beruht; Veröffentlichen erhöht sie und legt eine Sicherung an.
	 */
	public function test_draft_records_base_revision_and_publish_creates_backup(): void {
		$etag  = $this->store->save_draft( 'demo', array( 'title' => 'Eins' ), $this->store->etag( 'demo' ) );
		$draft = $this->store->draft( 'demo' );
		$this->assertArrayHasKey( 'base_revision', $draft );
		$base    = (int) $draft['base_revision'];
		$backups = count( $this->store->backups( 'demo' ) );
		$etag    = $this->store->publish( 'demo', $etag );
		$this->assertSame( $backups + 1, count( $this->store->backups( 'demo' ) ), 'Sicherung beim Veröffentlichen' );

		$this->store->save_draft( 'demo', array( 'title' => 'Zwei' ), $etag );
		$this->assertSame( $base + 1, (int) $this->store->draft( 'demo' )['base_revision'], 'neuer Entwurf beruht auf der neuen Revision' );
		$this->assertSame( array( 'title' => 'Zwei' ), $this->store->draft( 'demo' )['changes'], 'nur Differenzen' );
	}

	public function test_stale_etag_raises_conflict_instead_of_overwriting(): void {
		$stale = $this->store->etag( 'demo' );
		$this->store->save_draft( 'demo', array( 'title' => 'Von Anna' ), $stale );

		try {
			$this->store->save_draft( 'demo', array( 'title' => 'Von Ben' ), $stale );
			$this->fail( 'Ein veralteter Stand muss einen Konflikt auslösen.' );
		} catch ( ConflictException $conflict ) {
			$this->assertSame( array( 'title' => 'Von Anna' ), $conflict->changes );
			$this->assertSame( $this->store->etag( 'demo' ), $conflict->current_etag );
		}
		$this->assertSame( 'Von Anna', $this->store->draft( 'demo' )['changes']['title'] );
	}

	public function test_publish_after_someone_else_published_is_a_conflict(): void {
		$etag_anna = $this->store->save_draft( 'demo', array( 'title' => 'A' ), $this->store->etag( 'demo' ) );
		$this->store->publish( 'demo', $etag_anna );

		$this->expectException( ConflictException::class );
		$this->store->publish( 'demo', $etag_anna );
	}

	public function test_reset_and_discard(): void {
		$etag = $this->store->save_draft( 'demo', array( 'title' => 'X' ), $this->store->etag( 'demo' ) );
		$etag = $this->store->publish( 'demo', $etag );
		$etag = $this->store->reset( 'demo', array( 'title' ), $etag );
		$this->assertSame( 'Standard', $this->store->effective( 'demo', true )['title'] );
		$this->store->discard( 'demo', $etag );
		$this->assertSame( 'X', $this->store->effective( 'demo', true )['title'] );
	}

	public function test_unknown_stored_keys_are_ignored(): void {
		update_option(
			'wir_mittendrin_settings_demo',
			array(
				'values'   => array(
					'title'  => 'Ok',
					'hacked' => '<script>',
				),
				'revision' => 3,
			)
		);
		$this->assertSame(
			array(
				'title'   => 'Ok',
				'enabled' => false,
			),
			$this->store->published( 'demo' )
		);
	}
}
