#!/usr/bin/env node
/**
 * Kandidaten für Demo-Fotos im WordPress-Fotoverzeichnis suchen (Phase 7, ADR-011).
 *
 * Aufruf:  node tools/demo/find-photos.mjs suchbegriffe.json
 *          python3 tools/demo/contact-sheet.py <set>/   (Kontaktbogen zum Durchsehen)
 *
 * `suchbegriffe.json`: { "set/bild": ["begriff", …], … }. Je Bild höchstens 8 Treffer ab
 * 1400 px; Vorschaubilder und `cand.json` landen in `.local/demo-media/kandidaten/`.
 * Die ausgesuchten IDs trägt man danach in PICKS von `fetch-media.mjs` ein.
 *
 * @package
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
const UA = 'demo-media-builder/0.9 (open-source WordPress theme build tool)';
const API = 'https://wordpress.org/photos/wp-json/wp/v2';
const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const OUT = path.join( ROOT, '.local/demo-media/kandidaten' );
fs.mkdirSync( OUT, { recursive: true } );
const Q = JSON.parse( fs.readFileSync( process.argv[ 2 ], 'utf8' ) );
const wait = ( ms ) => new Promise( ( r ) => setTimeout( r, ms ) );
const get = async ( u ) => {
	const r = await fetch( u, { headers: { 'User-Agent': UA } } );
	if ( ! r.ok ) {
		throw new Error( r.status + ' ' + u );
	}
	return r.json();
};
const result = {};
for ( const [ slot, queries ] of Object.entries( Q ) ) {
	result[ slot ] = [];
	const seen = new Set();
	for ( const q of queries ) {
		await wait( 800 );
		let photos = [];
		try {
			photos = await get(
				`${ API }/photos?search=${ encodeURIComponent( q ) }&per_page=12&_embed=wp:featuredmedia&_fields=id,link,content,_links,_embedded`
			);
		} catch ( e ) {
			console.error( slot, q, e.message );
			continue;
		}
		for ( const p of photos ) {
			if ( seen.has( p.id ) ) {
				continue;
			}
			const m = p._embedded?.[ 'wp:featuredmedia' ]?.[ 0 ];
			const d = m?.media_details;
			if ( ! d ) {
				continue;
			}
			if ( Math.max( d.width, d.height ) < 1400 ) {
				continue;
			}
			seen.add( p.id );
			const thumb =
				d.sizes?.medium?.source_url ||
				d.sizes?.medium_large?.source_url;
			if ( ! thumb ) {
				continue;
			}
			result[ slot ].push( {
				id: p.id,
				w: d.width,
				h: d.height,
				thumb,
				q,
				desc: ( p.content?.rendered || '' )
					.replace( /<[^>]+>/g, '' )
					.trim()
					.slice( 0, 160 ),
			} );
			if ( result[ slot ].length >= 8 ) {
				break;
			}
		}
		if ( result[ slot ].length >= 8 ) {
			break;
		}
	}
	for ( const c of result[ slot ] ) {
		const f = `${ OUT }/${ c.id }.jpg`;
		if ( ! fs.existsSync( f ) ) {
			await wait( 300 );
			const r = await fetch( c.thumb, { headers: { 'User-Agent': UA } } );
			if ( r.ok ) {
				fs.writeFileSync( f, Buffer.from( await r.arrayBuffer() ) );
			}
		}
	}
	console.log( slot, result[ slot ].length );
	fs.writeFileSync( `${ OUT }/cand.json`, JSON.stringify( result, null, 1 ) );
}
