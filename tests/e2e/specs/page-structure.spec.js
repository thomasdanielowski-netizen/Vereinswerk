/**
 * T-E2E-PAGE-STRUCTURE (Spike S1, ADR-016): Seitenaufbau-Panel auf echten Blöcken.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage, getContent, group } = require( './helpers' );

test.describe( 'Seitenaufbau', () => {
	let pageId;

	test.beforeEach( async ( { requestUtils } ) => {
		const page = await createPage(
			requestUtils,
			'Seitenaufbau-Test',
			group( 'Erster' ) + group( 'Zweiter' ) + group( 'Dritter' )
		);
		pageId = page.id;
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
	} );

	test( 'zeigt Abschnitte, verschiebt, dupliziert und blendet aus – ohne zweites Datenmodell', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		await admin.visitAdminPage(
			'post.php',
			`post=${ pageId }&action=edit&vw_panel=seitenaufbau`
		);
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
		const panel = page.locator( '.vw-structure' );
		const items = panel.getByTestId( 'vw-structure-item' );
		await expect( items ).toHaveCount( 3 );
		await expect( items.nth( 0 ) ).toContainText( 'Erster' );
		await expect( items.nth( 0 ) ).toContainText( 'Heading “Erster”' );

		// Verschieben per Button (tastaturbedienbare Alternative zu Drag-and-drop).
		await items
			.nth( 0 )
			.getByRole( 'button', { name: 'Move down' } )
			.click();
		await expect( items.nth( 0 ) ).toContainText( 'Zweiter' );
		await expect( items.nth( 1 ) ).toContainText( 'Erster' );

		// Duplizieren.
		await items
			.nth( 2 )
			.getByRole( 'button', { name: 'Duplicate' } )
			.click();
		await expect( items ).toHaveCount( 4 );

		// Ausblenden.
		await items
			.nth( 0 )
			.getByRole( 'button', { name: 'Hide on the website' } )
			.click();
		await expect( items.nth( 0 ) ).toContainText( 'Hidden' );
		// Im Editor-Bereich deutlich markiert (Stylesheet im iframe geladen).
		const hiddenBlock = editor.canvas.locator( '.is-vw-hidden' );
		await expect( hiddenBlock ).toHaveCount( 1 );
		await expect( hiddenBlock ).toHaveCSS( 'opacity', '0.5' );

		// Löschen nur nach Bestätigung; „Keep section“ bricht ab.
		await items.nth( 3 ).getByRole( 'button', { name: 'Delete' } ).click();
		await page.getByRole( 'button', { name: 'Keep section' } ).click();
		await expect( items ).toHaveCount( 4 );
		await items.nth( 3 ).getByRole( 'button', { name: 'Delete' } ).click();
		await page.getByRole( 'button', { name: 'Delete section' } ).click();
		await expect( items ).toHaveCount( 3 );

		// Rückgängig (natives Undo) stellt den gelöschten Abschnitt wieder her.
		await page.keyboard.press( 'ControlOrMeta+z' );
		await expect( items ).toHaveCount( 4 );

		await page.keyboard.press( 'ControlOrMeta+s' );
		await expect(
			page
				.getByRole( 'button', { name: 'Saved' } )
				.or( page.locator( '.editor-post-saved-state.is-saved' ) )
		).toBeVisible();

		const { raw, rendered } = await getContent( requestUtils, pageId );
		const order = [ ...raw.matchAll( /"name":"([^"]+)"/g ) ].map(
			( m ) => m[ 1 ]
		);
		expect( order ).toEqual( [
			'Zweiter',
			'Erster',
			'Dritter',
			'Dritter',
		] );
		// Gespeichert wird reines Core-Block-Markup; der Ausblende-Status liegt in metadata.
		expect( raw ).toContain( '"wir-mittendrin":{"hidden":true}' );
		expect( raw ).not.toMatch( /wp:wir-mittendrin\// );
		// Im Frontend fehlt der ausgeblendete Abschnitt vollständig.
		expect( rendered ).not.toContain( 'Text Zweiter' );
		expect( rendered ).toContain( 'Text Erster' );
	} );
} );
