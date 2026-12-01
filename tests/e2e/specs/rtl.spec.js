/**
 * T-VIS-RTL (Paket 8-1, A41.12): Darstellung von rechts nach links ohne Layoutbruch, emuliert.
 *
 * Die Testumgebung schaltet mit `?wm_rtl=1` die Schreibrichtung um wie eine RTL-Sprache
 * (tests/e2e/fixtures/vw-e2e-rtl.php, ohne Sprachpaket). Geprüft in allen vier Designs bei 320,
 * 390 und 1440 px: `dir="rtl"`, kein horizontaler Überlauf, Überschriften und Fließtext
 * rechtsbündig, Kopf- und Fußbereich sichtbar, kein Inhalt links oder rechts außerhalb des
 * Bildschirms. Ganzseiten-Aufnahmen bei 390 und 1440 px für die Sichtprüfung unter
 * test-results/visual/rtl/.
 */
const path = require( 'path' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const PATTERNS = [
	'hero-bild-rechts',
	'abschnitt-zwei-spalten',
	'abschnitt-drei-spalten',
	'abschnitt-vorteile',
	'abschnitt-zeitleiste',
	'abschnitt-faq',
	'abschnitt-kontakt',
];
const OUT = path.join( __dirname, '../../../test-results/visual/rtl' );

test.describe( 'Rechts nach links (8-1)', () => {
	test.describe.configure( { mode: 'serial' } );
	let link = '';
	let id = 0;

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		const page = await createPage(
			requestUtils,
			'Seite von rechts nach links',
			PATTERNS.map(
				( p ) => `<!-- wp:pattern {"slug":"wir-mittendrin/${ p }"} /-->`
			).join( '\n\n' ),
			'publish'
		);
		link = new URL( page.link ).pathname;
		id = page.id;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		if ( id ) {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: RTL ohne Layoutbruch (T-VIS-RTL)`, async ( {
			browser,
			requestUtils,
		} ) => {
			await requestUtils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design },
			} );
			for ( const width of [ 320, 390, 1440 ] ) {
				const visitor = await browser.newContext( {
					storageState: { cookies: [], origins: [] },
					viewport: { width, height: 900 },
				} );
				const page = await visitor.newPage();
				for ( const url of [ `${ link }?wm_rtl=1`, '/?wm_rtl=1' ] ) {
					const where = `${ design } ${ url } bei ${ width } px`;
					const response = await page.goto( url );
					expect( response.status(), where ).toBe( 200 );
					await expect( page.locator( 'html' ) ).toHaveAttribute(
						'dir',
						'rtl'
					);
					const result = await page.evaluate( () => {
						const root = document.documentElement;
						const outside = [
							...document.querySelectorAll(
								'main h1, main h2, main h3, main p, main img, main .wp-block-button'
							),
						]
							.filter( ( el ) => {
								const r = el.getBoundingClientRect();
								return (
									r.width > 0 &&
									( r.left < -1 ||
										r.right > root.clientWidth + 1 )
								);
							} )
							.map( ( el ) => el.outerHTML.slice( 0, 80 ) );
						const aligned = [
							...document.querySelectorAll( 'main p, main h2' ),
						]
							.filter(
								( el ) =>
									el.getBoundingClientRect().width > 0 &&
									! el.closest(
										'.has-text-align-center, .is-content-justification-center'
									)
							)
							.map(
								( el ) =>
									window.getComputedStyle( el ).textAlign
							)
							.filter(
								( a ) =>
									! [
										'start',
										'right',
										'center',
										'justify',
									].includes( a )
							);
						return {
							overflow: root.scrollWidth - root.clientWidth,
							outside,
							aligned,
						};
					} );
					expect(
						result.overflow,
						`${ where }: Überlauf`
					).toBeLessThanOrEqual( 0 );
					expect( result.outside, `${ where }: außerhalb` ).toEqual(
						[]
					);
					expect( result.aligned, `${ where }: Ausrichtung` ).toEqual(
						[]
					);
					await expect(
						page.locator( 'header.wp-block-template-part' )
					).toBeVisible();
					await expect(
						page.locator( 'footer.wp-block-template-part' )
					).toBeAttached();
				}
				if ( 320 !== width ) {
					await page.goto( `${ link }?wm_rtl=1` );
					await page.screenshot( {
						path: path.join( OUT, `${ design }-${ width }.jpg` ),
						fullPage: true,
						quality: 70,
						type: 'jpeg',
					} );
				}
				await visitor.close();
			}
		} );
	}
} );
