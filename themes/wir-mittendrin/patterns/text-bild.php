<?php
/**
 * Title: Image and text
 * Slug: wir-mittendrin/text-bild
 * Categories: wir-mittendrin-text-bild
 * Keywords: image, text, list, presentation
 * Description: Image on the left, text with list and button on the right.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Image and text', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-alternativ","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-alternativ"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"is-style-versetzter-schatten"} -->
<figure class="wp-block-image size-large is-style-versetzter-schatten"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'One house, many possibilities', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Our house is in the middle of town. Groups meet here, people cook, laugh and celebrate together. The rooms are accessible and can also be used by other initiatives.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-punkte-marke"} -->
<ul class="wp-block-list is-style-punkte-marke"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Community room for up to 40 people', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Quiet room for relaxing', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Garden with raised beds', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Visit the house', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
