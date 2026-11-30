<?php
/**
 * Title: Membership fees
 * Slug: wir-mittendrin/abschnitt-beitraege-tabelle
 * Categories: wir-mittendrin-informationen
 * Keywords: fees, membership fee, table, prices
 * Description: A clear table of fees with a note on payment.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Membership fees', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Membership fees', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-karten-mobil"} -->
<figure class="wp-block-table is-style-karten-mobil"><table><thead><tr><th><?php echo esc_html__( 'Type of membership', 'wir-mittendrin' ); ?></th><th><?php echo esc_html__( 'Per year', 'wir-mittendrin' ); ?></th><th><?php echo esc_html__( 'Note', 'wir-mittendrin' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( 'Member', 'wir-mittendrin' ); ?></td><td>24 €</td><td><?php echo esc_html__( 'with voting rights', 'wir-mittendrin' ); ?></td></tr><tr><td><?php echo esc_html__( 'Reduced', 'wir-mittendrin' ); ?></td><td>12 €</td><td><?php echo esc_html__( 'on request, without proof', 'wir-mittendrin' ); ?></td></tr><tr><td><?php echo esc_html__( 'Family', 'wir-mittendrin' ); ?></td><td>36 €</td><td><?php echo esc_html__( 'all people in one household', 'wir-mittendrin' ); ?></td></tr><tr><td><?php echo esc_html__( 'Supporting member', 'wir-mittendrin' ); ?></td><td><?php echo esc_html__( 'from 60 €', 'wir-mittendrin' ); ?></td><td><?php echo esc_html__( 'without voting rights', 'wir-mittendrin' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html__( 'Fees are due once a year. The board can reduce or waive them in individual cases.', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
