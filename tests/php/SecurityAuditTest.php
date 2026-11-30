<?php
/**
 * Sicherheitsaudit Phase 8-2: Lücken der Sicherheitstests schließen.
 *
 * - T-SEC-PREVIEW: Vorschauparameter wirken nur mit Anmeldung, Recht und gültigem Nonce.
 * - T-SEC-NONCE-CSRF: schreibende Admin-Aktion (Reihenfolge) nur mit Nonce und Recht.
 * - T-SEC-XSS: Alle dynamischen Blöcke von Theme und Plugin maskieren Angriffswerte in jedem
 *   Text-Attribut.
 *
 * @package WirMittendrin
 */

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
}
