<?php
/**
 * Title: Hero: with event notice
 * Slug: wir-mittendrin/hero-veranstaltung
 * Categories: wir-mittendrin-banner
 * Keywords: hero, event, festival, date
 * Description: A photo with heading and a box announcing the next big event.
 * Viewport Width: 1280
 *
 * Hero-Layout der Vorlagenbibliothek (Phase 5a, A11). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":<?php echo wp_json_encode( __( 'Hero: with event notice', 'wir-mittendrin' ) ); ?>},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>","dimRatio":50,"minHeight":80,"minHeightUnit":"vh","contentPosition":"center left","align":"full","className":"vw-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-center-left vw-hero" style="min-height:80vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php echo esc_html__( 'Summer festival for the whole district', 'wir-mittendrin' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"480px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-karte","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte"><!-- wp:paragraph {"className":"wm-box__date","fontSize":"large"} -->
<p class="wm-box__date has-large-font-size"><?php echo esc_html__( 'Saturday, 24 August', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"wm-heading-small"} -->
<h2 class="wp-block-heading wm-heading-small"><?php echo esc_html__( 'Music, games and good food', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-box__meta"} -->
<p class="wm-box__meta"><?php echo esc_html__( '2 pm · Market square · Free entry', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'All details', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
