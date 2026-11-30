/**
 * Teilphase 6b – Formulare. Test-IDs laut Testkatalog:
 * T-E2E-FORM-SUBMIT (Absenden mit und ohne JavaScript, Bestätigung, E-Mail an Empfänger und
 * Bestätigung an die einsendende Person über den SMTP-Testempfänger), T-A11Y-FORMS
 * (Fehlerübersicht, aria-invalid, Eingaben bleiben), T-E2E-FORM-CACHE (Seiten-Cache: kein Cache,
 * WP Super Cache, Header-Cache „emuliert“ × JavaScript an/aus × gültig, abgelaufen, Honeypot,
 * Rate Limit), T-SEC-FORMS (Token nur einmal), T-SEC-SUBMISSIONS-PRIVATE (Einsendungen nur für
 * die Verwaltung), T-E2E-FORM-BUILDER (Feld im Editor einfügen, beschriften, Pflicht, Reihenfolge,
 * Testversand; Ergebnis auf der Seite).
 */
const path = require( 'node:path' );
const { execFileSync, spawn } = require( 'node:child_process' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );
const { clearMails, waitForMails } = require( './mail-helpers' );

const ROOT = path.join( __dirname, '../../..' );
const PROXY = 'http://localhost:8890';
const LOGGED_OUT = { cookies: [], origins: [] };

const wp = ( ...args ) =>
	execFileSync(
		'node',
		[ path.join( ROOT, 'tools/local-env/local-env.mjs' ), 'wp', ...args ],
		{ cwd: ROOT, encoding: 'utf8', stdio: [ 'ignore', 'pipe', 'ignore' ] }
	).trim();

/**
 * Rate-Limit-Zähler zurücksetzen (alle Tests laufen von 127.0.0.1).
 */
function resetRate() {
	wp( 'transient', 'delete', '--all' );
}

/**
 * Formular ausfüllen (Namen der Felder, unabhängig von der Sprache).
 *
 * @param {import('@playwright/test').Page} page Seite.
 * @param {Object}                          v    Werte.
 */
async function fill( page, v = {} ) {
	await page.fill( '[name="wm[name]"]', v.name ?? 'Anna Beispiel' );
	await page.fill( '[name="wm[email]"]', v.email ?? 'anna@example.org' );
	await page.fill( '[name="wm[message]"]', v.message ?? 'Hallo Verein' );
	await page.check( '[name="wm[privacy]"]' );
}

/**
 * Formulardaten für eine direkte Anfrage (wie ein Browser ohne JavaScript).
 *
 * @param {number} formId Formular.
 * @param {string} token  Token.
 * @param {Object} extra  Weitere Felder.
 */
function formData( formId, token, extra = {} ) {
	return {
		wm_form: String( formId ),
		wm_token: token,
		wm_pow: '',
		'wm[name]': 'Bernd Beispiel',
		'wm[email]': 'bernd@example.org',
		'wm[message]': 'Nachricht ohne JavaScript',
		'wm[privacy]': '1',
		...extra,
	};
}

/**
 * Anfragen ohne Anmeldung (wie Besucher; Seiten-Caches liefern nur ihnen gecachte Seiten aus).
 *
 * @param {Object} playwright Playwright.
 * @param {string} baseURL    Basisadresse.
 */
function anonymous( playwright, baseURL ) {
	return playwright.request.newContext( {
		baseURL,
		storageState: LOGGED_OUT,
	} );
}

