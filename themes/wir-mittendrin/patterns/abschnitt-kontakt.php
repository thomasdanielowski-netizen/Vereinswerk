<?php
/**
 * Title: Contact information
 * Slug: wir-mittendrin/abschnitt-kontakt
 * Categories: wir-mittendrin-informationen
 * Keywords: contact, address, opening hours, phone
 * Description: Address, e-mail and phone from the club data, next to opening hours.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Contact information', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Contact', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<?php echo Layout::bound( 'address' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'email_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'phone_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Office hours', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Tuesday and Thursday from 3 to 6 pm and by appointment.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
