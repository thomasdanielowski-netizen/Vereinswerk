#!/usr/bin/env node
/**
 * Kontrastprüfung aller Designs (Plan Phase 3, Schritt 6; CI blockierend).
 *
 * Für jedes Design (`themes/wir-mittendrin/designs/<slug>/`) wird die wirksame Palette aus Basis,
 * Design und – getrennt ausgewiesen – jeder Design-Option aufgelöst und gegen WCAG 2.2 AA geprüft:
 * Text 4,5 : 1, große Schrift 3 : 1, Bedienelemente und Fokus 3 : 1 (Nicht-Text-Kontrast).
 *
 * Farbsets (`colorSets`, Einsteigermodus der Verwaltung) werden wie Optionen geprüft, aber ohne
 * Ausnahme: Jede Unterschreitung ist ein Fehler.
 *
 * Optionen mit `"contrastWarning": true` im Manifest (z. B. Tradition „Originalfarbe“) sind bewusst
 * wählbar (Entscheidung A3): Ihre Unterschreitungen erscheinen als Warnung, nicht als Fehler.
 *
 * Ausgabe: Konsole, test-results/contrast/report.md und (mit --write-docs) docs/designs/kontrast.md.
 *
 * Test-IDs (Testkatalog): T-UNIT-CONTRAST, T-A11Y-CONTRAST.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import {
	AA,
	contrast,
	formatRatio,
	isLargeText,
	luminance,
	parseColor,
} from '../packages/contrast/index.js';
import {
	createResolver,
	effectiveData,
	minPx,
} from '../packages/contrast/tokens.js';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const THEME = path.join( ROOT, 'themes/wir-mittendrin' );
const read = ( file ) => JSON.parse( fs.readFileSync( file, 'utf8' ) );
const base = read( path.join( THEME, 'theme.json' ) );

const P = ( slug ) => `var(--wp--preset--color--${ slug })`;
const C = ( name ) => `var(--wp--custom--${ name })`;

/**
 * Prüfpaare. `kind`: text | heading | button | ui.
 *
 * @param {Object} data Wirksame Daten.
 */
