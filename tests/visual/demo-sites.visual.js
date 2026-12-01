/**
 * T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION
 * (Phase 7, ADR-023, Q6.01–06):
 * Abnahme an vollständigen Demo-Webseiten statt an Einzelkomponenten.
 *
 * Je Demo-Set: importieren (Design wird mitgewechselt), 19 Seitentypen (ADR-023: Start, Über uns,
 * Projekte und Projekt, Aktuelles und Beitrag, Termine und Termin, Team, Partner, Spenden,
 * Mitmachen, Kontakt, Galerie, FAQ, Downloads, Impressum, Suche, 404) in 1440/1024/768/390 px:
 * Status, kein horizontaler Überlauf, keine fremden Hosts, keine kaputten Bilder; in 1440 und
 * 390 px axe ohne schwere Verstöße, genau eine H1. Ganzseiten-Aufnahmen aller Breiten unter
 * test-results/visual/demo/ (CI-Artefakt „demo-ganzseiten“), Pixelvergleich des ersten
 * Bildschirms bei 1440 und 390 px (Datumsangaben abgedeckt, Kalender auf festen Monat).
 * Danach wird die Demo entfernt (Papierkorb, dann Bilder mit Bestätigung) und auf Reste geprüft.
 *
 * Läuft auf einer frischen Installation (eigene Konfiguration `demo.config.js`): Die Demo legt
 * nie etwas über vorhandene Seiten an, die Bewertungsseite der übrigen visuellen Tests nutzt
 * aber dieselben Adressen.
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { test, expect, request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// WM_DEMO_SETS=lebensfreude wählt einzelne Sets (Untersuchung T-1, Paket 8-1).
const SETS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ].filter(
	( set ) =>
		! process.env.WM_DEMO_SETS ||
		process.env.WM_DEMO_SETS.split( ',' ).includes( set )
);
// WM_DEMO_TIMING=1 protokolliert die Dauer jedes begrenzten Schritts.
const TIMING = '1' === process.env.WM_DEMO_TIMING;
const WIDTHS = [ 1440, 1024, 768, 390 ];
const CHECK_WIDTHS = [ 1440, 390 ];
const SHOTS = path.join( __dirname, '../../test-results/visual/demo' );
const DEMO = path.join( __dirname, '../../plugins/wir-mittendrin-core/demo' );
const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];
// Seitentypen aus den Seiten des Sets (Adresse = Slug); Einzelseiten kommen aus der REST-API.
const PAGES = [
	'ueber-uns',
	'projekte',
	'aktuelles',
	'termine',
	'vorstand',
	'partner',
	'spenden',
	'mitmachen',
	'kontakt',
	'galerie',
	'faq',
	'downloads',
	'impressum',
];

async function rest() {
	const context = await request.newContext( {
		baseURL: process.env.WP_BASE_URL,
	} );
	const utils = new RequestUtils( context, {
		storageStatePath: process.env.STORAGE_STATE_PATH,
	} );
	await utils.setupRest();
	return { context, utils };
}

/**
 * Erste Adresse eines Inhaltstyps (nur Demo-Inhalte gibt es auf der frischen Installation).
 *
 * @param {RequestUtils} utils REST-Hilfe.
 * @param {string}       base  REST-Basis, z. B. „posts“.
 */
async function firstLink( utils, base ) {
	const list = await utils.rest( {
		path: `/wp/v2/${ base }`,
		params: { per_page: 1, _fields: 'link' },
	} );
	return list[ 0 ]
		? new URL( list[ 0 ].link ).pathname + new URL( list[ 0 ].link ).search
		: null;
}

function headings( page ) {
	return page.evaluate( () => {
		const list = [
			...document.querySelectorAll( 'main :is(h1,h2,h3,h4,h5,h6)' ),
		].filter( ( h ) => h.getClientRects().length > 0 );
		let last = 0;
		const skips = [];
		for ( const h of list ) {
			const level = Number( h.tagName[ 1 ] );
			if ( last && level > last + 1 ) {
				skips.push(
					`${ h.tagName }: ${ h.textContent.trim().slice( 0, 40 ) }`
				);
			}
			last = level;
		}
		return { h1: list.filter( ( h ) => h.tagName === 'H1' ).length, skips };
	} );
}

