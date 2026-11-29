<?php
/**
 * Title: Featured project
 * Slug: wir-mittendrin/abschnitt-projekt-hervorgehoben
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: project, featured, highlight, donation
 * Description: One highlighted project large with picture, text, progress and donation button.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Featured project', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-akzent-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-akzent-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Our project of the heart', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":64,"query":{"perPage":1,"pages":0,"offset":0,"postType":"vw_project","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmFeatured":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"wm-entry-single"} -->
<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"wm-entry-feature"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center wm-entry-feature"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:wir-mittendrin/details {"fields":["status","category"],"layout":"inline"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":45} /-->

<!-- wp:wir-mittendrin/progress /-->

<!-- wp:wir-mittendrin/details {"fields":["donate"]} /-->

<!-- wp:read-more {"content":<?php echo wp_json_encode( __( 'Read more about the project', 'wir-mittendrin' ) ); ?>,"className":"wm-read-more"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No highlighted project yet. Mark a project as “highlighted” in its details.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
