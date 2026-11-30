/**
 * Kennzahl: Zielwert erkennen und im Stil der Eingabe formatieren (A27.06, ADR-031).
 */
import { describe, expect, it } from 'vitest';
import {
	formatLike,
	parseTarget,
	valueAt,
} from '../../plugins/wir-mittendrin-core/src-js/blocks/counter/format';

describe( 'parseTarget', () => {
	it( 'erkennt ganze Zahlen ohne und mit Tausendertrennzeichen', () => {
		expect( parseTarget( '250' ) ).toEqual( {
			target: 250,
			separator: '',
		} );
		expect( parseTarget( '1.250' ) ).toEqual( {
			target: 1250,
			separator: '.',
		} );
		expect( parseTarget( '12 500' ) ).toEqual( {
			target: 12500,
			separator: ' ',
		} );
		expect( parseTarget( '1 000 000' ) ).toEqual( {
			target: 1000000,
			separator: ' ',
		} );
		expect( parseTarget( '3 400' ) ).toEqual( {
			target: 3400,
			separator: ' ',
		} );
	} );

	it( 'zählt nichts, was keine ganze Zahl ist', () => {
		for ( const value of [
			'3,5',
			'24/7',
			'ca. 40',
			'',
			'1.25',
			'12.50.0',
			null,
		] ) {
			expect( parseTarget( value ) ).toBeNull();
		}
	} );
} );

describe( 'formatLike und valueAt', () => {
	it( 'formatiert wie die Eingabe', () => {
		expect( formatLike( 1250, '.' ) ).toBe( '1.250' );
		expect( formatLike( 999, '.' ) ).toBe( '999' );
		expect( formatLike( 1234567, ' ' ) ).toBe( '1 234 567' );
		expect( formatLike( 42, '' ) ).toBe( '42' );
	} );

	it( 'steigt an und endet genau beim Zielwert', () => {
		expect( valueAt( 1000, 0 ) ).toBe( 0 );
		expect( valueAt( 1000, 0.5 ) ).toBeGreaterThan( 500 );
		expect( valueAt( 1000, 0.99 ) ).toBeLessThanOrEqual( 1000 );
		expect( valueAt( 1000, 1 ) ).toBe( 1000 );
		expect( valueAt( 1000, 2 ) ).toBe( 1000 );
	} );
} );
