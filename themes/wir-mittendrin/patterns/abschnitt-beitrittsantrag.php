<?php
/**
 * Title: Membership application
 * Slug: wir-mittendrin/abschnitt-beitrittsantrag
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: membership, application, joining, form
 * Description: A binding application to join with address, date of birth and acceptance of the statutes.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b). Erzeugt mit tools/patterns (Phase 6b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Membership application', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Apply for membership', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/form {"kind":"application"} /--></div>
<!-- /wp:group -->
