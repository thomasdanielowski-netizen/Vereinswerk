<?php
/**
 * Title: Quote
 * Slug: vereinswerk/zitat
 * Categories: vereinswerk-hinweise
 * Keywords: quote, voice, testimonial, opinion
 * Description: A quote with the name of the person who said it.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Quote', 'vereinswerk' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“I can be myself here. And on Thursdays I cook for everyone.”', 'vereinswerk' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Member of the club', 'vereinswerk' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->
