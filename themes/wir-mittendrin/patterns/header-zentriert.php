<?php
/**
 * Title: Header: centred
 * Slug: wir-mittendrin/header-zentriert
 * Categories: wir-mittendrin-layout
 * Inserter: no
 * Block Types: core/template-part/header
 *
 * Variante „zentriert“ (Phase 3, ADR-025). Ausgegeben über wir-mittendrin/header-auto.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-site-header vw-header--zentriert","backgroundColor":"header-bg","textColor":"header-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-site-header vw-header--zentriert has-header-text-color has-header-bg-background-color has-text-color has-background"><!-- wp:group {"align":"wide","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"vw-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group vw-brand"><!-- wp:site-logo {"width":56,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"vw-main-nav","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} /-->
<?php echo Layout::header_button( 'fill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup, Werte darin maskiert. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
