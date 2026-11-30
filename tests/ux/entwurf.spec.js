/**
 * T-UX-ENTWURF (Phase 4a): Jeder Bildschirm in beiden Modi und vier Breiten ohne schwere
 * axe-Verstöße und ohne horizontalen Überlauf; Tastaturabläufe der Hauptszenarien; Bildschirmfotos.
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const SCREENS = [
	[ 'cockpit', '/' ],
	[ 'inhalte', '/inhalte' ],
	[ 'gestalten', '/gestalten' ],
	[ 'designs', '/gestalten/designs' ],
	[ 'farben', '/gestalten/farben' ],
	[ 'kopfbereich', '/gestalten/kopfbereich' ],
	[ 'boxen', '/gestalten/boxen' ],
	[ 'navigation', '/gestalten/navigation' ],
	[ 'werkzeugleiste', '/gestalten/werkzeugleiste' ],
	[ 'verwalten', '/verwalten' ],
	[ 'hilfe', '/hilfe' ],
	[ 'assistent', '/assistent' ],
	[ 'seitenaufbau', '/editor/seitenaufbau' ],
	[ 'vorlagen', '/editor/vorlagen' ],
	[ 'slideshow', '/editor/slideshow' ],
];
const WIDTHS = [ 1440, 1024, 768, 390 ];
// Die Bildschirmfotos in docs/berichte/phase-4a sind die freigegebene Referenz (Freigabe 6) und
// werden nur auf ausdrücklichen Wunsch neu geschrieben (UX_SHOTS=1); sonst in test-results.
const SHOTS = process.env.UX_SHOTS
	? path.join( __dirname, '../../docs/berichte/phase-4a' )
	: path.join( __dirname, '../../test-results/ux-shots' );

async function open( page, route, mode ) {
	await page.goto( `./#${ route }` );
	await expect( page.locator( '#vw-main' ) ).toBeVisible();
	if ( mode === 'experte' ) {
		// Der Modusschalter sitzt in der Kopfzeile; auf Vollbildseiten über die Übersicht wechseln.
		if (
			! ( await page.getByRole( 'radio', { name: 'Experte' } ).count() )
		) {
			await page.goto( './#/' );
		}
		await page.getByText( 'Experte', { exact: true } ).click();
		await page.goto( `./#${ route }` );
	}
	await page.evaluate( () => document.fonts.ready );
}

for ( const width of WIDTHS ) {
	for ( const mode of [ 'einsteiger', 'experte' ] ) {
		test.describe( `${ width }px, ${ mode }`, () => {
			test.use( { viewport: { width, height: 900 } } );
			for ( const [ name, route ] of SCREENS ) {
				test( name, async ( { page } ) => {
					const errors = [];
					page.on( 'pageerror', ( e ) => errors.push( e.message ) );
					page.on(
						'console',
						( m ) => m.type() === 'error' && errors.push( m.text() )
					);
					await open( page, route, mode );
					const overflow = await page.evaluate(
						() =>
							document.documentElement.scrollWidth -
							window.innerWidth
					);
					expect(
						overflow,
						'kein horizontaler Überlauf'
					).toBeLessThanOrEqual( 0 );
					const results = await new AxeBuilder( { page } )
						.withTags( [
							'wcag2a',
							'wcag2aa',
							'wcag21a',
							'wcag21aa',
							'wcag22aa',
						] )
						.analyze();
					const severe = results.violations
						.filter( ( v ) =>
							[ 'serious', 'critical' ].includes( v.impact )
						)
						.map(
							( v ) =>
								`${ v.id }: ${ v.nodes
									.slice( 0, 2 )
									.map( ( n ) => n.target.join( ' ' ) )
									.join( ', ' ) }`
						);
					expect( severe, 'axe ohne schwere Verstöße' ).toEqual( [] );
					expect( errors ).toEqual( [] );
					if ( width === 1440 || width === 768 ) {
						fs.mkdirSync( SHOTS, { recursive: true } );
						await page.screenshot( {
							path: path.join(
								SHOTS,
								`${ name }-${ mode }-${ width }.jpg`
							),
							type: 'jpeg',
							quality: 70,
							fullPage: true,
						} );
					}
				} );
			}
		} );
	}
}

test.describe( 'Abläufe mit der Tastatur', () => {
	test.use( { viewport: { width: 1440, height: 900 } } );

	test( 'Szenario 10: Design wechseln mit Übersicht und Rückgängig', async ( {
		page,
	} ) => {
		await open( page, '/gestalten/designs' );
		await page
			.getByRole( 'button', { name: 'Klarheit verwenden' } )
			.focus();
		await page.keyboard.press( 'Enter' );
		const dialog = page.getByRole( 'dialog' );
		await expect( dialog ).toContainText( 'Bleibt gleich' );
		await expect( dialog ).toContainText( 'Stand 12. November 2026' );
		await page.keyboard.press( 'Escape' );
		await expect( dialog ).toHaveCount( 0 );
		await page
			.getByRole( 'button', { name: 'Klarheit verwenden' } )
			.click();
		await page
			.getByRole( 'dialog' )
			.getByRole( 'button', { name: 'Design wechseln' } )
			.click();
		const snackbar = page
			.getByTestId( 'notice' )
			.filter( { hasText: '„Klarheit“ ist aktiv' } );
		await expect( snackbar ).toBeVisible();
		await snackbar.getByRole( 'button', { name: 'Rückgängig' } ).click();
		await expect(
			page.locator( '.vw-design-card.is-active' )
		).toContainText( 'Gemeinschaft' );
	} );

	test( 'Szenario 01: Assistent vollständig mit Tastatur', async ( {
		page,
	} ) => {
		await open( page, '/assistent' );
		for ( let step = 1; step < 9; step++ ) {
			await expect(
				page.getByText( `Schritt ${ step } von 9` )
			).toBeVisible();
			await page.getByRole( 'button', { name: 'Weiter' } ).focus();
			await page.keyboard.press( 'Enter' );
		}
		await expect(
			page.getByText( 'Vorhandene Inhalte werden nicht überschrieben.' )
		).toBeVisible();
		await page
			.getByRole( 'button', { name: 'Einrichtung abschließen' } )
			.click();
		await expect(
			page.getByRole( 'heading', { name: /Geschafft/ } )
		).toBeVisible();
	} );

	test( 'Szenarien 14/15: Abschnitt verschieben, ausblenden und rückgängig', async ( {
		page,
	} ) => {
		await open( page, '/editor/seitenaufbau' );
		const sidebar = page.getByRole( 'complementary', {
			name: 'Seitenaufbau',
		} );
		await sidebar
			.getByRole( 'button', {
				name: '„Unser Verein in Zahlen“ nach oben',
			} )
			.click();
		await expect( sidebar.locator( 'li' ).nth( 2 ) ).toContainText(
			'Unser Verein in Zahlen'
		);
		await sidebar
			.getByRole( 'button', { name: '„Banner“ ausblenden' } )
			.click();
		await expect( sidebar.locator( 'li' ).first() ).toContainText(
			'Ausgeblendet'
		);
		await page
			.getByTestId( 'notice' )
			.filter( { hasText: 'ist ausgeblendet' } )
			.getByRole( 'button', { name: 'Rückgängig' } )
			.click();
		await expect( sidebar.locator( 'li' ).first() ).not.toContainText(
			'Ausgeblendet'
		);
	} );

	test( 'Szenarien 13/18: Vorlage anhand der Vorschau einfügen', async ( {
		page,
	} ) => {
		await open( page, '/editor/seitenaufbau' );
		await page
			.getByRole( 'button', { name: 'Abschnitt hinzufügen' } )
			.click();
		const dialog = page.getByRole( 'dialog' );
		await dialog
			.getByRole( 'button', { name: 'Zahlen', exact: true } )
			.click();
		await dialog.getByRole( 'button', { name: /Kennzahlen/ } ).click();
		await expect(
			dialog.getByRole( 'heading', { name: 'Kennzahlen' } )
		).toBeVisible();
		await dialog
			.getByRole( 'button', { name: 'Diese Vorlage einfügen' } )
			.click();
		await expect(
			page
				.getByTestId( 'notice' )
				.filter( { hasText: /„Kennzahlen“ wurde unter/ } )
		).toBeVisible();
		await expect(
			page
				.getByRole( 'complementary', { name: 'Seitenaufbau' } )
				.locator( 'li' )
		).toHaveCount( 7 );
	} );

	test( 'Szenario 03: Farbset wählen erzeugt Entwurf, Verwerfen stellt wieder her', async ( {
		page,
	} ) => {
		await open( page, '/gestalten/farben' );
		await page.getByRole( 'radio', { name: /Kühler/ } ).check();
		await expect(
			page.getByText( /unveröffentlichten Entwurf/ )
		).toBeVisible();
		await page
			.getByRole( 'button', { name: 'Änderungen verwerfen' } )
			.click();
		await expect(
			page.getByText( /unveröffentlichten Entwurf/ )
		).toHaveCount( 0 );
	} );

	test( 'Rollen: Redaktion sieht keine Gestaltung und Verwaltung', async ( {
		page,
	} ) => {
		await open( page, '/' );
		await page.getByText( 'Redaktion', { exact: true } ).click();
		const nav = page.getByRole( 'navigation', { name: 'Wir-mittendrin' } );
		await expect(
			nav.getByRole( 'link', { name: 'Webseite gestalten' } )
		).toHaveCount( 0 );
		await page.goto( './#/gestalten/designs' );
		await expect( page.getByRole( 'heading', { level: 1 } ) ).toContainText(
			'Administratorinnen'
		);
	} );

	test( 'Suche findet Einstellungen über Synonyme', async ( { page } ) => {
		await open( page, '/' );
		await page
			.getByRole( 'searchbox', { name: 'Einstellung suchen' } )
			.fill( 'logo größer' );
		await page.getByRole( 'link', { name: /Logo und Logo-Größe/ } ).click();
		await expect( page.getByRole( 'heading', { level: 1 } ) ).toHaveText(
			'Kopfbereich'
		);
	} );
} );
