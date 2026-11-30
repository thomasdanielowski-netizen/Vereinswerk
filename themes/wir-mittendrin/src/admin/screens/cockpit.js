/**
 * Übersicht (Cockpit, Plan §10, A08): Einstiege, Einrichtung, „Fehlt noch“, Schnellaktionen,
 * aktives Design, letzte Inhalte und Entwürfe. Hinweise und Bereiche lassen sich ausblenden.
 * Szenarien 01, 06, 11.
 */
import { Button } from '@wordpress/components';
import { useCallback, useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import { close, undo } from '@wordpress/icons';
import { EmptyState, PageHeader } from '@wir-mittendrin/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';
import { formatTime } from '../hooks/use-section';
import { ContentArt, DesignArt, DoneArt, ManageArt } from '../illustrations';
import { LoadError, Loading } from '../components/screen-states';

const statusLabel = ( status ) =>
	( {
		publish: __( 'published', 'wir-mittendrin' ),
		future: __( 'scheduled', 'wir-mittendrin' ),
		private: __( 'private', 'wir-mittendrin' ),
		draft: __( 'Draft', 'wir-mittendrin' ),
		pending: __( 'Waiting for review', 'wir-mittendrin' ),
	} )[ status ] ?? status;

function Section( { id, title, hidden, onHide, children, className = '' } ) {
	if ( hidden ) {
		return null;
	}
	return (
		<section
			className={ `vw-card ${ className }` }
			aria-labelledby={ `vw-${ id }` }
		>
			<div className="vw-card__head">
				<h2 id={ `vw-${ id }` } className="vw-card__title">
					{ title }
				</h2>
				{ onHide && (
					<Button
						icon={ close }
						size="small"
						label={ sprintf(
							/* translators: %s: name of the area. */
							__( 'Hide area “%s”', 'wir-mittendrin' ),
							title
						) }
						onClick={ () => onHide( id ) }
					/>
				) }
			</div>
			{ children }
		</section>
	);
}

function ItemList( { items, empty } ) {
	if ( ! items.length ) {
		return <p className="vw-muted">{ empty }</p>;
	}
	return (
		<ul className="vw-list">
			{ items.map( ( item ) => (
				<li key={ item.id }>
					<a href={ item.editUrl }>{ item.title }</a>
					<span className="vw-list__meta">
						<span
							className={
								'vwa-badge ' +
								( [ 'draft', 'pending' ].includes( item.status )
									? 'vwa-badge--local'
									: 'vwa-badge--global' )
							}
						>
							{ statusLabel( item.status ) }
						</span>
						<span className="vw-muted">
							{ formatTime( item.modified ) }
						</span>
					</span>
				</li>
			) ) }
		</ul>
	);
}

/**
 * Einträge eines Inhaltsmoduls (A08.06/07) mit Schnellaktion (A08.16/17).
 *
 * @param {Object} props
 * @param {Object} props.module { items, newUrl, allUrl }.
 * @param {string} props.empty  Text ohne Einträge.
 * @param {string} props.add    Beschriftung „hinzufügen“.
 * @param {string} props.all    Beschriftung „alle“.
 */
function ModuleList( { module, empty, add, all } ) {
	return (
		<>
			{ module.items.length ? (
				<ul className="vw-list">
					{ module.items.map( ( item ) => (
						<li key={ item.id }>
							<a href={ item.editUrl || item.viewUrl }>
								{ item.title }
							</a>
							{ item.meta && (
								<span className="vw-list__meta vw-muted">
									{ item.meta }
								</span>
							) }
						</li>
					) ) }
				</ul>
			) : (
				<p className="vw-muted">{ empty }</p>
			) }
			<div className="vw-quick">
				{ module.newUrl && (
					<Button variant="secondary" href={ module.newUrl }>
						{ add }
					</Button>
				) }
				<Button variant="tertiary" href={ module.allUrl }>
					{ all }
				</Button>
			</div>
		</>
	);
}

/**
 * Einstieg in den Einrichtungsassistenten (A07.01/02): angeboten, nie erzwungen.
 *
 * @param {Object} props
 * @param {Object} props.assistant Fortschritt { status, step, total }.
 */
function SetupAction( { assistant } ) {
	if ( assistant.status === 'done' ) {
		return (
			<Button variant="tertiary" href="#/assistent">
				{ __( 'Run the setup assistant again', 'wir-mittendrin' ) }
			</Button>
		);
	}
	if ( assistant.status === 'in_progress' ) {
		return (
			<Button variant="primary" href="#/assistent">
				{ sprintf(
					/* translators: 1: current step, 2: number of steps. */
					__(
						'Continue setup (step %1$d of %2$d)',
						'wir-mittendrin'
					),
					assistant.step + 1,
					assistant.total
				) }
			</Button>
		);
	}
	return (
		<Button variant="primary" href="#/assistent">
			{ __( 'Start setup', 'wir-mittendrin' ) }
		</Button>
	);
}

export default function Cockpit() {
	const { config, can, notify } = useApp();
	const [ data, setData ] = useState( null );
	const [ error, setError ] = useState( null );

	const load = useCallback( () => {
		setError( null );
		api( '/cockpit' )
			.then( setData )
			.catch( ( e ) => setError( errorText( e ) ) );
	}, [] );
	useEffect( load, [ load ] );

	const savePrefs = useCallback(
		( prefs ) =>
			api( '/cockpit/preferences', { method: 'POST', data: prefs } )
				.then( ( saved ) =>
					setData( ( current ) => ( {
						...current,
						preferences: saved,
					} ) )
				)
				.catch( ( e ) => notify( errorText( e ), [], 'error' ) ),
		[ notify ]
	);

	if ( error ) {
		return <LoadError message={ error } onRetry={ load } />;
	}
	if ( ! data ) {
		return <Loading />;
	}

	const prefs = data.preferences;
	const hide = ( list, id ) => {
		const next = {
			...prefs,
			[ list ]: [ ...prefs[ list ], id ],
		};
		savePrefs( next );
		notify(
			__(
				'Hidden. You can show it again at any time.',
				'wir-mittendrin'
			),
			[
				{
					label: __( 'Undo', 'wir-mittendrin' ),
					onClick: () => savePrefs( prefs ),
				},
			]
		);
	};
	const hiddenAny =
		prefs.hiddenChecks.length > 0 || prefs.hiddenSections.length > 0;
	const open = data.checks.filter(
		( c ) => c.status !== 'ok' && ! prefs.hiddenChecks.includes( c.id )
	);
	const done = data.checks.filter( ( c ) => c.status === 'ok' );
	const isHidden = ( id ) => prefs.hiddenSections.includes( id );

	const tiles = [
		{
			route: '/inhalte',
			title: __( 'Manage content', 'wir-mittendrin' ),
			text: __( 'Pages, posts and images', 'wir-mittendrin' ),
			art: <ContentArt />,
			show: can.content,
		},
		{
			route: '/gestalten',
			title: __( 'Design the website', 'wir-mittendrin' ),
			text: __(
				'Design, colours, fonts, header and footer',
				'wir-mittendrin'
			),
			art: <DesignArt />,
			show: can.design,
		},
		{
			route: '/verwalten',
			title: __( 'Manage the website', 'wir-mittendrin' ),
			text: __(
				'Organisation details, modules, backups',
				'wir-mittendrin'
			),
			art: <ManageArt />,
			show: can.manage,
		},
	].filter( ( t ) => t.show );

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Overview', 'wir-mittendrin' ) }
				title={ sprintf(
					/* translators: %s: first name or display name. */
					__( 'Hello, %s!', 'wir-mittendrin' ),
					config.user.displayName
				) }
				description={ __(
					'What would you like to do today?',
					'wir-mittendrin'
				) }
			/>
			<div className="vw-tiles">
				{ tiles.map( ( tile ) => (
					<a
						key={ tile.route }
						className="vw-tile"
						href={ `#${ tile.route }` }
					>
						<span className="vw-tile__art">{ tile.art }</span>
						<span className="vw-tile__title">{ tile.title }</span>
						<span className="vw-tile__text">{ tile.text }</span>
					</a>
				) ) }
			</div>

			<div className="vw-grid vw-grid--cockpit">
				<Section
					id="quick"
					title={ __( 'Quick actions', 'wir-mittendrin' ) }
					hidden={ isHidden( 'quick' ) }
					onHide={ ( id ) => hide( 'hiddenSections', id ) }
				>
					<div className="vw-quick">
						<Button variant="primary" href="#/schnellstart">
							{ __( 'Quick start', 'wir-mittendrin' ) }
						</Button>
						<Button variant="secondary" href={ data.links.newPost }>
							{ __( 'New post', 'wir-mittendrin' ) }
						</Button>
						<Button variant="secondary" href={ data.links.newPage }>
							{ __( 'New page', 'wir-mittendrin' ) }
						</Button>
						{ data.links.upload && (
							<Button
								variant="secondary"
								href={ data.links.upload }
							>
								{ __( 'Upload images', 'wir-mittendrin' ) }
							</Button>
						) }
						{ data.links.frontPage && (
							<Button
								variant="secondary"
								href={ data.links.frontPage }
							>
								{ __( 'Edit home page', 'wir-mittendrin' ) }
							</Button>
						) }
						{ can.design && (
							<Button
								variant="secondary"
								href="#/gestalten/designs"
							>
								{ __( 'Change design', 'wir-mittendrin' ) }
							</Button>
						) }
					</div>
				</Section>

				{ can.manage && data.setup.total > 0 && (
					<Section
						id="setup"
						className="vw-setup"
						title={ __( 'Setup', 'wir-mittendrin' ) }
						hidden={ isHidden( 'setup' ) }
						onHide={ ( id ) => hide( 'hiddenSections', id ) }
					>
						<p className="vw-setup__count">
							{ sprintf(
								/* translators: 1: completed steps, 2: total steps. */
								__(
									'%1$d of %2$d steps completed',
									'wir-mittendrin'
								),
								data.setup.done,
								data.setup.total
							) }
						</p>
						<div
							className="vw-progress"
							role="progressbar"
							aria-valuemin="0"
							aria-valuemax={ data.setup.total }
							aria-valuenow={ data.setup.done }
							aria-label={ __(
								'Setup progress',
								'wir-mittendrin'
							) }
						>
							<span
								style={ {
									width: `${ ( data.setup.done / data.setup.total ) * 100 }%`,
								} }
							/>
						</div>
						{ data.setup.assistant && (
							<SetupAction assistant={ data.setup.assistant } />
						) }
					</Section>
				) }

				<Section
					id="todo"
					title={ __( 'Still missing', 'wir-mittendrin' ) }
					hidden={ isHidden( 'todo' ) }
					onHide={ ( id ) => hide( 'hiddenSections', id ) }
				>
					{ open.length === 0 ? (
						<EmptyState
							illustration={ <DoneArt /> }
							title={ __(
								'Everything important is done',
								'wir-mittendrin'
							) }
						>
							{ __(
								'There is nothing missing at the moment. New hints appear here automatically.',
								'wir-mittendrin'
							) }
						</EmptyState>
					) : (
						<ul className="vw-todo">
							{ open.map( ( todo ) => (
								<li
									key={ todo.id }
									className={ `is-${ todo.status }` }
								>
									<span
										className="vw-todo__icon"
										aria-hidden="true"
									>
										{ todo.status === 'info' ? 'i' : '!' }
									</span>
									<span className="vw-todo__text">
										<strong>{ todo.title }</strong>
										<span className="vw-muted">
											{ todo.description }
										</span>
										{ todo.action && (
											<Button
												variant="link"
												className="vw-todo__action"
												href={ todo.action.url }
											>
												{ todo.action.label }
											</Button>
										) }
									</span>
									<Button
										icon={ close }
										size="small"
										label={ sprintf(
											/* translators: %s: hint title. */
											__(
												'Hide hint “%s”',
												'wir-mittendrin'
											),
											todo.title
										) }
										onClick={ () =>
											hide( 'hiddenChecks', todo.id )
										}
									/>
								</li>
							) ) }
						</ul>
					) }
					{ done.length > 0 && (
						<details className="vw-done">
							<summary>
								{ sprintf(
									/* translators: %d: number of completed items. */
									__( 'Done (%d)', 'wir-mittendrin' ),
									done.length
								) }
							</summary>
							<ul className="vw-todo">
								{ done.map( ( item ) => (
									<li key={ item.id } className="is-done">
										<span
											className="vw-todo__icon"
											aria-hidden="true"
										>
											✓
										</span>
										<span className="vw-todo__text">
											<strong>{ item.title }</strong>
											<span className="vw-muted">
												{ item.description }
											</span>
										</span>
									</li>
								) ) }
							</ul>
						</details>
					) }
				</Section>

				{ data.design && (
					<Section
						id="design"
						className="vw-current-design"
						title={ __( 'Active design', 'wir-mittendrin' ) }
						hidden={ isHidden( 'design' ) }
						onHide={ ( id ) => hide( 'hiddenSections', id ) }
					>
						{ data.design.image && (
							<img
								src={ data.design.image }
								alt={ sprintf(
									/* translators: %s: design name. */
									__(
										'Home page in the design %s',
										'wir-mittendrin'
									),
									data.design.title
								) }
							/>
						) }
						<p>
							<strong>{ data.design.title }</strong>
						</p>
						<Button variant="secondary" href="#/gestalten/designs">
							{ __( 'Change design', 'wir-mittendrin' ) }
						</Button>
					</Section>
				) }

				<Section
					id="recent"
					title={ __( 'Recently edited', 'wir-mittendrin' ) }
					hidden={ isHidden( 'recent' ) }
					onHide={ ( id ) => hide( 'hiddenSections', id ) }
				>
					<p className="vw-muted">
						{ sprintf(
							/* translators: 1: pages, 2: posts, 3: images. */
							__(
								'%1$d pages · %2$d posts · %3$d images',
								'wir-mittendrin'
							),
							data.counts.pages,
							data.counts.posts,
							data.counts.images
						) }
					</p>
					<ItemList
						items={ data.recent }
						empty={ __(
							'Nothing has been published yet.',
							'wir-mittendrin'
						) }
					/>
				</Section>

				{ data.modules?.projects && (
					<Section
						id="projects"
						title={ __( 'Current projects', 'wir-mittendrin' ) }
						hidden={ isHidden( 'projects' ) }
						onHide={ ( id ) => hide( 'hiddenSections', id ) }
					>
						<ModuleList
							module={ data.modules.projects }
							empty={ __(
								'No ongoing projects yet.',
								'wir-mittendrin'
							) }
							add={ __( 'Add project', 'wir-mittendrin' ) }
							all={ __( 'All projects', 'wir-mittendrin' ) }
						/>
					</Section>
				) }

				{ data.modules?.events && (
					<Section
						id="events"
						title={ __( 'Upcoming events', 'wir-mittendrin' ) }
						hidden={ isHidden( 'events' ) }
						onHide={ ( id ) => hide( 'hiddenSections', id ) }
					>
						<ModuleList
							module={ data.modules.events }
							empty={ __(
								'No upcoming events.',
								'wir-mittendrin'
							) }
							add={ __( 'Add event', 'wir-mittendrin' ) }
							all={ __( 'All events', 'wir-mittendrin' ) }
						/>
					</Section>
				) }

				{ data.submissions && (
					<Section
						id="submissions"
						title={ __( 'Stored messages', 'wir-mittendrin' ) }
						hidden={ isHidden( 'submissions' ) }
						onHide={ ( id ) => hide( 'hiddenSections', id ) }
					>
						<p>
							{ sprintf(
								/* translators: 1: messages in the last 7 days, 2: all stored messages. */
								__(
									'%1$d new in the last 7 days, %2$d stored in total.',
									'wir-mittendrin'
								),
								data.submissions.week,
								data.submissions.total
							) }
						</p>
						<a href={ data.submissions.url }>
							{ __( 'Open messages', 'wir-mittendrin' ) }
						</a>
					</Section>
				) }

				<Section
					id="drafts"
					title={ __( 'Drafts', 'wir-mittendrin' ) }
					hidden={ isHidden( 'drafts' ) }
					onHide={ ( id ) => hide( 'hiddenSections', id ) }
				>
					<ItemList
						items={ data.drafts }
						empty={ __(
							'There are no drafts at the moment.',
							'wir-mittendrin'
						) }
					/>
				</Section>
			</div>

			{ hiddenAny && (
				<p className="vw-restore-hidden">
					<Button
						variant="link"
						icon={ undo }
						onClick={ () =>
							savePrefs( {
								hiddenChecks: [],
								hiddenSections: [],
							} )
						}
					>
						{ __(
							'Show hidden hints and areas again',
							'wir-mittendrin'
						) }
					</Button>
				</p>
			) }
		</>
	);
}
