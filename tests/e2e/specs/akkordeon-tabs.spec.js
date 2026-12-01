/**
 * T-E2E-ACCORDION-TABS und T-A11Y-ACCORDION-TABS (Paket 8-1): Akkordeon (FAQ) und Registerkarten
 * aus der Vorlagenbibliothek im Frontend, emuliert.
 *
 * - Akkordeon: per Maus und Tastatur (Enter, Leertaste) öffnen und schließen, `aria-expanded`
 *   stimmt, der Inhalt ist nur offen sichtbar.
 * - Registerkarten (manuelle Aktivierung nach dem ARIA-Muster „Tabs“): eine Karte ist gewählt,
 *   Pfeiltasten, Pos1 und Ende bewegen den Fokus im Kreis, Enter/Leertaste oder Klick wählt;
 *   jeweils genau ein Inhalt sichtbar, `aria-selected` stimmt, Tab führt in den Inhalt.
 * - Ohne JavaScript sind alle Inhalte lesbar, jede Karte mit Beschriftung (Befund 8-1: WordPress
 *   blendet die Inhalte ohne JavaScript aus; Korrektur im Theme, inc/Design/NoScript.php).
 * - axe ohne Verstöße der Stufen „serious“ und „critical“ (WCAG 2.2 AA).
 */
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

const CONTENT = [
	'<!-- wp:pattern {"slug":"wir-mittendrin/abschnitt-faq"} /-->',
	'<!-- wp:pattern {"slug":"wir-mittendrin/abschnitt-registerkarten"} /-->',
].join( '\n\n' );

