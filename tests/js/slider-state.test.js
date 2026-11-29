/**
 * Slider: Vererbung der Einstellungen, Positionen, Endlosschleife, automatische Wiedergabe
 * (A12.22–42, E06.08; plugins/wir-mittendrin-core/src-js/blocks/slider/state.js).
 */
import { describe, expect, it } from 'vitest';
import {
	FALLBACK,
	cssVars,
	effectiveSettings,
	individualKeys,
	nearestIndex,
	positions,
	shouldAutoplay,
	stepIndex,
} from '../../plugins/wir-mittendrin-core/src-js/blocks/slider/state';

describe( 'Einstellungen mit Vererbung (E06.08)', () => {
	it( 'Block vor global vor Rückfall', () => {
		const s = effectiveSettings(
			{ perView: 3 },
			{ perView: 2, dots: false }
		);
		expect( s.perView ).toBe( 3 );
		expect( s.dots ).toBe( false );
		expect( s.arrows ).toBe( FALLBACK.arrows );
	} );

	it( 'Autoplay ist ohne ausdrückliche Wahl aus (A12.37)', () => {
		expect( effectiveSettings( {}, {} ).autoplay ).toBe( false );
	} );

	it( 'markiert nur gesetzte Werte als individuell', () => {
		expect(
			individualKeys( { perView: 2, autoplay: false, label: 'x' } )
		).toEqual( [ 'perView', 'autoplay' ] );
		expect( individualKeys( { perView: undefined } ) ).toEqual( [] );
	} );
} );

describe( 'Positionen und Schritte', () => {
	it( 'zählt Positionen bei mehreren sichtbaren Slides', () => {
		expect( positions( 5, 1 ) ).toBe( 5 );
		expect( positions( 5, 3 ) ).toBe( 3 );
		expect( positions( 2, 3 ) ).toBe( 1 );
	} );

	it( 'springt mit Endlosschleife an den Anfang bzw. das Ende', () => {
		expect( stepIndex( 4, 1, 5, 1, true ) ).toBe( 0 );
		expect( stepIndex( 0, -1, 5, 1, true ) ).toBe( 4 );
		expect( stepIndex( 2, 1, 5, 3, true ) ).toBe( 0 );
	} );

	it( 'bleibt ohne Endlosschleife am Rand stehen', () => {
		expect( stepIndex( 4, 1, 5, 1, false ) ).toBe( 4 );
		expect( stepIndex( 0, -1, 5, 1, false ) ).toBe( 0 );
	} );

	it( 'findet die nächste Slide zur Scroll-Position', () => {
		expect( nearestIndex( 0, [ 0, 300, 600 ] ) ).toBe( 0 );
		expect( nearestIndex( 420, [ 0, 300, 600 ] ) ).toBe( 1 );
		expect( nearestIndex( 590, [ 0, 300, 600 ] ) ).toBe( 2 );
	} );
} );

describe( 'Automatische Wiedergabe (WCAG 2.2.2)', () => {
	const base = {
		autoplay: true,
		paused: false,
		reducedMotion: false,
		hover: false,
		focus: false,
		hidden: false,
	};

	it( 'läuft nur, wenn nichts dagegen spricht', () => {
		expect( shouldAutoplay( base ) ).toBe( true );
		for ( const key of [
			'paused',
			'reducedMotion',
			'hover',
			'focus',
			'hidden',
		] ) {
			expect( shouldAutoplay( { ...base, [ key ]: true } ) ).toBe(
				false
			);
		}
		expect( shouldAutoplay( { ...base, autoplay: false } ) ).toBe( false );
	} );
} );

describe( 'CSS-Variablen', () => {
	it( 'setzt Verhältnis und Höhe nur, wenn gewählt', () => {
		const vars = cssVars( effectiveSettings( {}, {} ) );
		expect( vars[ '--wm-per-view' ] ).toBe( '1' );
		expect( vars[ '--wm-ratio' ] ).toBeUndefined();
		const with43 = cssVars(
			effectiveSettings( { aspectRatio: '4/3', height: '60vh' }, {} )
		);
		expect( with43[ '--wm-ratio' ] ).toBe( '4/3' );
		expect( with43[ '--wm-height' ] ).toBe( '60vh' );
	} );
} );

describe( 'Bewegung aus über die Werkzeugleiste (W06.07)', () => {
	it( 'hält die automatische Wiedergabe an', () => {
		const base = { autoplay: true };
		expect( shouldAutoplay( base ) ).toBe( true );
		expect( shouldAutoplay( { ...base, userMotionOff: true } ) ).toBe(
			false
		);
	} );
} );
