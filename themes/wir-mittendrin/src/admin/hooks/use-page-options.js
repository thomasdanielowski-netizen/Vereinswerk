/**
 * Auswahlwerte für Seitenfelder (`ref: page` der Registry): alle Seiten, Entwürfe gekennzeichnet.
 * Genutzt für die Impressum-Seite und die Informationsseiten der Werkzeugleiste.
 */
import { useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import apiFetch from '@wordpress/api-fetch';

/**
 * @param {string} empty Bezeichnung für „keine Seite“ (Wert 0).
 * @return {Object} Wert => Bezeichnung.
 */
export default function usePageOptions( empty ) {
	const [ pages, setPages ] = useState( [] );
	useEffect( () => {
		apiFetch( {
			path: '/wp/v2/pages?per_page=100&status=publish,draft,private&orderby=title&order=asc&_fields=id,title,status',
		} )
			.then( setPages )
			.catch( () => setPages( [] ) );
	}, [] );
	const options = { 0: empty };
	for ( const page of pages ) {
		const title =
			page.title?.rendered?.replace( /<[^>]+>/g, '' ) ||
			__( '(no title)', 'wir-mittendrin' );
		options[ page.id ] =
			page.status === 'publish'
				? title
				: sprintf(
						/* translators: %s: page title. */
						__(
							'%s (draft – appears once published)',
							'wir-mittendrin'
						),
						title
					);
	}
	return options;
}
