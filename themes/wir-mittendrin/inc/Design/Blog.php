<?php
/**
 * Beiträge (Phase 5b, A19): Darstellung der Übersichten, Angaben am Beitrag, ähnliche und
 * neueste Beiträge, hervorgehobene Beiträge, Kategorien als Filter.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Alle Archiv-Templates nutzen dieselbe Beitragsübersicht (`patterns/hidden-post-loop.php`).
 * Die gewählte Darstellung (Karten, Liste, Magazin) wirkt über eine Klasse am `<body>` und CSS –
 * die Inhalte bleiben unverändert, ein neuer Beitrag erscheint ohne eigene Gestaltung (A19.19).
 * Ähnliche Beiträge (Abfrage 91) und neueste Beiträge (Abfrage 92) sind Query-Loops, deren
 * Abfrage hier eingeschränkt wird: eine Datenbankabfrage je Abschnitt, ohne Seitenzählung.
 */
final class Blog {

	/** Abfrage „Ähnliche Beiträge“ in `patterns/hidden-related-posts.php`. */
	public const QUERY_RELATED = 91;

	/** Abfrage „Neueste Beiträge“ in `patterns/hidden-related-posts.php`. */
	public const QUERY_LATEST = 92;

	/** Darstellungen der Beitragsübersicht. */
	public const LAYOUTS = array( 'karten', 'liste', 'magazin' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		// Nach Layout (Priorität 10), das den Bereich `layout` anlegt.
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ), 11 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
		add_filter( 'frontpage_template_hierarchy', array( self::class, 'front_page_hierarchy' ) );
		add_filter( 'query_loop_block_query_vars', array( self::class, 'query_vars' ), 10, 2 );
		add_filter( 'render_block_core/query', array( self::class, 'render_query' ), 10, 2 );
		add_filter( 'render_block_core/post-author-name', array( self::class, 'render_author' ), 10, 2 );
		add_filter( 'render_block_core/group', array( self::class, 'render_group' ), 10, 2 );
		add_filter( 'render_block_core/post-title', array( self::class, 'render_title' ), 10, 3 );
	}

	/**
	 * Einstellungen im Bereich `layout` (gehören zum Design wie die übrigen Layout-Werte).
	 *
	 * @param Kernel $kernel Kernel.
	 */
	public static function register_settings( Kernel $kernel ): void {
		$registry = $kernel->registry;
		if ( ! $registry->has_section( Layout::SECTION ) ) {
			return;
		}
		$bool = static fn( string $label, string $help, bool $fallback, array $keywords ): array => array(
			'type'     => 'boolean',
			'default'  => $fallback,
			'label'    => $label,
			'help'     => $help,
			'mode'     => 'beginner',
			'keywords' => $keywords,
		);
		$registry->register(
			Layout::SECTION,
			'blog_layout',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Layout of the post overview', 'wir-mittendrin' ),
				'help'     => __( 'Applies to the news page, categories, tags, the archive and the search results.', 'wir-mittendrin' ),
				'mode'     => 'beginner',
				'keywords' => array( 'blog', 'news', 'cards', 'list', 'magazine' ),
				'schema'   => array( 'enum' => array_merge( array( '' ), self::LAYOUTS ) ),
			)
		);
		$defs = array(
			'blog_filter'  => $bool( __( 'Show categories as a filter above the posts', 'wir-mittendrin' ), __( 'A row of links to the categories; works without JavaScript.', 'wir-mittendrin' ), false, array( 'filter', 'categories', 'topics' ) ),
			'blog_author'  => $bool( __( 'Show the author of a post', 'wir-mittendrin' ), __( 'The name appears next to the date. Many clubs leave it out.', 'wir-mittendrin' ), false, array( 'author', 'name' ) ),
			'blog_related' => $bool( __( 'Show related posts below a post', 'wir-mittendrin' ), __( 'Up to three posts from the same category.', 'wir-mittendrin' ), true, array( 'related', 'similar', 'more posts' ) ),
			'blog_latest'  => $bool( __( 'Show the latest posts below a post', 'wir-mittendrin' ), __( 'The three most recent posts, without the current one.', 'wir-mittendrin' ), false, array( 'latest', 'recent', 'news' ) ),
		);
		foreach ( $defs as $key => $args ) {
			$registry->register( Layout::SECTION, $key, $args );
		}
	}

	/**
	 * Wirksame Werte.
	 *
	 * @return array{blog_layout: string, blog_filter: bool, blog_author: bool, blog_related: bool, blog_latest: bool}
	 */
	public static function settings(): array {
		$values = Layout::settings();
		$layout = (string) ( $values['blog_layout'] ?? '' );
		return array(
			'blog_layout'  => in_array( $layout, self::LAYOUTS, true ) ? $layout : 'karten',
			'blog_filter'  => (bool) ( $values['blog_filter'] ?? false ),
			'blog_author'  => (bool) ( $values['blog_author'] ?? false ),
			'blog_related' => (bool) ( $values['blog_related'] ?? true ),
			'blog_latest'  => (bool) ( $values['blog_latest'] ?? false ),
		);
	}

	/**
	 * Zeigt die Startseite die neuesten Beiträge, gilt `home.html` (Beitragsübersicht) statt
	 * `front-page.html`, das für eine eigene Startseite ohne Seitentitel gedacht ist.
	 *
	 * @param string[] $templates Kandidaten.
	 * @return string[]
	 */
	public static function front_page_hierarchy( array $templates ): array {
		if ( 'page' === get_option( 'show_on_front' ) ) {
			return $templates;
		}
		return array_values( array_filter( $templates, static fn( string $t ): bool => ! str_starts_with( $t, 'front-page' ) ) );
	}

	/**
	 * Darstellung der Übersicht als Klasse am `<body>`.
	 *
	 * @param string[] $classes Klassen.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		$classes[] = 'vw-blog-' . self::settings()['blog_layout'];
		return $classes;
	}

	/**
	 * Abfragen 91 (ähnliche) und 92 (neueste) am aktuellen Beitrag ausrichten.
	 *
	 * @param array<string,mixed> $query Abfrage.
	 * @param \WP_Block           $block Block (post-template).
	 * @return array<string,mixed>
	 */
	public static function query_vars( array $query, $block ): array {
		$id = (int) ( $block->context['queryId'] ?? 0 );
		if ( ! in_array( $id, array( self::QUERY_RELATED, self::QUERY_LATEST ), true ) ) {
			return $query;
		}
		$current                      = (int) get_queried_object_id();
		$query['post__not_in']        = $current ? array( $current ) : array();
		$query['ignore_sticky_posts'] = true;
		$query['no_found_rows']       = true;
		if ( self::QUERY_RELATED === $id ) {
			$cats = $current ? wp_get_post_categories( $current ) : array();
			// Ohne Kategorie keine „ähnlichen“ Beiträge (Abschnitt entfällt).
			$query['category__in'] = array() !== $cats ? $cats : array( 0 );
		}
		return $query;
	}

	/**
	 * Abschnitte unter dem Beitrag: abgeschaltet oder ohne Treffer nicht ausgeben.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render_query( string $content, array $block ): string {
		$id = (int) ( $block['attrs']['queryId'] ?? 0 );
		if ( self::QUERY_RELATED !== $id && self::QUERY_LATEST !== $id ) {
			return $content;
		}
		$settings = self::settings();
		$enabled  = self::QUERY_RELATED === $id ? $settings['blog_related'] : $settings['blog_latest'];
		if ( ! $enabled || ! is_singular( 'post' ) || ! str_contains( $content, 'wp-block-post ' ) ) {
			return '';
		}
		return $content;
	}

	/**
	 * Autorenname nur, wenn eingeschaltet (A19.08).
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render_author( string $content, array $block ): string {
		if ( str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'vw-post-author' ) && ! self::settings()['blog_author'] ) {
			return '';
		}
		return $content;
	}

	/**
	 * Kategorien-Filter über der Übersicht (A19.14) und Name der Beitragsnavigation.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render_group( string $content, array $block ): string {
		$class = (string) ( $block['attrs']['className'] ?? '' );
		if ( str_contains( $class, 'vw-blog-filter' ) ) {
			return self::settings()['blog_filter'] && ! is_search() ? $content : '';
		}
		if ( str_contains( $class, 'vw-post-nav' ) ) {
			if ( ! str_contains( $content, '<a ' ) ) {
				return '';
			}
			$tags = new \WP_HTML_Tag_Processor( $content );
			if ( $tags->next_tag( array( 'tag_name' => 'nav' ) ) ) {
				$tags->set_attribute( 'aria-label', __( 'More posts', 'wir-mittendrin' ) );
				return $tags->get_updated_html();
			}
		}
		return $content;
	}

	/**
	 * Hervorgehobene Beiträge (A19.09): Hinweis über dem Titel in Übersichten.
	 *
	 * @param string              $content  HTML.
	 * @param array<string,mixed> $block    Block.
	 * @param \WP_Block|null      $instance Instanz.
	 */
	public static function render_title( string $content, array $block, $instance = null ): string {
		$id = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
		// Nur in Übersichten: der Titel des gerade angezeigten Beitrags selbst bleibt ohne Hinweis.
		if ( ! $id || '' === $content || (int) get_queried_object_id() === $id || ! is_sticky( $id ) ) {
			return $content;
		}
		return '<p class="vw-sticky-badge">' . esc_html__( 'Highlighted', 'wir-mittendrin' ) . '</p>' . $content;
	}
}
