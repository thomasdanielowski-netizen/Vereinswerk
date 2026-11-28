/**
 * T-E2E-BEGINNER-MODE (Spike S3, ADR-013) und T-E2E-INHERITANCE (Spike S4, ADR-019).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage, getContent, setMode } = require( './helpers' );

const PADDED =
	'<!-- wp:group {"metadata":{"name":"Box"},"backgroundColor":"accent","style":{"spacing":{"padding":{"top":"77px"}}}} --><div class="wp-block-group has-accent-background-color has-background" style="padding-top:77px"><!-- wp:paragraph --><p>Inhalt der Box</p><!-- /wp:paragraph --></div><!-- /wp:group -->';

test.describe( 'Einsteigermodus und Vererbung', () => {
	let pageId;

	test.beforeEach( async ( { requestUtils } ) => {
		pageId = ( await createPage( requestUtils, 'Modus-Test', PADDED ) ).id;
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await setMode( requestUtils, 'beginner' );
		await requestUtils.deleteAllPages();
	} );

	async function openAndSelectGroup( admin, editor, page ) {
		await admin.visitAdminPage(
			'post.php',
			`post=${ pageId }&action=edit`
		);
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
		await editor.canvas.getByText( 'Inhalt der Box' ).click();
		await page.keyboard.press( 'Escape' ); // Auswahlmodus …
		await editor.selectBlocks(
			editor.canvas.locator( '[data-type="core/group"]' ).first()
		);
		await editor.openDocumentSettingsSidebar();
	}

	test( 'Einsteigermodus blendet freie Abstände aus, behält aber gespeicherte Werte', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		await openAndSelectGroup( admin, editor, page );
		const inspector = page.getByRole( 'region', {
			name: 'Editor settings',
		} );

		// Vererbungsanzeige: individuelle Werte sind markiert.
		const panel = inspector.locator( '.vw-inheritance' );
		await expect( panel ).toContainText( 'Individual' );
		await expect( panel ).toContainText( 'Inner spacing' );
		await expect( panel ).toContainText( 'Background colour' );

		// Kein Regler für Innenabstände im Einsteigermodus.
		await inspector.getByRole( 'tab', { name: 'Styles' } ).click();
		await expect(
			inspector.getByText( 'Padding', { exact: true } )
		).toHaveCount( 0 );

		// Speichern ohne Änderung entfernt das gespeicherte Padding nicht.
		await editor.canvas.getByText( 'Inhalt der Box' ).click();
		await page.keyboard.type( ' ergänzt' );
		await page.keyboard.press( 'ControlOrMeta+s' );
		await expect(
			page.locator( '.editor-post-saved-state.is-saved' )
		).toBeVisible();
		const { raw, rendered } = await getContent( requestUtils, pageId );
		expect( raw ).toContain( '"padding":{"top":"77px"}' );
		expect( rendered ).toContain( 'padding-top:77px' );

		// Expertenmodus: Regler sichtbar, nichts verloren.
		await setMode( requestUtils, 'expert' );
		await openAndSelectGroup( admin, editor, page );
		await inspector.getByRole( 'tab', { name: 'Styles' } ).click();
		await expect(
			inspector.getByText( 'Padding', { exact: true } ).first()
		).toBeVisible();
	} );

	test( '„Globale Einstellung verwenden“ entfernt nur die gewählte Eigenschaft', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		await openAndSelectGroup( admin, editor, page );
		const panel = page.locator( '.vw-inheritance' );
		const backgroundRow = panel
			.locator( 'li' )
			.filter( { hasText: 'Background colour' } );
		await backgroundRow
			.getByRole( 'button', { name: 'Use global setting' } )
			.click();
		await expect( panel ).not.toContainText( 'Background colour' );
		await expect( panel ).toContainText( 'Inner spacing' );

		await page.keyboard.press( 'ControlOrMeta+s' );
		await expect(
			page.locator( '.editor-post-saved-state.is-saved' )
		).toBeVisible();
		const { raw } = await getContent( requestUtils, pageId );
		expect( raw ).not.toContain( 'backgroundColor' );
		expect( raw ).toContain( '"padding":{"top":"77px"}' );
	} );
} );
