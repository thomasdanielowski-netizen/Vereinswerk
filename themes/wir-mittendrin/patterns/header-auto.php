<?php
/**
 * Title: Header (layout of the design)
 * Slug: wir-mittendrin/header-auto
 * Categories: wir-mittendrin-layout
 * Inserter: no
 *
 * Gibt die im Design bzw. unter „Kopf- und Fußbereich“ gewählte Variante aus (ADR-025).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Layout;

defined( 'ABSPATH' ) || exit;

echo Layout::variant_markup( 'header' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup aus Theme-Patterns.
