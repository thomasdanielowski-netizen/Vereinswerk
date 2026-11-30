/**
 * T-VIS-HEADER-STICKY (Änderung K-1): Kopfbereich beim Scrollen in allen vier Designs bei 1440,
 * 1024 und 390 px (Bildvergleich des oberen Bildschirmrands nach dem Scrollen). „Beim Scrollen
 * oben bleiben“ wird je Design nur für diesen Test eingeschaltet und danach zurückgesetzt, damit
 * die übrigen Referenzbilder unverändert bleiben.
 */
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const WIDTHS = [
	{ width: 1440, height: 900 },
	{ width: 1024, height: 768 },
	{ width: 390, height: 844 },
];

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

async function setLayout( utils, values ) {
	const current = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout',
	} );
	const draft = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout',
		method: 'PATCH',
		headers: { 'If-Match': `"${ current.etag }"` },
		data: { values },
	} );
	await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout/publish',
		method: 'POST',
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

test.describe( 'Kopfbereich beim Scrollen (T-VIS-HEADER-STICKY)', () => {
	test.describe.configure( { mode: 'serial' } );

	test.afterAll( async () => {
		const { context, utils } = await rest();
		await utils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		await context.dispose();
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: Kopfbereich beim Scrollen`, async ( {
			browser,
		} ) => {
			const { context: api, utils } = await rest();
			await utils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design },
			} );
			const before = (
				await utils.rest( {
					path: '/wir-mittendrin/v1/settings/layout',
				} )
			).published.header_sticky;
			await setLayout( utils, { header_sticky: 'on' } );
			try {
				for ( const viewport of WIDTHS ) {
					const context = await browser.newContext( {
						viewport,
						storageState: { cookies: [], origins: [] },
						reducedMotion: 'reduce',
					} );
					const page = await context.newPage();
					await page.goto( '/' );
					await page.evaluate( async () => {
						await document.fonts.ready;
						window.scrollTo( 0, 600 );
					} );
					await expect(
						page.locator( '.vw-site-header' )
					).toHaveClass( /vw-is-scrolled/ );
					await page.waitForTimeout( 400 );
					await expect( page ).toHaveScreenshot(
						`sticky-${ design }-${ viewport.width }.png`,
						{
							clip: {
								x: 0,
								y: 0,
								width: viewport.width,
								height: 160,
							},
							animations: 'disabled',
							caret: 'hide',
						}
					);
					await context.close();
				}
			} finally {
				await setLayout( utils, { header_sticky: before ?? '' } );
				await api.dispose();
			}
		} );
	}
} );
