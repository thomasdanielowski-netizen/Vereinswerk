/**
 * Vergleich Design „Tradition“ ↔ Referenz www.wir-mittendrin.de (Phase 7, A04.61, A04.83–93).
 *
 * Die Referenz wird NICHT neu abgerufen: Grundlage sind die Messwerte und Bilder der Analyse aus
 * Phase 1b (`docs/analyse/referenz-wir-mittendrin/`, nur lesend erhoben). Verglichen wird mit einer
 * Testinstallation, auf der das Importpaket mit dem Design „Tradition“ eingespielt ist.
 *
 * Je Referenzseite und Breite (1440, 1024, 768, 390):
 * - Ganzseiten- und Bildschirmaufnahme unserer Seite (emuliert, Chromium, Bewegung reduziert);
 * - Bildpaare „Referenz | Tradition“ (erster Bildschirm und ganze Seite);
 * - Messwerte (Schriftgrößen, Zeilenhöhen, Breiten, Höhen, Radien, Farben) der Hauptelemente,
 *   verglichen nach `docs/designs/tradition.md` §13: ±2 px, Farben exakt – außer den dort
 *   begründeten Abweichungen A1–A19 (sie werden gemeldet, aber nicht als Fehler gezählt).
 *
 * Ausgabe: `.local/compare/` (alle Bilder, `messwerte.json`), `docs/designs/abnahme/tradition-vergleich/`
 * (Bildpaare erster Bildschirm 1440 und 390 px, `messwerte.md`).
 *
 * Aufruf: node tools/migration/wir-mittendrin/compare.mjs [Basis-URL] [--streng]   (Standard http://localhost:8892)
 *
 * Test-IDs (Testkatalog): T-VIS-TRAD-COMPARE.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';

const require = createRequire( import.meta.url );
const { chromium } = require( 'playwright' );

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../../..'
);
const BASE = (
	process.argv.slice( 2 ).find( ( a ) => ! a.startsWith( '--' ) ) ||
	'http://localhost:8892'
).replace( /\/$/, '' );
const REF = path.join( ROOT, 'docs/analyse/referenz-wir-mittendrin' );
const OUT = path.join( ROOT, '.local/compare' );
const DOCS = process.argv.includes( '--demo' )
	? path.join( ROOT, '.local/compare/demo' )
	: path.join( ROOT, 'docs/designs/abnahme/tradition-vergleich' );
const MEASURED = JSON.parse(
	fs.readFileSync( path.join( REF, 'messwerte.json' ), 'utf8' )
);

const DEVICES = {
	'desktop-1440': { width: 1440, height: 900 },
	'laptop-1024': { width: 1024, height: 768 },
	'tablet-768': { width: 768, height: 1024 },
	'phone-390': { width: 390, height: 844 },
};

// Referenzseite → Adresse bei uns. „sitemap“ ist laut Migration optional und wird nicht importiert.
/*
 * Quelle (Freigabe 21 Teil): `--demo` vergleicht die Tradition-Demo (eigene CC0-Inhalte, gleicher
 * Aufbau der Seitentypen) statt des Importpakets – ohne Vereinsinhalte, für die CI. Die Ergebnisse
 * gehen dann nur nach .local/compare (Artefakt), die Dokumentation bleibt beim Importpaket.
 */
const DEMO = process.argv.includes( '--demo' );
const PAGES = DEMO
	? {
			startseite: '/',
			'anna-roles-haus': '/?pagename=haus-beispielhof',
			'ueber-uns': '/?pagename=ueber-uns',
			foerderprojekte: '/?pagename=projekte',
			'freunde-foerderer': '/?pagename=partner',
			kontakt: '/?pagename=kontakt',
			spenden: '/?pagename=spenden',
			impressum: '/?pagename=impressum',
			datenschutz: '/?pagename=datenschutz',
		}
	: {
			startseite: '/',
			'anna-roles-haus': '/?pagename=anna-roles-haus',
			'ueber-uns': '/?pagename=ueber-uns',
			foerderprojekte: '/?pagename=foerderprojekte',
			'freunde-foerderer': '/?pagename=freunde-foerderer',
			kontakt: '/?pagename=kontakt',
			spenden: '/?pagename=spenden',
			impressum: '/?pagename=impressum',
			datenschutz: '/?pagename=datenschutz',
		};