test.describe( 'Akkordeon und Registerkarten (8-1)', () => {
	test.describe.configure( { mode: 'serial' } );
	let link = '';
	let id = 0;

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		const page = await createPage(
			requestUtils,
			'Fragen und Angebote',
			CONTENT,
			'publish'
		);
		link = new URL( page.link ).pathname;
		id = page.id;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		if ( id ) {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	test( 'Akkordeon per Maus und Tastatur (T-E2E-ACCORDION-TABS)', async ( {
		browser,
	} ) => {
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await visitor.newPage();
		await page.goto( link );
		const toggles = page.locator( '.wp-block-accordion-heading__toggle' );
		expect( await toggles.count() ).toBeGreaterThanOrEqual( 3 );
		const first = toggles.first();
		const panel = page.locator( '.wp-block-accordion-panel' ).first();
		await expect( first ).toHaveAttribute( 'aria-expanded', 'false' );
		await expect( panel ).toBeHidden();

		await first.click();
		await expect( first ).toHaveAttribute( 'aria-expanded', 'true' );
		await expect( panel ).toBeVisible();
		await first.click();
		await expect( first ).toHaveAttribute( 'aria-expanded', 'false' );
		await expect( panel ).toBeHidden();

		// Tastatur: Fokus auf den Schalter, Enter öffnet, Leertaste schließt.
		await first.focus();
		await page.keyboard.press( 'Enter' );
		await expect( first ).toHaveAttribute( 'aria-expanded', 'true' );
		await expect( panel ).toBeVisible();
		await page.keyboard.press( 'Space' );
		await expect( first ).toHaveAttribute( 'aria-expanded', 'false' );
		// Tab führt zum nächsten Schalter, nicht in den geschlossenen Inhalt.
		await page.keyboard.press( 'Tab' );
		await expect( toggles.nth( 1 ) ).toBeFocused();
		await visitor.close();
	} );

	test( 'Registerkarten mit Pfeiltasten, Pos1, Ende und Klick (T-E2E-ACCORDION-TABS)', async ( {
		browser,
	} ) => {
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await visitor.newPage();
		await page.goto( link );
		const tabs = page.locator( '.wp-block-tab-list [role="tab"]' );
		const panels = page.locator( '.wp-block-tab-panels [role="tabpanel"]' );
		await expect( tabs ).toHaveCount( 3 );
		const shown = async () => {
			const visible = [];
			for ( let i = 0; i < 3; i++ ) {
				if ( await panels.nth( i ).isVisible() ) {
					visible.push( i );
				}
			}
			return visible;
		};
		await expect( tabs.nth( 0 ) ).toHaveAttribute(
			'aria-selected',
			'true'
		);
		expect( await shown() ).toEqual( [ 0 ] );
		// Die Beschriftung für Besucher ohne JavaScript bleibt verborgen.
		await expect(
			page.locator( '.wm-noscript-label' ).first()
		).toBeHidden();

		// Manuelle Aktivierung (ARIA-Muster „Tabs“): Pfeiltasten, Pos1 und Ende bewegen den Fokus,
		// Enter oder Leertaste wählt die Karte.
		await tabs.nth( 0 ).focus();
		await page.keyboard.press( 'ArrowRight' );
		await expect( tabs.nth( 1 ) ).toBeFocused();
		await page.keyboard.press( 'Enter' );
		await expect( tabs.nth( 1 ) ).toHaveAttribute(
			'aria-selected',
			'true'
		);
		await expect( tabs.nth( 0 ) ).toHaveAttribute(
			'aria-selected',
			'false'
		);
		expect( await shown() ).toEqual( [ 1 ] );

		await page.keyboard.press( 'End' );
		await expect( tabs.nth( 2 ) ).toBeFocused();
		await page.keyboard.press( 'Space' );
		await expect( tabs.nth( 2 ) ).toHaveAttribute(
			'aria-selected',
			'true'
		);
		expect( await shown() ).toEqual( [ 2 ] );
		await page.keyboard.press( 'ArrowRight' );
		await expect( tabs.nth( 0 ) ).toBeFocused();
		await page.keyboard.press( 'End' );
		await page.keyboard.press( 'Home' );
		await expect( tabs.nth( 0 ) ).toBeFocused();
		await page.keyboard.press( 'ArrowLeft' );
		await expect( tabs.nth( 2 ) ).toBeFocused();
		expect( await shown() ).toEqual( [ 2 ] );

		await tabs.nth( 1 ).click();
		await expect( tabs.nth( 1 ) ).toHaveAttribute(
			'aria-selected',
			'true'
		);
		expect( await shown() ).toEqual( [ 1 ] );
		// Nur die gewählte Karte liegt in der Tab-Reihenfolge; Tab führt in den Inhalt.
		await tabs.nth( 1 ).focus();
		await page.keyboard.press( 'Tab' );
		await expect( panels.nth( 1 ) ).toBeFocused();
		await visitor.close();
	} );

	test( 'ohne JavaScript alle Inhalte lesbar (T-E2E-ACCORDION-TABS)', async ( {
		browser,
	} ) => {
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
			javaScriptEnabled: false,
		} );
		const page = await visitor.newPage();
		await page.goto( link );
		for ( const text of [
			'Homework help on Mondays',
			'Hausaufgabenhilfe',
		] ) {
			// Je nach Sprache der Testumgebung steht der Text deutsch oder englisch da.
			const found = page.getByText( text, { exact: false } );
			if ( ( await found.count() ) > 0 ) {
				await expect( found.first() ).toBeVisible();
			}
		}
		const panels = page.locator( '.wp-block-tab-panels [role="tabpanel"]' );
		for ( let i = 0; i < ( await panels.count() ); i++ ) {
			await expect(
				panels.nth( i ),
				`Registerkarte ${ i + 1 }`
			).toBeVisible();
		}
		// Die Kartenleiste wirkt ohne JavaScript nicht; jede Karte trägt ihre Beschriftung.
		await expect( page.locator( '.wp-block-tab-list' ) ).toBeHidden();
		const labels = page.locator( '.wm-noscript-label' );
		await expect( labels ).toHaveCount( await panels.count() );
		for ( let i = 0; i < ( await labels.count() ); i++ ) {
			await expect( labels.nth( i ) ).toBeVisible();
		}
		const accordion = page.locator( '.wp-block-accordion-panel' );
		for ( let i = 0; i < ( await accordion.count() ); i++ ) {
			await expect(
				accordion.nth( i ),
				`Antwort ${ i + 1 }`
			).toBeVisible();
		}
		await visitor.close();
	} );

	test( 'axe ohne schwere Verstöße, offen und geschlossen (T-A11Y-ACCORDION-TABS)', async ( {
		browser,
	} ) => {
		const visitor = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await visitor.newPage();
		await page.goto( link );
		const scan = async () =>
			(
				await new AxeBuilder( { page } )
					.include( '.wp-block-accordion' )
					.include( '.wp-block-tabs' )
					.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa' ] )
					.analyze()
			).violations.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact )
			);
		expect( await scan() ).toEqual( [] );
		await page
			.locator( '.wp-block-accordion-heading__toggle' )
			.first()
			.click();
		await page
			.locator( '.wp-block-tab-list [role="tab"]' )
			.nth( 2 )
			.click();
		expect( await scan() ).toEqual( [] );
		await visitor.close();
	} );
} );
