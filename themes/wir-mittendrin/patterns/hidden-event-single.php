<?php
/**
 * Title: Event page
 * Slug: wir-mittendrin/hidden-event-single
 * Keywords: event
 * Description: Detail page of an event.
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
<div class="wp-block-group alignwide vw-post-header"><!-- wp:wir-mittendrin/details {"fields":["status"],"layout":"inline"} /-->

<!-- wp:post-title {"level":1} /-->

<!-- wp:wir-mittendrin/details {"fields":["date","time","venue"],"layout":"inline","className":"wm-event-when"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide"} /-->

<!-- wp:columns {"align":"wide","className":"wm-entry-columns"} -->
<div class="wp-block-columns alignwide wm-entry-columns"><!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%"><!-- wp:post-content {"layout":{"type":"constrained","justifyContent":"left"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:group {"className":"is-style-karte wm-entry-facts","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-karte wm-entry-facts"><!-- wp:heading {"className":"wm-facts-title"} -->
<h2 class="wp-block-heading wm-facts-title"><?php echo esc_html__( 'Date and venue', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/details {"fields":["date","time","recurrence","venue","address","organizer","cost","capacity","registration","contact","ics"]} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"wm-related","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide wm-related"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'More events', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":76,"query":{"perPage":3,"pages":0,"offset":0,"postType":"vw_event","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmScope":"upcoming","wmRelated":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"wm-event-list"} -->
<!-- wp:group {"className":"wm-event-row","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group wm-event-row"><!-- wp:wir-mittendrin/details {"fields":["status","date","time","venue"],"layout":"inline","className":"wm-event-when"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( (string) get_post_type_archive_link( 'vw_event' ) ); ?>"><?php echo esc_html__( 'All events', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
