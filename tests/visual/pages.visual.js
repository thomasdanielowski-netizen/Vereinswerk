/**
 * T-VIS-PAGE-TEMPLATES, T-VIS-STARTPAGES, T-VIS-ARCHIVES (Phase 5b): alle Seitenvorlagen,
 * Startseiten und Archiv-Templates in allen vier Designs.
 *
 * Je Vorlage eine Seite (ganze Seiten wie aus dem Schnellstart, Startseiten und Landingpage im
 * Template „Seite ohne Titel“), dazu Beitragsübersicht in drei Darstellungen, Kategorie, Suche,
 * 404 und Einzelbeitrag. Geprüft in 1440/1024/768/390/320 px: kein horizontaler Überlauf, keine
 * fremden Hosts; in 1440 und 390 px axe ohne schwere Verstöße; einmal je Seite genau eine H1
 * und keine übersprungenen Überschriftenebenen (A29). Pixelvergleich des ersten Bildschirms bei
 * 390 px (Baseline in __snapshots__); Ganzseiten-Aufnahmen bei 1440 px für die Sichtprüfung
 * unter test-results/visual/seiten/.
 */
const path = require( 'node:path' );
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const WIDTHS = [ 1440, 1024, 768, 390, 320 ];
const AXE_WIDTHS = [ 1440, 390 ];
const SHOTS = path.join( __dirname, '../../test-results/visual/seiten' );
const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];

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
		].filter(
			( h ) => h.offsetParent !== null || h.getClientRects().length > 0
		);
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

test.describe( 'Seiten, Startseiten und Archive (T-VIS-PAGE-TEMPLATES)', () => {
	test.describe.configure( { mode: 'serial' } );
	/** @type {{key:string,url:string,kind:string}[]} */
	let targets = [];
	const created = [];

	test.beforeAll( async () => {
		test.setTimeout( 120_000 );
		const { context, utils } = await rest();
		const library = await utils.rest( {
			path: '/wir-mittendrin/v1/library',
		} );
		const pages = library.items.filter( ( i ) =>
			i.categories.some( ( c ) =>
				[
					'wir-mittendrin-seiten',
					'wir-mittendrin-startseiten',
				].includes( c )
			)
		);
		for ( const item of pages ) {
			const slug = item.name.split( '/' )[ 1 ];
			const home = item.categories.includes(
				'wir-mittendrin-startseiten'
			);
			const old = await utils.rest( {
				path: '/wp/v2/pages',
				params: { slug: `test-${ slug }`, status: 'publish,draft' },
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
					title: item.title.replace( /^[^:]+:\s*/, '' ),
					slug: `test-${ slug }`,
					status: 'publish',
					template: home ? 'page-ohne-titel' : item.template || '',
					content: `<!-- wp:pattern {"slug":"${ item.name }"} /-->`,
				},
			} );
			created.push( page.id );
			targets.push( {
				key: slug,
				url: new URL( page.link ).pathname,
				kind: home ? 'startseite' : 'seite',
			} );
		}
		const posts = await utils.rest( {
			path: '/wp/v2/posts',
			params: { per_page: 1 },
		} );
		const cats = await utils.rest( {
			path: '/wp/v2/categories',
			params: { per_page: 1, hide_empty: true },
		} );
		targets = targets.concat( [
			{ key: 'archiv-karten', url: '/aktuelles/', kind: 'archiv' },
			{
				key: 'archiv-liste',
				url: '/aktuelles/',
				kind: 'archiv',
				layout: 'liste',
			},
			{
				key: 'archiv-magazin',
				url: '/aktuelles/',
				kind: 'archiv',
				layout: 'magazin',
			},
			{
				key: 'archiv-kategorie',
				url: new URL( cats[ 0 ].link ).pathname,
				kind: 'archiv',
			},
			{ key: 'archiv-suche', url: '/?s=Garten', kind: 'archiv' },
			{ key: 'archiv-404', url: '/gibt-es-nicht-5b/', kind: 'archiv' },
			{
				key: 'beitrag',
				url: new URL( posts[ 0 ].link ).pathname,
				kind: 'archiv',
			},
		] );
		await context.dispose();
	} );

	test.afterAll( async () => {
		const { context, utils } = await rest();
		for ( const id of created ) {
			await utils.rest( {
				path: `/wp/v2/pages/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
		await utils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		await setLayout( utils, '' );
		await context.dispose();
	} );

	async function setLayout( utils, layout ) {
		const state = await utils.rest( {
			path: '/wir-mittendrin/v1/settings/layout',
		} );
		const draft = await utils.rest( {
			path: '/wir-mittendrin/v1/settings/layout',
			method: 'PATCH',
			headers: { 'If-Match': `"${ state.etag }"` },
			data: { values: { blog_layout: layout, blog_filter: true } },
		} );
		await utils.rest( {
			path: '/wir-mittendrin/v1/settings/layout/publish',
			method: 'POST',
			headers: { 'If-Match': `"${ draft.etag }"` },
		} );
	}

	for ( const design of DESIGNS ) {
		test( `${ design }: Seiten, Startseiten, Archive`, async ( {
			browser,
		} ) => {
			test.setTimeout( 900_000 );
			const { context: api, utils } = await rest();
			await utils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design },
			} );
			let layout = null;
			for ( const target of targets ) {
				if ( ( target.layout ?? '' ) !== layout ) {
					layout = target.layout ?? '';
					await setLayout( utils, layout );
				}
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
					// Fester Kalendermonat ohne „heute“ (Veranstaltungskalender, Phase 6a).
					const url =
						target.kind === 'archiv'
							? target.url
							: `${ target.url }?wm-month=2030-06`;
					await page.goto( url, { waitUntil: 'networkidle' } );
					await page.addStyleTag( {
						content:
							'*,*::before,*::after{transition:none!important;animation:none!important}',
					} );
					await page.evaluate( () => document.fonts.ready );
					const where = `${ design } ${ target.key } ${ width }px`;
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
						// Bilder mit „loading=lazy“ laden, bevor die Ganzseiten-Aufnahme entsteht.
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
								`seite-${ target.key }-${ design }-390.png`
							);
					}
					await context.close();
				}
			}
			await api.dispose();
		} );
	}
} );
