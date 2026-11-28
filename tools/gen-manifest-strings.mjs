#!/usr/bin/env node
/**
 * Erzeugt themes/wir-mittendrin/inc/Design/manifest-strings.php aus den Design-Manifesten
 * (designs/<slug>/design.json), damit deren englische Texte in die Übersetzungsvorlage gelangen
 * (ADR-009). Zur Laufzeit übersetzt `Manifest::t()` dieselben Texte.
 *
 * Aufruf: node tools/gen-manifest-strings.mjs [--check]
 * --check: bricht mit Fehler ab, wenn die Datei nicht zum Stand der Manifeste passt (CI).
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const THEME = path.join( ROOT, 'themes/wir-mittendrin' );
const OUT = path.join( THEME, 'inc/Design/manifest-strings.php' );

const strings = new Map();
const add = ( text, context ) => {
	if ( typeof text === 'string' && text.trim() !== '' ) {
		if ( ! strings.has( text ) ) {
			strings.set( text, context );
		}
	}
};

const designs = fs
	.readdirSync( path.join( THEME, 'designs' ), { withFileTypes: true } )
	.filter( ( d ) => d.isDirectory() )
	.map( ( d ) => d.name )
	.sort();
for ( const slug of designs ) {
	const file = path.join( THEME, 'designs', slug, 'design.json' );
	if ( ! fs.existsSync( file ) ) {
		continue;
	}
	const m = JSON.parse( fs.readFileSync( file, 'utf8' ) );
	add( m.title, `${ slug }: title` );
	add( m.description, `${ slug }: description` );
	for ( const item of m.suitableFor ?? [] ) {
		add( item, `${ slug }: suitable for` );
	}
	for ( const [ id, option ] of Object.entries( m.options ?? {} ) ) {
		add( option.label, `${ slug }: option ${ id }` );
		add( option.description, `${ slug }: option ${ id }` );
	}
	add( m.fontPair?.label, `${ slug }: font pair` );
	add( m.fontPair?.description, `${ slug }: font pair` );
	for ( const [ id, set ] of Object.entries( m.colorSets ?? {} ) ) {
		add( set.label, `${ slug }: colour set ${ id }` );
		add( set.description, `${ slug }: colour set ${ id }` );
	}
}

const php = ( text ) => text.replace( /\\/g, '\\\\' ).replace( /'/g, "\\'" );
const lines = [ ...strings ].map(
	( [ text, context ] ) =>
		`\t\t/* translators: Design manifest (${ context.replace( /\*\//g, '' ) }). */\n\t\t__( '${ php( text ) }', 'wir-mittendrin' ),`
);
const content = `<?php
/**
 * Texte der Design-Manifeste für die Übersetzungsvorlage.
 * Automatisch erzeugt von tools/gen-manifest-strings.mjs – nicht von Hand bearbeiten.
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;

// Die Datei wird nie geladen; sie dient nur make-pot (Fundstellen der Texte).
if ( false ) { // phpcs:ignore Generic.CodeAnalysis.UnconditionalIfStatement.Found -- nur für die Übersetzungsvorlage.
	array(
${ lines.join( '\n' ) }
	);
}//end if
`;

if ( process.argv.includes( '--check' ) ) {
	const current = fs.existsSync( OUT ) ? fs.readFileSync( OUT, 'utf8' ) : '';
	if ( current !== content ) {
		console.error(
			'✗ inc/Design/manifest-strings.php passt nicht zu den Manifesten. Bitte `node tools/gen-manifest-strings.mjs` ausführen.'
		);
		process.exit( 1 );
	}
	console.log( `✓ Manifest-Texte aktuell (${ strings.size } Texte).` );
} else {
	fs.writeFileSync( OUT, content );
	console.log(
		`✓ ${ path.relative( ROOT, OUT ) } (${ strings.size } Texte)`
	);
}
