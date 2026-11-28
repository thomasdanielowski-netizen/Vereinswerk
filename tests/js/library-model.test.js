/**
 * T-UNIT-PATTERN-META (Bibliothekslogik), T-E2E-LIBRARY (Logik): Suche, Filter, Favoriten,
 * „Zuletzt verwendet“ und Einfügeposition (themes/vereinswerk/src/editor/library-model.js).
 */
import { describe, expect, it } from 'vitest';
import {
	ALL,
	FAVORITES,
	MINE,
	RECENT,
	filterItems,
	insertionIndex,
	matches,
	normalize,
	ownItems,
	pushRecent,
	toggleFavorite,
} from '../../themes/vereinswerk/src/editor/library-model';

const items = [
	{
		name: 'vereinswerk/banner-bild',
		title: 'Banner mit Bild',
		description: 'Großes Bild',
		use: 'Startseite',
		keywords: [ 'Kopfbild' ],
		categories: [ 'vereinswerk-banner' ],
	},
	{
		name: 'vereinswerk/karten-zwei',
		title: 'Zwei Karten mit Rahmen',
		description: 'Vergleich',
		use: 'Mitgliedschaft und Spende',
		keywords: [ 'Karten' ],
		categories: [ 'vereinswerk-karten' ],
	},
	{
		name: 'vereinswerk/zitat',
		title: 'Zitat',
		description: 'Stimme',
		use: 'Mitglieder zu Wort kommen lassen',
		keywords: [],
		categories: [ 'vereinswerk-hinweise' ],
	},
	{
		name: 'core/block/7',
		title: 'Unser Vorstand',
		mine: true,
		categories: [],
	},
];

describe( 'Suche', () => {
	it( 'vereinheitlicht Umlaute und Schreibweise', () => {
		expect( normalize( 'Größe – Über' ) ).toBe( 'groesse – ueber' );
	} );

	it( 'sucht in Titel, Beschreibung, Einsatz und Suchbegriffen; alle Wörter müssen passen', () => {
		expect( matches( items[ 0 ], 'kopfbild' ) ).toBe( true );
		expect( matches( items[ 1 ], 'spende karten' ) ).toBe( true );
		expect( matches( items[ 1 ], 'spende banner' ) ).toBe( false );
		expect( matches( items[ 2 ], '' ) ).toBe( true );
	} );
} );

describe( 'filterItems', () => {
	it( 'filtert nach Kategorie, Favoriten, Verlauf und eigenen Vorlagen', () => {
		const names = ( list ) => list.map( ( i ) => i.name );
		expect(
			names( filterItems( items, { category: 'vereinswerk-karten' } ) )
		).toEqual( [ 'vereinswerk/karten-zwei' ] );
		expect(
			names(
				filterItems( items, {
					category: FAVORITES,
					favorites: [ 'vereinswerk/zitat' ],
				} )
			)
		).toEqual( [ 'vereinswerk/zitat' ] );
		expect(
			names(
				filterItems( items, {
					category: RECENT,
					recent: [
						'vereinswerk/zitat',
						'vereinswerk/banner-bild',
						'gibt-es-nicht',
					],
				} )
			)
		).toEqual( [ 'vereinswerk/zitat', 'vereinswerk/banner-bild' ] );
		expect( names( filterItems( items, { category: MINE } ) ) ).toEqual( [
			'core/block/7',
		] );
		expect(
			filterItems( items, { category: ALL, query: 'vorstand' } )
		).toHaveLength( 1 );
	} );
} );

describe( 'Favoriten und Verlauf', () => {
	it( 'schaltet Favoriten um', () => {
		const on = toggleFavorite( { favorites: [], recent: [] }, 'a' );
		expect( on.favorites ).toEqual( [ 'a' ] );
		expect( toggleFavorite( on, 'a' ).favorites ).toEqual( [] );
	} );

	it( 'merkt zuletzt verwendete Vorlagen ohne Doppelte, neueste zuerst, begrenzt', () => {
		let meta = { favorites: [], recent: [] };
		[ 'a', 'b', 'a', 'c' ].forEach(
			( n ) => ( meta = pushRecent( meta, n, 2 ) )
		);
		expect( meta.recent ).toEqual( [ 'c', 'a' ] );
	} );
} );

describe( 'insertionIndex und ownItems', () => {
	it( 'fügt unter dem gewählten Abschnitt ein, sonst am Ende', () => {
		expect( insertionIndex( [ 'x', 'y', 'z' ], 'y' ) ).toBe( 2 );
		expect( insertionIndex( [ 'x', 'y', 'z' ], '' ) ).toBe( 3 );
		expect( insertionIndex( [ 'x' ], 'fremd' ) ).toBe( 1 );
	} );

	it( 'wandelt eigene Vorlagen (wp_block) in Bibliothekseinträge um', () => {
		const [ item ] = ownItems( [
			{
				id: 7,
				title: { raw: 'Vorstand' },
				content: { raw: '<!-- wp:paragraph /-->' },
				wp_pattern_sync_status: 'unsynced',
			},
		] );
		expect( item ).toMatchObject( {
			name: 'core/block/7',
			title: 'Vorstand',
			mine: true,
			synced: false,
			available: true,
		} );
	} );
} );
