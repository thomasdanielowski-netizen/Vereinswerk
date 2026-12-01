#!/usr/bin/env node
/**
 * Bildschirmfotos für die Handbücher (docs/anwender/bilder/).
 *
 * Läuft gegen die Testinstallation aus `tools/handbuch/umgebung.sh` (frisch, deutsch, ohne
 * Vereinsdaten). Teil A nimmt Anmeldung, Installation und den Einrichtungsassistenten auf und
 * schließt ihn mit der Demo „Tradition“ ab (erfundener Beispielverein, CC0-Fotos). Teil B nimmt
 * alle übrigen Bildschirme mit diesen Demo-Inhalten auf.
 *
 * Klickziele werden mit einem roten Rahmen markiert. Die Rohbilder landen in
 * `.local/handbuch/roh/`; `bilder-optimieren.py` verkleinert sie nach `docs/anwender/bilder/`.
 *
 * Aufruf:
 *   tools/handbuch/umgebung.sh
 *   node tools/handbuch/screenshots.mjs [Filter]   (Filter: nur Bilder, deren Name ihn enthält)
 *   python3 tools/handbuch/bilder-optimieren.py
 *
 * Teststatus: emuliert (Chromium, Playwright). Die Bilder zeigen die Oberfläche, wie sie die
 * Testinstallation darstellt; echte Geräte können abweichen.
 */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright'; // eslint-disable-line import/no-extraneous-dependencies -- über @playwright/test vorhanden
import { fileURLToPath } from 'node:url';
import { execFileSync } from 'node:child_process';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..',
	'..'
);
const PORT = process.env.WIR_MITTENDRIN_HANDBUCH_PORT || '8894';
const URL = `http://localhost:${ PORT }`;
const RAW = path.join( ROOT, '.local/handbuch/roh' );
const STATE = path.join( ROOT, '.local/handbuch/anmeldung.json' );
// Filter: nur Bilder, deren Name ihn enthält. „B“: alles außer Teil A (Einrichtung schon erledigt).
const ARG = process.argv[ 2 ] || '';
const FILTER = 'B' === ARG ? '' : ARG;
const SKIP_A = 'B' === ARG;
const ADMIN = `${ URL }/wp-admin/admin.php?page=wir-mittendrin#`;

fs.mkdirSync( RAW, { recursive: true } );

/** Markierung der Klickziele und ausgeblendete Störer (Update-Zähler, Datenbank-Hinweis). */
const CSS = `
	#wp-admin-bar-updates, #wp-admin-bar-sqlite-db-integration, #wp-admin-bar-comments { display: none !important; }
	.hb-mark { outline: 3px solid #d6004c !important; outline-offset: 3px !important; border-radius: 4px; }
	*, *::before, *::after { caret-color: transparent !important; }
`;

/**
 * WP-CLI in der Testinstallation.
 *
 * @param {...string} args Argumente.
 */
function wp( ...args ) {
	const flags = 0 === process.getuid?.() ? [ '--allow-root' ] : [];
	return execFileSync(
		'php',
		[
			path.join( ROOT, '.local/cache/wp-cli.phar' ),
			...flags,
			`--path=${ path.join( ROOT, '.local/handbuch/wordpress' ) }`,
			`--url=${ URL }`,
			...args,
		],
		{ encoding: 'utf8' }
	).trim();
}

let page;
let count = 0;

/**
 * Seite vorbereiten: Störer ausblenden.
 *
 * @param {import('playwright').Page} p Seite.
 */
async function prepare( p ) {
	for ( const frame of p.frames() ) {
		await frame.addStyleTag( { content: CSS } ).catch( () => {} );
	}
}

/**
 * Element markieren (roter Rahmen).
 *
 * @param {import('playwright').Locator} loc Element.
 */
async function mark( loc ) {
	await loc
		.first()
		.scrollIntoViewIfNeeded()
		.catch( () => {} );
	await loc
		.first()
		.evaluate( ( el ) => el.classList.add( 'hb-mark' ) )
		.catch( () => {} );
}

/** Alle Markierungen entfernen. */
async function unmark() {
	await page.evaluate( () =>
		document
			.querySelectorAll( '.hb-mark' )
			.forEach( ( el ) => el.classList.remove( 'hb-mark' ) )
	);
}