/*
 * Messpunkte: Name, Selektor der Referenz (wie in der Analyse erhoben), Selektor bei uns,
 * verglichene Eigenschaften. `px` = Zahl mit Toleranz ±2, `color` = exakt.
 */
const POINTS = [
	[
		'Fließtext (body)',
		'body',
		'body',
		[ 'fontSize', 'lineHeight', 'color', 'backgroundColor' ],
	],
	[
		'Inhaltsbreite Kopfbereich',
		'header.head .inner',
		'.vw-site-header .alignwide',
		[ 'w', 'x' ],
	],
	[ 'Kopfbereich', 'header.head', '.vw-site-header', [ 'h' ] ],
	[ 'Logo', '.logo a', '.vw-brand .wp-block-site-logo', [ 'h', 'x', 'y' ] ],
	[
		'Menüpunkt',
		'nav .nav > li:first-child > a',
		'.vw-main-nav .wp-block-navigation-item__content',
		[ 'fontSize', 'fontWeight', 'color' ],
	],
	[
		'Spenden-Button Kopf',
		'nav .nav > li.last > a',
		'.vw-header-button .wp-block-button__link',
		[ 'fontSize', 'fontWeight', 'h', 'borderRadius', 'color' ],
	],
	[ 'Banner', '.px-banner', 'main .wp-block-cover', [ 'h' ] ],
	[ 'H1', 'h1', 'main h1', [ 'fontSize', 'fontWeight', 'color' ] ],
	[ 'H2', 'h2', 'main h2', [ 'fontSize', 'fontWeight' ] ],
	[ 'H3', 'h3', 'main h3', [ 'fontSize', 'fontWeight' ] ],
	[ 'Absatz', 'p', 'main p', [ 'fontSize', 'color' ] ],
	[
		'Button',
		'a.button',
		'main .wp-block-button:not(.is-style-outline) > .wp-block-button__link',
		[
			'fontSize',
			'fontWeight',
			'h',
			'borderRadius',
			'color',
			'backgroundColor',
		],
	],
	[
		'Button Kontur',
		'a.button-secondary',
		'main .wp-block-button.is-style-outline > .wp-block-button__link',
		[ 'fontSize', 'fontWeight', 'h', 'borderRadius', 'color' ],
	],
	[
		'Link im Text',
		'main a:not(.button):not(.button-secondary)',
		'main :is(p, li) a:not(.wp-element-button)',
		[ 'fontWeight', 'color' ],
	],
	[
		'Fußbereich',
		'footer.foot',
		'.vw-site-footer',
		[ 'color', 'backgroundColor' ],
	],
	[ 'Fußzeile unten', '.foot-btm', '.vw-footer-legal p', [ 'fontSize' ] ],
];

/*
 * Begründete Abweichungen (docs/designs/tradition.md §11): Messpunkt + Eigenschaft → Nummer.
 * Breitenabhängige Werte (Schriftgrößen ab 1024 px abwärts) sind Teil der Spezifikation §10.
 */
const ACCEPTED = {
	'Fließtext (body).lineHeight': 'A6',
	'Button.fontWeight': 'A2',
	'Spenden-Button Kopf.fontWeight': 'A2',
	'Fußbereich.backgroundColor': 'A3',
	'Link im Text.color': 'A16',
	'Spenden-Button Kopf.color': 'A16',
	'Button Kontur.color': 'A16',
	'Menüpunkt.color': 'A16',
};

const px = ( v ) => ( typeof v === 'number' ? v : parseFloat( v ) );
const isColor = ( p ) => /color/i.test( p );

function refValue( device, page, sel, prop ) {
	const styles = MEASURED[ `${ device }|${ page }` ]?.styles || {};
	const s = styles[ sel ];
	// Nicht vorhanden oder in der Referenz ausgeblendet (z. B. Menü hinter dem Menü-Button).
	if ( ! s || ! s.count || ! s.rect?.w || ! s.rect?.h ) {
		return null;
	}
	if ( 'color' === prop && 'h1' === sel ) {
		// Sichtbare Farbe der H1: Beginnt sie mit einem farbigen Wort (`.maincolortext`), zählt dessen Farbe.
		const mark = styles[ '.maincolortext' ];
		if (
			mark?.rect &&
			Math.abs( mark.rect.x - s.rect.x ) <= 2 &&
			Math.abs( mark.rect.y - s.rect.y ) <= 3
		) {
			return mark.color;
		}
	}
	if ( 'borderRadius' === prop ) {
		// Pillenform: Jeder Radius ab der halben Höhe sieht gleich aus (99px ↔ 999px).
		return Math.min( px( s[ prop ] ), s.rect.h / 2 );
	}
	return [ 'w', 'h', 'x', 'y' ].includes( prop )
		? s.rect?.[ prop ]
		: s[ prop ];
}

