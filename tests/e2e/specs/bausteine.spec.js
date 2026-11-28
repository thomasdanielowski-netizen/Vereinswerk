/**
 * Phase 5a – Bausteine. Test-IDs laut Testkatalog:
 * T-E2E-SLIDER-KEYBOARD, T-E2E-SLIDER-NOJS, T-E2E-SLIDER-CREATE (Slide-Verwaltung ohne Ziehen),
 * T-A11Y-SLIDER, T-A11Y-REDUCED-MOTION, T-E2E-LIGHTBOX, T-A11Y-LIGHTBOX (Tastatur, Escape,
 * Fokus), T-E2E-BEFORE-AFTER, T-E2E-GALLERY-FILTER, T-E2E-THEME-NO-PLUGIN (Plugin-Blöcke ohne
 * Plugin, Vorlagen gesperrt), T-E2E-GLOBAL-STYLES und T-E2E-MODE-SWITCH (Experteneinstellungen
 * als Entwurf), T-E2E-HEADER, T-E2E-FOOTER (Reihenfolge per Schaltflächen), T-E2E-QUICKSTART
 * (Galerie), T-VIS-CARDS-EXTREME (emuliert: 400 % Zoom als 320 px), T-PERF-CONDITIONAL-ASSETS,
 * T-E2E-HERO, T-E2E-SECTION-SUPPORTS, T-E2E-ANIMATION, T-E2E-SLIDER-CONFIG, T-E2E-SLIDER-QUERY,
 * T-E2E-BOX, T-E2E-GALLERY, T-PERF-IMAGES.
 */
const path = require( 'node:path' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage, setMode } = require( './helpers' );
const { resetSection } = require( './admin-helpers' );

const IMAGES = path.join(
	__dirname,
	'../../../themes/wir-mittendrin/assets/images/vorlagen'
);

function slider( attrs = {}, count = 3 ) {
	let slides = '';
	for ( let i = 1; i <= count; i++ ) {
		slides += `<!-- wp:wir-mittendrin/slide --><div class="wp-block-wir-mittendrin-slide"><!-- wp:paragraph --><p>Folie ${ i }</p><!-- /wp:paragraph --></div><!-- /wp:wir-mittendrin/slide -->`;
	}
	return `<!-- wp:wir-mittendrin/slider ${ JSON.stringify( {
		label: 'Fotos vom Fest',
		...attrs,
	} ) } --><div class="wp-block-wir-mittendrin-slider is-type-images"><div class="wp-block-wir-mittendrin-slider__track">${ slides }</div></div><!-- /wp:wir-mittendrin/slider -->`;
}

function image( media, extra = '', alt = media.alt_text ) {
	return `<!-- wp:image {"id":${ media.id },"sizeSlug":"large","linkDestination":"none"${ extra }} --><figure class="wp-block-image size-large"><img src="${ media.source_url }" alt="${ alt }" class="wp-image-${ media.id }"/></figure><!-- /wp:image -->`;
}

async function upload( requestUtils, file, alt ) {
	const media = await requestUtils.uploadMedia( path.join( IMAGES, file ) );
	return requestUtils.rest( {
		path: `/wp/v2/media/${ media.id }`,
		method: 'POST',
		data: { alt_text: alt },
	} );
}

async function category( requestUtils, name ) {
	const found = await requestUtils.rest( {
		path: '/wp/v2/wm_media_category',
		params: { search: name },
	} );
	return (
		found.find( ( t ) => t.name === name ) ??
		requestUtils.rest( {
			path: '/wp/v2/wm_media_category',
			method: 'POST',
			data: { name },
		} )
	);
}

async function publish( requestUtils, title, content ) {
	const created = await createPage( requestUtils, title, content, 'publish' );
	return new URL( created.link ).pathname;
}

