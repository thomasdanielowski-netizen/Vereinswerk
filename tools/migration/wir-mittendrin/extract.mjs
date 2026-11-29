/**
 * Erfasst die öffentlichen Inhalte von www.wir-mittendrin.de für das Importpaket (Vorgriff Phase 7).
 *
 * Nur lesend: Seiten laut sitemap.xml, Bilder und PDFs, die diese Seiten einbinden, und das Logo aus
 * dem öffentlichen Theme-Ordner (robots.txt erlaubt `/typo3conf/ext/* /Resources/Public/`). Keine
 * Formularabsendungen, keine Logins. Zwischen den Abrufen liegt eine Pause.
 *
 * Ausgabe (von git ignoriert, enthält Texte und Bilder des Vereins):
 *   .local/migration/wir-mittendrin/inhalt.json   Texte je Seite und Inhaltselement
 *   .local/migration/wir-mittendrin/medien/       Bilder, PDFs, Logo (PNG)
 *   .local/migration/wir-mittendrin/quellen.json  URL, SHA-256, Abrufzeit
 *
 * Aufruf: node tools/migration/wir-mittendrin/extract.mjs [--offline]
 *   --offline  nutzt die zuletzt gespeicherten HTML-Dateien (html/) statt neu abzurufen.
 */
import { createHash } from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';

const require = createRequire( import.meta.url );
const { chromium } = require( 'playwright' );

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../../..'
);
const OUT = path.join( ROOT, '.local/migration/wir-mittendrin' );
const BASE = 'https://www.wir-mittendrin.de';
const UA = 'Mozilla/5.0 (compatible; Wir-mittendrin-Migration; nur lesend)';
const OFFLINE = process.argv.includes( '--offline' );
const LOGO = '/typo3conf/ext/pxwirmittendrin/Resources/Public/Images/logo.svg';

const sleep = ( ms ) => new Promise( ( r ) => setTimeout( r, ms ) );
const sha = ( buf ) => createHash( 'sha256' ).update( buf ).digest( 'hex' );

async function get( url ) {
	const res = await fetch( url, { headers: { 'User-Agent': UA } } );
	if ( ! res.ok ) {
		throw new Error( `${ res.status } ${ url }` );
	}
	await sleep( 400 );
	return Buffer.from( await res.arrayBuffer() );
}

/** Seiten aus der Sitemap (mit Unter-Sitemap). */
async function pages() {
	const index = ( await get( `${ BASE }/sitemap.xml` ) ).toString();
	const subs = [ ...index.matchAll( /<loc>([^<]+)<\/loc>/g ) ].map( ( m ) =>
		m[ 1 ].replace( /&amp;/g, '&' )
	);
	const urls = [];
	for ( const sub of subs ) {
		const xml = ( await get( sub ) ).toString();
		for ( const m of xml.matchAll(
			/<url>\s*<loc>([^<]+)<\/loc>(?:\s*<lastmod>([^<]+)<\/lastmod>)?/g
		) ) {
			urls.push( { url: m[ 1 ], lastmod: m[ 2 ] || '' } );
		}
	}
	return urls;
}

