<?php
/**
 * Block „Filter“ (`wir-mittendrin/query-filter`, Plan §12, A18.28).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Filter für den Abfrage-Loop, in dem der Block steht: ein normales Formular mit GET-Parametern
 * (ohne JavaScript, cachebar, zugänglich beschriftet). Die Abfrage wertet `Query` aus.
 */
final class QueryFilter {

	/**
	 * Block ausgeben.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 * @param string              $content    Inhalt.
	 * @param \WP_Block           $block      Block.
	 */
	public static function render( array $attributes, string $content, \WP_Block $block ): string {
		unset( $content );
		$ctx      = is_array( $block->context['query'] ?? null ) ? $block->context['query'] : array();
		$inherit  = ! empty( $ctx['inherit'] );
		$query_id = $inherit ? null : (int) ( $block->context['queryId'] ?? 0 );
		$type     = $inherit ? self::main_type() : (string) ( $ctx['postType'] ?? 'post' );
		$allowed  = array_values(
			array_filter(
				get_object_taxonomies( $type, 'objects' ),
				static fn( \WP_Taxonomy $t ): bool => $t->public || in_array( $t->name, array( People\Module::GROUP ), true )
			)
		);
		$chosen   = (array) ( $attributes['taxonomies'] ?? array() );
		if ( $chosen ) {
			$allowed = array_values( array_filter( $allowed, static fn( \WP_Taxonomy $t ): bool => in_array( $t->name, $chosen, true ) ) );
		}
		$allowed = array_values( array_filter( $allowed, static fn( \WP_Taxonomy $t ): bool => 'post_tag' !== $t->name && 'post_format' !== $t->name ) );
		if ( ! $allowed ) {
			return '';
		}
		$form_id = wp_unique_id( 'wm-filter-' );
		$fields  = '';
		$active  = false;
		foreach ( $allowed as $tax ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $tax->name,
					'hide_empty' => true,
				)
			);
			if ( ! is_array( $terms ) || ! $terms ) {
				continue;
			}
			$name     = Query::param( $tax->name, $query_id );
			$selected = Query::selected( $tax->name, $query_id );
			$active   = $active || '' !== $selected;
			$fid      = $form_id . '-' . $tax->name;
			$options  = '<option value="">' . esc_html__( 'All', 'wir-mittendrin-core' ) . '</option>';
			foreach ( $terms as $term ) {
				$options .= '<option value="' . esc_attr( $term->slug ) . '"' . selected( $selected, $term->slug, false ) . '>' . esc_html( $term->name ) . '</option>';
			}
			$fields .= '<p class="wm-filter__field"><label for="' . esc_attr( $fid ) . '">' . esc_html( $tax->labels->singular_name ) . '</label><select id="' . esc_attr( $fid ) . '" name="' . esc_attr( $name ) . '">' . $options . '</select></p>';
		}
		if ( '' === $fields ) {
			return '';
		}
		$keep = '';
		// Andere Parameter (z. B. Kalendermonat) bleiben erhalten; die Seitenzahl beginnt neu.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- öffentliches Formular, nur lesend.
		foreach ( $_GET as $key => $value ) {
			$key = sanitize_key( (string) $key );
			if ( is_string( $value ) && ! str_starts_with( $key, 'wm-q' ) && ! preg_match( '/^wm-[a-z-]+$/', $key ) && ! preg_match( '/^query-\d+-page$/', $key ) && 'paged' !== $key ) {
				$keep .= '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( sanitize_text_field( wp_unslash( $value ) ) ) . '">';
			}
		}
		$action  = $inherit ? (string) preg_replace( '#/page/\d+/?#', '/', strtok( (string) ( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ), '?' ) ) : strtok( (string) wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), '?' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nur Pfad, wird maskiert.
		$reset   = $active ? '<a class="wm-filter__reset" href="' . esc_url( (string) $action ) . '">' . esc_html__( 'Reset filters', 'wir-mittendrin-core' ) . '</a>' : '';
		$wrapper = get_block_wrapper_attributes( array( 'class' => 'wm-filter' ) );
		return '<form ' . $wrapper . ' method="get" action="' . esc_url( (string) $action ) . '" role="search" aria-label="' . esc_attr( '' !== trim( (string) ( $attributes['label'] ?? '' ) ) ? (string) $attributes['label'] : __( 'Filter', 'wir-mittendrin-core' ) ) . '">'
			. $fields . $keep
			. '<p class="wm-filter__actions"><button type="submit" class="wp-element-button">' . esc_html__( 'Apply filter', 'wir-mittendrin-core' ) . '</button>' . $reset . '</p>'
			. '</form>';
	}

	/**
	 * Inhaltstyp der Hauptabfrage (Archive).
	 */
	private static function main_type(): string {
		if ( is_post_type_archive() ) {
			$type = get_query_var( 'post_type' );
			return is_array( $type ) ? (string) reset( $type ) : (string) $type;
		}
		if ( is_tax() ) {
			$term = get_queried_object();
			$tax  = $term instanceof \WP_Term ? get_taxonomy( $term->taxonomy ) : null;
			return $tax ? (string) ( $tax->object_type[0] ?? 'post' ) : 'post';
		}
		return 'post';
	}
}
