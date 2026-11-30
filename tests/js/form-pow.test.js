/**
 * T-UNIT-FORM-SPAM (Browser): Proof-of-Work im Formular (plugins/…/blocks/form/pow.js). Der Server
 * prüft dieselbe Regel (PHPUnit FormsTest::test_proof_of_work).
 */
import { createHash } from 'node:crypto';
import { describe, expect, it } from 'vitest';
import {
	leadingZeroBits,
	sha256,
	solve,
} from '../../plugins/wir-mittendrin-core/src-js/blocks/form/pow';
import {
	optionsFromText,
	slugify,
} from '../../plugins/wir-mittendrin-core/src-js/blocks/form-field/util';

describe( 'Proof-of-Work', () => {
	it( 'zählt führende Null-Bits', () => {
		expect( leadingZeroBits( new Uint8Array( [ 0, 0, 0x10 ] ) ) ).toBe(
			19
		);
		expect( leadingZeroBits( new Uint8Array( [ 0x80 ] ) ) ).toBe( 0 );
		expect( leadingZeroBits( new Uint8Array( [ 0, 1 ] ) ) ).toBe( 15 );
		expect( leadingZeroBits( new Uint8Array( [ 0, 0 ] ) ) ).toBe( 16 );
	} );

	it( 'findet eine Lösung, die der Server annimmt', async () => {
		const token = 'v1.12.1800000000.abcdef.0123';
		const solution = await solve( token, 10 );
		const hash = createHash( 'sha256' )
			.update( `${ token }:${ solution }` )
			.digest();
		expect(
			leadingZeroBits( new Uint8Array( hash ) )
		).toBeGreaterThanOrEqual( 10 );
		expect(
			Array.from( await sha256( 'abc' ) )
				.map( ( b ) => b.toString( 16 ).padStart( 2, '0' ) )
				.join( '' )
		).toBe( createHash( 'sha256' ).update( 'abc' ).digest( 'hex' ) );
	} );
} );

describe( 'Formularfelder im Editor', () => {
	it( 'leitet technische Namen aus Beschriftungen ab', () => {
		expect( slugify( 'Deine E-Mail-Adresse' ) ).toBe(
			'deine-e-mail-adresse'
		);
		expect( slugify( 'Größe & Gewicht' ) ).toBe( 'groesse-gewicht' );
		expect( slugify( '  ' ) ).toBe( '' );
		expect( slugify( 'x'.repeat( 60 ) ) ).toHaveLength( 40 );
	} );

	it( 'liest Auswahlmöglichkeiten zeilenweise', () => {
		expect( optionsFromText( 'Rot\n\nBlau\r\nRot\n  Grün ' ) ).toEqual( [
			'Rot',
			'Blau',
			'Grün',
		] );
	} );
} );
