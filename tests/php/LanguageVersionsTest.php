<?php
/**
 * Fassungen in Einfacher und Leichter Sprache (W07, T-UNIT-TOOLBAR-LANGVERSIONS).
 *
 * @package WirMittendrinCore
 */

use WirMittendrin\Core\Modules\LanguageVersions;

/**
 * @covers \WirMittendrin\Core\Modules\LanguageVersions
 */
class LanguageVersionsTest extends WP_UnitTestCase {

	public function test_meta_is_registered_for_pages_with_rights(): void {
		// Andere Tests setzen die Meta-Registrierung zurück; die Registrierung ist idempotent.
		if ( ! registered_meta_key_exists( 'post', LanguageVersions::META_EASY, 'page' ) ) {
			LanguageVersions::register_meta();
		}
		$this->assertTrue( registered_meta_key_exists( 'post', LanguageVersions::META_EASY, 'page' ) );
		$this->assertTrue( registered_meta_key_exists( 'post', LanguageVersions::META_SIMPLE, 'page' ) );
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertFalse( current_user_can( 'edit_post_meta', $page, LanguageVersions::META_EASY ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertTrue( current_user_can( 'edit_post_meta', $page, LanguageVersions::META_EASY ) );
	}

	public function test_versions_and_way_back(): void {
		$original = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$easy     = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$simple   = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'draft',
			)
		);
		update_post_meta( $original, LanguageVersions::META_EASY, $easy );
		update_post_meta( $original, LanguageVersions::META_SIMPLE, $simple );
		$versions = LanguageVersions::versions( $original );
		$this->assertSame( get_permalink( $easy ), $versions['easy'] );
		$this->assertNull( $versions['simple'], 'Entwürfe zählen nicht (nichts vortäuschen)' );
		$this->assertNull( $versions['original'] );
		$this->assertSame( $original, LanguageVersions::original_of( $easy ) );
		$this->assertSame( get_permalink( $original ), LanguageVersions::versions( $easy )['original'] );
		$filtered = apply_filters(
			'wir_mittendrin_language_versions',
			array(
				'simple'   => null,
				'easy'     => null,
				'original' => null,
			),
			$original
		);
		$this->assertSame( get_permalink( $easy ), $filtered['easy'] );
		$this->assertArrayHasKey( 'simple', $filtered );
		$this->assertSame( 1, (int) apply_filters( 'wir_mittendrin_language_versions_count', 0 ) );
		// Nach dem Löschen der Zuordnung ist der Weg zurück weg (Zwischenspeicher wird ungültig).
		delete_post_meta( $original, LanguageVersions::META_EASY );
		clean_post_cache( $original );
		$this->assertNull( LanguageVersions::original_of( $easy ) );
	}

	public function test_self_reference_is_ignored(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_post_meta( $page, LanguageVersions::META_EASY, $page );
		$this->assertNull( LanguageVersions::versions( $page )['easy'] );
		$this->assertNull( LanguageVersions::original_of( $page ) );
	}

	public function test_block_and_automatic_link_back(): void {
		$original = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Über uns',
			)
		);
		$easy     = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_post_meta( $original, LanguageVersions::META_SIMPLE, $easy );
		$this->go_to( get_permalink( $easy ) );
		$html = LanguageVersions::render_original( array( 'label' => 'Zurück' ) );
		$this->assertStringContainsString( 'class="wm-original-version"', $html );
		$this->assertStringContainsString( 'href="' . esc_url( get_permalink( $original ) ) . '"', $html );
		$this->assertStringContainsString( '>Zurück</a>', $html );
		$this->go_to( get_permalink( $original ) );
		$this->assertSame( '', LanguageVersions::render_original( array() ), 'auf der Ausgangsseite nichts' );
		$this->assertTrue( WP_Block_Type_Registry::get_instance()->is_registered( 'wir-mittendrin/original-version' ) );
	}
}
