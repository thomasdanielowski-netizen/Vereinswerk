/**
 * Prüfungen vor dem Veröffentlichen (Plan §9, A29.25–27, A14.31/32, Phase 4b-2).
 *
 * Reine Funktionen über den Blockbaum: Sie liefern Hinweise, blockieren aber nie. Texte
 * werden in der Oberfläche übersetzt; hier stehen nur Kennungen und Zahlen.
 */
import { AA, contrast } from '../../../../packages/contrast/index.js';

export const PLACEHOLDER_PATH = '/assets/images/vorlagen/';
export const LONG_PARAGRAPH_WORDS = 120;

const IMAGE_BLOCKS = [ 'core/image', 'core/media-text' ];

/**
 * Alle Blöcke in Dokumentreihenfolge (Tiefensuche).
 *
 * @param {Array} blocks Blöcke.
 * @return {Array} Flache Liste.
 */
export function flatten( blocks = [] ) {
	const out = [];
	const walk = ( list ) =>
		list.forEach( ( block ) => {
			out.push( block );
			walk( block.innerBlocks ?? [] );
		} );
	walk( blocks );
	return out;
}

/**
 * Sichtbarer Text eines Rich-Text-Werts (ohne Tags).
 *
 * @param {*} value Wert (String oder RichTextData).
 */
export function plainText( value ) {
	return String( value ?? '' )
		.replace( /<[^>]*>/g, ' ' )
		.replace( /&nbsp;/g, ' ' )
		.replace( /\s+/g, ' ' )
		.trim();
}

/**
 * Bildadresse und Alternativtext eines Bild-Blocks.
 *
 * @param {Object} block Block.
 */
function imageOf( block ) {
	if ( block.name === 'core/media-text' ) {
		return block.attributes.mediaType === 'image'
			? { url: block.attributes.mediaUrl, alt: block.attributes.mediaAlt }
			: null;
	}
	return { url: block.attributes.url, alt: block.attributes.alt };
}

/**
 * Bilder ohne Alternativtext (A14.32).
 *
 * @param {Array} blocks Blöcke.
 */
export function missingAlt( blocks ) {
	return flatten( blocks )
		.filter( ( b ) => IMAGE_BLOCKS.includes( b.name ) )
		.filter( ( b ) => {
			const image = imageOf( b );
			return image?.url && ! String( image.alt ?? '' ).trim();
		} )
		.map( ( b ) => ( { type: 'alt', clientId: b.clientId } ) );
}

/**
 * Platzhalterbilder aus Vorlagen, die noch nicht ersetzt wurden.
 *
 * @param {Array} blocks Blöcke.
 */
export function placeholderImages( blocks ) {
	return flatten( blocks )
		.filter( ( b ) => {
			if ( b.name === 'core/cover' ) {
				return String( b.attributes.url ?? '' ).includes(
					PLACEHOLDER_PATH
				);
			}
			return (
				IMAGE_BLOCKS.includes( b.name ) &&
				String( imageOf( b )?.url ?? '' ).includes( PLACEHOLDER_PATH )
			);
		} )
		.map( ( b ) => ( { type: 'placeholder', clientId: b.clientId } ) );
}

/**
 * Gekennzeichnete Textplatzhalter aus Vorlagen (A09.30, Klasse `wm-placeholder`), die noch
 * Text in eckigen Klammern enthalten – z. B. im Impressum „[Registernummer]“.
 *
 * @param {Array} blocks Blöcke.
 */
export function placeholderTexts( blocks ) {
	return flatten( blocks )
		.filter(
			( b ) =>
				String( b.attributes?.className ?? '' )
					.split( /\s+/ )
					.includes( 'wm-placeholder' ) &&
				/\[[^\]]+\]/.test( plainText( b.attributes?.content ) )
		)
		.map( ( b ) => ( { type: 'placeholder-text', clientId: b.clientId } ) );
}

/**
 * Beispieleinträge im Block „Downloads“ aus Vorlagen (ohne Datei aus der Mediathek).
 *
 * @param {Array} blocks Blöcke.
 */
