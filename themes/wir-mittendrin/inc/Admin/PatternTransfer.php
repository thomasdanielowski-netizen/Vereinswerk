<?php
/**
 * Export und Import eigener Muster (A36.03): native `wp_block`-Beiträge.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Eigene Muster übertragen. Importiert wird immer als neues Muster – vorhandene werden
 * nie überschrieben (A36.09). Inhalte laufen durch `wp_kses_post` und müssen Blöcke
 * enthalten; Skripte und unbekannte Attribute bleiben draußen (A36.12).
 */
final class PatternTransfer {

	public const MAX_PATTERNS = 200;

	/**
	 * Veröffentlichte eigene Muster.
	 *
	 * @return array<int,array{title:string,content:string,sync:string,categories:string[]}>
	 */
	public static function export(): array {
		$posts = get_posts(
			array(
				'post_type'      => 'wp_block',
				'post_status'    => 'publish',
				'posts_per_page' => self::MAX_PATTERNS,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		$out   = array();
		foreach ( $posts as $post ) {
			$out[] = array(
				'title'      => (string) $post->post_title,
				'content'    => (string) $post->post_content,
				'sync'       => 'unsynced' === get_post_meta( $post->ID, 'wp_pattern_sync_status', true ) ? 'unsynced' : 'synced',
				'categories' => wp_get_post_terms( $post->ID, 'wp_pattern_category', array( 'fields' => 'names' ) ),
			);
		}
		return $out;
	}

	/**
	 * Vorschau: welche Muster würden angelegt?
	 *
	 * @param array<string,mixed> $payload Payload einer geprüften Export-Datei.
	 * @return array<string,mixed>
	 */
	public static function preview( array $payload ): array {
		$items    = array();
		$warnings = array();
		$skipped  = 0;
		foreach ( self::clean( $payload ) as $item ) {
			if ( null === $item ) {
				++$skipped;
				continue;
			}
			$items[] = array(
				'title'  => $item['title'],
				'exists' => self::exists( $item['title'] ),
				'sync'   => $item['sync'],
			);
		}
		if ( $skipped ) {
			/* translators: %d: number of patterns. */
			$warnings[] = sprintf( _n( '%d pattern contains no blocks and is skipped.', '%d patterns contain no blocks and are skipped.', $skipped, 'wir-mittendrin' ), $skipped );
		}
		if ( array_filter( array_column( $items, 'exists' ) ) ) {
			$warnings[] = __( 'Patterns with a name that already exists are added as a copy with “(imported)”. Nothing is overwritten.', 'wir-mittendrin' );
		}
		return array(
			'label'    => __( 'Own patterns', 'wir-mittendrin' ),
			'status'   => $items ? 'changed' : 'same',
			'items'    => $items,
			'warnings' => $warnings,
			'errors'   => current_user_can( 'edit_posts' ) ? array() : array( __( 'You are not allowed to create patterns.', 'wir-mittendrin' ) ),
		);
	}

	/**
	 * Muster anlegen.
	 *
	 * @param array<string,mixed> $payload Payload.
	 * @return array{status:string,message:string,changed:int}
	 */
	public static function import( array $payload ): array {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return array(
				'status'  => 'error',
				'message' => __( 'You are not allowed to create patterns.', 'wir-mittendrin' ),
				'changed' => 0,
			);
		}
		$count = 0;
		foreach ( self::clean( $payload ) as $item ) {
			if ( null === $item ) {
				continue;
			}
			$title = self::exists( $item['title'] )
				/* translators: %s: pattern name. */
				? sprintf( __( '%s (imported)', 'wir-mittendrin' ), $item['title'] )
				: $item['title'];
			$id = wp_insert_post(
				array(
					'post_type'    => 'wp_block',
					'post_status'  => 'publish',
					'post_title'   => wp_slash( $title ),
					'post_content' => wp_slash( $item['content'] ),
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			if ( 'unsynced' === $item['sync'] ) {
				update_post_meta( $id, 'wp_pattern_sync_status', 'unsynced' );
			}
			if ( $item['categories'] ) {
				wp_set_object_terms( $id, $item['categories'], 'wp_pattern_category' );
			}
			++$count;
		}//end foreach
		return array(
			'status'  => $count ? 'applied' : 'same',
			/* translators: %d: number of patterns. */
			'message' => sprintf( _n( '%d pattern added.', '%d patterns added.', $count, 'wir-mittendrin' ), $count ),
			'changed' => $count,
		);
	}

	/**
	 * Muster aus der Datei bereinigen; ungültige als null.
	 *
	 * @param array<string,mixed> $payload Payload.
	 * @return array<int,array{title:string,content:string,sync:string,categories:string[]}|null>
	 */
	private static function clean( array $payload ): array {
		$out = array();
		foreach ( array_slice( (array) ( $payload['patterns'] ?? array() ), 0, self::MAX_PATTERNS ) as $item ) {
			if ( ! is_array( $item ) ) {
				$out[] = null;
				continue;
			}
			$content = wp_kses_post( (string) ( $item['content'] ?? '' ) );
			$title   = sanitize_text_field( (string) ( $item['title'] ?? '' ) );
			if ( '' === $title || array() === array_filter( array_column( parse_blocks( $content ), 'blockName' ) ) ) {
				$out[] = null;
				continue;
			}
			$out[] = array(
				'title'      => mb_substr( $title, 0, 200 ),
				'content'    => $content,
				'sync'       => 'unsynced' === ( $item['sync'] ?? '' ) ? 'unsynced' : 'synced',
				'categories' => array_values( array_filter( array_map( 'sanitize_text_field', array_slice( (array) ( $item['categories'] ?? array() ), 0, 10 ) ) ) ),
			);
		}
		return $out;
	}

	/**
	 * Gibt es schon ein Muster mit diesem Namen?
	 *
	 * @param string $title Name.
	 */
	private static function exists( string $title ): bool {
		$found = get_posts(
			array(
				'post_type'      => 'wp_block',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'title'          => $title,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		return array() !== $found;
	}
}
