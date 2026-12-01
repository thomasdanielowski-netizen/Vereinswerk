<?php
/**
 * Slider (A12, E06; ADR-031): Vererbung der Einstellungen, Ausgabe mit ARIA-Angaben und
 * Bedienelementen, ausgeblendete Slides, Bewegung global aus.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Blocks\Blocks;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\Effects;

/**
 * Test-IDs (Testkatalog): T-UNIT-SLIDER-ATTR.
 *
 * @covers \WirMittendrin\Core\Blocks\Blocks
 */
class SliderTest extends WP_UnitTestCase {

	/**
	 * Werte eines Bereichs veröffentlichen.
	 *
	 * @param string              $section Bereich.
	 * @param array<string,mixed> $values  Werte.
	 */
	private function publish( string $section, array $values ): void {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft( $section, $values, $store->etag( $section ) );
		$store->publish( $section, $etag );
	}

	public function set_up(): void {
		parent::set_up();
		$this->publish( Effects::SECTION, array( 'animations' => true ) );
		$this->publish(
			Blocks::SLIDER_SECTION,
			array(
				'per_view' => 1,
				'autoplay' => false,
				'dots'     => true,
			)
		);
	}

	private function slider( string $attrs, int $slides = 3, string $hidden = '' ): string {
		$inner = '';
		for ( $i = 1; $i <= $slides; $i++ ) {
			$a      = ( (string) $i === $hidden ) ? ' {"isHidden":true}' : '';
			$cls    = ( (string) $i === $hidden ) ? ' is-slide-hidden' : '';
			$inner .= '<!-- wp:wir-mittendrin/slide' . $a . ' --><div class="wp-block-wir-mittendrin-slide' . $cls . '"><!-- wp:paragraph --><p>Folie ' . $i . '</p><!-- /wp:paragraph --></div><!-- /wp:wir-mittendrin/slide -->';
		}
		return do_blocks( '<!-- wp:wir-mittendrin/slider ' . $attrs . ' --><div class="wp-block-wir-mittendrin-slider is-type-images"><div class="wp-block-wir-mittendrin-slider__track">' . $inner . '</div></div><!-- /wp:wir-mittendrin/slider -->' );
	}

	public function test_registry_keys_and_inheritance(): void {
		$this->assertSame( 'per_view_tablet', Blocks::setting_key( 'perViewTablet' ) );
		$this->publish(
			Blocks::SLIDER_SECTION,
			array(
				'per_view' => 2,
				'dots'     => false,
			)
		);
		$s = Blocks::slider_settings( array( 'perView' => 4 ) );
		$this->assertSame( 4, $s['perView'], 'Der Block weicht ab.' );
		$this->assertFalse( $s['dots'], 'Globaler Standard der Webseite.' );
		$this->assertTrue( $s['arrows'], 'Rückfallwert.' );
		$this->assertFalse( $s['autoplay'], 'Autoplay ist ohne ausdrückliche Wahl aus (A12.37).' );
		$this->assertSame( 5, Blocks::slider_settings( array( 'perView' => 99 ) )['perView'], 'Begrenzt auf 5.' );
	}

	public function test_render_adds_carousel_semantics_and_controls(): void {
		$html = $this->slider( '{"label":"Fotos vom Fest","perView":2}' );
		$this->assertStringContainsString( 'role="region"', $html );
		$this->assertStringContainsString( 'aria-roledescription="carousel"', $html );
		$this->assertStringContainsString( 'aria-label="Fotos vom Fest"', $html );
		$this->assertStringContainsString( 'aria-label="2 of 3"', $html );
		$this->assertStringContainsString( '--wm-per-view:2', $html );
		$this->assertStringContainsString( 'tabindex="0"', $html, 'Der scrollbare Bereich ist per Tastatur erreichbar.' );
		$this->assertStringContainsString( 'class="wp-block-wir-mittendrin-slider__controls" hidden', $html, 'Ohne JavaScript verborgen.' );
		$this->assertSame( 3, substr_count( $html, 'wp-block-wir-mittendrin-slider__dot"' ) );
		$this->assertStringNotContainsString( '__pause', $html, 'Ohne Autoplay keine Pause-Schaltfläche.' );
		$this->assertStringContainsString( 'data-wp-interactive="wir-mittendrin/slider"', $html );
	}

	public function test_autoplay_brings_pause_button(): void {
		$html = $this->slider( '{"autoplay":true}' );
		$this->assertStringContainsString( 'wp-block-wir-mittendrin-slider__pause', $html );
		$this->assertStringContainsString( '"autoplay":true', html_entity_decode( $html ) );
	}

	public function test_hidden_slides_are_not_rendered_or_counted(): void {
		$html = $this->slider( '{}', 3, '2' );
		$this->assertStringNotContainsString( 'Folie 2', $html );
		$this->assertStringContainsString( 'aria-label="2 of 2"', $html );
		$this->assertSame( 2, substr_count( $html, 'wp-block-wir-mittendrin-slider__dot"' ) );
	}

	public function test_global_motion_switch_disables_autoplay_and_fade(): void {
		$this->publish( Effects::SECTION, array( 'animations' => false ) );
		$s = Blocks::slider_settings(
			array(
				'autoplay' => true,
				'effect'   => 'fade',
			)
		);
		$this->assertFalse( $s['autoplay'] );
		$this->assertSame( 'slide', $s['effect'] );
		$this->assertStringNotContainsString( '__pause', $this->slider( '{"autoplay":true}' ) );
	}

	public function test_post_carousel_uses_posts_as_slides(): void {
		self::factory()->post->create_many( 2 );
		$html = do_blocks( '<!-- wp:wir-mittendrin/slider {"type":"posts"} --><div class="wp-block-wir-mittendrin-slider is-type-posts"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:query {"query":{"perPage":2,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- /wp:post-template --></div><!-- /wp:query --></div></div><!-- /wp:wir-mittendrin/slider -->' );
		$this->assertStringContainsString( 'aria-label="1 of 2"', $html );
		$this->assertStringContainsString( 'aria-label="2 of 2"', $html );
		$this->assertMatchesRegularExpression( '/<ul[^>]*class="wp-block-post-template[^"]*"[^>]*role="none"|<ul[^>]*role="none"[^>]*class="wp-block-post-template/', $html, 'Die Liste ist nur die Spur (axe „list“).' );
	}
}
