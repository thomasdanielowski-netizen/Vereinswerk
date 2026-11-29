/**
 * T-UNIT-TOOLBAR-SPEECH und Zustand der Werkzeugleiste (themes/wir-mittendrin/assets/js/toolbar/):
 * Auswahl der Stimmen, Teilen langer Absätze, Speichern nur nach Wahl, gesperrter Speicher.
 */
import { describe, expect, it } from 'vitest';
import {
	format,
	forget,
	fresh,
	load,
	save,
} from '../../themes/wir-mittendrin/assets/js/toolbar/state';
import {
	chunks,
	pickVoices,
} from '../../themes/wir-mittendrin/assets/js/toolbar/speech';

const KEY = 'wir-mittendrin-bedienungshilfen';

function memory() {
	const data = new Map();
	return {
		data,
		getItem: ( k ) => ( data.has( k ) ? data.get( k ) : null ),
		setItem: ( k, v ) => data.set( k, String( v ) ),
		removeItem: ( k ) => data.delete( k ),
	};
}

const blocked = {
	getItem: () => {
		throw new Error( 'SecurityError' );
	},
	setItem: () => {
		throw new Error( 'SecurityError' );
	},
	removeItem: () => {
		throw new Error( 'SecurityError' );
	},
};

describe( 'Zustand und Speicher (W08)', () => {
	it( 'ohne Häkchen nur für die Sitzung', () => {
		const storage = { local: memory(), session: memory() };
		const state = { ...fresh(), text: 150 };
		expect( save( KEY, state, true, storage ) ).toBe( true );
		expect( storage.session.data.has( KEY ) ).toBe( true );
		expect( storage.local.data.has( KEY ) ).toBe( false );
		expect( load( KEY, storage ).text ).toBe( 150 );
	} );

	it( 'mit Häkchen dauerhaft, Sitzung wird geleert', () => {
		const storage = { local: memory(), session: memory() };
		storage.session.setItem( KEY, '{}' );
		save(
			KEY,
			{ ...fresh(), remember: true, contrast: 'dunkel' },
			true,
			storage
		);
		expect( storage.local.data.has( KEY ) ).toBe( true );
		expect( storage.session.data.has( KEY ) ).toBe( false );
		expect( load( KEY, storage ).contrast ).toBe( 'dunkel' );
	} );

	it( 'dauerhaft nur, wenn der Administrator es anbietet', () => {
		const storage = { local: memory(), session: memory() };
		save( KEY, { ...fresh(), remember: true }, false, storage );
		expect( storage.local.data.has( KEY ) ).toBe( false );
		expect( storage.session.data.has( KEY ) ).toBe( true );
	} );

	it( 'gesperrter Speicher: Grundzustand, keine Ausnahme', () => {
		const storage = { local: blocked, session: blocked };
		expect( load( KEY, storage ) ).toEqual( fresh() );
		expect( save( KEY, fresh(), true, storage ) ).toBe( false );
		expect( () => forget( KEY, storage ) ).not.toThrow();
	} );

	it( 'fremde oder alte Daten werden nicht übernommen', () => {
		const storage = { local: memory(), session: memory() };
		storage.local.setItem( KEY, '{"v":0,"text":200}' );
		expect( load( KEY, storage ).text ).toBe( 100 );
		storage.local.setItem( KEY, 'kein JSON' );
		expect( load( KEY, storage ) ).toEqual( fresh() );
	} );

	it( 'Zurücksetzen löscht beide Speicher', () => {
		const storage = { local: memory(), session: memory() };
		storage.local.setItem( KEY, '{}' );
		storage.session.setItem( KEY, '{}' );
		forget( KEY, storage );
		expect( storage.local.data.size + storage.session.data.size ).toBe( 0 );
	} );

	it( 'Texte mit Platzhaltern', () => {
		expect( format( 'Schrift %s %%', '150' ) ).toBe( 'Schrift 150 %' );
		expect( format( '%1$s: %2$s', 'Leselinie', 'an' ) ).toBe(
			'Leselinie: an'
		);
	} );
} );

describe( 'Vorlesen (T-UNIT-TOOLBAR-SPEECH, W03)', () => {
	const voices = [
		{ name: 'Anna', lang: 'de-DE', localService: true },
		{ name: 'Google Deutsch', lang: 'de-DE', localService: false },
		{ name: 'Samantha', lang: 'en-US', localService: true },
	];

	it( 'nur lokale Stimmen in der Seitensprache (Teil-Freigabe 15)', () => {
		const result = pickVoices( voices, 'de-DE', false );
		expect( result.local.map( ( v ) => v.name ) ).toEqual( [ 'Anna' ] );
		expect( result.online ).toEqual( [] );
	} );

	it( 'Online-Stimmen nur, wenn erlaubt', () => {
		expect(
			pickVoices( voices, 'de', true ).online.map( ( v ) => v.name )
		).toEqual( [ 'Google Deutsch' ] );
	} );

	it( 'keine passende Stimme', () => {
		const result = pickVoices( voices, 'fr-FR', true );
		expect( result.local ).toEqual( [] );
		expect( result.online ).toEqual( [] );
	} );

	it( 'lange Absätze an Satzgrenzen teilen', () => {
		const sentence = 'Das ist ein Satz mit einigen Wörtern darin. ';
		const parts = chunks( sentence.repeat( 12 ).trim() );
		expect( parts.length ).toBeGreaterThan( 1 );
		parts.forEach( ( p ) => {
			expect( p.length ).toBeLessThanOrEqual( 230 );
			expect( p.endsWith( '.' ) ).toBe( true );
		} );
		expect( chunks( 'Kurz.' ) ).toEqual( [ 'Kurz.' ] );
	} );
} );
