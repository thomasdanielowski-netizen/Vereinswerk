<?php
/**
 * Title: Information brochures
 * Slug: wir-mittendrin/abschnitt-downloads-broschueren
 * Categories: wir-mittendrin-faq-downloads
 * Keywords: brochure, flyer, information
 * Description: Flyers and brochures about the club and its offers.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b, A26). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Information brochures', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Information brochures', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Our flyers to read, print and pass on.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:wir-mittendrin/downloads {"files":[{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Club flyer', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Offers for families', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Information in Easy Language', 'wir-mittendrin' ) ); ?>}]} -->
<div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list"><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Club flyer', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Offers for families', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Information in Easy Language', 'wir-mittendrin' ); ?></a></li></ul></div>
<!-- /wp:wir-mittendrin/downloads --></div>
<!-- /wp:group -->
