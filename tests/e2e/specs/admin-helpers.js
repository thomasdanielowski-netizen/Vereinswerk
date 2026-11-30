/**
 * Hilfsfunktionen für die Tests der Verwaltung (Phase 4b).
 */
const { expect } = require( '@wordpress/e2e-test-utils-playwright' );

/**
 * App öffnen und warten, bis die Hülle steht.
 *
 * @param {Object} page  Seite.
 * @param {string} route Hash-Route, z. B. /gestalten/farben.
 */
async function openApp( page, route = '/' ) {
	await page.goto( `/wp-admin/admin.php?page=wir-mittendrin#${ route }` );
	await expect( page.locator( '.vw-app .vw-main h1' ).first() ).toBeVisible();
}

/**
 * Benutzer mit Rolle anlegen, falls nicht vorhanden (Passwort „password“).
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {string} username     Benutzername.
 * @param {string} role         Rolle.
 */
async function ensureUser( requestUtils, username, role ) {
	const users = await requestUtils.rest( {
		path: '/wp/v2/users',
		params: { search: username, context: 'edit' },
	} );
	let user = users.find( ( u ) => u.username === username );
	if ( ! user ) {
		user = await requestUtils.createUser( {
			username,
			email: `${ username }@example.org`,
			password: 'password',
			roles: [ role ],
		} );
	}
	// Oberfläche der Tests auf Englisch (Quelltexte), unabhängig von der Seitensprache.
	await requestUtils.rest( {
		path: `/wp/v2/users/${ user.id }`,
		method: 'POST',
		data: { locale: 'en_US' },
	} );
}

/**
 * In einem eigenen Browser-Kontext anmelden.
 *
 * @param {Object} browser  Browser.
 * @param {string} username Benutzername.
 */
async function loginAs( browser, username ) {
	const context = await browser.newContext( {
		storageState: { cookies: [], origins: [] },
	} );
	const page = await context.newPage();
	await page.goto( '/wp-login.php' );
	await page.locator( '#user_login' ).fill( username );
	await page.locator( '#user_pass' ).fill( 'password' );
	await page.locator( '#wp-submit' ).click();
	await page.waitForURL( /wp-admin/ );
	return { context, page };
}

/**
 * Einstellungsbereich auf den Standard setzen und veröffentlichen (Test-Aufräumen).
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {string} section      Bereich.
 */
async function resetSection( requestUtils, section ) {
	const current = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }`,
	} );
	const reset = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }/reset`,
		method: 'POST',
		headers: { 'If-Match': `"${ current.etag }"` },
		data: { keys: [] },
	} );
	await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }/publish`,
		method: 'POST',
		headers: { 'If-Match': `"${ reset.etag }"` },
	} );
}

/**
 * Design-Zustand für Tests herstellen: Entwurf verwerfen, Design aktivieren.
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {string} design       Design.
 */
async function resetDesign( requestUtils, design = 'gemeinschaft' ) {
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/draft',
		method: 'DELETE',
	} );
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/switch',
		method: 'POST',
		data: { design },
	} );
	// Eigene Farben und Schriften des Designs entfernen (über Entwurf + Veröffentlichen).
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/draft',
		method: 'PATCH',
		data: {
			changes: {
				'settings.color.palette.theme': null,
				'settings.typography.fontFamilies.theme': null,
				'styles.color.text': null,
			},
		},
	} );
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/draft/publish',
		method: 'POST',
		data: { force: true },
	} );
}

module.exports = { openApp, ensureUser, loginAs, resetSection, resetDesign };
