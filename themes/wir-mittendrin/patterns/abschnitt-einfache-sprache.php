<?php
/**
 * Title: Plain-language text
 * Slug: wir-mittendrin/abschnitt-einfache-sprache
 * Categories: wir-mittendrin-informationen
 * Keywords: plain language, easy to read, accessibility
 * Description: Short sentences, clear headings and an explanation box for difficult words.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Plain-language text', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( 'Tip: short sentences with one statement each, explain technical terms, use active verbs. Plain language is a little more demanding than Easy Language.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'What our club does', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html__( 'Our club brings people in the neighbourhood together. We organise meetings, festivals and help in everyday life. Anyone can take part.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'How you can take part', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html__( 'Come to one of our meetings. You do not have to register. If you want to become a member, we will explain the next steps to you.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Explanation', 'wir-mittendrin' ) ); ?>},"className":"is-style-hinweis-info","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hinweis-info"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Explained: What is a club?', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'A club is a group of people with a common goal. The members decide together what the club does.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
