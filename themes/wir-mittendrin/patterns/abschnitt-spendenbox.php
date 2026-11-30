<?php
/**
 * Title: Donation box
 * Slug: wir-mittendrin/abschnitt-spendenbox
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: donation, IBAN, QR code, GiroCode, PayPal
 * Description: Bank details with “Copy IBAN”, a QR code for banking apps and links to PayPal or donation platforms.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b). Erzeugt mit tools/patterns (Phase 6b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Donation box', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Donate now', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Every donation helps us directly. Thank you very much!', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:wir-mittendrin/donation {"amounts":"25, 50, 100"} /--></div>
<!-- /wp:group -->
