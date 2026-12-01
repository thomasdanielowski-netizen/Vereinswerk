#!/usr/bin/env node
/**
 * Inhalt der Installationspakete (T-UNIT-BUILD-ZIP, Freigabe 21 Teil).
 *
 * Für jedes ZIP in `dist/` (bzw. `WIR_MITTENDRIN_DIST`):
 * - genau ein Wurzelordner mit dem Slug des Pakets, Pflichtdateien vorhanden;
 * - keine Entwicklungsdateien (Tests, Quellen und Quellkarten, SCSS, node_modules,
 *   package.json, versteckte Dateien, Protokolle, Archive);
 * - jede Datei ist im Repository verfolgt oder ein Build-Ergebnis (`build/`), nichts Fremdes;
 * - Prüfsumme stimmt mit der Begleitdatei `<zip>.json` überein.
 *
 * Reproduzierbarkeit (zweimal bauen, gleiche Prüfsummen) und Installation prüft die CI
 * (Jobs „Projektprüfungen“ und „Installationspakete“).
 *
 * Aufruf: node tools/build-zip.mjs && node tools/check-zip.mjs
 * Test-IDs (Testkatalog): T-UNIT-BUILD-ZIP.
 */
import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const DIST = process.env.WIR_MITTENDRIN_DIST || path.join( ROOT, 'dist' );
const REQ = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'tools/requirements.json' ), 'utf8' )
);

const PACKAGES = [
	{
		slug: REQ.packages.theme.slug,
		version: REQ.packages.theme.version,
		dir: 'themes/wir-mittendrin',
		required: [ 'style.css', 'theme.json', 'functions.php', 'readme.txt' ],
		// JavaScript-Quellen des Themes; ausgeliefert wird nur build/.
		forbidden: [ /^src\// ],
	},
	{
		slug: REQ.packages.plugin.slug,
		version: REQ.packages.plugin.version,
		dir: 'plugins/wir-mittendrin-core',
		required: [ 'wir-mittendrin-core.php', 'readme.txt', 'uninstall.php' ],
		// Block-Quellen; src/ enthält hier den PHP-Code des Plugins.
		forbidden: [ /^src-js\// ],
	},
];

/** Entwicklungsdateien, die nie ausgeliefert werden. */
const FORBIDDEN = [
	/(^|\/)node_modules\//,
	/(^|\/)tests?\//,
	/(^|\/)package(-lock)?\.json$/,
	/(^|\/)composer\.(json|lock)$/,
	/(^|\/)phpunit[^/]*$/,
	/\.map$/,
	/\.scss$/,
	/(^|\/)\.[^/]+$/,
	/\.(log|zip|bak|orig|swp)$/,
];

const problems = [];
let checked = 0;

for ( const pkg of PACKAGES ) {
	const name = `${ pkg.slug }-${ pkg.version }.zip`;
	const file = path.join( DIST, name );
	if ( ! fs.existsSync( file ) ) {
		problems.push( `${ name } fehlt (vorher: node tools/build-zip.mjs)` );
		continue;
	}
	const entries = execFileSync( 'unzip', [ '-Z1', file ], {
		encoding: 'utf8',
	} )
		.split( '\n' )
		.filter( ( e ) => e && ! e.endsWith( '/' ) );
	const tracked = new Set(
		execFileSync( 'git', [ 'ls-files', pkg.dir ], {
			cwd: ROOT,
			encoding: 'utf8',
		} )
			.split( '\n' )
			.filter( Boolean )
			.map( ( f ) => f.slice( pkg.dir.length + 1 ) )
	);
	const files = [];
	for ( const entry of entries ) {
		const [ top, ...rest ] = entry.split( '/' );
		if ( top !== pkg.slug || ! rest.length ) {
			problems.push(
				`${ name }: „${ entry }“ liegt nicht im Ordner ${ pkg.slug }/`
			);
			continue;
		}
		files.push( rest.join( '/' ) );
	}
	for ( const rel of files ) {
		checked++;
		if (
			[ ...FORBIDDEN, ...pkg.forbidden ].some( ( rx ) => rx.test( rel ) )
		) {
			problems.push( `${ name }: Entwicklungsdatei ${ rel }` );
		} else if ( ! tracked.has( rel ) && ! rel.startsWith( 'build/' ) ) {
			problems.push(
				`${ name }: ${ rel } ist weder im Repository noch ein Build-Ergebnis`
			);
		}
	}
	for ( const req of pkg.required ) {
		if ( ! files.includes( req ) ) {
			problems.push( `${ name }: Pflichtdatei ${ req } fehlt` );
		}
	}
	const meta = `${ file }.json`;
	if ( fs.existsSync( meta ) ) {
		const sha = crypto
			.createHash( 'sha256' )
			.update( fs.readFileSync( file ) )
			.digest( 'hex' );
		const expected = JSON.parse( fs.readFileSync( meta, 'utf8' ) ).sha256;
		if ( expected && expected !== sha ) {
			problems.push(
				`${ name }: Prüfsumme weicht von ${ name }.json ab`
			);
		}
	}
}

if ( problems.length ) {
	console.error(
		`✗ Installationspakete: ${ problems.length } Befunde\n  ` +
			problems.join( '\n  ' )
	);
	process.exit( 1 );
}
console.log(
	`✓ Installationspakete geprüft: ${ checked } Dateien in ${ PACKAGES.length } ZIPs, keine Entwicklungsdateien, alles aus dem Repository oder build/.`
);