function pairs( data ) {
	const { resolve } = createResolver( data );
	const list = [];
	const add = ( label, fg, bg, kind = 'text', size = null ) =>
		list.push( { label, fg, bg, kind, size } );

	for ( const surface of [ 'base', 'base-alt', 'surface' ] ) {
		add( `Text auf ${ surface }`, P( 'text' ), P( surface ) );
		add(
			`Überschrift (H6) auf ${ surface }`,
			P( 'heading' ),
			P( surface ),
			'heading',
			C( 'heading--level-6' )
		);
		add( `Link auf ${ surface }`, P( 'link' ), P( surface ) );
	}
	add(
		'Markenfarbe als Text (primary-strong) auf base',
		P( 'primary-strong' ),
		P( 'base' )
	);
	add(
		'Akzent als Text (accent-strong) auf base',
		P( 'accent-strong' ),
		P( 'base' )
	);
	add(
		'Akzent als Text (accent-strong) auf base-alt',
		P( 'accent-strong' ),
		P( 'base-alt' )
	);
	add( 'Markenwort im Text auf base', C( 'brandword--text' ), P( 'base' ) );
	add(
		'Markenwort im Text auf base-alt',
		C( 'brandword--text' ),
		P( 'base-alt' )
	);
	add(
		'Markenwort in Überschrift (H2) auf base',
		C( 'brandword--heading' ),
		P( 'base' ),
		'heading',
		C( 'heading--level-2' )
	);
	// Abschnitt „alternativ“ (Befund A-1, Phase 8): eigenes Token heading-alt.
	add(
		'Markenwort in Überschrift (H2) auf base-alt',
		C( 'brandword--heading-alt' ),
		P( 'base-alt' ),
		'heading',
		C( 'heading--level-2' )
	);
	for ( const status of [ 'success', 'warning', 'danger' ] ) {
		add(
			`Statusfarbe ${ status } als Text auf base`,
			P( status ),
			P( 'base' )
		);
	}
	add(
		'Button: Text auf Fläche',
		P( 'button-text' ),
		P( 'button-bg' ),
		'button'
	);
	add(
		'Button „Kontur“/„Text“: Linkfarbe auf base',
		P( 'link' ),
		P( 'base' )
	);
	add( 'Kopfbereich: Text', P( 'header-text' ), P( 'header-bg' ) );
	add( 'Kopfbereich: Fokus', C( 'header--focus' ), P( 'header-bg' ), 'ui' );
	add( 'Fußbereich: Text und Links', P( 'footer-text' ), P( 'footer-bg' ) );
	add( 'Fußbereich: Fokus', C( 'footer--focus' ), P( 'footer-bg' ), 'ui' );
	for ( const surface of [ 'base', 'base-alt', 'surface' ] ) {
		add( `Fokus auf ${ surface }`, P( 'focus' ), P( surface ), 'ui' );
	}
	add(
		'Formularfeld: Rahmen',
		C( 'form--border-color' ),
		C( 'form--background' ),
		'ui'
	);
	add( 'Formularfeld: Text', P( 'text' ), C( 'form--background' ) );

	for ( const scheme of [ 'light', 'alt', 'dark', 'accent' ] ) {
		const t = ( f ) => C( `scheme--${ scheme }--${ f }` );
		const name = {
			light: 'hell',
			alt: 'alternativ',
			dark: 'dunkel',
			accent: 'akzent',
		}[ scheme ];
		add( `Abschnitt ${ name }: Text`, t( 'text' ), t( 'background' ) );
		add(
			`Abschnitt ${ name }: Überschrift (H6)`,
			t( 'heading' ),
			t( 'background' ),
			'heading',
			C( 'heading--level-6' )
		);
		add( `Abschnitt ${ name }: Link`, t( 'link' ), t( 'background' ) );
		add(
			`Abschnitt ${ name }: Button`,
			t( 'button-text' ),
			t( 'button-bg' ),
			'button'
		);
		add(
			`Abschnitt ${ name }: Fokus`,
			t( 'focus' ),
			t( 'background' ),
			'ui'
		);
	}
	add( 'Karte: Text', P( 'text' ), C( 'card--background' ) );
	add(
		'Karte: Überschrift (H6)',
		P( 'heading' ),
		C( 'card--background' ),
		'heading',
		C( 'heading--level-6' )
	);
	add( 'Karte: Link', P( 'link' ), C( 'card--background' ) );
	for ( const notice of [ 'info', 'warning', 'success' ] ) {
		add(
			`Hinweis ${ notice }: Text`,
			C( `notice--${ notice }--text` ),
			C( `notice--${ notice }--background` )
		);
	}
	for ( const under of [ '#ffffff', '#000000' ] ) {
		add(
			`Text auf Bildschleier (Bild ${ under === '#ffffff' ? 'hell' : 'dunkel' })`,
			C( 'on-image--text' ),
			C( 'on-image--scrim' ),
			'text'
		);
		list[ list.length - 1 ].under = under;
	}
	// Markenwort im Banner: über einem mittleren Bildton und dem Bildton, für den der Schleier
	// gedacht ist (heller Schleier → helles Bild, dunkler Schleier → dunkles Bild). Ungünstige
	// Einzelbilder meldet der Editor pro Bild (Phase 5, Tradition-Spezifikation §6).
	const scrim = parseColor( resolve( C( 'on-image--scrim' ) ) );
	const scrimTone =
		scrim && luminance( scrim ) > 0.18 ? '#ffffff' : '#000000';
	for ( const under of [ '#808080', scrimTone ] ) {
		add(
			`Banner: Markenwort in Überschrift auf Bildschleier (Bild ${ { '#808080': 'mittel', '#ffffff': 'hell', '#000000': 'dunkel' }[ under ] })`,
			C( 'on-image--brandword' ),
			C( 'on-image--scrim' ),
			'heading',
			C( 'heading--level-1' )
		);
		list[ list.length - 1 ].under = under;
	}
	// Kontur-Button im Banner (Tradition: Textvariante der Akzentfarbe, sonst Bildtext).
	add(
		'Banner: Kontur-Button auf Bildschleier (Bild mittel)',
		data.settings?.custom?.[ 'on-image' ]?.outline ?? C( 'on-image--text' ),
		C( 'on-image--scrim' ),
		'button'
	);
	list[ list.length - 1 ].under = '#808080';
	return list;
}

/**
 * Mindestwert für ein Paar.
 *
 * @param {Object} data Wirksame Daten.
 * @param {Object} pair Paar.
 */
function threshold( data, pair ) {
	if ( pair.kind === 'ui' ) {
		return { min: AA.ui, rule: 'Nicht-Text 3 : 1' };
	}
	const { resolve } = createResolver( data );
	if ( pair.kind === 'heading' ) {
		const px = minPx( data, pair.size );
		const weight = parseInt( resolve( C( 'font-weight--heading' ) ), 10 );
		return isLargeText( px, weight )
			? {
					min: AA.large,
					rule: `große Schrift (${ Math.round( px ) } px/${ weight })`,
				}
			: {
					min: AA.text,
					rule: `Text (${ Math.round( px ) } px/${ weight })`,
				};
	}
	if ( pair.kind === 'button' ) {
		const size =
			data.styles?.elements?.button?.typography?.fontSize ??
			data.styles?.typography?.fontSize;
		const px = minPx( data, size );
		const weight = parseInt( resolve( C( 'button--font-weight' ) ), 10 );
		return isLargeText( px, weight )
			? {
					min: AA.large,
					rule: `große, fette Beschriftung (${ Math.round( px ) } px/${ weight })`,
				}
			: {
					min: AA.text,
					rule: `Text (${ Math.round( px ) } px/${ weight })`,
				};
	}
	return { min: AA.text, rule: 'Text 4,5 : 1' };
}

