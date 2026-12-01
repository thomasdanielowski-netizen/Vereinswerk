<?php
/**
 * REST-Schnittstelle der Einstellungen: Rechte, If-Match, Konflikte, Validierung
 * (T-SEC-REST-PERMISSIONS, T-E2E-CONCURRENCY-Grundlage, E7).
 *
 * @package WirMittendrin
 */

/**
 * @covers \WirMittendrin\Kernel\V1\Settings\RestController
 * @covers \WirMittendrin\Kernel\V1\Organization\Organization
 */
class SettingsRestTest extends WP_Test_REST_TestCase {

	private int $admin;
	private int $editor;

	public function set_up(): void {
		parent::set_up();
		$this->admin  = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$this->editor = self::factory()->user->create( array( 'role' => 'editor' ) );
		do_action( 'rest_api_init' );
	}

	private function request( string $method, string $path, array $body = array(), string $etag = '' ): WP_REST_Response {
		$request = new WP_REST_Request( $method, '/wir-mittendrin/v1/settings' . $path );
		if ( $body ) {
			$request->set_header( 'Content-Type', 'application/json' );
			$request->set_body( (string) wp_json_encode( $body ) );
		}
		if ( '' !== $etag ) {
			$request->set_header( 'If-Match', '"' . $etag . '"' );
		}
		return rest_get_server()->dispatch( $request );
	}

	public function test_anonymous_and_editor_are_denied(): void {
		wp_set_current_user( 0 );
		$this->assertSame( 401, $this->request( 'GET', '/organization' )->get_status() );
		wp_set_current_user( $this->editor );
		$this->assertSame( 403, $this->request( 'GET', '/organization' )->get_status() );
		$this->assertSame( 403, $this->request( 'PATCH', '/organization', array( 'values' => array( 'name' => 'X' ) ), 'p0-d0' )->get_status() );
		$this->assertSame( 403, $this->request( 'POST', '/organization/publish', array(), 'p0-d0' )->get_status() );
	}

	public function test_unknown_section_is_404(): void {
		wp_set_current_user( $this->admin );
		$this->assertSame( 404, $this->request( 'GET', '/unbekannt' )->get_status() );
	}

	public function test_full_flow_with_etag_and_no_store_header(): void {
		wp_set_current_user( $this->admin );
		$get = $this->request( 'GET', '/organization' );
		$this->assertSame( 200, $get->get_status() );
		$this->assertSame( 'private, no-store', $get->get_headers()['Cache-Control'] );
		$etag = $get->get_data()['etag'];

		$this->assertSame( 428, $this->request( 'PATCH', '/organization', array( 'values' => array( 'name' => 'Wir mittendrin e. V.' ) ) )->get_status() );

		$patch = $this->request( 'PATCH', '/organization', array( 'values' => array( 'name' => 'Wir mittendrin e. V.' ) ), $etag );
		$this->assertSame( 200, $patch->get_status(), wp_json_encode( $patch->get_data() ) );
		$this->assertTrue( $patch->get_data()['hasDraft'] );
		$this->assertSame( '', $patch->get_data()['published']['name'] );

		$publish = $this->request( 'POST', '/organization/publish', array(), $patch->get_data()['etag'] );
		$this->assertSame( 200, $publish->get_status() );
		$this->assertSame( 'Wir mittendrin e. V.', $publish->get_data()['published']['name'] );
	}

	public function test_conflict_returns_409_with_understandable_message(): void {
		wp_set_current_user( $this->admin );
		$etag = $this->request( 'GET', '/organization' )->get_data()['etag'];
		$this->request( 'PATCH', '/organization', array( 'values' => array( 'city' => 'Köln' ) ), $etag );

		$second = $this->request( 'PATCH', '/organization', array( 'values' => array( 'city' => 'Bonn' ) ), $etag );
		$this->assertSame( 409, $second->get_status() );
		$this->assertSame( 'wir_mittendrin_conflict', $second->get_data()['code'] );
		$this->assertSame( array( 'city' => 'Köln' ), $second->get_data()['data']['changes'] );
		$this->assertStringContainsString( 'nothing is overwritten', $second->get_data()['message'] );
	}

