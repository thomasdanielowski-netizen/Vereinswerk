/**
 * T-E2E-PLUGIN-NO-THEME (Paket 8-1, A03.28–A03.29, A44.08): Das Plugin funktioniert mit einem
 * fremden Block-Theme (Twenty Twenty-Five), emuliert.
 *
 * Geprüft als Besucher: Slider (weiterschalten), Spendenbox und Veranstaltungskalender (Monat
 * wechseln) werden ausgegeben und bedient; Projekt- und Termin-
 * Übersicht sowie Einzelseiten haben Vorlagen und zeigen die Angaben; keine JavaScript-Fehler.
 * Angemeldet: eigenes Menü „Wir-mittendrin Core“ mit den Inhaltstypen.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

const SLIDER =
	'<!-- wp:wir-mittendrin/slider {"label":"Bilder vom Fest"} --><div class="wp-block-wir-mittendrin-slider is-type-images"><div class="wp-block-wir-mittendrin-slider__track">' +
	[ 1, 2, 3 ]
		.map(
			( i ) =>
				`<!-- wp:wir-mittendrin/slide --><div class="wp-block-wir-mittendrin-slide"><!-- wp:paragraph --><p>Folie ${ i }</p><!-- /wp:paragraph --></div><!-- /wp:wir-mittendrin/slide -->`
		)
		.join( '' ) +
	'</div></div><!-- /wp:wir-mittendrin/slider -->';

const CONTENT = [
	SLIDER,
	'<!-- wp:wir-mittendrin/donation {"purpose":"Spende Schulhof","amounts":"25, 50"} /-->',
	'<!-- wp:wir-mittendrin/event-calendar /-->',
].join( '\n\n' );

test.describe( 'Plugin mit fremdem Theme (8-1)', () => {
	test.describe.configure( { mode: 'serial' } );
	const created = [];
	let link = '';

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'twentytwentyfive' );
		const page = await createPage(
			requestUtils,
			'Plugin mit fremdem Theme',
			CONTENT,
			'publish'
		);
		created.push( [ 'pages', page.id ] );
		link = new URL( page.link ).pathname;
		const project = await requestUtils.rest( {
			path: '/wp/v2/vw_project',
			method: 'POST',
			data: {
				title: 'Projekt im fremden Theme',
				status: 'publish',
				content:
					'<!-- wp:paragraph -->\n<p>Beschreibung des Projekts</p>\n<!-- /wp:paragraph -->',
			},
		} );
		created.push( [ 'vw_project', project.id ] );
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		for ( const [ type, id ] of created ) {
			await requestUtils.rest( {
				path: `/wp/v2/${ type }/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	test( 'Blöcke, Module und Vorlagen unter Twenty Twenty-Five (T-E2E-PLUGIN-NO-THEME)', async ( {
		browser,
		page,
		requestUtils,
	} ) => {
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const front = await visitor.newPage();
		const errors = [];
		front.on( 'pageerror', ( e ) => errors.push( e.message ) );
		expect( ( await front.goto( link ) ).status() ).toBe( 200 );

		// Slider: weiterschalten.
		const slider = front.locator( '.wp-block-wir-mittendrin-slider' );
		await expect( slider ).toBeVisible();
		await slider
			.getByRole( 'button', { name: /next|weiter|nächste/i } )
			.click();
		await expect(
			slider.locator( '.wp-block-wir-mittendrin-slide' ).nth( 1 )
		).toBeInViewport( { ratio: 0.9 } );

		// Spendenbox und Kalender.
		await expect(
			front.locator( '.wp-block-wir-mittendrin-donation' )
		).toBeVisible();
		// Ohne Bankverbindung in den Vereinsdaten zeigt die Box die vorgeschlagenen Beträge.
		await expect(
			front.locator( '.wp-block-wir-mittendrin-donation' )
		).toContainText( '25 €' );
		const calendar = front.locator( '.wm-calendar' );
		await expect( calendar.locator( 'table' ) ).toBeVisible();
		const title = await calendar
			.locator( '.wm-calendar__title' )
			.innerText();
		await calendar.locator( '.wm-calendar__nav a' ).last().click();
		await expect( front ).toHaveURL( /wm-month=/ );
		await expect(
			front.locator( '.wm-calendar .wm-calendar__title' )
		).not.toHaveText( title );
		// Übersicht und Einzelseite der Projekte mit Vorlagen des Plugins.
		const project = await requestUtils.rest( {
			path: `/wp/v2/vw_project/${ created[ 1 ][ 1 ] }`,
		} );
		expect( ( await front.goto( project.link ) ).status() ).toBe( 200 );
		await expect(
			front.getByText( 'Beschreibung des Projekts' )
		).toBeVisible();
		const archive = new URL( project.link ).pathname.replace(
			/[^/]+\/$/,
			''
		);
		expect( ( await front.goto( archive ) ).status() ).toBe( 200 );
		await expect(
			front.getByText( 'Projekt im fremden Theme' )
		).toBeVisible();
		expect( errors ).toEqual( [] );
		await visitor.close();

		// Verwaltung: eigenes Menü des Plugins mit den Inhaltstypen.
		await page.goto( '/wp-admin/admin.php?page=wir-mittendrin-core' );
		await expect(
			page.getByRole( 'heading', { name: 'Wir-mittendrin Core' } )
		).toBeVisible();
		await expect(
			page
				.locator( '#adminmenu a[href="edit.php?post_type=vw_project"]' )
				.first()
		).toBeVisible();
	} );
} );
