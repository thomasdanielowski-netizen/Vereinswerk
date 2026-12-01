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
		add_filter( 'render_block_core/cover', array( self::class, 'cover' ) );
		add_filter( 'wp_omit_loading_attr_threshold', array( self::class, 'lazy_threshold' ) );
		// Hohe Ladepriorität nur im ersten Abschnitt (P-6, Freigabe 20). `do_blocks` läuft auf
		// `the_content` mit Priorität 9, `wp_filter_content_tags` (vergibt die Priorität) mit 12.
		add_filter( 'the_content', array( self::class, 'content_start' ), 1 );
		add_filter( 'the_content', array( self::class, 'content_end' ), 11 );
		add_filter( 'render_block_data', array( self::class, 'count_section' ), 10, 3 );
		add_filter( 'render_block', array( self::class, 'later_section' ), 10, 2 );
		add_filter( 'the_content', array( self::class, 'drop_later_priority' ), 13 );
		// Kartenbilder in Listen: nur das erste sofort (Freigabe 21, Teil).
		add_filter( 'render_block_data', array( self::class, 'count_card' ) );
		add_filter( 'render_block_core/post-featured-image', array( self::class, 'later_card' ) );
		add_filter( 'render_block_core/post-template', array( self::class, 'end_cards' ) );
	}

	/**
	 * Beitragsbilder der aktuellen Abfrage-Schleife (`core/post-template`), gezählt beim Rendern;
	 * -1 außerhalb einer Schleife.
	 *
	 * @var int
	 */
	private static int $cards = -1;

	/**
	 * Beginn einer Abfrage-Schleife (`core/post-template`): Zählung der Beitragsbilder beginnt.
	 *
	 * @param array<string, mixed> $block Geparster Block.
	 * @return array<string, mixed>
	 */
	public static function count_card( $block ) {
		if ( is_array( $block ) && 'core/post-template' === ( $block['blockName'] ?? '' ) ) {
			self::$cards = 0;
		}
		return $block;
	}

	/**
	 * Ende einer Abfrage-Schleife: Beitragsbilder außerhalb (z. B. auf Einzelseiten) bleiben
	 * unverändert.
	 *
	 * @param string $content HTML (unverändert).
	 * @return string
	 */
	public static function end_cards( $content ) {
		self::$cards = -1;
		return $content;
	}

	/**
	 * Kartenbilder auf Listen (Freigabe 21, Teil): Nur das erste Beitragsbild einer Abfrage-Schleife
	 * lädt sofort. Alle weiteren laden bei Bedarf und ohne hohe Priorität. WordPress lädt sonst die
	 * ersten drei Bilder sofort; auf dem Smartphone teilt sich das Bild der ersten Karte die Leitung
	 * mit den beiden anderen (Projektlisten mobil: LCP 2,9–3,2 s, Phase 8-1).
	 *
	 * @param string $content HTML des Blocks.
	 * @return string
	 */
	public static function later_card( $content ) {
		if ( self::$cards < 0 || ! is_string( $content ) || false === stripos( $content, '<img' ) ) {
			return $content;
		}
		++self::$cards;
		if ( is_admin() || self::$cards < 2 ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		while ( $tags->next_tag( array( 'tag_name' => 'IMG' ) ) ) {
			$tags->set_attribute( 'loading', 'lazy' );
			if ( 'high' === $tags->get_attribute( 'fetchpriority' ) ) {
				$tags->remove_attribute( 'fetchpriority' );
			}
		}
		return $tags->get_updated_html();
	}

	/**
	 * Zähler der Abschnitte je Aufruf von `the_content` (verschachtelte Aufrufe als Stapel).
	 *
	 * @var int[]
	 */
	private static array $sections = array();

	/**
	 * Beginn eines Seiteninhalts: neuer Zähler.
	 *
	 * @param mixed $content Inhalt (unverändert).
	 * @return mixed
	 */
	public static function content_start( $content ) {
		self::$sections[] = 0;
		return $content;
	}

	/**
	 * Ende der Blockausgabe des Seiteninhalts.
	 *
	 * @param mixed $content Inhalt (unverändert).
	 * @return mixed
	 */
	public static function content_end( $content ) {
		array_pop( self::$sections );
		return $content;
	}

	/**
	 * Abschnitte zählen: Blöcke der obersten Ebene im Seiteninhalt (ohne leere Zwischenräume).
	 *
	 * @param array<string, mixed> $block        Geparster Block.
	 * @param array<string, mixed> $source_block Ursprünglicher Block.
	 * @param mixed|null           $parent_block Elternblock oder null.
	 * @return array<string, mixed>
	 */
	public static function count_section( $block, $source_block = array(), $parent_block = null ) {
		if ( null !== $parent_block || array() === self::$sections || ! is_array( $block ) || empty( $block['blockName'] ) ) {
			return $block;
		}
		$last                        = array_key_last( self::$sections );
		self::$sections[ $last ]    += 1;
		$block['wm_content_section'] = self::$sections[ $last ];
		return $block;
	}

	/**
	 * Hohe Ladepriorität nur für Bilder im ersten Abschnitt des Seiteninhalts (P-6, Freigabe 20).
	 *
	 * WordPress gibt dem ersten großen Bild im Inhalt `fetchpriority="high"`, auch wenn es weit
	 * unten steht (Phase 8-3: Klarheit-Startseite mit Text-Banner, LCP 1,2 → 3,5 s). Bilder ab dem
	 * zweiten Abschnitt werden hier markiert; nachdem WordPress Priorität und Laden bei Bedarf
	 * vergeben hat, nimmt drop_later_priority() ihnen nur die hohe Priorität wieder.
	 * Nicht über `fetchpriority="auto"`: Solche Bilder zählt WordPress nicht mit und lädt dann alle
	 * folgenden Bilder sofort (Befund im CI-Lauf 46644345438).
	 *
	 * @param string               $content HTML des Blocks.
	 * @param array<string, mixed> $block   Geparster Block.
	 * @return string
	 */
	public static function later_section( $content, $block ) {
		if ( is_admin() || ! is_string( $content ) || ( $block['wm_content_section'] ?? 0 ) < 2 || false === stripos( $content, '<img' ) ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		while ( $tags->next_tag( array( 'tag_name' => 'IMG' ) ) ) {
			if ( null === $tags->get_attribute( 'fetchpriority' ) ) {
				$tags->set_attribute( 'data-wm-later', '1' );
			}
		}
		return $tags->get_updated_html();
	}

	/**
	 * Nach `wp_filter_content_tags`: markierten Bildern die hohe Priorität nehmen, Markierung
	 * entfernen. Laden bei Bedarf bleibt, wie WordPress es vergeben hat.
	 *
	 * @param mixed $content Inhalt.
	 * @return mixed
	 */
	public static function drop_later_priority( $content ) {
		if ( ! is_string( $content ) || ! str_contains( $content, 'data-wm-later' ) ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		while ( $tags->next_tag( array( 'tag_name' => 'IMG' ) ) ) {
			if ( null === $tags->get_attribute( 'data-wm-later' ) ) {
				continue;
			}
			if ( 'high' === $tags->get_attribute( 'fetchpriority' ) ) {
				$tags->remove_attribute( 'fetchpriority' );
			}
			$tags->remove_attribute( 'data-wm-later' );
		}
		return $tags->get_updated_html();
	}

	/**
	 * Steht ein Banner (Cover) als erstes Bild auf der Seite, laden alle weiteren Bilder erst bei
	 * Bedarf. WordPress lädt sonst die ersten drei Bilder im Inhalt immer sofort – auf
	 * Smartphones auch Galerien weit unter dem Banner, in voller Größe (Phase 8-3: 1,2 MB auf der
	 * Startseite der Demo). Mit `loading="lazy"` wählt der Browser über `sizes="auto"` zudem die
	 * passende Bildgröße.
	 *
	 * @param int $threshold Anzahl sofort geladener Bilder.
	 */
	public static function lazy_threshold( $threshold ): int {
		return self::$hero_done ? 0 : (int) $threshold;
	}

	/**
	 * Wurde das erste Cover-Bild der Seite schon vorgezogen?
	 *
	 * @var bool
	 */
	private static bool $hero_done = false;

	/**
	 * Cover-Bild (Banner, Entwicklungsplan §16, T-PERF-HERO-IMAGE, Phase 8-3):
	 * - Das erste Cover-Bild der Seite ist fast immer das größte sichtbare Element (LCP). Es lädt
	 *   mit `fetchpriority="high"` und nie verzögert.
	 * - Ohne `srcset` (Cover nur mit Bildadresse, z. B. aus Vorlagen oder Demos) wird es aus der
	 *   Mediathek ergänzt, damit Smartphones keine großen Bilder laden.
	 *
	 * @param string $content HTML.
	 */
	public static function cover( string $content ): string {
		if ( is_admin() || ! str_contains( $content, 'wp-block-cover__image-background' ) ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag(
			array(
				'tag_name'   => 'IMG',
				'class_name' => 'wp-block-cover__image-background',
			)
		) ) {
			return $content;
		}
		if ( ! self::$hero_done ) {
			self::$hero_done = true;
			if ( null === $tags->get_attribute( 'fetchpriority' ) ) {
				$tags->set_attribute( 'fetchpriority', 'high' );
			}
			// Nur ein Element mit hoher Priorität: WordPress vergibt sie sonst zusätzlich an das
			// nächste große Bild im Inhalt.
			wp_high_priority_element_flag( false );
			// Schwellwert neu berechnen (WordPress merkt ihn sich je Seitenaufruf), siehe lazy_threshold().
			wp_omit_loading_attr_threshold( true );
			$tags->remove_attribute( 'loading' );
		}
		$src = (string) $tags->get_attribute( 'src' );
		if ( null === $tags->get_attribute( 'srcset' ) && '' !== $src ) {
			$id = preg_match( '/\bwp-image-(\d+)\b/', (string) $tags->get_attribute( 'class' ), $m ) ? (int) $m[1] : self::attachment_id( $src );
			if ( $id > 0 ) {
				$size   = self::size_of( $id, $src );
				$srcset = $size ? wp_calculate_image_srcset( $size, $src, (array) wp_get_attachment_metadata( $id ), $id ) : false;
				if ( is_string( $srcset ) && '' !== $srcset ) {
					$tags->set_attribute( 'srcset', $srcset );
					$tags->set_attribute( 'sizes', '100vw' );
				}
			}
		}
		return $tags->get_updated_html();
	}

	/**
	 * Anhang zu einer Bildadresse (auch zu einer Zwischengröße wie `bild-1024x768.webp`).
	 *
	 * @param string $url Adresse.
	 */
	private static function attachment_id( string $url ): int {
		$id = attachment_url_to_postid( $url );
		if ( 0 === $id ) {
			$id = attachment_url_to_postid( (string) preg_replace( '/-\d+x\d+(\.[a-z0-9]+)$/i', '$1', $url ) );
		}
		return $id;
	}

	/**
	 * Breite und Höhe der verwendeten Bildgröße.
	 *
	 * @param int    $id  Anhang.
	 * @param string $src Verwendete Adresse.
	 * @return array{0:int,1:int}|null
	 */
	private static function size_of( int $id, string $src ): ?array {
		$meta = wp_get_attachment_metadata( $id );
		if ( ! is_array( $meta ) || empty( $meta['width'] ) ) {
			return null;
		}
		$file = wp_basename( (string) wp_parse_url( $src, PHP_URL_PATH ) );
		foreach ( (array) ( $meta['sizes'] ?? array() ) as $size ) {
			if ( isset( $size['file'], $size['width'], $size['height'] ) && $size['file'] === $file ) {
				return array( (int) $size['width'], (int) $size['height'] );
			}
		}
		return array( (int) $meta['width'], (int) $meta['height'] );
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
