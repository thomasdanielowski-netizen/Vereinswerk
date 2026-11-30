/**
 * T-VIS-PATTERNS, T-A11Y-FORMS (Teilphase 6b): Seiten und Abschnitte mit Formularen, Spendenbox
 * und Einbettungs-Platzhalter in allen vier Designs, dazu ein Formular mit Fehlermeldungen.
 *
 * Geprüft in 1440/1024/768/390/320 px: kein horizontaler Überlauf, keine fremden Hosts (auch
 * nicht vom eingebetteten Video vor dem Klick); in 1440 und 390 px axe ohne schwere Verstöße;
 * genau eine H1 und keine übersprungenen Ebenen (Design Gemeinschaft). Pixelvergleich des ersten
 * Bildschirms bei 390 px; Ganzseiten-Aufnahmen bei 1440 px unter test-results/visual/formulare/.
 */
const path = require( 'node:path' );
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const WIDTHS = [ 1440, 1024, 768, 390, 320 ];
const AXE_WIDTHS = [ 1440, 390 ];
const SHOTS = path.join( __dirname, '../../test-results/visual/formulare' );
const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];
const KINDS = [ 'contact', 'membership', 'application', 'volunteer', 'event' ];
const PAGES = [
	[ 'seite-kontakt-formular', 'Kontakt' ],
	[ 'seite-spenden-online', 'Spenden' ],
	[ 'seite-mitglied-werden-formular', 'Mitglied werden' ],
	[ 'abschnitt-beitrittsantrag', 'Beitrittsantrag' ],
	[ 'abschnitt-ehrenamt-formular', 'Mitmachen' ],
	[ 'abschnitt-veranstaltung-anfrage', 'Räume anfragen' ],
];
const EMBED =
	'<!-- wp:heading --><h2 class="wp-block-heading">Unser Film</h2><!-- /wp:heading --><!-- wp:html --><iframe title="Vereinsfilm" width="560" height="315" src="https://www.youtube.com/embed/abc123"></iframe><!-- /wp:html -->';

async function rest() {
	const context = await request.newContext( {
		baseURL: process.env.WP_BASE_URL,
	} );
	const utils = new RequestUtils( context, {
		storageStatePath: process.env.STORAGE_STATE_PATH,
	} );
	await utils.setupRest();
	return { context, utils };
}

function headings( page ) {
	return page.evaluate( () => {
		const list = [
			...document.querySelectorAll( 'main :is(h1,h2,h3,h4,h5,h6)' ),
		].filter( ( h ) => h.getClientRects().length > 0 );
		let last = 0;
		const skips = [];
		for ( const h of list ) {
			const level = Number( h.tagName[ 1 ] );
			if ( last && level > last + 1 ) {
				skips.push(
					`${ h.tagName }: ${ h.textContent.trim().slice( 0, 40 ) }`
				);
			}
			last = level;
		}
		return { h1: list.filter( ( h ) => h.tagName === 'H1' ).length, skips };
	} );
}

