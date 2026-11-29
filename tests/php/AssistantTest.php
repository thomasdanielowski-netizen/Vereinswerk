<?php
/**
 * Phase 4b-2: Einrichtungsassistent, Schnellstart und Vorlagenbibliothek –
 * T-E2E-WIZARD-NO-OVERWRITE (Serverteil), T-E2E-QUICKSTART (Serverteil), T-UNIT-PATTERN-META,
 * T-SEC-CAPS (neue Routen).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Admin\Assistant;
use WirMittendrin\Theme\Admin\QuickStart;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Editor\PatternLibrary;

/**
 * @covers \WirMittendrin\Theme\Admin\Assistant
 * @covers \WirMittendrin\Theme\Admin\QuickStart
 * @covers \WirMittendrin\Theme\Editor\PatternLibrary
 */
class AssistantTest extends WP_Test_REST_TestCase {

	/**
	 * Benutzer je Rolle.
	 *
	 * @var array<string,int>
	 */
	private array $users = array();

	public function set_up(): void {
		parent::set_up();
		foreach ( array( 'administrator', 'editor', 'author', 'contributor' ) as $role ) {
			$this->users[ $role ] = self::factory()->user->create( array( 'role' => $role ) );
		}
		delete_option( Assistant::OPTION );
		delete_option( DesignManager::OPTION );
		delete_option( DesignManager::BACKUPS );
		update_option( 'show_on_front', 'posts' );
		delete_option( 'page_on_front' );
		update_option( 'wp_page_for_privacy_policy', 0 );
		wp_clean_theme_json_cache();
		do_action( 'rest_api_init' );
	}

