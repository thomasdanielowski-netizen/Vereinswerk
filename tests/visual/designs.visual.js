/**
 * T-VIS-DESIGNS, T-VIS-RESPONSIVE, T-A11Y-TEMPLATES (Phase 3): alle vier Designs und die Option
 * „Originalfarbe“ an sechs Seitentypen der Bewertungsseite in 1440/1024/768/390 px, dazu alle
 * Seiten bei 320 px ohne Überlauf und axe in 1440/390 px. Die vollständigen Demo-Webseiten
 * (T-VIS-SITE-GEMEINSCHAFT, -LEBENSFREUDE, -KLARHEIT, -TRADITION) prüft demo-sites.visual.js.
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const DESIGNS = [
	{ slug: 'gemeinschaft' },
	{ slug: 'lebensfreude' },
	{ slug: 'klarheit' },
	{ slug: 'tradition' },
	{ slug: 'tradition', option: 'originalfarbe' },
];
const PAGES = [
	{ name: 'startseite', url: '/' },
	{ name: 'inhaltsseite', url: '/ueber-uns/' },
	{ name: 'beitraege', url: '/aktuelles/' },
	{ name: 'beitrag', url: '/sommerfest/' },
	{ name: 'suche', url: '/?s=Garten' },
	{ name: '404', url: '/gibt-es-nicht/' },
];
const WIDTHS = [
	{ width: 1440, height: 900 },
	{ width: 1024, height: 768 },
	{ width: 768, height: 1024 },
	{ width: 390, height: 844 },
];
const FULL = path.join( __dirname, '../../test-results/visual/full' );
const NARROW = { width: 320, height: 640 };

async function rest() {
	const context = await request.newContext( {
		baseURL: process.env.WP_BASE_URL,
	} );
	const utils = new RequestUtils( context, {
		storageStatePath: process.env.STORAGE_STATE_PATH,
	} );
	await utils.setupRest();
	return { context, utils };
}

async function setLayoutOptions( utils, options ) {
	const current = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout',
	} );
	const draft = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout',
		method: 'PATCH',
		headers: { 'If-Match': `"${ current.etag }"` },
		data: { values: { design_options: options } },
	} );
	await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout/publish',
		method: 'POST',
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

/**
 * Seite vollständig laden: alle Bilder (auch „lazy“) und Schriften.
 *
 * @param {import('@playwright/test').Page} page Seite.
 */
async function settle( page ) {
	// Übergänge abschalten: Prüfungen dürfen nicht mitten in einer Animation laufen.
	await page.addStyleTag( {
		content:
			'*,*::before,*::after{transition:none!important;animation:none!important}',
	} );
	await page.evaluate( async () => {
		for ( let y = 0; y < document.body.scrollHeight; y += 500 ) {
			window.scrollTo( 0, y );
			await new Promise( ( r ) => setTimeout( r, 40 ) );
		}
		window.scrollTo( 0, 0 );
		await new Promise( ( r ) =>
			window.requestAnimationFrame( () =>
				window.requestAnimationFrame( r )
			)
		);
		await Promise.all(
			[ ...document.images ].map( ( img ) =>
				img.complete
					? null
					: new Promise( ( r ) => {
							img.onload = img.onerror = r;
						} )
			)
		);
		await document.fonts.ready;
	} );
	await page.waitForTimeout( 150 );
}

