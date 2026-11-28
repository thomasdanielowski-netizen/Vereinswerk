<?php
/**
 * Title: Introduction text in two columns
 * Slug: wir-mittendrin/text-einleitung
 * Categories: wir-mittendrin-text-bild
 * Keywords: text, introduction, columns, about us
 * Description: Large lead text followed by body text in two columns.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Introduction text in two columns', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'About us', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-grosser-text"} -->
<p class="is-style-grosser-text"><?php echo esc_html__( 'A short, larger lead sentence says in one breath what the most important thing is.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-zwei-spalten"} -->
<p class="is-style-zwei-spalten"><?php echo esc_html__( 'Here there is room for more detail: what your club offers, how it is organised and who is involved. The text is automatically split into two columns on large screens and shown in one column on smartphones.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