	public function tear_down(): void {
		remove_all_filters( 'wir_mittendrin_pattern_library' );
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

	private function pages(): array {
		return get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'any',
				'posts_per_page' => -1,
			)
		);
	}

	/**
	 * Nur die Verwaltung darf den Assistenten nutzen; Schnellstart nach Rechten (T-SEC-CAPS).
	 */
	public function test_routes_respect_roles(): void {
		$expected = array(
			'administrator' => array( 200, 200, 200 ),
			'editor'        => array( 403, 200, 403 ),
			'author'        => array( 403, 403, 403 ),
			'contributor'   => array( 403, 403, 403 ),
		);
		foreach ( $expected as $role => [ $setup, $page, $front ] ) {
			wp_set_current_user( $this->users[ $role ] );
			$this->assertSame( $setup, $this->request( 'GET', '/setup' )->get_status(), "$role /setup" );
			$this->assertSame( $page, $this->request( 'POST', '/quickstart/seite', array( 'title' => 'Test ' . $role ) )->get_status(), "$role /quickstart/seite" );
			$this->assertSame( $front, $this->request( 'POST', '/quickstart/startseite', array( 'layout' => 'wir-mittendrin/startseite-klassisch' ) )->get_status(), "$role /quickstart/startseite" );
		}
	}

	/**
	 * Speichern des Zustands verändert die Webseite nicht („Später fortsetzen“).
	 */
	public function test_saving_state_changes_nothing_on_the_site(): void {
		wp_set_current_user( $this->users['administrator'] );
		$name   = get_option( 'blogname' );
		$before = count( $this->pages() );
		$result = $this->request(
			'POST',
			'/setup',
			array(
				'step'    => 4,
				'done'    => array( 'verein', 'logo', 'unbekannt' ),
				'choices' => array(
					'name'    => 'Neuer Name',
					'design'  => 'klarheit',
					'pages'   => array( 'ueber-uns' => 'create' ),
					'contact' => array( 'email' => 'kein-mail' ),
				),
			)
		)->get_data();
		$this->assertSame( 'in_progress', $result['state']['status'] );
		$this->assertSame( 4, $result['state']['step'] );
		$this->assertSame( array( 'verein', 'logo' ), $result['state']['done'] );
		$this->assertSame( '', $result['state']['choices']['contact']['email'], 'ungültige E-Mail wird verworfen' );
		$this->assertSame( $name, get_option( 'blogname' ) );
		$this->assertSame( $before, count( $this->pages() ) );
		$this->assertSame( DesignManager::DEFAULT, DesignManager::active() );
	}

	/**
	 * Abschließen: vorher sichern, Seiten als Entwurf, vorhandene Seiten unverändert,
	 * Impressum/Datenschutz angelegt, Startseite erst beim Veröffentlichen eingetragen.
	 */
	public function test_finish_backs_up_creates_drafts_and_overwrites_nothing(): void {
		wp_set_current_user( $this->users['administrator'] );
		$existing = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Kontakt',
				'post_name'    => 'kontakt',
				'post_content' => 'Unser eigener Text',
			)
		);
		$site     = Assistant::site();
		$kontakt  = array_values( array_filter( $site['pages'], static fn( $p ) => 'kontakt' === $p['key'] ) )[0];
		$this->assertSame( $existing, $kontakt['existing']['id'] );

		Assistant::save(
			array(
				'choices' => array(
					'name'        => 'Beispielverein',
					'contact'     => array( 'email' => 'info@example.org' ),
					'front'       => 'new',
					'frontLayout' => 'wir-mittendrin/startseite-kompakt',
					'menu'        => 'create',
				),
			)
		);
		$result = $this->request( 'POST', '/setup/finish' );
		$this->assertSame( 200, $result->get_status() );
		$data = $result->get_data();

		$this->assertSame( 'done', $data['state']['status'] );
		$this->assertNotEmpty( DesignManager::backups(), 'Sicherung vor dem Abschluss' );
		$this->assertSame( 'Unser eigener Text', get_post_field( 'post_content', $existing ), 'vorhandene Seite unverändert' );
		$this->assertCount(
			1,
			get_posts(
				array(
					'post_type'   => 'page',
					'name'        => 'kontakt',
					'post_status' => 'any',
				)
			),
			'keine zweite Kontaktseite'
		);

		$created = array_filter( $this->pages(), static fn( WP_Post $p ) => (bool) get_post_meta( $p->ID, Assistant::PAGE_META, true ) );
		$this->assertNotEmpty( $created );
		foreach ( $created as $page ) {
			$this->assertSame( 'draft', $page->post_status, $page->post_title . ' ist ein Entwurf' );
		}
		$slugs = array_map( static fn( WP_Post $p ) => $p->post_name, $created );
		$this->assertContains( 'impressum', $slugs );
		// Rechtstexte als Vorlage mit markierten Platzhaltern (A09.30), ohne offene Verweise.
		$imprint = get_page_by_path( 'impressum' );
		$this->assertInstanceOf( WP_Post::class, $imprint );
		$this->assertStringContainsString( 'wm-placeholder', $imprint->post_content );
		$this->assertStringContainsString( 'wm-legal-note', $imprint->post_content );
		$this->assertStringNotContainsString( 'wp:pattern', $imprint->post_content );
		$this->assertNotSame( 0, (int) get_option( 'wp_page_for_privacy_policy' ) );
		// Impressum in den Vereinsdaten eingetragen: der Fußbereich verlinkt es nach dem Veröffentlichen.
		$this->assertSame( $imprint->ID, (int) Kernel::instance()->store->get( 'organization', 'imprint_page' ) );
		$this->assertNull( \WirMittendrin\Kernel\V1\Organization\Organization::binding_value( array( 'key' => 'imprint_link' ) ), 'Entwurf noch nicht verlinkt' );
		wp_publish_post( $imprint );
		$this->assertStringContainsString( get_permalink( $imprint ), (string) \WirMittendrin\Kernel\V1\Organization\Organization::binding_value( array( 'key' => 'imprint_link' ) ) );
		$this->assertSame( 'info@example.org', Kernel::instance()->store->get( 'organization', 'email' ), (string) wp_json_encode( $data['report'] ) );

		// Neue Startseite: Entwurf mit aufgelösten Vorlagen, wird erst beim Veröffentlichen eingetragen.
		$front = get_page_by_path( 'startseite' );
		$this->assertInstanceOf( WP_Post::class, $front );
		$this->assertStringNotContainsString( 'wp:pattern', $front->post_content );
		$this->assertStringContainsString( '"metadata":{"name":', $front->post_content );
		$this->assertSame( 'posts', get_option( 'show_on_front' ) );
		wp_publish_post( $front );
		$this->assertSame( 'page', get_option( 'show_on_front' ) );
		$this->assertSame( $front->ID, (int) get_option( 'page_on_front' ) );

		// Menü mit den neuen Seiten (Links auf Entwürfe zeigt WordPress erst nach dem Veröffentlichen).
		$menu = Assistant::menu_info();
		$this->assertNotNull( $menu );
		$this->assertGreaterThanOrEqual( 3, $menu['items'] );
	}

	/**
	 * Ein vorhandenes Menü wird nur ergänzt, nie ersetzt; „unverändert lassen“ ändert nichts.
	 */
	public function test_existing_menu_is_extended_or_kept(): void {
		wp_set_current_user( $this->users['administrator'] );
		$menu = self::factory()->post->create(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_content' => '<!-- wp:navigation-link {"label":"Alt","url":"/alt/"} /-->',
			)
		);
		Assistant::save( array( 'choices' => array( 'menu' => 'keep' ) ) );
		Assistant::finish();
		$this->assertSame( '<!-- wp:navigation-link {"label":"Alt","url":"/alt/"} /-->', get_post_field( 'post_content', $menu ) );

		Assistant::restart();
		Assistant::save( array( 'choices' => array( 'menu' => 'add' ) ) );
		Assistant::finish();
		$content = (string) get_post_field( 'post_content', $menu );
		$this->assertStringStartsWith( '<!-- wp:navigation-link {"label":"Alt","url":"/alt/"} /-->', $content );
		$this->assertGreaterThan( 1, substr_count( $content, 'wp:navigation-link' ) );
	}

	/**
	 * Übersprungene Schritte werden nicht angewendet; ein offener Gestaltungsentwurf bleibt unangetastet.
	 */
	public function test_skipped_steps_and_open_design_draft_are_respected(): void {
		wp_set_current_user( $this->users['administrator'] );
		DesignManager::save_draft( array( 'styles.color.background' => '#ffffff' ) );
		Assistant::save(
			array(
				'skipped' => array( 'seiten', 'navigation', 'startseite' ),
				'choices' => array(
					'design'   => 'klarheit',
					'colorSet' => 'kuehl',
				),
			)
		);
		$before = count( $this->pages() );
		$data   = Assistant::finish();
		$this->assertSame( DesignManager::DEFAULT, DesignManager::active(), 'Design bleibt bei offenem Entwurf' );
		$this->assertContains( 'draft', array_column( $data['report'], 'status' ) );
		$this->assertSame( $before, count( $this->pages() ), 'Seiten übersprungen' );
	}

	/**
	 * Inhalte entstehen in der Sprache der Webseite, nicht in der Sprache der angemeldeten Person.
	 */
	public function test_content_uses_site_locale(): void {
		update_option( 'WPLANG', 'de_DE' );
		$user = $this->users['administrator'];
		update_user_meta( $user, 'locale', 'en_US' );
		wp_set_current_user( $user );
		$title = Assistant::in_site_locale( static fn() => __( 'Legal notice', 'wir-mittendrin' ) );
		$this->assertSame( 'Impressum', $title );
		$this->assertSame( 'Legal notice', __( 'Legal notice', 'wir-mittendrin' ), 'danach wieder Benutzersprache' );
		delete_option( 'WPLANG' );
	}

	/**
	 * Schnellstart: Unterseite mit Vorlage und Menüeintrag, Beitrag mit Kategorie – alles als Entwurf.
	 */
	public function test_quickstart_creates_drafts(): void {
		wp_set_current_user( $this->users['administrator'] );
		$page = $this->request(
			'POST',
			'/quickstart/seite',
			array(
				'title'     => 'Unsere Projekte',
				'layout'    => 'wir-mittendrin/karten-bild',
				'addToMenu' => true,
			)
		)->get_data();
		$this->assertSame( 'draft', get_post_status( $page['id'] ) );
		$this->assertStringContainsString( 'is-style-karte', get_post_field( 'post_content', $page['id'] ) );
		$this->assertStringContainsString( 'vw_panel=seitenaufbau', $page['editUrl'] );
		$this->assertTrue( $page['addedToMenu'] );

		$cat  = self::factory()->category->create( array( 'name' => 'Feste' ) );
		$post = $this->request(
			'POST',
			'/quickstart/beitrag',
			array(
				'title'    => 'Sommerfest',
				'category' => $cat,
			)
		)->get_data();
		$this->assertSame( 'draft', get_post_status( $post['id'] ) );
		$this->assertSame( array( $cat ), wp_get_post_categories( $post['id'] ) );

		$this->assertSame( 400, $this->request( 'POST', '/quickstart/seite', array( 'title' => '' ) )->get_status() );
		$this->assertSame( 400, $this->request( 'POST', '/quickstart/startseite', array( 'layout' => 'gibt/es-nicht' ) )->get_status() );
	}

	/**
	 * Vorlagenbibliothek: Metadaten, Reihenfolge, Filter und Modulsperre (T-UNIT-PATTERN-META).
	 */
	public function test_library_items_meta_order_and_module_lock(): void {
		$items = PatternLibrary::items();
		$names = array_column( $items, 'name' );
		$this->assertContains( 'wir-mittendrin/banner-bild', $names );
		$this->assertNotContains( 'wir-mittendrin/footer-2sp', $names, 'versteckte Muster gehören nicht in die Bibliothek' );
		$this->assertSame( 'wir-mittendrin/banner-bild', $names[0], 'Reihenfolge nach Kategorien' );
		foreach ( $items as $item ) {
			$this->assertNotSame( '', $item['title'] );
			$this->assertNotSame( '', $item['description'], $item['name'] . ' hat eine Beschreibung' );
			$this->assertNotSame( '', $item['use'], $item['name'] . ' hat ein Einsatzbeispiel' );
			$this->assertTrue( $item['available'] );
		}

		add_filter(
			'wir_mittendrin_pattern_library',
			static function ( array $entries ): array {
				$entries[] = array(
					'name'        => 'wir-mittendrin/test-termine',
					'title'       => 'Termine',
					'description' => '',
					'categories'  => array( 'wir-mittendrin-karten' ),
					'keywords'    => array(),
					'use'         => '',
					'module'      => 'events',
					'available'   => '' === PatternLibrary::unavailable_reason( 'events' ),
					'reason'      => PatternLibrary::unavailable_reason( 'events' ),
					'postTypes'   => array(),
				);
				return $entries;
			}
		);
		$test = array_values( array_filter( PatternLibrary::items(), static fn( $i ) => 'wir-mittendrin/test-termine' === $i['name'] ) )[0];
		if ( defined( 'WIR_MITTENDRIN_CORE_VERSION' ) ) {
			$this->assertTrue( $test['available'] );
			Kernel::instance()->store->publish(
				'modules',
				Kernel::instance()->store->save_draft( 'modules', array( 'events' => false ), Kernel::instance()->store->etag( 'modules' ) )
			);
			$this->assertSame( 'module', PatternLibrary::unavailable_reason( 'events' ) );
		} else {
			$this->assertSame( 'plugin', $test['reason'] );
		}
	}

	/**
	 * Favoriten und Verlauf werden bereinigt und begrenzt.
	 */
	public function test_library_user_meta_is_sanitized(): void {
		$clean = PatternLibrary::sanitize_user_meta(
			array(
				'favorites' => array( 'wir-mittendrin/zitat', 'wir-mittendrin/zitat', '<script>', 42 ),
				'recent'    => array_map( static fn( $i ) => 'wir-mittendrin/v' . $i, range( 1, 20 ) ),
				'other'     => 'x',
			)
		);
		$this->assertSame( array( 'wir-mittendrin/zitat' ), $clean['favorites'] );
		$this->assertCount( PatternLibrary::MAX_RECENT, $clean['recent'] );
		$this->assertArrayNotHasKey( 'other', $clean );
	}

	/**
	 * Vorlagenverweise werden aufgelöst; jeder Abschnitt trägt seinen Namen.
	 */
	public function test_pattern_content_expands_references(): void {
		$content = PatternLibrary::content( 'wir-mittendrin/startseite-ausfuehrlich' );
		$this->assertStringNotContainsString( 'wp:pattern', $content );
		$this->assertSame( 6, substr_count( $content, '"metadata":{"name":' ) );
		$this->assertSame( '', PatternLibrary::content( 'wir-mittendrin/../../wp-config' ) );
		$this->assertSame( '', PatternLibrary::content( 'gibt/es-nicht' ) );
	}

	/**
	 * Nach der Theme-Aktivierung wird der Assistent nur angeboten (Status „new“), nichts angelegt.
	 */
	public function test_activation_only_offers_the_assistant(): void {
		$before = count( $this->pages() );
		Assistant::on_activation();
		$this->assertSame( 'new', Assistant::state()['status'] );
		$this->assertTrue( Assistant::state()['notice'] );
		$this->assertSame( $before, count( $this->pages() ) );
		$this->assertSame( 9, Assistant::progress()['total'] );
	}
}
