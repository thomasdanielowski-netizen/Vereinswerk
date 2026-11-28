<?php
/**
 * Design-Manager (Spike S2, ADR-005, Q1, E9): Wechsel ohne Datenverlust, Wiederherstellung
 * designspezifischer Anpassungen, Entwurf ohne Kollision mit dem Site Editor, folgenlose Vorschau.
 *
 * @package Vereinswerk
 */

use Vereinswerk\Theme\Design\DesignManager;

/**
 * @covers \Vereinswerk\Theme\Design\DesignManager
 */
class DesignManagerTest extends WP_UnitTestCase {

	private int $admin;

	public function set_up(): void {
		parent::set_up();
		$this->admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $this->admin );
		delete_option( DesignManager::OPTION );
		wp_clean_theme_json_cache();
	}

	public function tear_down(): void {
		unset( $_GET[ DesignManager::PREVIEW_PARAM ], $_GET['_wpnonce'], $_GET[ DesignManager::PREVIEW_DRAFT ] );
		parent::tear_down();
	}

	private function customize( string $path, $value ): void {
		$data = DesignManager::set_path( DesignManager::current_user_data(), $path, $value );
		wp_update_post(
			array(
				'ID'           => WP_Theme_JSON_Resolver::get_user_global_styles_post_id(),
				'post_content' => wp_slash( (string) wp_json_encode( $data ) ),
			)
		);
		wp_clean_theme_json_cache();
	}

	public function test_designs_are_discovered(): void {
		$designs = DesignManager::designs();
		$this->assertArrayHasKey( 'gemeinschaft', $designs );
		$this->assertArrayHasKey( 'klarheit', $designs );
		$this->assertSame( 'gemeinschaft', DesignManager::active() );
	}

	public function test_switching_back_and_forth_restores_customizations_and_keeps_content(): void {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:paragraph --><p>Inhalt</p><!-- /wp:paragraph -->',
			)
		);
		$this->customize( 'styles.color.text', '#111111' );

		$this->assertTrue( DesignManager::switch_to( 'klarheit' ) );
		$this->assertSame( 'klarheit', DesignManager::active() );
		$klarheit = DesignManager::current_user_data();
		$this->assertSame( '4px', $klarheit['styles']['elements']['button']['border']['radius'] );
		$this->assertArrayNotHasKey( 'text', $klarheit['styles']['color'] ?? array(), 'Anpassungen eines Designs gelten nicht für das andere.' );

		$this->customize( 'styles.color.background', '#fafafa' );
		$this->assertTrue( DesignManager::switch_to( 'gemeinschaft' ) );
		$this->assertSame( '#111111', DesignManager::current_user_data()['styles']['color']['text'], 'Anpassungen von Gemeinschaft wurden wiederhergestellt.' );

		$this->assertTrue( DesignManager::switch_to( 'klarheit' ) );
		$this->assertSame( '#fafafa', DesignManager::current_user_data()['styles']['color']['background'], 'Anpassungen von Klarheit wurden wiederhergestellt.' );

		$this->assertSame( '<!-- wp:paragraph --><p>Inhalt</p><!-- /wp:paragraph -->', get_post( $page )->post_content, 'Inhalte bleiben unverändert.' );
		$this->assertGreaterThanOrEqual( 3, count( wp_get_post_revisions( WP_Theme_JSON_Resolver::get_user_global_styles_post_id() ) ), 'Jeder Wechsel ist als Revision wiederherstellbar.' );
	}

	public function test_unknown_design_is_rejected(): void {
		$this->assertWPError( DesignManager::switch_to( 'gibt-es-nicht' ) );
	}

	public function test_reset_only_affects_design_settings(): void {
		$this->customize( 'styles.color.text', '#123456' );
		$this->assertTrue( DesignManager::reset( 'gemeinschaft' ) );
		$this->assertArrayNotHasKey( 'text', DesignManager::current_user_data()['styles']['color'] ?? array() );
	}

	public function test_draft_is_merged_with_independent_site_editor_change(): void {
		DesignManager::save_draft( array( 'styles.elements.button.border.radius' => '2px' ) );
		$this->customize( 'styles.color.text', '#222222' ); // Jemand ändert etwas anderes im Site Editor.

		$result = DesignManager::publish_draft();
		$this->assertIsArray( $result );
		$this->assertContains( 'styles.color.text', $result['merged'] );
		$data = DesignManager::current_user_data();
		$this->assertSame( '2px', $data['styles']['elements']['button']['border']['radius'] );
		$this->assertSame( '#222222', $data['styles']['color']['text'], 'Die Änderung aus dem Site Editor bleibt erhalten.' );
	}

	public function test_draft_conflicting_with_site_editor_change_is_not_published(): void {
		DesignManager::save_draft( array( 'styles.color.text' => '#ff0000' ) );
		$this->customize( 'styles.color.text', '#00aa00' ); // Dieselbe Eigenschaft im Site Editor geändert.

		$result = DesignManager::publish_draft();
		$this->assertWPError( $result );
		$this->assertSame( 'vereinswerk_design_conflict', $result->get_error_code() );
		$this->assertSame( '#00aa00', DesignManager::current_user_data()['styles']['color']['text'], 'Nichts wurde überschrieben.' );
		$this->assertNotEmpty( DesignManager::state()['draft']['changes'], 'Der Entwurf bleibt erhalten.' );
	}

	public function test_preview_requires_capability_and_nonce_and_writes_nothing(): void {
		global $wpdb;
		$this->customize( 'styles.color.text', '#333333' );

		// Ohne Nonce: keine Vorschau.
		$_GET[ DesignManager::PREVIEW_PARAM ] = 'klarheit';
		$this->assertNull( DesignManager::requested_preview() );

		// Gültig für Administratoren.
		$_GET['_wpnonce'] = wp_create_nonce( DesignManager::NONCE_ACTION );
		$this->assertSame( 'klarheit', DesignManager::requested_preview() );

		$before_posts   = $wpdb->get_var( "SELECT MD5(GROUP_CONCAT(ID || post_content || post_modified)) FROM {$wpdb->posts}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$before_options = $wpdb->get_var( "SELECT COUNT(*) || MAX(option_id) FROM {$wpdb->options}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_clean_theme_json_cache();
		$settings = wp_get_global_settings();
		$this->assertSame( '#0B4F8A', strtoupper( wp_list_pluck( $settings['color']['palette']['custom'] ?? array(), 'color', 'slug' )['primary'] ?? '' ), 'Die Vorschau zeigt das Zieldesign.' );
		$this->assertSame( $before_posts, $wpdb->get_var( "SELECT MD5(GROUP_CONCAT(ID || post_content || post_modified)) FROM {$wpdb->posts}" ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$this->assertSame( $before_options, $wpdb->get_var( "SELECT COUNT(*) || MAX(option_id) FROM {$wpdb->options}" ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$this->assertSame( 'gemeinschaft', DesignManager::active(), 'Die veröffentlichte Seite bleibt unverändert.' );

		// Redakteure und anonyme Besucher bekommen keine Vorschau, auch mit Parametern.
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertNull( DesignManager::requested_preview() );
		wp_set_current_user( 0 );
		$this->assertNull( DesignManager::requested_preview() );
	}

	public function test_diff_paths_and_hash(): void {
		$a = array(
			'styles' => array(
				'color' => array(
					'text'       => '#000',
					'background' => '#fff',
				),
			),
		);
		$b = array(
			'styles' => array(
				'color' => array(
					'text'       => '#111',
					'background' => '#fff',
				),
			),
		);
		$this->assertSame( array( 'styles.color.text' ), DesignManager::diff_paths( $a, $b ) );
		$this->assertSame( array( 'styles.color.text', 'styles.color.background' ), DesignManager::diff_paths( array( 'version' => 3 ), $a ), 'Fehlende Teilbäume werden blattgenau verglichen.' );
		$this->assertSame(
			DesignManager::hash(
				array(
					'b' => 1,
					'a' => 2,
				)
			),
			DesignManager::hash(
				array(
					'a' => 2,
					'b' => 1,
				)
			)
		);
	}
}
