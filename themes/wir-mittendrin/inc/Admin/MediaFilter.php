<?php
/**
 * Mediathek: Bilder ohne Beschreibung finden (A08, A14.31; Link aus der Übersicht).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WP_Query;

defined( 'ABSPATH' ) || exit;

/**
 * `upload.php?mode=list&vw_missing_alt=1` zeigt nur Bilder ohne Alternativtext.
 */
final class MediaFilter {

	public const QUERY_VAR = 'vw_missing_alt';

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'pre_get_posts', array( self::class, 'filter_list' ) );
		add_action( 'admin_notices', array( self::class, 'notice' ) );
	}

	/**
	 * Abfrage-Argumente für Bilder ohne Alternativtext.
	 *
	 * @return array<string,mixed>
	 */
	public static function query_args(): array {
		return array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => 'image',
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- nur in der Verwaltung, Anzahl wird einmal je Aufruf ermittelt.
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_wp_attachment_image_alt',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'   => '_wp_attachment_image_alt',
					'value' => '',
				),
			),
		);
	}

	/**
	 * Anzahl der Bilder ohne Alternativtext.
	 */
	public static function missing_alt_count(): int {
		$query = new WP_Query(
			array_merge(
				self::query_args(),
				array(
					'fields'         => 'ids',
					'posts_per_page' => 1,
				)
			)
		);
		return (int) $query->found_posts;
	}

	/**
	 * Ist der Filter in dieser Anfrage aktiv?
	 */
	private static function active(): bool {
		global $pagenow;
		return is_admin() && 'upload.php' === $pagenow && ! empty( $_GET[ self::QUERY_VAR ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- reine Ansicht.
	}

	/**
	 * Listenansicht der Mediathek einschränken.
	 *
	 * @param WP_Query $query Abfrage.
	 */
	public static function filter_list( WP_Query $query ): void {
		if ( ! self::active() || ! $query->is_main_query() ) {
			return;
		}
		$args = self::query_args();
		$query->set( 'post_mime_type', $args['post_mime_type'] );
		$query->set( 'meta_query', $args['meta_query'] ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- siehe oben.
	}

	/**
	 * Erklärung über der gefilterten Liste.
	 */
	public static function notice(): void {
		if ( ! self::active() ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Only images without a description are shown. Open an image and fill in “Alternative text”.', 'wir-mittendrin' ),
			esc_url( admin_url( 'upload.php?mode=list' ) ),
			esc_html__( 'Show all images', 'wir-mittendrin' )
		);
	}
}
