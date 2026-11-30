/**
 * Verwaltung Phase 4b-1: Einstellungen, Gleichzeitigkeit, Menü-Editor, Werkzeuge, Modus-Vorgaben.
 * T-E2E-ADMIN-SAVE, T-E2E-CONCURRENCY, T-E2E-NAV-SIMPLE-EDITOR, T-UNIT-BACKUP-SETTINGS (Oberfläche),
 * T-E2E-MODE-SWITCH (Vorgabe je Rolle).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const {
	openApp,
	ensureUser,
	loginAs,
	resetSection,
} = require( './admin-helpers' );

test.describe( 'Verwaltung: Einstellungen', () => {
	test.beforeEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'organization' );
		await resetSection( requestUtils, 'admin' );
	} );
	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'organization' );
		await resetSection( requestUtils, 'admin' );
	} );

	test( 'Vereinsdaten: automatischer Entwurf, erst „Veröffentlichen“ macht sichtbar (T-E2E-ADMIN-SAVE)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/verwalten/vereinsdaten' );
		await page
			.getByLabel( 'Name of the organisation' )
			.fill( 'Testverein e. V.' );
		await expect(
			page.getByText( 'Draft saved automatically.' )
		).toBeVisible( { timeout: 10_000 } );
		let state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( state.draft.name ).toBe( 'Testverein e. V.' );
		expect( state.published.name ).toBe( '' );
		await expect(
			page.getByText(
				'You are looking at an unpublished draft (1 change).'
			)
		).toBeVisible();

		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();
		state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( state.published.name ).toBe( 'Testverein e. V.' );

		// Verständliche Fehlermeldung bei ungültiger IBAN.
		await page.getByLabel( 'IBAN' ).fill( 'DE00 1234 5678 9012 3456 78' );
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: 'IBAN seems to contain a typing error' } )
		).toBeVisible( { timeout: 10_000 } );
	} );

	test( 'Warnung beim Verlassen mit ungespeicherten Änderungen (T-E2E-ADMIN-SAVE)', async ( {
		page,
		requestUtils,
	} ) => {
		// Der Menü-Editor speichert nicht automatisch – Änderungen bleiben bis zum Speichern offen.
		const created = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: { title: `Warntest ${ Date.now() }`, status: 'publish' },
		} );
		await openApp( page, '/gestalten/navigation' );
		await page
			.getByLabel( 'Add page' )
			.selectOption( { label: created.title.raw } );
		await page.getByRole( 'button', { name: 'Add', exact: true } ).click();
		await page
			.getByRole( 'navigation', { name: 'Wir-mittendrin' } )
			.getByRole( 'link', { name: 'Overview' } )
			.click();
		const dialog = page.getByRole( 'dialog', {
			name: 'Leave without saving?',
		} );
		await expect( dialog ).toBeVisible();
		await dialog.getByRole( 'button', { name: 'Stay here' } ).click();
		await expect( page ).toHaveURL( /navigation/ );
		await expect( page.locator( '.vw-menu-list' ) ).toContainText(
			created.title.raw
		);

		// Verlassen verwirft bewusst.
		await page
			.getByRole( 'navigation', { name: 'Wir-mittendrin' } )
			.getByRole( 'link', { name: 'Overview' } )
			.click();
		await page
			.getByRole( 'dialog' )
			.getByRole( 'button', { name: 'Leave page' } )
			.click();
		await expect(
			page.getByRole( 'heading', { name: 'Still missing' } )
		).toBeVisible();
		await requestUtils.rest( {
			path: `/wp/v2/pages/${ created.id }`,
			method: 'DELETE',
			params: { force: true },
		} );
	} );

	test( 'Gleichzeitige Bearbeitung: Hinweis auf andere Person, 409 mit Auswahl (T-E2E-CONCURRENCY)', async ( {
		page,
		browser,
		requestUtils,
	} ) => {
		await ensureUser( requestUtils, 'vw-admin2-e2e', 'administrator' );
		const other = await loginAs( browser, 'vw-admin2-e2e' );
		await openApp( page, '/verwalten/vereinsdaten' );
		await openApp( other.page, '/verwalten/vereinsdaten' );

		// Weiche Sperre: beide sehen, dass die andere Person die Seite geöffnet hat.
		await other.page.evaluate( () => window.wp.heartbeat.connectNow() );
		await page.evaluate( () => window.wp.heartbeat.connectNow() );
		await expect( page.locator( '.vw-editing' ) ).toContainText(
			'also has this page open right now',
			{ timeout: 30_000 }
		);

		await page.getByLabel( 'City' ).fill( 'Köln' );
		await expect(
			page.getByText( 'Draft saved automatically.' )
		).toBeVisible( { timeout: 10_000 } );
		await other.page.getByLabel( 'City' ).fill( 'Bonn' );
		await expect(
			other.page.getByRole( 'button', {
				name: 'Apply my changes anyway',
			} )
		).toBeVisible( { timeout: 10_000 } );
		let state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( state.draft.city ).toBe( 'Köln' );

		await other.page
			.getByRole( 'button', { name: 'Apply my changes anyway' } )
			.click();
		await expect(
			other.page.getByText( 'Draft saved automatically.' )
		).toBeVisible( { timeout: 10_000 } );
		state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( state.draft.city ).toBe( 'Bonn' );
		await other.context.close();
	} );

	test( 'Werkzeuge: Sicherung der Vereinsdaten als Entwurf laden', async ( {
		page,
		requestUtils,
	} ) => {
		const publish = async ( name ) => {
			const s = await requestUtils.rest( {
				path: '/wir-mittendrin/v1/settings/organization',
			} );
			const d = await requestUtils.rest( {
				path: '/wir-mittendrin/v1/settings/organization',
				method: 'PATCH',
				headers: { 'If-Match': `"${ s.etag }"` },
				data: { values: { name } },
			} );
			await requestUtils.rest( {
				path: '/wir-mittendrin/v1/settings/organization/publish',
				method: 'POST',
				headers: { 'If-Match': `"${ d.etag }"` },
			} );
		};
		await publish( 'Alter Name' );
		await publish( 'Neuer Name' );
		await openApp( page, '/verwalten/werkzeuge' );
		const card = page.locator( 'section' ).filter( {
			has: page.getByRole( 'heading', {
				name: 'Organisation details',
			} ),
		} );
		await card
			.getByRole( 'button', { name: 'Load as draft' } )
			.first()
			.click();
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: 'The backup was loaded as a draft.' } )
		).toBeVisible();
		const state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( state.published.name ).toBe( 'Neuer Name' );
		expect( state.effective.name ).toBe( 'Alter Name' );
	} );

	test( 'Modus-Vorgabe je Rolle: die Redaktion sieht einen Hinweis statt des Schalters', async ( {
		page,
		browser,
		requestUtils,
	} ) => {
		await openApp( page, '/verwalten/einstellungen' );
		await page
			.getByLabel( 'Operating mode for editors' )
			.selectOption( 'expert' );
		await expect(
			page.getByText( 'Draft saved automatically.' )
		).toBeVisible( { timeout: 10_000 } );
		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();

		await ensureUser( requestUtils, 'vw-editor-e2e', 'editor' );
		const editor = await loginAs( browser, 'vw-editor-e2e' );
		await openApp( editor.page, '/' );
		await expect(
			editor.page.getByText( 'Expert mode (set by the administration)' )
		).toBeVisible();
		await expect(
			editor.page.getByRole( 'group', { name: 'Operating mode' } )
		).toHaveCount( 0 );
		await editor.context.close();
	} );
} );

test.describe( 'Verwaltung: vereinfachter Menü-Editor (T-E2E-NAV-SIMPLE-EDITOR)', () => {
	test( 'Seite hinzufügen, Reihenfolge, Untermenü, Speichern und Rückgängig', async ( {
		page,
		requestUtils,
	} ) => {
		const pages = [];
		for ( const title of [ 'Über uns', 'Aktuelles', 'Kontakt' ] ) {
			pages.push(
				await requestUtils.rest( {
					path: '/wp/v2/pages',
					method: 'POST',
					data: { title, status: 'publish' },
				} )
			);
		}
		const fallback = await requestUtils.rest( {
			path: '/wp-block-editor/v1/navigation-fallback',
		} );
		const link = ( p ) =>
			`<!-- wp:navigation-link {"label":"${ p.title.raw }","type":"page","id":${ p.id },"url":"${ p.link }","kind":"post-type"} /-->`;
		await requestUtils.rest( {
			path: `/wp/v2/navigation/${ fallback.id }`,
			method: 'POST',
			data: { content: pages.slice( 0, 2 ).map( link ).join( '' ) },
		} );

		await openApp( page, '/gestalten/navigation' );
		const list = page.locator( '.vw-menu-list' );
		await expect( list.locator( 'li' ) ).toHaveCount( 2 );
		await page
			.getByLabel( 'Add page' )
			.selectOption( { label: 'Kontakt' } );
		await page.getByRole( 'button', { name: 'Add', exact: true } ).click();
		await page.getByRole( 'button', { name: 'Move Kontakt up' } ).click();
		await list
			.locator( 'li' )
			.nth( 2 )
			.getByRole( 'button', { name: 'Into submenu' } )
			.click();
		await page.getByRole( 'button', { name: 'Save menu' } ).click();
		const saved = page
			.getByTestId( 'notice' )
			.filter( { hasText: 'The menu was saved' } );
		await expect( saved ).toBeVisible();

		let menu = await requestUtils.rest( {
			path: `/wp/v2/navigation/${ fallback.id }`,
			params: { context: 'edit' },
		} );
		expect( menu.content.raw ).toContain( 'wp:navigation-submenu' );
		expect( menu.content.raw.indexOf( 'Kontakt' ) ).toBeLessThan(
			menu.content.raw.indexOf( 'Aktuelles' )
		);

		await saved.getByRole( 'button', { name: 'Undo' } ).click();
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: 'previous menu is active again' } )
		).toBeVisible();
		menu = await requestUtils.rest( {
			path: `/wp/v2/navigation/${ fallback.id }`,
			params: { context: 'edit' },
		} );
		expect( menu.content.raw ).not.toContain( 'Kontakt' );

		const front = await page.request.get( '/' );
		expect( await front.text() ).toContain( 'Aktuelles' );
		for ( const p of pages ) {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ p.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );
} );
