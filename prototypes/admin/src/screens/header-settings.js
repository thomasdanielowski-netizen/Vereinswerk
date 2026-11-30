/**
 * Kopfbereich (Einstellungsseite nach dem Standardaufbau): Logo, kompaktes Logo, Aufbau als
 * Bildkacheln, Button, Fixierung, Wirkungsort, Vorschau Computer/Smartphone. Szenarien 02, 08.
 */
import { Button, RangeControl, TextControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import {
	ActionBar,
	Advanced,
	ChoiceTiles,
	HelpBlock,
	PageHeader,
	ResetToDefault,
	ToggleText,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { ORG } from '../data';
import { useStore } from '../store';
import { HeaderScheme } from '../illustrations';

const VARIANTS = [
	{ value: 'links', label: 'Logo links, Menü rechts', recommended: true },
	{ value: 'zentriert', label: 'Zentriert' },
	{ value: 'zweizeilig', label: 'Mit Infoleiste' },
	{ value: 'transparent', label: 'Über dem Banner' },
	{ value: 'geteilt', label: 'Menü links, Logo mittig' },
	{ value: 'kompakt', label: 'Kompakt' },
	{ value: 'klassisch', label: 'Klassisch' },
];
const SIZES = { klein: 40, mittel: 56, gross: 80 };

export default function HeaderSettings() {
	const { isExpert, notify } = useStore();
	const [ variant, setVariant ] = useState( 'links' );
	const [ showAll, setShowAll ] = useState( false );
	const [ size, setSize ] = useState( 'mittel' );
	const [ px, setPx ] = useState( 56 );
	const [ sticky, setSticky ] = useState( true );
	const [ label, setLabel ] = useState( 'Jetzt spenden' );
	const [ target, setTarget ] = useState( 'Spenden' );
	const [ changed, setChanged ] = useState( false );
	const mark = ( fn ) => ( value ) => {
		fn( value );
		setChanged( true );
	};
	const logoSize = isExpert ? px : SIZES[ size ];
	const visible = showAll || isExpert ? VARIANTS : VARIANTS.slice( 0, 4 );

	return (
		<>
			<PageHeader
				eyebrow="Webseite gestalten"
				title="Kopfbereich"
				description="Logo, Aufbau und der hervorgehobene Button oben auf jeder Seite."
			/>
			<HelpBlock
				what="Logo, Aufbau und Button im Kopfbereich deiner Webseite."
				effect="Der Kopfbereich ändert sich auf allen Seiten gleichzeitig."
				recommended="Der vom Design empfohlene Aufbau. Ein Logo mit wenig Rand wirkt in „Mittel“ am besten."
				where="Ganz oben auf jeder Seite, auf dem Smartphone mit Menü-Button."
				undo="„Änderungen verwerfen“ oder „Standard wiederherstellen“; nach dem Veröffentlichen über die Gestaltungsversionen."
			/>
			<div className="vw-editor-layout">
				<div className="vw-editor-layout__form">
					<section className="vw-card" aria-labelledby="vw-logo">
						<h2 id="vw-logo" className="vw-card__title">
							Logo
						</h2>
						<div className="vw-logo-row">
							<img
								src={ ORG.logo }
								alt="Aktuelles Logo"
								width="64"
								height="64"
							/>
							<div>
								<p>
									<strong>logo-sonnenseite.png</strong>
									<br />
									<span className="vw-muted">
										Wird auch im Fußbereich und als kleines
										Symbol im Browser-Tab genutzt.
									</span>
								</p>
								<Button
									variant="secondary"
									onClick={ () => {
										setChanged( true );
										notify(
											'Die Mediathek öffnet sich (im Entwurf nicht ausgeführt). Das alte Logo bleibt in der Mediathek erhalten.'
										);
									} }
								>
									Logo ersetzen
								</Button>
							</div>
						</div>
						{ isExpert ? (
							<RangeControl
								__nextHasNoMarginBottom
								label="Logo-Größe (Pixel)"
								min={ 32 }
								max={ 120 }
								value={ px }
								onChange={ mark( setPx ) }
							/>
						) : (
							<ChoiceTiles
								label="Logo-Größe"
								size="small"
								columns={ 3 }
								value={ size }
								onChange={ mark( setSize ) }
								options={ [
									{
										value: 'klein',
										label: 'Klein',
										preview: (
											<span
												className="vw-size-demo"
												style={ { '--s': '14px' } }
											/>
										),
									},
									{
										value: 'mittel',
										label: 'Mittel',
										badge: 'Standard',
										preview: (
											<span
												className="vw-size-demo"
												style={ { '--s': '20px' } }
											/>
										),
									},
									{
										value: 'gross',
										label: 'Groß',
										preview: (
											<span
												className="vw-size-demo"
												style={ { '--s': '28px' } }
											/>
										),
									},
								] }
							/>
						) }
						<Advanced
							label="Kompaktes Logo für Smartphone und beim Scrollen"
							initialOpen={ isExpert }
						>
							<p className="vw-muted">
								Optional, z. B. nur das Bildzeichen ohne
								Schriftzug. Ohne kompaktes Logo wird das normale
								Logo verkleinert.
							</p>
							<Button
								variant="secondary"
								onClick={ () =>
									notify(
										'Die Mediathek öffnet sich (im Entwurf nicht ausgeführt).'
									)
								}
							>
								Kompaktes Logo wählen
							</Button>
						</Advanced>
					</section>

					<section className="vw-card" aria-labelledby="vw-layout">
						<h2 id="vw-layout" className="vw-card__title">
							Aufbau
						</h2>
						<ChoiceTiles
							label="Aufbau des Kopfbereichs"
							hideLabel
							columns={ 2 }
							size="small"
							value={ variant }
							onChange={ mark( setVariant ) }
							options={ visible.map( ( v ) => ( {
								value: v.value,
								label: v.label,
								badge: v.recommended
									? 'Empfohlen für Gemeinschaft'
									: undefined,
								preview: <HeaderScheme variant={ v.value } />,
							} ) ) }
						/>
						{ ! isExpert && ! showAll && (
							<Button
								variant="link"
								onClick={ () => setShowAll( true ) }
							>
								Drei weitere Varianten zeigen
							</Button>
						) }
						<ResetToDefault
							isDefault={ variant === 'links' }
							defaultLabel="Logo links, Menü rechts"
							onReset={ () => setVariant( 'links' ) }
						/>
					</section>

					<section className="vw-card" aria-labelledby="vw-button">
						<h2 id="vw-button" className="vw-card__title">
							Hervorgehobener Button
						</h2>
						<div className="vw-stack">
							<TextControl
								__nextHasNoMarginBottom
								label="Beschriftung"
								value={ label }
								onChange={ mark( setLabel ) }
							/>
							<TextControl
								__nextHasNoMarginBottom
								label="Führt zur Seite"
								value={ target }
								onChange={ mark( setTarget ) }
								help="Seite suchen oder Adresse eingeben. Ohne Ziel wird kein Button angezeigt."
							/>
							<ToggleText
								label="Beim Scrollen oben bleiben"
								checked={ sticky }
								on="An"
								off="Aus"
								onChange={ mark( setSticky ) }
							/>
						</div>
						<WhereVisible
							where="allen Seiten, oben rechts; auf dem Smartphone im Menü"
							onShow={ () =>
								notify(
									'Die Vorschau scrollt zum Kopfbereich und hebt ihn hervor (im Entwurf nicht ausgeführt).'
								)
							}
						/>
					</section>

					<ActionBar
						hasChanges={ changed }
						onPublish={ () => {
							setChanged( false );
							notify(
								'Veröffentlicht. Der Kopfbereich ist auf allen Seiten aktualisiert.'
							);
						} }
						onSaveDraft={ () => notify( 'Entwurf gespeichert.' ) }
						onPreview={ () =>
							notify(
								'Die Vorschau öffnet sich in einem neuen Tab (im Entwurf nicht ausgeführt).'
							)
						}
						onDiscard={ () => {
							setVariant( 'links' );
							setSize( 'mittel' );
							setPx( 56 );
							setChanged( false );
						} }
					/>
				</div>
				<aside
					className="vw-editor-layout__preview"
					aria-label="Vorschau des Kopfbereichs"
				>
					<p className="vw-preview-label">Computer</p>
					<div className="vw-header-preview">
						<HeaderScheme
							variant={ variant }
							logoScale={ logoSize / 56 }
						/>
					</div>
					<p className="vw-preview-label">Smartphone</p>
					<div className="vw-header-preview vw-header-preview--phone">
						<img
							src={ ORG.logo }
							alt=""
							style={ { width: Math.max( 22, logoSize / 2.6 ) } }
						/>
						<span
							className="vw-header-preview__menu"
							aria-hidden="true"
						>
							☰ Menü
						</span>
					</div>
				</aside>
			</div>
		</>
	);
}
