<?php
/**
 * Title: Project page content
 * Slug: wir-mittendrin/inhalt-projekt
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: project, detail page, content
 * Description: Text building blocks for a project: what it is about, who benefits, pictures, a voice and how to help.
 * Viewport Width: 1280
 * Post Types: vw_project
 *
 * Inhaltsvorlage für Förderprojekte (Phase 6a, A09.10). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph {"className":"wm-placeholder","fontSize":"large"} -->
<p class="wm-placeholder has-large-font-size"><?php echo esc_html__( 'In two or three sentences: what is the project about and why is it important?', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Who benefits', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( 'Describe who the project helps and what changes for them.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'What we do', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( 'First step', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Second step', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Third step', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'A sentence from someone who is involved in the project.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( 'Name, role', 'wir-mittendrin' ); ?></cite></blockquote>
<!-- /wp:quote -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'How you can help', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( 'Donate, lend a hand or tell others about it. The donation button appears automatically if you enter a donation link in the project details.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
