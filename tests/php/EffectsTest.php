<?php
/**
 * Phase 5a, Grundlagen: Bewegung und Smartphone-Bildfokus (ADR-032), Plugin-Blöcke (ADR-031),
 * Sperre von Vorlagen ohne Plugin-Block.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Blocks\Blocks;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\Effects;
use WirMittendrin\Theme\Editor\PatternLibrary;

/**
 * @covers \WirMittendrin\Theme\Design\Effects
 * @covers \WirMittendrin\Core\Blocks\Blocks
 */
class EffectsTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		$this->set_motion( true );
	}

	/**
	 * Bewegung global erlauben oder verbieten (veröffentlichter Wert).
	 *
	 * @param bool $on Erlaubt.
	 */
	private function set_motion( bool $on ): void {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft( Effects::SECTION, array( 'animations' => $on ), $store->etag( Effects::SECTION ) );
		$store->publish( Effects::SECTION, $etag );
	}

	private function cover( string $attrs ): string {
		return '<!-- wp:cover ' . $attrs . ' --><div class="wp-block-cover"><img class="wp-block-cover__image-background" alt="" src="https://example.org/a.jpg" style="object-position:50% 50%" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph --><p>Text</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->';
	}

	public function test_focal_css_is_clamped_and_compact(): void {
		$this->assertSame(
			'20% 75%',
			Effects::focal_css(
				array(
					'x' => 0.2,
					'y' => 0.75,
				)
			)
		);
		$this->assertSame(
			'0% 100%',
			Effects::focal_css(
				array(
					'x' => -1,
					'y' => 3,
				)
			)
		);
		$this->assertSame(
			'33.33% 50%',
			Effects::focal_css(
				array(
					'x' => 0.33333,
					'y' => '0.5',
				)
			)
		);
		$this->assertNull( Effects::focal_css( array( 'x' => 'links' ) ) );
		$this->assertNull( Effects::focal_css( null ) );
	}

	public function test_cover_gets_mobile_focus_and_animation_class(): void {
		$html = do_blocks( $this->cover( '{"url":"https://example.org/a.jpg","wirMittendrinFocalMobile":{"x":0.2,"y":0.75},"wirMittendrinAnimation":"fade"}' ) );
		$this->assertStringContainsString( '--wm-focal-mobile:20% 75%', $html );
		$this->assertStringContainsString( 'wm-focal-mobile', $html );
		$this->assertStringContainsString( 'wm-anim wm-anim--fade', $html );
		$this->assertStringContainsString( 'object-position:50% 50%', $html, 'Der Desktop-Fokus bleibt unverändert.' );
	}

	public function test_unknown_effect_and_unsupported_block_change_nothing(): void {
		$group = do_blocks( '<!-- wp:group {"wirMittendrinAnimation":"wackeln"} --><div class="wp-block-group"></div><!-- /wp:group -->' );
		$this->assertStringNotContainsString( 'wm-anim', $group );
		$para = do_blocks( '<!-- wp:paragraph {"wirMittendrinAnimation":"fade"} --><p>Text</p><!-- /wp:paragraph -->' );
		$this->assertStringNotContainsString( 'wm-anim', $para, 'Absätze haben keine Animationsauswahl.' );
	}

	public function test_global_switch_removes_motion_everywhere(): void {
		$this->set_motion( false );
		$html = do_blocks( '<!-- wp:group {"wirMittendrinAnimation":"lift"} --><div class="wp-block-group"></div><!-- /wp:group -->' );
		$this->assertStringNotContainsString( 'wm-anim', $html );
		$this->assertFalse( Blocks::motion_allowed(), 'Auch die Blöcke des Plugins bewegen sich nicht.' );
		$this->assertContains( 'wm-no-motion', Effects::body_class( array() ) );

		$counter = Blocks::counter_motion( '<div class="wp-block-wir-mittendrin-counter" data-wp-interactive="wir-mittendrin/counter" data-wp-init="callbacks.init" data-value="250"><p>250</p></div>' );
		$this->assertStringNotContainsString( 'data-wp-interactive', $counter );
		$this->assertStringContainsString( '250', $counter, 'Die Zahl bleibt stehen.' );

		$this->set_motion( true );
		$this->assertTrue( Blocks::motion_allowed() );
		$this->assertNotContains( 'wm-no-motion', Effects::body_class( array() ) );
	}

	public function test_mobile_image_is_wrapped_in_picture(): void {
		$id   = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$html = do_blocks( $this->cover( '{"url":"https://example.org/a.jpg","wirMittendrinMobileImage":{"id":' . $id . '}}' ) );
		$this->assertStringContainsString( '<picture class="wm-picture"><source media="(max-width: 480px)"', $html );
		$this->assertMatchesRegularExpression( '#<source [^>]*srcset="[^"]*canola[^"]*"#', $html );
		$this->assertStringContainsString( 'wp-block-cover__image-background', $html, 'Das ursprüngliche Bild bleibt als Rückfall.' );
	}

	public function test_counter_block_is_registered_from_manifest(): void {
		$type = WP_Block_Type_Registry::get_instance()->get_registered( 'wir-mittendrin/counter' );
		$this->assertNotNull( $type, 'Der gebaute Block wird über das Manifest registriert.' );
		$this->assertSame( Blocks::CATEGORY, $type->category );
		$this->assertContains( 'wir-mittendrin-counter-view-script-module', $type->view_script_module_ids, 'Frontend-Logik als Skript-Modul.' );
	}

	public function test_patterns_with_missing_plugin_blocks_are_locked(): void {
		$this->assertSame( array(), PatternLibrary::missing_blocks( '<!-- wp:wir-mittendrin/counter {"value":"5"} /-->' ) );
		$this->assertSame( array( 'wir-mittendrin/gibt-es-nicht' ), PatternLibrary::missing_blocks( '<!-- wp:group --><!-- wp:wir-mittendrin/gibt-es-nicht /--><!-- /wp:group -->' ) );
		$this->assertSame( array(), PatternLibrary::missing_blocks( '<!-- wp:paragraph --><p>wir-mittendrin/slider</p><!-- /wp:paragraph -->' ), 'Nur Blockkommentare zählen, kein Fließtext.' );

		register_block_pattern(
			'wir-mittendrin/test-gesperrt',
			array(
				'title'      => 'Test',
				'categories' => array( 'wir-mittendrin-banner' ),
				'content'    => '<!-- wp:wir-mittendrin/gibt-es-nicht /-->',
			)
		);
		$items = wp_list_pluck( PatternLibrary::items(), 'reason', 'name' );
		unregister_block_pattern( 'wir-mittendrin/test-gesperrt' );
		$this->assertSame( 'plugin', $items['wir-mittendrin/test-gesperrt'] ?? null );
	}
}
