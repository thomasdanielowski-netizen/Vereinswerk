<?php
/**
 * Kopfbereich beim Scrollen (Änderung K-1): Einstellungen im Expertenmodus, Schemaprüfung,
 * Körperklassen, Laden des Skripts, Tokens in allen Designs und die Regeln im Basis-CSS.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\Layout;

/**
 * Test-IDs (Testkatalog): T-UNIT-HEADER-STICKY.
 *
 * @covers \WirMittendrin\Theme\Design\Layout
 */
class StickyHeaderTest extends WP_UnitTestCase {

	private const KEYS = array( 'sticky_logo', 'sticky_padding', 'sticky_shadow', 'sticky_border' );

	/**
	 * Werte des Bereichs `layout` veröffentlichen.
	 *
	 * @param array<string,mixed> $values Werte.
	 */
	private function publish( array $values ): void {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft( Layout::SECTION, $values, $store->etag( Layout::SECTION ) );
		$store->publish( Layout::SECTION, $etag );
	}

	/**
	 * Header-Block rendern lassen und prüfen, ob das Skript geladen wird.
	 *
	 * @param string $classes Klassen des Blocks.
	 */
	private function enqueues( string $classes ): bool {
		wp_dequeue_script( 'wir-mittendrin-header' );
		Layout::register_scripts();
		Layout::enqueue_header_script( '<div></div>', array( 'attrs' => array( 'className' => $classes ) ) );
		return wp_script_is( 'wir-mittendrin-header', 'enqueued' );
	}

	public function test_settings_are_expert_options_with_design_default(): void {
		$meta = Kernel::instance()->registry->settings( Layout::SECTION );
		$enum = array(
			'sticky_logo'    => array( '', 'klein', 'mittel', 'gross' ),
			'sticky_padding' => array( '', 'eng', 'normal', 'weit' ),
			'sticky_shadow'  => array( '', 'on', 'off' ),
			'sticky_border'  => array( '', 'on', 'off' ),
		);
		foreach ( self::KEYS as $key ) {
			$this->assertArrayHasKey( $key, $meta );
			$this->assertSame( 'expert', $meta[ $key ]['mode'], $key );
			$this->assertSame( '', $meta[ $key ]['default'], $key . ': leer = Wert des Designs' );
			$this->assertSame( $enum[ $key ], $meta[ $key ]['schema']['enum'], $key );
			$this->assertSame( '', Layout::settings()[ $key ], $key );
		}
	}

	public function test_schema_rejects_invalid_values(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		do_action( 'rest_api_init' );
		$etag = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/settings/layout' ) )->get_data()['etag'];
		foreach ( array(
			array( 'sticky_logo' => '72px' ),
			array( 'sticky_padding' => 'riesig' ),
			array( 'sticky_shadow' => true ),
			array( 'sticky_border' => '<b>' ),
		) as $values ) {
			$request = new WP_REST_Request( 'PATCH', '/wir-mittendrin/v1/settings/layout' );
			$request->set_header( 'Content-Type', 'application/json' );
			$request->set_header( 'If-Match', '"' . $etag . '"' );
			$request->set_body( (string) wp_json_encode( array( 'values' => $values ) ) );
			$this->assertSame( 400, rest_get_server()->dispatch( $request )->get_status(), (string) wp_json_encode( $values ) );
		}
	}

	public function test_body_classes_follow_settings(): void {
		$classes = Layout::body_class( array() );
		foreach ( $classes as $class ) {
			$this->assertStringStartsNotWith( 'vw-sticky-logo-', $class, 'ohne Auswahl keine Klasse' );
		}
		$this->assertNotContains( 'vw-sticky-preview', $classes );
		$this->publish(
			array(
				'sticky_logo'    => 'klein',
				'sticky_padding' => 'weit',
				'sticky_shadow'  => 'off',
				'sticky_border'  => 'on',
			)
		);
		$classes = Layout::body_class( array() );
		foreach ( array( 'vw-sticky-logo-klein', 'vw-sticky-pad-weit', 'vw-sticky-shadow-off', 'vw-sticky-border-on' ) as $class ) {
			$this->assertContains( $class, $classes );
		}
	}

	public function test_script_only_for_sticky_headers(): void {
		$this->assertTrue( $this->enqueues( 'vw-site-header vw-header--klassisch vw-is-sticky' ), 'fixierte Variante' );
		$this->assertFalse( $this->enqueues( 'vw-site-header vw-header--links' ), 'nicht fixiert' );
		$this->assertFalse( $this->enqueues( 'vw-brand' ), 'kein Kopfbereich' );
		$this->publish( array( 'header_sticky' => 'on' ) );
		$this->assertTrue( $this->enqueues( 'vw-site-header vw-header--links' ), 'Einstellung „an“' );
		// Ohne gültige Vorschau-Anfrage keine Vorschau „beim Scrollen“.
		$_GET['vw_sticky_preview'] = '1';
		$this->assertFalse( Layout::sticky_preview() );
		unset( $_GET['vw_sticky_preview'] );
	}

	public function test_tokens_in_every_design_and_css_without_fixed_height(): void {
		$theme = dirname( __DIR__, 2 ) . '/themes/wir-mittendrin';
		foreach ( array( 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ) as $design ) {
			$json   = wp_json_file_decode( "$theme/designs/$design/theme.json", array( 'associative' => true ) );
			$header = $json['settings']['custom']['header'];
			foreach ( array( 'sticky-logo', 'sticky-padding', 'sticky-shadow', 'sticky-line' ) as $token ) {
				$this->assertArrayHasKey( $token, $header, "$design: $token" );
			}
			$logo = (int) $header['sticky-logo'];
			$pad  = (int) $header['sticky-padding'];
			$this->assertGreaterThanOrEqual( 40, $logo, $design );
			$this->assertLessThanOrEqual( 56, $logo, $design );
			$this->assertGreaterThanOrEqual( 8, $pad, $design );
			$this->assertLessThanOrEqual( 16, $pad, $design );
			// Größen beim Scrollen nur über die Tokens, nicht über eigene Regeln im Design.
			preg_match_all( '/(?<!not\()\.vw-is-scrolled[^{]*\{([^}]*)\}/', (string) file_get_contents( "$theme/designs/$design/design.css" ), $own ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
			foreach ( $own[1] as $body ) {
				$this->assertDoesNotMatchRegularExpression( '/(padding|width|height)\s*:/', $body, $design );
			}
		}
		$css = (string) file_get_contents( "$theme/assets/css/base.css" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		preg_match_all( '/\.vw-is-scrolled[^{]*\{([^}]*)\}/', $css, $rules );
		foreach ( $rules[1] as $body ) {
			$this->assertDoesNotMatchRegularExpression( '/(^|[;\s])((max-)?height\s*:(?!\s*auto)|overflow\s*:\s*hidden)/', $body, 'keine feste Höhe, nichts abschneiden' );
		}
		// Die Mindesthöhe des normalen Kopfbereichs gilt beim Scrollen nicht.
		$this->assertStringContainsString( ':where(:not(.vw-is-scrolled))', $css );
	}
}
