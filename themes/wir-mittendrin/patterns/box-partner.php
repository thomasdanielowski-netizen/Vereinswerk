<?php
/**
 * Title: Partner boxes
 * Slug: wir-mittendrin/box-partner
 * Categories: wir-mittendrin-boxen
 * Keywords: partners, sponsors, logos, supporters
 * Description: Three partner boxes with logo, name, short text and link.
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Partner boxes', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Our partners', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide wm-cards"><!-- wp:group {"className":"is-style-karte-rahmen wm-box--square","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen wm-box--square"><!-- wp:image {"aspectRatio":"3/1","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/logo-1.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder logo: replace with the logo of your partner', 'wir-mittendrin' ); ?>" style="aspect-ratio:3/1;object-fit:contain"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Partner organisation', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Supports our youth work since 2019.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Visit website', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen wm-box--square","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen wm-box--square"><!-- wp:image {"aspectRatio":"3/1","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/logo-2.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder logo: replace with the logo of your partner', 'wir-mittendrin' ); ?>" style="aspect-ratio:3/1;object-fit:contain"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Local company', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsors the summer festival every year.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Visit website', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen wm-box--square","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen wm-box--square"><!-- wp:image {"aspectRatio":"3/1","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/logo-3.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder logo: replace with the logo of your partner', 'wir-mittendrin' ); ?>" style="aspect-ratio:3/1;object-fit:contain"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Foundation', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Funds the community garden.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Visit website', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
