<?php
/**
 * Erweiterte Medienfunktionen (A03.35, A14.11/12, A14.19) auf Basis der WordPress-Mediathek
 * (A14.30: kein paralleles Mediensystem).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Media;

defined( 'ABSPATH' ) || exit;

/**
 * Bildkategorien (für die filterbare Galerie) und Urheberangabe je Bild.
 */
final class Media {

	public const TAXONOMY = 'wm_media_category';
	public const CREDIT   = '_wir_mittendrin_credit';

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_data' ) );
		add_filter( 'attachment_fields_to_edit', array( self::class, 'fields' ), 10, 2 );
		add_filter( 'attachment_fields_to_save', array( self::class, 'save_fields' ), 10, 2 );
		add_filter( 'render_block_core/image', array( self::class, 'credit' ), 10, 2 );
	}

	/**
	 * Taxonomie und Metafeld.
	 */
	public static function register_data(): void {
		register_taxonomy(
			self::TAXONOMY,
			'attachment',
			array(
				'labels'                => array(
					'name'          => __( 'Image categories', 'wir-mittendrin-core' ),
					'singular_name' => __( 'Image category', 'wir-mittendrin-core' ),
					'add_new_item'  => __( 'Add image category', 'wir-mittendrin-core' ),
				),
				'public'                => false,
				'show_ui'               => true,
				'show_in_rest'          => true,
				'show_admin_column'     => true,
				'hierarchical'          => false,
				'rewrite'               => false,
				'update_count_callback' => '_update_generic_term_count',
			)
		);
		register_post_meta(
			'attachment',
			self::CREDIT,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static fn(): bool => current_user_can( 'upload_files' ),
			)
		);
	}

	/**
	 * Feld „Urheber“ in den Bilddetails der Mediathek.
	 *
	 * @param array<string,array<string,mixed>> $fields Felder.
	 * @param \WP_Post                          $post   Anhang.
	 * @return array<string,array<string,mixed>>
	 */
	public static function fields( array $fields, \WP_Post $post ): array {
		if ( ! wp_attachment_is_image( $post ) ) {
			return $fields;
		}
		$fields['wm_credit'] = array(
			'label' => __( 'Photo credit', 'wir-mittendrin-core' ),
			'input' => 'text',
			'value' => (string) get_post_meta( $post->ID, self::CREDIT, true ),
			'helps' => __( 'Name of the photographer or source, e.g. “Anna Muster” or “Pixabay”. Shown below the image.', 'wir-mittendrin-core' ),
		);
		return $fields;
	}

	/**
	 * Urheber speichern.
	 *
	 * @param array<string,mixed> $post       Anhang-Daten.
	 * @param array<string,mixed> $attachment Formularwerte.
	 * @return array<string,mixed>
	 */
	public static function save_fields( array $post, array $attachment ): array {
		if ( isset( $attachment['wm_credit'] ) && current_user_can( 'edit_post', (int) $post['ID'] ) ) {
			update_post_meta( (int) $post['ID'], self::CREDIT, sanitize_text_field( wp_unslash( (string) $attachment['wm_credit'] ) ) );
		}
		return $post;
	}

	/**
	 * Urheber unter dem Bild ausgeben (A14.19), wenn er nicht schon in der Bildunterschrift steht.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function credit( string $content, array $block ): string {
		$id = absint( $block['attrs']['id'] ?? 0 );
		if ( 0 === $id ) {
			return $content;
		}
		$credit = trim( (string) get_post_meta( $id, self::CREDIT, true ) );
		if ( '' === $credit || str_contains( wp_strip_all_tags( $content ), $credit ) ) {
			return $content;
		}
		/* translators: %s: Name der Fotografin, des Fotografen oder der Quelle. */
		$text = esc_html( sprintf( __( 'Photo: %s', 'wir-mittendrin-core' ), $credit ) );
		if ( preg_match( '#</figcaption>#', $content ) ) {
			return (string) preg_replace( '#</figcaption>#', ' <span class="wm-credit">· ' . $text . '</span></figcaption>', $content, 1 );
		}
		$pos = strrpos( $content, '</figure>' );
		if ( false === $pos ) {
			return $content;
		}
		return substr_replace( $content, '<figcaption class="wp-element-caption wm-credit">' . $text . '</figcaption>', $pos, 0 );
	}

	/**
	 * Bildkategorien eines Anhangs (Kurzname => Name).
	 *
	 * @param int $id Anhang.
	 * @return array<string,string>
	 */
	public static function categories( int $id ): array {
		$terms = get_the_terms( $id, self::TAXONOMY );
		if ( ! is_array( $terms ) ) {
			return array();
		}
		$out = array();
		foreach ( $terms as $term ) {
			$out[ $term->slug ] = $term->name;
		}
		return $out;
	}
}
