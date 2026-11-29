/**
 * Webseite verwalten › Import und Export (T-E2E-IMPORT-EXPORT, E02.23, A36):
 * Export als Datei, Import mit Vorschau und Wahl je Bereich, Sicherung vorher.
 */
const fs = require( 'fs' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { openApp, resetSection } = require( './admin-helpers' );

async function publish( requestUtils, section, values ) {
	const state = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }`,
	} );
	const draft = await requestUtils.rest( {
		method: 'PATCH',
		path: `/wir-mittendrin/v1/settings/${ section }`,
		headers: { 'If-Match': `"${ state.etag }"` },
		data: { values },
	} );
	await requestUtils.rest( {
		method: 'POST',
		path: `/wir-mittendrin/v1/settings/${ section }/publish`,
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

test.describe( 'Import und Export', () => {
	test.beforeEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'organization' );
	} );
	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'organization' );
	} );

	test( 'Einstellungen exportieren, ändern, mit Vorschau zurückholen (T-E2E-IMPORT-EXPORT)', async ( {
		page,
		requestUtils,
	} ) => {
		await publish( requestUtils, 'organization', {
			name: 'Export e. V.',
			email: 'info@example.org',
		} );
		await openApp( page, '/verwalten/import-export' );
		await expect(
			page.getByRole( 'heading', { name: 'Import and export', level: 1 } )
		).toBeVisible();

		// Nur Vereinsdaten exportieren. Erst zählen, wenn die Bereiche geladen sind: sonst
		// sind es null Häkchen und alle Bereiche bleiben gewählt (WebKit, CI-Lauf 46296258043).
		await expect(
			page.getByRole( 'checkbox', { name: 'Organisation details' } )
		).toBeVisible();
		const boxes = page
			.locator( '.vw-checkbox-grid' )
			.getByRole( 'checkbox' );
		const count = await boxes.count();
		expect( count ).toBeGreaterThan( 1 );
		for ( let i = 0; i < count; i++ ) {
			await boxes.nth( i ).uncheck();
		}
		await page
			.getByRole( 'checkbox', { name: 'Organisation details' } )
			.check();
		const [ download ] = await Promise.all( [
			page.waitForEvent( 'download' ),
			page.getByRole( 'button', { name: 'Export settings' } ).click(),
		] );
		expect( download.suggestedFilename() ).toMatch(
			/^wir-mittendrin-einstellungen-\d{4}-\d{2}-\d{2}\.json$/
		);
		const file = await download.path();
		const json = JSON.parse( fs.readFileSync( file, 'utf8' ) );
		expect( json.format ).toBe( 'wir-mittendrin-settings' );
		expect( Object.keys( json.payload.sections ) ).toEqual( [
			'organization',
		] );

		// Hier geändert: Name anders, E-Mail leer, Telefon neu.
		await publish( requestUtils, 'organization', {
			name: 'Geändert e. V.',
			email: '',
			phone: '0123 456',
		} );

		await page.locator( '#vw-import-file' ).setInputFiles( file );
		const item = page.locator( '.vw-import-item' ).filter( {
			has: page.getByRole( 'heading', { name: 'Organisation details' } ),
		} );
		await expect( item ).toBeVisible();
		await expect(
			item.getByRole( 'radio', { name: 'Apply' } )
		).toBeChecked();
		await item.getByText( 'Show changes', { exact: true } ).click();
		await expect(
			item.getByRole( 'cell', { name: 'Geändert e. V.' } )
		).toBeVisible();

		// Zusammenführen: nur die leere E-Mail kommt zurück, Name und Telefon bleiben.
		await item.getByText( 'Merge', { exact: true } ).click();
		await page.getByRole( 'button', { name: 'Import…' } ).click();
		await page
			.getByRole( 'dialog' )
			.getByRole( 'button', { name: 'Import', exact: true } )
			.click();
		await expect(
			page.getByText(
				'Import finished. The previous state was backed up.'
			)
		).toBeVisible();
		let state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( state.published.name ).toBe( 'Geändert e. V.' );
		expect( state.published.email ).toBe( 'info@example.org' );
		expect( state.published.phone ).toBe( '0123 456' );

		// Übernehmen: Stand der Datei, fehlende Werte auf den Standard.
		await page.locator( '#vw-import-file' ).setInputFiles( file );
		await expect(
			item.getByRole( 'radio', { name: 'Apply' } )
		).toBeChecked();
		await page.getByRole( 'button', { name: 'Import…' } ).click();
		await page
			.getByRole( 'dialog' )
			.getByRole( 'button', { name: 'Import', exact: true } )
			.click();
		await expect(
			page.locator( '.vw-list' ).getByText( 'Imported.' )
		).toBeVisible();
		state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization',
		} );
		expect( state.published.name ).toBe( 'Export e. V.' );
		expect( state.published.phone ).toBe( '' );

		// Der Stand vor dem Import liegt unter „Werkzeuge“.
		const backups = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/organization/backups',
		} );
		expect( backups.length ).toBeGreaterThan( 0 );
		await openApp( page, '/verwalten/werkzeuge' );
		await expect(
			page.getByRole( 'heading', { name: 'Organisation details' } )
		).toBeVisible();
	} );

	test( 'Fremde oder veränderte Dateien werden abgelehnt', async ( {
		page,
	} ) => {
		await openApp( page, '/verwalten/import-export' );
		await page.locator( '#vw-import-file' ).setInputFiles( {
			name: 'andere.json',
			mimeType: 'application/json',
			buffer: Buffer.from( '{"format":"etwas-anderes","payload":{}}' ),
		} );
		await expect(
			page
				.locator( '#vw-main .components-notice' )
				.getByText( 'This file has a different format.' )
		).toBeVisible();
	} );
} );
