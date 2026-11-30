/**
 * Kopfbereich beim Scrollen (Änderung K-1, T-E2E-HEADER-STICKY): kompakt nur so hoch wie Logo und
 * Navigation mit Innenabstand, ohne Layoutsprung, in allen vier Designs; Sprungmarken und Fokus
 * nicht verdeckt; Adminleiste, mitlaufende Werkzeugleiste, Schriftstufe 200 %, Kontrastmodus,
 * reduzierte Bewegung; Einstellungen und Vorschau in der Verwaltung.
 *
 * Alle Prüfungen laufen emuliert im Browser (Playwright); echte Geräte und Screenreader sind
 * manuelle Prüfungen in Phase 8.
 */
const path = require( 'node:path' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { createPage, setMode } = require( './helpers' );
const { openApp, resetDesign, resetSection } = require( './admin-helpers' );

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];
const KEY = 'wir-mittendrin-bedienungshilfen';
const HERO =
	'<!-- wp:cover {"dimRatio":50,"minHeight":480,"align":"full","className":"vw-hero"} --><div class="wp-block-cover alignfull vw-hero" style="min-height:480px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Willkommen</h1><!-- /wp:heading --></div></div><!-- /wp:cover -->';
const TEXT = Array.from(
	{ length: 40 },
	( _, i ) =>
		`<!-- wp:paragraph --><p>Absatz ${ i + 1 } mit <a href="#a${ i }">Link ${
			i + 1
		}</a> und etwas Text, damit die Seite lang genug zum Scrollen ist.</p><!-- /wp:paragraph -->`
).join( '' );
const TARGET =
	'<!-- wp:heading --><h2 class="wp-block-heading" id="ziel">Sprungziel</h2><!-- /wp:heading -->';

