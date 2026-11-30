<?php
/**
 * Title: More posts
 * Slug: wir-mittendrin/hidden-related-posts
 * Inserter: no
 *
 * Unter einem Beitrag (Phase 5b): ähnliche Beiträge aus derselben Kategorie (A19.10, Abfrage
 * 91) und die neuesten Beiträge (A19.11, Abfrage 92). Beide einzeln abschaltbar unter
 * „Webseite gestalten › Beiträge“; ohne Treffer erscheint der Abschnitt nicht.
 *
 * @package WirMittendrin
 */

?>
<!-- wp:query {"queryId":91,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"vw-related-posts"} -->
<div class="wp-block-query alignwide vw-related-posts"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Related posts', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-template {"className":"vw-post-cards vw-post-cards--small","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<!-- wp:group {"className":"is-style-karte vw-post-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"vw-post-card__image"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:query {"queryId":92,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"vw-latest-posts"} -->
<div class="wp-block-query alignwide vw-latest-posts"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Latest posts', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-template {"className":"vw-post-cards vw-post-cards--small","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<!-- wp:group {"className":"is-style-karte vw-post-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"vw-post-card__image"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
