<?php
/**
 * Medien im Frontend (A14): Galerievarianten zugänglich machen.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Die waagerechte Galerie ist ein scrollbarer Bereich: per Tastatur erreichbar und benannt
 * (WCAG 2.1.1; axe „scrollable-region-focusable“).
 */
final class Media {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'render_block_core/gallery', array( self::class, 'gallery' ), 10, 2 );
	}

	/**
	 * Waagerechte Galerie: Fokus und Name.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function gallery( string $content, array $block ): string {
		$class = (string) ( $block['attrs']['className'] ?? '' );
		if ( ! str_contains( $class, 'is-style-waagerecht' ) ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag( array( 'tag_name' => 'figure' ) ) ) {
			return $content;
		}
		$tags->set_attribute( 'tabindex', '0' );
		$tags->set_attribute( 'role', 'region' );
		$tags->set_attribute( 'aria-label', __( 'Image gallery – scroll sideways for more images', 'wir-mittendrin' ) );
		return $tags->get_updated_html();
	}
}