async function measure( page, points ) {
	return page.evaluate( ( list ) => {
		const out = {};
		for ( const [ name, , sel, props ] of list ) {
			const el = document.querySelector( sel );
			if ( ! el ) {
				continue;
			}
			const cs = getComputedStyle( el );
			const r = el.getBoundingClientRect();
			const rect = {
				w: Math.round( r.width ),
				h: Math.round( r.height ),
				x: Math.round( r.x + scrollX ),
				y: Math.round( r.y + scrollY ),
			};
			out[ name ] = {};
			if ( ! rect.w || ! rect.h ) {
				continue;
			}
			for ( const p of props ) {
				out[ name ][ p ] = p in rect ? rect[ p ] : cs[ p ];
			}
			if ( 'H1' === name ) {
				// Sichtbare Farbe: die des ersten Textes (z. B. ein farbiges <strong> in der H1).
				const walker = document.createTreeWalker(
					el,
					NodeFilter.SHOW_TEXT
				);
				let node = walker.nextNode();
				while ( node && ! node.textContent.trim() ) {
					node = walker.nextNode();
				}
				if ( node ) {
					out[ name ].color = getComputedStyle(
						node.parentElement
					).color;
				}
			}
			if ( props.includes( 'borderRadius' ) ) {
				out[ name ].borderRadius = Math.min(
					parseFloat( cs.borderRadius ),
					rect.h / 2
				);
			}
		}
		return out;
	}, points );
}

function compare( device, pageKey, ours ) {
	const rows = [];
	for ( const [ name, refSel, , props ] of POINTS ) {
		for ( const prop of props ) {
			const ref = refValue( device, pageKey, refSel, prop );
			const our = ours[ name ]?.[ prop ];
			if ( ref === null || ref === undefined || our === undefined ) {
				continue;
			}
			let ok;
			if ( isColor( prop ) ) {
				ok =
					String( ref ).replace( /\s/g, '' ) ===
					String( our ).replace( /\s/g, '' );
			} else if ( 'fontWeight' === prop ) {
				ok = String( ref ) === String( our );
			} else {
				ok = Math.abs( px( ref ) - px( our ) ) <= 2;
			}
			let accepted = ACCEPTED[ `${ name }.${ prop }` ] || '';
			// Orange auf dem Bild in `accent-strong` (#A34709) statt #EA670C: A16.
			if (
				'color' === prop &&
				/^rgb\(163, 71, 9\)$/.test( String( our ) )
			) {
				accepted = 'A16';
			}
			rows.push( { name, prop, ref, our, ok, accepted } );
		}
	}
	return rows;
}

// Bildpaar über eine kleine HTML-Seite zusammensetzen (keine Zusatzbibliothek nötig).
async function pair( browser, left, right, target, width ) {
	const data = ( f ) =>
		`data:image/${ f.endsWith( 'png' ) ? 'png' : 'jpeg' };base64,${ fs
			.readFileSync( f )
			.toString( 'base64' ) }`;
	const page = await browser.newPage( {
		viewport: { width: width * 2 + 24, height: 400 },
	} );
	await page.setContent(
		`<body style="margin:0;font:14px sans-serif;background:#fff"><div style="display:flex;gap:24px;align-items:flex-start">` +
			`<figure style="margin:0;width:${ width }px"><figcaption style="padding:4px 0">Referenz (Phase 1b)</figcaption><img style="width:100%" src="${ data( left ) }"></figure>` +
			`<figure style="margin:0;width:${ width }px"><figcaption style="padding:4px 0">Tradition (Importpaket)</figcaption><img style="width:100%" src="${ data( right ) }"></figure></div></body>`
	);
	await page.waitForLoadState( 'load' );
	await page.screenshot( {
		path: target,
		fullPage: true,
		type: 'jpeg',
		quality: 70,
	} );
	await page.close();
}

