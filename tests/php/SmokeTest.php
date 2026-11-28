<?php
/**
 * Grundlegende Prüfung der Testumgebung.
 *
 * @package WirMittendrin
 */

/**
 * T-UNIT-SMOKE
 */
class SmokeTest extends WP_UnitTestCase {

	public function test_theme_and_kernel_are_loaded(): void {
		$this->assertSame( 'wir-mittendrin', get_template() );
		$this->assertTrue( did_action( 'wir_mittendrin_kernel_loaded' ) > 0 );
		$this->assertTrue( defined( 'WIR_MITTENDRIN_CORE_VERSION' ) );
	}
}
