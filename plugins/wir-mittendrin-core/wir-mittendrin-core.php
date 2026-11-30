<?php
/**
 * Plugin Name:       Wir-mittendrin Core
 * Plugin URI:        https://github.com/thomasdanielowski-netizen/Vereinswerk
 * Description:       Companion plugin for the Wir-mittendrin theme: projects, events, team, partners, donations, membership and privacy-friendly forms. Content stays available when the theme is changed.
 * Version:           0.10.1
 * Update URI:        https://github.com/thomasdanielowski-netizen/Vereinswerk
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Wir-mittendrin-Projekt
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wir-mittendrin-core
 *
 * @package WirMittendrinCore
 */

defined( 'ABSPATH' ) || exit;

define( 'WIR_MITTENDRIN_CORE_VERSION', '0.10.1' );
define( 'WIR_MITTENDRIN_CORE_FILE', __FILE__ );
define( 'WIR_MITTENDRIN_CORE_DIR', __DIR__ );

require_once __DIR__ . '/src/kernel/loader.php';
require_once __DIR__ . '/src/autoload.php';

register_activation_hook( __FILE__, array( \WirMittendrin\Core\Modules\ModuleRegistry::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( \WirMittendrin\Core\Modules\ModuleRegistry::class, 'deactivate' ) );
\WirMittendrin\Core\Plugin::boot();
