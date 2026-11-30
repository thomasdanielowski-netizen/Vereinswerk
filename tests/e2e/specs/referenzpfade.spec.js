/**
 * Referenzpfade der Nutzertest-Runde 1 (OE-08, docs/tests/nutzertests/referenzpfade.md):
 * Die Wege existieren im Produkt, und die Soll-Schrittzahl stimmt. Jede Handlung der
 * Testperson zählt als ein Schritt (Klick, Auswahl, Texteingabe).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { group } = require( './helpers' );

/**
 * Zählt die Schritte eines Pfads.
 */
function counter() {
	const steps = [];
	return {
		steps,
		step: async ( label, action ) => {
			await action();
			steps.push( label );
		},
	};
}

test.describe( 'Referenzpfade (Soll-Schritte, Einsteigermodus)', () => {
	let front;
	let settings;

	test.beforeEach( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: { meta: { wir_mittendrin_mode: 'beginner' } },
		} );
		settings = await requestUtils.rest( { path: '/wp/v2/settings' } );
		front = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: {
				title: 'Startseite',
				status: 'publish',
				content:
					group( 'Willkommen' ) +
					group( 'Was wir gemeinsam tun' ) +
					group( 'Unser Verein in Zahlen' ) +
					'<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Ein Zitat</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote --></div><!-- /wp:group -->',
			},
		} );
		await requestUtils.rest( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: { show_on_front: 'page', page_on_front: front.id },
		} );
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: {
				show_on_front: settings.show_on_front,
				page_on_front: settings.page_on_front,
			},
		} );
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllPosts();
	} );

	async function openHomePage( page, step ) {
		await page.goto( '/wp-admin/' );
		await step( 'Wir-mittendrin', () =>
			page
				.locator( '#adminmenu' )
				.getByRole( 'link', { name: 'Wir-mittendrin', exact: true } )
				.click()
		);
		await step( 'Startseite bearbeiten', () =>
			page.getByRole( 'link', { name: 'Edit home page' } ).click()
		);
		await expect( page.locator( '.vw-structure' ) ).toBeVisible();
	}

	const section = ( page, text ) =>
		page.getByTestId( 'vw-structure-item' ).filter( { hasText: text } );

	test( 'T-USER-13 und T-USER-18: Abschnitt unter dem gewählten einfügen (6 bzw. 7 Schritte)', async ( {
		page,
	} ) => {
		const { steps, step } = counter();
		await openHomePage( page, step );
		await step( 'Abschnitt wählen', () =>
			section( page, 'Was wir gemeinsam tun' )
				.locator( '.vw-structure__preview' )
				.click()
		);
		await step( 'Abschnitt hinzufügen', () =>
			page.getByRole( 'button', { name: 'Add section' } ).click()
		);
		await step( 'Vorschau öffnen', () =>
			page
				.getByRole( 'button', { name: 'Preview “Four key figures”' } )
				.click()
		);
		await step( 'Diese Vorlage einfügen', () =>
			page.getByRole( 'button', { name: 'Insert this template' } ).click()
		);
		await expect(
			page.getByTestId( 'vw-structure-item' ).nth( 2 )
		).toContainText( /Four key figures|Vier Kennzahlen/ );
		await step( 'Speichern', () =>
			page
				.getByRole( 'region', { name: 'Editor top bar' } )
				.getByRole( 'button', { name: 'Save', exact: true } )
				.click()
		);
		await expect(
			page.locator( '.components-snackbar' ).first()
		).toBeVisible();
		// T-USER-18 mit Vorschau: 7 Schritte; T-USER-13 („Einfügen“ direkt): 6.
		expect( steps ).toHaveLength( 7 );
	} );

	test( 'T-USER-14 und T-USER-15: verschieben und ausblenden (4 + Positionen)', async ( {
		page,
	} ) => {
		const { steps, step } = counter();
		await openHomePage( page, step );
		await step( 'Nach oben', () =>
			section( page, 'Unser Verein in Zahlen' )
				.getByRole( 'button', { name: 'Move up' } )
				.click()
		);
		await step( 'Ausblenden', () =>
			section( page, 'Ein Zitat' )
				.getByRole( 'button', { name: 'Hide on the website' } )
				.click()
		);
		await step( 'Speichern', () =>
			page
				.getByRole( 'region', { name: 'Editor top bar' } )
				.getByRole( 'button', { name: 'Save', exact: true } )
				.click()
		);
		await expect(
			page.getByTestId( 'vw-structure-item' ).nth( 1 )
		).toContainText( 'Unser Verein in Zahlen' );
		expect( steps ).toHaveLength( 4 + 1 );
	} );

	test( 'T-USER-06: Beitrag über den Schnellstart bis zum Editor (7 von 11 Schritten)', async ( {
		page,
	} ) => {
		const { steps, step } = counter();
		await page.goto( '/wp-admin/' );
		await step( 'Wir-mittendrin', () =>
			page
				.locator( '#adminmenu' )
				.getByRole( 'link', { name: 'Wir-mittendrin', exact: true } )
				.click()
		);
		await step( 'Schnellstart', () =>
			page
				.getByRole( 'link', { name: 'Quick start', exact: true } )
				.click()
		);
		await step( 'Beitrag schreiben', () =>
			page.getByRole( 'link', { name: /Write a post/ } ).click()
		);
		await step( 'Titel', () =>
			page.getByLabel( 'Title of the post' ).fill( 'Sommerfest' )
		);
		await step( 'Weiter', () =>
			page.getByRole( 'button', { name: 'Next' } ).click()
		);
		await step( 'Weiter', () =>
			page.getByRole( 'button', { name: 'Next' } ).click()
		);
		await step( 'Entwurf anlegen und öffnen', () =>
			page
				.getByRole( 'button', { name: 'Create draft and open' } )
				.click()
		);
		await page.waitForURL( /post\.php/ );
		// Danach: Einführung schließen, Text schreiben, „Veröffentlichen“, bestätigen = 4.
		expect( steps ).toHaveLength( 7 );
	} );

	test( 'T-USER-11: frühere Version über den Seitenaufbau (5 Schritte bis zur Versionsansicht)', async ( {
		page,
		requestUtils,
	} ) => {
		await requestUtils.rest( {
			path: `/wp/v2/pages/${ front.id }`,
			method: 'POST',
			data: { title: 'Über uns', content: group( 'Geänderter Text' ) },
		} );
		const { steps, step } = counter();
		await page.goto( '/wp-admin/' );
		await step( 'Wir-mittendrin', () =>
			page
				.locator( '#adminmenu' )
				.getByRole( 'link', { name: 'Wir-mittendrin', exact: true } )
				.click()
		);
		await step( 'Inhalte pflegen', () =>
			page
				.locator( '.vw-nav' )
				.getByRole( 'link', { name: 'Manage content' } )
				.click()
		);
		await step( 'Seiten', () =>
			page
				.locator( '.vw-link-tile' )
				.filter( { hasText: 'Pages' } )
				.click()
		);
		await step( 'Über uns', () =>
			page.locator( 'a.row-title', { hasText: 'Über uns' } ).click()
		);
		await step( 'Eine frühere Version wiederherstellen', () =>
			page
				.getByRole( 'link', { name: 'Restore an earlier version' } )
				.click()
		);
		await page.waitForURL( /revision\.php/ );
		await expect(
			page.getByRole( 'button', {
				name: /Restore This Revision|Restore This Autosave/,
			} )
		).toBeVisible();
		// Danach: frühere Version wählen, „Diese Revision wiederherstellen“ = 2.
		expect( steps ).toHaveLength( 5 );
	} );
} );
