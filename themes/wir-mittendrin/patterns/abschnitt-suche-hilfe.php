<?php
/**
 * Title: Search and help
 * Slug: wir-mittendrin/abschnitt-suche-hilfe
 * Categories: wir-mittendrin-elemente
 * Keywords: search, help, not found
 * Description: Search field and a link to the home page.
 * Viewport Width: 1280
 * Template Types: 404, search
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

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'To the home page', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
