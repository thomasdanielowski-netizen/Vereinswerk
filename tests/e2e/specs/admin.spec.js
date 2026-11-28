/**
 * Verwaltung Phase 4b-1: App-Hülle, Rechte, Übersicht, Suche, Modus, Hinweisbereich.
 * T-E2E-ADMIN-NAV, T-E2E-ADMIN-ROLES, T-E2E-COCKPIT, T-E2E-ADMIN-SEARCH, T-E2E-MODE-SWITCH,
 * T-E2E-HELP, T-E2E-EMPTY-STATES (Teil), Q4.05 (Hinweise anderer Plugins).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { loginAs, ensureUser, openApp } = require( './admin-helpers' );

test.describe( 'Verwaltung: Hülle und Navigation', () => {
	test( 'drei Aufgabenbereiche, alle Unterseiten erreichbar, keine Dubletten (T-E2E-ADMIN-NAV)', async ( {
		page,
	} ) => {
		await openApp( page, '/' );
		const nav = page.getByRole( 'navigation', { name: 'Wir-mittendrin' } );
		for ( const label of [
			'Overview',
			'Manage content',
			'Design the website',
			'Manage the website',
			'Help',
		] ) {
			await expect(
				nav.getByRole( 'link', { name: label, exact: true } )
			).toHaveCount( 1 );
		}
		const routes = {
			'/gestalten/designs': 'Designs',
			'/gestalten/farben': 'Colours and fonts',
			'/gestalten/kopfbereich': 'Header',
			'/gestalten/fussbereich': 'Footer',
			'/gestalten/navigation': 'Navigation',
			'/gestalten/boxen': 'Boxes and sections',
			'/verwalten/vereinsdaten': 'Organisation details',
			'/verwalten/module': 'Modules',
			'/verwalten/einstellungen': 'Settings',
			'/verwalten/werkzeuge': 'Tools',
			'/hilfe': 'How can we help?',
			'/inhalte': 'What would you like to edit?',
			// Phase 4b-2
			'/gestalten/startseite': 'Home page',
			'/gestalten/seitenlayouts': 'Page layouts',
			'/schnellstart': 'What would you like to do?',
		};
		for ( const [ route, heading ] of Object.entries( routes ) ) {
			await page.goto(
				`/wp-admin/admin.php?page=wir-mittendrin#${ route }`
			);
			await expect(
				page.getByRole( 'heading', { level: 1, name: heading } )
			).toBeVisible();
		}
		// Assistent (setzt am gespeicherten Schritt fort).
		await page.goto( '/wp-admin/admin.php?page=wir-mittendrin#/assistent' );
		await expect(
			page.getByRole( 'navigation', { name: 'Setup steps' } )
		).toBeVisible();
		// Unterpunkte der Gestaltung (Phase 4b-2).
		await page.goto( '/wp-admin/admin.php?page=wir-mittendrin#/gestalten' );
		for ( const label of [ 'Home page', 'Page layouts' ] ) {
			await expect(
				page
					.getByRole( 'navigation', { name: 'Wir-mittendrin' } )
					.getByRole( 'link', { name: label, exact: true } )
			).toHaveCount( 1 );
		}
		// WordPress-Menü bleibt erreichbar (eingeklappt), Admin-Leiste sichtbar.
		await expect( page.locator( '#adminmenu' ) ).toBeVisible();
		await expect( page.locator( '#wpadminbar' ) ).toBeVisible();
	} );

	test( 'Rechte je Rolle: Sichtbarkeit und Zugriff serverseitig (T-E2E-ADMIN-ROLES)', async ( {
		browser,
		requestUtils,
	} ) => {
		for ( const role of [ 'editor', 'author', 'contributor' ] ) {
			const username = `vw-${ role }-e2e`;
			await ensureUser( requestUtils, username, role );
			const { context, page } = await loginAs( browser, username );
			await page.goto( '/wp-admin/admin.php?page=wir-mittendrin' );
			const nav = page.getByRole( 'navigation', {
				name: 'Wir-mittendrin',
			} );
			await expect(
				nav.getByRole( 'link', { name: 'Overview' } )
			).toBeVisible();
			await expect(
				nav.getByRole( 'link', { name: 'Design the website' } )
			).toHaveCount( 0 );
			await expect(
				nav.getByRole( 'link', { name: 'Manage the website' } )
			).toHaveCount( 0 );

			// Direkter Aufruf per Route zeigt den Hinweis, die Seite selbst ist gesperrt.
			await page.goto(
				'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/designs'
			);
			await expect(
				page.getByRole( 'heading', {
					name: 'This area is for the administrators of your website',
				} )
			).toBeVisible();
			const nonce = await page.evaluate(
				() => window.wp?.apiFetch?.nonceMiddleware?.nonce ?? ''
			);
			expect( nonce ).not.toBe( '' );
			for ( const path of [
				'designs',
				'usage',
				'settings/layout',
				'settings/organization',
			] ) {
				const response = await page.request.get(
					`/wp-json/wir-mittendrin/v1/${ path }`,
					{
						headers: { 'X-WP-Nonce': nonce },
					}
				);
				expect( response.status(), `${ role }: ${ path }` ).toBe( 403 );
			}
			const cockpit = await page.request.get(
				'/wp-json/wir-mittendrin/v1/cockpit',
				{
					headers: { 'X-WP-Nonce': nonce },
				}
			);
			expect( cockpit.status() ).toBe( 200 );
			const denied = await page.goto(
				'/wp-admin/admin.php?page=wir-mittendrin-design'
			);
			expect( denied.status() ).toBe( 403 );
			await context.close();
		}
	} );

	test( 'Übersicht mit echten Daten, ausblendbaren Hinweisen und Rückgängig (T-E2E-COCKPIT)', async ( {
		page,
		requestUtils,
	} ) => {
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/cockpit/preferences',
			method: 'POST',
			data: { hiddenChecks: [], hiddenSections: [] },
		} );
		const title = `Einladung zur Mitgliederversammlung ${ Date.now() }`;
		const post = await requestUtils.rest( {
			path: '/wp/v2/posts',
			method: 'POST',
			data: { title, status: 'draft' },
		} );
		await openApp( page, '/' );
		await expect(
			page.getByRole( 'heading', { name: 'Still missing' } )
		).toBeVisible();
		const drafts = page.locator( 'section' ).filter( {
			has: page.getByRole( 'heading', { name: 'Drafts' } ),
		} );
		await expect(
			drafts.getByRole( 'link', { name: title } )
		).toBeVisible();

		const todo = page.locator( '.vw-todo li' ).first();
		const hint = await todo.locator( 'strong' ).innerText();
		await todo
			.getByRole( 'button', { name: `Hide hint “${ hint }”` } )
			.click();
		await expect(
			page.locator( '.vw-todo li strong', { hasText: hint } )
		).toHaveCount( 0 );
		await page
			.getByTestId( 'notice' )
			.getByRole( 'button', { name: 'Undo' } )
			.click();
		await expect(
			page.locator( '.vw-todo li strong', { hasText: hint } ).first()
		).toBeVisible();

		// Bereiche abschaltbar und wieder einblendbar.
		// Meldungen schließen, damit sie nichts verdecken.
		for ( const close of await page
			.getByRole( 'button', { name: 'Close message' } )
			.all() ) {
			await close.click();
		}
		await page
			.getByRole( 'button', { name: 'Hide area “Quick actions”' } )
			.click();
		await expect(
			page.getByRole( 'heading', { name: 'Quick actions' } )
		).toHaveCount( 0 );
		await page
			.getByRole( 'button', {
				name: 'Show hidden hints and areas again',
			} )
			.click();
		await expect(
			page.getByRole( 'heading', { name: 'Quick actions' } )
		).toBeVisible();
		await requestUtils.rest( {
			path: `/wp/v2/posts/${ post.id }`,
			method: 'DELETE',
			params: { force: true },
		} );
	} );

	test( 'Suche findet Einstellungen auch über Synonyme und springt hin (T-E2E-ADMIN-SEARCH)', async ( {
		page,
	} ) => {
		await openApp( page, '/' );
		await page
			.getByRole( 'searchbox', { name: 'Search settings' } )
			.fill( 'bigger logo' );
		const results = page.getByRole( 'region', { name: 'Search results' } );
		await results
			.getByRole( 'link', { name: /Logo and logo size/ } )
			.click();
		await expect( page ).toHaveURL( /#\/gestalten\/kopfbereich/ );
		await expect(
			page.locator( '#vw-setting-layout-logo_size' )
		).toBeVisible();

		await page
			.getByRole( 'searchbox', { name: 'Search settings' } )
			.fill( 'iban' );
		await results.getByRole( 'link' ).first().click();
		await expect( page ).toHaveURL( /#\/verwalten\/vereinsdaten/ );

		await page
			.getByRole( 'searchbox', { name: 'Search settings' } )
			.fill( 'xyzunbekannt' );
		await expect( results ).toContainText( 'Nothing found' );
	} );

	test( 'Moduswechsel blendet nur ein und aus, Werte bleiben (T-E2E-MODE-SWITCH)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/designs' );
		const group = page.getByRole( 'group', { name: 'Operating mode' } );
		await group.getByText( 'Expert', { exact: true } ).click();
		await expect( page.getByTestId( 'notice' ).last() ).toContainText(
			'Expert mode'
		);
		const me = await requestUtils.rest( {
			path: '/wp/v2/users/me',
			params: { context: 'edit' },
		} );
		expect( me.meta.wir_mittendrin_mode ).toBe( 'expert' );
		await group.getByText( 'Beginner', { exact: true } ).click();
		await expect( page.getByTestId( 'notice' ).last() ).toContainText(
			'Beginner mode'
		);
	} );

	test( 'Hinweise anderer Plugins erscheinen im eigenen Hinweisbereich (Q4.05)', async ( {
		page,
	} ) => {
		// Test-Plugin gibt einen Hinweis aus (tests/e2e/fixtures/vw-e2e-notice.php).
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin&vw_e2e_notice=1#/'
		);
		const area = page.getByRole( 'region', {
			name: 'Notices from WordPress and plugins',
		} );
		await expect(
			area.getByText( 'Hinweis eines anderen Plugins (Test)' )
		).toBeVisible();
		// Der Hinweis steht im Hinweisbereich der App, nicht über dem Layout.
		await expect(
			page.locator( '.vw-app .vw-foreign .notice-warning' )
		).toHaveCount( 1 );
		await area
			.getByRole( 'button', { name: /notice from WordPress/ } )
			.click();
		await expect(
			area.getByText( 'Hinweis eines anderen Plugins (Test)' )
		).toBeHidden();
	} );

	test( 'Hilfe: Anleitungen durchsuchbar, Hilfe je Seite mit fünf Fragen (T-E2E-HELP)', async ( {
		page,
	} ) => {
		await openApp( page, '/hilfe' );
		await page
			.getByRole( 'searchbox', { name: 'Search the help' } )
			.fill( 'menu' );
		await expect(
			page.getByRole( 'button', { name: /Change the menu/ } )
		).toBeVisible();
		await openApp( page, '/gestalten/kopfbereich' );
		await page
			.getByRole( 'button', { name: 'Help for this page' } )
			.click();
		for ( const question of [
			'What can I set here?',
			'What does a change do?',
			'What is recommended?',
			'Where do I see the change?',
			'How do I undo it?',
		] ) {
			await expect( page.getByText( question ) ).toBeVisible();
		}
	} );
} );
