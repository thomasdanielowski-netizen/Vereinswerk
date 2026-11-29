<?php
/**
 * Hinweise des Barrierefreiheits-Assistenten zur Werkzeugleiste (W10, T-UNIT-TOOLBAR-ASSISTANT).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Accessibility\Toolbar;
use WirMittendrin\Theme\Accessibility\ToolbarChecks;
use WirMittendrin\Theme\Admin\Cockpit;

/**
 * @covers \WirMittendrin\Theme\Accessibility\ToolbarChecks
 */
class ToolbarAssistantTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	/**
	 * Werte veröffentlichen.
	 *
	 * @param array<string,mixed> $values Werte.
	 */
	private function publish( array $values ): void {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft( Toolbar::SECTION, $values, $store->etag( Toolbar::SECTION ) );
		$store->publish( Toolbar::SECTION, $etag );
	}

	/**
	 * Prüfungen der Übersicht zur Leiste.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	private function checks(): array {
		$out = array();
		foreach ( Cockpit::checks() as $check ) {
			if ( str_starts_with( (string) $check['id'], 'toolbar' ) ) {
				$out[ $check['id'] ] = $check;
			}
		}
		return $out;
	}

	public function test_contrast_formula(): void {
		$this->assertEqualsWithDelta( 21.0, ToolbarChecks::contrast( '#000000', '#ffffff' ), 0.01 );
		$this->assertEqualsWithDelta( 4.54, ToolbarChecks::contrast( '#767676', '#ffffff' ), 0.01 );
		$this->assertNull( ToolbarChecks::contrast( 'red', '#fff' ) );
	}

	public function test_off_is_a_hint_not_a_setup_step(): void {
		$checks = $this->checks();
		$this->assertSame( array( 'toolbar' ), array_keys( $checks ) );
		$this->assertSame( 'info', $checks['toolbar']['status'] );
		$this->assertSame( 'content', $checks['toolbar']['group'], 'zählt nicht zur Einrichtung (Standard aus)' );
		$this->assertStringContainsString( 'werkzeugleiste', $checks['toolbar']['action']['url'] );
	}

	public function test_on_lists_functions_and_says_no_proof(): void {
		$this->publish(
			array(
				'enabled' => true,
				'f_guide' => false,
			)
		);
		$checks = $this->checks();
		$this->assertSame( 'ok', $checks['toolbar']['status'] );
		$this->assertStringContainsString( 'WCAG', $checks['toolbar']['description'] );
		$this->assertStringNotContainsString( 'reading guide', $checks['toolbar']['description'] );
		$this->assertSame( 'todo', $checks['toolbar-language']['status'], 'keine Fassung' );
		$this->assertSame( 'info', $checks['toolbar-speech']['status'] );
		$this->assertArrayNotHasKey( 'toolbar-colors', $checks, 'Farben des Designs' );
	}

	public function test_language_hint_disappears_with_information_page(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->publish(
			array(
				'enabled'   => true,
				'easy_page' => $page,
			)
		);
		$this->assertArrayNotHasKey( 'toolbar-language', $this->checks() );
	}

	public function test_weak_own_colours_are_reported(): void {
		$this->publish(
			array(
				'enabled'    => true,
				'color_bg'   => '#ffffff',
				'color_text' => '#bbbbbb',
				'color_icon' => '#000000',
			)
		);
		$checks = $this->checks();
		$this->assertSame( 'todo', $checks['toolbar-colors']['status'] );
		$this->assertStringContainsString( '4.5', $checks['toolbar-colors']['description'] );
	}

	public function test_editor_cannot_see_design_checks(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertSame( array(), $this->checks() );
	}
}
