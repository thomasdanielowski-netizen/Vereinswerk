<?php
/**
 * Plugin Name:       Vereinswerk Core
 * Plugin URI:        https://github.com/thomasdanielowski-netizen/Vereinswerk
 * Description:       Companion plugin for the Vereinswerk theme: projects, events, team, partners, donations, membership and privacy-friendly forms. Content stays available when the theme is changed.
 * Version:           0.2.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Vereinswerk-Projekt
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vereinswerk-core
 *
 * @package VereinswerkCore
 */

defined( 'ABSPATH' ) || exit;

define( 'VEREINSWERK_CORE_VERSION', '0.2.0' );
define( 'VEREINSWERK_CORE_FILE', __FILE__ );
define( 'VEREINSWERK_CORE_DIR', __DIR__ );

require_once __DIR__ . '/src/kernel/loader.php';
require_once __DIR__ . '/src/autoload.php';

\Vereinswerk\Core\Plugin::boot();
