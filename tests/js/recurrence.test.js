/**
 * T-UNIT-RECURRENCE (Editor): Klartext und Prüfung der Wiederholungsregeln im Editor
 * (plugins/wir-mittendrin-core/src-js/modules/recurrence.js). Die Berechnung der Termine prüft
 * PHPUnit (RecurrenceTest); beide Seiten nutzen dieselbe Regel-Teilmenge.
 */
import { describe, expect, it } from 'vitest';
import {
	describe as describeRule,
	normalize,
	nth,
	problems,
	weekdayIndex,
} from '../../plugins/wir-mittendrin-core/src-js/modules/recurrence';

describe( 'normalize', () => {
	it( 'setzt unbekannte Werte auf sichere Vorgaben', () => {
		expect(
			normalize( {
				freq: 'hourly',
				interval: '0',
				byday: [ 'XX', 'FR', 'MO' ],
				end: 'until',
				until: 'bald',
				exdates: [ '2026-01-02', 'x', '2026-01-01', '2026-01-02' ],
			} )
		).toEqual( {
			freq: 'none',
			interval: 1,
			byday: [ 'MO', 'FR' ],
			monthly: 'day',
			end: 'never',
			until: '',
			count: 0,
			exdates: [ '2026-01-01', '2026-01-02' ],
		} );
		expect( normalize( { interval: 500, count: 9999 } ) ).toMatchObject( {
			interval: 99,
			count: 500,
		} );
		expect( normalize( undefined ).freq ).toBe( 'none' );
	} );
} );

describe( 'Wochentag und n-ter Wochentag', () => {
	it( 'zählt ab Montag und ab dem Monatsanfang', () => {
		expect( weekdayIndex( '2026-01-12' ) ).toBe( 0 );
		expect( weekdayIndex( '2026-01-18' ) ).toBe( 6 );
		expect( nth( '2026-01-13' ) ).toBe( 2 );
		expect( nth( '2026-01-29' ) ).toBe( 5 );
	} );
} );

describe( 'Klartext', () => {
	it( 'beschreibt alle Häufigkeiten', () => {
		expect( describeRule( {}, '2026-01-01' ) ).toBe( '' );
		expect( describeRule( { freq: 'daily' }, '' ) ).toBe( '' );
		expect( describeRule( { freq: 'daily' }, '2026-01-01' ) ).toBe(
			'Every day'
		);
		expect(
			describeRule( { freq: 'daily', interval: 2 }, '2026-01-01' )
		).toBe( 'Every 2 days' );
		expect( describeRule( { freq: 'weekly' }, '2026-01-13' ) ).toBe(
			'Every week on Tuesday'
		);
		expect(
			describeRule(
				{ freq: 'weekly', interval: 2, byday: [ 'MO', 'WE', 'FR' ] },
				'2026-01-12'
			)
		).toBe( 'Every 2 weeks on Monday, Wednesday and Friday' );
		expect( describeRule( { freq: 'monthly' }, '2026-01-31' ) ).toBe(
			'Every month on day 31'
		);
		expect(
			describeRule( { freq: 'monthly', interval: 3 }, '2026-01-31' )
		).toBe( 'Every 3 months on day 31' );
		expect(
			describeRule(
				{ freq: 'monthly', monthly: 'weekday' },
				'2026-01-13'
			)
		).toBe( 'Every month on the second Tuesday' );
		expect(
			describeRule(
				{ freq: 'monthly', monthly: 'weekday', interval: 2 },
				'2026-01-29'
			)
		).toBe( 'Every 2 months on the last Thursday' );
		expect( describeRule( { freq: 'yearly' }, '2026-05-01' ) ).toMatch(
			/^Every year on /
		);
		expect(
			describeRule( { freq: 'yearly', interval: 2 }, '2026-05-01' )
		).toMatch( /^Every 2 years on / );
	} );

	it( 'nennt das Ende', () => {
		expect(
			describeRule(
				{ freq: 'daily', end: 'count', count: 1 },
				'2026-01-01'
			)
		).toBe( 'Every day, 1 time' );
		expect(
			describeRule(
				{ freq: 'daily', end: 'count', count: 4 },
				'2026-01-01'
			)
		).toBe( 'Every day, 4 times' );
		expect(
			describeRule(
				{ freq: 'daily', end: 'until', until: '2027-12-31' },
				'2026-01-01'
			)
		).toMatch( /^Every day, until .*2027/ );
	} );
} );

describe( 'Hinweise zu den Termindaten', () => {
	it( 'meldet fehlende und widersprüchliche Angaben', () => {
		expect( problems( {} ) ).toHaveLength( 1 );
		expect(
			problems( {
				wm_start: '2026-05-01T18:00',
				wm_end: '2026-05-01T17:00',
			} )
		).toHaveLength( 1 );
		expect(
			problems( {
				wm_start: '2026-05-02',
				wm_end: '2026-05-01',
				wm_all_day: true,
			} )
		).toHaveLength( 1 );
		expect(
			problems( {
				wm_start: '2026-05-01T18:00',
				wm_recurrence: {
					freq: 'weekly',
					end: 'until',
					until: '2026-04-01',
				},
			} )
		).toHaveLength( 1 );
		expect(
			problems( {
				wm_start: '2026-05-01T18:00',
				wm_recurrence: { freq: 'weekly', end: 'count', count: 0 },
			} )
		).toHaveLength( 1 );
		expect(
			problems( {
				wm_start: '2026-05-01T18:00',
				wm_registration_url: 'www.example.org',
			} )
		).toHaveLength( 1 );
		expect(
			problems( {
				wm_start: '2026-05-01T18:00',
				wm_end: '2026-05-01T20:00',
				wm_registration_url: 'https://example.org',
			} )
		).toEqual( [] );
	} );
} );
