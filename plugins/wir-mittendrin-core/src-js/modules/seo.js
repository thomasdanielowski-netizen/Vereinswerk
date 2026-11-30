/**
 * Panel „Suchmaschinen“ (A31.06): eigene Beschreibung mit Längenhinweis. Nur ohne SEO-Plugin.
 */
import { __, sprintf } from '@wordpress/i18n';
import { TextareaControl } from '@wordpress/components';

export const DESCRIPTION_MAX = 160;

/**
 * Hinweis zur Länge einer Beschreibung.
 *
 * @param {string} text Beschreibung.
 * @return {string} Hinweis.
 */
export function lengthHint( text ) {
	const n = ( text || '' ).trim().length;
	if ( n === 0 ) {
		return __(
			'Empty: the beginning of the text is used.',
			'wir-mittendrin-core'
		);
	}
	if ( n > DESCRIPTION_MAX ) {
		return sprintf(
			/* translators: 1: number of characters, 2: recommended maximum. */
			__(
				'%1$d characters – search engines usually show about %2$d. The rest is cut off.',
				'wir-mittendrin-core'
			),
			n,
			DESCRIPTION_MAX
		);
	}
	return sprintf(
		/* translators: 1: number of characters, 2: recommended maximum. */
		__( '%1$d of about %2$d characters.', 'wir-mittendrin-core' ),
		n,
		DESCRIPTION_MAX
	);
}

export function SeoPanel( { meta, set } ) {
	const value = meta.wm_meta_description || '';
	return (
		<TextareaControl
			__nextHasNoMarginBottom
			label={ __(
				'Description for search engines',
				'wir-mittendrin-core'
			) }
			help={ lengthHint( value ) }
			rows={ 3 }
			value={ value }
			onChange={ ( v ) => set( 'wm_meta_description', v ) }
		/>
	);
}
