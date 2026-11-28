<?php
/**
 * Title: Success box
 * Slug: wir-mittendrin/box-erfolg
 * Categories: wir-mittendrin-boxen
 * Keywords: success, confirmation, thanks
 * Description: A single success message with icon, heading and text.
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Success box', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:group {"className":"is-style-hinweis-erfolg wm-box--icon-side","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-erfolg wm-box--icon-side"><!-- wp:icon {"icon":"core/check"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Thank you!', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Thanks to your support, the new garden is fully funded.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