async function publishForms( requestUtils, values ) {
	const state = await requestUtils.rest( {
		path: '/wir-mittendrin/v1/settings/forms',
	} );
	const draft = await requestUtils.rest( {
		path: '/wir-mittendrin/v1/settings/forms',
		method: 'PATCH',
		headers: { 'If-Match': `"${ state.etag }"` },
		data: { values },
	} );
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/settings/forms/publish',
		method: 'POST',
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

test.describe( 'Formulare (Teilphase 6b)', () => {
	let formId = 0;
	let pageId = 0;
	let pagePath = '';

	test.beforeAll( async ( { requestUtils } ) => {
		const form = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/forms',
			method: 'POST',
			data: { kind: 'contact', title: 'E2E-Kontakt' },
		} );
		formId = form.id;
		await requestUtils.rest( {
			path: `/wp/v2/vw_form/${ formId }`,
			method: 'POST',
			data: {
				meta: {
					wm_recipients: 'verein@example.org',
					wm_confirmation_mail: true,
					wm_confirmation_text: 'Danke fürs Schreiben.',
				},
			},
		} );
		const page = await createPage(
			requestUtils,
			'E2E Kontakt',
			`<!-- wp:wir-mittendrin/form {"formId":${ formId }} /-->`,
			'publish'
		);
		pageId = page.id;
		pagePath = new URL( page.link ).pathname;
		resetRate();
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: `/wp/v2/pages/${ pageId }`,
			method: 'DELETE',
			params: { force: true },
		} );
		await requestUtils.rest( {
			path: `/wp/v2/vw_form/${ formId }`,
			method: 'DELETE',
			params: { force: true },
		} );
		await publishForms( requestUtils, { rate_limit: 5 } );
	} );

	test.beforeEach( () => {
		clearMails();
		resetRate();
	} );

	test( 'ohne JavaScript: absenden, Bestätigung, E-Mails (T-E2E-FORM-SUBMIT)', async ( {
		browser,
	} ) => {
		const context = await browser.newContext( {
			javaScriptEnabled: false,
			storageState: LOGGED_OUT,
		} );
		const page = await context.newPage();
		await page.goto( pagePath );
		await fill( page );
		await page.click( '.wm-form__submit' );
		await expect( page ).toHaveURL( /wm-sent=\d+/ );
		await expect( page.locator( '.wm-form__success' ) ).toContainText(
			'Danke! Deine Nachricht wurde gesendet.'
		);
		const mails = await waitForMails( () => true, 2 );
		const notice = mails.find( ( m ) =>
			m.envelope.to.includes( 'verein@example.org' )
		);
		expect( notice.subject ).toContain( 'E2E-Kontakt' );
		expect( notice.replyTo ).toContain( 'anna@example.org' );
		expect( notice.text ).toContain( 'Hallo Verein' );
		const confirm = mails.find( ( m ) =>
			m.envelope.to.includes( 'anna@example.org' )
		);
		expect( confirm.text.trim() ).toBe( 'Danke fürs Schreiben.' );
		await context.close();
	} );

	test( 'mit JavaScript: frisches Token, nur einmal verwendbar (T-SEC-FORMS)', async ( {
		browser,
		playwright,
		baseURL,
	} ) => {
		const request = await anonymous( playwright, baseURL );
		const context = await browser.newContext( {
			storageState: LOGGED_OUT,
		} );
		const page = await context.newPage();
		await page.goto( pagePath );
		const tokenResponse = page.waitForResponse( /\/forms\/\d+\/token/ );
		await page.click( '[name="wm[name]"]' );
		const fresh = await ( await tokenResponse ).json();
		expect( fresh.token ).toMatch( /^v1\.\d+\.\d+\.[a-f0-9]{16}\./ );
		await fill( page );
		await page.click( '.wm-form__submit' );
		await expect( page ).toHaveURL( /wm-sent=\d+/, { timeout: 15000 } );
		await expect( page.locator( '.wm-form__success' ) ).toBeFocused();
		await waitForMails( () => true, 1 );

		// Dasselbe frische Token ein zweites Mal: abgelehnt, Eingaben bleiben.
		const again = await request.post( pagePath, {
			form: formData( formId, fresh.token ),
			headers: { Origin: new URL( page.url() ).origin },
			maxRedirects: 0,
		} );
		expect( again.status() ).toBe( 200 );
		const html = await again.text();
		expect( html ).toContain( 'Das Formular war lange geöffnet' );
		expect( html ).toContain( 'value="Bernd Beispiel"' );
		await context.close();
	} );

	test( 'Fehler: Übersicht, aria-invalid, Eingaben bleiben (T-A11Y-FORMS)', async ( {
		browser,
	} ) => {
		const context = await browser.newContext( {
			storageState: LOGGED_OUT,
		} );
		const page = await context.newPage();
		await page.goto( pagePath );
		await page.$eval( '.wm-form__form', ( f ) => {
			f.noValidate = true;
		} );
		await page.fill( '[name="wm[name]"]', 'Anna & Ben "Test"' );
		await page.fill( '[name="wm[email]"]', 'kaputt' );
		await page.click( '.wm-form__submit' );
		const summary = page.locator( '.wm-form__summary' );
		await expect( summary ).toBeVisible( { timeout: 15000 } );
		await expect( summary ).toBeFocused();
		await expect( summary ).toContainText(
			'Bitte prüf die markierten Felder.'
		);
		await expect( page.locator( '[name="wm[email]"]' ) ).toHaveAttribute(
			'aria-invalid',
			'true'
		);
		await expect( page.locator( '[name="wm[name]"]' ) ).toHaveValue(
			'Anna & Ben "Test"'
		);
		await summary.getByRole( 'link' ).first().click();
		await expect( page.locator( '[name="wm[email]"]' ) ).toBeVisible();
		await context.close();
	} );

	test( 'Honeypot, abgelaufenes Token und Rate Limit ohne JavaScript (T-E2E-FORM-CACHE)', async ( {
		playwright,
		requestUtils,
		baseURL,
	} ) => {
		const request = await anonymous( playwright, baseURL );
		const origin = { Origin: new URL( baseURL ).origin };
		const html = await ( await request.get( pagePath ) ).text();
		const token = html.match( /name="wm_token" value="([^"]+)"/ )[ 1 ];

		// Honeypot: sieht aus wie Erfolg, es geht keine E-Mail raus.
		const spam = await request.post( pagePath, {
			form: formData( formId, token, {
				wm_website: 'https://spam.example',
			} ),
			headers: origin,
			maxRedirects: 0,
		} );
		expect( spam.status() ).toBe( 303 );
		expect( spam.headers().location ).toContain( 'wm-sent=' );

		// Abgelaufenes Token (8 Tage alt): verständliche Meldung, Eingaben bleiben.
		const old = wp(
			'eval',
			`echo \\WirMittendrin\\Core\\Modules\\Forms\\Token::issue( ${ formId }, false, time() - 8 * DAY_IN_SECONDS );`
		);
		const expired = await request.post( pagePath, {
			form: formData( formId, old ),
			headers: origin,
		} );
		const expiredHtml = await expired.text();
		expect( expiredHtml ).toContain( 'Das Formular war lange geöffnet' );
		expect( expiredHtml ).toContain( 'Nachricht ohne JavaScript' );
		expect( expired.headers()[ 'cache-control' ] ).toMatch(
			/no-cache|no-store/
		);

		// Rate Limit: zwei Nachrichten, die dritte wird abgewiesen.
		await publishForms( requestUtils, { rate_limit: 2 } );
		for ( let i = 0; i < 2; i++ ) {
			const ok = await request.post( pagePath, {
				form: formData( formId, token ),
				headers: origin,
				maxRedirects: 0,
			} );
			expect( ok.status() ).toBe( 303 );
		}
		const limited = await request.post( pagePath, {
			form: formData( formId, token ),
			headers: origin,
		} );
		expect( await limited.text() ).toContain( 'viele Nachrichten' );
		await publishForms( requestUtils, { rate_limit: 5 } );
		const mails = await waitForMails( () => true, 4, 3000 );
		expect(
			mails.filter( ( m ) =>
				m.envelope.to.includes( 'verein@example.org' )
			)
		).toHaveLength( 2 );
	} );

	test( 'Seiten-Cache emuliert (Header-Cache) × JavaScript an/aus (T-E2E-FORM-CACHE)', async ( {
		browser,
		playwright,
		baseURL,
	} ) => {
		const request = await anonymous( playwright, baseURL );
		const proxy = spawn( process.execPath, [
			path.join( ROOT, 'tools/local-env/cache-proxy.mjs' ),
			'8890',
		] );
		try {
			await expect
				.poll( async () => {
					try {
						return (
							await request.get( `${ PROXY }/__purge` )
						).status();
					} catch {
						return 0;
					}
				} )
				.toBe( 200 );
			const first = await request.get( PROXY + pagePath );
			expect( first.headers()[ 'x-wm-cache' ] ).toBe( 'MISS' );
			const second = await request.get( PROXY + pagePath );
			expect( second.headers()[ 'x-wm-cache' ] ).toBe( 'HIT' );

			for ( const javaScriptEnabled of [ false, true ] ) {
				clearMails();
				resetRate();
				const context = await browser.newContext( {
					javaScriptEnabled,
					storageState: LOGGED_OUT,
					baseURL: PROXY,
				} );
				const page = await context.newPage();
				const response = await page.goto( pagePath );
				expect( response.headers()[ 'x-wm-cache' ] ).toBe( 'HIT' );
				await fill( page, {
					message: `Über den Cache, JavaScript ${
						javaScriptEnabled ? 'an' : 'aus'
					}`,
				} );
				await page.click( '.wm-form__submit' );
				await expect( page ).toHaveURL( /wm-sent=\d+/, {
					timeout: 15000,
				} );
				await expect(
					page.locator( '.wm-form__success' )
				).toBeVisible();
				const mails = await waitForMails( () => true, 1 );
				expect( mails[ 0 ].text ).toContain( 'Über den Cache' );
				// Die Bestätigungsseite wird nicht gecacht.
				const thanks = await request.get(
					PROXY +
						new URL( page.url() ).pathname +
						new URL( page.url() ).search
				);
				expect( thanks.headers()[ 'x-wm-cache' ] ).not.toBe( 'HIT' );
				await context.close();
			}
		} finally {
			proxy.kill();
		}
	} );

	test( 'WP Super Cache × JavaScript an/aus (T-E2E-FORM-CACHE, T-E2E-PLUGIN-COMPAT)', async ( {
		browser,
		playwright,
		baseURL,
	} ) => {
		const request = await anonymous( playwright, baseURL );
		test.skip(
			! wp( 'plugin', 'list', '--name=wp-super-cache', '--field=name' ),
			'WP Super Cache ist nicht installiert (tools/local-env/test-plugins.mjs).'
		);
		wp( 'plugin', 'activate', 'wp-super-cache' );
		wp( 'eval', 'wp_cache_enable();' );
		try {
			// Nach dem Einschalten legt WP Super Cache die Seite erst nach einem Anlauf ab.
			await expect
				.poll( async () => ( await request.get( pagePath ) ).text(), {
					timeout: 20000,
				} )
				.toContain( 'Cached page generated by WP-Super-Cache' );
			for ( const javaScriptEnabled of [ false, true ] ) {
				clearMails();
				resetRate();
				const context = await browser.newContext( {
					javaScriptEnabled,
					storageState: LOGGED_OUT,
				} );
				const page = await context.newPage();
				const response = await page.goto( pagePath );
				expect( await response.text() ).toContain( 'WP-Super-Cache' );
				await fill( page, { message: 'Über WP Super Cache' } );
				await page.click( '.wm-form__submit' );
				await expect( page ).toHaveURL( /wm-sent=\d+/, {
					timeout: 15000,
				} );
				await expect(
					page.locator( '.wm-form__success' )
				).toBeVisible();
				expect(
					( await waitForMails( () => true, 1 ) )[ 0 ].text
				).toContain( 'Über WP Super Cache' );
				await context.close();
			}
		} finally {
			wp( 'plugin', 'deactivate', 'wp-super-cache' );
		}
	} );

	test( 'im Editor aufbauen, Testversand, auf der Seite prüfen (T-E2E-FORM-BUILDER)', async ( {
		page,
		admin,
		editor,
		requestUtils,
		browser,
	} ) => {
		test.setTimeout( 120_000 );
		const form = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/forms',
			method: 'POST',
			data: { kind: 'contact', title: 'E2E-Aufbau' },
		} );
		const built = await createPage(
			requestUtils,
			'E2E Aufbau',
			`<!-- wp:wir-mittendrin/form {"formId":${ form.id }} /-->`,
			'publish'
		);
		try {
			await admin.editPost( form.id );
			await page.waitForFunction(
				() =>
					window.wp.data.select( 'core/block-editor' ).getBlocks()
						.length > 0
			);
			const before = await page.evaluate( () =>
				window.wp.data
					.select( 'core/block-editor' )
					.getClientIdsWithDescendants()
			);
			// Feld über die Blockauswahl einfügen (Variante „Phone number“).
			await page
				.getByRole( 'button', { name: /Block Inserter|Add block/ } )
				.first()
				.click();
			await page
				.getByRole( 'searchbox', { name: /Search/ } )
				.fill( 'Phone number' );
			await page
				.getByRole( 'option', { name: 'Phone number' } )
				.first()
				.click();
			// Den neuen Block ausdrücklich auswählen: In Firefox war er nach dem Einfügen
			// gelegentlich noch nicht ausgewählt, dann fehlte das Feld „Label“ (CI-Lauf 46289355775).
			// Das Kontaktformular hat schon Felder; gewählt wird der Block, der vorher nicht da war.
			await page.waitForFunction(
				( known ) =>
					window.wp.data
						.select( 'core/block-editor' )
						.getClientIdsWithDescendants()
						.some( ( id ) => ! known.includes( id ) ),
				before
			);
			await page.evaluate( ( known ) => {
				const { select, dispatch } = window.wp.data;
				const id = select( 'core/block-editor' )
					.getClientIdsWithDescendants()
					.find( ( clientId ) => ! known.includes( clientId ) );
				dispatch( 'core/block-editor' ).selectBlock( id );
			}, before );
			await editor.openDocumentSettingsSidebar();
			await page
				.getByRole( 'region', { name: 'Editor settings' } )
				.getByRole( 'tab', { name: 'Block' } )
				.click();
			await page.getByLabel( 'Label', { exact: true } ).fill( 'Telefon' );
			await page.getByLabel( 'Help text' ).fill( 'Für Rückfragen' );
			await page.getByLabel( 'Required field' ).check();
			// Reihenfolge: das neue Feld nach oben schieben (Pfeile der Werkzeugleiste).
			await editor.clickBlockToolbarButton( 'Move up' );
			await page
				.getByRole( 'region', { name: 'Editor settings' } )
				.getByRole( 'tab', { name: /Form|Formular/ } )
				.first()
				.click();
			const panel = page.getByRole( 'button', {
				name: 'Sending and storing',
			} );
			if ( ( await panel.getAttribute( 'aria-expanded' ) ) !== 'true' ) {
				await panel.click();
			}
			await page.getByLabel( 'Recipients' ).fill( 'aufbau@example.org' );
			await page
				.getByRole( 'region', { name: 'Editor top bar' } )
				.getByRole( 'button', { name: 'Save', exact: true } )
				.click();
			await expect(
				page.locator( '.components-snackbar' ).first()
			).toContainText( 'Form updated.' );
			clearMails();
			await page
				.getByRole( 'button', { name: 'Send test message' } )
				.click();
			await expect(
				page.locator( '.wm-meta-test .components-notice' )
			).toContainText( 'Test message sent to aufbau@example.org.' );
			const mails = await waitForMails( () => true, 1 );
			expect( mails[ 0 ].envelope.to ).toContain( 'aufbau@example.org' );

			// Auf der Webseite: Feld mit Beschriftung, Hilfe und Pflicht – serverseitig geprüft.
			const context = await browser.newContext( {
				javaScriptEnabled: false,
				storageState: LOGGED_OUT,
			} );
			const visitor = await context.newPage();
			await visitor.goto( new URL( built.link ).pathname );
			const phone = visitor.locator( '[name="wm[telefon]"]' );
			await expect( phone ).toHaveAttribute( 'required', '' );
			await expect( phone ).toHaveAttribute( 'type', 'tel' );
			const order = await visitor.$$eval(
				'.wm-form__form [name^="wm["]',
				( els ) => els.map( ( e ) => e.name )
			);
			// Eingefügt am Ende (nach der Einwilligung), dann eins nach oben.
			expect( order.slice( -2 ) ).toEqual( [
				'wm[telefon]',
				'wm[privacy]',
			] );
			await expect(
				visitor.locator( '.wm-form' ).getByText( 'Für Rückfragen' )
			).toBeVisible();
			await visitor.$eval( '.wm-form__form', ( f ) => {
				f.noValidate = true;
			} );
			await fill( visitor );
			await visitor.click( '.wm-form__submit' );
			await expect(
				visitor.locator( '.wm-form__summary' )
			).toBeVisible();
			await expect( phone ).toHaveAttribute( 'aria-invalid', 'true' );
			await expect(
				visitor.locator( '[name="wm[message]"]' )
			).toHaveValue( 'Hallo Verein' );
			await context.close();
		} finally {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ built.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
			await requestUtils.rest( {
				path: `/wp/v2/vw_form/${ form.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	test( 'gespeicherte Einsendungen nur für die Verwaltung (T-SEC-SUBMISSIONS-PRIVATE)', async ( {
		requestUtils,
		playwright,
		baseURL,
	} ) => {
		const request = await anonymous( playwright, baseURL );
		await requestUtils.rest( {
			path: `/wp/v2/vw_form/${ formId }`,
			method: 'POST',
			data: { meta: { wm_store: true } },
		} );
		const html = await ( await request.get( pagePath ) ).text();
		const token = html.match( /name="wm_token" value="([^"]+)"/ )[ 1 ];
		await request.post( pagePath, {
			form: formData( formId, token, {
				'wm[message]': 'Vertraulich 4711',
			} ),
			maxRedirects: 0,
		} );
		const list = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/forms/submissions',
			params: { form: formId },
		} );
		expect( list.total ).toBeGreaterThan( 0 );
		const id = list.items[ 0 ].id;
		expect( JSON.stringify( list.items[ 0 ].fields ) ).toContain(
			'Vertraulich 4711'
		);

		for ( const url of [
			'/wp-json/wir-mittendrin/v1/forms/submissions',
			`/wp-json/wir-mittendrin/v1/forms/submissions/${ id }`,
			'/wp-json/wp/v2/vw_submission',
			`/wp-json/wp/v2/vw_form/${ formId }`,
			`/?p=${ id }`,
			'/?post_type=vw_submission',
			'/?s=Vertraulich',
			'/feed/',
			'/wp-sitemap.xml',
		] ) {
			const response = await request.get( url, {
				failOnStatusCode: false,
			} );
			const body = await response.text();
			expect( body, url ).not.toContain( 'Vertraulich 4711' );
			expect( body, url ).not.toContain( 'bernd@example.org' );
		}
		await requestUtils.rest( {
			path: `/wir-mittendrin/v1/forms/submissions/${ id }`,
			method: 'DELETE',
		} );
	} );
} );
