<?php
/**
 * Title: Introduction text in two columns
 * Slug: vereinswerk/text-einleitung
 * Categories: vereinswerk-text-bild
 * Keywords: text, introduction, columns, about us
 * Description: Large lead text followed by body text in two columns.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Introduction text in two columns', 'vereinswerk' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'About us', 'vereinswerk' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-grosser-text"} -->
<p class="is-style-grosser-text"><?php echo esc_html__( 'A short, larger lead sentence says in one breath what the most important thing is.', 'vereinswerk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-zwei-spalten"} -->
<p class="is-style-zwei-spalten"><?php echo esc_html__( 'Here there is room for more detail: what your club offers, how it is organised and who is involved. The text is automatically split into two columns on large screens and shown in one column on smartphones.', 'vereinswerk' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
