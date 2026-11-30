<?php
/**
 * Title: Key figures that count up
 * Slug: wir-mittendrin/zahlen-hochzaehlen
 * Categories: wir-mittendrin-zahlen
 * Keywords: numbers, statistics, counter, figures
 * Description: Four large numbers that count up gently when they come into view – only for visitors who allow motion. Needs the companion plugin.
 * Viewport Width: 1280
 *
 * Kennzahlen der Vorlagenbibliothek (Phase 5a, A10.26); braucht das Begleitplugin. Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Key figures that count up', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Our year in numbers', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"wm-cards","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group alignwide wm-cards"><!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:wir-mittendrin/counter {"value":"250","suffix":"+"} -->
<div class="wp-block-wir-mittendrin-counter" data-wp-interactive="wir-mittendrin/counter" data-wp-init="callbacks.init" data-value="250"><p class="wp-block-wir-mittendrin-counter__number"><span class="wp-block-wir-mittendrin-counter__value">250</span>+</p><p class="wp-block-wir-mittendrin-counter__label"><?php echo esc_html__( 'members', 'wir-mittendrin' ); ?></p></div>
<!-- /wp:wir-mittendrin/counter --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:wir-mittendrin/counter {"value":"48"} -->
<div class="wp-block-wir-mittendrin-counter" data-wp-interactive="wir-mittendrin/counter" data-wp-init="callbacks.init" data-value="48"><p class="wp-block-wir-mittendrin-counter__number"><span class="wp-block-wir-mittendrin-counter__value">48</span></p><p class="wp-block-wir-mittendrin-counter__label"><?php echo esc_html__( 'events per year', 'wir-mittendrin' ); ?></p></div>
<!-- /wp:wir-mittendrin/counter --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:wir-mittendrin/counter {"value":"850"} -->
<div class="wp-block-wir-mittendrin-counter" data-wp-interactive="wir-mittendrin/counter" data-wp-init="callbacks.init" data-value="850"><p class="wp-block-wir-mittendrin-counter__number"><span class="wp-block-wir-mittendrin-counter__value">850</span></p><p class="wp-block-wir-mittendrin-counter__label"><?php echo esc_html__( 'hours of volunteering', 'wir-mittendrin' ); ?></p></div>
<!-- /wp:wir-mittendrin/counter --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-karte-rahmen","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte-rahmen"><!-- wp:wir-mittendrin/counter {"value":"12"} -->
<div class="wp-block-wir-mittendrin-counter" data-wp-interactive="wir-mittendrin/counter" data-wp-init="callbacks.init" data-value="12"><p class="wp-block-wir-mittendrin-counter__number"><span class="wp-block-wir-mittendrin-counter__value">12</span></p><p class="wp-block-wir-mittendrin-counter__label"><?php echo esc_html__( 'projects', 'wir-mittendrin' ); ?></p></div>
<!-- /wp:wir-mittendrin/counter --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
