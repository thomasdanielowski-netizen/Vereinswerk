<?php
/**
 * Title: Event enquiry
 * Slug: wir-mittendrin/abschnitt-veranstaltung-anfrage
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: event, enquiry, rooms, form
 * Description: A form to request an event or the use of your rooms.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b). Erzeugt mit tools/patterns (Phase 6b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Event enquiry', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Plan an event with us', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/form {"kind":"event"} /--></div>
<!-- /wp:group -->
