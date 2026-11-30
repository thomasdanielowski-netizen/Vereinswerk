/**
 * T-VIS-ADMIN (Phase 4b-1, ergänzt in 4b-2 um Startseite, Seitenlayouts, Assistent und Schnellstart):
 * Bildschirme der Verwaltung visuell, beide Modi, 1440/768 px, deutsch.
 * Referenz für Abweichungen sind die freigegebenen Entwürfe (docs/berichte/phase-4a/); der
 * Pixelvergleich läuft gegen die in der CI erzeugte Baseline (ADR-023). Veränderliche Angaben
 * (Datum, Zähler, Listen) sind maskiert. Ganzseiten-Aufnahmen: test-results/visual/admin/.
 */
const path = require( 'node:path' );
const { test, expect } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );

const SCREENS = [
	[ 'uebersicht', '/' ],
	[ 'inhalte', '/inhalte' ],
	[ 'gestalten', '/gestalten' ],
	[ 'designs', '/gestalten/designs' ],
	[ 'farben', '/gestalten/farben' ],
	[ 'kopfbereich', '/gestalten/kopfbereich' ],
	[ 'fussbereich', '/gestalten/fussbereich' ],
	[ 'navigation', '/gestalten/navigation' ],
	[ 'boxen', '/gestalten/boxen' ],
	[ 'schrift-layout', '/gestalten/schrift-layout' ],
	[ 'bewegung', '/gestalten/bewegung' ],
	[ 'mobil', '/gestalten/mobil' ],
	[ 'barrierefreiheit', '/gestalten/barrierefreiheit' ],
	[ 'verwalten', '/verwalten' ],
	[ 'vereinsdaten', '/verwalten/vereinsdaten' ],
	[ 'einstellungen', '/verwalten/einstellungen' ],
	[ 'werkzeuge', '/verwalten/werkzeuge' ],
	[ 'hilfe', '/hilfe' ],
	// Phase 4b-2
	[ 'startseite', '/gestalten/startseite' ],
	[ 'seitenlayouts', '/gestalten/seitenlayouts' ],
	[ 'assistent', '/assistent' ],
	[ 'schnellstart', '/schnellstart' ],
];
const SHOTS = path.join( __dirname, '../../test-results/visual/admin' );

test.use( { storageState: process.env.STORAGE_STATE_PATH } );

test.describe( 'Verwaltung (T-VIS-ADMIN)', () => {
	let requestUtils;

	test.beforeAll( async ( { playwright } ) => {
		const context = await playwright.request.newContext( {
			baseURL: process.env.WP_BASE_URL,
			storageState: process.env.STORAGE_STATE_PATH,
		} );
		requestUtils = new RequestUtils( context, {
			storageStatePath: process.env.STORAGE_STATE_PATH,
		} );
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/cockpit/preferences',
			method: 'POST',
			data: { hiddenChecks: [], hiddenSections: [] },
		} );
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: { locale: 'de_DE' },
		} );
	} );

	test.afterAll( async () => {
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: {
				locale: 'en_US',
				meta: { wir_mittendrin_mode: 'beginner' },
			},
		} );
	} );

	for ( const mode of [ 'beginner', 'expert' ] ) {
		for ( const width of [ 1440, 768 ] ) {
			test( `${ mode } ${ width }`, async ( { page } ) => {
				await requestUtils.rest( {
					path: '/wp/v2/users/me',
					method: 'POST',
					data: { meta: { wir_mittendrin_mode: mode } },
				} );
				await page.setViewportSize( { width, height: 900 } );
				for ( const [ name, route ] of SCREENS ) {
					await page.goto(
						`/wp-admin/admin.php?page=wir-mittendrin#${ route }`
					);
					await page
						.locator( '.vw-app #vw-main h1' )
						.first()
						.waitFor();
					await page.waitForLoadState( 'networkidle' );
					await page.evaluate( () => document.fonts.ready );
					const mask = [
						page.locator( '.vw-list__meta' ),
						page.locator( '.vw-list' ),
						page.locator( '.vw-foreign' ),
						page.locator( '#wpadminbar' ),
						page.locator( '.vw-design-card__body .vw-muted' ),
						page.locator( '.vw-current-design img' ),
						page.locator( '.vw-design-card img' ),
						page.locator( '.vw-todo' ),
						page.locator( '.vw-setup' ),
					];
					await page.screenshot( {
						path: path.join(
							SHOTS,
							`${ name }-${ mode }-${ width }.jpg`
						),
						type: 'jpeg',
						quality: 70,
						fullPage: true,
					} );
					await expect
						.soft( page )
						.toHaveScreenshot(
							`admin-${ name }-${ mode }-${ width }.png`,
							{
								mask,
								fullPage: false,
							}
						);
				}
			} );
		}
	}
} );
