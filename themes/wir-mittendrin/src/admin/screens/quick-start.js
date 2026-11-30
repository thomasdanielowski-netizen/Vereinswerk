/**
 * Schnellstart (A07.20–30, ADR-028): vier geführte Abläufe mit 2–4 Schritten, die in einem
 * Entwurf mit passender Vorlage enden und den Editor öffnen. Nichts wird veröffentlicht.
 */
import apiFetch from '@wordpress/api-fetch';
import {
	Button,
	CheckboxControl,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { useEffect, useRef, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import { chevronDown, chevronUp } from '@wordpress/icons';
import { ChoiceTiles } from '@wir-mittendrin/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';
import { go } from '../router';
import MediaPicker, { openMediaMultiple } from '../components/media-picker';
import { LoadError, Loading } from '../components/screen-states';
import { moduleFlows } from './quick-start-modules';

/**
 * Verfügbare Abläufe je nach Rechten.
 *
 * @param {Object}   can     Rechte.
 * @param {string[]} modules Eingeschaltete Inhaltsmodule, deren Einträge die Person anlegen darf.
 */
export const flows = ( can, modules = [] ) =>
	[
		can.manage && {
			id: 'startseite',
			title: __( 'Create a home page', 'wir-mittendrin' ),
			description: __(
				'Choose a layout – we create a draft with sample content.',
				'wir-mittendrin'
			),
		},
		can.content && {
			id: 'seite',
			title: __( 'Create a page', 'wir-mittendrin' ),
			description: __(
				'Title, layout, menu – and you can start writing.',
				'wir-mittendrin'
			),
		},
		can.content && {
			id: 'beitrag',
			title: __( 'Write a post', 'wir-mittendrin' ),
			description: __(
				'For news, reports and announcements.',
				'wir-mittendrin'
			),
		},
		can.content && {
			id: 'galerie',
			title: __( 'My first image gallery', 'wir-mittendrin' ),
			description: __(
				'Choose photos and a layout – a page with your gallery is created.',
				'wir-mittendrin'
			),
		},
		modules.includes( 'projects' ) && {
			id: 'projekt',
			title: __( 'My first funded project', 'wir-mittendrin' ),
			description: __(
				'Name, short description and status – the project appears in all project overviews.',
				'wir-mittendrin'
			),
		},
		modules.includes( 'events' ) && {
			id: 'veranstaltung',
			title: __( 'My first event', 'wir-mittendrin' ),
			description: __(
				'Title, date and venue – the event appears in the calendar and the lists of dates.',
				'wir-mittendrin'
			),
		},
		modules.includes( 'people' ) && {
			id: 'vorstand',
			title: __( 'My first board member', 'wir-mittendrin' ),
			description: __(
				'Name and role – the person appears on the board page.',
				'wir-mittendrin'
			),
		},
		modules.includes( 'donations' ) && {
			id: 'spendenseite',
			title: __( 'My donation page', 'wir-mittendrin' ),
			description: __(
				'Bank details with QR code, purpose and example amounts – a page asking for donations.',
				'wir-mittendrin'
			),
		},
		modules.includes( 'forms' ) && {
			id: 'kontaktseite',
			title: __( 'My contact page', 'wir-mittendrin' ),
			description: __(
				'A contact form with your email address and your contact details.',
				'wir-mittendrin'
			),
		},
		can.design && {
			id: 'navigation',
			title: __( 'Add pages to the menu', 'wir-mittendrin' ),
			description: __(
				'Choose pages and put them in order.',
				'wir-mittendrin'
			),
		},
	].filter( Boolean );

function Frame( { title, step, total, onBack, children, actions } ) {
	const ref = useRef();
	useEffect( () => {
		ref.current?.focus();
	}, [ step ] );
	return (
		<div className="vw-wizard vw-wizard--narrow">
			<div className="vw-wizard__top">
				<span className="vw-wizard__brand">
					{ __( 'Quick start', 'wir-mittendrin' ) }
				</span>
				<Button variant="tertiary" onClick={ () => go( '/' ) }>
					{ __( 'Cancel', 'wir-mittendrin' ) }
				</Button>
			</div>
			<section
				className="vw-wizard__panel vw-card vw-card--pad"
				aria-labelledby="vw-step-title"
			>
				{ total > 0 && (
					<p className="vw-muted">
						{ sprintf(
							/* translators: 1: current step, 2: number of steps. */
							__( 'Step %1$d of %2$d', 'wir-mittendrin' ),
							step + 1,
							total
						) }
					</p>
				) }
				<h1
					id="vw-step-title"
					className="vw-wizard__title"
					tabIndex="-1"
					ref={ ref }
				>
					{ title }
				</h1>
				{ children }
				<div className="vw-wizard__actions">
					{ onBack && (
						<Button variant="tertiary" onClick={ onBack }>
							{ __( 'Back', 'wir-mittendrin' ) }
						</Button>
					) }
					<span className="vw-wizard__spacer" />
					{ actions }
				</div>
			</section>
		</div>
	);
}

function Choose() {
	const { can, config } = useApp();
	return (
		<Frame title={ __( 'What would you like to do?', 'wir-mittendrin' ) }>
			<ul className="vw-quickstart">
				{ flows( can, config.modules ).map( ( f ) => (
					<li key={ f.id }>
						<a href={ `#/schnellstart/${ f.id }` }>
							<strong>{ f.title }</strong>
							<span>{ f.description }</span>
						</a>
					</li>
				) ) }
			</ul>
		</Frame>
	);
}

/**
 * Gemeinsamer Ablauf: Schritte anzeigen, am Ende anlegen und den Editor öffnen.
 *
 * @param {Object}       props
 * @param {string}       props.type   Ablauf.
 * @param {Array}        props.steps  [{ title, body, valid }].
 * @param {() => Object} props.data   Liefert die Daten für den Server.
 * @param {Function=}    props.submit Eigene Anlage statt `/quickstart/{type}` (Inhaltsmodule).
 */
export function Flow( { type, steps, data, submit } ) {
	const { notify } = useApp();
	const [ step, setStep ] = useState( 0 );
	const [ busy, setBusy ] = useState( false );
	const current = steps[ step ];
	const last = step === steps.length - 1;

	const create = async () => {
		setBusy( true );
		try {
			const result = submit
				? await submit( data() )
				: await api( `/quickstart/${ type }`, {
						method: 'POST',
						data: data(),
					} );
			if ( result.editUrl ) {
				window.location.href = result.editUrl;
				return;
			}
			notify( __( 'The menu was saved.', 'wir-mittendrin' ) );
			go( '/' );
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		} finally {
			setBusy( false );
		}
	};

	return (
		<Frame
			title={ current.title }
			step={ step }
			total={ steps.length }
			onBack={
				step > 0
					? () => setStep( step - 1 )
					: () => go( '/schnellstart' )
			}
			actions={
				last ? (
					<Button
						variant="primary"
						isBusy={ busy }
						disabled={ busy || current.valid === false }
						onClick={ create }
					>
						{ type === 'navigation'
							? __( 'Save menu', 'wir-mittendrin' )
							: __( 'Create draft and open', 'wir-mittendrin' ) }
					</Button>
				) : (
					<Button
						variant="primary"
						disabled={ current.valid === false }
						onClick={ () => setStep( step + 1 ) }
					>
						{ __( 'Next', 'wir-mittendrin' ) }
					</Button>
				)
			}
		>
			{ current.body }
		</Frame>
	);
}

function useLibrary() {
	const [ library, setLibrary ] = useState( null );
	const [ error, setError ] = useState( null );
	useEffect( () => {
		api( '/library' )
			.then( setLibrary )
			.catch( ( e ) => setError( errorText( e ) ) );
	}, [] );
	return { library, error };
}

const layoutOptions = ( library, category ) =>
	library.items
		.filter(
			( i ) =>
				i.available &&
				( category ? i.categories.includes( category ) : true )
		)
		.map( ( i ) => ( {
			value: i.name,
			label: i.title,
			description: i.description,
			image: i.preview || undefined,
		} ) );

function FrontPageFlow( { preset } ) {
	const { library, error } = useLibrary();
	const [ layout, setLayout ] = useState( preset );
	if ( error ) {
		return <LoadError message={ error } />;
	}
	if ( ! library ) {
		return <Loading />;
	}
	const options = layoutOptions( library, 'wir-mittendrin-startseiten' );
	return (
		<Flow
			type="startseite"
			data={ () => ( { layout: layout || options[ 0 ]?.value } ) }
			steps={ [
				{
					title: __( 'Choose a layout', 'wir-mittendrin' ),
					body: (
						<ChoiceTiles
							label={ __(
								'Layout of the home page',
								'wir-mittendrin'
							) }
							columns={ 3 }
							size="small"
							value={ layout || options[ 0 ]?.value }
							onChange={ setLayout }
							options={ options }
						/>
					),
				},
				{
					title: __( 'Ready to go', 'wir-mittendrin' ),
					body: (
						<div className="vw-stack">
							<p>
								{ __(
									'We now create the home page as a draft and open it in the editor. Replace the sample texts and images with your own.',
									'wir-mittendrin'
								) }
							</p>
							<p className="vw-inline-info">
								{ __(
									'As soon as you publish the page, it becomes the home page of your website. Your current home page stays and can be chosen again at any time.',
									'wir-mittendrin'
								) }
							</p>
						</div>
					),
				},
			] }
		/>
	);
}

function PageFlow( { preset } ) {
	const { can } = useApp();
	const { library, error } = useLibrary();
	const [ title, setTitle ] = useState( '' );
	const [ layout, setLayout ] = useState( preset );
	const [ menu, setMenu ] = useState( true );
	if ( error ) {
		return <LoadError message={ error } />;
	}
	if ( ! library ) {
		return <Loading />;
	}
	const options = [
		{
			value: '',
			label: __( 'Empty page', 'wir-mittendrin' ),
			description: __(
				'Start with a blank page and add sections yourself from the template library.',
				'wir-mittendrin'
			),
		},
		// Ganze Seitenvorlagen (Phase 5b); einzelne Abschnitte gibt es im Editor über die
		// Bibliothek – außer der unter „Seitenlayouts“ gewählte Abschnitt.
		...layoutOptions( library ).filter(
			( o ) =>
				o.value === preset ||
				library.items
					.find( ( i ) => i.name === o.value )
					?.categories.includes( 'wir-mittendrin-seiten' )
		),
	];
	const steps = [
		{
			title: __( 'What is the page called?', 'wir-mittendrin' ),
			valid: title.trim() !== '',
			body: (
				<TextControl
					__nextHasNoMarginBottom
					label={ __( 'Title of the page', 'wir-mittendrin' ) }
					help={ __(
						'For example “Our projects” or “Opening hours”.',
						'wir-mittendrin'
					) }
					value={ title }
					onChange={ setTitle }
				/>
			),
		},
		{
			title: __( 'Choose a page template', 'wir-mittendrin' ),
			body: (
				<ChoiceTiles
					label={ __( 'Page template', 'wir-mittendrin' ) }
					columns={ 3 }
					size="small"
					value={ layout }
					onChange={ setLayout }
					options={ options }
				/>
			),
		},
	];
	if ( can.design ) {
		steps.push( {
			title: __( 'Show it in the menu?', 'wir-mittendrin' ),
			body: (
				<div className="vw-stack">
					<CheckboxControl
						__nextHasNoMarginBottom
						label={ __(
							'Add the page to the menu',
							'wir-mittendrin'
						) }
						help={ __(
							'The menu entry appears as soon as the page is published.',
							'wir-mittendrin'
						) }
						checked={ menu }
						onChange={ setMenu }
					/>
				</div>
			),
		} );
	}
	return (
		<Flow
			type="seite"
			data={ () => ( { title, layout, addToMenu: can.design && menu } ) }
			steps={ steps }
		/>
	);
}

function PostFlow() {
	const [ title, setTitle ] = useState( '' );
	const [ image, setImage ] = useState( { id: 0, url: '' } );
	const [ categories, setCategories ] = useState( null );
	const [ category, setCategory ] = useState( '' );
	useEffect( () => {
		apiFetch( { path: '/wp/v2/categories?per_page=100&_fields=id,name' } )
			.then( setCategories )
			.catch( () => setCategories( [] ) );
	}, [] );
	return (
		<Flow
			type="beitrag"
			data={ () => ( {
				title,
				image: image.id,
				category: Number( category ) || 0,
			} ) }
			steps={ [
				{
					title: __( 'What is the post about?', 'wir-mittendrin' ),
					valid: title.trim() !== '',
					body: (
						<TextControl
							__nextHasNoMarginBottom
							label={ __(
								'Title of the post',
								'wir-mittendrin'
							) }
							help={ __(
								'Short and concrete, for example “Summer festival on 12 July”.',
								'wir-mittendrin'
							) }
							value={ title }
							onChange={ setTitle }
						/>
					),
				},
				{
					title: __( 'Add a picture', 'wir-mittendrin' ),
					body: (
						<div className="vw-stack">
							<MediaPicker
								label={ __(
									'Choose picture',
									'wir-mittendrin'
								) }
								imageUrl={ image.url }
								alt={ __(
									'Selected picture',
									'wir-mittendrin'
								) }
								onSelect={ ( item ) => setImage( item ) }
								onRemove={ () =>
									setImage( { id: 0, url: '' } )
								}
							/>
							<p className="vw-muted">
								{ __(
									'Optional. The picture appears in the news overview and at the top of the post.',
									'wir-mittendrin'
								) }
							</p>
						</div>
					),
				},
				{
					title: __( 'Choose a category', 'wir-mittendrin' ),
					body: categories ? (
						<SelectControl
							__nextHasNoMarginBottom
							label={ __( 'Category', 'wir-mittendrin' ) }
							value={ category }
							onChange={ setCategory }
							options={ [
								{
									value: '',
									label: __(
										'No category',
										'wir-mittendrin'
									),
								},
								...categories.map( ( c ) => ( {
									value: String( c.id ),
									label: c.name,
								} ) ),
							] }
						/>
					) : (
						<Loading />
					),
				},
			] }
		/>
	);
}

/**
 * Reihenfolge ändern.
 *
 * @param {Array}  list  Liste.
 * @param {number} index Position.
 * @param {number} by    -1 oder 1.
 */
export const moveItem = ( list, index, by ) => {
	const target = index + by;
	if ( target < 0 || target >= list.length ) {
		return list;
	}
	const next = [ ...list ];
	[ next[ index ], next[ target ] ] = [ next[ target ], next[ index ] ];
	return next;
};

function NavigationFlow() {
	const [ data, setData ] = useState( null );
	const [ error, setError ] = useState( null );
	const [ chosen, setChosen ] = useState( [] );
	useEffect( () => {
		api( '/quickstart/pages' )
			.then( setData )
			.catch( ( e ) => setError( errorText( e ) ) );
	}, [] );
	if ( error ) {
		return <LoadError message={ error } />;
	}
	if ( ! data ) {
		return <Loading />;
	}
	const candidates = data.pages.filter( ( p ) => ! p.inMenu );
	const title = ( id ) => data.pages.find( ( p ) => p.id === id )?.title;
	return (
		<Flow
			type="navigation"
			data={ () => ( { ids: chosen } ) }
			steps={ [
				{
					title: __(
						'Which pages should be added?',
						'wir-mittendrin'
					),
					valid: chosen.length > 0,
					body:
						candidates.length === 0 ? (
							<p>
								{ __(
									'All pages are already in the menu.',
									'wir-mittendrin'
								) }
							</p>
						) : (
							<fieldset className="vw-stack">
								<legend className="screen-reader-text">
									{ __( 'Pages', 'wir-mittendrin' ) }
								</legend>
								{ candidates.map( ( p ) => (
									<CheckboxControl
										__nextHasNoMarginBottom
										key={ p.id }
										label={
											p.status === 'draft'
												? sprintf(
														/* translators: %s: page title. */
														__(
															'%s (draft – appears after publishing)',
															'wir-mittendrin'
														),
														p.title
													)
												: p.title
										}
										checked={ chosen.includes( p.id ) }
										onChange={ ( on ) =>
											setChosen(
												on
													? [ ...chosen, p.id ]
													: chosen.filter(
															( id ) =>
																id !== p.id
														)
											)
										}
									/>
								) ) }
							</fieldset>
						),
				},
				{
					title: __( 'Put them in order', 'wir-mittendrin' ),
					body: (
						<div className="vw-stack">
							<p className="vw-muted">
								{ __(
									'The new entries are added at the end of the menu in this order.',
									'wir-mittendrin'
								) }
							</p>
							<ol className="vw-order">
								{ chosen.map( ( id, i ) => (
									<li key={ id }>
										<span>{ title( id ) }</span>
										<Button
											icon={ chevronUp }
											label={ sprintf(
												/* translators: %s: page title. */
												__(
													'Move “%s” up',
													'wir-mittendrin'
												),
												title( id )
											) }
											disabled={ i === 0 }
											onClick={ () =>
												setChosen(
													moveItem( chosen, i, -1 )
												)
											}
										/>
										<Button
											icon={ chevronDown }
											label={ sprintf(
												/* translators: %s: page title. */
												__(
													'Move “%s” down',
													'wir-mittendrin'
												),
												title( id )
											) }
											disabled={ i === chosen.length - 1 }
											onClick={ () =>
												setChosen(
													moveItem( chosen, i, 1 )
												)
											}
										/>
									</li>
								) ) }
							</ol>
						</div>
					),
				},
			] }
		/>
	);
}

/**
 * Schnellstart „Meine erste Bildergalerie“ (A07.24): Titel, Bilder, Darstellung.
 */
function GalleryFlow() {
	const { config } = useApp();
	const [ title, setTitle ] = useState( '' );
	const [ images, setImages ] = useState( [] );
	const [ layout, setLayout ] = useState( 'raster' );
	const options = [
		{
			value: 'raster',
			label: __( 'Grid', 'wir-mittendrin' ),
			description: __(
				'Photos in even rows; a click opens the large view.',
				'wir-mittendrin'
			),
		},
		{
			value: 'kacheln',
			label: __( 'Uniform tiles', 'wir-mittendrin' ),
			description: __( 'Square tiles, calm and tidy.', 'wir-mittendrin' ),
		},
		{
			value: 'masonry',
			label: __( 'Masonry', 'wir-mittendrin' ),
			description: __(
				'Each photo in its own format, without cropping.',
				'wir-mittendrin'
			),
		},
		{
			value: 'collage',
			label: __( 'Collage', 'wir-mittendrin' ),
			description: __(
				'One large photo with smaller ones around it.',
				'wir-mittendrin'
			),
		},
		{
			value: 'waagerecht',
			label: __( 'Horizontal row', 'wir-mittendrin' ),
			description: __(
				'Photos side by side, to swipe through.',
				'wir-mittendrin'
			),
		},
		config.pluginActive && {
			value: 'slideshow',
			label: __( 'Slideshow', 'wir-mittendrin' ),
			description: __(
				'One photo at a time with arrows and dots.',
				'wir-mittendrin'
			),
		},
	].filter( Boolean );
	return (
		<Flow
			type="galerie"
			data={ () => ( {
				title,
				ids: images.map( ( i ) => i.id ),
				layout,
			} ) }
			steps={ [
				{
					title: __( 'What is the gallery about?', 'wir-mittendrin' ),
					valid: title.trim() !== '',
					body: (
						<TextControl
							__nextHasNoMarginBottom
							label={ __(
								'Title of the page',
								'wir-mittendrin'
							) }
							help={ __(
								'For example “Summer festival 2026” or “Our garden”.',
								'wir-mittendrin'
							) }
							value={ title }
							onChange={ setTitle }
						/>
					),
				},
				{
					title: __( 'Choose photos', 'wir-mittendrin' ),
					valid: images.length > 0,
					body: (
						<div className="vw-stack">
							<Button
								variant="secondary"
								onClick={ () =>
									openMediaMultiple(
										__( 'Choose photos', 'wir-mittendrin' ),
										setImages
									)
								}
							>
								{ images.length
									? __( 'Change selection', 'wir-mittendrin' )
									: __(
											'Choose photos from the media library',
											'wir-mittendrin'
										) }
							</Button>
							{ images.length > 0 && (
								<>
									<p>
										{ sprintf(
											/* translators: %d: Anzahl der gewählten Fotos. */
											__(
												'%d photos chosen.',
												'wir-mittendrin'
											),
											images.length
										) }
									</p>
									<ul className="vw-thumbs">
										{ images.map( ( i ) => (
											<li key={ i.id }>
												<img
													src={ i.url }
													alt={ i.alt }
												/>
											</li>
										) ) }
									</ul>
								</>
							) }
							<p className="vw-muted">
								{ __(
									'Tip: give each photo a short alternative text in the media library, and the name of the photographer under “Photo credit”.',
									'wir-mittendrin'
								) }
							</p>
						</div>
					),
				},
				{
					title: __(
						'How should the photos be shown?',
						'wir-mittendrin'
					),
					body: (
						<ChoiceTiles
							label={ __( 'Layout', 'wir-mittendrin' ) }
							columns={ 3 }
							size="small"
							value={ layout }
							onChange={ setLayout }
							options={ options }
						/>
					),
				},
			] }
		/>
	);
}

const FLOWS = {
	...moduleFlows( Flow ),
	startseite: FrontPageFlow,
	seite: PageFlow,
	beitrag: PostFlow,
	galerie: GalleryFlow,
	navigation: NavigationFlow,
};

export default function QuickStart( { route } ) {
	const { can, config } = useApp();
	const [ , , id = '', layout = '' ] = route.split( '/' );
	const allowed = flows( can, config.modules ).some( ( f ) => f.id === id );
	const Component = allowed ? FLOWS[ id ] : null;
	const preset = /^[a-z0-9-]+$/.test( layout )
		? `wir-mittendrin/${ layout }`
		: '';
	return Component ? <Component preset={ preset } /> : <Choose />;
}
