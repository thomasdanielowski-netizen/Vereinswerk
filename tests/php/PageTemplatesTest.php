<?php
/**
 * Phase 5b: Seitenvorlagen und Startseiten (A09), Seiten-Templates, Sperre über Verweise,
 * Tabellen als scrollbarer Bereich.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Admin\QuickStart;
use WirMittendrin\Theme\Design\Media;
use WirMittendrin\Theme\Editor\PatternLibrary;

/**
 * @covers \WirMittendrin\Theme\Editor\PatternLibrary
 * @covers \WirMittendrin\Theme\Admin\QuickStart
 * @covers \WirMittendrin\Theme\Design\Media
 */
class PageTemplatesTest extends WP_UnitTestCase {

	/**
	 * Seitenvorlagen der Phase 5b (A09.03–30 ohne die Modul-Seiten aus Phase 6).
	 */
	private const PAGES = array(
		'ueber-uns',
		'vereinsgeschichte',
		'ziele',
		'aktuelles',
		'blog',
		'mitglied-werden',
		'spenden',
		'foerderer',
		'kontakt',
		'bildergalerie',
		'faq',
		'downloads',
		'berichte',
		'impressum',
		'datenschutz',
		'leichte-sprache',
		'landingpage',
	);

	public function test_page_templates_are_in_the_pages_category(): void {
		$this->assertArrayHasKey( 'wir-mittendrin-seiten', PatternLibrary::categories() );
		$items = array();
		foreach ( PatternLibrary::items() as $item ) {
			$items[ $item['name'] ] = $item;
		}
		foreach ( self::PAGES as $slug ) {
			$name = 'wir-mittendrin/seite-' . $slug;
			$this->assertArrayHasKey( $name, $items, $name );
			$this->assertSame( array( 'wir-mittendrin-seiten' ), $items[ $name ]['categories'] );
			$this->assertSame( array( 'page' ), $items[ $name ]['postTypes'] );
			$this->assertNotSame( '', $items[ $name ]['use'], $name . ' hat ein Einsatzbeispiel' );
		}
		$homes = array_filter( $items, static fn( array $i ): bool => in_array( 'wir-mittendrin-startseiten', $i['categories'], true ) );
		$this->assertGreaterThanOrEqual( 6, count( $homes ), 'mindestens sechs Startseiten (A09.31–38)' );
		$this->assertSame( 'page-ohne-titel', $items['wir-mittendrin/seite-landingpage']['template'] );
	}

	public function test_page_content_is_expanded_and_has_no_main_heading(): void {
		foreach ( self::PAGES as $slug ) {
			$content = PatternLibrary::content( 'wir-mittendrin/seite-' . $slug );
			$this->assertNotSame( '', $content, $slug );
			$this->assertStringNotContainsString( 'wp:pattern ', $content, $slug . ': alle Verweise aufgelöst' );
			$h1 = preg_match_all( '#<h1[\s>]#', $content );
			// Der Seitentitel ist die H1; nur die Landingpage (Template ohne Titel) bringt eine eigene mit.
			$this->assertSame( 'landingpage' === $slug ? 1 : 0, $h1, $slug );
		}
	}

	public function test_legal_templates_mark_placeholders(): void {
		foreach ( array( 'impressum', 'datenschutz' ) as $slug ) {
			$content = PatternLibrary::content( 'wir-mittendrin/seite-' . $slug );
			$this->assertStringContainsString( 'wm-legal-note', $content );
			$this->assertGreaterThanOrEqual( 2, substr_count( $content, 'wm-placeholder' ), $slug );
		}
	}

	public function test_custom_page_templates_and_quick_start_template(): void {
		$templates = wp_get_theme()->get_page_templates( null, 'page' );
		foreach ( array( 'page-ohne-titel', 'page-breit', 'page-schmal' ) as $slug ) {
			$this->assertArrayHasKey( $slug, $templates, $slug );
		}
		$this->assertSame( 'page-ohne-titel', QuickStart::page_template( 'wir-mittendrin/seite-landingpage' ) );
		$this->assertSame( '', QuickStart::page_template( 'wir-mittendrin/seite-kontakt' ) );
	}

	public function test_missing_plugin_blocks_are_found_through_references(): void {
		register_block_pattern(
			'wir-mittendrin/test-innen',
			array(
				'title'      => 'Innen',
				'categories' => array( 'wir-mittendrin-elemente' ),
				'content'    => '<!-- wp:wir-mittendrin/gibt-es-nicht /-->',
			)
		);
		register_block_pattern(
			'wir-mittendrin/test-seite',
			array(
				'title'      => 'Seite',
				'categories' => array( 'wir-mittendrin-seiten' ),
				'content'    => '<!-- wp:pattern {"slug":"wir-mittendrin/test-innen"} /-->',
			)
		);
		$items = wp_list_pluck( PatternLibrary::items(), 'reason', 'name' );
		unregister_block_pattern( 'wir-mittendrin/test-seite' );
		unregister_block_pattern( 'wir-mittendrin/test-innen' );
		$this->assertSame( 'plugin', $items['wir-mittendrin/test-seite'] ?? null );
	}

	public function test_table_is_a_keyboard_scrollable_region(): void {
		$html = Media::table( '<figure class="wp-block-table"><table><tr><td>1</td></tr></table></figure>' );
		$this->assertStringContainsString( 'tabindex="0"', $html );
		$this->assertStringContainsString( 'role="region"', $html );
		$this->assertStringContainsString( 'aria-label=', $html );
	}
}
