<?php
/**
 * Title: Footer: classic with wave
 * Slug: wir-mittendrin/footer-klassisch
 * Categories: wir-mittendrin-layout
 * Inserter: no
 * Block Types: core/template-part/footer
 *
 * Variante „klassisch“ (Phase 3, ADR-025). Ausgegeben über wir-mittendrin/footer-auto.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-footer-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull vw-footer-wrap"><!-- wp:separator {"className":"is-style-welle vw-footer-wave"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-welle vw-footer-wave"/>
<!-- /wp:separator -->
<!-- wp:group {"align":"full","className":"vw-site-footer vw-footer--klassisch","backgroundColor":"footer-bg","textColor":"footer-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-site-footer vw-footer--klassisch has-footer-text-color has-footer-bg-background-color has-text-color has-background"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:site-logo {"width":160,"shouldSyncIcon":false,"className":"vw-footer-logo"} /-->
<!-- wp:site-title {"level":0,"className":"vw-footer-title"} /--></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><?php echo Layout::bound( 'email_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'street' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'postal_city' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:navigation {"overlayMenu":"never","className":"vw-footer-nav is-style-punkte","layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- wp:group {"align":"wide","className":"vw-footer-legal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide vw-footer-legal"><?php echo Layout::bound( 'copyright', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<!-- wp:group {"className":"vw-footer-legal-links","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group vw-footer-legal-links"><?php echo Layout::bound( 'imprint_link', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'privacy_link', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
