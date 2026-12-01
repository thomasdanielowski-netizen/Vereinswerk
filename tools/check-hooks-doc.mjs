#!/usr/bin/env node
/**
 * Hooks und REST-Routen dokumentiert (T-UNIT-HOOKS-DOC; A03.40, A20.30, A23.17, A24.13, A40.40,
 * A41.06, A41.13, A41.15).
 *
 * Jeder eigene Filter und jede eigene Aktion (`apply_filters`/`do_action` mit Präfix
 * `wir_mittendrin`) braucht unmittelbar vor der Anweisung einen DocBlock. Jede REST-Route
 * (`register_rest_route`) braucht einen DocBlock vor dem Aufruf oder vor der Methode, die sie
 * registriert (dort stehen meist mehrere Routen eines Bereichs); die Referenz nennt zusätzlich
 * die HTTP-Methoden. Daraus entsteht die Hook-Referenz docs/entwickler/hook-referenz.md;
 * die Prüfung schlägt fehl, wenn sie nicht aktuell ist.
 *
 * Aufruf: node tools/check-hooks-doc.mjs [--write]
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const OUT = path.join( ROOT, 'docs/entwickler/hook-referenz.md' );
// Kernel nur aus packages/kernel-php; die Kopien in Theme und Plugin sind identisch.
const DIRS = [
	'packages/kernel-php/src',
	'themes/wir-mittendrin',
	'plugins/wir-mittendrin-core',
];
const SKIP =
	/(^|\/)(node_modules|build|vendor|lib|tests?|inc\/kernel|src\/kernel)(\/|$)/;
const CALL = /\b(apply_filters|do_action|register_rest_route)\(/;
const ARGS =
	/^\s*(['"][^'"]+['"]|self::[A-Z_]+|static::[A-Z_]+)(?:\s*,\s*(['"][^'"]+['"]))?/;
const METHODS = {
	READABLE: 'GET',
	CREATABLE: 'POST',
	EDITABLE: 'POST, PUT, PATCH',
	DELETABLE: 'DELETE',
	ALLMETHODS: 'alle',
};

function* phpFiles( dir ) {
	for ( const entry of fs.readdirSync( dir, { withFileTypes: true } ) ) {
		const full = path.join( dir, entry.name );
		const rel = path.relative( ROOT, full );
		if ( SKIP.test( rel ) ) {
			continue;
		}
		if ( entry.isDirectory() ) {
			yield* phpFiles( full );
		} else if ( entry.name.endsWith( '.php' ) ) {
			yield rel;
		}
	}
}

/**
 * DocBlock der Methode, in der Zeile `index` steht.
 *
 * @param {string[]} lines Zeilen der Datei.
 * @param {number}   index Zeile des Aufrufs.
 * @return {string|null} Erste Textzeile des DocBlocks oder null.
 */
function methodDoc( lines, index ) {
	for ( let i = index; i >= 0; i-- ) {
		if (
			/^\s*(public|private|protected)?\s*(static\s+)?function\s/.test(
				lines[ i ]
			)
		) {
			return docblock( lines, i );
		}
	}
	return null;
}

/**
 * DocBlock vor der Anweisung, die in Zeile `index` steht (oder dort beginnt).
 *
 * @param {string[]} lines Zeilen der Datei.
 * @param {number}   index Zeile des Aufrufs.
 * @return {string|null} Erste Textzeile des DocBlocks oder null.
 */
function docblock( lines, index ) {
	let start = index;
	// Anfang der Anweisung: zurück bis zum Ende der vorigen Anweisung.
	while ( start > 0 ) {
		const prev = lines[ start - 1 ].trim();
		if ( '' === prev || /[;{}]$/.test( prev ) || prev.endsWith( '*/' ) ) {
			break;
		}
		start--;
	}
	let end = start - 1;
	while ( end >= 0 && '' === lines[ end ].trim() ) {
		end--;
	}
	if ( end < 0 || ! lines[ end ].trim().endsWith( '*/' ) ) {
		return null;
	}
	let open = end;
	while ( open > 0 && ! lines[ open ].trim().startsWith( '/**' ) ) {
		open--;
	}
	const text = lines
		.slice( open, end + 1 )
		.map( ( l ) =>
			l
				.trim()
				.replace( /^\/\*\*|\*\/$|^\*/g, '' )
				.trim()
		)
		.find( ( l ) => '' !== l && ! l.startsWith( '@' ) );
	return text || null;
}

