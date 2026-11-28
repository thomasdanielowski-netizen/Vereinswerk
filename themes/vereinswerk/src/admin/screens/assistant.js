/**
 * Einrichtungsassistent (A07, Plan §11, Entwurf 4a, ADR-028): neun Bildschirme, die alle
 * 13 Punkte aus A07.03–15 abdecken. Fragt nur nach Inhalten und Geschmack, ist überspringbar
 * und später fortsetzbar. Bis „Einrichtung abschließen“ ändert sich an der Webseite nichts;
 * vorhandene Inhalte werden nie überschrieben, neue Seiten entstehen als Entwurf.
 */
import {
	Button,
	CheckboxControl,
	Notice,
	TextControl,
	TextareaControl,
} from '@wordpress/components';
import { useCallback, useEffect, useRef, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { ChoiceTiles } from '@vereinswerk/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';
import { go } from '../router';
import MediaPicker from '../components/media-picker';
import { LoadError, Loading } from '../components/screen-states';
import { DoneArt } from '../illustrations';

const LABELS = () => ( {
	verein: __( 'Your club', 'vereinswerk' ),
	logo: __( 'Logo', 'vereinswerk' ),
	design: __( 'Design', 'vereinswerk' ),
	farben: __( 'Colours and font', 'vereinswerk' ),
	kontakt: __( 'Contact', 'vereinswerk' ),
	seiten: __( 'Pages', 'vereinswerk' ),
	navigation: __( 'Navigation', 'vereinswerk' ),
	startseite: __( 'Home page', 'vereinswerk' ),
	zusammenfassung: __( 'Summary', 'vereinswerk' ),
} );

const CONTACT = [ 'street', 'postal_code', 'city', 'email', 'phone' ];
const MENU_PAGES = [ 'ueber-uns', 'aktuelles', 'spenden', 'kontakt' ];

/**
 * Vorbelegung aus dem aktuellen Stand der Webseite; gespeicherte Auswahl hat Vorrang.
 *
 * @param {Object} site    Stand der Webseite.
 * @param {Object} choices Gespeicherte Auswahl.
 */
export function initialChoices( site, choices = {} ) {
	const pages = {};
	site.pages.forEach( ( p ) => {
		pages[ p.key ] = p.existing ? 'existing' : 'create';
	} );
	return {
		name: site.name,
		description: site.description,
		applyTitle: site.titleIsDefault,
		logo: site.logo.id,
		design: site.design,
		colorSet: 'standard',
		fontPair: 'standard',
		sampleTexts: true,
		menu: site.menu ? 'add' : 'create',
		front: site.front ? 'keep' : 'new',
		frontLayout: site.frontLayouts[ 0 ]?.name ?? '',
		...choices,
		contact: { ...site.contact, ...( choices.contact ?? {} ) },
		pages: { ...pages, ...( choices.pages ?? {} ) },
	};
}

/**
 * Seiten, die tatsächlich neu angelegt werden.
 *
 * @param {Object} site    Stand der Webseite.
 * @param {Object} choices Auswahl.
 */
export function pagesToCreate( site, choices ) {
	return site.pages.filter( ( p ) => choices.pages[ p.key ] === 'create' );
}

/**
 * Kennzeichen einer Design-Kachel.
 *
 * @param {Object} design Design.
 */
const designBadge = ( design ) => {
	if ( design.active ) {
		return __( 'Current', 'vereinswerk' );
	}
	return design.recommended ? __( 'Recommended', 'vereinswerk' ) : undefined;
};

function Radio( { name, value, current, onChange, children } ) {
	const id = `vw-${ name }-${ value }`;
	return (
		<label className="vw-radio" htmlFor={ id }>
			<input
				id={ id }
				type="radio"
				name={ name }
				checked={ current === value }
				onChange={ () => onChange( value ) }
			/>
			<span>{ children }</span>
		</label>
	);
}

function Done( { report, siteUrl } ) {
	return (
		<div className="vw-wizard vw-wizard--done">
			<div className="vw-card vw-card--pad vw-center">
				<DoneArt />
				<h1 className="vw-wizard__title">
					{ __( 'Done! Your website is set up.', 'vereinswerk' ) }
				</h1>
				<ul className="vw-report">
					{ report.map( ( line ) => (
						<li key={ line.id } className={ `is-${ line.status }` }>
							{ line.message }
							{ line.pages && (
								<ul>
									{ line.pages.map( ( p ) => (
										<li key={ p.id }>
											<a href={ p.editUrl }>
												{ sprintf(
													/* translators: %s: page title. */
													__(
														'Edit “%s”',
														'vereinswerk'
													),
													p.title
												) }
											</a>
										</li>
									) ) }
								</ul>
							) }
						</li>
					) ) }
				</ul>
				<p className="vw-muted">
					{ __(
						'New pages are drafts. Check them, replace the placeholder texts and images, and then publish them.',
						'vereinswerk'
					) }
				</p>
				<div className="vw-quick vw-center-row">
					<Button
						variant="primary"
						href={ siteUrl }
						target="_blank"
						rel="noreferrer"
					>
						{ __( 'View website', 'vereinswerk' ) }
					</Button>
					<Button variant="secondary" onClick={ () => go( '/' ) }>
						{ __( 'Go to overview', 'vereinswerk' ) }
					</Button>
				</div>
			</div>
		</div>
	);
}

export default function Assistant() {
	const { config, notify } = useApp();
	const [ data, setData ] = useState( null );
	const [ designs, setDesigns ] = useState( null );
	const [ error, setError ] = useState( null );
	const [ choices, setChoices ] = useState( null );
	const [ step, setStep ] = useState( 0 );
	const [ busy, setBusy ] = useState( false );
	const [ report, setReport ] = useState( null );
	const titleRef = useRef();
	const labels = LABELS();

	const load = useCallback( async () => {
		setError( null );
		try {
			const [ setup, list ] = await Promise.all( [
				api( '/setup' ),
				api( '/designs' ),
			] );
			setData( setup );
			setDesigns( list.designs );
			setChoices( initialChoices( setup.site, setup.state.choices ) );
			setStep(
				setup.state.status === 'done' ? 0 : ( setup.state.step ?? 0 )
			);
		} catch ( e ) {
			setError( errorText( e ) );
		}
	}, [] );

	useEffect( () => {
		load();
	}, [ load ] );

	useEffect( () => {
		titleRef.current?.focus();
	}, [ step ] );

	if ( error ) {
		return <LoadError message={ error } onRetry={ load } />;
	}
	if ( ! data || ! choices || ! designs ) {
		return <Loading />;
	}
	if ( report ) {
		return <Done report={ report } siteUrl={ config.siteUrl } />;
	}

	const { site, steps, state } = data;
	const id = steps[ step ];
	const set = ( patch ) => setChoices( { ...choices, ...patch } );
	const design = designs.find( ( d ) => d.slug === choices.design );

	const persist = async ( nextStep, mark, extra = {} ) => {
		const done = new Set( state.done );
		const skipped = new Set( state.skipped );
		if ( mark === 'done' ) {
			done.add( id );
			skipped.delete( id );
		} else if ( mark === 'skipped' ) {
			skipped.add( id );
			done.delete( id );
		}
		try {
			const next = await api( '/setup', {
				method: 'POST',
				data: {
					step: nextStep,
					done: [ ...done ],
					skipped: [ ...skipped ],
					choices,
					...extra,
				},
			} );
			setData( next );
			return next;
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
			return null;
		}
	};

	const moveTo = async ( index, mark ) => {
		if ( await persist( index, mark ) ) {
			setStep( index );
		}
	};

	const later = async () => {
		if ( await persist( step, null ) ) {
			notify(
				__(
					'Saved. You can continue the setup at any time from the overview.',
					'vereinswerk'
				)
			);
			go( '/' );
		}
	};

	const finish = async () => {
		setBusy( true );
		try {
			if ( ! ( await persist( step, 'done' ) ) ) {
				return;
			}
			const result = await api( '/setup/finish', { method: 'POST' } );
			setReport( result.report );
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		} finally {
			setBusy( false );
		}
	};

	const isDone = ( key ) => state.done.includes( key );
	const isSkipped = ( key ) => state.skipped.includes( key );

	const panels = {
		verein: (
			<div className="vw-stack">
				<TextControl
					__nextHasNoMarginBottom
					label={ __( 'Name of your club', 'vereinswerk' ) }
					value={ choices.name }
					onChange={ ( name ) => set( { name } ) }
				/>
				<TextareaControl
					__nextHasNoMarginBottom
					label={ __(
						'What does your club do? (one or two sentences)',
						'vereinswerk'
					) }
					help={ __(
						'Appears on the website and in search engines. You can change it later.',
						'vereinswerk'
					) }
					value={ choices.description }
					onChange={ ( description ) => set( { description } ) }
				/>
				<CheckboxControl
					__nextHasNoMarginBottom
					label={ __(
						'Also use the name as the title of the website',
						'vereinswerk'
					) }
					help={ sprintf(
						/* translators: %s: current website title. */
						__( 'Current title: %s', 'vereinswerk' ),
						site.siteTitle || '–'
					) }
					checked={ !! choices.applyTitle }
					onChange={ ( applyTitle ) => set( { applyTitle } ) }
				/>
				{ site.organizationDraft && (
					<Notice status="info" isDismissible={ false }>
						{ __(
							'Someone has already started changing the club data. Your entries will be added to that draft and not published automatically.',
							'vereinswerk'
						) }
					</Notice>
				) }
			</div>
		),
		logo: (
			<div className="vw-stack">
				<MediaPicker
					label={ __( 'Choose logo', 'vereinswerk' ) }
					imageUrl={
						choices.logoUrl ??
						( choices.logo === site.logo.id ? site.logo.url : '' )
					}
					alt={ __( 'Selected logo', 'vereinswerk' ) }
					onSelect={ ( item ) =>
						set( { logo: item.id, logoUrl: item.url } )
					}
				/>
				<p className="vw-muted">
					{ __(
						'No logo yet? Skip this step – the name of your club will then be shown in text.',
						'vereinswerk'
					) }
				</p>
			</div>
		),
		design: (
			<div className="vw-stack">
				<ChoiceTiles
					label={ __( 'Which design do you like?', 'vereinswerk' ) }
					columns={ 2 }
					value={ choices.design }
					onChange={ ( slug ) =>
						set( {
							design: slug,
							colorSet: 'standard',
							fontPair: 'standard',
						} )
					}
					options={ designs.map( ( d ) => ( {
						value: d.slug,
						label: d.title,
						description: d.description,
						image: d.image,
						badge: designBadge( d ),
					} ) ) }
				/>
				{ design && (
					<p>
						<Button
							variant="secondary"
							href={ design.previewUrl }
							target="_blank"
							rel="noreferrer"
						>
							{ sprintf(
								/* translators: %s: design name. */
								__( 'Preview “%s”', 'vereinswerk' ),
								design.title
							) }
						</Button>
					</p>
				) }
				{ site.designDraft && (
					<Notice status="warning" isDismissible={ false }>
						{ __(
							'There is an unpublished design draft. The design and colours will only be changed after it has been published or discarded.',
							'vereinswerk'
						) }
					</Notice>
				) }
			</div>
		),
		farben: design && (
			<div className="vw-stack">
				<ChoiceTiles
					label={ __( 'Colours', 'vereinswerk' ) }
					columns={ 2 }
					size="small"
					value={ choices.colorSet }
					onChange={ ( colorSet ) => set( { colorSet } ) }
					options={ design.colorSets.map( ( s ) => ( {
						value: s.slug,
						label: s.label,
						description: s.description,
						badge:
							s.slug === 'standard'
								? __( 'Matches the design', 'vereinswerk' )
								: undefined,
						preview: (
							<span className="vw-swatches">
								{ s.swatches.map( ( c, i ) => (
									<span
										key={ `${ c }-${ i }` }
										style={ { background: c } }
									/>
								) ) }
							</span>
						),
					} ) ) }
				/>
				<ChoiceTiles
					label={ __( 'Font', 'vereinswerk' ) }
					columns={ 3 }
					size="small"
					value={ choices.fontPair }
					onChange={ ( fontPair ) => set( { fontPair } ) }
					options={ design.fontPairs.map( ( f ) => ( {
						value: f.slug,
						label: f.label,
						preview: (
							<span
								className="vw-font-sample"
								style={ { fontFamily: f.heading } }
							>
								Aa{ ' ' }
								<span style={ { fontFamily: f.body } }>
									{ __( 'Together', 'vereinswerk' ) }
								</span>
							</span>
						),
					} ) ) }
				/>
			</div>
		),
		kontakt: (
			<div className="vw-stack vw-stack--grid">
				{ CONTACT.map( ( key ) => (
					<TextControl
						__nextHasNoMarginBottom
						key={ key }
						type={
							{ email: 'email', phone: 'tel' }[ key ] ?? 'text'
						}
						label={
							{
								street: __(
									'Street and house number',
									'vereinswerk'
								),
								postal_code: __( 'Postcode', 'vereinswerk' ),
								city: __( 'Town', 'vereinswerk' ),
								email: __(
									'Email address for enquiries',
									'vereinswerk'
								),
								phone: __( 'Phone (optional)', 'vereinswerk' ),
							}[ key ]
						}
						help={
							key === 'email'
								? __(
										'Preferably a general address, not a private one.',
										'vereinswerk'
									)
								: undefined
						}
						value={ choices.contact[ key ] ?? '' }
						onChange={ ( value ) =>
							set( {
								contact: { ...choices.contact, [ key ]: value },
							} )
						}
					/>
				) ) }
			</div>
		),
		seiten: (
			<fieldset className="vw-stack">
				<legend className="vw-legend">
					{ __( 'Which pages should we create?', 'vereinswerk' ) }
				</legend>
				<p className="vw-muted">
					{ __(
						'New pages are created as drafts. Existing pages are never changed.',
						'vereinswerk'
					) }
				</p>
				{ site.pages.map( ( p ) =>
					p.existing ? (
						<div key={ p.key } className="vw-inline-info">
							<strong>
								{ sprintf(
									/* translators: %s: page title. */
									__( '“%s” already exists.', 'vereinswerk' ),
									p.existing.title
								) }
							</strong>
							<Radio
								name={ `page-${ p.key }` }
								value="existing"
								current={ choices.pages[ p.key ] }
								onChange={ ( v ) =>
									set( {
										pages: {
											...choices.pages,
											[ p.key ]: v,
										},
									} )
								}
							>
								{ __(
									'Use the existing page (recommended)',
									'vereinswerk'
								) }
							</Radio>
							<Radio
								name={ `page-${ p.key }` }
								value="create"
								current={ choices.pages[ p.key ] }
								onChange={ ( v ) =>
									set( {
										pages: {
											...choices.pages,
											[ p.key ]: v,
										},
									} )
								}
							>
								{ __(
									'Also create a new page as a draft',
									'vereinswerk'
								) }
							</Radio>
						</div>
					) : (
						<CheckboxControl
							__nextHasNoMarginBottom
							key={ p.key }
							label={
								p.required
									? sprintf(
											/* translators: %s: page title. */
											__(
												'%s (required)',
												'vereinswerk'
											),
											p.title
										)
									: p.title
							}
							checked={ choices.pages[ p.key ] === 'create' }
							disabled={ p.required }
							onChange={ ( on ) =>
								set( {
									pages: {
										...choices.pages,
										[ p.key ]: on ? 'create' : 'skip',
									},
								} )
							}
						/>
					)
				) }
				<CheckboxControl
					__nextHasNoMarginBottom
					label={ __(
						'Fill new pages with sample texts',
						'vereinswerk'
					) }
					help={ __(
						'Sample texts and placeholder images show what a page could look like. You replace them later.',
						'vereinswerk'
					) }
					checked={ !! choices.sampleTexts }
					onChange={ ( sampleTexts ) => set( { sampleTexts } ) }
				/>
			</fieldset>
		),
		navigation: (
			<div className="vw-stack">
				{ site.menu ? (
					<fieldset className="vw-inline-info">
						<legend className="vw-legend">
							{ sprintf(
								/* translators: 1: menu name, 2: number of entries. */
								_n(
									'Your menu “%1$s” has %2$d entry.',
									'Your menu “%1$s” has %2$d entries.',
									site.menu.items,
									'vereinswerk'
								),
								site.menu.title,
								site.menu.items
							) }
						</legend>
						<Radio
							name="menu"
							value="add"
							current={ choices.menu }
							onChange={ ( menu ) => set( { menu } ) }
						>
							{ __(
								'Add the new pages to the menu (recommended)',
								'vereinswerk'
							) }
						</Radio>
						<Radio
							name="menu"
							value="keep"
							current={ choices.menu }
							onChange={ ( menu ) => set( { menu } ) }
						>
							{ __( 'Leave the menu unchanged', 'vereinswerk' ) }
						</Radio>
					</fieldset>
				) : (
					<p>
						{ __(
							'We create a menu with these pages. You can change the order later under “Navigation”.',
							'vereinswerk'
						) }
					</p>
				) }
				<div className="vw-menu-preview vw-menu-preview--large">
					{ site.pages
						.filter(
							( p ) =>
								MENU_PAGES.includes( p.key ) &&
								choices.pages[ p.key ] !== 'skip'
						)
						.map( ( p ) => (
							<span key={ p.key }>
								{ p.existing?.title ?? p.title }
							</span>
						) ) }
				</div>
				<p className="vw-muted">
					{ __(
						'Pages appear in the menu as soon as they are published. Legal notice and privacy policy are linked in the footer.',
						'vereinswerk'
					) }
				</p>
			</div>
		),
		startseite: (
			<div className="vw-stack">
				<fieldset className="vw-inline-info">
					<legend className="vw-legend">
						{ site.front
							? sprintf(
									/* translators: %s: page title. */
									__(
										'Your home page is “%s”.',
										'vereinswerk'
									),
									site.front.title
								)
							: __(
									'Your website does not have its own home page yet.',
									'vereinswerk'
								) }
					</legend>
					{ site.front && (
						<Radio
							name="front"
							value="keep"
							current={ choices.front }
							onChange={ ( front ) => set( { front } ) }
						>
							{ __(
								'Keep the existing home page (recommended)',
								'vereinswerk'
							) }
						</Radio>
					) }
					<Radio
						name="front"
						value="new"
						current={ choices.front }
						onChange={ ( front ) => set( { front } ) }
					>
						{ site.front
							? __(
									'Create a new home page as a draft – the old one stays',
									'vereinswerk'
								)
							: __(
									'Create a home page as a draft (recommended)',
									'vereinswerk'
								) }
					</Radio>
					{ ! site.front && (
						<Radio
							name="front"
							value="skip"
							current={ choices.front }
							onChange={ ( front ) => set( { front } ) }
						>
							{ __( 'Not now', 'vereinswerk' ) }
						</Radio>
					) }
				</fieldset>
				{ choices.front === 'new' && (
					<ChoiceTiles
						label={ __(
							'Layout of the new home page',
							'vereinswerk'
						) }
						columns={ 3 }
						size="small"
						value={ choices.frontLayout }
						onChange={ ( frontLayout ) => set( { frontLayout } ) }
						options={ site.frontLayouts.map( ( l ) => ( {
							value: l.name,
							label: l.title,
							description: l.description,
						} ) ) }
					/>
				) }
				{ choices.front === 'new' && (
					<p className="vw-muted">
						{ __(
							'As soon as you publish the new page, it becomes the home page of your website.',
							'vereinswerk'
						) }
					</p>
				) }
			</div>
		),
		zusammenfassung: (
			<div>
				<h2 className="vw-h2">
					{ __( 'This is what we set up now', 'vereinswerk' ) }
				</h2>
				<ul className="vw-summary">
					{ ! isSkipped( 'verein' ) && (
						<li>
							<strong>{ __( 'Club:', 'vereinswerk' ) }</strong>{ ' ' }
							{ choices.name }
						</li>
					) }
					{ ! isSkipped( 'design' ) && design && (
						<li>
							<strong>{ __( 'Design:', 'vereinswerk' ) }</strong>{ ' ' }
							{ design.title }
							{ ! isSkipped( 'farben' ) &&
								`, ${
									design.colorSets.find(
										( s ) => s.slug === choices.colorSet
									)?.label ?? ''
								}, ${
									design.fontPairs.find(
										( f ) => f.slug === choices.fontPair
									)?.label ?? ''
								}` }
						</li>
					) }
					{ ! isSkipped( 'kontakt' ) && (
						<li>
							<strong>{ __( 'Contact:', 'vereinswerk' ) }</strong>{ ' ' }
							{ CONTACT.map( ( k ) => choices.contact[ k ] )
								.filter( Boolean )
								.join( ', ' ) || '–' }
						</li>
					) }
					{ ! isSkipped( 'seiten' ) && (
						<li>
							<strong>
								{ __( 'New pages (draft):', 'vereinswerk' ) }
							</strong>{ ' ' }
							{ pagesToCreate( site, choices )
								.map( ( p ) => p.title )
								.join( ', ' ) || '–' }
						</li>
					) }
					{ ! isSkipped( 'startseite' ) && (
						<li>
							<strong>
								{ __( 'Home page:', 'vereinswerk' ) }
							</strong>{ ' ' }
							{ choices.front === 'new'
								? __(
										'new home page as a draft',
										'vereinswerk'
									)
								: __( 'stays unchanged', 'vereinswerk' ) }
						</li>
					) }
				</ul>
				{ design && (
					<p>
						<Button
							variant="secondary"
							href={ design.previewUrl }
							target="_blank"
							rel="noreferrer"
						>
							{ __( 'Preview the design', 'vereinswerk' ) }
						</Button>
					</p>
				) }
				<p className="vw-inline-info">
					{ __(
						'Existing content is not overwritten. A backup of the current design is created first, and everything can be changed later.',
						'vereinswerk'
					) }
				</p>
			</div>
		),
	};

	const last = step === steps.length - 1;
	return (
		<div className="vw-wizard">
			<div className="vw-wizard__top">
				<span className="vw-wizard__brand">
					{ config.logo && (
						<img
							src={ config.logo }
							alt=""
							width="28"
							height="28"
						/>
					) }
					{ __( 'Setup', 'vereinswerk' ) }
				</span>
				<Button variant="tertiary" onClick={ later }>
					{ __( 'Continue later', 'vereinswerk' ) }
				</Button>
			</div>
			<div className="vw-wizard__body">
				<nav
					className="vw-wizard__steps"
					aria-label={ __( 'Setup steps', 'vereinswerk' ) }
				>
					<ol>
						{ steps.map( ( key, i ) => (
							<li
								key={ key }
								className={
									( i === step ? 'is-current ' : '' ) +
									( isDone( key ) ? 'is-done' : '' ) +
									( isSkipped( key ) ? 'is-skipped' : '' )
								}
							>
								<button
									type="button"
									onClick={ () => moveTo( i, null ) }
									aria-current={
										i === step ? 'step' : undefined
									}
								>
									<span
										className="vw-wizard__num"
										aria-hidden="true"
									>
										{ isDone( key ) ? '✓' : i + 1 }
									</span>
									{ labels[ key ] }
									{ isDone( key ) && (
										<span className="screen-reader-text">
											{ __( '(done)', 'vereinswerk' ) }
										</span>
									) }
									{ isSkipped( key ) && (
										<span className="screen-reader-text">
											{ __( '(skipped)', 'vereinswerk' ) }
										</span>
									) }
								</button>
							</li>
						) ) }
					</ol>
				</nav>
				<section
					className="vw-wizard__panel vw-card vw-card--pad"
					aria-labelledby="vw-step-title"
				>
					<div
						className="vw-progress"
						role="progressbar"
						aria-valuemin="1"
						aria-valuemax={ steps.length }
						aria-valuenow={ step + 1 }
						aria-label={ __( 'Setup progress', 'vereinswerk' ) }
					>
						<span
							style={ {
								width: `${ ( ( step + 1 ) / steps.length ) * 100 }%`,
							} }
						/>
					</div>
					<p className="vw-muted">
						{ sprintf(
							/* translators: 1: current step, 2: number of steps. */
							__( 'Step %1$d of %2$d', 'vereinswerk' ),
							step + 1,
							steps.length
						) }
					</p>
					<h1
						id="vw-step-title"
						className="vw-wizard__title"
						tabIndex="-1"
						ref={ titleRef }
					>
						{ labels[ id ] }
					</h1>
					{ panels[ id ] }
					<div className="vw-wizard__actions">
						{ step > 0 && (
							<Button
								variant="tertiary"
								onClick={ () => moveTo( step - 1, null ) }
							>
								{ __( 'Back', 'vereinswerk' ) }
							</Button>
						) }
						<span className="vw-wizard__spacer" />
						{ ! last && step !== 0 && (
							<Button
								variant="tertiary"
								onClick={ () => moveTo( step + 1, 'skipped' ) }
							>
								{ __( 'Skip', 'vereinswerk' ) }
							</Button>
						) }
						{ ! last ? (
							<Button
								variant="primary"
								onClick={ () => moveTo( step + 1, 'done' ) }
							>
								{ __( 'Next', 'vereinswerk' ) }
							</Button>
						) : (
							<Button
								variant="primary"
								isBusy={ busy }
								disabled={ busy }
								onClick={ finish }
							>
								{ __( 'Finish setup', 'vereinswerk' ) }
							</Button>
						) }
					</div>
				</section>
			</div>
		</div>
	);
}
