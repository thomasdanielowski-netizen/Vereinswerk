<?php
/**
 * Title: Membership call
 * Slug: wir-mittendrin/abschnitt-mitglied
 * Categories: wir-mittendrin-aufrufe
 * Keywords: membership, join, members, benefits
 * Description: An invitation to become a member with benefits and a button.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5a, A10). Erzeugt mit tools/patterns (Phase 5a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Membership call', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-alternativ","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-alternativ"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Become a member', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'With your membership you strengthen our work in the district – and you have a say.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( 'From 2 euros a month', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( 'Vote at the members’ meeting', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( 'Free entry to all events', 'wir-mittendrin' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Become a member now', 'wir-mittendrin' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