for ( const design of DESIGNS ) {
	const label = design.option
		? `${ design.slug }-${ design.option }`
		: design.slug;

	test.describe( `Design ${ label }`, () => {
		test.describe.configure( { mode: 'serial' } );

		test.beforeAll( async () => {
			const { context, utils } = await rest();
			await utils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design: design.slug },
			} );
			await setLayoutOptions(
				utils,
				design.option ? [ design.option ] : []
			);
			await context.dispose();
		} );

		test.afterAll( async () => {
			if ( design.option ) {
				const { context, utils } = await rest();
				await setLayoutOptions( utils, [] );
				await context.dispose();
			}
		} );

		test( 'alle Seiten @ 320px ohne Überlauf', async ( { browser } ) => {
			const context = await browser.newContext( {
				viewport: NARROW,
				deviceScaleFactor: 1,
			} );
			const page = await context.newPage();
			for ( const target of PAGES ) {
				await page.goto( target.url, { waitUntil: 'networkidle' } );
				const overflow = await page.evaluate(
					() =>
						document.documentElement.scrollWidth - window.innerWidth
				);
				expect( overflow, `${ target.name } bei 320 px` ).toBe( 0 );
			}
			await context.close();
		} );

		for ( const viewport of WIDTHS ) {
			for ( const target of PAGES ) {
				test( `${ target.name } @ ${ viewport.width }px`, async ( {
					browser,
				} ) => {
					const context = await browser.newContext( {
						viewport,
						deviceScaleFactor: 1,
						locale: 'de-DE',
					} );
					const page = await context.newPage();
					const external = [];
					const fonts = new Set();
					page.on( 'request', ( req ) => {
						if ( req.resourceType() === 'font' ) {
							fonts.add( new URL( req.url() ).pathname );
						}
						const url = new URL( req.url() );
						if (
							! [ 'localhost', '127.0.0.1' ].includes(
								url.hostname
							) &&
							! url.protocol.startsWith( 'data' )
						) {
							external.push( req.url() );
						}
					} );
					await page.goto( target.url, { waitUntil: 'networkidle' } );
					await settle( page );

					await expect(
						page.locator( `body.vw-design-${ design.slug }` )
					).toHaveCount( 1 );
					expect( external, 'keine externen Anfragen' ).toEqual( [] );
					const overflow = await page.evaluate(
						() =>
							document.documentElement.scrollWidth -
							window.innerWidth
					);
					expect( overflow, 'kein horizontaler Überlauf' ).toBe( 0 );

					// T-A11Y-HEADINGS: Sprunglink, genau eine H1, Landmarks.
					await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
					await expect( page.locator( '#wp-skip-link' ) ).toHaveCount(
						1
					);
					await expect( page.locator( 'main' ) ).toHaveCount( 1 );

					// T-PERF-FONTS: höchstens 2 Familien und 4 Dateien, nur WOFF2, nur lokal.
					expect( fonts.size ).toBeLessThanOrEqual( 4 );
					for ( const font of fonts ) {
						expect( font ).toMatch(
							/\/themes\/wir-mittendrin\/assets\/fonts\/.+\.woff2$/
						);
					}
					const families = new Set(
						[ ...fonts ].map(
							( f ) => f.split( '/' ).slice( -2, -1 )[ 0 ]
						)
					);
					expect( families.size ).toBeLessThanOrEqual( 2 );

					{
						const results = await new AxeBuilder( { page } )
							.withTags( [
								'wcag2a',
								'wcag2aa',
								'wcag21a',
								'wcag21aa',
								'wcag22aa',
							] )
							.analyze();
						let severe = results.violations.filter( ( v ) =>
							[ 'serious', 'critical' ].includes( v.impact )
						);
						if ( design.option ) {
							// Bewusst wählbare Option mit Kontrastwarnung (Entscheidung A3).
							const contrastIssues = severe.filter(
								( v ) => v.id === 'color-contrast'
							);
							if ( contrastIssues.length ) {
								test.info().annotations.push( {
									type: 'Kontrastwarnung (Option)',
									description: `${ contrastIssues[ 0 ].nodes.length } Stellen`,
								} );
							}
							severe = severe.filter(
								( v ) => v.id !== 'color-contrast'
							);
						}
						expect(
							severe.map(
								( v ) =>
									`${ v.id }: ${ v.nodes
										.slice( 0, 3 )
										.map( ( n ) => n.target.join( ' ' ) )
										.join( ', ' ) }`
							),
							'axe ohne schwere Verstöße'
						).toEqual( [] );
					}

					fs.mkdirSync( FULL, { recursive: true } );
					await page.screenshot( {
						path: path.join(
							FULL,
							`${ label }-${ target.name }-${ viewport.width }.jpg`
						),
						fullPage: true,
						type: 'jpeg',
						quality: 70,
						animations: 'disabled',
					} );
					await expect( page ).toHaveScreenshot(
						`${ label }-${ target.name }-${ viewport.width }.png`
					);
					await context.close();
				} );
			}
		}
	} );
}
