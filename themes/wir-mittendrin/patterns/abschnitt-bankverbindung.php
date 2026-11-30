<?php
/**
 * Title: Bank details
 * Slug: wir-mittendrin/abschnitt-bankverbindung
 * Categories: wir-mittendrin-aufrufe
 * Keywords: bank details, IBAN, donation, transfer
 * Description: Account holder, IBAN and BIC from the club data with a note on the purpose of payment.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Bank details', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Donate by bank transfer', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Please state “Donation” and your address as the purpose of payment so that we can send you a donation receipt.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><?php echo Layout::bound( 'account_holder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'iban_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'bic_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'bank_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
