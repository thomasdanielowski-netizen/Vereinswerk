/**
 * Vererbung globaler und individueller Gestaltung (Spike S4, ADR-019).
 *
 * Reine Funktionen (ohne WordPress-Abhängigkeiten), damit sie per Jest getestet
 * werden können. Die Pfade entsprechen `UsageIndex::OVERRIDES` im Kern (PHP).
 */

/**
 * Überschreibbare Eigenschaften: Kennung => Attributpfade.
 *
 * @type {Object<string, string[]>}
 */
export const OVERRIDE_PATHS = {
	background: [
		'backgroundColor',
		'style.color.background',
		'gradient',
		'style.color.gradient',
	],
	text: [ 'textColor', 'style.color.text' ],
	fontSize: [ 'fontSize', 'style.typography.fontSize' ],
	padding: [ 'style.spacing.padding' ],
	margin: [ 'style.spacing.margin' ],
	radius: [ 'style.border.radius' ],
	border: [
		'borderColor',
		'style.border.color',
		'style.border.width',
		'style.border.style',
	],
	shadow: [ 'style.shadow' ],
	aspectRatio: [ 'aspectRatio', 'style.dimensions.aspectRatio' ],
};

function getPath( object, path ) {
	return path
		.split( '.' )
		.reduce(
			( value, key ) =>
				value && typeof value === 'object' ? value[ key ] : undefined,
			object
		);
}

function isSet( value ) {
	if ( value === undefined || value === null || value === '' ) {
		return false;
	}
	if ( typeof value === 'object' ) {
		return Object.values( value ).some( isSet );
	}
	return true;
}

/**
 * Welche Eigenschaften sind an diesem Block individuell gesetzt?
 *
 * @param {Object} attributes Block-Attribute.
 * @return {string[]} Kennungen, z. B. [ 'background', 'padding' ].
 */
export function detectOverrides( attributes = {} ) {
	return Object.keys( OVERRIDE_PATHS ).filter( ( id ) =>
		OVERRIDE_PATHS[ id ].some( ( path ) =>
			isSet( getPath( attributes, path ) )
		)
	);
}

function removePath( object, path ) {
	if ( ! object || typeof object !== 'object' ) {
		return object;
	}
	const parts = path.split( '.' );
	const head = parts[ 0 ];
	if ( ! ( head in object ) ) {
		return object;
	}
	const rest = parts.slice( 1 );
	const copy = { ...object };
	if ( rest.length === 0 ) {
		delete copy[ head ];
	} else {
		const child = removePath( copy[ head ], rest.join( '.' ) );
		if (
			child &&
			typeof child === 'object' &&
			Object.keys( child ).length === 0
		) {
			delete copy[ head ];
		} else {
			copy[ head ] = child;
		}
	}
	return copy;
}

/**
 * Neue Attribute, bei denen nur die gewählte Eigenschaft auf „global“ zurückgesetzt ist.
 * Liefert ein Objekt für `setAttributes`: entfernte Top-Level-Attribute werden als
 * `undefined` gesetzt, damit der Block-Editor sie tatsächlich entfernt.
 *
 * @param {Object} attributes Block-Attribute.
 * @param {string} id         Kennung der Eigenschaft.
 * @return {Object} Änderungen für setAttributes.
 */
export function resetOverride( attributes, id ) {
	let next = { ...attributes };
	for ( const path of OVERRIDE_PATHS[ id ] || [] ) {
		next = removePath( next, path );
	}
	const changes = {};
	for ( const key of Object.keys( attributes ) ) {
		if ( ! ( key in next ) ) {
			changes[ key ] = undefined;
		} else if ( next[ key ] !== attributes[ key ] ) {
			changes[ key ] = next[ key ];
		}
	}
	return changes;
}

/**
 * Stilname aus den Klassen eines Blocks (z. B. „karte-rahmen“ aus „is-style-karte-rahmen“).
 *
 * @param {Object} attributes Blockattribute.
 * @return {string} Stilname oder ''.
 */
export function styleOf( attributes = {} ) {
	const match = String( attributes.className ?? '' ).match(
		/(?:^|\s)is-style-([a-z0-9-]+)/
	);
	return match ? match[ 1 ] : '';
}
