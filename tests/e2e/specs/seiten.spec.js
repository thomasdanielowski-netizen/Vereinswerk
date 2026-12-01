/**
 * Phase 5b – Seiten, Blog, Downloads, Restpunkte. Test-IDs laut Testkatalog:
 * T-E2E-PATTERNS-INSERT (Seitenvorlage über die Bibliothek), T-E2E-POSTS (Darstellung der
 * Beitragsübersicht, Autor, ähnliche Beiträge), T-E2E-DOWNLOADS (Angaben aus der Mediathek,
 * Ein-/Ausblenden, ohne Plugin Linkliste), T-E2E-NAV-MOBILE (Tastatur, Untermenüs, Escape,
 * Fokus, seitlich; in allen drei Engines), T-E2E-FOOTER (Elemente), T-E2E-LOCKING (Redakteur im
 * Einsteigermodus), T-E2E-MODE-SWITCH und T-E2E-BEGINNER-EDITOR (Bereich „Erweitert“,
 * Schieberegler mit Zahlenfeld).
 */
const path = require( 'node:path' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage, setMode } = require( './helpers' );
const {
	ensureUser,
	loginAs,
	openApp,
	resetSection,
} = require( './admin-helpers' );

const FILES = path.join( __dirname, '../../fixtures/files' );

/**
 * Werte eines Bereichs veröffentlichen.
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {string} section      Bereich.
 * @param {Object} values       Werte.
 */
