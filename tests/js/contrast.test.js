/**
 * Kontrastmodul (packages/contrast): Rechenregeln nach WCAG 2.2 und Token-Auflösung.
 *
 * Test-IDs (Testkatalog): T-UNIT-CONTRAST.
 */
import { describe, expect, it } from 'vitest';
import {
	contrast,
	formatRatio,
	isLargeText,
	parseColor,
} from '../../packages/contrast/index.js';
import {
	createResolver,
	effectiveData,
	mergeDesignData,
	minPx,
	toKebab,
} from '../../packages/contrast/tokens.js';

describe( 'contrast', () => {
	it( 'computes the reference values of WCAG', () => {
		expect( contrast( '#000000', '#ffffff' ) ).toBeCloseTo( 21, 5 );
		expect( contrast( '#ffffff', '#ffffff' ) ).toBeCloseTo( 1, 5 );
		// Messwerte aus der Analyse der Referenzseite (docs/designs/tradition.md).
		expect( formatRatio( contrast( '#ffffff', '#EA670C' ) ) ).toBe(
			'3.25'
		);
		expect( formatRatio( contrast( '#ffffff', '#B9520A' ) ) ).toBe(
			'4.91'
		);
		expect( contrast( '#254B6D', '#F7F3ED' ) ).toBeGreaterThan( 8 );
	} );

	it( 'parses hex, short hex and rgb() with alpha', () => {
		expect( parseColor( '#abc' ) ).toEqual( {
			r: 170,
			g: 187,
			b: 204,
			a: 1,
		} );
		expect( parseColor( 'rgb(20 22 24 / 0.6)' ) ).toEqual( {
			r: 20,
			g: 22,
			b: 24,
			a: 0.6,
		} );
		expect( parseColor( 'rgba(255, 0, 0, 50%)' ).a ).toBe( 0.5 );
		expect( parseColor( 'var(--x)' ) ).toBeNull();
	} );

	it( 'composites translucent backgrounds over the given base', () => {
		const overWhite = contrast( '#ffffff', 'rgb(0 0 0 / 0.5)', '#ffffff' );
		const overBlack = contrast( '#ffffff', 'rgb(0 0 0 / 0.5)', '#000000' );
		expect( overBlack ).toBeGreaterThan( overWhite );
		expect( contrast( '#fff', 'nonsense' ) ).toBeNull();
	} );

	it( 'classifies large text like WCAG', () => {
		expect( isLargeText( 24, 400 ) ).toBe( true );
		expect( isLargeText( 20, 700 ) ).toBe( true );
		expect( isLargeText( 18, 700 ) ).toBe( false );
		expect( isLargeText( 20, 400 ) ).toBe( false );
	} );

	it( 'never rounds a failing ratio up', () => {
		expect( formatRatio( 4.499 ) ).toBe( '4.49' );
	} );
} );

describe( 'tokens', () => {
	const base = {
		settings: {
			color: {
				palette: [
					{ slug: 'text', color: '#111111' },
					{ slug: 'base', color: '#ffffff' },
				],
			},
			typography: {
				fontSizes: [
					{
						slug: 'medium',
						size: '1.125rem',
						fluid: { min: '1rem', max: '1.125rem' },
					},
					{ slug: 'small', size: '1rem', fluid: false },
				],
			},
			custom: {
				heading: { level2: 'var(--wp--preset--font-size--medium)' },
				scheme: {
					dark: { buttonBg: 'var(--wp--preset--color--text)' },
				},
			},
		},
	};

	it( 'converts keys like WordPress', () => {
		expect( toKebab( 'h2' ) ).toBe( 'h-2' );
		expect( toKebab( 'buttonBg' ) ).toBe( 'button-bg' );
		expect( toKebab( 'level-2' ) ).toBe( 'level-2' );
	} );

	it( 'resolves nested preset and custom references with fallbacks', () => {
		const { resolve } = createResolver( base );
		expect( resolve( 'var(--wp--custom--scheme--dark--button-bg)' ) ).toBe(
			'#111111'
		);
		expect( resolve( 'var(--wp--custom--missing, #ff0000)' ) ).toBe(
			'#ff0000'
		);
	} );

	it( 'uses the minimum of fluid sizes', () => {
		expect( minPx( base, 'var(--wp--custom--heading--level-2)' ) ).toBe(
			16
		);
		expect( minPx( base, 'clamp(2rem, 1rem + 2vw, 3rem)' ) ).toBe( 32 );
		expect( minPx( base, 'var(--wp--preset--font-size--small)' ) ).toBe(
			16
		);
	} );

	it( 'replaces preset lists of a design but merges options by slug', () => {
		const design = {
			settings: {
				color: { palette: [ { slug: 'text', color: '#222222' } ] },
			},
		};
		expect(
			effectiveData( base, design ).settings.color.palette
		).toHaveLength( 1 );
		const merged = mergeDesignData( base, design );
		expect( merged.settings.color.palette ).toHaveLength( 2 );
		expect( merged.settings.color.palette[ 0 ].color ).toBe( '#222222' );
		expect( merged.settings.custom.scheme.dark.buttonBg ).toBe(
			'var(--wp--preset--color--text)'
		);
	} );
} );
