<?php
/**
 * Fingerabdruck und Kennzeichnung von Demo- und Beispielinhalten (ADR-021, Q2.01).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Demo;

defined( 'ABSPATH' ) || exit;

/**
 * Jeder importierte Eintrag trägt `_wir_mittendrin_demo = {set-id}` und einen
 * Fingerabdruck. Ändert jemand Titel, Text, Bild, Metadaten, Begriffe, Status oder
 * Reihenfolge – oder speichert den Eintrag erneut –, gilt er als „geändert“ und wird
 * beim Entfernen nie gelöscht.
 */
final class Fingerprint {

	public const META = '_wir_mittendrin_demo';
	public const HASH = '_wir_mittendrin_demo_hash';

	/**
	 * Eintrag kennzeichnen und Fingerabdruck speichern.
	 *
	 * @param int    $id  Beitrag oder Anhang.
	 * @param string $set Set-Kennung.
	 */
	public static function mark( int $id, string $set ): void {
		update_post_meta( $id, self::META, $set );
		clean_post_cache( $id );
		$post = get_post( $id );
		if ( $post ) {
			update_post_meta( $id, self::HASH, self::of( $post ) );
		}
	}

	/**
	 * Fingerabdruck berechnen.
	 *
	 * @param \WP_Post $post Eintrag.
	 */
	public static function of( \WP_Post $post ): string {
		if ( 'attachment' === $post->post_type ) {
			$file = (string) get_attached_file( $post->ID );
			return 'v2:' . md5(
				(string) wp_json_encode(
					array(
						$post->post_title,
						$post->post_excerpt,
						$post->post_content,
						(string) get_post_meta( $post->ID, '_wp_attachment_image_alt', true ),
						is_readable( $file ) ? (string) sha1_file( $file ) : '',
					)
				)
			);
		}
		return 'v2:' . md5( (string) wp_json_encode( array( self::fields( $post ), $post->post_modified_gmt ) ) );
	}

	/**
	 * Unverändert seit dem Import?
	 *
	 * Fingerabdrücke aus Version 0.7/0.8 (ohne Änderungszeit) werden weiter erkannt.
	 *
	 * @param \WP_Post $post Eintrag.
	 */
	public static function unchanged( \WP_Post $post ): bool {
		$stored = (string) get_post_meta( $post->ID, self::HASH, true );
		if ( '' === $stored ) {
			return false;
		}
		if ( str_starts_with( $stored, 'v2:' ) ) {
			return hash_equals( $stored, self::of( $post ) );
		}
		return 'attachment' !== $post->post_type && hash_equals( $stored, md5( (string) wp_json_encode( self::fields( $post ) ) ) );
	}

	/**
	 * Inhaltliche Felder eines Eintrags.
	 *
	 * @param \WP_Post $post Eintrag.
	 * @return array<int,mixed>
	 */
	private static function fields( \WP_Post $post ): array {
		$meta = array();
		foreach ( get_post_meta( $post->ID ) as $key => $values ) {
			if ( str_starts_with( (string) $key, 'wm_' ) ) {
				$meta[ $key ] = maybe_unserialize( $values[0] );
			}
		}
		ksort( $meta );
		$terms = wp_get_object_terms( $post->ID, get_object_taxonomies( $post->post_type ), array( 'fields' => 'ids' ) );
		$terms = is_array( $terms ) ? array_map( 'intval', $terms ) : array();
		sort( $terms );
		return array(
			$post->post_title,
			$post->post_content,
			$post->post_excerpt,
			$post->post_status,
			(int) $post->menu_order,
			(int) get_post_thumbnail_id( $post ),
			$meta,
			$terms,
		);
	}
}