/** Läuft im Browser (ohne JavaScript der Seite): Inhaltselemente als Daten. */
function extractInPage() {
	const inline = ( el ) => {
		const walk = ( node ) => {
			if ( node.nodeType === 3 ) {
				return node.textContent
					.replace( /\s+/g, ' ' )
					.replace( /&/g, '&amp;' )
					.replace( /</g, '&lt;' );
			}
			if ( node.nodeType !== 1 ) {
				return '';
			}
			const tag = node.tagName.toLowerCase();
			if ( tag === 'br' ) {
				return '<br>';
			}
			const inner = [ ...node.childNodes ].map( walk ).join( '' );
			if ( tag === 'strong' || tag === 'b' ) {
				return inner.trim() ? `<strong>${ inner }</strong>` : inner;
			}
			// Große Schrift der Referenz (`largetext`) bleibt markiert (Stil „Großer Text“ im Import).
			if ( tag === 'span' && node.classList.contains( 'largetext' ) ) {
				return inner.trim()
					? `<span class="largetext">${ inner }</span>`
					: inner;
			}
			// Orange Wörter der Referenz (`maincolortext`) → <mark> (Stil „Markenwort“ im Import).
			if (
				tag === 'span' &&
				node.classList.contains( 'maincolortext' )
			) {
				return inner.trim() ? `<mark>${ inner }</mark>` : inner;
			}
			if ( tag === 'em' || tag === 'i' ) {
				return inner.trim() ? `<em>${ inner }</em>` : inner;
			}
			if ( tag === 'a' ) {
				return `<a href="${ node.getAttribute( 'href' ) || '' }">${ inner }</a>`;
			}
			return inner;
		};
		return walk( el )
			.replace( new RegExp( '\u00a0', 'g' ), ' ' )
			.replace( /\s*<br>\s*/g, '<br>' )
			.replace( /<\/strong>(\s*)<strong>/g, '$1' )
			.replace( / {2,}/g, ' ' )
			.trim();
	};
	const align = ( el ) => {
		if ( el.classList.contains( 'text-center' ) ) {
			return 'center';
		}
		return el.classList.contains( 'text-right' ) ? 'right' : '';
	};
	const image = ( img ) => ( {
		t: 'img',
		src: img.getAttribute( 'src' ),
		alt: ( img.getAttribute( 'alt' ) || '' ).trim(),
		w: Number( img.getAttribute( 'width' ) ) || 0,
		h: Number( img.getAttribute( 'height' ) ) || 0,
	} );
	// Bausteine eines Textbereichs in Lesereihenfolge.
	const items = ( root ) => {
		const out = [];
		const visit = ( el ) => {
			for ( const child of el.children ) {
				const tag = child.tagName.toLowerCase();
				if ( child.classList.contains( 'frame' ) ) {
					continue; // verschachtelte Elemente kommen gesondert
				}
				if ( /^h[1-6]$/.test( tag ) ) {
					out.push( {
						t: tag,
						html: inline( child ),
						align: align( child ),
					} );
				} else if ( tag === 'p' ) {
					const links = [
						...child.querySelectorAll(
							'a.button, a.button-secondary'
						),
					];
					if (
						links.length &&
						child.textContent.trim() ===
							links
								.map( ( a ) => a.textContent )
								.join( '' )
								.trim()
					) {
						out.push( {
							t: 'buttons',
							align: align( child ),
							links: links.map( ( a ) => ( {
								href: a.getAttribute( 'href' ),
								text: a.textContent.trim(),
								secondary:
									a.classList.contains( 'button-secondary' ),
							} ) ),
						} );
					} else if (
						child.querySelector( 'img' ) &&
						! child.textContent.trim()
					) {
						child
							.querySelectorAll( 'img' )
							.forEach( ( i ) => out.push( image( i ) ) );
					} else if ( child.textContent.trim() ) {
						out.push( {
							t: 'p',
							html: inline( child ),
							align: align( child ),
							cls: child.className || '',
						} );
					}
				} else if ( tag === 'ul' || tag === 'ol' ) {
					out.push( {
						t: tag,
						items: [
							...child.querySelectorAll( ':scope > li' ),
						].map( inline ),
					} );
				} else if ( tag === 'table' ) {
					out.push( {
						t: 'table',
						rows: [ ...child.querySelectorAll( 'tr' ) ].map(
							( tr ) => [ ...tr.children ].map( inline )
						),
					} );
				} else if ( tag === 'img' ) {
					out.push( image( child ) );
				} else if (
					tag === 'button' ||
					tag === 'script' ||
					tag === 'style' ||
					tag === 'form'
				) {
					continue;
				} else {
					visit( child );
				}
			}
		};
		visit( root );
		return out;
	};
	const frame = ( el ) => {
		const type = (
			[ ...el.classList ].find( ( c ) =>
				c.startsWith( 'frame-type-' )
			) || ''
		)
			.replace( 'frame-type-', '' )
			.replace( 'pxwirmittendrin_', '' );
		const id = el.querySelector( ':scope > .anchor' )?.id || '';
		const data = { id, type };
		const inner = el.querySelector( ':scope > .inner' ) || el;
		const box = inner.firstElementChild;
		if ( box ) {
			data.variant = [ ...box.classList ].filter( ( c ) =>
				/^(imageposition|bg-color|reverse-flow|large-height|divider|px-textimage--bg-image)/.test(
					c
				)
			);
			if ( box.classList.contains( 'reverse-flow' ) ) {
				data.variant.push( 'reverse-flow' );
			}
		}
		if ( type === 'grid2cols' || type === 'grid3cols' ) {
			data.cols = [
				...inner.querySelectorAll( ':scope > div > .col' ),
			].map( ( col ) =>
				[ ...col.querySelectorAll( ':scope > .frame' ) ].map( frame )
			);
			return data;
		}
		if ( type === 'imageslider' ) {
			data.items = [ ...inner.querySelectorAll( '.slide img' ) ].map(
				image
			);
			return data;
		}
		if ( type === 'mapbox' ) {
			const img = inner.querySelector( 'img' );
			data.items = img ? [ image( img ) ] : [];
			const script = el.querySelector( 'script' )?.textContent || '';
			const lat = script.match( /'latitude':\s*([\d.]+)/ );
			const lng = script.match( /'longitude':\s*([\d.]+)/ );
			data.geo =
				lat && lng
					? { lat: Number( lat[ 1 ] ), lng: Number( lng[ 1 ] ) }
					: null;
			return data;
		}
		if (
			type === 'uploads' ||
			inner.querySelector( '.ce-uploads, .px-downloads' )
		) {
			data.files = [ ...inner.querySelectorAll( 'a[href]' ) ]
				.filter( ( a ) =>
					/\.(pdf|docx?|xlsx?)$/i.test( a.getAttribute( 'href' ) )
				)
				.map( ( a ) => ( {
					href: a.getAttribute( 'href' ),
					text: a.textContent.trim().replace( /\s+/g, ' ' ),
				} ) );
		}
		data.items = items( inner );
		const bg = inner.querySelector( '.px-textimage__bg-image img' );
		if ( bg ) {
			data.background = image( bg );
			data.items = data.items.filter(
				( i ) => i.src !== data.background.src
			);
		}
		const links = [ ...inner.querySelectorAll( 'a[href]' ) ].filter(
			( a ) => /\.(pdf|docx?)$/i.test( a.getAttribute( 'href' ) )
		);
		if ( links.length && ! data.files ) {
			data.files = links.map( ( a ) => ( {
				href: a.getAttribute( 'href' ),
				text: a.textContent.trim().replace( /\s+/g, ' ' ),
			} ) );
		}
		return data;
	};
	const main = document.querySelector( 'main' );
	const top = [ ...main.querySelectorAll( '.frame' ) ].filter(
		( f ) => ! f.parentElement.closest( '.frame' )
	);
	return {
		title: document.title,
		description:
			document.querySelector( 'meta[name="description"]' )?.content || '',
		elements: top.map( frame ),
		nav: [ ...document.querySelectorAll( 'header nav a' ) ].map(
			( a ) => ( {
				href: a.getAttribute( 'href' ),
				text: a.textContent.trim(),
			} )
		),
		footnav: [ ...document.querySelectorAll( 'footer .footnav a' ) ].map(
			( a ) => ( {
				href: a.getAttribute( 'href' ),
				text: a.textContent.trim(),
			} )
		),
		legal: [ ...document.querySelectorAll( 'footer .footnavmenu a' ) ].map(
			( a ) => ( {
				href: a.getAttribute( 'href' ),
				text: a.textContent.trim(),
			} )
		),
		footer: [
			...document.querySelectorAll( 'footer .frame-type-text p' ),
		].map( ( p ) => p.innerText.trim() ),
	};
}

