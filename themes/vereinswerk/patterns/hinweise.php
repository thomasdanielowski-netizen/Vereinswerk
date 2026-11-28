<?php
/**
 * Title: Notices
 * Slug: vereinswerk/hinweise
 * Categories: vereinswerk-hinweise
 * Keywords: notice, information, warning, success, message
 * Description: Three notice boxes: information, warning and success.
 * Viewport Width: 1280
 *
 * Startsatz der Vorlagenbibliothek (Phase 4b-2, ADR-029). Bilder: eigene Platzhalter (CC0).
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Notices', 'vereinswerk' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:group {"className":"is-style-hinweis-info","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-info"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Note:</strong> The office is closed between Christmas and New Year.', 'vereinswerk' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-hinweis-warnung","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-warnung"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Attention:</strong> Due to construction work, the side entrance is closed until the end of March.', 'vereinswerk' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-hinweis-erfolg","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-erfolg"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Done:</strong> Thanks to many donations, our new project is fully funded. Thank you!', 'vereinswerk' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