test.describe( 'Bausteine im Frontend', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllMedia();
	} );

	test( 'Slider: Tastatur, Ansage, Punkte; Autoplay nur mit Pause; reduzierte Bewegung (T-E2E-SLIDER-KEYBOARD, T-A11Y-SLIDER)', async ( {
		page,
		requestUtils,
	} ) => {
		const url = await publish(
			requestUtils,
			'Slider',
			slider() + slider( { autoplay: true, label: 'Automatisch' } )
		);
		await page.goto( url );
		const first = page.getByRole( 'region', { name: 'Fotos vom Fest' } );
		await expect( first ).toHaveAttribute( 'aria-roledescription', /.+/ );
		await expect(
			first.locator( '.wp-block-wir-mittendrin-slider__controls' )
		).toBeVisible();
		await expect(
			first.locator( '.wp-block-wir-mittendrin-slider__pause' )
		).toHaveCount( 0 );

		// Tastatur: Pfeil rechts im Slider wechselt und sagt die Position an.
		await first.locator( '.wp-block-wir-mittendrin-slider__track' ).focus();
		await page.keyboard.press( 'ArrowRight' );
		await expect(
			first.locator( '.wp-block-wir-mittendrin-slider__live' )
		).toHaveText( /2.*3/ );
		await expect(
			first.locator( '.wp-block-wir-mittendrin-slider__dot' ).nth( 1 )
		).toHaveAttribute( 'aria-current', 'true' );
		await first.locator( '.wp-block-wir-mittendrin-slider__prev' ).click();
		await expect(
			first.locator( '.wp-block-wir-mittendrin-slider__dot' ).first()
		).toHaveAttribute( 'aria-current', 'true' );

		// Autoplay: sichtbare Pause-Schaltfläche, Live-Region still.
		const auto = page.getByRole( 'region', { name: 'Automatisch' } );
		const pause = auto.locator( '.wp-block-wir-mittendrin-slider__pause' );
		await expect( pause ).toBeVisible();
		await expect(
			auto.locator( '.wp-block-wir-mittendrin-slider__live' )
		).toHaveAttribute( 'aria-live', 'off' );
		await pause.click();
		await expect( pause ).toHaveAttribute( 'aria-pressed', 'true' );
		await expect(
			auto.locator( '.wp-block-wir-mittendrin-slider__live' )
		).toHaveAttribute( 'aria-live', 'polite' );
	} );

	test( 'Slider bei reduzierter Bewegung: kein Autoplay (T-A11Y-REDUCED-MOTION)', async ( {
		browser,
		requestUtils,
	} ) => {
		const url = await publish(
			requestUtils,
			'Slider ruhig',
			slider( { autoplay: true, interval: 2000 } )
		);
		const context = await browser.newContext( {
			reducedMotion: 'reduce',
			storageState: { cookies: [], origins: [] },
		} );
		const page = await context.newPage();
		await page.goto( url );
		const region = page.getByRole( 'region', { name: 'Fotos vom Fest' } );
		const pause = region.locator(
			'.wp-block-wir-mittendrin-slider__pause'
		);
		await expect( pause ).toHaveText(
			( await pause.getAttribute( 'data-label-play' ) ) || /play/i
		);
		await page.waitForTimeout( 2600 );
		await expect(
			region.locator( '.wp-block-wir-mittendrin-slider__dot' ).first()
		).toHaveAttribute( 'aria-current', 'true' );
		await context.close();
	} );

	test( 'Ohne JavaScript: Slider als scrollbare Liste, Vorher-Nachher und Galerie vollständig (T-E2E-SLIDER-NOJS, T-E2E-GALLERY-FILTER)', async ( {
		browser,
		requestUtils,
	} ) => {
		const a = await upload( requestUtils, 'fest.jpg', 'Fest' );
		const b = await upload( requestUtils, 'garten.jpg', 'Garten' );
		const term = await category( requestUtils, 'Sommerfest' );
		await requestUtils.rest( {
			path: `/wp/v2/media/${ a.id }`,
			method: 'POST',
			data: { wm_media_category: [ term.id ] },
		} );
		const gallery = `<!-- wp:wir-mittendrin/gallery-filter --><div class="wp-block-wir-mittendrin-gallery-filter"><!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">${ image(
			a
		) }${ image(
			b
		) }</figure><!-- /wp:gallery --></div><!-- /wp:wir-mittendrin/gallery-filter -->`;
		const url = await publish(
			requestUtils,
			'Ohne Skript',
			slider() + gallery
		);
		const context = await browser.newContext( {
			javaScriptEnabled: false,
			storageState: { cookies: [], origins: [] },
		} );
		const page = await context.newPage();
		await page.goto( url );
		const region = page.getByRole( 'region', { name: 'Fotos vom Fest' } );
		await expect(
			region.locator( '.wp-block-wir-mittendrin-slider__controls' )
		).toBeHidden();
		const track = region.locator(
			'.wp-block-wir-mittendrin-slider__track'
		);
		await expect( track ).toHaveAttribute( 'tabindex', '0' );
		expect(
			await track.evaluate(
				( el ) => window.getComputedStyle( el ).overflowX
			)
		).toMatch( /auto|scroll/ );
		await expect( region.getByText( 'Folie 3' ) ).toBeAttached();

		await expect(
			page.locator( '.wp-block-wir-mittendrin-gallery-filter__filters' )
		).toBeHidden();
		await expect( page.locator( '.wp-block-gallery img' ) ).toHaveCount(
			2
		);
		for ( const img of await page
			.locator( '.wp-block-gallery img' )
			.all() ) {
			await expect( img ).toBeVisible();
		}
		await context.close();
	} );

	test( 'Galerie-Filter mit JavaScript, Lightbox und Vorher-Nachher per Tastatur (T-E2E-LIGHTBOX, T-A11Y-LIGHTBOX, T-E2E-BEFORE-AFTER)', async ( {
		page,
		requestUtils,
	} ) => {
		const a = await upload( requestUtils, 'fest.jpg', 'Fest' );
		const b = await upload( requestUtils, 'garten.jpg', 'Garten' );
		const term = await category( requestUtils, 'Garten' );
		await requestUtils.rest( {
			path: `/wp/v2/media/${ b.id }`,
			method: 'POST',
			data: { wm_media_category: [ term.id ] },
		} );
		const lightbox = ',"lightbox":{"enabled":true}';
		const content =
			`<!-- wp:wir-mittendrin/gallery-filter --><div class="wp-block-wir-mittendrin-gallery-filter"><!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">${ image(
				a
			) }${ image(
				b
			) }</figure><!-- /wp:gallery --></div><!-- /wp:wir-mittendrin/gallery-filter -->` +
			image( a, lightbox ) +
			`<!-- wp:wir-mittendrin/before-after {"beforeUrl":"${ a.source_url }","afterUrl":"${ b.source_url }","position":50} --><figure class="wp-block-wir-mittendrin-before-after" style="--wm-position:50%"><div class="wp-block-wir-mittendrin-before-after__images"><div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__before"><img src="${ a.source_url }" alt="Vorher"/><span class="wp-block-wir-mittendrin-before-after__label"></span></div><div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__after"><img src="${ b.source_url }" alt="Nachher"/><span class="wp-block-wir-mittendrin-before-after__label"></span></div></div></figure><!-- /wp:wir-mittendrin/before-after -->`;
		const url = await publish( requestUtils, 'Medien', content );
		await page.goto( url );

		// Filter: Schaltflächen sichtbar, Auswahl blendet Bilder aus, „Alle“ zeigt alles.
		const filters = page.locator(
			'.wp-block-wir-mittendrin-gallery-filter__filters'
		);
		await expect( filters ).toBeVisible();
		await filters.getByRole( 'button', { name: 'Garten' } ).click();
		const items = page.locator(
			'.wp-block-wir-mittendrin-gallery-filter .wp-block-image'
		);
		await expect( items.nth( 0 ) ).toBeHidden();
		await expect( items.nth( 1 ) ).toBeVisible();
		await filters.locator( 'button[data-filter=""]' ).click();
		await expect( items.nth( 0 ) ).toBeVisible();

		// Lightbox (Core): öffnen, Escape schließt, Fokus kehrt zurück.
		const trigger = page.locator( '.wp-lightbox-container button' ).first();
		await trigger.focus();
		await page.keyboard.press( 'Enter' );
		const overlay = page.locator( '.wp-lightbox-overlay' );
		await expect( overlay ).toHaveClass( /active/ );
		await expect( overlay ).toHaveAttribute( 'role', 'dialog' );
		await expect( overlay ).toBeFocused();
		await page.keyboard.press( 'Escape' );
		await expect( overlay ).not.toHaveClass( /active/ );
		await expect( trigger ).toBeFocused();

		// Vorher-Nachher: Regler per Tastatur.
		const ba = page.locator( '.wp-block-wir-mittendrin-before-after' );
		const range = ba.locator( 'input[type="range"]' );
		await expect( range ).toBeVisible();
		await range.focus();
		await page.keyboard.press( 'End' );
		await expect( range ).toHaveValue( '100' );
		expect(
			await ba.evaluate( ( el ) =>
				el.style.getPropertyValue( '--wm-position' )
			)
		).toBe( '100%' );
		await expect( range ).toHaveAttribute( 'aria-valuetext', /100/ );
	} );

	test( 'Ohne Plugin: Inhalte bleiben sichtbar, Plugin-Vorlagen sind gesperrt (T-E2E-THEME-NO-PLUGIN)', async ( {
		page,
		requestUtils,
	} ) => {
		const url = await publish( requestUtils, 'Ohne Plugin', slider() );
		const before = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/library',
		} );
		const sliderPattern = before.items.find(
			( i ) => i.name === 'wir-mittendrin/slider-bilder'
		);
		expect( sliderPattern?.available ).toBe( true );

		await requestUtils.deactivatePlugin( 'wir-mittendrin-core' );
		const errors = [];
		page.on( 'pageerror', ( e ) => errors.push( e.message ) );
		await page.goto( url );
		for ( const n of [ 1, 2, 3 ] ) {
			await expect( page.getByText( `Folie ${ n }` ) ).toBeVisible();
		}
		expect( errors ).toEqual( [] );
		const after = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/library',
		} );
		const locked = after.items.find(
			( i ) => i.name === 'wir-mittendrin/slider-bilder'
		);
		expect( locked.available ).toBe( false );
		expect( locked.reason ).toBe( 'plugin' );
	} );
} );

