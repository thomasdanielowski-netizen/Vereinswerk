<?php
/**
 * Einstiegspunkt des Plugins.
 *
 * @package VereinswerkCore
 */

namespace Vereinswerk\Core;

use Vereinswerk\Core\Admin\AdminIntegration;
use Vereinswerk\Core\Modules\ModuleRegistry;
use Vereinswerk\Kernel\V1\Kernel;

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
			'vereinswerk_kernel_loaded',
			static function ( Kernel $kernel ): void {
				ModuleRegistry::register( $kernel->registry, $kernel->store );
			}
		);
		AdminIntegration::register();
	}

	/**
	 * Übersetzungen laden.
	 */
	public static function load_textdomain(): void {
		load_plugin_textdomain( 'vereinswerk-core', false, dirname( plugin_basename( VEREINSWERK_CORE_FILE ) ) . '/languages' );
	}
}
