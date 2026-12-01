<?php
/**
 * Phase 5b, Beiträge (A19): Darstellung, ähnliche und neueste Beiträge, Autor, hervorgehobene
 * Beiträge, Kategorien-Filter, Templates.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\Blog;

/**
 * Test-IDs (Testkatalog): T-PERF-QUERIES.
 *
 * @covers \WirMittendrin\Theme\Design\Blog
 */
class BlogTest extends WP_UnitTestCase {

	/**
	 * Werte im Bereich `layout` veröffentlichen.
	 *
	 * @param array<string,mixed> $values Werte.
	 */
	private function publish( array $values ): void {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft( 'layout', $values, $store->etag( 'layout' ) );
		$store->publish( 'layout', $etag );
	}

	public function test_settings_are_registered_with_defaults(): void {
		$settings = Kernel::instance()->registry->settings( 'layout' );
		foreach ( array( 'blog_layout', 'blog_filter', 'blog_author', 'blog_related', 'blog_latest' ) as $key ) {
			$this->assertArrayHasKey( $key, $settings, $key );
		}
		$this->assertSame( 'karten', Blog::settings()['blog_layout'] );
		$this->assertTrue( Blog::settings()['blog_related'] );
		$this->assertFalse( Blog::settings()['blog_author'] );
	}

	public function test_layout_is_a_body_class(): void {
		$this->publish( array( 'blog_layout' => 'magazin' ) );
		$this->assertContains( 'vw-blog-magazin', Blog::body_class( array() ) );
	}

	public function test_related_query_uses_category_and_excludes_current_post(): void {
		$cat     = self::factory()->category->create();
		$current = self::factory()->post->create( array( 'post_category' => array( $cat ) ) );
		$this->go_to( get_permalink( $current ) );
		$block = new WP_Block(
			array(
				'blockName'    => 'core/post-template',
				'attrs'        => array(),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			),
			array( 'queryId' => Blog::QUERY_RELATED )
		);
		$vars  = Blog::query_vars( array( 'posts_per_page' => 3 ), $block );
		$this->assertSame( array( $current ), $vars['post__not_in'] );
		$this->assertSame( array( $cat ), $vars['category__in'] );
		$this->assertTrue( $vars['no_found_rows'] );

		$other = new WP_Block( $block->parsed_block, array( 'queryId' => 1 ) );
		$this->assertSame( array( 'posts_per_page' => 3 ), Blog::query_vars( array( 'posts_per_page' => 3 ), $other ), 'andere Abfragen bleiben unverändert' );
	}

	public function test_sections_below_a_post_follow_settings(): void {
		$post = self::factory()->post->create();
		$this->go_to( get_permalink( $post ) );
		$html    = '<div class="wp-block-query"><ul><li class="wp-block-post post-1">x</li></ul></div>';
		$related = array( 'attrs' => array( 'queryId' => Blog::QUERY_RELATED ) );
		$latest  = array( 'attrs' => array( 'queryId' => Blog::QUERY_LATEST ) );
		$this->assertSame( $html, Blog::render_query( $html, $related ) );
		$this->assertSame( '', Blog::render_query( $html, $latest ), 'neueste Beiträge sind standardmäßig aus' );
		$this->assertSame( '', Blog::render_query( '<div class="wp-block-query"><h2>Ähnliche</h2></div>', $related ), 'ohne Treffer kein Abschnitt' );
		$this->publish(
			array(
				'blog_related' => false,
				'blog_latest'  => true,
			)
		);
		$this->assertSame( '', Blog::render_query( $html, $related ) );
		$this->assertSame( $html, Blog::render_query( $html, $latest ) );
	}

	public function test_author_and_filter_are_optional(): void {
		$author = array( 'attrs' => array( 'className' => 'vw-post-author' ) );
		$filter = array( 'attrs' => array( 'className' => 'vw-blog-filter' ) );
		$this->assertSame( '', Blog::render_author( '<div>Anna</div>', $author ) );
		$this->assertSame( '', Blog::render_group( '<div>Themen</div>', $filter ) );
		$this->publish(
			array(
				'blog_author' => true,
				'blog_filter' => true,
			)
		);
		$this->assertSame( '<div>Anna</div>', Blog::render_author( '<div>Anna</div>', $author ) );
		$this->assertSame( '<div>Themen</div>', Blog::render_group( '<div>Themen</div>', $filter ) );
	}

	public function test_post_navigation_is_named_or_removed(): void {
		$nav = array( 'attrs' => array( 'className' => 'vw-post-nav' ) );
		$this->assertStringContainsString( 'aria-label=', Blog::render_group( '<nav class="vw-post-nav"><a href="#">Vorher</a></nav>', $nav ) );
		$this->assertSame( '', Blog::render_group( '<nav class="vw-post-nav"></nav>', $nav ) );
	}

	public function test_sticky_posts_get_a_badge_in_overviews(): void {
		$sticky = self::factory()->post->create();
		stick_post( $sticky );
		$this->go_to( home_url( '/' ) );
		$block = new WP_Block(
			array(
				'blockName'    => 'core/post-title',
				'attrs'        => array(),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			),
			array( 'postId' => $sticky )
		);
		$this->assertStringContainsString( 'vw-sticky-badge', Blog::render_title( '<h2>T</h2>', array(), $block ) );
		$this->go_to( get_permalink( $sticky ) );
		$this->assertSame( '<h2>T</h2>', Blog::render_title( '<h2>T</h2>', array(), $block ), 'nicht am Beitrag selbst' );
	}

	public function test_front_page_with_latest_posts_uses_home_template(): void {
		update_option( 'show_on_front', 'posts' );
		$this->assertSame( array( 'home.php', 'index.php' ), Blog::front_page_hierarchy( array( 'front-page.php', 'home.php', 'index.php' ) ) );
		update_option( 'show_on_front', 'page' );
		$this->assertSame( array( 'front-page.php' ), Blog::front_page_hierarchy( array( 'front-page.php' ) ) );
	}

	public function test_archive_templates_exist(): void {
		foreach ( array( 'category', 'tag', 'author', 'date', 'single-ohne-titelbild', 'page-ohne-titel', 'page-breit', 'page-schmal' ) as $slug ) {
			$this->assertFileExists( get_template_directory() . '/templates/' . $slug . '.html', $slug );
		}
		$this->assertArrayHasKey( 'single-ohne-titelbild', wp_get_theme()->get_page_templates( null, 'post' ) );
		foreach ( array( 'home', 'archive', 'index', 'search', 'category', 'tag', 'author', 'date' ) as $slug ) {
			$this->assertStringContainsString( 'wir-mittendrin/hidden-post-loop', (string) file_get_contents( get_template_directory() . '/templates/' . $slug . '.html' ), $slug );
		}
	}
}
