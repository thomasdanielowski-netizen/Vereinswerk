<?php
/**
 * Minimale WP-CLI-Stubs für PHPStan (nur die genutzten Methoden).
 *
 * @package WirMittendrin
 */

// phpcs:ignoreFile -- Stub.
class WP_CLI {
	/** @param string $message Text. */
	public static function line( $message = '' ): void {}
	/** @param string $message Text. */
	public static function success( $message ): void {}
	/**
	 * @param string $message Text.
	 * @return never
	 */
	public static function error( $message ) { exit( 1 ); }
	/**
	 * @param string       $name     Befehl.
	 * @param class-string|callable $callable Umsetzung.
	 */
	public static function add_command( $name, $callable ): bool { return true; }
}
