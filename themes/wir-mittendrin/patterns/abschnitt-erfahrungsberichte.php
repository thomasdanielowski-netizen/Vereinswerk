<?php
/**
 * Title: Testimonials
 * Slug: wir-mittendrin/abschnitt-erfahrungsberichte
 * Categories: wir-mittendrin-hinweise
 * Keywords: testimonials, voices, quotes, members
 * Description: Three short testimonials with photo, quote, name and role.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Testimonials', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Voices from the club', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide wm-cards"><!-- wp:group {"className":"is-style-karte wm-box--avatar","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--avatar"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“On Thursdays I cook for everyone – and have found many friends.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Anna, volunteer', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte wm-box--avatar","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--avatar"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“The homework help gave my son confidence.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Murat, father', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte wm-box--avatar","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--avatar"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/hochformat.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“As a company, we like to support such committed people.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Local partner', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
