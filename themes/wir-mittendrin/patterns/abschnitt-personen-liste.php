<?php
/**
 * Title: Team as a list
 * Slug: wir-mittendrin/abschnitt-personen-liste
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: team, people, list
 * Description: People one below the other with photo, role, short description and released contact details.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Team as a list', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Who we are', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":83,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_person","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"wm-entry-list"} -->
<!-- wp:columns {"className":"wm-entry-row wm-person-row"} -->
<div class="wp-block-columns wm-entry-row wm-person-row"><!-- wp:column {"width":"10rem"} -->
<div class="wp-block-column" style="flex-basis:10rem"><!-- wp:post-featured-image {"aspectRatio":"1","className":"wm-person-photo"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:post-title {"level":3} /-->

<!-- wp:wir-mittendrin/details {"fields":["role"],"layout":"inline","className":"wm-person-role"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":40} /-->

<!-- wp:wir-mittendrin/details {"fields":["email","phone"],"className":"wm-person-contact"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No people yet. Add them under “Team”.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
