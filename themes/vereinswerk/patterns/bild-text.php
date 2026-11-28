<?php
/**
 * Title: Text and image
 * Slug: vereinswerk/bild-text
 * Categories: vereinswerk-text-bild
 * Keywords: image, text, presentation, right
 * Description: Text on the left, image on the right – the mirror image of “Image and text”.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Text and image', 'vereinswerk' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Our story', 'vereinswerk' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Tell how your club came into being, who founded it and what has happened since. A personal story creates trust.', 'vereinswerk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Read more', 'vereinswerk' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"is-style-versetzter-schatten"} -->
<figure class="wp-block-image size-large is-style-versetzter-schatten"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/gemeinschaft.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'vereinswerk' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
