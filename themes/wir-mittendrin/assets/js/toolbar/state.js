/**
 * Zustand der Bedienungshilfen (ohne Zugriff auf die Seite, damit testbar; Konzept §4/§5).
 */

/**
 * Ersetzt %s bzw. %1$s, %2$s und %% in einem übersetzten Text.
 *
 * @param {string}    text Text.
 * @param {...string} args Werte.
 * @return {string} Ergebnis.
 */
export function format( text, ...args ) {
	let i = 0;
	return String( text || '' )
		.replace( /%(\d)\$s/g, ( m, n ) => args[ Number( n ) - 1 ] ?? '' )
		.replace( /%s/g, () => args[ i++ ] ?? '' )
		.replace( /%%/g, '%' );
}

/* ------------------------------------------------------------------ Zustand */

export const fresh = () => ( {
	v: 1,
	text: 100,
	contrast: '',
	read: [],
	links: [],
	motion: false,
	guide: false,
	rate: 1,
	voice: '',
	remember: false,
} );

/**
 * Liest die gespeicherte Wahl (dauerhaft vor Sitzung). Gesperrter Speicher: Grundzustand.
 *
 * @param {string} key     Schlüssel.
 * @param {Object} storage Speicher ({ local, session }).
 * @return {Object} Zustand.
 */
export function load( key, storage ) {
	try {
		const stored =
			JSON.parse( storage.local.getItem( key ) || 'null' ) ||
			JSON.parse( storage.session.getItem( key ) || 'null' );
		return stored && stored.v === 1 ? { ...fresh(), ...stored } : fresh();
	} catch {
		return fresh();
	}
}

/**
 * Speichert die Wahl: ohne Häkchen nur für die Sitzung, mit Häkchen dauerhaft (§5).
 *
 * @param {string}  key     Schlüssel.
 * @param {Object}  state   Zustand.
 * @param {boolean} allowed Darf dauerhaft gespeichert werden (Einstellung `remember`)?
 * @param {Object}  storage Speicher ({ local, session }).
 * @return {boolean} Gespeichert (sonst gilt die Wahl nur für diese Seite).
 */
export function save( key, state, allowed, storage ) {
	try {
		const data = JSON.stringify( state );
		if ( state.remember && allowed ) {
			storage.local.setItem( key, data );
			storage.session.removeItem( key );
		} else {
			storage.session.setItem( key, data );
			storage.local.removeItem( key );
		}
		return true;
	} catch {
		return false;
	}
}

/**
 * Löscht beide Speicher.
 *
 * @param {string} key     Schlüssel.
 * @param {Object} storage Speicher ({ local, session }).
 */
export function forget( key, storage ) {
	try {
		storage.local.removeItem( key );
		storage.session.removeItem( key );
	} catch {}
}
