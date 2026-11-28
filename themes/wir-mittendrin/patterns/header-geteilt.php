<?php
/**
 * Title: Header: menu left, logo centred, button right
 * Slug: wir-mittendrin/header-geteilt
 * Categories: wir-mittendrin-layout
 * Inserter: no
 * Block Types: core/template-part/header
 *
 * Variante „geteilt“ (Phase 3, ADR-025). Ausgegeben über wir-mittendrin/header-auto.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-site-header vw-header--geteilt","backgroundColor":"header-bg","textColor":"header-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-site-header vw-header--geteilt has-header-text-color has-header-bg-background-color has-text-color has-background"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"vw-header-start","layout":{"type":"flex","justifyContent":"left"}} -->
<div class="wp-block-group vw-header-start"><!-- wp:navigation {"overlayMenu":"mobile","className":"vw-main-nav","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"vw-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group vw-brand"><!-- wp:site-logo {"width":56,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"vw-header-end","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-group vw-header-end"><?php echo Layout::header_button( 'fill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup, Werte darin maskiert. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
