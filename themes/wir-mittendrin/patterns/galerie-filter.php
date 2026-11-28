<?php
/**
 * Title: Gallery with filter
 * Slug: wir-mittendrin/galerie-filter
 * Categories: wir-mittendrin-medien
 * Keywords: gallery, filter, categories, photos
 * Description: A gallery whose photos can be filtered by image category. Needs the companion plugin; assign the categories in the media library.
 * Viewport Width: 1280
 *
 * Galerie der Vorlagenbibliothek (Phase 5a, A14). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Gallery with filter', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Photo archive', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/gallery-filter {"align":"wide"} -->
<div class="wp-block-wir-mittendrin-gallery-filter alignwide"><!-- wp:gallery  {"columns":3,"linkTo":"none"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/gemeinschaft.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Sunday café', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Garden group', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Summer festival', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Volunteers', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/banner.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Members’ meeting', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Harvest', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:wir-mittendrin/gallery-filter --></div>
<!-- /wp:group -->
