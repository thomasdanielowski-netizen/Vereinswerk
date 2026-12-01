<?php
/**
 * Test-IDs (Testkatalog): T-PERF-FONTS.
 *
 * Schriften in Latin und Latin-Ext (Freigabe 21, Teil): Designs binden beide Teilmengen mit
 * unicode-range ein; gespeicherte Schriftpaare aus älteren Versionen werden beim Ausliefern
 * ergänzt.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\FontSubsets;

/**
 * Schriftteilmengen.
 */
class FontSubsetsTest extends WP_UnitTestCase {

	/**
	 * Alte Schnittdefinition (0.10.3): ohne unicodeRange.
	 */
	private function old_families(): array {
		return array(
			array(
				'slug'       => 'body',
				'fontFamily' => 'Inter, sans-serif',
				'fontFace'   => array(
					array(
						'fontFamily' => 'Inter',
						'fontStyle'  => 'normal',
						'fontWeight' => '400 700',
						'src'        => array( 'file:./assets/fonts/inter/inter-normal.woff2' ),
					),
				),
			),
		);
	}

	public function test_ranges_match_the_font_build_configuration(): void {
		$config = json_decode( (string) file_get_contents( dirname( __DIR__, 2 ) . '/tools/fonts/fonts.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		$this->assertSame( str_replace( ' ', '', FontSubsets::LATIN ), $config['subsets']['latin']['unicodes'] );
		$this->assertSame( str_replace( ' ', '', FontSubsets::LATIN_EXT ), $config['subsets']['latin-ext']['unicodes'] );
	}

	public function test_every_design_loads_both_subsets_of_every_face(): void {
		foreach ( array_keys( DesignManager::designs() ) as $slug ) {
			$data  = DesignManager::factory_data( $slug );
			$faces = array();
			foreach ( $data['settings']['typography']['fontFamilies'] as $family ) {
				foreach ( (array) ( $family['fontFace'] ?? array() ) as $face ) {
					$faces[ $face['src'][0] ] = $face['unicodeRange'] ?? null;
				}
			}
			$this->assertNotEmpty( $faces, $slug );
			foreach ( $faces as $src => $range ) {
				$ext = str_ends_with( $src, '-ext.woff2' );
				$this->assertSame( $ext ? FontSubsets::LATIN_EXT : FontSubsets::LATIN, $range, "{$slug}: {$src}" );
				$this->assertFileExists( get_template_directory() . '/' . substr( $src, 7 ) );
				if ( ! $ext ) {
					$this->assertArrayHasKey( substr( $src, 0, -6 ) . '-ext.woff2', $faces, "{$slug}: Latin-Ext zu {$src}" );
				}
			}
		}
	}

	public function test_stored_font_pairs_from_older_versions_get_latin_ext(): void {
		$fixed = FontSubsets::with_subsets( $this->old_families() );
		$faces = $fixed[0]['fontFace'];
		$this->assertCount( 2, $faces );
		$this->assertSame( FontSubsets::LATIN, $faces[0]['unicodeRange'] );
		$this->assertSame( array( 'file:./assets/fonts/inter/inter-normal-ext.woff2' ), $faces[1]['src'] );
		$this->assertSame( FontSubsets::LATIN_EXT, $faces[1]['unicodeRange'] );
		$this->assertSame( '400 700', $faces[1]['fontWeight'] );
		// Schon geteilte Definitionen und fremde Schriften bleiben unverändert.
		$this->assertSame( $fixed, FontSubsets::with_subsets( $fixed ) );
		$foreign = array(
			array(
				'slug'     => 'x',
				'fontFace' => array( array( 'src' => array( 'https://example.org/x.woff2' ) ) ),
			),
		);
		$this->assertSame( $foreign, FontSubsets::with_subsets( $foreign ) );
	}

	public function test_user_layer_fixes_saved_styles_without_changing_the_database(): void {
		$stored = array(
			'version'  => 3,
			'settings' => array( 'typography' => array( 'fontFamilies' => array( 'theme' => $this->old_families() ) ) ),
		);
		$data   = FontSubsets::user_layer( new WP_Theme_JSON_Data( $stored, 'custom' ) )->get_data();
		$faces  = $data['settings']['typography']['fontFamilies']['theme'][0]['fontFace'];
		$this->assertCount( 2, $faces );
		$this->assertStringEndsWith( '-ext.woff2', $faces[1]['src'][0] );
	}
}