const entries = [];
const errors = [];
for ( const dir of DIRS ) {
	for ( const rel of phpFiles( path.join( ROOT, dir ) ) ) {
		const lines = fs
			.readFileSync( path.join( ROOT, rel ), 'utf8' )
			.split( '\n' );
		const consts = Object.fromEntries(
			[
				...lines
					.join( '\n' )
					.matchAll( /const\s+([A-Z_]+)\s*=\s*'([^']+)'/g ),
			].map( ( m ) => [ m[ 1 ], m[ 2 ] ] )
		);
		lines.forEach( ( line, i ) => {
			const call = line.match( CALL );
			if ( ! call ) {
				return;
			}
			const kind = call[ 1 ];
			const rest = [
				line.slice( call.index + call[ 0 ].length ),
				...lines.slice( i + 1, i + 4 ),
			].join( ' ' );
			const args = rest.match( ARGS );
			if ( ! args ) {
				return;
			}
			const value = ( arg ) =>
				/^['"]/.test( arg )
					? arg.slice( 1, -1 )
					: consts[ arg.replace( /^(self|static)::/, '' ) ] || arg;
			const first = value( args[ 1 ] );
			if (
				'register_rest_route' !== kind &&
				! first.startsWith( 'wir_mittendrin' )
			) {
				return;
			}
			let name = first;
			let methods = '';
			let doc = docblock( lines, i );
			if ( 'register_rest_route' === kind ) {
				name = `${ first }${ args[ 2 ] ? args[ 2 ].slice( 1, -1 ) : '' }`;
				const indent = line.match( /^\s*/ )[ 0 ];
				let end = i + 1;
				while (
					end < lines.length &&
					lines[ end ] !== `${ indent });`
				) {
					end++;
				}
				const block = lines.slice( i, end + 1 ).join( '\n' );
				methods = [
					...new Set(
						[
							...block.matchAll(
								/'methods'\s*=>\s*(?:WP_REST_Server::([A-Z]+)|'([A-Z, ]+)')/g
							),
						].map( ( m ) => METHODS[ m[ 1 ] ] || m[ 2 ] )
					),
				].join( ', ' );
				doc = doc || methodDoc( lines, i );
			}
			if ( ! doc ) {
				errors.push(
					`${ rel }:${ i + 1 }: ${ kind } ${ name } ohne DocBlock`
				);
			}
			entries.push( {
				name,
				kind: {
					apply_filters: 'Filter',
					do_action: 'Aktion',
					register_rest_route: `REST-Route (${ methods || '?' })`,
				}[ kind ],
				where: `${ rel }:${ i + 1 }`,
				doc: doc || '',
			} );
		} );
	}
}

entries.sort(
	( a, b ) =>
		a.kind.localeCompare( b.kind ) ||
		a.name.localeCompare( b.name ) ||
		a.where.localeCompare( b.where )
);
const table = [
	'# Hook-Referenz',
	'',
	'Erzeugt von `node tools/check-hooks-doc.mjs --write` aus den DocBlocks im Code (T-UNIT-HOOKS-DOC). Nicht von Hand ändern.',
	'',
	'| Name | Art | Ort | Beschreibung |',
	'|---|---|---|---|',
	...entries.map(
		( e ) =>
			`| \`${ e.name }\` | ${ e.kind } | \`${ e.where.replace( /:\d+$/, '' ) }\` | ${ e.doc.replace( /\|/g, '\\|' ) } |`
	),
	'',
].join( '\n' );

if ( process.argv.includes( '--write' ) ) {
	fs.mkdirSync( path.dirname( OUT ), { recursive: true } );
	fs.writeFileSync( OUT, table );
} else if (
	! fs.existsSync( OUT ) ||
	fs.readFileSync( OUT, 'utf8' ) !== table
) {
	errors.push(
		'docs/entwickler/hook-referenz.md ist nicht aktuell (node tools/check-hooks-doc.mjs --write)'
	);
}
if ( errors.length ) {
	console.error( errors.map( ( e ) => `✗ ${ e }` ).join( '\n' ) );
	process.exit( 1 );
}
console.log(
	`✓ ${ entries.length } Hooks und REST-Routen dokumentiert, Hook-Referenz aktuell.`
);