export function placeholderDownloads( blocks ) {
	return flatten( blocks )
		.filter(
			( b ) =>
				b.name === 'wir-mittendrin/downloads' &&
				( b.attributes?.files ?? [] ).some(
					( f ) => ! f?.id || ! f?.url || f.url === '#'
				)
		)
		.map( ( b ) => ( {
			type: 'placeholder-download',
			clientId: b.clientId,
		} ) );
}

/**
 * Überschriftenhierarchie (A29.25): übersprungene Ebenen, weitere Hauptüberschriften,
 * leere Überschriften.
 *
 * @param {Array}   blocks    Blöcke.
 * @param {boolean} titleIsH1 Der Seitentitel ist bereits die Hauptüberschrift (H1).
 */
export function headingIssues( blocks, titleIsH1 = true ) {
	const issues = [];
	let previous = titleIsH1 ? 1 : 0;
	let h1 = titleIsH1 ? 1 : 0;
	flatten( blocks )
		.filter( ( b ) => b.name === 'core/heading' )
		.forEach( ( b ) => {
			if ( ! plainText( b.attributes.content ) ) {
				issues.push( { type: 'heading-empty', clientId: b.clientId } );
				return;
			}
			const level = Number( b.attributes.level ?? 2 );
			if ( level === 1 ) {
				h1++;
				if ( h1 > 1 ) {
					issues.push( {
						type: 'heading-h1',
						clientId: b.clientId,
					} );
				}
			}
			if ( previous > 0 && level > previous + 1 ) {
				issues.push( {
					type: 'heading-skip',
					clientId: b.clientId,
					from: previous,
					to: level,
				} );
			}
			previous = level;
		} );
	return issues;
}

/**
 * Links in einem Rich-Text-Wert.
 *
 * @param {*} value Wert.
 * @return {string[]} Ziele ('' für Links ohne Ziel).
 */
export function linksIn( value ) {
	const html = String( value ?? '' );
	const out = [];
	const re = /<a\b([^>]*)>/gi;
	let match;
	while ( ( match = re.exec( html ) ) ) {
		const href = match[ 1 ].match( /href\s*=\s*"([^"]*)"/i );
		out.push( href ? href[ 1 ].trim() : '' );
	}
	return out;
}

const isEmptyTarget = ( url ) => {
	const value = String( url ?? '' ).trim();
	return value === '' || value === '#';
};

/**
 * Links und Buttons ohne Ziel sowie Links auf PDF-Dateien (A29.27).
 *
 * @param {Array} blocks Blöcke.
 */
