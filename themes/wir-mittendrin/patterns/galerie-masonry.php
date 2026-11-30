<?php
/**
 * Title: Gallery: masonry
 * Slug: wir-mittendrin/galerie-masonry
 * Categories: wir-mittendrin-medien
 * Keywords: gallery, photos, images, masonry
 * Description: Photos in columns, each in its own format, without cropping.
 * Viewport Width: 1280
 *
 * Galerie der Vorlagenbibliothek (Phase 5a, A14). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Gallery: masonry', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Impressions', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:gallery  {"columns":3,"linkTo":"none","className":"is-style-masonry","align":"wide"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-3 is-cropped is-style-masonry"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/gemeinschaft.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/banner.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
