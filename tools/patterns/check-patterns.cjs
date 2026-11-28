/**
 * Prüft alle Theme-Muster im Block-Editor auf gültiges Markup und zeigt bei Abweichungen das
 * Markup, das der Editor selbst speichern würde (erwartet) neben dem vorhandenen (ist).
 *
 * Aufruf (lokale Umgebung läuft): node tools/patterns/check-patterns.cjs [Präfix]
 */
const { chromium } = require( '@playwright/test' );
const { execFileSync } = require( 'node:child_process' );

const BASE = process.env.WP_BASE_URL || 'http://localhost:8889';
const prefix = process.argv[ 2 ] || 'wir-mittendrin/';

( async () => {
	// Neue Muster-Dateien sofort sehen: Cache der Theme-Muster leeren.
	execFileSync(
		'node',
		[
			'tools/local-env/local-env.mjs',
			'wp',
			'eval',
			'wp_get_theme()->delete_pattern_cache();',
		],
		{ stdio: 'ignore' }
	);
	const browser = await chromium.launch();
	const page = await browser.newPage();
	await page.goto( `${ BASE }/wp-login.php` );
	await page.fill( '#user_login', 'admin' );
	await page.fill( '#user_pass', 'password' );
	await page.click( '#wp-submit' );
	await page.goto( `${ BASE }/wp-admin/post-new.php?post_type=page` );
	await page.waitForFunction(
		() => window.wp?.blocks?.getBlockTypes?.().length > 50
	);
	const result = await page.evaluate( async ( pre ) => {
		const patterns = await window.wp.apiFetch( {
			path: '/wp/v2/block-patterns/patterns',
		} );
		const out = [];
		const walk = ( blocks, name ) => {
			for ( const b of blocks ) {
				if ( b.isValid === false ) {
					out.push( {
						pattern: name,
						block: b.name,
						expected: window.wp.blocks.getSaveContent(
							b.name,
							b.attributes,
							b.innerBlocks
						),
						actual: b.originalContent,
					} );
				}
				walk( b.innerBlocks || [], name );
			}
		};
		for ( const p of patterns.filter( ( x ) =>
			x.name.startsWith( pre )
		) ) {
			walk( window.wp.blocks.parse( p.content ), p.name );
		}
		return {
			count: patterns.filter( ( x ) => x.name.startsWith( pre ) ).length,
			invalid: out,
		};
	}, prefix );
	console.log(
		`${ result.count } Muster geprüft, ${ result.invalid.length } ungültige Blöcke`
	);
	for ( const i of result.invalid ) {
		console.log(
			`\n✗ ${ i.pattern } – ${ i.block }\n  erwartet: ${ i.expected.slice( 0, 600 ) }\n  ist:      ${ i.actual.slice( 0, 600 ) }`
		);
	}
	await browser.close();
	process.exitCode = result.invalid.length ? 1 : 0;
} )();
