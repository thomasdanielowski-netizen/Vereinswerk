<?php
/**
 * Title: Video
 * Slug: wir-mittendrin/abschnitt-video
 * Categories: wir-mittendrin-medien
 * Keywords: video, film, media
 * Description: A video from your own media library with text, without autoplay and without third-party services.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Video', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:video -->
<figure class="wp-block-video"><video controls poster="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/video-poster.jpg' ) ); ?>" preload="none" src="<?php echo esc_url( get_theme_file_uri( 'assets/videos/vorlage.mp4' ) ); ?>"></video><figcaption class="wp-element-caption"><?php echo esc_html__( 'Sample video: replace it with your own film', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:video --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Our year in two minutes', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Members and volunteers show what happened in the club this year.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
