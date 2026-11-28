/**
 * Farben und Schriften (Plan §10, §10.1): Einsteiger mit Farbsets und Schriftpaaren als Kacheln,
 * Experte mit Einzelfarben und Kontrastampel; Entwurf → Vorschau → Veröffentlichen; Gestaltungsversionen.
 * Szenarien 03, 19, 21.
 */
import { Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import {
	ActionBar,
	Advanced,
	ChoiceTiles,
	ColorField,
	ConfirmDialog,
	DraftBanner,
	HelpBlock,
	PageHeader,
	ResetToDefault,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { COLOR_SETS, FONT_PAIRS, VERSIONS } from '../data';
import { useStore } from '../store';

const PUBLISHED = {
	set: 'standard',
	font: 'standard',
	primary: '#254B6D',
	accent: '#E99438',
	background: '#F7F3ED',
	text: '#1E2A35',
	button: '#E99438',
	buttonText: '#1B2A3A',
};
const PALETTE = [
	{ name: 'Dunkelblau', color: '#254B6D' },
	{ name: 'Nachtblau', color: '#14283B' },
	{ name: 'Waldgrün', color: '#2F5D46' },
	{ name: 'Orange', color: '#E99438' },
	{ name: 'Orange hell', color: '#F4C58F' },
	{ name: 'Gelb', color: '#D9A441' },
	{ name: 'Creme', color: '#F7F3ED' },
	{ name: 'Hellblau', color: '#E5EDF2' },
	{ name: 'Weiß', color: '#FFFFFF' },
	{ name: 'Anthrazit', color: '#1E2A35' },
	{ name: 'Grau', color: '#8C8F94' },
	{ name: 'Hellgrau', color: '#C3C4C7' },
];

// Entwurf bleibt erhalten, wenn man den Bildschirm verlässt (wie die echte Entwurfsebene).
let persisted = PUBLISHED;

function SitePreview( { values } ) {
	const pair = FONT_PAIRS.find( ( f ) => f.value === values.font );
	return (
		<div
			className="vw-site-preview"
			style={ {
				'--p-primary': values.primary,
				'--p-accent': values.accent,
				'--p-accent-text': values.accentText,
				'--p-bg': values.background,
				'--p-text': values.text,
				'--p-button': values.button,
				'--p-button-text': values.buttonText,
				'--p-heading-font': pair.heading,
				'--p-body-font': pair.body,
			} }
			aria-label="Vorschau mit den gewählten Farben und Schriften"
			role="img"
		>
			<div className="vw-site-preview__header">
				<span className="vw-site-preview__logo" /> Beispielverein{ ' ' }
				<span className="vw-site-preview__nav">
					Über uns · Aktuelles · Kontakt
				</span>
			</div>
			<div className="vw-site-preview__hero">
				<p className="vw-site-preview__h1">
					Gemeinsam <span>mittendrin</span>
				</p>
				<p className="vw-site-preview__text">
					Wir bringen Menschen zusammen – beim Wohnen, in der Freizeit
					und bei Festen.
				</p>
				<span className="vw-site-preview__button">Mehr über uns</span>
			</div>
			<div className="vw-site-preview__cards">
				<span />
				<span />
				<span />
			</div>
		</div>
	);
}

export default function ColorsFonts() {
	const { isExpert, notify, setDraftCount } = useStore();
	const [ values, setValuesState ] = useState( () => persisted );
	const setValues = ( next ) => {
		persisted = next;
		setValuesState( next );
	};
	const [ restore, setRestore ] = useState( null );
	const changes = Object.keys( PUBLISHED ).filter(
		( key ) => values[ key ] !== PUBLISHED[ key ]
	).length;
	const update = ( patch ) => {
		const next = { ...values, ...patch };
		setValues( next );
		setDraftCount(
			Object.keys( PUBLISHED ).filter(
				( key ) => next[ key ] !== PUBLISHED[ key ]
			).length
		);
	};
	const applySet = ( setValue ) => {
		const set = COLOR_SETS.gemeinschaft.find(
			( s ) => s.value === setValue
		);
		update( {
			set: setValue,
			background: set.colors[ 0 ],
			primary: set.colors[ 1 ],
			accent: set.colors[ 2 ],
			button: set.colors[ 2 ],
			text: set.colors[ 3 ],
			accentText: set.accentText,
		} );
	};

	return (
		<>
			<PageHeader
				eyebrow="Webseite gestalten"
				title="Farben und Schriften"
				description="Änderungen landen zuerst in einem Entwurf. Erst „Veröffentlichen“ macht sie auf der Webseite sichtbar."
			/>
			<HelpBlock
				what="Farben und Schriften deiner Webseite."
				effect="Die Änderung wirkt auf allen Seiten. Zuerst entsteht ein Entwurf, den nur du siehst."
				recommended="Ein Farbset statt einzelner Farben: Die Sets sind auf gute Lesbarkeit geprüft."
				where="Überschriften, Texte, Buttons, Links und farbige Flächen auf allen Seiten."
				undo="„Änderungen verwerfen“ vor dem Veröffentlichen; danach über „Gestaltungsversionen“."
			/>
			<DraftBanner
				count={ changes }
				onPreview={ () =>
					notify(
						'Die Vorschau mit deinem Entwurf öffnet sich in einem neuen Tab (im Entwurf nicht ausgeführt).'
					)
				}
				onPublish={ () => {
					setDraftCount( 0 );
					notify(
						'Veröffentlicht. Eine Gestaltungsversion wurde gespeichert.'
					);
				} }
				onDiscard={ () => {
					setValues( PUBLISHED );
					setDraftCount( 0 );
				} }
			/>
			<div className="vw-editor-layout">
				<div className="vw-editor-layout__form">
					<section className="vw-card" aria-labelledby="vw-colors">
						<h2 id="vw-colors" className="vw-card__title">
							Farben
						</h2>
						<ChoiceTiles
							label="Farbset"
							hideLabel
							columns={ 2 }
							size="small"
							value={ values.set }
							onChange={ applySet }
							options={ COLOR_SETS.gemeinschaft.map(
								( set ) => ( {
									value: set.value,
									label: set.label,
									badge:
										set.value === 'standard'
											? 'Standard'
											: undefined,
									description: set.description,
									preview: (
										<span className="vw-swatches">
											{ set.colors.map( ( c ) => (
												<span
													key={ c }
													style={ { background: c } }
												/>
											) ) }
										</span>
									),
								} )
							) }
						/>
						<WhereVisible where="allen Seiten: Überschriften, Buttons, Flächen und Links" />
						{ isExpert && (
							<div className="vw-stack vw-stack--grid">
								<ColorField
									label="Hauptfarbe (Überschriften, Links)"
									value={ values.primary }
									colors={ PALETTE }
									onChange={ ( v ) =>
										update( { primary: v, set: 'eigene' } )
									}
									contrastWith={ values.background }
									contrastLabel="Hintergrund"
								/>
								<ColorField
									label="Akzentfarbe (Flächen, Dekor)"
									value={ values.accent }
									colors={ PALETTE }
									onChange={ ( v ) =>
										update( { accent: v, set: 'eigene' } )
									}
								/>
								<ColorField
									label="Hintergrund"
									value={ values.background }
									colors={ PALETTE }
									onChange={ ( v ) =>
										update( {
											background: v,
											set: 'eigene',
										} )
									}
									contrastWith={ values.text }
									contrastLabel="Fließtext"
								/>
								<ColorField
									label="Fließtext"
									value={ values.text }
									colors={ PALETTE }
									onChange={ ( v ) =>
										update( { text: v, set: 'eigene' } )
									}
									contrastWith={ values.background }
									contrastLabel="Hintergrund"
								/>
								<ColorField
									label="Buttons"
									value={ values.button }
									colors={ PALETTE }
									onChange={ ( v ) =>
										update( { button: v, set: 'eigene' } )
									}
									contrastWith={ values.buttonText }
									contrastLabel="Button-Text"
								/>
								<ColorField
									label="Button-Text"
									value={ values.buttonText }
									colors={ [
										{ name: 'Dunkel', color: '#1B2A3A' },
										{ name: 'Weiß', color: '#FFFFFF' },
									] }
									onChange={ ( v ) =>
										update( {
											buttonText: v,
											set: 'eigene',
										} )
									}
									contrastWith={ values.button }
									contrastLabel="Button"
								/>
							</div>
						) }
						<ResetToDefault
							isDefault={
								values.set === 'standard' && changes === 0
							}
							defaultLabel="Farbset „Standard“"
							onReset={ () => applySet( 'standard' ) }
						/>
					</section>

					<section className="vw-card" aria-labelledby="vw-fonts">
						<h2 id="vw-fonts" className="vw-card__title">
							Schriften
						</h2>
						<ChoiceTiles
							label="Schriftpaar"
							hideLabel
							columns={ 3 }
							size="small"
							value={ values.font }
							onChange={ ( font ) => update( { font } ) }
							options={ FONT_PAIRS.map( ( pair ) => ( {
								value: pair.value,
								label: pair.label,
								description: pair.description,
								preview: (
									<span
										className="vw-font-sample"
										style={ { fontFamily: pair.heading } }
									>
										Aa{ ' ' }
										<span
											style={ { fontFamily: pair.body } }
										>
											Gemeinsam
										</span>
									</span>
								),
							} ) ) }
						/>
						{ isExpert && (
							<Advanced label="Erweitert: Schriftgrößen">
								<p className="vw-muted">
									Schriftgröße Fließtext, Überschriften-Skala
									und Zeilenabstand (Experteneinstellungen; im
									Entwurf nur angedeutet).
								</p>
							</Advanced>
						) }
					</section>

					<ActionBar
						hasChanges={ changes > 0 }
						onPublish={ () => {
							setDraftCount( 0 );
							notify(
								'Veröffentlicht. Eine Gestaltungsversion wurde gespeichert.'
							);
						} }
						onSaveDraft={ () =>
							notify(
								'Entwurf gespeichert. Er ist auf der Webseite noch nicht sichtbar.'
							)
						}
						onPreview={ () =>
							notify(
								'Die Vorschau mit deinem Entwurf öffnet sich in einem neuen Tab (im Entwurf nicht ausgeführt).'
							)
						}
						onDiscard={ () => {
							setValues( PUBLISHED );
							setDraftCount( 0 );
						} }
					/>

					<section className="vw-card" aria-labelledby="vw-versions">
						<h2 id="vw-versions" className="vw-card__title">
							Gestaltungsversionen
						</h2>
						<p className="vw-muted">
							Jede Veröffentlichung wird gespeichert. Du kannst
							jederzeit zu einer früheren Version zurückkehren.
						</p>
						<ul className="vw-list">
							{ VERSIONS.map( ( version, index ) => (
								<li key={ version.id }>
									<span>
										<strong>{ version.label }</strong>
										<span className="vw-muted">
											{ ' ' }
											· { version.when }, { version.who }
										</span>
									</span>
									{ index > 0 && (
										<Button
											variant="link"
											onClick={ () =>
												setRestore( version )
											}
										>
											Wiederherstellen
										</Button>
									) }
								</li>
							) ) }
						</ul>
					</section>
				</div>
				<aside
					className="vw-editor-layout__preview"
					aria-label="Vorschau"
				>
					<p className="vw-preview-label">
						Vorschau{ ' ' }
						{ changes > 0 ? '(Entwurf)' : '(veröffentlicht)' }
					</p>
					<SitePreview values={ values } />
				</aside>
			</div>
			{ restore && (
				<ConfirmDialog
					title={ `Version „${ restore.label }“ wiederherstellen?` }
					confirmLabel="Als Entwurf wiederherstellen"
					onConfirm={ () => {
						setRestore( null );
						update( { set: 'kuehl', background: '#E5EDF2' } );
						notify(
							`Version „${ restore.label }“ liegt jetzt als Entwurf vor. Prüfe sie in der Vorschau und veröffentliche sie dann.`
						);
					} }
					onCancel={ () => setRestore( null ) }
				>
					<p>
						Die Farben und Schriften dieser Version werden als
						Entwurf geladen. Deine Webseite ändert sich erst, wenn
						du veröffentlichst. Die aktuelle Fassung bleibt als
						Version erhalten.
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}
