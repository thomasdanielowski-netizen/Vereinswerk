/**
 * Phase 8: Galeriebilder mit Bild-ID behalten ihre Höhe (Befund aus dem Demo-Bildvergleich).
 *
 * WordPress ergänzt bei Bildern mit Bild-ID, die erst beim Scrollen laden, `sizes="auto"`; der
 * Browser setzt dafür `contain: size`. Ohne Korrektur im Theme wurden solche Bilder in Galerien
 * mit Bildunterschrift auf schmalen Bildschirmen 0 px hoch und im Stil „Masonry“ flach.
 * Geprüft: alle Galeriestile bei 390 und 1440 px, jedes Bild sichtbar; Masonry im eigenen
 * Format, Kacheln quadratisch, Raster auf dem Smartphone im eigenen Format.
 */
const path = require( 'path' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

const MEDIA = path.join(
	__dirname,
	'../../../plugins/wir-mittendrin-core/demo/lebensfreude/medien'
);
const FILES = [
	'gemeinschaft',
	'garten',
	'fest',
	'hochformat',
	'p1',
	'p2',
].map( ( n ) => path.join( MEDIA, `${ n }.webp` ) );
const STYLES = [
	'',
	'is-style-kacheln',
	'is-style-masonry',
	'is-style-collage',
	'is-style-waagerecht',
];

test.describe( 'Galerie: Bildhöhen mit Bild-ID (Phase 8)', () => {
	test.describe.configure( { mode: 'serial' } );

	/** @type {{id:number,url:string}[]} */
	const media = [];
	let pageLink = '';
	let pageId = 0;

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		for ( const file of FILES ) {
			const m = await requestUtils.uploadMedia( file );
			media.push( {
				id: m.id,
				url: m.media_details?.sizes?.large?.source_url || m.source_url,
			} );
		}
		const image = ( m, i ) =>
			`<!-- wp:image {"id":${ m.id },"sizeSlug":"large","linkDestination":"none"} -->\n` +
			`<figure class="wp-block-image size-large"><img src="${ m.url }" alt="Bild ${ i + 1 }" class="wp-image-${ m.id }"/>` +
			`<figcaption class="wp-element-caption">Unterschrift ${ i + 1 }</figcaption></figure>\n<!-- /wp:image -->`;
		const gallery = ( style ) => {
			const attrs = { columns: 3, linkTo: 'none' };
			if ( style ) {
				attrs.className = style;
			}
			return (
				`<!-- wp:gallery ${ JSON.stringify( attrs ) } -->\n` +
				`<figure class="wp-block-gallery has-nested-images columns-3 is-cropped${ style ? ' ' + style : '' }">` +
				media.map( image ).join( '\n\n' ) +
				'</figure>\n<!-- /wp:gallery -->'
			);
		};
		const page = await createPage(
			requestUtils,
			'Galerie Bildhöhen',
			STYLES.map( gallery ).join( '\n\n' ),
			'publish'
		);
		pageLink = new URL( page.link ).pathname;
		pageId = page.id;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		if ( pageId ) {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ pageId }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
		for ( const m of media ) {
			await requestUtils.rest( {
				path: `/wp/v2/media/${ m.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	for ( const width of [ 390, 1440 ] ) {
		test( `alle Galeriestile bei ${ width } px: jedes Bild sichtbar und im Format`, async ( {
			browser,
		} ) => {
			const visitor = await browser.newContext( {
				storageState: { cookies: [], origins: [] },
				viewport: { width, height: 900 },
			} );
			const page = await visitor.newPage();
			await page.goto( pageLink );
			// Jedes Bild in den sichtbaren Bereich holen, damit es lädt (loading="lazy").
			// Ein 0 px hohes Bild lädt in Chromium trotzdem; die Höhe prüft der Test unten.
			const images = page.locator( '.wp-block-gallery img' );
			const count = await images.count();
			for ( let n = 0; n < count; n++ ) {
				await images.nth( n ).scrollIntoViewIfNeeded();
				await expect
					.poll( () =>
						images
							.nth( n )
							.evaluate(
								( i ) => i.complete && i.naturalWidth > 0
							)
					)
					.toBe( true );
			}
			const galleries = await page.$$eval(
				'.wp-block-gallery',
				( list ) =>
					list.map( ( g ) => ( {
						style:
							[ ...g.classList ].find( ( c ) =>
								c.startsWith( 'is-style-' )
							) || 'raster',
						images: [ ...g.querySelectorAll( 'img' ) ].map(
							( i ) => {
								const r = i.getBoundingClientRect();
								return {
									w: r.width,
									h: r.height,
									ratio:
										Number( i.getAttribute( 'height' ) ) /
										Number( i.getAttribute( 'width' ) ),
									auto: /^auto\b/i.test(
										i.getAttribute( 'sizes' ) || ''
									),
								};
							}
						),
					} ) )
			);
			expect( galleries ).toHaveLength( STYLES.length );
			// Die Bedingung des Fehlers liegt vor: späte Bilder tragen sizes="auto".
			expect(
				galleries.flatMap( ( g ) => g.images ).some( ( i ) => i.auto )
			).toBe( true );
			for ( const g of galleries ) {
				for ( const [ n, i ] of g.images.entries() ) {
					const where = `${ g.style } Bild ${ n + 1 }`;
					expect( i.h, `${ where }: Höhe` ).toBeGreaterThan( 20 );
					if ( 'is-style-masonry' === g.style ) {
						expect(
							Math.abs( i.h - i.w * i.ratio ),
							`${ where }: eigenes Format`
						).toBeLessThanOrEqual( 2 );
					}
					if ( 'is-style-kacheln' === g.style ) {
						expect(
							Math.abs( i.h - i.w ),
							`${ where }: quadratisch`
						).toBeLessThanOrEqual( 2 );
					}
					if ( 'raster' === g.style && width <= 600 ) {
						expect(
							Math.abs( i.h - i.w * i.ratio ),
							`${ where }: eigenes Format`
						).toBeLessThanOrEqual( 2 );
					}
				}
			}
			await visitor.close();
		} );
	}
} );
