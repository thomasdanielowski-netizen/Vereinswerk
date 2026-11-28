/**
 * Kurzbeschreibung eines Abschnitts für den Seitenaufbau (Spike S1, ADR-016).
 * Reine Funktion, per Jest getestet.
 */

const IMAGE_BLOCKS = [ 'core/image', 'core/cover', 'core/media-text' ];

function stripTags( html = '' ) {
	return String( html )
		.replace( /<[^>]*>/g, ' ' )
		.replace( /&nbsp;/g, ' ' )
		.replace( /\s+/g, ' ' )
		.trim();
}

function richText( value ) {
	// RichText-Werte sind Strings oder (ab WP 6.5) RichTextData-Objekte mit toString().
	return stripTags(
		value === undefined || value === null ? '' : String( value )
	);
}

/** Schlüssel der eigenen Angaben in `metadata` (z. B. `hidden`). */
const KEY = 'wir-mittendrin';

/**
 * @param {Object} block Block aus dem Block-Editor-Store.
 * @return {{heading: string, text: string, images: number, buttons: number}} Zusammenfassung.
 */
export function summarizeBlock( block ) {
	const result = { heading: '', text: '', images: 0, buttons: 0 };
	const walk = ( current ) => {
		if ( ! current ) {
			return;
		}
		const { name, attributes = {}, innerBlocks = [] } = current;
		if ( name === 'core/heading' && ! result.heading ) {
			result.heading = richText( attributes.content );
		}
		if ( name === 'core/paragraph' && ! result.text ) {
			result.text = richText( attributes.content );
		}
		if (
			IMAGE_BLOCKS.includes( name ) &&
			( attributes.url ||
				attributes.mediaUrl ||
				attributes.id ||
				attributes.mediaId )
		) {
			result.images++;
		}
		if ( name === 'core/button' ) {
			result.buttons++;
		}
		innerBlocks.forEach( walk );
	};
	walk( block );
	if ( result.text.length > 90 ) {
		result.text =
			result.text.slice( 0, 87 ).replace( /\s+\S*$/, '' ) + ' …';
	}
	return result;
}

/**
 * Ist der Abschnitt ausgeblendet? (Speicherort: metadata.wir-mittendrin.hidden)
 *
 * @param {Object} block Block.
 * @return {boolean} Ausgeblendet.
 */
export function isHidden( block ) {
	return !! block?.attributes?.metadata?.[ KEY ]?.hidden;
}

/**
 * Metadaten mit geändertem Ausblende-Status.
 *
 * @param {Object}  metadata Bisherige Metadaten.
 * @param {boolean} hidden   Neuer Status.
 * @return {Object} Neue Metadaten.
 */
export function withHidden( metadata = {}, hidden ) {
	const own = { ...( metadata[ KEY ] || {} ) };
	if ( hidden ) {
		own.hidden = true;
	} else {
		delete own.hidden;
	}
	const next = { ...metadata, [ KEY ]: own };
	if ( Object.keys( own ).length === 0 ) {
		delete next[ KEY ];
	}
	return next;
}
