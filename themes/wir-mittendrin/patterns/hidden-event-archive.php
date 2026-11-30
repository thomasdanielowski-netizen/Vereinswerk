<?php
/**
 * Title: Event overview
 * Slug: wir-mittendrin/hidden-event-archive
 * Keywords: events
 * Description: Overview of upcoming or past events.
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

<!-- wp:term-description /-->

<!-- wp:group {"tagName":"nav","className":"wm-scope-switch","layout":{"type":"flex","flexWrap":"wrap"}} -->
<nav class="wp-block-group wm-scope-switch"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'vw_event' ) ); ?>"><?php echo esc_html__( 'Upcoming events', 'wir-mittendrin' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( add_query_arg( 'wm-past', '1', (string) get_post_type_archive_link( 'vw_event' ) ) ); ?>"><?php echo esc_html__( 'Past events', 'wir-mittendrin' ); ?></a></p>
<!-- /wp:paragraph --></nav>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"vw_event","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:wir-mittendrin/query-filter /-->

<!-- wp:post-template {"className":"wm-event-list"} -->
<!-- wp:group {"className":"wm-event-row","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group wm-event-row"><!-- wp:wir-mittendrin/details {"fields":["status","date","time","venue"],"layout":"inline","className":"wm-event-when"} /-->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No upcoming events at the moment.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
