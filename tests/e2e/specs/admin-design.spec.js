/**
 * Verwaltung Phase 4b-1: Designs und Gestaltung über die Oberfläche.
 * T-E2E-DESIGN-SWITCH (Oberfläche), T-E2E-DESIGN-SUMMARY, T-E2E-DESIGN-PREVIEW,
 * T-E2E-DESIGN-RESET, T-E2E-DRAFT-PUBLISH, T-E2E-DRAFT-CONFLICT, T-E2E-REVISIONS,
 * T-E2E-ADMIN-CONTROLS, T-E2E-WHERE-VISIBLE.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { openApp, resetDesign } = require( './admin-helpers' );
const { setMode } = require( './helpers' );

const closeNotices = async ( page ) => {
	for ( const close of await page
		.getByRole( 'button', { name: 'Close message' } )
		.all() ) {
		await close.click();
	}
};

test.describe( 'Verwaltung: Designs und Gestaltung', () => {
	test.beforeEach( async ( { requestUtils } ) => {
		await resetDesign( requestUtils, 'gemeinschaft' );
		await setMode( requestUtils, 'beginner' );
	} );
	test.afterEach( async ( { requestUtils } ) => {
		await resetDesign( requestUtils, 'gemeinschaft' );
		await setMode( requestUtils, 'beginner' );
	} );

	test( 'Designwechsel mit Übersicht und Rückgängig (T-E2E-DESIGN-SWITCH, T-E2E-DESIGN-SUMMARY)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/designs' );
		await page.getByRole( 'button', { name: 'Use Klarheit' } ).click();
		const dialog = page.getByRole( 'dialog', {
			name: 'Switch to “Klarheit”?',
		} );
		await expect(
			dialog.getByRole( 'heading', { name: 'Stays the same' } )
		).toBeVisible();
		await expect( dialog ).toContainText( 'Pages, posts and their texts' );
		await expect( dialog ).toContainText(
			'Header: Two rows with info bar'
		);
		await dialog.getByRole( 'button', { name: 'Switch design' } ).click();
		const notice = page
			.getByTestId( 'notice' )
			.filter( { hasText: '“Klarheit” is active' } );
		await expect( notice ).toBeVisible();
		await expect( page.locator( '.vw-header__status' ) ).toContainText(
			'Klarheit'
		);
		expect(
			(
				await requestUtils.rest( {
					path: '/wir-mittendrin/v1/designs',
				} )
			).active
		).toBe( 'klarheit' );

		await notice.getByRole( 'button', { name: 'Undo' } ).click();
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: 'is active again' } )
		).toBeVisible();
		expect(
			(
				await requestUtils.rest( {
					path: '/wir-mittendrin/v1/designs',
				} )
			).active
		).toBe( 'gemeinschaft' );
	} );

	test( 'Vorschau mit Geräteumschalter verändert nichts (T-E2E-DESIGN-PREVIEW)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/designs' );
		await page
			.getByRole( 'button', { name: 'Preview of Lebensfreude' } )
			.click();
		const dialog = page.getByRole( 'dialog', {
			name: 'Preview: Lebensfreude',
		} );
		const frame = dialog.frameLocator( 'iframe' );
		await expect( frame.locator( 'body' ) ).toHaveClass(
			/vw-design-lebensfreude/
		);
		await dialog.getByText( 'Smartphone', { exact: true } ).click();
		await expect(
			dialog.locator( '.vw-preview-frame--smartphone' )
		).toBeVisible();
		await dialog.getByRole( 'button', { name: 'Close' } ).first().click();
		expect(
			(
				await requestUtils.rest( {
					path: '/wir-mittendrin/v1/designs',
				} )
			).active
		).toBe( 'gemeinschaft' );
	} );

	test( 'Zurücksetzen nach Rückfrage, mit Sicherung unter Werkzeuge (T-E2E-DESIGN-RESET)', async ( {
		page,
		requestUtils,
	} ) => {
		// Eine Anpassung veröffentlichen, damit es etwas zurückzusetzen gibt.
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs/draft',
			method: 'PATCH',
			data: { changes: { 'styles.color.text': '#123456' } },
		} );
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs/draft/publish',
			method: 'POST',
		} );
		await openApp( page, '/gestalten/designs' );
		await page.getByRole( 'button', { name: 'Reset design' } ).click();
		const dialog = page.getByRole( 'dialog', {
			name: 'Reset “Gemeinschaft”?',
		} );
		await expect( dialog ).toContainText(
			'A backup is created automatically first.'
		);
		await dialog.getByRole( 'button', { name: 'Reset' } ).click();
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: 'The design was reset.' } )
		).toBeVisible();

		await openApp( page, '/verwalten/werkzeuge' );
		const backups = page.locator( 'section' ).filter( {
			has: page.getByRole( 'heading', { name: 'Design backups' } ),
		} );
		await backups
			.getByRole( 'button', { name: 'Restore' } )
			.first()
			.click();
		await page
			.getByRole( 'dialog' )
			.getByRole( 'button', { name: 'Restore' } )
			.click();
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: 'The backup was restored.' } )
		).toBeVisible();
		const custom = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs/versions',
		} );
		expect( custom.length ).toBeGreaterThan( 0 );
	} );

	test( 'Farbset als Entwurf (automatisch gespeichert), Vorschau, Veröffentlichen nur per Klick (T-E2E-DRAFT-PUBLISH)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/farben' );
		await page.getByText( 'Nature', { exact: true } ).click();
		await expect(
			page.getByText( 'Draft saved automatically.' )
		).toBeVisible( { timeout: 10_000 } );
		await expect( page.locator( '.vw-header__status' ) ).toContainText(
			'Draft: 1'
		);
		const draft = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs',
		} );
		expect( Object.keys( draft.draft.changes ) ).toContain(
			'settings.color.palette.theme'
		);
		expect( draft.custom.palette ).toBeNull();

		// Die öffentliche Seite bleibt unverändert, die Vorschau zeigt den Entwurf.
		const anonymous = await page.request.get( '/', {
			headers: { Cookie: '' },
		} );
		expect( await anonymous.text() ).not.toContain( '#2F5D46' );

		await closeNotices( page );
		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();
		const published = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs',
		} );
		expect(
			published.custom.palette.find( ( c ) => c.slug === 'primary' ).color
		).toBe( '#2F5D46' );
		const front = await page.request.get( '/' );
		expect( ( await front.text() ).toLowerCase() ).toContain( '#2f5d46' );

		// Gestaltungsversion wiederherstellen (T-E2E-REVISIONS).
		await page.reload();
		await page
			.getByRole( 'heading', { name: 'Design versions' } )
			.scrollIntoViewIfNeeded();
		const versions = page.locator( 'section' ).filter( {
			has: page.getByRole( 'heading', { name: 'Design versions' } ),
		} );
		await versions
			.getByRole( 'button', { name: 'Restore' } )
			.nth( 1 )
			.click();
		await page
			.getByRole( 'dialog' )
			.getByRole( 'button', { name: 'Restore' } )
			.click();
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: 'is active again' } )
		).toBeVisible();
	} );

	test( 'Konflikt mit dem Website-Editor wird angezeigt und bewusst aufgelöst (T-E2E-DRAFT-CONFLICT)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/farben' );
		await page.getByText( 'High contrast', { exact: true } ).click();
		await expect(
			page.getByText( 'Draft saved automatically.' )
		).toBeVisible( { timeout: 10_000 } );

		// Gleichzeitig ändert jemand die Palette im Website-Editor (Global Styles direkt).
		const themes = await requestUtils.rest( {
			path: '/wp/v2/themes',
			params: { status: 'active' },
		} );
		const href = themes[ 0 ]._links[ 'wp:user-global-styles' ][ 0 ].href;
		const id = href.split( '/' ).pop();
		await requestUtils.rest( {
			path: `/wp/v2/global-styles/${ id }`,
			method: 'POST',
			data: {
				settings: {
					color: {
						palette: {
							theme: [
								{
									slug: 'primary',
									name: 'Primary',
									color: '#000000',
								},
							],
						},
					},
				},
				styles: {},
			},
		} );

		await closeNotices( page );
		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect(
			page.getByRole( 'button', { name: 'Apply my changes anyway' } )
		).toBeVisible();
		await page
			.getByRole( 'button', { name: 'Apply my changes anyway' } )
			.click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();
		const after = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs',
		} );
		expect(
			after.custom.palette.find( ( c ) => c.slug === 'primary' ).color
		).toBe( '#14283B' );
	} );

	test( 'Experte: Einzelfarben mit Kontrastampel, Einsteiger: höchstens Kacheln (T-E2E-ADMIN-CONTROLS)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/farben' );
		await expect( page.locator( '.vwa-contrast' ) ).toHaveCount( 0 );
		await setMode( requestUtils, 'expert' );
		await page.reload();
		await expect( page.locator( '.vwa-contrast' ).first() ).toContainText(
			/Easy to read|Only suitable|Hard to read/
		);
		await expect( page.getByText( 'Text on buttons' ) ).toBeVisible();
	} );

	test( 'Kopfbereich: Logo-Größe als Entwurf, Wirkungsort-Hinweis, Standard wiederherstellen (T-E2E-WHERE-VISIBLE, T-E2E-ADMIN-RESET-SETTING)', async ( {
		page,
		requestUtils,
	} ) => {
		await openApp( page, '/gestalten/kopfbereich' );
		await expect( page.getByText( 'Visible on:' ).first() ).toBeVisible();
		await page
			.locator( '#vw-setting-layout-logo_size' )
			.getByText( 'Large', { exact: true } )
			.click();
		await expect(
			page.getByText( 'Draft saved automatically.' )
		).toBeVisible( { timeout: 10_000 } );
		let layout = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/layout',
		} );
		expect( layout.draft.logo_size ).toBe( 'large' );
		expect( layout.published.logo_size ).toBe( '' );

		await page
			.locator( '#vw-setting-layout-logo_size' )
			.getByRole( 'button', { name: /Restore default/ } )
			.click();
		await expect(
			page
				.locator( '#vw-setting-layout-logo_size' )
				.getByText( 'Default of the design' )
		).toBeVisible();
		// Zurück auf dem veröffentlichten Stand: Der Entwurf enthält nur Abweichungen und ist leer.
		await expect( page.locator( '.vw-header__status' ) ).toContainText(
			'published',
			{ timeout: 10_000 }
		);
		layout = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/layout',
		} );
		expect( layout.effective.logo_size ).toBe( '' );
		expect( layout.hasDraft ).toBe( false );
		await expect(
			page
				.getByRole( 'group', { name: 'Actions' } )
				.getByRole( 'button', { name: 'Discard changes' } )
		).toHaveCount( 0 );
	} );
} );
