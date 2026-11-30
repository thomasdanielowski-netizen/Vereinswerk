<?php
/**
 * Title: Donation call with bank details
 * Slug: wir-mittendrin/aufruf-spenden
 * Categories: wir-mittendrin-aufrufe
 * Keywords: donate, bank details, IBAN, account, call
 * Description: Donation call with the bank details from the club data.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Donation call with bank details', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-alternativ","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-alternativ"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Your donation helps', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'With your donation you make our offers possible. Every amount counts – thank you very much!', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"is-style-karte-flaeche","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-flaeche"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Donation account', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->
<?php echo Layout::bound( 'account_holder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'iban_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>
<?php echo Layout::bound( 'bic_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
