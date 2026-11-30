<?php
/**
 * Title: Annual reports
 * Slug: wir-mittendrin/abschnitt-downloads-jahresberichte
 * Categories: wir-mittendrin-faq-downloads
 * Keywords: annual report, transparency, report
 * Description: The annual reports of recent years for download.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b, A26). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Annual reports', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Annual reports', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Here we report on what we have achieved and how we used the money.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:wir-mittendrin/downloads {"files":[{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Annual report 2025', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Annual report 2024', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Annual report 2023', 'wir-mittendrin' ) ); ?>}]} -->
<div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list"><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Annual report 2025', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Annual report 2024', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Annual report 2023', 'wir-mittendrin' ); ?></a></li></ul></div>
<!-- /wp:wir-mittendrin/downloads --></div>
<!-- /wp:group -->
