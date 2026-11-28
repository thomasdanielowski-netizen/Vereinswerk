/**
 * Designs (Plan §8.2, ADR-005): Auswahl, Vorschau mit Geräteumschalter, Wechsel mit Übersicht,
 * Optionen mit Kontrastwarnung, Zurücksetzen. Szenarien 10, 21.
 */
import { Button, Modal } from '@wordpress/components';
import { useState } from '@wordpress/element';
import {
	ConfirmDialog,
	ContrastLight,
	HelpBlock,
	PageHeader,
	SegmentedControl,
	ToggleText,
} from '@wir-mittendrin/admin-ui';
import { DESIGNS, IMG } from '../data';
import { useStore } from '../store';

function Preview( { design, onClose, onUse, isActive } ) {
	const [ device, setDevice ] = useState( 'desktop' );
	return (
		<Modal
			title={ `Vorschau: ${ design.title }` }
			onRequestClose={ onClose }
			size="large"
			className="vw-preview-modal"
		>
			<div className="vw-preview-modal__bar">
				<SegmentedControl
					label="Gerät"
					options={ [
						{ value: 'desktop', label: 'Computer' },
						{ value: 'smartphone', label: 'Smartphone' },
					] }
					value={ device }
					onChange={ setDevice }
				/>
				<p className="vw-muted">
					Mit deinen Inhalten. Die Vorschau verändert deine Webseite
					nicht.
				</p>
			</div>
			<div className={ `vw-preview-frame vw-preview-frame--${ device }` }>
				<img
					src={ IMG( `vorschau-${ design.slug }-${ device }.jpg` ) }
					alt={ `Startseite im Design ${ design.title } auf dem ${ device === 'desktop' ? 'Computer' : 'Smartphone' }` }
				/>
			</div>
			<div className="vwa-confirm__actions">
				<Button variant="tertiary" onClick={ onClose }>
					Schließen
				</Button>
				{ ! isActive && (
					<Button variant="primary" onClick={ onUse }>
						Dieses Design verwenden
					</Button>
				) }
			</div>
		</Modal>
	);
}