/**
 * Bildschirmfoto aufnehmen.
 *
 * @param {string}                       name         Dateiname ohne Endung.
 * @param {Object}                       [opts]       Optionen.
 * @param {import('playwright').Locator} [opts.area]  Ausschnitt (Element), sonst das Fenster.
 * @param {number}                       [opts.pad]   Rand um den Ausschnitt.
 * @param {Object}                       [opts.clip]  Fester Ausschnitt (x, y, width, height).
 * @param {boolean}                      [opts.full]  Ganze Seite.
 * @param {boolean}                      [opts.photo] Foto-lastig (wird als JPEG gespeichert).
 * @param {import('playwright').Page}    [opts.on]    Andere Seite.
 */
async function shot( name, opts = {} ) {
	const p = opts.on || page;
	if ( FILTER && ! name.includes( FILTER ) ) {
		return;
	}
	await prepare( p );
	await p.waitForTimeout( opts.wait ?? 500 );
	const file = path.join(
		RAW,
		`${ name }${ opts.photo ? '.foto' : '' }.png`
	);
	if ( opts.clip ) {
		await p.screenshot( { path: file, clip: opts.clip } );
	} else if ( opts.area ) {
		const box = await opts.area.first().boundingBox();
		if ( ! box ) {
			console.warn( `✗ ${ name }: Ausschnitt nicht sichtbar` );
			return;
		}
		const pad = opts.pad ?? 12;
		const vp = p.viewportSize();
		const x = Math.max( 0, box.x - pad );
		const y = Math.max( 0, box.y - pad );
		await p.screenshot( {
			path: file,
			clip: {
				x,
				y,
				width: Math.min( vp.width - x, box.width + 2 * pad ),
				height: Math.min( vp.height - y, box.height + 2 * pad ),
			},
		} );
	} else {
		await p.screenshot( { path: file, fullPage: !! opts.full } );
	}
	count++;
	console.log( `✓ ${ name }` );
	if ( ! opts.keep ) {
		await p
			.evaluate( () =>
				document
					.querySelectorAll( '.hb-mark' )
					.forEach( ( el ) => el.classList.remove( 'hb-mark' ) )
			)
			.catch( () => {} );
	}
}

/**
 * Verwaltungsbildschirm öffnen.
 *
 * @param {string} route Hash-Route.
 */
async function admin( route ) {
	await page.goto( 'about:blank' );
	await page.goto( ADMIN + route );
	await page
		.locator( '.vw-app h1' )
		.first()
		.waitFor( { timeout: 20000 } )
		.catch( () => {} );
	await page.waitForTimeout( 1500 );
	await prepare( page );
}

/**
 * Schaltfläche nach Namen.
 *
 * @param {string|RegExp}                                          name    Name (Text exakt, RegExp als Muster).
 * @param {import('playwright').Page|import('playwright').Locator} [scope] Bereich.
 */
const btn = ( name, scope = page ) =>
	scope.getByRole( 'button', { name, exact: typeof name === 'string' } );

// Deutsche Browsersprache, damit Datums- und Zeitfelder deutsch erscheinen.
const browser = await chromium.launch( {
	args: [ '--lang=de-DE' ],
	env: {
		...process.env,
		LANG: 'de_DE.UTF-8',
		LANGUAGE: 'de_DE',
		LC_ALL: 'de_DE.UTF-8',
	},
} );

