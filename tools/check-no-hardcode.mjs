#!/usr/bin/env node
/**
 * Keine Daten des Referenzvereins im Produkt (T-UNIT-NO-HARDCODE, A01.04, A41.17).
 *
 * Theme, Plugin und Pakete sind für jeden Verein gedacht. Name, Adresse, Bankverbindung,
 * Steuernummer, E-Mail-Adresse und Einrichtungen des Referenzvereins dürfen nur im Importpaket
 * (tools/migration/) und in der Dokumentation stehen, nicht im ausgelieferten Code.
 *
 * Bewusste Ausnahme: Design 4 „Tradition“ ist nach dem Referenzverein benannt und nennt ihn als
 * passenden Verein (A01.03, ADR-025). Die Farben der Referenz gehören dort zum Design und werden
 * nicht geprüft.
 *
 * Aufruf: node tools/check-no-hardcode.mjs
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const DIRS = [
	'themes/wir-mittendrin',
	'plugins/wir-mittendrin-core',
	'packages',
];
const SKIP = /(^|\/)(node_modules|build|vendor|tests?)(\/|$)/;
const EXT = /\.(php|js|mjs|json|html|css|txt|po|pot)$/;

/** Merkmale des Referenzvereins (öffentliche Angaben der Vereinswebseite). */
const MARKERS = [
	[ /Anna-Roles/i, 'Einrichtung des Referenzvereins' ],
	[ /\bPorz\b/, 'Stadtteil der Vereinsadresse' ],
	[ /Sportplatzstr/i, 'Straße der Vereinsadresse' ],
	[ /DE92\s?3705\s?0198/, 'IBAN des Vereins' ],
	[ /COLSDE33/, 'BIC der Vereinsbank' ],
	[ /216\/5736/, 'Steuernummer des Vereins' ],
	[ /info@wir-mittendrin\.de/i, 'E-Mail-Adresse des Vereins' ],
	[ /Wir mittendrin e\.\s?V\./, 'Name des Vereins' ],
];

/** Datei → erlaubte Merkmale mit Begründung. */
const ALLOWED = {
	'themes/wir-mittendrin/designs/tradition/design.json': [
		'Name des Vereins',
	],
	'themes/wir-mittendrin/inc/Design/manifest-strings.php': [
		'Name des Vereins',
	],
	'themes/wir-mittendrin/languages/wir-mittendrin.pot': [
		'Name des Vereins',
	],
	'themes/wir-mittendrin/languages/de_DE.po': [ 'Name des Vereins' ],
};

function* files( dir ) {
	for ( const entry of fs.readdirSync( dir, { withFileTypes: true } ) ) {
		const full = path.join( dir, entry.name );
		const rel = path.relative( ROOT, full );
		if ( SKIP.test( rel ) ) {
			continue;
		}
		if ( entry.isDirectory() ) {
			yield* files( full );
		} else if ( EXT.test( entry.name ) ) {
			yield rel;
		}
	}
}

const errors = [];
let count = 0;
for ( const dir of DIRS ) {
	for ( const rel of files( path.join( ROOT, dir ) ) ) {
		count++;
		const lines = fs
			.readFileSync( path.join( ROOT, rel ), 'utf8' )
			.split( '\n' );
		lines.forEach( ( line, i ) => {
			for ( const [ pattern, what ] of MARKERS ) {
				if (
					pattern.test( line ) &&
					! ( ALLOWED[ rel ] || [] ).includes( what )
				) {
					errors.push( `${ rel }:${ i + 1 }: ${ what }` );
				}
			}
		} );
	}
}
if ( errors.length ) {
	console.error( errors.map( ( e ) => `✗ ${ e }` ).join( '\n' ) );
	console.error(
		`\n${ errors.length } Fundstellen mit Daten des Referenzvereins.`
	);
	process.exit( 1 );
}
console.log(
	`✓ Keine Daten des Referenzvereins im Produkt (${ count } Dateien; Ausnahme: Design „Tradition“).`
);
