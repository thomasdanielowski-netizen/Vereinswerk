/**
 * T-E2E-WIZARD, T-E2E-WIZARD-NO-OVERWRITE (Phase 4b-2, A07): Einrichtungsassistent mit neun
 * Bildschirmen, die alle 13 Punkte aus A07.03–15 abdecken; „Später fortsetzen“; nichts wird
 * überschrieben, neue Seiten entstehen als Entwurf.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage, getContent } = require( './helpers' );

const STEPS = [
	'Your club',
	'Logo',
	'Design',
	'Colours and font',
	'Contact',
	'Pages',
	'Navigation',
	'Home page',
	'Summary',
];

test.describe( 'Einrichtungsassistent', () => {
	let existing;

	test.beforeEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/setup/restart',
			method: 'POST',
		} );
		existing = await createPage(
			requestUtils,
			'Kontakt',
			'<!-- wp:paragraph --><p>Unser eigener Kontakttext</p><!-- /wp:paragraph -->',
			'publish'
		);
	} );

	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
	} );

	test( 'führt durch neun Schritte, setzt fort und überschreibt nichts', async ( {
		page,
		requestUtils,
	} ) => {
		await page.goto( '/wp-admin/admin.php?page=wir-mittendrin#/assistent' );
		const steps = page.getByRole( 'navigation', { name: 'Setup steps' } );
		await expect( steps.getByRole( 'button' ) ).toHaveText(
			STEPS.map( ( s, i ) => `${ i + 1 }${ s }` )
		);
		await expect( page.getByText( 'Step 1 of 9' ) ).toBeVisible();

		// 1: Name und Kurzbeschreibung (A07.03, A07.04).
		await page
			.getByLabel( 'What does your club do? (one or two sentences)' )
			.fill( 'Wir bringen Menschen zusammen.' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		// 2: Logo überspringen (A07.05, A07.18); der Fokus springt zur Überschrift des Schritts.
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Logo' } )
		).toBeFocused();
		await page.getByRole( 'button', { name: 'Skip' } ).click();
		// 3: Design (A07.06) – Vorschau vorhanden.
		await expect(
			page.getByRole( 'link', { name: /^Preview “/ } )
		).toBeVisible();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Colours and font' } )
		).toBeVisible();
		// „Später fortsetzen“ speichert den Stand (A07.17/18).
		await page.getByRole( 'button', { name: 'Continue later' } ).click();
		await expect( page ).toHaveURL( /#\/$/ );
		await expect(
			page.getByRole( 'link', { name: 'Continue setup (step 4 of 9)' } )
		).toBeVisible();
		await page
			.getByRole( 'link', { name: 'Continue setup (step 4 of 9)' } )
			.click();
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Colours and font' } )
		).toBeVisible();

		// 4: Farbset und Schrift (A07.07, A07.08).
		await expect(
			page.getByRole( 'group', { name: 'Colours' } )
		).toBeVisible();
		await expect(
			page.getByRole( 'group', { name: 'Font' } )
		).toBeVisible();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Contact' } )
		).toBeVisible();
		// 5: Kontakt (A07.09).
		await page
			.getByLabel( 'Email address for enquiries' )
			.fill( 'info@example.org' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Pages' } )
		).toBeVisible();
		// 6: Seiten (A07.10) – vorhandene Seite wird erkannt (A07.19), Beispieltexte (A07.13).
		await expect(
			page.getByText( '“Kontakt” already exists.' )
		).toBeVisible();
		await expect(
			page.getByLabel( 'Use the existing page (recommended)' )
		).toBeChecked();
		await expect(
			page.getByLabel( 'Legal notice (required)' )
		).toBeDisabled();
		await expect(
			page.getByLabel( 'Fill new pages with sample texts' )
		).toBeChecked();
		await page.getByLabel( 'Donate' ).uncheck();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		// 7: Navigation (A07.11) – vorhandenes Menü bleibt unangetastet.
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Navigation' } )
		).toBeVisible();
		const keep = page.getByLabel( 'Leave the menu unchanged' );
		if ( await keep.isVisible() ) {
			await keep.check();
		}
		await page.getByRole( 'button', { name: 'Next' } ).click();
		// 8: Startseite (A07.12) – neue Startseite als Entwurf.
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Home page' } )
		).toBeVisible();
		await page.getByLabel( /Create a (new )?home page as a draft/ ).check();
		await expect(
			page.getByRole( 'group', { name: 'Layout of the new home page' } )
		).toBeVisible();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		// 9: Zusammenfassung mit Vorschau (A07.14) und Abschluss (A07.15).
		await expect(
			page.getByRole( 'heading', { level: 1, name: 'Summary' } )
		).toBeVisible();
		await expect( page.getByText( 'New pages (draft):' ) ).toBeVisible();
		await expect(
			page.getByRole( 'link', { name: 'Preview the design' } )
		).toBeVisible();
		await page.getByRole( 'button', { name: 'Finish setup' } ).click();
		await expect(
			page.getByRole( 'heading', {
				name: 'Done! Your website is set up.',
			} )
		).toBeVisible();
		await expect(
			page.getByText( 'The previous design was backed up.', {
				exact: false,
			} )
		).toBeVisible();

		// Nichts überschrieben, neue Seiten als Entwurf.
		expect(
			( await getContent( requestUtils, existing.id ) ).raw
		).toContain( 'Unser eigener Kontakttext' );
		const pages = await requestUtils.rest( {
			path: '/wp/v2/pages',
			params: { status: 'publish,draft', per_page: 50, context: 'edit' },
		} );
		const slugs = pages.map( ( p ) => `${ p.slug }:${ p.status }` );
		expect( slugs ).toContain( 'kontakt:publish' );
		expect( slugs ).toContain( 'impressum:draft' );
		expect( slugs ).toContain( 'startseite:draft' );
		expect(
			slugs.filter( ( s ) => s.startsWith( 'kontakt' ) )
		).toHaveLength( 1 );
		expect( slugs.some( ( s ) => s.startsWith( 'spenden' ) ) ).toBe(
			false
		);
		const state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/setup',
		} );
		expect( state.state.status ).toBe( 'done' );
	} );
} );
