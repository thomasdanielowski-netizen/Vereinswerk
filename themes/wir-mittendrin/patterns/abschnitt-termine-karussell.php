<?php
/**
 * Title: Event carousel
 * Slug: wir-mittendrin/abschnitt-termine-karussell
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: events, carousel, slider
 * Description: Upcoming events as a carousel.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Event carousel', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'What’s coming up', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/slider {"metadata":{"name":<?php echo wp_json_encode( __( 'Event carousel', 'wir-mittendrin' ) ); ?>},"type":"posts","label":<?php echo wp_json_encode( __( 'Events', 'wir-mittendrin' ) ); ?>,"perView":3,"perViewTablet":2,"align":"wide"} -->
<div class="wp-block-wir-mittendrin-slider alignwide is-type-posts"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:query {"queryId":73,"query":{"perPage":8,"pages":0,"offset":0,"postType":"vw_event","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmScope":"upcoming"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"wm-slider-posts"} -->
<!-- wp:group {"className":"is-style-karte vw-post-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"vw-post-card__image"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:wir-mittendrin/details {"fields":["status","date","time"],"layout":"inline","className":"wm-event-when"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:wir-mittendrin/details {"fields":["venue"],"layout":"inline"} /-->

<!-- wp:read-more {"content":<?php echo wp_json_encode( __( 'Details and registration', 'wir-mittendrin' ) ); ?>,"className":"wm-read-more"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No upcoming events at the moment.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div></div>
<!-- /wp:wir-mittendrin/slider --></div>
<!-- /wp:group -->