/**
 * Demo entfernen (Papierkorb, dann Bilder mit Bestätigung) und den Papierkorb leeren, damit das
 * nächste Set dieselben Adressen bekommt. `strict`: Vorschau und Ergebnis prüfen.
 *
 * @param {RequestUtils} utils  REST-Hilfe.
 * @param {string}       set    Set.
 * @param {boolean}      strict Prüfen.
 */
async function removeSet( utils, set, strict ) {
	const status = async () =>
		( await utils.rest( { path: '/wir-mittendrin/v1/demo' } ) ).sets.find(
			( s ) => s.id === set
		);
	if ( ( await status() ).installed ) {
		const preview = await utils.rest( {
			path: `/wir-mittendrin/v1/demo/${ set }/removal`,
		} );
		if ( strict ) {
			// Nichts wurde verändert oder anderweitig verwendet.
			expect( preview.kept, `${ set }: bleibt stehen` ).toEqual( [] );
		}
		await utils.rest( {
			path: `/wir-mittendrin/v1/demo/${ set }/remove`,
			method: 'POST',
		} );
	}
	await utils.rest( {
		path: `/wir-mittendrin/v1/demo/${ set }/remove-media`,
		method: 'POST',
		data: { confirm: true },
	} );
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
	if ( strict ) {
		const entry = await status();
		expect( entry.installed, `${ set }: Demo noch vorhanden` ).toBe(
			false
		);
		expect( entry.count, `${ set }: Reste` ).toBe( 0 );
	}
}

/**
 * Demo importieren und die Seitentypen ermitteln.
 *
 * @param {RequestUtils} utils REST-Hilfe.
 * @param {string}       set   Set.
 */
/**
 * Nachbesserungen nach Freigabe 15: Tradition-Menü mit 5 Punkten (wie die Referenz), Beitrags-
 * tabelle auf Smartphones als Karten, keine Trennung kurzer Wörter in Überschriften.
 *
 * @param {Object} page  Seite.
 * @param {string} set   Demo-Set.
 * @param {string} key   Seitentyp.
 * @param {number} width Breite.
 * @param {string} where Beschriftung.
 */
async function nachbesserungen( page, set, key, width, where ) {
	if ( 'tradition' === set && 'start' === key && 1440 === width ) {
		const nav = await page.evaluate( () => {
			const items = document.querySelectorAll(
				'.vw-site-header .wp-block-navigation__container > .wp-block-navigation-item'
			);
			const button = document.querySelector(
				'.vw-site-header .wp-block-navigation__responsive-container-open'
			);
			return {
				items: items.length,
				button: !! button && button.offsetParent !== null,
			};
		} );
		expect.soft( nav, `Menü ${ where }` ).toEqual( {
			items: 5,
			button: false,
		} );
	}
	if ( 'tradition' === set && 'start' === key && 390 === width ) {
		const split = await page.evaluate( () => {
			const h1 = document.querySelector( 'h1' );
			const walker = document.createTreeWalker(
				h1,
				window.NodeFilter.SHOW_TEXT
			);
			let node;
			while ( ( node = walker.nextNode() ) ) {
				const i = node.data.indexOf( 'außen' );
				if ( i >= 0 ) {
					const top = ( k ) => {
						const r = document.createRange();
						r.setStart( node, k );
						r.setEnd( node, k + 1 );
						return Math.round( r.getBoundingClientRect().top );
					};
					return top( i ) !== top( i + 4 );
				}
			}
			return null;
		} );
		expect.soft( split, `„außen“ in der H1 ${ where }` ).toBe( false );
	}
	if ( 'mitmachen' === key && 390 === width ) {
		const cards = await page.evaluate( () => {
			const table = document.querySelector(
				'.wp-block-table.is-style-karten-mobil'
			);
			if ( ! table ) {
				return null;
			}
			const cell = table.querySelector( 'tbody td' );
			return {
				label: cell?.dataset.label || '',
				row: window.getComputedStyle(
					table.querySelector( 'tbody tr' )
				).display,
				scroll: table.scrollWidth > table.clientWidth + 1,
			};
		} );
		expect
			.soft( cards?.label, `Tabelle als Karten ${ where }` )
			.toBeTruthy();
		expect.soft( cards?.row, `Zeile als Karte ${ where }` ).toBe( 'block' );
		expect.soft( cards?.scroll, `kein Scrollen ${ where }` ).toBe( false );
	}
}

