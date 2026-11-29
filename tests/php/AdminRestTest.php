<?php
/**
 * Verwaltung Phase 4b-1: Rechte-Matrix, Übersicht, Verwendungsanzeige, Design-Routen
 * (Zusammenfassung, Sicherungen, Konflikt) – T-SEC-CAPS, T-E2E-COCKPIT-Grundlage,
 * T-UNIT-DESIGN-RESET, T-UNIT-BACKUP-SETTINGS (Designs).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Admin\AdminShell;
use WirMittendrin\Theme\Admin\Capabilities;
use WirMittendrin\Theme\Admin\Cockpit;
use WirMittendrin\Theme\Admin\MediaFilter;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\Manifest;

/**
 * @covers \WirMittendrin\Theme\Admin\AdminRestController
 * @covers \WirMittendrin\Theme\Admin\Capabilities
 * @covers \WirMittendrin\Theme\Admin\Cockpit
 * @covers \WirMittendrin\Theme\Admin\MediaFilter
 * @covers \WirMittendrin\Theme\Admin\AdminShell
 * @covers \WirMittendrin\Theme\Design\DesignRestController
 * @covers \WirMittendrin\Theme\Design\Manifest
 */
class AdminRestTest extends WP_Test_REST_TestCase {

	/**
	 * Benutzer je Rolle.
	 *
	 * @var array<string,int>
	 */
	private array $users = array();

	public function set_up(): void {
		parent::set_up();
		foreach ( array( 'administrator', 'editor', 'author', 'contributor', 'subscriber' ) as $role ) {
			$this->users[ $role ] = self::factory()->user->create( array( 'role' => $role ) );
		}
		delete_option( DesignManager::OPTION );
		delete_option( DesignManager::BACKUPS );
		wp_clean_theme_json_cache();
		do_action( 'rest_api_init' );
	}

	public function tear_down(): void {
		remove_all_filters( 'wir_mittendrin_capability_map' );
		remove_all_filters( 'wir_mittendrin_cockpit_checks' );
		parent::tear_down();
	}

	private function request( string $method, string $path, array $body = array() ): WP_REST_Response {
		$request = new WP_REST_Request( $method, '/wir-mittendrin/v1' . $path );
		if ( $body ) {
			$request->set_header( 'Content-Type', 'application/json' );
			$request->set_body( (string) wp_json_encode( $body ) );
		}
		return rest_get_server()->dispatch( $request );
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

	/**
	 * Rechte-Matrix (T-SEC-CAPS): Sichtbarkeit und Zugriff je Rolle, serverseitig.
	 */
	public function test_capability_matrix_per_role(): void {
		$expected = array(
			'administrator' => array( 200, 200, 200 ),
			'editor'        => array( 200, 403, 403 ),
			'author'        => array( 200, 403, 403 ),
			'contributor'   => array( 200, 403, 403 ),
			'subscriber'    => array( 403, 403, 403 ),
		);
		foreach ( $expected as $role => $codes ) {
			wp_set_current_user( $this->users[ $role ] );
			$this->assertSame( $codes[0], $this->request( 'GET', '/cockpit' )->get_status(), "$role: Übersicht" );
			$this->assertSame( $codes[1], $this->request( 'GET', '/designs' )->get_status(), "$role: Designs" );
			$this->assertSame( $codes[2], $this->request( 'GET', '/usage' )->get_status(), "$role: Verwendung" );
		}
		wp_set_current_user( 0 );
		$this->assertSame( 401, $this->request( 'GET', '/cockpit' )->get_status() );
		$this->assertSame( 401, $this->request( 'POST', '/designs/switch', array( 'design' => 'klarheit' ) )->get_status() );
		wp_set_current_user( $this->users['editor'] );
		$this->assertSame( 403, $this->request( 'POST', '/designs/switch', array( 'design' => 'klarheit' ) )->get_status() );
		$this->assertSame( 'gemeinschaft', DesignManager::active() );
	}

	public function test_capability_map_is_filterable_but_never_empty(): void {
		add_filter(
			'wir_mittendrin_capability_map',
			static fn( array $map ): array => array_merge(
				$map,
				array(
					'design' => 'edit_others_posts',
					'manage' => '',
				)
			)
		);
		$this->assertSame( 'edit_others_posts', Capabilities::cap( 'design' ) );
		$this->assertSame( 'manage_options', Capabilities::cap( 'manage' ), 'leerer Wert fällt auf den Standard zurück' );
		wp_set_current_user( $this->users['editor'] );
		$this->assertSame( 200, $this->request( 'GET', '/designs' )->get_status() );
	}

	public function test_bootstrap_only_contains_what_the_user_may_see(): void {
		wp_set_current_user( $this->users['editor'] );
		$boot = AdminShell::bootstrap();
		$this->assertNull( $boot['activeDesign'] );
		$this->assertFalse( $boot['can']['design'] );
		$this->assertFalse( $boot['can']['manage'] );
		$this->assertTrue( $boot['can']['content'] );
		$this->assertSame( 'beginner', $boot['user']['mode'] );

		wp_set_current_user( $this->users['administrator'] );
		$boot = AdminShell::bootstrap();
		$this->assertSame( 'gemeinschaft', $boot['activeDesign']['slug'] );
		$this->assertTrue( $boot['can']['manage'] );
	}

	public function test_cockpit_counts_lists_and_checks(): void {
		wp_set_current_user( $this->users['administrator'] );
		self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Über uns',
			)
		);
		self::factory()->post->create(
			array(
				'post_title'  => 'Sommerfest',
				'post_status' => 'draft',
			)
		);
		$attachment = self::factory()->attachment->create( array( 'post_mime_type' => 'image/jpeg' ) );

