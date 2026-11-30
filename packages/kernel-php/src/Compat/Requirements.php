<?php
/**
 * Laufzeitprüfung der Systemvoraussetzungen (ADR-002).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Compat;

defined( 'ABSPATH' ) || exit;

/**
 * Zeigt Administratoren einen verständlichen Hinweis, wenn WordPress oder PHP
 * älter als die unterstützten Mindestversionen sind.
 */
final class Requirements {

	public const MIN_WP  = '7.1';
	public const MIN_PHP = '8.3';

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_action( 'admin_notices', array( self::class, 'notice' ) );
	}

	/**
	 * Fehlende Voraussetzungen.
	 *
	 * @return string[]
	 */
	public static function problems(): array {
		$problems = array();
		$wp       = (string) get_bloginfo( 'version' );
		if ( version_compare( $wp, self::MIN_WP, '<' ) ) {
			$problems[] = sprintf(
				/* translators: 1: installed WordPress version, 2: required version. */
				__( 'WordPress %1$s is installed, but Wir-mittendrin needs at least WordPress %2$s. Please update WordPress (Dashboard › Updates) or ask your hosting provider.', 'wir-mittendrin-kernel' ),
				$wp,
				self::MIN_WP
			);
		}
		if ( version_compare( PHP_VERSION, self::MIN_PHP, '<' ) ) {
			$problems[] = sprintf(
				/* translators: 1: installed PHP version, 2: required version. */
				__( 'Your server uses PHP %1$s, but Wir-mittendrin needs at least PHP %2$s. Your hosting provider can usually change this in the customer area.', 'wir-mittendrin-kernel' ),
				PHP_VERSION,
				self::MIN_PHP
			);
		}
		return $problems;
	}

	/**
	 * Admin-Hinweis.
	 */
	public static function notice(): void {
		if ( ! current_user_can( 'update_core' ) ) {
			return;
		}
		foreach ( self::problems() as $problem ) {
			printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $problem ) );
		}
	}
}
