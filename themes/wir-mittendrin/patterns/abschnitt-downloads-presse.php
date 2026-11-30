<?php
/**
 * Title: Press information
 * Slug: wir-mittendrin/abschnitt-downloads-presse
 * Categories: wir-mittendrin-faq-downloads
 * Keywords: press, media, press release
 * Description: Press releases, logo and photos for journalists.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b, A26). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Press information', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Press information', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Press releases and material for reporting. For questions, please contact us directly.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:wir-mittendrin/downloads {"files":[{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Press release: Summer festival', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Logo package', 'wir-mittendrin' ) ); ?>},{"id":0,"url":"#","title":<?php echo wp_json_encode( __( 'Press photos', 'wir-mittendrin' ) ); ?>}]} -->
<div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list"><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Press release: Summer festival', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Logo package', 'wir-mittendrin' ); ?></a></li><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#"><?php echo esc_html__( 'Press photos', 'wir-mittendrin' ); ?></a></li></ul></div>
<!-- /wp:wir-mittendrin/downloads --></div>
<!-- /wp:group -->
