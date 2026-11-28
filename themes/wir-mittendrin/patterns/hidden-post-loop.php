<?php
/**
 * Title: Post overview
 * Slug: wir-mittendrin/hidden-post-loop
 * Inserter: no
 *
 * Gemeinsame Beitragsübersicht aller Archiv-Templates (Phase 5b, A19): Kategorien als Filter
 * (ein-/ausblendbar), Beiträge als Karten, Liste oder Magazin (Einstellung „Beiträge“, Klasse am
 * <body>), Seitennavigation. Ein neuer Beitrag erscheint ohne eigene Gestaltung (A19.19).
 *
 * @package WirMittendrin
 */

?>
<!-- wp:group {"align":"wide","className":"vw-blog-filter","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide vw-blog-filter"><!-- wp:paragraph {"className":"wm-filter-label"} -->
<p class="wm-filter-label"><?php echo esc_html__( 'Topics:', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:categories {"className":"wm-category-filter"} /--></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"vw-post-cards vw-overview","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"is-style-karte vw-post-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"vw-post-card__image"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":24} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"wir-mittendrin/hidden-no-results"} /-->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