export default function Designs() {
	const { activeDesign, setActiveDesign, notify } = useStore();
	const [ preview, setPreview ] = useState( null );
	const [ confirm, setConfirm ] = useState( null );
	const [ reset, setReset ] = useState( false );
	const [ original, setOriginal ] = useState( false );
	const active = DESIGNS.find( ( d ) => d.slug === activeDesign );

	const doSwitch = ( design ) => {
		const previous = activeDesign;
		setActiveDesign( design.slug );
		setConfirm( null );
		setPreview( null );
		notify(
			`Fertig: „${ design.title }“ ist aktiv. Deine Inhalte, Menüs und Bilder wurden nicht verändert.`,
			[
				{
					label: 'Rückgängig',
					onClick: () => setActiveDesign( previous ),
				},
			]
		);
	};

	return (
		<>
			<PageHeader
				eyebrow="Webseite gestalten"
				title="Designs"
				description="Ein Design bestimmt Farben, Schriften, Formen sowie Kopf- und Fußbereich. Deine Inhalte bleiben beim Wechsel unverändert."
			/>
			<HelpBlock
				what="Du wählst eine von vier Designwelten für deine gesamte Webseite."
				effect="Farben, Schriften, Formen, Kopf- und Fußbereich ändern sich. Texte, Bilder, Seiten und Menüs bleiben gleich."
				recommended="„Gemeinschaft“ passt für die meisten Vereine. Sieh dir jedes Design zuerst in der Vorschau an."
				where="Auf allen Seiten deiner Webseite."
				undo="Direkt nach dem Wechsel über „Rückgängig“ oder später, indem du das vorherige Design wieder wählst. Deine Anpassungen pro Design bleiben gespeichert."
			/>
			<ul className="vw-design-grid">
				{ DESIGNS.map( ( design ) => {
					const isActive = design.slug === activeDesign;
					return (
						<li
							key={ design.slug }
							className={
								'vw-design-card' +
								( isActive ? ' is-active' : '' )
							}
						>
							<img
								src={ IMG( `design-${ design.slug }.jpg` ) }
								alt=""
							/>
							<div className="vw-design-card__body">
								<h2 className="vw-design-card__title">
									{ design.title }
									{ isActive && (
										<span className="vwa-badge vwa-badge--good">
											Aktiv
										</span>
									) }
									{ design.recommended && ! isActive && (
										<span className="vwa-badge">
											Empfohlen
										</span>
									) }
								</h2>
								<p>{ design.description }</p>
								<p className="vw-muted">
									<strong>Geeignet für:</strong>{ ' ' }
									{ design.suitable }
								</p>
								{ design.snapshot && (
									<p className="vw-muted">
										Deine früheren Anpassungen sind
										gespeichert (Stand { design.snapshot }).
									</p>
								) }
								<div className="vw-design-card__actions">
									<Button
										variant="secondary"
										onClick={ () => setPreview( design ) }
										aria-label={ `Vorschau von ${ design.title }` }
									>
										Vorschau
									</Button>
									{ ! isActive && (
										<Button
											variant="primary"
											onClick={ () =>
												setConfirm( design )
											}
											aria-label={ `${ design.title } verwenden` }
										>
											Verwenden
										</Button>
									) }
								</div>
							</div>
						</li>
					);
				} ) }
			</ul>

			<section className="vw-card" aria-labelledby="vw-active-options">
				<h2 id="vw-active-options" className="vw-card__title">
					Einstellungen von „{ active.title }“
				</h2>
				{ active.option ? (
					<>
						<ToggleText
							label={ active.option.label }
							checked={ original }
							on="An"
							off="Aus"
							onChange={ setOriginal }
							help={ active.option.description }
						/>
						{ original && (
							<ContrastLight
								foreground={ active.option.foreground }
								background={ active.option.background }
								against="Original-Orange (weißer Text)"
							/>
						) }
					</>
				) : (
					<p className="vw-muted">
						Dieses Design hat keine zusätzlichen Optionen.
					</p>
				) }
				<div className="vwa-action-bar">
					<div className="vwa-action-bar__main">
						<Button variant="secondary" href="#/gestalten/farben">
							Farben und Schriften anpassen
						</Button>
					</div>
					<div className="vwa-action-bar__destructive">
						<Button
							variant="tertiary"
							isDestructive
							onClick={ () => setReset( true ) }
						>
							Design zurücksetzen
						</Button>
					</div>
				</div>
			</section>

			{ preview && (
				<Preview
					design={ preview }
					isActive={ preview.slug === activeDesign }
					onClose={ () => setPreview( null ) }
					onUse={ () => setConfirm( preview ) }
				/>
			) }
			{ confirm && (
				<ConfirmDialog
					title={ `Zu „${ confirm.title }“ wechseln?` }
					confirmLabel="Design wechseln"
					onConfirm={ () => doSwitch( confirm ) }
					onCancel={ () => setConfirm( null ) }
					size="medium"
				>
					<div className="vw-switch-summary">
						<div>
							<h3>Bleibt gleich</h3>
							<ul>
								<li>Seiten und Beiträge</li>
								<li>Menüs</li>
								<li>Bilder</li>
								<li>Vereinsdaten</li>
							</ul>
						</div>
						<div>
							<h3>Ändert sich</h3>
							<ul>
								<li>Farben und Schriften</li>
								<li>Formen von Buttons, Karten und Bildern</li>
								<li>Kopfbereich: { confirm.header }</li>
								<li>Fußbereich: { confirm.footer }</li>
							</ul>
						</div>
					</div>
					<p className="vw-muted">
						{ confirm.snapshot
							? `Deine früheren Anpassungen in „${ confirm.title }“ werden wiederhergestellt (Stand ${ confirm.snapshot }).`
							: `„${ confirm.title }“ startet mit seinen Standardwerten.` }{ ' ' }
						Deine Anpassungen in „{ active.title }“ bleiben
						gespeichert.
					</p>
				</ConfirmDialog>
			) }
			{ reset && (
				<ConfirmDialog
					title={ `„${ active.title }“ zurücksetzen?` }
					confirmLabel="Zurücksetzen"
					isDestructive
					onConfirm={ () => {
						setReset( false );
						notify(
							'Das Design wurde zurückgesetzt. Eine Sicherung liegt unter „Werkzeuge“.',
							[ { label: 'Rückgängig', onClick: () => {} } ]
						);
					} }
					onCancel={ () => setReset( false ) }
				>
					<p>
						Deine Farb-, Schrift- und Kopfbereich-Anpassungen in
						diesem Design gehen auf den Standard zurück. Inhalte,
						Menüs und Bilder bleiben unverändert. Vorher wird
						automatisch eine Sicherung angelegt.
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}
