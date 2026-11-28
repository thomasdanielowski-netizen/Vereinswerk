<?php
/**
 * Title: Text boxes
 * Slug: wir-mittendrin/box-text
 * Categories: wir-mittendrin-boxen
 * Keywords: boxes, text, simple
 * Description: Three simple boxes with heading and text.
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Text boxes', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'In brief', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide wm-cards"><!-- wp:group {"className":"is-style-karte-schlicht","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-schlicht"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Who we are', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'A club of neighbours, families and friends who want to shape life in our district together.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-schlicht","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-schlicht"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'What we do', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'We organise meetings, courses and festivals and support people who need help.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-schlicht","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-schlicht"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'How to join', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Simply drop by, write to us or become a member. Every helping hand is welcome.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
