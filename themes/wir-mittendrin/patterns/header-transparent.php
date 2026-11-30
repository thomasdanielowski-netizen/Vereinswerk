<?php
/**
 * Title: Header: transparent over the banner, solid when scrolling
 * Slug: wir-mittendrin/header-transparent
 * Categories: wir-mittendrin-layout
 * Inserter: no
 * Block Types: core/template-part/header
 *
 * Variante „transparent“ (Phase 3, ADR-025). Ausgegeben über wir-mittendrin/header-auto.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-site-header vw-header--transparent vw-is-sticky","backgroundColor":"header-bg","textColor":"header-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-site-header vw-header--transparent vw-is-sticky has-header-text-color has-header-bg-background-color has-text-color has-background"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"vw-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group vw-brand"><!-- wp:site-logo {"width":56,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"vw-header-actions","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group vw-header-actions"><!-- wp:navigation {"overlayMenu":"mobile","className":"vw-main-nav","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->
<?php echo Layout::header_button( 'fill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup, Werte darin maskiert. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
