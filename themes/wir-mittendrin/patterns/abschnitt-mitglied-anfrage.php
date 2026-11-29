<?php
/**
 * Title: Membership enquiry
 * Slug: wir-mittendrin/abschnitt-mitglied-anfrage
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: membership, joining, enquiry, form
 * Description: A non-binding enquiry form for people interested in joining.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b). Erzeugt mit tools/patterns (Phase 6b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Membership enquiry', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-akzent-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-akzent-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Interested? Just ask', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/form {"kind":"membership"} /--></div>
<!-- /wp:group -->
