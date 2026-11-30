#!/usr/bin/env node
/**
 * CC0/Public-Domain-Fotos für die Demo-Sets suchen und laden (Phase 7, ADR-011).
 *
 * Quelle: WordPress-Fotoverzeichnis (https://wordpress.org/photos): alle Fotos CC0, laut
 * Richtlinien ohne Gesichter. (Openverse war von hier aus nicht verlässlich erreichbar.)
 * Die Auswahl steht in PICKS; Quelle, Beschreibung und Lizenz landen in
 * `tools/demo/sets/{set}.credits.json`
 * und später in `LIZENZEN.md` des Sets. Gedrosselt (1 Anfrage pro Sekunde), mit
 * allgemeinem Client-Namen.
 *
 * Aufruf:  node tools/demo/fetch-media.mjs [set …]
 * Danach:  python3 tools/demo/convert-media.py (WebP, höchstens 1600 px)
 *
 * Ein Bild wird nur neu geladen, wenn sich seine ID in PICKS geändert hat; `alt` und
 * `crop` in der credits-Datei bleiben dabei erhalten.
 *
 * @package
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const UA = 'demo-media-builder/0.9 (open-source WordPress theme build tool)';
const CACHE = path.join( ROOT, '.local/demo-media' );

// Ausgewählte Fotos je Set und Bild (IDs im Fotoverzeichnis). Ausgesucht von Hand über
// Kontaktbögen (`node tools/demo/find-photos.mjs`): ohne Gesichter, ohne Marken, passend zur
// Bildaussage der Vorlage. Alternativtexte stehen danach in `{set}.credits.json` (`alt`).
const PICKS = {
	gemeinschaft: {
		banner: 205468,
		fest: 183628,
		garten: 256526,
		gemeinschaft: 251964,
		hochformat: 249624,
		p1: 257857,
		p2: 191479,
		p3: 252989,
		e1: 41389,
		e2: 264719,
	},
	lebensfreude: {
		banner: 261914,
		fest: 7447,
		garten: 256825,
		gemeinschaft: 106812,
		hochformat: 205296,
		p1: 226576,
		p2: 175498,
		p3: 177991,
		e1: 240866,
		e2: 127800,
	},
	klarheit: {
		banner: 260738,
		fest: 106184,
		garten: 256590,
		gemeinschaft: 16901,
		hochformat: 264179,
		p1: 178309,
		p2: 223919,
		p3: 259474,
		e1: 55504,
		e2: 215201,
	},
};

const wait = ( ms ) => new Promise( ( r ) => setTimeout( r, ms ) );

const API = 'https://wordpress.org/photos/wp-json/wp/v2';

async function getJson( url ) {
	const res = await fetch( url, { headers: { 'User-Agent': UA } } );
	if ( ! res.ok ) {
		throw new Error( `${ res.status } ${ url }` );
	}
	return res.json();
}

/**
 * Ein Foto des Verzeichnisses mit Datei-URL (größte Zwischengröße bis 2048 px).
 *
 * @param {number} id Foto-ID.
 */
async function photo( id ) {
	const p = await getJson(
		`${ API }/photos/${ id }?_fields=id,link,content,featured_media`
	);
	await wait( 600 );
	const media = await getJson(
		`${ API }/media/${ p.featured_media }?_fields=source_url,media_details`
	);
	const sizes = media.media_details?.sizes || {};
	const size = sizes[ '2048x2048' ] || sizes[ '1536x1536' ] || sizes.full;
	return {
		id: p.id,
		url: size?.source_url || media.source_url,
		source: p.link,
		description: ( p.content?.rendered || '' )
			.replace( /<[^>]+>/g, '' )
			.replace( /&#8220;|&#8221;/g, '"' )
			.trim(),
	};
}

async function main() {
	const sets = process.argv.slice( 2 ).length
		? process.argv.slice( 2 )
		: Object.keys( PICKS );
	fs.mkdirSync( CACHE, { recursive: true } );
	for ( const set of sets ) {
		const file = path.join( ROOT, `tools/demo/sets/${ set }.credits.json` );
		const credits = fs.existsSync( file )
			? JSON.parse( fs.readFileSync( file, 'utf8' ) )
			: { images: {} };
		for ( const [ key, id ] of Object.entries( PICKS[ set ] ) ) {
			if ( credits.images[ key ]?.id === id ) {
				continue;
			}
			await wait( 1100 );
			let hit;
			try {
				hit = await photo( id );
			} catch ( e ) {
				console.error( `✗ ${ set }/${ key }: ${ e.message }` );
				continue;
			}
			await wait( 1100 );
			const img = await fetch( hit.url, {
				headers: { 'User-Agent': UA },
			} ).catch( ( e ) => ( { ok: false, statusText: e.message } ) );
			if ( ! img.ok ) {
				console.error(
					`✗ ${ set }/${ key }: Download fehlgeschlagen (${ img.status || img.statusText })`
				);
				continue;
			}
			const target = path.join( CACHE, `${ set }-${ key }.orig` );
			fs.writeFileSync( target, Buffer.from( await img.arrayBuffer() ) );
			credits.images[ key ] = {
				...( credits.images[ key ] || {} ),
				id: hit.id,
				description: hit.description,
				license: 'CC0 1.0',
				source: hit.source,
				provider: 'WordPress Photo Directory',
				file: path.relative( ROOT, target ),
			};
			console.log(
				`✓ ${ set }/${ key }: ${ hit.description.slice( 0, 90 ) }`
			);
			fs.writeFileSync(
				file,
				JSON.stringify( credits, null, '\t' ) + '\n'
			);
		}
	}
}

main();
