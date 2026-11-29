<?php
/**
 * Title: Project page
 * Slug: wir-mittendrin/hidden-project-single
 * Keywords: project
 * Description: Detail page of a project.
 * Viewport Width: 1280
 * Inserter: no
 *
 * Teil eines Modul-Templates (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","className":"vw-post-header","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide vw-post-header"><!-- wp:wir-mittendrin/details {"fields":["status","category"],"layout":"inline"} /-->

<!-- wp:post-title {"level":1} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide"} /-->

<!-- wp:columns {"align":"wide","className":"wm-entry-columns"} -->
<div class="wp-block-columns alignwide wm-entry-columns"><!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%"><!-- wp:post-content {"layout":{"type":"constrained","justifyContent":"left"}} /-->

<!-- wp:wir-mittendrin/details {"fields":["gallery"],"className":"wm-entry-gallery"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:group {"className":"is-style-karte wm-entry-facts","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-karte wm-entry-facts"><!-- wp:heading {"className":"wm-facts-title"} -->
<h2 class="wp-block-heading wm-facts-title"><?php echo esc_html__( 'At a glance', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/progress /-->

<!-- wp:wir-mittendrin/details {"fields":["period","partners","contact","links"]} /-->

<!-- wp:wir-mittendrin/details {"fields":["donate"]} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"wm-related","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide wm-related"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'More projects', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":66,"query":{"perPage":3,"pages":0,"offset":0,"postType":"vw_project","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmRelated":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"vw-post-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"is-style-karte vw-post-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"vw-post-card__image"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:wir-mittendrin/details {"fields":["status","category"],"layout":"inline"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":20} /-->

<!-- wp:wir-mittendrin/progress /-->

<!-- wp:read-more {"content":<?php echo wp_json_encode( __( 'To the project', 'wir-mittendrin' ) ); ?>,"className":"wm-read-more"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
