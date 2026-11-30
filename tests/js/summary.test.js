/**
 * T-UNIT-PAGE-STRUCTURE: Zusammenfassung und Ausblende-Status von Abschnitten (ADR-016).
 */
import { describe, expect, it } from 'vitest';
import {
	isHidden,
	summarizeBlock,
	withHidden,
} from '../../themes/wir-mittendrin/src/editor/summary';

const section = {
	name: 'core/group',
	attributes: { metadata: { name: 'Kopfbereich mit Bild' } },
	innerBlocks: [
		{
			name: 'core/heading',
			attributes: { content: 'Gemeinsam <strong>stark</strong>' },
			innerBlocks: [],
		},
		{
			name: 'core/paragraph',
			attributes: { content: 'Willkommen beim Verein.' },
			innerBlocks: [],
		},
		{ name: 'core/image', attributes: { id: 5 }, innerBlocks: [] },
		{
			name: 'core/buttons',
			attributes: {},
			innerBlocks: [
				{ name: 'core/button', attributes: {}, innerBlocks: [] },
				{ name: 'core/button', attributes: {}, innerBlocks: [] },
			],
		},
	],
};

describe( 'summarizeBlock', () => {
	it( 'fasst Überschrift, Text, Bilder und Buttons zusammen', () => {
		expect( summarizeBlock( section ) ).toEqual( {
			heading: 'Gemeinsam stark',
			text: 'Willkommen beim Verein.',
			images: 1,
			buttons: 2,
		} );
	} );

	it( 'kürzt lange Texte an einer Wortgrenze', () => {
		const long = 'Wort '.repeat( 40 );
		const { text } = summarizeBlock( {
			name: 'core/paragraph',
			attributes: { content: long },
			innerBlocks: [],
		} );
		expect( text.length ).toBeLessThanOrEqual( 90 );
		expect( text.endsWith( ' …' ) ).toBe( true );
	} );

	it( 'zählt Bildblöcke ohne Bild nicht', () => {
		expect(
			summarizeBlock( {
				name: 'core/image',
				attributes: {},
				innerBlocks: [],
			} ).images
		).toBe( 0 );
	} );
} );

describe( 'Ausblenden', () => {
	it( 'speichert den Status in metadata.wir-mittendrin.hidden', () => {
		const metadata = withHidden( { name: 'Abschnitt' }, true );
		expect( metadata ).toEqual( {
			name: 'Abschnitt',
			'wir-mittendrin': { hidden: true },
		} );
		expect( isHidden( { attributes: { metadata } } ) ).toBe( true );
	} );

	it( 'entfernt den Schlüssel beim Einblenden wieder vollständig', () => {
		const metadata = withHidden(
			{ name: 'Abschnitt', 'wir-mittendrin': { hidden: true } },
			false
		);
		expect( metadata ).toEqual( { name: 'Abschnitt' } );
		expect( isHidden( { attributes: { metadata } } ) ).toBe( false );
	} );
} );
