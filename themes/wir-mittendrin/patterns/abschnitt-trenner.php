<?php
/**
 * Title: Divider
 * Slug: wir-mittendrin/abschnitt-trenner
 * Categories: wir-mittendrin-elemente
 * Keywords: divider, separator, wave, space
 * Description: A calm dividing line between two sections. Under “Styles” it can also be a wave, in designs that use waves.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Divider', 'wir-mittendrin' ) ); ?>},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->
