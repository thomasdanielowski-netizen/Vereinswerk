<?php
/**
 * Paket 8-1: Lücken aus dem Nachweis-Abgleich.
 *
 * Test-IDs (Testkatalog): T-UNIT-HELP-INDEX (Hilfetext je Einstellung), T-UNIT-CAPABILITIES
 * (keine neuen Rollen, Rechte je Inhaltstyp), T-UNIT-DESIGN-MANIFEST (Design per Filter
 * registrierbar), T-UNIT-ORG (neuere Kernversion gewinnt), T-SEC-SQLI (Angriffswerte an
 * Datenbankabfragen wirkungslos), T-E2E-BREADCRUMBS (Brotkrumen je Seitentyp, strukturierte Daten und
 * sichtbare Navigation), T-UNIT-ESCAPING (alle Templates, Template-Teile und Muster mit
 * Angriffswerten in den Vereinsdaten).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Capabilities;
use WirMittendrin\Core\Modules\Events\Occurrences;
use WirMittendrin\Core\Modules\Seo\Seo;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\DesignManager;

/**
 * @covers \WirMittendrin\Kernel\V1\Settings\Registry
 * @covers \WirMittendrin\Core\Modules\Capabilities
 * @covers \WirMittendrin\Theme\Design\DesignManager
 * @covers \WirMittendrin\Core\Modules\Events\Occurrences
 */
class CompletenessTest extends WP_Test_REST_TestCase {

	/** Typische SQL-Injection-Werte. */
	private const PAYLOADS = array(
		"' OR '1'='1",
		"2026-01-01' OR 1=1 -- ",
		'1; DROP TABLE wp_posts; --',
		"2026-01-01\\' UNION SELECT user_pass FROM wp_users -- ",
		'%27%20OR%201%3D1',
	);

	public function test_every_setting_has_label_and_help(): void {
		$registry = Kernel::instance()->registry;
		$missing  = array();
		$count    = 0;
		foreach ( array_keys( $registry->sections() ) as $section ) {
			foreach ( $registry->settings( $section ) as $key => $setting ) {
				++$count;
				if ( $setting['label'] === $key || '' === trim( (string) $setting['label'] ) ) {
					$missing[] = "{$section}.{$key}: Beschriftung";
				}
				if ( '' === trim( (string) $setting['help'] ) ) {
					$missing[] = "{$section}.{$key}: Hilfetext";
				}
			}
		}
		$this->assertGreaterThan( 100, $count );
		$this->assertSame( array(), $missing );
	}

	public function test_no_new_roles_and_capabilities_per_content_type(): void {
		Capabilities::grant();
		$roles = array_keys( wp_roles()->roles );
		sort( $roles );
		$this->assertSame( array( 'administrator', 'author', 'contributor', 'editor', 'subscriber' ), $roles, 'keine eigenen Rollen (A03.12)' );

		foreach ( Capabilities::types() as $type => $names ) {
			$object = get_post_type_object( $type );
			$this->assertNotNull( $object, $type );
			$this->assertSame( "edit_{$names[1]}", $object->cap->edit_posts, "{$type}: eigene Rechte" );
			foreach ( Capabilities::caps_for( $names[1] ) as $cap => $allowed ) {
				foreach ( array( 'administrator', 'editor', 'author', 'contributor', 'subscriber' ) as $role ) {
					$this->assertSame(
						in_array( $role, $allowed, true ),
						get_role( $role )->has_cap( $cap ),
						"{$role} / {$cap}"
					);
				}
			}
		}
		$this->assertFalse( get_role( 'editor' )->has_cap( Capabilities::SUBMISSIONS ), 'Einsendungen nur für die Administration' );
		$this->assertTrue( get_role( 'administrator' )->has_cap( Capabilities::SUBMISSIONS ) );
	}

