<?php
/**
 * Title: Donation box
 * Slug: wir-mittendrin/box-spende
 * Categories: wir-mittendrin-boxen
 * Keywords: donation, bank details, IBAN, support
 * Description: A box with a donation appeal and the bank details from the club data.
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Donation box', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:group {"className":"wm-cards","layout":{"type":"grid","columnCount":1,"minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group wm-cards"><!-- wp:group {"className":"is-style-karte-flaeche","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-flaeche"><!-- wp:icon {"icon":"core/payment"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Support our work', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Every donation helps. You will receive a receipt for amounts over 300 euros.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<?php echo Layout::bound( 'account_holder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'iban_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'bic_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
