<?php
/**
 * Title: Call to take part
 * Slug: wir-mittendrin/aufruf
 * Categories: wir-mittendrin-aufrufe
 * Keywords: call to action, donate, take part, contact, button
 * Description: Heading, short text and a button on an accent-coloured background.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Call to take part', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-akzent","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-akzent"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Become part of our community', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'Whether as a member, as a volunteer or with a donation: every kind of support makes a difference.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Support us now', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
