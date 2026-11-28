<?php
/**
 * Verwendungsindex für die Vererbungsanzeige (Spike S4, ADR-019).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Editor;

defined( 'ABSPATH' ) || exit;

/**
 * Zählt beim Speichern, welche Blöcke, Block-Styles und individuellen
 * Überschreibungen ein Inhalt verwendet (Post-Meta `_wir_mittendrin_usage`).
 * Globale Einstellungsseiten können damit anzeigen, welche Elemente von einer
 * Änderung betroffen sind („betrifft 34 Karten auf 9 Seiten, 3 Ausnahmen“).
 */
final class UsageIndex {

	public const META      = '_wir_mittendrin_usage';
	public const TRANSIENT = 'wir_mittendrin_usage_summary';

	/**
	 * Überschreibbare Eigenschaften: Pfad im Block-Attribut => Kennung.
	 *
	 * @var array<string,string>
	 */
	public const OVERRIDES = array(
		'backgroundColor'              => 'background',
		'style.color.background'       => 'background',
		'textColor'                    => 'text',
		'style.color.text'             => 'text',
		'fontSize'                     => 'fontSize',
		'style.typography.fontSize'    => 'fontSize',
		'style.spacing.padding'        => 'padding',
		'style.spacing.margin'         => 'margin',
		'style.border.radius'          => 'radius',
		'style.border.width'           => 'border',
		'style.border.color'           => 'border',
		'borderColor'                  => 'border',
		'style.shadow'                 => 'shadow',
		'style.dimensions.aspectRatio' => 'aspectRatio',
		'aspectRatio'                  => 'aspectRatio',
	);

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_action( 'save_post', array( self::class, 'on_save' ), 20, 2 );
		add_action( 'deleted_post', array( self::class, 'flush' ) );
	}

	/**
	 * Index beim Speichern aktualisieren.
	 *
	 * @param int      $post_id Beitrag.
	 * @param \WP_Post $post    Beitrag.
	 */
	public static function on_save( int $post_id, $post ): void {
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! $post instanceof \WP_Post ) {
			return;
		}
		if ( ! has_blocks( $post->post_content ) ) {
			delete_post_meta( $post_id, self::META );
			self::flush();
			return;
		}
		update_post_meta( $post_id, self::META, self::analyse( $post->post_content ) );
		self::flush();
	}

	/**
	 * Analysiert Block-Markup.
	 *
	 * @param string $content Inhalt.
	 * @return array{blocks: array<string,int>, styles: array<string,int>, overrides: array<string,array<string,int>>, style_overrides?: array<string,array<string,int>>}
	 */
	public static function analyse( string $content ): array {
		$usage = array(
			'blocks'    => array(),
			'styles'    => array(),
			'overrides' => array(),
		);
		self::walk( parse_blocks( $content ), $usage );
		ksort( $usage['blocks'] );
		ksort( $usage['styles'] );
		ksort( $usage['overrides'] );
		return $usage;
	}

	/**
	 * Individuell überschriebene Eigenschaften eines Blocks.
	 *
	 * @param array<string,mixed> $attrs Attribute.
	 * @return string[] Kennungen (z. B. background, padding).
	 */
	public static function overrides( array $attrs ): array {
		$found = array();
		foreach ( self::OVERRIDES as $path => $id ) {
			$value = $attrs;
			foreach ( explode( '.', $path ) as $segment ) {
				if ( ! is_array( $value ) || ! array_key_exists( $segment, $value ) ) {
					$value = null;
					break;
				}
				$value = $value[ $segment ];
			}
			if ( null !== $value && '' !== $value && array() !== $value ) {
				$found[ $id ] = true;
			}
		}
		return array_keys( $found );
	}

	/**
	 * Zusammenfassung über alle Inhalte (zwischengespeichert).
	 *
	 * @return array{blocks: array<string,array{count:int,posts:int}>, styles: array<string,array{count:int,posts:int}>, overrides: array<string,array<string,int>>}
	 */
	public static function summary(): array {
		$cached = get_transient( self::TRANSIENT );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$summary = array(
			'blocks'    => array(),
			'styles'    => array(),
			'overrides' => array(),
		);
		$ids     = get_posts(
			array(
				'post_type'      => 'any',
				'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
				'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- einmalige Aggregation, Ergebnis zwischengespeichert.
				'fields'         => 'ids',
				'posts_per_page' => -1,
				'no_found_rows'  => true,
			)
		);
		foreach ( $ids as $id ) {
			$usage = self::for_post( (int) $id );
			if ( ! is_array( $usage ) ) {
				continue;
			}
			foreach ( array( 'blocks', 'styles' ) as $group ) {
				foreach ( (array) ( $usage[ $group ] ?? array() ) as $name => $count ) {
					$summary[ $group ][ $name ]['count'] = ( $summary[ $group ][ $name ]['count'] ?? 0 ) + (int) $count;
					$summary[ $group ][ $name ]['posts'] = ( $summary[ $group ][ $name ]['posts'] ?? 0 ) + 1;
				}
			}
			foreach ( (array) ( $usage['overrides'] ?? array() ) as $name => $props ) {
				foreach ( (array) $props as $prop => $count ) {
					$summary['overrides'][ $name ][ $prop ] = ( $summary['overrides'][ $name ][ $prop ] ?? 0 ) + (int) $count;
				}
			}
		}
		set_transient( self::TRANSIENT, $summary, DAY_IN_SECONDS );
		return $summary;
	}

	/**
	 * Gespeicherte Verwendung eines Beitrags.
	 *
	 * @param int $post_id Beitrag.
	 * @return array<string,mixed>|null
	 */
	public static function for_post( int $post_id ): ?array {
		$usage = get_post_meta( $post_id, self::META, true );
		return is_array( $usage ) ? $usage : null;
	}

	/**
	 * Beiträge, in denen ein Blockstil (z. B. „core/group/karte-rahmen“) individuell
	 * überschrieben wird.
	 *
	 * @param string $style Block/Stil.
	 * @return array<int,array<string,int>> Beitrags-ID => Eigenschaft => Anzahl.
	 */
	public static function posts_overriding_style( string $style ): array {
		$result = array();
		$ids    = get_posts(
			array(
				'post_type'      => 'any',
				'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
				'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- nur in der Verwaltung, begrenzte Anzahl.
				'fields'         => 'ids',
				'posts_per_page' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Obergrenze für die Verwaltungsanzeige.
				'no_found_rows'  => true,
			)
		);
		foreach ( $ids as $id ) {
			$usage = self::for_post( (int) $id );
			$props = $usage['style_overrides'][ $style ] ?? null;
			if ( is_array( $props ) && array() !== $props ) {
				$result[ (int) $id ] = array_map( 'intval', $props );
			}
		}
		return $result;
	}

	/**
	 * Zwischenspeicher leeren.
	 */
	public static function flush(): void {
		delete_transient( self::TRANSIENT );
	}

	/**
	 * Rekursiv durch Blöcke laufen.
	 *
	 * @param array<int,array<string,mixed>>    $blocks Blöcke.
	 * @param array<string,array<string,mixed>> $usage  Ergebnis (per Referenz).
	 */
	private static function walk( array $blocks, array &$usage ): void {
		foreach ( $blocks as $block ) {
			$name = $block['blockName'] ?? null;
			if ( is_string( $name ) ) {
				$attrs                    = is_array( $block['attrs'] ?? null ) ? $block['attrs'] : array();
				$usage['blocks'][ $name ] = ( $usage['blocks'][ $name ] ?? 0 ) + 1;
				$classes                  = isset( $attrs['className'] ) ? preg_split( '/\s+/', (string) $attrs['className'] ) : array();
				foreach ( (array) $classes as $class ) {
					if ( str_starts_with( (string) $class, 'is-style-' ) ) {
						$style                     = $name . '/' . substr( (string) $class, 9 );
						$usage['styles'][ $style ] = ( $usage['styles'][ $style ] ?? 0 ) + 1;
					}
				}
				$block_styles = array_values(
					array_filter(
						array_map( static fn( $c ) => str_starts_with( (string) $c, 'is-style-' ) ? $name . '/' . substr( (string) $c, 9 ) : '', (array) $classes )
					)
				);
				foreach ( self::overrides( $attrs ) as $prop ) {
					$usage['overrides'][ $name ][ $prop ] = ( $usage['overrides'][ $name ][ $prop ] ?? 0 ) + 1;
					// Überschreibungen je Stil (z. B. Kartenstil), für die Vererbungsanzeige der Verwaltung.
					foreach ( $block_styles as $style ) {
						$usage['style_overrides'][ $style ][ $prop ] = ( $usage['style_overrides'][ $style ][ $prop ] ?? 0 ) + 1;
					}
				}
			}//end if
			if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
				self::walk( $block['innerBlocks'], $usage );
			}
		}//end foreach
	}
}
