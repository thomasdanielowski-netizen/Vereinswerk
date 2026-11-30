/**
 * Box-Darstellung (A13.20–33): kombinierbare Varianten als Klassen am Block.
 * Reine Funktionen (Vitest `box-variants.test.js`); das Panel steht in `box-panel.js`.
 */

/** Gruppen von Varianten; je Gruppe gilt höchstens eine Klasse. */
export const VARIANT_GROUPS = {
	corners: [ 'wm-box--round', 'wm-box--square' ],
	media: [ 'wm-box--media-side', 'wm-box--media-behind', 'wm-box--avatar' ],
	icon: [ 'wm-box--icon-side' ],
};

/**
 * Klassenliste aus `className`.
 *
 * @param {string} className Klassen.
 * @return {string[]} Einzelne Klassen.
 */
export function tokens( className ) {
	return String( className || '' )
		.split( /\s+/ )
		.filter( Boolean );
}

/**
 * Aktuelle Variante einer Gruppe.
 *
 * @param {string} className Klassen.
 * @param {string} group     Gruppe aus VARIANT_GROUPS.
 * @return {string} Klasse oder '' (Standard).
 */
export function variantOf( className, group ) {
	const list = tokens( className );
	return VARIANT_GROUPS[ group ].find( ( c ) => list.includes( c ) ) || '';
}

/**
 * Variante einer Gruppe setzen (andere Klassen bleiben unverändert).
 *
 * @param {string} className Klassen.
 * @param {string} group     Gruppe.
 * @param {string} value     Klasse oder '' für Standard.
 * @return {string|undefined} Neue Klassen (undefined, wenn leer).
 */
export function withVariant( className, group, value ) {
	const list = tokens( className ).filter(
		( c ) => ! VARIANT_GROUPS[ group ].includes( c )
	);
	if ( value && VARIANT_GROUPS[ group ].includes( value ) ) {
		list.push( value );
	}
	return list.length ? list.join( ' ' ) : undefined;
}

/**
 * Ist der Block eine Box (Gruppe oder Spalte mit Kartenstil)?
 *
 * @param {string} name      Blockname.
 * @param {string} className Klassen.
 * @return {boolean} Box.
 */
export function isBox( name, className ) {
	return (
		[ 'core/group', 'core/column' ].includes( name ) &&
		tokens( className ).some( ( c ) => c.startsWith( 'is-style-karte' ) )
	);
}

/**
 * Ist der Block ein Kartenraster (Gruppe mit Raster-Layout und `wm-cards`)?
 *
 * @param {string} name       Blockname.
 * @param {Object} attributes Attribute.
 * @return {boolean} Raster.
 */
export function isCardGrid( name, attributes ) {
	return (
		name === 'core/group' &&
		attributes?.layout?.type === 'grid' &&
		tokens( attributes.className ).includes( 'wm-cards' )
	);
}

/**
 * Gleich hohe Boxen im Raster an/aus.
 *
 * @param {string}  className Klassen.
 * @param {boolean} equal     Gleich hoch.
 * @return {string|undefined} Neue Klassen.
 */
export function withEqualHeight( className, equal ) {
	const list = tokens( className ).filter(
		( c ) => c !== 'wm-cards--natural'
	);
	if ( ! equal ) {
		list.push( 'wm-cards--natural' );
	}
	return list.length ? list.join( ' ' ) : undefined;
}
