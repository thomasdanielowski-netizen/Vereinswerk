/**
 * Entwurf der Barrierefreiheits-Werkzeugleiste (Teilphase 7b-1, Konzept docs/konzepte/werkzeugleiste.md).
 * Prüft den statischen Entwurf in docs/ux/werkzeugleiste (gebaut mit `npm run build:ux`):
 * 4 Designs × 4 Varianten × 3 Breiten mit offenem Bedienfeld ohne schwere axe-Verstöße,
 * ohne Überlauf und ohne Skriptfehler; Tastaturablauf; Speichern und Zurücksetzen; Kontrast;
 * Vorlesen mit nachgebildeter Sprachausgabe; ohne JavaScript keine Leiste. Emuliert (Chromium).
 */
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const VARIANTS = [ 'leiste', 'navigation', 'seitlich', 'symbol' ];
const WIDTHS = [ 1440, 768, 390 ];
const KEY = 'wir-mittendrin-bedienungshilfen';
const page = ( design, file = 'index.html', query = '' ) =>
	`/werkzeugleiste/${ design }/${ file }${ query }`;

function watchErrors( p ) {
	const errors = [];
	p.on( 'pageerror', ( e ) => errors.push( e.message ) );
	p.on( 'console', ( m ) => m.type() === 'error' && errors.push( m.text() ) );
	return errors;
}

async function severe( p ) {
	const results = await new AxeBuilder( { page: p } )
		.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ] )
		.analyze();
	return results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact ) )
		.map(
			( v ) =>
				`${ v.id }: ${ v.nodes.map( ( n ) => n.target ).join( ' | ' ) }`
		);
}

for ( const width of WIDTHS ) {
	test.describe( `Leiste ${ width }px`, () => {
		test.use( { viewport: { width, height: width === 390 ? 844 : 900 } } );
		for ( const design of DESIGNS ) {
			for ( const variant of VARIANTS ) {
				test( `${ design } · ${ variant }`, async ( { page: p } ) => {
					const errors = watchErrors( p );
					await p.goto(
						page( design, 'index.html', `?variante=${ variant }` )
					);
					const opener = p.locator( '.vwt-opener' ).first();
					await expect( opener ).toBeVisible();
					await opener.click();
					await expect( p.locator( '#vwt-panel' ) ).toBeVisible();
					const overflow = await p.evaluate(
						() =>
							document.documentElement.scrollWidth -
							window.innerWidth
					);
					expect(
						overflow,
						'kein horizontaler Überlauf'
					).toBeLessThanOrEqual( 0 );
					expect(
						await severe( p ),
						'axe ohne schwere Verstöße'
					).toEqual( [] );
					expect( errors, 'keine Skriptfehler' ).toEqual( [] );
				} );
			}
		}
	} );
}

