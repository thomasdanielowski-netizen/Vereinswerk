/**
 * T-VIS-PATTERNS (Phase 4b-2): Startsatz der Vorlagenbibliothek in allen vier Designs.
 *
 * Je Design eine Seite mit allen Abschnitten der Bibliothek; geprüft werden in 1440 und 390 px:
 * kein horizontaler Überlauf, keine schweren axe-Verstöße, keine fremden Hosts. Pixelvergleich
 * je Abschnitt (Baseline in __snapshots__, CI-maßgeblich, ADR-023); Ganzseiten-Aufnahmen für
 * die Sichtprüfung unter test-results/visual/vorlagen/.
 *
 * Test-IDs (Testkatalog): T-A11Y-PATTERNS, T-VIS-HERO, T-VIS-BOX, T-VIS-GALLERY, T-VIS-SLIDER.
 */
const path = require( 'node:path' );
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const WIDTHS = [
	{ width: 1440, height: 900 },
	{ width: 390, height: 844 },
];
const SHOTS = path.join( __dirname, '../../test-results/visual/vorlagen' );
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

test.describe( 'Vorlagen in allen Designs (T-VIS-PATTERNS)', () => {
	test.describe.configure( { mode: 'serial' } );
	let pageUrl;
	let slugs = [];

	test.beforeAll( async () => {
		const { context, utils } = await rest();
		const library = await utils.rest( {
			path: '/wir-mittendrin/v1/library',
		} );
		const patterns = await utils.rest( {
			path: '/wp/v2/block-patterns/patterns',
		} );
		// Ganze Seiten und Startseiten prüft pages.visual.js (T-VIS-PAGE-TEMPLATES).
		const sections = library.items.filter(
			( i ) =>
				! i.categories.some( ( c ) =>
					[
						'wir-mittendrin-startseiten',
						'wir-mittendrin-seiten',
					].includes( c )
				)
		);
		slugs = sections.map( ( i ) => i.name.split( '/' )[ 1 ] );
		// Jeder Abschnitt in einer eigenen Gruppe mit Kennung, damit er einzeln geprüft werden kann.
		const content = sections
			.map( ( i ) => {
				const pattern = patterns.find( ( p ) => p.name === i.name );
				const slug = i.name.split( '/' )[ 1 ];
				return `<!-- wp:group {"anchor":"vorlage-${ slug }","align":"full","className":"vw-test-vorlage","layout":{"type":"default"}} --><div id="vorlage-${ slug }" class="wp-block-group alignfull vw-test-vorlage">${ pattern.content }</div><!-- /wp:group -->`;
			} )
			.join( '\n\n' );
		const existing = await utils.rest( {
			path: '/wp/v2/pages',
			params: { slug: 'vorlagen-galerie', status: 'publish,draft' },
		} );
		for ( const old of existing ) {
			await utils.rest( {
				path: `/wp/v2/pages/${ old.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
		const created = await utils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: {
				title: 'Vorlagen',
				slug: 'vorlagen-galerie',
				status: 'publish',
				content,
			},
		} );
		// Fester Kalendermonat ohne „heute“ (Veranstaltungskalender, Phase 6a): Referenzbilder
		// hängen nicht vom Tagesdatum ab.
		pageUrl = `${ new URL( created.link ).pathname }?wm-month=2030-06`;
		await context.dispose();
	} );

	test.afterAll( async () => {
		const { context, utils } = await rest();
		await utils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		await context.dispose();
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: alle Abschnitte`, async ( { browser } ) => {
			test.setTimeout( 240_000 );
			const { context: api, utils } = await rest();
			await utils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design },
			} );
			await api.dispose();
			for ( const viewport of WIDTHS ) {
				const context = await browser.newContext( {
					viewport,
					deviceScaleFactor: 1,
					locale: 'de-DE',
					// Ruhige, reproduzierbare Aufnahmen: keine Animationen, kein Hochzählen,
					// kein weiches Scrollen (Phase 5a).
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
				await page.goto( pageUrl, { waitUntil: 'networkidle' } );
				await page.addStyleTag( {
					content:
						// Fixierter Kopfbereich (z. B. Lebensfreude) bleibt im Fluss, damit er
						// Aufnahmen einzelner Abschnitte je nach Scrollposition nicht überdeckt.
						'*,*::before,*::after{transition:none!important;animation:none!important}header.wp-block-template-part{position:relative!important}',
				} );
				await page.evaluate( async () => {
					for (
						let y = 0;
						y < document.body.scrollHeight;
						y += 600
					) {
						window.scrollTo( 0, y );
						await new Promise( ( r ) => setTimeout( r, 30 ) );
					}
					window.scrollTo( 0, 0 );
					await document.fonts.ready;
				} );
				expect( external, 'keine externen Anfragen' ).toEqual( [] );
				const overflow = await page.evaluate(
					() =>
						document.documentElement.scrollWidth - window.innerWidth
				);
				expect( overflow, `Überlauf bei ${ viewport.width }px` ).toBe(
					0
				);
				const axe = await new AxeBuilder( { page } )
					.include( 'main' )
					.withTags( TAGS )
					.analyze();
				const severe = axe.violations
					.filter( ( v ) =>
						[ 'serious', 'critical' ].includes( v.impact )
					)
					.map( ( v ) => `${ v.id }: ${ v.nodes.length }×` );
				expect(
					severe,
					`axe ${ design } ${ viewport.width }px`
				).toEqual( [] );
				// Ganzseiten-Aufnahme für die Sichtprüfung bei 1440 px, in Teilen von höchstens
				// 12 000 px: die Seite mit über 90 Abschnitten ist für die Bildkodierung von Chromium
				// sonst zu hoch.
				if ( viewport.width === 1440 ) {
					const total = await page.evaluate(
						() => document.documentElement.scrollHeight
					);
					for ( let y = 0, n = 1; y < total; y += 12000, n++ ) {
						await page.screenshot( {
							path: path.join(
								SHOTS,
								`${ design }-${ viewport.width }-${ n }.jpg`
							),
							type: 'jpeg',
							quality: 60,
							fullPage: true,
							clip: {
								x: 0,
								y,
								width: viewport.width,
								height: Math.min( 12000, total - y ),
							},
						} );
					}
				}
				if ( viewport.width === 390 ) {
					for ( const slug of slugs ) {
						await expect
							.soft( page.locator( `#vorlage-${ slug }` ) )
							.toHaveScreenshot(
								`vorlage-${ slug }-${ design }-390.png`
							);
					}
				}
				await context.close();
			}
		} );
	}
} );
