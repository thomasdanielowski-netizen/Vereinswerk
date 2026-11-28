<?php
/**
 * Title: Notices
 * Slug: wir-mittendrin/hinweise
 * Categories: wir-mittendrin-hinweise
 * Keywords: notice, information, warning, success, message
 * Description: Three notice boxes: information, warning and success.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Notices', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:group {"className":"is-style-hinweis-info","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-info"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Note:</strong> The office is closed between Christmas and New Year.', 'wir-mittendrin' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-hinweis-warnung","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-warnung"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Attention:</strong> Due to construction work, the side entrance is closed until the end of March.', 'wir-mittendrin' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-hinweis-erfolg","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-erfolg"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Done:</strong> Thanks to many donations, our new project is fully funded. Thank you!', 'wir-mittendrin' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
