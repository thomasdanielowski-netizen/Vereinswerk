#!/usr/bin/env node
/**
 * Lizenzregister vollständig (T-UNIT-LICENSE-REGISTER; A04.87, A17.25, A32.15, A37.18, A45.12,
 * A46.33, E10.08).
 *
 * Prüft gegen docs/projekt/lizenzen.md:
 * 1. Jede Schrift-, Bild-, Video- und PDF-Datei in Theme und Plugin passt zu einem Pfad im
 *    Register (Pfade in `…`; `*` und `{a,b}` als Muster, `{name}` als Platzhalter,
 *    `x-1…6` als Nummernbereich, Ordner enden mit `/`).
 * 2. Jede mitgelieferte Bibliothek (`plugins/wir-mittendrin-core/lib/<name>`) steht im Register.
 * 3. Jede npm- und Composer-Abhängigkeit (auch für die Entwicklung) steht mit ihrem Namen im
 *    Register. Pakete `@wordpress/*` lädt WordPress selbst; sie deckt die Sammelzeile
 *    `@wordpress/*` ab.
 *
 * Aufruf: node tools/check-licenses.mjs
 */
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const REGISTER = fs.readFileSync(
	path.join( ROOT, 'docs/projekt/lizenzen.md' ),
	'utf8'
);
const TOKENS = [ ...REGISTER.matchAll( /`([^`\s]+)`/g ) ].map(
	( m ) => m[ 1 ]
);
const MEDIA = /\.(woff2?|ttf|otf|jpe?g|png|webp|svg|gif|mp4|webm|pdf)$/i;

function escape( text ) {
	return text.replace( /[.+?^$()|[\]\\]/g, '\\$&' );
}

/**
 * Register-Pfad → regulärer Ausdruck für das Ende eines Dateipfads.
 *
 * @param {string} token Pfad aus dem Register.
 */
function pattern( token ) {
	let source = '';
	const text = token.replace( /\d+…\d+/g, '…' );
	for ( let i = 0; i < text.length; i++ ) {
		const c = text[ i ];
		if ( '*' === c ) {
			source += '[^/]*';
		} else if ( '…' === c ) {
			source += '\\d+';
		} else if ( '{' === c && text.includes( '}', i ) ) {
			const end = text.indexOf( '}', i );
			const inner = text.slice( i + 1, end );
			source += inner.includes( ',' )
				? `(${ inner.split( ',' ).map( escape ).join( '|' ) })`
				: '[^/]+';
			i = end;
		} else {
			source += escape( c );
		}
	}
	return new RegExp(
		`(^|/)${ source }${ token.endsWith( '/' ) ? '' : '$' }`
	);
}

const patterns = TOKENS.filter( ( t ) => /[/.]/.test( t ) ).map( pattern );
const errors = [];

const files = execFileSync(
	'git',
	[ 'ls-files', 'themes/wir-mittendrin', 'plugins/wir-mittendrin-core' ],
	{ cwd: ROOT, encoding: 'utf8' }
)
	.split( '\n' )
	.filter( ( f ) => MEDIA.test( f ) );
for ( const file of files ) {
	if ( ! patterns.some( ( p ) => p.test( file ) ) ) {
		errors.push( `Datei ohne Eintrag: ${ file }` );
	}
}

const lib = path.join( ROOT, 'plugins/wir-mittendrin-core/lib' );
const libs = fs
	.readdirSync( lib, { withFileTypes: true } )
	.filter( ( d ) => d.isDirectory() )
	.map( ( d ) => d.name );
for ( const name of libs ) {
	if ( ! TOKENS.some( ( t ) => t.endsWith( `lib/${ name }` ) ) ) {
		errors.push( `mitgelieferte Bibliothek ohne Eintrag: lib/${ name }` );
	}
}

const manifests = [
	'package.json',
	...[ 'packages', 'themes', 'plugins' ].flatMap( ( dir ) =>
		fs
			.readdirSync( path.join( ROOT, dir ) )
			.map( ( name ) => path.join( dir, name, 'package.json' ) )
	),
].filter( ( p ) => fs.existsSync( path.join( ROOT, p ) ) );
const deps = new Set();
for ( const manifest of manifests ) {
	const data = JSON.parse(
		fs.readFileSync( path.join( ROOT, manifest ), 'utf8' )
	);
	for ( const name of Object.keys( {
		...data.dependencies,
		...data.devDependencies,
	} ) ) {
		if ( ! name.startsWith( '@wir-mittendrin/' ) ) {
			deps.add( name );
		}
	}
}
const composer = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'composer.json' ), 'utf8' )
);
for ( const name of Object.keys( {
	...composer.require,
	...composer[ 'require-dev' ],
} ) ) {
	if ( 'php' !== name ) {
		deps.add( name );
	}
}
const wordpressRow = TOKENS.includes( '@wordpress/*' );
for ( const name of [ ...deps ].sort() ) {
	const listed = TOKENS.includes( name );
	if ( ! listed && ! ( wordpressRow && name.startsWith( '@wordpress/' ) ) ) {
		errors.push( `Abhängigkeit ohne Eintrag: ${ name }` );
	}
}

if ( errors.length ) {
	console.error( errors.map( ( e ) => `✗ ${ e }` ).join( '\n' ) );
	console.error(
		`\n${ errors.length } Einträge fehlen in docs/projekt/lizenzen.md.`
	);
	process.exit( 1 );
}
console.log(
	`✓ Lizenzregister vollständig: ${ files.length } Mediendateien, ${ libs.length } mitgelieferte Bibliotheken, ${ deps.size } Abhängigkeiten.`
);
