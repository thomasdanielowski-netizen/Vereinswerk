<?php
/**
 * Title: Posts page title
 * Slug: wir-mittendrin/hidden-home-title
 * Inserter: no
 *
 * Titel der Beitragsübersicht: Titel der eingestellten Beitragsseite, sonst „Aktuelles“.
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;

$wir_mittendrin_posts_page = (int) get_option( 'page_for_posts' );
$wir_mittendrin_title      = $wir_mittendrin_posts_page ? get_the_title( $wir_mittendrin_posts_page ) : '';
$wir_mittendrin_title      = '' !== $wir_mittendrin_title ? $wir_mittendrin_title : __( 'News', 'wir-mittendrin' );
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html( $wir_mittendrin_title ); ?></h1>
<!-- /wp:heading -->
