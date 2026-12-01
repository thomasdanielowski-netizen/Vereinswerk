<?php
/**
 * Phase 6a, Wiederholungsregeln und Zeitzonen (A20.18, A20.28, ADR-007).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Events\Recurrence;

/**
 * Test-IDs (Testkatalog): T-UNIT-EVENT-RECURRENCE.
 *
 * @covers \WirMittendrin\Core\Modules\Events\Recurrence
 */
class RecurrenceTest extends WP_UnitTestCase {

	/**
	 * Termine im Jahr 2026 (UTC-Fenster).
	 *
	 * @param array<string,mixed> $event Veranstaltung.
	 * @return list<array{date:string,start:DateTimeImmutable,end:DateTimeImmutable}>
	 */
	private function year( array $event ): array {
		$utc = new DateTimeZone( 'UTC' );
		return Recurrence::instances( $event + array( 'timezone' => 'Europe/Berlin' ), new DateTimeImmutable( '2026-01-01', $utc ), new DateTimeImmutable( '2027-12-31', $utc ) );
	}

	/**
	 * UTC-Zeiten als Text.
	 *
	 * @param list<array{date:string,start:DateTimeImmutable,end:DateTimeImmutable}> $items Termine.
	 * @return list<string>
	 */
	private function utc( array $items ): array {
		return array_map( static fn( array $i ): string => $i['start']->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i' ), $items );
	}

	public function test_weekly_series_keeps_local_time_across_spring_dst(): void {
		$items = $this->year(
			array(
				'start' => '2026-03-24T19:00',
				'end'   => '2026-03-24T21:00',
				'rule'  => array(
					'freq'  => 'weekly',
					'end'   => 'count',
					'count' => 3,
				),
			)
		);
		$this->assertSame( array( '2026-03-24 18:00', '2026-03-31 17:00', '2026-04-07 17:00' ), $this->utc( $items ) );
		foreach ( $items as $item ) {
			$this->assertSame( '19:00', $item['start']->format( 'H:i' ) );
			$this->assertSame( '21:00', $item['end']->format( 'H:i' ) );
		}
	}

	public function test_weekly_series_keeps_local_time_across_autumn_dst(): void {
		$items = $this->year(
			array(
				'start' => '2026-10-20T19:00',
				'rule'  => array(
					'freq'  => 'weekly',
					'end'   => 'count',
					'count' => 2,
				),
			)
		);
		$this->assertSame( array( '2026-10-20 17:00', '2026-10-27 18:00' ), $this->utc( $items ) );
	}

	public function test_nonexistent_local_time_moves_forward(): void {
		$items = $this->year(
			array(
				'start' => '2026-03-29T02:30',
				'end'   => '2026-03-29T04:00',
			)
		);
		$this->assertCount( 1, $items );
		$this->assertSame( '03:30', $items[0]['start']->format( 'H:i' ) );
		$this->assertSame( '2026-03-29 01:30', $this->utc( $items )[0] );
	}

	public function test_ambiguous_autumn_time_is_standard_time(): void {
		// 02:30 gibt es am Umstellungstag zweimal; PHP nimmt die Winterzeit (CET, 01:30 UTC).
		$items = $this->year( array( 'start' => '2026-10-25T02:30' ) );
		$this->assertSame( '2026-10-25 01:30', $this->utc( $items )[0] );
		$this->assertSame( 'CET', $items[0]['start']->format( 'T' ) );
	}

	public function test_all_day_event_over_dst_spans_whole_local_days(): void {
		$items = $this->year(
			array(
				'start'   => '2026-10-24',
				'end'     => '2026-10-25',
				'all_day' => true,
			)
		);
		$this->assertSame( '2026-10-23 22:00', $this->utc( $items )[0] );
		$this->assertSame( '2026-10-25 23:00', $items[0]['end']->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i' ) );
	}

	public function test_server_timezone_does_not_change_results(): void {
		$old = date_default_timezone_get();
		date_default_timezone_set( 'America/New_York' ); // phpcs:ignore WordPress.DateTime.RestrictedFunctions.timezone_change_date_default_timezone_set -- Test: Server-Zeitzone ungleich Webseite.
		try {
			$items = $this->year( array( 'start' => '2026-07-01T10:00' ) );
		} finally {
			date_default_timezone_set( $old ); // phpcs:ignore WordPress.DateTime.RestrictedFunctions.timezone_change_date_default_timezone_set
		}
		$this->assertSame( '2026-07-01 08:00', $this->utc( $items )[0] );
	}

	public function test_site_timezone_is_used_without_event_timezone(): void {
		update_option( 'timezone_string', 'Europe/Vienna' );
		$utc   = new DateTimeZone( 'UTC' );
		$items = Recurrence::instances( array( 'start' => '2026-01-10T12:00' ), new DateTimeImmutable( '2026-01-01', $utc ), new DateTimeImmutable( '2026-02-01', $utc ) );
		$this->assertSame( 'Europe/Vienna', $items[0]['start']->getTimezone()->getName() );
		$this->assertSame( '2026-01-10 11:00', $this->utc( $items )[0] );
		update_option( 'timezone_string', '' );
	}

	public function test_weekly_interval_with_days_and_exception(): void {
		$items = $this->year(
			array(
				'start' => '2026-01-05T10:00',
				'rule'  => array(
					'freq'     => 'weekly',
					'interval' => 2,
					'byday'    => array( 'MO', 'TH' ),
					'exdates'  => array( '2026-01-08' ),
					'end'      => 'until',
					'until'    => '2026-02-05',
				),
			)
		);
		$this->assertSame( array( '2026-01-05', '2026-01-19', '2026-01-22', '2026-02-02', '2026-02-05' ), array_column( $items, 'date' ) );
	}

	public function test_count_includes_exceptions_like_rrule(): void {
		$items = $this->year(
			array(
				'start' => '2026-01-01T10:00',
				'rule'  => array(
					'freq'    => 'daily',
					'end'     => 'count',
					'count'   => 3,
					'exdates' => array( '2026-01-02' ),
				),
			)
		);
		$this->assertSame( array( '2026-01-01', '2026-01-03' ), array_column( $items, 'date' ) );
	}

	public function test_monthly_on_31st_skips_short_months(): void {
		$items = array_slice(
			$this->year(
				array(
					'start' => '2026-01-31T10:00',
					'rule'  => array( 'freq' => 'monthly' ),
				)
			),
			0,
			4
		);
		$this->assertSame( array( '2026-01-31', '2026-03-31', '2026-05-31', '2026-07-31' ), array_column( $items, 'date' ) );
	}

	public function test_monthly_nth_and_last_weekday(): void {
		$second = array_slice(
			$this->year(
				array(
					'start' => '2026-01-13T19:00',
					'rule'  => array(
						'freq'    => 'monthly',
						'monthly' => 'weekday',
					),
				)
			),
			0,
			4
		);
		$this->assertSame( array( '2026-01-13', '2026-02-10', '2026-03-10', '2026-04-14' ), array_column( $second, 'date' ) );
		$last = array_slice(
			$this->year(
				array(
					'start' => '2026-01-26T10:00',
					'rule'  => array(
						'freq'    => 'monthly',
						'monthly' => 'last',
					),
				)
			),
			0,
			3
		);
		$this->assertSame( array( '2026-01-26', '2026-02-23', '2026-03-30' ), array_column( $last, 'date' ) );
		// Der fünfte Wochentag gilt als „letzter“.
		$fifth = array_slice(
			$this->year(
				array(
					'start' => '2026-01-29T10:00',
					'rule'  => array(
						'freq'    => 'monthly',
						'monthly' => 'weekday',
					),
				)
			),
			0,
			2
		);
		$this->assertSame( array( '2026-01-29', '2026-02-26' ), array_column( $fifth, 'date' ) );
	}

	public function test_yearly_on_february_29_only_in_leap_years(): void {
		$utc   = new DateTimeZone( 'UTC' );
		$items = Recurrence::instances(
			array(
				'start'    => '2028-02-29T12:00',
				'timezone' => 'Europe/Berlin',
				'rule'     => array( 'freq' => 'yearly' ),
			),
			new DateTimeImmutable( '2028-01-01', $utc ),
			new DateTimeImmutable( '2037-01-01', $utc )
		);
		$this->assertSame( array( '2028-02-29', '2032-02-29', '2036-02-29' ), array_column( $items, 'date' ) );
	}

	public function test_window_limits_open_series(): void {
		$utc   = new DateTimeZone( 'UTC' );
		$items = Recurrence::instances(
			array(
				'start'    => '2026-01-01T10:00',
				'timezone' => 'UTC',
				'rule'     => array( 'freq' => 'daily' ),
			),
			new DateTimeImmutable( '2026-01-10', $utc ),
			new DateTimeImmutable( '2026-01-13', $utc )
		);
		$this->assertSame( array( '2026-01-10', '2026-01-11', '2026-01-12' ), array_column( $items, 'date' ) );
	}

	public function test_long_running_series_reaches_the_window(): void {
		$utc   = new DateTimeZone( 'UTC' );
		$items = Recurrence::instances(
			array(
				'start'    => '2000-01-04T19:00',
				'timezone' => 'Europe/Berlin',
				'rule'     => array( 'freq' => 'weekly' ),
			),
			new DateTimeImmutable( '2026-06-01', $utc ),
			new DateTimeImmutable( '2026-07-01', $utc )
		);
		$this->assertSame( array( '2026-06-02', '2026-06-09', '2026-06-16', '2026-06-23', '2026-06-30' ), array_column( $items, 'date' ) );
		$monthly = Recurrence::instances(
			array(
				'start'    => '1990-01-31T10:00',
				'timezone' => 'UTC',
				'rule'     => array(
					'freq'     => 'monthly',
					'interval' => 3,
				),
			),
			new DateTimeImmutable( '2026-01-01', $utc ),
			new DateTimeImmutable( '2026-12-31', $utc )
		);
		$this->assertSame( array( '2026-01-31', '2026-07-31', '2026-10-31' ), array_column( $monthly, 'date' ) );
	}

	public function test_normalize_rejects_invalid_values(): void {
		$rule = Recurrence::normalize(
			array(
				'freq'     => 'hourly',
				'interval' => -4,
				'byday'    => array( 'XX', 'MO' ),
				'end'      => 'until',
				'until'    => 'tomorrow',
				'exdates'  => array( '2026-01-01', 'nope', '2026-01-01' ),
			)
		);
		$this->assertSame( 'none', $rule['freq'] );
		$this->assertSame( 1, $rule['interval'] );
		$this->assertSame( array( 'MO' ), $rule['byday'] );
		$this->assertSame( 'never', $rule['end'] );
		$this->assertSame( array( '2026-01-01' ), $rule['exdates'] );
	}

	public function test_invalid_start_and_end_before_start(): void {
		$this->assertSame( array(), $this->year( array( 'start' => 'soon' ) ) );
		$items = $this->year(
			array(
				'start' => '2026-05-01T18:00',
				'end'   => '2026-05-01T17:00',
			)
		);
		$this->assertSame( '20:00', $items[0]['end']->format( 'H:i' ) );
	}

	public function test_describe_in_plain_language(): void {
		$this->assertSame( '', Recurrence::describe( array(), '2026-01-01' ) );
		$this->assertSame( 'Every day', Recurrence::describe( array( 'freq' => 'daily' ), '2026-01-01' ) );
		$this->assertSame(
			'Every 3 days',
			Recurrence::describe(
				array(
					'freq'     => 'daily',
					'interval' => 3,
				),
				'2026-01-01'
			)
		);
		$this->assertStringStartsWith(
			'Every 2 weeks on ',
			Recurrence::describe(
				array(
					'freq'     => 'weekly',
					'interval' => 2,
				),
				'2026-01-13'
			)
		);
		$this->assertSame( 'Every month on day 31', Recurrence::describe( array( 'freq' => 'monthly' ), '2026-01-31' ) );
		$this->assertStringContainsString(
			'second',
			Recurrence::describe(
				array(
					'freq'    => 'monthly',
					'monthly' => 'weekday',
				),
				'2026-01-13'
			)
		);
		$this->assertStringContainsString(
			'last',
			Recurrence::describe(
				array(
					'freq'     => 'monthly',
					'monthly'  => 'last',
					'interval' => 2,
				),
				'2026-01-26'
			)
		);
		$this->assertStringStartsWith( 'Every year on ', Recurrence::describe( array( 'freq' => 'yearly' ), '2026-05-01' ) );
		$this->assertStringContainsString(
			', until ',
			Recurrence::describe(
				array(
					'freq'     => 'yearly',
					'interval' => 2,
					'end'      => 'until',
					'until'    => '2030-01-01',
				),
				'2026-05-01'
			)
		);
		$this->assertStringEndsWith(
			', 5 times',
			Recurrence::describe(
				array(
					'freq'  => 'weekly',
					'byday' => array( 'MO', 'FR' ),
					'end'   => 'count',
					'count' => 5,
				),
				'2026-01-05'
			)
		);
	}
}