// ---------------------------------------------------------------------------------------------
// Teil A: Anmeldung, Installation, Einrichtungsassistent
// Nur bei einem frischen Lauf (ohne Filter oder mit Filter „a“), denn er schließt die Einrichtung ab.
// ---------------------------------------------------------------------------------------------
if ( ! SKIP_A && ( ! FILTER || FILTER.startsWith( 'a' ) ) ) {
	const ctx = await browser.newContext( {
		viewport: { width: 1280, height: 800 },
		reducedMotion: 'reduce',
		locale: 'de-DE',
	} );
	page = await ctx.newPage();
	await page.goto( `${ URL }/wp-login.php` );
	await page.fill( '#user_login', 'admin' );
	await page.fill( '#user_pass', 'password' );
	await mark( page.locator( '#wp-submit' ) );
	await shot( 'a01-anmelden' );
	await page.click( '#wp-submit' );
	await page.waitForLoadState( 'networkidle' );
	await ctx.storageState( { path: STATE } );

	// Installation: Theme hochladen, Plugin hochladen.
	await page.goto( `${ URL }/wp-admin/theme-install.php?browse=popular` );
	await page
		.locator( '.upload-view-toggle' )
		.first()
		.click()
		.catch( () => {} );
	await mark( page.locator( '.upload-theme .wp-upload-form' ) );
	await mark( page.locator( '.upload-view-toggle' ) );
	await shot( 'a02-theme-hochladen' );
	await page.goto( `${ URL }/wp-admin/plugin-install.php?tab=upload` );
	await mark( page.locator( '.upload-plugin .wp-upload-form' ) );
	await shot( 'a03-plugin-hochladen' );
	await page.goto( `${ URL }/wp-admin/plugins.php` );
	await mark( page.locator( 'tr[data-slug="wir-mittendrin-core"]' ) );
	await shot( 'a04-plugins-liste' );

	// WordPress-Menü mit „Wir-mittendrin“.
	await page.goto( `${ URL }/wp-admin/` );
	await mark( page.locator( '#adminmenu a.toplevel_page_wir-mittendrin' ) );
	await shot( 'a05-dashboard-menue' );

	// Übersicht vor der Einrichtung.
	await admin( '/' );
	await mark( page.getByRole( 'link', { name: 'Einrichtung starten' } ) );
	await shot( 'a06-uebersicht-neu' );

	// Einrichtungsassistent.
	await admin( '/assistent' );
	const wiz = page.locator( '.vw-app' );
	await wiz
		.getByLabel( /Name eures Vereins/i )
		.fill( 'Miteinander im Haus Beispielhof e. V.' );
	await wiz
		.getByLabel( /Was macht euer Verein/i )
		.fill(
			'Wir bringen Menschen mit und ohne Behinderung zusammen – beim Wohnen, in der Freizeit und bei Festen.'
		);
	await wiz.getByLabel( /Namen auch als Titel/i ).check();
	await mark( btn( 'Weiter' ) );
	await shot( 'a10-assistent-verein' );
	await btn( 'Weiter' ).click();
	await page.waitForTimeout( 800 );
	await mark( btn( 'Bild wählen' ) );
	await mark( btn( 'Überspringen' ) );
	await shot( 'a11-assistent-logo' );
	await btn( 'Überspringen' ).click();
	await page.waitForTimeout( 800 );
	await wiz
		.getByText( 'Tradition – Wir mittendrin', { exact: false } )
		.first()
		.click();
	await page.waitForTimeout( 1500 );
	await mark( wiz.locator( 'label', { hasText: 'Tradition' } ) );
	await shot( 'a12-assistent-design' );
	await btn( 'Weiter' ).click();
	await page.waitForTimeout( 800 );
	await shot( 'a13-assistent-farben' );
	await btn( 'Weiter' ).click();
	await page.waitForTimeout( 800 );
	await wiz.getByLabel( /Straße und Hausnummer/i ).fill( 'Beispielweg 12' );
	await wiz.getByLabel( /^PLZ/i ).fill( '12345' );
	await wiz.getByLabel( /^Ort/i ).fill( 'Beispielstadt' );
	await wiz.getByLabel( /E-Mail-Adresse/i ).fill( 'kontakt@example.org' );
	await shot( 'a14-assistent-kontakt' );
	await btn( 'Weiter' ).click();
	await page.waitForTimeout( 800 );
	await shot( 'a15-assistent-seiten' );
	// Die Demo bringt eigene Seiten mit; deshalb hier keine Seiten anlegen.
	const checked = wiz.locator(
		'input[type="checkbox"]:checked:not(:disabled)'
	);
	while ( await checked.count() ) {
		await checked.first().uncheck();
	}
	await btn( 'Weiter' ).click();
	await page.waitForTimeout( 800 );
	await shot( 'a16-assistent-navigation' );
	await btn( 'Weiter' ).click();
	await page.waitForTimeout( 800 );
	await shot( 'a17-assistent-startseite' );
	await wiz.getByLabel( 'Jetzt nicht' ).check();
	await btn( 'Weiter' ).click();
	await page.waitForTimeout( 800 );
	await wiz.getByLabel( /Demo-Inhalte dieses Designs/i ).check();
	await mark( btn( 'Einrichtung abschließen' ) );
	await shot( 'a18-assistent-zusammenfassung' );
	await unmark();
	await btn( 'Einrichtung abschließen' ).click();
	await page
		.waitForURL( /#\/(\?|$)|#\/$/, { timeout: 180000 } )
		.catch( () => {} );
	await page.waitForTimeout( 3000 );
	await ctx.close();
}

// ---------------------------------------------------------------------------------------------
// Teil B: alle Bereiche mit den Demo-Inhalten
// ---------------------------------------------------------------------------------------------
const failed = [];

/**
 * Einen Aufnahmeschritt ausführen; Fehler werden gesammelt, der Lauf geht weiter.
 *
 * @param {string}              name Name (für Filter und Meldung).
 * @param {() => Promise<void>} fn   Schritt.
 */
async function step( name, fn ) {
	if ( FILTER && ! name.includes( FILTER ) ) {
		return;
	}
	try {
		await fn();
	} catch ( e ) {
		failed.push( name );
		console.warn(
			`✗ ${ name }: ${ String( e.message ).split( '\n' )[ 0 ] }`
		);
	}
}

/**
 * Beitrag im Editor öffnen und warten, bis er bereit ist.
 *
 * @param {string} url Adresse relativ zu wp-admin.
 */
async function editor( url ) {
	await page.goto( `${ URL }/wp-admin/${ url }` );
	await page
		.locator( '.editor-header, .edit-post-header' )
		.first()
		.waitFor( { timeout: 60000 } );
	await page.waitForTimeout( 2500 );
	// Einführungen schließen, falls sie erscheinen.
	for ( let i = 0; i < 3; i++ ) {
		const close = page
			.locator( '[role="dialog"]' )
			.getByRole( 'button', { name: /^(Schließen|Los geht’s)$/ } )
			.first();
		if ( ! ( await close.isVisible().catch( () => false ) ) ) {
			break;
		}
		await close.click();
		await page.waitForTimeout( 400 );
	}
	await prepare( page );
}

/**
 * Seitenleisten-Bereich im Editor öffnen und zeigen.
 *
 * @param {string} title Titel des Bereichs.
 */
async function panel( title ) {
	const settings = page.getByRole( 'button', {
		name: 'Einstellungen',
		exact: true,
	} );
	if ( 'true' !== ( await settings.getAttribute( 'aria-pressed' ) ) ) {
		await settings.click();
		await page.waitForTimeout( 500 );
	}
	const toggle = page
		.locator( '.components-panel__body-toggle' )
		.filter( { hasText: title } )
		.first();
	if ( 'false' === ( await toggle.getAttribute( 'aria-expanded' ) ) ) {
		await toggle.click();
		await page.waitForTimeout( 500 );
	}
	await toggle.evaluate( ( el ) => el.scrollIntoView( { block: 'start' } ) );
	await page.waitForTimeout( 300 );
	return toggle.locator(
		'xpath=ancestor::div[contains(@class,"components-panel__body")][1]'
	);
}

/**
 * Veröffentlichen auf einer Einstellungsseite (mit Rückfrage, falls eine kommt).
 */
async function publishSettings() {
	await page
		.locator( '.vw-main' )
		.getByRole( 'button', { name: 'Veröffentlichen' } )
		.first()
		.click();
	await page.waitForTimeout( 800 );
	const dialog = page.locator( '[role="dialog"]' );
	if ( await dialog.isVisible().catch( () => false ) ) {
		await dialog
			.getByRole( 'button', { name: /Veröffentlichen/ } )
			.first()
			.click();
		await page.waitForTimeout( 1500 );
	}
}

const attachment = wp(
	'post',
	'list',
	'--post_type=attachment',
	'--posts_per_page=1',
	'--format=ids'
).split( ' ' )[ 0 ];
const ids = Object.fromEntries(
	JSON.parse(
		wp(
			'post',
			'list',
			'--post_type=page,vw_project,vw_event,vw_person,vw_partner,vw_form',
			'--fields=ID,post_title',
			'--format=json'
		)
	).map( ( p ) => [ p.post_title, p.ID ] )
);

{
	const ctx = await browser.newContext( {
		viewport: { width: 1280, height: 800 },
		reducedMotion: 'reduce',
		locale: 'de-DE',
		storageState: STATE,
	} );
	page = await ctx.newPage();

	// --- Erste Schritte -----------------------------------------------------------------------
	await step( 'b01-uebersicht', async () => {
		await admin( '/' );
		await shot( 'b01-uebersicht' );
	} );
	await step( 'b02-kopfleiste', async () => {
		await admin( '/' );
		await page.evaluate( () =>
			document.querySelectorAll( '*' ).forEach( ( el ) => {
				if ( el.scrollTop ) {
					el.scrollTop = 0;
				}
			} )
		);
		await page.evaluate( () => window.scrollTo( 0, 0 ) );
		await shot( 'b02-kopfleiste', {
			clip: { x: 36, y: 0, width: 1244, height: 150 },
		} );
	} );
	await step( 'b03-suche', async () => {
		await admin( '/' );
		const search = page
			.locator( '.vw-header input[type="search"], .vw-header input' )
			.first();
		await search.fill( 'Logo' );
		await page.waitForTimeout( 1200 );
		await shot( 'b03-suche' );
	} );
	await step( 'b04-hilfe', async () => {
		await admin( '/hilfe' );
		await shot( 'b04-hilfe' );
	} );
	await step( 'b05-hilfe-zu-dieser-seite', async () => {
		await admin( '/gestalten/kopfbereich' );
		await btn( 'Hilfe zu dieser Seite' ).click();
		await page.waitForTimeout( 600 );
		await mark( btn( 'Hilfe zu dieser Seite' ) );
		await shot( 'b05-hilfe-zu-dieser-seite' );
	} );

	// --- Webseite gestalten -------------------------------------------------------------------
	await step( 'c01-designs', async () => {
		await admin( '/gestalten/designs' );
		await mark(
			page
				.locator( '.vw-main' )
				.getByRole( 'button', { name: /Verwenden/ } )
				.first()
		);
		await shot( 'c01-designs' );
	} );
	await step( 'c02-design-vorschau', async () => {
		await admin( '/gestalten/designs' );
		await page
			.locator( '.vw-main' )
			.getByRole( 'button', { name: /Vorschau/ } )
			.nth( 1 )
			.click();
		await page.waitForTimeout( 3000 );
		await shot( 'c02-design-vorschau', { photo: true } );
		await page.keyboard.press( 'Escape' );
	} );
	await step( 'c03-farben', async () => {
		await admin( '/gestalten/farben' );
		await shot( 'c03-farben' );
	} );
	await step( 'c04-kopfbereich-logo', async () => {
		await admin( '/gestalten/kopfbereich' );
		await mark(
			page
				.locator( '.vw-main' )
				.getByRole( 'button', { name: /^Bild (wählen|ersetzen)$/ } )
				.first()
		);
		await page.evaluate( () => window.scrollTo( 0, 0 ) );
		await shot( 'c04-kopfbereich-logo' );
	} );
	await step( 'c05-kopfbereich-aufbau', async () => {
		await admin( '/gestalten/kopfbereich' );
		const h = page.locator( '.vw-main h2', { hasText: 'Aufbau' } ).first();
		await h.scrollIntoViewIfNeeded();
		await page.mouse.wheel( 0, 120 );
		await shot( 'c05-kopfbereich-aufbau' );
	} );
	await step( 'c06-fussbereich', async () => {
		await admin( '/gestalten/fussbereich' );
		await shot( 'c06-fussbereich' );
	} );
	await step( 'c07-navigation', async () => {
		await admin( '/gestalten/navigation' );
		await shot( 'c07-navigation' );
	} );
	await step( 'c08-startseite', async () => {
		await admin( '/gestalten/startseite' );
		await shot( 'c08-startseite' );
	} );
	await step( 'c09-boxen', async () => {
		await admin( '/gestalten/boxen' );
		await shot( 'c09-boxen' );
	} );
	await step( 'c10-seitenlayouts', async () => {
		await admin( '/gestalten/seitenlayouts' );
		await shot( 'c10-seitenlayouts' );
	} );
	await step( 'c11-mobil', async () => {
		await admin( '/gestalten/mobil' );
		await shot( 'c11-mobil' );
	} );
	await step( 'c12-werkzeugleiste', async () => {
		await admin( '/gestalten/werkzeugleiste' );
		const toggle = page.getByLabel( 'Leiste auf der Webseite zeigen' );
		// In der Demo ist die Leiste schon an; sonst einschalten und veröffentlichen.
		const changed = ! ( await toggle.isChecked() );
		if ( changed ) {
			await toggle.check();
			await page.waitForTimeout( 800 );
		}
		await mark(
			toggle.locator(
				'xpath=ancestor::*[contains(@class,"components-toggle-control")][1]'
			)
		);
		await page.mouse.wheel( 0, -200 );
		await shot( 'c12-werkzeugleiste' );
		if ( changed ) {
			await publishSettings();
		}
	} );

	// --- Inhalte ------------------------------------------------------------------------------
	await step( 'd01-inhalte-pflegen', async () => {
		await admin( '/inhalte' );
		await shot( 'd01-inhalte-pflegen' );
	} );
	await step( 'd02-schnellstart', async () => {
		await admin( '/schnellstart' );
		await shot( 'd02-schnellstart' );
	} );
	await step( 'd03-schnellstart-seite', async () => {
		await admin( '/schnellstart/seite' );
		await page
			.locator( '.vw-app input[type="text"]' )
			.first()
			.fill( 'Unser Garten' );
		await btn( 'Weiter' ).click();
		await page.waitForTimeout( 1200 );
		await shot( 'd03-schnellstart-seite' );
	} );
	await step( 'd04-editor', async () => {
		await editor( `post.php?post=${ ids[ 'Über uns' ] }&action=edit` );
		await mark(
			page.getByRole( 'button', { name: 'Seitenaufbau', exact: true } )
		);
		await mark(
			page
				.locator( '.editor-header' )
				.getByRole( 'button', { name: 'Speichern', exact: true } )
		);
		await shot( 'd04-editor' );
	} );
	await step( 'd05-editor-text', async () => {
		await editor( `post.php?post=${ ids[ 'Über uns' ] }&action=edit` );
		const frame = page.frameLocator( 'iframe[name="editor-canvas"]' );
		await frame.locator( 'p' ).first().click();
		await page.waitForTimeout( 800 );
		await shot( 'd05-editor-text' );
	} );
	await step( 'd06-seitenaufbau', async () => {
		await editor( `post.php?post=${ ids[ 'Über uns' ] }&action=edit` );
		const side = page.locator( '.interface-complementary-area' ).first();
		await shot( 'd06-seitenaufbau', { area: side, pad: 0 } );
	} );
	await step( 'd07-bibliothek', async () => {
		await editor( `post.php?post=${ ids[ 'Über uns' ] }&action=edit` );
		await page
			.getByRole( 'button', { name: 'Abschnitt hinzufügen' } )
			.last()
			.click();
		await page.waitForTimeout( 2500 );
		await shot( 'd07-bibliothek' );
		const dialog = page.getByRole( 'dialog' ).last();
		await dialog
			.getByRole( 'button', { name: /^Vorschau „/ } )
			.first()
			.click();
		await page.waitForTimeout( 2000 );
		await mark(
			dialog.getByRole( 'button', { name: 'Diese Vorlage einfügen' } )
		);
		await shot( 'd08-bibliothek-vorschau' );
	} );
	await step( 'd09-vor-dem-veroeffentlichen', async () => {
		const id = wp(
			'post',
			'create',
			'--post_type=page',
			'--post_status=draft',
			'--post_title=Sommerfest 2026',
			`--post_content=<!-- wp:paragraph --><p>Unser Fest war wieder ein voller Erfolg.</p><!-- /wp:paragraph --><!-- wp:image {"id":${ attachment }} --><figure class="wp-block-image"><img src="${ wp( 'post', 'get', attachment, '--field=guid' ) }" alt="" class="wp-image-${ attachment }"/></figure><!-- /wp:image --><!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Danke an alle Helfer</h4><!-- /wp:heading -->`,
			'--porcelain'
		);
		await editor( `post.php?post=${ id }&action=edit` );
		await page
			.locator( '.editor-header' )
			.getByRole( 'button', { name: 'Veröffentlichen', exact: true } )
			.click();
		await page.waitForTimeout( 2000 );
		await shot( 'd09-vor-dem-veroeffentlichen', {
			area: page.locator( '.editor-post-publish-panel' ).first(),
			pad: 0,
		} );
		wp( 'post', 'delete', id, '--force' );
	} );
	await step( 'd10-mediathek-hochladen', async () => {
		await page.goto( `${ URL }/wp-admin/media-new.php` );
		await mark(
			page.locator( '#drag-drop-area, #plupload-upload-ui' ).first()
		);
		await shot( 'd10-mediathek-hochladen' );
	} );
	await step( 'd11-bild-beschreibung', async () => {
		await page.goto( `${ URL }/wp-admin/upload.php?item=${ attachment }` );
		await page.waitForTimeout( 2500 );
		await mark(
			page
				.locator(
					'#attachment-details-two-column-alt-text, [data-setting="alt"] textarea'
				)
				.first()
		);
		await shot( 'd11-bild-beschreibung', { photo: true } );
	} );
	await step( 'd12-beitrag', async () => {
		await editor( 'post-new.php' );
		const frame = page.frameLocator( 'iframe[name="editor-canvas"]' );
		await frame
			.getByRole( 'textbox', { name: /Titel hinzufügen/ } )
			.fill( 'Unser Sommerfest' );
		await page.waitForTimeout( 600 );
		await panel( 'Kategorien' );
		await mark(
			page
				.locator( '.editor-header' )
				.getByRole( 'button', { name: 'Veröffentlichen', exact: true } )
		);
		await shot( 'd12-beitrag' );
	} );
	await step( 'd13-schnellstart-galerie', async () => {
		await admin( '/schnellstart/galerie' );
		await page
			.locator( '.vw-app input[type="text"]' )
			.first()
			.fill( 'Sommerfest 2026' );
		await btn( 'Weiter' ).click();
		await page.waitForTimeout( 1000 );
		await mark( btn( 'Fotos aus der Mediathek wählen' ) );
		await shot( 'd13-schnellstart-galerie' );
	} );
	await step( 'd14-block-einfuegen', async () => {
		await editor( `post.php?post=${ ids.Bildergalerie }&action=edit` );
		await page
			.getByRole( 'button', { name: 'Block-Inserter', exact: true } )
			.click();
		await page.waitForTimeout( 800 );
		await page.getByRole( 'searchbox' ).first().fill( 'Slider' );
		await page.waitForTimeout( 1500 );
		await shot( 'd14-block-einfuegen' );
	} );
	await step( 'd15-sprachfassungen', async () => {
		await editor( `post.php?post=${ ids[ 'Über uns' ] }&action=edit` );
		const p = await panel( 'Fassungen in anderer Sprachform' );
		await shot( 'd15-sprachfassungen', { area: p, pad: 0 } );
	} );

	// --- Vereinsinhalte -----------------------------------------------------------------------
	await step( 'e01-projekte-liste', async () => {
		await page.goto( `${ URL }/wp-admin/edit.php?post_type=vw_project` );
		await prepare( page );
		await mark( page.locator( '.page-title-action' ) );
		await shot( 'e01-projekte-liste' );
	} );
	await step( 'e02-projekt', async () => {
		await editor( `post.php?post=${ ids.Snoezelraum }&action=edit` );
		await panel( 'Projektangaben' );
		await shot( 'e02-projekt' );
	} );
	await step( 'e03-termin', async () => {
		await editor(
			`post.php?post=${ ids[ 'Sommerfest im Haus Beispielhof' ] }&action=edit`
		);
		await panel( 'Termin und Ort' );
		await shot( 'e03-termin' );
	} );
	await step( 'e04-wiederholung', async () => {
		await editor(
			`post.php?post=${ ids[ 'Sprechzeit des Vereins' ] }&action=edit`
		);
		await panel( 'Wiederholung' );
		await shot( 'e04-wiederholung' );
	} );
	await step( 'e05-person', async () => {
		await editor(
			`post.php?post=${ ids[ 'Susanne Beispiel' ] }&action=edit`
		);
		await panel( 'Person' );
		await shot( 'e05-person' );
	} );
	await step( 'e06-partner', async () => {
		await editor(
			`post.php?post=${ ids[ 'Bäckerei Beispiel' ] }&action=edit`
		);
		await panel( 'Partner' );
		await shot( 'e06-partner' );
	} );
	await step( 'e07-formular', async () => {
		await editor(
			`post.php?post=${ ids.Kontakt }&action=edit&post_type=vw_form`
		);
		await panel( 'Versand und Speicherung' );
		await shot( 'e07-formular' );
	} );
	await step( 'e08-formulare-verwalten', async () => {
		await admin( '/verwalten/formulare' );
		await shot( 'e08-formulare-verwalten' );
	} );
	await step( 'e09-spenden', async () => {
		await admin( '/verwalten/spenden' );
		await shot( 'e09-spenden' );
	} );

	// --- Webseite verwalten -------------------------------------------------------------------
	for ( const [ name, route ] of [
		[ 'g01-vereinsdaten', '/verwalten/vereinsdaten' ],
		[ 'g02-module', '/verwalten/module' ],
		[ 'g03-werkzeuge', '/verwalten/werkzeuge' ],
		[ 'g04-import-export', '/verwalten/import-export' ],
		[ 'g05-datenschutz', '/verwalten/datenschutz' ],
		[ 'g06-einstellungen', '/verwalten/einstellungen' ],
		[ 'g07-verwalten', '/verwalten' ],
		[ 'g08-gestalten', '/gestalten' ],
	] ) {
		await step( name, async () => {
			await admin( route );
			await shot( name );
		} );
	}

	// --- Entwurf, Vorschau, Veröffentlichen, frühere Version (verändert die Gestaltung, daher zuletzt)
	await step( 'h01-entwurf', async () => {
		await admin( '/gestalten/farben' );
		await page
			.locator( '.vw-main label', { hasText: 'Besonders klar' } )
			.first()
			.click();
		await page.waitForTimeout( 1500 );
		await mark(
			page
				.locator( '.vw-header' )
				.getByText( /Entwurf/ )
				.first()
		);
		await mark(
			page
				.locator( '.vw-main' )
				.getByRole( 'button', { name: 'Vorschau', exact: true } )
				.first()
		);
		await mark(
			page
				.locator( '.vw-main' )
				.getByRole( 'button', { name: 'Veröffentlichen', exact: true } )
				.first()
		);
		await shot( 'h01-entwurf' );
		await page
			.locator( '.vw-main' )
			.getByRole( 'button', { name: 'Veröffentlichen', exact: true } )
			.first()
			.click();
		await page.waitForTimeout( 800 );
		await shot( 'h02-veroeffentlichen-rueckfrage' );
		const dialog = page.locator( '[role="dialog"]' );
		if ( await dialog.isVisible().catch( () => false ) ) {
			await dialog
				.getByRole( 'button', { name: /Veröffentlichen/ } )
				.first()
				.click();
		}
		await page.waitForTimeout( 2500 );
		await admin( '/gestalten/farben' );
		const versions = page
			.locator( '.vw-main h2', { hasText: 'Gestaltungsversionen' } )
			.first();
		await versions.scrollIntoViewIfNeeded();
		await mark(
			page
				.locator( '.vw-main' )
				.getByRole( 'button', { name: /Wiederherstellen/ } )
				.first()
		);
		await shot( 'h03-fruehere-version' );
		await unmark();
		// Ursprüngliche Farben wiederherstellen.
		await page
			.locator( '.vw-main' )
			.getByRole( 'button', { name: /Wiederherstellen/ } )
			.first()
			.click();
		await page.waitForTimeout( 800 );
		const confirm = page.locator( '[role="dialog"]' );
		if ( await confirm.isVisible().catch( () => false ) ) {
			await confirm
				.getByRole( 'button', { name: /Wiederherstellen/ } )
				.first()
				.click();
			await page.waitForTimeout( 2000 );
		}
	} );
	await ctx.close();
}

// ---------------------------------------------------------------------------------------------
// Teil C: die Webseite, wie Besucher sie sehen (Computer und Smartphone)
// ---------------------------------------------------------------------------------------------
{
	const desk = await browser.newContext( {
		viewport: { width: 1280, height: 800 },
		reducedMotion: 'reduce',
		locale: 'de-DE',
	} );
	page = await desk.newPage();
	await step( 'f01-webseite', async () => {
		await page.goto( `${ URL }/` );
		await page.waitForTimeout( 2500 );
		await shot( 'f01-webseite', { photo: true } );
	} );
	await step( 'f02-werkzeugleiste', async () => {
		await page.goto( `${ URL }/` );
		await page.waitForLoadState( 'networkidle' );
		const open = page
			.getByRole( 'button', { name: /Alle Hilfen|Bedienungshilfen/ } )
			.first();
		await open.click().catch( () => {} );
		await page.waitForTimeout( 800 );
		await shot( 'f02-werkzeugleiste', { photo: true } );
	} );
	await step( 'f03-spendenbox', async () => {
		await page.goto( `${ URL }/spenden/` );
		await page.waitForLoadState( 'networkidle' );
		const box = page.locator( '.wp-block-wir-mittendrin-donation' ).first();
		await box.scrollIntoViewIfNeeded();
		await shot( 'f03-spendenbox', { area: box, pad: 16 } );
	} );
	await step( 'f04-termin', async () => {
		await page.goto(
			`${ URL }/?p=${ ids[ 'Sommerfest im Haus Beispielhof' ] }`
		);
		await page.waitForLoadState( 'networkidle' );
		await shot( 'f04-termin', { photo: true } );
	} );
	await desk.close();

	const phone = await browser.newContext( {
		viewport: { width: 390, height: 844 },
		deviceScaleFactor: 1,
		isMobile: true,
		hasTouch: true,
		reducedMotion: 'reduce',
		locale: 'de-DE',
	} );
	page = await phone.newPage();
	await step( 'f05-smartphone', async () => {
		await page.goto( `${ URL }/` );
		await page.waitForLoadState( 'networkidle' );
		await shot( 'f05-smartphone', { photo: true } );
	} );
	await step( 'f06-smartphone-menue', async () => {
		await page.goto( `${ URL }/` );
		await page.waitForLoadState( 'networkidle' );
		await page
			.locator( '.wp-block-navigation__responsive-container-open' )
			.first()
			.click();
		await page.waitForTimeout( 800 );
		await shot( 'f06-smartphone-menue' );
	} );
	await phone.close();
}

await browser.close();
console.log( `${ count } Bildschirmfotos in ${ path.relative( ROOT, RAW ) }` );
if ( failed.length ) {
	console.error( `Nicht aufgenommen: ${ failed.join( ', ' ) }` );
	process.exitCode = 1;
}
