<?php
/**
 * Title: Partner overview
 * Slug: wir-mittendrin/hidden-partner-archive
 * Keywords: partners
 * Description: Overview of all partners.
 * Viewport Width: 1280
 * Inserter: no
 *
 * Teil eines Modul-Templates (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","className":"vw-page-header","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide vw-page-header"><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1} /-->

<!-- wp:term-description /--></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_partner","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"vw-post-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"is-style-karte vw-post-card wm-partner-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card wm-partner-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"aspectRatio":"3/2","scale":"contain","className":"wm-partner-logo"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-title {"level":3} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":24} /-->

<!-- wp:wir-mittendrin/details {"fields":["website"],"layout":"inline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No partners yet. Add them under “Partners”.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
