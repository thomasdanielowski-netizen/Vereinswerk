<?php
/**
 * Title: 404 content
 * Slug: wir-mittendrin/hidden-404
 * Inserter: no
 * Template Types: 404
 *
 * @package WirMittendrin
 */

?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Page not found', 'wir-mittendrin' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The page you are looking for does not exist (anymore). Try the search or go to the home page.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'wir-mittendrin' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'wir-mittendrin' ); ?>"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'To the home page', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
