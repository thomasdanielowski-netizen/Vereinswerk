<?php
/**
 * Title: Footer: extensive (organisation, contact, navigation, bank details)
 * Slug: wir-mittendrin/footer-umfangreich
 * Categories: wir-mittendrin-layout
 * Inserter: no
 * Block Types: core/template-part/footer
 *
 * Variante „umfangreich“ (Phase 3, ADR-025). Ausgegeben über wir-mittendrin/footer-auto.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-site-footer vw-footer--umfangreich","backgroundColor":"footer-bg","textColor":"footer-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-site-footer vw-footer--umfangreich has-footer-text-color has-footer-bg-background-color has-text-color has-background"><!-- wp:columns {"align":"wide","className":"vw-footer-columns"} -->
<div class="wp-block-columns alignwide vw-footer-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:site-title {"level":0} /-->
<?php echo Layout::bound( 'description' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'address' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"className":"vw-footer-heading","fontSize":"medium"} -->
<h2 class="wp-block-heading vw-footer-heading has-medium-font-size"><?php echo esc_html__( 'Contact', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->
<?php echo Layout::bound( 'street' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'postal_city' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'phone_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'email_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"className":"vw-footer-heading","fontSize":"medium"} -->
<h2 class="wp-block-heading vw-footer-heading has-medium-font-size"><?php echo esc_html__( 'Navigation', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:navigation {"overlayMenu":"never","className":"vw-footer-nav","layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"className":"vw-footer-heading","fontSize":"medium"} -->
<h2 class="wp-block-heading vw-footer-heading has-medium-font-size"><?php echo esc_html__( 'Bank details', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->
<?php echo Layout::bound( 'account_holder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'bank_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'iban_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'bic_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- wp:separator {"className":"vw-footer-separator"} -->
<hr class="wp-block-separator has-alpha-channel-opacity vw-footer-separator"/>
<!-- /wp:separator -->
<!-- wp:group {"align":"wide","className":"vw-footer-legal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide vw-footer-legal"><?php echo Layout::bound( 'copyright', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<!-- wp:group {"className":"vw-footer-legal-links","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group vw-footer-legal-links"><?php echo Layout::bound( 'imprint_link', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'privacy_link', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
