/**
 * Vereinfachte Navigation (Plan §10): Seiten hinzufügen, Reihenfolge, Untermenü. Szenario 08.
 */
import { Button, SelectControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { arrowDown, arrowUp, trash } from '@wordpress/icons';
import {
	ActionBar,
	HelpBlock,
	PageHeader,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { PAGES } from '../data';
import { useStore } from '../store';

const START = [
	{ id: 2, title: 'Über uns', sub: false },
	{ id: 3, title: 'Aktuelles', sub: false },
	{ id: 4, title: 'Spenden', sub: false },
	{ id: 5, title: 'Kontakt', sub: false },
];

export default function Navigation() {
	const { isExpert, notify } = useStore();
	const [ items, setItems ] = useState( START );
	const [ add, setAdd ] = useState( '' );
	const changed = JSON.stringify( items ) !== JSON.stringify( START );
	const move = ( i, d ) => {
		const next = [ ...items ];
		const [ item ] = next.splice( i, 1 );
		next.splice( i + d, 0, item );
		setItems( next );
	};
	const available = PAGES.filter(
		( p ) => ! items.some( ( i ) => i.id === p.id ) && p.id !== 1
	);
	return (
		<>
			<PageHeader
				eyebrow="Webseite gestalten"
				title="Navigation"
				description="Die Menüpunkte oben auf deiner Webseite."
			/>
			<HelpBlock
				what="Welche Seiten im Menü stehen und in welcher Reihenfolge."
				effect="Das Menü ändert sich auf allen Seiten und im Smartphone-Menü."
				recommended="Höchstens sechs Punkte; Unterseiten als Untermenü."
				where="Im Kopfbereich jeder Seite."
				undo="„Änderungen verwerfen“ oder später über die Gestaltungsversionen."
			/>
			<div className="vw-editor-layout">
				<section
					className="vw-card vw-editor-layout__form"
					aria-labelledby="vw-menu"
				>
					<h2 id="vw-menu" className="vw-card__title">
						Hauptmenü
					</h2>
					<ol className="vw-menu-list">
						{ items.map( ( item, i ) => (
							<li
								key={ item.id }
								className={ item.sub ? 'is-sub' : '' }
							>
								<span className="vw-menu-list__title">
									{ item.sub && (
										<span aria-hidden="true">↳ </span>
									) }
									{ item.title }
									{ item.sub && (
										<span className="screen-reader-text">
											{ ' ' }
											(Untermenü)
										</span>
									) }
								</span>
								<Button
									size="small"
									variant="link"
									onClick={ () =>
										setItems(
											items.map( ( x, k ) =>
												k === i
													? { ...x, sub: ! x.sub }
													: x
											)
										)
									}
									accessibleWhenDisabled
									disabled={ i === 0 }
								>
									{ item.sub
										? 'Hauptpunkt'
										: 'Als Unterpunkt' }
								</Button>
								<Button
									size="small"
									icon={ arrowUp }
									label={ `${ item.title } nach oben` }
									accessibleWhenDisabled
									disabled={ i === 0 }
									onClick={ () => move( i, -1 ) }
								/>
								<Button
									size="small"
									icon={ arrowDown }
									label={ `${ item.title } nach unten` }
									accessibleWhenDisabled
									disabled={ i === items.length - 1 }
									onClick={ () => move( i, 1 ) }
								/>
								<Button
									size="small"
									icon={ trash }
									label={ `${ item.title } aus dem Menü entfernen` }
									onClick={ () =>
										setItems(
											items.filter(
												( x ) => x.id !== item.id
											)
										)
									}
								/>
							</li>
						) ) }
					</ol>
					<div className="vw-add-row">
						<SelectControl
							__nextHasNoMarginBottom
							label="Seite hinzufügen"
							value={ add }
							onChange={ setAdd }
							options={ [
								{ label: 'Seite wählen …', value: '' },
								...available.map( ( p ) => ( {
									label: p.title,
									value: String( p.id ),
								} ) ),
							] }
						/>
						<Button
							variant="secondary"
							accessibleWhenDisabled
							disabled={ ! add }
							onClick={ () => {
								const p = PAGES.find(
									( x ) => String( x.id ) === add
								);
								setItems( [
									...items,
									{ id: p.id, title: p.title, sub: false },
								] );
								setAdd( '' );
							} }
						>
							Hinzufügen
						</Button>
					</div>
					<WhereVisible where="allen Seiten im Kopfbereich und im Smartphone-Menü" />
					{ isExpert && (
						<p className="vw-muted">
							Links zu anderen Webseiten, Symbole und mehrere
							Menüs bearbeitest du im Website-Editor.{ ' ' }
							<Button
								variant="link"
								onClick={ () =>
									notify(
										'Der Website-Editor öffnet sich (im Entwurf nicht ausgeführt).'
									)
								}
							>
								Im Website-Editor öffnen
							</Button>
						</p>
					) }
					<ActionBar
						hasChanges={ changed }
						onPublish={ () =>
							notify(
								'Veröffentlicht. Das Menü ist aktualisiert.'
							)
						}
						onPreview={ () =>
							notify(
								'Die Vorschau öffnet sich (im Entwurf nicht ausgeführt).'
							)
						}
						onDiscard={ () => setItems( START ) }
					/>
				</section>
				<aside
					className="vw-editor-layout__preview"
					aria-label="Vorschau des Menüs"
				>
					<p className="vw-preview-label">Vorschau</p>
					<div className="vw-menu-preview">
						{ items
							.filter( ( i ) => ! i.sub )
							.map( ( i ) => (
								<span key={ i.id }>
									{ i.title }
									{ items.some(
										( x, k ) =>
											x.sub &&
											items
												.slice( 0, k )
												.reverse()
												.find( ( y ) => ! y.sub )
												?.id === i.id
									)
										? ' ▾'
										: '' }
								</span>
							) ) }
					</div>
				</aside>
			</div>
		</>
	);
}
