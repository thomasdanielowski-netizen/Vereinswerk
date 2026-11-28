<?php
/**
 * Grundlegende Prüfung der Testumgebung.
 *
 * @package Vereinswerk
 */

/**
 * T-UNIT-SMOKE
 */
class SmokeTest extends WP_UnitTestCase {

	public function test_theme_and_kernel_are_loaded(): void {
		$this->assertSame( 'vereinswerk', get_template() );
		$this->assertTrue( did_action( 'vereinswerk_kernel_loaded' ) > 0 );
		$this->assertTrue( defined( 'VEREINSWERK_CORE_VERSION' ) );
	}
}
