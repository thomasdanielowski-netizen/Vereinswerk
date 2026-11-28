/**
 * T-E2E-SETTINGS-DRAFT, T-E2E-CONCURRENCY (ADR-022), T-E2E-DESIGN-SWITCH (Spike S2),
 * T-E2E-ADMIN-PERMISSIONS (E7).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

async function resetOrganization( requestUtils ) {
	const current = await requestUtils.rest( {
		path: '/vereinswerk/v1/settings/organization',
	} );
	// Entwurf verwerfen und Name zurücksetzen (veröffentlichter Stand).
	const etag = current.etag;
	const reset = await requestUtils.rest( {
		path: '/vereinswerk/v1/settings/organization/reset',
		method: 'POST',
		headers: { 'If-Match': `"${ etag }"` },
		data: { keys: [] },
	} );
	await requestUtils.rest( {
		path: '/vereinswerk/v1/settings/organization/publish',
		method: 'POST',
		headers: { 'If-Match': `"${ reset.etag }"` },
	} );
}

test.describe( 'Vereinswerk-Verwaltung', () => {
	test.beforeEach( async ( { requestUtils } ) => {
		await resetOrganization( requestUtils );
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await resetOrganization( requestUtils );
		await requestUtils.rest( {
			path: '/vereinswerk/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
	} );

	test( 'Vereinsdaten: Entwurf ist nicht öffentlich, Veröffentlichen übernimmt ihn', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		await admin.visitAdminPage( 'admin.php', 'page=vereinswerk-manage' );
		const form = page.locator( '.vw-settings-form' ).first();
		await form
			.getByLabel( 'Name of the organisation' )
			.fill( 'Testverein e. V.' );
		await form.getByRole( 'button', { name: 'Save draft' } ).click();
		await expect(
			form.locator( '.components-notice' ).filter( {
				hasText: 'Draft saved. It is not visible on the website yet.',
			} )
		).toBeVisible();
		await expect(
			form.locator( '.components-notice' ).filter( {
				hasText: 'You are looking at an unpublished draft.',
			} )
		).toBeVisible();

		const before = await requestUtils.rest( {
			path: '/vereinswerk/v1/settings/organization',
		} );
		expect( before.published.name ).toBe( '' );

		await form.getByRole( 'button', { name: 'Publish' } ).click();
		await expect(
			form.locator( '.components-notice' ).filter( {
				hasText:
					'Published. The changes are now visible on the website.',
			} )
		).toBeVisible();
		const after = await requestUtils.rest( {
			path: '/vereinswerk/v1/settings/organization',
		} );
		expect( after.published.name ).toBe( 'Testverein e. V.' );
	} );

	test( 'Gleichzeitige Bearbeitung: der zweite Speichervorgang wird nicht still überschrieben', async ( {
		admin,
		page,
		browser,
		requestUtils,
	} ) => {
		await admin.visitAdminPage( 'admin.php', 'page=vereinswerk-manage' );
		const second = await browser.newPage();
		await second.goto( '/wp-admin/admin.php?page=vereinswerk-manage' );

		const first = page.locator( '.vw-settings-form' ).first();
		const other = second.locator( '.vw-settings-form' ).first();
		await other.getByLabel( 'City' ).waitFor();
		await first.getByLabel( 'City' ).fill( 'Köln' );
		await first.getByRole( 'button', { name: 'Save draft' } ).click();
		await expect(
			first
				.locator( '.components-notice' )
				.filter( { hasText: 'Draft saved.' } )
		).toBeVisible();

		await other.getByLabel( 'City' ).fill( 'Bonn' );
		await other.getByRole( 'button', { name: 'Save draft' } ).click();
		await expect(
			other.locator( '.components-notice' ).filter( {
				hasText: 'has changed these settings in the meantime',
			} )
		).toBeVisible();
		await expect(
			other.getByRole( 'button', { name: 'Load current version' } )
		).toBeVisible();

		const state = await requestUtils.rest( {
			path: '/vereinswerk/v1/settings/organization',
		} );
		expect( state.draft.city ).toBe( 'Köln' );
		await second.close();
	} );

	test( 'Designwechsel mit Bestätigung; Vorschau ändert nichts', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		await admin.visitAdminPage( 'admin.php', 'page=vereinswerk-design' );
		const card = page
			.locator( '.vw-designs__grid > .components-card' )
			.filter( {
				has: page.getByText( 'Klarheit', { exact: true } ),
			} );
		await card.getByRole( 'button', { name: 'Use this design' } ).click();
		const dialog = page.getByRole( 'dialog' );
		await expect( dialog ).toContainText(
			'Stays the same: pages, posts, menus, pictures'
		);
		await dialog.getByRole( 'button', { name: 'Use this design' } ).click();
		await expect(
			page.locator( '.components-notice' ).filter( {
				hasText:
					'Done. Your content, menus and pictures were not changed.',
			} )
		).toBeVisible();

		const designs = await requestUtils.rest( {
			path: '/vereinswerk/v1/designs',
		} );
		expect( designs.active ).toBe( 'klarheit' );

		// Vorschau eines anderen Designs: nur für diese Anfrage, ohne Datenbankänderung.
		const preview = designs.designs.find(
			( d ) => d.slug === 'gemeinschaft'
		).previewUrl;
		const response = await page.goto( preview );
		expect( response.headers()[ 'cache-control' ] ).toContain( 'no-store' );
		expect( response.headers()[ 'x-robots-tag' ] ).toContain( 'noindex' );
		await expect( page.locator( 'body' ) ).toHaveClass(
			/vw-design-gemeinschaft/
		);
		const unchanged = await requestUtils.rest( {
			path: '/vereinswerk/v1/designs',
		} );
		expect( unchanged.active ).toBe( 'klarheit' );
	} );

	test( 'Redakteure sehen keine Gestaltungs- und Verwaltungsbereiche', async ( {
		browser,
		requestUtils,
	} ) => {
		const users = await requestUtils.rest( {
			path: '/wp/v2/users',
			params: { search: 'redaktion-e2e', context: 'edit' },
		} );
		if ( ! users.length ) {
			await requestUtils.createUser( {
				username: 'redaktion-e2e',
				email: 'redaktion-e2e@example.org',
				password: 'password',
				roles: [ 'editor' ],
			} );
		}
		const context = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const editorPage = await context.newPage();
		await editorPage.goto( '/wp-login.php' );
		await editorPage.locator( '#user_login' ).fill( 'redaktion-e2e' );
		await editorPage.locator( '#user_pass' ).fill( 'password' );
		await editorPage.locator( '#wp-submit' ).click();
		await editorPage.waitForURL( /wp-admin/ );

		await editorPage.goto( '/wp-admin/admin.php?page=vereinswerk' );
		// Sprachunabhängig über die Ziele der Navigation prüfen.
		const nav = editorPage.locator( '.vw-admin__header nav' );
		await expect(
			nav.locator( 'a[href*="page=vereinswerk-content"]' )
		).toHaveCount( 1 );
		await expect(
			nav.locator( 'a[href*="page=vereinswerk-design"]' )
		).toHaveCount( 0 );
		await expect(
			nav.locator( 'a[href*="page=vereinswerk-manage"]' )
		).toHaveCount( 0 );

		// Direkter Aufruf wird serverseitig verweigert.
		const denied = await editorPage.goto(
			'/wp-admin/admin.php?page=vereinswerk-design'
		);
		expect( denied.status() ).toBe( 403 );
		const api = await editorPage.request.get(
			'/wp-json/vereinswerk/v1/designs'
		);
		expect( [ 401, 403 ] ).toContain( api.status() );
		await context.close();
	} );
} );
