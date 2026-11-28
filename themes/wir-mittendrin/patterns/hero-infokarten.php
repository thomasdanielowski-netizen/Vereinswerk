<?php
/**
 * Title: Hero: with information cards
 * Slug: wir-mittendrin/hero-infokarten
 * Categories: wir-mittendrin-banner
 * Keywords: hero, information, cards, opening hours
 * Description: A photo with heading and three cards with the most important information.
 * Viewport Width: 1280
 *
 * Hero-Layout der Vorlagenbibliothek (Phase 5a, A11). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":<?php echo wp_json_encode( __( 'Hero: with information cards', 'wir-mittendrin' ) ); ?>},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/banner.jpg' ) ); ?>","dimRatio":50,"minHeight":80,"minHeightUnit":"vh","align":"full","className":"vw-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull vw-hero" style="min-height:80vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/banner.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-text-align-center has-display-font-size"><?php echo esc_html__( 'Welcome to the neighbourhood centre', 'wir-mittendrin' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide wm-cards"><!-- wp:group {"className":"is-style-karte wm-box--icon-side","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--icon-side"><!-- wp:icon {"icon":"core/scheduled"} /-->

<!-- wp:heading {"className":"wm-heading-small"} -->
<h2 class="wp-block-heading wm-heading-small"><?php echo esc_html__( 'Opening hours', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Tue and Thu, 3 to 6 pm', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte wm-box--icon-side","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--icon-side"><!-- wp:icon {"icon":"core/map-marker"} /-->

<!-- wp:heading {"className":"wm-heading-small"} -->
<h2 class="wp-block-heading wm-heading-small"><?php echo esc_html__( 'Meeting place', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Community centre, Main Street 12', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte wm-box--icon-side","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte wm-box--icon-side"><!-- wp:icon {"icon":"core/people"} /-->

<!-- wp:heading {"className":"wm-heading-small"} -->
<h2 class="wp-block-heading wm-heading-small"><?php echo esc_html__( 'Join in', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Everyone is welcome', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
