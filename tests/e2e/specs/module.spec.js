/**
 * Phase 6a – Inhaltsmodule. Test-IDs laut Testkatalog:
 * T-E2E-PROJECT (Schnellstart „Mein erstes Förderprojekt“, Panel „Projektangaben“ im Editor,
 * Filter nach Kategorie ohne JavaScript), T-E2E-EVENT (Wiederholung im Editor mit Klartext,
 * nächste Termine, Detailseite, ICS-Download), T-E2E-EVENT-CALENDAR (Monat blättern ohne
 * JavaScript), T-E2E-PERSON / T-SEC-PERSON-DATA (Kontaktdaten nur mit Freigabe, auch nicht in
 * der öffentlichen REST-API), T-E2E-PARTNER (Reihenfolge per Tastatur in der Liste),
 * T-E2E-MODULES (Modul aus: Inhalte nicht erreichbar, aber erhalten).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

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
 * Datum in n Tagen (YYYY-MM-DD).
 *
 * @param {number} days Tage.
 */
function inDays( days ) {
	const d = new Date( Date.now() + days * 86400000 );
	return d.toISOString().slice( 0, 10 );
}

/**
 * Eintrag eines Inhaltstyps anlegen.
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {string} type         REST-Basis.
 * @param {Object} data         Daten.
 */
function create( requestUtils, type, data ) {
	return requestUtils.rest( {
		path: `/wp/v2/${ type }`,
		method: 'POST',
		data: { status: 'publish', ...data },
	} );
}

