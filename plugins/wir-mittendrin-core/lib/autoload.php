<?php
/**
 * Autoloader der mitgelieferten Bibliotheken (mit Namensraum-Präfix per Strauss, ADR-008):
 * bacon/bacon-qr-code 3.0.1 (nur Encoder, BSD-2-Clause) und dasprid/enum (BSD-2-Clause).
 * Neu erzeugen: tools/vendor/qr/README.md.
 *
 * @package WirMittendrinCore
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( string $class_name ): void {
		$map = array(
			'WirMittendrin\\Core\\Vendor\\BaconQrCode\\'   => __DIR__ . '/bacon-qr-code/',
			'WirMittendrin\\Core\\Vendor\\DASPRiD\\Enum\\' => __DIR__ . '/dasprid-enum/',
		);
		foreach ( $map as $prefix => $dir ) {
			if ( 0 === strpos( $class_name, $prefix ) ) {
				$file = $dir . str_replace( '\\', '/', substr( $class_name, strlen( $prefix ) ) ) . '.php';
				if ( is_readable( $file ) ) {
					require_once $file;
				}
				return;
			}
		}
	}
);
