#!/usr/bin/env node
/**
 * Vorlagenprüfung (T-UNIT-PATTERN-LINT, Freigabe 21 Teil): alle Patterns, Templates und
 * Template-Parts des Themes.
 *
 * - Block-Markup: jeder geöffnete Block wird in der richtigen Reihenfolge geschlossen, die
 *   Attribute sind gültiges JSON.
 * - Farben nur über Tokens: keine festen Farbwerte (#rgb, #rrggbb, rgb(), hsl()) in Attributen
 *   und Inline-Stilen.
 * - Schriftgrößen nur über Tokens (keine Werte in px/rem/em für `fontSize`, `font-size`);
 *   Innen- und Außenabstände nie in px (relative Abstände wie 0.5em sind erlaubt).
 * - Pixelwerte nur in Layoutmaßen (Inhaltsbreite, Mindesthöhe, Spaltenbreite, Bildmaße).
 *
 * Gültigkeit im Editor (Blockvalidierung) prüft zusätzlich `tests/e2e/specs/design-system.spec.js`.
 *
 * Aufruf: node tools/check-patterns.mjs
 * Test-IDs (Testkatalog): T-UNIT-PATTERN-LINT.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const THEME = path.join( ROOT, 'themes/wir-mittendrin' );
const DIRS = [ 'patterns', 'templates', 'parts' ];

/** Attribute, in denen feste Längen erlaubt sind (Layoutmaße, keine Gestaltungstokens). */
const LAYOUT_KEYS = new Set( [
	'contentSize',
	'wideSize',
	'minHeight',
	'minimumColumnWidth',
	'width',
	'height',
	'maxWidth',
	'flexBasis',
] );
/** Inline-Stile, in denen feste Längen erlaubt sind. */
const LAYOUT_CSS = /^(min-height|max-width|width|height|flex-basis)$/;
const COLOR = /#[0-9a-f]{3}(?:[0-9a-f]{3})?\b|\b(?:rgba?|hsla?)\(/i;
const LENGTH = /^-?\d*\.?\d+(px|rem|em)$/;

const problems = [];
let files = 0;
let blocks = 0;

/**
 * Attribute rekursiv prüfen.
 *
 * @param {string}  where Datei und Block.
 * @param {unknown} value Wert.
 * @param {string}  key   Schlüssel.
 */
function walk( where, value, key = '' ) {
	if ( value && 'object' === typeof value ) {
		for ( const [ k, v ] of Object.entries( value ) ) {
			walk( where, v, k );
		}
		return;
	}
	if ( 'string' !== typeof value ) {
		return;
	}
	if ( COLOR.test( value ) && ! value.startsWith( 'var:' ) ) {
		problems.push( `${ where }: feste Farbe „${ value }“ in ${ key }` );
	}
	if ( LENGTH.test( value.trim() ) ) {
		if (
			'fontSize' === key ||
			/^(top|right|bottom|left|blockGap|padding|margin)$/.test( key )
		) {
			if ( value.endsWith( 'px' ) || 'fontSize' === key ) {
				problems.push(
					`${ where }: feste Größe „${ value }“ in ${ key } (Token verwenden)`
				);
			}
		} else if ( value.endsWith( 'px' ) && ! LAYOUT_KEYS.has( key ) ) {
			problems.push( `${ where }: Pixelwert „${ value }“ in ${ key }` );
		}
	}
}

for ( const dir of DIRS ) {
	for ( const name of fs.readdirSync( path.join( THEME, dir ) ).sort() ) {
		if ( ! /\.(php|html)$/.test( name ) ) {
			continue;
		}
		files++;
		const rel = `${ dir }/${ name }`;
		// PHP-Ausgaben durch Platzhalter ersetzen; nur das Markup zählt.
		const text = fs
			.readFileSync( path.join( THEME, dir, name ), 'utf8' )
			.replace( /<\?php[\s\S]*?\?>/g, 'PHP' );
		const stack = [];
		for ( const m of text.matchAll(
			/<!--\s+(\/)?wp:([a-z0-9-]+(?:\/[a-z0-9-]+)?)(\s+(\{[\s\S]*?\}))?\s*(\/)?-->/g
		) ) {
			const [ , closing, block, , json, selfClosing ] = m;
			const where = `${ rel } (${ block })`;
			if ( closing ) {
				const open = stack.pop();
				if ( open !== block ) {
					problems.push(
						`${ rel }: </wp:${ block }> schließt ${ open ? `<wp:${ open }>` : 'nichts' }`
					);
				}
				continue;
			}
			blocks++;
			if ( json ) {
				let attrs = null;
				try {
					attrs = JSON.parse( json.replace( /PHP/g, '0' ) );
				} catch {
					problems.push( `${ where }: Attribute kein gültiges JSON` );
				}
				walk( where, attrs );
			}
			if ( ! selfClosing ) {
				stack.push( block );
			}
		}
		if ( stack.length ) {
			problems.push(
				`${ rel }: nicht geschlossen: ${ stack.join( ', ' ) }`
			);
		}
		// Inline-Stile im HTML.
		for ( const m of text.matchAll( /style="([^"]*)"/g ) ) {
			for ( const decl of m[ 1 ].split( ';' ) ) {
				const [ prop, ...rest ] = decl.split( ':' );
				const value = rest.join( ':' ).trim();
				if ( ! prop || ! value ) {
					continue;
				}
				const p = prop.trim().toLowerCase();
				if ( COLOR.test( value ) ) {
					problems.push(
						`${ rel }: feste Farbe in style („${ decl.trim() }“)`
					);
				}
				if (
					/\d(px|rem|em)\b/.test( value ) &&
					! value.includes( 'var(' ) &&
					! LAYOUT_CSS.test( p ) &&
					( /^(font-size|padding|margin|gap)/.test( p ) ||
						/\dpx\b/.test( value ) )
				) {
					problems.push(
						`${ rel }: feste Größe in style („${ decl.trim() }“)`
					);
				}
			}
		}
	}
}

if ( problems.length ) {
	console.error(
		`✗ Vorlagenprüfung: ${ problems.length } Befunde\n  ` +
			problems.join( '\n  ' )
	);
	process.exit( 1 );
}
console.log(
	`✓ Vorlagen geprüft: ${ files } Dateien, ${ blocks } Blöcke – Markup geschlossen, Farben und Schriftgrößen nur über Tokens, Pixelwerte nur in Layoutmaßen.`
);
