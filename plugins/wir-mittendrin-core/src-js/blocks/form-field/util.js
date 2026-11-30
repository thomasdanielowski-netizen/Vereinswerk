/**
 * Hilfen für Formularfelder (auch in Vitest geprüft).
 */

/**
 * Technischer Name aus einer Beschriftung: Kleinbuchstaben, Ziffern, Bindestriche.
 *
 * @param {string} text Beschriftung.
 * @return {string} Name.
 */
export function slugify( text ) {
	return String( text || '' )
		.toLowerCase()
		.replace( /ä/g, 'ae' )
		.replace( /ö/g, 'oe' )
		.replace( /ü/g, 'ue' )
		.replace( /ß/g, 'ss' )
		.normalize( 'NFKD' )
		.replace( /[̀-ͯ]/g, '' )
		.replace( /[^a-z0-9]+/g, '-' )
		.replace( /^-+|-+$/g, '' )
		.slice( 0, 40 );
}

/**
 * Auswahlmöglichkeiten aus Text (eine je Zeile, ohne Leerzeilen und Doppelte).
 *
 * @param {string} text Text.
 * @return {string[]} Optionen.
 */
export function optionsFromText( text ) {
	const out = [];
	for ( const line of String( text || '' ).split( /\r?\n/ ) ) {
		const value = line.trim();
		if ( value && ! out.includes( value ) ) {
			out.push( value );
		}
	}
	return out;
}
