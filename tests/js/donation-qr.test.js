/**
 * T-UNIT-DONATION (QR): Die vom Plugin erzeugten Überweisungs-QR-Codes (tests/js/fixtures,
 * erzeugt von Donations\Qr, geprüft in PHPUnit DonationsTest) lassen sich mit einem unabhängigen
 * Decoder (jsQR) lesen und ergeben genau den EPC-Inhalt – auch mit Umlauten (UTF-8).
 */
import { readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';
import jsQR from 'jsqr';

const cases = JSON.parse(
	readFileSync( new URL( './fixtures/epc-qr.json', import.meta.url ), 'utf8' )
);

function image( rows, scale = 4, quiet = 4 ) {
	const n = rows.length;
	const size = ( n + 2 * quiet ) * scale;
	const data = new Uint8ClampedArray( size * size * 4 ).fill( 255 );
	rows.forEach( ( row, y ) => {
		[ ...row ].forEach( ( bit, x ) => {
			if ( bit !== '1' ) {
				return;
			}
			for ( let dy = 0; dy < scale; dy++ ) {
				for ( let dx = 0; dx < scale; dx++ ) {
					const i =
						( ( ( y + quiet ) * scale + dy ) * size +
							( x + quiet ) * scale +
							dx ) *
						4;
					data[ i ] = 0;
					data[ i + 1 ] = 0;
					data[ i + 2 ] = 0;
				}
			}
		} );
	} );
	return { data, size };
}

describe( 'Überweisungs-QR-Code (GiroCode)', () => {
	it.each( cases.map( ( c ) => [ c.input[ 0 ], c ] ) )(
		'%s: lesbar und inhaltlich richtig',
		( _name, c ) => {
			const { data, size } = image( c.rows );
			const result = jsQR( data, size, size );
			expect( result?.data ).toBe( c.payload );
			const lines = c.payload.split( '\n' );
			expect( lines.slice( 0, 4 ) ).toEqual( [
				'BCD',
				'002',
				'1',
				'SCT',
			] );
			expect( lines[ 5 ] ).toBe( c.input[ 0 ] );
			expect( lines[ 6 ] ).toBe( c.input[ 1 ].replace( /\s/g, '' ) );
			expect( lines[ 7 ] ).toBe( '' );
			expect(
				new TextEncoder().encode( c.payload ).length
			).toBeLessThanOrEqual( 331 );
		}
	);
} );
