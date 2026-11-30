/**
 * Proof-of-Work (A25.35): kleinste Zahl n, für die SHA-256( Token + ":" + n ) mit `bits`
 * Null-Bits beginnt. Ohne externe Dienste; die Prüfung auf dem Server ist `Guard::pow_valid()`.
 */

/**
 * Anzahl führender Null-Bits.
 *
 * @param {Uint8Array} bytes Hash.
 * @return {number} Bits.
 */
export function leadingZeroBits( bytes ) {
	let bits = 0;
	for ( const byte of bytes ) {
		if ( byte === 0 ) {
			bits += 8;
			continue;
		}
		return bits + Math.clz32( byte ) - 24;
	}
	return bits;
}

/**
 * SHA-256 über Web Crypto.
 *
 * @param {string} text Text.
 * @return {Promise<Uint8Array>} Hash.
 */
export async function sha256( text ) {
	const data = new TextEncoder().encode( text );
	return new Uint8Array(
		await globalThis.crypto.subtle.digest( 'SHA-256', data )
	);
}

/**
 * Aufgabe lösen.
 *
 * @param {string}   token  Token.
 * @param {number}   bits   Schwierigkeit.
 * @param {Function} digest Hash-Funktion (Tests).
 * @return {Promise<string>} Lösung.
 */
export async function solve( token, bits, digest = sha256 ) {
	for ( let n = 0; n < 1e9; n++ ) {
		if ( leadingZeroBits( await digest( `${ token }:${ n }` ) ) >= bits ) {
			return String( n );
		}
	}
	return '';
}
