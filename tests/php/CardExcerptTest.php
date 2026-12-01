<?php
/**
 * Test-IDs (Testkatalog): T-UNIT-CARD-EXCERPT.
 *
 * Kartenauszüge (Plan §12): Gekürzt wird serverseitig auf eine Wortgrenze, nie mitten in einem
 * Wort oder Mehrbyte-Zeichen. Titel und Pflichtangaben (Datum) werden nie gekürzt.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Content;

/**
 * Kürzung in Karten.
 */
class CardExcerptTest extends WP_UnitTestCase {

	private const TITLE = 'Großes Sommerfest der Lebenshilfe-Wohngemeinschaften mit Musik, Tanz, Kuchenbuffet und einer Verlosung für alle Familien aus dem Stadtteil';

	/**
	 * Gerenderte Kartenliste wie in den Vorlagen (Titel, Datum, Auszug mit 20 Wörtern).
	 *
	 * @param string $content Inhalt des Beitrags.
	 */
	private function render_card( string $content ): string {
		self::factory()->post->create(
			array(
				'post_title'   => self::TITLE,
				'post_content' => $content,
				'post_excerpt' => '',
				'post_date'    => '2026-07-04 10:00:00',
			)
		);
		return do_blocks( '<!-- wp:query {"queryId":3,"query":{"perPage":1,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- wp:post-date /--><!-- wp:post-excerpt {"moreText":"","excerptLength":20} /--><!-- /wp:post-template --></div><!-- /wp:query -->' );
	}

	/**
	 * Wörter des Auszugs (ohne Auslassungszeichen).
	 *
	 * @param string $html HTML der Karte.
	 * @return string[]
	 */
	private function excerpt_words( string $html ): array {
		$this->assertMatchesRegularExpression( '/<p class="wp-block-post-excerpt__excerpt">(.*?)<\/p>/s', $html );
		preg_match( '/<p class="wp-block-post-excerpt__excerpt">(.*?)<\/p>/s', $html, $m );
		$text = trim( html_entity_decode( wp_strip_all_tags( $m[1] ), ENT_QUOTES, 'UTF-8' ) );
		$text = preg_replace( '/\s*(…|\[&hellip;\]|&hellip;|\.\.\.)$/u', '', $text );
		return preg_split( '/\s+/u', (string) $text );
	}

	public function test_excerpt_is_cut_on_a_word_boundary_with_umlauts_and_long_words(): void {
		$words   = array();
		$long    = 'Donaudampfschifffahrtselektrizitätenhauptbetriebswerkbauunterbeamtengesellschaft';
		$sources = array( 'Über', 'fünfzig', 'Grüße', 'aus', 'Straßburg', $long, 'für', 'Äpfel', 'und', 'Öl', 'ß', 'Ünal', 'Žižkov', 'Łódź' );
		$total   = count( $sources );
		for ( $i = 0; $i < 60; $i++ ) {
			$words[] = $sources[ $i % $total ];
		}
		$html    = $this->render_card( '<!-- wp:paragraph --><p>' . implode( ' ', $words ) . '</p><!-- /wp:paragraph -->' );
		$excerpt = $this->excerpt_words( $html );
		$this->assertTrue( mb_check_encoding( implode( ' ', $excerpt ), 'UTF-8' ), 'kein zerschnittenes Mehrbyte-Zeichen' );
		$this->assertCount( 20, $excerpt, 'auf 20 Wörter gekürzt' );
		$this->assertSame( array_slice( $words, 0, 20 ), $excerpt, 'nur ganze Wörter, in Reihenfolge' );
		$this->assertContains( $long, $excerpt, 'überlanges Wort bleibt ganz' );
	}

	public function test_title_and_date_are_never_cut(): void {
		$html = $this->render_card( '<!-- wp:paragraph --><p>' . str_repeat( 'Text ', 80 ) . '</p><!-- /wp:paragraph -->' );
		$this->assertStringContainsString( esc_html( self::TITLE ), $html, 'Titel vollständig' );
		$this->assertMatchesRegularExpression( '/<time[^>]*datetime="2026-07-04/', $html, 'Datum vollständig' );
	}

	public function test_short_text_is_not_marked_as_cut(): void {
		$html = $this->render_card( '<!-- wp:paragraph --><p>Kurz und gut.</p><!-- /wp:paragraph -->' );
		$this->assertSame( array( 'Kurz', 'und', 'gut.' ), $this->excerpt_words( $html ) );
		$this->assertStringNotContainsString( '…', $html );
	}

	public function test_teaser_helper_cuts_on_word_boundary_with_multibyte(): void {
		$this->assertSame( 'Grüße aus Łódź…', Content::teaser( '<p>Grüße aus Łódź und Žižkov</p>', 3 ) );
		$this->assertSame( 'Grüße', Content::teaser( 'Grüße', 3 ) );
	}
}
