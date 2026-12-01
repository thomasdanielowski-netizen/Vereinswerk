/**
 * T-PERF-FONTS (Freigabe 21, Teil): Schriften in zwei Teilmengen, emuliert.
 *
 * - Eine Seite nur mit deutschem Text (ä, ö, ü, ß, „ “, –, €) lädt keine Latin-Ext-Datei.
 * - Eine Seite mit Namen aus Polen, Tschechien und der Türkei („Łódź“, „Žižkov“, „Şişli“) lädt die
 *   Latin-Ext-Datei; die Zeichen stehen danach in der Schrift des Designs bereit
 *   (`document.fonts.check`), nicht in einer Ersatzschrift.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

const LOGGED_OUT = { cookies: [], origins: [] };

const paragraph = ( text ) =>
	`<!-- wp:heading --><h2 class="wp-block-heading">${ text }</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>${ text }</p><!-- /wp:paragraph -->`;

test.describe( 'Schriften in Latin und Latin-Ext', () => {
	test.describe.configure( { mode: 'serial' } );
	const pages = {};

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		for ( const [ key, text ] of Object.entries( {
			deutsch: 'Grüße aus der Straße – „Sommerfest“ für 5 € (ÄÖÜ)',
			europa: 'Partnerschaft mit Łódź, Žižkov und Şişli',
		} ) ) {
			const page = await createPage(
				requestUtils,
				`Schrift ${ key }`,
				paragraph( text ),
				'publish'
			);
			pages[ key ] = page;
		}
	} );

	test.afterAll( async ( { requestUtils } ) => {
		for ( const page of Object.values( pages ) ) {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ page.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	/**
	 * Seite aufrufen und die geladenen Schriftdateien sammeln.
	 *
	 * @param {import('@playwright/test').Browser} browser Browser.
	 * @param {string}                             link    Adresse.
	 */
	async function visit( browser, link ) {
		const context = await browser.newContext( {
			storageState: LOGGED_OUT,
		} );
		const page = await context.newPage();
		const fonts = [];
		page.on( 'request', ( req ) => {
			if ( req.url().endsWith( '.woff2' ) ) {
				fonts.push( req.url().split( '/' ).pop() );
			}
		} );
		await page.goto( new URL( link ).pathname, {
			waitUntil: 'networkidle',
		} );
		await page.evaluate( () => document.fonts.ready );
		return { context, page, fonts };
	}

	test( 'deutscher Text lädt nur Latin, osteuropäische Namen zusätzlich Latin-Ext (T-PERF-FONTS)', async ( {
		browser,
	} ) => {
		const german = await visit( browser, pages.deutsch.link );
		expect( german.fonts.length ).toBeGreaterThan( 0 );
		expect(
			german.fonts.filter( ( f ) => f.endsWith( '-ext.woff2' ) ),
			'keine Latin-Ext-Datei für deutschen Text'
		).toEqual( [] );
		await german.context.close();

		const europe = await visit( browser, pages.europa.link );
		expect(
			europe.fonts.filter( ( f ) => f.endsWith( '-ext.woff2' ) ).length,
			'Latin-Ext-Datei geladen'
		).toBeGreaterThan( 0 );
		const ready = await europe.page.evaluate( () => {
			const family = window
				.getComputedStyle( document.querySelector( 'main p' ) )
				.fontFamily.split( ',' )[ 0 ]
				.trim();
			return {
				family,
				ok: document.fonts.check( `16px ${ family }`, 'ŁŽŞş' ),
			};
		} );
		expect( ready.ok, `Zeichen in ${ ready.family } verfügbar` ).toBe(
			true
		);
		await europe.context.close();
	} );
} );
