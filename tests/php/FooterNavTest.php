<?php
/**
 * Phase 5b, Restpunkte aus 4b: mobile Navigation (A15.23–32), Logo für dunkle Hintergründe
 * (A15.10), Elemente des Fußbereichs (A16.09–22), eigenes CSS nur im Expertenmodus (A06.19).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\FooterElements;
use WirMittendrin\Theme\Design\Layout;
use WirMittendrin\Theme\Design\MobileNav;

/**
 * Test-IDs (Testkatalog): T-E2E-EXPERT-CSS.
 *
 * @covers \WirMittendrin\Theme\Design\MobileNav
 * @covers \WirMittendrin\Theme\Design\FooterElements
 * @covers \WirMittendrin\Theme\Design\Layout
 * @covers \WirMittendrin\Theme\Editor\EditorAssets
 */
class FooterNavTest extends WP_UnitTestCase {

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

	public function test_mobile_nav_settings_and_body_classes(): void {
		$classes = MobileNav::body_class( array() );
		$this->assertContains( 'vw-mnav-vollflaeche', $classes );
		$this->assertContains( 'vw-mnav-collapse', $classes );
		$this->publish(
			'layout',
			array(
				'mobile_nav'          => 'seitlich',
				'mobile_nav_collapse' => false,
			)
		);
		$classes = MobileNav::body_class( array() );
		$this->assertContains( 'vw-mnav-seitlich', $classes );
		$this->assertNotContains( 'vw-mnav-collapse', $classes );
	}

	public function test_mobile_nav_script_only_with_submenus(): void {
		MobileNav::register_script();
		MobileNav::render_navigation( '<nav><div class="wp-block-navigation__responsive-container"><ul><li class="wp-block-navigation-item">x</li></ul></div></nav>' );
		$this->assertFalse( wp_script_is( 'wir-mittendrin-mobile-nav', 'enqueued' ) );
		MobileNav::render_navigation( '<nav><div class="wp-block-navigation__responsive-container"><ul><li class="has-child">x</li></ul></div></nav>' );
		$this->assertTrue( wp_script_is( 'wir-mittendrin-mobile-nav', 'enqueued' ) );
	}

	public function test_bound_values_carry_their_key_as_class(): void {
		$this->assertStringContainsString( 'class="vw-bound-iban_line"', Layout::bound( 'iban_line' ) );
		$this->assertStringContainsString( 'has-small-font-size vw-bound-copyright', Layout::bound( 'copyright', array( 'fontSize' => 'small' ) ) );
	}

	public function test_fixed_footer_elements_can_be_hidden(): void {
		$this->assertSame( array(), array_filter( FooterElements::body_class( array() ), static fn( $c ) => str_starts_with( $c, 'vw-fh-' ) ) );
		$this->publish(
			'layout',
			array(
				'footer_show_bank'      => false,
				'footer_show_copyright' => false,
				'footer_show_logo'      => 'aus',
			)
		);
		$classes = FooterElements::body_class( array() );
		$this->assertContains( 'vw-fh-bank', $classes );
		$this->assertContains( 'vw-fh-copyright', $classes );
		$this->assertContains( 'vw-fh-logo', $classes );
		$this->assertNotContains( 'vw-fh-nav', $classes );
	}

	public function test_extra_footer_elements_from_organisation_data(): void {
		$this->publish(
			'organization',
			array(
				'opening_hours'    => "Di 15–18 Uhr\nDo 15–18 Uhr",
				'social_instagram' => 'https://instagram.example/verein',
			)
		);
		$this->publish(
			'layout',
			array(
				'footer_show_hours'      => true,
				'footer_show_social'     => true,
				'footer_show_donation'   => true,
				'footer_donation_text'   => 'Jede Spende hilft.',
				'header_button_url'      => '/spenden/',
				'footer_show_newsletter' => true,
			)
		);
		$html = FooterElements::extras( Layout::settings() );
		$this->assertStringContainsString( 'Di 15–18 Uhr<br />', $html );
		$this->assertStringContainsString( 'href="https://instagram.example/verein"', $html );
		$this->assertStringContainsString( 'Jede Spende hilft.', $html );
		$this->assertStringContainsString( 'href="/spenden/"', $html );
		$this->assertStringNotContainsString( 'vw-footer-newsletter', $html, 'ohne Adresse kein Newsletter-Link' );

		$footer = '<footer class="wp-block-template-part"><div class="vw-site-footer"><div class="wp-block-group alignwide vw-footer-legal">©</div></div></footer>';
		$out    = FooterElements::render_footer( $footer, array( 'attrs' => array( 'slug' => 'footer' ) ) );
		$this->assertLessThan( strpos( $out, 'vw-footer-legal' ), strpos( $out, 'vw-footer-extras' ), 'Zusatzzeile vor der Copyright-Zeile' );
		$this->assertSame( $footer, FooterElements::render_footer( $footer, array( 'attrs' => array( 'slug' => 'header' ) ) ) );
	}

	public function test_dark_logo_is_added_next_to_the_main_logo(): void {
		$id = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$this->publish( 'organization', array( 'logo_dark' => $id ) );
		$html = Layout::compact_logo( '<div class="wp-block-site-logo"><a href="/"><img width="120" src="logo.png" alt=""></a></div>', array() );
		$this->assertStringContainsString( 'vw-logo-dark', $html );
		$this->assertStringContainsString( 'width:120px', $html );
		// Das sichtbare Logo benennt den Link: Alternativtext des Hauptlogos bzw. Name der Webseite.
		$this->assertMatchesRegularExpression( '/<img[^>]*class="vw-logo-dark"[^>]*alt="' . preg_quote( esc_attr( get_bloginfo( 'name' ) ), '/' ) . '"|<img[^>]*alt="' . preg_quote( esc_attr( get_bloginfo( 'name' ) ), '/' ) . '"[^>]*class="vw-logo-dark"/', $html );
		$named = Layout::compact_logo( '<div class="wp-block-site-logo"><a href="/"><img width="120" src="logo.png" alt="Verein Sonnenschein"></a></div>', array() );
		$this->assertMatchesRegularExpression( '/vw-logo-dark[^>]*alt="Verein Sonnenschein"|alt="Verein Sonnenschein"[^>]*vw-logo-dark/', $named );
	}

	public function test_custom_css_only_in_expert_mode(): void {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		if ( is_multisite() ) {
			grant_super_admin( $admin );
		}
		wp_set_current_user( $admin );
		update_user_meta( $admin, 'wir_mittendrin_mode', 'beginner' );
		$this->assertFalse( current_user_can( 'edit_css' ) );
		update_user_meta( $admin, 'wir_mittendrin_mode', 'expert' );
		$this->assertTrue( current_user_can( 'edit_css' ) );
	}
}