	public function test_validation_rejects_unknown_fields_invalid_email_and_iban(): void {
		wp_set_current_user( $this->admin );
		$etag = $this->request( 'GET', '/organization' )->get_data()['etag'];
		$this->assertSame( 400, $this->request( 'PATCH', '/organization', array( 'values' => array( 'unbekannt' => 'x' ) ), $etag )->get_status() );
		$this->assertSame( 400, $this->request( 'PATCH', '/organization', array( 'values' => array( 'email' => 'keine-adresse' ) ), $etag )->get_status() );
		$iban = $this->request( 'PATCH', '/organization', array( 'values' => array( 'iban' => 'DE92 3705 0198 1005 1827 94' ) ), $etag );
		$this->assertSame( 400, $iban->get_status() );
		$this->assertSame( 'wir_mittendrin_invalid_iban', $iban->get_data()['code'] );
	}

	public function test_valid_iban_is_normalized_and_text_is_sanitized(): void {
		wp_set_current_user( $this->admin );
		$etag  = $this->request( 'GET', '/organization' )->get_data()['etag'];
		$patch = $this->request(
			'PATCH',
			'/organization',
			array(
				'values' => array(
					'iban' => 'de89370400440532013000',
					'bic'  => 'cobadeffxxx',
					'name' => 'Verein <script>alert(1)</script>',
				),
			),
			$etag
		);
		$this->assertSame( 200, $patch->get_status(), wp_json_encode( $patch->get_data() ) );
		$draft = $patch->get_data()['draft'];
		$this->assertSame( 'DE89 3704 0044 0532 0130 00', $draft['iban'] );
		$this->assertSame( 'COBADEFFXXX', $draft['bic'] );
		$this->assertStringNotContainsString( '<script>', $draft['name'] );
	}

	public function test_settings_index_requires_login(): void {
		wp_set_current_user( 0 );
		$request = new WP_REST_Request( 'GET', '/wir-mittendrin/v1/settings-index' );
		$this->assertSame( 401, rest_get_server()->dispatch( $request )->get_status() );
	}
	/**
	 * T-UNIT-OPTIMISTIC-LOCK (Paket 8-1): Jeder Einstellungsbereich und jede schreibende Aktion
	 * verlangt das ETag; ein veraltetes ETag ergibt 409, nichts wird überschrieben.
	 */
	public function test_every_section_and_write_action_requires_current_etag(): void {
		wp_set_current_user( $this->admin );
		$sections = array_keys( \WirMittendrin\Kernel\V1\Kernel::instance()->registry->sections() );
		$this->assertGreaterThanOrEqual( 10, count( $sections ) );
		foreach ( $sections as $section ) {
			$get = $this->request( 'GET', "/{$section}" );
			$this->assertSame( 200, $get->get_status(), $section );
			$etag = $get->get_data()['etag'];
			foreach ( array(
				'PATCH' => '',
				'POST'  => '/publish',
			) as $method => $suffix ) {
				$this->assertSame( 428, $this->request( $method, "/{$section}{$suffix}", array( 'values' => array() ) )->get_status(), "{$method} {$section}{$suffix} ohne ETag" );
			}
			foreach ( array( '/discard', '/reset' ) as $suffix ) {
				$this->assertSame( 428, $this->request( 'POST', "/{$section}{$suffix}", array( 'keys' => array() ) )->get_status(), "POST {$section}{$suffix} ohne ETag" );
			}
			$stale = $this->request( 'PATCH', "/{$section}", array( 'values' => array() ), 'veraltet-' . $etag );
			$this->assertSame( 409, $stale->get_status(), "{$section}: veraltetes ETag" );
			$this->assertSame( $etag, $this->request( 'GET', "/{$section}" )->get_data()['etag'], "{$section}: nichts verändert" );
		}
	}
}
