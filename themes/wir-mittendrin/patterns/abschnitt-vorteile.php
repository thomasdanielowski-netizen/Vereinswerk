<?php
/**
 * Title: Benefits
 * Slug: wir-mittendrin/abschnitt-vorteile
 * Categories: wir-mittendrin-informationen
 * Keywords: benefits, membership, advantages, list
 * Description: A list of benefits with check marks next to a short explanation.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Benefits of membership', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Why become a member?', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Members make our work possible – and they have a say in what happens in the club.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"wm-checklist"} -->
<ul class="wp-block-list wm-checklist"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Vote at the members’ meeting', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( 'Free or reduced entry to our events', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( 'Information about everything that is planned', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( 'Insurance during voluntary work for the club', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( 'A community that looks out for each other', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
