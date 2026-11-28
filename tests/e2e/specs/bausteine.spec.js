/**
 * Phase 5a – Bausteine. Test-IDs laut Testkatalog:
 * T-E2E-SLIDER-KEYBOARD, T-E2E-SLIDER-NOJS, T-E2E-SLIDER-CREATE (Slide-Verwaltung ohne Ziehen),
 * T-A11Y-SLIDER, T-A11Y-REDUCED-MOTION, T-E2E-LIGHTBOX, T-A11Y-LIGHTBOX (Tastatur, Escape,
 * Fokus), T-E2E-BEFORE-AFTER, T-E2E-GALLERY-FILTER, T-E2E-THEME-NO-PLUGIN (Plugin-Blöcke ohne
 * Plugin, Vorlagen gesperrt), T-E2E-GLOBAL-STYLES und T-E2E-MODE-SWITCH (Experteneinstellungen
 * als Entwurf), T-E2E-HEADER, T-E2E-FOOTER (Reihenfolge per Schaltflächen), T-E2E-QUICKSTART
 * (Galerie), T-VIS-CARDS-EXTREME (emuliert: 400 % Zoom als 320 px), T-PERF-CONDITIONAL-ASSETS.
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

function image( media, extra = '' ) {
	return `<!-- wp:image {"id":${ media.id },"sizeSlug":"large","linkDestination":"none"${ extra }} --><figure class="wp-block-image size-large"><img src="${ media.source_url }" alt="${ media.alt_text }" class="wp-image-${ media.id }"/></figure><!-- /wp:image -->`;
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
		await expect( first ).toHaveAttribute(
			'aria-roledescription',
			'carousel'
		);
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
		await first.getByRole( 'button', { name: /previous/i } ).click();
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
		await filters.getByRole( 'button', { name: 'All' } ).click();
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
		const cards = patterns.find(
			( p ) => p.name === 'wir-mittendrin/karten-bild'
		);
		const url = await publish(
			requestUtils,
			'Karten extrem',
			cards.content
		);
		for ( const width of [ 1440, 390, 320 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( url );
			const result = await page.evaluate( () => {
				const list = [
					...document.querySelectorAll(
						'.wp-block-group[class*="is-style-karte"]'
					),
				];
				const [ a, b ] = list;
				// Sehr langer Titel, ein sehr langes Wort, dreifacher Text.
				a.querySelector( 'h2, h3, h4' ).textContent =
					'Gemeinsam für ein lebendiges Viertel: Unser Projekt für Nachbarschaftshilfe, Begegnung und Kultur im Stadtteil';
				b.querySelector( 'h2, h3, h4' ).textContent =
					'Donaudampfschifffahrtsgesellschaftskapitänsmützenabzeichen';
				const text = a.querySelector( 'p' );
				text.textContent = text.textContent.repeat( 3 );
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