	public function test_design_can_be_registered_by_filter(): void {
		$dir = get_temp_dir() . 'wm-testdesign-' . wp_generate_password( 6, false );
		wp_mkdir_p( $dir );
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Testvorlage im Temp-Ordner.
		file_put_contents(
			$dir . '/theme.json',
			wp_json_encode(
				array(
					'version' => 3,
					'title'   => 'Testdesign',
				)
			)
		);
		$add = static function ( array $designs ) use ( $dir ): array {
			$designs['testdesign'] = array(
				'title' => 'Testdesign',
				'file'  => $dir . '/theme.json',
				'dir'   => $dir,
			);
			return $designs;
		};
		add_filter( 'wir_mittendrin_designs', $add );
		$designs = DesignManager::designs();
		remove_filter( 'wir_mittendrin_designs', $add );
		$this->assertArrayHasKey( 'testdesign', $designs );
		$this->assertSame( 'Testdesign', $designs['testdesign']['title'] );
		foreach ( array( 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ) as $slug ) {
			$this->assertArrayHasKey( $slug, $designs, 'eigene Designs bleiben' );
		}
		$this->assertArrayNotHasKey( 'testdesign', DesignManager::designs(), 'nur solange der Filter aktiv ist' );
	}

	public function test_newer_kernel_copy_wins(): void {
		$this->assertTrue( function_exists( 'wir_mittendrin_kernel_pick' ) );
		$this->assertSame(
			'/b',
			wir_mittendrin_kernel_pick(
				array(
					'/a' => '0.9.0',
					'/b' => '0.10.3',
				)
			),
			'0.10.3 ist neuer als 0.9.0 (kein Textvergleich)'
		);
		$this->assertSame(
			'/a',
			wir_mittendrin_kernel_pick(
				array(
					'/a' => '1.0.0',
					'/b' => '1.0.0-beta',
				)
			)
		);
		$this->assertSame(
			'/a',
			wir_mittendrin_kernel_pick(
				array(
					'/b' => '1.0.0',
					'/a' => '1.0.0',
				)
			),
			'gleiche Version: feste Reihenfolge'
		);
		$this->assertSame( '', wir_mittendrin_kernel_pick( array() ) );
		$this->assertSame( Kernel::instance()->version, (string) max( array_map( 'strval', apply_filters( 'wir_mittendrin_kernel_candidates', array() ) ) ) );
	}

