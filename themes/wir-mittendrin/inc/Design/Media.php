<?php
/**
 * Medien im Frontend (A14): Galerievarianten zugänglich machen.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Die waagerechte Galerie und Tabellen (auf schmalen Bildschirmen, A28.07) sind scrollbare
 * Bereiche: per Tastatur erreichbar und benannt (WCAG 2.1.1; axe „scrollable-region-focusable“).
 */
final class Media {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'render_block_core/gallery', array( self::class, 'gallery' ), 10, 2 );
		add_filter( 'render_block_core/table', array( self::class, 'table' ) );
	}

	/**
	 * Tabelle: der äußere Container scrollt bei Bedarf und ist dann per Tastatur erreichbar.
	 *
	 * @param string $content HTML.
	 */
	public static function table( string $content ): string {
		if ( str_contains( $content, 'is-style-karten-mobil' ) ) {
			return self::table_cards( $content );
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag( array( 'tag_name' => 'figure' ) ) || null !== $tags->get_attribute( 'tabindex' ) ) {
			return $content;
		}
		$tags->set_attribute( 'tabindex', '0' );
		$tags->set_attribute( 'role', 'region' );
		$tags->set_attribute( 'aria-label', __( 'Table – scroll sideways on small screens', 'wir-mittendrin' ) );
		return $tags->get_updated_html();
	}

	/**
	 * Stil „Auf Smartphones als Karten“ (Freigabe 15): jede Datenzelle bekommt die Überschrift
	 * ihrer Spalte als `data-label`; das CSS zeigt sie unter 600 px vor dem Wert. Die Tabelle
	 * bleibt eine Tabelle (Screenreader lesen weiter die Spaltenköpfe); ohne Kopfzeile bleibt
	 * alles unverändert.
	 *
	 * @param string $content HTML.
	 */
	public static function table_cards( string $content ): string {
		if ( ! preg_match( '#<thead[^>]*>(.*?)</thead>#is', $content, $head ) ) {
			return $content;
		}
		preg_match_all( '#<th\b[^>]*>(.*?)</th>#is', $head[1], $cells );
		$labels = array_map(
			static fn( string $cell ): string => trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $cell ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) ),
			$cells[1]
		);
		if ( array() === array_filter( $labels ) ) {
			return $content;
		}
		$tags    = new \WP_HTML_Tag_Processor( $content );
		$in_body = false;
		$column  = 0;
		while ( $tags->next_tag( array( 'tag_closers' => 'visit' ) ) ) {
			$name = $tags->get_tag();
			if ( 'TBODY' === $name || 'TFOOT' === $name ) {
				$in_body = ! $tags->is_tag_closer();
			} elseif ( 'TR' === $name && ! $tags->is_tag_closer() ) {
				$column = 0;
			} elseif ( $in_body && ! $tags->is_tag_closer() && ( 'TD' === $name || 'TH' === $name ) ) {
				$label = $labels[ $column ] ?? '';
				if ( 'TD' === $name && '' !== $label ) {
					$tags->set_attribute( 'data-label', $label );
				}
				$column += max( 1, (int) $tags->get_attribute( 'colspan' ) );
			}
		}
		return $tags->get_updated_html();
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
