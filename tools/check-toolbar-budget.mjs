/**
 * T-PERF-TOOLBAR (Teil): Größenbudget der Barrierefreiheits-Werkzeugleiste (Konzept §14, W01.15).
 *
 * - Kopf-Skript (inline, wie Toolbar::head_js() ohne Kommentare und Zeilenumbrüche): ≤ 1 KB
 * - Grund-CSS (toolbar.css): ≤ 4 KB gzip
 * - Grund-JS (toolbar.js + state.js): ≤ 6 KB gzip
 * Vorlesen, Leseführung und Kontrast-CSS werden erst bei Nutzung geladen und nur ausgewiesen.
 *
 * Aufruf: node tools/check-toolbar-budget.mjs
 */
import { readFileSync } from 'node:fs';
import { gzipSync } from 'node:zlib';
import { join } from 'node:path';

const DIR = join( import.meta.dirname, '../themes/wir-mittendrin/assets' );
const read = ( file ) => readFileSync( join( DIR, file ), 'utf8' );
const gz = ( text ) => gzipSync( text, { level: 9 } ).length;

const head = read( 'js/toolbar/head.js' )
	.replace( /\/\*[\s\S]*?\*\//g, '' )
	.replace( /\s*\n\s*/g, '' )
	.trim();

const checks = [
	[ 'Kopf-Skript (inline, Bytes)', head.length, 1024 ],
	[ 'Grund-CSS toolbar.css (gzip)', gz( read( 'css/toolbar.css' ) ), 4096 ],
	[
		'Grund-JS toolbar.js + state.js (gzip)',
		gz( read( 'js/toolbar/toolbar.js' ) + read( 'js/toolbar/state.js' ) ),
		6144,
	],
];
const lazy = [
	[
		'Kontrast-CSS (bei Bedarf, gzip)',
		gz( read( 'css/toolbar-contrast.css' ) ),
	],
	[
		'Vorlesen speech.js (bei Bedarf, gzip)',
		gz( read( 'js/toolbar/speech.js' ) ),
	],
	[
		'Leseführung guide.js (bei Bedarf, gzip)',
		gz( read( 'js/toolbar/guide.js' ) ),
	],
];

let failed = false;
for ( const [ label, size, budget ] of checks ) {
	const ok = size <= budget;
	failed ||= ! ok;
	console.log( `${ ok ? '✓' : '✗' } ${ label }: ${ size } / ${ budget }` );
}
for ( const [ label, size ] of lazy ) {
	console.log( `  ${ label }: ${ size }` );
}
process.exit( failed ? 1 : 0 );
