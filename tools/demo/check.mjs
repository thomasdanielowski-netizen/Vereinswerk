#!/usr/bin/env node
/**
 * Prüflauf der Demo-Sets (Phase 7, Q2.01–06): Import, Editor-Gültigkeit, Entfernen ohne Reste.
 *
 * Je Set auf einer Testinstallation (emuliert, Chromium):
 * 1. Zustand der Datenbank festhalten (tools/demo/snapshot.php).
 * 2. Demo importieren (REST), jeden Demo-Inhalt im Block-Editor öffnen: alle Blöcke gültig.
 * 3. Entfernen: Papierkorb, Bilder mit Bestätigung, Papierkorb leeren.
 * 4. Zustand erneut festhalten und vergleichen. Erwartete Änderungen (Sicherungen der
 *    Einstellungen und Designs, die beim Import entstehen) werden gemeldet, nicht als Fehler gezählt.
 *
 * Aufruf: WPDIR=<Pfad zu WordPress> node tools/demo/check.mjs <Basis-URL> [set …]
 * Anmeldung: admin / password (nur Testinstallationen).
 *
 * Test-IDs (Testkatalog): T-E2E-DEMO-IMPORT.
 */
import { execFileSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';

const require = createRequire( import.meta.url );
const { chromium } = require( '@playwright/test' );

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const BASE = ( process.argv[ 2 ] || 'http://localhost:8889' ).replace(
	/\/$/,
	''
);
const SETS = process.argv.slice( 3 ).length
	? process.argv.slice( 3 )
	: [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
// Änderungen, die gewollt sind: Sicherungen vor dem Import (A36.05) und Design-Schnappschüsse.
const EXPECTED =
	/^(wir_mittendrin_settings_backups|wir_mittendrin_.*backup|wir_mittendrin_design.*|_wir_mittendrin_.*backup)/;
// Inhalte, die als Sicherung entstehen dürfen: Revisionen der Design-Stile (Designwechsel).
const EXPECTED_POSTS = /^revision:wp_global_styles$/;

function snapshot( set = '' ) {
	return JSON.parse(
		execFileSync(
			'php',
			[ path.join( ROOT, 'tools/demo/snapshot.php' ), set ].filter(
				Boolean
			),
			{ env: process.env, encoding: 'utf8' }
		)
	);
}

function diff( before, after ) {
	const out = { unexpected: [], expected: [] };
	const keys = new Set( [
		...Object.keys( before.posts ),
		...Object.keys( after.posts ),
	] );
	for ( const k of keys ) {
		if ( ( before.posts[ k ] || 0 ) !== ( after.posts[ k ] || 0 ) ) {
			( EXPECTED_POSTS.test( k ) ? out.expected : out.unexpected ).push(
				`Inhalte ${ k }: ${ before.posts[ k ] || 0 } → ${
					after.posts[ k ] || 0
				}`
			);
		}
	}
	for ( const k of [ 'postmeta', 'terms', 'termmeta', 'uploads' ] ) {
		if ( before[ k ] !== after[ k ] ) {
			out.unexpected.push( `${ k }: ${ before[ k ] } → ${ after[ k ] }` );
		}
	}
	const names = new Set( [
		...Object.keys( before.options ),
		...Object.keys( after.options ),
	] );
	for ( const n of names ) {
		if ( before.options[ n ] === after.options[ n ] ) {
			continue;
		}
		let what = 'geändert';
		if ( ! ( n in before.options ) ) {
			what = 'neu';
		} else if ( ! ( n in after.options ) ) {
			what = 'fehlt';
		}
		( EXPECTED.test( n ) ? out.expected : out.unexpected ).push(
			`Option ${ n }: ${ what }`
		);
	}
	return out;
}

const browser = await chromium.launch();
const context = await browser.newContext( {
	viewport: { width: 1400, height: 900 },
	locale: 'de-DE',
} );
const page = await context.newPage();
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
const api = async ( route, method = 'GET', data ) => {
	const res = await page.request.fetch(
		`${ BASE }/?rest_route=${ encodeURIComponent( route ) }`,
		{ method, headers: { 'X-WP-Nonce': nonce }, data }
	);
	const body = await res.json().catch( () => ( {} ) );
	if ( ! res.ok() ) {
		throw new Error(
			`${ method } ${ route }: ${ res.status() } ${ JSON.stringify( body ) }`
		);
	}
	return body;
};

let failures = 0;
for ( const set of SETS ) {
	console.log( `\n=== ${ set }` );
	const before = snapshot();
	const res = await api( `/wir-mittendrin/v1/demo/${ set }`, 'POST' );
	console.log(
		`Import: ${ res.created } angelegt, ${ res.pages } Seiten, ${ res.media } Medien, Hinweise: ${ res.notes.length }`
	);
	if ( res.notes.length ) {
		failures++;
		res.notes.forEach( ( n ) => console.log( `  ✗ ${ n }` ) );
	}
	const { items } = snapshot( set );
	let valid = 0;
	const empty = items.filter( ( i ) => ! i.blocks ).length;
	// Einträge ohne Blöcke (z. B. Personen, Partner) haben nichts zu prüfen.
	for ( const item of items.filter( ( i ) => i.blocks ) ) {
		await page.goto(
			`${ BASE }/wp-admin/post.php?post=${ item.id }&action=edit`
		);
		await page
			.waitForFunction(
				() =>
					window.wp?.data?.select( 'core/block-editor' )?.getBlocks()
						.length > 0,
				null,
				{ timeout: 60000 }
			)
			.catch( () => {} );
		await page.waitForTimeout( 800 );
		const bad = await page.evaluate( () => {
			const out = [];
			const walk = ( blocks ) =>
				blocks.forEach( ( b ) => {
					if ( ! b.isValid || b.name === 'core/missing' ) {
						out.push( b.name );
					}
					walk( b.innerBlocks );
				} );
			walk( window.wp.data.select( 'core/block-editor' ).getBlocks() );
			return out;
		} );
		if ( bad.length ) {
			failures++;
			console.log(
				`  ✗ ${ item.type } ${ item.id }: ungültig ${ bad.join( ', ' ) }`
			);
		} else {
			valid++;
		}
	}
	console.log(
		`Editor: ${ valid } von ${ items.length - empty } Inhalten gültig (${ empty } ohne Blöcke)`
	);
	const preview = await api( `/wir-mittendrin/v1/demo/${ set }/removal` );
	if ( preview.kept.length ) {
		failures++;
		console.log(
			`  ✗ bleibt stehen: ${ preview.kept.map( ( k ) => k.title ).join( ', ' ) }`
		);
	}
	await api( `/wir-mittendrin/v1/demo/${ set }/remove`, 'POST' );
	await api( `/wir-mittendrin/v1/demo/${ set }/remove-media`, 'POST', {
		confirm: true,
	} );
	// Papierkorb leeren (wie es eine Person nach dem Entfernen tun würde).
	execFileSync(
		'php',
		[
			'-r',
			`define('WP_USE_THEMES', false); require getenv('WPDIR') . '/wp-load.php'; foreach ( get_posts( array( 'post_type' => array_values( get_post_types() ), 'post_status' => 'trash', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) { wp_delete_post( $id, true ); }`,
		],
		{ env: process.env }
	);
	const changes = diff( before, snapshot() );
	if ( changes.unexpected.length ) {
		failures++;
		changes.unexpected.forEach( ( c ) =>
			console.log( `  ✗ Rest: ${ c }` )
		);
	} else {
		console.log( 'Entfernen: keine Reste' );
	}
	changes.expected.forEach( ( c ) =>
		console.log( `  · erwartet (Sicherung): ${ c }` )
	);
}
await browser.close();
console.log(
	failures ? `\n✗ ${ failures } Befunde` : '\n✓ alle Sets ohne Befund'
);
process.exit( failures ? 1 : 0 );