async function publish( requestUtils, section, values ) {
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

async function visitor( browser, options = {} ) {
	const context = await browser.newContext( {
		storageState: { cookies: [], origins: [] },
		locale: 'de-DE',
		viewport: { width: 1440, height: 900 },
		...options,
	} );
	const page = await context.newPage();
	const errors = [];
	page.on( 'pageerror', ( e ) =>
		errors.push( String( e ) + ' ' + ( e.stack || '' ).slice( 0, 300 ) )
	);
	return { context, page, errors };
}

/**
 * Maße des Kopfbereichs und Lage des Inhalts im Dokument.
 *
 * @param {Object} page Seite.
 * @return {Promise<Object>} Maße.
 */
const measure = ( page ) =>
	page.evaluate( () => {
		const header = document.querySelector( '.vw-site-header' );
		const part = header.closest( 'header' );
		const box = part.getBoundingClientRect();
		const logo = [
			...header.querySelectorAll( '.wp-block-site-logo img' ),
		].find( ( img ) => img.offsetWidth > 0 );
		const nav = [
			...header.querySelectorAll(
				'.wp-block-navigation__responsive-container-open, .wp-block-navigation-item__content'
			),
		].find( ( el ) => el.offsetWidth > 0 );
		const center = ( el ) => {
			const r = el.getBoundingClientRect();
			return r.top + r.height / 2;
		};
		const first = document.querySelector( 'main p' );
		return {
			scrolled: header.classList.contains( 'vw-is-scrolled' ),
			top: box.top,
			bottom: box.bottom,
			height: box.height,
			logo: logo ? logo.getBoundingClientRect().height : 0,
			logoCenter: logo ? center( logo ) - box.top : 0,
			navCenter: nav ? center( nav ) - box.top : 0,
			clipped: header.scrollHeight > header.clientHeight + 1,
			content: first.getBoundingClientRect().top + window.scrollY,
			overflow:
				document.documentElement.scrollWidth >
				document.documentElement.clientWidth + 1,
		};
	} );

async function scrollTo( page, y ) {
	await page.evaluate( ( to ) => window.scrollTo( 0, to ), y );
	await page.waitForTimeout( 800 );
}

test.describe( 'Kopfbereich beim Scrollen (Änderung K-1)', () => {
	let hero;
	let plain;
	let logoBefore = 0;

	test.beforeAll( async ( { requestUtils } ) => {
		// Eigener Ausgangszustand: ein Logo (andere Tests können es entfernen).
		logoBefore =
			( await requestUtils.rest( { path: '/wp/v2/settings' } ) )
				.site_logo || 0;
		const logo = await requestUtils.uploadMedia(
			path.join( __dirname, '../../fixtures/review-site/media/logo.png' )
		);
		await requestUtils.rest( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: { site_logo: logo.id },
		} );
		await resetSection( requestUtils, 'layout' );
		await requestUtils.deleteAllPages();
		hero = await createPage(
			requestUtils,
			'Mit Banner',
			HERO + TEXT + TARGET + TEXT,
			'publish'
		);
		plain = await createPage(
			requestUtils,
			'Ohne Banner',
			TEXT + TARGET + TEXT,
			'publish'
		);
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'layout' );
		await resetSection( requestUtils, 'toolbar' );
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: { site_logo: logoBefore },
		} );
		await resetDesign( requestUtils, 'gemeinschaft' );
		await requestUtils.deleteAllPages();
	} );

	test( 'kompakt, mittig, ohne Sprung in allen Designs und Breiten (T-E2E-HEADER-STICKY)', async ( {
		browser,
		browserName,
		requestUtils,
	} ) => {
		test.setTimeout( 300000 );
		const designs =
			browserName === 'chromium'
				? DESIGNS
				: [ 'gemeinschaft', 'tradition' ];
		const v = await visitor( browser );
		for ( const design of designs ) {
			await resetDesign( requestUtils, design );
			// Für Designs ohne fixierten Kopf: „Beim Scrollen oben bleiben“ einschalten.
			await publish( requestUtils, 'layout', { header_sticky: 'on' } );
			for ( const [ name, p ] of [
				[ 'Banner', hero ],
				[ 'ohne Banner', plain ],
			] ) {
				for ( const width of [ 1440, 1024, 390 ] ) {
					const label = `${ design } · ${ name } · ${ width }px`;
					await v.page.setViewportSize( { width, height: 900 } );
					await v.page.goto( p.link );
					await v.page.waitForTimeout( 300 );
					const top = await measure( v.page );
					expect( top.scrolled, label ).toBe( false );
					await scrollTo( v.page, 12 );
					const down = await measure( v.page );
					expect( down.scrolled, label ).toBe( true );
					// Nie höher als oben; kein Sprung des Inhalts.
					expect( down.height, label ).toBeLessThanOrEqual(
						top.height + 1
					);
					expect(
						Math.abs( down.content - top.content ),
						label
					).toBeLessThanOrEqual( 1 );
					// Logo und Navigation mittig, Innenabstand oben und unten gleich (±3 px).
					expect(
						Math.abs( down.logoCenter - down.height / 2 ),
						label
					).toBeLessThanOrEqual( 3 );
					if ( down.navCenter ) {
						expect(
							Math.abs( down.navCenter - down.height / 2 ),
							label
						).toBeLessThanOrEqual( 3 );
					}
					expect( down.clipped, label ).toBe( false );
					expect( down.overflow, label ).toBe( false );
					if ( width === 1440 ) {
						// Richtwerte des Auftrags: Logo etwa 45–55 px, Höhe etwa 65–85 px.
						expect( down.logo, label ).toBeGreaterThanOrEqual( 40 );
						expect( down.logo, label ).toBeLessThanOrEqual( 56 );
						expect( down.height, label ).toBeGreaterThanOrEqual(
							60
						);
						expect( down.height, label ).toBeLessThanOrEqual( 85 );
					}
					await scrollTo( v.page, 1200 );
					expect( ( await measure( v.page ) ).top, label ).toBe( 0 );
					// Zurück nach oben: wieder der normale Kopfbereich.
					await scrollTo( v.page, 0 );
					const back = await measure( v.page );
					expect( back.scrolled, label ).toBe( false );
					expect(
						Math.abs( back.height - top.height ),
						label
					).toBeLessThanOrEqual( 1 );
					if ( browserName === 'chromium' && width !== 1024 ) {
						await scrollTo( v.page, 600 );
						const result = await new AxeBuilder( { page: v.page } )
							.include( '.vw-site-header' )
							.withTags( TAGS )
							.analyze();
						expect(
							result.violations
								.filter( ( x ) =>
									[ 'serious', 'critical' ].includes(
										x.impact
									)
								)
								.map( ( x ) => x.id ),
							label
						).toEqual( [] );
					}
				}
			}
		}
		expect( v.errors ).toEqual( [] );
		await v.context.close();
	} );

	test( 'Sprungmarken und Fokus werden nicht verdeckt (WCAG 2.4.11)', async ( {
		browser,
		requestUtils,
	} ) => {
		await resetDesign( requestUtils, 'tradition' );
		const v = await visitor( browser );
		// Aufruf mit Sprungmarke, mit und ohne Logo (ohne Logo ändert sich nur der Innenabstand).
		const logo = ( await requestUtils.rest( { path: '/wp/v2/settings' } ) )
			.site_logo;
		for ( const id of [ 0, logo ] ) {
			await requestUtils.rest( {
				path: '/wp/v2/settings',
				method: 'POST',
				data: { site_logo: id },
			} );
			await v.page.goto( `${ plain.link }#ziel` );
			await v.page.waitForTimeout( 1200 );
			const header = await measure( v.page );
			expect( header.scrolled ).toBe( true );
			const target = await v.page
				.locator( '#ziel' )
				.evaluate( ( el ) => el.getBoundingClientRect().top );
			expect( target, `Logo ${ id }` ).toBeGreaterThanOrEqual(
				header.bottom
			);
		}
		// Mit der Tastatur durch die Links im Inhalt: jeder fokussierte Link liegt unter dem Kopf.
		await v.page.locator( 'main a' ).first().focus();
		for ( let i = 0; i < 12; i++ ) {
			await v.page.keyboard.press( 'Tab' );
			await v.page.waitForTimeout( 60 );
			const state = await v.page.evaluate( () => {
				const el = document.querySelector( ':focus' ) || document.body;
				const head = document
					.querySelector( '.vw-site-header' )
					.closest( 'header' )
					.getBoundingClientRect();
				return {
					inMain: !! el.closest( 'main' ),
					top: el.getBoundingClientRect().top,
					bottom: head.bottom,
				};
			} );
			if ( state.inMain ) {
				expect( state.top ).toBeGreaterThanOrEqual( state.bottom - 1 );
			}
		}
		// Shift+Tab zurück nach oben: Fokus bleibt sichtbar.
		for ( let i = 0; i < 6; i++ ) {
			await v.page.keyboard.press( 'Shift+Tab' );
			await v.page.waitForTimeout( 60 );
			const visible = await v.page.evaluate( () => {
				const el = document.querySelector( ':focus' ) || document.body;
				const head = document
					.querySelector( '.vw-site-header' )
					.closest( 'header' )
					.getBoundingClientRect();
				const r = el.getBoundingClientRect();
				return ! el.closest( 'main' ) || r.top >= head.bottom - 1;
			} );
			expect( visible ).toBe( true );
		}
		await v.context.close();
	} );

	test( 'Adminleiste, mitlaufende Werkzeugleiste, „aus“ und Vorschau', async ( {
		page,
		browser,
		requestUtils,
	} ) => {
		test.setTimeout( 180000 );
		await resetDesign( requestUtils, 'tradition' );
		// Angemeldet: Kopf unter der Adminleiste; auf Smartphones scrollt die Adminleiste mit.
		await page.setViewportSize( { width: 1440, height: 900 } );
		await page.goto( plain.link );
		await scrollTo( page, 1200 );
		const bar = await page
			.locator( '#wpadminbar' )
			.evaluate( ( el ) => el.getBoundingClientRect().bottom );
		expect( Math.abs( ( await measure( page ) ).top - bar ) ).toBeLessThan(
			1
		);
		await page.setViewportSize( { width: 390, height: 800 } );
		await page.goto( plain.link );
		await scrollTo( page, 1200 );
		expect( ( await measure( page ) ).top ).toBe( 0 );

		// Mitlaufende Werkzeugleiste: Kopf direkt darunter, nichts überdeckt.
		await publish( requestUtils, 'toolbar', {
			enabled: true,
			variant: 'leiste',
			scroll: 'mitlaufend',
		} );
		const v = await visitor( browser );
		await v.page.goto( plain.link );
		await scrollTo( v.page, 1200 );
		const toolbar = await v.page
			.locator( '#vwt' )
			.evaluate( ( el ) => el.getBoundingClientRect().bottom );
		const stuck = await measure( v.page );
		expect( stuck.scrolled ).toBe( true );
		expect( Math.abs( stuck.top - toolbar ) ).toBeLessThan( 1 );
		await v.context.close();

		// „Beim Scrollen oben bleiben: aus“: kein kompakter Zustand, nichts fixiert.
		await publish( requestUtils, 'layout', { header_sticky: 'off' } );
		const off = await visitor( browser );
		await off.page.goto( plain.link );
		await scrollTo( off.page, 1200 );
		expect( ( await measure( off.page ) ).scrolled ).toBe( false );
		await off.context.close();
	} );

	test( 'Schriftstufe 200 %, Kontrastmodus, reduzierte Bewegung', async ( {
		browser,
		requestUtils,
	} ) => {
		await resetDesign( requestUtils, 'lebensfreude' );
		await publish( requestUtils, 'toolbar', { enabled: true } );
		const v = await visitor( browser, { reducedMotion: 'reduce' } );
		await v.context.addInitScript(
			( key ) =>
				window.sessionStorage.setItem(
					key,
					JSON.stringify( {
						v: 1,
						text: 200,
						contrast: 'dunkel',
						read: [],
						links: [],
						motion: false,
						guide: false,
						rate: 1,
						voice: '',
						remember: false,
					} )
				),
			KEY
		);
		for ( const width of [ 1440, 390 ] ) {
			await v.page.setViewportSize( { width, height: 900 } );
			await v.page.goto( plain.link );
			await expect( v.page.locator( 'html' ) ).toHaveAttribute(
				'data-vw-text',
				'200'
			);
			const top = await measure( v.page );
			await scrollTo( v.page, 12 );
			const down = await measure( v.page );
			expect( down.scrolled ).toBe( true );
			expect( down.clipped ).toBe( false );
			expect( down.overflow ).toBe( false );
			expect( down.height ).toBeLessThanOrEqual( top.height + 1 );
			expect(
				Math.abs( down.content - top.content )
			).toBeLessThanOrEqual( 1 );
			// Menü-Button bleibt mindestens 44 px groß.
			const button = await v.page
				.locator(
					'.vw-site-header .wp-block-navigation__responsive-container-open'
				)
				.first()
				.boundingBox();
			expect( button.height ).toBeGreaterThanOrEqual( 44 );
			const duration = await v.page
				.locator( '.vw-site-header' )
				.evaluate(
					( el ) =>
						parseFloat(
							window.getComputedStyle( el ).transitionDuration
						) || 0
				);
			expect( duration ).toBeLessThanOrEqual( 0.001 );
		}
		const result = await new AxeBuilder( { page: v.page } )
			.include( '.vw-site-header' )
			.withTags( TAGS )
			.analyze();
		expect(
			result.violations
				.filter( ( x ) =>
					[ 'serious', 'critical' ].includes( x.impact )
				)
				.map( ( x ) => x.id )
		).toEqual( [] );
		expect( v.errors ).toEqual( [] );
		await v.context.close();
	} );

	test( 'Einstellungen wirken; Vorschau „beim Scrollen“ in der Verwaltung', async ( {
		browser,
		page,
		requestUtils,
	} ) => {
		await resetDesign( requestUtils, 'gemeinschaft' );
		await publish( requestUtils, 'layout', {
			header_sticky: 'on',
			sticky_logo: 'klein',
			sticky_padding: 'weit',
			sticky_shadow: 'off',
			sticky_border: 'on',
		} );
		const v = await visitor( browser );
		await v.page.goto( plain.link );
		await scrollTo( v.page, 400 );
		await expect
			.poll( async () => Math.round( ( await measure( v.page ) ).logo ) )
			.toBe( 40 );
		const style = await v.page
			.locator( '.vw-site-header' )
			.evaluate( ( el ) => ( {
				pad: window.getComputedStyle( el ).paddingTop,
				shadow: window.getComputedStyle( el ).boxShadow,
			} ) );
		expect( style.pad ).toBe( '16px' );
		expect( style.shadow ).toContain( 'inset' );
		expect( style.shadow ).not.toMatch( /15px/ );
		await v.context.close();

		// Verwaltung (Expertenmodus): vier Felder und Vorschau mit dem Zustand beim Scrollen.
		await setMode( requestUtils, 'expert' );
		await openApp( page, '/gestalten/kopfbereich' );
		const card = page.locator(
			'section[aria-labelledby="vw-sticky-header"]'
		);
		await expect( card ).toBeVisible();
		for ( const name of [
			'sticky_logo',
			'sticky_padding',
			'sticky_shadow',
			'sticky_border',
		] ) {
			await expect(
				card.locator( `#vw-setting-layout-${ name }` )
			).toBeVisible();
		}
		const frame = card.frameLocator( 'iframe' );
		await expect( frame.locator( '.vw-site-header' ) ).toHaveClass(
			/vw-is-scrolled/
		);
		expect(
			await new AxeBuilder( { page } )
				.include( 'section[aria-labelledby="vw-sticky-header"]' )
				.withTags( TAGS )
				.analyze()
				.then( ( r ) =>
					r.violations
						.filter( ( x ) =>
							[ 'serious', 'critical' ].includes( x.impact )
						)
						.map( ( x ) => x.id )
				)
		).toEqual( [] );
		await setMode( requestUtils, 'beginner' );
	} );
} );
