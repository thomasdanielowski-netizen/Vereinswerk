/**
 * Markdown der Handbücher in HTML umwandeln (gemeinsam für build-pdf.mjs und check-handbuch.mjs).
 */
import MarkdownIt from 'markdown-it';

/**
 * Sprungmarke wie bei GitHub: Kleinbuchstaben, Satzzeichen weg, Leerzeichen zu Bindestrich.
 *
 * @param {string} text Überschrift.
 */
export function slug( text ) {
	return text
		.trim()
		.toLowerCase()
		.replace( /[^\p{L}\p{N}\s_-]/gu, '' )
		.replace( /\s/g, '-' );
}

/**
 * Markdown in HTML umwandeln; Überschriften bekommen Sprungmarken.
 *
 * @param {string} md Markdown.
 */
export function render( md ) {
	const mdi = new MarkdownIt( {
		html: false,
		linkify: false,
		typographer: false,
	} );
	const used = new Map();
	mdi.core.ruler.push( 'anchors', ( state ) => {
		state.tokens.forEach( ( token, i ) => {
			if ( 'heading_open' !== token.type ) {
				return;
			}
			const text = state.tokens[ i + 1 ].children
				.map( ( t ) => t.content )
				.join( '' );
			let id = slug( text );
			const n = used.get( id ) || 0;
			used.set( id, n + 1 );
			if ( n ) {
				id = `${ id }-${ n }`;
			}
			token.attrSet( 'id', id );
		} );
	} );
	return mdi.render( md );
}