export function linkIssues( blocks ) {
	const issues = [];
	flatten( blocks ).forEach( ( b ) => {
		const targets = [];
		if ( b.name === 'core/button' ) {
			targets.push( b.attributes.url ?? '' );
		}
		if ( b.name === 'core/file' ) {
			targets.push( b.attributes.href ?? '' );
		}
		[ 'content', 'text', 'citation' ].forEach( ( key ) => {
			if (
				b.attributes?.[ key ] !== undefined &&
				b.name !== 'core/button'
			) {
				targets.push( ...linksIn( b.attributes[ key ] ) );
			}
		} );
		if ( targets.some( isEmptyTarget ) ) {
			issues.push( { type: 'link-empty', clientId: b.clientId } );
		}
		if ( targets.some( ( t ) => /\.pdf(\?|#|$)/i.test( t ) ) ) {
			issues.push( { type: 'pdf', clientId: b.clientId } );
		}
	} );
	return issues;
}

/**
 * Feste Höhen in Pixeln an Bereichen, Titelbildern und Spalten (W10.05): Bei 200 % Schrift
 * (Werkzeugleiste) oder Browser-Zoom kann Text darin knapp werden. Mindesthöhen in vh, rem
 * oder em sind unkritisch; nur feste Höhen (`height`) und Mindesthöhen in px über 600 px
 * werden gemeldet.
 *
 * @param {Array} blocks Blöcke.
 */
export function fixedSizeIssues( blocks ) {
	const px = ( v ) => /^\s*\d+(\.\d+)?px\s*$/i.test( String( v ?? '' ) );
	const large = ( v ) => px( v ) && parseFloat( v ) > 600;
	return flatten( blocks )
		.filter( ( b ) => {
			const d = b.attributes?.style?.dimensions ?? {};
			if ( px( d.height ) ) {
				return true;
			}
			if ( b.name === 'core/cover' ) {
				return (
					( b.attributes.minHeightUnit ?? 'px' ) === 'px' &&
					Number( b.attributes.minHeight ) > 600
				);
			}
			return large( d.minHeight );
		} )
		.map( ( b ) => ( { type: 'fixed-size', clientId: b.clientId } ) );
}

const textOf = ( html ) =>
	String( html ?? '' )
		.replace( /<img\b[^>]*\balt\s*=\s*"([^"]+)"[^>]*>/gi, ' $1 ' )
		.replace( /<[^>]+>/g, '' )
		.replace( /&nbsp;/g, ' ' )
		.trim();

/**
 * Bedienelemente ohne Namen (W10.06, W10.07): Buttons ohne Text, Links ohne Text und
 * eingebettete Rahmen (iframe) im HTML-Block ohne Titel.
 *
 * @param {Array} blocks Blöcke.
 */
export function controlIssues( blocks ) {
	const issues = [];
	flatten( blocks ).forEach( ( b ) => {
		if ( b.name === 'core/button' && ! textOf( b.attributes.text ) ) {
			issues.push( { type: 'button-no-text', clientId: b.clientId } );
			return;
		}
		[ 'content', 'text', 'citation' ].forEach( ( key ) => {
			const html = String( b.attributes?.[ key ] ?? '' );
			const re = /<a\b[^>]*>([\s\S]*?)<\/a>/gi;
			let match;
			while ( ( match = re.exec( html ) ) ) {
				if (
					! textOf( match[ 1 ] ) &&
					! /aria-label\s*=\s*"[^"]+"/i.test( match[ 0 ] )
				) {
					issues.push( {
						type: 'link-no-text',
						clientId: b.clientId,
					} );
					return;
				}
			}
		} );
		if ( b.name === 'core/html' ) {
			const frames =
				String( b.attributes.content ?? '' ).match(
					/<iframe\b[^>]*>/gi
				) ?? [];
			if (
				frames.some( ( f ) => ! /\btitle\s*=\s*"[^"]+"/i.test( f ) )
			) {
				issues.push( { type: 'iframe-title', clientId: b.clientId } );
			}
		}
	} );
	return issues;
}

/**
 * Farbe eines Blocks auflösen (eigener Wert oder Palette).
 *
 * @param {Object} attributes Attribute.
 * @param {string} kind       'text' oder 'background'.
 * @param {Object} palette    Slug => Farbe.
 */
function colorOf( attributes, kind, palette ) {
	const custom = attributes.style?.color?.[ kind ];
	if ( custom && ! String( custom ).startsWith( 'var:' ) ) {
		return custom;
	}
	const slug =
		kind === 'text' ? attributes.textColor : attributes.backgroundColor;
	if ( slug && palette[ slug ] ) {
		return palette[ slug ];
	}
	if ( custom && String( custom ).startsWith( 'var:preset|color|' ) ) {
		return palette[ String( custom ).split( '|' ).pop() ] ?? null;
	}
	return null;
}

/**
 * Schwacher Kontrast eigener Text-/Hintergrundfarben (nur dort, wo beide am Block gesetzt sind).
 *
 * @param {Array}  blocks  Blöcke.
 * @param {Object} palette Slug => Farbe.
 */
export function contrastIssues( blocks, palette = {} ) {
	return flatten( blocks )
		.map( ( b ) => {
			const fg = colorOf( b.attributes ?? {}, 'text', palette );
			const bg = colorOf( b.attributes ?? {}, 'background', palette );
			if ( ! fg || ! bg ) {
				return null;
			}
			const ratio = contrast( fg, bg );
			return ratio !== null && ratio < AA.text
				? { type: 'contrast', clientId: b.clientId, ratio }
				: null;
		} )
		.filter( Boolean );
}

/**
 * Sehr lange Absätze (Hinweis zur verständlichen Textgestaltung, A29.26).
 *
 * @param {Array}  blocks Blöcke.
 * @param {number} words  Grenze.
 */
