/**
 * Cockpit (Plan §10): Einstiege, Einrichtungsfortschritt, „Fehlt noch“, Schnellaktionen, letzte Inhalte.
 * Szenarien 01, 06, 11.
 */
import { Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { close } from '@wordpress/icons';
import { PageHeader } from '@wir-mittendrin/admin-ui';
import { DESIGNS, EVENTS, IMG, ORG, PAGES, POSTS } from '../data';
import { go, useStore } from '../store';
import { ContentArt, DesignArt, ManageArt } from '../illustrations';

const TODO_ADMIN = [
	{
		id: 'impressum',
		text: 'Impressum fehlt noch',
		hint: 'Pflicht für Vereinswebseiten in Deutschland.',
		action: 'Impressum anlegen',
		route: '/inhalte',
	},
	{
		id: 'alt',
		text: '3 Bilder ohne Bildbeschreibung',
		hint: 'Beschreibungen helfen Menschen, die nicht sehen können.',
		action: 'Bilder ansehen',
		route: '/inhalte',
	},
	{ id: 'contrast', text: 'Alle Farben gut lesbar', done: true },
	{ id: 'logo', text: 'Logo eingerichtet', done: true },
	{ id: 'privacy', text: 'Datenschutzerklärung veröffentlicht', done: true },
];
const TODO_EDITOR = [
	{
		id: 'alt',
		text: '3 Bilder ohne Bildbeschreibung',
		hint: 'Beschreibungen helfen Menschen, die nicht sehen können.',
		action: 'Bilder ansehen',
		route: '/inhalte',
	},
	{
		id: 'draft',
		text: '1 Beitrag ist noch ein Entwurf',
		hint: '„Einladung zur Mitgliederversammlung“',
		action: 'Weiterschreiben',
		route: '/inhalte',
	},
];

export default function Cockpit() {
	const { isAdmin, activeDesign, setupDone, notify } = useStore();
	const [ hidden, setHidden ] = useState( [] );
	const design = DESIGNS.find( ( d ) => d.slug === activeDesign );
	const todos = ( isAdmin ? TODO_ADMIN : TODO_EDITOR ).filter(
		( t ) => ! hidden.includes( t.id )
	);
	const tiles = [
		{
			route: '/inhalte',
			title: 'Inhalte pflegen',
			text: 'Seiten, Beiträge, Projekte, Termine und Bilder',
			art: <ContentArt />,
			roles: true,
		},
		{
			route: '/gestalten',
			title: 'Webseite gestalten',
			text: 'Design, Farben, Schriften, Kopf- und Fußbereich',
			art: <DesignArt />,
			roles: isAdmin,
		},
		{
			route: '/verwalten',
			title: 'Webseite verwalten',
			text: 'Module, Datenschutz, Formulare, Sicherung',
			art: <ManageArt />,
			roles: isAdmin,
		},
	].filter( ( t ) => t.roles );

	return (
		<>
			<PageHeader
				eyebrow="Übersicht"
				title={ `Guten Tag, ${ ORG.user }!` }
				description="Was möchtest du heute tun?"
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
				<section className="vw-card" aria-labelledby="vw-quick">
					<h2 id="vw-quick" className="vw-card__title">
						Schnell erledigt
					</h2>
					<div className="vw-quick">
						<Button
							variant="secondary"
							onClick={ () =>
								notify(
									'Der Editor für einen neuen Beitrag öffnet sich (im Entwurf nicht ausgeführt).'
								)
							}
						>
							Neuer Beitrag
						</Button>
						<Button
							variant="secondary"
							onClick={ () => go( '/inhalte' ) }
						>
							Neues Projekt
						</Button>
						<Button
							variant="secondary"
							onClick={ () => go( '/inhalte' ) }
						>
							Termin anlegen
						</Button>
						<Button
							variant="secondary"
							onClick={ () => go( '/editor/seitenaufbau' ) }
						>
							Startseite bearbeiten
						</Button>
					</div>
				</section>

				{ isAdmin && (
					<section
						className="vw-card vw-setup"
						aria-labelledby="vw-setup"
					>
						<h2 id="vw-setup" className="vw-card__title">
							Einrichtung
						</h2>
						<p className="vw-setup__count">
							{ setupDone } von 9 Schritten erledigt
						</p>
						<div
							className="vw-progress"
							role="progressbar"
							aria-valuemin="0"
							aria-valuemax="9"
							aria-valuenow={ setupDone }
							aria-label="Einrichtungsfortschritt"
						>
							<span
								style={ {
									width: `${ ( setupDone / 9 ) * 100 }%`,
								} }
							/>
						</div>
						<p className="vw-muted">
							Als Nächstes: Kontaktdaten und Startseite.
						</p>
						<Button
							variant="primary"
							onClick={ () => go( '/assistent' ) }
						>
							Einrichtung fortsetzen
						</Button>
					</section>
				) }

				<section className="vw-card" aria-labelledby="vw-todo">
					<h2 id="vw-todo" className="vw-card__title">
						Fehlt noch
					</h2>
					<ul className="vw-todo">
						{ todos.map( ( todo ) => (
							<li
								key={ todo.id }
								className={ todo.done ? 'is-done' : '' }
							>
								<span
									className="vw-todo__icon"
									aria-hidden="true"
								>
									{ todo.done ? '✓' : '!' }
								</span>
								<span className="vw-todo__text">
									<strong>{ todo.text }</strong>
									{ todo.done && (
										<span className="screen-reader-text">
											{ ' ' }
											(erledigt)
										</span>
									) }
									{ todo.hint && (
										<span className="vw-muted">
											{ todo.hint }
										</span>
									) }
									{ todo.action && (
										<Button
											variant="link"
											className="vw-todo__action"
											onClick={ () => go( todo.route ) }
										>
											{ todo.action }
										</Button>
									) }
								</span>
								{ ! todo.done && (
									<Button
										icon={ close }
										size="small"
										label={ `Hinweis „${ todo.text }“ ausblenden` }
										onClick={ () =>
											setHidden( [ ...hidden, todo.id ] )
										}
									/>
								) }
							</li>
						) ) }
					</ul>
				</section>

				{ isAdmin && (
					<section
						className="vw-card vw-current-design"
						aria-labelledby="vw-design"
					>
						<h2 id="vw-design" className="vw-card__title">
							Aktives Design
						</h2>
						<img
							src={ IMG( `design-${ design.slug }.jpg` ) }
							alt={ `Vorschau der Startseite im Design ${ design.title }` }
						/>
						<p>
							<strong>{ design.title }</strong>
						</p>
						<Button
							variant="secondary"
							onClick={ () => go( '/gestalten/designs' ) }
						>
							Design ändern
						</Button>
					</section>
				) }

				<section className="vw-card" aria-labelledby="vw-recent">
					<h2 id="vw-recent" className="vw-card__title">
						Zuletzt bearbeitet
					</h2>
					<ul className="vw-list">
						{ [ ...PAGES.slice( -1 ), ...POSTS.slice( 0, 3 ) ].map(
							( item ) => (
								<li key={ item.id }>
									<a href="#/inhalte">{ item.title }</a>
									<span
										className={
											'vwa-badge ' +
											( item.status === 'Entwurf'
												? 'vwa-badge--local'
												: 'vwa-badge--global' )
										}
									>
										{ item.status }
									</span>
								</li>
							)
						) }
					</ul>
				</section>

				<section className="vw-card" aria-labelledby="vw-events">
					<h2 id="vw-events" className="vw-card__title">
						Nächste Termine
					</h2>
					<ul className="vw-list">
						{ EVENTS.map( ( event ) => (
							<li key={ event.title }>
								<span>
									<strong>{ event.date }</strong> ·{ ' ' }
									{ event.time }
								</span>
								<span>{ event.title }</span>
							</li>
						) ) }
					</ul>
				</section>
			</div>
		</>
	);
}
