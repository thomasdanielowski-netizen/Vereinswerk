/**
 * Verwaltung „Webseite gestalten › Barrierefreiheits-Werkzeugleiste“ (T-E2E-TOOLBAR-ADMIN, W09):
 * einschalten und veröffentlichen, Expertenfelder, Kontrastwarnung vor dem Veröffentlichen,
 * Live-Vorschau, Export/Import und Hinweise in der Übersicht.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { openApp, resetSection } = require( './admin-helpers' );
const { setMode } = require( './helpers' );

test.describe( 'Barrierefreiheits-Werkzeugleiste (Verwaltung)', () => {
	test.beforeEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'toolbar' );
	} );
	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'toolbar' );
		await setMode( requestUtils, 'beginner' );
	} );

	test( 'einschalten, veröffentlichen, Vorschau; Expertenfelder nur im Expertenmodus', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/werkzeugleiste' );
		await expect(
			page.getByRole( 'heading', {
				name: 'Accessibility toolbar',
				level: 1,
			} )
		).toBeVisible();
		// Einsteiger: keine Farbfelder, Hinweis auf weitere Einstellungen.
		await expect(
			page.getByText( 'Background colour of the bar' )
		).toHaveCount( 0 );
		const preview = page.locator( '.vw-toolbar-layout__preview iframe' );
		await expect( preview ).toHaveAttribute( 'src', /vwt_preview=1/ );
		await expect(
			page
				.frameLocator( '.vw-toolbar-layout__preview iframe' )
				.locator( '#vwt' )
		).toBeAttached( { timeout: 20000 } );

		await page
			.getByRole( 'checkbox', {
				name: 'Show the toolbar on the website',
			} )
			.check();
		await page.getByRole( 'radio', { name: /Round button/ } ).check();
		await expect(
			page.getByText( 'Draft saved automatically.', { exact: false } )
		).toBeVisible( { timeout: 10000 } );
		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();
		const state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/toolbar',
		} );
		expect( state.published.enabled ).toBe( true );
		expect( state.published.variant ).toBe( 'symbol' );
	} );

	test( 'eigene Farben mit schwachem Kontrast: Rückfrage vor dem Veröffentlichen, Hinweis in der Übersicht (W02.08, W10.03)', async ( {
		page,
		requestUtils,
	} ) => {
		await setMode( requestUtils, 'expert' );
		const current = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/toolbar',
		} );
		await requestUtils.rest( {
			method: 'PATCH',
			path: '/wir-mittendrin/v1/settings/toolbar',
			headers: { 'If-Match': `"${ current.etag }"` },
			data: {
				values: {
					enabled: true,
					color_bg: '#ffffff',
					color_text: '#bbbbbb',
				},
			},
		} );
		await openApp( page, '/gestalten/werkzeugleiste' );
		await expect(
			page.getByText( 'Background colour of the bar' )
		).toBeVisible();
		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		const dialog = page.getByRole( 'dialog', {
			name: 'Publish with weak contrast?',
		} );
		await expect( dialog ).toBeVisible();
		await dialog.getByRole( 'button', { name: 'Publish anyway' } ).click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();
		const cockpit = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/cockpit',
		} );
		const ids = Object.fromEntries(
			cockpit.checks.map( ( c ) => [ c.id, c.status ] )
		);
		expect( ids[ 'toolbar-colors' ] ).toBe( 'todo' );
		expect( ids.toolbar ).toBe( 'ok' );
	} );

	test( 'Suche, Übersicht „Webseite gestalten“ und Export enthalten die Leiste', async ( {
		page,
	} ) => {
		await openApp( page, '/gestalten' );
		await page
			.getByRole( 'link', { name: /Accessibility toolbar/ } )
			.first()
			.click();
		await expect( page ).toHaveURL( /#\/gestalten\/werkzeugleiste/ );
		await openApp( page, '/verwalten/import-export' );
		await expect(
			page.getByRole( 'checkbox', { name: 'Accessibility toolbar' } )
		).toBeVisible();
	} );
} );