async function importSet( utils, set ) {
	const res = await utils.rest( {
		path: `/wir-mittendrin/v1/demo/${ set }`,
		method: 'POST',
	} );
	expect( res.set ).toBe( set );
	// Auf der frischen Installation darf keine Seite übersprungen werden.
	expect( res.notes, 'Hinweise beim Import' ).toEqual( [] );
	const manifest = JSON.parse(
		fs.readFileSync( path.join( DEMO, set, 'manifest.json' ), 'utf8' )
	);
	const slugs = manifest.pages.map( ( p ) => p.slug );
	const targets = [ { key: 'start', url: '/' } ];
	for ( const slug of PAGES.filter( ( s ) => slugs.includes( s ) ) ) {
		targets.push( { key: slug, url: `/?pagename=${ slug }` } );
	}
	for ( const [ key, base ] of [
		[ 'projekt', 'vw_project' ],
		[ 'termin', 'vw_event' ],
		[ 'beitrag', 'posts' ],
	] ) {
		const url = await firstLink( utils, base );
		expect( url, `Einzelseite ${ key }` ).not.toBeNull();
		targets.push( { key, url } );
	}
	// Nach Titel sortiert: Die Demo-Seiten entstehen in derselben Sekunde, bei gleicher Relevanz
	// wäre die Reihenfolge der Treffer sonst zufällig (CI-Lauf 46283186510).
	targets.push( { key: 'suche', url: '/?s=Fest&orderby=title&order=ASC' } );
	targets.push( { key: '404', url: '/gibt-es-nicht-wm-404/' } );
	return targets;
}

/**
 * Seite aufrufen, höchstens 90 s je Versuch, ein zweiter Versuch nach einer Zeitüberschreitung.
 * Ohne Grenze blieb der Test einmal 20 Minuten an einem einzelnen Aufruf hängen, der nie
 * antwortete (CI-Lauf 46424584418, Lebensfreude, Downloads bei 768 px); alle übrigen Aufrufe
 * desselben Laufs dauerten Sekunden. Ein zweiter Fehlschlag bricht den Test wie bisher ab.
 *
 * @param {import('@playwright/test').Page} page Seite.
 * @param {string}                          url  Adresse.
 */
async function open( page, url ) {
	try {
		return await page.goto( url, {
			waitUntil: 'networkidle',
			timeout: 90_000,
		} );
	} catch ( error ) {
		if ( 'TimeoutError' !== error?.name ) {
			throw error;
		}
		console.warn( `Zeitüberschreitung, zweiter Versuch: ${ url }` );
		return page.goto( url, { waitUntil: 'networkidle', timeout: 90_000 } );
	}
}

/** Anfragen der aktuellen Seite ohne Antwort (für die Meldung von `within`). */
const pending = new Set();

/**
 * Einen Schritt höchstens `ms` Millisekunden abwarten. Bleibt er hängen, scheitert der Test mit
 * dem Namen des Schritts statt nach 20 Minuten ohne Hinweis (Läufe 46424584418, 46429641741).
 *
 * @param {string}           label Schritt.
 * @param {Promise<unknown>} work  Ablauf.
 * @param {number}           ms    Grenze.
 */
function within( label, work, ms = 60_000 ) {
	let timer;
	const start = Date.now();
	if ( TIMING ) {
		Promise.resolve( work )
			.catch( () => {} )
			.then( () =>
				console.log( `Dauer ${ Date.now() - start } ms: ${ label }` )
			);
	}
	return Promise.race( [
		work,
		new Promise( ( resolve, reject ) => {
			timer = setTimeout(
				() =>
					reject(
						new Error(
							`Hängt: ${ label } (${ ms } ms); offene Anfragen: ${
								[ ...pending ].join( ', ' ) || 'keine'
							}`
						)
					),
				ms
			);
		} ),
	] ).finally( () => clearTimeout( timer ) );
}

