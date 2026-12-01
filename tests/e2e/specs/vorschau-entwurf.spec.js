/**
 * T-E2E-PREVIEW-UNPUBLISHED (Paket 8-1, A35.03): Vorschau unveröffentlichter Inhalte, emuliert.
 *
 * Ein Seitenentwurf steht in der Übersicht der Verwaltung unter „Entwürfe“; der Link öffnet den
 * Editor, dessen Seitenaufbau den Inhalt zeigt, und die native Vorschau zeigt den Entwurf
 * angemeldet in einem neuen Tab. Gegenprobe: Ohne Anmeldung sind weder Vorschau noch Entwurf
 * erreichbar, und der Entwurf bleibt unveröffentlicht.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { openApp } = require( './admin-helpers' );

test.describe( 'Vorschau unveröffentlichter Inhalte (8-1)', () => {
	let id = 0;
	const title = `Entwurf Sommerfest ${ Date.now() }`;
	const secret = 'Nur in der Vorschau sichtbar';

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/cockpit/preferences',
			method: 'POST',
			data: { hiddenChecks: [], hiddenSections: [] },
		} );
		const page = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: {
				title,
				status: 'draft',
				content: `<!-- wp:heading -->\n<h2 class="wp-block-heading">Programm</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>${ secret }</p>\n<!-- /wp:paragraph -->`,
			},
		} );
		id = page.id;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		if ( id ) {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	test( 'aus der Übersicht über den Editor in die Vorschau (T-E2E-PREVIEW-UNPUBLISHED)', async ( {
		page,
		editor,
		requestUtils,
		browser,
	} ) => {
		await openApp( page, '/' );
		const drafts = page.locator( 'section' ).filter( {
			has: page.getByRole( 'heading', { name: 'Drafts' } ),
		} );
		await drafts.getByRole( 'link', { name: title } ).click();
		await expect( page ).toHaveURL(
			new RegExp( `post=${ id }&action=edit` )
		);
		await expect(
			editor.canvas.getByText( secret, { exact: true } )
		).toBeVisible();

		// Seitenaufbau (Phase 4b-2) zeigt die Abschnitte des Entwurfs.
		await expect(
			page
				.getByRole( 'region', { name: 'Editor settings' } )
				.getByText( 'Programm' )
				.first()
		).toBeVisible();
		// Native Vorschau: „Ansicht“ → „Vorschau in neuem Tab“ (WordPress 7.1).
		await page
			.getByRole( 'region', { name: 'Editor top bar' } )
			.getByRole( 'button', { name: 'View', exact: true } )
			.click();
		const [ preview ] = await Promise.all( [
			page.context().waitForEvent( 'page' ),
			page
				.getByRole( 'menuitem', { name: /Preview in new tab/ } )
				.click(),
		] );
		await preview.waitForLoadState();
		await expect(
			preview.getByText( secret, { exact: true } )
		).toBeVisible();
		expect( preview.url() ).toMatch( /preview=true/ );
		const previewUrl = preview.url();
		await preview.close();

		// Gegenprobe ohne Anmeldung: keine Vorschau, kein Entwurf.
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const anonymous = await visitor.newPage();
		await anonymous.goto( previewUrl );
		await expect( anonymous.getByText( secret ) ).toHaveCount( 0 );
		const direct = await anonymous.goto( `/?page_id=${ id }` );
		expect( direct.status() ).toBe( 404 );
		await expect( anonymous.getByText( secret ) ).toHaveCount( 0 );
		await visitor.close();

		const after = await requestUtils.rest( {
			path: `/wp/v2/pages/${ id }`,
		} );
		expect( after.status, 'Vorschau veröffentlicht nichts' ).toBe(
			'draft'
		);
	} );
} );
