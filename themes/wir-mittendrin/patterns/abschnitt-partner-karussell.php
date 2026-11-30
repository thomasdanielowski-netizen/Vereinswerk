<?php
/**
 * Title: Logo carousel
 * Slug: wir-mittendrin/abschnitt-partner-karussell
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: partners, sponsors, logos, carousel
 * Description: The logos of your partners as a carousel.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Logo carousel', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Our partners', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/slider {"metadata":{"name":<?php echo wp_json_encode( __( 'Logo carousel', 'wir-mittendrin' ) ); ?>},"type":"posts","label":<?php echo wp_json_encode( __( 'Partners', 'wir-mittendrin' ) ); ?>,"perView":5,"perViewTablet":3,"align":"wide"} -->
<div class="wp-block-wir-mittendrin-slider alignwide is-type-posts"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:query {"queryId":132,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_partner","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"wm-slider-posts wm-logo-track"} -->
<!-- wp:post-featured-image {"aspectRatio":"3/2","scale":"contain","className":"wm-partner-logo"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No partners yet. Add them under “Partners”.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div></div>
<!-- /wp:wir-mittendrin/slider --></div>
<!-- /wp:group -->
