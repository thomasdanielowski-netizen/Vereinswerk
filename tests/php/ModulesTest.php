<?php
/**
 * Phase 6a, Modul-Infrastruktur: Inhaltstypen, Rechte, Modulschalter, kein Datenverlust
 * (A03.29–37, A34.12–19, ADR-034).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Capabilities;
use WirMittendrin\Core\Modules\ModuleRegistry;
use WirMittendrin\Core\Modules\Templates;

/**
 * Test-IDs (Testkatalog): T-UNIT-CPT-PROJECT, T-UNIT-PROGRESS, T-UNIT-CPT-PERSON, T-UNIT-CPT-PARTNER.
 *
 * @covers \WirMittendrin\Core\Modules\ModuleRegistry
 * @covers \WirMittendrin\Core\Modules\Capabilities
 * @covers \WirMittendrin\Core\Modules\Content
 * @covers \WirMittendrin\Core\Modules\Templates
 * @covers \WirMittendrin\Core\Modules\Editor
 */
class ModulesTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
	}

	/**
	 * Module veröffentlicht setzen (wie nach „Veröffentlichen“ in der Verwaltung).
	 *
	 * @param array<string,bool> $values Werte.
	 */
	private function set_modules( array $values ): void {
		update_option( 'wir_mittendrin_settings_modules', array( 'values' => $values ) );
	}

	public function tear_down(): void {
		delete_option( 'wir_mittendrin_settings_modules' );
		parent::tear_down();
	}

	public function test_all_content_modules_are_active_by_default(): void {
		$this->assertSame( array( 'projects', 'events', 'people', 'partners', 'donations', 'membership', 'forms', 'downloads' ), array_keys( ModuleRegistry::active() ) );
		foreach ( array( 'vw_project', 'vw_event', 'vw_person', 'vw_partner' ) as $type ) {
			$object = get_post_type_object( $type );
			$this->assertNotNull( $object, $type );
			$this->assertTrue( $object->show_in_rest );
			$this->assertTrue( post_type_supports( $type, 'revisions' ) );
			$this->assertTrue( $object->map_meta_cap );
			$this->assertStringEndsWith( substr( $type, 3 ), $object->cap->edit_post );
		}
	}

	public function test_blocks_of_switched_off_modules_are_not_offered(): void {
		$this->set_modules(
			array(
				'projects'   => false,
				'events'     => false,
				'people'     => false,
				'partners'   => false,
				'donations'  => false,
				'membership' => false,
				'forms'      => false,
				'downloads'  => false,
			)
		);
		$off = ModuleRegistry::disabled_blocks();
		foreach ( array( 'wir-mittendrin/progress', 'wir-mittendrin/event-calendar', 'wir-mittendrin/downloads', 'wir-mittendrin/details', 'wir-mittendrin/form', 'wir-mittendrin/form-field', 'wir-mittendrin/donation' ) as $block ) {
			$this->assertContains( $block, $off );
		}
		$this->assertSame( array(), ModuleRegistry::active() );
		$this->set_modules( array( 'events' => false ) );
		$this->assertNotContains( 'wir-mittendrin/details', ModuleRegistry::disabled_blocks(), 'Angaben bleiben, solange ein Inhaltsmodul an ist' );
	}

	public function test_dynamic_blocks_render_on_the_server(): void {
		$registry = WP_Block_Type_Registry::get_instance();
		foreach ( array( 'details', 'progress', 'event-calendar', 'query-filter' ) as $name ) {
			$type = $registry->get_registered( 'wir-mittendrin/' . $name );
			$this->assertNotNull( $type, $name );
			$this->assertTrue( $type->is_dynamic(), $name );
		}
	}

	public function test_roles_get_capabilities_like_posts(): void {
		Capabilities::grant();
		$editor      = get_role( 'editor' );
		$author      = get_role( 'author' );
		$contributor = get_role( 'contributor' );
		$this->assertTrue( $editor->has_cap( 'edit_others_vw_events' ) );
		$this->assertTrue( $author->has_cap( 'publish_vw_projects' ) );
		$this->assertFalse( $author->has_cap( 'edit_others_vw_projects' ) );
		$this->assertTrue( $contributor->has_cap( 'edit_vw_people' ) );
		$this->assertFalse( $contributor->has_cap( 'publish_vw_people' ) );
		$this->assertFalse( get_role( 'subscriber' )->has_cap( 'edit_vw_partners' ) );
	}

	public function test_permissions_are_enforced_on_the_server(): void {
		$author_a = self::factory()->user->create( array( 'role' => 'author' ) );
		$author_b = self::factory()->user->create( array( 'role' => 'author' ) );
		$post     = self::factory()->post->create(
			array(
				'post_type'   => 'vw_project',
				'post_author' => $author_a,
			)
		);
		wp_set_current_user( $author_b );
		$this->assertFalse( current_user_can( 'edit_post', $post ) );
		$req = new WP_REST_Request( 'POST', '/wp/v2/vw_project/' . $post );
		$req->set_param( 'title', 'Übernommen' );
		$this->assertSame( 403, rest_do_request( $req )->get_status() );
		wp_set_current_user( $author_a );
		$this->assertTrue( current_user_can( 'edit_post', $post ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertTrue( current_user_can( 'edit_post', $post ) );
		$this->assertTrue( current_user_can( 'delete_post', $post ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$req = new WP_REST_Request( 'POST', '/wp/v2/vw_event' );
		$req->set_param( 'title', 'Darf nicht' );
		$this->assertSame( 403, rest_do_request( $req )->get_status() );
	}

	public function test_meta_requires_edit_rights_in_rest(): void {
		$post = self::factory()->post->create( array( 'post_type' => 'vw_project' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'contributor' ) ) );
		$this->assertFalse( current_user_can( 'edit_post_meta', $post, 'wm_funding_goal' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertTrue( current_user_can( 'edit_post_meta', $post, 'wm_funding_goal' ) );
	}

	public function test_fixed_terms_exist_and_cannot_be_deleted(): void {
		foreach ( array( 'geplant', 'in-vorbereitung', 'laufend', 'abgeschlossen' ) as $slug ) {
			$this->assertNotNull( term_exists( $slug, 'vw_project_status' ), $slug );
		}
		$this->assertNotNull( term_exists( 'vorstand', 'vw_person_group' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$term = get_term_by( 'slug', 'laufend', 'vw_project_status' );
		$this->assertFalse( current_user_can( 'delete_term', $term->term_id ) );
		$own = self::factory()->term->create( array( 'taxonomy' => 'vw_person_group' ) );
		$this->assertTrue( current_user_can( 'delete_term', $own ), 'eigene Gruppen dürfen gelöscht werden' );
	}

	public function test_content_survives_deactivation_and_theme_switch(): void {
		$post = self::factory()->post->create(
			array(
				'post_type'  => 'vw_project',
				'post_title' => 'Schulgarten',
			)
		);
		update_post_meta( $post, 'wm_funding_goal', 100000 );
		ModuleRegistry::deactivate();
		$this->assertSame( 'Schulgarten', get_post( $post )->post_title );
		$this->assertSame( 100000, (int) get_post_meta( $post, 'wm_funding_goal', true ) );
		$this->assertFalse( wp_next_scheduled( 'wir_mittendrin_extend_occurrences' ) );
		ModuleRegistry::activate();
		$this->assertSame( Capabilities::VERSION, get_option( Capabilities::OPTION ) );
		// Anderes Block-Theme: Das Plugin bringt eigene Templates mit, die Inhalte bleiben lesbar.
		$this->assertStringContainsString( 'wp:post-content', Templates::single( 'vw_project' ) );
		$this->assertStringContainsString( 'wp:wir-mittendrin/details', Templates::single( 'vw_event' ) );
		$this->assertStringContainsString( '"inherit":true', Templates::archive( 'vw_partner' ) );
		$this->assertStringContainsString( 'wp:wir-mittendrin/progress', Templates::single( 'vw_project' ) );
	}

	public function test_fallback_templates_are_registered_for_block_themes(): void {
		$this->assertTrue( wp_is_block_theme() );
		$registry = WP_Block_Templates_Registry::get_instance();
		$this->assertTrue( $registry->is_registered( 'wir-mittendrin-core//single-vw_project' ) );
		$this->assertTrue( $registry->is_registered( 'wir-mittendrin-core//archive-vw_event' ) );
		$this->assertFalse( $registry->is_registered( 'wir-mittendrin-core//archive-vw_person' ), 'Personen haben keine Übersichtsseite' );
		// Das Theme hat eigene Templates gleichen Namens; sie haben Vorrang.
		$template = get_block_template( get_stylesheet() . '//single-vw_project' );
		$this->assertNotNull( $template );
		$this->assertStringContainsString( 'hidden-project-single', $template->content );
	}

	public function test_uninstall_keeps_data_unless_chosen(): void {
		$post = self::factory()->post->create( array( 'post_type' => 'vw_partner' ) );
		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'wir-mittendrin-core/wir-mittendrin-core.php' );
		}
		$file = dirname( WIR_MITTENDRIN_CORE_FILE ) . '/uninstall.php';
		include $file;
		$this->assertNotNull( get_post( $post ), 'Standard: nichts löschen' );
		update_option( 'wir_mittendrin_delete_data_on_uninstall', true );
		include $file;
		$this->assertNull( get_post( $post ) );
		$this->assertFalse( get_role( 'editor' )->has_cap( 'edit_vw_partners' ) );
		delete_option( 'wir_mittendrin_delete_data_on_uninstall' );
		Capabilities::grant();
		update_option( Capabilities::OPTION, Capabilities::VERSION );
		\WirMittendrin\Core\Modules\Events\Occurrences::install();
	}

	public function test_editor_script_only_on_module_screens(): void {
		set_current_screen( 'edit-post' );
		\WirMittendrin\Core\Modules\Editor::enqueue();
		$this->assertFalse( wp_script_is( 'wir-mittendrin-modules', 'enqueued' ) );
		$screen                    = WP_Screen::get( 'vw_event' );
		$screen->post_type         = 'vw_event';
		$GLOBALS['current_screen'] = $screen;
		\WirMittendrin\Core\Modules\Editor::enqueue();
		$this->assertTrue( wp_script_is( 'wir-mittendrin-modules', 'enqueued' ) );
		$GLOBALS['current_screen'] = null;
	}

	public function test_rewrite_flush_only_when_modules_change(): void {
		delete_option( 'wir_mittendrin_modules_rewrite' );
		ModuleRegistry::maybe_flush();
		$hash = get_option( 'wir_mittendrin_modules_rewrite' );
		$this->assertNotEmpty( $hash );
		ModuleRegistry::maybe_flush();
		$this->assertSame( $hash, get_option( 'wir_mittendrin_modules_rewrite' ) );
	}
}
