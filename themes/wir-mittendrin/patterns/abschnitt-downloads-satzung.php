<?php
/**
 * Title: Statutes
 * Slug: wir-mittendrin/abschnitt-downloads-satzung
 * Categories: wir-mittendrin-faq-downloads
 * Keywords: statutes, rules, constitution
 * Description: The statutes and the rules of procedure for download.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b, A26). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Statutes', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Statutes', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Our statutes describe the purpose of the club and how decisions are made.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:wir-mittendrin/downloads {"files":[{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Statutes (current version)', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Rules of procedure', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Contribution regulations', 'wir-mittendrin' ) ); ?>}]} -->
<div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list"><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Statutes (current version)', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Rules of procedure', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Contribution regulations', 'wir-mittendrin' ); ?></a></li></ul></div>
<!-- /wp:wir-mittendrin/downloads --></div>
<!-- /wp:group -->
