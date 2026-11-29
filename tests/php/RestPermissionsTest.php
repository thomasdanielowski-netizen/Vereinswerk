<?php
/**
 * Alle REST-Routen von Theme und Plugin haben eine echte Rechteprüfung (Plan Teilphase 6b,
 * Schritt 10; T-SEC-REST-PERMISSIONS): kein fehlender `permission_callback`, kein
 * `__return_true`, und ohne Anmeldung lässt keine Route etwas durch – außer der Positivliste.
 *
 * @package WirMittendrin
 */

require_once __DIR__ . '/ModuleTestTrait.php';

/**
 * Rechteprüfung aller Routen.
 */
class RestPermissionsTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	/**
	 * Routen, die ohne Anmeldung erlaubt sind, mit Begründung. Muster ohne Namensraum.
	 *
	 * @var array<string,string>
	 */
	private const PUBLIC_ROUTES = array();

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
		$GLOBALS['wp_rest_server'] = null;
		wp_set_current_user( 0 );
	}

	/**
	 * Eigene Routen: Muster => Handler.
	 *
	 * @return array<string,array<int,array<string,mixed>>>
	 */
	private function own_routes(): array {
		$routes = array();
		foreach ( rest_get_server()->get_routes() as $route => $handlers ) {
			// Die Übersicht des Namensraums legt WordPress selbst an (öffentlich wie `/wp/v2`).
			if ( str_starts_with( $route, '/wir-mittendrin/' ) && ! preg_match( '#^/wir-mittendrin/v\d+$#', $route ) ) {
				$routes[ $route ] = $handlers;
			}
		}
		return $routes;
	}

	public function test_every_route_has_a_real_permission_callback(): void {
		$routes = $this->own_routes();
		$this->assertGreaterThan( 30, count( $routes ), 'Routen von Theme und Plugin gefunden' );
		foreach ( $routes as $route => $handlers ) {
			foreach ( $handlers as $handler ) {
				$this->assertArrayHasKey( 'permission_callback', $handler, $route );
				$this->assertNotNull( $handler['permission_callback'], $route );
				$this->assertNotSame( '__return_true', $handler['permission_callback'], $route );
				$this->assertIsCallable( $handler['permission_callback'], $route );
			}
		}
	}

	public function test_nothing_is_allowed_without_login(): void {
		$allowed = array();
		foreach ( $this->own_routes() as $route => $handlers ) {
			foreach ( $handlers as $handler ) {
				foreach ( array_keys( $handler['methods'] ) as $method ) {
					$request = new WP_REST_Request( $method, $route );
					// Platzhalter der Route mit einer nicht vorhandenen ID bzw. der ersten Möglichkeit füllen.
					if ( preg_match_all( '/\(\?P<(\w+)>([^)]*)\)/', $route, $matches, PREG_SET_ORDER ) ) {
						foreach ( $matches as $match ) {
							$value = str_contains( $match[2], '\d' ) ? 999999 : explode( '|', $match[2] )[0];
							$request->set_url_params( array_merge( $request->get_url_params(), array( $match[1] => $value ) ) );
						}
					}
					$result = call_user_func( $handler['permission_callback'], $request );
					if ( true === $result && ! isset( self::PUBLIC_ROUTES[ $route ] ) ) {
						$allowed[] = $method . ' ' . $route;
					}
				}
			}
		}
		$this->assertSame( array(), $allowed, 'Ohne Anmeldung erlaubt' );
	}

	public function test_token_route_is_public_only_for_published_forms(): void {
		// Einzige Route, die Besucher brauchen: frisches Formular-Token (ohne Daten, `no-store`).
		$form = \WirMittendrin\Core\Modules\Forms\Kinds::create( 'contact' );
		$this->assertSame( 200, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/' . $form . '/token' ) )->get_status() );
		wp_update_post(
			array(
				'ID'          => $form,
				'post_status' => 'draft',
			)
		);
		$this->assertNotSame( 200, rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/forms/' . $form . '/token' ) )->get_status() );
	}

	public function test_subscriber_gets_nothing_either(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->test_nothing_is_allowed_without_login();
	}
}
