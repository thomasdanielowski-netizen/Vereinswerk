<?php
/**
 * Title: Quote
 * Slug: wir-mittendrin/zitat
 * Categories: wir-mittendrin-hinweise
 * Keywords: quote, voice, testimonial, opinion
 * Description: A quote with the name of the person who said it.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Quote', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“I can be myself here. And on Thursdays I cook for everyone.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Member of the club', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->
