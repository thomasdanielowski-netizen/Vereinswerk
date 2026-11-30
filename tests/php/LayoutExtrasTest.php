<?php
/**
 * Experteneinstellungen aus Phase 5a (A15.12–22, A16.23, A17.20–37): Registrierung mit Modus,
 * Schemaprüfung, Körperklassen, Name/Untertitel, Infoleiste, Suche, Brotkrumen,
 * Reihenfolge im Fußbereich und feste Schriftgrößen.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\Layout;

/**
 * @covers \WirMittendrin\Theme\Design\Layout
 */
class LayoutExtrasTest extends WP_UnitTestCase {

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

	private function header_part( string $inner = '<div class="wp-block-group vw-brand"></div>' ): string {
		return Layout::header_bars( '<header class="wp-block-template-part">' . $inner . '</header>', array( 'attrs' => array( 'slug' => 'header' ) ) );
	}

	public function test_settings_are_registered_with_mode(): void {
		$meta = Kernel::instance()->registry->settings( Layout::SECTION );
		foreach ( array( 'header_site_title', 'topbar', 'header_search', 'type_scale', 'links_underlined' ) as $key ) {
			$this->assertArrayHasKey( $key, $meta );
			$this->assertSame( 'beginner', $meta[ $key ]['mode'], $key );
		}
		foreach ( array( 'header_tagline', 'breadcrumbs', 'footer_order', 'heading_weight', 'line_height', 'content_width', 'max_width', 'section_spacing', 'button_style', 'image_style', 'fluid_type' ) as $key ) {
			$this->assertArrayHasKey( $key, $meta );
			$this->assertSame( 'expert', $meta[ $key ]['mode'], $key );
		}
	}

	public function test_schema_rejects_invalid_values(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		do_action( 'rest_api_init' );
		$get  = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/settings/layout' ) );
		$etag = $get->get_data()['etag'];
		foreach ( array(
			array( 'footer_order' => '5,1' ),
			array( 'footer_order' => '1;2' ),
			array( 'type_scale' => 'riesig' ),
			array( 'button_style' => '<b>' ),
		) as $values ) {
			$request = new WP_REST_Request( 'PATCH', '/wir-mittendrin/v1/settings/layout' );
			$request->set_header( 'Content-Type', 'application/json' );
			$request->set_header( 'If-Match', '"' . $etag . '"' );
			$request->set_body( (string) wp_json_encode( array( 'values' => $values ) ) );
			$this->assertSame( 400, rest_get_server()->dispatch( $request )->get_status(), wp_json_encode( $values ) );
		}
	}

	public function test_body_classes_follow_settings(): void {
		$this->assertContains( 'vw-links-underlined', Layout::body_class( array() ), 'Standard: Links unterstrichen.' );
		$this->publish(
			Layout::SECTION,
			array(
				'type_scale'       => 'gross',
				'heading_weight'   => '800',
				'content_width'    => 'schmal',
				'button_style'     => 'kontur',
				'links_underlined' => false,
			)
		);
		$classes = Layout::body_class( array() );
		foreach ( array( 'vw-type-gross', 'vw-heading-weight-800', 'vw-content-schmal', 'vw-buttons-kontur' ) as $class ) {
			$this->assertContains( $class, $classes );
		}
		$this->assertNotContains( 'vw-links-underlined', $classes );
	}

	public function test_brand_text_is_added_once(): void {
		update_option( 'blogname', 'Beispielverein' );
		update_option( 'blogdescription', 'Gemeinsam mittendrin' );
		$block = array( 'attrs' => array( 'className' => 'vw-brand' ) );
		$this->assertSame( '<div class="vw-brand"></div>', Layout::header_extras( '<div class="vw-brand"></div>', $block ), 'Ohne Einstellung unverändert.' );
		$this->publish(
			Layout::SECTION,
			array(
				'header_site_title' => true,
				'header_tagline'    => true,
			)
		);
		$html = Layout::header_extras( '<div class="vw-brand"><img/></div>', $block );
		$this->assertStringContainsString( 'vw-brand__title', $html );
		$this->assertStringContainsString( '>Beispielverein</a>', $html );
		$this->assertStringContainsString( '<p class="vw-brand__tagline">Gemeinsam mittendrin</p>', $html );
		$centred = Layout::header_extras( '<div class="vw-brand"><p class="wp-block-site-title">Beispielverein</p></div>', $block );
		$this->assertStringNotContainsString( 'vw-brand__title', $centred, 'Der Name steht schon da.' );
		$this->assertStringContainsString( 'vw-brand__tagline', $centred );
	}

