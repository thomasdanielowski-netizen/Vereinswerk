<?php
/**
 * Phase 6a, Veranstaltungen: Termin-Tabelle, ICS, Kalender, Bearbeitung von Serien (A20, ADR-007).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Events\Calendar;
use WirMittendrin\Core\Modules\Events\Ics;
use WirMittendrin\Core\Modules\Events\Module;
use WirMittendrin\Core\Modules\Events\Occurrences;
use WirMittendrin\Core\Modules\Events\Rest;
use WirMittendrin\Core\Modules\Query;

/**
 * Test-IDs (Testkatalog): T-UNIT-CPT-EVENT, T-UNIT-EVENT-ICS, T-UNIT-EVENT-RECURRENCE.
 *
 * @covers \WirMittendrin\Core\Modules\Events\Module
 * @covers \WirMittendrin\Core\Modules\Events\Occurrences
 * @covers \WirMittendrin\Core\Modules\Events\Ics
 * @covers \WirMittendrin\Core\Modules\Events\Calendar
 * @covers \WirMittendrin\Core\Modules\Events\Rest
 */
class EventsTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
		update_option( 'timezone_string', 'Europe/Berlin' );
		Occurrences::install();
		global $wpdb;
		$wpdb->query( 'DELETE FROM ' . Occurrences::table() ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared -- Test.
	}

	public function tear_down(): void {
		update_option( 'timezone_string', '' );
		unset( $_GET['wm-month'] );
		parent::tear_down();
	}

	/**
	 * Veranstaltung mit Terminen anlegen.
	 *
	 * @param array<string,mixed> $meta   Metadaten.
	 * @param string              $status Status.
	 * @param string              $title  Titel.
	 */
	private function event( array $meta, string $status = 'publish', string $title = 'Fest' ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'   => Module::TYPE,
				'post_status' => $status,
				'post_title'  => $title,
			)
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		Occurrences::sync( $id );
		return $id;
	}

	/**
	 * Datum relativ zu heute in der Zeitzone der Webseite.
	 *
	 * @param string $modify Änderung.
	 */
	private function day( string $modify ): string {
		return ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( $modify )->format( 'Y-m-d' );
	}

	public function test_post_type_taxonomy_and_meta_are_registered(): void {
		$this->assertTrue( post_type_exists( Module::TYPE ) );
		$this->assertTrue( taxonomy_exists( Module::CATEGORY ) );
		$keys = get_registered_meta_keys( 'post', Module::TYPE );
		foreach ( array( 'wm_start', 'wm_end', 'wm_timezone', 'wm_recurrence', 'wm_status', 'wm_registration_url' ) as $key ) {
			$this->assertArrayHasKey( $key, $keys );
		}
		$this->assertTrue( $keys['wm_start']['show_in_rest'] );
	}

	public function test_meta_is_sanitized(): void {
		$id = $this->event( array() );
		update_post_meta( $id, 'wm_start', 'next friday' );
		update_post_meta( $id, 'wm_timezone', 'Mars/Olympus' );
		update_post_meta( $id, 'wm_status', 'exploded' );
		update_post_meta(
			$id,
			'wm_recurrence',
			array(
				'freq'     => 'weekly',
				'interval' => 500,
			)
		);
		$this->assertSame( '', get_post_meta( $id, 'wm_start', true ) );
		$this->assertSame( '', get_post_meta( $id, 'wm_timezone', true ) );
		$this->assertSame( 'scheduled', get_post_meta( $id, 'wm_status', true ) );
		$this->assertSame( 99, get_post_meta( $id, 'wm_recurrence', true )['interval'] );
	}

	public function test_sync_writes_occurrences_and_trash_removes_them(): void {
		$id = $this->event(
			array(
				'wm_start'      => $this->day( '+1 day' ) . 'T19:00',
				'wm_recurrence' => array(
					'freq'  => 'weekly',
					'end'   => 'count',
					'count' => 4,
				),
			)
		);
		$this->assertCount( 4, Occurrences::upcoming_for( $id, 10 ) );
		wp_trash_post( $id );
		$this->assertCount( 0, Occurrences::upcoming_for( $id, 10 ) );
		wp_untrash_post( $id );
		wp_publish_post( $id );
		$this->assertCount( 4, Occurrences::upcoming_for( $id, 10 ) );
		wp_delete_post( $id, true );
		$this->assertCount( 0, Occurrences::upcoming_for( $id, 10 ) );
	}

	public function test_open_series_is_limited_to_window_and_extended_by_cron(): void {
		$id    = $this->event(
			array(
				'wm_start'      => $this->day( '-1 day' ) . 'T10:00',
				'wm_recurrence' => array( 'freq' => 'daily' ),
			)
		);
		$count = count( Occurrences::upcoming_for( $id, 2000 ) );
		// Ab gestern bis 24 Monate voraus: rund 731 Termine; die Serie begann gestern.
		$this->assertGreaterThan( 725, $count );
		$this->assertLessThan( 740, $count );
		global $wpdb;
		$wpdb->query( 'DELETE FROM ' . Occurrences::table() ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared -- Test.
		Occurrences::extend();
		$this->assertCount( $count, Occurrences::upcoming_for( $id, 2000 ) );
		$this->assertNotFalse( wp_next_scheduled( Occurrences::CRON ) );
	}

	public function test_upcoming_and_past_order_and_only_published(): void {
		$later  = $this->event( array( 'wm_start' => $this->day( '+10 days' ) . 'T18:00' ), 'publish', 'Später' );
		$sooner = $this->event( array( 'wm_start' => $this->day( '+2 days' ) . 'T18:00' ), 'publish', 'Bald' );
		$this->event( array( 'wm_start' => $this->day( '+1 day' ) . 'T18:00' ), 'draft', 'Entwurf' );
		$old   = $this->event( array( 'wm_start' => $this->day( '-20 days' ) . 'T18:00' ), 'publish', 'Alt' );
		$older = $this->event( array( 'wm_start' => $this->day( '-40 days' ) . 'T18:00' ), 'publish', 'Älter' );
		$this->assertSame( array( $sooner, $later ), Occurrences::event_ids( 'upcoming' ) );
		$this->assertSame( array( $old, $older ), Occurrences::event_ids( 'past' ) );
		$this->assertSame( $this->day( '+2 days' ), Occurrences::next( $sooner )['date'] );
		$this->assertSame( $this->day( '-20 days' ), Occurrences::next( $old )['date'], 'ohne kommenden Termin der letzte' );
	}

	public function test_query_loop_scope_orders_by_next_date(): void {
		$later  = $this->event( array( 'wm_start' => $this->day( '+9 days' ) . 'T18:00' ), 'publish', 'B' );
		$sooner = $this->event( array( 'wm_start' => $this->day( '+3 days' ) . 'T18:00' ), 'publish', 'A' );
		$block  = new WP_Block(
			array( 'blockName' => 'core/post-template' ),
			array(
				'queryId' => 7,
				'query'   => array( 'wmScope' => 'upcoming' ),
			)
		);
		$vars   = Query::block_vars( array( 'post_type' => Module::TYPE ), $block );
		$this->assertSame( array( $sooner, $later ), $vars['post__in'] );
		$this->assertSame( 'post__in', $vars['orderby'] );
		$posts = get_posts( $vars + array( 'posts_per_page' => 10 ) );
		$this->assertSame( array( $sooner, $later ), wp_list_pluck( $posts, 'ID' ) );
	}

	public function test_when_formats_local_time_and_all_day(): void {
		update_option( 'time_format', 'H:i' );
		$id   = $this->event(
			array(
				'wm_start' => '2026-07-04T19:00',
				'wm_end'   => '2026-07-04T21:30',
			)
		);
		$when = Module::when( $id, Occurrences::next( $id ) );
		$this->assertStringContainsString( '19:00', $when['time'] );
		$this->assertStringContainsString( '21:30', $when['time'] );
		$this->assertSame( '2026-07-04T19:00:00+02:00', $when['datetime'] );
		$all  = $this->event(
			array(
				'wm_start'   => '2026-07-04',
				'wm_end'     => '2026-07-05',
				'wm_all_day' => true,
			)
		);
		$when = Module::when( $all, Occurrences::next( $all ) );
		$this->assertSame( 'All day', $when['time'] );
		$this->assertStringContainsString( ' – ', $when['date'] );
	}

	public function test_when_adds_uhr_only_for_24_hour_format(): void {
		$uhr = static fn( $translation, $text, $context ) => 'event time, e.g. 19:00–21:00 (German adds “Uhr”)' === $context ? '%s Uhr' : $translation;
		add_filter( 'gettext_with_context_wir-mittendrin-core', $uhr, 10, 3 );
		$id  = $this->event(
			array(
				'wm_start' => '2026-07-04T15:00',
				'wm_end'   => '2026-07-04T17:00',
			)
		);
		update_option( 'time_format', 'H:i' );
		$this->assertSame( '15:00–17:00 Uhr', Module::when( $id, Occurrences::next( $id ) )['time'] );
		update_option( 'time_format', 'g:i a' );
		$this->assertSame( '3:00 pm–5:00 pm', Module::when( $id, Occurrences::next( $id ) )['time'] );
		update_option( 'time_format', 'G \\U\\h\\r' );
		$this->assertStringEndsWith( 'Uhr', Module::when( $id, Occurrences::next( $id ) )['time'] );
		remove_filter( 'gettext_with_context_wir-mittendrin-core', $uhr, 10 );
		update_option( 'time_format', 'H:i' );
	}

	public function test_ics_with_timezone_escaping_and_folding(): void {
		$id  = $this->event(
			array(
				'wm_start'         => '2026-03-28T19:00',
				'wm_end'           => '2026-03-28T22:00',
				'wm_timezone'      => 'Europe/Berlin',
				'wm_venue_name'    => 'Saal; Haus, Garten',
				'wm_venue_address' => "Musterstraße 1\n12345 Musterstadt",
				'wm_status'        => 'cancelled',
			),
			'publish',
			'Frühlingsfest mit einem sehr langen Titel, damit die Zeile über fünfundsiebzig Oktette lang wird und gefaltet werden muss'
		);
		$ics = Ics::build( get_post( $id ), Occurrences::next( $id ), new DateTimeImmutable( '2026-01-01T00:00:00Z' ) );
		$this->assertStringStartsWith( "BEGIN:VCALENDAR\r\n", $ics );
		$this->assertStringContainsString( "DTSTART;TZID=Europe/Berlin:20260328T190000\r\n", $ics );
		$this->assertStringContainsString( "DTEND;TZID=Europe/Berlin:20260328T220000\r\n", $ics );
		$this->assertStringContainsString( "TZOFFSETFROM:+0100\r\nTZOFFSETTO:+0200", $ics );
		$this->assertStringContainsString( 'LOCATION:Saal\; Haus\\, Garten\\, Musterstraße 1\\, 12345 Musterstadt', str_replace( "\r\n ", '', $ics ) );
		$this->assertStringContainsString( 'STATUS:CANCELLED', $ics );
		$this->assertStringContainsString( 'DTSTAMP:20260101T000000Z', $ics );
		foreach ( explode( "\r\n", $ics ) as $line ) {
			$this->assertLessThanOrEqual( 75, strlen( $line ), $line );
		}
		$this->assertTrue( mb_check_encoding( str_replace( "\r\n ", '', $ics ), 'UTF-8' ) );
	}

	public function test_ics_all_day_uses_dates(): void {
		$id  = $this->event(
			array(
				'wm_start'   => '2026-08-01',
				'wm_end'     => '2026-08-02',
				'wm_all_day' => true,
			)
		);
		$ics = Ics::build( get_post( $id ), Occurrences::next( $id ) );
		$this->assertStringContainsString( "DTSTART;VALUE=DATE:20260801\r\n", $ics );
		$this->assertStringContainsString( "DTEND;VALUE=DATE:20260803\r\n", $ics );
		$this->assertStringNotContainsString( 'VTIMEZONE', $ics );
	}

	public function test_ics_url(): void {
		$id = $this->event( array( 'wm_start' => '2026-08-01T10:00' ) );
		$this->assertStringContainsString( 'wm-ics=2026-08-01', Module::ics_url( $id, '2026-08-01' ) );
		$this->assertStringContainsString( 'wm-ics=1', Module::ics_url( $id ) );
	}

	public function test_calendar_renders_month_without_javascript(): void {
		$cancelled = $this->event(
			array(
				'wm_start'  => '2026-05-14T18:00',
				'wm_status' => 'cancelled',
			),
			'publish',
			'Abgesagtes Treffen'
		);
		$this->event(
			array(
				'wm_start'   => '2026-05-20',
				'wm_end'     => '2026-05-21',
				'wm_all_day' => true,
			),
			'publish',
			'Zeltlager'
		);
		$this->event( array( 'wm_start' => '2026-06-02T18:00' ), 'publish', 'Juni' );
		$_GET['wm-month'] = '2026-05';
		$html             = Calendar::render( array() );
		$this->assertStringContainsString( '<table', $html );
		$this->assertStringContainsString( 'Abgesagtes Treffen', $html );
		$this->assertStringContainsString( 'wm-badge--cancelled', $html );
		$this->assertSame( 2, substr_count( $html, 'Zeltlager' ), 'mehrtägig an beiden Tagen' );
		$this->assertStringNotContainsString( 'Juni</a>', $html );
		$this->assertStringContainsString( 'wm-month=2026-04', $html );
		$this->assertStringContainsString( 'wm-month=2026-06', $html );
		$this->assertStringNotContainsString( '<script', $html );
		$this->assertStringContainsString( (string) get_permalink( $cancelled ), $html );
	}

	public function test_calendar_ignores_invalid_month(): void {
		$_GET['wm-month'] = '2026-13';
		$this->assertSame( ( new DateTimeImmutable( 'now', wp_timezone() ) )->format( 'Y-m' ), Calendar::month()->format( 'Y-m' ) );
		$_GET['wm-month'] = '<script>';
		$this->assertStringNotContainsString( '<script>', Calendar::render( array() ) );
	}

	public function test_calendar_by_category(): void {
		$term = self::factory()->term->create(
			array(
				'taxonomy' => Module::CATEGORY,
				'slug'     => 'sport',
			)
		);
		$a    = $this->event( array( 'wm_start' => '2026-05-10T10:00' ), 'publish', 'Lauftreff' );
		$this->event( array( 'wm_start' => '2026-05-11T10:00' ), 'publish', 'Lesekreis' );
		wp_set_object_terms( $a, array( $term ), Module::CATEGORY );
		$_GET['wm-month'] = '2026-05';
		$html             = Calendar::render( array( 'category' => 'sport' ) );
		$this->assertStringContainsString( 'Lauftreff', $html );
		$this->assertStringNotContainsString( 'Lesekreis', $html );
	}

	public function test_skip_and_detach_a_date(): void {
		$editor = self::factory()->user->create( array( 'role' => 'editor' ) );
		wp_set_current_user( $editor );
		$start = $this->day( '+7 days' );
		$id    = $this->event(
			array(
				'wm_start'      => $start . 'T19:00',
				'wm_end'        => $start . 'T21:00',
				'wm_recurrence' => array(
					'freq'  => 'weekly',
					'end'   => 'count',
					'count' => 4,
				),
			)
		);
		$dates = array_column( Occurrences::upcoming_for( $id ), 'date' );
		$req   = new WP_REST_Request( 'POST', "/wir-mittendrin/v1/events/{$id}/skip" );
		$req->set_param( 'date', $dates[1] );
		$res = rest_do_request( $req );
		$this->assertSame( 200, $res->get_status() );
		$this->assertNotContains( $dates[1], array_column( Occurrences::upcoming_for( $id ), 'date' ) );
		$this->assertContains( $dates[1], get_post_meta( $id, 'wm_recurrence', true )['exdates'] );

		$req = new WP_REST_Request( 'POST', "/wir-mittendrin/v1/events/{$id}/detach" );
		$req->set_param( 'date', $dates[2] );
		$res = rest_do_request( $req );
		$this->assertSame( 201, $res->get_status() );
		$new = (int) $res->get_data()['id'];
		$this->assertSame( 'draft', get_post_status( $new ) );
		$this->assertSame( $id, (int) get_post_meta( $new, 'wm_series', true ) );
		$this->assertSame( $dates[2] . 'T19:00', get_post_meta( $new, 'wm_start', true ) );
		$rule = get_post_meta( $new, 'wm_recurrence', true );
		$this->assertTrue( empty( $rule ) || 'none' === ( $rule['freq'] ?? 'none' ), 'der abgelöste Termin wiederholt sich nicht' );
		$this->assertNotContains( $dates[2], array_column( Occurrences::upcoming_for( $id ), 'date' ) );

		$list = rest_do_request( new WP_REST_Request( 'GET', "/wir-mittendrin/v1/events/{$id}/occurrences" ) )->get_data();
		$this->assertCount( 2, $list['items'] );
		$this->assertSame( $dates[2], $list['detached'][0]['date'] );
		$this->assertStringContainsString( '4', $list['rule'] );

		$bad = new WP_REST_Request( 'POST', "/wir-mittendrin/v1/events/{$id}/detach" );
		$bad->set_param( 'date', '2001-01-01' );
		$this->assertSame( 404, rest_do_request( $bad )->get_status() );
	}

	public function test_series_endpoints_need_edit_rights(): void {
		$id = $this->event( array( 'wm_start' => $this->day( '+3 days' ) . 'T19:00' ) );
		foreach ( array( 0, self::factory()->user->create( array( 'role' => 'subscriber' ) ), self::factory()->user->create( array( 'role' => 'author' ) ) ) as $user ) {
			wp_set_current_user( $user );
			$req = new WP_REST_Request( 'POST', "/wir-mittendrin/v1/events/{$id}/skip" );
			$req->set_param( 'date', $this->day( '+3 days' ) );
			$this->assertContains( rest_do_request( $req )->get_status(), array( 401, 403 ), "Benutzer {$user}" );
		}
		$this->assertFalse( Rest::can_edit( new WP_REST_Request( 'GET', '/x' ) ) );
	}

	public function test_json_ld_only_on_event_pages(): void {
		$id = $this->event(
			array(
				'wm_start'      => $this->day( '+5 days' ) . 'T19:00',
				'wm_venue_name' => 'Halle',
			)
		);
		$this->go_to( get_permalink( $id ) );
		ob_start();
		Module::json_ld();
		$out = (string) ob_get_clean();
		$this->assertStringContainsString( '"@type":"Event"', $out );
		$this->assertStringContainsString( 'EventScheduled', $out );
		$this->assertStringContainsString( '"name":"Halle"', $out );
		$this->go_to( home_url( '/' ) );
		ob_start();
		Module::json_ld();
		$this->assertSame( '', ob_get_clean() );
	}

	public function test_archive_main_query_uses_upcoming_order(): void {
		$b = $this->event( array( 'wm_start' => $this->day( '+8 days' ) . 'T18:00' ), 'publish', 'B' );
		$a = $this->event( array( 'wm_start' => $this->day( '+4 days' ) . 'T18:00' ), 'publish', 'A' );
		$this->go_to( get_post_type_archive_link( Module::TYPE ) );
		$this->assertSame( array( $a, $b ), wp_list_pluck( $GLOBALS['wp_query']->posts, 'ID' ) );
	}
}
