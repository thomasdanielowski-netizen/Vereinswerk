<?php
/**
 * Router für den eingebauten PHP-Server (nur lokale Entwicklung, ADR-024).
 * Liefert vorhandene Dateien direkt aus und leitet alles andere an WordPress weiter.
 *
 * @package WirMittendrin
 */

$wir_mittendrin_path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
$wir_mittendrin_file = __DIR__ . '/wordpress' . $wir_mittendrin_path;

// Mit WIR_MITTENDRIN_COMPRESS=1 komprimiert der Server wie ein üblicher Webhoster (gzip für Text
// und HTML). Nur für die Performance-Messung (Phase 8-3): Die Budgets gelten für übertragene,
// komprimierte Größen; der eingebaute PHP-Server komprimiert sonst nicht.
$wir_mittendrin_gzip = '1' === getenv( 'WIR_MITTENDRIN_COMPRESS' )
	&& str_contains( (string) ( $_SERVER['HTTP_ACCEPT_ENCODING'] ?? '' ), 'gzip' );

if ( '/' !== $wir_mittendrin_path && file_exists( $wir_mittendrin_file ) && ! is_dir( $wir_mittendrin_file ) ) {
	if ( str_ends_with( $wir_mittendrin_file, '.php' ) ) {
		chdir( dirname( $wir_mittendrin_file ) );
		require $wir_mittendrin_file;
		return true;
	}
	$wir_mittendrin_types = array(
		'css'  => 'text/css; charset=UTF-8',
		'js'   => 'text/javascript; charset=UTF-8',
		'mjs'  => 'text/javascript; charset=UTF-8',
		'json' => 'application/json',
		'svg'  => 'image/svg+xml',
	);
	$wir_mittendrin_ext   = strtolower( pathinfo( $wir_mittendrin_file, PATHINFO_EXTENSION ) );
	if ( $wir_mittendrin_gzip && isset( $wir_mittendrin_types[ $wir_mittendrin_ext ] ) ) {
		header( 'Content-Type: ' . $wir_mittendrin_types[ $wir_mittendrin_ext ] );
		header( 'Content-Encoding: gzip' );
		header( 'Vary: Accept-Encoding' );
		header( 'Cache-Control: public, max-age=31536000' );
		echo gzencode( (string) file_get_contents( $wir_mittendrin_file ), 6 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- statische Datei.
		return true;
	}
	return false;
}
if ( $wir_mittendrin_gzip ) {
	ob_start( 'ob_gzhandler' );
}
if ( is_dir( $wir_mittendrin_file ) && file_exists( $wir_mittendrin_file . '/index.php' ) ) {
	chdir( $wir_mittendrin_file );
	require $wir_mittendrin_file . '/index.php';
	return true;
}
chdir( __DIR__ . '/wordpress' );
require __DIR__ . '/wordpress/index.php';
