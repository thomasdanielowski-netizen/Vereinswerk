/**
 * Hochzählen der Kennzahl (reine Funktionen, Vitest `counter-format.test.js`).
 *
 * Gezählt wird nur eine ganze Zahl, wahlweise mit Tausendertrennzeichen („1.250“, „1 250“ auch mit
 * geschütztem Leerzeichen, „1250“). Alles andere („3,5“, „24/7“, „ca. 40“) bleibt unverändert stehen.
 */

const INTEGER = /^(\d{1,3})((?:[.\u00a0\u202f ]\d{3})+)$|^(\d+)$/;

/**
 * Zielwert und Trennzeichen aus der eingegebenen Zahl.
 *
 * @param {string} value Eingabe aus dem Block.
 * @return {{target:number, separator:string}|null} null, wenn nicht zählbar.
 */
export function parseTarget( value ) {
	const text = String( value ?? '' ).trim();
	const match = INTEGER.exec( text );
	if ( ! match ) {
		return null;
	}
	if ( match[ 3 ] !== undefined ) {
		return { target: Number( match[ 3 ] ), separator: '' };
	}
	const separator = match[ 2 ][ 0 ];
	return {
		target: Number( text.split( separator ).join( '' ) ),
		separator,
	};
}

/**
 * Zahl im Stil der Eingabe formatieren.
 *
 * @param {number} number    Zwischenwert.
 * @param {string} separator Tausendertrennzeichen ('' = keins).
 * @return {string} Formatierte Zahl.
 */
export function formatLike( number, separator ) {
	const digits = String( Math.round( number ) );
	if ( ! separator ) {
		return digits;
	}
	return digits.replace( /\B(?=(\d{3})+(?!\d))/g, separator );
}

/**
 * Zwischenwert zum Zeitpunkt t (0…1) mit sanftem Auslaufen.
 *
 * @param {number} target Zielwert.
 * @param {number} t      Fortschritt 0…1.
 * @return {number} Zwischenwert, bei t ≥ 1 genau der Zielwert.
 */
export function valueAt( target, t ) {
	if ( t >= 1 ) {
		return target;
	}
	const eased = 1 - Math.pow( 1 - Math.max( 0, t ), 3 );
	return Math.floor( target * eased );
}
