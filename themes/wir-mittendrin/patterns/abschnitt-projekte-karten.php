<?php
/**
 * Title: Projects as cards
 * Slug: wir-mittendrin/abschnitt-projekte-karten
 * Categories: wir-mittendrin-vereinsinhalte
 * Keywords: projects, cards, overview
 * Description: Your current projects as cards with picture, status and progress – filled automatically.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Projects as cards', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'Our projects', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":61,"query":{"perPage":6,"pages":0,"offset":0,"postType":"vw_project","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmStatus":["laufend","in-vorbereitung"]},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"vw-post-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"is-style-karte vw-post-card","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-karte vw-post-card" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"vw-post-card__image"} /-->

<!-- wp:group {"className":"vw-post-card__body","style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:wir-mittendrin/details {"fields":["status","category"],"layout":"inline"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":20} /-->

<!-- wp:wir-mittendrin/progress /-->

<!-- wp:read-more {"content":<?php echo wp_json_encode( __( 'To the project', 'wir-mittendrin' ) ); ?>,"className":"wm-read-more"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No projects yet. As soon as you publish a project, it appears here.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( (string) get_post_type_archive_link( 'vw_project' ) ); ?>"><?php echo esc_html__( 'All projects', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
