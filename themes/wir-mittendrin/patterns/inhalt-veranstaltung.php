<?php
/**
 * Title: Event page content
 * Slug: wir-mittendrin/inhalt-veranstaltung
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: event, detail page, programme
 * Description: Text building blocks for an event: what to expect, programme, what to bring and directions.
 * Viewport Width: 1280
 * Post Types: vw_event
 *
 * Inhaltsvorlage für Veranstaltungen (Phase 6a, A09.14). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph {"className":"wm-placeholder","fontSize":"large"} -->
<p class="wm-placeholder has-large-font-size"><?php echo esc_html__( 'In two or three sentences: what can visitors expect?', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Programme', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( '14:00 – Welcome', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '15:00 – Main part', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '17:00 – Get-together', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Good to know', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( 'What should people bring? Is the venue accessible? Are children welcome?', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Getting there', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( 'Describe how to get there by bus, train, bike or car.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
