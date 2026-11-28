/**
 * T-E2E-NO-EXTERNAL, T-E2E-NO-ERRORS, T-A11Y-LANDMARKS (Grundlage), T-E2E-THEME-SWITCH,
 * T-E2E-THEME-NO-PLUGIN, T-E2E-PLUGIN-FOREIGN-THEME.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage, group } = require( './helpers' );

const BASE_HOST = new URL( process.env.WP_BASE_URL ).host;

async function inspect( page, url ) {
	const hosts = new Set();
	const errors = [];
	page.on( 'request', ( r ) => hosts.add( new URL( r.url() ).host ) );
	page.on(
		'console',
		( m ) => m.type() === 'error' && errors.push( m.text() )
	);
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );
	const response = await page.goto( url );
	await page.waitForLoadState( 'networkidle' );
	return {
		response,
		hosts: [ ...hosts ].filter( ( h ) => h !== BASE_HOST ),
		errors,
	};
}

test.describe( 'Frontend', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'Startseite ohne externe Anfragen, ohne Fehler, mit Landmarks und Sprunglink', async ( {
		page,
	} ) => {
		const { response, hosts, errors } = await inspect( page, '/' );
		expect( response.status() ).toBe( 200 );
		expect( hosts ).toEqual( [] );
		expect( errors ).toEqual( [] );
		await expect( page.getByRole( 'banner' ) ).toHaveCount( 1 );
		await expect( page.getByRole( 'main' ) ).toHaveCount( 1 );
		await expect( page.getByRole( 'contentinfo' ) ).toHaveCount( 1 );
		await page.keyboard.press( 'Tab' );
		await expect( page.locator( '#wp-skip-link' ) ).toBeFocused();
	} );

	test( 'Smartphone (emuliert, 390 px): kein horizontaler Überlauf', async ( {
		page,
	} ) => {
		await page.setViewportSize( { width: 390, height: 844 } );
		await page.goto( '/' );
		const overflow = await page.evaluate(
			() => document.documentElement.scrollWidth - window.innerWidth
		);
		expect( overflow ).toBeLessThanOrEqual( 0 );
	} );

	test( '404-Seite ist übersetzbar und hat eine Überschrift', async ( {
		page,
	} ) => {
		const response = await page.goto( '/diese-seite-gibt-es-nicht/' );
		expect( response.status() ).toBe( 404 );
		await expect( page.getByRole( 'heading', { level: 1 } ) ).toHaveCount(
			1
		);
	} );
} );

test.describe( 'Theme- und Plugin-Wechsel ohne Datenverlust', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		await requestUtils.deleteAllPages();
	} );

	test( 'Inhalte und Vereinsdaten bleiben bei Theme-Wechsel und Plugin-Deaktivierung erhalten', async ( {
		page,
		admin,
		requestUtils,
	} ) => {
		const created = await createPage(
			requestUtils,
			'Wechsel-Test',
			group( 'Bleibt' ),
			'publish'
		);
		const before = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );

		// Plugin deaktivieren: Theme läuft weiter, Verwaltung bleibt erreichbar.
		await requestUtils.deactivatePlugin( 'wir-mittendrin-core' );
		const withoutPlugin = await inspect( page, created.link );
		expect( withoutPlugin.response.status() ).toBe( 200 );
		expect( withoutPlugin.errors ).toEqual( [] );
		await expect( page.getByText( 'Text Bleibt' ) ).toBeVisible();
		await admin.visitAdminPage( 'admin.php', 'page=wir-mittendrin' );
		await expect(
			page.getByRole( 'navigation', {
				name: 'Wir-mittendrin',
				exact: true,
			} )
		).toBeVisible();
		await requestUtils.activatePlugin( 'wir-mittendrin-core' );

		// Fremdes Theme: Inhalte sichtbar; Plugin zeigt sein eigenes, schlankes Menü (keine Dopplung).
		await requestUtils.activateTheme( 'twentytwentyfive' );
		const foreign = await inspect( page, created.link );
		expect( foreign.response.status() ).toBe( 200 );
		await expect( page.getByText( 'Text Bleibt' ) ).toBeVisible();
		await admin.visitAdminPage( 'admin.php', 'page=wir-mittendrin-core' );
		await expect(
			page.getByRole( 'heading', { name: 'Wir-mittendrin Core' } )
		).toBeVisible();
		await expect(
			page.locator( '#adminmenu a[href="admin.php?page=wir-mittendrin"]' )
		).toHaveCount( 0 );

		// Zurück: Vereinsdaten unverändert.
		await requestUtils.activateTheme( 'wir-mittendrin' );
		const after = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( after.published ).toEqual( before.published );
		const page2 = await requestUtils.rest( {
			path: `/wp/v2/pages/${ created.id }`,
			params: { context: 'edit' },
		} );
		expect( page2.content.raw ).toContain( 'Text Bleibt' );
	} );
} );