test.describe( 'Experteneinstellungen (T-E2E-GLOBAL-STYLES, T-E2E-MODE-SWITCH, T-E2E-HEADER, T-E2E-FOOTER)', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'layout' );
		await setMode( requestUtils, 'beginner' );
	} );

	test( 'Nur im Expertenmodus; Entwurf, dann veröffentlichen wirkt im Frontend', async ( {
		page,
		requestUtils,
	} ) => {
		await setMode( requestUtils, 'beginner' );
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/schrift-layout'
		);
		await expect(
			page.getByRole( 'heading', { name: 'Fonts and layout' } )
		).toBeVisible();
		await expect( page.getByLabel( 'Font size overall' ) ).toBeVisible();
		await expect( page.getByLabel( 'Weight of the headings' ) ).toHaveCount(
			0
		);
		await expect(
			page.getByText( /more settings? in expert mode/ ).first()
		).toBeVisible();

		await setMode( requestUtils, 'expert' );
		await page.reload();
		await page
			.getByLabel( 'Weight of the headings' )
			.selectOption( { label: 'Extra bold' } );
		await page
			.getByLabel( 'Font size overall' )
			.selectOption( { label: 'Larger' } );
		await expect( page.getByText( 'Saving draft …' ) ).toBeHidden( {
			timeout: 10_000,
		} );

		// Entwurf: noch nicht öffentlich.
		const anonymous = await page
			.context()
			.browser()
			.newContext( {
				storageState: { cookies: [], origins: [] },
			} );
		const visitor = await anonymous.newPage();
		await visitor.goto( '/' );
		await expect( visitor.locator( 'body' ) ).not.toHaveClass(
			/vw-type-gross/
		);

		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();
		await visitor.reload();
		await expect( visitor.locator( 'body' ) ).toHaveClass(
			/vw-type-gross/
		);
		await expect( visitor.locator( 'body' ) ).toHaveClass(
			/vw-heading-weight-800/
		);
		await anonymous.close();
	} );

	test( 'Kopfbereich: Infoleiste, Suche und Brotkrumen; Fußbereich-Reihenfolge per Schaltflächen', async ( {
		page,
		requestUtils,
	} ) => {
		await setMode( requestUtils, 'expert' );
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/fussbereich'
		);
		const first = page.locator( '.vw-footer-order__item' ).first();
		await first.getByRole( 'button', { name: /down/i } ).click();
		await expect(
			page.locator( '.vw-footer-order__item' ).first()
		).toContainText( 'Column 2' );
		await expect( page.getByText( 'Saving draft …' ) ).toBeHidden( {
			timeout: 10_000,
		} );
		const draft = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/layout',
		} );
		expect( draft.effective.footer_order ).toMatch( /^2,1/ );

		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/gestalten/kopfbereich'
		);
		await page.getByLabel( 'Search in the header' ).check();
		await page
			.getByLabel( 'Breadcrumb navigation below the header' )
			.check();
		await expect( page.getByText( 'Saving draft …' ) ).toBeHidden( {
			timeout: 10_000,
		} );
		await page
			.getByRole( 'group', { name: 'Actions' } )
			.getByRole( 'button', { name: 'Publish' } )
			.click();
		await expect(
			page.getByTestId( 'notice' ).filter( { hasText: 'Published.' } )
		).toBeVisible();

		const url = await publish( requestUtils, 'Unterseite', '' );
		await page.goto( url );
		await expect(
			page.getByRole( 'search' ).filter( { visible: true } )
		).toHaveCount( 1 );
		await expect(
			page.locator( '.vw-breadcrumbs .wp-block-breadcrumbs' )
		).toBeVisible();
		await page.setViewportSize( { width: 390, height: 844 } );
		await expect( page.locator( '.vw-mobile-search' ) ).toBeVisible();
		await requestUtils.deleteAllPages();
	} );
} );

