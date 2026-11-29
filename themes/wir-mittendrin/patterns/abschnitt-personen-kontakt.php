<?php
/**
 * Title: Contact persons
 * Slug: wir-mittendrin/abschnitt-personen-kontakt
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: contact, contact persons, people
 * Description: Compact contact cards of the people in the group “Contact persons”.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Contact persons', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Your contact persons', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":84,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_person","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmGroup":"ansprechpartner"},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"wm-contact-grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
<!-- wp:group {"className":"is-style-karte wm-contact-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-karte wm-contact-card"><!-- wp:post-featured-image {"aspectRatio":"1","className":"wm-person-photo wm-person-photo--small"} /-->

<!-- wp:group {"className":"wm-contact-card__text","style":{"spacing":{"blockGap":"0.25em"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group wm-contact-card__text"><!-- wp:post-title {"level":3,"fontSize":"medium"} /-->

<!-- wp:wir-mittendrin/details {"fields":["role"],"layout":"inline","className":"wm-person-role"} /-->

<!-- wp:wir-mittendrin/details {"fields":["email","phone"],"className":"wm-person-contact"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No contact persons yet. Add people to the group “Contact persons”.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