async function run() {
	fs.mkdirSync( path.join( OUT, 'html' ), { recursive: true } );
	fs.mkdirSync( path.join( OUT, 'medien' ), { recursive: true } );
	const previous = fs.existsSync( path.join( OUT, 'quellen.json' ) )
		? JSON.parse(
				fs.readFileSync( path.join( OUT, 'quellen.json' ), 'utf8' )
			)
		: { files: {} };
	const sources = {
		abgerufen: new Date().toISOString(),
		basis: BASE,
		files: {},
	};
	const changes = [];
	const note = ( key, url, buf ) => {
		const hash = sha( buf );
		sources.files[ key ] = { url, sha256: hash, bytes: buf.length };
		if ( previous.files[ key ] && previous.files[ key ].sha256 !== hash ) {
			changes.push( key );
		}
	};

	const list = OFFLINE
		? JSON.parse(
				fs.readFileSync( path.join( OUT, 'inhalt.json' ), 'utf8' )
			).pages.map( ( p ) => ( { url: p.url, lastmod: p.lastmod } ) )
		: await pages();

	const browser = await chromium.launch();
	const context = await browser.newContext( { javaScriptEnabled: false } );
	const page = await context.newPage();
	await page.route( '**/*', ( route ) => route.abort() ); // nichts nachladen, nur das gespeicherte HTML lesen
	const result = { quelle: BASE, abgerufen: sources.abgerufen, pages: [] };
	const media = new Map();
	for ( const { url, lastmod } of list ) {
		const slug =
			new URL( url ).pathname.replace( /^\/|\/$/g, '' ) || 'startseite';
		const file = path.join( OUT, 'html', `${ slug }.html` );
		const buf = OFFLINE ? fs.readFileSync( file ) : await get( url );
		fs.writeFileSync( file, buf );
		note( `html/${ slug }.html`, url, buf );
		await page.setContent( buf.toString( 'utf8' ), {
			waitUntil: 'domcontentloaded',
		} );
		const data = await page.evaluate( extractInPage );
		result.pages.push( { slug, url, lastmod, ...data } );
		const collect = ( el ) => {
			for ( const i of [
				...( el.items || [] ),
				...( el.background ? [ el.background ] : [] ),
			] ) {
				if ( i.t === 'img' && i.src ) {
					media.set( i.src, true );
				}
			}
			for ( const f of el.files || [] ) {
				media.set( f.href, true );
			}
			( el.cols || [] ).flat().forEach( collect );
		};
		data.elements.forEach( collect );
		// Bilder und PDFs, die als Links im Text stehen.
		for ( const m of buf
			.toString()
			.matchAll( /href="(\/fileadmin\/[^"]+\.(?:pdf|jpe?g|png))"/gi ) ) {
			media.set( m[ 1 ], true );
		}
		process.stdout.write(
			`✓ ${ slug } (${ data.elements.length } Elemente)\n`
		);
	}

	// Medien laden (nur von der eigenen Domain).
	result.media = {};
	for ( const src of media.keys() ) {
		if ( ! src.startsWith( '/' ) ) {
			continue;
		}
		// Verschiedene Zuschnitte desselben Originals unterscheiden sich nur in der Kennung: kurz behalten.
		const name = decodeURIComponent( path.basename( src ) )
			.replace( /^csm_/, '' )
			.replace(
				/_([0-9a-f]{10})(\.\w+)$/,
				( m, hash, ext ) => `-${ hash.slice( 0, 6 ) }${ ext }`
			);
		const target = path.join( OUT, 'medien', name );
		const buf =
			OFFLINE && fs.existsSync( target )
				? fs.readFileSync( target )
				: await get( BASE + src );
		fs.writeFileSync( target, buf );
		note( `medien/${ name }`, BASE + src, buf );
		result.media[ src ] = name;
	}

	// Logo und Bildzeichen: SVG aus dem öffentlichen Theme-Ordner, als PNG (WordPress nimmt
	// standardmäßig kein SVG an). Das Bildzeichen nutzt die Seite im dunklen Fußbereich.
	for ( const [ src, base, width ] of [
		[ LOGO, 'logo', 800 ],
		[ LOGO.replace( 'logo.svg', 'logo-icon.svg' ), 'logo-icon', 400 ],
	] ) {
		const svg = OFFLINE
			? fs.readFileSync( path.join( OUT, 'medien', `${ base }.svg` ) )
			: await get( BASE + src );
		fs.writeFileSync( path.join( OUT, 'medien', `${ base }.svg` ), svg );
		note( `medien/${ base }.svg`, BASE + src, svg );
		const logoPage = await browser.newPage( { deviceScaleFactor: 1 } );
		await logoPage.setContent(
			`<html><body style="margin:0;background:transparent">${ svg.toString() }</body></html>`
		);
		await logoPage.evaluate( ( w ) => {
			const s = document.querySelector( 'svg' );
			if ( ! s.getAttribute( 'viewBox' ) ) {
				// Ohne viewBox (z. B. logo-icon.svg) aus Breite und Höhe ableiten.
				s.setAttribute(
					'viewBox',
					`0 0 ${ parseFloat( s.getAttribute( 'width' ) ) } ${ parseFloat( s.getAttribute( 'height' ) ) }`
				);
			}
			const vb = s.viewBox.baseVal;
			s.setAttribute( 'width', w );
			s.setAttribute(
				'height',
				Math.round( ( w * vb.height ) / vb.width )
			);
		}, width );
		await logoPage
			.locator( 'svg' )
			.first()
			.screenshot( {
				path: path.join( OUT, 'medien', `${ base }.png` ),
				omitBackground: true,
			} );
		await logoPage.close();
		result.media[ src ] = `${ base }.png`;
	}
	await browser.close();

	fs.writeFileSync(
		path.join( OUT, 'inhalt.json' ),
		JSON.stringify( result, null, '\t' )
	);
	fs.writeFileSync(
		path.join( OUT, 'quellen.json' ),
		JSON.stringify( sources, null, '\t' )
	);
	const images = Object.values( result.media ).filter( ( n ) =>
		/\.(jpe?g|png)$/i.test( n )
	).length;
	const docs = Object.values( result.media ).filter( ( n ) =>
		/\.pdf$/i.test( n )
	).length;
	console.log(
		`${ result.pages.length } Seiten, ${ images } Bilder, ${ docs } PDFs → ${ path.relative( ROOT, OUT ) }`
	);
	if ( previous.abgerufen ) {
		console.log(
			changes.length
				? `Geändert seit ${ previous.abgerufen }: ${ changes.join( ', ' ) }`
				: `Keine Änderungen seit ${ previous.abgerufen }.`
		);
	}
}

run().catch( ( e ) => {
	console.error( e );
	process.exit( 1 );
} );