	public function test_topbar_search_and_breadcrumbs(): void {
		$this->publish(
			'organization',
			array(
				'phone'            => '0221 123 45',
				'email'            => 'info@example.org',
				'social_instagram' => 'https://instagram.com/beispiel',
			)
		);
		$this->assertStringNotContainsString( 'vw-topbar', $this->header_part(), 'Standard: aus.' );
		$this->publish(
			Layout::SECTION,
			array(
				'topbar'         => true,
				'header_search'  => true,
				'breadcrumbs'    => true,
				'header_variant' => 'links',
			)
		);
		$this->go_to( get_permalink( self::factory()->post->create( array( 'post_type' => 'page' ) ) ) );
		$html = $this->header_part();
		$this->assertStringStartsWith( '<div class="vw-topbar">', $html );
		$this->assertStringContainsString( 'href="tel:022112345"', $html );
		$this->assertStringContainsString( 'href="mailto:info@example.org"', $html );
		$this->assertStringContainsString( '<ul class="vw-topbar__social" aria-label="Social media">', $html );
		$this->assertStringContainsString( 'rel="me noopener"', $html );
		$this->assertStringContainsString( '<div class="vw-mobile-search">', $html );
		$this->assertStringContainsString( 'vw-breadcrumbs', $html );

		$actions = Layout::header_extras( '<div class="vw-header-actions"><nav></nav></div>', array( 'attrs' => array( 'className' => 'vw-header-actions' ) ) );
		$this->assertStringContainsString( 'vw-header-search', $actions );
		$this->assertStringContainsString( 'role="search"', $actions );

		$this->publish( Layout::SECTION, array( 'header_variant' => 'zweizeilig' ) );
		$two_rows = $this->header_part();
		$this->assertStringNotContainsString( 'tel:', $two_rows, 'Die Variante zeigt Telefon und E-Mail schon selbst.' );
		$this->assertStringContainsString( 'instagram.com', $two_rows );

		$this->publish( Layout::SECTION, array( 'header_variant' => 'zentriert' ) );
		$nav = Layout::header_search_after_menu( '<nav class="vw-main-nav"></nav>', array( 'attrs' => array( 'className' => 'vw-main-nav' ) ) );
		$this->assertStringContainsString( 'vw-header-search', $nav, 'Ohne Aktionsbereich steht die Suche nach dem Menü.' );

		$this->go_to( home_url( '/' ) );
		$this->assertStringNotContainsString( 'vw-breadcrumbs', $this->header_part(), 'Nicht auf der Startseite.' );
	}

	public function test_topbar_links_are_escaped(): void {
		$this->publish( 'organization', array( 'social_facebook' => 'javascript:alert(1)' ) );
		$this->publish( Layout::SECTION, array( 'topbar' => true ) );
		$this->assertStringNotContainsString( 'javascript:', $this->header_part() );
	}

	public function test_footer_order_css_and_fixed_type_sizes(): void {
		wp_register_style( 'wir-mittendrin-base', false, array(), '1' );
		$this->publish( Layout::SECTION, array( 'footer_order' => '3,1,2' ) );
		Layout::footer_order_css();
		$css = implode( '', (array) wp_styles()->get_data( 'wir-mittendrin-base', 'after' ) );
		$this->assertStringContainsString( '.wp-block-column:nth-child(3){order:1}', $css );
		$this->assertStringContainsString( '.wp-block-column:nth-child(2){order:3}', $css );

		$data = new WP_Theme_JSON_Data( array( 'version' => 3 ), 'theme' );
		$this->assertSame( $data, Layout::fixed_type_sizes( $data ), 'Standard: fließende Größen bleiben.' );
		$this->publish( Layout::SECTION, array( 'fluid_type' => false ) );
		$fixed = Layout::fixed_type_sizes( new WP_Theme_JSON_Data( array( 'version' => 3 ), 'theme' ) );
		$this->assertFalse( $fixed->get_data()['settings']['typography']['fluid'] );
	}
}
