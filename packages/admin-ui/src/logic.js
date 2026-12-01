/**
 * Reine Logik der Bedienbausteine (ohne React, per Vitest getestet).
 */
import { __, _n, sprintf } from '@wordpress/i18n';
import { AA, contrast, formatRatio } from '../../contrast/index.js';

/**
 * Kontrastampel: Bewertung eines Farbpaars in Klartext (nicht nur über Farbe, WCAG 1.4.1).
 *
 * @param {string}  foreground Vordergrund.
 * @param {string}  background Hintergrund.
 * @param {boolean} [large]    Große Schrift (≥ 24 px oder ≥ 18,66 px fett).
 * @return {{level: 'good'|'large'|'poor'|'unknown', ratio: string, label: string}} Bewertung.
 */
export function contrastRating( foreground, background, large = false ) {
	const ratio = contrast( foreground, background );
	if ( ratio === null ) {
		return {
			level: 'unknown',
			ratio: '–',
			label: __( 'Cannot be checked', 'wir-mittendrin' ),
		};
	}
	const text = formatRatio( ratio ).replace( '.', ',' ) + ' : 1';
	if ( ratio >= AA.text ) {
		return {
			level: 'good',
			ratio: text,
			label: __( 'Easy to read', 'wir-mittendrin' ),
		};
	}
	if ( ratio >= AA.large ) {
		return large
			? {
					level: 'good',
					ratio: text,
					label: __( 'Easy to read (large text)', 'wir-mittendrin' ),
				}
			: {
					level: 'large',
					ratio: text,
					label: __(
						'Only suitable for large text',
						'wir-mittendrin'
					),
				};
	}
	return {
		level: 'poor',
		ratio: text,
		label: __( 'Hard to read', 'wir-mittendrin' ),
	};
}

/**
 * Suche über Einstellungen mit Synonymen (Plan §10: „Logo größer“ → Kopfbereich › Logo-Größe).
 *
 * @param {Array<{id: string, label: string, area: string, keywords?: string[]}>} index Einträge.
 * @param {string}                                                                query Suchtext.
 * @return {Array} Treffer, beste zuerst.
 */
export function searchSettings( index, query ) {
	const normalize = ( value ) =>
		value
			.toLowerCase()
			.normalize( 'NFD' )
			.replace( /\p{Diacritic}/gu, '' );
	const words = normalize( query ).split( /\s+/ ).filter( Boolean );
	if ( ! words.length ) {
		return [];
	}
	return index
		.map( ( entry ) => {
			// Beschriftung, Bereich, Synonyme und Hilfetext (A05.46, T-UNIT-SEARCH-SETTINGS).
			const haystack = normalize(
				[
					entry.label,
					entry.area,
					...( entry.keywords ?? [] ),
					entry.help ?? '',
				].join( ' ' )
			);
			if ( ! words.every( ( word ) => haystack.includes( word ) ) ) {
				return null;
			}
			const label = normalize( entry.label );
			const score = words.reduce(
				( sum, word ) => sum + ( label.includes( word ) ? 2 : 1 ),
				0
			);
			return { entry, score };
		} )
		.filter( Boolean )
		.sort( ( a, b ) => b.score - a.score )
		.map( ( hit ) => hit.entry );
}

/**
 * Text für das Entwurfsband.
 *
 * @param {number} count Anzahl der Änderungen.
 */
export function draftLabel( count ) {
	if ( count <= 0 ) {
		return __( 'All changes are published.', 'wir-mittendrin' );
	}
	return sprintf(
		/* translators: %d: number of unpublished changes. */
		_n(
			'You are looking at an unpublished draft (%d change).',
			'You are looking at an unpublished draft (%d changes).',
			count,
			'wir-mittendrin'
		),
		count
	);
}