for ( const set of SETS ) {
	test( `Demo-Webseite ${ set } (T-VIS-SITE-${ set.toUpperCase() })`, async ( {
		browser,
	} ) => {
		test.setTimeout( 1_200_000 );
		const { context: api, utils } = await rest();
		// Reste abgebrochener Läufe zuerst entfernen (alle Sets, sie können aufeinander verweisen).
		for ( const other of SETS ) {
			await removeSet( utils, other, false );
		}
		const sample = async () =>
			(
				await utils.rest( {
					path: '/wp/v2/posts',
					params: { slug: 'hello-world', status: 'any' },
				} )
			)[ 0 ]?.status;
		const sampleBefore = await sample();
		const targets = await importSet( utils, set );
		// Freigabe 15: der unveränderte Beispielbeitrag steht nicht zwischen den Demo-Beiträgen.
		if ( 'publish' === sampleBefore ) {
			expect
				.soft( await sample(), `${ set }: „Hello world!“` )
				.toBe( 'draft' );
		}
		try {
			fs.mkdirSync( SHOTS, { recursive: true } );
			// Diagnose T-1: WM_DEMO_KEYS=projekte,spenden beschränkt die Seitentypen.
			const keys = ( process.env.WM_DEMO_KEYS || '' )
				.split( ',' )
				.filter( Boolean );
			for ( const target of targets.filter(
				( t ) => ! keys.length || keys.includes( t.key )
			) ) {
				for ( const width of WIDTHS ) {
					// T-1 (Paket 8-1): Selten blockiert der Renderer von Chromium beim Scrollen
					// dauerhaft (Haupt-Thread wartet, alle übrigen Threads untätig; nur Lebensfreude,
					// lokal 6 von 49 Läufen). Dann wird die Seite einmal in einem frischen Kontext
					// vollständig neu geprüft; ein zweiter Hänger lässt den Test scheitern.
					const hung = [];
					const check = async ( attempt ) => {
						const context = await browser.newContext( {
							viewport: { width, height: 900 },
							deviceScaleFactor: 1,
							locale: 'de-DE',
							reducedMotion: 'reduce',
						} );
						hung.push( context );
						const page = await context.newPage();
						let cdp = null;
						const paused = [];
						if ( TIMING ) {
							// Diagnose T-1: Debugger bereit, um ein blockiertes Skript anzuhalten (Aufrufstapel).
							cdp = await context.newCDPSession( page );
							cdp.on( 'Debugger.paused', ( e ) =>
								paused.push(
									e.callFrames
										.slice( 0, 12 )
										.map(
											( f ) =>
												`${ f.functionName || '(anonym)' } ${ f.url.replace( /^.*\/wp-content\//, '' ) }:${ f.location.lineNumber + 1 }:${ f.location.columnNumber + 1 }`
										)
										.join( ' <- ' )
								)
							);
							await cdp.send( 'Debugger.enable' );
						}
						if ( TIMING ) {
							// Diagnose T-1 (Paket 8-1): Dialoge, Abstürze, Skriptfehler, Navigation.
							const tag = `${ set } ${ target.key } ${ width }px`;
							page.on( 'dialog', ( d ) => {
								console.log(
									`Diagnose ${ tag }: Dialog ${ d.type() } ${ d.message() }`
								);
								d.dismiss().catch( () => {} );
							} );
							page.on( 'crash', () =>
								console.log(
									`Diagnose ${ tag }: Renderer abgestürzt`
								)
							);
							page.on( 'pageerror', ( e ) =>
								console.log(
									`Diagnose ${ tag }: Skriptfehler ${ e.message }`
								)
							);
							page.on( 'framenavigated', ( f ) => {
								if ( f === page.mainFrame() ) {
									console.log(
										`Diagnose ${ tag }: navigiert ${ f.url() }`
									);
								}
							} );
						}
						const external = [];
						pending.clear();
						page.on( 'request', ( req ) =>
							pending.add( req.url() )
						);
						page.on( 'requestfinished', ( req ) =>
							pending.delete( req.url() )
						);
						page.on( 'requestfailed', ( req ) =>
							pending.delete( req.url() )
						);
						page.on( 'request', ( req ) => {
							const url = new URL( req.url() );
							if (
								! [ 'localhost', '127.0.0.1' ].includes(
									url.hostname
								) &&
								! url.protocol.startsWith( 'data' )
							) {
								external.push( req.url() );
							}
						} );
						// Fester Kalendermonat nur auf den Terminseiten: Mit einem Parameter in der Adresse
						// zeigt WordPress auf „/“ die Beitragsübersicht statt der Startseite.
						const sep = target.url.includes( '?' ) ? '&' : '?';
						const url = [ 'termine', 'termin' ].includes(
							target.key
						)
							? `${ target.url }${ sep }wm-month=2030-06`
							: target.url;
						const res = await open( page, url );
						const where = `${ set } ${ target.key } ${ width }px`;
						if ( 'start' === target.key ) {
							// Die Startseite der Demo, nicht die Beitragsübersicht.
							expect
								.soft(
									await page.evaluate(
										() =>
											document.body.classList.contains(
												'home'
											) &&
											document.body.classList.contains(
												'page'
											)
									),
									`statische Startseite ${ where }`
								)
								.toBe( true );
						}
						expect
							.soft( res.status(), `Status ${ where }` )
							.toBe( '404' === target.key ? 404 : 200 );
						await page.addStyleTag( {
							content:
								'*,*::before,*::after{transition:none!important;animation:none!important}',
						} );
						// Verzögert geladene Bilder laden, dann zurück nach oben.
						await within(
							`Scrollen ${ where }`,
							page
								.evaluate( async () => {
									// Messwerte für die Untersuchung T-1 (Paket 8-1).
									const start = document.body.scrollHeight;
									let steps = 0;
									let gap = 0;
									for (
										let y = 0;
										y < document.body.scrollHeight;
										y += 700
									) {
										window.scrollTo( 0, y );
										const before = performance.now();
										await new Promise( ( r ) =>
											setTimeout( r, 30 )
										);
										gap = Math.max(
											gap,
											performance.now() - before
										);
										steps++;
									}
									window.scrollTo( 0, 0 );
									return {
										steps,
										start,
										end: document.body.scrollHeight,
										gap: Math.round( gap ),
										hidden: document.hidden,
									};
								} )
								.then( ( m ) => {
									if ( TIMING ) {
										console.log(
											`Scrollmessung ${ where }: ${ JSON.stringify( m ) }`
										);
									}
								} )
						).catch( async ( error ) => {
							if ( TIMING ) {
								const ping = await Promise.race( [
									page
										.evaluate( () => document.readyState )
										.then( ( s ) => `antwortet (${ s })` ),
									new Promise( ( r ) =>
										setTimeout(
											() => r( 'antwortet nicht' ),
											5000
										)
									),
								] ).catch( ( e ) => `Fehler ${ e.message }` );
								const shot = await page
									.screenshot( {
										timeout: 10_000,
										path: path.join(
											SHOTS,
											`haenger-${ set }-${ target.key }-${ width }.png`
										),
									} )
									.then( () => 'Aufnahme ok' )
									.catch(
										( e ) =>
											`keine Aufnahme: ${ e.message.split( '\n' )[ 0 ] }`
									);
								const stack = await Promise.race( [
									cdp
										.send( 'Debugger.pause' )
										.then(
											() =>
												new Promise( ( r ) =>
													setTimeout( r, 3000 )
												)
										)
										.then( () =>
											paused.length
												? `Stapel: ${ paused[ 0 ] }`
												: 'angehalten, kein Stapel'
										),
									new Promise( ( r ) =>
										setTimeout(
											() =>
												r(
													'Anhalten ohne Antwort (kein Skript aktiv?)'
												),
											8000
										)
									),
								] ).catch(
									( e ) => `Anhalten: ${ e.message }`
								);
								console.log(
									`Diagnose ${ where }: Seite ${ ping }; ${ shot }; ${ stack }; Adresse ${ page.url() }`
								);
								try {
									console.log(
										require( 'node:child_process' ).execFileSync(
											path.join(
												__dirname,
												'../../tools/demo/renderer-zustand.sh'
											),
											{
												encoding: 'utf8',
												timeout: 180_000,
											}
										)
									);
								} catch ( e ) {
									console.log(
										`Rendererzustand: ${ e.message }`
									);
								}
							}
							throw error;
						} );
						// Bilder mit loading="lazy" (Demo-Bilder mit Bild-ID, Phase 8-3) vor der
						// Aufnahme vollständig laden – sonst fehlen sie im Bild (Lauf 46490403154).
						await within(
							`Bilder ${ where }`,
							page.evaluate( async () => {
								for ( const img of document.querySelectorAll(
									'img[loading="lazy"]'
								) ) {
									img.loading = 'eager';
								}
								await Promise.all(
									[ ...document.images ].map( ( img ) =>
										img.complete
											? img.decode().catch( () => {} )
											: new Promise( ( resolve ) => {
													img.addEventListener(
														'load',
														resolve,
														{
															once: true,
														}
													);
													img.addEventListener(
														'error',
														resolve,
														{
															once: true,
														}
													);
												} )
									)
								);
							} )
						);
						await within(
							`Schriften ${ where }`,
							page.evaluate( () => document.fonts.ready )
						);
						expect
							.soft( external, `fremde Hosts ${ where }` )
							.toEqual( [] );
						const overflow = await page.evaluate(
							() =>
								document.documentElement.scrollWidth -
								window.innerWidth
						);
						expect
							.soft( overflow, `Überlauf ${ where }` )
							.toBe( 0 );
						await within(
							`Nachbesserungen ${ where }`,
							nachbesserungen(
								page,
								set,
								target.key,
								width,
								where
							)
						);
						const broken = await page.evaluate( () =>
							[ ...document.images ]
								.filter(
									( i ) =>
										i.getAttribute( 'src' ) &&
										i.complete &&
										i.naturalWidth === 0
								)
								.map( ( i ) => i.getAttribute( 'src' ) )
						);
						expect
							.soft( broken, `kaputte Bilder ${ where }` )
							.toEqual( [] );
						if ( CHECK_WIDTHS.includes( width ) ) {
							const axe = await within(
								`axe ${ where }`,
								new AxeBuilder( { page } )
									.withTags( TAGS )
									.analyze()
							);
							const severe = axe.violations
								.filter( ( v ) =>
									[ 'serious', 'critical' ].includes(
										v.impact
									)
								)
								.map(
									( v ) => `${ v.id }: ${ v.nodes.length }×`
								);
							expect
								.soft( severe, `axe ${ where }` )
								.toEqual( [] );
							const h = await headings( page );
							expect
								.soft( h.h1, `genau eine H1 ${ where }` )
								.toBe( 1 );
							expect
								.soft(
									h.skips,
									`Überschriftenebenen ${ where }`
								)
								.toEqual( [] );
							await expect
								.soft( page )
								.toHaveScreenshot(
									`demo-${ set }-${ target.key }-${ width }.png`,
									{
										// Datumsangaben hängen vom Tag des Imports ab.
										mask: [
											page.locator(
												'time, .wp-block-post-date, .wm-calendar'
											),
										],
									}
								);
						}
						await page.screenshot( {
							timeout: 60_000,
							path: path.join(
								SHOTS,
								`${ set }-${ target.key }-${ width }.jpg`
							),
							type: 'jpeg',
							quality: 60,
							fullPage: true,
						} );
						// Letzter Schritt ohne eigene Grenze (Hänger im Lauf 46510198804 nach dem
						// Bildvergleich der Galerie, 8-1).
						await within( `Schließen ${ where }`, context.close() );
						return attempt;
					};
					try {
						await check( 1 );
					} catch ( error ) {
						// Blockierter Renderer: eigene Zeitgrenze („Hängt:“) oder Zeitüberschreitung von
						// Playwright (z. B. bei der Ganzseiten-Aufnahme, CI-Lauf 46712486233).
						const blocked =
							String( error?.message ).startsWith( 'Hängt:' ) ||
							'TimeoutError' === error?.name;
						if ( ! blocked ) {
							throw error;
						}
						console.warn(
							`Renderer blockiert, zweiter Versuch in neuem Kontext: ${ error.message }`
						);
						// Den blockierten Kontext im Hintergrund schließen (wartet sonst ebenfalls).
						hung.forEach( ( c ) => c.close().catch( () => {} ) );
						await check( 2 );
					}
				}
			}
		} finally {
			// Immer entfernen – auch wenn eine Seite nicht bestanden hat.
			await removeSet( utils, set, true );
			if ( 'publish' === sampleBefore ) {
				expect
					.soft( await sample(), `${ set }: „Hello world!“ zurück` )
					.toBe( 'publish' );
			}
			await api.dispose();
		}
	} );
}
