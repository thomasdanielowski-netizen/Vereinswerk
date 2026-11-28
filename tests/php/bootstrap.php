<?php
/**
 * PHPUnit-Bootstrap für Vereinswerk (WordPress-Testsuite über wp-phpunit).
 *
 * - CI (wp-env): Die Umgebung setzt WP_PHPUNIT__TESTS_CONFIG selbst.
 * - Lokal (ADR-024): tests/php/wp-tests-config.php mit SQLite (.local/).
 *
 * @package Vereinswerk
 */

$vereinswerk_root = dirname( __DIR__, 2 );

if ( ! getenv( 'WP_PHPUNIT__TESTS_CONFIG' ) ) {
	putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_putenv -- wp-phpunit liest die Konfiguration aus der Umgebung.
}

require_once $vereinswerk_root . '/vendor/yoast/phpunit-polyfills/phpunitpolyfills-autoload.php';

$vereinswerk_tests_dir = getenv( 'WP_TESTS_DIR' ) ? getenv( 'WP_TESTS_DIR' ) : $vereinswerk_root . '/vendor/wp-phpunit/wp-phpunit';
require_once $vereinswerk_tests_dir . '/includes/functions.php';

// Theme aktivieren und Plugin laden, bevor WordPress startet.
tests_add_filter(
	'muplugins_loaded',
	static function () use ( $vereinswerk_root ): void {
		$plugin = is_dir( WP_PLUGIN_DIR . '/vereinswerk-core' )
			? WP_PLUGIN_DIR . '/vereinswerk-core/vereinswerk-core.php'
			: $vereinswerk_root . '/plugins/vereinswerk-core/vereinswerk-core.php';
		require_once $plugin;
	}
);
tests_add_filter( 'pre_option_template', static fn() => 'vereinswerk' );
tests_add_filter( 'pre_option_stylesheet', static fn() => 'vereinswerk' );

require_once $vereinswerk_tests_dir . '/includes/bootstrap.php';
