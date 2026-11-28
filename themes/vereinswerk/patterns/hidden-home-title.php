<?php
/**
 * Title: Posts page title
 * Slug: vereinswerk/hidden-home-title
 * Inserter: no
 *
 * Titel der Beitragsübersicht: Titel der eingestellten Beitragsseite, sonst „Aktuelles“.
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;

$vereinswerk_posts_page = (int) get_option( 'page_for_posts' );
$vereinswerk_title      = $vereinswerk_posts_page ? get_the_title( $vereinswerk_posts_page ) : '';
$vereinswerk_title      = '' !== $vereinswerk_title ? $vereinswerk_title : __( 'News', 'vereinswerk' );
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html( $vereinswerk_title ); ?></h1>
<!-- /wp:heading -->
