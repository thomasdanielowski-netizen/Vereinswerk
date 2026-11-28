/**
 * Vorlagenbibliothek (Plan §9.2, E03, ADR-029): Suche, Filter, Favoriten und „Zuletzt verwendet“
 * als reine Funktionen (ohne WordPress-Abhängigkeiten, mit Vitest geprüft).
 */

export const ALL = 'all';
export const FAVORITES = 'favorites';
export const RECENT = 'recent';
export const MINE = 'mine';
export const MAX_RECENT = 8;

/**
 * Text für die Suche vereinheitlichen (Groß-/Kleinschreibung, Umlaute, Bindestriche).
 *
 * @param {string} text Text.
 */
export function normalize( text = '' ) {
	return String( text )
		.toLocaleLowerCase( 'de' )
		.replace( /ä/g, 'ae' )
		.replace( /ö/g, 'oe' )
		.replace( /ü/g, 'ue' )
		.replace( /ß/g, 'ss' )
		.normalize( 'NFD' )
		.replace( /[̀-ͯ]/g, '' )
		.replace( /[-_/]+/g, ' ' )
		.trim();
}

/**
 * Passt eine Vorlage zur Suche? Alle Wörter müssen in Titel, Beschreibung, Einsatzbeispiel
 * oder Suchbegriffen vorkommen.
 *
 * @param {Object} item  Vorlage.
 * @param {string} query Suchtext.
 */
export function matches( item, query ) {
	const words = normalize( query ).split( /\s+/ ).filter( Boolean );
	if ( words.length === 0 ) {
		return true;
	}
	const haystack = normalize(
		[
			item.title,
			item.description,
			item.use,
			...( item.keywords ?? [] ),
		].join( ' ' )
	);
	return words.every( ( word ) => haystack.includes( word ) );
}

/**
 * Vorlagen für eine Kategorie und Suche.
 *
 * @param {Array}  items   Alle Vorlagen (Bibliothek und eigene).
 * @param {Object} options { category, query, favorites, recent }.
 */
export function filterItems( items, options = {} ) {
	const { category = ALL, query = '', favorites = [], recent = [] } = options;
	let list = items;
	if ( category === FAVORITES ) {
		list = items.filter( ( i ) => favorites.includes( i.name ) );
	} else if ( category === RECENT ) {
		list = recent
			.map( ( name ) => items.find( ( i ) => i.name === name ) )
			.filter( Boolean );
	} else if ( category === MINE ) {
		list = items.filter( ( i ) => i.mine );
	} else if ( category !== ALL ) {
		list = items.filter( ( i ) =>
			( i.categories ?? [] ).includes( category )
		);
	}
	return list.filter( ( i ) => matches( i, query ) );
}

/**
 * Favorit umschalten.
 *
 * @param {Object} meta { favorites, recent }.
 * @param {string} name Vorlage.
 */
export function toggleFavorite( meta, name ) {
	const favorites = meta.favorites ?? [];
	return {
		...meta,
		favorites: favorites.includes( name )
			? favorites.filter( ( n ) => n !== name )
			: [ ...favorites, name ],
	};
}

/**
 * Vorlage als zuletzt verwendet merken (neueste zuerst, ohne Doppelte, begrenzt).
 *
 * @param {Object} meta { favorites, recent }.
 * @param {string} name Vorlage.
 * @param {number} max  Höchstzahl.
 */
export function pushRecent( meta, name, max = MAX_RECENT ) {
	const recent = [
		name,
		...( meta.recent ?? [] ).filter( ( n ) => n !== name ),
	];
	return { ...meta, recent: recent.slice( 0, max ) };
}

/**
 * Einfügeposition: unter dem gewählten Abschnitt, sonst am Ende.
 *
 * @param {string[]} order    Reihenfolge der Abschnitte (clientIds).
 * @param {string}   selected Gewählter Abschnitt (clientId der obersten Ebene) oder ''.
 */
export function insertionIndex( order, selected ) {
	const index = selected ? order.indexOf( selected ) : -1;
	return index === -1 ? order.length : index + 1;
}

/**
 * Eigene Vorlagen (wp_block) in Bibliothekseinträge umwandeln.
 *
 * @param {Array} records Datensätze aus /wp/v2/blocks.
 */
export function ownItems( records = [] ) {
	return records.map( ( r ) => ( {
		name: `core/block/${ r.id }`,
		id: r.id,
		title: r.title?.raw || r.title?.rendered || '',
		description: '',
		use: '',
		keywords: [],
		categories: [],
		mine: true,
		synced: r.wp_pattern_sync_status !== 'unsynced',
		available: true,
		content: r.content?.raw ?? '',
	} ) );
}
