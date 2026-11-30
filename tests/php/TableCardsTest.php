<?php
/**
 * Tabellenstil „Gestreift, auf Smartphones als Karten“ (Freigabe 15): Blockstil, Spaltenköpfe
 * als `data-label` an den Datenzellen, bestehende Tabellen unverändert.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\BlockStyles;
use WirMittendrin\Theme\Design\Media;

/**
 * @covers \WirMittendrin\Theme\Design\Media
 * @covers \WirMittendrin\Theme\Design\BlockStyles
 */
class TableCardsTest extends WP_UnitTestCase {

	private const HEAD = '<thead><tr><th>Art der <em>Mitgliedschaft</em></th><th>Im Jahr</th><th>Hinweis &amp; Ausnahmen</th></tr></thead>';

	private function table( string $style, string $head = self::HEAD ): string {
		return '<figure class="wp-block-table is-style-' . $style . '"><table>' . $head
			. '<tbody><tr><td>Mitglied</td><td>24 €</td><td>mit Stimmrecht</td></tr>'
			. '<tr><td colspan="2">Familie, 36 €</td><td>alle im Haushalt</td></tr></tbody></table></figure>';
	}

	public function test_style_is_registered(): void {
		$names = array_column( BlockStyles::definitions()['core/table'] ?? array(), 'name' );
		$this->assertContains( 'karten-mobil', $names );
	}

	public function test_data_labels_from_the_header(): void {
		$html = Media::table( $this->table( 'karten-mobil' ) );
		$this->assertStringContainsString( '<td data-label="Art der Mitgliedschaft">Mitglied</td>', $html );
		$this->assertStringContainsString( '<td data-label="Im Jahr">24 €</td>', $html );
		$this->assertStringContainsString( 'data-label="Hinweis &amp; Ausnahmen">mit Stimmrecht', $html, 'Text der Überschrift, maskiert' );
		$this->assertMatchesRegularExpression( '#<td (?=[^>]*colspan="2")(?=[^>]*data-label="Art der Mitgliedschaft")[^>]*>Familie#', $html );
		$this->assertStringContainsString( 'data-label="Hinweis &amp; Ausnahmen">alle im Haushalt', $html, 'colspan zählt mit' );
		$this->assertStringNotContainsString( '<th data-label', $html, 'Kopfzellen bleiben, wie sie sind' );
		$this->assertStringNotContainsString( 'tabindex', $html, 'kein Scrollbereich nötig' );
	}

	public function test_other_tables_unchanged(): void {
		$striped = Media::table( $this->table( 'stripes' ) );
		$this->assertStringNotContainsString( 'data-label', $striped );
		$this->assertStringContainsString( 'tabindex="0"', $striped, 'bisheriges Verhalten: scrollbar per Tastatur' );
		$no_head = $this->table( 'karten-mobil', '' );
		$this->assertSame( $no_head, Media::table( $no_head ), 'ohne Kopfzeile unverändert' );
	}

	public function test_fee_pattern_uses_the_style(): void {
		$pattern = (string) file_get_contents( dirname( __DIR__, 2 ) . '/themes/wir-mittendrin/patterns/abschnitt-beitraege-tabelle.php' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		$this->assertStringContainsString( 'is-style-karten-mobil', $pattern );
		$this->assertStringNotContainsString( 'is-style-stripes', $pattern );
	}
}