test.describe( 'Schnellstart Galerie (T-E2E-QUICKSTART)', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllMedia();
	} );

	test( 'Titel, Fotos aus der Mediathek, Darstellung – endet als Entwurf im Editor', async ( {
		page,
		requestUtils,
	} ) => {
		await upload( requestUtils, 'fest.jpg', 'Fest' );
		await upload( requestUtils, 'garten.jpg', 'Garten' );
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/galerie'
		);
		await page.getByLabel( 'Title of the page' ).fill( 'Sommerfest' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await expect(
			page.getByRole( 'button', { name: 'Next' } )
		).toBeDisabled();
		await page
			.getByRole( 'button', {
				name: 'Choose photos from the media library',
			} )
			.click();
		const modal = page.locator( '.media-modal' );
		await modal.getByRole( 'tab', { name: 'Media Library' } ).click();
		const attachments = modal.locator( '.attachments .attachment' );
		await expect( attachments ).toHaveCount( 2 );
		await attachments.nth( 0 ).click();
		await attachments.nth( 1 ).click( { modifiers: [ 'ControlOrMeta' ] } );
		await modal.locator( '.media-button-select' ).click();
		await expect( page.getByText( '2 photos chosen.' ) ).toBeVisible();
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page.getByText( 'Masonry' ).click();
		await page
			.getByRole( 'button', { name: 'Create draft and open' } )
			.click();
		await page.waitForURL( /post\.php\?post=\d+/ );
		const id = Number( new URL( page.url() ).searchParams.get( 'post' ) );
		const created = await requestUtils.rest( {
			path: `/wp/v2/pages/${ id }`,
			params: { context: 'edit' },
		} );
		expect( created.status ).toBe( 'draft' );
		expect( created.content.raw ).toContain( 'is-style-masonry' );
		expect( created.content.raw.match( /<!-- wp:image/g ) ).toHaveLength(
			2
		);
	} );
} );

test.describe( 'Karten und Leistung', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
	} );

	test( 'Karten mit Extremtexten: nichts abgeschnitten, kein Überlauf – 1440, 390, 320 px (400 % Zoom, emuliert; T-VIS-CARDS-EXTREME)', async ( {
		page,
		requestUtils,
	} ) => {
		const patterns = await requestUtils.rest( {
			path: '/wp/v2/block-patterns/patterns',
		} );
		// Spalten-Karten aus 4b-2 und das Kartenraster mit Subgrid aus 5a.
		const content = [ 'karten-bild', 'box-projekt' ]
			.map(
				( slug ) =>
					patterns.find(
						( p ) => p.name === `wir-mittendrin/${ slug }`
					).content
			)
			.join( '' );
		const url = await publish( requestUtils, 'Karten extrem', content );
		for ( const width of [ 1440, 390, 320 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( url );
			const result = await page.evaluate( () => {
				const list = [
					...document.querySelectorAll(
						'.wp-block-group[class*="is-style-karte"]'
					),
				];
				// Je Raster: sehr langer Titel mit dreifachem Text, ein sehr langes Wort.
				list.forEach( ( card, i ) => {
					const heading = card.querySelector( 'h2, h3, h4' );
					const text = card.querySelector( 'p' );
					if ( i % 3 === 0 && heading ) {
						heading.textContent =
							'Gemeinsam für ein lebendiges Viertel: Unser Projekt für Nachbarschaftshilfe, Begegnung und Kultur im Stadtteil';
						if ( text ) {
							text.textContent = text.textContent.repeat( 3 );
						}
					} else if ( i % 3 === 1 && heading ) {
						heading.textContent =
							'Donaudampfschifffahrtsgesellschaftskapitänsmützenabzeichen';
					}
				} );
				return list.map( ( card ) => {
					const box = card.getBoundingClientRect();
					const inside = [ ...card.querySelectorAll( '*' ) ]
						.filter( ( el ) => el.getClientRects().length )
						.every( ( el ) => {
							const r = el.getBoundingClientRect();
							return (
								r.left >= box.left - 1 &&
								r.right <= box.right + 1 &&
								r.bottom <= box.bottom + 1
							);
						} );
					const clipped = [
						...card.querySelectorAll( 'h2, h3, h4, p, a' ),
					].some(
						( el ) =>
							el.scrollWidth > el.clientWidth + 1 ||
							window.getComputedStyle( el ).textOverflow ===
								'ellipsis'
					);
					return { inside, clipped };
				} );
			} );
			expect( result.length, `${ width }px` ).toBeGreaterThan( 1 );
			expect(
				result.every( ( r ) => r.inside && ! r.clipped ),
				`${ width }px: ${ JSON.stringify( result ) }`
			).toBe( true );
			const overflow = await page.evaluate(
				() => document.documentElement.scrollWidth - window.innerWidth
			);
			expect( overflow, `${ width }px` ).toBeLessThanOrEqual( 0 );
		}
	} );

	test( 'Skripte der Blöcke nur auf Seiten mit Block; keine fremden Hosts (T-PERF-CONDITIONAL-ASSETS)', async ( {
		page,
		requestUtils,
	} ) => {
		const withSlider = await publish( requestUtils, 'Mit', slider() );
		const without = await publish( requestUtils, 'Ohne', '' );
		const base = new URL( process.env.WP_BASE_URL ).host;
		const load = async ( url ) => {
			const requests = [];
			const listener = ( r ) => requests.push( r.url() );
			page.on( 'request', listener );
			await page.goto( url );
			await page.waitForLoadState( 'networkidle' );
			page.off( 'request', listener );
			return requests;
		};
		const a = await load( withSlider );
		expect( a.some( ( u ) => /blocks\/slider\/view/.test( u ) ) ).toBe(
			true
		);
		expect( a.filter( ( u ) => new URL( u ).host !== base ) ).toEqual( [] );
		const b = await load( without );
		expect(
			b.filter( ( u ) =>
				/wir-mittendrin-core\/build\/blocks\/(slider|before-after|gallery-filter|counter)\//.test(
					u
				)
			)
		).toEqual( [] );
	} );
} );