// Überlagerung (Freigabe 21 Teil): beide Aufnahmen übereinander mit „difference“ – gleiche
// Bereiche werden schwarz, Abweichungen hell.
async function overlay( browser, left, right, target, width ) {
	const data = ( f ) =>
		`data:image/${ f.endsWith( 'png' ) ? 'png' : 'jpeg' };base64,${ fs
			.readFileSync( f )
			.toString( 'base64' ) }`;
	const page = await browser.newPage( {
		viewport: { width, height: 400 },
	} );
	await page.setContent(
		`<body style="margin:0;background:#000"><div style="position:relative;width:${ width }px">` +
			`<img style="display:block;width:100%" src="${ data( left ) }">` +
			`<img style="position:absolute;inset:0;width:100%;mix-blend-mode:difference" src="${ data( right ) }"></div></body>`
	);
	await page.waitForLoadState( 'load' );
	await page.screenshot( {
		path: target,
		fullPage: true,
		type: 'jpeg',
		quality: 70,
	} );
	await page.close();
}

fs.mkdirSync( OUT, { recursive: true } );
fs.mkdirSync( DOCS, { recursive: true } );
const browser = await chromium.launch();
const results = {};
for ( const [ device, viewport ] of Object.entries( DEVICES ) ) {
	fs.mkdirSync( path.join( OUT, device ), { recursive: true } );
	const context = await browser.newContext( {
		viewport,
		locale: 'de-DE',
		reducedMotion: 'reduce',
	} );
	const page = await context.newPage();
	for ( const [ key, url ] of Object.entries( PAGES ) ) {
		const res = await page.goto( BASE + url, { waitUntil: 'networkidle' } );
		// Einmal durchscrollen, damit verzögert geladene Bilder da sind, dann zurück nach oben.
		await page.evaluate( async () => {
			for ( let y = 0; y < document.body.scrollHeight; y += 600 ) {
				window.scrollTo( 0, y );
				await new Promise( ( r ) => setTimeout( r, 80 ) );
			}
			window.scrollTo( 0, 0 );
		} );
		await page.waitForTimeout( 400 );
		const ours = await measure( page, POINTS );
		const docH = await page.evaluate(
			() => document.documentElement.scrollHeight
		);
		const view = path.join( OUT, device, `${ key }-viewport.png` );
		const full = path.join( OUT, device, `${ key }-full.png` );
		await page.screenshot( { path: view } );
		await page.screenshot( { path: full, fullPage: true } );
		const rows = compare( device, key, ours );
		results[ `${ device }|${ key }` ] = {
			status: res.status(),
			docH,
			refDocH: MEASURED[ `${ device }|${ key }` ]?.docH ?? null,
			rows,
		};
		const refView = path.join(
			REF,
			'screenshots',
			device,
			`${ key }-viewport.jpg`
		);
		const refFull = path.join(
			REF,
			'screenshots',
			device,
			`${ key }-full.jpg`
		);
		const scale = viewport.width > 800 ? 0.5 : 1;
		if ( fs.existsSync( refFull ) ) {
			await pair(
				browser,
				refFull,
				full,
				path.join( OUT, device, `${ key }-paar-ganz.jpg` ),
				Math.round( viewport.width * scale * 0.6 )
			);
		}
		if ( fs.existsSync( refView ) ) {
			const target = [ 'desktop-1440', 'phone-390' ].includes( device )
				? path.join( DOCS, `${ key }-${ viewport.width }.jpg` )
				: path.join( OUT, device, `${ key }-paar.jpg` );
			await pair(
				browser,
				refView,
				view,
				target,
				Math.round( viewport.width * scale )
			);
		}
		if ( fs.existsSync( refView ) ) {
			await overlay(
				browser,
				refView,
				view,
				path.join( OUT, device, `${ key }-ueberlagerung.jpg` ),
				viewport.width
			);
		}
		const bad = rows.filter( ( r ) => ! r.ok && ! r.accepted ).length;
		console.log(
			`${ device } ${ key }: ${ res.status() }, ${ rows.length } Messwerte, ${ bad } außerhalb der Toleranz`
		);
	}
	await context.close();
}
await browser.close();
fs.writeFileSync(
	path.join( OUT, 'messwerte.json' ),
	JSON.stringify( results, null, 1 )
);

// Bericht: je Messpunkt und Breite die Werte der Startseite, dazu alle Abweichungen aller Seiten.
const fmt = ( v ) =>
	String( v ?? '–' )
		.replace(
			/rgba?\((\d+), (\d+), (\d+)(?:, 1)?\)/g,
			( m, r, g, b ) =>
				'#' +
				[ r, g, b ]
					.map( ( n ) =>
						Number( n ).toString( 16 ).padStart( 2, '0' )
					)
					.join( '' )
					.toUpperCase()
		)
		.replace( /\|/g, '/' );
