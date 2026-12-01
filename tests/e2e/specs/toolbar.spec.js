/**
 * Barrierefreiheits-Werkzeugleiste für Besucher (Ergänzung W, ADR-035, Konzept
 * docs/konzepte/werkzeugleiste.md): T-E2E-TOOLBAR-VARIANTS, -KEYBOARD, -FONTSIZE, -CONTRAST,
 * -READING, -SPEECH (nachgebildete Sprachausgabe), -PERSIST, -NOJS, -LANGUAGE, T-A11Y-TOOLBAR,
 * T-SEC-TOOLBAR-PRIVACY, T-PERF-TOOLBAR (Laden bei Bedarf) und OE-11 (Menü-Button bei Umbruch).
 *
 * Alle Prüfungen laufen emuliert im Browser; echte Stimmen, Screenreader und Zoom 400 % sind
 * manuelle Prüfungen in Phase 8.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { createPage } = require( './helpers' );
const { resetDesign, resetSection } = require( './admin-helpers' );

const BASE = process.env.WP_BASE_URL || 'http://localhost:8889';
const KEY = 'wir-mittendrin-bedienungshilfen';
const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];
const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const VARIANTS = [ 'leiste', 'navigation', 'seitlich', 'symbol' ];

const CONTENT = [
	'<!-- wp:heading --><h2 class="wp-block-heading">Unser Verein</h2><!-- /wp:heading -->',
	'<!-- wp:paragraph --><p>Wir sind ein Verein im Viertel. Wir treffen uns jede Woche und feiern zusammen Feste. Alle sind willkommen. <a href="/kontakt/">Schreib uns</a>.</p><!-- /wp:paragraph -->',
	'<!-- wp:paragraph --><p>Zweiter Absatz mit weiteren Informationen über unsere Arbeit und die nächsten Termine im Sommer.</p><!-- /wp:paragraph -->',
	'<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Treffen am Montag</li><!-- /wp:list-item --><!-- wp:list-item --><li>Fest im August</li><!-- /wp:list-item --></ul><!-- /wp:list -->',
].join( '' );

async function publish( requestUtils, values, section = 'toolbar' ) {
	const state = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }`,
	} );
	const draft = await requestUtils.rest( {
		method: 'PATCH',
		path: `/wir-mittendrin/v1/settings/${ section }`,
		headers: { 'If-Match': `"${ state.etag }"` },
		data: { values },
	} );
	await requestUtils.rest( {
		method: 'POST',
		path: `/wir-mittendrin/v1/settings/${ section }/publish`,
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

/**
 * Besucher ohne Anmeldung (eigener Kontext, eigener Speicher).
 *
 * @param {Object} browser Browser.
 * @param {Object} options Kontext-Optionen.
 */
async function visitor( browser, options = {} ) {
	const context = await browser.newContext( {
		storageState: { cookies: [], origins: [] },
		locale: 'de-DE',
		viewport: { width: 1440, height: 900 },
		...options,
	} );
	const page = await context.newPage();
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( String( e ) ) );
	page.on( 'console', ( m ) => {
		if ( m.type() === 'error' ) {
			errors.push( m.text() );
		}
	} );
	return { context, page, errors };
}

/**
 * Nachgebildete Sprachausgabe (emuliert, keine echte Stimme). Ohne `manual` endet jede
 * Äußerung nach 30 ms; mit `manual` erst auf `window.__finish()` (`window.__fail()` meldet
 * einen Fehler). `cancel()` meldet wie
 * Browser ein „interrupted“. `window.__spoken` hält Text, Stimme und Tempo.
 *
 * @param {Object}  context        Browser-Kontext.
 * @param {Array}   voices         Stimmen.
 * @param {Object}  options        Optionen.
 * @param {boolean} options.manual Äußerungen enden nur auf Kommando.
 * @param {boolean} options.noApi  Keine Sprachausgabe im Browser.
 */
function speechMock( context, voices, { manual = false, noApi = false } = {} ) {
	return context.addInitScript(
		( [ list, byHand, none ] ) => {
			if ( none ) {
				Object.defineProperty( window, 'speechSynthesis', {
					value: undefined,
					configurable: true,
				} );
				return;
			}
			window.__spoken = [];
			window.__cancelled = 0;
			let current = null;
			window.SpeechSynthesisUtterance = class {
				constructor( text ) {
					this.text = text;
				}
			};
			const synth = {
				paused: false,
				getVoices: () => list,
				speak( u ) {
					window.__spoken.push( {
						text: u.text,
						voice: u.voice?.name,
						rate: u.rate,
					} );
					current = u;
					if ( ! byHand ) {
						setTimeout( () => u.onend?.(), 30 );
					}
				},
				cancel() {
					window.__cancelled++;
					const u = current;
					current = null;
					u?.onerror?.( { error: 'interrupted' } );
				},
				pause() {
					this.paused = true;
				},
				resume() {
					this.paused = false;
				},
				addEventListener() {},
			};
			window.__finish = () => {
				const u = current;
				current = null;
				u?.onend?.();
			};
			window.__fail = () => {
				const u = current;
				current = null;
				u?.onerror?.( { error: 'synthesis-failed' } );
			};
			Object.defineProperty( window, 'speechSynthesis', {
				value: synth,
				configurable: true,
			} );
		},
		[ voices, manual, noApi ]
	);
}

async function openPanel( page ) {
	const opener = page.locator( '[data-vwt-open]:visible' ).first();
	await opener.click();
	await expect( page.locator( '#vwt-panel' ) ).toBeVisible();
}

const noOverflow = ( page ) =>
	page.evaluate(
		() =>
			document.documentElement.scrollWidth <=
			document.documentElement.clientWidth + 1
	);

async function axe( page ) {
	const result = await new AxeBuilder( { page } ).withTags( TAGS ).analyze();
	return result.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact ) )
		.map(
			( v ) =>
				`${ v.id }: ${ v.nodes
					.slice( 0, 3 )
					.map( ( n ) => n.target.join( ' ' ) )
					.join( ', ' ) }`
		);
}

