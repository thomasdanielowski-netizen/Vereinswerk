<?php
/**
 * Kern: Versionsauswahl, Vereinsdaten-Bindung, ausgeblendete Abschnitte, Einsteigermodus,
 * Verwendungsindex, Datenschutz-Standards.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Editor\UsageIndex;
use WirMittendrin\Kernel\V1\Editor\UserMode;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Kernel\V1\Organization\Organization;
use WirMittendrin\Kernel\V1\Render\HiddenSections;

/**
 * Test-IDs (Testkatalog): T-UNIT-MODE, T-UNIT-USAGE-INDEX, T-UNIT-VISIBILITY.
 *
 * @covers \WirMittendrin\Kernel\V1\Kernel
 */
class KernelFeaturesTest extends WP_UnitTestCase {

	public function test_both_kernel_copies_are_candidates_and_one_is_loaded(): void {
		$candidates = apply_filters( 'wir_mittendrin_kernel_candidates', array() );
		$this->assertCount( 2, $candidates, 'Theme und Plugin melden je eine Kernkopie an.' );
		$this->assertContains( Kernel::instance()->dir, array_keys( $candidates ) );
		$this->assertSame( 1, did_action( 'wir_mittendrin_kernel_loaded' ) );
	}

	public function test_iban_check_digits(): void {
		$this->assertTrue( Organization::is_valid_iban( 'DE89370400440532013000' ) );
		$this->assertTrue( Organization::is_valid_iban( 'GB82WEST12345698765432' ) );
		$this->assertFalse( Organization::is_valid_iban( 'DE89370400440532013001' ) );
		$this->assertFalse( Organization::is_valid_iban( 'DE89' ) );
	}

	public function test_binding_source_returns_escaped_published_value_only(): void {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft( 'organization', array( 'email' => 'info@example.org' ), $store->etag( 'organization' ) );
		$this->assertNull( Organization::binding_value( array( 'key' => 'email' ) ), 'Entwürfe erscheinen nicht im Frontend.' );
		$store->publish( 'organization', $etag );
		$this->assertSame( 'info@example.org', Organization::binding_value( array( 'key' => 'email' ) ) );
		$this->assertNull( Organization::binding_value( array( 'key' => 'unbekannt' ) ) );
		$this->assertNotNull( get_block_bindings_source( 'wir-mittendrin/organization' ) );

		$html = do_blocks( '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wir-mittendrin/organization","args":{"key":"email"}}}}} --><p></p><!-- /wp:paragraph -->' );
		$this->assertStringContainsString( 'info@example.org', $html );
	}

	public function test_hidden_sections_are_not_rendered_but_kept_in_content(): void {
		$content = '<!-- wp:paragraph --><p>Sichtbar</p><!-- /wp:paragraph -->'
			. '<!-- wp:group {"metadata":{"name":"Alt","wir-mittendrin":{"hidden":true}}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Versteckt</p><!-- /wp:paragraph --></div><!-- /wp:group -->';
		$html    = do_blocks( $content );
		$this->assertStringContainsString( 'Sichtbar', $html );
		$this->assertStringNotContainsString( 'Versteckt', $html, 'Ausgeblendete Abschnitte dürfen nicht im HTML landen.' );
		$this->assertTrue( HiddenSections::is_hidden( parse_blocks( $content )[1] ) );
	}

