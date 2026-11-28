<?php
/**
 * Title: Notice box
 * Slug: wir-mittendrin/box-hinweis
 * Categories: wir-mittendrin-boxen
 * Keywords: notice, info, hint
 * Description: A single notice with icon, heading and text.
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Notice box', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:group {"className":"is-style-hinweis-info wm-box--icon-side","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-info wm-box--icon-side"><!-- wp:icon {"icon":"core/info"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Please note', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'From next month, our meetings will take place in the large hall.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
