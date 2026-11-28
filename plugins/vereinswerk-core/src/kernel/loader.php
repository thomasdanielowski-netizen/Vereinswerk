<?php
/**
 * Lader des gemeinsamen Vereinswerk-Kerns (ADR-001, Plan Schritt 4).
 *
 * Theme und Plugin enthalten je eine Kopie dieses Kerns (synchronisiert aus
 * packages/kernel-php). Jede Kopie meldet sich als Kandidat an; bei
 * `after_setup_theme` (Priorität 1) wird genau einmal die höchste Version geladen.
 *
 * @package Vereinswerk\Kernel
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'VEREINSWERK_KERNEL_CANDIDATE_REGISTERED_' . md5( __DIR__ ) ) ) {
	define( 'VEREINSWERK_KERNEL_CANDIDATE_REGISTERED_' . md5( __DIR__ ), true );

	$vereinswerk_kernel_dir = __DIR__;
	add_filter(
		'vereinswerk_kernel_candidates',
		static function ( array $candidates ) use ( $vereinswerk_kernel_dir ): array {
			$candidates[ $vereinswerk_kernel_dir ] = require $vereinswerk_kernel_dir . '/version.php';
			return $candidates;
		}
	);
	unset( $vereinswerk_kernel_dir );
}

if ( ! function_exists( 'vereinswerk_kernel_boot' ) ) {
	/**
	 * Lädt die höchste angemeldete Kernversion (einmalig).
	 */
	function vereinswerk_kernel_boot(): void {
		if ( did_action( 'vereinswerk_kernel_loaded' ) ) {
			return;
		}
		/**
		 * Angemeldete Kernkopien: Verzeichnis => Version.
		 *
		 * @param array<string,string> $candidates Kandidaten.
		 */
		$candidates = (array) apply_filters( 'vereinswerk_kernel_candidates', array() );
		if ( array() === $candidates ) {
			return;
		}
		uksort(
			$candidates,
			static function ( $a, $b ) use ( $candidates ): int {
				$cmp = version_compare( $candidates[ $b ], $candidates[ $a ] );
				return 0 !== $cmp ? $cmp : strcmp( (string) $a, (string) $b );
			}
		);
		$dir = (string) array_key_first( $candidates );
		require_once $dir . '/autoload.php';
		\Vereinswerk\Kernel\V1\Kernel::boot( $dir, (string) $candidates[ $dir ] );
	}
	add_action( 'after_setup_theme', 'vereinswerk_kernel_boot', 1 );
}//end if
