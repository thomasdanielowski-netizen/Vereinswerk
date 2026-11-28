<?php
/**
 * Title: Introduction without image
 * Slug: vereinswerk/banner-schlicht
 * Categories: vereinswerk-banner
 * Keywords: introduction, text, heading, start
 * Description: Heading, short text and buttons on a calm background. Works on every page.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Introduction without image', 'vereinswerk' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'What we stand for', 'vereinswerk' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php echo esc_html__( 'Describe in a few sentences what this page is about. Short sentences and familiar words are easy for everyone to read.', 'vereinswerk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Contact us', 'vereinswerk' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Learn more', 'vereinswerk' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
