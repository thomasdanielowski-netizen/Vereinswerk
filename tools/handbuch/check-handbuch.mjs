#!/usr/bin/env node
/**
 * Prüfung der Handbücher (docs/anwender/).
 *
 * - Jedes eingebundene Bild liegt in docs/anwender/bilder/, und jedes Bild dort wird benutzt.
 * - Jedes Bild hat einen beschreibenden Alternativtext (mindestens 3 Wörter).
 * - Interne Sprungmarken (#…) zeigen auf eine vorhandene Überschrift.
 * - Menüpfade in Fettdruck („**A › B**“): Jeder Teil kommt in den deutschen Übersetzungen von
 *   Theme oder Plugin vor oder ist eine Bezeichnung von WordPress selbst (Liste WORDPRESS unten,
 *   geprüft gegen die deutschen Sprachdateien von WordPress 7.1). So fällt auf, wenn eine
 *   Bezeichnung in der Oberfläche umbenannt wird.
 *
 * Aufruf: node tools/handbuch/check-handbuch.mjs
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { slug } from './markdown.mjs';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..',
	'..'
);
const DIR = path.join( ROOT, 'docs/anwender' );
const IMAGES = path.join( DIR, 'bilder' );
const FILES = [ 'README.md', 'bedienungsanleitung.md', 'funktionshandbuch.md' ];

/** Bezeichnungen von WordPress selbst (deutsch), die in Menüpfaden vorkommen. */
const WORDPRESS = new Set( [
	'Design',
	'Themes',
	'Theme hinzufügen',
	'Theme hochladen',
	'Plugins',
	'Plugin hinzufügen',
	'Plugin hochladen',
	'Medien',
	'Mediendatei hinzufügen',
	'Seiten',
	'Beiträge',
	'Benutzer',
	'Benutzer hinzufügen',
	'Einstellungen',
	'Allgemein',
	'Datenschutz',
	'Revisionen',
	'Papierkorb',
] );

/**
 * Übersetzungen (msgstr) aus einer .po-Datei.
 *
 * @param {string} file Datei.
 */
function msgstrs( file ) {
	const text = fs.readFileSync( file, 'utf8' );
	const out = new Set();
	for ( const m of text.matchAll(
		/msgstr(?:\[\d\])? "((?:[^"\\]|\\.)*)"/g
	) ) {
		if ( m[ 1 ] ) {
			out.add( m[ 1 ].replace( /\\"/g, '"' ) );
		}
	}
	return out;
}

const strings = [
	...msgstrs( path.join( ROOT, 'themes/wir-mittendrin/languages/de_DE.po' ) ),
	...msgstrs(
		path.join(
			ROOT,
			'plugins/wir-mittendrin-core/languages/wir-mittendrin-core-de_DE.po'
		)
	),
];

/**
 * Kommt die Bezeichnung in der Oberfläche vor?
 *
 * @param {string} label Bezeichnung.
 */
function known( label ) {
	if ( WORDPRESS.has( label ) ) {
		return true;
	}
	const l = label.toLowerCase();
	return strings.some( ( s ) => {
		const t = s.replace( /%(\d\$)?[sd]/g, '' ).toLowerCase();
		return t === l || t.includes( l );
	} );
}

const problems = [];
const used = new Set();
let images = 0;
let paths = 0;

for ( const name of FILES ) {
	const file = path.join( DIR, name );
	if ( ! fs.existsSync( file ) ) {
		problems.push( `${ name } fehlt` );
		continue;
	}
	const md = fs.readFileSync( file, 'utf8' );
	const anchors = new Set(
		[ ...md.matchAll( /^#{1,6} (.+)$/gm ) ].map( ( m ) => slug( m[ 1 ] ) )
	);
	for ( const m of md.matchAll( /!\[([^\]]*)\]\(([^)]+)\)/g ) ) {
		images++;
		const [ , alt, src ] = m;
		used.add( path.basename( src ) );
		if ( ! fs.existsSync( path.join( DIR, src ) ) ) {
			problems.push( `${ name }: Bild ${ src } fehlt` );
		}
		if ( alt.trim().split( /\s+/ ).length < 3 ) {
			problems.push(
				`${ name }: Bild ${ src } braucht einen beschreibenden Alternativtext`
			);
		}
	}
	for ( const m of md.matchAll( /\]\(#([^)]+)\)/g ) ) {
		if ( ! anchors.has( decodeURIComponent( m[ 1 ] ) ) ) {
			problems.push(
				`${ name }: Sprungmarke #${ m[ 1 ] } ohne Überschrift`
			);
		}
	}
	for ( const m of md.matchAll( /\*\*([^*\n|]+ › [^*\n|]+)\*\*/g ) ) {
		paths++;
		for ( const part of m[ 1 ].split( ' › ' ) ) {
			const label = part
				.replace( /[„“"]/g, '' )
				.replace( /\s*\(.*\)$/, '' )
				.replace( /[.:…]+$/, '' )
				.trim();
			if ( label && ! known( label ) ) {
				problems.push(
					`${ name }: „${ label }“ (in „${ m[ 1 ] }“) kommt in der Oberfläche nicht vor`
				);
			}
		}
	}
}

if ( fs.existsSync( IMAGES ) ) {
	for ( const img of fs.readdirSync( IMAGES ) ) {
		if ( ! used.has( img ) ) {
			problems.push( `bilder/${ img } wird nicht verwendet` );
		}
	}
}

if ( problems.length ) {
	console.error(
		`✗ Handbücher: ${ problems.length } Befunde\n  ${ problems.join( '\n  ' ) }`
	);
	process.exit( 1 );
}
console.log(
	`✓ Handbücher geprüft: ${ images } Bilder, ${ paths } Menüpfade, Sprungmarken in ${ FILES.length } Dateien.`
);
