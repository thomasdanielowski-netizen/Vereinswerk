<?php
/**
 * Gemeinsamer Kern von Wir-mittendrin.
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1;

use WirMittendrin\Kernel\V1\Compat\Requirements;
use WirMittendrin\Kernel\V1\Editor\UsageIndex;
use WirMittendrin\Kernel\V1\Editor\UserMode;
use WirMittendrin\Kernel\V1\Organization\Organization;
use WirMittendrin\Kernel\V1\Privacy\Defaults;
use WirMittendrin\Kernel\V1\Render\HiddenSections;
use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\RestController;
use WirMittendrin\Kernel\V1\Settings\Store;
use WirMittendrin\Kernel\V1\Updates\SignatureVerifier;

defined( 'ABSPATH' ) || exit;

/**
 * Einstiegspunkt und Dienst-Container des Kerns.
 *
 * Theme und Plugin greifen über `Kernel::instance()` bzw. die Action
 * `wir_mittendrin_kernel_loaded` auf die Dienste zu.
 *
 * Text-Domain: Im Quellcode steht 'wir-mittendrin-kernel'. tools/sync-kernel.mjs ersetzt sie je
 * Kopie durch 'wir-mittendrin' (Theme) bzw. 'wir-mittendrin-core' (Plugin), damit jedes Paket die
 * Kern-Texte über seine eigenen Sprachdateien übersetzt.
 */
final class Kernel {

	/**
	 * Geladene Instanz.
	 *
	 * @var Kernel|null
	 */
	private static ?Kernel $instance = null;

	/**
	 * Konstruktor.
	 *
	 * @param string   $dir      Verzeichnis der geladenen Kernkopie.
	 * @param string   $version  Version der geladenen Kernkopie.
	 * @param Registry $registry Einstellungs-Registry.
	 * @param Store    $store    Einstellungsspeicher.
	 */
	private function __construct(
		public readonly string $dir,
		public readonly string $version,
		public readonly Registry $registry,
		public readonly Store $store
	) {}

	/**
	 * Startet den Kern einmalig.
	 *
	 * @param string $dir     Verzeichnis der Kernkopie.
	 * @param string $version Version.
	 */
	public static function boot( string $dir, string $version ): void {
		if ( null !== self::$instance ) {
			return;
		}
		$registry       = new Registry();
		self::$instance = new self( $dir, $version, $registry, new Store( $registry ) );

		Requirements::register();
		( new RestController( $registry, self::$instance->store ) )->register();
		Organization::register( $registry, self::$instance->store );
		HiddenSections::register();
		UserMode::register();
		UsageIndex::register();
		SignatureVerifier::register();
		Defaults::register();

		/**
		 * Der Kern ist geladen; Theme und Plugin registrieren hier ihre Einstellungen.
		 *
		 * @param Kernel $kernel Kern.
		 */
		do_action( 'wir_mittendrin_kernel_loaded', self::$instance );
	}

	/**
	 * Liefert die geladene Instanz (nach `after_setup_theme`).
	 *
	 * @throws \LogicException Wenn der Kern noch nicht geladen ist.
	 */
	public static function instance(): Kernel {
		if ( null === self::$instance ) {
			throw new \LogicException( 'Wir-mittendrin kernel is not loaded yet. Use the wir_mittendrin_kernel_loaded action.' );
		}
		return self::$instance;
	}

	/**
	 * Nur für Tests: Instanz zurücksetzen.
	 *
	 * @internal
	 */
	public static function reset_for_tests(): void {
		self::$instance = null;
	}
}
