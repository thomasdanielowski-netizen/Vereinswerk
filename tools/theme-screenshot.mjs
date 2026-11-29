#!/usr/bin/env node
/**
 * Erzeugt themes/wir-mittendrin/screenshot.png (1200 × 900, Vorschaubild unter Design › Themes).
 *
 * Der Name kommt aus „Theme Name“ in style.css, Farben aus theme.json, Schriften aus
 * assets/fonts. So kann das Bild nach einer Umbenennung nicht mehr veralten
 * (Befund 29.11.2026: Kachel zeigte noch „Vereinswerk“).
 *
 * Aufruf: node tools/theme-screenshot.mjs
 *
 * @package
 */
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
// Vorinstalliertes Playwright wie tools/patterns/previews.mjs.
// eslint-disable-next-line import/no-extraneous-dependencies
import { chromium } from 'playwright';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const THEME = path.join( ROOT, 'themes/wir-mittendrin' );

const style = fs.readFileSync( path.join( THEME, 'style.css' ), 'utf8' );
const name = ( style.match( /^Theme Name:\s*(.+)$/m ) || [] )[ 1 ]?.trim();
if ( ! name ) {
	throw new Error( 'Theme Name fehlt in style.css' );
}
const palette = Object.fromEntries(
	JSON.parse(
		fs.readFileSync( path.join( THEME, 'theme.json' ), 'utf8' )
	).settings.color.palette.map( ( c ) => [ c.slug, c.color ] )
);
const font = ( file ) =>
	pathToFileURL( path.join( THEME, 'assets/fonts', file ) ).href;

const esc = ( s ) =>
	s.replace(
		/[&<>"]/g,
		( c ) =>
			( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' } )[ c ]
	);

const html = `<!doctype html><html lang="de"><meta charset="utf-8"><style>
@font-face { font-family: Figtree; src: url(${ font( 'figtree/figtree-normal.woff2' ) }) format('woff2'); font-weight: 300 900; }
@font-face { font-family: 'Open Sans'; src: url(${ font( 'open-sans/open-sans-normal.woff2' ) }) format('woff2'); font-weight: 300 800; }
* { box-sizing: border-box; margin: 0; }
body { width: 1200px; height: 900px; background: #F6F3EC; font-family: 'Open Sans', sans-serif; color: #1F2A36; overflow: hidden; }
header { height: 110px; background: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 60px; }
.logo { display: flex; } .logo i { width: 52px; height: 52px; border-radius: 50%; display: block; }
.logo i:first-child { background: ${ palette.accent }; } .logo i:last-child { background: ${ palette.primary }; margin-left: -18px; }
nav { display: flex; gap: 30px; } nav i { width: 92px; height: 20px; border-radius: 10px; background: #D9D2C5; display: block; }
main { display: grid; grid-template-columns: 1fr 420px; gap: 60px; padding: 70px 80px 0; align-items: center; }
h1 { font-family: Figtree, sans-serif; font-weight: 800; font-size: 76px; line-height: 1.05; color: ${ palette.primary }; letter-spacing: -0.01em; }
p { font-size: 30px; line-height: 1.35; margin-top: 22px; }
.btn { display: inline-block; margin-top: 40px; background: ${ palette.primary }; color: #fff; font-size: 30px; padding: 16px 44px; border-radius: 40px; }
.card { background: #E4ECF3; border-radius: 22px; padding: 30px; height: 380px; display: grid; grid-template-rows: 120px 1fr; gap: 20px; }
.card i { display: block; border-radius: 14px; background: #fff; } .card i + i { background: ${ palette.accent }; }
.row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; padding: 60px 80px 0; }
.box { background: #fff; border-radius: 16px; height: 220px; padding: 24px; }
.box i { display: block; height: 86px; border-radius: 10px; background: #E4ECF3; }
.box b { display: block; width: 72%; height: 20px; border-radius: 10px; background: ${ palette.primary }; margin-top: 20px; }
.box s { display: block; width: 94%; height: 14px; border-radius: 7px; background: #D9D2C5; margin-top: 16px; }
</style><body>
<header><div class="logo"><i></i><i></i></div><nav><i></i><i></i><i></i><i></i></nav></header>
<main><div><h1>${ esc( name ) }</h1><p>Webseiten für Vereine –<br>einfach gemacht</p><span class="btn">Mehr erfahren</span></div>
<div class="card"><i></i><i></i></div></main>
<div class="row"><div class="box"><i></i><b></b><s></s></div><div class="box"><i></i><b></b><s></s></div><div class="box"><i></i><b></b><s></s></div></div>
</body></html>`;

const tmp = path.join(
	fs.mkdtempSync( path.join( os.tmpdir(), 'wm-shot-' ) ),
	'screenshot.html'
);
fs.writeFileSync( tmp, html );
const browser = await chromium.launch();
const page = await browser.newPage( {
	viewport: { width: 1200, height: 900 },
	deviceScaleFactor: 1,
} );
await page.goto( pathToFileURL( tmp ).href );
await page.evaluate( () => document.fonts.ready );
const overflow = await page.evaluate( () =>
	[ ...document.querySelectorAll( 'h1, p' ) ].some(
		( el ) => el.scrollWidth > el.clientWidth
	)
);
if ( overflow ) {
	throw new Error( 'Text passt nicht in die Spalte – Name zu lang?' );
}
const out = path.join( THEME, 'screenshot.png' );
await page.screenshot( { path: out } );
await browser.close();
fs.rmSync( path.dirname( tmp ), { recursive: true } );
console.log( `✓ ${ path.relative( ROOT, out ) } („${ name }“, 1200 × 900)` );
