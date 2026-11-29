/**
 * Gemeinsame Hilfen für Vorschaubilder (previews.mjs, check-previews.mjs): welche Vorlagen
 * ein Bild brauchen und die Prüfsumme ihrer Quelldateien (inklusive verwiesener Vorlagen).
 */
import { createHash } from 'node:crypto';
import { readFileSync, readdirSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

export const ROOT = resolve(
	dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
export const PATTERNS = join( ROOT, 'themes/wir-mittendrin/patterns' );
export const OUT = join( ROOT, 'themes/wir-mittendrin/assets/previews' );

/** Kategorien der Bibliothek (PatternLibrary::categories()). */
const LIBRARY =
	/Categories:\s*([^\n]*wir-mittendrin-(?:banner|text-bild|karten|boxen|zahlen|hinweise|aufrufe|informationen|faq-downloads|medien|beitraege|elemente|startseiten|seiten|vereinsinhalte)\b)/;

/**
 * Vorlagen der Bibliothek (sichtbar im Inserter).
 *
 * @return {{slug:string,file:string}[]} Vorlagen.
 */
export function libraryPatterns() {
	return readdirSync( PATTERNS )
		.filter( ( f ) => f.endsWith( '.php' ) )
		.map( ( f ) => ( {
			slug: f.slice( 0, -4 ),
			file: join( PATTERNS, f ),
			head: readFileSync( join( PATTERNS, f ), 'utf8' ).slice( 0, 1500 ),
		} ) )
		.filter(
			( p ) => LIBRARY.test( p.head ) && ! /Inserter:\s*no/.test( p.head )
		)
		.map( ( { slug, file } ) => ( { slug, file } ) );
}

/**
 * Prüfsumme einer Vorlage und aller Vorlagen, auf die sie verweist.
 *
 * @param {string}      slug Vorlage (ohne Präfix wir-mittendrin/).
 * @param {Set<string>} seen Schutz vor Schleifen.
 * @return {string} SHA-1 (hex, 12 Zeichen).
 */
export function sourceHash( slug, seen = new Set() ) {
	const hash = createHash( 'sha1' );
	const walk = ( name ) => {
		if ( seen.has( name ) ) {
			return;
		}
		seen.add( name );
		const source = readFileSync(
			join( PATTERNS, `${ name }.php` ),
			'utf8'
		);
		hash.update( source );
		for ( const m of source.matchAll(
			/<!-- wp:pattern \{"slug":"wir-mittendrin\/([a-z0-9-]+)"\} \/-->/g
		) ) {
			walk( m[ 1 ] );
		}
	};
	walk( slug );
	return hash.digest( 'hex' ).slice( 0, 12 );
}
