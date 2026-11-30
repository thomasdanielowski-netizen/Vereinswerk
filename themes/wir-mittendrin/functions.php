<?php
/**
 * Wir-mittendrin – Theme-Bootstrap.
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;

define( 'WIR_MITTENDRIN_THEME_VERSION', '0.10.1' );

require_once __DIR__ . '/inc/kernel/loader.php';
require_once __DIR__ . '/inc/autoload.php';

\WirMittendrin\Theme\Theme::boot();
