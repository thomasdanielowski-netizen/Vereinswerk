<?php
/**
 * Title: Volunteering enquiry
 * Slug: wir-mittendrin/abschnitt-ehrenamt-formular
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: volunteering, helping, form
 * Description: A form for people who would like to help, with areas of interest and availability.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b). Erzeugt mit tools/patterns (Phase 6b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Volunteering enquiry', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-akzent-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-akzent-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Join in', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/form {"kind":"volunteer"} /--></div>
<!-- /wp:group -->
