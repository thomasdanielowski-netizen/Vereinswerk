/**
 * Hilfe (Anforderung 39): durchsuchbares Handbuch, Schritt-für-Schritt-Anleitungen, Assistent erneut starten.
 */
import { Button, SearchControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { PageHeader } from '@wir-mittendrin/admin-ui';
import { go } from '../store';

const ARTICLES = [
	{
		id: 'logo',
		topic: 'Gestalten',
		title: 'Logo ändern',
		steps: [
			'Öffne „Webseite gestalten“ › „Kopfbereich“.',
			'Wähle „Logo ersetzen“ und lade die neue Datei hoch.',
			'Prüfe die Vorschau für Computer und Smartphone.',
			'Klicke auf „Veröffentlichen“.',
		],
		route: '/gestalten/kopfbereich',
	},
	{
		id: 'design',
		topic: 'Gestalten',
		title: 'Design wechseln, ohne Inhalte zu verlieren',
		steps: [
			'Öffne „Webseite gestalten“ › „Designs“.',
			'Sieh dir das Design in der Vorschau an.',
			'Klicke auf „Verwenden“ und bestätige die Übersicht.',
			'Gefällt es nicht? Direkt danach „Rückgängig“ wählen.',
		],
		route: '/gestalten/designs',
	},
	{
		id: 'hide',
		topic: 'Inhalte',
		title: 'Einen Abschnitt vorübergehend ausblenden',
		steps: [
			'Öffne die Seite im Editor.',
			'Öffne rechts „Seitenaufbau“.',
			'Klicke beim Abschnitt auf das Auge.',
			'Speichern – der Inhalt bleibt erhalten und lässt sich wieder einblenden.',
		],
		route: '/editor/seitenaufbau',
	},
	{
		id: 'slider',
		topic: 'Inhalte',
		title: 'Eine Slideshow erstellen',
		steps: [
			'Füge im Editor den Block „Slideshow“ ein.',
			'Wähle „Bilder hinzufügen“.',
			'Ergänze für jedes Bild eine kurze Beschreibung.',
			'Speichern.',
		],
		route: '/editor/slideshow',
	},
	{
		id: 'restore',
		topic: 'Sicherheit',
		title: 'Eine frühere Version wiederherstellen',
		steps: [
			'Bei Seiten: im Editor „Frühere Version wiederherstellen“.',
			'Bei Farben und Schriften: „Gestaltungsversionen“ › „Wiederherstellen“.',
			'Die Version wird als Entwurf geladen; erst „Veröffentlichen“ übernimmt sie.',
		],
		route: '/gestalten/farben',
	},
];

export default function Help() {
	const [ query, setQuery ] = useState( '' );
	const [ open, setOpen ] = useState( 'logo' );
	const list = ARTICLES.filter(
		( a ) =>
			! query ||
			( a.title + a.steps.join( ' ' ) )
				.toLowerCase()
				.includes( query.toLowerCase() )
	);
	return (
		<>
			<PageHeader
				eyebrow="Hilfe"
				title="Wie können wir helfen?"
				description="Kurze Anleitungen zu den häufigsten Aufgaben. Auf jeder Einstellungsseite gibt es zusätzlich „Hilfe zu dieser Seite“."
				actions={
					<Button
						variant="secondary"
						onClick={ () => go( '/assistent' ) }
					>
						Einrichtungsassistent erneut starten
					</Button>
				}
			/>
			<SearchControl
				__nextHasNoMarginBottom
				label="Hilfe durchsuchen"
				value={ query }
				onChange={ setQuery }
			/>
			<div className="vw-help-layout">
				<ul className="vw-help-list" aria-label="Anleitungen">
					{ list.map( ( a ) => (
						<li key={ a.id }>
							<button
								type="button"
								className={ open === a.id ? 'is-open' : '' }
								aria-expanded={ open === a.id }
								onClick={ () => setOpen( a.id ) }
							>
								<span className="vw-muted">{ a.topic }</span>
								<strong>{ a.title }</strong>
							</button>
						</li>
					) ) }
					{ ! list.length && (
						<li className="vw-muted">Keine Anleitung gefunden.</li>
					) }
				</ul>
				{ list.find( ( a ) => a.id === open ) &&
					( () => {
						const a = list.find( ( x ) => x.id === open );
						return (
							<article
								className="vw-card vw-card--pad"
								aria-labelledby="vw-article"
							>
								<h2 id="vw-article">{ a.title }</h2>
								<ol className="vw-steps">
									{ a.steps.map( ( s ) => (
										<li key={ s }>{ s }</li>
									) ) }
								</ol>
								<Button
									variant="primary"
									onClick={ () => go( a.route ) }
								>
									Direkt dorthin
								</Button>
							</article>
						);
					} )() }
			</div>
		</>
	);
}
