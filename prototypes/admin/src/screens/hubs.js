/**
 * Einstiegsseiten der drei Aufgabenbereiche (Plan §10, ADR-020).
 */
import { Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { EmptyState, PageHeader, ToggleText } from '@wir-mittendrin/admin-ui';
import { DESIGNS, IMG } from '../data';
import { go, useStore } from '../store';
import { ProjectsArt } from '../illustrations';

function LinkTiles( { items } ) {
	return (
		<ul className="vw-link-tiles">
			{ items.map( ( item ) => {
				const id = `d-${ item.title.replace( /\W/g, '' ) }`;
				const inner = (
					<>
						<span className="vw-link-tile__title">
							{ item.title }
						</span>
						{ item.count !== undefined && (
							<span className="vw-link-tile__count">
								{ item.count }
							</span>
						) }
					</>
				);
				return (
					<li key={ item.title }>
						{ item.route ? (
							<a
								href={ `#${ item.route }` }
								className="vw-link-tile"
								aria-describedby={ id }
							>
								{ inner }
							</a>
						) : (
							<span className="vw-link-tile is-static">
								{ inner }
								<span className="vw-link-tile__later">
									im Entwurf nicht ausgearbeitet
								</span>
							</span>
						) }
						<p id={ id } className="vw-link-tile__text">
							{ item.text }
						</p>
					</li>
				);
			} ) }
		</ul>
	);
}

export function ContentHub() {
	const { notify } = useStore();
	return (
		<>
			<PageHeader
				eyebrow="Inhalte pflegen"
				title="Was möchtest du bearbeiten?"
				description="Alle Inhalte deines Vereins an einem Ort. Seiten und Beiträge findest du zusätzlich im gewohnten WordPress-Menü."
			/>
			<LinkTiles
				items={ [
					{
						title: 'Seiten',
						count: 7,
						text: 'Startseite, Über uns, Kontakt … mit „Seitenaufbau“',
						route: '/editor/seitenaufbau',
					},
					{
						title: 'Beiträge',
						count: 4,
						text: 'Neuigkeiten und Berichte',
					},
					{
						title: 'Projekte',
						count: 0,
						text: 'Wofür euer Verein Spenden sammelt',
					},
					{
						title: 'Veranstaltungen',
						count: 3,
						text: 'Termine mit Ort und Kalenderdatei',
					},
					{
						title: 'Bilder und Galerien',
						count: 46,
						text: 'Fotos, Slideshows und Galerien',
						route: '/editor/slideshow',
					},
					{
						title: 'Team und Vorstand',
						count: 5,
						text: 'Personen mit Foto und Aufgabe',
					},
					{
						title: 'Partner und Sponsoren',
						count: 8,
						text: 'Logos und Danke-Listen',
					},
				] }
			/>
			<h2 className="vw-section-title">Projekte</h2>
			<EmptyState
				illustration={ <ProjectsArt /> }
				title="Noch keine Projekte"
				action={
					<Button
						variant="primary"
						onClick={ () =>
							notify(
								'Ein neues Projekt wird angelegt (im Entwurf nicht ausgeführt).'
							)
						}
					>
						Erstes Projekt anlegen
					</Button>
				}
			>
				Projekte zeigen, wofür euer Verein Spenden sammelt – zum
				Beispiel einen neuen Spielplatz oder eine Ferienfreizeit.
			</EmptyState>
		</>
	);
}

export function DesignHub() {
	const { activeDesign } = useStore();
	const design = DESIGNS.find( ( d ) => d.slug === activeDesign );
	return (
		<>
			<PageHeader
				eyebrow="Webseite gestalten"
				title="So sieht deine Webseite aus"
				description="Wähle ein Design und passe Farben, Schriften, Kopf- und Fußbereich an. Änderungen siehst du zuerst in der Vorschau."
			/>
			<div className="vw-design-hub">
				<figure className="vw-card vw-design-hub__preview">
					<img
						src={ IMG( `design-${ design.slug }.jpg` ) }
						alt={ `Aktuelle Startseite im Design ${ design.title }` }
					/>
					<figcaption>
						Aktives Design: <strong>{ design.title }</strong>
					</figcaption>
				</figure>
				<LinkTiles
					items={ [
						{
							title: 'Designs',
							text: 'Eine von vier Designwelten wählen',
							route: '/gestalten/designs',
						},
						{
							title: 'Farben und Schriften',
							text: 'Farbsets, Schriftpaare, Lesbarkeit',
							route: '/gestalten/farben',
						},
						{
							title: 'Kopfbereich',
							text: 'Logo, Aufbau, Button',
							route: '/gestalten/kopfbereich',
						},
						{
							title: 'Navigation',
							text: 'Menüpunkte und Reihenfolge',
							route: '/gestalten/navigation',
						},
						{
							title: 'Boxen und Abschnitte',
							text: 'Karten, Flächen und Abstände für alle Seiten',
							route: '/gestalten/boxen',
						},
						{
							title: 'Barrierefreiheits-Werkzeugleiste',
							text: 'Schrift, Kontrast und Vorlesen für Besucher (Entwurf 7b)',
							route: '/gestalten/werkzeugleiste',
						},
						{
							title: 'Fußbereich, Startseite, Mobile Darstellung',
							text: 'Im Entwurf nicht ausgearbeitet; gleicher Aufbau wie „Kopfbereich“',
						},
					] }
				/>
			</div>
		</>
	);
}

export function ManageHub() {
	const [ modules, setModules ] = useState( {
		projekte: true,
		termine: true,
		team: true,
		partner: true,
		formulare: true,
		downloads: false,
	} );
	const labels = {
		projekte: 'Projekte',
		termine: 'Veranstaltungen',
		team: 'Team und Vorstand',
		partner: 'Partner und Sponsoren',
		formulare: 'Formulare',
		downloads: 'Downloads',
	};
	return (
		<>
			<PageHeader
				eyebrow="Webseite verwalten"
				title="Technik und Sicherheit"
				description="Funktionen ein- und ausschalten, Datenschutz, Formulare, Sicherung und Updates."
			/>
			<div className="vw-grid vw-grid--two">
				<section className="vw-card" aria-labelledby="vw-modules">
					<h2 id="vw-modules" className="vw-card__title">
						Funktionen
					</h2>
					<p className="vw-muted">
						Ausgeschaltete Funktionen verschwinden aus der
						Verwaltung. Ihre Inhalte bleiben erhalten.
					</p>
					<div className="vw-stack">
						{ Object.keys( modules ).map( ( key ) => (
							<ToggleText
								key={ key }
								label={ labels[ key ] }
								checked={ modules[ key ] }
								on="An"
								off="Aus"
								onChange={ ( value ) =>
									setModules( { ...modules, [ key ]: value } )
								}
							/>
						) ) }
					</div>
				</section>
				<LinkTiles
					items={ [
						{
							title: 'Datenschutz',
							text: 'Einbettungen, Hinweise, Barrierefreiheit',
						},
						{
							title: 'Formulare',
							text: 'Kontakt, Mitgliedschaft, Einsendungen',
						},
						{
							title: 'Suchmaschinen',
							text: 'Titel und Beschreibung bei Google & Co.',
						},
						{
							title: 'Import und Export',
							text: 'Sicherung, Umzug, Demo-Inhalte',
						},
						{
							title: 'Updates',
							text: 'Wir-mittendrin ist aktuell (Version 0.2.0)',
						},
						{
							title: 'Einstellungen',
							text: 'Bedienmodus, Übersicht anpassen',
						},
					] }
				/>
			</div>
			<p className="vw-muted vw-note">
				Die Seiten dieses Bereichs sind im Entwurf nur angedeutet; ihr
				Aufbau folgt dem Muster „Kopfbereich“.
			</p>
			<Button variant="link" onClick={ () => go( '/' ) }>
				Zur Übersicht
			</Button>
		</>
	);
}
