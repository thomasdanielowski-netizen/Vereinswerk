<?php
/**
 * Lader des gemeinsamen Wir-mittendrin-Kerns (ADR-001, Plan Schritt 4).
 *
 * Theme und Plugin enthalten je eine Kopie dieses Kerns (synchronisiert aus
 * packages/kernel-php). Jede Kopie meldet sich als Kandidat an; bei
 * `after_setup_theme` (Priorität 1) wird genau einmal die höchste Version geladen.
 *
 * @package WirMittendrin\Kernel
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WIR_MITTENDRIN_KERNEL_CANDIDATE_REGISTERED_' . md5( __DIR__ ) ) ) {
	define( 'WIR_MITTENDRIN_KERNEL_CANDIDATE_REGISTERED_' . md5( __DIR__ ), true );

	$wir_mittendrin_kernel_dir = __DIR__;
	add_filter(
		'wir_mittendrin_kernel_candidates',
		static function ( array $candidates ) use ( $wir_mittendrin_kernel_dir ): array {
			$candidates[ $wir_mittendrin_kernel_dir ] = require $wir_mittendrin_kernel_dir . '/version.php';
			return $candidates;
		}
	);
	unset( $wir_mittendrin_kernel_dir );
}

if ( ! function_exists( 'wir_mittendrin_kernel_pick' ) ) {
	/**
	 * Kernkopie mit der höchsten Version (bei gleicher Version die erste nach Verzeichnis).
	 *
	 * @param array<string,string> $candidates Verzeichnis => Version.
	 * @return string Verzeichnis oder leer.
	 */
	function wir_mittendrin_kernel_pick( array $candidates ): string {
		uksort(
			$candidates,
			static function ( $a, $b ) use ( $candidates ): int {
				$cmp = version_compare( (string) $candidates[ $b ], (string) $candidates[ $a ] );
				return 0 !== $cmp ? $cmp : strcmp( (string) $a, (string) $b );
			}
		);
		return (string) array_key_first( $candidates );
	}
}

if ( ! function_exists( 'wir_mittendrin_kernel_boot' ) ) {
	/**
	 * Lädt die höchste angemeldete Kernversion (einmalig).
	 */
	function wir_mittendrin_kernel_boot(): void {
		if ( did_action( 'wir_mittendrin_kernel_loaded' ) ) {
			return;
		}
		/**
		 * Angemeldete Kernkopien: Verzeichnis => Version.
		 *
		 * @param array<string,string> $candidates Kandidaten.
		 */
		$candidates = (array) apply_filters( 'wir_mittendrin_kernel_candidates', array() );
		if ( array() === $candidates ) {
			return;
		}
		$dir = wir_mittendrin_kernel_pick( $candidates );
		require_once $dir . '/autoload.php';
		\WirMittendrin\Kernel\V1\Kernel::boot( $dir, (string) $candidates[ $dir ] );
	}
	add_action( 'after_setup_theme', 'wir_mittendrin_kernel_boot', 1 );
}//end if
