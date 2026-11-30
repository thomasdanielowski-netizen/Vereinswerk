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

	test( 'Wir-mittendrin-Verwaltung: alle Bildschirme, beide Modi, vier Breiten ohne schwere Verstöße und ohne Überlauf (T-A11Y-ADMIN)', async ( {
		page,
		requestUtils,
		browserName,
	} ) => {
		test.skip(
			browserName !== 'chromium',
			'Umfangreiche axe-Prüfung nur in Chromium.'
		);
		// Rund 30 Bildschirme × 2 Modi × 4 Breiten: in der CI zuletzt 9,5 bis über 10 Minuten.
		test.setTimeout( 1_200_000 );
		const routes = [
			'/',
			'/inhalte',
			'/gestalten',
			'/gestalten/designs',
			'/gestalten/farben',
			'/gestalten/kopfbereich',
			'/gestalten/fussbereich',
			'/gestalten/navigation',
			'/gestalten/boxen',
			'/gestalten/schrift-layout',
			'/gestalten/bewegung',
			'/gestalten/mobil',
			'/gestalten/barrierefreiheit',
			'/gestalten/werkzeugleiste',
			'/verwalten',
			'/verwalten/vereinsdaten',
			'/verwalten/module',
			'/verwalten/einstellungen',
			'/verwalten/werkzeuge',
			'/verwalten/import-export',
			'/hilfe',
			'/gestalten/startseite',
			'/gestalten/seitenlayouts',
			// Vollbild-Routen (Phase 4b-2): Assistent und Schnellstart.
			'/assistent',
			'/schnellstart',
			'/schnellstart/startseite',
			'/schnellstart/seite',
			'/schnellstart/beitrag',
			'/schnellstart/navigation',
		];
		const problems = [];
		for ( const mode of [ 'beginner', 'expert' ] ) {
			await requestUtils.rest( {
				path: '/wp/v2/users/me',
				method: 'POST',
				data: { meta: { wir_mittendrin_mode: mode } },
			} );
			for ( const width of [ 1440, 1024, 768, 390 ] ) {
				await page.setViewportSize( { width, height: 900 } );
				for ( const route of routes ) {
					await page.goto(
						`/wp-admin/admin.php?page=wir-mittendrin#${ route }`
					);
					await page
						.locator( '.vw-app #vw-main h1' )
						.first()
						.waitFor();
					await page.waitForLoadState( 'networkidle' );
					const result = await new AxeBuilder( { page } )
						.include( '#wir-mittendrin-admin' )
						.withTags( TAGS )
						.analyze();
					const severe = result.violations.filter( ( v ) =>
						[ 'serious', 'critical' ].includes( v.impact )
					);
					if ( severe.length ) {
						problems.push(
							`${ mode } ${ width } ${ route }: ${ summarize( severe ).join( '; ' ) }`
						);
					}
					const overflow = await page.evaluate(
						() =>
							document.querySelector( '.vw-app' ).scrollWidth -
							document.querySelector( '.vw-app' ).clientWidth
					);
					if ( overflow > 1 ) {
						problems.push(
							`${ mode } ${ width } ${ route }: horizontaler Überlauf ${ overflow }px`
						);
					}
				}
			}
		}
		await requestUtils.rest( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: { meta: { wir_mittendrin_mode: 'beginner' } },
		} );
		expect( problems ).toEqual( [] );
	} );

	test( 'Dialoge: Fokus im Dialog, Escape schließt, Fokus kehrt zurück (T-A11Y-DIALOG)', async ( {
		page,
	} ) => {
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/designs'
		);
		const trigger = page.getByRole( 'button', { name: 'Reset design' } );
		await trigger.click();
		const dialog = page.getByRole( 'dialog' );
		await expect( dialog ).toBeVisible();
		// Der Fokus liegt im Dialog (WordPress fokussiert den Dialog selbst oder ein Element darin).
		const focusInside = await dialog.evaluate( ( el ) =>
			el.contains( el.ownerDocument.activeElement )
		);
		expect( focusInside ).toBe( true );
		await page.keyboard.press( 'Escape' );
		await expect( dialog ).toHaveCount( 0 );
		await expect( trigger ).toBeFocused();
	} );
} );
