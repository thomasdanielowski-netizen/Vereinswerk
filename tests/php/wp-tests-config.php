<?php
/**
 * Lokale Testkonfiguration (SQLite, ADR-024). In CI setzt wp-env eine eigene Konfiguration.
 *
 * @package WirMittendrin
 */

$wir_mittendrin_local = dirname( __DIR__, 2 ) . '/.local';

define( 'ABSPATH', $wir_mittendrin_local . '/wordpress/' );
define( 'WP_DEFAULT_THEME', 'wir-mittendrin' );
define( 'WP_DEBUG', true );

define( 'DB_NAME', 'wordpress_tests' );
define( 'DB_USER', '' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', '' );
define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );
define( 'DB_DIR', $wir_mittendrin_local . '/db/' );
define( 'DB_FILE', 'tests.sqlite' );

$table_prefix = 'wptests_'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Testkonfiguration.

define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Wir-mittendrin Tests' );
define( 'WP_PHP_BINARY', 'php' );
define( 'WPLANG', '' );