test.describe( 'Bedienung', () => {
	test.use( { viewport: { width: 1440, height: 900 } } );

	test( 'Tastatur: öffnen, 200 %, Kontrast dunkel, Escape, Zurücksetzen', async ( {
		page: p,
	} ) => {
		await p.goto( page( 'gemeinschaft' ) );
		const opener = p.getByRole( 'button', { name: 'Alle Hilfen' } );
		await opener.focus();
		await p.keyboard.press( 'Enter' );
		await expect( opener ).toHaveAttribute( 'aria-expanded', 'true' );
		const panel = p.locator( '#vwt-panel' );
		const bigger = panel.getByRole( 'button', { name: 'Schrift größer' } );
		for ( let i = 0; i < 4; i++ ) {
			await bigger.focus();
			await p.keyboard.press( 'Enter' );
		}
		await expect( p.locator( 'html' ) ).toHaveAttribute(
			'data-vw-text',
			'200'
		);
		await panel
			.getByRole( 'radio', { name: 'Hoher Kontrast dunkel' } )
			.focus();
		await p.keyboard.press( 'Space' );
		await expect( p.locator( 'html' ) ).toHaveAttribute(
			'data-vw-contrast',
			'dunkel'
		);
		await p.keyboard.press( 'Escape' );
		await expect( panel ).toBeHidden();
		await expect( opener ).toBeFocused();
		await opener.click();
		await panel
			.getByRole( 'button', { name: 'Alle Einstellungen zurücksetzen' } )
			.click();
		await expect( p.locator( 'html' ) ).not.toHaveAttribute(
			'data-vw-text',
			/./
		);
		await expect( p.locator( 'html' ) ).not.toHaveAttribute(
			'data-vw-contrast',
			/./
		);
		expect(
			await p.evaluate(
				( k ) => [
					localStorage.getItem( k ),
					sessionStorage.getItem( k ),
				],
				KEY
			)
		).toEqual( [ null, null ] );
	} );

	test( 'ohne „merken“ nur für die Sitzung, mit „merken“ dauerhaft', async ( {
		page: p,
	} ) => {
		await p.goto( page( 'klarheit' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await p.getByRole( 'button', { name: 'Mehr Zeilenabstand' } ).click();
		expect(
			await p.evaluate( ( k ) => localStorage.getItem( k ), KEY )
		).toBeNull();
		expect(
			await p.evaluate( ( k ) => sessionStorage.getItem( k ), KEY )
		).toContain( 'zeilen' );
		await p.getByLabel( 'Einstellungen auf diesem Gerät merken' ).check();
		expect(
			await p.evaluate( ( k ) => localStorage.getItem( k ), KEY )
		).toContain( 'zeilen' );
		await p.goto( page( 'klarheit', 'kontakt.html' ) );
		await expect( p.locator( 'html' ) ).toHaveAttribute(
			'data-vw-read',
			'zeilen'
		);
	} );

	test( 'gesperrter Speicher: Hilfen wirken trotzdem', async ( {
		page: p,
	} ) => {
		await p.addInitScript( () => {
			const deny = () => {
				throw new Error( 'gesperrt' );
			};
			Object.defineProperty( window, 'localStorage', { get: deny } );
			Object.defineProperty( window, 'sessionStorage', { get: deny } );
		} );
		await p.goto( page( 'tradition' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await p
			.locator( '#vwt-panel' )
			.getByRole( 'button', { name: 'Schrift größer' } )
			.click();
		await expect( p.locator( 'html' ) ).toHaveAttribute(
			'data-vw-text',
			'125'
		);
	} );

	test( 'Kontrast dunkel: Farben aus dem Modus, Bilder unverändert', async ( {
		page: p,
	} ) => {
		await p.goto( page( 'lebensfreude' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await p.getByRole( 'radio', { name: 'Hoher Kontrast dunkel' } ).check();
		await p.waitForFunction(
			() =>
				window.getComputedStyle( document.body ).backgroundColor ===
				'rgb(0, 0, 0)'
		);
		const filters = await p.evaluate( () =>
			[ ...document.querySelectorAll( 'img' ) ]
				.map( ( i ) => window.getComputedStyle( i ).filter )
				.filter( ( f ) => f !== 'none' )
		);
		expect( filters ).toEqual( [] );
		expect( await severe( p ) ).toEqual( [] );
	} );

	test( 'Sprachfassungen: nur vorhandene Fassung, Weg zurück', async ( {
		page: p,
	} ) => {
		await p.goto( page( 'gemeinschaft' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await expect(
			p.getByRole( 'link', { name: 'Diese Seite in Leichter Sprache' } )
		).toBeVisible();
		await p.goto( page( 'gemeinschaft', 'kontakt.html' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await expect(
			p.getByRole( 'link', { name: 'Diese Seite in Leichter Sprache' } )
		).toHaveCount( 0 );
		await expect(
			p.getByRole( 'link', { name: 'Informationen in Leichter Sprache' } )
		).toBeVisible();
		await p.goto( page( 'gemeinschaft', 'leichte-sprache.html' ) );
		await expect(
			p.getByRole( 'link', { name: 'Ausführliche Fassung' } )
		).toBeVisible();
	} );
} );

test.describe( 'Vorlesen (nachgebildete Sprachausgabe)', () => {
	test.use( { viewport: { width: 1440, height: 900 } } );

	const fakeSpeech = ( voices ) => {
		window.__spoken = [];
		class U {
			constructor( text ) {
				this.text = text;
			}
		}
		window.SpeechSynthesisUtterance = U;
		Object.defineProperty( window, 'speechSynthesis', {
			value: {
				paused: false,
				getVoices: () => voices,
				speak( u ) {
					window.__spoken.push( u.text );
					setTimeout( () => u.onend && u.onend(), 30 );
				},
				cancel() {},
				pause() {
					this.paused = true;
				},
				resume() {
					this.paused = false;
				},
				addEventListener() {},
			},
		} );
	};

	test( 'lokale Stimme: liest Absätze aus dem Hauptinhalt, Navigation nicht', async ( {
		page: p,
	} ) => {
		await p.addInitScript( fakeSpeech, [
			{ name: 'Anna', lang: 'de-DE', localService: true },
		] );
		await p.goto( page( 'gemeinschaft' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await p.getByRole( 'button', { name: 'Seite vorlesen' } ).click();
		await expect( p.getByText( 'Wird vorgelesen …' ) ).toBeVisible();
		await p.waitForFunction( () => window.__spoken.length > 2 );
		const spoken = await p.evaluate( () => window.__spoken.join( ' ' ) );
		expect( spoken ).toContain( 'Sommerfest' );
		expect( spoken ).not.toContain( 'Über uns Projekte' );
		await p.getByRole( 'button', { name: 'Stopp' } ).click();
	} );

	test( 'nur Online-Stimmen: Hinweis, keine Wiedergabe', async ( {
		page: p,
	} ) => {
		await p.addInitScript( fakeSpeech, [
			{ name: 'Google Deutsch', lang: 'de-DE', localService: false },
		] );
		await p.goto( page( 'klarheit' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await p.getByRole( 'button', { name: 'Seite vorlesen' } ).click();
		await expect(
			p.getByText( /keine Stimme an, die auf deinem Gerät liest/ )
		).toBeVisible();
		expect( await p.evaluate( () => window.__spoken.length ) ).toBe( 0 );
	} );

	test( 'Online-Stimmen erlaubt: erst nach Rückfrage', async ( {
		page: p,
	} ) => {
		await p.addInitScript( fakeSpeech, [
			{ name: 'Google Deutsch', lang: 'de-DE', localService: false },
		] );
		await p.goto( page( 'klarheit', 'index.html', '?online=1' ) );
		await p.getByRole( 'button', { name: 'Alle Hilfen' } ).click();
		await p.getByRole( 'button', { name: 'Seite vorlesen' } ).click();
		await expect(
			p.getByText( /sendet dein Browser den Text/ )
		).toBeVisible();
		expect( await p.evaluate( () => window.__spoken.length ) ).toBe( 0 );
		await p
			.getByRole( 'button', { name: 'Ja, Online-Stimme nutzen' } )
			.click();
		await p.waitForFunction( () => window.__spoken.length > 0 );
	} );
} );

test.describe( 'ohne JavaScript', () => {
	test.use( { javaScriptEnabled: false } );
	test( 'keine Leiste, Seite bleibt nutzbar', async ( { page: p } ) => {
		await p.goto( page( 'tradition' ) );
		await expect( p.locator( '.vwt' ) ).toHaveCount( 0 );
		await expect( p.locator( 'main' ) ).toBeVisible();
	} );
} );

test( 'Übersicht des Entwurfs: axe und Überlauf', async ( { page: p } ) => {
	await p.goto( '/werkzeugleiste/index.html' );
	await expect( p.locator( '#seite' ) ).toBeVisible();
	expect( await severe( p ) ).toEqual( [] );
	const overflow = await p.evaluate(
		() => document.documentElement.scrollWidth - window.innerWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
} );
