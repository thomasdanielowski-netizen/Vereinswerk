#!/usr/bin/env node
/**
 * Baut die klickbaren Entwürfe als statische Seiten.
 * - admin: Verwaltungsentwurf (Phase 4a, ergänzt 7b-1) nach docs/ux/entwurf/. Die WordPress-Pakete
 *   werden mitgebündelt (WP_NO_EXTERNALS), damit der Entwurf ohne WordPress läuft.
 * - werkzeugleiste: Entwurf der Barrierefreiheits-Werkzeugleiste (7b-1) nach docs/ux/werkzeugleiste/.
 *   Setzt die Leiste in die aufgenommenen Demo-Seiten ein (Aufnahme: tools/ux/snapshot-demo.mjs).
 *
 * Aufruf: node tools/ux/build.mjs [admin|werkzeugleiste|alle] [--watch]
 */
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const target =
	process.argv.slice( 2 ).find( ( a ) => ! a.startsWith( '--' ) ) || 'alle';

function admin() {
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
	console.log( '✓ Verwaltungsentwurf gebaut: docs/ux/entwurf/index.html' );
}

// Sprachfassungen je Entwurfsseite (Konzept §11): Startseite hat eine Fassung in Leichter
// Sprache, die Kontaktseite nur die allgemeine Informationsseite, die Fassung verweist zurück.
const LANGUAGE = {
	'index.html': { easy: 'leichte-sprache.html' },
	'kontakt.html': { siteEasy: 'leichte-sprache.html' },
	'leichte-sprache.html': { original: 'index.html' },
};
const START = '<!-- vw-entwurf-werkzeugleiste -->';
const END = '<!-- /vw-entwurf-werkzeugleiste -->';

function toolbar() {
	const SRC = path.join( ROOT, 'prototypes/werkzeugleiste' );
	const OUT = path.join( ROOT, 'docs/ux/werkzeugleiste' );
	const designs = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
	if ( ! fs.existsSync( path.join( OUT, 'gemeinschaft/index.html' ) ) ) {
		console.error(
			'Aufnahmen fehlen: WPDIR=… node tools/ux/snapshot-demo.mjs ausführen.'
		);
		process.exit( 1 );
	}
	fs.rmSync( path.join( OUT, 'toolbar' ), { recursive: true, force: true } );
	fs.cpSync( path.join( SRC, 'src' ), path.join( OUT, 'toolbar' ), {
		recursive: true,
	} );
	fs.cpSync( path.join( SRC, 'public' ), OUT, { recursive: true } );
	const head = fs.readFileSync( path.join( SRC, 'src/head.js' ), 'utf8' );
	for ( const design of designs ) {
		for ( const [ file, language ] of Object.entries( LANGUAGE ) ) {
			const p = path.join( OUT, design, file );
			let html = fs.readFileSync( p, 'utf8' );
			const strip = new RegExp( `${ START }[\\s\\S]*?${ END }\\n?`, 'g' );
			html = html.replace( strip, '' );
			const config = { design, page: file, language };
			html = html.replace(
				'</head>',
				`${ START }\n<script>${ head }</script>\n<script>window.vwToolbarConfig = ${ JSON.stringify(
					config
				) };</script>\n<link rel="stylesheet" href="../toolbar/toolbar.css">\n${ END }\n</head>`
			);
			html = html.replace(
				'</body>',
				`${ START }\n<script type="module" src="../toolbar/toolbar.js"></script>\n${ END }\n</body>`
			);
			fs.writeFileSync( p, html );
		}
	}
	console.log(
		'✓ Entwurf Werkzeugleiste gebaut: docs/ux/werkzeugleiste/index.html'
	);
}

if ( target === 'admin' || target === 'alle' ) {
	admin();
}
if ( target === 'werkzeugleiste' || target === 'alle' ) {
	toolbar();
}
