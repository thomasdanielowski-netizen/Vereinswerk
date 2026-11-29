<?php
/**
 * PHPUnit-Bootstrap für Wir-mittendrin (WordPress-Testsuite über wp-phpunit).
 *
 * - CI (wp-env): Die Umgebung setzt WP_PHPUNIT__TESTS_CONFIG selbst.
 * - Lokal (ADR-024): tests/php/wp-tests-config.php mit SQLite (.local/).
 *
 * @package WirMittendrin
 */

$wir_mittendrin_root = dirname( __DIR__, 2 );

if ( ! getenv( 'WP_PHPUNIT__TESTS_CONFIG' ) ) {
	putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_putenv -- wp-phpunit liest die Konfiguration aus der Umgebung.
}

require_once $wir_mittendrin_root . '/vendor/yoast/phpunit-polyfills/phpunitpolyfills-autoload.php';

$wir_mittendrin_tests_dir = getenv( 'WP_TESTS_DIR' ) ? getenv( 'WP_TESTS_DIR' ) : $wir_mittendrin_root . '/vendor/wp-phpunit/wp-phpunit';
require_once $wir_mittendrin_tests_dir . '/includes/functions.php';

// Theme aktivieren und Plugin laden, bevor WordPress startet.
tests_add_filter(
	'muplugins_loaded',
	static function () use ( $wir_mittendrin_root ): void {
		$plugin = is_dir( WP_PLUGIN_DIR . '/wir-mittendrin-core' )
			? WP_PLUGIN_DIR . '/wir-mittendrin-core/wir-mittendrin-core.php'
			: $wir_mittendrin_root . '/plugins/wir-mittendrin-core/wir-mittendrin-core.php';
		require_once $plugin;
	}
);
tests_add_filter( 'pre_option_template', static fn() => 'wir-mittendrin' );
tests_add_filter( 'pre_option_stylesheet', static fn() => 'wir-mittendrin' );

require_once $wir_mittendrin_tests_dir . '/includes/bootstrap.php';
require_once __DIR__ . '/ModuleTestTrait.php';
