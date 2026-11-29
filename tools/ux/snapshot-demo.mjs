#!/usr/bin/env node
/**
 * Nimmt Demo-Seiten der vier Designs als statische Seiten auf – Grundlage des klickbaren
 * Entwurfs der Barrierefreiheits-Werkzeugleiste (Teilphase 7b-1, docs/konzepte/werkzeugleiste.md).
 *
 * Je Design: Demo importieren (mit Designwechsel), Startseite, Kontaktseite und eine Seite in
 * Leichter Sprache aufnehmen, Demo wieder entfernen. Alle Adressen der Installation werden zu
 * relativen Pfaden; benötigte Dateien (CSS, Schriften, Bilder, Skripte) werden aus der
 * Installation nach docs/ux/werkzeugleiste/site/ kopiert. Die Entwurfs-Leiste bindet
 * tools/ux/build.mjs (Ziel „werkzeugleiste“) ein.
 *
 * Aufruf: WPDIR=<WordPress-Verzeichnis> node tools/ux/snapshot-demo.mjs [Basis-URL]
 * Voraussetzung: Testinstallation mit Theme und Begleitplugin, Anmeldung admin / password,
 * keine Demo importiert. Nur für lokale Testinstallationen.
 */
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';

const require = createRequire( import.meta.url );
const { chromium } = require( '@playwright/test' );

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const WPDIR = process.env.WPDIR;
const BASE = ( process.argv[ 2 ] || 'http://localhost:8893' ).replace(
	/\/$/,
	''
);
const OUT = path.join( ROOT, 'docs/ux/werkzeugleiste' );
const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
// Aufgenommene Seiten: Adresse der Installation → Datei im Entwurf.
const PAGES = [
	{ url: '/', file: 'index.html' },
	{ url: '/kontakt/', file: 'kontakt.html' },
	{ url: '/leichte-sprache-entwurf/', file: 'leichte-sprache.html' },
];

if ( ! WPDIR || ! fs.existsSync( path.join( WPDIR, 'wp-load.php' ) ) ) {
	console.error( 'WPDIR fehlt.' );
	process.exit( 1 );
}

const php = ( code ) =>
	execFileSync(
		'php',
		[
			'-r',
			`define('WP_USE_THEMES', false); require getenv('WPDIR') . '/wp-load.php'; wp_set_current_user(1); ${ code }`,
		],
		{ env: process.env, encoding: 'utf8' }
	);

const copied = new Set();
let current = '';
/**
 * Ziel einer Datei: Hochgeladenes (Bilder der Demo) je Design, weil jede Demo ihre Bilder
 * unter denselben Namen hochlädt; Theme- und WordPress-Dateien gemeinsam in site/.
 *
 * @param {string} rel Pfad relativ zur Installation.
 * @return {string} Pfad relativ zu docs/ux/werkzeugleiste/.
 */
function target( rel ) {
	return rel.startsWith( 'wp-content/uploads/' )
		? `${ current }/${ rel.replace( 'wp-content/', '' ) }`
		: `site/${ rel }`;
}

/**
 * Relativer Verweis von einer Seite des Designs auf eine Datei der Installation.
 *
 * @param {string} clean Pfad ab der Wurzel der Installation („/wp-content/…“).
 * @return {string} Verweis relativ zur Seite.
 */
function relFromPage( clean ) {
	const t = target( clean.replace( /^\/+/, '' ) );
	return t.startsWith( `${ current }/` )
		? t.slice( current.length + 1 )
		: `../${ t }`;
}

/**
 * Kopiert eine Datei der Installation (samt Dateien, auf die eine CSS-Datei verweist).
 *
 * @param {string} rel Pfad relativ zur Installation, ohne Abfrage.
 */
