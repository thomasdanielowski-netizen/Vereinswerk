#!/usr/bin/env node
/**
 * Synchronisiert den gemeinsamen Kern (packages/kernel-php/src) in Theme und Plugin.
 * `--check` prüft nur auf Abweichungen (CI) und schlägt bei Drift fehl.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const SRC = path.join( ROOT, 'packages/kernel-php/src' );
// Jede Kopie verwendet die Text-Domain ihres Pakets (Theme Check / Plugin Check, Sprachpakete).
const TARGETS = [
	{ dir: 'themes/wir-mittendrin/inc/kernel', domain: 'wir-mittendrin' },
	{
		dir: 'plugins/wir-mittendrin-core/src/kernel',
		domain: 'wir-mittendrin-core',
	},
].map( ( t ) => ( { ...t, dir: path.join( ROOT, t.dir ) } ) );
const SOURCE_DOMAIN = 'wir-mittendrin-kernel';
const transform = ( buffer, file, domain ) =>
	file.endsWith( '.php' )
		? Buffer.from(
				buffer
					.toString( 'utf8' )
					.replaceAll( `'${ SOURCE_DOMAIN }'`, `'${ domain }'` )
			)
		: buffer;
const REQ = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'tools/requirements.json' ), 'utf8' )
);
const check = process.argv.includes( '--check' );

function list( dir, base = dir ) {
	if ( ! fs.existsSync( dir ) ) {
		return [];
	}
	return fs
		.readdirSync( dir, { withFileTypes: true } )
		.flatMap( ( e ) => {
			const p = path.join( dir, e.name );
			return e.isDirectory()
				? list( p, base )
				: [ path.relative( base, p ) ];
		} )
		.sort();
}

// Version aus requirements.json in die Quelle schreiben.
const versionFile = path.join( SRC, 'version.php' );
const versionPhp = fs
	.readFileSync( versionFile, 'utf8' )
	.replace( /return '[^']*';/, `return '${ REQ.packages.kernel.version }';` );
if ( ! check ) {
	fs.writeFileSync( versionFile, versionPhp );
}

const files = list( SRC );
const drift = [];
for ( const { dir: target, domain } of TARGETS ) {
	const existing = list( target );
	for ( const f of files ) {
		const src = transform(
			fs.readFileSync( path.join( SRC, f ) ),
			f,
			domain
		);
		const dest = path.join( target, f );
		if ( check ) {
			if (
				! fs.existsSync( dest ) ||
				! src.equals( fs.readFileSync( dest ) )
			) {
				drift.push( path.relative( ROOT, dest ) );
			}
		} else {
			fs.mkdirSync( path.dirname( dest ), { recursive: true } );
			fs.writeFileSync( dest, src );
		}
	}
	for ( const f of existing.filter( ( e ) => ! files.includes( e ) ) ) {
		if ( check ) {
			drift.push(
				path.relative( ROOT, path.join( target, f ) ) + ' (überzählig)'
			);
		} else {
			fs.rmSync( path.join( target, f ) );
		}
	}
}
if ( check && fs.readFileSync( versionFile, 'utf8' ) !== versionPhp ) {
	drift.push(
		'packages/kernel-php/src/version.php (Version weicht von requirements.json ab)'
	);
}
if ( drift.length ) {
	console.error(
		'Kernel-Kopien weichen von packages/kernel-php ab – bitte `npm run sync:kernel` ausführen:\n  ' +
			drift.join( '\n  ' )
	);
	process.exit( 1 );
}
console.log(
	check
		? '✓ Kernel-Kopien sind synchron.'
		: `✓ Kernel synchronisiert (${ files.length } Dateien × ${ TARGETS.length } Ziele).`
);