const designs = fs
	.readdirSync( path.join( THEME, 'designs' ), { withFileTypes: true } )
	.filter( ( d ) => d.isDirectory() )
	.map( ( d ) => d.name )
	.sort();

const rows = [];
let errors = 0;
let warnings = 0;
for ( const slug of designs ) {
	const designJson = read(
		path.join( THEME, `designs/${ slug }/theme.json` )
	);
	const manifestFile = path.join( THEME, `designs/${ slug }/design.json` );
	const manifest = fs.existsSync( manifestFile ) ? read( manifestFile ) : {};
	const variants = [
		{ name: 'Standard', options: [], warnOnly: false },
		...Object.entries( manifest.options ?? {} ).map(
			( [ key, option ] ) => ( {
				name: `Option „${ option.label ?? key }“`,
				options: [ option.theme ?? {} ],
				warnOnly: option.contrastWarning === true,
			} )
		),
		// Farbsets für den Einsteigermodus (Phase 4b): müssen AA ohne Ausnahme erfüllen.
		...Object.entries( manifest.colorSets ?? {} ).map(
			( [ key, set ] ) => ( {
				name: `Farbset „${ set.label ?? key }“`,
				options: [
					{
						settings: {
							color: {
								palette: Object.entries( set.colors ?? {} ).map(
									( [ colorSlug, color ] ) => ( {
										slug: colorSlug,
										color,
									} )
								),
							},
						},
					},
				],
				warnOnly: false,
			} )
		),
	];
	for ( const variant of variants ) {
		const data = effectiveData( base, designJson, variant.options );
		const { resolve } = createResolver( data );
		for ( const pair of pairs( data ) ) {
			const fg = resolve( pair.fg );
			const bg = resolve( pair.bg );
			const ratio = contrast(
				fg,
				bg,
				pair.under ?? resolve( P( 'base' ) )
			);
			const { min, rule } = threshold( data, pair );
			let result = 'ok';
			if ( ratio === null ) {
				result = 'error';
			} else if ( ratio < min ) {
				result = variant.warnOnly ? 'warning' : 'error';
			}
			// Nur Abweichungen einer Option vom Standard berichten.
			if ( variant.options.length && result === 'ok' ) {
				continue;
			}
			if ( result === 'error' ) {
				errors++;
			} else if ( result === 'warning' ) {
				warnings++;
			}
			rows.push( {
				design: designJson.title ?? slug,
				variant: variant.name,
				label: pair.label,
				fg,
				bg,
				ratio: ratio === null ? '?' : formatRatio( ratio ),
				min: `${ String( min ).replace( '.', ',' ) } : 1 (${ rule })`,
				result,
			} );
		}
	}
}

const icon = { ok: '✓', warning: '⚠ Warnung', error: '✗ Fehler' };
const table = [
	'| Design | Variante | Paar | Vordergrund | Hintergrund | Verhältnis | Mindestwert | Ergebnis |',
	'|---|---|---|---|---|---|---|---|',
	...rows.map(
		( r ) =>
			`| ${ r.design } | ${ r.variant } | ${ r.label } | \`${ r.fg }\` | \`${ r.bg }\` | ${ r.ratio.replace( '.', ',' ) } : 1 | ${ r.min } | ${ icon[ r.result ] } |`
	),
].join( '\n' );
const summary = `${ designs.length } Designs, ${ rows.filter( ( r ) => r.variant === 'Standard' ).length } Paare im Standard geprüft; ${ errors } Fehler, ${ warnings } Warnungen (nur bewusst wählbare Optionen).`;
const report = `# Kontrastbericht der Designs\n\nErzeugt von \`tools/check-contrast.mjs\` (WCAG 2.2 AA). ${ summary }\n\nRegeln: Text 4,5 : 1; große Schrift (≥ 24 px oder ≥ 18,66 px fett) 3 : 1; Fokus, Rahmen von Formularfeldern und andere Bedienelemente 3 : 1. Größen sind jeweils der kleinste Wert flüssiger Schriftgrößen. Halbtransparente Bildschleier werden über einem hellen und einem dunklen Bild geprüft. Optionen zeigen nur Paare, die sich gegenüber dem Standard verschlechtern.\n\n${ table }\n`;

const out = path.join( ROOT, 'test-results/contrast' );
fs.mkdirSync( out, { recursive: true } );
fs.writeFileSync( path.join( out, 'report.md' ), report );
if ( process.argv.includes( '--write-docs' ) ) {
	fs.writeFileSync( path.join( ROOT, 'docs/designs/kontrast.md' ), report );
}
for ( const r of rows.filter( ( row ) => row.result !== 'ok' ) ) {
	const line = `${ icon[ r.result ] }: ${ r.design } / ${ r.variant } / ${ r.label }: ${ r.ratio } : 1 (${ r.fg } auf ${ r.bg }), mindestens ${ r.min }`;
	( r.result === 'error' ? console.error : console.warn )( line );
}
console.log( `${ errors ? '✗' : '✓' } ${ summary }` );
process.exit( errors ? 1 : 0 );