	public function test_sql_injection_payloads_are_harmless(): void {
		global $wpdb;
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $admin );
		$event = self::factory()->post->create(
			array(
				'post_type'   => 'vw_event',
				'post_status' => 'publish',
			)
		);
		$posts = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		do_action( 'rest_api_init' );
		foreach ( self::PAYLOADS as $payload ) {
			$wpdb->last_error = '';
			$this->assertSame( array(), Occurrences::between( $payload, $payload ), "between: {$payload}" );
			$this->assertNull( Occurrences::on( $event, $payload ), "on: {$payload}" );
			$this->assertSame( array(), Occurrences::event_ids( $payload ), "event_ids: {$payload}" );
			$this->assertSame( '', $wpdb->last_error, "Datenbankfehler bei {$payload}" );

			$request = new WP_REST_Request( 'POST', "/wir-mittendrin/v1/events/{$event}/skip" );
			$request->set_param( 'date', $payload );
			$this->assertGreaterThanOrEqual( 400, rest_do_request( $request )->get_status(), "skip: {$payload}" );

			$_GET['wm-month'] = $payload;
			$html             = do_blocks( '<!-- wp:wir-mittendrin/event-calendar /-->' );
			unset( $_GET['wm-month'] );
			$this->assertStringContainsString( 'wm-calendar__title', $html, 'Kalender fällt auf den aktuellen Monat zurück' );
			$this->assertDoesNotMatchRegularExpression( "/href=\"[^\"]*'/", $html, 'Adressen maskiert' );
			$this->assertSame( '', $wpdb->last_error, "Kalender bei {$payload}" );

			$this->go_to( home_url( '/?s=' . rawurlencode( $payload ) ) );
			$this->assertSame( '', $wpdb->last_error, "Suche bei {$payload}" );
		}
		$this->assertSame( $posts, (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts}" ), 'keine Daten verändert' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	public function test_breadcrumbs_per_page_type(): void {
		$this->set_permalink_structure( '/%postname%/' );
		$parent  = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Über uns',
			)
		);
		$child   = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Vorstand',
				'post_parent' => $parent,
			)
		);
		$post    = self::factory()->post->create( array( 'post_title' => 'Sommerfest' ) );
		$project = self::factory()->post->create(
			array(
				'post_type'  => 'vw_project',
				'post_title' => 'Schulgarten',
			)
		);
		$event   = self::factory()->post->create(
			array(
				'post_type'  => 'vw_event',
				'post_title' => 'Gartentag',
			)
		);
		$person  = self::factory()->post->create(
			array(
				'post_type'  => 'vw_person',
				'post_title' => 'Erika Muster',
			)
		);
		flush_rewrite_rules( false );

		$cases = array(
			array( get_permalink( $child ), array( 'Home', 'Über uns', 'Vorstand' ) ),
			array( get_permalink( $post ), array( 'Home', 'Sommerfest' ) ),
			array( get_permalink( $project ), array( 'Home', get_post_type_object( 'vw_project' )->labels->name, 'Schulgarten' ) ),
			array( get_permalink( $event ), array( 'Home', get_post_type_object( 'vw_event' )->labels->name, 'Gartentag' ) ),
			// Personen haben keine Übersichtsseite: keine Zwischenstufe.
			array( get_permalink( $person ), array( 'Home', 'Erika Muster' ) ),
		);
		$this->assertFalse( get_post_type_archive_link( 'vw_person' ) );
		foreach ( $cases as list( $url, $labels ) ) {
			$this->go_to( $url );
			$crumbs = Seo::breadcrumbs();
			$this->assertSame( $labels, array_column( $crumbs, 0 ), "strukturierte Daten: {$url}" );
			$this->assertSame( (string) $url, end( $crumbs )[1], 'letzter Eintrag ist die Seite selbst' );
			foreach ( array_slice( $crumbs, 0, -1 ) as $crumb ) {
				$this->assertNotSame( '', $crumb[1], 'jede Stufe hat eine Adresse' );
			}
			$visible = do_blocks( '<!-- wp:breadcrumbs /-->' );
			foreach ( array_slice( $labels, 1 ) as $label ) {
				$this->assertStringContainsString( esc_html( $label ), $visible, "sichtbare Brotkrumen: {$url}" );
			}
		}
		foreach ( array( home_url( '/' ), get_post_type_archive_link( 'vw_project' ), home_url( '/?s=Garten' ), home_url( '/gibt-es-nicht/' ) ) as $url ) {
			$this->go_to( $url );
			$this->assertSame( array(), Seo::breadcrumbs(), "keine strukturierten Brotkrumen: {$url}" );
		}
	}
	public function test_templates_parts_and_patterns_escape_organization_data(): void {
		$attack = '"><script>alert(1)</script><img src=x onerror=alert(2)>';
		$store  = Kernel::instance()->store;
		$values = array();
		foreach ( array( 'name', 'description', 'street', 'postal_code', 'city', 'phone', 'opening_hours', 'account_holder', 'bank_name' ) as $key ) {
			$max            = (int) ( Kernel::instance()->registry->settings( 'organization' )[ $key ]['schema']['maxLength'] ?? 200 );
			$values[ $key ] = substr( $attack, 0, $max );
		}
		$valid = Kernel::instance()->registry->validate( 'organization', $values );
		$this->assertNotWPError( $valid );
		$store->publish( 'organization', $store->save_draft( 'organization', $values, $store->etag( 'organization' ) ) );
		update_option( 'blogname', $attack );
		update_option( 'blogdescription', $attack );
		self::factory()->post->create(
			array(
				'post_title'   => $attack,
				'post_excerpt' => $attack,
			)
		);
		$this->go_to( home_url( '/' ) );

		$sources = array();
		foreach ( glob( get_template_directory() . '/{templates,parts}/*.html', GLOB_BRACE ) as $file ) {
			$sources[ basename( dirname( $file ) ) . '/' . basename( $file ) ] = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( str_starts_with( (string) $pattern['name'], 'wir-mittendrin/' ) ) {
				$sources[ $pattern['name'] ] = (string) $pattern['content'];
			}
		}
		$this->assertGreaterThan( 100, count( $sources ) );
		$unsafe  = array();
		$reached = 0;
		foreach ( $sources as $name => $content ) {
			$html     = do_blocks( $content );
			$reached += (int) str_contains( $html, '&lt;script&gt;alert(1)' );
			if ( str_contains( $html, '<script>alert(1)' ) || preg_match( '/<img[^>]+onerror=alert/i', $html ) ) {
				$unsafe[] = $name;
			}
		}
		$this->assertSame( array(), $unsafe, 'Angriffswerte unmaskiert ausgegeben' );
		$this->assertGreaterThan( 5, $reached, 'die Angriffswerte erreichen die Ausgabe (maskiert)' );
	}
}
