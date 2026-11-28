/**
 * Box-Darstellung: Varianten als Klassen, kombinierbar und ohne Nebenwirkungen (A13.20–33).
 */
import { describe, expect, it } from 'vitest';
import {
	isBox,
	isCardGrid,
	variantOf,
	withEqualHeight,
	withVariant,
} from '../../themes/wir-mittendrin/src/editor/box-variants';

describe( 'Box-Varianten', () => {
	it( 'setzt je Gruppe genau eine Klasse und lässt andere unberührt', () => {
		let c = 'is-style-karte-rahmen eigene-klasse';
		c = withVariant( c, 'corners', 'wm-box--square' );
		c = withVariant( c, 'media', 'wm-box--media-side' );
		expect( c ).toBe(
			'is-style-karte-rahmen eigene-klasse wm-box--square wm-box--media-side'
		);
		c = withVariant( c, 'corners', 'wm-box--round' );
		expect( variantOf( c, 'corners' ) ).toBe( 'wm-box--round' );
		expect( c ).not.toContain( 'wm-box--square' );
		expect( variantOf( c, 'media' ) ).toBe( 'wm-box--media-side' );
	} );

	it( 'Standard entfernt die Klasse; leere Klassenliste wird undefined', () => {
		expect(
			withVariant( 'wm-box--icon-side', 'icon', '' )
		).toBeUndefined();
		expect(
			withVariant( 'is-style-karte wm-box--avatar', 'media', '' )
		).toBe( 'is-style-karte' );
	} );

	it( 'ignoriert unbekannte Werte', () => {
		expect(
			withVariant( 'is-style-karte', 'corners', 'wm-box--media-side' )
		).toBe( 'is-style-karte' );
	} );

	it( 'erkennt Boxen und Kartenraster', () => {
		expect( isBox( 'core/group', 'is-style-karte-flaeche' ) ).toBe( true );
		expect( isBox( 'core/group', 'is-style-abschnitt-hell' ) ).toBe(
			false
		);
		expect( isBox( 'core/paragraph', 'is-style-karte' ) ).toBe( false );
		expect(
			isCardGrid( 'core/group', {
				className: 'wm-cards',
				layout: { type: 'grid' },
			} )
		).toBe( true );
		expect(
			isCardGrid( 'core/group', {
				className: 'wm-cards',
				layout: { type: 'constrained' },
			} )
		).toBe( false );
	} );

	it( 'schaltet gleich hohe Boxen um', () => {
		expect( withEqualHeight( 'wm-cards', false ) ).toBe(
			'wm-cards wm-cards--natural'
		);
		expect( withEqualHeight( 'wm-cards wm-cards--natural', true ) ).toBe(
			'wm-cards'
		);
	} );
} );