function copyAsset( rel ) {
	rel = decodeURIComponent( rel ).replace( /^\/+/, '' );
	// Serverskripte (z. B. xmlrpc.php aus dem Seitenkopf) gehören nicht in den Entwurf.
	if ( rel.endsWith( '.php' ) ) {
		return;
	}
	const dest = path.join( OUT, target( rel ) );
	if ( copied.has( dest ) ) {
		return;
	}
	copied.add( dest );
	const src = path.join( WPDIR, rel );
	if ( ! fs.existsSync( src ) || fs.statSync( src ).isDirectory() ) {
		return;
	}
	fs.mkdirSync( path.dirname( dest ), { recursive: true } );
	fs.copyFileSync( fs.realpathSync( src ), dest );
	if ( rel.endsWith( '.css' ) ) {
		const css = fs.readFileSync( src, 'utf8' );
		for ( const m of css.matchAll( /url\(\s*['"]?([^'")]+)['"]?\s*\)/g ) ) {
			const ref = m[ 1 ];
			if ( /^(data:|https?:|#)/.test( ref ) ) {
				continue;
			}
			copyAsset(
				path.posix.join(
					path.posix.dirname( rel ),
					ref.split( /[?#]/ )[ 0 ]
				)
			);
		}
	}
}

/**
 * Macht aus einer aufgenommenen Seite eine statische Seite mit relativen Pfaden.
 *
 * @param {string} html   Quelltext der Seite.
 * @param {string} design Ordner des Designs.
 * @return {string} Umgeschriebener Quelltext.
 */
function rewrite( html, design ) {
	const host = BASE.replace( /^https?:\/\//, '' );
	const esc = host.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
	// Links auf aufgenommene Seiten: lokal; andere Seiten der Installation: Hinweisanker.
	html = html.replace(
		new RegExp( `href="https?://${ esc }(/[^"]*)?"`, 'g' ),
		( all, p = '/' ) => {
			const clean = p.split( /[?#]/ )[ 0 ];
			const page = PAGES.find( ( pg ) => pg.url === clean );
			if ( page ) {
				return `href="${ page.file }"`;
			}
			if ( /\.[a-z0-9]{2,5}$/i.test( clean ) ) {
				copyAsset( clean );
				return `href="${ relFromPage( clean ) }"`;
			}
			return 'href="#entwurf-nicht-enthalten"';
		}
	);
	// Übrige Adressen (src, srcset, CSS, Importmap, auch in JSON mit \/).
	html = html.replace(
		new RegExp(
			`https?:(\\\\?/)\\1${ esc }((?:\\\\?/[^"'\\s)<>,\\\\]*)*)`,
			'g'
		),
		( all, slash, p ) => {
			const plain = p.replace( /\\\//g, '/' );
			const clean = plain.split( /[?#]/ )[ 0 ];
			if ( /\/wp-json\/|admin-ajax\.php|\?rest_route/.test( plain ) ) {
				return '#entwurf-ohne-server';
			}
			copyAsset( clean );
			const rel = relFromPage( clean );
			return slash === '\\/' ? rel.replace( /\//g, '\\/' ) : rel;
		}
	);
	// Eingebettetes CSS mit Pfaden ab der Wurzel (url(/wp-content/…)).
	html = html.replace(
		/url\(\s*(['"]?)\/(wp-content|wp-includes)\/([^'")]+)\1\s*\)/g,
		( all, quote, dir, rest ) => {
			const clean = `/${ dir }/${ rest.split( /[?#]/ )[ 0 ] }`;
			copyAsset( path.posix.normalize( clean ) );
			return `url(${ quote }${ relFromPage( clean ) }${ quote })`;
		}
	);
	return html.replace( '<html ', `<html data-vw-entwurf="${ design }" ` );
}

fs.rmSync( OUT, { recursive: true, force: true } );
fs.mkdirSync( OUT, { recursive: true } );
const browser = await chromium.launch();
const admin = await browser.newContext();
const page = await admin.newPage();
await page.goto( `${ BASE }/wp-login.php` );
await page.fill( '#user_login', 'admin' );
await page.fill( '#user_pass', 'password' );
await page.click( '#wp-submit' );
await page.waitForURL( /wp-admin/ );
const nonce = await (
	await page.request.get(
		`${ BASE }/wp-admin/admin-ajax.php?action=rest-nonce`
	)
).text();
const api = async ( route, data ) => {
	const res = await page.request.post(
		`${ BASE }/?rest_route=${ encodeURIComponent( route ) }`,
		{ headers: { 'X-WP-Nonce': nonce }, data }
	);
	if ( ! res.ok() ) {
		throw new Error(
			`${ route }: ${ res.status() } ${ await res.text() }`
		);
	}
	return res.json();
};

const visitor = await browser.newContext( {
	viewport: { width: 1440, height: 900 },
	locale: 'de-DE',
} );
for ( const design of DESIGNS ) {
	console.log( `=== ${ design }` );
	current = design;
	await api( `/wir-mittendrin/v1/demo/${ design }`, { design: true } );
	const temp = php(
		`echo wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'leichte-sprache-entwurf', 'post_title' => 'Leichte Sprache', 'post_content' => WP_Block_Patterns_Registry::get_instance()->get_registered( 'wir-mittendrin/seite-leichte-sprache' )['content'] ) );`
	).trim();
	try {
		const p = await visitor.newPage();
		for ( const pg of PAGES ) {
			await p.goto( BASE + pg.url, { waitUntil: 'networkidle' } );
			const html = rewrite( await p.content(), design );
			fs.mkdirSync( path.join( OUT, design ), { recursive: true } );
			fs.writeFileSync( path.join( OUT, design, pg.file ), html );
			console.log( `  ✓ ${ design }/${ pg.file }` );
		}
		await p.close();
	} finally {
		php( `wp_delete_post( ${ Number( temp ) }, true );` );
		await api( `/wir-mittendrin/v1/demo/${ design }/remove` );
		await api( `/wir-mittendrin/v1/demo/${ design }/remove-media`, {
			confirm: true,
		} );
		php(
			`foreach ( get_posts( array( 'post_type' => array_values( get_post_types() ), 'post_status' => 'trash', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) { wp_delete_post( $id, true ); }`
		);
	}
}
await browser.close();
const size = execFileSync( 'du', [ '-sh', OUT ], { encoding: 'utf8' } );
console.log(
	`✓ ${ copied.size } Dateien kopiert, Größe ${ size.split( '\t' )[ 0 ] }`
);
