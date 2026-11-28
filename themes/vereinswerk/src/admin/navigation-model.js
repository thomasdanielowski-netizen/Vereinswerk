/**
 * Vereinfachter Menü-Editor (Plan §10): Umwandlung zwischen dem Inhalt eines `wp_navigation`-
 * Beitrags und einer flachen Liste mit höchstens einer Untermenü-Ebene. Reine Funktionen
 * (Vitest). Menüs mit anderen Elementen bleiben unverändert und werden im Website-Editor bearbeitet.
 */
import { parse } from '@wordpress/block-serialization-default-parser';

const SUPPORTED = [
	'core/navigation-link',
	'core/navigation-submenu',
	'core/page-list',
];

/**
 * Menüinhalt einlesen.
 *
 * @param {string} content Blockmarkup des Menüs.
 * @return {{items: Array, pageList: boolean, supported: boolean}} Liste.
 */
export function readMenu( content ) {
	const blocks = parse( content ?? '' ).filter( ( b ) => b.blockName );
	let supported = true;
	let pageList = false;
	const items = [];
	const add = ( block, sub ) => {
		const a = block.attrs ?? {};
		items.push( {
			key: `${ a.id ?? a.url ?? a.label }-${ items.length }`,
			label: a.label ?? '',
			url: a.url ?? '',
			id: a.id ?? null,
			type: a.type ?? null,
			kind: a.kind ?? null,
			sub,
		} );
	};
	for ( const block of blocks ) {
		if ( ! SUPPORTED.includes( block.blockName ) ) {
			supported = false;
			continue;
		}
		if ( block.blockName === 'core/page-list' ) {
			pageList = true;
			continue;
		}
		add( block, false );
		for ( const inner of block.innerBlocks ?? [] ) {
			if ( inner.blockName !== 'core/navigation-link' ) {
				supported = false;
				continue;
			}
			add( inner, true );
		}
	}
	return { items, pageList, supported };
}

/**
 * Attribute als Blockkommentar-JSON (wie WordPress: keine --, <, >, & im Kommentar).
 *
 * @param {Object} attrs Attribute.
 */
export function serializeAttrs( attrs ) {
	const clean = Object.fromEntries(
		Object.entries( attrs ).filter(
			( [ , v ] ) => v !== null && v !== undefined && v !== ''
		)
	);
	return JSON.stringify( clean )
		.replace( /--/g, '\\u002d\\u002d' )
		.replace( /</g, '\\u003c' )
		.replace( />/g, '\\u003e' )
		.replace( /&/g, '\\u0026' )
		.replace( /\\"/g, '\\u0022' );
}

const linkAttrs = ( item ) => ( {
	label: item.label,
	type: item.type,
	id: item.id,
	url: item.url,
	kind: item.kind,
} );

/**
 * Liste in Menüinhalt umwandeln. Ein Untermenü entsteht aus einem Punkt mit folgenden
 * eingerückten Punkten.
 *
 * @param {Array} items Liste.
 * @return {string} Blockmarkup.
 */
export function writeMenu( items ) {
	const out = [];
	for ( let i = 0; i < items.length; i++ ) {
		const item = items[ i ];
		if ( item.sub ) {
			// Ohne Elternpunkt (erster Eintrag) wird ein eingerückter Punkt zum Hauptpunkt.
			out.push(
				`<!-- wp:navigation-link ${ serializeAttrs( linkAttrs( item ) ) } /-->`
			);
			continue;
		}
		const children = [];
		while ( items[ i + 1 ]?.sub ) {
			children.push( items[ ++i ] );
		}
		if ( children.length ) {
			const inner = children
				.map(
					( c ) =>
						`<!-- wp:navigation-link ${ serializeAttrs( linkAttrs( c ) ) } /-->`
				)
				.join( '\n' );
			out.push(
				`<!-- wp:navigation-submenu ${ serializeAttrs( linkAttrs( item ) ) } -->\n${ inner }\n<!-- /wp:navigation-submenu -->`
			);
		} else {
			out.push(
				`<!-- wp:navigation-link ${ serializeAttrs( linkAttrs( item ) ) } /-->`
			);
		}
	}
	return out.join( '\n' );
}

/**
 * Seite als Menüpunkt.
 *
 * @param {Object} page Seite aus /wp/v2/pages.
 */
export const pageItem = ( page ) => ( {
	key: `page-${ page.id }`,
	label: page.title?.rendered ?? page.title ?? '',
	url: page.link,
	id: page.id,
	type: 'page',
	kind: 'post-type',
	sub: false,
} );

/**
 * Punkt verschieben.
 *
 * @param {Array}  items Liste.
 * @param {number} index Position.
 * @param {number} delta -1 oder 1.
 */
export function move( items, index, delta ) {
	const target = index + delta;
	if ( target < 0 || target >= items.length ) {
		return items;
	}
	const next = [ ...items ];
	const [ item ] = next.splice( index, 1 );
	next.splice( target, 0, item );
	if ( next[ 0 ]?.sub ) {
		next[ 0 ] = { ...next[ 0 ], sub: false };
	}
	return next;
}

/**
 * Untermenü ein- oder ausschalten (erster Punkt kann kein Untermenüpunkt sein).
 *
 * @param {Array}  items Liste.
 * @param {number} index Position.
 */
export function toggleSub( items, index ) {
	if ( index === 0 ) {
		return items;
	}
	return items.map( ( item, i ) =>
		i === index ? { ...item, sub: ! item.sub } : item
	);
}
