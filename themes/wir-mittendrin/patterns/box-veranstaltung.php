<?php
/**
 * Title: Event boxes
 * Slug: wir-mittendrin/box-veranstaltung
 * Categories: wir-mittendrin-boxen
 * Keywords: events, dates, calendar, boxes
 * Description: Three event boxes with date, title, place and link.
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Event boxes', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Upcoming events', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide wm-cards"><!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:paragraph {"className":"wm-box__date","fontSize":"large"} -->
<p class="wm-box__date has-large-font-size"><?php echo esc_html__( '12 June', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Garden day', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-box__meta","fontSize":"small"} -->
<p class="wm-box__meta has-small-font-size"><?php echo esc_html__( '10 am · Community garden', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Details', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:paragraph {"className":"wm-box__date","fontSize":"large"} -->
<p class="wm-box__date has-large-font-size"><?php echo esc_html__( '3 July', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Members’ meeting', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-box__meta","fontSize":"small"} -->
<p class="wm-box__meta has-small-font-size"><?php echo esc_html__( '7 pm · Community centre', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Details', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:paragraph {"className":"wm-box__date","fontSize":"large"} -->
<p class="wm-box__date has-large-font-size"><?php echo esc_html__( '24 August', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Summer festival', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-box__meta","fontSize":"small"} -->
<p class="wm-box__meta has-small-font-size"><?php echo esc_html__( '2 pm · Market square', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Details', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