const lines = [
	'# Messwerte Tradition ↔ Referenz (erzeugt)',
	'',
	`Erzeugt mit \`tools/migration/wir-mittendrin/compare.mjs\` am ${ new Date()
		.toISOString()
		.slice(
			0,
			10
		) } gegen ${ BASE } (Importpaket, Design Tradition; emuliert, Chromium). Referenz: Messwerte der Analyse vom 27.11.2026. Toleranz ±2 px, Farben exakt; „A…“ = begründete Abweichung nach \`docs/designs/tradition.md\` §11.`,
	'',
];
for ( const device of Object.keys( DEVICES ) ) {
	lines.push(
		`## ${ device }`,
		'',
		'| Seite | Messpunkt | Eigenschaft | Referenz | Tradition | Ergebnis |',
		'| --- | --- | --- | --- | --- | --- |'
	);
	for ( const key of Object.keys( PAGES ) ) {
		const r = results[ `${ device }|${ key }` ];
		for ( const row of r.rows ) {
			if ( 'startseite' !== key && row.ok ) {
				continue;
			}
			let result = row.ok ? 'ok' : '**abweichend**';
			if ( ! row.ok && row.accepted ) {
				result = `${ row.accepted } (begründet)`;
			}
			lines.push(
				`| ${ key } | ${ row.name } | ${ row.prop } | ${ fmt( row.ref ) } | ${ fmt( row.our ) } | ${ result } |`
			);
		}
		lines.push(
			`| ${ key } | Seitenhöhe | – | ${ r.refDocH ?? '–' } | ${ r.docH } | Info |`
		);
	}
	lines.push( '' );
}
fs.writeFileSync( path.join( DOCS, 'messwerte.md' ), lines.join( '\n' ) );
const total = Object.values( results ).reduce(
	( n, r ) => n + r.rows.filter( ( x ) => ! x.ok && ! x.accepted ).length,
	0
);
console.log(
	`Fertig: ${ total } Abweichungen außerhalb der Toleranz (ohne A1–A19). Bericht: docs/designs/abnahme/tradition-vergleich/messwerte.md`
);

/*
 * Strenger Modus für die CI (T-VIS-TRAD-COMPARE, Freigabe 21 Teil): scheitert bei jeder
 * Abweichung, die weder begründet (A1–A19) noch als bekannt offen geführt ist
 * (`bekannte-abweichungen.json`, seit Phase 7 im Messprotokoll). `--bekannte-schreiben`
 * schreibt die Liste neu – nur nach Durchsicht.
 */
const KNOWN_FILE = path.join(
	ROOT,
	'docs/designs/abnahme/tradition-vergleich',
	DEMO ? 'bekannte-abweichungen-demo.json' : 'bekannte-abweichungen.json'
);
const open = [];
for ( const [ id, r ] of Object.entries( results ) ) {
	for ( const row of r.rows.filter( ( x ) => ! x.ok && ! x.accepted ) ) {
		open.push( `${ id }|${ row.name }|${ row.prop }` );
	}
}
open.sort();
if ( process.argv.includes( '--bekannte-schreiben' ) ) {
	fs.writeFileSync( KNOWN_FILE, JSON.stringify( open, null, '\t' ) + '\n' );
	console.log( `${ open.length } bekannte Abweichungen geschrieben.` );
} else if ( process.argv.includes( '--streng' ) ) {
	const known = new Set(
		fs.existsSync( KNOWN_FILE )
			? JSON.parse( fs.readFileSync( KNOWN_FILE, 'utf8' ) )
			: []
	);
	const fresh = open.filter( ( k ) => ! known.has( k ) );
	const fixed = [ ...known ].filter( ( k ) => ! open.includes( k ) );
	if ( fixed.length ) {
		console.log(
			`Nicht mehr abweichend (Liste kann gekürzt werden):\n  ${ fixed.join( '\n  ' ) }`
		);
	}
	if ( fresh.length ) {
		console.error(
			`✗ ${ fresh.length } neue Abweichungen außerhalb der Toleranz:\n  ${ fresh.join( '\n  ' ) }`
		);
		process.exit( 1 );
	}
	console.log(
		`✓ Keine neuen Abweichungen (${ open.length } bekannte offen, siehe bekannte-abweichungen.json).`
	);
}
