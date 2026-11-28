/**
 * T-E2E-PRE-PUBLISH-CHECKS (Logik) und T-E2E-MEDIA-HINTS (Logik): Prüfungen vor dem Veröffentlichen
 * (themes/wir-mittendrin/src/editor/checks.js). Die Bedienung im Editor prüft die E2E-Spec.
 */
import { describe, expect, it } from 'vitest';
import {
	contrastIssues,
	headingIssues,
	imageHints,
	linkIssues,
	linksIn,
	longParagraphs,
	missingAlt,
	placeholderImages,
	runChecks,
} from '../../themes/wir-mittendrin/src/editor/checks';

const block = (
	name,
	attributes = {},
	innerBlocks = [],
	clientId = name
) => ( {
	name,
	attributes,
	innerBlocks,
	clientId,
} );
const h = ( level, content = 'Titel', id = `h${ level }` ) =>
	block( 'core/heading', { level, content }, [], id );

describe( 'missingAlt', () => {
	it( 'findet Bilder ohne Beschreibung, auch verschachtelt', () => {
		const blocks = [
			block( 'core/group', {}, [
				block( 'core/image', { url: '/a.jpg', alt: '' }, [], 'a' ),
				block(
					'core/image',
					{ url: '/b.jpg', alt: 'Garten' },
					[],
					'b'
				),
			] ),
			block(
				'core/media-text',
				{ mediaType: 'image', mediaUrl: '/c.jpg', mediaAlt: ' ' },
				[],
				'c'
			),
		];
		expect( missingAlt( blocks ).map( ( i ) => i.clientId ) ).toEqual( [
			'a',
			'c',
		] );
	} );

	it( 'ignoriert leere Bildblöcke ohne Datei', () => {
		expect( missingAlt( [ block( 'core/image', {} ) ] ) ).toEqual( [] );
	} );
} );

describe( 'placeholderImages', () => {
	it( 'erkennt Platzhalter aus Vorlagen in Bild und Cover', () => {
		const url =
			'http://x/wp-content/themes/wir-mittendrin/assets/images/vorlagen/banner.jpg';
		const blocks = [
			block( 'core/cover', { url }, [], 'cover' ),
			block( 'core/image', { url, alt: 'x' }, [], 'img' ),
			block(
				'core/image',
				{ url: '/uploads/eigen.jpg', alt: 'x' },
				[],
				'own'
			),
		];
		expect(
			placeholderImages( blocks ).map( ( i ) => i.clientId )
		).toEqual( [ 'cover', 'img' ] );
	} );
} );

describe( 'headingIssues', () => {
	it( 'meldet übersprungene Ebenen und eine zweite H1', () => {
		const issues = headingIssues( [
			h( 2 ),
			h( 4, 'X', 'skip' ),
			h( 1, 'Y', 'h1' ),
		] );
		expect( issues.map( ( i ) => i.type ) ).toEqual( [
			'heading-skip',
			'heading-h1',
		] );
		expect( issues[ 0 ] ).toMatchObject( { from: 2, to: 4 } );
	} );

	it( 'erlaubt eine H1 auf der Startseite (ohne Seitentitel)', () => {
		expect( headingIssues( [ h( 1 ), h( 2 ), h( 3 ) ], false ) ).toEqual(
			[]
		);
	} );

	it( 'meldet leere Überschriften', () => {
		expect(
			headingIssues( [ h( 2, '<strong> </strong>' ) ] )[ 0 ].type
		).toBe( 'heading-empty' );
	} );
} );

describe( 'linkIssues', () => {
	it( 'liest Link-Ziele aus Rich Text', () => {
		expect( linksIn( 'a <a href="/x">x</a> <a>y</a>' ) ).toEqual( [
			'/x',
			'',
		] );
	} );

	it( 'meldet Buttons ohne Ziel und Links auf PDF-Dateien', () => {
		const issues = linkIssues( [
			block( 'core/button', { url: '#', text: 'Mehr' }, [], 'btn' ),
			block(
				'core/button',
				{ url: '/spenden/', text: 'Spenden' },
				[],
				'ok'
			),
			block(
				'core/paragraph',
				{ content: 'Die <a href="/satzung.pdf">Satzung</a>' },
				[],
				'pdf'
			),
		] );
		expect( issues.map( ( i ) => `${ i.type }:${ i.clientId }` ) ).toEqual(
			[ 'link-empty:btn', 'pdf:pdf' ]
		);
	} );
} );

describe( 'contrastIssues', () => {
	it( 'meldet zu wenig Kontrast eigener Farben, nutzt die Palette', () => {
		const palette = { hell: '#ffffff', gelb: '#ffee00' };
		const issues = contrastIssues(
			[
				block(
					'core/group',
					{ textColor: 'gelb', backgroundColor: 'hell' },
					[],
					'bad'
				),
				block(
					'core/group',
					{
						style: {
							color: { text: '#111111', background: '#ffffff' },
						},
					},
					[],
					'good'
				),
				block( 'core/group', { textColor: 'gelb' }, [], 'only-text' ),
			],
			palette
		);
		expect( issues.map( ( i ) => i.clientId ) ).toEqual( [ 'bad' ] );
		expect( issues[ 0 ].ratio ).toBeLessThan( 4.5 );
	} );
} );

describe( 'longParagraphs und runChecks', () => {
	it( 'findet sehr lange Absätze', () => {
		const text = Array( 130 ).fill( 'Wort' ).join( ' ' );
		expect(
			longParagraphs( [ block( 'core/paragraph', { content: text } ) ] )
		).toHaveLength( 1 );
		expect(
			longParagraphs( [
				block( 'core/paragraph', { content: 'Kurz.' } ),
			] )
		).toHaveLength( 0 );
	} );

	it( 'liefert für eine saubere Seite keine Hinweise', () => {
		expect(
			runChecks( [
				h( 2 ),
				block( 'core/paragraph', {
					content: 'Text mit <a href="/kontakt/">Link</a>.',
				} ),
				block( 'core/image', {
					url: '/uploads/foto.jpg',
					alt: 'Sommerfest',
				} ),
			] )
		).toEqual( [] );
	} );
} );

describe( 'imageHints', () => {
	it( 'meldet große Dateien, zu kleine Bilder für volle Breite und PNG-Fotos', () => {
		expect(
			imageHints( {
				filesize: 3 * 1024 * 1024,
				width: 3000,
				mime: 'image/jpeg',
			} )
		).toEqual( [ 'large-file' ] );
		expect(
			imageHints(
				{ filesize: 200 * 1024, width: 800, mime: 'image/jpeg' },
				'full'
			)
		).toEqual( [ 'too-small' ] );
		expect(
			imageHints(
				{ filesize: 800 * 1024, width: 2000, mime: 'image/png' },
				'wide'
			)
		).toEqual( [ 'png-photo' ] );
		expect(
			imageHints( {
				filesize: 200 * 1024,
				width: 800,
				mime: 'image/jpeg',
			} )
		).toEqual( [] );
		expect( imageHints( null ) ).toEqual( [] );
	} );
} );
