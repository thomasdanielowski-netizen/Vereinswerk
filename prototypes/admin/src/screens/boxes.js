/**
 * Boxen und Inhaltsabschnitte: globale Gestaltung mit Vererbungsanzeige (Ergänzung 4, ADR-019).
 * Szenarien 07, 16, 17.
 */
import { Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import {
	ActionBar,
	ChoiceTiles,
	ConfirmDialog,
	HelpBlock,
	InheritanceBadge,
	PageHeader,
	ResetToDefault,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { OVERRIDES } from '../data';
import { useStore } from '../store';

const STYLE_PREVIEW = ( style, radius ) => (
	<span
		className={ `vw-box-demo vw-box-demo--${ style }` }
		style={ { borderRadius: radius } }
	>
		<span />
		<span />
	</span>
);
const RADII = { eckig: 2, leicht: 8, rund: 16 };

export default function Boxes() {
	const { notify } = useStore();
	const [ style, setStyle ] = useState( 'schatten' );
	const [ corners, setCorners ] = useState( 'rund' );
	const [ spacing, setSpacing ] = useState( 'normal' );
	const [ overrides, setOverrides ] = useState( OVERRIDES );
	const [ confirmAll, setConfirmAll ] = useState( false );
	const [ changed, setChanged ] = useState( false );
	const mark = ( fn ) => ( v ) => {
		fn( v );
		setChanged( true );
	};
	const resetToGlobal = ( item ) => {
		setOverrides( overrides.filter( ( o ) => o.id !== item.id ) );
		notify(
			`„${ item.section }“ auf „${ item.page }“ nutzt wieder die globale Einstellung.`,
			[
				{
					label: 'Rückgängig',
					onClick: () =>
						setOverrides( ( list ) => [ ...list, item ] ),
				},
			]
		);
	};

	return (
		<>
			<PageHeader
				eyebrow="Webseite gestalten"
				title="Boxen und Inhaltsabschnitte"
				description="Das Aussehen aller Karten und Kästen auf deiner Webseite. Einzelne Abschnitte können davon abweichen."
			/>
			<HelpBlock
				what="Wie Karten und Kästen auf allen Seiten aussehen."
				effect="Alle Karten ändern sich, außer denen, die du auf einer Seite individuell gestaltet hast."
				recommended="Der Standard des Designs. Individuelle Abweichungen nur, wenn ein Abschnitt besonders hervorstechen soll."
				where="Auf allen Seiten mit Karten, z. B. „Was wir tun“ auf der Startseite."
				undo="„Standard wiederherstellen“; einzelne Abschnitte mit „Globale Einstellung verwenden“."
			/>
			<section className="vw-card" aria-labelledby="vw-global">
				<h2 id="vw-global" className="vw-card__title">
					Globale Einstellung <InheritanceBadge isGlobal />
				</h2>
				<div className="vw-stack">
					<ChoiceTiles
						label="Darstellung"
						columns={ 4 }
						size="small"
						value={ style }
						onChange={ mark( setStyle ) }
						options={ [
							{
								value: 'flaeche',
								label: 'Farbige Fläche',
								preview: STYLE_PREVIEW(
									'flaeche',
									RADII[ corners ]
								),
							},
							{
								value: 'rahmen',
								label: 'Mit Rahmen',
								preview: STYLE_PREVIEW(
									'rahmen',
									RADII[ corners ]
								),
							},
							{
								value: 'schatten',
								label: 'Mit Schatten',
								badge: 'Standard',
								preview: STYLE_PREVIEW(
									'schatten',
									RADII[ corners ]
								),
							},
							{
								value: 'ohne',
								label: 'Schlicht',
								preview: STYLE_PREVIEW(
									'ohne',
									RADII[ corners ]
								),
							},
						] }
					/>
					<ChoiceTiles
						label="Ecken"
						columns={ 3 }
						size="small"
						value={ corners }
						onChange={ mark( setCorners ) }
						options={ [
							{
								value: 'eckig',
								label: 'Eckig',
								preview: STYLE_PREVIEW( style, RADII.eckig ),
							},
							{
								value: 'leicht',
								label: 'Leicht abgerundet',
								preview: STYLE_PREVIEW( style, RADII.leicht ),
							},
							{
								value: 'rund',
								label: 'Rund',
								badge: 'Standard',
								preview: STYLE_PREVIEW( style, RADII.rund ),
							},
						] }
					/>
					<ChoiceTiles
						label="Abstand innen"
						columns={ 3 }
						size="small"
						value={ spacing }
						onChange={ mark( setSpacing ) }
						options={ [
							{
								value: 'kompakt',
								label: 'Kompakt',
								preview: (
									<span
										className="vw-pad-demo"
										style={ { '--p': '4px' } }
									/>
								),
							},
							{
								value: 'normal',
								label: 'Normal',
								badge: 'Standard',
								preview: (
									<span
										className="vw-pad-demo"
										style={ { '--p': '10px' } }
									/>
								),
							},
							{
								value: 'gross',
								label: 'Großzügig',
								preview: (
									<span
										className="vw-pad-demo"
										style={ { '--p': '16px' } }
									/>
								),
							},
						] }
					/>
				</div>
				<WhereVisible where="allen Karten und Kästen auf 6 Seiten" />
				<ResetToDefault
					isDefault={
						style === 'schatten' &&
						corners === 'rund' &&
						spacing === 'normal'
					}
					defaultLabel="Mit Schatten, rund, normal"
					onReset={ () => {
						setStyle( 'schatten' );
						setCorners( 'rund' );
						setSpacing( 'normal' );
					} }
				/>
			</section>

			<section className="vw-card" aria-labelledby="vw-overrides">
				<h2 id="vw-overrides" className="vw-card__title">
					Abschnitte mit eigener Gestaltung
				</h2>
				{ overrides.length ? (
					<>
						<p className="vw-muted">
							Diese Abschnitte weichen von der globalen
							Einstellung ab und ändern sich deshalb nicht mit.
						</p>
						<table className="vw-table">
							<thead>
								<tr>
									<th scope="col">Seite</th>
									<th scope="col">Abschnitt</th>
									<th scope="col">Abweichung</th>
									<th scope="col">
										<span className="screen-reader-text">
											Aktion
										</span>
									</th>
								</tr>
							</thead>
							<tbody>
								{ overrides.map( ( item ) => (
									<tr key={ item.id }>
										<td>{ item.page }</td>
										<td>{ item.section }</td>
										<td>{ item.change }</td>
										<td>
											<InheritanceBadge
												isGlobal={ false }
												onUseGlobal={ () =>
													resetToGlobal( item )
												}
											/>
										</td>
									</tr>
								) ) }
							</tbody>
						</table>
						<Button
							variant="secondary"
							onClick={ () => setConfirmAll( true ) }
						>
							Alle auf globale Einstellung zurücksetzen
						</Button>
					</>
				) : (
					<p>
						<span className="vwa-badge vwa-badge--good">
							Alles einheitlich
						</span>{ ' ' }
						Alle Abschnitte nutzen die globale Einstellung.
					</p>
				) }
			</section>
			<ActionBar
				hasChanges={ changed }
				onPublish={ () => {
					setChanged( false );
					notify( 'Veröffentlicht.' );
				} }
				onSaveDraft={ () => notify( 'Entwurf gespeichert.' ) }
				onPreview={ () =>
					notify(
						'Die Vorschau öffnet sich in einem neuen Tab (im Entwurf nicht ausgeführt).'
					)
				}
				onDiscard={ () => {
					setStyle( 'schatten' );
					setCorners( 'rund' );
					setSpacing( 'normal' );
					setChanged( false );
				} }
			/>
			{ confirmAll && (
				<ConfirmDialog
					title="Alle Abschnitte zurücksetzen?"
					confirmLabel="Alle zurücksetzen"
					onConfirm={ () => {
						const before = overrides;
						setOverrides( [] );
						setConfirmAll( false );
						notify(
							`${ before.length } Abschnitte nutzen wieder die globale Einstellung.`,
							[
								{
									label: 'Rückgängig',
									onClick: () => setOverrides( before ),
								},
							]
						);
					} }
					onCancel={ () => setConfirmAll( false ) }
				>
					<p>
						{ overrides.length } Abschnitte verlieren ihre eigene
						Gestaltung und sehen danach aus wie alle anderen Karten.
						Texte und Bilder bleiben unverändert.
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}
