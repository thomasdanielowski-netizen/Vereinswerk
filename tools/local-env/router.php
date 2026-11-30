<?php
/**
 * Router für den eingebauten PHP-Server (nur lokale Entwicklung, ADR-024).
 * Liefert vorhandene Dateien direkt aus und leitet alles andere an WordPress weiter.
 *
 * @package WirMittendrin
 */

$wir_mittendrin_path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
$wir_mittendrin_file = __DIR__ . '/wordpress' . $wir_mittendrin_path;

if ( '/' !== $wir_mittendrin_path && file_exists( $wir_mittendrin_file ) && ! is_dir( $wir_mittendrin_file ) ) {
	if ( str_ends_with( $wir_mittendrin_file, '.php' ) ) {
		chdir( dirname( $wir_mittendrin_file ) );
		require $wir_mittendrin_file;
		return true;
	}
	return false;
}
if ( is_dir( $wir_mittendrin_file ) && file_exists( $wir_mittendrin_file . '/index.php' ) ) {
	chdir( $wir_mittendrin_file );
	require $wir_mittendrin_file . '/index.php';
	return true;
}
chdir( __DIR__ . '/wordpress' );
require __DIR__ . '/wordpress/index.php';
