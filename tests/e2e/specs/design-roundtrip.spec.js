/**
 * Plan §8.2 (Pflichttests für 4b): Designwechsel über Plugin-Deaktivierung und Theme-Wechsel
 * hinweg ohne Datenverlust. T-E2E-PLUGIN-DEACTIVATE, T-E2E-THEME-SWITCH (Designanteil),
 * Folgen 1→2→3→4→1 und 4→1→4 mit Vergleich von Inhalten, Menüs, Optionen und Anpassungen.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { resetDesign } = require( './admin-helpers' );

const switchTo = ( requestUtils, design ) =>
	requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/switch',
		method: 'POST',
		data: { design },
	} );

const customize = async ( requestUtils, color ) => {
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/draft',
		method: 'PATCH',
		data: { changes: { 'styles.color.text': color } },
	} );
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/draft/publish',
		method: 'POST',
	} );
};

const snapshot = async ( requestUtils, pageId ) => {
	const page = await requestUtils.rest( {
		path: `/wp/v2/pages/${ pageId }`,
		params: { context: 'edit' },
	} );
	const organization = await requestUtils.rest( {
		path: '/wir-mittendrin/v1/settings/organization',
	} );
	const menus = await requestUtils.rest( {
		path: '/wp/v2/navigation',
		params: { context: 'edit', per_page: 100 },
	} );
	return {
		content: page.content.raw,
		organization: organization.published,
		menus: menus.map( ( m ) => [ m.id, m.content.raw ] ),
	};
};

test.describe( 'Designwechsel-Rundreise (Plan §8.2)', () => {
	let pageId;

	test.beforeAll( async ( { requestUtils } ) => {
		await resetDesign( requestUtils, 'gemeinschaft' );
		const created = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: {
				title: 'Rundreise',
				status: 'publish',
				content:
					'<!-- wp:group {"className":"is-style-karte"} --><div class="wp-block-group is-style-karte"><!-- wp:paragraph --><p>Inhalt bleibt</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			},
		} );
		pageId = created.id;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		await resetDesign( requestUtils, 'gemeinschaft' );
		await requestUtils.rest( {
			path: `/wp/v2/pages/${ pageId }`,
			method: 'DELETE',
			params: { force: true },
		} );
	} );

	test( 'Folgen 1→2→3→4→1 und 4→1→4: Anpassungen je Design kommen zurück, Inhalte bleiben', async ( {
		requestUtils,
	} ) => {
		const colors = {
			gemeinschaft: '#101010',
			lebensfreude: '#202020',
			klarheit: '#303030',
			tradition: '#404040',
		};
		const before = await snapshot( requestUtils, pageId );
		for ( const design of [
			'gemeinschaft',
			'lebensfreude',
			'klarheit',
			'tradition',
		] ) {
			await switchTo( requestUtils, design );
			await customize( requestUtils, colors[ design ] );
		}
		for ( const design of [
			'gemeinschaft',
			'tradition',
			'gemeinschaft',
			'tradition',
		] ) {
			await switchTo( requestUtils, design );
			const state = await requestUtils.rest( {
				path: '/wir-mittendrin/v1/designs',
			} );
			expect( state.active ).toBe( design );
		}
		await switchTo( requestUtils, 'klarheit' );
		const html = await ( await requestUtils.request.get( '/' ) ).text();
		expect( html.toLowerCase() ).toContain( colors.klarheit );
		expect( await snapshot( requestUtils, pageId ) ).toEqual( before );
	} );

	test( 'Plugin aus und wieder an: Design, Anpassungen und Inhalte bleiben (T-E2E-PLUGIN-DEACTIVATE)', async ( {
		requestUtils,
	} ) => {
		await switchTo( requestUtils, 'lebensfreude' );
		await customize( requestUtils, '#252525' );
		const before = await snapshot( requestUtils, pageId );

		await requestUtils.deactivatePlugin( 'wir-mittendrin-core' );
		const without = await requestUtils.request.get(
			`/?page_id=${ pageId }`
		);
		expect( without.status() ).toBe( 200 );
		const body = await without.text();
		expect( body ).toContain( 'Inhalt bleibt' );
		expect( body ).toContain( 'vw-design-lebensfreude' );

		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		const state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs',
		} );
		expect( state.active ).toBe( 'lebensfreude' );
		expect( await snapshot( requestUtils, pageId ) ).toEqual( before );
		const html = await ( await requestUtils.request.get( '/' ) ).text();
		expect( html.toLowerCase() ).toContain( '#252525' );
	} );

	test( 'Fremdes Theme und zurück: Design und Anpassungen sind wieder da (T-E2E-THEME-SWITCH)', async ( {
		requestUtils,
	} ) => {
		await switchTo( requestUtils, 'tradition' );
		await customize( requestUtils, '#363636' );
		const before = await snapshot( requestUtils, pageId );

		await requestUtils.activateTheme( 'twentytwentyfive' );
		const other = await requestUtils.request.get( `/?page_id=${ pageId }` );
		expect( await other.text() ).toContain( 'Inhalt bleibt' );

		await requestUtils.activateTheme( 'wir-mittendrin' );
		const state = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs',
		} );
		expect( state.active ).toBe( 'tradition' );
		const html = await ( await requestUtils.request.get( '/' ) ).text();
		expect( html ).toContain( 'vw-design-tradition' );
		expect( html.toLowerCase() ).toContain( '#363636' );
		expect( await snapshot( requestUtils, pageId ) ).toEqual( before );
	} );
} );