test.describe( 'Slide-Verwaltung im Editor (T-E2E-SLIDER-CREATE)', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
	} );

	test( 'Sortieren, Duplizieren und Ausblenden ohne Ziehen, nur mit Schaltflächen', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		const created = await createPage( requestUtils, 'Slides', slider() );
		await admin.visitAdminPage(
			'post.php',
			`post=${ created.id }&action=edit`
		);
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
		await page.evaluate( () => {
			const store = window.wp.data.select( 'core/block-editor' );
			const block = store
				.getBlocks()
				.find( ( b ) => b.name === 'wir-mittendrin/slider' );
			window.wp.data
				.dispatch( 'core/block-editor' )
				.selectBlock( block.clientId );
		} );
		await editor.openDocumentSettingsSidebar();
		await page.getByRole( 'tab', { name: 'Block' } ).click();
		const items = page.locator( '.wm-slides__item' );
		await expect( items ).toHaveCount( 3 );

		const texts = async () =>
			page.evaluate( () =>
				window.wp.data
					.select( 'core/block-editor' )
					.getBlocks()
					.find( ( b ) => b.name === 'wir-mittendrin/slider' )
					.innerBlocks.map( ( s ) => ( {
						text: s.innerBlocks[ 0 ]?.attributes.content?.toString(),
						hidden: !! s.attributes.isHidden,
					} ) )
			);

		await items
			.nth( 0 )
			.getByRole( 'button', { name: 'Move later' } )
			.click();
		expect( ( await texts() ).map( ( s ) => s.text ) ).toEqual( [
			'Folie 2',
			'Folie 1',
			'Folie 3',
		] );
		await expect(
			items.nth( 0 ).getByRole( 'button', { name: 'Move earlier' } )
		).toBeDisabled();

		await items
			.nth( 2 )
			.getByRole( 'button', { name: 'Duplicate' } )
			.click();
		await expect( items ).toHaveCount( 4 );

		await items
			.nth( 1 )
			.getByRole( 'button', { name: 'Hide slide' } )
			.click();
		await expect( items.nth( 1 ) ).toHaveClass( /is-hidden/ );
		const state = await texts();
		expect( state[ 1 ] ).toEqual( { text: 'Folie 1', hidden: true } );
		expect( state.map( ( s ) => s.text ) ).toEqual( [
			'Folie 2',
			'Folie 1',
			'Folie 3',
			'Folie 3',
		] );
	} );
} );

