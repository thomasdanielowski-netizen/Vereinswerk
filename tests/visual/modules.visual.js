/**
 * T-VIS-ARCHIVES, T-VIS-LOGOS (Phase 6a): Seitenvorlagen, Templates und
 * Darstellungen der Inhaltsmodule in allen vier Designs.
 *
 * Grundlage sind die Beispieldaten (REST /wir-mittendrin/v1/samples); die Termine werden auf
 * feste Daten im Jahr 2030 gesetzt, damit die Referenzbilder nicht vom Tagesdatum abhängen.
 * Geprüft in 1440/1024/768/390/320 px: kein horizontaler Überlauf, keine fremden Hosts; in 1440
 * und 390 px axe ohne schwere Verstöße; genau eine H1 und keine übersprungenen Ebenen. Dazu ein
 * Fall mit sehr langen Texten (Extremtexte, Plan §12). Pixelvergleich des ersten Bildschirms bei
 * 390 px; Ganzseiten-Aufnahmen bei 1440 px unter test-results/visual/module/.
 */
const path = require( 'node:path' );
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const WIDTHS = [ 1440, 1024, 768, 390, 320 ];
const AXE_WIDTHS = [ 1440, 390 ];
const SHOTS = path.join( __dirname, '../../test-results/visual/module' );
const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];
const PAGES = [
	'seite-projekte',
	'seite-kalender',
	'seite-team',
	'seite-vorstand',
	'seite-partner',
	'abschnitt-projekte-liste',
	'abschnitt-projekte-karussell',
	'abschnitt-termine-karten',
	'abschnitt-personen-liste',
	'abschnitt-partner-karussell',
];
const FIXED = {
	Sommerfest: [ '2030-06-15T14:00', '2030-06-15T20:00' ],
	'Summer festival': [ '2030-06-15T14:00', '2030-06-15T20:00' ],
	'Offener Stammtisch': [ '2030-06-04T19:00', '2030-06-04T21:00' ],
	'Open get-together': [ '2030-06-04T19:00', '2030-06-04T21:00' ],
	Mitgliederversammlung: [ '2030-06-27T18:30', '2030-06-27T20:30' ],
	'Annual general meeting': [ '2030-06-27T18:30', '2030-06-27T20:30' ],
	'Herbstputz im Schulgarten': [ '2020-10-10T10:00', '2020-10-10T14:00' ],
	'Autumn clean-up in the school garden': [
		'2020-10-10T10:00',
		'2020-10-10T14:00',
	],
};
const LONG =
	'Donaudampfschifffahrtsgesellschaftskapitänsmützenaufbewahrungsschrank';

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

/**
 * Überschriften im Hauptbereich: Anzahl H1 und übersprungene Ebenen.
 *
 * @param {import('@playwright/test').Page} page Seite.
 */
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

