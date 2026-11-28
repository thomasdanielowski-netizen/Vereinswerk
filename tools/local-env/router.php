<?php
/**
 * Router für den eingebauten PHP-Server (nur lokale Entwicklung, ADR-024).
 * Liefert vorhandene Dateien direkt aus und leitet alles andere an WordPress weiter.
 *
 * @package Vereinswerk
 */

$vereinswerk_path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
$vereinswerk_file = __DIR__ . '/wordpress' . $vereinswerk_path;

if ( '/' !== $vereinswerk_path && file_exists( $vereinswerk_file ) && ! is_dir( $vereinswerk_file ) ) {
	if ( str_ends_with( $vereinswerk_file, '.php' ) ) {
		chdir( dirname( $vereinswerk_file ) );
		require $vereinswerk_file;
		return true;
	}
	return false;
}
if ( is_dir( $vereinswerk_file ) && file_exists( $vereinswerk_file . '/index.php' ) ) {
	chdir( $vereinswerk_file );
	require $vereinswerk_file . '/index.php';
	return true;
}
chdir( __DIR__ . '/wordpress' );
require __DIR__ . '/wordpress/index.php';