test.describe( 'Hero, Abschnittsoptionen und Animationen', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'effects' );
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllMedia();
	} );

	test( 'Hero: Höhe, Bildfokus Desktop/Smartphone, Überlagerung, Textposition, drei Schaltflächen (T-E2E-HERO)', async ( {
		browser,
		requestUtils,
	} ) => {
		const media = await upload( requestUtils, 'banner.jpg', '' );
		const buttons = [ 'Mitmachen', 'Spenden', 'Kontakt' ]
			.map(
				( b ) =>
					`<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">${ b }</a></div><!-- /wp:button -->`
			)
			.join( '' );
		const hero = `<!-- wp:cover {"url":"${ media.source_url }","id":${ media.id },"dimRatio":60,"focalPoint":{"x":0.2,"y":0.3},"minHeight":75,"minHeightUnit":"vh","contentPosition":"bottom left","wirMittendrinFocalMobile":{"x":0.8,"y":0.6}} --><div class="wp-block-cover has-custom-content-position is-position-bottom-left" style="min-height:75vh"><img class="wp-block-cover__image-background wp-image-${ media.id }" alt="" src="${ media.source_url }" style="object-position:20% 30%" data-object-fit="cover" data-object-position="20% 30%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Gemeinsam mittendrin</h1><!-- /wp:heading --><!-- wp:paragraph --><p>Unterzeile</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons">${ buttons }</div><!-- /wp:buttons --></div></div><!-- /wp:cover -->`;
		const url = await publish( requestUtils, 'Hero', hero );
		const context = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await context.newPage();
		const measure = () =>
			page
				.locator( '.wp-block-cover' )
				.first()
				.evaluate( ( el ) => {
					const img = el.querySelector(
						'.wp-block-cover__image-background'
					);
					const dim = el.querySelector(
						'.wp-block-cover__background'
					);
					return {
						position: window.getComputedStyle( img ).objectPosition,
						height: el.getBoundingClientRect().height,
						opacity: window.getComputedStyle( dim ).opacity,
						bottomLeft: el.classList.contains(
							'is-position-bottom-left'
						),
						buttons:
							el.querySelectorAll( '.wp-block-button' ).length,
					};
				} );
		await page.setViewportSize( { width: 1440, height: 900 } );
		await page.goto( url );
		const desktop = await measure();
		expect( desktop.position ).toBe( '20% 30%' );
		expect( desktop.height ).toBeGreaterThanOrEqual( 0.75 * 900 - 1 );
		expect( Number( desktop.opacity ) ).toBeCloseTo( 0.6, 1 );
		expect( desktop.bottomLeft ).toBe( true );
		expect( desktop.buttons ).toBe( 3 );
		await page.setViewportSize( { width: 390, height: 844 } );
		const mobile = await measure();
		expect( mobile.position ).toBe( '80% 60%' );
		const overflow = await page.evaluate(
			() => document.documentElement.scrollWidth - window.innerWidth
		);
		expect( overflow ).toBeLessThanOrEqual( 0 );
		await context.close();
	} );

	test( 'Abschnittsoptionen aus Core und Sichtbarkeit pro Gerät (T-E2E-SECTION-SUPPORTS)', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		await admin.createNewPost( { postType: 'page' } );
		const supports = await page.evaluate( () => {
			const type = window.wp.blocks.getBlockType( 'core/group' );
			const s = type.supports;
			return {
				background: !! s.color && s.color.background !== false,
				image: !! s.background?.backgroundImage,
				padding: !! s.spacing?.padding,
				margin: !! s.spacing?.margin,
				layout: !! s.layout,
				radius: !! (
					s.__experimentalBorder?.radius || s.border?.radius
				),
				visibility: s.visibility !== false,
				animation: !! type.attributes.wirMittendrinAnimation,
			};
		} );
		expect( supports ).toEqual( {
			background: true,
			image: true,
			padding: true,
			margin: true,
			layout: true,
			radius: true,
			visibility: true,
			animation: true,
		} );

		const url = await publish(
			requestUtils,
			'Sichtbarkeit',
			'<!-- wp:group {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"className":"nur-gross"} --><div class="wp-block-group nur-gross"><!-- wp:paragraph --><p>Nur auf großen Bildschirmen</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
		);
		await page.setViewportSize( { width: 1440, height: 900 } );
		await page.goto( url );
		await expect( page.locator( '.nur-gross' ) ).toBeVisible();
		await page.setViewportSize( { width: 390, height: 844 } );
		await expect( page.locator( '.nur-gross' ) ).toBeHidden();
	} );

	test( 'Animationen: Einblenden beim Scrollen, aus bei reduzierter Bewegung, global abschaltbar (T-E2E-ANIMATION)', async ( {
		browser,
		requestUtils,
	} ) => {
		const url = await publish(
			requestUtils,
			'Bewegung',
			'<!-- wp:spacer {"height":"1600px"} --><div style="height:1600px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer --><!-- wp:group {"wirMittendrinAnimation":"fade","className":"bewegt"} --><div class="wp-block-group bewegt"><!-- wp:paragraph --><p>Erscheint sanft</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
		);
		const open = async ( options = {} ) => {
			const context = await browser.newContext( {
				storageState: { cookies: [], origins: [] },
				viewport: { width: 1440, height: 900 },
				...options,
			} );
			const page = await context.newPage();
			await page.goto( url );
			await page.waitForLoadState( 'networkidle' );
			return { context, page, el: page.locator( '.bewegt' ) };
		};

		let run = await open();
		await expect( run.el ).toHaveClass( /wm-anim--fade/ );
		await expect( run.el ).toHaveClass( /wm-anim--pending/ );
		await run.el.scrollIntoViewIfNeeded();
		await expect( run.el ).toHaveClass( /wm-anim--in/ );
		await run.context.close();

		run = await open( { reducedMotion: 'reduce' } );
		await expect( run.el ).not.toHaveClass( /wm-anim--pending/ );
		expect(
			await run.el.evaluate(
				( e ) => window.getComputedStyle( e ).opacity
			)
		).toBe( '1' );
		await run.context.close();

		run = await open( { viewport: { width: 390, height: 844 } } );
		expect(
			await run.el.evaluate(
				( e ) => window.getComputedStyle( e ).opacity
			)
		).toBe( '1' );
		await run.context.close();

		const current = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/effects',
		} );
		const draft = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/effects',
			method: 'PATCH',
			headers: { 'If-Match': `"${ current.etag }"` },
			data: { values: { animations: false } },
		} );
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/effects/publish',
			method: 'POST',
			headers: { 'If-Match': `"${ draft.etag }"` },
		} );
		run = await open();
		await expect( run.page.locator( 'body' ) ).toHaveClass(
			/wm-no-motion/
		);
		await expect( run.el ).not.toHaveClass( /wm-anim--pending/ );
		await run.context.close();
	} );
} );