export function longParagraphs( blocks, words = LONG_PARAGRAPH_WORDS ) {
	return flatten( blocks )
		.filter( ( b ) => b.name === 'core/paragraph' )
		.filter(
			( b ) =>
				plainText( b.attributes.content ).split( ' ' ).filter( Boolean )
					.length > words
		)
		.map( ( b ) => ( { type: 'long-text', clientId: b.clientId } ) );
}

/**
 * Karten derselben Reihe mit deutlich mehr Text als die anderen (Plan §12, A13.46, E06.10):
 * abgeschnitten wird nie etwas, aber das Raster wirkt unruhig.
 *
 * @param {Array}  blocks Blöcke.
 * @param {number} factor Ab welchem Vielfachen des Medians gewarnt wird.
 * @param {number} min    Mindestlänge (Zeichen), darunter nie.
 * @return {Array} Hinweise { type: 'card-long', clientId }.
 */
export function cardLengthIssues( blocks, factor = 2, min = 160 ) {
	const issues = [];
	const isCard = ( b ) =>
		[ 'core/group', 'core/column' ].includes( b.name ) &&
		/\bis-style-karte/.test( b.attributes?.className || '' );
	const cardText = ( card ) =>
		flatten( card.innerBlocks )
			.filter( ( b ) => b.name === 'core/paragraph' )
			.map( ( b ) => plainText( b.attributes.content ) )
			.join( ' ' ).length;
	for ( const container of flatten( blocks ) ) {
		const cards = ( container.innerBlocks || [] )
			.map( ( child ) =>
				// In Spalten steckt die Karte in der Spalte.
				child.name === 'core/column' &&
				! isCard( child ) &&
				child.innerBlocks?.length === 1 &&
				isCard( child.innerBlocks[ 0 ] )
					? child.innerBlocks[ 0 ]
					: child
			)
			.filter( isCard );
		if ( cards.length < 2 ) {
			continue;
		}
		const lengths = cards.map( cardText );
		const sorted = [ ...lengths ].sort( ( a, b ) => a - b );
		const median = sorted[ Math.floor( ( sorted.length - 1 ) / 2 ) ];
		cards.forEach( ( card, i ) => {
			if ( lengths[ i ] >= min && lengths[ i ] > median * factor ) {
				issues.push( { type: 'card-long', clientId: card.clientId } );
			}
		} );
	}
	return issues;
}

/**
 * Alle Prüfungen.
 *
 * @param {Array}  blocks  Blöcke.
 * @param {Object} options { titleIsH1, palette }.
 */
export function runChecks( blocks, options = {} ) {
	return [
		...missingAlt( blocks ),
		...placeholderImages( blocks ),
		...placeholderTexts( blocks ),
		...placeholderDownloads( blocks ),
		...headingIssues( blocks, options.titleIsH1 ?? true ),
		...linkIssues( blocks ),
		...controlIssues( blocks ),
		...fixedSizeIssues( blocks ),
		...contrastIssues( blocks, options.palette ?? {} ),
		...longParagraphs( blocks ),
		...cardLengthIssues( blocks ),
	];
}

/**
 * Hinweise zu einem Bild (A14.31): Dateigröße, Breite für die Verwendung, Format.
 *
 * @param {Object} media { filesize, width, mime }.
 * @param {string} align Ausrichtung des Blocks ('full', 'wide', …).
 * @return {string[]} Kennungen: 'large-file', 'too-small', 'png-photo'.
 */
export function imageHints( media, align = '' ) {
	if ( ! media ) {
		return [];
	}
	const hints = [];
	const size = Number( media.filesize ?? 0 );
	const width = Number( media.width ?? 0 );
	if ( size > 1024 * 1024 ) {
		hints.push( 'large-file' );
	}
	const needed = { full: 1600, wide: 1200 }[ align ] ?? 0;
	if ( needed && width && width < needed ) {
		hints.push( 'too-small' );
	}
	if ( media.mime === 'image/png' && size > 500 * 1024 ) {
		hints.push( 'png-photo' );
	}
	return hints;
}
