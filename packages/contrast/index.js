/**
 * WCAG-2.2-Kontrastberechnung (Erfolgskriterien 1.4.3, 1.4.6, 1.4.11).
 *
 * Bewusst ohne Abhängigkeiten, damit dieselbe Logik in der CI-Prüfung
 * (tools/check-contrast.mjs) und in der Verwaltung (Phase 4b) läuft.
 */

const NAMED = { white: '#ffffff', black: '#000000', transparent: '#00000000' };

/**
 * Farbe lesen: #rgb, #rgba, #rrggbb, #rrggbbaa, rgb()/rgba() in Komma- oder Leerzeichen-Syntax.
 *
 * @param {string} input Farbe.
 * @return {{r:number,g:number,b:number,a:number}|null} Kanäle 0–255, Alpha 0–1; null, wenn unbekannt.
 */
export function parseColor( input ) {
	if ( typeof input !== 'string' ) {
		return null;
	}
	let value = input.trim().toLowerCase();
	value = NAMED[ value ] ?? value;
	let match = value.match( /^#([0-9a-f]{3,8})$/ );
	if ( match ) {
		let hex = match[ 1 ];
		if ( hex.length === 3 || hex.length === 4 ) {
			hex = [ ...hex ].map( ( c ) => c + c ).join( '' );
		}
		if ( hex.length !== 6 && hex.length !== 8 ) {
			return null;
		}
		const n = ( i ) => parseInt( hex.slice( i, i + 2 ), 16 );
		return {
			r: n( 0 ),
			g: n( 2 ),
			b: n( 4 ),
			a: hex.length === 8 ? n( 6 ) / 255 : 1,
		};
	}
	match = value.match( /^rgba?\(\s*([^)]+)\)$/ );
	if ( match ) {
		const parts = match[ 1 ]
			.replace( /\s*\/\s*/, ' / ' )
			.split( /[\s,]+/ )
			.filter( ( p ) => p && p !== '/' );
		if ( parts.length < 3 ) {
			return null;
		}
		const channel = ( p ) =>
			p.endsWith( '%' )
				? ( parseFloat( p ) * 255 ) / 100
				: parseFloat( p );
		let alpha = 1;
		if ( parts[ 3 ] !== undefined ) {
			alpha = parts[ 3 ].endsWith( '%' )
				? parseFloat( parts[ 3 ] ) / 100
				: parseFloat( parts[ 3 ] );
		}
		const color = {
			r: channel( parts[ 0 ] ),
			g: channel( parts[ 1 ] ),
			b: channel( parts[ 2 ] ),
			a: alpha,
		};
		return Object.values( color ).some( Number.isNaN ) ? null : color;
	}
	return null;
}

/**
 * Halbtransparente Farbe über einen Hintergrund legen.
 *
 * @param {{r:number,g:number,b:number,a:number}} top    Obere Farbe.
 * @param {{r:number,g:number,b:number,a:number}} bottom Hintergrund (deckend).
 */
export function composite( top, bottom ) {
	const a = top.a;
	return {
		r: top.r * a + bottom.r * ( 1 - a ),
		g: top.g * a + bottom.g * ( 1 - a ),
		b: top.b * a + bottom.b * ( 1 - a ),
		a: 1,
	};
}

/**
 * Relative Leuchtdichte nach WCAG 2.2.
 *
 * @param {{r:number,g:number,b:number}} color Farbe.
 */
export function luminance( { r, g, b } ) {
	const lin = ( c ) => {
		const s = c / 255;
		return s <= 0.04045 ? s / 12.92 : ( ( s + 0.055 ) / 1.055 ) ** 2.4;
	};
	return 0.2126 * lin( r ) + 0.7152 * lin( g ) + 0.0722 * lin( b );
}

/**
 * Kontrastverhältnis zweier Farben (1–21). Halbtransparente Vordergrundfarben werden
 * über den Hintergrund gelegt; ein halbtransparenter Hintergrund über `base` (Standard Weiß).
 *
 * @param {string} foreground Vordergrund.
 * @param {string} background Hintergrund.
 * @param {string} [base]     Untergrund für transparente Hintergründe.
 * @return {number|null} Verhältnis oder null, wenn eine Farbe unbekannt ist.
 */
export function contrast( foreground, background, base = '#ffffff' ) {
	let bg = parseColor( background );
	let fg = parseColor( foreground );
	const under = parseColor( base );
	if ( ! bg || ! fg || ! under ) {
		return null;
	}
	if ( bg.a < 1 ) {
		bg = composite( bg, under );
	}
	if ( fg.a < 1 ) {
		fg = composite( fg, bg );
	}
	const [ hi, lo ] = [ luminance( fg ), luminance( bg ) ].sort(
		( x, y ) => y - x
	);
	return ( hi + 0.05 ) / ( lo + 0.05 );
}

/** Mindestwerte nach WCAG 2.2 AA. */
export const AA = Object.freeze( { text: 4.5, large: 3, ui: 3 } );

/**
 * Gilt Text als „groß“ (WCAG: ≥ 24 px oder ≥ 18,66 px fett)?
 *
 * @param {number} px     Schriftgröße in Pixeln (kleinster Wert bei flüssigen Größen).
 * @param {number} weight Schriftstärke.
 */
export function isLargeText( px, weight ) {
	return px >= 24 || ( px >= 18.66 && weight >= 700 );
}

/**
 * Rundet für Berichte auf zwei Nachkommastellen (abgerundet, damit 4,499 nicht als 4,5 erscheint).
 *
 * @param {number} ratio Verhältnis.
 */
export function formatRatio( ratio ) {
	return ( Math.floor( ratio * 100 ) / 100 ).toFixed( 2 );
}
