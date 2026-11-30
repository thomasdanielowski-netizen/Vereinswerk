<?php
/**
 * Abfragen der Inhaltsmodule im Abfrage-Loop (Query Loop) und in Archiven.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

use WirMittendrin\Core\Modules\Events\Module as Events;
use WirMittendrin\Core\Modules\Events\Occurrences;

defined( 'ABSPATH' ) || exit;

/**
 * Zusätzliche Schlüssel im Attribut `query` des Core-Blocks „Abfrage-Loop“ (ADR-034):
 * - `wmScope`: `upcoming` | `past` (Veranstaltungen nach Termin aus der Termin-Tabelle)
 * - `wmFeatured`: nur hervorgehobene Einträge
 * - `wmStatus`: Projektstatus (Liste von Slugs)
 * - `wmGroup`: Personengruppe (Slug)
 * - `wmRelated`: weitere Einträge auf einer Detailseite (ohne den aktuellen, bevorzugt gleiche Kategorie)
 * Dazu die Filter des Blocks `wir-mittendrin/query-filter` als GET-Parameter
 * `wm-q{queryId}-{taxonomie}` (Abfrage-Loop) bzw. `wm-{taxonomie}` (Archive).
 */
final class Query {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'query_loop_block_query_vars', array( self::class, 'block_vars' ), 10, 2 );
		add_action( 'pre_get_posts', array( self::class, 'main_query' ), 20 );
	}

	/**
	 * Parametername eines Filters.
	 *
	 * @param string   $taxonomy Taxonomie.
	 * @param int|null $query_id Abfrage (null = Hauptabfrage).
	 */
	public static function param( string $taxonomy, ?int $query_id ): string {
		$tax = str_replace( '_', '-', $taxonomy );
		return null === $query_id ? 'wm-' . $tax : 'wm-q' . $query_id . '-' . $tax;
	}

	/**
	 * Gewählter Begriff eines Filters (Slug) aus der Adresse.
	 *
	 * @param string   $taxonomy Taxonomie.
	 * @param int|null $query_id Abfrage.
	 */
	public static function selected( string $taxonomy, ?int $query_id ): string {
		$key = self::param( $taxonomy, $query_id );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- öffentlicher Filter, nur lesend.
		return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? sanitize_title( wp_unslash( $_GET[ $key ] ) ) : '';
	}

	/**
	 * Abfrage-Loop erweitern.
	 *
	 * @param array<string,mixed> $query Abfrage.
	 * @param \WP_Block           $block Block (Beitrags-Template).
	 * @return array<string,mixed>
	 */
	public static function block_vars( array $query, \WP_Block $block ): array {
		$ctx  = is_array( $block->context['query'] ?? null ) ? $block->context['query'] : array();
		$type = (string) ( $query['post_type'] ?? 'post' );
		$tax  = isset( $query['tax_query'] ) && is_array( $query['tax_query'] ) ? $query['tax_query'] : array();
		if ( Events::TYPE === $type && in_array( $ctx['wmScope'] ?? '', array( 'upcoming', 'past' ), true ) ) {
			$ids               = Occurrences::event_ids( (string) $ctx['wmScope'] );
			$in                = isset( $query['post__in'] ) && is_array( $query['post__in'] ) && $query['post__in'] ? array_values( array_intersect( $ids, array_map( 'intval', $query['post__in'] ) ) ) : $ids;
			$query['post__in'] = $in ? $in : array( 0 );
			$query['orderby']  = 'post__in';
		}
		if ( ! empty( $ctx['wmFeatured'] ) ) {
			$query['meta_query']   = isset( $query['meta_query'] ) && is_array( $query['meta_query'] ) ? $query['meta_query'] : array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Hervorhebung, kleine Datenmengen.
			$query['meta_query'][] = array(
				'key'   => 'wm_featured',
				'value' => '1',
			);
		}
		if ( Projects\Module::TYPE === $type && ! empty( $ctx['wmStatus'] ) ) {
			$tax[] = array(
				'taxonomy' => Projects\Module::STATUS,
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_title', (array) $ctx['wmStatus'] ),
			);
		}
		if ( People\Module::TYPE === $type && ! empty( $ctx['wmGroup'] ) ) {
			$tax[] = array(
				'taxonomy' => People\Module::GROUP,
				'field'    => 'slug',
				'terms'    => array( sanitize_title( (string) $ctx['wmGroup'] ) ),
			);
		}
		if ( ! empty( $ctx['wmRelated'] ) && is_singular() ) {
			$current               = (int) get_queried_object_id();
			$query['post__not_in'] = array_merge( isset( $query['post__not_in'] ) && is_array( $query['post__not_in'] ) ? $query['post__not_in'] : array(), array( $current ) );
			$cats                  = array(
				Projects\Module::TYPE => Projects\Module::CATEGORY,
				Events::TYPE          => Events::CATEGORY,
			);
			if ( isset( $cats[ $type ] ) ) {
				$terms = wp_get_object_terms( $current, $cats[ $type ], array( 'fields' => 'ids' ) );
				if ( is_array( $terms ) && $terms ) {
					$same = get_posts(
						array(
							'post_type'      => $type,
							'posts_per_page' => 1,
							'fields'         => 'ids',
							'post__not_in'   => array( $current ),
							'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- eine kleine Abfrage.
								array(
									'taxonomy' => $cats[ $type ],
									'terms'    => $terms,
								),
							),
						)
					);
					if ( $same && Events::TYPE !== $type ) {
						$tax[] = array(
							'taxonomy' => $cats[ $type ],
							'terms'    => $terms,
						);
					}
				}//end if
			}//end if
		}//end if
		$query_id = isset( $block->context['queryId'] ) ? (int) $block->context['queryId'] : 0;
		foreach ( get_object_taxonomies( $type ) as $taxonomy ) {
			$slug = self::selected( $taxonomy, $query_id );
			if ( '' !== $slug ) {
				$tax[] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => array( $slug ),
				);
			}
		}
		if ( $tax ) {
			$query['tax_query'] = $tax; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filter.
		}
		return $query;
	}

	/**
	 * Hauptabfrage in Archiven der Module und im Blog: Filter aus `wm-{taxonomie}`.
	 *
	 * @param \WP_Query $query Abfrage.
	 */
	public static function main_query( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_home() || $query->is_post_type_archive() || $query->is_tax() || $query->is_category() ) ) {
			return;
		}
		$type = $query->is_home() || $query->is_category() ? 'post' : (string) ( $query->get( 'post_type' ) ? $query->get( 'post_type' ) : '' );
		if ( '' === $type && $query->is_tax() ) {
			$term = $query->get_queried_object();
			$tax  = $term instanceof \WP_Term ? get_taxonomy( $term->taxonomy ) : null;
			$type = $tax ? (string) ( $tax->object_type[0] ?? '' ) : '';
		}
		$filters = array();
		foreach ( get_object_taxonomies( $type ) as $taxonomy ) {
			$slug = self::selected( $taxonomy, null );
			if ( '' !== $slug ) {
				$filters[] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => array( $slug ),
				);
			}
		}
		if ( $filters ) {
			$existing = $query->get( 'tax_query' );
			$query->set( 'tax_query', array_merge( is_array( $existing ) ? $existing : array(), $filters ) );
		}
	}
}
