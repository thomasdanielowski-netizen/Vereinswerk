<?php
/**
 * Einstiegspunkt des Plugins.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core;

use WirMittendrin\Core\Admin\AdminIntegration;
use WirMittendrin\Core\Blocks\Blocks;
use WirMittendrin\Core\Media\Media;
use WirMittendrin\Core\Modules\ModuleRegistry;
use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Bootstrap. Das Plugin funktioniert auch mit anderen Block-Themes (ADR-001).
 */
final class Plugin {

	/**
	 * Start.
	 */
	public static function boot(): void {
		add_action( 'init', array( self::class, 'load_textdomain' ), 0 );
		add_action(
			'wir_mittendrin_kernel_loaded',
			static function ( Kernel $kernel ): void {
				ModuleRegistry::register( $kernel->registry, $kernel->store );
			}
		);
		AdminIntegration::register();
		Blocks::register();
		Media::register();
	}

	/**
	 * Übersetzungen laden.
	 */
	public static function load_textdomain(): void {
		load_plugin_textdomain( 'wir-mittendrin-core', false, dirname( plugin_basename( WIR_MITTENDRIN_CORE_FILE ) ) . '/languages' );
	}
}