		$response = $this->request( 'GET', '/cockpit' );
		$this->assertSame( 'private, no-store', $response->get_headers()['Cache-Control'] );
		$data = $response->get_data();
		$this->assertSame( 1, $data['counts']['pages'] );
		$this->assertSame( 1, $data['counts']['drafts'] );
		$this->assertSame( 'Sommerfest', $data['drafts'][0]['title'] );
		$this->assertSame( 'gemeinschaft', $data['design']['slug'] );

		$ids = wp_list_pluck( $data['checks'], 'status', 'id' );
		$this->assertSame( 'todo', $ids['imprint'] );
		$this->assertSame( 'todo', $ids['logo'] );
		$this->assertSame( 'todo', $ids['alt-texts'], 'Bild ohne Alternativtext' );
		$this->assertArrayHasKey( 'php', $ids, 'Systemhinweise für die Verwaltung' );
		$this->assertSame( 4, $data['setup']['total'] );

		update_post_meta( $attachment, '_wp_attachment_image_alt', 'Kinder am Hochbeet' );
		self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_name'  => 'impressum',
				'post_title' => 'Impressum',
			)
		);
		$ids = wp_list_pluck( $this->request( 'GET', '/cockpit' )->get_data()['checks'], 'status', 'id' );
		$this->assertSame( 'ok', $ids['imprint'] );
		$this->assertSame( 'ok', $ids['alt-texts'] );
		$this->assertSame( 0, MediaFilter::missing_alt_count() );
	}

	public function test_editor_sees_no_system_hints_and_no_design(): void {
		wp_set_current_user( $this->users['editor'] );
		$data = $this->request( 'GET', '/cockpit' )->get_data();
		$this->assertNull( $data['design'] );
		$groups = array_unique( wp_list_pluck( $data['checks'], 'group' ) );
		$this->assertNotContains( 'system', $groups );
		$this->assertNotContains( 'contrast', wp_list_pluck( $data['checks'], 'id' ) );
	}

	public function test_cockpit_preferences_are_per_user(): void {
		wp_set_current_user( $this->users['administrator'] );
		$saved = $this->request(
			'POST',
			'/cockpit/preferences',
			array(
				'hiddenChecks'   => array( 'smtp', 'smtp', 'PHP' ),
				'hiddenSections' => array( 'recent' ),
			)
		)->get_data();
		$this->assertSame( array( 'smtp', 'php' ), $saved['hiddenChecks'] );
		$this->assertSame( array( 'recent' ), Cockpit::preferences()['hiddenSections'] );
		wp_set_current_user( $this->users['editor'] );
		$this->assertSame( array(), Cockpit::preferences()['hiddenChecks'] );
	}

	public function test_additional_checks_via_filter_are_validated(): void {
		add_filter(
			'wir_mittendrin_cockpit_checks',
			static function ( array $checks ): array {
				$checks[] = array(
					'id'     => 'projects',
					'group'  => 'content',
					'status' => 'todo',
					'title'  => 'Noch kein Projekt',
				);
				$checks[] = array( 'id' => 'kaputt' );
				return $checks;
			}
		);
		wp_set_current_user( $this->users['administrator'] );
		$ids = wp_list_pluck( Cockpit::checks(), 'id' );
		$this->assertContains( 'projects', $ids );
		$this->assertNotContains( 'kaputt', $ids );
	}

	public function test_designs_index_contains_translatable_manifest_and_options(): void {
		wp_set_current_user( $this->users['administrator'] );
		$designs   = $this->request( 'GET', '/designs' )->get_data()['designs'];
		$tradition = wp_list_filter( $designs, array( 'slug' => 'tradition' ) );
		$tradition = reset( $tradition );
		$this->assertNotSame( '', $tradition['description'] );
		$this->assertSame( 'originalfarbe', $tradition['options'][0]['slug'] );
		$this->assertTrue( $tradition['options'][0]['contrastWarning'] );
		$this->assertFalse( $tradition['options'][0]['enabled'] );
		$this->assertSame( 'klassisch', $tradition['header']['slug'] );
		$this->assertStringEndsWith( 'designs/tradition/preview.jpg', $tradition['image'] );
		$this->assertSame( Manifest::header_labels()['klassisch'], $tradition['header']['label'] );
	}

	public function test_switch_summary_names_what_stays_changes_and_is_restored(): void {
		wp_set_current_user( $this->users['administrator'] );
		$summary = $this->request( 'GET', '/designs/klarheit/summary' )->get_data();
		$this->assertSame( 'Klarheit', $summary['title'] );
		$this->assertNull( $summary['restores'] );
		$this->assertCount( 5, $summary['stays'] );
		$this->assertStringContainsString( Manifest::header_labels()['zweizeilig'], implode( ' ', $summary['changes'] ) );

		$this->customize( 'styles.color.text', '#123456' );
		DesignManager::switch_to( 'klarheit' );
		$back = $this->request( 'GET', '/designs/gemeinschaft/summary' )->get_data();
		$this->assertNotNull( $back['restores']['savedAt'] );
		$this->assertSame( 404, $this->request( 'GET', '/designs/gibtesnicht/summary' )->get_status() );
	}

	/**
	 * T-UNIT-DESIGN-RESET: Zurücksetzen legt eine Sicherung an, die sich wiederherstellen lässt.
	 */
	public function test_reset_creates_backup_that_can_be_restored(): void {
		wp_set_current_user( $this->users['administrator'] );
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:paragraph --><p>Inhalt</p><!-- /wp:paragraph -->',
			)
		);
		$this->customize( 'styles.color.text', '#123456' );

		$this->assertSame( 200, $this->request( 'POST', '/designs/gemeinschaft/reset' )->get_status() );
		$this->assertArrayNotHasKey( 'styles', DesignManager::current_user_data() );
		$this->assertStringContainsString( 'Inhalt', get_post( $page )->post_content, 'Inhalte bleiben unverändert' );

		$backups = $this->request( 'GET', '/designs/backups' )->get_data();
		$this->assertCount( 1, $backups );
		$this->assertSame( 'reset', $backups[0]['reason'] );
		$this->assertArrayNotHasKey( 'data', $backups[0], 'Liste ohne gespeicherte Werte' );

		$this->assertSame( 200, $this->request( 'POST', '/designs/backups/' . $backups[0]['id'] . '/restore' )->get_status() );
		$this->assertSame( '#123456', DesignManager::current_user_data()['styles']['color']['text'] );
		$this->assertCount( 2, DesignManager::backups(), 'auch die Wiederherstellung ist umkehrbar' );
		$this->assertSame( 404, $this->request( 'POST', '/designs/backups/00000000-0000-4000-8000-000000000000/restore' )->get_status() );
	}

	public function test_backups_keep_the_latest_ten(): void {
		wp_set_current_user( $this->users['administrator'] );
		for ( $i = 0; $i < 12; $i++ ) {
			DesignManager::backup( 'gemeinschaft', 'reset' );
		}
		$this->assertCount( DesignManager::MAX_BACKUPS, DesignManager::backups() );
	}

	public function test_conflicting_draft_can_be_published_with_explicit_force(): void {
		wp_set_current_user( $this->users['administrator'] );
		$this->customize( 'styles.color.text', '#111111' );
		DesignManager::save_draft( array( 'styles.color.text' => '#222222' ) );
		$this->customize( 'styles.color.text', '#333333' );
		$conflict = $this->request( 'POST', '/designs/draft/publish' );
		$this->assertSame( 409, $conflict->get_status() );
		$this->assertSame( '#333333', DesignManager::current_user_data()['styles']['color']['text'] );

		$forced = $this->request( 'POST', '/designs/draft/publish', array( 'force' => true ) );
		$this->assertSame( 200, $forced->get_status() );
		$this->assertSame( '#222222', DesignManager::current_user_data()['styles']['color']['text'] );
	}

	public function test_usage_lists_pages_with_individual_card_overrides(): void {
		wp_set_current_user( $this->users['administrator'] );
		$page  = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Projekte',
				'post_content' => '<!-- wp:group {"className":"is-style-karte-rahmen","style":{"spacing":{"padding":{"top":"4rem"}}}} --><div class="wp-block-group is-style-karte-rahmen"></div><!-- /wp:group --><!-- wp:group {"className":"is-style-karte-rahmen"} --><div class="wp-block-group is-style-karte-rahmen"></div><!-- /wp:group -->',
			)
		);
		$cards = array_column( $this->request( 'GET', '/usage' )->get_data()['cards'], null, 'style' );
		$this->assertSame( 2, $cards['karte-rahmen']['elements'] );
		$this->assertSame( 1, $cards['karte-rahmen']['pages'] );
		$this->assertSame( $page, $cards['karte-rahmen']['overridden'][0]['id'] );
		$this->assertSame( array( 'padding' ), $cards['karte-rahmen']['overridden'][0]['properties'] );
		$this->assertStringContainsString( 'vw_panel=gestaltung', $cards['karte-rahmen']['overridden'][0]['editUrl'] );
		$this->assertSame( array(), $cards['karte']['overridden'] );
	}

	public function test_role_mode_is_fixed_for_editors_but_not_for_administrators(): void {
		wp_set_current_user( $this->users['administrator'] );
		$store = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
		$etag  = $store->save_draft( 'admin', array( 'mode_editor' => 'expert' ), $store->etag( 'admin' ) );
		$store->publish( 'admin', $etag );
		$this->assertSame( 'expert', \WirMittendrin\Kernel\V1\Editor\UserMode::get( $this->users['editor'] ) );
		$this->assertSame( 'beginner', \WirMittendrin\Kernel\V1\Editor\UserMode::get( $this->users['author'] ) );
		$this->assertSame( 'beginner', \WirMittendrin\Kernel\V1\Editor\UserMode::get( $this->users['administrator'] ) );
		wp_set_current_user( $this->users['editor'] );
		$this->assertTrue( AdminShell::bootstrap()['user']['modeFixed'] );
		$this->assertSame( 403, $this->request( 'GET', '/settings/admin' )->get_status(), 'nur Verwaltung' );
	}

	public function test_drafts_counts_only_what_the_user_may_publish(): void {
		wp_set_current_user( $this->users['administrator'] );
		$store = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
		$store->save_draft( 'organization', array( 'name' => 'Beispielverein' ), $store->etag( 'organization' ) );
		DesignManager::save_draft( array( 'styles.color.text' => '#222222' ) );
		$drafts = $this->request( 'GET', '/drafts' )->get_data();
		$this->assertSame( 2, $drafts['total'] );
		$this->assertSame( 1, $drafts['sections']['organization'] );
		$this->assertSame( 1, $drafts['design'] );
		wp_set_current_user( $this->users['editor'] );
		$this->assertSame( 0, $this->request( 'GET', '/drafts' )->get_data()['total'] );
	}

	public function test_editing_lock_reports_other_people_on_the_same_screen(): void {
		$this->assertSame( array(), \WirMittendrin\Theme\Admin\EditingLock::touch( 'gestalten-farben', $this->users['administrator'] ) );
		$others = \WirMittendrin\Theme\Admin\EditingLock::touch( 'gestalten-farben', $this->users['editor'] );
		$this->assertCount( 1, $others );
		$this->assertSame( get_userdata( $this->users['administrator'] )->display_name, $others[0]['name'] );
		$this->assertSame( array(), \WirMittendrin\Theme\Admin\EditingLock::touch( 'verwalten', $this->users['editor'] ) );
		wp_set_current_user( $this->users['subscriber'] );
		$this->assertSame( array(), \WirMittendrin\Theme\Admin\EditingLock::received( array(), array( 'wir_mittendrin_editing' => 'x' ) ) );
	}

	/**
	 * T-UNIT-BACKUP-SETTINGS: Sicherung landet beim Wiederherstellen im Entwurf, nicht sofort live.
	 */
	public function test_settings_backup_restores_into_draft(): void {
		wp_set_current_user( $this->users['administrator'] );
		$store = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
		$store->publish( 'organization', $store->save_draft( 'organization', array( 'name' => 'Erster Name' ), $store->etag( 'organization' ) ) );
		$store->publish( 'organization', $store->save_draft( 'organization', array( 'name' => 'Zweiter Name' ), $store->etag( 'organization' ) ) );

		$list = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/settings/organization/backups' ) )->get_data();
		$this->assertSame( 0, $list[0]['index'] );
		$this->assertArrayNotHasKey( 'values', $list[0] );

		$request = new WP_REST_Request( 'POST', '/wir-mittendrin/v1/settings/organization/restore' );
		$request->set_header( 'If-Match', '"' . $store->etag( 'organization' ) . '"' );
		$request->set_param( 'index', 0 );
		$this->assertSame( 200, rest_get_server()->dispatch( $request )->get_status() );
		$this->assertSame( 'Zweiter Name', $store->get( 'organization', 'name' ), 'veröffentlicht bleibt unverändert' );
		$this->assertSame( 'Erster Name', $store->effective( 'organization', true )['name'] );

		$missing = new WP_REST_Request( 'POST', '/wir-mittendrin/v1/settings/organization/restore' );
		$missing->set_header( 'If-Match', '"' . $store->etag( 'organization' ) . '"' );
		$missing->set_param( 'index', 9 );
		$this->assertSame( 404, rest_get_server()->dispatch( $missing )->get_status() );
	}

	public function test_layout_settings_become_body_classes_and_footer_link(): void {
		wp_set_current_user( $this->users['administrator'] );
		$store = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
		$store->publish(
			'layout',
			$store->save_draft(
				'layout',
				array(
					'logo_size'       => 'large',
					'card_radius'     => 'eckig',
					'footer_top_link' => true,
				),
				$store->etag( 'layout' )
			)
		);
		$classes = \WirMittendrin\Theme\Design\Layout::body_class( array() );
		$this->assertContains( 'vw-logo-large', $classes );
		$this->assertContains( 'vw-card-radius-eckig', $classes );
		$this->assertStringNotContainsString( 'vw-cards-', implode( ' ', $classes ) );

		$footer = \WirMittendrin\Theme\Design\Layout::footer_top_link(
			'<footer class="wp-block-template-part"><div class="vw-site-footer"><p>x</p></div></footer>',
			array(
				'attrs' => array(
					'slug'    => 'footer',
					'tagName' => 'footer',
				),
			)
		);
		$this->assertStringContainsString( 'class="vw-to-top"', $footer );
		$this->assertStringEndsWith( '<span aria-hidden="true">↑</span></a></p></div></footer>', $footer, 'innerhalb der Fläche des Fußbereichs' );
		$header = \WirMittendrin\Theme\Design\Layout::footer_top_link( '<header></header>', array( 'attrs' => array( 'slug' => 'header' ) ) );
		$this->assertSame( '<header></header>', $header );

		$store->publish( 'layout', $store->save_draft( 'layout', array( 'footer_top_link' => false ), $store->etag( 'layout' ) ) );
		$this->assertStringNotContainsString( 'vw-to-top', \WirMittendrin\Theme\Design\Layout::footer_top_link( '<footer></footer>', array( 'attrs' => array( 'slug' => 'footer' ) ) ) );
	}

	public function test_compact_logo_is_added_to_the_site_logo(): void {
		wp_set_current_user( $this->users['administrator'] );
		$logo = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$html = '<div class="wp-block-site-logo"><a href="/"><img src="logo.png" alt="Logo"></a></div>';
		$this->assertSame( $html, \WirMittendrin\Theme\Design\Layout::compact_logo( $html, array() ) );
		$store = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
		$store->publish( 'organization', $store->save_draft( 'organization', array( 'logo_compact' => $logo ), $store->etag( 'organization' ) ) );
		$out = \WirMittendrin\Theme\Design\Layout::compact_logo( $html, array() );
		$this->assertStringContainsString( 'vw-logo-compact', $out );
		// Immer nur eines der Bilder ist sichtbar: das kompakte Logo trägt den Namen des Hauptlogos.
		$this->assertMatchesRegularExpression( '/class="vw-logo-compact" alt="Logo"/', $out );
	}
}
