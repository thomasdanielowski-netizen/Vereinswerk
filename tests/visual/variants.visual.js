/**
 * T-VIS-HEADER-FOOTER: alle 7 Kopf- und 7 Fußbereich-Varianten in allen 4 Designs bei 1440 und
 * 390 px: kein horizontaler Überlauf, axe ohne schwere Verstöße. Ganzseiten-Aufnahmen (JPEG) als
 * Artefakt; ein Pixelvergleich erfolgt nur für die Standardvarianten (designs.visual.js).
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const HEADERS = [
	'links',
	'zentriert',
	'geteilt',
	'zweizeilig',
	'kompakt',
	'transparent',
	'klassisch',
];
const FOOTERS = [
	'1sp',
	'2sp',
	'3sp',
	'4sp',
	'kompakt',
	'umfangreich',
	'klassisch',
];
const OUT = path.join( __dirname, '../../test-results/visual/variants' );

async function setLayout( values ) {
	const context = await request.newContext( {
		baseURL: process.env.WP_BASE_URL,
	} );
	const utils = new RequestUtils( context, {
		storageStatePath: process.env.STORAGE_STATE_PATH,
	} );
	await utils.setupRest();
	if ( values.design ) {
		await utils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: values.design },
		} );
	}
	const current = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout',
	} );
	const draft = await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout',
		method: 'PATCH',
		headers: { 'If-Match': `"${ current.etag }"` },
		data: {
			values: {
				header_variant: values.header ?? '',
				footer_variant: values.footer ?? '',
			},
		},
	} );
	await utils.rest( {
		path: '/wir-mittendrin/v1/settings/layout/publish',
		method: 'POST',
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
	await context.dispose();
}

async function check( browser, name ) {
	for ( const viewport of [
		{ width: 1440, height: 900 },
		{ width: 390, height: 844 },
	] ) {
		const context = await browser.newContext( {
			viewport,
			deviceScaleFactor: 1,
		} );
		const page = await context.newPage();
		await page.goto( '/', { waitUntil: 'networkidle' } );
		await page.addStyleTag( {
			content:
				'*,*::before,*::after{transition:none!important;animation:none!important}',
		} );
		const overflow = await page.evaluate(
			() => document.documentElement.scrollWidth - window.innerWidth
		);
		expect( overflow, `${ name } @ ${ viewport.width }px` ).toBe( 0 );
		const results = await new AxeBuilder( { page } )
			.include( 'header.wp-block-template-part' )
			.include( 'footer.wp-block-template-part' )
			.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa' ] )
			.analyze();
		const severe = results.violations
			.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact ) )
			.map( ( v ) => `${ v.id } (${ v.nodes.length })` );
		expect( severe, `${ name } @ ${ viewport.width }px` ).toEqual( [] );
		fs.mkdirSync( OUT, { recursive: true } );
		await page.screenshot( {
			path: path.join( OUT, `${ name }-${ viewport.width }.jpg` ),
			type: 'jpeg',
			quality: 60,
		} );
		await context.close();
	}
}

test.describe( 'Kopf- und Fußbereich-Varianten', () => {
	test.describe.configure( { mode: 'serial' } );

	test.afterAll( async () => {
		await setLayout( { design: 'gemeinschaft' } );
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: alle Varianten`, async ( { browser } ) => {
			test.setTimeout( 300_000 );
			for ( let i = 0; i < HEADERS.length; i++ ) {
				await setLayout( {
					design,
					header: HEADERS[ i ],
					footer: FOOTERS[ i ],
				} );
				await check(
					browser,
					`${ design }-kopf-${ HEADERS[ i ] }-fuss-${ FOOTERS[ i ] }`
				);
			}
			await setLayout( { design } );
		} );
	}
} );
