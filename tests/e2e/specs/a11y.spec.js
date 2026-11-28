/**
 * T-A11Y-AXE (Grundlage): automatisierte Prüfung mit axe-core (WCAG 2.x A/AA).
 * Ersetzt keine manuellen Prüfungen mit Tastatur und Screenreader (Plan §15).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];

function summarize( violations ) {
	return violations.map(
		( v ) => `${ v.id } (${ v.impact }): ${ v.nodes.length }× – ${ v.help }`
	);
}

test.describe( 'Barrierefreiheit (axe)', () => {
	test( 'Frontend-Startseite: keine schwerwiegenden oder kritischen Verstöße', async ( {
		browser,
	} ) => {
		const context = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await context.newPage();
		for ( const width of [ 1440, 390 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( '/' );
			const result = await new AxeBuilder( { page } )
				.withTags( TAGS )
				.analyze();
			const severe = result.violations.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact )
			);
			expect( summarize( severe ), `Breite ${ width }px` ).toEqual( [] );
		}
		await context.close();
	} );

	test( 'Vereinswerk-Verwaltung: keine schwerwiegenden oder kritischen Verstöße im App-Bereich', async ( {
		admin,
		page,
	} ) => {
		for ( const area of [
			'vereinswerk',
			'vereinswerk-manage',
			'vereinswerk-design',
		] ) {
			await admin.visitAdminPage( 'admin.php', `page=${ area }` );
			await page.locator( '.vw-admin' ).waitFor();
			const result = await new AxeBuilder( { page } )
				.include( '#vereinswerk-admin' )
				.withTags( TAGS )
				.analyze();
			const severe = result.violations.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact )
			);
			expect( summarize( severe ), area ).toEqual( [] );
		}
	} );
} );
