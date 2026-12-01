<?php
/**
 * Barrierefreiheits-Werkzeugleiste (Ergänzung W, ADR-035): Einstellungen, Ausgabe nur wenn an,
 * Varianten an den Einhängestellen, eigene Farben, Sprachfassungen (T-UNIT-TOOLBAR-SETTINGS).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Accessibility\Toolbar;

/**
 * @covers \WirMittendrin\Theme\Accessibility\Toolbar
 */
class ToolbarTest extends WP_UnitTestCase {

	private const HEADER = '<header class="wp-block-template-part"><div class="wp-block-group vw-site-header"><div class="wp-block-group vw-header-actions"><nav class="vw-main-nav wp-block-navigation"></nav><div class="wp-block-buttons vw-header-button"><a>Spenden</a></div></div></div></header>';

	public function set_up(): void {
		parent::set_up();
		$this->reset_printed();
	}

	private function reset_printed(): void {
		$prop = new ReflectionProperty( Toolbar::class, 'printed' );
		$prop->setValue( null, false );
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

	private function header(): string {
		return Toolbar::header_markup( self::HEADER, array( 'attrs' => array( 'slug' => 'header' ) ) );
	}

	public function test_section_and_defaults(): void {
		$registry = Kernel::instance()->registry;
		$this->assertTrue( $registry->has_section( Toolbar::SECTION ) );
		$meta = $registry->settings( Toolbar::SECTION );
		$this->assertFalse( $meta['enabled']['default'], 'Teil-Freigabe 15: standardmäßig aus' );
		$this->assertSame( 'leiste', $meta['variant']['default'] );
		$this->assertSame( 'menue', $meta['mobile_variant']['default'], 'Freigabe 16: Eintrag im Menü' );
		$this->assertFalse( $meta['speech_online']['default'], 'nur lokale Stimmen' );
		$this->assertTrue( $meta['contrast_yellow']['default'] );
		$this->assertSame( 'page', $meta['easy_page']['ref'] );
		$this->assertSame( 'expert', $meta['color_bg']['mode'] );
		$this->assertSame( 'expert', $meta['speech_online']['mode'] );
		$this->assertSame( 'beginner', $meta['f_speech']['mode'] );
		foreach ( Toolbar::FEATURES as $feature ) {
			$this->assertTrue( $meta[ 'f_' . $feature ]['default'], $feature );
		}
		$this->assertEquals( Toolbar::defaults(), array_intersect_key( Kernel::instance()->store->published( Toolbar::SECTION ), Toolbar::defaults() ), 'Standards in Klasse und Registry gleich' );
	}

	public function test_schema_rejects_invalid_values(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		do_action( 'rest_api_init' );
		$etag = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/settings/toolbar' ) )->get_data()['etag'];
		foreach ( array(
			array( 'variant' => 'popup' ),
			array( 'mobile_variant' => 'oben' ),
			array( 'color_bg' => 'red;}body{display:none' ),
			array( 'color_text' => '#12345' ),
			array( 'size' => 'riesig' ),
		) as $values ) {
			$request = new WP_REST_Request( 'PATCH', '/wir-mittendrin/v1/settings/toolbar' );
			$request->set_header( 'Content-Type', 'application/json' );
			$request->set_header( 'If-Match', '"' . $etag . '"' );
			$request->set_body( (string) wp_json_encode( array( 'values' => $values ) ) );
			$this->assertSame( 400, rest_get_server()->dispatch( $request )->get_status(), (string) wp_json_encode( $values ) );
		}
	}

	public function test_nothing_is_output_while_off(): void {
		$this->assertSame( self::HEADER, $this->header() );
		ob_start();
		Toolbar::head_script();
		Toolbar::footer_markup();
		$this->assertSame( '', ob_get_clean() );
		$this->assertSame( array(), Toolbar::module_data( array() ) );
	}

	public function test_bar_above_the_navigation(): void {
		$this->publish( array( 'enabled' => true ) );
		$html = $this->header();
		$this->assertStringStartsWith( '<div id="vwt" class="vwt vwt--leiste', $html );
		$this->assertMatchesRegularExpression( '/<div id="vwt"[^>]* hidden>/', $html, 'ohne Skript verborgen' );
		$this->assertStringContainsString( 'class="vwt-bar" role="region"', $html );
		$this->assertStringContainsString( 'aria-controls="vwt-panel"', $html );
		$this->assertStringContainsString( 'id="vwt-panel" role="region" aria-labelledby="vwt-panel-title" hidden', $html );
		$this->assertStringContainsString( 'name="vwt-contrast" value="gelb"', $html );
		$this->assertStringContainsString( 'data-vwt-remember', $html );
		$this->assertStringContainsString( 'aria-live="polite"', $html );
		$this->assertStringEndsWith( self::HEADER, $html );
		// Nur einmal je Seite.
		$this->assertSame( self::HEADER, $this->header() );
		ob_start();
		Toolbar::head_script();
		$head = (string) ob_get_clean();
		$this->assertStringContainsString( 'vwtHead', $head );
		$this->assertStringContainsString( 'wir-mittendrin-bedienungshilfen', $head );
		$this->assertStringNotContainsString( '/*', $head );
		$this->assertLessThanOrEqual( 1024, strlen( Toolbar::head_js() ), 'Kopf-Skript höchstens 1 KB' );
		$data = Toolbar::module_data( array() );
		$this->assertSame( 'menue', $data['mobile'] );
		$this->assertFalse( $data['speechOnline'] );
		$this->assertContains( 'speech', $data['features'] );
		$this->assertStringContainsString( 'speech.js', $data['urls']['speech'] );
	}

	/**
	 * Änderung W-1: Schnellschaltfläche „Vorlesen“ der Leiste mit drei Zuständen im selben Feld,
	 * sichtbar zu Beginn nur „Vorlesen“; Hinweiszeile in der Leiste, verborgen.
	 */
	public function test_speech_quick_button_with_three_states(): void {
		$this->publish( array( 'enabled' => true ) );
		$html = $this->header();
		$this->assertMatchesRegularExpression( '/<button type="button" class="vwt-button vwt-quick" data-vwt-speech-quick data-state="idle">/', $html );
		$this->assertStringNotContainsString( 'aria-pressed="false" data-vwt-speech-quick', $html, 'kein Umschalter mit wechselndem Namen' );
		$this->assertSame( 1, preg_match_all( '/<span data-for="idle" data-on>/', $html ) );
		$this->assertSame( 1, preg_match_all( '/<span data-for="playing">/', $html ) );
		$this->assertSame( 1, preg_match_all( '/<span data-for="paused">/', $html ) );
		$this->assertStringContainsString( '<path d="M8 5v14M16 5v14"/>', $html, 'Pausensymbol' );
		$this->assertStringContainsString( '<path d="M7 5v14l12-7z"/>', $html, 'Wiedergabesymbol' );
		$this->assertStringContainsString( '<p class="vwt-note vwt-bar__hint" data-vwt-speech-hint hidden></p>', $html );
		$this->assertArrayHasKey( 'askHint', Toolbar::module_data( array() )['t'] );
		// Andere Varianten haben keine Schnellschaltfläche.
		$this->assertStringNotContainsString( 'data-vwt-speech-quick', Toolbar::markup( Toolbar::settings(), 'navigation' ) );
		$this->assertStringNotContainsString( 'data-vwt-speech-quick', Toolbar::markup( Toolbar::settings(), 'seitlich' ) );
		$this->assertStringNotContainsString( 'data-vwt-speech-hint', Toolbar::markup( Toolbar::settings(), 'symbol' ) );
	}

	public function test_functions_switched_off_are_not_output(): void {
		$this->publish(
			array(
				'enabled'         => true,
				'f_speech'        => false,
				'f_guide'         => false,
				'contrast_yellow' => false,
				'remember'        => false,
			)
		);
		$html = $this->header();
		$this->assertStringNotContainsString( 'data-vwt-speech', $html );
		$this->assertStringNotContainsString( 'data-vwt-toggle="guide"', $html );
		$this->assertStringNotContainsString( 'value="gelb"', $html );
		$this->assertStringNotContainsString( 'data-vwt-remember', $html );
		$this->assertNotContains( 'speech', Toolbar::module_data( array() )['features'] );
	}

	public function test_variant_in_the_navigation(): void {
		$this->publish(
			array(
				'enabled' => true,
				'variant' => 'navigation',
			)
		);
		$html = $this->header();
		$this->assertStringStartsWith( '<header', $html );
		$button = strpos( $html, 'vwt-opener--nav' );
		$this->assertNotFalse( $button );
		$this->assertLessThan( strpos( $html, 'vw-header-button' ), $button, 'vor dem Kopf-Button' );
		$this->assertMatchesRegularExpression( '/<button[^>]*vwt-opener--nav[^>]* hidden>/', $html );
		$this->assertGreaterThan( strpos( $html, '</header>' ), strpos( $html, 'id="vwt"' ), 'Bedienfeld nach dem Kopf' );
	}

	public function test_floating_variants_in_the_footer(): void {
		$this->publish(
			array(
				'enabled'  => true,
				'variant'  => 'symbol',
				'position' => 'links',
			)
		);
		$this->assertSame( self::HEADER, $this->header() );
		ob_start();
		Toolbar::footer_markup();
		$html = (string) ob_get_clean();
		$this->assertStringContainsString( 'vwt--symbol', $html );
		$this->assertStringContainsString( 'vwt--links', $html );
		$this->assertStringContainsString( 'vwt-opener--desktop', $html );
	}

	public function test_colours_are_tokens_only(): void {
		$this->assertSame(
			'html:not([data-vw-contrast]) .vwt{--vwt-bg:#ffeedd;--vwt-text:var(--wp--preset--color--heading);}',
			Toolbar::color_css(
				array(
					'color_bg'   => '#FFEEDD',
					'color_text' => 'heading',
					'color_icon' => 'x;}',
				)
			)
		);
		$this->assertSame( '', Toolbar::color_css( array() ) );
	}

	public function test_language_links_never_pretend(): void {
		$settings = array_merge( Toolbar::defaults(), array( 'enabled' => true ) );
		$this->assertSame( array(), Toolbar::language_links( $settings ) );
		$info                    = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Leichte Sprache',
			)
		);
		$draft                   = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'draft',
			)
		);
		$settings['easy_page']   = $info;
		$settings['simple_page'] = $draft;
		$links                   = Toolbar::language_links( $settings );
		$this->assertCount( 1, $links, 'Entwurf zählt nicht' );
		$this->assertSame( 'site-easy', $links[0]['type'] );
		$this->assertSame( get_permalink( $info ), $links[0]['url'] );
		$own   = static fn(): array => array( 'easy' => 'https://example.org/leicht/' );
		add_filter( 'wir_mittendrin_language_versions', $own );
		$links = Toolbar::language_links( $settings );
		remove_filter( 'wir_mittendrin_language_versions', $own );
		$this->assertSame( 'easy', $links[0]['type'], 'Fassung der Seite vor der Informationsseite' );
		$settings['f_language'] = false;
		$this->assertSame( array(), Toolbar::language_links( $settings ) );
	}

	/**
	 * Schnelllinks der Leiste (Variante „Leiste“): Kurztexte in Reihenfolge.
	 *
	 * @param int $page Aufgerufene Seite.
	 * @return string[]
	 */
	private function quick_links( int $page ): array {
		$this->go_to( get_permalink( $page ) );
		preg_match_all( '#<a class="vwt-link vwt-link--quick" href="([^"]+)">([^<]+)</a>#', Toolbar::markup( Toolbar::settings(), 'leiste' ), $m );
		return $m[2];
	}

	/**
	 * Seite mit Zuordnung (vorhandene Sprachverwaltung aus Core: Seiten-Meta der Originalseite).
	 *
	 * @param array<string,string> $versions simple/easy => post_status der Fassung.
	 * @return array{original:int,simple:int,easy:int}
	 */
	private function page_with_versions( array $versions ): array {
		$ids = array( 'original' => self::factory()->post->create( array( 'post_type' => 'page' ) ) );
		foreach ( array( 'simple', 'easy' ) as $form ) {
			$ids[ $form ] = 0;
			if ( isset( $versions[ $form ] ) ) {
				$ids[ $form ] = self::factory()->post->create(
					array(
						'post_type'   => 'page',
						'post_status' => $versions[ $form ],
					)
				);
				update_post_meta( $ids['original'], 'simple' === $form ? 'wm_simple_language_page' : 'wm_easy_language_page', $ids[ $form ] );
			}
		}
		return $ids;
	}

	public function test_quick_links_for_language_versions(): void {
		$this->publish( array( 'enabled' => true ) );
		$only_simple = $this->page_with_versions( array( 'simple' => 'publish' ) );
		$only_easy   = $this->page_with_versions( array( 'easy' => 'publish' ) );
		$both        = $this->page_with_versions(
			array(
				'simple' => 'publish',
				'easy'   => 'publish',
			)
		);
		$none        = $this->page_with_versions( array() );
		$this->assertSame( array( 'Plain language' ), $this->quick_links( $only_simple['original'] ), 'nur Einfache Sprache' );
		$this->assertSame( array( 'Easy-to-read' ), $this->quick_links( $only_easy['original'] ), 'nur Leichte Sprache' );
		$this->assertSame( array( 'Easy-to-read', 'Plain language' ), $this->quick_links( $both['original'] ), 'beide, Leichte Sprache zuerst' );
		$this->assertSame( array(), $this->quick_links( $none['original'] ), 'keine Fassung, kein Schnelllink' );
		$this->assertSame( array( 'Full version' ), $this->quick_links( $both['easy'] ), 'auf der Fassung nur der Weg zurück' );
		$this->assertSame( array( 'Full version' ), $this->quick_links( $both['simple'] ) );
	}

	public function test_quick_links_only_for_published_versions(): void {
		$info = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->publish(
			array(
				'enabled'     => true,
				'easy_page'   => $info,
				'simple_page' => $info,
			)
		);
		$drafts = $this->page_with_versions(
			array(
				'simple' => 'draft',
				'easy'   => 'private',
			)
		);
		$this->assertSame( array( 'Easy-to-read', 'Plain language' ), $this->quick_links( $drafts['original'] ), 'Entwurf und privat: nur die Informationsseiten' );
		$links = Toolbar::language_links( Toolbar::settings() );
		$this->assertSame( array( 'site-easy', 'site-simple' ), array_column( $links, 'type' ) );

		$trashed = $this->page_with_versions( array( 'simple' => 'publish' ) );
		wp_trash_post( $trashed['simple'] );
		$deleted = $this->page_with_versions( array( 'easy' => 'publish' ) );
		wp_delete_post( $deleted['easy'], true );
		$this->publish(
			array(
				'easy_page'   => 0,
				'simple_page' => 0,
			)
		);
		$this->assertSame( array(), $this->quick_links( $trashed['original'] ), 'Fassung im Papierkorb' );
		$this->assertSame( array(), $this->quick_links( $deleted['original'] ), 'gelöschte Fassung' );

		// Auf einer Fassung bleiben die Informationsseiten der Einstellungen aus der Leiste.
		$this->publish(
			array(
				'easy_page'   => $info,
				'simple_page' => $info,
			)
		);
		$both = $this->page_with_versions( array( 'easy' => 'publish' ) );
		$this->assertSame( array( 'Full version' ), $this->quick_links( $both['easy'] ) );
	}

	public function test_noscript_links_without_javascript(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->publish(
			array(
				'enabled'   => true,
				'easy_page' => $page,
			)
		);
		$html = $this->header();
		$this->assertMatchesRegularExpression( '#<noscript><p class="vwt-noscript"><a href="[^"]+">[^<]+</a></p></noscript>#', $html );
	}

	public function test_preview_shows_toolbar_while_off(): void {
		$this->assertFalse( Toolbar::enabled() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$url = \WirMittendrin\Theme\Design\DesignManager::preview_url( \WirMittendrin\Theme\Design\DesignManager::active(), true );
		wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );
		$_GET = array_merge( $query, array( 'vwt_preview' => '1' ) );
		$this->assertTrue( Toolbar::enabled() );
		$_GET = array();
	}
}
