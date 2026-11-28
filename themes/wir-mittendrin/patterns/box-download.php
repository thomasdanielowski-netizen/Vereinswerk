<?php
/**
 * Title: Download boxes
 * Slug: wir-mittendrin/box-download
 * Categories: wir-mittendrin-boxen
 * Keywords: download, documents, PDF, statutes, application
 * Description: Three boxes for documents with icon, title, file details and download button.
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Download boxes', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Documents', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide wm-cards"><!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:icon {"icon":"core/download"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Statutes', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-box__meta","fontSize":"small"} -->
<p class="wm-box__meta has-small-font-size"><?php echo esc_html__( 'PDF · 240 KB', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:icon {"icon":"core/download"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Membership form', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-box__meta","fontSize":"small"} -->
<p class="wm-box__meta has-small-font-size"><?php echo esc_html__( 'PDF · 120 KB', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:icon {"icon":"core/download"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Annual report', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-box__meta","fontSize":"small"} -->
<p class="wm-box__meta has-small-font-size"><?php echo esc_html__( 'PDF · 1.2 MB', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
