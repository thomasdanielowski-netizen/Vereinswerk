<?php
/**
 * Title: Timeline
 * Slug: wir-mittendrin/abschnitt-zeitleiste
 * Categories: wir-mittendrin-informationen
 * Keywords: timeline, history, chronicle, milestones
 * Description: Important stages of the club along a vertical line.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Timeline', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Our history in brief', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"wm-timeline","layout":{"type":"constrained"}} -->
<div class="wp-block-group wm-timeline"><!-- wp:group {"className":"wm-timeline__item","layout":{"type":"constrained"}} -->
<div class="wp-block-group wm-timeline__item"><!-- wp:paragraph {"className":"wm-timeline__year"} -->
<p class="wm-timeline__year"><strong>1998</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Founding', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Twelve neighbours found the club in a living room.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wm-timeline__item","layout":{"type":"constrained"}} -->
<div class="wp-block-group wm-timeline__item"><!-- wp:paragraph {"className":"wm-timeline__year"} -->
<p class="wm-timeline__year"><strong>2006</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Our own rooms', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'We move into the old school building.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wm-timeline__item","layout":{"type":"constrained"}} -->
<div class="wp-block-group wm-timeline__item"><!-- wp:paragraph {"className":"wm-timeline__year"} -->
<p class="wm-timeline__year"><strong>2019</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Community garden', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Together we create a garden for everyone.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wm-timeline__item","layout":{"type":"constrained"}} -->
<div class="wp-block-group wm-timeline__item"><!-- wp:paragraph {"className":"wm-timeline__year"} -->
<p class="wm-timeline__year"><strong>2025</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Today', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'More than 250 members and twelve projects.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
