<?php
/**
 * Fassungen in Einfacher und Leichter Sprache (Ergänzung W07, ADR-035, Konzept §11).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Eine Seite kann auf ihre Fassung in Einfacher und in Leichter Sprache verweisen (Seiten-Meta,
 * gepflegt im Editor wie das SEO-Feld). Die Fassung kennt ihre Ausgangsseite über eine Abfrage.
 * Die Zuordnung liegt im Plugin, damit sie einen Theme-Wechsel übersteht (A03.37); das Theme
 * bekommt die Links über den Filter `wir_mittendrin_language_versions`.
 *
 * Nichts vortäuschen (W07.06): Es zählen nur veröffentlichte Seiten. Fassungen schreiben
 * Menschen; nichts wird automatisch vereinfacht (W07.09).
 */
final class LanguageVersions {

	public const META_SIMPLE = 'wm_simple_language_page';
	public const META_EASY   = 'wm_easy_language_page';

	/** Post-Typen mit Fassungen. */
	public const POST_TYPES = array( 'page' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_meta' ), 20 );
		add_filter( 'wir_mittendrin_language_versions', array( self::class, 'filter' ), 10, 2 );
		add_filter( 'the_content', array( self::class, 'prepend_original' ), 20 );
		add_filter( 'wir_mittendrin_language_versions_count', array( self::class, 'count' ) );
	}

