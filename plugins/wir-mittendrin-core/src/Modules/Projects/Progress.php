<?php
/**
 * Block „Fortschritt“ (`wir-mittendrin/progress`, A18.30, A18.31, A10.28).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Projects;

defined( 'ABSPATH' ) || exit;

/**
 * Zeigt den Finanzierungsstand eines Projekts – **nur aus hinterlegten Daten**. Ohne Ziel wird
 * nichts ausgegeben, auch nicht im Editor-Platzhalter auf der Webseite.
 */
final class Progress {

	/**
	 * Block ausgeben.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 * @param string              $content    Inhalt.
	 * @param \WP_Block           $block      Block.
	 */
	public static function render( array $attributes, string $content, \WP_Block $block ): string {
		unset( $content );
		$post_id = (int) ( $attributes['projectId'] ?? 0 );
		if ( ! $post_id ) {
			$post_id = (int) ( $block->context['postId'] ?? get_the_ID() );
		}
		if ( Module::TYPE !== get_post_type( $post_id ) || ( 'publish' !== get_post_status( $post_id ) && ! current_user_can( 'read_post', $post_id ) ) ) {
			return '';
		}
		$f = Module::funding( $post_id );
		if ( null === $f ) {
			return '';
		}
		$raised = Module::money( $f['raised'], $f['currency'] );
		$goal   = Module::money( $f['goal'], $f['currency'] );
		/* translators: 1: gesammelter Betrag, 2: Ziel. */
		$text = sprintf( __( '%1$s of %2$s raised', 'wir-mittendrin-core' ), $raised, $goal );
		/* translators: %d: Prozent. */
		$percent = sprintf( __( '%d %%', 'wir-mittendrin-core' ), $f['percent'] );
		$label   = '' !== trim( (string) ( $attributes['label'] ?? '' ) ) ? (string) $attributes['label'] : __( 'Funding progress', 'wir-mittendrin-core' );
		$id      = wp_unique_id( 'wm-progress-' );
		$wrapper = get_block_wrapper_attributes( array( 'class' => 'wm-progress' ) );
		return '<div ' . $wrapper . '>'
			. '<p class="wm-progress__label" id="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</p>'
			. '<div class="wm-progress__bar" role="progressbar" aria-labelledby="' . esc_attr( $id ) . '" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . esc_attr( (string) $f['percent'] ) . '" aria-valuetext="' . esc_attr( $text ) . '">'
			. '<span class="wm-progress__fill" style="width:' . esc_attr( (string) $f['percent'] ) . '%"></span></div>'
			. '<p class="wm-progress__text"><strong>' . esc_html( $percent ) . '</strong> · ' . esc_html( $text ) . '</p>'
			. '</div>';
	}
}