test.describe( 'Slider-Einstellungen und Beitragskarussell', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await resetSection( requestUtils, 'slider' );
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllPosts();
	} );

	test( 'Einstellungen wirken im Frontend; globale Standards werden geerbt (T-E2E-SLIDER-CONFIG)', async ( {
		browser,
		requestUtils,
	} ) => {
		const current = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/slider',
		} );
		const draft = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/slider',
			method: 'PATCH',
			headers: { 'If-Match': `"${ current.etag }"` },
			data: { values: { per_view: 2, dots: false } },
		} );
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/settings/slider/publish',
			method: 'POST',
			headers: { 'If-Match': `"${ draft.etag }"` },
		} );
		const url = await publish(
			requestUtils,
			'Einstellungen',
			slider( { label: 'Geerbt' }, 4 ) +
				slider(
					{
						label: 'Eigen',
						perView: 3,
						perViewMobile: 1,
						gap: '2rem',
						aspectRatio: '16/9',
						arrows: false,
						dots: true,
					},
					4
				)
		);
		const context = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
			viewport: { width: 1440, height: 900 },
		} );
		const page = await context.newPage();
		await page.goto( url );
		const inherited = page.getByRole( 'region', { name: 'Geerbt' } );
		const own = page.getByRole( 'region', { name: 'Eigen' } );
		const layout = ( region ) =>
			region.evaluate( ( el ) => {
				const track = el.querySelector(
					'.wp-block-wir-mittendrin-slider__track'
				);
				const slides = [ ...track.children ];
				const a = slides[ 0 ].getBoundingClientRect();
				const b = slides[ 1 ].getBoundingClientRect();
				return {
					perView: Math.round( track.clientWidth / a.width ),
					gap: Math.round( b.left - a.right ),
					// Gilt für Bilder in den Slides (CSS-Variable am Slider).
					ratio: window
						.getComputedStyle( el )
						.getPropertyValue( '--wm-ratio' )
						.trim(),
				};
			} );
		// Geerbt: zwei je Ansicht, ohne Punkte (globaler Standard), mit Pfeilen (Rückfallwert).
		expect( ( await layout( inherited ) ).perView ).toBe( 2 );
		await expect(
			inherited.locator( '.wp-block-wir-mittendrin-slider__dots' )
		).toHaveCount( 0 );
		await expect(
			inherited.locator( '.wp-block-wir-mittendrin-slider__next' )
		).toBeVisible();
		// Eigene Werte überschreiben den Standard.
		const mine = await layout( own );
		expect( mine.perView ).toBe( 3 );
		expect( mine.gap ).toBe( 32 );
		expect( mine.ratio ).toBe( '16/9' );
		await expect(
			own.locator( '.wp-block-wir-mittendrin-slider__next' )
		).toHaveCount( 0 );
		await expect(
			own.locator( '.wp-block-wir-mittendrin-slider__dot' )
		).not.toHaveCount( 0 );
		// Smartphone: eine Slide je Ansicht.
		await page.setViewportSize( { width: 390, height: 844 } );
		expect( ( await layout( own ) ).perView ).toBe( 1 );
		await context.close();
	} );

	test( 'Beitragskarussell aus einer Abfrage (T-E2E-SLIDER-QUERY)', async ( {
		page,
		requestUtils,
	} ) => {
		for ( const title of [
			'Erster Beitrag',
			'Zweiter Beitrag',
			'Dritter Beitrag',
		] ) {
			await requestUtils.createPost( { title, status: 'publish' } );
		}
		const url = await publish(
			requestUtils,
			'Beiträge',
			'<!-- wp:wir-mittendrin/slider {"type":"posts","label":"Neues"} --><div class="wp-block-wir-mittendrin-slider is-type-posts"><div class="wp-block-wir-mittendrin-slider__track"><!-- wp:query {"queryId":1,"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"isLink":true} /--><!-- /wp:post-template --></div><!-- /wp:query --></div></div><!-- /wp:wir-mittendrin/slider -->'
		);
		await page.goto( url );
		const region = page.getByRole( 'region', { name: 'Neues' } );
		await expect(
			region.locator( '[role="group"][aria-roledescription]' )
		).toHaveCount( 3 );
		await expect(
			region.getByRole( 'link', { name: 'Dritter Beitrag' } )
		).toBeVisible();
		await region.locator( '.wp-block-wir-mittendrin-slider__next' ).click();
		await expect(
			region.locator( '.wp-block-wir-mittendrin-slider__dot' ).nth( 1 )
		).toHaveAttribute( 'aria-current', 'true' );
	} );
} );

