<?php
/**
 * Vereinswerk – Theme-Bootstrap.
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;

define( 'VEREINSWERK_THEME_VERSION', '0.2.0' );

require_once __DIR__ . '/inc/kernel/loader.php';
require_once __DIR__ . '/inc/autoload.php';

\Vereinswerk\Theme\Theme::boot();
