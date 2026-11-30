<?php
/**
 * Title: Quote carousel
 * Slug: wir-mittendrin/slider-zitate
 * Categories: wir-mittendrin-medien
 * Keywords: quotes, carousel, voices
 * Description: Short quotes one after the other.
 * Viewport Width: 1280
 *
 * Slider der Vorlagenbibliothek (Phase 5a, A12); braucht das Begleitplugin. Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:wir-mittendrin/slider {"metadata":{"name":<?php echo wp_json_encode( __( 'Quote carousel', 'wir-mittendrin' ) ); ?>},"type":"quotes","label":<?php echo wp_json_encode( __( 'Voices from the club', 'wir-mittendrin' ) ); ?>} -->
<div class="wp-block-wir-mittendrin-slider is-type-quotes"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“Here I found friends after moving.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Member since 2021', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:wir-mittendrin/slide -->

<!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“The garden is my favourite place in the city.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Volunteer', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:wir-mittendrin/slide -->

<!-- wp:wir-mittendrin/slide -->
<div class="wp-block-wir-mittendrin-slide"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“Uncomplicated help when we needed it.”', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Family from the district', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:wir-mittendrin/slide --></div></div>
<!-- /wp:wir-mittendrin/slider -->
