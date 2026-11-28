/**
 * Vorlagenbibliothek im Editor (Plan §9.2, E03, Entwurf 4a, ADR-029).
 *
 * Eigenes Modal statt Core-Inserter: Kategorien, Suche, Favoriten, „Zuletzt verwendet“,
 * „Meine Vorlagen“, Vorschau im aktiven Design (erst gerendert, wenn sichtbar) und eine große
 * Vorschau für Computer, Tablet und Smartphone. Eingefügt wird mit den Aktionen des
 * Block-Editors – Rückgängig, Autospeichern und Revisionen funktionieren wie gewohnt.
 */
import apiFetch from '@wordpress/api-fetch';
import { BlockPreview } from '@wordpress/block-editor';
import { cloneBlock, parse } from '@wordpress/blocks';
import { Button, Modal, SearchControl, Spinner } from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { useEffect, useMemo, useRef, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { Icon, lock, starEmpty, starFilled } from '@wordpress/icons';
import { SegmentedControl } from '@wir-mittendrin/admin-ui';
import {
	ALL,
	FAVORITES,
	MINE,
	RECENT,
	filterItems,
	ownItems,
	pushRecent,
	toggleFavorite,
} from './library-model';

const config = window.wirMittendrinEditor || {};
const DEVICES = () => [
	{ value: 1280, label: __( 'Computer', 'wir-mittendrin' ) },
	{ value: 768, label: __( 'Tablet', 'wir-mittendrin' ) },
	{ value: 390, label: __( 'Smartphone', 'wir-mittendrin' ) },
];

/**
 * Favoriten und Verlauf (Benutzer-Meta `wir_mittendrin_library`).
 */
function useLibraryMeta() {
	const [ meta, setMeta ] = useState( { favorites: [], recent: [] } );
	useEffect( () => {
		apiFetch( { path: '/wp/v2/users/me?context=edit&_fields=meta' } )
			.then( ( user ) =>
				setMeta( {
					favorites: [],
					recent: [],
					...( user?.meta?.wir_mittendrin_library ?? {} ),
				} )
			)
			.catch( () => {} );
	}, [] );
	const save = ( next ) => {
		setMeta( next );
		apiFetch( {
			path: '/wp/v2/users/me',
			method: 'POST',
			data: { meta: { wir_mittendrin_library: next } },
		} ).catch( () => {} );
	};
	return [ meta, save ];
}

/**
 * Vorschau erst rendern, wenn die Kachel sichtbar wird (viele Vorlagen bleiben schnell).
 *
 * @param {Object} props
 * @param {Array}  props.blocks Blöcke.
 * @param {number} props.width  Breite des Darstellungsbereichs.
 */
function LazyPreview( { blocks, width = 1280 } ) {
	const ref = useRef();
	const [ visible, setVisible ] = useState( false );
	useEffect( () => {
		const node = ref.current;
		if ( ! node || typeof window.IntersectionObserver === 'undefined' ) {
			setVisible( true );
			return;
		}
		const observer = new window.IntersectionObserver(
			( entries ) => {
				if ( entries.some( ( e ) => e.isIntersecting ) ) {
					setVisible( true );
					observer.disconnect();
				}
			},
			{ rootMargin: '200px' }
		);
		observer.observe( node );
		return () => observer.disconnect();
	}, [] );
	return (
		<div className="vw-library__thumb" ref={ ref } aria-hidden="true">
			{ visible && blocks.length > 0 ? (
				<BlockPreview blocks={ blocks } viewportWidth={ width } />
			) : (
				<Spinner />
			) }
		</div>
	);
}

function Unavailable( { item } ) {
	return (
		<p className="vw-library__lock">
			{ item.reason === 'plugin'
				? __(
						'Needs the companion plugin “Wir-mittendrin Core”.',
						'wir-mittendrin'
					)
				: __(
						'Needs a module that is switched off.',
						'wir-mittendrin'
					) }{ ' ' }
			{ item.reason === 'module' && config.library?.canManageModules && (
				<a href={ config.library.modulesUrl }>
					{ __( 'Switch on the module', 'wir-mittendrin' ) }
				</a>
			) }
		</p>
	);
}

function Detail( { item, blocks, onBack, onInsert, isFavorite, onFavorite } ) {
	const [ width, setWidth ] = useState( 1280 );
	const heading = useRef();
	useEffect( () => heading.current?.focus(), [] );
	return (
		<div className="vw-library-detail">
			<Button variant="link" onClick={ onBack }>
				{ __( '← Back to the overview', 'wir-mittendrin' ) }
			</Button>
			<h2 tabIndex="-1" ref={ heading }>
				{ item.title }
			</h2>
			{ item.description && <p>{ item.description }</p> }
			{ item.use && (
				<p className="vw-library__use">
					<strong>{ __( 'Good for:', 'wir-mittendrin' ) }</strong>{ ' ' }
					{ item.use }
				</p>
			) }
			<SegmentedControl
				label={ __( 'Preview on', 'wir-mittendrin' ) }
				value={ width }
				onChange={ ( v ) => setWidth( Number( v ) ) }
				options={ DEVICES() }
				hideLabel={ false }
			/>
			<div
				className="vw-library-detail__frame"
				style={ { maxWidth: width === 1280 ? '100%' : `${ width }px` } }
			>
				<BlockPreview blocks={ blocks } viewportWidth={ width } />
			</div>
			<p className="vw-library__hint">
				{ __(
					'The template is inserted with sample texts that you replace afterwards. Existing sections stay unchanged.',
					'wir-mittendrin'
				) }
			</p>
			<div className="vw-library-detail__actions">
				{ item.available === false ? (
					<Unavailable item={ item } />
				) : (
					<Button
						variant="primary"
						onClick={ () => onInsert( item ) }
					>
						{ __( 'Insert this template', 'wir-mittendrin' ) }
					</Button>
				) }
				{ ! item.mine && (
					<Button
						icon={ isFavorite ? starFilled : starEmpty }
						onClick={ () => onFavorite( item ) }
						aria-pressed={ isFavorite }
					>
						{ isFavorite
							? __( 'Remove from favourites', 'wir-mittendrin' )
							: __( 'Add to favourites', 'wir-mittendrin' ) }
					</Button>
				) }
			</div>
		</div>
	);
}

/**
 * Bibliothek als Modal.
 *
 * @param {Object}   props
 * @param {Function} props.onClose  Schließen.
 * @param {Function} props.onInsert Erhält (Blöcke, Vorlage).
 */
export default function Library( { onClose, onInsert } ) {
	const data = config.library ?? { categories: [], items: [] };
	const postType = useSelect(
		( select ) => select( 'core/editor' ).getCurrentPostType(),
		[]
	);
	const { patterns, own } = useSelect( ( select ) => {
		const core = select( coreStore );
		const user = core.getCurrentUser();
		return {
			patterns: core.getBlockPatterns() ?? [],
			own: user?.id
				? core.getEntityRecords( 'postType', 'wp_block', {
						per_page: 100,
						author: user.id,
						context: 'edit',
					} )
				: null,
		};
	}, [] );
	const [ meta, saveMeta ] = useLibraryMeta();
	const [ category, setCategory ] = useState( ALL );
	const [ query, setQuery ] = useState( '' );
	const [ detail, setDetail ] = useState( null );

	const contentByName = useMemo( () => {
		const map = {};
		patterns.forEach( ( p ) => {
			map[ p.name ] = p.content;
		} );
		return map;
	}, [ patterns ] );

	const items = useMemo( () => {
		const library = data.items
			.filter(
				( i ) =>
					! i.postTypes?.length || i.postTypes.includes( postType )
			)
			.map( ( i ) => ( {
				...i,
				content: contentByName[ i.name ] ?? '',
			} ) );
		return [ ...library, ...ownItems( own ?? [] ) ];
	}, [ data.items, contentByName, own, postType ] );

	const blocksOf = useMemo( () => {
		const cache = new Map();
		// Nach Inhalt zwischenspeichern: Beim ersten Öffnen sind die Inhalte der Vorlagen
		// eventuell noch nicht geladen – dann darf keine leere Liste hängen bleiben.
		return ( item ) => {
			if ( ! item.content ) {
				return [];
			}
			if ( ! cache.has( item.content ) ) {
				cache.set( item.content, parse( item.content ) );
			}
			return cache.get( item.content );
		};
	}, [] );

	const list = filterItems( items, {
		category,
		query,
		favorites: meta.favorites,
		recent: meta.recent,
	} );

	const insert = ( item ) => {
		if ( item.available === false ) {
			return;
		}
		saveMeta( pushRecent( meta, item.name ) );
		// Immer neue Blöcke (eigene clientIds): Die Vorschau nutzt dieselbe Vorlage, und
		// eine Vorlage kann mehrfach eingefügt werden.
		onInsert(
			blocksOf( item ).map( ( block ) => cloneBlock( block ) ),
			item
		);
	};
	const favorite = ( item ) => saveMeta( toggleFavorite( meta, item.name ) );

	const categories = [
		{ slug: ALL, label: __( 'All', 'wir-mittendrin' ) },
		{ slug: FAVORITES, label: __( 'Favourites', 'wir-mittendrin' ) },
		{ slug: RECENT, label: __( 'Recently used', 'wir-mittendrin' ) },
		...data.categories,
		{ slug: MINE, label: __( 'My templates', 'wir-mittendrin' ) },
	];

	return (
		<Modal
			title={ __( 'Add section', 'wir-mittendrin' ) }
			onRequestClose={ onClose }
			size="fill"
			className="vw-library-modal vwa-scope"
		>
			{ detail ? (
				<Detail
					item={ detail }
					blocks={ blocksOf( detail ) }
					onBack={ () => setDetail( null ) }
					onInsert={ insert }
					isFavorite={ meta.favorites.includes( detail.name ) }
					onFavorite={ favorite }
				/>
			) : (
				<div className="vw-library">
					<nav
						className="vw-library__cats"
						aria-label={ __( 'Categories', 'wir-mittendrin' ) }
					>
						<ul>
							{ categories.map( ( cat ) => (
								<li key={ cat.slug }>
									<Button
										variant={
											cat.slug === category
												? 'primary'
												: 'tertiary'
										}
										onClick={ () =>
											setCategory( cat.slug )
										}
										aria-pressed={ cat.slug === category }
									>
										{ cat.label }
									</Button>
								</li>
							) ) }
						</ul>
					</nav>
					<div>
						<SearchControl
							__nextHasNoMarginBottom
							label={ __( 'Search templates', 'wir-mittendrin' ) }
							value={ query }
							onChange={ setQuery }
						/>
						<p className="vw-library__count" aria-live="polite">
							{ sprintf(
								/* translators: %d: number of templates. */
								_n(
									'%d template · shown in the active design',
									'%d templates · shown in the active design',
									list.length,
									'wir-mittendrin'
								),
								list.length
							) }
						</p>
						{ list.length === 0 && (
							<p className="vw-library__empty">
								{ category === MINE
									? __(
											'You have not saved any templates yet. In the page structure, choose “Save as template” for a section.',
											'wir-mittendrin'
										)
									: __(
											'No template matches. Try a different word or choose “All”.',
											'wir-mittendrin'
										) }
							</p>
						) }
						<ul className="vw-library__grid">
							{ list.map( ( item ) => (
								<li
									key={ item.name }
									className={
										'vw-library__item' +
										( item.available === false
											? ' is-locked'
											: '' )
									}
								>
									<button
										type="button"
										className="vw-library__open"
										onClick={ () => setDetail( item ) }
										aria-label={ sprintf(
											/* translators: %s: template name. */
											__(
												'Preview “%s”',
												'wir-mittendrin'
											),
											item.title
										) }
									>
										{ item.preview ? (
											// Statisches Vorschaubild (Design „Gemeinschaft“); die
											// große Vorschau zeigt das aktive Design.
											<span
												className="vw-library__thumb is-static"
												aria-hidden="true"
											>
												<img
													src={ item.preview }
													alt=""
													loading="lazy"
												/>
											</span>
										) : (
											<LazyPreview
												blocks={ blocksOf( item ) }
											/>
										) }
									</button>
									<span className="vw-library__title">
										{ item.available === false && (
											<Icon
												icon={ lock }
												size={ 18 }
												className="vw-library__lockicon"
											/>
										) }
										{ item.title }
									</span>
									{ item.use && (
										<span className="vw-library__use">
											{ item.use }
										</span>
									) }
									{ item.available === false ? (
										<Unavailable item={ item } />
									) : (
										<div className="vw-library__actions">
											<Button
												variant="secondary"
												size="compact"
												onClick={ () => insert( item ) }
												aria-label={ sprintf(
													/* translators: %s: template name. */
													__(
														'Insert “%s”',
														'wir-mittendrin'
													),
													item.title
												) }
											>
												{ __(
													'Insert',
													'wir-mittendrin'
												) }
											</Button>
											{ ! item.mine && (
												<Button
													size="compact"
													icon={
														meta.favorites.includes(
															item.name
														)
															? starFilled
															: starEmpty
													}
													label={ sprintf(
														/* translators: %s: template name. */
														__(
															'Favourite: %s',
															'wir-mittendrin'
														),
														item.title
													) }
													aria-pressed={ meta.favorites.includes(
														item.name
													) }
													onClick={ () =>
														favorite( item )
													}
												/>
											) }
										</div>
									) }
								</li>
							) ) }
						</ul>
					</div>
				</div>
			) }
		</Modal>
	);
}
