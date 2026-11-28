<?php
/**
 * Phase 5a, Galerien und Medien (A14, A07.24): Urheberangabe, Galerie mit Filter,
 * Vorher-Nachher, waagerechte Galerie, Schnellstart „Meine erste Bildergalerie“.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Media\Media;
use WirMittendrin\Theme\Admin\QuickStart;

/**
 * @covers \WirMittendrin\Core\Media\Media
 * @covers \WirMittendrin\Core\Blocks\Blocks
 * @covers \WirMittendrin\Theme\Design\Media
 * @covers \WirMittendrin\Theme\Admin\QuickStart
 */
class MediaTest extends WP_UnitTestCase {

	private function image( string $credit = '', array $cats = array() ): int {
		$id = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		if ( '' !== $credit ) {
			update_post_meta( $id, Media::CREDIT, $credit );
		}
		if ( array() !== $cats ) {
			wp_set_object_terms( $id, $cats, Media::TAXONOMY );
		}
		return $id;
	}

	private function img_block( int $id, string $caption = '' ): string {
		$cap = '' === $caption ? '' : '<figcaption class="wp-element-caption">' . $caption . '</figcaption>';
		return '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="x.jpg" alt="" class="wp-image-' . $id . '"/>' . $cap . '</figure><!-- /wp:image -->';
	}

	public function test_credit_is_shown_below_the_image(): void {
		$id   = $this->image( 'Anna Muster' );
		$html = do_blocks( $this->img_block( $id ) );
		$this->assertStringContainsString( '<figcaption class="wp-element-caption wm-credit">Photo: Anna Muster</figcaption>', $html );
		$with = do_blocks( $this->img_block( $id, 'Sommerfest' ) );
		$this->assertStringContainsString( 'Sommerfest <span class="wm-credit">· Photo: Anna Muster</span></figcaption>', $with );
		$twice = do_blocks( $this->img_block( $id, 'Foto: Anna Muster' ) );
		$this->assertStringNotContainsString( 'wm-credit', $twice, 'Steht der Name schon da, wird er nicht wiederholt.' );
	}

	public function test_gallery_filter_marks_images_and_builds_buttons(): void {
		$a    = $this->image( '', array( 'Sommerfest' ) );
		$b    = $this->image( '', array( 'Garten', 'Sommerfest' ) );
		$c    = $this->image();
		$html = do_blocks( '<!-- wp:wir-mittendrin/gallery-filter --><div class="wp-block-wir-mittendrin-gallery-filter"><!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $this->img_block( $a ) . $this->img_block( $b ) . $this->img_block( $c ) . '</figure><!-- /wp:gallery --></div><!-- /wp:wir-mittendrin/gallery-filter -->' );
		$this->assertStringContainsString( 'data-wm-cats="sommerfest"', $html );
		$this->assertMatchesRegularExpression( '/data-wm-cats="(garten sommerfest|sommerfest garten)"/', $html );
		$this->assertStringContainsString( 'role="group" aria-label="Filter images" hidden', $html, 'Ohne JavaScript verborgen.' );
		$this->assertStringContainsString( 'data-filter="garten">Garten</button>', $html );
		$this->assertSame( 1, substr_count( $html, 'data-filter="sommerfest"' ), 'Jede Kategorie genau einmal.' );
		$this->assertSame( 3, substr_count( $html, '<img' ), 'Alle Bilder bleiben im Markup.' );
	}

	public function test_gallery_filter_without_categories_is_a_plain_gallery(): void {
		$html = do_blocks( '<!-- wp:wir-mittendrin/gallery-filter --><div class="wp-block-wir-mittendrin-gallery-filter"><!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $this->img_block( $this->image() ) . '</figure><!-- /wp:gallery --></div><!-- /wp:wir-mittendrin/gallery-filter -->' );
		$this->assertStringNotContainsString( '__filters', $html );
	}

	public function test_before_after_gets_labels_and_hidden_range(): void {
		$html = do_blocks( '<!-- wp:wir-mittendrin/before-after {"beforeUrl":"a.jpg","afterUrl":"b.jpg","position":30} --><figure class="wp-block-wir-mittendrin-before-after" style="--wm-position:30%"><div class="wp-block-wir-mittendrin-before-after__images"><div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__before"><img src="a.jpg" alt=""/><span class="wp-block-wir-mittendrin-before-after__label"></span></div><div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__after"><img src="b.jpg" alt=""/><span class="wp-block-wir-mittendrin-before-after__label"></span></div></div></figure><!-- /wp:wir-mittendrin/before-after -->' );
		$this->assertStringContainsString( '__label">Before</span>', $html );
		$this->assertStringContainsString( '__label">After</span>', $html );
		$this->assertMatchesRegularExpression( '/<input type="range"[^>]*value="30"[^>]*aria-label="[^"]+"[^>]*hidden>/', $html );
	}

	public function test_horizontal_gallery_is_keyboard_scrollable(): void {
		$html = do_blocks( '<!-- wp:gallery {"linkTo":"none","className":"is-style-waagerecht"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped is-style-waagerecht">' . $this->img_block( $this->image() ) . '</figure><!-- /wp:gallery -->' );
		$this->assertMatchesRegularExpression( '/<figure[^>]*\\stabindex="0"/', $html );
		$this->assertMatchesRegularExpression( '/<figure[^>]*\\srole="region"/', $html );
		$this->assertMatchesRegularExpression( '/<figure[^>]*\\saria-label="[^"]+"/', $html );
	}

	public function test_quick_start_gallery_creates_draft(): void {
		$ids = array( $this->image(), $this->image() );
		$res = QuickStart::gallery(
			array(
				'title'  => 'Sommerfest',
				'ids'    => array_merge( $ids, array( 999999 ) ),
				'layout' => 'masonry',
			)
		);
		$this->assertIsArray( $res );
		$post = get_post( (int) $res['id'] );
		$this->assertSame( 'draft', $post->post_status, 'Nichts wird ungefragt veröffentlicht.' );
		$this->assertStringContainsString( 'is-style-masonry', $post->post_content );
		$this->assertSame( 2, substr_count( $post->post_content, '<!-- wp:image' ), 'Nur echte Bilder.' );
		$this->assertTrue( is_wp_error( QuickStart::gallery( array( 'title' => 'X' ) ) ), 'Ohne Bilder ein Fehler.' );
		$this->assertTrue( is_wp_error( QuickStart::gallery( array( 'ids' => $ids ) ) ), 'Ohne Titel ein Fehler.' );
	}

	public function test_quick_start_gallery_requires_rights(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$request = new WP_REST_Request( 'POST', '/wir-mittendrin/v1/quickstart/galerie' );
		$request->set_body( wp_json_encode( array( 'title' => 'X' ) ) );
		$request->set_header( 'content-type', 'application/json' );
		$this->assertSame( 403, rest_get_server()->dispatch( $request )->get_status() );
	}

	public function test_plugin_texts_are_translated(): void {
		$locale = static fn(): string => 'de_DE';
		add_filter( 'locale', $locale );
		\WirMittendrin\Core\Plugin::load_textdomain();
		$this->assertSame( 'Vorher', __( 'Before', 'wir-mittendrin-core' ), 'Plugin-Texte erscheinen in der Sprache der Webseite.' );
		$this->assertSame( 'Bildkategorien', __( 'Image categories', 'wir-mittendrin-core' ) );
		remove_filter( 'locale', $locale );
		unload_textdomain( 'wir-mittendrin-core' );
	}
}
