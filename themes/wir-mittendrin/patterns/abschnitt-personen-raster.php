<?php
/**
 * Title: Team as a grid
 * Slug: wir-mittendrin/abschnitt-personen-raster
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: team, people, grid
 * Description: People with photo, name and role in a grid; contact details only if released.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Team as a grid', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Our team', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":81,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_person","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmGroup":"team"},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"vw-post-cards wm-person-grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
<!-- wp:group {"className":"is-style-karte vw-post-card wm-person-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card wm-person-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"aspectRatio":"1","className":"wm-person-photo"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-title {"level":3} /-->

<!-- wp:wir-mittendrin/details {"fields":["role"],"layout":"inline","className":"wm-person-role"} /-->

<!-- wp:wir-mittendrin/details {"fields":["email","phone"],"className":"wm-person-contact"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No people yet. Add them under “Team”.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