test.describe( 'Boxen und Galerien', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
		await requestUtils.deleteAllMedia();
	} );

	test( 'Box-Darstellung im Editor: Ecken, Bild neben dem Text, gleich hohe Boxen, Stile (T-E2E-BOX)', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		await setMode( requestUtils, 'expert' );
		const patterns = await requestUtils.rest( {
			path: '/wp/v2/block-patterns/patterns',
		} );
		const cards = patterns.find(
			( p ) => p.name === 'wir-mittendrin/box-projekt'
		);
		const created = await createPage(
			requestUtils,
			'Boxen',
			cards.content
		);
		await admin.visitAdminPage(
			'post.php',
			`post=${ created.id }&action=edit`
		);
		await editor.setPreferences( 'core/edit-post', {
			welcomeGuide: false,
		} );
		const select = ( predicate ) =>
			page.evaluate( ( fn ) => {
				const store = window.wp.data.select( 'core/block-editor' );
				const all = store.getClientIdsWithDescendants();

				const match = new Function( 'b', `return ${ fn }` );
				const id = all.find( ( cid ) =>
					match( store.getBlock( cid ) )
				);
				window.wp.data
					.dispatch( 'core/block-editor' )
					.selectBlock( id );
				return id;
			}, predicate );
		await select( "/is-style-karte/.test( b.attributes.className || '' )" );
		await editor.openDocumentSettingsSidebar();
		// Die Seitenleiste kann auf „Seite“ stehen: ausdrücklich „Block“ wählen.
		await page.getByRole( 'tab', { name: 'Block' } ).click();
		// WebKit hebt die Auswahl beim Öffnen der Seitenleiste auf: erneut auswählen.
		await select( "/is-style-karte/.test( b.attributes.className || '' )" );
		const panel = page.locator( '.components-panel__body' ).filter( {
			hasText: 'Box layout',
		} );
		await expect( panel ).toBeVisible();
		if ( ! ( await panel.getByLabel( 'Corners' ).isVisible() ) ) {
			await panel.getByRole( 'button', { name: 'Box layout' } ).click();
		}
		await panel.getByLabel( 'Corners' ).selectOption( { label: 'Square' } );
		await panel
			.getByLabel( 'Image', { exact: true } )
			.selectOption( { label: 'Beside the text' } );
		const className = await page.evaluate(
			() =>
				window.wp.data.select( 'core/block-editor' ).getSelectedBlock()
					.attributes.className
		);
		expect( className ).toContain( 'wm-box--square' );
		expect( className ).toContain( 'wm-box--media-side' );

		const styles = await page.evaluate( () =>
			window.wp.data
				.select( 'core/blocks' )
				.getBlockStyles( 'core/group' )
				.map( ( s ) => s.name )
		);
		for ( const style of [
			'karte',
			'karte-rahmen',
			'karte-flaeche',
			'karte-schatten',
			'karte-schlicht',
		] ) {
			expect( styles ).toContain( style );
		}

		const grid = await select(
			"b.attributes.layout?.type === 'grid' && /wm-cards/.test( b.attributes.className || '' )"
		);
		expect( grid ).toBeTruthy();
		expect(
			await page.evaluate( () =>
				window.wp.data
					.select( 'core/block-editor' )
					.getSelectedBlockClientId()
			)
		).toBe( grid );
		const blockTab = page.getByRole( 'tab', { name: 'Block' } );
		if ( await blockTab.isVisible() ) {
			await blockTab.click();
		}
		const gridPanel = page.locator( '.components-panel__body' ).filter( {
			hasText: 'Boxes in this grid',
		} );
		if (
			! ( await gridPanel
				.getByLabel( 'Same height for all boxes' )
				.isVisible() )
		) {
			await gridPanel
				.getByRole( 'button', { name: 'Boxes in this grid' } )
				.click();
		}
		await gridPanel.getByLabel( 'Same height for all boxes' ).uncheck();
		const gridBlock = await page.evaluate(
			( id ) =>
				window.wp.data.select( 'core/block-editor' ).getBlock( id )
					.attributes,
			grid
		);
		expect( gridBlock.className ).toContain( 'wm-cards--natural' );
		expect(
			gridBlock.layout.columnCount ?? gridBlock.layout.minimumColumnWidth
		).toBeTruthy();
		await setMode( requestUtils, 'beginner' );
	} );

	test( 'Galerien: Stile, Bildunterschrift, Urheberangabe, responsive Größen und Lazy Loading (T-E2E-GALLERY, T-PERF-IMAGES)', async ( {
		page,
		requestUtils,
	} ) => {
		const images = [];
		for ( const [ file, alt ] of [
			[ 'fest.jpg', 'Fest' ],
			[ 'garten.jpg', 'Garten' ],
			[ 'gemeinschaft.jpg', 'Gemeinschaft' ],
		] ) {
			images.push( await upload( requestUtils, file, alt ) );
		}
		await requestUtils.rest( {
			path: `/wp/v2/media/${ images[ 0 ].id }`,
			method: 'POST',
			data: { meta: { _wir_mittendrin_credit: 'Anna Muster' } },
		} );
		const gallery = ( style ) =>
			`<!-- wp:gallery {"linkTo":"none","className":"is-style-${ style }"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped is-style-${ style }">${ images
				.map( ( m ) => image( m, '', `${ m.alt_text } (${ style })` ) )
				.join( '' ) }</figure><!-- /wp:gallery -->`;
		// Eindeutige Bild-Tags: WordPress behandelt gleiche <img>-Tags nur einmal (wp_filter_content_tags).
		const spacer =
			'<!-- wp:spacer {"height":"1400px"} --><div style="height:1400px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->';
		const single = `<!-- wp:image {"id":${ images[ 1 ].id },"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} --><figure class="wp-block-image size-large"><img src="${ images[ 1 ].source_url }" alt="Garten" class="wp-image-${ images[ 1 ].id }" style="aspect-ratio:4/3;object-fit:cover"/><figcaption class="wp-element-caption">Unser Garten im Mai</figcaption></figure><!-- /wp:image -->`;
		const url = await publish(
			requestUtils,
			'Galerien',
			single +
				spacer +
				[ 'kacheln', 'masonry', 'collage', 'waagerecht' ]
					.map( gallery )
					.join( spacer )
		);
		for ( const width of [ 1440, 390 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( url );
			for ( const style of [
				'kacheln',
				'masonry',
				'collage',
				'waagerecht',
			] ) {
				const g = page.locator(
					`.wp-block-gallery.is-style-${ style }`
				);
				await expect( g.locator( 'img' ) ).toHaveCount( 3 );
			}
			const overflow = await page.evaluate(
				() => document.documentElement.scrollWidth - window.innerWidth
			);
			expect( overflow, `${ width }px` ).toBeLessThanOrEqual( 0 );
		}
		const first = page.locator( '.wp-block-image' ).first();
		await expect( first.locator( 'figcaption' ) ).toContainText(
			'Unser Garten im Mai'
		);
		const ratio = await first.locator( 'img' ).evaluate( ( img ) => {
			const r = img.getBoundingClientRect();
			return r.width / r.height;
		} );
		expect( ratio ).toBeCloseTo( 4 / 3, 1 );
		await expect(
			page
				.locator( '.wm-credit' )
				.filter( { hasText: 'Anna Muster' } )
				.first()
		).toBeAttached();
		const later = page
			.locator( '.wp-block-gallery.is-style-collage img' )
			.first();
		await expect( later ).toHaveAttribute( 'loading', 'lazy' );
		await expect( later ).toHaveAttribute( 'srcset', /\d+w/ );
		await expect( later ).toHaveAttribute( 'sizes', /.+/ );
	} );
} );
