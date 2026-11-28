<?php
/**
 * Title: Hero: with donation appeal
 * Slug: wir-mittendrin/hero-spenden
 * Categories: wir-mittendrin-banner
 * Keywords: hero, donation, bank details, appeal
 * Description: A photo with a donation appeal and a box with the bank details from the club data.
 * Viewport Width: 1280
 *
 * Hero-Layout der Vorlagenbibliothek (Phase 5a, A11). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":<?php echo wp_json_encode( __( 'Hero: with donation appeal', 'wir-mittendrin' ) ); ?>},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>","dimRatio":60,"minHeight":75,"minHeightUnit":"vh","align":"full","className":"vw-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull vw-hero" style="min-height:75vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php echo esc_html__( 'Your donation makes a difference', 'wir-mittendrin' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html__( 'With your help we can open the community garden to everyone.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Donate now', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-karte-flaeche","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-flaeche"><!-- wp:heading {"className":"wm-heading-small"} -->
<h2 class="wp-block-heading wm-heading-small"><?php echo esc_html__( 'Donation account', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<?php echo Layout::bound( 'account_holder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'iban_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'bic_line' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->
