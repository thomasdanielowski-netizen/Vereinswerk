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
		// Vor dem Kern (after_setup_theme, Priorität 1): Die Einstellungen registrieren ihre
		// Beschriftungen dort bereits übersetzt.
		add_action( 'after_setup_theme', array( self::class, 'load_textdomain' ), 0 );
		add_action(
			'wir_mittendrin_kernel_loaded',
			static function ( Kernel $kernel ): void {
				ModuleRegistry::register( $kernel->registry, $kernel->store );
				\WirMittendrin\Core\Modules\Forms\Settings::register( $kernel->registry, $kernel->store );
				\WirMittendrin\Core\Modules\Donations\Settings::register( $kernel->registry, $kernel->store );
				\WirMittendrin\Core\Modules\Privacy\Embeds::register_settings( $kernel->registry, $kernel->store );
				\WirMittendrin\Core\Modules\Seo\Seo::register_settings( $kernel->registry, $kernel->store );
			}
		);
		AdminIntegration::register();
		Blocks::register();
		Media::register();
		\WirMittendrin\Core\Modules\Integrations::register();
		\WirMittendrin\Core\Modules\Privacy\Embeds::register();
		\WirMittendrin\Core\Modules\Seo\Seo::register();
		\WirMittendrin\Core\Modules\LanguageVersions::register();
		\WirMittendrin\Core\Modules\Privacy\Checklist::register();
	}

	/**
	 * Übersetzungen laden.
	 */
	public static function load_textdomain(): void {
		// Direkt aus dem Plugin laden: Das Nachladen „just in time“ fand die Datei nicht, sobald
		// für die Text-Domain bereits ein anderer Pfad (Plugin-Wurzel) registriert war.
		load_textdomain( 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages/wir-mittendrin-core-' . determine_locale() . '.mo' );
	}
}
