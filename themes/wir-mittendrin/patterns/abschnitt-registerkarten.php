<?php
/**
 * Title: Tabs
 * Slug: wir-mittendrin/abschnitt-registerkarten
 * Categories: wir-mittendrin-informationen, wir-mittendrin-faq-downloads
 * Keywords: tabs, target groups, offers
 * Description: Three tabs with different content, for example per target group.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Tabs', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Offers for everyone', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:tabs -->
<div class="wp-block-tabs"><!-- wp:tab-list -->
<div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php echo esc_html__( 'For children', 'wir-mittendrin' ); ?></button><button type="button" role="tab"><?php echo esc_html__( 'For families', 'wir-mittendrin' ); ?></button><button type="button" role="tab"><?php echo esc_html__( 'For seniors', 'wir-mittendrin' ); ?></button></div>
<!-- /wp:tab-list -->

<!-- wp:tab-panels -->
<div class="wp-block-tab-panels"><!-- wp:tab-panel {"label":<?php echo wp_json_encode( __( 'For children', 'wir-mittendrin' ) ); ?>} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Homework help on Mondays and the holiday programme in summer.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":<?php echo wp_json_encode( __( 'For families', 'wir-mittendrin' ) ); ?>} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Family breakfast every first Sunday of the month.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":<?php echo wp_json_encode( __( 'For seniors', 'wir-mittendrin' ) ); ?>} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Coffee afternoon and help with smartphones every Thursday.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:tab-panel --></div>
<!-- /wp:tab-panels --></div>
<!-- /wp:tabs --></div>
<!-- /wp:group -->
