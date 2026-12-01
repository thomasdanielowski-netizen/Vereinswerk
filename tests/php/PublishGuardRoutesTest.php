<?php
/**
 * Test-IDs (Testkatalog): T-E2E-PUBLISH-GUARD (Inventur der Aktionen).
 *
 * Jede schreibende REST-Route von Theme und Plugin ist eingeordnet: „live“ (veröffentlicht,
 * löscht oder ändert die Webseite sofort) oder „entwurf“ (nur Entwurf, private Einstellung,
 * Vorschau oder Testaktion). Die Oberfläche darf live-Routen nur nach Bestätigung oder über eine
 * ausdrücklich so benannte Schaltfläche aufrufen; das prüft `veroeffentlichungsschutz.spec.js`
 * (Liste LIVE dort). Eine neue Route ohne Einordnung lässt diesen Test scheitern.
 *
 * @package WirMittendrin
 */

/**
 * Inventur der schreibenden Routen.
 */
class PublishGuardRoutesTest extends WP_UnitTestCase {

	/**
	 * Route => Einordnung.
	 */
	private const ROUTES = array(
		'/wir-mittendrin/v1/designs/switch'                => 'live',
		'/wir-mittendrin/v1/designs/(?P<design>[a-z0-9-]+)/reset' => 'live',
		'/wir-mittendrin/v1/designs/draft'                 => 'entwurf',
		'/wir-mittendrin/v1/designs/draft/publish'         => 'live',
		'/wir-mittendrin/v1/designs/versions/(?P<id>\d+)/restore' => 'live',
		'/wir-mittendrin/v1/designs/backups/(?P<id>[a-f0-9-]{36})/restore' => 'live',
		'/wir-mittendrin/v1/cockpit/preferences'           => 'entwurf',
		'/wir-mittendrin/v1/transfer/preview'              => 'entwurf',
		'/wir-mittendrin/v1/transfer/import'               => 'live',
		'/wir-mittendrin/v1/setup'                         => 'entwurf',
		'/wir-mittendrin/v1/setup/restart'                 => 'live',
		'/wir-mittendrin/v1/setup/finish'                  => 'live',
		'/wir-mittendrin/v1/quickstart/startseite'         => 'entwurf',
		'/wir-mittendrin/v1/quickstart/seite'              => 'entwurf',
		'/wir-mittendrin/v1/quickstart/beitrag'            => 'entwurf',
		'/wir-mittendrin/v1/quickstart/navigation'         => 'entwurf',
		'/wir-mittendrin/v1/quickstart/galerie'            => 'entwurf',
		'/wir-mittendrin/v1/quickstart/kontaktseite'       => 'entwurf',
		'/wir-mittendrin/v1/quickstart/spendenseite'       => 'entwurf',
		'/wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})' => 'entwurf',
		'/wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})/restore' => 'live',
		'/wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})/publish' => 'live',
		'/wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})/discard' => 'entwurf',
		'/wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})/reset' => 'live',
		'/wir-mittendrin/v1/events/(?P<id>\d+)/skip'       => 'live',
		'/wir-mittendrin/v1/events/(?P<id>\d+)/detach'     => 'live',
		'/wir-mittendrin/v1/forms'                         => 'entwurf',
		'/wir-mittendrin/v1/forms/(?P<id>\d+)/test'        => 'entwurf',
		'/wir-mittendrin/v1/forms/submissions/(?P<id>\d+)' => 'live',
		'/wir-mittendrin/v1/keys/(?P<action>rotate-dek|rotate-kek|recovery|restore)' => 'live',
		'/wir-mittendrin/v1/samples'                       => 'live',
		'/wir-mittendrin/v1/demo/(?P<set>[a-z0-9-]{2,40})' => 'live',
		'/wir-mittendrin/v1/demo/(?P<set>[a-z0-9-]{2,40})/remove' => 'live',
		'/wir-mittendrin/v1/demo/(?P<set>[a-z0-9-]{2,40})/remove-media' => 'live',
		'/wir-mittendrin/v1/demo/entries/adopt'            => 'live',
	);

	public function test_every_writing_route_is_classified(): void {
		$actual = array();
		foreach ( rest_get_server()->get_routes() as $route => $handlers ) {
			if ( ! str_starts_with( $route, '/wir-mittendrin/' ) ) {
				continue;
			}
			foreach ( $handlers as $handler ) {
				if ( array_diff( array_keys( (array) $handler['methods'] ), array( 'GET' ) ) ) {
					$actual[] = $route;
					break;
				}
			}
		}
		sort( $actual );
		$expected = array_keys( self::ROUTES );
		sort( $expected );
		$this->assertSame( $expected, $actual, 'Neue oder entfernte schreibende Route: hier einordnen und, falls „live“, in veroeffentlichungsschutz.spec.js (LIVE) aufnehmen' );
	}

	public function test_live_routes_are_covered_by_the_e2e_guard(): void {
		$spec = (string) file_get_contents( dirname( __DIR__ ) . '/e2e/specs/veroeffentlichungsschutz.spec.js' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		$this->assertMatchesRegularExpression( '/const LIVE = \[(.*?)\n\];/s', $spec );
		preg_match( '/const LIVE = \[(.*?)\n\];/s', $spec, $m );
		preg_match_all( '#\[ /([A-Z|]+)/, /(.+?)/ \]#', $m[1], $rules, PREG_SET_ORDER );
		$this->assertNotEmpty( $rules );
		foreach ( self::ROUTES as $route => $kind ) {
			if ( 'live' !== $kind ) {
				continue;
			}
			// Beispielpfad aus dem Routenmuster.
			$path    = preg_replace(
				array( '/\(\?P<design>[^)]+\)/', '/\(\?P<id>\\\\d\+\)/', '/\(\?P<id>\[a-f0-9-\]\{36\}\)/', '/\(\?P<section>[^)]+\)/', '/\(\?P<action>[^)]+\)/', '/\(\?P<set>[^)]+\)/' ),
				array( 'klarheit', '12', str_repeat( 'a', 36 ), 'kopfbereich', 'rotate-dek', 'gemeinschaft' ),
				$route
			);
			$covered = false;
			foreach ( $rules as $rule ) {
				if ( preg_match( '#' . str_replace( '#', '\#', $rule[2] ) . '#', $path ) ) {
					$covered = true;
					break;
				}
			}
			$this->assertTrue( $covered, "live-Route {$route} ({$path}) in LIVE der E2E-Prüfung" );
		}
	}
}
