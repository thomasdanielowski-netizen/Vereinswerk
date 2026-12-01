#!/usr/bin/env node
/**
 * Lighthouse-Messung der Demo-Webseiten (Phase 8-3, T-PERF-LIGHTHOUSE, Freigabe 19).
 *
 * Ablauf je Design: Demo-Set über die REST-Schnittstelle importieren (mit Designwechsel),
 * Startseite, Projektliste, ein Beitrag und die Kontaktseite mobil und am Computer messen, danach
 * das Set wieder entfernen. Gemessen wird mit dem Chromium von Playwright und der Node-
 * Schnittstelle von Lighthouse: lokal bzw. in der eigenen CI, ohne Upload und ohne fremden
 * Dienst. Die Seiten werden ohne Anmeldung aufgerufen.
 *
 * Budgets (Entwicklungsplan §16, A32): Performance ≥ 90, LCP < 2,5 s, CLS < 0,1, JS < 30 kB
 * (übertragen, gzip) auf Seiten ohne interaktive Blöcke, CSS < 35 kB (übertragen, gzip).
 * Gilt mobil (Lighthouse-Standard: emuliertes Mittelklasse-Smartphone, simulierte Drosselung)
 * und am Computer; der Score mit 2 Punkten Toleranz (Freigabe 20). Exit-Code 1 bei Verstoß.
 *
 * Aufruf: WP_BASE_URL=http://localhost:8889 node tools/perf/lighthouse.mjs [--sets=a,b] [--no-fail]
 * Ergebnis: test-results/perf/ (HTML-Berichte, summary.json, summary.md)
 *
 * Test-IDs (Testkatalog): T-PERF-BUDGET-ASSETS.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createRequire } from 'node:module';
import * as chromeLauncher from 'chrome-launcher';
import lighthouse from 'lighthouse';
import desktopConfig from 'lighthouse/core/config/desktop-config.js';

const require = createRequire( import.meta.url );
const { request, chromium } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );

const ROOT = path.resolve(
	path.dirname( new URL( import.meta.url ).pathname ),
	'../..'
);
const BASE = process.env.WP_BASE_URL || 'http://localhost:8889';
const OUT = path.join( ROOT, 'test-results/perf' );
const arg = ( name ) =>
	process.argv
		.find( ( a ) => a.startsWith( `--${ name }=` ) )
		?.split( '=' )[ 1 ];
const SETS = (
	arg( 'sets' ) || 'gemeinschaft,lebensfreude,klarheit,tradition'
).split( ',' );
const FAIL = ! process.argv.includes( '--no-fail' );

/**
 * Budgets für jede Messung (mobil und Computer). Seiten mit interaktiven Blöcken (Slider,
 * Formular) haben kein JS-Budget. Der Score schwankt zwischen Läufen um 1–2 Punkte; er gilt mit
 * einer Toleranz von 2 Punkten (Freigabe 20). LCP, CLS, JS, CSS und fremde Hosts gelten ohne
 * Toleranz.
 */
const SCORE_TOLERANCE = 2;
const BUDGET = {
	score: 90,
	lcp: 2500,
	cls: 0.1,
	js: 30 * 1024,
	css: 35 * 1024,
};
const INTERACTIVE = new Set( [ 'kontakt' ] );

async function rest() {
	const context = await request.newContext( { baseURL: BASE } );
	const utils = new RequestUtils( context, {
		storageStatePath: path.join(
			ROOT,
			'test-results/storage-states/admin-perf.json'
		),
	} );
	await utils.setupRest();
	return { context, utils };
}

