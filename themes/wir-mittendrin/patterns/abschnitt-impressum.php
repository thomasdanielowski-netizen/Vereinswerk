<?php
/**
 * Title: Legal notice (template)
 * Slug: wir-mittendrin/abschnitt-impressum
 * Categories: wir-mittendrin-informationen
 * Keywords: legal notice, imprint, legal, DDG
 * Description: Structure of a legal notice for a registered club with marked placeholders and the data from the club data.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Legal notice', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:paragraph {"className":"wm-legal-note"} -->
<p class="wm-legal-note"><strong><?php echo esc_html__( 'Template – not legal advice. Replace all highlighted placeholders and have the text checked if you are unsure.', 'wir-mittendrin' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Information according to § 5 DDG', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<?php echo Layout::bound( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'address' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Represented by', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Names of the board members entitled to represent the club according to the statutes]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Register entry', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Register of associations: district court, register number]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Contact', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<?php echo Layout::bound( 'phone_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'email_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Responsible for the content', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Name and address of the responsible person]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Tax-privileged purposes', 'wir-mittendrin' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Optional: tax office, tax number, date of the last exemption notice]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
