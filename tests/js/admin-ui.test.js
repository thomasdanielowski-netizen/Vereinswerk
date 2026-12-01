/**
 * Logik der Bedienbausteine (packages/admin-ui): Kontrastampel, Suche, Entwurfsband.
 */
import { describe, expect, it } from 'vitest';
import {
	contrastRating,
	draftLabel,
	searchSettings,
} from '../../packages/admin-ui/src/logic.js';

describe( 'contrastRating', () => {
	it( 'rates in plain language, not only by colour', () => {
		expect( contrastRating( '#1E2A35', '#F7F3ED' ).level ).toBe( 'good' );
		expect( contrastRating( '#FFFFFF', '#EA670C' ) ).toMatchObject( {
			level: 'large',
			label: 'Only suitable for large text',
			ratio: '3,25 : 1',
		} );
		expect( contrastRating( '#FFFFFF', '#EA670C', true ).level ).toBe(
			'good'
		);
		expect( contrastRating( '#E99438', '#FFFFFF' ).level ).toBe( 'poor' );
		expect( contrastRating( 'unbekannt', '#FFFFFF' ).level ).toBe(
			'unknown'
		);
	} );
} );

describe( 'searchSettings', () => {
	const index = [
		{
			id: 'logo',
			label: 'Logo und Logo-Größe',
			area: 'Kopfbereich',
			keywords: [ 'logo größer' ],
		},
		{
			id: 'colors',
			label: 'Farben',
			area: 'Farben und Schriften',
			keywords: [ 'hauptfarbe', 'blau' ],
		},
	];
	it( 'finds by synonym, ignores umlauts and case', () => {
		expect(
			searchSettings( index, 'Logo grosser' ).map( ( h ) => h.id )
		).toEqual( [] );
		expect( searchSettings( index, 'LOGO größer' )[ 0 ].id ).toBe( 'logo' );
		expect( searchSettings( index, 'blau' )[ 0 ].id ).toBe( 'colors' );
		expect( searchSettings( index, '' ) ).toEqual( [] );
	} );
	it( 'finds help texts too, label matches first (T-UNIT-SEARCH-SETTINGS)', () => {
		const hits = searchSettings(
			[
				{
					id: 'help',
					label: 'Schriftgröße',
					area: 'x',
					help: 'Gilt auch für Überschriften im Fußbereich.',
				},
				{ id: 'label', label: 'Fußbereich', area: 'y' },
			],
			'fußbereich'
		);
		expect( hits.map( ( h ) => h.id ) ).toEqual( [ 'label', 'help' ] );
	} );
	it( 'ranks label matches first', () => {
		const hits = searchSettings(
			[
				{
					id: 'a',
					label: 'Kopfbereich',
					area: 'x',
					keywords: [ 'farbe' ],
				},
				{ id: 'b', label: 'Farbe', area: 'y' },
			],
			'farbe'
		);
		expect( hits.map( ( h ) => h.id ) ).toEqual( [ 'b', 'a' ] );
	} );
} );

describe( 'draftLabel', () => {
	it( 'uses singular and plural', () => {
		expect( draftLabel( 0 ) ).toMatch( /published/ );
		expect( draftLabel( 1 ) ).toMatch( /\(1 change\)/ );
		expect( draftLabel( 3 ) ).toMatch( /\(3 changes\)/ );
	} );
} );
