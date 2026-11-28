/**
 * T-E2E-LIBRARY, T-E2E-PAGE-STRUCTURE (Erweiterungen 4b-2), T-E2E-RESPONSIVE-PREVIEW (emuliert),
 * T-A11Y-DIALOG (Bibliothek): Vorlagenbibliothek im Editor, Einfügen unter dem gewählten
 * Abschnitt, Favoriten, eigene Vorlagen, große Vorschau für drei Geräte.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage, getContent, group } = require( './helpers' );

test.describe( 'Vorlagenbibliothek', () => {
	let pageId;

	test.beforeEach( async ( { requestUtils } ) => {
		const page = await createPage(
			requestUtils,
			'Bibliothek',
			group( 'Erster Abschnitt' )
		);
		pageId = page.id;
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: {
				meta: { wir_mittendrin_library: { favorites: [], recent: [] } },
			},
		} );
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
		const blocks = await requestUtils.rest( {
			path: '/wp/v2/blocks',
			params: { per_page: 100 },
		} );
		for ( const b of blocks ) {
			await requestUtils.rest( {
				path: `/wp/v2/blocks/${ b.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	async function openEditor( admin, editor ) {
		await admin.visitAdminPage(
			'post.php',
			`post=${ pageId }&action=edit&vw_panel=seitenaufbau`
		);
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
	}

	test( 'sucht, zeigt die große Vorschau und fügt ohne Überschreiben ein', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		await openEditor( admin, editor );
		const add = page.getByRole( 'button', { name: 'Add section' } );
		await add.click();
		const dialog = page.getByRole( 'dialog', { name: 'Add section' } );
		await expect( dialog ).toBeVisible();
		await expect(
			dialog.locator( '.vw-library__item' ).first()
		).toBeVisible();

		await dialog
			.getByRole( 'searchbox', { name: 'Search templates' } )
			.fill( 'key figures' );
		// Die Bibliothek wächst mit jeder Phase; geprüft wird die Trefferanzeige, nicht eine feste Zahl.
		await expect( dialog.getByText( /\d+ templates?/ ) ).toBeVisible();
		await expect( dialog.locator( '.vw-library__item' ) ).not.toHaveCount(
			0
		);
		await dialog
			.getByRole( 'button', { name: 'Preview “Four key figures”' } )
			.click();
		await expect(
			dialog.getByRole( 'heading', { name: 'Four key figures' } )
		).toBeFocused();
		await dialog.getByText( 'Smartphone', { exact: true } ).click();
		await expect( dialog.locator( '.vw-library-detail__frame' ) ).toHaveCSS(
			'max-width',
			'390px'
		);
		await dialog
			.getByRole( 'button', { name: 'Insert this template' } )
			.click();
		await expect( dialog ).toBeHidden();

		const items = page.getByTestId( 'vw-structure-item' );
		await expect( items ).toHaveCount( 2 );
		await expect( items.nth( 0 ) ).toContainText( 'Erster Abschnitt' );
		await expect(
			page.locator( '.vw-structure__label' ).nth( 1 )
		).toHaveText( /Four key figures|Vier Kennzahlen/ );

		await editor.saveDraft();
		const { raw } = await getContent( requestUtils, pageId );
		expect( raw ).toContain( 'Erster Abschnitt' );
		expect( raw ).toContain( 'vw-stats' );
	} );

	test( 'fügt unter dem gewählten Abschnitt ein; Escape schließt und gibt den Fokus zurück', async ( {
		admin,
		editor,
		page,
	} ) => {
		await openEditor( admin, editor );
		const add = page.getByRole( 'button', { name: 'Add section' } );
		await add.click();
		await page.getByRole( 'button', { name: 'Insert “Quote”' } ).click();
		await page
			.getByRole( 'button', {
				name: /Edit section “Erster Abschnitt”|Edit section “Group”/,
			} )
			.click();
		await expect(
			page.getByText(
				'New sections are inserted below the selected section.'
			)
		).toBeVisible();
		await add.click();
		await page.getByRole( 'button', { name: 'Insert “Notices”' } ).click();
		await expect( page.locator( '.vw-structure__label' ) ).toHaveText( [
			/Group|Gruppe|Erster/,
			/Notices|Hinweise/,
			/Quote|Zitat/,
		] );

		await add.click();
		await expect(
			page.getByRole( 'dialog', { name: 'Add section' } )
		).toBeVisible();
		await page.keyboard.press( 'Escape' );
		await expect(
			page.getByRole( 'dialog', { name: 'Add section' } )
		).toBeHidden();
		await expect( add ).toBeFocused();
	} );

	test( 'Favoriten, zuletzt verwendet und eigene Vorlagen', async ( {
		admin,
		editor,
		page,
	} ) => {
		await openEditor( admin, editor );
		await page.getByRole( 'button', { name: 'Save as template' } ).click();
		const save = page.getByRole( 'dialog', {
			name: 'Save section as template',
		} );
		await save
			.getByLabel( 'Name of the template' )
			.fill( 'Unser Vorstand' );
		await save.getByRole( 'button', { name: 'Save template' } ).click();
		await expect(
			page
				.locator( '.components-snackbar' )
				.filter( { hasText: 'Saved as template “Unser Vorstand”' } )
		).toBeVisible();

		await page.getByRole( 'button', { name: 'Add section' } ).click();
		const dialog = page.getByRole( 'dialog', { name: 'Add section' } );
		await dialog
			.getByRole( 'button', { name: 'Favourite: Quote', exact: true } )
			.click();
		await dialog
			.getByRole( 'button', { name: 'Favourites', exact: true } )
			.click();
		await expect( dialog.locator( '.vw-library__title' ) ).toHaveText( [
			'Quote',
		] );
		await dialog
			.getByRole( 'button', { name: 'My templates', exact: true } )
			.click();
		await expect( dialog.locator( '.vw-library__title' ) ).toHaveText( [
			'Unser Vorstand',
		] );
		await dialog
			.getByRole( 'button', { name: 'Insert “Unser Vorstand”' } )
			.click();
		await page.getByRole( 'button', { name: 'Add section' } ).click();
		await dialog
			.getByRole( 'button', { name: 'Recently used', exact: true } )
			.click();
		await expect(
			dialog.locator( '.vw-library__title' ).first()
		).toHaveText( 'Unser Vorstand' );
	} );
} );
