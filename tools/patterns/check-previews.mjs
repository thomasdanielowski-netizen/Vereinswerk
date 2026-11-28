/**
 * Prüft die Vorschaubilder der Vorlagenbibliothek (Phase 5b, A09.02): zu jeder Vorlage gibt es
 * ein Bild, es ist nicht älter als die Vorlage (Prüfsumme im Manifest) und alle Bilder
 * zusammen bleiben unter dem Budget von 2 MB.
 *
 * Aufruf: node tools/patterns/check-previews.mjs
 */
import { existsSync, readFileSync, readdirSync, statSync } from 'node:fs';
import { join } from 'node:path';
import { libraryPatterns, sourceHash, OUT } from './previews-lib.mjs';

const BUDGET = 2 * 1024 * 1024;
const errors = [];
let manifest = {};
try {
	manifest = JSON.parse(
		readFileSync( join( OUT, 'manifest.json' ), 'utf8' )
	);
} catch {
	errors.push( 'manifest.json fehlt oder ist ungültig' );
}
const patterns = libraryPatterns();
for ( const { slug } of patterns ) {
	if ( ! existsSync( join( OUT, `${ slug }.webp` ) ) ) {
		errors.push( `${ slug }: Vorschaubild fehlt` );
	} else if ( manifest[ slug ] !== sourceHash( slug ) ) {
		errors.push( `${ slug }: Vorschaubild ist älter als die Vorlage` );
	}
}
const known = new Set( patterns.map( ( p ) => p.slug ) );
let total = 0;
for ( const f of readdirSync( OUT ).filter( ( n ) => n.endsWith( '.webp' ) ) ) {
	total += statSync( join( OUT, f ) ).size;
	if ( ! known.has( f.slice( 0, -5 ) ) ) {
		errors.push( `${ f }: keine passende Vorlage (überzählig)` );
	}
}
if ( total > BUDGET ) {
	errors.push(
		`Vorschaubilder zusammen ${ ( total / 1048576 ).toFixed( 2 ) } MB (Budget 2 MB)`
	);
}
if ( errors.length ) {
	process.stderr.write(
		errors.join( '\n' ) +
			'\nNeu erzeugen: node tools/patterns/previews.mjs [vorlage …]\n'
	);
	process.exit( 1 );
}
process.stdout.write(
	`${ patterns.length } Vorschaubilder geprüft, zusammen ${ ( total / 1048576 ).toFixed( 2 ) } MB\n`
);
