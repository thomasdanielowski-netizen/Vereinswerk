<?php
/**
 * Phase 6a, Theme-Anteil der Inhaltsmodule: Übersicht (A08.06/07/16/17), Schnellstart-Rechte,
 * modulgebundene Boxen in ganzen Seiten (A18.32), Modul-Vorlagen und Templates (A09).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Admin\AdminShell;
use WirMittendrin\Theme\Admin\Cockpit;
use WirMittendrin\Theme\Editor\PatternLibrary;

/**
 * @covers \WirMittendrin\Theme\Admin\Cockpit
 * @covers \WirMittendrin\Theme\Editor\PatternLibrary
 * @covers \WirMittendrin\Theme\Admin\AdminShell
 */
class ThemeModulesTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
	}

	public function tear_down(): void {
		delete_option( 'wir_mittendrin_settings_modules' );
		parent::tear_down();
	}

	public function test_cockpit_shows_projects_and_upcoming_events(): void {
		$editor = self::factory()->user->create( array( 'role' => 'editor' ) );
		wp_set_current_user( $editor );
		$project = self::factory()->post->create(
			array(
				'post_type'  => 'vw_project',
				'post_title' => 'Schulgarten',
			)
		);
		wp_set_object_terms( $project, 'laufend', 'vw_project_status' );
		$event = self::factory()->post->create(
			array(
				'post_type'  => 'vw_event',
				'post_title' => 'Sommerfest',
			)
		);
		update_post_meta( $event, 'wm_start', ( new DateTimeImmutable( '+3 days', wp_timezone() ) )->format( 'Y-m-d' ) . 'T15:00' );
		\WirMittendrin\Core\Modules\Events\Occurrences::sync( $event );
		$modules = Cockpit::modules();
		$this->assertSame( 'Schulgarten', $modules['projects']['items'][0]['title'] );
		$this->assertStringContainsString( 'post-new.php?post_type=vw_project', $modules['projects']['newUrl'] );
		$this->assertSame( 'Sommerfest', $modules['events']['items'][0]['title'] );
		$this->assertStringContainsString( '3:00', $modules['events']['items'][0]['meta'] );
		$this->assertArrayHasKey( 'modules', Cockpit::data() );
	}

	public function test_cockpit_hides_modules_without_rights(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertSame( array(), Cockpit::modules() );
		$this->assertSame( array(), AdminShell::creatable_modules() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'contributor' ) ) );
		$this->assertSame( array( 'projects', 'events', 'people', 'partners' ), AdminShell::creatable_modules() );
		$this->assertNotSame( '', Cockpit::modules()['projects']['newUrl'], 'Mitarbeiter dürfen Entwürfe anlegen' );
	}

	public function test_static_boxes_become_module_sections_in_whole_pages(): void {
		$this->assertSame( 'wir-mittendrin/abschnitt-projekte-karten', PatternLibrary::bound_to_module( 'wir-mittendrin/box-projekt' ) );
		$content = PatternLibrary::content( 'wir-mittendrin/startseite-projekte' );
		$this->assertStringContainsString( '"postType":"vw_project"', $content );
		update_option( 'wir_mittendrin_settings_modules', array( 'values' => array( 'projects' => false ) ) );
		$this->assertSame( 'wir-mittendrin/box-projekt', PatternLibrary::bound_to_module( 'wir-mittendrin/box-projekt' ) );
		$this->assertStringNotContainsString( '"postType":"vw_project"', PatternLibrary::content( 'wir-mittendrin/startseite-projekte' ) );
		$this->assertSame( 'wir-mittendrin/aufruf', PatternLibrary::bound_to_module( 'wir-mittendrin/aufruf' ) );
	}

	public function test_module_patterns_are_registered_with_module_metadata(): void {
		$registry = WP_Block_Patterns_Registry::get_instance();
		$meta     = PatternLibrary::meta();
		foreach ( array(
			'abschnitt-projekte-karten' => 'projects',
			'abschnitt-termine-liste'   => 'events',
			'abschnitt-vorstand'        => 'people',
			'abschnitt-partner-logos'   => 'partners',
			'seite-kalender'            => 'events',
			'inhalt-projekt'            => 'projects',
		) as $slug => $module ) {
			$this->assertTrue( $registry->is_registered( 'wir-mittendrin/' . $slug ), $slug );
			$this->assertSame( $module, $meta[ 'wir-mittendrin/' . $slug ]['module'] ?? '', $slug );
		}
		foreach ( array( 'project-single', 'event-single', 'person-single', 'project-archive', 'event-archive', 'partner-archive' ) as $hidden ) {
			$this->assertTrue( $registry->is_registered( 'wir-mittendrin/hidden-' . $hidden ), $hidden );
		}
		$this->assertArrayHasKey( 'wir-mittendrin-vereinsinhalte', PatternLibrary::categories() );
		$this->assertSame( '', PatternLibrary::unavailable_reason( 'events' ) );
		update_option( 'wir_mittendrin_settings_modules', array( 'values' => array( 'events' => false ) ) );
		$this->assertSame( 'module', PatternLibrary::unavailable_reason( 'events' ) );
	}

	public function test_module_patterns_keep_heading_order(): void {
		foreach ( glob( get_theme_file_path( 'patterns/abschnitt-{projekt,projekte,termin,termine,personen,vorstand,partner,kalender}*.php' ), GLOB_BRACE ) as $file ) {
			$content = PatternLibrary::content( 'wir-mittendrin/' . basename( $file, '.php' ) );
			$this->assertStringNotContainsString( '<h1', $content, basename( $file ) );
			$this->assertStringNotContainsString( '"level":1', $content, basename( $file ) );
		}
		$single = PatternLibrary::content( 'wir-mittendrin/hidden-project-single' );
		$this->assertSame( 1, substr_count( $single, '"level":1' ) );
	}

	public function test_theme_templates_for_modules_exist(): void {
		foreach ( array( 'single-vw_project', 'single-vw_event', 'single-vw_person', 'archive-vw_project', 'archive-vw_event', 'archive-vw_partner', 'taxonomy-vw_project_category', 'taxonomy-vw_event_category', 'taxonomy-vw_partner_category' ) as $slug ) {
			$template = get_block_template( get_stylesheet() . '//' . $slug );
			$this->assertNotNull( $template, $slug );
			$this->assertStringContainsString( 'wir-mittendrin/hidden-', $template->content, $slug );
		}
	}

	public function test_project_page_renders_with_one_h1(): void {
		$project = self::factory()->post->create(
			array(
				'post_type'  => 'vw_project',
				'post_title' => 'Schulgarten',
			)
		);
		update_post_meta( $project, 'wm_funding_goal', 1000 );
		$this->go_to( get_permalink( $project ) );
		$template = get_block_template( get_stylesheet() . '//single-vw_project' );
		$html     = do_blocks( $template->content );
		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertStringContainsString( 'role="progressbar"', $html );
	}
}
