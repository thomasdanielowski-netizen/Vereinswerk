<?php
/**
 * Title: Membership forms
 * Slug: wir-mittendrin/abschnitt-downloads-antraege
 * Categories: wir-mittendrin-faq-downloads
 * Keywords: membership form, application, join
 * Description: Forms for membership, supporting membership and SEPA mandate.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b, A26). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Membership forms', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Membership forms', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Fill in the form, sign it and send it to us by post or e-mail.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:wir-mittendrin/downloads {"files":[{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Membership form', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Supporting membership form', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'SEPA direct debit mandate', 'wir-mittendrin' ) ); ?>}]} -->
<div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list"><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Membership form', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Supporting membership form', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'SEPA direct debit mandate', 'wir-mittendrin' ); ?></a></li></ul></div>
<!-- /wp:wir-mittendrin/downloads --></div>
<!-- /wp:group -->
