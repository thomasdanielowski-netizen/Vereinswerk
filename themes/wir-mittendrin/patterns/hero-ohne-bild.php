<?php
/**
 * Title: Hero: without image
 * Slug: wir-mittendrin/hero-ohne-bild
 * Categories: wir-mittendrin-banner
 * Keywords: hero, without image, text, colour
 * Description: A large heading with text and buttons on a coloured background, without a photo.
 * Viewport Width: 1280
 *
 * Hero-Layout der Vorlagenbibliothek (Phase 5a, A11). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Hero: without image', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-akzent vw-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-akzent vw-hero"><!-- wp:heading {"textAlign":"center","level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-text-align-center has-display-font-size"><?php echo esc_html__( 'Together in the middle of life', 'wir-mittendrin' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php echo esc_html__( 'Our club brings people together – describe here in one or two sentences what you do and who you are there for.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Get to know us', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Get involved', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
