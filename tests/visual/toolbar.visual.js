/**
 * T-VIS-TOOLBAR: Barrierefreiheits-Werkzeugleiste in allen vier Designs, fünf Breiten,
 * Bedienfeld offen, Kontrastmodus „dunkel“ und Schrift 200 % (Bildvergleich). Danach wird die
 * Leiste wieder ausgeschaltet (Standard), damit die übrigen Referenzbilder unverändert bleiben.
 */
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const WIDTHS = [
	{ width: 1440, height: 900 },
	{ width: 1024, height: 768 },
	{ width: 768, height: 1024 },
	{ width: 390, height: 844 },
	{ width: 320, height: 640 },
];
const PAGE = '/ueber-uns/';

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

async function setToolbar( utils, values ) {
	const current = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/toolbar',
	} );
	const draft = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/toolbar',
		method: 'PATCH',
		headers: { 'If-Match': `"${ current.etag }"` },
		data: { values },
	} );
	await utils.rest( {
		path: '/wir-mittendrin/v1/settings/toolbar/publish',
		method: 'POST',
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

async function settle( page ) {
	await page.addStyleTag( {
		content:
			'*,*::before,*::after{transition:none!important;animation:none!important;caret-color:transparent!important}',
	} );
	await page.evaluate( async () => {
		await document.fonts.ready;
		await Promise.all(
			[ ...document.images ]
				.filter( ( img ) => ! img.complete )
				.map(
					( img ) =>
						new Promise( ( r ) => {
							img.onload = img.onerror = r;
						} )
				)
		);
	} );
	await page.waitForTimeout( 150 );
}

test.describe( 'Werkzeugleiste (T-VIS-TOOLBAR)', () => {
	test.describe.configure( { mode: 'serial' } );

	test.beforeAll( async () => {
		const { context, utils } = await rest();
		await setToolbar( utils, { enabled: true, variant: 'leiste' } );
		await context.dispose();
	} );

	test.afterAll( async () => {
		const { context, utils } = await rest();
		await utils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		await setToolbar( utils, { enabled: false } );
		await context.dispose();
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: Leiste, Bedienfeld, Kontrast dunkel, 200 %`, async ( {
			browser,
		} ) => {
			const { context: api, utils } = await rest();
			await utils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design },
			} );
			await api.dispose();
			for ( const viewport of WIDTHS ) {
				const context = await browser.newContext( {
					viewport,
					storageState: { cookies: [], origins: [] },
				} );
				const page = await context.newPage();
				await page.goto( PAGE );
				await expect( page.locator( '#vwt' ) ).not.toHaveAttribute(
					'hidden',
					''
				);
				await settle( page );
				const name = `toolbar-${ design }`;
				await expect( page ).toHaveScreenshot(
					`${ name }-leiste-${ viewport.width }.png`
				);
				if ( viewport.width === 1440 || viewport.width === 390 ) {
					if ( viewport.width === 390 ) {
						await page
							.locator(
								'.vw-site-header .wp-block-navigation__responsive-container-open'
							)
							.click();
						await page.locator( '.vwt-opener--menu' ).click();
					} else {
						await page.locator( '.vwt-opener--more' ).click();
					}
					await expect( page.locator( '#vwt-panel' ) ).toBeVisible();
					await settle( page );
					await expect( page ).toHaveScreenshot(
						`${ name }-bedienfeld-${ viewport.width }.png`
					);
				}
				if ( viewport.width === 1440 ) {
					await page
						.locator( 'input[name="vwt-contrast"][value="dunkel"]' )
						.check( { force: true } );
					for ( let i = 0; i < 4; i++ ) {
						await page
							.locator( '.vwt-panel [data-vwt-text="1"]' )
							.click();
					}
					await page.keyboard.press( 'Escape' );
					await page.waitForFunction(
						() => document.getElementById( 'vwt-contrast' )?.sheet
					);
					await settle( page );
					await expect( page ).toHaveScreenshot(
						`${ name }-dunkel-200-${ viewport.width }.png`
					);
				}
				await context.close();
			}
		} );
	}
} );
