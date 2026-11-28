/**
 * Visuelle Vorlagenbibliothek (Ergänzung 3): Kategorien, Suche, große Vorschau, Einfügen ohne Überschreiben.
 * Szenarien 13, 18.
 */
import { Button, SearchControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { PageHeader } from '@wir-mittendrin/admin-ui';
import { TEMPLATES } from '../data';
import { useStore } from '../store';

const CATEGORIES = [
	'Alle',
	'Banner',
	'Text und Bild',
	'Karten',
	'Zahlen',
	'Zitate und Hinweise',
	'Aufrufe',
];

export function Library( { onInsert } ) {
	const [ category, setCategory ] = useState( 'Alle' );
	const [ query, setQuery ] = useState( '' );
	const [ preview, setPreview ] = useState( null );
	const list = TEMPLATES.filter(
		( t ) =>
			( category === 'Alle' || t.category === category ) &&
			( ! query ||
				( t.title + t.use )
					.toLowerCase()
					.includes( query.toLowerCase() ) )
	);
	if ( preview ) {
		return (
			<div className="vw-library-preview">
				<Button variant="link" onClick={ () => setPreview( null ) }>
					← Zurück zur Übersicht
				</Button>
				<h2>{ preview.title }</h2>
				<p>{ preview.use }</p>
				<img
					src={ preview.image }
					alt={ `Große Vorschau der Vorlage „${ preview.title }“ im aktiven Design` }
				/>
				<p className="vw-muted">
					Die Vorlage wird mit Beispieltexten eingefügt, die du danach
					ersetzt. Bestehende Abschnitte bleiben unverändert.
				</p>
				<Button variant="primary" onClick={ () => onInsert( preview ) }>
					Diese Vorlage einfügen
				</Button>
			</div>
		);
	}
	return (
		<div className="vw-library">
			<nav className="vw-library__cats" aria-label="Kategorien">
				<ul>
					{ CATEGORIES.map( ( cat ) => (
						<li key={ cat }>
							<Button
								variant={
									cat === category ? 'primary' : 'tertiary'
								}
								onClick={ () => setCategory( cat ) }
								aria-pressed={ cat === category }
							>
								{ cat }
							</Button>
						</li>
					) ) }
				</ul>
			</nav>
			<div>
				<SearchControl
					__nextHasNoMarginBottom
					label="Vorlagen durchsuchen"
					value={ query }
					onChange={ setQuery }
				/>
				<p className="vw-muted" aria-live="polite">
					{ list.length } Vorlagen · angezeigt im aktiven Design
				</p>
				<ul className="vw-library__grid">
					{ list.map( ( template ) => (
						<li key={ template.id } className="vw-library__item">
							<button
								type="button"
								onClick={ () => setPreview( template ) }
								className="vw-library__open"
							>
								<img src={ template.image } alt="" />
								<span className="vw-library__title">
									{ template.title }
								</span>
								<span className="vw-muted">
									{ template.use }
								</span>
							</button>
							<Button
								variant="secondary"
								size="compact"
								onClick={ () => onInsert( template ) }
							>
								Einfügen
							</Button>
						</li>
					) ) }
				</ul>
			</div>
		</div>
	);
}

export default function TemplateLibrary() {
	const { notify } = useStore();
	return (
		<div className="vw-standalone">
			<PageHeader
				eyebrow="Editor · Vorlagenbibliothek"
				title="Abschnitt hinzufügen"
				description="Wähle eine Vorlage anhand der Vorschau. Sie wird unter dem ausgewählten Abschnitt eingefügt."
				actions={
					<Button variant="secondary" href="#/editor/seitenaufbau">
						Zum Seitenaufbau
					</Button>
				}
			/>
			<Library
				onInsert={ ( t ) =>
					notify(
						`„${ t.title }“ wurde eingefügt. Bestehende Inhalte bleiben unverändert.`
					)
				}
			/>
		</div>
	);
}
