/**
 * T-E2E-PRE-PUBLISH-CHECKS, T-E2E-INHERITANCE, T-E2E-WHERE-VISIBLE (Sprung zur Stelle),
 * T-E2E-DRAFT-CONFLICT (Q1.05, Hinweis im Website-Editor), T-E2E-REVISIONS (Einstieg) – Phase 4b-2.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

const PLACEHOLDER =
	'/wp-content/themes/wir-mittendrin/assets/images/vorlagen/garten.jpg';

test.describe( 'Editor-Hilfen', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
	} );

	test( 'Prüfungen vor dem Veröffentlichen zeigen Hinweise und führen zur Stelle', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		const created = await createPage(
			requestUtils,
			'Prüfseite',
			'<!-- wp:heading --><h2 class="wp-block-heading">Über uns</h2><!-- /wp:heading -->' +
				'<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Zu tief</h4><!-- /wp:heading -->' +
				`<!-- wp:image --><figure class="wp-block-image"><img src="${ PLACEHOLDER }" alt=""/></figure><!-- /wp:image -->` +
				'<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Mehr</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
		);
		await admin.visitAdminPage(
			'post.php',
			`post=${ created.id }&action=edit`
		);
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
		await page
			.getByRole( 'region', { name: 'Editor top bar' } )
			.getByRole( 'button', { name: 'Publish', exact: true } )
			.click();
		const panel = page.locator( '.vw-prepublish' );
		await expect( panel ).toContainText( 'An image has no description' );
		await expect( panel ).toContainText(
			'A placeholder image from a template has not been replaced yet.'
		);
		await expect( panel ).toContainText( 'from H2 to H4' );
		await expect( panel ).toContainText( 'does not lead anywhere yet' );
		// Nichts wird blockiert: Veröffentlichen bleibt möglich.
		await expect(
			page
				.getByRole( 'region', { name: 'Editor publish' } )
				.getByRole( 'button', { name: 'Publish', exact: true } )
		).toBeEnabled();
		await panel.getByRole( 'button', { name: 'Show' } ).nth( 2 ).click();
		await expect(
			editor.canvas
				.locator( '.wp-block-heading.is-selected, h4.is-selected' )
				.first()
		).toBeVisible();
	} );

	test( 'Boxen führt zum Element mit eigener Gestaltung; das Panel zeigt die Verwendung', async ( {
		page,
		requestUtils,
		editor,
	} ) => {
		await createPage(
			requestUtils,
			'Karten mit eigener Farbe',
			'<!-- wp:group {"className":"is-style-karte","backgroundColor":"accent","layout":{"type":"constrained"}} --><div class="wp-block-group is-style-karte has-accent-background-color has-background"><!-- wp:paragraph --><p>Karte</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			'publish'
		);
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/boxen'
		);
		await page
			.getByRole( 'row' )
			.filter( { hasText: 'Karten mit eigener Farbe' } )
			.getByRole( 'link', { name: 'Open page' } )
			.click();
		await page.waitForURL( /vw_panel=gestaltung|post\.php/ );
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
		const panel = page.locator( '.vw-inheritance' );
		await expect( panel ).toBeVisible();
		await expect( panel ).toContainText( 'Individual' );
		await expect( panel.locator( '.vw-inheritance__usage' ) ).toContainText(
			'Elements with this style'
		);
	} );

	test( 'Website-Editor weist auf einen offenen Wir-mittendrin-Entwurf hin (Q1.05)', async ( {
		page,
		requestUtils,
	} ) => {
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs/draft',
			method: 'PATCH',
			data: { changes: { 'styles.color.background': '#fefefe' } },
		} );
		try {
			await page.goto( '/wp-admin/site-editor.php' );
			await expect(
				page.locator( '.components-snackbar' ).filter( {
					hasText: 'There are unpublished changes in Wir-mittendrin.',
				} )
			).toBeVisible( { timeout: 20000 } );
		} finally {
			await requestUtils.rest( {
				path: '/wir-mittendrin/v1/designs/draft',
				method: 'DELETE',
			} );
		}
	} );

	test( 'Seitenaufbau bietet den Weg zu früheren Versionen an', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		const created = await createPage(
			requestUtils,
			'Versionen',
			'<!-- wp:paragraph --><p>Eins</p><!-- /wp:paragraph -->'
		);
		await requestUtils.rest( {
			path: `/wp/v2/pages/${ created.id }`,
			method: 'POST',
			data: {
				content:
					'<!-- wp:paragraph --><p>Zwei</p><!-- /wp:paragraph -->',
			},
		} );
		await admin.visitAdminPage(
			'post.php',
			`post=${ created.id }&action=edit&vw_panel=seitenaufbau`
		);
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
		const link = page.getByRole( 'link', {
			name: 'Restore an earlier version',
		} );
		await expect( link ).toBeVisible();
		await expect( link ).toHaveAttribute(
			'href',
			/revision\.php\?revision=\d+/
		);
	} );
} );

test.describe( 'Layoutschutz im Einsteigermodus (A06.10)', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
	} );

	test( 'Abschnitte sind nur inhaltlich bearbeitbar, ohne Datenänderung; abschaltbar', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: { meta: { wir_mittendrin_mode: 'beginner' } },
		} );
		const created = await createPage(
			requestUtils,
			'Schutz',
			'<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Text</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
		);
		await admin.visitAdminPage(
			'post.php',
			`post=${ created.id }&action=edit&vw_panel=seitenaufbau`
		);
		// Ausgangszustand: gemerkte Einstellung auf den Standard (an) – ein abgebrochener
		// früherer Lauf kann „aus“ hinterlassen haben.
		await page.evaluate( () =>
			window.wp.data
				.dispatch( 'core/preferences' )
				.set( 'wir-mittendrin', 'protectLayout', true )
		);
		const mode = () =>
			page.evaluate( () => {
				const store = window.wp.data.select( 'core/block-editor' );
				return store.getBlockEditingMode( store.getBlockOrder()[ 0 ] );
			} );
		await expect.poll( mode ).toBe( 'contentOnly' );
		const protect = page.getByLabel( 'Protect the layout of sections' );
		await expect( protect ).toBeChecked();
		await protect.uncheck();
		await expect.poll( mode ).toBe( 'default' );
		await protect.check();
		await expect.poll( mode ).toBe( 'contentOnly' );
		// Schutz an/aus ändert den Inhalt nicht: der Beitrag gilt weiter als unverändert.
		const dirty = await page.evaluate( () =>
			window.wp.data.select( 'core/editor' ).isEditedPostDirty()
		);
		expect( dirty ).toBe( false );
		const content = await page.evaluate( () =>
			window.wp.data.select( 'core/editor' ).getEditedPostContent()
		);
		expect( content ).not.toContain( 'templateLock' );

		// Die gemerkte Einstellung gilt nur im Einsteigermodus: im Expertenmodus kein Schutz.
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: { meta: { wir_mittendrin_mode: 'expert' } },
		} );
		await admin.visitAdminPage(
			'post.php',
			`post=${ created.id }&action=edit&vw_panel=seitenaufbau`
		);
		await expect
			.poll( () =>
				page.evaluate(
					() =>
						window.wp.data
							.select( 'core/block-editor' )
							.getBlockOrder().length
				)
			)
			.toBe( 1 );
		expect( await mode() ).toBe( 'default' );
		await expect(
			page.getByLabel( 'Protect the layout of sections' )
		).toHaveCount( 0 );
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: { meta: { wir_mittendrin_mode: 'beginner' } },
		} );
	} );
} );
