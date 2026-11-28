<?php
/**
 * Title: Key figures on a dark background
 * Slug: wir-mittendrin/zahlen-dunkel
 * Categories: wir-mittendrin-zahlen
 * Keywords: numbers, figures, statistics, members, dark
 * Description: Three large numbers with labels and two buttons on a dark background.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Key figures on a dark background', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-dunkel","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-dunkel"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Our club in numbers', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","className":"vw-stats"} -->
<div class="wp-block-columns alignwide vw-stats"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"vw-stat-number","fontSize":"xx-large"} -->
<p class="has-text-align-center vw-stat-number has-xx-large-font-size"><strong>148</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'members', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"vw-stat-number","fontSize":"xx-large"} -->
<p class="has-text-align-center vw-stat-number has-xx-large-font-size"><strong>35</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'volunteers', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"vw-stat-number","fontSize":"xx-large"} -->
<p class="has-text-align-center vw-stat-number has-xx-large-font-size"><strong>1998</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'founded', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Become a member', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Read our statutes', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
