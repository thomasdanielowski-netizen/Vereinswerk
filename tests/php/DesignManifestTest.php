<?php
/**
 * Test-IDs (Testkatalog): T-UNIT-DESIGN-MANIFEST.
 *
 * Designs per Filter `wir_mittendrin_designs`: Gültige Einträge erscheinen, ungültige werden
 * verworfen. Ein fehlerhaftes design.json führt zu Standardwerten statt zu einem Fehler. Das
 * formale Schema für design.json prüft tools/check-theme-json.mjs (schemas/design.schema.json).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\Layout;

/**
 * Design-Manifeste.
 */
class DesignManifestTest extends WP_UnitTestCase {

	/**
	 * Testverzeichnis mit theme.json (und optional design.json).
	 *
	 * @param string      $theme_json Inhalt der theme.json.
	 * @param string|null $manifest   Inhalt der design.json.
	 */
	private function design_dir( string $theme_json, ?string $manifest = null ): string {
		$dir = get_temp_dir() . 'wm-design-' . wp_generate_password( 6, false );
		wp_mkdir_p( $dir );
		file_put_contents( $dir . '/theme.json', $theme_json ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Testvorlage im Temp-Ordner.
		if ( null !== $manifest ) {
			file_put_contents( $dir . '/design.json', $manifest ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Testvorlage im Temp-Ordner.
		}
		return $dir;
	}

	/**
	 * Entwickler-Warnungen von wp_json_file_decode() bei kaputtem JSON sammeln statt den Test
	 * abzubrechen (beabsichtigt: Fehlerhafte Dateien melden sich so auf Testseiten).
	 *
	 * @param callable $run Ablauf.
	 * @return array{0: mixed, 1: string[]}
	 */
	private function collecting_warnings( callable $run ): array {
		$warnings = array();
		set_error_handler( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- nur im Test.
			static function ( int $no, string $message ) use ( &$warnings ): bool {
				$warnings[] = $message;
				return true;
			},
			E_USER_WARNING | E_USER_NOTICE
		);
		try {
			return array( $run(), $warnings );
		} finally {
			restore_error_handler();
		}
	}

	/**
	 * Designs mit zusätzlichen Einträgen aus dem Filter.
	 *
	 * @param array<mixed, mixed> $extra Einträge.
	 * @return array<string, mixed>
	 */
	private function designs_with( array $extra ): array {
		$add = static fn( array $designs ): array => $designs + $extra;
		add_filter( 'wir_mittendrin_designs', $add );
		try {
			return DesignManager::designs();
		} finally {
			remove_filter( 'wir_mittendrin_designs', $add );
		}
	}

	public function test_invalid_registrations_are_rejected(): void {
		$valid                      = $this->design_dir( '{"version":3,"title":"Gut"}' );
		$broken                     = $this->design_dir( '{"version":3,' );
		$entry                      = static fn( string $dir ): array => array(
			'title' => 'X',
			'file'  => $dir . '/theme.json',
			'dir'   => $dir,
		);
		list( $designs, $warnings ) = $this->collecting_warnings(
			fn() => $this->designs_with(
				array(
					'gut'            => $entry( $valid ),
					'kaputtes-json'  => $entry( $broken ),
					'fehlende-datei' => $entry( $valid . '-gibt-es-nicht' ),
					'Gross Schrift'  => $entry( $valid ),
					'ohne-angaben'   => 'theme.json',
					'falsche-datei'  => array(
						'title' => 'X',
						'file'  => $valid . '/design.css',
						'dir'   => $valid,
					),
				)
			)
		);
		$this->assertCount( 1, $warnings, 'kaputtes JSON wird gemeldet' );
		$this->assertArrayHasKey( 'gut', $designs );
		foreach ( array( 'kaputtes-json', 'fehlende-datei', 'Gross Schrift', 'ohne-angaben', 'falsche-datei' ) as $slug ) {
			$this->assertArrayNotHasKey( $slug, $designs, $slug );
		}
		foreach ( array( 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ) as $slug ) {
			$this->assertArrayHasKey( $slug, $designs, 'eigene Designs bleiben' );
		}
	}

	public function test_broken_manifest_falls_back_to_defaults(): void {
		$dir = $this->design_dir( '{"version":3,"title":"Testdesign"}', '{"header": "zentriert",' );
		$add = static function ( array $designs ) use ( $dir ): array {
			$designs['testdesign'] = array(
				'title' => 'Testdesign',
				'file'  => $dir . '/theme.json',
				'dir'   => $dir,
			);
			return $designs;
		};
		add_filter( 'wir_mittendrin_designs', $add );
		try {
			list( $manifest, $warnings ) = $this->collecting_warnings( static fn() => Layout::manifest( 'testdesign' ) );
			$this->assertSame( array(), $manifest, 'ungültiges JSON ergibt leere Angaben' );
			$this->assertCount( 1, $warnings, 'kaputtes design.json wird gemeldet' );
		} finally {
			remove_filter( 'wir_mittendrin_designs', $add );
		}
	}

	public function test_bundled_manifests_follow_the_schema_required_fields(): void {
		$schema   = wp_json_file_decode( dirname( __DIR__, 2 ) . '/schemas/design.schema.json', array( 'associative' => true ) );
		$required = $schema['required'];
		foreach ( array( 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ) as $slug ) {
			$manifest = Layout::manifest( $slug );
			foreach ( $required as $key ) {
				$this->assertArrayHasKey( $key, $manifest, "{$slug}: {$key}" );
			}
			$this->assertSame( array(), array_diff( array_keys( $manifest ), array_keys( $schema['properties'] ) ), "{$slug}: nur bekannte Felder" );
			$this->assertFileExists( get_template_directory() . '/patterns/header-' . $manifest['header'] . '.php' );
			$this->assertFileExists( get_template_directory() . '/patterns/footer-' . $manifest['footer'] . '.php' );
		}
	}
}
