<?php
/**
 * Modul Partner, Sponsoren und Unterstützer (A22).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Partners;

use WirMittendrin\Core\Modules\Content;
use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Partner mit Logo (Beitragsbild), Beschreibung, Webseite (Verlinkung abschaltbar), Kategorie,
 * Reihenfolge und Hervorhebung. Partner haben keine eigenen Detailseiten; ihre Seite ist die
 * Übersicht (A22.12). Logos werden in Rastern und Karussells optisch angeglichen (A22.14).
 */
final class Module implements ModuleInterface {

	public const TYPE     = 'vw_partner';
	public const CATEGORY = 'vw_partner_category';

	/**
	 * Inhaltstypen.
	 *
	 * @return list<string>
	 */
	public static function post_types(): array {
		return array( self::TYPE );
	}

	/**
	 * Blöcke.
	 *
	 * @return list<string>
	 */
	public static function blocks(): array {
		return array();
	}

	/**
	 * Start.
	 */
	public static function boot(): void {
		Content::register_type(
			self::TYPE,
			array(
				'labels'              => array(
					'name'                   => __( 'Partners', 'wir-mittendrin-core' ),
					'singular_name'          => __( 'Partner', 'wir-mittendrin-core' ),
					'add_new'                => __( 'Add partner', 'wir-mittendrin-core' ),
					'add_new_item'           => __( 'Add partner', 'wir-mittendrin-core' ),
					'edit_item'              => __( 'Edit partner', 'wir-mittendrin-core' ),
					'new_item'               => __( 'New partner', 'wir-mittendrin-core' ),
					'search_items'           => __( 'Search partners', 'wir-mittendrin-core' ),
					'not_found'              => __( 'No partners yet.', 'wir-mittendrin-core' ),
					'not_found_in_trash'     => __( 'No partners in the trash.', 'wir-mittendrin-core' ),
					'all_items'              => __( 'All partners', 'wir-mittendrin-core' ),
					'item_published'         => __( 'Partner published.', 'wir-mittendrin-core' ),
					'item_updated'           => __( 'Partner updated.', 'wir-mittendrin-core' ),
					'item_reverted_to_draft' => __( 'Partner reverted to draft.', 'wir-mittendrin-core' ),
					'item_scheduled'         => __( 'Partner scheduled.', 'wir-mittendrin-core' ),
					'archives'               => __( 'Partners and sponsors', 'wir-mittendrin-core' ),
					'menu_name'              => __( 'Partners', 'wir-mittendrin-core' ),
					'featured_image'         => __( 'Logo', 'wir-mittendrin-core' ),
					'set_featured_image'     => __( 'Set logo', 'wir-mittendrin-core' ),
				),
				'menu_icon'           => 'dashicons-awards',
				'has_archive'         => Content::slug( 'partners', 'URL slug of the partner overview' ),
				'exclude_from_search' => true,
				'rewrite'             => array(
					'slug'       => Content::slug( 'partners', 'URL slug of the partner overview' ),
					'with_front' => false,
				),
				'template'            => array(
					array( 'core/paragraph', array( 'placeholder' => __( 'Optional: a short description of the partner and how they support you.', 'wir-mittendrin-core' ) ) ),
				),
				'menu_position'       => 9,
			)
		);
		Content::register_taxonomy(
			self::CATEGORY,
			self::TYPE,
			array(
				'labels'  => array(
					'name'          => __( 'Partner categories', 'wir-mittendrin-core' ),
					'singular_name' => __( 'Partner category', 'wir-mittendrin-core' ),
					'menu_name'     => __( 'Categories', 'wir-mittendrin-core' ),
				),
				'rewrite' => array(
					'slug'       => Content::slug( 'partner-category', 'URL slug' ),
					'with_front' => false,
				),
			)
		);
		$meta = array(
			'wm_url'          => array(
				'type'   => 'string',
				'format' => 'uri',
			),
			'wm_link_enabled' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'wm_featured'     => array( 'type' => 'boolean' ),
		);
		foreach ( $meta as $key => $schema ) {
			Content::register_meta( self::TYPE, $key, $schema );
		}
		add_action( 'template_redirect', array( self::class, 'redirect_single' ) );
		add_filter( 'render_block_core/post-featured-image', array( self::class, 'logo_link' ), 10, 3 );
		add_filter( 'wp_sitemaps_post_types', array( self::class, 'sitemap' ) );
		add_action( 'pre_get_posts', array( self::class, 'archive_order' ) );
	}

	/**
	 * Webseite eines Partners (leer, wenn nicht verlinkt).
	 *
	 * @param int $post_id Partner.
	 */
	public static function link( int $post_id ): string {
		$url = (string) get_post_meta( $post_id, 'wm_url', true );
		return '' !== $url && (bool) get_post_meta( $post_id, 'wm_link_enabled', true ) ? $url : '';
	}

	/**
	 * Einzelseiten führen zur Übersicht.
	 */
	public static function redirect_single(): void {
		if ( is_singular( self::TYPE ) && ! is_preview() ) {
			wp_safe_redirect( (string) get_post_type_archive_link( self::TYPE ), 301 );
			exit;
		}
	}

	/**
	 * Logo eines Partners verlinkt auf dessen Webseite statt auf eine Einzelseite.
	 *
	 * @param string              $content  HTML.
	 * @param array<string,mixed> $block    Block.
	 * @param \WP_Block           $instance Instanz.
	 */
	public static function logo_link( string $content, array $block, \WP_Block $instance ): string {
		unset( $block );
		$post_id = (int) ( $instance->context['postId'] ?? 0 );
		if ( ! $post_id || self::TYPE !== get_post_type( $post_id ) || '' === $content ) {
			return $content;
		}
		$url  = self::link( $post_id );
		$name = get_the_title( $post_id );
		$html = (string) preg_replace( '#<a\b[^>]*>(.*?)</a>#s', '$1', $content );
		$tags = new \WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag( array( 'tag_name' => 'img' ) ) ) {
			$tags->set_attribute( 'alt', '' !== $url ? '' : $name );
			$html = $tags->get_updated_html();
		}
		if ( '' === $url ) {
			return $html;
		}
		/* translators: %s: Name des Partners. */
		$label = sprintf( __( 'Website of %s', 'wir-mittendrin-core' ), $name );
		return (string) preg_replace( '#(<img\b[^>]*>)#', '<a href="' . esc_url( $url ) . '" rel="noopener" aria-label="' . esc_attr( $label ) . '">$1</a>', $html, 1 );
	}

	/**
	 * Keine Einzelseiten in der Sitemap.
	 *
	 * @param array<string,\WP_Post_Type> $types Typen.
	 * @return array<string,\WP_Post_Type>
	 */
	public static function sitemap( array $types ): array {
		unset( $types[ self::TYPE ] );
		return $types;
	}

	/**
	 * Übersicht nach Reihenfolge, dann Name.
	 *
	 * @param \WP_Query $query Abfrage.
	 */
	public static function archive_order( \WP_Query $query ): void {
		if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( self::TYPE ) || $query->is_tax( self::CATEGORY ) ) ) {
			$query->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				)
			);
			$query->set( 'posts_per_page', 100 );
		}
	}
}
