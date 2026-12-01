#!/usr/bin/env node
/**
 * Handbücher als PDF (docs/anwender/ → dist/handbuch/).
 *
 * Wandelt Bedienungsanleitung und Funktionshandbuch mit markdown-it in HTML um und druckt sie
 * mit Chromium (Playwright) als A4-PDF: Titelseite, verlinktes Inhaltsverzeichnis, jedes
 * Hauptkapitel auf einer neuen Seite, Seitenzahlen in der Fußzeile. Schrift: Atkinson
 * Hyperlegible Next aus dem Theme (gut lesbar, SIL OFL).
 *
 * Aufruf: node tools/handbuch/build-pdf.mjs [bedienungsanleitung|funktionshandbuch]
 * Ausgabe: dist/handbuch/<Name>.pdf (bzw. WIR_MITTENDRIN_DIST/handbuch/)
 */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright'; // eslint-disable-line import/no-extraneous-dependencies -- über @playwright/test vorhanden
import { fileURLToPath, pathToFileURL } from 'node:url';
import { render } from './markdown.mjs';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..',
	'..'
);
const SRC = path.join( ROOT, 'docs/anwender' );
const OUT = path.join(
	process.env.WIR_MITTENDRIN_DIST || path.join( ROOT, 'dist' ),
	'handbuch'
);
const FONTS = path.join(
	ROOT,
	'themes/wir-mittendrin/assets/fonts/atkinson-hyperlegible-next'
);
const VERSION = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'tools/requirements.json' ), 'utf8' )
).packages.theme.version;

const DOCS = {
	bedienungsanleitung: {
		title: 'Bedienungsanleitung',
		file: 'Wir-mittendrin-Bedienungsanleitung',
	},
	funktionshandbuch: {
		title: 'Funktionshandbuch',
		file: 'Wir-mittendrin-Funktionshandbuch',
	},
};

const FONT_LATIN =
	'U+0000-00FF, U+0131, U+0152-0153, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2190-21FF, U+2212, U+2215, U+FEFF, U+FFFD';
const FONT_EXT =
	'U+0100-0130, U+0132-0151, U+0154-024F, U+0259, U+1E00-1EFF, U+20A0-20AB, U+20AD-20CF, U+2100-2121, U+2123-214F';

/**
 * HTML-Dokument für den Druck.
 *
 * @param {string} title Titel.
 * @param {string} body  Inhalt.
 */
function page( title, body ) {
	const font = ( file, style, range ) =>
		`@font-face{font-family:"Atkinson Hyperlegible Next";font-style:${ style };font-weight:200 800;src:url("${ pathToFileURL( path.join( FONTS, file ) ).href }") format("woff2");unicode-range:${ range };}`;
	return `<!doctype html><html lang="de"><head><meta charset="utf-8"><title>${ title }</title>
<base href="${ pathToFileURL( SRC + '/' ).href }">
<style>
${ font( 'atkinson-hyperlegible-next-normal.woff2', 'normal', FONT_LATIN ) }
${ font( 'atkinson-hyperlegible-next-normal-ext.woff2', 'normal', FONT_EXT ) }
${ font( 'atkinson-hyperlegible-next-italic.woff2', 'italic', FONT_LATIN ) }
${ font( 'atkinson-hyperlegible-next-italic-ext.woff2', 'italic', FONT_EXT ) }
:root{--accent:#b9520a;--ink:#1e2a35;--muted:#5a6673;--line:#d9dee3;--soft:#fbf6f0}
@page{size:A4;margin:18mm 16mm 20mm}
html{font-family:"Atkinson Hyperlegible Next","DejaVu Sans",sans-serif;font-size:10.5pt;line-height:1.5;color:var(--ink)}
body{margin:0}
h1,h2,h3{line-height:1.25;break-after:avoid}
h1{font-size:30pt;margin:0 0 6mm;color:var(--accent)}
h2{font-size:17pt;margin:0 0 4mm;padding-bottom:2mm;border-bottom:2px solid var(--accent);break-before:page}
h3{font-size:12.5pt;margin:7mm 0 2mm}
p,ul,ol{margin:0 0 3mm}
li{margin:0 0 1mm}
a{color:var(--accent);text-decoration:none}
strong{font-weight:700}
code{font-family:"DejaVu Sans Mono",monospace;font-size:9pt;background:#f1f3f5;padding:0 1mm;border-radius:2px}
img{display:block;max-width:88%;max-height:125mm;margin:3mm auto 5mm;border:1px solid var(--line);border-radius:3px;break-inside:avoid}
table{width:100%;border-collapse:collapse;margin:2mm 0 5mm;font-size:9.5pt;break-inside:auto}
th,td{border:1px solid var(--line);padding:1.6mm 2mm;text-align:left;vertical-align:top}
th{background:#f4f1ec}
tr{break-inside:avoid}
blockquote{margin:3mm 0 5mm;padding:3mm 4mm;background:var(--soft);border-left:4px solid var(--accent);border-radius:2px}
blockquote p:last-child{margin:0}
hr{display:none}
.cover{height:240mm;display:flex;flex-direction:column;justify-content:center}
.cover .brand{font-size:12pt;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);margin-bottom:6mm}
.cover h1{font-size:40pt}
.cover p{font-size:14pt}
.cover table{margin-top:10mm;font-size:10.5pt}
.cover thead{display:none}
.cover blockquote{font-size:9.5pt}
.toc h2{break-before:page}
</style></head><body>${ body }</body></html>`;
}

const which = process.argv[ 2 ];
const names = which ? [ which ] : Object.keys( DOCS );
fs.mkdirSync( OUT, { recursive: true } );
const browser = await chromium.launch();
for ( const name of names ) {
	const doc = DOCS[ name ];
	if ( ! doc ) {
		console.error( `Unbekannt: ${ name }` );
		process.exitCode = 1;
		continue;
	}
	const md = fs.readFileSync( path.join( SRC, `${ name }.md` ), 'utf8' );
	// Titelseite: alles vor „## Inhalt“.
	const cut = md.indexOf( '\n## Inhalt' );
	const cover = `<section class="cover"><div class="brand">Wir-mittendrin · Version ${ VERSION }</div>${ render( md.slice( 0, cut ) ) }</section>`;
	const body = `<section class="toc">${ render( md.slice( cut ) ) }</section>`;
	const html = page( `Wir-mittendrin – ${ doc.title }`, cover + body );
	const tmp = path.join( OUT, `.${ name }.html` );
	fs.writeFileSync( tmp, html );
	const p = await browser.newPage();
	await p.goto( pathToFileURL( tmp ).href, { waitUntil: 'load' } );
	await p.evaluate( () => document.fonts.ready );
	const file = path.join( OUT, `${ doc.file }-${ VERSION }.pdf` );
	await p.pdf( {
		path: file,
		format: 'A4',
		printBackground: true,
		preferCSSPageSize: true,
		displayHeaderFooter: true,
		headerTemplate: '<span></span>',
		footerTemplate: `<div style="width:100%;font-family:sans-serif;font-size:8pt;color:#5a6673;padding:0 16mm;display:flex;justify-content:space-between"><span>Wir-mittendrin · ${ doc.title } · Version ${ VERSION }</span><span>Seite <span class="pageNumber"></span> von <span class="totalPages"></span></span></div>`,
		tagged: true,
		outline: true,
	} );
	await p.close();
	fs.unlinkSync( tmp );
	console.log( `✓ ${ path.relative( ROOT, file ) }` );
}
await browser.close();
