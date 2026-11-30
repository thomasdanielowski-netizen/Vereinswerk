<?php
/**
 * Title: Categories as filter
 * Slug: wir-mittendrin/abschnitt-kategorien
 * Categories: wir-mittendrin-beitraege
 * Keywords: categories, filter, topics, blog
 * Description: All post categories as a row of links – a filter that works without JavaScript.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Categories as filter', 'wir-mittendrin' ) ); ?>},"align":"wide","className":"wm-filter","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide wm-filter"><!-- wp:paragraph {"className":"wm-filter-label"} -->
<p class="wm-filter-label"><?php echo esc_html__( 'Topics:', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:categories {"showPostCounts":true,"className":"wm-category-filter"} /--></div>
<!-- /wp:group -->
