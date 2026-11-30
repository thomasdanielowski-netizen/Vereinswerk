<?php
/**
 * Sicherheitsaudit Phase 8-2: Lücken der Sicherheitstests schließen.
 *
 * - T-SEC-PREVIEW: Vorschauparameter wirken nur mit Anmeldung, Recht und gültigem Nonce.
 * - T-SEC-NONCE-CSRF: schreibende Admin-Aktion (Reihenfolge) nur mit Nonce und Recht.
 * - T-SEC-XSS: Alle dynamischen Blöcke von Theme und Plugin maskieren Angriffswerte in jedem
 *   Text-Attribut.
 * - Befunde der Durchsicht (Bericht docs/berichte/phase-8-sicherheitsaudit.md):
 *   S-1 Kontaktdaten über Blockbindungen (T-SEC-PERSON-DATA), S-2 Kalenderdatei bei Passwort,
 *   S-3 Titel über den Hinweis der Reihenfolge, S-4 Formulardaten und Schlüssel bei der
 *   Deinstallation.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Events\Module as Events;
use WirMittendrin\Core\Modules\Ordering;
use WirMittendrin\Theme\Design\DesignManager;

require_once __DIR__ . '/ModuleTestTrait.php';

/**
 * Sicherheitsaudit.
 */
class SecurityAuditTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	private const PAYLOAD = '"><script>alert(1)</script><img src=x onerror=alert(2)><a href="javascript:alert(3)">x</a>';

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
	}

	public function tear_down(): void {
		$_GET = array();
		parent::tear_down();
	}

	/**
	 * Vorschau eines Designs mit den Parametern einer echten Vorschau-Adresse anfragen.
	 *
	 * @param string $nonce Nonce.
	 */
	private function request_preview( string $nonce ): ?string {
		$_GET = array(
			DesignManager::PREVIEW_PARAM => 'klarheit',
			DesignManager::PREVIEW_DRAFT => '1',
			'_wpnonce'                   => $nonce,
			'vw_sticky_preview'          => '1',
		);
		return DesignManager::requested_preview();
	}

	public function test_preview_needs_login_capability_and_valid_nonce(): void {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $admin );
		$nonce = wp_create_nonce( DesignManager::NONCE_ACTION );
		$this->assertSame( 'klarheit', $this->request_preview( $nonce ), 'Administrator mit gültigem Nonce' );
		$this->assertNull( $this->request_preview( 'ungueltig' ), 'falscher Nonce' );

		// Eine geteilte Vorschau-Adresse wirkt für niemanden sonst.
		wp_set_current_user( 0 );
		$this->assertNull( $this->request_preview( $nonce ), 'ohne Anmeldung' );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertNull( $this->request_preview( $nonce ), 'Redakteur ohne edit_theme_options' );
	}

	public function test_sticky_preview_class_needs_a_valid_preview(): void {
		wp_set_current_user( 0 );
		$_GET    = array( 'vw_sticky_preview' => '1' );
		$classes = apply_filters( 'body_class', array(), array() );
		$this->assertNotContains( 'vw-sticky-preview', $classes );
	}

	public function test_ordering_needs_nonce_and_capability(): void {
		$author = self::factory()->user->create( array( 'role' => 'author' ) );
		$post   = self::factory()->post->create( array( 'post_type' => Ordering::TYPES[0] ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$_GET               = array(
			'post' => (string) $post,
			'dir'  => 'down',
		);
		$_REQUEST           = $_GET; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Testdaten.
		$died_without_nonce = false;
		try {
			Ordering::handle();
		} catch ( WPDieException $e ) {
			$died_without_nonce = true;
		}
		$this->assertTrue( $died_without_nonce, 'ohne Nonce abgelehnt' );

		wp_set_current_user( $author );
		$nonce                = wp_create_nonce( Ordering::ACTION . $post );
		$_GET['_wpnonce']     = $nonce;
		$_REQUEST['_wpnonce'] = $nonce;
		$died_without_cap     = '';
		try {
			Ordering::handle();
		} catch ( WPDieException $e ) {
			$died_without_cap = $e->getMessage();
		}
		$this->assertNotSame( '', $died_without_cap, 'Autor ohne edit_others_posts abgelehnt' );
	}

	/**
	 * Dynamische Blöcke von Theme und Plugin.
	 *
	 * @return array<string,WP_Block_Type>
	 */
	private function dynamic_blocks(): array {
		$blocks = array();
		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
			if ( str_starts_with( $name, 'wir-mittendrin/' ) && $type->is_dynamic() ) {
				$blocks[ $name ] = $type;
			}
		}
		return $blocks;
	}

	public function test_dynamic_blocks_escape_attack_values_in_every_text_attribute(): void {
		$post = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => self::PAYLOAD,
			)
		);
		$this->go_to( get_permalink( $post ) );
		$GLOBALS['post'] = get_post( $post );
		setup_postdata( $GLOBALS['post'] );

		$blocks = $this->dynamic_blocks();
		$this->assertGreaterThan( 5, count( $blocks ), 'dynamische Blöcke gefunden' );
		$checked = 0;
		foreach ( $blocks as $name => $type ) {
			$attrs = array();
			foreach ( (array) $type->attributes as $key => $schema ) {
				$types = (array) ( $schema['type'] ?? array() );
				if ( in_array( 'string', $types, true ) && empty( $schema['enum'] ) ) {
					$attrs[ $key ] = self::PAYLOAD;
				}
			}
			$html = render_block(
				array(
					'blockName'    => $name,
					'attrs'        => $attrs,
					'innerHTML'    => '',
					'innerContent' => array(),
					'innerBlocks'  => array(),
				)
			);
			$this->assertStringNotContainsString( '<script>alert(1)', $html, $name );
			$this->assertDoesNotMatchRegularExpression( '/<img[^>]*\sonerror=/i', $html, $name );
			$this->assertDoesNotMatchRegularExpression( '/href=["\']?\s*javascript:/i', $html, $name );
			++$checked;
		}
		$this->assertSame( count( $blocks ), $checked );
		wp_reset_postdata();
	}

	/**
	 * Wert einer Blockbindung `core/post-meta` in einer Abfrage-Schleife über eine Person.
	 *
	 * @param int    $person Person.
	 * @param string $key    Meta-Schlüssel.
	 */
	private function bound_value( int $person, string $key ): string {
		$block = new WP_Block(
			array(
				'blockName'    => 'core/paragraph',
				'attrs'        => array(
					'metadata' => array(
						'bindings' => array(
							'content' => array(
								'source' => 'core/post-meta',
								'args'   => array( 'key' => $key ),
							),
						),
					),
				),
				'innerHTML'    => '<p></p>',
				'innerContent' => array( '<p></p>' ),
				'innerBlocks'  => array(),
			),
			array(
				'postId'   => $person,
				'postType' => 'vw_person',
			)
		);
		return wp_strip_all_tags( $block->render() );
	}

	public function test_s1_person_contact_is_not_exposed_through_block_bindings(): void {
		$person = self::factory()->post->create(
			array(
				'post_type'   => 'vw_person',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $person, 'wm_email', 'geheim@example.org' );
		update_post_meta( $person, 'wm_phone', '0123 456789' );
		$public = self::factory()->post->create(
			array(
				'post_type'   => 'vw_person',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $public, 'wm_email', 'vorstand@example.org' );
		update_post_meta( $public, 'wm_publish_email', true );

		foreach ( array( 0, self::factory()->user->create( array( 'role' => 'contributor' ) ) ) as $user ) {
			wp_set_current_user( $user );
			$this->assertStringNotContainsString( 'geheim@example.org', $this->bound_value( $person, 'wm_email' ), "Benutzer $user" );
			$this->assertStringNotContainsString( '0123', $this->bound_value( $person, 'wm_phone' ), "Benutzer $user" );
			$this->assertStringContainsString( 'vorstand@example.org', $this->bound_value( $public, 'wm_email' ), 'freigegeben' );
		}
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertStringContainsString( 'geheim@example.org', $this->bound_value( $person, 'wm_email' ), 'Redaktion sieht alles' );
	}

	public function test_s2_no_calendar_file_for_password_protected_events(): void {
		$event = self::factory()->post->create(
			array(
				'post_type'     => Events::TYPE,
				'post_status'   => 'publish',
				'post_password' => 'geheim',
				'post_content'  => 'Vertraulicher Treffpunkt hinter dem Haus',
			)
		);
		wp_set_current_user( 0 );
		$this->assertFalse( Events::ics_allowed( get_post( $event ) ) );
		wp_update_post(
			array(
				'ID'            => $event,
				'post_password' => '',
			)
		);
		$this->assertTrue( Events::ics_allowed( get_post( $event ) ) );
	}

	public function test_s3_order_notice_shows_only_own_editable_entries(): void {
		$secret = self::factory()->post->create(
			array(
				'post_status' => 'draft',
				'post_title'  => 'Geheimer Entwurf',
			)
		);
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		set_current_screen( 'profile' );
		$_GET = array( 'wm-moved' => (string) $secret );
		ob_start();
		Ordering::notice();
		$this->assertSame( '', (string) ob_get_clean(), 'falscher Bildschirm' );

		$screen                    = WP_Screen::get( 'edit-' . Ordering::TYPES[0] );
		$screen->base              = 'edit';
		$screen->post_type         = Ordering::TYPES[0];
		$GLOBALS['current_screen'] = $screen;
		ob_start();
		Ordering::notice();
		$this->assertStringNotContainsString( 'Geheimer Entwurf', (string) ob_get_clean(), 'fremder Inhaltstyp' );
		$GLOBALS['current_screen'] = null;
	}

	public function test_s4_uninstall_removes_submissions_forms_and_keys(): void {
		$form       = self::factory()->post->create( array( 'post_type' => 'vw_form' ) );
		$submission = self::factory()->post->create(
			array(
				'post_type'   => 'vw_submission',
				'post_status' => 'private',
			)
		);
		update_option( 'wir_mittendrin_keyring', array( 'k' => 1 ) );
		update_option( 'wir_mittendrin_kek', 'x' );
		update_option( 'wir_mittendrin_form_secret', 'y' );
		get_role( 'administrator' )->add_cap( 'wir_mittendrin_manage_submissions' );
		get_role( 'editor' )->add_cap( 'edit_vw_forms' );
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'wir_mittendrin_form_retention' );

		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'wir-mittendrin-core/wir-mittendrin-core.php' );
		}
		update_option( 'wir_mittendrin_delete_data_on_uninstall', true );
		include dirname( WIR_MITTENDRIN_CORE_FILE ) . '/uninstall.php';

		$this->assertNull( get_post( $form ) );
		$this->assertNull( get_post( $submission ) );
		foreach ( array( 'wir_mittendrin_keyring', 'wir_mittendrin_kek', 'wir_mittendrin_form_secret' ) as $option ) {
			$this->assertFalse( get_option( $option ), $option );
		}
		$this->assertFalse( get_role( 'administrator' )->has_cap( 'wir_mittendrin_manage_submissions' ) );
		$this->assertFalse( get_role( 'editor' )->has_cap( 'edit_vw_forms' ) );
		$this->assertFalse( wp_next_scheduled( 'wir_mittendrin_form_retention' ) );

		// Für die übrigen Tests wiederherstellen (wie ModulesTest::test_uninstall_keeps_data_unless_chosen).
		delete_option( 'wir_mittendrin_delete_data_on_uninstall' );
		\WirMittendrin\Core\Modules\Capabilities::grant();
		update_option( \WirMittendrin\Core\Modules\Capabilities::OPTION, \WirMittendrin\Core\Modules\Capabilities::VERSION );
		\WirMittendrin\Core\Modules\Events\Occurrences::install();
	}

	public function test_style_draft_is_sanitized_without_edit_css(): void {
		// Nur die Bereinigung prüfen: save_draft() legt nebenbei Global Styles an, deren Kennung
		// WordPress zwischenspeichert – das würde spätere Tests stören.
		$clean   = new ReflectionMethod( DesignManager::class, 'safe_changes' );
		$changes = array(
			'styles.css'              => 'body{color:red}</style><script>alert(1)</script>',
			'styles.color.background' => '#ffffff',
			'settings.custom.x'       => 'bleibt',
		);
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$result = $clean->invoke( null, $changes );
		$this->assertStringNotContainsString( '<script', (string) wp_json_encode( $result ) );
		$this->assertSame( '#ffffff', $result['styles.color.background'] ?? null, 'sichere Werte bleiben' );
		$this->assertSame( 'bleibt', $result['settings.custom.x'] ?? null, 'Einstellungen unberührt' );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		if ( current_user_can( 'edit_css' ) ) {
			$this->assertSame( $changes, $clean->invoke( null, $changes ), 'mit edit_css unverändert' );
		}
	}

	public function test_retention_purge_runs_while_forms_module_is_off(): void {
		$expired = self::factory()->post->create(
			array(
				'post_type'   => 'vw_submission',
				'post_status' => 'private',
			)
		);
		update_post_meta( $expired, '_wm_expires', time() - DAY_IN_SECONDS );
		update_option( 'wir_mittendrin_settings_modules', array( 'values' => array( 'forms' => false ) ) );
		remove_all_actions( \WirMittendrin\Core\Modules\Forms\Submissions::CRON );
		\WirMittendrin\Core\Modules\ModuleRegistry::boot_modules();
		$this->assertNotFalse( has_action( \WirMittendrin\Core\Modules\Forms\Submissions::CRON ), 'Auftrag registriert' );
		do_action( \WirMittendrin\Core\Modules\Forms\Submissions::CRON );
		$this->assertNull( get_post( $expired ), 'abgelaufene Einsendung gelöscht' );
		delete_option( 'wir_mittendrin_settings_modules' );
	}
}
