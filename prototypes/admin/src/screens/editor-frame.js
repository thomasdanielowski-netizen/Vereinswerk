/**
 * Nachgebildeter Block-Editor-Rahmen für die Entwürfe von Seitenaufbau und Slideshow.
 * Im Produkt sind das Panels im echten WordPress-Editor (ADR-016).
 */
import { Button } from '@wordpress/components';
import { arrowLeft, redo, undo } from '@wordpress/icons';
import { useStore } from '../store';

export default function EditorFrame( {
	title,
	sidebarTitle,
	sidebar,
	children,
	onUndo,
	canUndo,
} ) {
	const { notify } = useStore();
	return (
		<div className="vw-editor">
			<div
				className="vw-editor__top"
				role="region"
				aria-label="Werkzeugleiste des Editors (nachgebildet)"
			>
				<Button
					icon={ arrowLeft }
					href="#/inhalte"
					label="Zurück zu „Inhalte pflegen“"
				/>
				<span className="vw-editor__title">{ title }</span>
				<Button
					icon={ undo }
					label="Rückgängig"
					onClick={ onUndo }
					accessibleWhenDisabled
					disabled={ ! canUndo }
				/>
				<Button
					icon={ redo }
					label="Wiederholen"
					accessibleWhenDisabled
					disabled
				/>
				<span className="vw-editor__spacer" />
				<Button
					variant="tertiary"
					onClick={ () =>
						notify(
							'Die Vorschau der Seite öffnet sich (im Entwurf nicht ausgeführt).'
						)
					}
				>
					Vorschau
				</Button>
				<Button
					variant="primary"
					onClick={ () =>
						notify( 'Gespeichert. Die Seite ist aktualisiert.' )
					}
				>
					Speichern
				</Button>
			</div>
			<div className="vw-editor__body">
				{ /* Scrollbarer Bereich muss per Tastatur erreichbar sein (axe: scrollable-region-focusable). */ }
				{  }
				<div
					tabIndex={ 0 }
					className="vw-editor__canvas"
					role="region"
					aria-label="Seiteninhalt (nachgebildet)"
				>
					{ children }
				</div>
				<aside
					className="vw-editor__sidebar"
					aria-label={ sidebarTitle }
				>
					<h1 className="vw-editor__sidebar-title">
						{ sidebarTitle }
					</h1>
					{ sidebar }
				</aside>
			</div>
		</div>
	);
}
