<?php
/**
 * Title: Four key figures
 * Slug: wir-mittendrin/zahlen-hell
 * Categories: wir-mittendrin-zahlen
 * Keywords: numbers, figures, statistics, four, light
 * Description: Four numbers with labels on a light background.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Four key figures', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'What we have achieved', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","className":"vw-stats"} -->
<div class="wp-block-columns alignwide vw-stats"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"vw-stat-number","fontSize":"xx-large"} -->
<p class="has-text-align-center vw-stat-number has-xx-large-font-size"><strong>12</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'projects', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"vw-stat-number","fontSize":"xx-large"} -->
<p class="has-text-align-center vw-stat-number has-xx-large-font-size"><strong>214</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'donations', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"vw-stat-number","fontSize":"xx-large"} -->
<p class="has-text-align-center vw-stat-number has-xx-large-font-size"><strong>40</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'events a year', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"vw-stat-number","fontSize":"xx-large"} -->
<p class="has-text-align-center vw-stat-number has-xx-large-font-size"><strong>3</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'locations', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
