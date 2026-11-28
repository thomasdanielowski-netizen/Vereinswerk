#!/usr/bin/env node
/**
 * Validiert theme.json und alle Style Variations gegen das offizielle Schema der
 * Mindestversion (schemas.wp.org/wp/<version>/theme.json).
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

const files = [
	'themes/vereinswerk/theme.json',
	...fs
		.readdirSync( path.join( ROOT, 'themes/vereinswerk/styles' ), {
			recursive: true,
		} )
		.filter( ( f ) => f.endsWith( '.json' ) )
		.map( ( f ) => `themes/vereinswerk/styles/${ f }` ),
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
if ( failed ) {
	process.exit( 1 );
}
console.log(
	`✓ ${ files.length } theme.json-Dateien gültig (Schema ${ url }).`
);
