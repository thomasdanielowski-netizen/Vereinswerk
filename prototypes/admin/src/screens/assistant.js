/**
 * Einrichtungsassistent (Plan §10.1, Szenario 01): fragt nur nach Inhalten und Geschmack,
 * überspringbar, später fortsetzbar, überschreibt nichts ohne Rückfrage.
 */
import {
	Button,
	CheckboxControl,
	TextControl,
	TextareaControl,
} from '@wordpress/components';
import { useState } from '@wordpress/element';
import { ChoiceTiles } from '@wir-mittendrin/admin-ui';
import { COLOR_SETS, DESIGNS, FONT_PAIRS, IMG, ORG } from '../data';
import { go, useStore } from '../store';
import { DoneArt } from '../illustrations';

const stepState = ( index, current ) => {
	if ( index === current ) {
		return 'is-current';
	}
	return index < current ? 'is-done' : '';
};

const STEPS = [
	'Euer Verein',
	'Logo',
	'Design',
	'Farben und Schrift',
	'Kontakt',
	'Seiten',
	'Navigation',
	'Startseite',
	'Zusammenfassung',
];

export default function Assistant() {
	const { setActiveDesign, setSetupDone, notify } = useStore();
	const [ step, setStep ] = useState( 0 );
	const [ done, setDone ] = useState( false );
	const [ data, setData ] = useState( {
		name: ORG.name,
		description: 'Wir bringen Menschen mit und ohne Behinderung zusammen.',
		logo: true,
		design: 'gemeinschaft',
		colors: 'standard',
		font: 'standard',
		street: 'Lindenstraße 12',
		city: '12345 Musterstadt',
		email: 'info@example.org',
		phone: '',
		pages: {
			ueber: true,
			aktuelles: true,
			projekte: true,
			termine: true,
			spenden: true,
			kontakt: true,
			impressum: true,
			datenschutz: true,
		},
		keepFront: 'behalten',
		front: 'klassisch',
	} );
	const set = ( patch ) => setData( { ...data, ...patch } );
	const next = () => setStep( Math.min( step + 1, STEPS.length - 1 ) );

	if ( done ) {
		return (
			<div className="vw-wizard vw-wizard--done">
				<div className="vw-card vw-card--pad vw-center">
					<DoneArt />
					<h1>Geschafft! Eure Webseite ist eingerichtet.</h1>
					<p>
						Die Startseite ist veröffentlicht. Impressum und
						Datenschutz liegen als markierte Entwürfe bereit – bitte
						ergänze sie vor dem Start.
					</p>
					<div className="vw-quick vw-center-row">
						<Button
							variant="primary"
							onClick={ () =>
								notify(
									'Die Webseite öffnet sich in einem neuen Tab (im Entwurf nicht ausgeführt).'
								)
							}
						>
							Webseite ansehen
						</Button>
						<Button variant="secondary" onClick={ () => go( '/' ) }>
							Zur Übersicht
						</Button>
					</div>
				</div>
			</div>
		);
	}

	const panels = [
		<div className="vw-stack" key="verein">
			<TextControl
				__nextHasNoMarginBottom
				label="Name eures Vereins"
				value={ data.name }
				onChange={ ( name ) => set( { name } ) }
			/>
			<TextareaControl
				__nextHasNoMarginBottom
				label="Was macht euer Verein? (ein bis zwei Sätze)"
				value={ data.description }
				onChange={ ( description ) => set( { description } ) }
				help="Erscheint auf der Startseite und in Suchmaschinen. Du kannst das später ändern."
			/>
		</div>,
		<div className="vw-stack" key="logo">
			<div className="vw-dropzone">
				<img
					src={ ORG.logo }
					alt="Hochgeladenes Logo"
					width="80"
					height="80"
				/>
				<p>
					<strong>logo-sonnenseite.png</strong> ist hochgeladen.
				</p>
				<Button
					variant="secondary"
					onClick={ () =>
						notify(
							'Die Dateiauswahl öffnet sich (im Entwurf nicht ausgeführt).'
						)
					}
				>
					Anderes Logo wählen
				</Button>
			</div>
			<p className="vw-muted">
				Noch kein Logo? Überspringe den Schritt – dann erscheint der
				Vereinsname in Schrift.
			</p>
		</div>,
		<ChoiceTiles
			key="design"
			label="Welches Design gefällt euch?"
			columns={ 2 }
			value={ data.design }
			onChange={ ( design ) => set( { design } ) }
			options={ DESIGNS.map( ( d ) => ( {
				value: d.slug,
				label: d.title,
				description: d.description,
				image: IMG( `design-${ d.slug }.jpg` ),
				badge: d.recommended ? 'Empfohlen' : undefined,
			} ) ) }
		/>,
		<div className="vw-stack" key="farben">
			<ChoiceTiles
				label="Farben"
				columns={ 2 }
				size="small"
				value={ data.colors }
				onChange={ ( colors ) => set( { colors } ) }
				options={ COLOR_SETS.gemeinschaft.map( ( s ) => ( {
					value: s.value,
					label: s.label,
					description: s.description,
					badge:
						s.value === 'standard' ? 'Passt zum Design' : undefined,
					preview: (
						<span className="vw-swatches">
							{ s.colors.map( ( c ) => (
								<span key={ c } style={ { background: c } } />
							) ) }
						</span>
					),
				} ) ) }
			/>
			<ChoiceTiles
				label="Schrift"
				columns={ 3 }
				size="small"
				value={ data.font }
				onChange={ ( font ) => set( { font } ) }
				options={ FONT_PAIRS.map( ( f ) => ( {
					value: f.value,
					label: f.label,
					preview: (
						<span
							className="vw-font-sample"
							style={ { fontFamily: f.heading } }
						>
							Aa{ ' ' }
							<span style={ { fontFamily: f.body } }>
								Gemeinsam
							</span>
						</span>
					),
				} ) ) }
			/>
		</div>,
		<div className="vw-stack vw-stack--grid" key="kontakt">
			<TextControl
				__nextHasNoMarginBottom
				label="Straße und Hausnummer"
				value={ data.street }
				onChange={ ( street ) => set( { street } ) }
			/>
			<TextControl
				__nextHasNoMarginBottom
				label="PLZ und Ort"
				value={ data.city }
				onChange={ ( city ) => set( { city } ) }
			/>
			<TextControl
				__nextHasNoMarginBottom
				type="email"
				label="E-Mail für Anfragen"
				help="Am besten eine allgemeine Adresse, keine private."
				value={ data.email }
				onChange={ ( email ) => set( { email } ) }
			/>
			<TextControl
				__nextHasNoMarginBottom
				type="tel"
				label="Telefon (freiwillig)"
				value={ data.phone }
				onChange={ ( phone ) => set( { phone } ) }
			/>
		</div>,
		<fieldset className="vw-stack" key="seiten">
			<legend className="vw-legend">
				Welche Seiten sollen wir anlegen?
			</legend>
			<p className="vw-muted">
				Jede Seite bekommt passende Beispieltexte, die ihr später
				ersetzt.
			</p>
			{ Object.entries( {
				ueber: 'Über uns',
				aktuelles: 'Aktuelles',
				projekte: 'Projekte',
				termine: 'Termine',
				spenden: 'Spenden',
				kontakt: 'Kontakt',
				impressum: 'Impressum (Pflicht)',
				datenschutz: 'Datenschutz (Pflicht)',
			} ).map( ( [ key, label ] ) => (
				<CheckboxControl
					__nextHasNoMarginBottom
					key={ key }
					label={ label }
					checked={ data.pages[ key ] }
					disabled={ key === 'impressum' || key === 'datenschutz' }
					onChange={ ( on ) =>
						set( { pages: { ...data.pages, [ key ]: on } } )
					}
				/>
			) ) }
			<div className="vw-inline-info">
				<strong>„Kontakt“ gibt es schon.</strong> Wir lassen die
				vorhandene Seite unverändert und legen keine zweite an.
			</div>
		</fieldset>,
		<div key="navigation">
			<p>
				So sieht euer Menü aus. Die Reihenfolge änderst du später unter
				„Navigation“.
			</p>
			<div className="vw-menu-preview vw-menu-preview--large">
				{ [
					'Über uns',
					'Aktuelles',
					'Projekte',
					'Termine',
					'Spenden',
					'Kontakt',
				].map( ( p ) => (
					<span key={ p }>{ p }</span>
				) ) }
			</div>
			<p className="vw-muted">
				Impressum und Datenschutz stehen im Fußbereich.
			</p>
		</div>,
		<div className="vw-stack" key="start">
			<fieldset className="vw-inline-info">
				<legend className="vw-legend">
					Ihr habt bereits eine Startseite.
				</legend>
				<label className="vw-radio" htmlFor="vw-front-keep">
					<input
						id="vw-front-keep"
						type="radio"
						name="front"
						checked={ data.keepFront === 'behalten' }
						onChange={ () => set( { keepFront: 'behalten' } ) }
					/>{ ' ' }
					Vorhandene Startseite behalten (empfohlen)
				</label>
				<label className="vw-radio" htmlFor="vw-front-new">
					<input
						id="vw-front-new"
						type="radio"
						name="front"
						checked={ data.keepFront === 'neu' }
						onChange={ () => set( { keepFront: 'neu' } ) }
					/>{ ' ' }
					Neue Startseite als Entwurf anlegen – die alte bleibt
					erhalten
				</label>
			</fieldset>
			{ data.keepFront === 'neu' && (
				<ChoiceTiles
					label="Aufbau der neuen Startseite"
					columns={ 3 }
					size="small"
					value={ data.front }
					onChange={ ( front ) => set( { front } ) }
					options={ [
						{
							value: 'klassisch',
							label: 'Banner, Angebote, Aufruf',
							image: IMG( 'vorlage-banner.jpg' ),
						},
						{
							value: 'bilder',
							label: 'Viele Bilder',
							image: IMG( 'vorlage-karten.jpg' ),
						},
						{
							value: 'info',
							label: 'Viel Information',
							image: IMG( 'vorlage-hinweise.jpg' ),
						},
					] }
				/>
			) }
		</div>,
		<div key="summary">
			<h2 className="vw-h2">Das richten wir jetzt ein</h2>
			<ul className="vw-summary">
				<li>
					<strong>Design:</strong>{ ' ' }
					{ DESIGNS.find( ( d ) => d.slug === data.design ).title },
					Farben „
					{
						COLOR_SETS.gemeinschaft.find(
							( c ) => c.value === data.colors
						).label
					}
					“
				</li>
				<li>
					<strong>Vereinsdaten:</strong> { data.name },{ ' ' }
					{ data.street }, { data.city }, { data.email }
				</li>
				<li>
					<strong>Neue Seiten (Entwurf):</strong>{ ' ' }
					{ Object.values( data.pages ).filter( Boolean ).length - 1 }{ ' ' }
					Seiten mit Beispieltexten
				</li>
				<li>
					<strong>Startseite:</strong>{ ' ' }
					{ data.keepFront === 'behalten'
						? 'bleibt unverändert'
						: 'neue Startseite als Entwurf' }
				</li>
			</ul>
			<p className="vw-inline-info">
				Vorhandene Inhalte werden nicht überschrieben. Alles lässt sich
				später ändern.
			</p>
		</div>,
	];

	return (
		<div className="vw-wizard">
			<div className="vw-wizard__top">
				<span className="vw-wizard__brand">
					<img src={ ORG.logo } alt="" width="28" height="28" />{ ' ' }
					Einrichtung
				</span>
				<Button
					variant="tertiary"
					onClick={ () => {
						setSetupDone( step );
						notify(
							'Gespeichert. Du kannst die Einrichtung jederzeit in der Übersicht fortsetzen.'
						);
						go( '/' );
					} }
				>
					Später fortsetzen
				</Button>
			</div>
			<div className="vw-wizard__body">
				<nav
					className="vw-wizard__steps"
					aria-label="Schritte der Einrichtung"
				>
					<ol>
						{ STEPS.map( ( label, i ) => (
							<li
								key={ label }
								className={ stepState( i, step ) }
							>
								<button
									type="button"
									onClick={ () => setStep( i ) }
									aria-current={
										i === step ? 'step' : undefined
									}
								>
									<span
										className="vw-wizard__num"
										aria-hidden="true"
									>
										{ i < step ? '✓' : i + 1 }
									</span>
									{ label }
									{ i < step && (
										<span className="screen-reader-text">
											{ ' ' }
											(erledigt)
										</span>
									) }
								</button>
							</li>
						) ) }
					</ol>
				</nav>
				<section
					className="vw-wizard__panel vw-card vw-card--pad"
					aria-labelledby="vw-step-title"
				>
					<p className="vw-muted">
						Schritt { step + 1 } von { STEPS.length }
					</p>
					<h1 id="vw-step-title" className="vw-wizard__title">
						{ STEPS[ step ] }
					</h1>
					{ panels[ step ] }
					<div className="vw-wizard__actions">
						{ step > 0 && (
							<Button
								variant="tertiary"
								onClick={ () => setStep( step - 1 ) }
							>
								Zurück
							</Button>
						) }
						<span className="vw-editor__spacer" />
						{ step < STEPS.length - 1 && step !== 0 && (
							<Button variant="tertiary" onClick={ next }>
								Überspringen
							</Button>
						) }
						{ step < STEPS.length - 1 ? (
							<Button variant="primary" onClick={ next }>
								Weiter
							</Button>
						) : (
							<Button
								variant="primary"
								onClick={ () => {
									setActiveDesign( data.design );
									setSetupDone( 9 );
									setDone( true );
								} }
							>
								Einrichtung abschließen
							</Button>
						) }
					</div>
				</section>
			</div>
		</div>
	);
}
