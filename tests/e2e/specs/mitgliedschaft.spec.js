/**
 * T-E2E-MEMBERSHIP (Paket 8-1, A24.01–A24.10, A44.39): Mitglied werden, emuliert.
 *
 * Eine Seite wie „Mitglied werden“: Mitgliedsarten mit Beiträgen und Schaltflächen, die
 * unverbindliche Mitgliedschaftsanfrage und der verbindliche Beitrittsantrag (Formulare aus dem
 * Plugin). Geprüft: Mitgliedsarten sichtbar; Anfrage ohne JavaScript absenden → Bestätigung auf
 * der Seite und E-Mail an den Verein (SMTP-Testempfänger); Anfrage und Antrag unterscheiden sich
 * im Hinweis (unverbindlich/verbindlich) und in den Pflichtfeldern; fehlende Pflichtangaben
 * werden gemeldet, nichts wird versandt.
 */
const path = require( 'node:path' );
const { execFileSync } = require( 'node:child_process' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );
const { clearMails, waitForMails } = require( './mail-helpers' );

const ROOT = path.join( __dirname, '../../..' );
const LOGGED_OUT = { cookies: [], origins: [] };

function resetRate() {
	execFileSync(
		'node',
		[
			path.join( ROOT, 'tools/local-env/local-env.mjs' ),
			'wp',
			'transient',
			'delete',
			'--all',
		],
		{ cwd: ROOT, stdio: 'ignore' }
	);
}

/**
 * Alle Pflichtfelder eines Formulars ausfüllen.
 *
 * @param {import('@playwright/test').Locator} form Formular.
 */
async function fillRequired( form ) {
	for ( const field of await form.locator( '[required]' ).all() ) {
		const type = await field.getAttribute( 'type' );
		const tag = await field.evaluate( ( el ) => el.tagName );
		if ( 'checkbox' === type ) {
			await field.check();
		} else if ( 'SELECT' === tag ) {
			await field.selectOption( { index: 1 } );
		} else if ( 'email' === type ) {
			await field.fill( 'anna@example.org' );
		} else if ( 'date' === type ) {
			await field.fill( '1990-05-01' );
		} else {
			await field.fill( 'Anna Beispiel' );
		}
	}
}

test.describe( 'Mitglied werden (8-1)', () => {
	test.describe.configure( { mode: 'serial' } );
	const forms = {};
	let pageId = 0;
	let link = '';

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		for ( const kind of [ 'membership', 'application' ] ) {
			const form = await requestUtils.rest( {
				path: '/wir-mittendrin/v1/forms',
				method: 'POST',
				data: { kind, title: `E2E ${ kind }` },
			} );
			forms[ kind ] = form.id;
			await requestUtils.rest( {
				path: `/wp/v2/vw_form/${ form.id }`,
				method: 'POST',
				data: { meta: { wm_recipients: 'vorstand@example.org' } },
			} );
		}
		const page = await createPage(
			requestUtils,
			'Mitglied werden',
			[
				'<!-- wp:pattern {"slug":"wir-mittendrin/abschnitt-mitgliedsarten"} /-->',
				`<!-- wp:wir-mittendrin/form {"formId":${ forms.membership }} /-->`,
				`<!-- wp:wir-mittendrin/form {"formId":${ forms.application }} /-->`,
			].join( '\n\n' ),
			'publish'
		);
		pageId = page.id;
		link = new URL( page.link ).pathname;
		resetRate();
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: `/wp/v2/pages/${ pageId }`,
			method: 'DELETE',
			params: { force: true },
		} );
		for ( const id of Object.values( forms ) ) {
			await requestUtils.rest( {
				path: `/wp/v2/vw_form/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	test( 'Mitgliedsarten, Anfrage absenden, Antrag mit eigenen Pflichtfeldern (T-E2E-MEMBERSHIP)', async ( {
		browser,
	} ) => {
		clearMails();
		const context = await browser.newContext( {
			javaScriptEnabled: false,
			storageState: LOGGED_OUT,
		} );
		const page = await context.newPage();
		await page.goto( link );

		// Mitgliedsarten mit Überschriften und Schaltflächen.
		const types = page.locator( 'main h3' );
		expect( await types.count() ).toBeGreaterThanOrEqual( 3 );
		expect(
			await page.locator( 'main .wp-block-button__link' ).count()
		).toBeGreaterThanOrEqual( 3 );

		const membership = page.locator(
			`form:has(input[name="wm_form"][value="${ forms.membership }"])`
		);
		const application = page.locator(
			`form:has(input[name="wm_form"][value="${ forms.application }"])`
		);
		await expect( membership ).toBeVisible();
		await expect( application ).toBeVisible();
		const required = async ( form ) =>
			( await form.locator( '[required]' ).all() ).length;
		expect(
			await required( application ),
			'Antrag fragt mehr Pflichtangaben ab als die Anfrage'
		).toBeGreaterThan( await required( membership ) );
		const text = async ( form ) => ( await form.innerText() ).toLowerCase();
		expect( await text( membership ) ).toMatch(
			/unverbindlich|non-binding/
		);
		expect( await text( application ) ).toMatch( /verbindlich|binding/ );

		// Ohne Pflichtangaben hält schon der Browser das Absenden an (required); nichts versandt.
		await membership.locator( '.wm-form__submit' ).click();
		expect(
			await membership
				.locator( '[required]' )
				.first()
				.evaluate( ( el ) => el.validity.valueMissing )
		).toBe( true );
		await expect( page ).not.toHaveURL( /wm-sent=/ );

		// Anfrage vollständig absenden.
		const again = page.locator(
			`form:has(input[name="wm_form"][value="${ forms.membership }"])`
		);
		await fillRequired( again );
		await again.locator( '.wm-form__submit' ).click();
		await expect( page ).toHaveURL( /wm-sent=\d+/ );
		await expect( page.locator( '.wm-form__success' ) ).toBeVisible();
		const mails = await waitForMails( () => true, 1 );
		const notice = mails.find( ( m ) =>
			m.envelope.to.includes( 'vorstand@example.org' )
		);
		expect( notice, 'E-Mail an den Verein' ).toBeTruthy();
		expect( notice.subject ).toContain( 'E2E membership' );
		expect( notice.text ).toContain( 'Anna Beispiel' );
		await context.close();
	} );
} );
