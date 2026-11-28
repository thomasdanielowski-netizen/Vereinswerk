<?php
/**
 * Title: Testimonials carousel
 * Slug: wir-mittendrin/slider-erfahrungsberichte
 * Categories: wir-mittendrin-medien
 * Keywords: testimonials, carousel, members
 * Description: Photo, quote and name in cards, two visible at once.
 * Viewport Width: 1280
 *
 * Slider der Vorlagenbibliothek (Phase 5a, A12); braucht das Begleitplugin. Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:wir-mittendrin/slider {"metadata":{"name":<?php echo wp_json_encode( __( 'Testimonials carousel', 'wir-mittendrin' ) ); ?>},"type":"testimonials","label":<?php echo wp_json_encode( __( 'Testimonials', 'wir-mittendrin' ) ); ?>,"perView":2,"perViewTablet":1,"align":"wide"} -->
<div class="wp-block-wir-mittendrin-slider alignwide is-type-testimonials"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:group {"className":"is-style-karte wm-box--avatar","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--avatar"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“Here I found friends after moving.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Member since 2021', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:wir-mittendrin/slide -->

<!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:group {"className":"is-style-karte wm-box--avatar","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--avatar"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“The garden is my favourite place in the city.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Volunteer', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:wir-mittendrin/slide -->

<!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:group {"className":"is-style-karte wm-box--avatar","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--avatar"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“Uncomplicated help when we needed it.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Family from the district', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:wir-mittendrin/slide --></div></div>
<!-- /wp:wir-mittendrin/slider -->