	/**
	 * Zahl der Seiten mit zugeordneter Fassung (für den Hinweis in der Übersicht).
	 *
	 * @param int $count Bisheriger Wert.
	 */
	public static function count( $count = 0 ): int {
		$ids = get_posts(
			array(
				'post_type'     => self::POST_TYPES,
				'post_status'   => 'publish',
				'numberposts'   => 1,
				'fields'        => 'ids',
				'no_found_rows' => true,
				'meta_query'    => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- nur in der Übersicht.
					'relation' => 'OR',
					array(
						'key'     => self::META_SIMPLE,
						'value'   => 0,
						'compare' => '>',
						'type'    => 'NUMERIC',
					),
					array(
						'key'     => self::META_EASY,
						'value'   => 0,
						'compare' => '>',
						'type'    => 'NUMERIC',
					),
				),
			)
		);
		return (int) $count + count( $ids );
	}

	/**
	 * Auf einer Fassung steht der Weg zurück immer am Anfang – auch ohne Werkzeugleiste und ohne
	 * den Block (W07.08). Steht der Block schon im Inhalt, bleibt es bei ihm.
	 *
	 * @param string $content Inhalt.
	 */
	public static function prepend_original( $content ): string {
		$content = (string) $content;
		if ( ! is_singular( self::POST_TYPES ) || ! in_the_loop() || ! is_main_query() || str_contains( $content, 'wm-original-version' ) ) {
			return $content;
		}
		$link = self::render_original( array() );
		return '' === $link ? $content : $link . $content;
	}

	/**
	 * Seiten-Meta (Seiten-ID der Fassung, 0 = keine).
	 */
	public static function register_meta(): void {
		foreach ( self::POST_TYPES as $type ) {
			foreach ( array( self::META_SIMPLE, self::META_EASY ) as $key ) {
				register_post_meta(
					$type,
					$key,
					array(
						'type'              => 'integer',
						'single'            => true,
						'default'           => 0,
						'show_in_rest'      => true,
						'revisions_enabled' => post_type_supports( $type, 'revisions' ),
						'sanitize_callback' => static fn( $value ): int => max( 0, (int) $value ),
						'auth_callback'     => static fn( $allowed, $meta_key, $post_id ): bool => current_user_can( 'edit_post', (int) $post_id ),
					)
				);
			}
		}
	}

	/**
	 * Adresse einer Seite, wenn sie veröffentlicht ist.
	 *
	 * @param int $id Seiten-ID.
	 */
	public static function published_url( int $id ): ?string {
		if ( $id <= 0 || 'publish' !== get_post_status( $id ) || ! in_array( get_post_type( $id ), self::POST_TYPES, true ) ) {
			return null;
		}
		$url = get_permalink( $id );
		return is_string( $url ) ? $url : null;
	}

	/**
	 * Fassungen einer Seite und – auf einer Fassung – ihre Ausgangsseite.
	 *
	 * @param int $post_id Seite.
	 * @return array{simple:?string,easy:?string,original:?string}
	 */
	public static function versions( int $post_id ): array {
		$out = array(
			'simple'   => null,
			'easy'     => null,
			'original' => null,
		);
		if ( $post_id <= 0 || ! in_array( get_post_type( $post_id ), self::POST_TYPES, true ) ) {
			return $out;
		}
		$simple = (int) get_post_meta( $post_id, self::META_SIMPLE, true );
		$easy   = (int) get_post_meta( $post_id, self::META_EASY, true );
		if ( $simple !== $post_id ) {
			$out['simple'] = self::published_url( $simple );
		}
		if ( $easy !== $post_id ) {
			$out['easy'] = self::published_url( $easy );
		}
		$original = self::original_of( $post_id );
		if ( null !== $original ) {
			$out['original'] = self::published_url( $original );
		}
		return $out;
	}

	/**
	 * Ausgangsseite einer Fassung (veröffentlicht), sonst null. Zwischengespeichert, bis sich
	 * Beiträge ändern (`last_changed` der Gruppe `posts`).
	 *
	 * @param int $post_id Fassung.
	 */
	public static function original_of( int $post_id ): ?int {
		if ( $post_id <= 0 ) {
			return null;
		}
		$key   = 'wm_lv_original_' . $post_id . '_' . wp_cache_get_last_changed( 'posts' );
		$found = wp_cache_get( $key, 'wir-mittendrin' );
		if ( false === $found ) {
			$ids   = get_posts(
				array(
					'post_type'              => self::POST_TYPES,
					'post_status'            => 'publish',
					'numberposts'            => 1,
					'fields'                 => 'ids',
					'orderby'                => 'ID',
					'order'                  => 'ASC',
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
					'suppress_filters'       => false,
					'post__not_in'           => array( $post_id ),
					'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- selten, zwischengespeichert.
						'relation' => 'OR',
						array(
							'key'   => self::META_SIMPLE,
							'value' => $post_id,
							'type'  => 'NUMERIC',
						),
						array(
							'key'   => self::META_EASY,
							'value' => $post_id,
							'type'  => 'NUMERIC',
						),
					),
				)
			);
			$found = array() === $ids ? 0 : (int) $ids[0];
			wp_cache_set( $key, $found, 'wir-mittendrin', HOUR_IN_SECONDS );
		}//end if
		return (int) $found > 0 ? (int) $found : null;
	}

	/**
	 * Filter `wir_mittendrin_language_versions` (Schnittstelle zum Theme, Konzept §2).
	 *
	 * @param array<string,?string> $versions Bisherige Werte.
	 * @param int                   $post_id  Aktuelle Seite (0 = keine Einzelseite).
	 * @return array<string,?string>
	 */
	public static function filter( $versions, $post_id = 0 ): array {
		$versions = is_array( $versions ) ? $versions : array();
		return array_merge( $versions, array_filter( self::versions( (int) $post_id ), static fn( $v ): bool => null !== $v ) );
	}

	/**
	 * Block „Zur ausführlichen Fassung“: Weg zurück auch ohne Werkzeugleiste (Konzept §11).
	 * Gibt nichts aus, wenn die Seite keine Fassung einer anderen Seite ist.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 * @param string              $content    Inhalt.
	 * @param \WP_Block|null      $block      Block.
	 */
	public static function render_original( array $attributes, string $content = '', $block = null ): string {
		unset( $content );
		$post_id = $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_queried_object_id();
		$id      = self::original_of( $post_id );
		$url     = null === $id ? null : self::published_url( $id );
		if ( null === $url ) {
			return '';
		}
		$label = trim( (string) ( $attributes['label'] ?? '' ) );
		if ( '' === $label ) {
			$label = __( 'To the full version', 'wir-mittendrin-core' );
		}
		return sprintf(
			'<p %1$s><a href="%2$s">%3$s</a></p>',
			$block instanceof \WP_Block ? get_block_wrapper_attributes( array( 'class' => 'wm-original-version' ) ) : 'class="wm-original-version"',
			esc_url( $url ),
			esc_html( $label )
		);
	}
}
