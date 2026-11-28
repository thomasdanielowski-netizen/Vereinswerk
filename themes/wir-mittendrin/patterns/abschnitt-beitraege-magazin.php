<?php
/**
 * Title: Posts as a magazine
 * Slug: wir-mittendrin/abschnitt-beitraege-magazin
 * Categories: wir-mittendrin-beitraege
 * Keywords: posts, news, magazine, featured
 * Description: The latest post large, the next three smaller below.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Posts as a magazine', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'News from the club', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":23,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"wm-posts-magazine"} -->
<div class="wp-block-query alignwide wm-posts-magazine"><!-- wp:post-template {"className":"wm-post-feature"} -->
<!-- wp:group {"className":"is-style-karte","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->

<!-- wp:post-date /-->

<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"excerptLength":40} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:query {"queryId":24,"query":{"perPage":3,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"wm-posts-magazine-rest"} -->
<div class="wp-block-query alignwide wm-posts-magazine-rest"><!-- wp:post-template {"className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<!-- wp:group {"className":"is-style-karte","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:post-date /-->

<!-- wp:post-title {"isLink":true,"level":3} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No posts yet. As soon as you publish a post, it appears here.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
