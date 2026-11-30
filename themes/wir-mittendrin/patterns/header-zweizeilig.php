<?php
/**
 * Title: Header: two rows with info bar
 * Slug: wir-mittendrin/header-zweizeilig
 * Categories: wir-mittendrin-layout
 * Inserter: no
 * Block Types: core/template-part/header
 *
 * Variante „zweizeilig“ (Phase 3, ADR-025). Ausgegeben über wir-mittendrin/header-auto.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-site-header vw-header--zweizeilig","backgroundColor":"header-bg","textColor":"header-text","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull vw-site-header vw-header--zweizeilig has-header-text-color has-header-bg-background-color has-text-color has-background"><!-- wp:group {"align":"full","className":"vw-header-topbar","backgroundColor":"base-alt","textColor":"text","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-header-topbar has-text-color has-base-alt-background-color has-text-color has-background has-small-font-size"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"vw-topbar-contact","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group vw-topbar-contact"><?php echo Layout::bound( 'phone_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'email_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group -->
<?php echo Layout::header_button( 'fill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup, Werte darin maskiert. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"vw-header-main","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-header-main"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"vw-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group vw-brand"><!-- wp:site-logo {"width":56,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"vw-header-actions","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-group vw-header-actions"><!-- wp:navigation {"overlayMenu":"mobile","className":"vw-main-nav","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
