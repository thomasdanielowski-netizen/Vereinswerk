<?php
/**
 * Title: Post carousel
 * Slug: wir-mittendrin/slider-beitraege
 * Categories: wir-mittendrin-medien
 * Keywords: posts, news, carousel, blog
 * Description: The six latest posts as a carousel – updates automatically.
 * Viewport Width: 1280
 *
 * Slider der Vorlagenbibliothek (Phase 5a, A12); braucht das Begleitplugin. Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:wir-mittendrin/slider {"metadata":{"name":<?php echo wp_json_encode( __( 'Post carousel', 'wir-mittendrin' ) ); ?>},"type":"posts","label":<?php echo wp_json_encode( __( 'Latest posts', 'wir-mittendrin' ) ); ?>,"perView":3,"perViewTablet":2,"align":"wide"} -->
<div class="wp-block-wir-mittendrin-slider alignwide is-type-posts"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:group {"className":"is-style-karte","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:post-date {"className":"wm-box__meta"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":18} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No posts yet. As soon as you publish a post, it appears here.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div></div>
<!-- /wp:wir-mittendrin/slider -->