test.describe( 'Inhaltsmodule (T-VIS-ARCHIVES, T-VIS-LOGOS)', () => {
	test.describe.configure( { mode: 'serial' } );
	/** @type {{key:string,url:string}[]} */
	let targets = [];
	const created = [];

	test.beforeAll( async () => {
		test.setTimeout( 180_000 );
		const { context, utils } = await rest();
		// Reste früherer Läufe (auch geänderte Beispieleinträge) entfernen, dann neu anlegen.
		const leftovers = await utils.rest( {
			path: '/wir-mittendrin/v1/samples',
			method: 'DELETE',
		} );
		for ( const kept of leftovers.kept ) {
			await utils.rest( {
				path: `/wp/v2/${ kept.type }/${ kept.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
		await utils.rest( {
			path: '/wir-mittendrin/v1/samples',
			method: 'POST',
		} );
		const events = await utils.rest( {
			path: '/wp/v2/vw_event',
			params: { per_page: 20, context: 'edit' },
		} );
		for ( const event of events ) {
			const fixed = FIXED[ event.title.raw ];
			if ( fixed ) {
				await utils.rest( {
					path: `/wp/v2/vw_event/${ event.id }`,
					method: 'POST',
					data: {
						meta: {
							wm_start: fixed[ 0 ],
							wm_end: fixed[ 1 ],
							wm_timezone: 'Europe/Berlin',
							wm_recurrence:
								event.meta.wm_recurrence?.freq === 'weekly'
									? {
											freq: 'weekly',
											byday: [ 'TU' ],
											end: 'count',
											count: 4,
										}
									: { freq: 'none' },
						},
					},
				} );
			}
		}
		// Extremtexte: sehr langer Titel, langes Wort, lange Funktion.
		const long = await utils.rest( {
			path: '/wp/v2/vw_project',
			method: 'POST',
			data: {
				status: 'publish',
				title: `Ein Projekt mit einem sehr, sehr langen Titel über drei Zeilen und dem Wort ${ LONG }`,
				excerpt: `${ LONG } `.repeat( 6 ),
				meta: { wm_funding_goal: 100000, wm_funding_raised: 99999 },
			},
		} );
		created.push( [ 'vw_project', long.id ] );
		const person = await utils.rest( {
			path: '/wp/v2/vw_person',
			method: 'POST',
			data: {
				status: 'publish',
				title: `Maximiliane ${ LONG }`,
				meta: {
					wm_role_title: `Beauftragte für ${ LONG }`,
					wm_email: 'lang@example.org',
					wm_publish_email: true,
				},
			},
		} );
		created.push( [ 'vw_person', person.id ] );

		for ( const slug of PAGES ) {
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
					title: slug.startsWith( 'seite-' )
						? slug
								.slice( 6 )
								.replace( /^./, ( c ) => c.toUpperCase() )
						: `Abschnitt ${ slug.slice( 10 ) }`,
					slug: `vis-${ slug }`,
					status: 'publish',
					content: `<!-- wp:pattern {"slug":"wir-mittendrin/${ slug }"} /-->`,
				},
			} );
			created.push( [ 'pages', page.id ] );
			const url = new URL( page.link ).pathname;
			targets.push( {
				key: slug,
				url:
					slug === 'seite-kalender'
						? `${ url }?wm-month=2030-06`
						: url,
			} );
		}
		const first = async ( type, params = {} ) =>
			(
				await utils.rest( {
					path: `/wp/v2/${ type }`,
					params: {
						per_page: 1,
						orderby: 'id',
						order: 'asc',
						...params,
					},
				} )
			)[ 0 ];
		const project = await first( 'vw_project' );
		const event = await first( 'vw_event', { search: 'Sommerfest' } );
		const people = await utils.rest( {
			path: '/wp/v2/vw_person',
			params: { per_page: 20, context: 'edit' },
		} );
		const detail = people.find( ( p ) => p.meta.wm_detail_page );
		targets = targets.concat( [
			{ key: 'projekt', url: new URL( project.link ).pathname },
			{
				key: 'projekt-lang',
				url: new URL( long.link ).pathname,
			},
			{
				key: 'projekte-archiv',
				url: new URL( project.link ).pathname.replace( /[^/]+\/$/, '' ),
			},
			{
				key: 'veranstaltung',
				url: new URL( ( event || ( await first( 'vw_event' ) ) ).link )
					.pathname,
			},
			{
				key: 'veranstaltungen-archiv',
				url: new URL(
					( event || ( await first( 'vw_event' ) ) ).link
				).pathname.replace( /[^/]+\/$/, '' ),
			},
			{ key: 'person', url: new URL( detail.link ).pathname },
		] );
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
		// Die Termine wurden geändert; entfernen über die REST-API der Veranstaltungen.
		const events = await utils.rest( {
			path: '/wp/v2/vw_event',
			params: { per_page: 20 },
		} );
		for ( const event of events ) {
			if ( FIXED[ event.title.rendered ] ) {
				await utils.rest( {
					path: `/wp/v2/vw_event/${ event.id }`,
					method: 'DELETE',
					params: { force: true },
				} );
			}
		}
		await utils.rest( {
			path: '/wir-mittendrin/v1/samples',
			method: 'DELETE',
		} );
		await utils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		await context.dispose();
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: Modulseiten, Detailseiten, Übersichten`, async ( {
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
				for ( const width of WIDTHS ) {
					const context = await browser.newContext( {
						viewport: { width, height: 900 },
						deviceScaleFactor: 1,
						locale: 'de-DE',
						reducedMotion: 'reduce',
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
					await page.addStyleTag( {
						content:
							'*,*::before,*::after{transition:none!important;animation:none!important}',
					} );
					await page.evaluate( () => document.fonts.ready );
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
						await page.evaluate( async () => {
							for (
								let y = 0;
								y < document.body.scrollHeight;
								y += 700
							) {
								window.scrollTo( 0, y );
								await new Promise( ( r ) =>
									setTimeout( r, 30 )
								);
							}
							window.scrollTo( 0, 0 );
						} );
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
								`modul-${ target.key }-${ design }-390.png`
							);
					}
					await context.close();
				}
			}
			await api.dispose();
		} );
	}
} );