async function publish( requestUtils, section, values ) {
	const state = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }`,
	} );
	const draft = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }`,
		method: 'PATCH',
		headers: { 'If-Match': `"${ state.etag }"` },
		data: { values },
	} );
	await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }/publish`,
		method: 'POST',
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

/**
 * Menü mit Untermenü anlegen (Navigationsblock nutzt das neueste Menü).
 *
 * @param {Object} requestUtils RequestUtils.
 */
async function menuWithSubmenu( requestUtils ) {
	return requestUtils.rest( {
		path: '/wp/v2/navigation',
		method: 'POST',
		data: {
			title: 'Testmenü 5b',
			status: 'publish',
			content:
				'<!-- wp:navigation-link {"label":"Start","url":"/"} /--><!-- wp:navigation-submenu {"label":"Über uns","url":"/ueber-uns/"} --><!-- wp:navigation-link {"label":"Vorstand","url":"/vorstand/"} /--><!-- wp:navigation-link {"label":"Geschichte","url":"/geschichte/"} /--><!-- /wp:navigation-submenu --><!-- wp:navigation-link {"label":"Kontakt","url":"/kontakt/"} /-->',
		},
	} );
}

test.describe( 'Seiten und Blog (Phase 5b)', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllPosts();
		await resetSection( requestUtils, 'layout' );
		await setMode( requestUtils, 'beginner' );
	} );

	test( 'Seitenvorlage über die Bibliothek einfügen (T-E2E-PATTERNS-INSERT)', async ( {
		admin,
		editor,
		page,
	} ) => {
		await admin.createNewPost( {
			postType: 'page',
			title: 'Mitglied werden',
		} );
		await page.getByRole( 'button', { name: 'Add section' } ).click();
		const dialog = page.getByRole( 'dialog', { name: 'Add section' } );
		await dialog
			.getByRole( 'searchbox', { name: 'Search templates' } )
			.fill( 'Become a member' );
		// Übersicht mit statischem Vorschaubild (Phase 5b, A09.02).
		await expect(
			dialog.locator( '.vw-library__thumb.is-static img' ).first()
		).toBeVisible();
		await dialog
			.getByRole( 'button', { name: 'Preview “Page: Become a member”' } )
			.click();
		await dialog
			.getByRole( 'button', { name: 'Insert this template' } )
			.click();
		await expect( dialog ).toBeHidden();
		await expect
			.poll( async () => ( await editor.getBlocks() ).length )
			.toBeGreaterThan( 3 );
		const blocks = await editor.getBlocks();
		const names = JSON.stringify( blocks );
		expect( names ).toContain( 'wm-checklist' );
		expect( names ).not.toContain( 'core/pattern' );
	} );

	test( 'Beitragsübersicht: Liste wählen, Autor und ähnliche Beiträge (T-E2E-POSTS)', async ( {
		page,
		requestUtils,
		browser,
	} ) => {
		const cat = await requestUtils.rest( {
			path: '/wp/v2/categories',
			method: 'POST',
			data: { name: `Projekte ${ Date.now() }` },
		} );
		const posts = [];
		for ( const title of [ 'Gartenfest', 'Kochkurs', 'Spendenlauf' ] ) {
			posts.push(
				await requestUtils.createPost( {
					title,
					status: 'publish',
					content:
						'<!-- wp:paragraph --><p>Text.</p><!-- /wp:paragraph -->',
					categories: [ cat.id ],
				} )
			);
		}
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/beitraege'
		);
		await page
			.getByLabel( 'Layout of the post overview' )
			.selectOption( 'liste' );
		await page.getByLabel( 'Show the author of a post' ).check();
		await expect( page.getByText( 'Saving draft …' ) ).toBeHidden( {
			timeout: 10_000,
		} );
		await page.getByRole( 'button', { name: 'Publish' } ).first().click();
		await page
			.getByRole( 'dialog', { name: 'Publish all changes?' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect
			.poll(
				async () =>
					(
						await requestUtils.rest( {
							path: '/wir-mittendrin/v1/settings/layout',
						} )
					).published.blog_layout
			)
			.toBe( 'liste' );

		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const front = await visitor.newPage();
		await front.goto( new URL( cat.link ).pathname );
		await expect( front.locator( 'body' ) ).toHaveClass( /vw-blog-liste/ );
		await expect(
			front.locator( '.vw-overview .wp-block-post' )
		).toHaveCount( 3 );
		await front.goto( new URL( posts[ 0 ].link ).pathname );
		await expect( front.locator( '.vw-post-author' ) ).toBeVisible();
		await expect(
			front.locator( '.vw-related-posts .wp-block-post' )
		).toHaveCount( 2 );
		await expect( front.locator( 'nav.vw-post-nav' ) ).toHaveAttribute(
			'aria-label',
			/.+/
		);
		await visitor.close();
	} );

	test( 'Downloads: Angaben aus der Mediathek, einzeln abschaltbar (T-E2E-DOWNLOADS)', async ( {
		requestUtils,
		browser,
	} ) => {
		const media = await requestUtils.uploadMedia(
			path.join( FILES, 'satzung.pdf' )
		);
		await requestUtils.rest( {
			path: `/wp/v2/media/${ media.id }`,
			method: 'POST',
			data: { title: 'Satzung', description: 'Fassung vom März 2026' },
		} );
		const block = ( attrs ) =>
			`<!-- wp:wir-mittendrin/downloads ${ JSON.stringify( {
				files: [
					{ id: media.id, url: media.source_url, title: 'Satzung' },
				],
				...attrs,
			} ) } --><div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list"><li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="${ media.source_url }">Satzung</a></li></ul></div><!-- /wp:wir-mittendrin/downloads -->`;
		const full = await createPage(
			requestUtils,
			'Downloads',
			block( {} ),
			'publish'
		);
		const reduced = await createPage(
			requestUtils,
			'Downloads knapp',
			block( {
				showSize: false,
				showDescription: false,
				showButton: false,
			} ),
			'publish'
		);
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await visitor.newPage();
		await page.goto( new URL( full.link ).pathname );
		const item = page.locator( '.wp-block-wir-mittendrin-downloads__item' );
		await expect( item ).toContainText( 'PDF' );
		await expect( item ).toContainText( 'Fassung vom März 2026' );
		const button = item.getByRole( 'link', { name: /Satzung \(PDF/ } );
		await expect( button ).toHaveText( /.+/ );
		await expect( button ).toHaveAttribute( 'download', '' );
		await page.goto( new URL( reduced.link ).pathname );
		await expect( item ).not.toContainText( 'Fassung' );
		await expect(
			item.getByRole( 'link', { name: 'Satzung' } )
		).toBeVisible();
		await visitor.close();
	} );

	test( 'Fußbereich: Elemente ein- und ausblenden (T-E2E-FOOTER)', async ( {
		requestUtils,
		browser,
	} ) => {
		await publish( requestUtils, 'organization', {
			opening_hours: 'Di und Do 15–18 Uhr',
		} );
		await publish( requestUtils, 'layout', {
			footer_show_hours: true,
			footer_show_copyright: false,
		} );
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await visitor.newPage();
		await page.goto( '/' );
		const footer = page.locator( 'footer.wp-block-template-part' );
		await expect( footer.locator( '.vw-footer-hours' ) ).toContainText(
			'Di und Do 15–18 Uhr'
		);
		await expect( footer.locator( '.vw-bound-copyright' ) ).toBeHidden();
		await visitor.close();
		await publish( requestUtils, 'organization', { opening_hours: '' } );
	} );

	test( 'Fußbereich: Impressum-Link automatisch und gewählt (A16.15)', async ( {
		requestUtils,
		browser,
		page,
	} ) => {
		const imprint = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: { title: 'Impressum', slug: 'impressum', status: 'publish' },
		} );
		const other = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: {
				title: 'Rechtliche Angaben',
				slug: 'rechtliche-angaben',
				status: 'publish',
			},
		} );
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const front = await visitor.newPage();
		const link = front
			.locator( 'footer.wp-block-template-part' )
			.locator( '.vw-bound-imprint_link a' );
		try {
			// Automatisch: die Seite /impressum/, vor der Datenschutzerklärung.
			await front.goto( '/' );
			await expect( link ).toHaveText( 'Impressum' );
			await expect( link ).toHaveAttribute(
				'href',
				new RegExp( '/impressum/$' )
			);

			// In den Vereinsdaten eine andere Seite wählen und veröffentlichen.
			await openApp( page, '/verwalten/vereinsdaten' );
			await page
				.getByLabel( 'Legal notice page' )
				.selectOption( String( other.id ) );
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
			await front.goto( '/' );
			await expect( link ).toHaveAttribute(
				'href',
				new RegExp( '/rechtliche-angaben/$' )
			);

			// Schalter „Rechtliche Links“ blendet beide aus.
			await publish( requestUtils, 'layout', {
				footer_show_legal: false,
			} );
			await front.goto( '/' );
			await expect( link ).toBeHidden();
		} finally {
			await visitor.close();
			await publish( requestUtils, 'layout', {
				footer_show_legal: true,
			} );
			await publish( requestUtils, 'organization', { imprint_page: 0 } );
			for ( const id of [ imprint.id, other.id ] ) {
				await requestUtils.rest( {
					path: `/wp/v2/pages/${ id }`,
					method: 'DELETE',
					params: { force: true },
				} );
			}
		}
	} );

	test( 'Einsteigermodus: „Erweitert“ ausgeblendet, Schieberegler mit Zahlenfeld (A06.17, A05.38)', async ( {
		admin,
		editor,
		page,
	} ) => {
		await admin.createNewPost( { postType: 'page', title: 'Erweitert' } );
		await editor.insertBlock( { name: 'core/paragraph' } );
		await editor.openDocumentSettingsSidebar();
		await expect(
			page.locator( '.block-editor-block-inspector__advanced' )
		).toBeHidden();

		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/bewegung'
		);
		const field = page.getByRole( 'spinbutton', {
			name: 'Milliseconds per slide',
		} );
		await expect( field ).toBeVisible();
		await expect(
			page.getByRole( 'slider', { name: 'Milliseconds per slide' } )
		).toBeVisible();
	} );

	test( 'Redakteur im Einsteigermodus: Layoutschutz nicht abschaltbar (T-E2E-LOCKING)', async ( {
		requestUtils,
		browser,
	} ) => {
		await ensureUser( requestUtils, 'redaktion5b', 'editor' );
		const page5b = await createPage(
			requestUtils,
			'Geschützt',
			'<!-- wp:group {"metadata":{"name":"Abschnitt"},"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Text</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
		);
		const { context, page } = await loginAs( browser, 'redaktion5b' );
		await page.goto(
			`/wp-admin/post.php?post=${ page5b.id }&action=edit&vw_panel=seitenaufbau`
		);
		await expect( page.locator( '.vw-structure' ) ).toBeVisible();
		await expect( page.locator( '.vw-structure__protect' ) ).toHaveCount(
			0
		);
		const mode = await page.evaluate( () => {
			const store = window.wp.data.select( 'core/block-editor' );
			const id = store.getBlockOrder()[ 0 ];
			return store.getBlockEditingMode( id );
		} );
		expect( mode ).toBe( 'contentOnly' );
		await context.close();
	} );
} );

