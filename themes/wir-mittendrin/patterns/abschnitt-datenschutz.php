<?php
/**
 * Title: Privacy policy (template)
 * Slug: wir-mittendrin/abschnitt-datenschutz
 * Categories: wir-mittendrin-informationen
 * Keywords: privacy, data protection, GDPR, legal
 * Description: Structure of a privacy policy with marked placeholders. It does not replace a legal review.
 * Viewport Width: 1280
 *
 * Abschnitt der Vorlagenbibliothek (Phase 5b). Erzeugt mit tools/patterns (Phase 5b).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":<?php echo wp_json_encode( __( 'Privacy policy', 'wir-mittendrin' ) ); ?>},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:paragraph {"className":"wm-legal-note"} -->
<p class="wm-legal-note"><strong><?php echo esc_html__( 'Template – not legal advice. Replace all highlighted placeholders and have the text checked if you are unsure.', 'wir-mittendrin' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Who is responsible?', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<?php echo Layout::bound( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'address' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<?php echo Layout::bound( 'email_link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'What data we process', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'This website is designed to collect as little personal data as possible. It loads no fonts, maps or videos from other providers.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Hosting provider: name, address, contract for order processing]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Contact by e-mail or form: purpose, legal basis, storage period]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Other services used, if any]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Your rights', 'wir-mittendrin' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'You have the right to information, correction, deletion and restriction of processing, the right to object and to data portability, and the right to complain to a supervisory authority.', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wm-placeholder"} -->
<p class="wm-placeholder"><?php echo esc_html__( '[Responsible supervisory authority of your federal state]', 'wir-mittendrin' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
