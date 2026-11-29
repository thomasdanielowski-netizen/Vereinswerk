<?php
/**
 * Title: Footer: one column, centred
 * Slug: wir-mittendrin/footer-1sp
 * Categories: wir-mittendrin-layout
 * Inserter: no
 * Block Types: core/template-part/footer
 *
 * Variante „1sp“ (Phase 3, ADR-025). Ausgegeben über wir-mittendrin/footer-auto.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-site-footer vw-footer--1sp","backgroundColor":"footer-bg","textColor":"footer-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-site-footer vw-footer--1sp has-footer-text-color has-footer-bg-background-color has-text-color has-background"><!-- wp:group {"className":"vw-footer-main","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group vw-footer-main"><!-- wp:site-title {"level":0} /-->
<?php echo Layout::bound( 'description' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'address' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'email_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<!-- wp:navigation {"overlayMenu":"never","className":"vw-footer-nav","layout":{"type":"flex","justifyContent":"center"}} /--></div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"vw-footer-legal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide vw-footer-legal"><?php echo Layout::bound( 'copyright', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<!-- wp:group {"className":"vw-footer-legal-links","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group vw-footer-legal-links"><?php echo Layout::bound( 'imprint_link', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'privacy_link', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
