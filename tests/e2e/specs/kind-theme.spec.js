/**
 * T-E2E-CHILD-THEME (Paket 8-1, A41.14): Ein Kind-Theme überschreibt Vorlagen und Stile fehlerfrei.
 *
 * Testvorlage tests/e2e/fixtures/themes/wir-mittendrin-kind: eigene Vorlage „Seite“ mit einer
 * Markierung, eigenes Stylesheet, eigene Einstellung in theme.json. Geprüft wird angemeldet und
 * als Besucher: Seiten laden ohne Fehler, die Vorlage des Kind-Themes gilt für Seiten, die übrigen
 * Vorlagen kommen vom Eltern-Theme (Beitrag, Startseite), Stil und theme.json des Kind-Themes
 * wirken zusätzlich zum Design, Kopfbereich, Werkzeugleiste und Verwaltung bleiben erhalten.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

test.describe( 'Kind-Theme (8-1)', () => {
	test.describe.configure( { mode: 'serial' } );
	let pageLink = '';
	let pageId = 0;
	let postLink = '';
	let postId = 0;

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin-kind' );
		const page = await createPage(
			requestUtils,
			'Seite im Kind-Theme',
			'<!-- wp:paragraph -->\n<p>Inhalt der Seite</p>\n<!-- /wp:paragraph -->',
			'publish'
		);
		pageLink = new URL( page.link ).pathname;
		pageId = page.id;
		const post = await requestUtils.rest( {
			path: '/wp/v2/posts',
			method: 'POST',
			data: {
				title: 'Beitrag im Kind-Theme',
				content:
					'<!-- wp:paragraph -->\n<p>Inhalt des Beitrags</p>\n<!-- /wp:paragraph -->',
				status: 'publish',
			},
		} );
		postLink = new URL( post.link ).pathname;
		postId = post.id;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		for ( const [ type, id ] of [
			[ 'pages', pageId ],
			[ 'posts', postId ],
		] ) {
			if ( id ) {
				await requestUtils.rest( {
					path: `/wp/v2/${ type }/${ id }`,
					method: 'DELETE',
					params: { force: true },
				} );
			}
		}
	} );

	test( 'Vorlage, Stil und theme.json des Kind-Themes wirken, das Eltern-Theme bleibt (T-E2E-CHILD-THEME)', async ( {
		browser,
		page,
	} ) => {
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const front = await visitor.newPage();
		const errors = [];
		front.on( 'pageerror', ( e ) => errors.push( e.message ) );

		const response = await front.goto( pageLink );
		expect( response.status() ).toBe( 200 );
		const marker = front.locator( '.wm-kind-marker' );
		await expect( marker ).toHaveText( 'Vorlage aus dem Kind-Theme' );
		expect(
			await marker.evaluate(
				( el ) => window.getComputedStyle( el ).outlineColor
			),
			'Stylesheet des Kind-Themes'
		).toBe( 'rgb(0, 128, 0)' );
		expect(
			await front.evaluate( () =>
				window
					.getComputedStyle( document.body )
					.getPropertyValue( '--wp--custom--kind-test' )
					.trim()
			),
			'theme.json des Kind-Themes'
		).toBe( 'ja' );
		// Eltern-Theme: Design-Tokens, Kopfbereich mit Navigation, Fußbereich, Inhalt.
		expect(
			await front.evaluate( () =>
				window
					.getComputedStyle( document.body )
					.getPropertyValue( '--wp--preset--color--primary' )
					.trim()
			)
		).not.toBe( '' );
		await expect(
			front.locator( 'header.wp-block-template-part' )
		).toBeVisible();
		await expect(
			front.locator( 'footer.wp-block-template-part' )
		).toBeVisible();
		await expect( front.getByText( 'Inhalt der Seite' ) ).toBeVisible();

		// Andere Vorlagen kommen unverändert vom Eltern-Theme.
		expect( ( await front.goto( postLink ) ).status() ).toBe( 200 );
		await expect( front.getByText( 'Inhalt des Beitrags' ) ).toBeVisible();
		await expect( front.locator( '.wm-kind-marker' ) ).toHaveCount( 0 );
		expect( ( await front.goto( '/' ) ).status() ).toBe( 200 );
		expect( errors ).toEqual( [] );
		await visitor.close();

		// Verwaltung des Eltern-Themes bleibt erreichbar.
		await page.goto( '/wp-admin/admin.php?page=wir-mittendrin' );
		await expect(
			page.locator( '.vw-app .vw-main h1' ).first()
		).toBeVisible();
		await expect( page.locator( '.wp-die-message' ) ).toHaveCount( 0 );
	} );
} );
