/**
 * Demo- und Beispielinhalte entfernen (T-E2E-DEMO-REMOVE, ADR-021, Q2.01–06):
 * Vorschau, Papierkorb, geänderte Einträge bleiben und lassen sich übernehmen,
 * Bilder erst nach zweiter Bestätigung.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { openApp } = require( './admin-helpers' );

test.describe( 'Beispielinhalte entfernen', () => {
	test.afterEach( async ( { requestUtils } ) => {
		// Aufräumen: übernommene Einträge und alles im Papierkorb.
		for ( const type of [
			'vw_person',
			'vw_partner',
			'vw_project',
			'vw_event',
			'vw_form',
		] ) {
			const items = await requestUtils
				.rest( {
					path: `/wp/v2/${ type }`,
					params: { per_page: 100, status: 'any' },
				} )
				.catch( () => [] );
			for ( const item of items ) {
				await requestUtils
					.rest( {
						method: 'DELETE',
						path: `/wp/v2/${ type }/${ item.id }`,
						params: { force: true },
					} )
					.catch( () => {} );
			}
		}
	} );

	test( 'Vorschau, Papierkorb, Übernehmen, Bilder erst nach Bestätigung (T-E2E-DEMO-REMOVE)', async ( {
		page,
		requestUtils,
	} ) => {
		const created = await requestUtils.rest( {
			method: 'POST',
			path: '/wir-mittendrin/v1/samples',
		} );
		expect( created.created ).toBeGreaterThan( 5 );

		// Eine Person ändern: sie muss stehen bleiben.
		const people = await requestUtils.rest( {
			path: '/wp/v2/vw_person',
			params: { per_page: 1 },
		} );
		await requestUtils.rest( {
			method: 'POST',
			path: `/wp/v2/vw_person/${ people[ 0 ].id }`,
			data: { title: 'Von uns geändert' },
		} );

		await openApp( page, '/verwalten/module' );
		await page
			.getByRole( 'button', { name: 'Remove sample content…' } )
			.click();
		const dialog = page.getByRole( 'dialog' );
		await expect( dialog ).toContainText( 'go to the trash' );
		await expect( dialog ).toContainText( 'Von uns geändert' );
		await expect( dialog ).toContainText( 'changed by you' );
		await dialog.getByRole( 'button', { name: 'Move to trash' } ).click();
		await expect(
			page.getByRole( 'status' ).getByText( /moved to the trash/ )
		).toBeVisible();

		const trashed = await requestUtils.rest( {
			path: '/wp/v2/vw_partner',
			params: { status: 'trash', per_page: 100 },
		} );
		expect( trashed.length ).toBeGreaterThan( 0 );
		const kept = await requestUtils.rest( {
			path: `/wp/v2/vw_person/${ people[ 0 ].id }`,
		} );
		expect( kept.status ).toBe( 'publish' );

		// Übernehmen: Kennzeichnung weg.
		await page
			.getByRole( 'button', { name: 'Keep them as my own content' } )
			.click();
		await expect(
			page.getByRole( 'status' ).getByText( /now your own content/ )
		).toBeVisible();

		// Bilder erst nach zweiter Bestätigung.
		await page
			.getByRole( 'button', { name: 'Delete unused images…' } )
			.click();
		await expect( page.getByRole( 'dialog' ) ).toContainText(
			'deleted for good'
		);
		await page
			.getByRole( 'dialog' )
			.getByRole( 'button', { name: 'Delete images' } )
			.click();
		await expect(
			page.getByRole( 'status' ).getByText( /images? deleted/ )
		).toBeVisible();

		const after = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/demo/modules-v1/removal',
		} );
		expect( after.remove ).toHaveLength( 0 );
		expect( after.kept ).toHaveLength( 0 );
		expect( after.media ).toHaveLength( 0 );
	} );
} );
