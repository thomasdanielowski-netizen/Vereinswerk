/**
 * Statische Vorschaubilder der Vorlagenbibliothek (Phase 5b, A09.02, E03.02).
 *
 * Aufruf (lokale Umgebung läuft, Design „Gemeinschaft“ aktiv):
 *   node tools/patterns/previews.mjs            alle Vorlagen
 *   node tools/patterns/previews.mjs seite-faq   einzelne Vorlagen
 *
 * Für jede Vorlage der Bibliothek entsteht eine Seite (Template „Seite ohne Titel“), davon ein
 * Bildschirmfoto bei 1280 px Breite; Pillow verkleinert es auf 480 px und speichert WebP in
 * themes/wir-mittendrin/assets/previews/<slug>.webp. Die Manifestdatei hält je Vorlage die
 * Prüfsumme ihrer Quelldateien fest; tools/patterns/check-previews.mjs vergleicht sie in der CI.
 * Die Seiten werden danach wieder gelöscht. Die Live-Webseite wird nie berührt.
 */
// Playwright ist in der Entwicklungsumgebung vorinstalliert (nicht Teil der Pakete).
// eslint-disable-next-line import/no-extraneous-dependencies
import { chromium } from 'playwright';
import { execFileSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, readFileSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { libraryPatterns, sourceHash, ROOT, OUT } from './previews-lib.mjs';

const wp = ( ...args ) =>
	execFileSync( 'node', [ 'tools/local-env/local-env.mjs', 'wp', ...args ], {
		cwd: ROOT,
		encoding: 'utf8',
	} ).trim();

const only = process.argv.slice( 2 );
const patterns = libraryPatterns().filter(
	( p ) => only.length === 0 || only.includes( p.slug )
);
mkdirSync( OUT, { recursive: true } );
const tmp = mkdtempSync( join( tmpdir(), 'wm-previews-' ) );
const manifestFile = join( OUT, 'manifest.json' );
let manifest = {};
try {
	manifest = JSON.parse( readFileSync( manifestFile, 'utf8' ) );
} catch {
	manifest = {};
}

// Seiten anlegen (Entwurf genügt nicht: die Vorschau braucht eine öffentliche Adresse).
const php = `<?php
$out = array();
foreach ( ${ JSON.stringify( patterns.map( ( p ) => p.slug ) )
	.replace( /^\[/, 'array(' )
	.replace( /\]$/, ')' ) } as $slug ) {
	$id = wp_insert_post( array(
		'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'wm-preview-' . $slug,
		'post_name' => 'wm-preview-' . $slug, 'page_template' => 'page-ohne-titel',
		'post_content' => wp_slash( \\WirMittendrin\\Theme\\Editor\\PatternLibrary::content( 'wir-mittendrin/' . $slug ) ),
		'meta_input' => array( '_wm_preview' => 1 ),
	) );
	$out[ $slug ] = get_permalink( $id );
}
echo wp_json_encode( $out );
`;
const file = join( ROOT, '.local', 'wm-previews.php' );
writeFileSync( file, php );
const urls = JSON.parse( wp( 'eval-file', '.local/wm-previews.php' ) );

const browser = await chromium.launch();
const page = await browser.newPage( {
	viewport: { width: 1280, height: 900 },
	reducedMotion: 'reduce',
} );
try {
	for ( const p of patterns ) {
		await page.goto( urls[ p.slug ], { waitUntil: 'networkidle' } );
		await page.addStyleTag( {
			content:
				'header.wp-block-template-part,footer.wp-block-template-part,#wpadminbar{display:none!important}*{animation:none!important;transition:none!important}',
		} );
		const main = page.locator( 'main' ).first();
		const box = await main.boundingBox();
		// Ganze Seiten: oberer Ausschnitt im Seitenverhältnis 4:5; Abschnitte vollständig bis 4:3·1,5.
		const isPage = /^(seite|startseite)-/.test( p.slug );
		const height = Math.min(
			Math.ceil( box.height ),
			isPage ? 1600 : 1440
		);
		const png = join( tmp, `${ p.slug }.png` );
		await page.screenshot( {
			path: png,
			fullPage: true,
			clip: { x: 0, y: box.y, width: 1280, height },
		} );
		execFileSync( 'python3', [
			'-c',
			'import sys;from PIL import Image;im=Image.open(sys.argv[1]).convert("RGB");w=480;im=im.resize((w,round(im.height*w/im.width)),Image.LANCZOS);im.save(sys.argv[2],"WEBP",quality=72,method=6)',
			png,
			join( OUT, `${ p.slug }.webp` ),
		] );
		manifest[ p.slug ] = sourceHash( p.slug );
		process.stdout.write( `✓ ${ p.slug }\n` );
	}
} finally {
	await browser.close();
	wp(
		'eval',
		'foreach ( get_posts( array( "post_type" => "page", "numberposts" => -1, "post_status" => "any", "meta_key" => "_wm_preview" ) ) as $p ) { wp_delete_post( $p->ID, true ); }'
	);
}
const sorted = Object.fromEntries(
	Object.entries( manifest ).sort( ( a, b ) =>
		a[ 0 ].localeCompare( b[ 0 ] )
	)
);
writeFileSync( manifestFile, JSON.stringify( sorted, null, '\t' ) + '\n' );
process.stdout.write( `${ patterns.length } Vorschaubilder erzeugt.\n` );