test.describe( 'Formulare, Spenden, Einbettungen (T-VIS-PATTERNS, T-A11Y-FORMS)', () => {
	test.describe.configure( { mode: 'serial' } );
	/** @type {{key:string,url:string,errors?:boolean}[]} */
	const targets = [];
	const created = [];

	test.beforeAll( async () => {
		test.setTimeout( 180_000 );
		const { context, utils } = await rest();
		for ( const kind of KINDS ) {
			const form = await utils.rest( {
				path: '/wir-mittendrin/v1/forms',
				method: 'POST',
				data: { kind },
			} );
			created.push( [ 'vw_form', form.id ] );
		}
		const pages = [
			...PAGES.map( ( [ slug, title ] ) => [
				slug,
				title,
				`<!-- wp:pattern {"slug":"wir-mittendrin/${ slug }"} /-->`,
			] ),
			[ 'einbettung', 'Unser Film', EMBED ],
		];
		for ( const [ slug, title, content ] of pages ) {
			const old = await utils.rest( {
				path: '/wp/v2/pages',
				params: { slug: `vis-${ slug }`, status: 'publish,draft' },
			} );
			for ( const o of old ) {
				await utils.rest( {
					path: `/wp/v2/pages/${ o.id }`,
					method: 'DELETE',
					params: { force: true },
				} );
			}
			const page = await utils.rest( {
				path: '/wp/v2/pages',
				method: 'POST',
				data: {
					title,
					slug: `vis-${ slug }`,
					status: 'publish',
					content,
				},
			} );
			created.push( [ 'pages', page.id ] );
			targets.push( { key: slug, url: new URL( page.link ).pathname } );
		}
		targets.push( {
			key: 'formular-fehler',
			url: targets.find( ( t ) => t.key === 'seite-kontakt-formular' )
				.url,
			errors: true,
		} );
		await context.dispose();
	} );

	test.afterAll( async () => {
		const { context, utils } = await rest();
		for ( const [ type, id ] of created ) {
			await utils
				.rest( {
					path: `/wp/v2/${ type }/${ id }`,
					method: 'DELETE',
					params: { force: true },
				} )
				.catch( () => {} );
		}
		await utils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		await context.dispose();
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: Formulare, Spendenbox, Einbettung`, async ( {
			browser,
		} ) => {
			test.setTimeout( 900_000 );
			const { context: api, utils } = await rest();
			await utils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design },
			} );
			for ( const target of targets ) {
				const widths = target.errors ? [ 1440, 390, 320 ] : WIDTHS;
				for ( const width of widths ) {
					const context = await browser.newContext( {
						viewport: { width, height: 900 },
						deviceScaleFactor: 1,
						locale: 'de-DE',
						reducedMotion: 'reduce',
						storageState: { cookies: [], origins: [] },
					} );
					const page = await context.newPage();
					const external = [];
					page.on( 'request', ( req ) => {
						const url = new URL( req.url() );
						if (
							! [ 'localhost', '127.0.0.1' ].includes(
								url.hostname
							) &&
							! url.protocol.startsWith( 'data' )
						) {
							external.push( req.url() );
						}
					} );
					const response = await page.goto( target.url, {
						waitUntil: 'networkidle',
					} );
					const where = `${ design } ${ target.key } ${ width }px`;
					expect
						.soft( response.status(), `Status ${ where }` )
						.toBe( 200 );
					if ( target.errors ) {
						// Absenden ohne Pflichtangaben: Fehlerübersicht und Feldfehler.
						await page.$eval( '.wm-form__form', ( f ) => {
							f.noValidate = true;
						} );
						await page.fill(
							'[name="wm[email]"]',
							'keine-adresse'
						);
						await page.click( '.wm-form__submit' );
						await page.waitForSelector( '.wm-form__summary', {
							timeout: 20_000,
						} );
						await page.waitForLoadState( 'networkidle' );
					}
					await page.addStyleTag( {
						content:
							'*,*::before,*::after{transition:none!important;animation:none!important;caret-color:transparent!important}',
					} );
					await page.evaluate( () => document.fonts.ready );
					if ( target.errors ) {
						// Fester Ausschnitt: Der kompakte Kopf beim Scrollen (Änderung K-1) misst seine
						// Höhe nach dem Laden; erst danach die Fehlerübersicht an den Anfang holen.
						await page.waitForTimeout( 900 );
						await page
							.locator( '.wm-form__summary' )
							.evaluate( ( el ) =>
								el.scrollIntoView( {
									block: 'start',
									behavior: 'instant',
								} )
							);
						await page.waitForTimeout( 900 );
					}
					expect
						.soft( external, `fremde Hosts ${ where }` )
						.toEqual( [] );
					const overflow = await page.evaluate(
						() =>
							document.documentElement.scrollWidth -
							window.innerWidth
					);
					expect.soft( overflow, `Überlauf ${ where }` ).toBe( 0 );
					if ( AXE_WIDTHS.includes( width ) ) {
						const axe = await new AxeBuilder( { page } )
							.withTags( TAGS )
							.analyze();
						const severe = axe.violations
							.filter( ( v ) =>
								[ 'serious', 'critical' ].includes( v.impact )
							)
							.map( ( v ) => `${ v.id }: ${ v.nodes.length }×` );
						expect.soft( severe, `axe ${ where }` ).toEqual( [] );
					}
					if ( width === 1440 ) {
						if ( design === 'gemeinschaft' ) {
							const h = await headings( page );
							expect
								.soft( h.h1, `genau eine H1: ${ target.key }` )
								.toBe( 1 );
							expect
								.soft(
									h.skips,
									`Überschriftenebenen: ${ target.key }`
								)
								.toEqual( [] );
						}
						await page.screenshot( {
							path: path.join(
								SHOTS,
								`${ design }-${ target.key }-1440.jpg`
							),
							type: 'jpeg',
							quality: 60,
							fullPage: true,
						} );
					}
					if ( width === 390 ) {
						await expect
							.soft( page )
							.toHaveScreenshot(
								`formular-${ target.key }-${ design }-390.png`,
								{
									mask: [
										page.locator( '.wm-donation__qr-code' ),
									],
								}
							);
					}
					await context.close();
				}
			}
			await api.dispose();
		} );
	}
} );
