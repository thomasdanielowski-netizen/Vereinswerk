<?php
/**
 * Title: Footer: compact, one row
 * Slug: vereinswerk/footer-kompakt
 * Categories: vereinswerk-layout
 * Inserter: no
 * Block Types: core/template-part/footer
 *
 * Variante „kompakt“ (Phase 3, ADR-025). Ausgegeben über vereinswerk/footer-auto.
 *
 * @package Vereinswerk
 */

use Vereinswerk\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"vw-site-footer vw-footer--kompakt","backgroundColor":"footer-bg","textColor":"footer-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull vw-site-footer vw-footer--kompakt has-footer-text-color has-footer-bg-background-color has-text-color has-background"><!-- wp:group {"align":"wide","className":"vw-footer-legal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide vw-footer-legal"><?php echo Layout::bound( 'copyright', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<!-- wp:navigation {"overlayMenu":"never","className":"vw-footer-nav","layout":{"type":"flex","justifyContent":"center"}} /-->
<?php echo Layout::bound( 'privacy_link', array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