test.describe( 'Barrierefreiheits-Werkzeugleiste', () => {
	let content;
	let pages;

	test.beforeAll( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'toolbar' );
		await requestUtils.deleteAllPages();
		content = await createPage(
			requestUtils,
			'Über uns',
			CONTENT,
			'publish'
		);
		pages = [ content ];
		for ( const title of [ 'Kontakt', 'Termine' ] ) {
			pages.push(
				await createPage( requestUtils, title, '', 'publish' )
			);
		}
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'toolbar' );
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await resetDesign( requestUtils, 'gemeinschaft' );
		await requestUtils.deleteAllPages();
	} );

	test( 'aus: keine Ausgabe, nichts geladen (T-PERF-TOOLBAR, W01.15)', async ( {
		browser,
	} ) => {
		const { context, page } = await visitor( browser );
		const loaded = [];
		page.on( 'request', ( r ) => loaded.push( r.url() ) );
		await page.goto( content.link );
		await expect( page.locator( '#vwt' ) ).toHaveCount( 0 );
		expect( loaded.filter( ( u ) => /toolbar/.test( u ) ) ).toEqual( [] );
		expect(
			await page.evaluate( () => document.documentElement.className )
		).not.toContain( 'vwt-js' );
		await context.close();
	} );

	test( 'Varianten in allen Designs: sichtbar, bedienbar, ohne schwere axe-Verstöße und Überlauf (T-E2E-TOOLBAR-VARIANTS, T-A11Y-TOOLBAR)', async ( {
		browser,
		browserName,
		requestUtils,
	} ) => {
		test.setTimeout( 240000 );
		// Volle Matrix in Chromium, Stichprobe in Firefox und WebKit (Laufzeit).
		const designs =
			browserName === 'chromium' ? DESIGNS : [ 'gemeinschaft' ];
		const { context, page, errors } = await visitor( browser );
		for ( const design of designs ) {
			await resetDesign( requestUtils, design );
			for ( const variant of VARIANTS ) {
				await publish( requestUtils, { enabled: true, variant } );
				for ( const width of [ 1440, 390 ] ) {
					const label = `${ design } · ${ variant } · ${ width }px`;
					await page.setViewportSize( { width, height: 900 } );
					await page.goto( content.link );
					// Auf Smartphones kann die Wurzel leer sein (Eintrag im Menü): nur nicht verborgen.
					await expect(
						page.locator( '#vwt' ),
						label
					).not.toHaveAttribute( 'hidden', '' );
					if ( width === 390 ) {
						// Smartphone-Standard: Eintrag im Menü (Freigabe 16).
						await page
							.locator(
								'.vw-site-header .wp-block-navigation__responsive-container-open'
							)
							.click();
						await expect(
							page.locator( '.vwt-opener--menu' ),
							label
						).toBeVisible();
						await page.locator( '.vwt-opener--menu' ).click();
					} else {
						await openPanel( page );
					}
					await expect(
						page.locator( '#vwt-panel' ),
						label
					).toBeVisible();
					expect( await noOverflow( page ), label ).toBe( true );
					if ( browserName === 'chromium' ) {
						expect( await axe( page ), label ).toEqual( [] );
					}
				}
			}
		}
		expect( errors ).toEqual( [] );
		await context.close();
	} );

	test( 'Smartphone: Schaltfläche am Rand verdeckt das Seitenende nicht (W02.06)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, {
			enabled: true,
			mobile_variant: 'symbol',
			mobile_position: 'unten-links',
		} );
		const { context, page } = await visitor( browser, {
			viewport: { width: 390, height: 800 },
		} );
		await page.goto( content.link );
		const button = page.locator( '.vwt-opener--mobile' );
		await expect( button ).toBeVisible();
		const box = await button.boundingBox();
		expect( box.x ).toBeLessThan( 100 );
		const padding = await page.evaluate(
			() => window.getComputedStyle( document.body ).paddingBottom
		);
		expect( parseFloat( padding ) ).toBeGreaterThanOrEqual( 60 );
		await button.click();
		await expect( page.locator( '#vwt-panel' ) ).toBeVisible();
		await context.close();
	} );

	test( 'Tastatur: öffnen, durch das Bedienfeld, Escape schließt, Fokus zurück (T-E2E-TOOLBAR-KEYBOARD)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, { enabled: true } );
		const { context, page } = await visitor( browser );
		await page.goto( content.link );
		const opener = page.locator( '.vwt-opener--more' );
		await opener.focus();
		await page.keyboard.press( 'Enter' );
		await expect( opener ).toHaveAttribute( 'aria-expanded', 'true' );
		await expect( page.locator( '#vwt-panel' ) ).toBeVisible();
		const inside = await page.evaluate( () => {
			const panel = document.getElementById( 'vwt-panel' );
			return panel.contains( panel.ownerDocument.activeElement );
		} );
		expect( inside ).toBe( true );
		await page.keyboard.press( 'Tab' );
		await page.keyboard.press( 'Escape' );
		await expect( page.locator( '#vwt-panel' ) ).toBeHidden();
		await expect( opener ).toHaveAttribute( 'aria-expanded', 'false' );
		await expect( opener ).toBeFocused();
		// Schalter per Leertaste, Zustand als aria-pressed.
		await page.keyboard.press( 'Enter' );
		const toggle = page.locator( '[data-vwt-toggle="read:zeilen"]' );
		await toggle.focus();
		await page.keyboard.press( 'Space' );
		await expect( toggle ).toHaveAttribute( 'aria-pressed', 'true' );
		await expect( page.locator( 'html' ) ).toHaveAttribute(
			'data-vw-read',
			'zeilen'
		);
		await expect( page.locator( '[data-vwt-live]' ) ).not.toBeEmpty();
		await context.close();
	} );

	test( 'Schrift 100–200 %: gemessen, ohne Überlauf, Menü-Button ab 150 % (T-E2E-TOOLBAR-FONTSIZE)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, { enabled: true } );
		const { context, page } = await visitor( browser );
		await page.goto( content.link );
		const root = () =>
			page.evaluate( () =>
				parseFloat(
					window.getComputedStyle( document.documentElement ).fontSize
				)
			);
		const base = await root();
		const larger = page.locator( '.vwt-bar [data-vwt-text="1"]' );
		for ( const step of [ 125, 150, 175, 200 ] ) {
			await larger.click();
			await expect( page.locator( 'html' ) ).toHaveAttribute(
				'data-vw-text',
				String( step )
			);
			expect( await root() ).toBeCloseTo( ( base * step ) / 100, 0 );
			expect( await noOverflow( page ), `${ step } %` ).toBe( true );
			if ( step >= 150 ) {
				await expect(
					page.locator(
						'.vw-site-header .wp-block-navigation__responsive-container-open'
					)
				).toBeVisible();
			}
		}
		await expect( larger ).toHaveAttribute( 'aria-disabled', 'true' );
		const paragraph = await page.evaluate( () =>
			parseFloat(
				window.getComputedStyle( document.querySelector( 'main p' ) )
					.fontSize
			)
		);
		expect( paragraph ).toBeGreaterThan( base * 1.5 );
		await page.setViewportSize( { width: 390, height: 900 } );
		expect( await noOverflow( page ), '200 % bei 390 px' ).toBe( true );
		await context.close();
	} );

	test( 'Kontrastmodi: Kontraste gemessen, Bilder unverändert, Systemeinstellungen (T-E2E-TOOLBAR-CONTRAST)', async ( {
		browser,
		browserName,
		requestUtils,
	} ) => {
		const { contrast } =
			await import( '../../../packages/contrast/index.js' );
		await publish( requestUtils, { enabled: true } );
		// Infoleiste mit Links: auch sie muss in den Modi lesbar sein.
		await publish(
			requestUtils,
			{ phone: '01234 567890', email: 'info@example.org' },
			'organization'
		);
		await publish(
			requestUtils,
			{ topbar: true, topbar_phone: true, topbar_email: true },
			'layout'
		);
		const { context, page } = await visitor( browser );
		await page.goto( content.link );
		await expect( page.locator( '.vw-topbar a' ).first() ).toBeVisible();
		await openPanel( page );
		for ( const mode of [ 'hell', 'dunkel', 'gelb' ] ) {
			await page
				.locator( `input[name="vwt-contrast"][value="${ mode }"]` )
				.check( { force: true } );
			await expect( page.locator( 'html' ) ).toHaveAttribute(
				'data-vw-contrast',
				mode
			);
			await page.waitForFunction(
				() => document.getElementById( 'vwt-contrast' )?.sheet
			);
			const colors = await page.evaluate( () => {
				const bg = ( el ) => {
					for ( let n = el; n; n = n.parentElement ) {
						const c = window.getComputedStyle( n ).backgroundColor;
						if ( c && ! /rgba\(.*,\s*0\)|transparent/.test( c ) ) {
							return c;
						}
					}
					return 'rgb(255, 255, 255)';
				};
				const p = document.querySelector( 'main p' );
				const a = document.querySelector( 'main p a' );
				const top = document.querySelector( '.vw-topbar a' );
				return {
					top: [ window.getComputedStyle( top ).color, bg( top ) ],
					text: [ window.getComputedStyle( p ).color, bg( p ) ],
					link: [ window.getComputedStyle( a ).color, bg( a ) ],
					decoration: window.getComputedStyle( a ).textDecorationLine,
				};
			} );
			expect(
				contrast( colors.text[ 0 ], colors.text[ 1 ] ),
				`${ mode }: Text`
			).toBeGreaterThanOrEqual( 7 );
			expect(
				contrast( colors.link[ 0 ], colors.link[ 1 ] ),
				`${ mode }: Link`
			).toBeGreaterThanOrEqual( 7 );
			expect(
				contrast( colors.top[ 0 ], colors.top[ 1 ] ),
				`${ mode }: Infoleiste`
			).toBeGreaterThanOrEqual( 7 );
			expect( colors.decoration ).toContain( 'underline' );
			if ( browserName === 'chromium' ) {
				expect( await axe( page ), `${ mode }: axe` ).toEqual( [] );
			}
		}
		const filter = await page.evaluate( () =>
			[ ...document.querySelectorAll( 'img' ) ].map(
				( i ) => window.getComputedStyle( i ).filter
			)
		);
		expect( filter.filter( ( f ) => f !== 'none' ) ).toEqual( [] );
		await context.close();
		await resetSection( requestUtils, 'layout' );
		await resetSection( requestUtils, 'organization' );

		// Kontrastdesign des Systems: Modi der Leiste ausgeblendet, Hinweis sichtbar.
		const forced = await visitor( browser, { forcedColors: 'active' } );
		await forced.page.goto( content.link );
		await openPanel( forced.page );
		await expect(
			forced.page.locator( '[data-vwt-forced]' )
		).toBeVisible();
		await expect(
			forced.page.locator( '[data-vwt-contrast]' )
		).toBeHidden();
		await forced.context.close();
	} );

	test( 'Lesehilfen und Bewegung, auch kombiniert (T-E2E-TOOLBAR-READING)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, { enabled: true } );
		const slider = await createPage(
			requestUtils,
			'Galerie',
			CONTENT +
				'<!-- wp:wir-mittendrin/slider {"label":"Fotos","autoplay":true,"interval":2000} --><div class="wp-block-wir-mittendrin-slider is-type-images"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:wir-mittendrin/slide --><div class="wp-block-wir-mittendrin-slide"><!-- wp:paragraph --><p>Folie 1</p><!-- /wp:paragraph --></div><!-- /wp:wir-mittendrin/slide --><!-- wp:wir-mittendrin/slide --><div class="wp-block-wir-mittendrin-slide"><!-- wp:paragraph --><p>Folie 2</p><!-- /wp:paragraph --></div><!-- /wp:wir-mittendrin/slide --></div></div><!-- /wp:wir-mittendrin/slider -->',
			'publish'
		);
		const { context, page, errors } = await visitor( browser );
		await page.goto( slider.link );
		await openPanel( page );
		const pause = page.locator( '.wp-block-wir-mittendrin-slider__pause' );
		const playLabel = await pause.getAttribute( 'data-label-play' );
		await expect( pause ).not.toHaveText( playLabel );
		for ( const toggle of [
			'read:zeilen',
			'read:buchstaben',
			'read:woerter',
			'links:hervorheben',
			'guide',
			'motion',
		] ) {
			await page.locator( `[data-vwt-toggle="${ toggle }"]` ).click();
		}
		await page.locator( '.vwt-panel [data-vwt-text="1"]' ).click();
		await page.locator( '.vwt-panel [data-vwt-text="1"]' ).click();
		const html = page.locator( 'html' );
		await expect( html ).toHaveAttribute(
			'data-vw-read',
			'zeilen buchstaben woerter'
		);
		await expect( html ).toHaveAttribute( 'data-vw-links', 'hervorheben' );
		await expect( html ).toHaveAttribute( 'data-vw-motion', 'aus' );
		await expect( html ).toHaveAttribute( 'data-vw-guide', 'linie' );
		await expect( page.locator( '.vwt-guide' ) ).toHaveCount( 1 );
		const style = await page.evaluate( () => {
			const p = window.getComputedStyle(
				document.querySelector( 'main p' )
			);
			return {
				size: parseFloat( p.fontSize ),
				line: parseFloat( p.lineHeight ),
				letter: parseFloat( p.letterSpacing ),
				word: parseFloat( p.wordSpacing ),
			};
		} );
		expect( style.line / style.size ).toBeGreaterThanOrEqual( 1.79 );
		expect( style.letter / style.size ).toBeGreaterThanOrEqual( 0.119 );
		expect( style.word / style.size ).toBeGreaterThanOrEqual( 0.159 );
		// Slider hält an (W06.07): Schaltfläche zeigt „Abspielen“.
		await expect( pause ).toHaveText( playLabel );
		await page.keyboard.press( 'Escape' );
		expect( await noOverflow( page ) ).toBe( true );
		await page.setViewportSize( { width: 390, height: 900 } );
		expect( await noOverflow( page ), 'Kombination bei 390 px' ).toBe(
			true
		);
		expect( errors ).toEqual( [] );
		await context.close();
	} );

	test( 'Vorlesen mit nachgebildeter Sprachausgabe: nur lokale Stimmen, Hinweis ohne Stimme, Online nur nach Rückfrage (T-E2E-TOOLBAR-SPEECH)', async ( {
		browser,
		requestUtils,
	} ) => {
		const mock = ( context, voices ) => speechMock( context, voices );
		await publish( requestUtils, { enabled: true } );

		// Lokale deutsche Stimme: liest den Hauptinhalt, nicht die Navigation.
		let v = await visitor( browser );
		await mock( v.context, [
			{ name: 'Anna', lang: 'de-DE', localService: true },
			{ name: 'Google Deutsch', lang: 'de-DE', localService: false },
		] );
		await v.page.goto( content.link );
		await openPanel( v.page );
		await v.page.locator( '[data-vwt-speech-start]' ).click();
		await expect
			.poll( () => v.page.evaluate( () => window.__spoken.length ) )
			.toBeGreaterThan( 3 );
		const spoken = await v.page.evaluate( () => window.__spoken );
		expect( spoken.map( ( s ) => s.text ).join( ' ' ) ).toContain(
			'Wir sind ein Verein im Viertel'
		);
		expect( spoken.map( ( s ) => s.text ).join( ' ' ) ).not.toContain(
			'Bedienungshilfen'
		);
		expect( new Set( spoken.map( ( s ) => s.voice ) ) ).toEqual(
			new Set( [ 'Anna' ] )
		);
		await expect(
			v.page.locator( '.vwt-speech__controls button' ).first()
		).toBeVisible();
		await v.page.evaluate( () =>
			window.dispatchEvent( new Event( 'pagehide' ) )
		);
		expect(
			await v.page.evaluate( () => window.__cancelled )
		).toBeGreaterThan( 0 );
		await v.context.close();

		// Nur Online-Stimme, Online nicht erlaubt: Hinweis, nichts gesendet.
		v = await visitor( browser );
		await mock( v.context, [
			{ name: 'Google Deutsch', lang: 'de-DE', localService: false },
		] );
		await v.page.goto( content.link );
		await openPanel( v.page );
		await v.page.locator( '[data-vwt-speech-start]' ).click();
		await expect(
			v.page.locator( '[data-vwt-speech-status]' )
		).not.toBeEmpty();
		expect( await v.page.evaluate( () => window.__spoken.length ) ).toBe(
			0
		);
		await expect( v.page.locator( '.vwt-ask' ) ).toHaveCount( 0 );
		await v.context.close();

		// Online erlaubt: erst nach ausdrücklicher Rückfrage.
		await publish( requestUtils, { enabled: true, speech_online: true } );
		v = await visitor( browser );
		await mock( v.context, [
			{ name: 'Google Deutsch', lang: 'de-DE', localService: false },
		] );
		await v.page.goto( content.link );
		await openPanel( v.page );
		await v.page.locator( '[data-vwt-speech-start]' ).click();
		await expect( v.page.locator( '.vwt-ask' ) ).toBeVisible();
		expect( await v.page.evaluate( () => window.__spoken.length ) ).toBe(
			0
		);
		await v.page.locator( '.vwt-ask .vwt-button--primary' ).click();
		await expect
			.poll( () => v.page.evaluate( () => window.__spoken.length ) )
			.toBeGreaterThan( 0 );
		await v.context.close();
	} );

	test( 'Vorlesen in der Leiste: Start, Pause, Fortsetzen ohne Bedienfeld, synchron mit „Alle Hilfen“ (Änderung W-1, T-E2E-TOOLBAR-SPEECH)', async ( {
		browser,
		browserName,
		requestUtils,
	} ) => {
		test.setTimeout( 180000 );
		const LOCAL = [ { name: 'Anna', lang: 'de-DE', localService: true } ];
		await publish( requestUtils, { enabled: true, variant: 'leiste' } );
		let v = await visitor( browser );
		await speechMock( v.context, LOCAL, { manual: true } );
		const { page } = v;
		await page.goto( content.link );
		const quick = page.locator( '[data-vwt-speech-quick]' );
		const panel = page.locator( '#vwt-panel' );
		const spoken = () => page.evaluate( () => window.__spoken.length );
		await expect( quick ).toHaveAccessibleName( 'Vorlesen' );
		await expect( quick ).toHaveAttribute( 'data-state', 'idle' );

		// Tastatur: Fokus auf die Schaltfläche, Enter startet. Bedienfeld bleibt zu, Fokus bleibt.
		await quick.focus();
		await page.keyboard.press( 'Enter' );
		await expect( quick ).toHaveAttribute( 'data-state', 'playing' );
		await expect( quick ).toHaveAccessibleName( 'Pause' );
		await expect( panel ).toBeHidden();
		await expect( quick ).toBeFocused();
		await expect.poll( spoken ).toBe( 1 );
		await expect( page.locator( '[data-vwt-live]' ) ).toHaveText(
			'Wird vorgelesen …'
		);
		if ( browserName === 'chromium' ) {
			expect( await axe( page ) ).toEqual( [] );
		}

		// Pause: Stelle bleibt, nichts Neues wird gesprochen.
		await quick.click();
		await expect( quick ).toHaveAttribute( 'data-state', 'paused' );
		await expect( quick ).toHaveAccessibleName( 'Fortsetzen' );
		expect(
			await page.evaluate( () => window.speechSynthesis.paused )
		).toBe( true );
		await expect( page.locator( '[data-vwt-live]' ) ).toHaveText(
			'Angehalten.'
		);

		// Fortsetzen an derselben Stelle (kein neuer Start).
		await page.keyboard.press( 'Space' );
		await expect( quick ).toHaveAttribute( 'data-state', 'playing' );
		expect(
			await page.evaluate( () => window.speechSynthesis.paused )
		).toBe( false );
		expect( await spoken() ).toBe( 1 );
		await page.evaluate( () => window.__finish() );
		await expect.poll( spoken ).toBe( 2 );

		// „Alle Hilfen“ öffnen und schließen unterbricht nicht; das Bedienfeld zeigt denselben Status.
		await page.locator( '.vwt-opener--more' ).click();
		await expect( panel ).toBeVisible();
		const play = page.locator( '.vwt-speech__controls button' ).first();
		await expect( play ).toHaveText( 'Pause' );
		await page.keyboard.press( 'Escape' );
		await expect( panel ).toBeHidden();
		await expect( quick ).toHaveAttribute( 'data-state', 'playing' );
		await page.locator( '.vwt-opener--more' ).click();

		// Im Bedienfeld anhalten → Leiste zeigt „Fortsetzen“; dort fortsetzen → Bedienfeld „Pause“.
		await play.click();
		await expect( quick ).toHaveAttribute( 'data-state', 'paused' );
		await expect( play ).toHaveText( 'Fortsetzen' );
		await quick.click();
		await expect( play ).toHaveText( 'Pause' );

		// Tempo im Bedienfeld gilt auch für die Wiedergabe aus der Leiste.
		await page.locator( '#vwt-rate' ).selectOption( '1.5' );
		await page.evaluate( () => window.__finish() );
		await expect.poll( spoken ).toBe( 3 );
		expect(
			await page.evaluate( () => window.__spoken.at( -1 ).rate )
		).toBe( 1.5 );

		// Absatz springen während der Pause: bleibt angehalten; Fortsetzen liest den neuen Absatz.
		await play.click();
		await expect( quick ).toHaveAttribute( 'data-state', 'paused' );
		const before = await spoken();
		await page.locator( '.vwt-speech__controls button' ).nth( 3 ).click();
		await expect( quick ).toHaveAttribute( 'data-state', 'paused' );
		expect( await spoken() ).toBe( before );
		await quick.click();
		await expect( quick ).toHaveAttribute( 'data-state', 'playing' );
		await expect.poll( spoken ).toBe( before + 1 );

		// Stopp im Bedienfeld → Leiste zeigt wieder „Vorlesen“.
		await page.locator( '.vwt-speech__controls button' ).nth( 1 ).click();
		await expect( quick ).toHaveAttribute( 'data-state', 'idle' );
		await expect( quick ).toHaveAccessibleName( 'Vorlesen' );
		await expect( play ).toHaveText( 'Start' );

		// Ende des Textes → „Vorlesen“.
		await page.keyboard.press( 'Escape' );
		await quick.click();
		await expect( quick ).toHaveAttribute( 'data-state', 'playing' );
		for ( let i = 0; i < 40; i++ ) {
			if ( ( await quick.getAttribute( 'data-state' ) ) !== 'playing' ) {
				break;
			}
			await page.evaluate( () => window.__finish() );
		}
		await expect( quick ).toHaveAttribute( 'data-state', 'idle' );
		await expect( panel ).toBeHidden();

		// Fehler des Browsers: zurück zu „Vorlesen“, Hinweis in der Leiste.
		await quick.click();
		await expect( quick ).toHaveAttribute( 'data-state', 'playing' );
		await page.evaluate( () => window.__fail() );
		await expect( quick ).toHaveAttribute( 'data-state', 'idle' );
		await expect( page.locator( '[data-vwt-speech-hint]' ) ).toBeVisible();
		await expect( panel ).toBeHidden();
		expect( v.errors ).toEqual( [] );
		await v.context.close();

		// Ohne Sprachausgabe und ohne passende Stimme: Hinweis in der Leiste, Bedienfeld bleibt zu.
		for ( const [ voices, options ] of [
			[ [], { noApi: true } ],
			[
				[
					{
						name: 'Google Deutsch',
						lang: 'de-DE',
						localService: false,
					},
				],
				{},
			],
		] ) {
			v = await visitor( browser );
			await speechMock( v.context, voices, options );
			await v.page.goto( content.link );
			const button = v.page.locator( '[data-vwt-speech-quick]' );
			await button.click();
			await expect(
				v.page.locator( '[data-vwt-speech-hint]' )
			).toBeVisible();
			await expect(
				v.page.locator( '[data-vwt-speech-hint]' )
			).not.toBeEmpty();
			await expect( v.page.locator( '#vwt-panel' ) ).toBeHidden();
			await expect( button ).toHaveAttribute( 'data-state', 'idle' );
			await expect( button ).toBeFocused();
			await v.context.close();
		}

		// Online-Stimmen erlaubt: Hinweis in der Leiste, die Rückfrage wartet im Bedienfeld.
		await publish( requestUtils, {
			enabled: true,
			variant: 'leiste',
			speech_online: true,
		} );
		v = await visitor( browser );
		await speechMock( v.context, [
			{ name: 'Google Deutsch', lang: 'de-DE', localService: false },
		] );
		await v.page.goto( content.link );
		await v.page.locator( '[data-vwt-speech-quick]' ).click();
		await expect(
			v.page.locator( '[data-vwt-speech-hint]' )
		).toContainText( 'Alle Hilfen' );
		await expect( v.page.locator( '#vwt-panel' ) ).toBeHidden();
		expect( await v.page.evaluate( () => window.__spoken.length ) ).toBe(
			0
		);
		await v.page.locator( '.vwt-opener--more' ).click();
		await expect( v.page.locator( '.vwt-ask' ) ).toBeVisible();
		await v.page.locator( '.vwt-ask .vwt-button--primary' ).click();
		await expect(
			v.page.locator( '[data-vwt-speech-quick]' )
		).toHaveAttribute( 'data-state', 'playing' );
		await v.context.close();
	} );

	test( 'Vorlesen in der Leiste: konstante Breite in allen Designs (Änderung W-1)', async ( {
		browser,
		requestUtils,
	} ) => {
		test.setTimeout( 120000 );
		await publish( requestUtils, { enabled: true, variant: 'leiste' } );
		const v = await visitor( browser );
		await speechMock(
			v.context,
			[ { name: 'Anna', lang: 'de-DE', localService: true } ],
			{ manual: true }
		);
		for ( const design of DESIGNS ) {
			await resetDesign( requestUtils, design );
			await v.page.goto( content.link );
			const quick = v.page.locator( '[data-vwt-speech-quick]' );
			const widths = [];
			for ( const state of [ 'idle', 'playing', 'paused' ] ) {
				if ( state !== 'idle' ) {
					await quick.click();
				}
				await expect( quick ).toHaveAttribute( 'data-state', state );
				widths.push( ( await quick.boundingBox() ).width );
			}
			expect(
				Math.max( ...widths ) - Math.min( ...widths ),
				`${ design }: ${ widths.join( ' / ' ) }`
			).toBeLessThanOrEqual( 1 );
			expect( await noOverflow( v.page ), design ).toBe( true );
		}
		await v.context.close();
	} );

	test( 'Speichern: Sitzung, merken, gesperrter Speicher, zurücksetzen (T-E2E-TOOLBAR-PERSIST)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, { enabled: true } );
		const { context, page } = await visitor( browser );
		await page.goto( content.link );
		await page.locator( '.vwt-bar [data-vwt-text="1"]' ).click();
		await page.goto( pages[ 1 ].link );
		await expect( page.locator( 'html' ) ).toHaveAttribute(
			'data-vw-text',
			'125'
		);
		expect(
			await page.evaluate( ( k ) => localStorage.getItem( k ), KEY )
		).toBeNull();
		// Neuer Tab: Sitzung gilt nicht, nichts gemerkt.
		const second = await context.newPage();
		await second.goto( content.link );
		await expect( second.locator( 'html' ) ).not.toHaveAttribute(
			'data-vw-text',
			/.+/
		);
		// Merken: dauerhaft, auch im neuen Tab.
		await openPanel( page );
		await page.locator( '[data-vwt-remember]' ).check();
		const third = await context.newPage();
		await third.goto( content.link );
		await expect( third.locator( 'html' ) ).toHaveAttribute(
			'data-vw-text',
			'125'
		);
		// Zurücksetzen löscht beides.
		await page.locator( '[data-vwt-reset]' ).click();
		await expect( page.locator( 'html' ) ).not.toHaveAttribute(
			'data-vw-text',
			/.+/
		);
		const stored = await page.evaluate(
			( k ) => [ localStorage.getItem( k ), sessionStorage.getItem( k ) ],
			KEY
		);
		expect( stored ).toEqual( [ null, null ] );
		await context.close();

		// Gesperrter Speicher: alle Hilfen nutzbar, keine Fehler.
		const blocked = await visitor( browser );
		await blocked.context.addInitScript( () => {
			for ( const name of [ 'localStorage', 'sessionStorage' ] ) {
				Object.defineProperty( window, name, {
					get() {
						throw new DOMException( 'blocked', 'SecurityError' );
					},
				} );
			}
		} );
		await blocked.page.goto( content.link );
		await blocked.page.locator( '.vwt-bar [data-vwt-text="1"]' ).click();
		await expect( blocked.page.locator( 'html' ) ).toHaveAttribute(
			'data-vw-text',
			'125'
		);
		expect( blocked.errors ).toEqual( [] );
		await blocked.context.close();
	} );

	test( 'Ohne JavaScript keine Leiste, Links zu Fassungen bleiben (T-E2E-TOOLBAR-NOJS)', async ( {
		browser,
		requestUtils,
	} ) => {
		const easy = await createPage(
			requestUtils,
			'Leichte Sprache',
			'',
			'publish'
		);
		await publish( requestUtils, { enabled: true, easy_page: easy.id } );
		const { context, page } = await visitor( browser, {
			javaScriptEnabled: false,
		} );
		await page.goto( content.link );
		await expect( page.locator( '#vwt' ) ).toBeHidden();
		await expect( page.locator( '[data-vwt-open]:visible' ) ).toHaveCount(
			0
		);
		await expect(
			page.locator( '.vwt-noscript a', { hasText: 'Leichter Sprache' } )
		).toHaveAttribute( 'href', easy.link );
		await context.close();
	} );

	test( 'Sprachfassungen: Zuordnung, Anzeige, Rückverweis (T-E2E-TOOLBAR-LANGUAGE)', async ( {
		browser,
		page: admin,
		requestUtils,
	} ) => {
		await publish( requestUtils, { enabled: true } );
		const original = await createPage(
			requestUtils,
			'Mitmachen',
			CONTENT,
			'publish'
		);
		const easy = await createPage(
			requestUtils,
			'Mitmachen in Leichter Sprache',
			'<!-- wp:paragraph --><p>Du kannst mitmachen.</p><!-- /wp:paragraph -->',
			'publish'
		);
		// Feld im Editor (Seitenleiste „Fassungen in anderer Sprachform“).
		await admin.goto(
			`/wp-admin/post.php?post=${ original.id }&action=edit`
		);
		const settings = admin.getByRole( 'button', {
			name: 'Settings',
			exact: true,
		} );
		await expect( settings ).toBeVisible( { timeout: 30000 } );
		if ( ( await settings.getAttribute( 'aria-pressed' ) ) !== 'true' ) {
			await settings.click();
		}
		await admin.getByRole( 'tab', { name: 'Page' } ).click();
		await expect(
			admin.getByRole( 'button', {
				name: 'Versions in other language forms',
			} )
		).toBeVisible();
		await requestUtils.rest( {
			method: 'POST',
			path: `/wp/v2/pages/${ original.id }`,
			data: { meta: { wm_easy_language_page: easy.id } },
		} );
		const { context, page } = await visitor( browser );
		await page.goto( original.link );
		await expect( page.locator( '.vwt-link--quick' ) ).toHaveAttribute(
			'href',
			easy.link
		);
		await openPanel( page );
		await expect(
			page.locator( '.vwt-links a', {
				hasText: 'Diese Seite in Leichter Sprache',
			} )
		).toBeVisible();
		await page.goto( easy.link );
		await expect(
			page.locator( 'main .wm-original-version a' )
		).toHaveAttribute( 'href', original.link );
		await expect( page.locator( '.vwt-link--quick' ) ).toHaveAttribute(
			'href',
			original.link
		);
		await context.close();
	} );

	test( 'Sprachfassungen als Schnelllinks: beide auf dem Original, nur der Rückweg auf der Fassung, nichts Unveröffentlichtes (T-E2E-TOOLBAR-LANGUAGE)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, { enabled: true } );
		const make = ( title, status = 'publish' ) =>
			requestUtils.rest( {
				method: 'POST',
				path: '/wp/v2/pages',
				data: { title, status, content: CONTENT },
			} );
		const link = async ( original, meta ) =>
			requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/pages/${ original.id }`,
				data: { meta },
			} );
		const simpleOnly = await make( 'Nur Einfach' );
		const simpleA = await make( 'Nur Einfach – Einfache Sprache' );
		await link( simpleOnly, { wm_simple_language_page: simpleA.id } );
		const easyOnly = await make( 'Nur Leicht' );
		const easyA = await make( 'Nur Leicht – Leichte Sprache' );
		await link( easyOnly, { wm_easy_language_page: easyA.id } );
		const both = await make( 'Beide' );
		const bothSimple = await make( 'Beide – Einfache Sprache' );
		const bothEasy = await make( 'Beide – Leichte Sprache' );
		await link( both, {
			wm_simple_language_page: bothSimple.id,
			wm_easy_language_page: bothEasy.id,
		} );
		const none = await make( 'Ohne Fassung' );
		const hidden = await make( 'Mit verborgenen Fassungen' );
		const draft = await make( 'Entwurf – Einfache Sprache', 'draft' );
		const trashed = await make( 'Papierkorb – Leichte Sprache' );
		await link( hidden, {
			wm_simple_language_page: draft.id,
			wm_easy_language_page: trashed.id,
		} );
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/pages/${ trashed.id }`,
		} );

		const { context, page } = await visitor( browser );
		const quick = page.locator( '.vwt-bar .vwt-link--quick' );
		const quickOf = async ( target ) => {
			await page.goto( target.link );
			await expect( page.locator( '.vwt-bar' ) ).toBeVisible();
			return quick.evaluateAll( ( as ) =>
				as.map( ( a ) => [ a.textContent.trim(), a.href ] )
			);
		};
		expect( await quickOf( simpleOnly ) ).toEqual( [
			[ 'Einfache Sprache', simpleA.link ],
		] );
		expect( await quickOf( easyOnly ) ).toEqual( [
			[ 'Leichte Sprache', easyA.link ],
		] );
		expect( await quickOf( both ) ).toEqual( [
			[ 'Leichte Sprache', bothEasy.link ],
			[ 'Einfache Sprache', bothSimple.link ],
		] );
		expect( await quickOf( none ) ).toEqual( [] );
		expect(
			await quickOf( hidden ),
			'Entwurf und Papierkorb sind nicht öffentlich'
		).toEqual( [] );
		for ( const version of [ bothEasy, bothSimple ] ) {
			expect( await quickOf( version ) ).toEqual( [
				[ 'Ausführliche Fassung', both.link ],
			] );
		}

		// Kein Abstand zwischen Leiste und Kopfbereich, auch wenn hinter der Leiste der Hinweis
		// für Besucher ohne JavaScript steht (Befund V-10, Freigabe 21 Teil).
		await page.goto( both.link );
		const gap = await page.evaluate( () => {
			const bar = document
				.querySelector( '.vwt' )
				.getBoundingClientRect();
			const header = document
				.querySelector( 'header.wp-block-template-part' )
				.getBoundingClientRect();
			return Math.round( header.top - bar.bottom );
		} );
		expect( gap, 'Kopfbereich direkt unter der Leiste' ).toBe( 0 );

		// Tastatur: jeder Schnelllink erreichbar, mit sichtbarem Fokusrahmen.
		await page.goto( both.link );
		const focusRing = () =>
			page.locator( ':focus' ).evaluate( ( el ) => {
				const cs = el.ownerDocument.defaultView.getComputedStyle( el );
				return {
					text: el.textContent.trim(),
					quick: el.classList.contains( 'vwt-link--quick' ),
					ring:
						( cs.outlineStyle !== 'none' &&
							parseFloat( cs.outlineWidth ) >= 2 ) ||
						cs.boxShadow !== 'none',
				};
			} );
		const reached = [];
		for ( let n = 0; n < 40 && reached.length < 2; n++ ) {
			await page.keyboard.press( 'Tab' );
			const f = await focusRing();
			if ( f.quick ) {
				expect( f.ring, `Fokus sichtbar: ${ f.text }` ).toBe( true );
				reached.push( f.text );
			}
		}
		expect( reached ).toEqual( [ 'Leichte Sprache', 'Einfache Sprache' ] );

		// Nichts abgeschnitten: jeder Link ganz sichtbar und im Fenster.
		const clipped = ( selector ) =>
			page.locator( selector ).evaluateAll( ( as ) =>
				as
					.filter( ( a ) => {
						const r = a.getBoundingClientRect();
						return (
							a.scrollWidth > a.clientWidth + 1 ||
							r.width === 0 ||
							r.left < 0 ||
							r.right > document.documentElement.clientWidth + 1
						);
					} )
					.map( ( a ) => a.textContent.trim() )
			);

		// 200 % Text (Bedienungshilfe „Schrift größer“) am Computer.
		const larger = page.locator( '.vwt-bar [data-vwt-text="1"]' );
		for ( let n = 0; n < 4; n++ ) {
			await larger.click();
		}
		await expect( page.locator( 'html' ) ).toHaveAttribute(
			'data-vw-text',
			'200'
		);
		await expect( quick ).toHaveCount( 2 );
		for ( const a of await quick.all() ) {
			await expect( a ).toBeVisible();
		}
		expect( await clipped( '.vwt-bar .vwt-link--quick' ) ).toEqual( [] );
		expect( await noOverflow( page ), '200 % bei 1440 px' ).toBe( true );
		await context.close();

		// Smartphone (320 und 390 px): Leiste wird zum Menü „Alle Hilfen“, beide Fassungen darin.
		for ( const width of [ 320, 390 ] ) {
			const mobile = await visitor( browser, {
				viewport: { width, height: 800 },
			} );
			await mobile.page.goto( both.link );
			expect( await noOverflow( mobile.page ), `${ width } px` ).toBe(
				true
			);
			// Smartphone-Standard: Eintrag „Hilfen“ im Hauptmenü (Freigabe 16).
			await mobile.page
				.locator(
					'.vw-site-header .wp-block-navigation__responsive-container-open'
				)
				.click();
			await mobile.page.locator( '.vwt-opener--menu' ).click();
			await expect( mobile.page.locator( '#vwt-panel' ) ).toBeVisible();
			const panelLinks = mobile.page.locator( '#vwt-panel .vwt-links a' );
			await expect( panelLinks ).toHaveText( [
				'Diese Seite in Leichter Sprache',
				'Diese Seite in Einfacher Sprache',
			] );
			for ( const a of await panelLinks.all() ) {
				await a.scrollIntoViewIfNeeded();
				await expect( a ).toBeVisible();
			}
			// Tastatur: mit Tab zu beiden Links im Bedienfeld, Fokusrahmen sichtbar.
			const seen = [];
			for ( let n = 0; n < 60 && seen.length < 2; n++ ) {
				await mobile.page.keyboard.press( 'Tab' );
				const f = await mobile.page
					.locator( ':focus' )
					.evaluate( ( el ) => {
						const cs =
							el.ownerDocument.defaultView.getComputedStyle( el );
						return {
							text: el.textContent.trim(),
							lang: !! el.closest( '#vwt-panel .vwt-links' ),
							ring:
								( cs.outlineStyle !== 'none' &&
									parseFloat( cs.outlineWidth ) >= 2 ) ||
								cs.boxShadow !== 'none',
						};
					} );
				if ( f.lang && ! seen.includes( f.text ) ) {
					expect(
						f.ring,
						`Fokus sichtbar bei ${ width } px: ${ f.text }`
					).toBe( true );
					seen.push( f.text );
				}
			}
			expect( seen ).toHaveLength( 2 );
			const cut = await mobile.page
				.locator( '#vwt-panel .vwt-links a' )
				.evaluateAll( ( as ) =>
					as
						.filter( ( a ) => {
							const r = a.getBoundingClientRect();
							return (
								a.scrollWidth > a.clientWidth + 1 ||
								r.left < 0 ||
								r.right >
									document.documentElement.clientWidth + 1
							);
						} )
						.map( ( a ) => a.textContent.trim() )
				);
			expect( cut, `abgeschnitten bei ${ width } px` ).toEqual( [] );
			expect(
				await noOverflow( mobile.page ),
				`${ width } px, Menü offen`
			).toBe( true );
			await mobile.context.close();
		}
	} );

	test( 'Datenschutz: keine fremden Hosts, kein Cookie, Speicher nur nach Wahl (T-SEC-TOOLBAR-PRIVACY)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, { enabled: true } );
		const { context, page } = await visitor( browser );
		const hosts = new Set();
		page.on( 'request', ( r ) => hosts.add( new URL( r.url() ).host ) );
		await page.goto( content.link );
		expect(
			await page.evaluate( () => [
				localStorage.length,
				sessionStorage.length,
			] )
		).toEqual( [ 0, 0 ] );
		await openPanel( page );
		for ( const toggle of [
			'read:zeilen',
			'links:hervorheben',
			'guide',
		] ) {
			await page.locator( `[data-vwt-toggle="${ toggle }"]` ).click();
		}
		await page
			.locator( 'input[name="vwt-contrast"][value="dunkel"]' )
			.check( { force: true } );
		await page.goto( pages[ 1 ].link );
		expect( [ ...hosts ] ).toEqual( [ new URL( BASE ).host ] );
		expect( await context.cookies() ).toEqual( [] );
		expect( await page.evaluate( () => localStorage.length ) ).toBe( 0 );
		await context.close();
	} );

	test( 'Hauptmenü: Menü-Button, wenn es nicht in eine Zeile passt (OE-11, Freigabe 16)', async ( {
		browser,
		requestUtils,
	} ) => {
		const links = ( n, prefix ) =>
			Array.from(
				{ length: n },
				( _, i ) =>
					`<!-- wp:navigation-link {"label":"${ prefix } ${
						i + 1
					}","url":"/","kind":"custom"} /-->`
			).join( '' );
		const nav = await requestUtils.rest( {
			method: 'POST',
			path: '/wp/v2/navigation',
			data: {
				title: 'Hauptmenü',
				status: 'publish',
				content: links( 4, 'Start' ),
			},
		} );
		const { context, page } = await visitor( browser );
		const main = page.locator( '.vw-site-header nav.vw-main-nav' );
		try {
			await page.goto( content.link );
			await expect( main.locator( 'li' ).first() ).toBeVisible();
			await expect( main ).not.toHaveClass( /vw-nav-collapsed/ );
			await requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/navigation/${ nav.id }`,
				data: { content: links( 11, 'Ausführlicher Menüpunkt' ) },
			} );
			await page.reload();
			await expect( main ).toHaveClass( /vw-nav-collapsed/ );
			await expect(
				page.locator(
					'.vw-site-header .wp-block-navigation__responsive-container-open'
				)
			).toBeVisible();
			expect( await noOverflow( page ) ).toBe( true );
			// Ohne JavaScript bleibt das Menü sichtbar (Umbruch statt Button).
			const nojs = await visitor( browser, { javaScriptEnabled: false } );
			await nojs.page.goto( content.link );
			await expect(
				nojs.page.locator( '.vw-site-header .vw-main-nav li' ).first()
			).toBeVisible();
			await nojs.context.close();
		} finally {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/navigation/${ nav.id }`,
				params: { force: true },
			} );
			await context.close();
		}
	} );
} );