test.describe( 'Inhaltsmodule (Phase 6a)', () => {
	const cleanup = [];

	test.afterAll( async ( { requestUtils } ) => {
		for ( const [ type, id ] of cleanup ) {
			await requestUtils
				.rest( {
					path: `/wp/v2/${ type }/${ id }`,
					method: 'DELETE',
					params: { force: true },
				} )
				.catch( () => {} );
		}
		await requestUtils.deleteAllPages();
		await publish( requestUtils, 'modules', {
			projects: true,
			events: true,
			people: true,
			partners: true,
		} );
	} );

	test( 'Schnellstart legt ein Förderprojekt an und öffnet den Editor mit Projektangaben', async ( {
		page,
		requestUtils,
	} ) => {
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/projekt'
		);
		await expect(
			page.getByRole( 'heading', { name: 'What is the project called?' } )
		).toBeVisible();
		await page
			.getByLabel( 'Name of the project' )
			.fill( 'E2E Schulgarten' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page
			.getByLabel( 'Short description' )
			.fill( 'Kinder legen einen Garten an.' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page.getByLabel( 'Status' ).selectOption( 'in-vorbereitung' );
		await page
			.getByRole( 'button', { name: 'Create draft and open' } )
			.click();
		await page.waitForURL( /post\.php\?post=\d+&action=edit/ );
		const id = Number( new URL( page.url() ).searchParams.get( 'post' ) );
		cleanup.push( [ 'vw_project', id ] );
		const project = await requestUtils.rest( {
			path: `/wp/v2/vw_project/${ id }`,
			params: { context: 'edit' },
		} );
		expect( project.status ).toBe( 'draft' );
		expect( project.excerpt.raw ).toBe( 'Kinder legen einen Garten an.' );
		expect( project.vw_project_status ).toHaveLength( 1 );
		const panel = page.getByRole( 'button', { name: 'Project details' } );
		await expect( panel ).toBeVisible();
		await expect(
			page.getByLabel( 'Funding goal in euros (optional)' )
		).toBeVisible();
	} );

	test( 'Wiederholung im Editor mit Klartext; Detailseite und ICS-Datei', async ( {
		page,
		requestUtils,
		admin,
		editor,
	} ) => {
		test.setTimeout( 120_000 );
		const start = inDays( 3 );
		const event = await create( requestUtils, 'vw_event', {
			title: 'E2E Stammtisch',
			meta: {
				wm_start: `${ start }T19:00`,
				wm_end: `${ start }T21:00`,
				wm_venue_name: 'Vereinsheim',
				wm_timezone: 'Europe/Berlin',
			},
		} );
		cleanup.push( [ 'vw_event', event.id ] );
		await admin.editPost( event.id );
		await editor.openDocumentSettingsSidebar();
		// Ob das Panel offen ist, merkt sich der Editor je Person; nur bei Bedarf aufklappen.
		const repetition = page.getByRole( 'button', { name: 'Repetition' } );
		if ( ( await repetition.getAttribute( 'aria-expanded' ) ) !== 'true' ) {
			await repetition.click();
		}
		await page
			.getByLabel( 'Repeat', { exact: true } )
			.selectOption( 'weekly' );
		await expect( page.locator( '.wm-meta-summary' ) ).toContainText(
			'Every week on'
		);
		await page.getByLabel( 'Ends' ).selectOption( 'count' );
		await page.getByLabel( 'Number of dates' ).fill( '4' );
		await expect( page.locator( '.wm-meta-summary' ) ).toContainText(
			'4 times'
		);
		await page
			.getByRole( 'region', { name: 'Editor top bar' } )
			.getByRole( 'button', { name: 'Save', exact: true } )
			.click();
		await expect(
			page.locator( '.wm-meta-occurrences li' ).first()
		).toBeVisible();
		await expect( page.locator( '.wm-meta-occurrences li' ) ).toHaveCount(
			4
		);

		await page.goto( event.link );
		await expect( page.locator( 'main h1' ) ).toHaveText(
			'E2E Stammtisch'
		);
		await expect(
			page.locator( '.wm-details__venue' ).first()
		).toContainText( 'Vereinsheim' );
		const ics = page.locator( 'a.wm-details__ics' );
		await expect( ics ).toBeVisible();
		const response = await page.request.get(
			await ics.getAttribute( 'href' )
		);
		expect( response.headers()[ 'content-type' ] ).toContain(
			'text/calendar'
		);
		const body = await response.text();
		expect( body ).toContain( 'BEGIN:VEVENT' );
		expect( body ).toContain(
			`DTSTART;TZID=Europe/Berlin:${ start.replace( /-/g, '' ) }T190000`
		);
	} );

	test( 'Kalender und Filter funktionieren ohne JavaScript', async ( {
		browser,
		requestUtils,
	} ) => {
		const next = new Date();
		next.setUTCDate( 1 );
		next.setUTCMonth( next.getUTCMonth() + 1 );
		const month = next.toISOString().slice( 0, 7 );
		const event = await create( requestUtils, 'vw_event', {
			title: 'E2E Monatstreffen',
			meta: { wm_start: `${ month }-15T18:00` },
		} );
		cleanup.push( [ 'vw_event', event.id ] );
		const cat = await requestUtils.rest( {
			path: '/wp/v2/vw_project_category',
			method: 'POST',
			data: { name: `E2E Umwelt ${ Date.now() }` },
		} );
		cleanup.push( [ 'vw_project_category', cat.id ] );
		const a = await create( requestUtils, 'vw_project', {
			title: 'E2E Bienenwiese',
			vw_project_category: [ cat.id ],
		} );
		const b = await create( requestUtils, 'vw_project', {
			title: 'E2E Leseclub',
		} );
		cleanup.push( [ 'vw_project', a.id ], [ 'vw_project', b.id ] );
		const calendar = await createPage(
			requestUtils,
			'E2E Kalender',
			'<!-- wp:wir-mittendrin/event-calendar /-->',
			'publish'
		);
		const overview = await createPage(
			requestUtils,
			'E2E Projekte',
			'<!-- wp:pattern {"slug":"wir-mittendrin/abschnitt-projekte-uebersicht"} /-->',
			'publish'
		);

		const context = await browser.newContext( {
			javaScriptEnabled: false,
		} );
		const page = await context.newPage();
		await page.goto( calendar.link );
		await expect( page.locator( '.wm-calendar table' ) ).toBeVisible();
		await page.locator( '.wm-calendar__nav a' ).last().click();
		await expect( page ).toHaveURL( new RegExp( `wm-month=${ month }` ) );
		await expect(
			page.locator( '.wm-calendar__events a', {
				hasText: 'E2E Monatstreffen',
			} )
		).toBeVisible();

		await page.goto( overview.link );
		await expect(
			page.getByRole( 'link', { name: 'E2E Leseclub', exact: true } )
		).toBeVisible();
		await page
			.locator( '.wm-filter select' )
			.first()
			.selectOption( { label: cat.name } );
		await page.locator( '.wm-filter button[type=submit]' ).click();
		await expect(
			page.getByRole( 'link', { name: 'E2E Bienenwiese', exact: true } )
		).toBeVisible();
		await expect(
			page.getByRole( 'link', { name: 'E2E Leseclub', exact: true } )
		).toHaveCount( 0 );
		// Die Webseite ist deutsch: „Filter zurücksetzen“.
		await page.locator( '.wm-filter__reset' ).click();
		await expect(
			page.getByRole( 'link', { name: 'E2E Leseclub', exact: true } )
		).toBeVisible();
		await context.close();
	} );

	test( 'Kontaktdaten einer Person erscheinen nur mit Freigabe', async ( {
		page,
		requestUtils,
	} ) => {
		const groups = await requestUtils.rest( {
			path: '/wp/v2/vw_person_group',
			params: { slug: 'vorstand' },
		} );
		const person = await create( requestUtils, 'vw_person', {
			title: 'E2E Erika Muster',
			vw_person_group: [ groups[ 0 ].id ],
			meta: {
				wm_role_title: 'Vorsitz',
				wm_email: 'erika@example.org',
				wm_phone: '0999 112233',
			},
		} );
		cleanup.push( [ 'vw_person', person.id ] );
		const board = await createPage(
			requestUtils,
			'E2E Vorstand',
			'<!-- wp:pattern {"slug":"wir-mittendrin/abschnitt-vorstand"} /-->',
			'publish'
		);
		await page.goto( board.link );
		const card = page.locator( 'li.wp-block-post', {
			hasText: 'E2E Erika Muster',
		} );
		await expect( card ).toBeVisible();
		await expect( card.locator( 'a[href^="mailto:"]' ) ).toHaveCount( 0 );
		const html = await page.content();
		expect( html ).not.toContain( 'erika@example.org' );
		expect( html ).not.toContain( '0999 112233' );
		const anon = await page.request.get(
			`/wp-json/wp/v2/vw_person/${ person.id }`,
			{ headers: { Cookie: '' } }
		);
		expect( await anon.text() ).not.toContain( 'erika@example.org' );

		await requestUtils.rest( {
			path: `/wp/v2/vw_person/${ person.id }`,
			method: 'POST',
			data: { meta: { wm_publish_email: true } },
		} );
		await page.reload();
		await expect( card.locator( 'a[href^="mailto:"]' ) ).toHaveCount( 1 );
		expect( await page.content() ).not.toContain( '0999 112233' );
	} );

	test( 'Partner per Tastatur in der Liste nach oben verschieben', async ( {
		page,
		requestUtils,
	} ) => {
		const first = await create( requestUtils, 'vw_partner', {
			title: 'E2E Partner Eins',
			menu_order: 1,
		} );
		const second = await create( requestUtils, 'vw_partner', {
			title: 'E2E Partner Zwei',
			menu_order: 2,
		} );
		cleanup.push( [ 'vw_partner', first.id ], [ 'vw_partner', second.id ] );
		await page.goto( '/wp-admin/edit.php?post_type=vw_partner' );
		const move = page.getByRole( 'link', {
			name: 'Move up: E2E Partner Zwei',
		} );
		await move.focus();
		await page.keyboard.press( 'Enter' );
		await expect( page.locator( '.notice[role=status]' ) ).toContainText(
			'E2E Partner Zwei'
		);
		const after = await requestUtils.rest( {
			path: `/wp/v2/vw_partner/${ second.id }`,
			params: { context: 'edit' },
		} );
		const before = await requestUtils.rest( {
			path: `/wp/v2/vw_partner/${ first.id }`,
			params: { context: 'edit' },
		} );
		expect( after.menu_order ).toBeLessThan( before.menu_order );
	} );

	test( 'Modul aus: Inhalte nicht erreichbar, aber erhalten', async ( {
		page,
		requestUtils,
	} ) => {
		const event = await create( requestUtils, 'vw_event', {
			title: 'E2E Bleibt erhalten',
			meta: { wm_start: `${ inDays( 5 ) }T10:00` },
		} );
		cleanup.push( [ 'vw_event', event.id ] );
		await publish( requestUtils, 'modules', { events: false } );
		const off = await page.goto( event.link );
		expect( off.status() ).toBe( 404 );
		await publish( requestUtils, 'modules', { events: true } );
		const on = await page.goto( event.link );
		expect( on.status() ).toBe( 200 );
		await expect( page.locator( 'main h1' ) ).toHaveText(
			'E2E Bleibt erhalten'
		);
	} );
} );
