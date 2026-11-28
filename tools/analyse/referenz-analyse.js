// Read-only analysis of the public reference site (no form submissions, no logins).
const { chromium } = require( 'playwright' );
const fs = require( 'fs' );
const path = require( 'path' );

const OUT = process.argv[ 2 ];
const URLS = fs
	.readFileSync( process.argv[ 3 ], 'utf8' )
	.trim()
	.split( '\n' )
	.map( ( l ) => l.split( ' ' )[ 1 ] );
const VIEWPORTS = [
	{ name: 'desktop-1440', width: 1440, height: 900 },
	{ name: 'laptop-1024', width: 1024, height: 768 },
	{ name: 'tablet-768', width: 768, height: 1024 },
	{ name: 'phone-390', width: 390, height: 844 },
];
const SELECTORS = [
	'html',
	'body',
	'.site',
	'header.head',
	'header.head .inner',
	'.logo',
	'.logo a',
	'.open_nav',
	'nav .nav',
	'nav .nav > li:first-child > a',
	'nav .nav > li.last > a',
	'nav .nav > li.divider',
	'#subhead',
	'.px-banner',
	'.px-banner .text',
	'.px-banner h1',
	'.px-banner p',
	'.allcont',
	'section.cont',
	'.frame > .inner',
	'h1',
	'h2',
	'h3',
	'h4',
	'p',
	'main a:not(.button):not(.button-secondary)',
	'a.button',
	'a.button-secondary',
	'.maincolortext',
	'.secondarycolortext',
	'.largetext',
	'.px-textcolumns .text',
	'.px-grid2cols',
	'.px-imageslider .images',
	'.slider-controls',
	'.slide-dots',
	'.px-textimage',
	'.px-textonimage',
	'.px-textonimage .text',
	'.px-boximage',
	'.px-boximage-inner',
	'.px-boximage .image-inner img',
	'.frame-lightbgbox',
	'.frame-cibgbox',
	'.shadow-1',
	'.shadow_1',
	'footer.foot',
	'footer.foot .inner',
	'footer.foot a',
	'.foot-btm',
	'.foot-btm .inner',
	'.foot-btm a',
	'.stickybuttons',
	'form',
	'input[type=text]',
	'textarea',
	'label',
	'table',
	'ul',
	'li',
	'figure',
	'figcaption',
	'img',
];
const PROPS = [
	'display',
	'position',
	'top',
	'zIndex',
	'width',
	'height',
	'maxWidth',
	'minHeight',
	'marginTop',
	'marginBottom',
	'marginLeft',
	'marginRight',
	'paddingTop',
	'paddingRight',
	'paddingBottom',
	'paddingLeft',
	'color',
	'backgroundColor',
	'backgroundImage',
	'fontFamily',
	'fontSize',
	'fontWeight',
	'lineHeight',
	'letterSpacing',
	'textTransform',
	'textAlign',
	'textDecorationLine',
	'borderTopWidth',
	'borderTopStyle',
	'borderTopColor',
	'borderBottomWidth',
	'borderBottomColor',
	'borderRadius',
	'boxShadow',
	'gap',
	'gridTemplateColumns',
	'columnCount',
	'columnGap',
	'objectFit',
	'aspectRatio',
	'transition',
];

