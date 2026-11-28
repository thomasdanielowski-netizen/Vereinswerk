<?php
/**
 * Title: Search and help
 * Slug: wir-mittendrin/abschnitt-suche-hilfe
 * Categories: wir-mittendrin-elemente
 * Keywords: search, help, not found
 * Description: Search field with links to the most important pages.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Search and help', 'wir-mittendrin' ) ); ?>},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:search {"label":<?php echo wp_json_encode( __( 'Search', 'wir-mittendrin' ) ); ?>,"buttonText":<?php echo wp_json_encode( __( 'Search', 'wir-mittendrin' ) ); ?>} /-->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Or continue here:', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:page-list {"className":"wm-page-links"} /--></div>
<!-- /wp:group -->