async function removeSet( utils, set ) {
	const { sets } = await utils.rest( { path: '/wir-mittendrin/v1/demo' } );
	if ( sets.find( ( s ) => s.id === set )?.installed ) {
		await utils.rest( {
			path: `/wir-mittendrin/v1/demo/${ set }/remove`,
			method: 'POST',
		} );
	}
	// Wie im Demo-Test: Entfernte Seiten liegen im Papierkorb und halten ihre Medien fest.
	for ( const base of [
		'pages',
		'posts',
		'vw_project',
		'vw_event',
		'vw_person',
		'vw_partner',
	] ) {
		const trashed = await utils.rest( {
			path: `/wp/v2/${ base }`,
			params: { status: 'trash', per_page: 100, _fields: 'id' },
		} );
		for ( const item of trashed ) {
			await utils.rest( {
				path: `/wp/v2/${ base }/${ item.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	}
	await utils.rest( {
		path: `/wir-mittendrin/v1/demo/${ set }/remove-media`,
		method: 'POST',
		data: { confirm: true },
	} );
}

async function firstLink( utils, base ) {
	const list = await utils.rest( {
		path: `/wp/v2/${ base }`,
		params: { per_page: 1, _fields: 'link' },
	} );
	return list[ 0 ]
		? new URL( list[ 0 ].link ).pathname + new URL( list[ 0 ].link ).search
		: null;
}

/**
 * Übertragene Bytes je Ressourcentyp aus dem Lighthouse-Ergebnis.
 *
 * @param {Object} lhr  Lighthouse-Ergebnis.
 * @param {string} type Ressourcentyp (script, stylesheet, font, image, total).
 */
function bytes( lhr, type ) {
	const items = lhr.audits[ 'resource-summary' ]?.details?.items || [];
	return items.find( ( i ) => i.resourceType === type )?.transferSize ?? 0;
}

async function measure( port, url, form ) {
	const flags = {
		port,
		output: [ 'html', 'json' ],
		logLevel: 'error',
		onlyCategories: [ 'performance' ],
	};
	const result = await lighthouse(
		url,
		flags,
		'desktop' === form ? desktopConfig : undefined
	);
	const { lhr } = result;
	return {
		report: result.report,
		score: Math.round( ( lhr.categories.performance.score ?? 0 ) * 100 ),
		lcp: Math.round(
			lhr.audits[ 'largest-contentful-paint' ].numericValue
		),
		cls: Number(
			lhr.audits[ 'cumulative-layout-shift' ].numericValue.toFixed( 3 )
		),
		tbt: Math.round( lhr.audits[ 'total-blocking-time' ].numericValue ),
		js: bytes( lhr, 'script' ),
		css: bytes( lhr, 'stylesheet' ),
		fonts: bytes( lhr, 'font' ),
		total: bytes( lhr, 'total' ),
		fontFiles:
			lhr.audits[ 'resource-summary' ]?.details?.items?.find(
				( i ) => i.resourceType === 'font'
			)?.requestCount ?? 0,
		thirdParty: (
			lhr.audits[ 'network-requests' ]?.details?.items || []
		).filter(
			( r ) =>
				! new URL( r.url ).hostname.match(
					/^(localhost|127\.0\.0\.1)$/
				) && ! r.url.startsWith( 'data:' )
		).length,
	};
}

function violations( row ) {
	const out = [];
	if ( row.score < BUDGET.score - SCORE_TOLERANCE ) {
		out.push(
			`Performance ${ row.score } < ${ BUDGET.score } (Toleranz ${ SCORE_TOLERANCE })`
		);
	}
	if ( row.lcp >= BUDGET.lcp ) {
		out.push( `LCP ${ row.lcp } ms ≥ ${ BUDGET.lcp } ms` );
	}
	if ( row.cls >= BUDGET.cls ) {
		out.push( `CLS ${ row.cls } ≥ ${ BUDGET.cls }` );
	}
	if ( ! INTERACTIVE.has( row.page ) && row.js >= BUDGET.js ) {
		out.push( `JS ${ kb( row.js ) } ≥ 30 kB` );
	}
	if ( row.css >= BUDGET.css ) {
		out.push( `CSS ${ kb( row.css ) } ≥ 35 kB` );
	}
	if ( row.thirdParty > 0 ) {
		out.push( `${ row.thirdParty } Anfragen an fremde Hosts` );
	}
	return out;
}

const kb = ( n ) => `${ ( n / 1024 ).toFixed( 1 ) } kB`;

fs.mkdirSync( OUT, { recursive: true } );
const { context, utils } = await rest();
const chrome = await chromeLauncher.launch( {
	chromePath: chromium.executablePath(),
	chromeFlags: [ '--headless=new', '--no-sandbox', '--disable-gpu' ],
} );
const rows = [];
try {
	for ( const set of SETS ) {
		for ( const other of SETS ) {
			await removeSet( utils, other );
		}
		await utils.rest( {
			path: `/wir-mittendrin/v1/demo/${ set }`,
			method: 'POST',
			data: { design: true },
		} );
		const pages = [
			[ 'start', '/' ],
			[ 'projekte', '/?pagename=projekte' ],
			[ 'beitrag', await firstLink( utils, 'posts' ) ],
			[ 'kontakt', '/?pagename=kontakt' ],
		];
		try {
			for ( const [ page, rel ] of pages ) {
				for ( const form of [ 'mobil', 'desktop' ] ) {
					// Einmal vorab aufrufen: Der erste Aufruf füllt Caches von WordPress und PHP.
					await fetch( new URL( rel, BASE ) ).catch( () => {} );
					const m = await measure(
						chrome.port,
						new URL( rel, BASE ).href,
						form
					);
					const name = `${ set }-${ page }-${ form }`;
					fs.writeFileSync(
						path.join( OUT, `${ name }.html` ),
						m.report[ 0 ]
					);
					delete m.report;
					const row = { set, page, form, url: rel, ...m };
					row.violations = violations( row );
					rows.push( row );
					console.log(
						`${ name }: ${ row.score } · LCP ${ row.lcp } ms · CLS ${ row.cls } · JS ${ kb( row.js ) } · CSS ${ kb(
							row.css
						) }${ row.violations.length ? ` ✗ ${ row.violations.join( '; ' ) }` : '' }`
					);
				}
			}
		} finally {
			await removeSet( utils, set );
		}
	}
} finally {
	await chrome.kill();
	await utils
		.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} )
		.catch( () => {} );
	await context.dispose();
}

fs.writeFileSync(
	path.join( OUT, 'summary.json' ),
	JSON.stringify( rows, null, '\t' )
);
const md = [
	'| Design | Seite | Form | Score | LCP (ms) | CLS | TBT (ms) | JS | CSS | Schriften (Dateien) | gesamt | Budget |',
	'|---|---|---|---|---|---|---|---|---|---|---|---|',
	...rows.map(
		( r ) =>
			`| ${ r.set } | ${ r.page } | ${ r.form } | ${ r.score } | ${ r.lcp } | ${ r.cls } | ${ r.tbt } | ${ kb( r.js ) } | ${ kb(
				r.css
			) } | ${ kb( r.fonts ) } (${ r.fontFiles }) | ${ kb( r.total ) } | ${ r.violations.length ? r.violations.join( '; ' ) : 'ok' } |`
	),
];
fs.writeFileSync( path.join( OUT, 'summary.md' ), md.join( '\n' ) + '\n' );
const failed = rows.filter( ( r ) => r.violations.length );
console.log(
	`\n${ rows.length } Messungen, ${ failed.length } außerhalb des Budgets. Bericht: ${ path.relative( ROOT, OUT ) }/`
);
if ( FAIL && failed.length ) {
	process.exit( 1 );
}
