<?php
/**
 * Title: Hero: text left, image right
 * Slug: wir-mittendrin/hero-bild-rechts
 * Categories: wir-mittendrin-banner
 * Keywords: hero, image, text, side by side
 * Description: Image and text side by side over the full width; on smartphones the image is above the text.
 * Viewport Width: 1280
 *
 * Hero-Layout der Vorlagenbibliothek (Phase 5a, A11). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:media-text {"metadata":{"name":<?php echo wp_json_encode( __( 'Hero: text left, image right', 'wir-mittendrin' ) ); ?>},"align":"full","mediaPosition":"right","mediaType":"image","verticalAlignment":"center","imageFill":true} -->
<div class="wp-block-media-text alignfull has-media-on-the-right is-stacked-on-mobile is-vertically-aligned-center is-image-fill-element"><div class="wp-block-media-text__content"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php echo esc_html__( 'Welcome to our club', 'wir-mittendrin' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html__( 'Our club brings people together – describe here in one or two sentences what you do and who you are there for.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Get to know us', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Get involved', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="object-position:50% 50%"/></figure></div>
<!-- /wp:media-text -->
