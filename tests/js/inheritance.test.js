/**
 * T-UNIT-INHERITANCE: Erkennung und Zurücksetzen individueller Überschreibungen (ADR-019).
 */
import { describe, expect, it } from 'vitest';
import {
	detectOverrides,
	resetOverride,
} from '../../themes/wir-mittendrin/src/editor/inheritance';

describe( 'detectOverrides', () => {
	it( 'meldet keine Überschreibungen bei globalen Werten', () => {
		expect( detectOverrides( { content: 'Text' } ) ).toEqual( [] );
		expect( detectOverrides( { style: { spacing: {} } } ) ).toEqual( [] );
	} );

	it( 'erkennt Preset- und freie Werte', () => {
		expect(
			detectOverrides( {
				backgroundColor: 'accent',
				style: {
					spacing: { padding: { top: '2rem' } },
					border: { radius: '12px' },
				},
			} )
		).toEqual( [ 'background', 'padding', 'radius' ] );
	} );

	it( 'ignoriert leere Werte', () => {
		expect(
			detectOverrides( {
				style: { color: { background: '' }, spacing: { padding: {} } },
			} )
		).toEqual( [] );
	} );
} );

describe( 'resetOverride', () => {
	it( 'entfernt nur die gewählte Eigenschaft', () => {
		const attributes = {
			backgroundColor: 'accent',
			style: {
				color: { background: '#fff', text: '#000' },
				spacing: { padding: { top: '1rem' } },
			},
		};
		const changes = resetOverride( attributes, 'background' );
		expect( changes.backgroundColor ).toBeUndefined();
		expect( 'backgroundColor' in changes ).toBe( true );
		expect( changes.style ).toEqual( {
			color: { text: '#000' },
			spacing: { padding: { top: '1rem' } },
		} );
	} );

	it( 'entfernt leere Elternobjekte', () => {
		const changes = resetOverride(
			{ style: { border: { radius: '4px' } } },
			'radius'
		);
		expect( changes ).toEqual( { style: undefined } );
	} );

	it( 'ändert nichts bei unbekannter Eigenschaft', () => {
		expect( resetOverride( { fontSize: 'large' }, 'unknown' ) ).toEqual(
			{}
		);
	} );
} );

describe( 'Button-Stil und Slider (Phase 5b, E04.10/12)', () => {
	it( 'erkennt den Button-Stil nur am Button', () => {
		const attributes = { className: 'vw-cta is-style-outline' };
		expect( detectOverrides( attributes, 'core/button' ) ).toContain(
			'buttonStyle'
		);
		expect( detectOverrides( attributes, 'core/group' ) ).not.toContain(
			'buttonStyle'
		);
	} );

	it( 'setzt nur den Stil zurück und behält eigene Klassen', () => {
		expect(
			resetOverride(
				{ className: 'vw-cta is-style-outline' },
				'buttonStyle'
			)
		).toEqual( { className: 'vw-cta' } );
		expect(
			resetOverride( { className: 'is-style-outline' }, 'buttonStyle' )
		).toEqual( { className: undefined } );
	} );

	it( 'erkennt individuelle Slider-Einstellungen, auch „aus“', () => {
		expect(
			detectOverrides( { autoplay: false }, 'wir-mittendrin/slider' )
		).toEqual( [ 'slider' ] );
		expect( detectOverrides( {}, 'wir-mittendrin/slider' ) ).toEqual( [] );
		expect(
			resetOverride(
				{ perView: 3, dots: true, label: 'Projekte' },
				'slider'
			)
		).toEqual( { perView: undefined, dots: undefined } );
	} );
} );