	public function test_beginner_mode_restricts_editor_settings_only(): void {
		$user = self::factory()->user->create( array( 'role' => 'editor' ) );
		wp_set_current_user( $user );
		$this->assertSame( 'beginner', UserMode::get(), 'Standard ist der Einsteigermodus.' );

		// Frontend: keine Einschränkung, gespeicherte Werte bleiben wirksam.
		$this->assertFalse( UserMode::applies() );
		$block = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"77px"}}}} --><div class="wp-block-group" style="padding-top:77px"></div><!-- /wp:group -->';
		$this->assertStringContainsString( 'padding-top:77px', do_blocks( $block ) );

		// Editor-Kontext: freie Abstände und Farben ausgeblendet.
		set_current_screen( 'edit-page' );
		$this->assertTrue( UserMode::applies() );
		wp_clean_theme_json_cache();
		$settings = wp_get_global_settings();
		$this->assertFalse( $settings['spacing']['padding'] );
		$this->assertFalse( $settings['color']['custom'] );

		update_user_meta( $user, UserMode::META, 'expert' );
		$this->assertFalse( UserMode::applies() );
		wp_clean_theme_json_cache();
		$this->assertTrue( wp_get_global_settings()['spacing']['padding'] );
		set_current_screen( 'front' );
	}

	public function test_responsive_and_state_editing_only_in_expert_mode(): void {
		$user = self::factory()->user->create( array( 'role' => 'editor' ) );
		wp_set_current_user( $user );
		$context = new \WP_Block_Editor_Context( array( 'name' => 'core/edit-post' ) );

		// Frontend bzw. ohne Editor-Kontext: unverändert.
		$this->assertArrayNotHasKey( 'responsiveEditingEnabled', get_block_editor_settings( array(), $context ) );

		// Einsteigermodus im Editor: responsive Einstellungen je Gerät und Zustände aus (A06.15).
		set_current_screen( 'edit-page' );
		$settings = get_block_editor_settings( array(), $context );
		$this->assertFalse( $settings['responsiveEditingEnabled'] );
		$this->assertFalse( $settings['blockStatesEditingEnabled'] );

		// Expertenmodus: WordPress-Standard (nicht gesetzt = an).
		update_user_meta( $user, UserMode::META, 'expert' );
		$settings = get_block_editor_settings( array(), $context );
		$this->assertArrayNotHasKey( 'responsiveEditingEnabled', $settings );

		// Gespeicherte responsive Werte bleiben im Frontend wirksam.
		set_current_screen( 'front' );
		$block = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"10px"}},"@mobile":{"spacing":{"padding":{"top":"40px"}}}}} --><div class="wp-block-group"></div><!-- /wp:group -->';
		$this->assertStringContainsString( '40px', do_blocks( $block ) . wp_get_global_stylesheet() . ( wp_style_engine_get_stylesheet_from_context( 'block-supports' ) ?? '' ) );
	}

	public function test_mode_meta_is_sanitized(): void {
		$user = self::factory()->user->create();
		update_user_meta( $user, UserMode::META, 'hacker' );
		$this->assertSame( 'beginner', sanitize_meta( UserMode::META, 'hacker', 'user' ) );
		$this->assertSame( 'beginner', UserMode::get( $user ) );
	}

	public function test_usage_index_counts_blocks_styles_and_overrides(): void {
		$content = '<!-- wp:group {"className":"is-style-karte","backgroundColor":"accent","style":{"spacing":{"padding":{"top":"1rem"}}}} --><div class="wp-block-group">'
			. '<!-- wp:group {"className":"is-style-karte"} --><div class="wp-block-group"></div><!-- /wp:group -->'
			. '<!-- wp:paragraph {"style":{"border":{"radius":"0px"}}} --><p>x</p><!-- /wp:paragraph -->'
			. '</div><!-- /wp:group -->';
		$usage   = UsageIndex::analyse( $content );
		$this->assertSame( 2, $usage['blocks']['core/group'] );
		$this->assertSame( 2, $usage['styles']['core/group/karte'] );
		$this->assertSame( 1, $usage['overrides']['core/group']['background'] );
		$this->assertSame( 1, $usage['overrides']['core/group']['padding'] );
		$this->assertSame( 1, $usage['overrides']['core/paragraph']['radius'] );

		$post = self::factory()->post->create( array( 'post_content' => $content ) );
		self::factory()->post->create( array( 'post_content' => '<!-- wp:group {"className":"is-style-karte"} --><div class="wp-block-group"></div><!-- /wp:group -->' ) );
		$this->assertIsArray( get_post_meta( $post, UsageIndex::META, true ) );
		$summary = UsageIndex::summary();
		$this->assertSame( 3, $summary['styles']['core/group/karte']['count'] );
		$this->assertSame( 2, $summary['styles']['core/group/karte']['posts'] );
	}

	public function test_emoji_loader_is_removed(): void {
		$this->assertFalse( has_action( 'wp_head', 'print_emoji_detection_script' ) );
	}
}
