/**
 * Suche über Einstellungen und Bildschirme mit Synonymen (Plan §10: „Logo größer“ →
 * Kopfbereich › Logo-Größe). Quelle: Registry-Index (`/settings-index`, nur erlaubte Bereiche)
 * und die Bildschirme der App. Ein Treffer springt zur Einstellung und hebt sie hervor.
 */
import { SearchControl } from '@wordpress/components';
import { useEffect, useMemo, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { searchSettings } from '@wir-mittendrin/admin-ui';
import { api } from '../api';
import { useApp } from '../context';
import { SCREEN_INDEX, routeForSetting } from '../screens/index-entries';

/**
 * Nach dem Sprung die Einstellung sichtbar machen und kurz hervorheben.
 *
 * @param {string} id Element-ID.
 */
export function highlight( id ) {
	let tries = 0;
	const attempt = () => {
		const el = document.getElementById( id );
		if ( ! el ) {
			if ( tries++ < 20 ) {
				window.setTimeout( attempt, 150 );
			}
			return;
		}
		el.scrollIntoView( { block: 'center' } );
		el.classList.add( 'is-highlighted' );
		const focusable = el.querySelector( 'input, select, textarea, button' );
		focusable?.focus( { preventScroll: true } );
		window.setTimeout(
			() => el.classList.remove( 'is-highlighted' ),
			2500
		);
	};
	attempt();
}

export default function Search() {
	const { can } = useApp();
	const [ query, setQuery ] = useState( '' );
	const [ registry, setRegistry ] = useState( [] );

	useEffect( () => {
		api( '/settings-index' )
			.then( ( items ) =>
				setRegistry(
					items
						.map( ( item ) => ( {
							id: `${ item.section }-${ item.key }`,
							label: item.label,
							area: item.sectionLabel,
							keywords: [ item.help, ...( item.keywords ?? [] ) ],
							route: routeForSetting( item.section, item.key ),
							target: `vw-setting-${ item.section }-${ item.key }`,
						} ) )
						.filter( ( item ) => item.route )
				)
			)
			.catch( () => setRegistry( [] ) );
	}, [] );

	const index = useMemo(
		() => [
			...SCREEN_INDEX().filter( ( entry ) => can[ entry.task ] ),
			...registry,
		],
		[ registry, can ]
	);
	const hits = useMemo(
		() => searchSettings( index, query ).slice( 0, 7 ),
		[ index, query ]
	);

	return (
		<div className="vw-search">
			<SearchControl
				__nextHasNoMarginBottom
				label={ __( 'Search settings', 'wir-mittendrin' ) }
				placeholder={ __(
					'Search, e.g. “bigger logo”',
					'wir-mittendrin'
				) }
				value={ query }
				onChange={ setQuery }
			/>
			{ query && (
				<div
					className="vw-search__results"
					role="region"
					aria-label={ __( 'Search results', 'wir-mittendrin' ) }
					aria-live="polite"
				>
					{ hits.length ? (
						<ul>
							{ hits.map( ( hit ) => (
								<li key={ hit.id }>
									<a
										href={ `#${ hit.route }` }
										onClick={ () => {
											setQuery( '' );
											if ( hit.target ) {
												highlight( hit.target );
											}
										} }
									>
										<strong>{ hit.label }</strong>
										<span>{ hit.area }</span>
									</a>
								</li>
							) ) }
						</ul>
					) : (
						<p>
							{ __(
								'Nothing found. Try another word or open the help.',
								'wir-mittendrin'
							) }
						</p>
					) }
				</div>
			) }
		</div>
	);
}
