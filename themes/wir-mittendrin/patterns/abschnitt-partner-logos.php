<?php
/**
 * Title: Partner logos
 * Slug: wir-mittendrin/abschnitt-partner-logos
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: partners, sponsors, logos
 * Description: The logos of your partners and sponsors in an even grid, linked to their websites.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Partner logos', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'With the support of', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":131,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_partner","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"wm-logo-grid","layout":{"type":"grid","columnCount":6,"minimumColumnWidth":"9rem"}} -->
<!-- wp:post-featured-image {"aspectRatio":"3/2","scale":"contain","className":"wm-partner-logo"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No partners yet. Add them under “Partners”.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
