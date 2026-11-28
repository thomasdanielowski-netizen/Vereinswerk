<?php
/**
 * Title: Full-width image
 * Slug: wir-mittendrin/abschnitt-vollbild
 * Categories: wir-mittendrin-medien
 * Keywords: image, photo, full width, caption
 * Description: One large photo across the full width with a short caption.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:image {"metadata":{"name":<?php echo wp_json_encode( __( 'Full-width image', 'wir-mittendrin' ) ); ?>},"sizeSlug":"full","linkDestination":"none","align":"full"} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/fest.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder image: replace with your own photo', 'wir-mittendrin' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Summer festival 2025 – photo: name of the photographer', 'wir-mittendrin' ); ?></figcaption></figure>
<!-- /wp:image -->
