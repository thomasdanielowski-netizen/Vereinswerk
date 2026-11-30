/**
 * T-E2E-QUICKSTART (Phase 4b-2, A07.20–30): vier Abläufe in 2–4 Schritten, jeder endet in
 * einem Entwurf (bzw. im Menü) und öffnet den Editor mit dem Seitenaufbau.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

test.describe( 'Schnellstart', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllPosts();
	} );

	test( 'Auswahl zeigt zehn Abläufe (fünf, drei für die Inhaltsmodule, Kontakt- und Spendenseite)', async ( {
		page,
	} ) => {
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart'
		);
		await expect( page.locator( '.vw-quickstart li' ) ).toHaveCount( 10 );
		await expect(
			page.getByRole( 'link', { name: /My first funded project/ } )
		).toBeVisible();
		await expect(
			page.getByRole( 'link', { name: /My contact page/ } )
		).toBeVisible();
		await expect( page.locator( '.vw-layout' ) ).toHaveCount( 0 );
	} );

	test( 'Unterseite mit Vorlage: drei Schritte bis zum Editor', async ( {
		page,
		requestUtils,
	} ) => {
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/seite'
		);
		await expect( page.getByText( 'Step 1 of 3' ) ).toBeVisible();
		await expect(
			page.getByRole( 'button', { name: 'Next' } )
		).toBeDisabled();
		await page.getByLabel( 'Title of the page' ).fill( 'Mitglied werden' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await expect( page.getByText( 'Three cards with image' ) ).toHaveCount(
			0
		);
		await page
			.getByText( 'Page: Become a member', { exact: true } )
			.click();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page.getByLabel( 'Add the page to the menu' ).uncheck();
		await page
			.getByRole( 'button', { name: 'Create draft and open' } )
			.click();
		await page.waitForURL( /post\.php\?post=\d+/ );
		const id = Number( new URL( page.url() ).searchParams.get( 'post' ) );
		const created = await requestUtils.rest( {
			path: `/wp/v2/pages/${ id }`,
			params: { context: 'edit' },
		} );
		expect( created.status ).toBe( 'draft' );
		// Verweise sind aufgelöst: die Seite enthält die Abschnitte selbst.
		expect( created.content.raw ).toContain( 'wm-checklist' );
		expect( created.content.raw ).not.toContain( 'wp:pattern ' );
		expect( created.template ).toBe( '' );
		await expect( page.locator( '.vw-structure' ) ).toBeVisible();
		await expect(
			page.locator( '.vw-structure__label' ).first()
		).toHaveText( /Page introduction|Seiteneinstieg/ );
	} );

	test( 'Landingpage bringt das Template „Seite ohne Titel“ mit (A09.27)', async ( {
		page,
		requestUtils,
	} ) => {
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/seite/seite-landingpage'
		);
		await page.getByLabel( 'Title of the page' ).fill( 'Sommeraktion' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await expect(
			page.getByRole( 'radio', { name: /Page: Landing page/ } )
		).toBeChecked();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page.getByLabel( 'Add the page to the menu' ).uncheck();
		await page
			.getByRole( 'button', { name: 'Create draft and open' } )
			.click();
		await page.waitForURL( /post\.php\?post=\d+/ );
		const id = Number( new URL( page.url() ).searchParams.get( 'post' ) );
		const created = await requestUtils.rest( {
			path: `/wp/v2/pages/${ id }`,
			params: { context: 'edit' },
		} );
		expect( created.template ).toBe( 'page-ohne-titel' );
		expect( created.content.raw ).toMatch( /<h1[ >]/ );
	} );

	test( 'Beitrag mit Kategorie in drei Schritten', async ( {
		page,
		requestUtils,
	} ) => {
		await requestUtils
			.rest( {
				path: '/wp/v2/categories',
				method: 'POST',
				data: { name: 'Feste' },
			} )
			.catch( () => {} );
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/beitrag'
		);
		await page.getByLabel( 'Title of the post' ).fill( 'Sommerfest' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page
			.getByRole( 'combobox', { name: 'Category' } )
			.selectOption( { label: 'Feste' } );
		await page
			.getByRole( 'button', { name: 'Create draft and open' } )
			.click();
		await page.waitForURL( /post\.php\?post=\d+/ );
		const id = Number( new URL( page.url() ).searchParams.get( 'post' ) );
		const post = await requestUtils.rest( {
			path: `/wp/v2/posts/${ id }`,
			params: { context: 'edit' },
		} );
		expect( post.status ).toBe( 'draft' );
		expect( post.categories ).toHaveLength( 1 );
	} );

	test( 'Startseite als Entwurf; erst das Veröffentlichen macht sie zur Startseite', async ( {
		page,
		requestUtils,
	} ) => {
		const before = await requestUtils.rest( { path: '/wp/v2/settings' } );
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/startseite'
		);
		await page.getByText( 'Home page: compact' ).click();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await expect(
			page.getByText(
				'As soon as you publish the page, it becomes the home page',
				{ exact: false }
			)
		).toBeVisible();
		await page
			.getByRole( 'button', { name: 'Create draft and open' } )
			.click();
		await page.waitForURL( /post\.php\?post=\d+/ );
		const id = Number( new URL( page.url() ).searchParams.get( 'post' ) );
		const settings = await requestUtils.rest( { path: '/wp/v2/settings' } );
		expect( settings.show_on_front ).toBe( before.show_on_front );
		await requestUtils.rest( {
			path: `/wp/v2/pages/${ id }`,
			method: 'POST',
			data: { status: 'publish' },
		} );
		const after = await requestUtils.rest( { path: '/wp/v2/settings' } );
		expect( after.show_on_front ).toBe( 'page' );
		expect( after.page_on_front ).toBe( id );
		await requestUtils.rest( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: {
				show_on_front: before.show_on_front,
				page_on_front: before.page_on_front,
			},
		} );
	} );

	test( 'Navigation: Seiten wählen, ordnen, ans Menü anhängen', async ( {
		page,
		requestUtils,
	} ) => {
		const menus = await requestUtils.rest( {
			path: '/wp/v2/navigation',
			params: {
				context: 'edit',
				per_page: 1,
				orderby: 'date',
				order: 'desc',
			},
		} );
		const original = menus[ 0 ];
		const a = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: { title: 'Erste Testseite', status: 'publish' },
		} );
		const b = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: { title: 'Zweite Testseite', status: 'publish' },
		} );
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/navigation'
		);
		await page.getByLabel( 'Erste Testseite' ).check();
		await page.getByLabel( 'Zweite Testseite' ).check();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page
			.getByRole( 'button', { name: 'Move “Zweite Testseite” up' } )
			.click();
		await expect( page.locator( '.vw-order li span' ) ).toHaveText( [
			'Zweite Testseite',
			'Erste Testseite',
		] );
		await page.getByRole( 'button', { name: 'Save menu' } ).click();
		await expect( page.getByText( 'The menu was saved.' ) ).toBeVisible();
		const now = await requestUtils.rest( {
			path: '/wp/v2/navigation',
			params: {
				context: 'edit',
				per_page: 1,
				orderby: 'date',
				order: 'desc',
			},
		} );
		const content = now[ 0 ].content.raw;
		expect( content.indexOf( `"id":${ b.id }` ) ).toBeLessThan(
			content.indexOf( `"id":${ a.id }` )
		);
		if ( original ) {
			await requestUtils.rest( {
				path: `/wp/v2/navigation/${ original.id }`,
				method: 'POST',
				data: { content: original.content.raw },
			} );
		} else {
			await requestUtils.rest( {
				path: `/wp/v2/navigation/${ now[ 0 ].id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );
} );
