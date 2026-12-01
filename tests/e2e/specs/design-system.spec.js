/**
 * T-E2E-DESIGN-SWITCH-ALL (12 gerichtete Wechsel), T-E2E-DESIGN-PARTS (angepasster Kopfbereich
 * pro Design), T-E2E-PATTERN-VALID (alle Theme-Patterns und Templates sind im Editor gültig).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

const DESIGNS = {
	gemeinschaft: { header: 'links', footer: '4sp' },
	lebensfreude: { header: 'transparent', footer: '3sp' },
	klarheit: { header: 'zweizeilig', footer: 'kompakt' },
	tradition: { header: 'klassisch', footer: 'klassisch' },
};

async function switchTo( requestUtils, design ) {
	await requestUtils.rest( {
		path: '/wir-mittendrin/v1/designs/switch',
		method: 'POST',
		data: { design },
	} );
}

test.describe( 'Design-System', () => {
	test.afterAll( async ( { requestUtils } ) => {
		await switchTo( requestUtils, 'gemeinschaft' );
		const parts = await requestUtils.rest( {
			path: '/wp/v2/template-parts',
			params: { context: 'edit' },
		} );
		for ( const part of parts.filter( ( p ) => p.source === 'custom' ) ) {
			await requestUtils.rest( {
				path: `/wp/v2/template-parts/${ part.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	test( 'alle 12 gerichteten Wechsel ändern die Designwelt, nicht die Inhalte', async ( {
		page,
		requestUtils,
	} ) => {
		const content =
			'<!-- wp:paragraph --><p>Inhalt bleibt</p><!-- /wp:paragraph -->';
		const created = await requestUtils.rest( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: {
				title: 'Wechseltest',
				content,
				status: 'publish',
			},
		} );
		const slugs = Object.keys( DESIGNS );
		const order = [];
		for ( const from of slugs ) {
			for ( const to of slugs ) {
				if ( from !== to ) {
					order.push( from, to );
				}
			}
		}
		for ( const design of order ) {
			await switchTo( requestUtils, design );
			await page.goto( created.link );
			await expect( page.locator( 'body' ) ).toHaveClass(
				new RegExp( `vw-design-${ design }` )
			);
			await expect(
				page.locator( `.vw-header--${ DESIGNS[ design ].header }` )
			).toHaveCount( 1 );
			await expect(
				page.locator( `.vw-footer--${ DESIGNS[ design ].footer }` )
			).toHaveCount( 1 );
			await expect( page.getByText( 'Inhalt bleibt' ) ).toBeVisible();
		}
		const after = await requestUtils.rest( {
			path: `/wp/v2/pages/${ created.id }`,
			params: { context: 'edit' },
		} );
		expect( after.content.raw ).toBe( content );
	} );

	test( 'ein angepasster Kopfbereich gehört zu seinem Design', async ( {
		page,
		requestUtils,
	} ) => {
		await switchTo( requestUtils, 'gemeinschaft' );
		await requestUtils.rest( {
			path: '/wp/v2/template-parts/wir-mittendrin//header',
			method: 'POST',
			data: {
				content:
					'<!-- wp:paragraph {"className":"vw-own-header"} --><p class="vw-own-header">Eigener Kopf</p><!-- /wp:paragraph -->',
			},
		} );
		await page.goto( '/' );
		await expect( page.locator( '.vw-own-header' ) ).toHaveCount( 1 );

		await switchTo( requestUtils, 'tradition' );
		await page.goto( '/' );
		await expect( page.locator( '.vw-own-header' ) ).toHaveCount( 0 );
		await expect( page.locator( '.vw-header--klassisch' ) ).toHaveCount(
			1
		);

		await switchTo( requestUtils, 'gemeinschaft' );
		await page.goto( '/' );
		await expect( page.locator( '.vw-own-header' ) ).toHaveCount( 1 );
	} );

	test( 'ein angepasster Fußbereich gehört zu seinem Design und wird wiederhergestellt (T-E2E-DESIGN-CUSTOM-PARTS)', async ( {
		page,
		requestUtils,
	} ) => {
		await switchTo( requestUtils, 'lebensfreude' );
		// So speichert der Website-Editor einen angepassten Template-Teil.
		await requestUtils.rest( {
			path: '/wp/v2/template-parts/wir-mittendrin//footer',
			method: 'POST',
			data: {
				content:
					'<!-- wp:paragraph {"className":"vw-own-footer"} --><p class="vw-own-footer">Eigener Fuß</p><!-- /wp:paragraph -->',
			},
		} );
		await page.goto( '/' );
		await expect( page.locator( 'footer .vw-own-footer' ) ).toHaveCount(
			1
		);

		await switchTo( requestUtils, 'klarheit' );
		await page.goto( '/' );
		await expect( page.locator( '.vw-own-footer' ) ).toHaveCount( 0 );
		await expect(
			page.locator( 'footer.wp-block-template-part' )
		).toBeVisible();

		await switchTo( requestUtils, 'lebensfreude' );
		await page.goto( '/' );
		await expect( page.locator( 'footer .vw-own-footer' ) ).toHaveCount(
			1
		);

		// Zurücksetzen im Website-Editor: wieder der Fußbereich des Designs.
		await requestUtils.rest( {
			path: '/wp/v2/template-parts/wir-mittendrin//footer',
			method: 'DELETE',
		} );
		await page.goto( '/' );
		await expect( page.locator( '.vw-own-footer' ) ).toHaveCount( 0 );
		await switchTo( requestUtils, 'gemeinschaft' );
	} );

	test( 'alle Theme-Patterns und Templates sind im Editor gültig', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		const patterns = (
			await requestUtils.rest( {
				path: '/wp/v2/block-patterns/patterns',
			} )
		).filter( ( p ) => p.name.startsWith( 'wir-mittendrin/' ) );
		const templates = await requestUtils.rest( {
			path: '/wp/v2/templates',
			params: { context: 'edit' },
		} );
		const sources = [
			...patterns.map( ( p ) => [ p.name, p.content ] ),
			...templates
				.filter( ( t ) => t.theme === 'wir-mittendrin' )
				.map( ( t ) => [ t.id, t.content.raw ] ),
		];
		expect( patterns.length ).toBeGreaterThanOrEqual( 17 );

		await admin.createNewPost();
		const invalid = await page.evaluate( ( list ) => {
			const problems = [];
			const walk = ( name, blocks ) => {
				for ( const block of blocks ) {
					if ( ! block.isValid ) {
						problems.push( `${ name }: ${ block.name }` );
					}
					walk( name, block.innerBlocks );
				}
			};
			for ( const [ name, content ] of list ) {
				walk( name, window.wp.blocks.parse( content ) );
			}
			return problems;
		}, sources );
		expect( invalid ).toEqual( [] );
	} );
} );
