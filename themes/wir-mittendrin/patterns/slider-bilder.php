<?php
/**
 * Title: Image slideshow
 * Slug: wir-mittendrin/slider-bilder
 * Categories: wir-mittendrin-medien
 * Keywords: slideshow, images, photos, gallery
 * Description: Photos one after the other with captions.
 * Viewport Width: 1280
 *
 * Slider der Vorlagenbibliothek (Phase 5a, A12); braucht das Begleitplugin. Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:wir-mittendrin/slider {"metadata":{"name":<?php echo wp_json_encode( __( 'Image slideshow', 'wir-mittendrin' ) ); ?>},"type":"images","label":<?php echo wp_json_encode( __( 'Photos from club life', 'wir-mittendrin' ) ); ?>,"aspectRatio":"3/2","align":"wide"} -->
<div class="wp-block-wir-mittendrin-slider alignwide is-type-images"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/gemeinschaft.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"wm-slide__caption","fontSize":"small"} -->
<p class="wm-slide__caption has-small-font-size"><?php echo esc_html__( 'Sunday café in the community centre', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:wir-mittendrin/slide -->

<!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"wm-slide__caption","fontSize":"small"} -->
<p class="wm-slide__caption has-small-font-size"><?php echo esc_html__( 'Harvest in the community garden', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:wir-mittendrin/slide -->

<!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"wm-slide__caption","fontSize":"small"} -->
<p class="wm-slide__caption has-small-font-size"><?php echo esc_html__( 'Summer festival on the market square', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:wir-mittendrin/slide -->

<!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/banner.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"wm-slide__caption","fontSize":"small"} -->
<p class="wm-slide__caption has-small-font-size"><?php echo esc_html__( 'Members’ meeting', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:wir-mittendrin/slide --></div></div>
<!-- /wp:wir-mittendrin/slider -->
