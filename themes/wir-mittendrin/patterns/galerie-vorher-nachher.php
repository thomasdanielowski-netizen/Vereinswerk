<?php
/**
 * Title: Before and after comparison
 * Slug: wir-mittendrin/galerie-vorher-nachher
 * Categories: wir-mittendrin-medien
 * Keywords: before after, comparison, renovation, project
 * Description: Two images on top of each other with a slider, e.g. before and after a renovation. Needs the companion plugin.
 * Viewport Width: 1280
 *
 * Galerie der Vorlagenbibliothek (Phase 5a, A14). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Before and after comparison', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'What has changed', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:wir-mittendrin/before-after {"beforeUrl":"<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>","beforeAlt":<?php echo wp_json_encode( __( 'Placeholder image: the place before the change', 'wir-mittendrin' ) ); ?>,"afterUrl":"<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>","afterAlt":<?php echo wp_json_encode( __( 'Placeholder image: the place after the change', 'wir-mittendrin' ) ); ?>,"align":"wide"} -->
<figure class="wp-block-wir-mittendrin-before-after alignwide" style="--wm-position:50%"><div class="wp-block-wir-mittendrin-before-after__images"><div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__before"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: the place before the change', 'wir-mittendrin' ); ?>"/><span class="wp-block-wir-mittendrin-before-after__label"></span></div><div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__after"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/garten.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: the place after the change', 'wir-mittendrin' ); ?>"/><span class="wp-block-wir-mittendrin-before-after__label"></span></div></div></figure>
<!-- /wp:wir-mittendrin/before-after --></div>
<!-- /wp:group -->
