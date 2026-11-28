<?php
/**
 * Title: Footer (layout of the design)
 * Slug: vereinswerk/footer-auto
 * Categories: vereinswerk-layout
 * Inserter: no
 *
 * Gibt die im Design bzw. unter „Kopf- und Fußbereich“ gewählte Variante aus (ADR-025).
 *
 * @package Vereinswerk
 */

use Vereinswerk\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;

echo Layout::variant_markup( 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup aus Theme-Patterns.
