<?php
/**
 * Vorschaubild des Themes (Design › Themes): Format und Herkunft.
 *
 * Befund 29.11.2026: Die Kachel zeigte nach der Umbenennung noch „Vereinswerk“. Das Bild
 * wird jetzt mit `npm run screenshot` aus „Theme Name“ in style.css erzeugt.
 *
 * @package WirMittendrin
 */

/**
 * Prüft screenshot.png und den Generator.
 */
class ThemeScreenshotTest extends WP_UnitTestCase {

	public function test_screenshot_has_the_recommended_format(): void {
		$file = get_template_directory() . '/screenshot.png';
		$this->assertFileExists( $file );
		$size = getimagesize( $file );
		$this->assertSame( array( 1200, 900 ), array( $size[0], $size[1] ), 'WordPress empfiehlt 1200 × 900 (4:3)' );
		$this->assertSame( 'image/png', $size['mime'] );
	}

	public function test_screenshot_is_generated_from_the_theme_name(): void {
		$generator = dirname( __DIR__, 2 ) . '/tools/theme-screenshot.mjs';
		$this->assertFileExists( $generator );
		$code = (string) file_get_contents( $generator ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		$this->assertStringContainsString( 'Theme Name:', $code, 'Name kommt aus style.css' );
		$this->assertSame( 'Wir-mittendrin', wp_get_theme( get_template() )->get( 'Name' ) );
	}
}
