<?php
/**
 * Title: Contact form
 * Slug: wir-mittendrin/abschnitt-kontaktformular
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: contact, form, message
 * Description: A contact form with a short introduction.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b). Erzeugt mit tools/patterns (Phase 6b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Contact form', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Get in touch', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Questions, ideas or praise – we look forward to your message.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:wir-mittendrin/form {"kind":"contact"} /--></div>
<!-- /wp:group -->
