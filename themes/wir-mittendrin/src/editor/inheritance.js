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
	// Phase 5b (E04.10): Button-Stil als Klasse `is-style-…` im Klassennamen.
	buttonStyle: [ 'className~is-style-' ],
	// Phase 5b (E04.12): Einstellungen des Sliders (Plugin); ohne Wert gilt die globale
	// Einstellung unter „Webseite gestalten › Bewegung und Slider“.
	slider: [
		'perView',
		'perViewTablet',
		'perViewMobile',
		'gap',
		'height',
		'autoplay',
		'interval',
		'duration',
		'effect',
		'loop',
		'arrows',
		'dots',
	],
};

/**
 * Eigenschaften, die nur bei bestimmten Blöcken gelten.
 *
 * @type {Object<string, string>}
 */
export const OVERRIDE_BLOCKS = {
	buttonStyle: 'core/button',
	slider: 'wir-mittendrin/slider',
};

/**
 * Pfad `attribut~präfix`: Wörter eines Klassennamens, die mit dem Präfix beginnen.
 *
 * @param {string} path Pfad.
 * @return {Array|null} [ attribut, präfix ] oder null.
 */
function tokenPath( path ) {
	const i = path.indexOf( '~' );
	return i < 0 ? null : [ path.slice( 0, i ), path.slice( i + 1 ) ];
}

function getPath( object, path ) {
	const token = tokenPath( path );
	if ( token ) {
		return String( object?.[ token[ 0 ] ] ?? '' )
			.split( /\s+/ )
			.filter( ( word ) => word.startsWith( token[ 1 ] ) )
			.join( ' ' );
	}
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
 * @param {string} blockName  Blockname (für blockbezogene Eigenschaften).
 * @return {string[]} Kennungen, z. B. [ 'background', 'padding' ].
 */
export function detectOverrides( attributes = {}, blockName = '' ) {
	return Object.keys( OVERRIDE_PATHS ).filter(
		( id ) =>
			( ! OVERRIDE_BLOCKS[ id ] ||
				OVERRIDE_BLOCKS[ id ] === blockName ) &&
			OVERRIDE_PATHS[ id ].some( ( path ) =>
				isSet( getPath( attributes, path ) )
			)
	);
}

function removePath( object, path ) {
	if ( ! object || typeof object !== 'object' ) {
		return object;
	}
	const token = tokenPath( path );
	if ( token ) {
		const [ key, prefix ] = token;
		if ( ! ( key in object ) ) {
			return object;
		}
		const rest = String( object[ key ] ?? '' )
			.split( /\s+/ )
			.filter( ( word ) => word && ! word.startsWith( prefix ) )
			.join( ' ' );
		const copy = { ...object };
		if ( rest ) {
			copy[ key ] = rest;
		} else {
			delete copy[ key ];
		}
		return copy;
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
