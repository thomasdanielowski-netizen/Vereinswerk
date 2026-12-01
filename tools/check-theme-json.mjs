#!/usr/bin/env node
/**
 * Validiert theme.json und alle Style Variations gegen das offizielle Schema der
 * Mindestversion (schemas.wp.org/wp/<version>/theme.json).
 *
 * Zusätzlich für jedes Design (`designs/<slug>/theme.json`, ADR-025):
 * - vollständige Palette mit genau den Slugs der Basis (Designs tauschen Werte, nie Namen),
 * - Schriftfamilien `body` und `heading`, lokale Schriftdateien vorhanden,
 * - Manifest `design.json` vorhanden, gültig nach `schemas/design.schema.json`, Kopf- und
 *   Fußvariante als Vorlage vorhanden.
 *
 * Test-IDs (Testkatalog): T-UNIT-TOKENS, T-UNIT-DESIGN-MANIFEST.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import Ajv from 'ajv';
import addFormats from 'ajv-formats';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const REQ = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'tools/requirements.json' ), 'utf8' )
);
const CACHE = path.join( ROOT, '.local/cache' );
const url = `https://schemas.wp.org/wp/${ REQ.wordpress.requires }/theme.json`;
const cacheFile = path.join(
	CACHE,
	`theme-json-schema-${ REQ.wordpress.requires }.json`
);

async function loadSchema() {
	if ( fs.existsSync( cacheFile ) ) {
		return JSON.parse( fs.readFileSync( cacheFile, 'utf8' ) );
	}
	const response = await fetch( url );
	if ( ! response.ok ) {
		throw new Error(
			`Schema nicht ladbar (${ response.status }): ${ url }`
		);
	}
	const schema = await response.json();
	fs.mkdirSync( CACHE, { recursive: true } );
	fs.writeFileSync( cacheFile, JSON.stringify( schema ) );
	return schema;
}

const schema = await loadSchema();
delete schema.$schema;
const ajv = new Ajv( { allErrors: true, strict: false } );
addFormats( ajv );
const validate = ajv.compile( schema );

const manifestSchema = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'schemas/design.schema.json' ), 'utf8' )
);
delete manifestSchema.$schema;
const validateManifest = new Ajv( { allErrors: true } ).compile(
	manifestSchema
);

const THEME = path.join( ROOT, 'themes/wir-mittendrin' );
const designSlugs = fs
	.readdirSync( path.join( THEME, 'designs' ), { withFileTypes: true } )
	.filter( ( d ) => d.isDirectory() )
	.map( ( d ) => d.name )
	.sort();
const files = [
	'themes/wir-mittendrin/theme.json',
	...designSlugs.map(
		( slug ) => `themes/wir-mittendrin/designs/${ slug }/theme.json`
	),
	...fs
		.readdirSync( path.join( ROOT, 'themes/wir-mittendrin/styles' ), {
			recursive: true,
		} )
		.filter( ( f ) => f.endsWith( '.json' ) )
		.map( ( f ) => `themes/wir-mittendrin/styles/${ f }` ),
];

let failed = 0;
for ( const file of files ) {
	const data = JSON.parse(
		fs.readFileSync( path.join( ROOT, file ), 'utf8' )
	);
	if ( data.version !== REQ.themeJsonVersion ) {
		console.error(
			`✗ ${ file }: version ${ data.version } statt ${ REQ.themeJsonVersion }`
		);
		failed++;
		continue;
	}
	if ( ! validate( data ) ) {
		failed++;
		console.error( `✗ ${ file }` );
		for ( const error of validate.errors.slice( 0, 10 ) ) {
			console.error(
				`    ${ error.instancePath || '/' } ${ error.message }`
			);
		}
	}
}
const read = ( rel ) =>
	JSON.parse( fs.readFileSync( path.join( THEME, rel ), 'utf8' ) );
const base = read( 'theme.json' );
const baseSlugs = base.settings.color.palette.map( ( c ) => c.slug ).sort();
const MANIFEST_KEYS = [
	'title',
	'description',
	'suitableFor',
	'header',
	'footer',
	'hero',
	'cards',
	'animation',
];
for ( const slug of designSlugs ) {
	const errors = [];
	const design = read( `designs/${ slug }/theme.json` );
	const palette = design.settings?.color?.palette ?? [];
	const slugs = palette.map( ( c ) => c.slug ).sort();
	if ( JSON.stringify( slugs ) !== JSON.stringify( baseSlugs ) ) {
		const missing = baseSlugs.filter( ( s ) => ! slugs.includes( s ) );
		const extra = slugs.filter( ( s ) => ! baseSlugs.includes( s ) );
		errors.push(
			`Palette weicht von der Basis ab (fehlt: ${ missing.join( ', ' ) || '–' }; zusätzlich: ${ extra.join( ', ' ) || '–' })`
		);
	}
	const families = design.settings?.typography?.fontFamilies ?? [];
	for ( const required of [ 'body', 'heading' ] ) {
		if ( ! families.some( ( f ) => f.slug === required ) ) {
			errors.push( `Schriftfamilie „${ required }“ fehlt` );
		}
	}
	for ( const family of families ) {
		for ( const face of family.fontFace ?? [] ) {
			for ( const src of [].concat( face.src ) ) {
				if ( ! src.startsWith( 'file:./' ) ) {
					errors.push(
						`Schrift ${ family.slug }: nur lokale Dateien erlaubt (${ src })`
					);
				} else if (
					! fs.existsSync( path.join( THEME, src.slice( 7 ) ) )
				) {
					errors.push( `Schriftdatei fehlt: ${ src }` );
				}
			}
		}
	}
	const manifestFile = path.join( THEME, `designs/${ slug }/design.json` );
	if ( ! fs.existsSync( manifestFile ) ) {
		errors.push( 'design.json fehlt' );
	} else {
		const manifest = JSON.parse( fs.readFileSync( manifestFile, 'utf8' ) );
		for ( const key of MANIFEST_KEYS ) {
			if ( manifest[ key ] === undefined ) {
				errors.push( `design.json: Feld „${ key }“ fehlt` );
			}
		}
		// Formales Schema (T-UNIT-DESIGN-MANIFEST, Freigabe 21 Teil).
		if ( ! validateManifest( manifest ) ) {
			for ( const e of validateManifest.errors ) {
				errors.push(
					`design.json${ e.instancePath || '' }: ${ e.message }`
				);
			}
		}
		for ( const part of [ 'header', 'footer' ] ) {
			const file = path.join(
				THEME,
				`patterns/${ part }-${ manifest[ part ] }.php`
			);
			if ( manifest[ part ] && ! fs.existsSync( file ) ) {
				errors.push(
					`design.json: ${ part } „${ manifest[ part ] }“ ohne Vorlage patterns/${ part }-${ manifest[ part ] }.php`
				);
			}
		}
	}
	if ( errors.length ) {
		failed++;
		console.error( `✗ Design ${ slug }` );
		errors.forEach( ( e ) => console.error( `    ${ e }` ) );
	}
}

if ( failed ) {
	process.exit( 1 );
}
console.log(
	`✓ ${ files.length } theme.json-Dateien gültig (Schema ${ url }); ${ designSlugs.length } Designs vollständig.`
);
