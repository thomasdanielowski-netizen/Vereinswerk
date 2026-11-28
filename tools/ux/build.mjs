#!/usr/bin/env node
/**
 * Baut den klickbaren Verwaltungsentwurf (Phase 4a) als statische Seite nach docs/ux/entwurf/.
 * Die WordPress-Pakete werden mitgebündelt (WP_NO_EXTERNALS), damit der Entwurf ohne WordPress läuft.
 *
 * Aufruf: node tools/ux/build.mjs [--watch]
 */
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const SRC = path.join( ROOT, 'prototypes/admin' );
const OUT = path.join( ROOT, 'docs/ux/entwurf' );

fs.rmSync( OUT, { recursive: true, force: true } );
fs.mkdirSync( OUT, { recursive: true } );
const result = spawnSync(
	'npx',
	[
		'wp-scripts',
		process.argv.includes( '--watch' ) ? 'start' : 'build',
		'index=./prototypes/admin/src/index.js',
		'--output-path=docs/ux/entwurf/assets',
	],
	{
		cwd: ROOT,
		stdio: 'inherit',
		env: { ...process.env, WP_NO_EXTERNALS: '1' },
	}
);
if ( result.status !== 0 ) {
	process.exit( result.status ?? 1 );
}
fs.cpSync( path.join( SRC, 'public' ), OUT, { recursive: true } );
for ( const file of fs.readdirSync( path.join( OUT, 'assets' ) ) ) {
	if (
		file.endsWith( '.asset.php' ) ||
		file.endsWith( '.map' ) ||
		file.endsWith( '-rtl.css' )
	) {
		fs.rmSync( path.join( OUT, 'assets', file ) );
	}
}
console.log( '✓ Entwurf gebaut: docs/ux/entwurf/index.html' );