( async () => {
	const browser = await chromium.launch();
	const report = {};
	for ( const vp of VIEWPORTS ) {
		const ctx = await browser.newContext( {
			viewport: { width: vp.width, height: vp.height },
			deviceScaleFactor: 1,
			locale: 'de-DE',
			userAgent:
				'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130 Safari/537.36 (Wir-mittendrin-Analyse)',
		} );
		const page = await ctx.newPage();
		const external = new Set();
		page.on( 'request', ( r ) => {
			const h = new URL( r.url() ).host;
			if ( ! h.endsWith( 'wir-mittendrin.de' ) ) {
				external.add( h );
			}
		} );
		for ( const url of URLS ) {
			const slug =
				new URL( url ).pathname.replace( /\//g, '' ) || 'startseite';
			await page.goto( url, {
				waitUntil: 'networkidle',
				timeout: 60000,
			} );
			// scroll through the page to trigger scroll animations / lazy images
			const total = await page.evaluate(
				() => document.documentElement.scrollHeight
			);
			for ( let y = 0; y < total; y += Math.round( vp.height * 0.6 ) ) {
				await page.evaluate( ( yy ) => window.scrollTo( 0, yy ), y );
				await page.waitForTimeout( 180 );
			}
			await page.evaluate( () => window.scrollTo( 0, 0 ) );
			await page.waitForTimeout( 700 );
			const dir = path.join( OUT, vp.name );
			fs.mkdirSync( dir, { recursive: true } );
			await page.screenshot( {
				path: path.join( dir, `${ slug }-full.jpg` ),
				fullPage: true,
				type: 'jpeg',
				quality: 62,
			} );
			await page.screenshot( {
				path: path.join( dir, `${ slug }-viewport.jpg` ),
				type: 'jpeg',
				quality: 70,
			} );
			const data = await page.evaluate(
				( { SELECTORS, PROPS } ) => {
					const res = {};
					for ( const s of SELECTORS ) {
						const el = document.querySelector( s );
						if ( ! el ) {
							continue;
						}
						const cs = getComputedStyle( el );
						const o = {
							count: document.querySelectorAll( s ).length,
						};
						for ( const p of PROPS ) {
							o[ p ] = cs[ p ];
						}
						const r = el.getBoundingClientRect();
						o.rect = {
							x: Math.round( r.x ),
							y: Math.round( r.y + window.scrollY ),
							w: Math.round( r.width ),
							h: Math.round( r.height ),
						};
						if ( s === '.logo a' || s === '.logo' ) {
							o.bg = cs.backgroundImage;
							o.bgSize = cs.backgroundSize;
						}
						res[ s ] = o;
					}
					const headings = [
						...document.querySelectorAll( 'h1,h2,h3,h4,h5,h6' ),
					].map(
						( h ) =>
							h.tagName +
							': ' +
							h.textContent
								.trim()
								.replace( /\s+/g, ' ' )
								.slice( 0, 90 )
					);
					const frames = [
						...document.querySelectorAll( 'main .frame' ),
					]
						.filter(
							( f ) => ! f.parentElement.closest( '.frame' )
						)
						.map( ( f ) =>
							f.className.replace(
								/frame-default |frame-list_type- /g,
								''
							)
						);
					const links = [
						...document.querySelectorAll( 'a[href]' ),
					].map( ( a ) => ( {
						t: a.textContent
							.trim()
							.replace( /\s+/g, ' ' )
							.slice( 0, 60 ),
						h: a.getAttribute( 'href' ),
					} ) );
					const imgs = [ ...document.querySelectorAll( 'img' ) ].map(
						( i ) => ( {
							src: i.getAttribute( 'src' ),
							w: i.naturalWidth,
							h: i.naturalHeight,
							alt: i.getAttribute( 'alt' ),
							loading: i.getAttribute( 'loading' ),
						} )
					);
					const docs = links.filter( ( l ) =>
						/\.(pdf|docx?|xlsx?|zip)(\?|$)/i.test( l.h )
					);
					const forms = [
						...document.querySelectorAll( 'form' ),
					].map( ( f ) => ( {
						action: f.getAttribute( 'action' ),
						fields: [
							...f.querySelectorAll( 'input,select,textarea' ),
						].map(
							( i ) =>
								( i.type || i.tagName ) +
								':' +
								( i.name || '' ) +
								( i.required ? '*' : '' )
						),
					} ) );
					const iframes = [
						...document.querySelectorAll( 'iframe' ),
					].map( ( i ) => i.src );
					const title = document.title;
					const desc = document.querySelector(
						'meta[name=description]'
					)?.content;
					const bodyClass = document.body.className;
					const docH = document.documentElement.scrollHeight;
					const overflowX =
						document.documentElement.scrollWidth >
						window.innerWidth;
					return {
						title,
						desc,
						bodyClass,
						docH,
						overflowX,
						headings,
						frames,
						links,
						imgs,
						docs,
						forms,
						iframes,
						styles: res,
					};
				},
				{ SELECTORS, PROPS }
			);
			report[ `${ vp.name }|${ slug }` ] = data;
			// mobile / collapsed navigation
			if ( vp.width <= 1024 ) {
				const btn = await page.$( '.open_nav' );
				if ( btn && ( await btn.isVisible() ) ) {
					await btn.click();
					await page.waitForTimeout( 800 );
					await page.screenshot( {
						path: path.join( dir, `${ slug }-nav-open.jpg` ),
						type: 'jpeg',
						quality: 70,
					} );
					report[ `${ vp.name }|${ slug }` ].navOpen =
						await page.evaluate( () => {
							const n =
								document.querySelector( 'header.head nav' );
							const cs = getComputedStyle( n );
							const a =
								document.querySelector( 'nav .nav > li > a' );
							const ca = getComputedStyle( a );
							return {
								nav: {
									display: cs.display,
									position: cs.position,
									bg: cs.backgroundColor,
									width: cs.width,
									height: cs.height,
									top: cs.top,
								},
								link: {
									color: ca.color,
									fontSize: ca.fontSize,
									fontWeight: ca.fontWeight,
									padding: ca.padding,
									bg: ca.backgroundColor,
								},
								htmlClass:
									document.documentElement.className.slice(
										0,
										200
									),
								bodyClass: document.body.className,
								ariaExpanded: document
									.querySelector( '.open_nav' )
									.getAttribute( 'aria-expanded' ),
							};
						} );
					await page.keyboard.press( 'Escape' );
					await page.waitForTimeout( 300 );
					await page.goto( url, { waitUntil: 'networkidle' } );
				}
			}
		}
		// keyboard focus check on desktop home
		if ( vp.width === 1440 ) {
			await page.goto( URLS[ 0 ], { waitUntil: 'networkidle' } );
			const focus = [];
			for ( let i = 0; i < 12; i++ ) {
				await page.keyboard.press( 'Tab' );
				focus.push(
					await page.evaluate( () => {
						const e = document.activeElement;
						const cs = getComputedStyle( e );
						return {
							tag: e.tagName,
							text: ( e.textContent || '' ).trim().slice( 0, 40 ),
							href: e.getAttribute( 'href' ),
							outline:
								cs.outlineStyle +
								' ' +
								cs.outlineWidth +
								' ' +
								cs.outlineColor,
							boxShadow: cs.boxShadow,
						};
					} )
				);
			}
			report.focusOrder = focus;
			await page.screenshot( {
				path: path.join( OUT, 'desktop-1440', 'startseite-focus.jpg' ),
				type: 'jpeg',
				quality: 70,
			} );
			// hover state of buttons / nav
			const hov = {};
			for ( const s of [
				'nav .nav > li:first-child > a',
				'nav .nav > li.last > a',
				'a.button',
				'a.button-secondary',
				'footer.foot a',
			] ) {
				const el = await page.$( s );
				if ( ! el ) {
					continue;
				}
				await el.scrollIntoViewIfNeeded();
				await el.hover();
				await page.waitForTimeout( 450 );
				hov[ s ] = await el.evaluate( ( e ) => {
					const c = getComputedStyle( e );
					return {
						color: c.color,
						bg: c.backgroundColor,
						border: c.borderTopColor,
						deco: c.textDecorationLine,
						shadow: c.boxShadow,
						transform: c.transform,
					};
				} );
			}
			report.hover = hov;
			// sticky header after scroll
			await page.evaluate( () => window.scrollTo( 0, 900 ) );
			await page.waitForTimeout( 800 );
			report.headerScrolled = await page.evaluate( () => {
				const h = document.querySelector( 'header.head' );
				const c = getComputedStyle( h );
				const r = h.getBoundingClientRect();
				return {
					cls: h.className,
					bodyCls: document.body.className,
					position: c.position,
					top: r.top,
					height: r.height,
					bg: c.backgroundColor,
					shadow: c.boxShadow,
				};
			} );
			await page.screenshot( {
				path: path.join(
					OUT,
					'desktop-1440',
					'startseite-scrolled.jpg'
				),
				type: 'jpeg',
				quality: 70,
			} );
		}
		report[ `${ vp.name }|external-hosts` ] = [ ...external ];
		await ctx.close();
	}
	fs.writeFileSync(
		path.join( OUT, 'messwerte.json' ),
		JSON.stringify( report, null, 1 )
	);
	await browser.close();
	console.log( 'done', Object.keys( report ).length );
} )().catch( ( e ) => {
	console.error( e );
	process.exit( 1 );
} );
