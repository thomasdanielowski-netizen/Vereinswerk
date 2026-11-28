<?php
/**
 * PSR-4-Autoloader für den Kern (keine Composer-Laufzeitabhängigkeit).
 *
 * @package Vereinswerk\Kernel
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'Vereinswerk\\Kernel\\V1\\';
		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}
		$file = __DIR__ . '/' . str_replace( '\\', '/', substr( $class_name, strlen( $prefix ) ) ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);