test.describe( 'Mobile Navigation (T-E2E-NAV-MOBILE)', () => {
	let menu;
	test.beforeAll( async ( { requestUtils } ) => {
		menu = await menuWithSubmenu( requestUtils );
	} );
	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: `/wp/v2/navigation/${ menu.id }`,
			method: 'DELETE',
			params: { force: true },
		} );
		await resetSection( requestUtils, 'layout' );
	} );

	test( 'Computer: Untermenü per Tastatur, Escape schließt, Fokus zurück (T-A11Y-NAV)', async ( {
		browser,
	} ) => {
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
			viewport: { width: 1440, height: 900 },
		} );
		const page = await visitor.newPage();
		await page.goto( '/' );
		// Benannte Menüs (Befund 8-1: vorher ohne Namen bzw. „ 2“).
		await expect(
			page.locator( 'header nav.vw-main-nav' )
		).toHaveAccessibleName( /^(Main menu|Hauptmenü)$/ );
		await expect(
			page.locator( 'footer nav.vw-footer-nav' )
		).toHaveAccessibleName( /^(Footer menu|Menü im Fußbereich)$/ );
		const toggle = page
			.locator( 'header .wp-block-navigation-submenu__toggle' )
			.first();
		await expect( toggle ).toBeVisible();
		await expect( toggle ).toHaveAttribute( 'aria-expanded', 'false' );
		const sub = page.getByRole( 'link', { name: 'Vorstand' } ).first();
		// Per Tab erreichbar (keine Maus): vom Seitenanfang bis zum Schalter.
		let reached = false;
		for ( let i = 0; i < 40 && ! reached; i++ ) {
			await page.keyboard.press( 'Tab' );
			reached = await toggle.evaluate(
				( el ) => el === el.ownerDocument.activeElement
			);
		}
		expect( reached, 'Untermenü-Schalter per Tab erreichbar' ).toBe( true );
		await page.keyboard.press( 'Enter' );
		await expect( toggle ).toHaveAttribute( 'aria-expanded', 'true' );
		await expect( sub ).toBeVisible();
		// Erst nach dem Einblenden (Übergang des Untermenüs) ist der Link per Tab erreichbar.
		await expect
			.poll( () =>
				sub.evaluate(
					( el ) =>
						window.getComputedStyle(
							el.closest(
								'.wp-block-navigation__submenu-container'
							)
						).opacity
				)
			)
			.toBe( '1' );
		await page.keyboard.press( 'Tab' );
		await expect( sub ).toBeFocused();
		await page.keyboard.press( 'Escape' );
		await expect( toggle ).toHaveAttribute( 'aria-expanded', 'false' );
		await expect( toggle ).toBeFocused();
		await expect( sub ).toBeHidden();
		await visitor.close();
	} );

	for ( const style of [ '', 'seitlich' ] ) {
		test( `Tastatur, Untermenü, Escape und Fokus (${ style || 'vollflächig' })`, async ( {
			requestUtils,
			browser,
		} ) => {
			await publish( requestUtils, 'layout', { mobile_nav: style } );
			const visitor = await browser.newContext( {
				storageState: { cookies: [], origins: [] },
				viewport: { width: 390, height: 800 },
			} );
			const page = await visitor.newPage();
			await page.goto( '/' );
			const open = page
				.locator(
					'header .wp-block-navigation__responsive-container-open'
				)
				.first();
			await open.focus();
			await page.keyboard.press( 'Enter' );
			const dialog = page.locator( '.is-menu-open [role="dialog"]' );
			await expect( dialog ).toBeVisible();
			const toggle = page
				.locator( '.is-menu-open .vw-subnav-toggle' )
				.first();
			await expect( toggle ).toHaveAttribute( 'aria-expanded', 'false' );
			await expect(
				page.getByRole( 'link', { name: 'Vorstand' } )
			).toBeHidden();
			await toggle.focus();
			await page.keyboard.press( 'Enter' );
			await expect( toggle ).toHaveAttribute( 'aria-expanded', 'true' );
			await expect(
				page.getByRole( 'link', { name: 'Vorstand' } )
			).toBeVisible();
			const box = await toggle.boundingBox();
			expect( Math.round( box.width ) ).toBeGreaterThanOrEqual( 44 );
			expect( Math.round( box.height ) ).toBeGreaterThanOrEqual( 44 );
			expect(
				await page.evaluate(
					() =>
						document.documentElement.scrollWidth - window.innerWidth
				)
			).toBe( 0 );
			if ( style === 'seitlich' ) {
				const panel = await page
					.locator( '.is-menu-open' )
					.boundingBox();
				expect( panel.width ).toBeLessThan( 390 );
			}
			await page.keyboard.press( 'Escape' );
			await expect( page.locator( '.is-menu-open' ) ).toHaveCount( 0 );
			await expect( open ).toBeFocused();
			await visitor.close();
		} );
	}
} );
