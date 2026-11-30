/**
 * Slideshow-Bearbeitung (Plan Abschnitt 12, Ergänzung 6): Einsteiger mit höchstens fünf Optionen,
 * Autoplay standardmäßig aus, Hinweis auf fehlende Bildbeschreibungen. Szenarien 05, 20, 22.
 */
import {
	Button,
	CheckboxControl,
	Modal,
	RangeControl,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { useState } from '@wordpress/element';
import {
	arrowDown,
	arrowUp,
	chevronLeft,
	chevronRight,
	trash,
} from '@wordpress/icons';
import { Advanced, ChoiceTiles, ToggleText } from '@wir-mittendrin/admin-ui';
import { MEDIA } from '../data';
import { useStore } from '../store';
import EditorFrame from './editor-frame';

export default function Slideshow() {
	const { isExpert, notify } = useStore();
	const [ slides, setSlides ] = useState( MEDIA.slice( 0, 4 ) );
	const [ current, setCurrent ] = useState( 0 );
	const [ layout, setLayout ] = useState( 'einzeln' );
	const [ height, setHeight ] = useState( 'mittel' );
	const [ autoplay, setAutoplay ] = useState( false );
	const [ captions, setCaptions ] = useState( true );
	const [ picker, setPicker ] = useState( false );
	const [ chosen, setChosen ] = useState( [] );
	const [ editing, setEditing ] = useState( null );
	const missing = slides.filter( ( s ) => ! s.alt ).length;
	const move = ( i, d ) => {
		const next = [ ...slides ];
		const [ item ] = next.splice( i, 1 );
		next.splice( i + d, 0, item );
		setSlides( next );
	};
	const slide = slides[ Math.min( current, slides.length - 1 ) ];

	const sidebar = (
		<>
			<h2 className="vw-side-heading">Bilder ({ slides.length })</h2>
			{ missing > 0 && (
				<p className="vw-inline-warning" role="status">
					{ missing === 1
						? '1 Bild hat'
						: `${ missing } Bilder haben` }{ ' ' }
					noch keine Beschreibung. Beschreibungen helfen Menschen, die
					nicht sehen können.
				</p>
			) }
			<ol className="vw-slides">
				{ slides.map( ( s, i ) => (
					<li key={ s.id }>
						<img src={ s.src } alt="" />
						<span className="vw-slides__text">
							<strong>{ s.title }</strong>
							{ s.alt ? (
								<span className="vw-muted">
									Beschreibung vorhanden
								</span>
							) : (
								<span className="vw-slides__missing">
									Beschreibung fehlt
								</span>
							) }
						</span>
						<span className="vw-slides__actions">
							<Button
								size="small"
								variant="link"
								onClick={ () => setEditing( s ) }
							>
								Bearbeiten
							</Button>
							<Button
								size="small"
								icon={ arrowUp }
								label={ `${ s.title } nach vorne` }
								accessibleWhenDisabled
								disabled={ i === 0 }
								onClick={ () => move( i, -1 ) }
							/>
							<Button
								size="small"
								icon={ arrowDown }
								label={ `${ s.title } nach hinten` }
								accessibleWhenDisabled
								disabled={ i === slides.length - 1 }
								onClick={ () => move( i, 1 ) }
							/>
							<Button
								size="small"
								icon={ trash }
								label={ `${ s.title } entfernen` }
								onClick={ () => {
									const before = slides;
									setSlides(
										slides.filter( ( x ) => x.id !== s.id )
									);
									notify(
										`„${ s.title }“ wurde aus der Slideshow entfernt. Das Bild bleibt in der Mediathek.`,
										[
											{
												label: 'Rückgängig',
												onClick: () =>
													setSlides( before ),
											},
										]
									);
								} }
							/>
						</span>
					</li>
				) ) }
			</ol>
			<Button
				variant="secondary"
				onClick={ () => {
					setChosen( [] );
					setPicker( true );
				} }
			>
				Bilder hinzufügen
			</Button>

			<h2 className="vw-side-heading">Darstellung</h2>
			<div className="vw-stack">
				<ChoiceTiles
					label="Anzeige"
					columns={ 2 }
					size="small"
					value={ layout }
					onChange={ setLayout }
					options={ [
						{
							value: 'einzeln',
							label: 'Ein Bild nach dem anderen',
							badge: 'Standard',
							preview: (
								<span className="vw-slide-demo vw-slide-demo--single">
									<span />
								</span>
							),
						},
						{
							value: 'mehrere',
							label: 'Mehrere nebeneinander',
							preview: (
								<span className="vw-slide-demo vw-slide-demo--multi">
									<span />
									<span />
									<span />
								</span>
							),
						},
					] }
				/>
				<ChoiceTiles
					label="Höhe"
					columns={ 3 }
					size="small"
					value={ height }
					onChange={ setHeight }
					options={ [
						{
							value: 'niedrig',
							label: 'Niedrig',
							preview: (
								<span
									className="vw-height-demo"
									style={ { '--h': '30%' } }
								/>
							),
						},
						{
							value: 'mittel',
							label: 'Mittel',
							badge: 'Standard',
							preview: (
								<span
									className="vw-height-demo"
									style={ { '--h': '55%' } }
								/>
							),
						},
						{
							value: 'hoch',
							label: 'Hoch',
							preview: (
								<span
									className="vw-height-demo"
									style={ { '--h': '85%' } }
								/>
							),
						},
					] }
				/>
				<ToggleText
					label="Bildtexte anzeigen"
					checked={ captions }
					on="An"
					off="Aus"
					onChange={ setCaptions }
				/>
				<ToggleText
					label="Automatisch weiterblättern"
					checked={ autoplay }
					on="An"
					off="Aus"
					onChange={ setAutoplay }
					help={
						autoplay
							? 'Besucherinnen und Besucher können jederzeit anhalten. Bei „weniger Bewegung“ im Gerät bleibt die Slideshow stehen.'
							: 'Empfohlen: aus. So bestimmen Besucherinnen und Besucher das Tempo selbst.'
					}
				/>
			</div>
			{ isExpert && (
				<Advanced label="Erweitert" initialOpen>
					<div className="vw-stack">
						<SelectControl
							__nextHasNoMarginBottom
							label="Übergang"
							value="blend"
							options={ [
								{ label: 'Überblenden', value: 'blend' },
								{ label: 'Schieben', value: 'slide' },
							] }
							onChange={ () => {} }
						/>
						<RangeControl
							__nextHasNoMarginBottom
							label="Anzeigedauer pro Bild (Sekunden)"
							min={ 3 }
							max={ 15 }
							value={ 6 }
							onChange={ () => {} }
						/>
						<SelectControl
							__nextHasNoMarginBottom
							label="Bedienelemente"
							value="beide"
							options={ [
								{ label: 'Pfeile und Punkte', value: 'beide' },
								{ label: 'Nur Pfeile', value: 'pfeile' },
								{ label: 'Nur Punkte', value: 'punkte' },
							] }
							onChange={ () => {} }
						/>
						<SelectControl
							__nextHasNoMarginBottom
							label="Bildformat"
							value="16-9"
							options={ [
								{ label: 'Breit (16 : 9)', value: '16-9' },
								{ label: 'Quadratisch', value: '1-1' },
								{ label: 'Original', value: 'auto' },
							] }
							onChange={ () => {} }
						/>
					</div>
				</Advanced>
			) }
		</>
	);

	return (
		<EditorFrame
			title="Über uns"
			sidebarTitle="Slideshow"
			sidebar={ sidebar }
		>
			<div className="vw-canvas-page vw-canvas-page--text">
				<p className="vw-canvas-text">
					Seit 1998 setzt sich der Beispielverein dafür ein, dass
					Menschen mit Behinderung mittendrin leben …
				</p>
				<figure
					className={ `vw-slideshow vw-slideshow--${ height } vw-slideshow--${ layout }` }
					aria-roledescription="Slideshow"
					aria-label="Slideshow (Vorschau im Editor)"
				>
					{ slides.length === 0 && (
						<p className="vw-muted">
							Noch keine Bilder. Füge rechts Bilder hinzu.
						</p>
					) }
					{ slides.length > 0 && layout === 'einzeln' && (
						<>
							<img src={ slide.src } alt={ slide.alt } />
							{ captions && (
								<figcaption>{ slide.title }</figcaption>
							) }
							<Button
								className="vw-slideshow__prev"
								icon={ chevronLeft }
								label="Vorheriges Bild"
								onClick={ () =>
									setCurrent(
										( current - 1 + slides.length ) %
											slides.length
									)
								}
							/>
							<Button
								className="vw-slideshow__next"
								icon={ chevronRight }
								label="Nächstes Bild"
								onClick={ () =>
									setCurrent(
										( current + 1 ) % slides.length
									)
								}
							/>
							<p className="vw-slideshow__count">
								Bild{ ' ' }
								{ Math.min( current, slides.length - 1 ) + 1 }{ ' ' }
								von { slides.length }
							</p>
						</>
					) }
					{ slides.length > 0 && layout !== 'einzeln' && (
						<div className="vw-slideshow__row">
							{ slides.slice( 0, 3 ).map( ( s ) => (
								<img key={ s.id } src={ s.src } alt={ s.alt } />
							) ) }
						</div>
					) }
				</figure>
				<p className="vw-canvas-text">
					Eltern und Freunde gründeten den Verein, weil es kein
					passendes Wohnangebot gab …
				</p>
			</div>
			{ picker && (
				<Modal
					title="Bilder hinzufügen"
					onRequestClose={ () => setPicker( false ) }
					size="large"
				>
					<p className="vw-muted">
						Wähle Bilder aus der Mediathek. Neue Fotos lädst du hier
						ebenfalls hoch.
					</p>
					<ul className="vw-media-grid">
						{ MEDIA.map( ( m ) => (
							<li key={ m.id }>
								<img src={ m.src } alt="" />
								<CheckboxControl
									__nextHasNoMarginBottom
									label={ m.title }
									checked={ chosen.includes( m.id ) }
									onChange={ ( on ) =>
										setChosen(
											on
												? [ ...chosen, m.id ]
												: chosen.filter(
														( id ) => id !== m.id
													)
										)
									}
								/>
							</li>
						) ) }
					</ul>
					<div className="vwa-confirm__actions">
						<Button
							variant="tertiary"
							onClick={ () => setPicker( false ) }
						>
							Abbrechen
						</Button>
						<Button
							variant="primary"
							accessibleWhenDisabled
							disabled={ ! chosen.length }
							onClick={ () => {
								setSlides( [
									...slides,
									...MEDIA.filter(
										( m ) =>
											chosen.includes( m.id ) &&
											! slides.some(
												( s ) => s.id === m.id
											)
									),
								] );
								setPicker( false );
							} }
						>
							{ chosen.length
								? `${ chosen.length } Bilder hinzufügen`
								: 'Bilder hinzufügen' }
						</Button>
					</div>
				</Modal>
			) }
			{ editing && (
				<Modal
					title={ `Bild „${ editing.title }“` }
					onRequestClose={ () => setEditing( null ) }
				>
					<div className="vw-stack">
						<img
							src={ editing.src }
							alt=""
							className="vw-edit-image"
						/>
						<TextControl
							__nextHasNoMarginBottom
							label="Bildtext (sichtbar unter dem Bild)"
							value={ editing.title }
							onChange={ ( title ) =>
								setEditing( { ...editing, title } )
							}
						/>
						<TextControl
							__nextHasNoMarginBottom
							label="Bildbeschreibung (für Screenreader)"
							help="Beschreibe kurz, was zu sehen ist, z. B. „Kinder pflanzen Tomaten im Hochbeet“."
							value={ editing.alt }
							onChange={ ( alt ) =>
								setEditing( { ...editing, alt } )
							}
						/>
					</div>
					<div className="vwa-confirm__actions">
						<Button
							variant="tertiary"
							onClick={ () => setEditing( null ) }
						>
							Abbrechen
						</Button>
						<Button
							variant="primary"
							onClick={ () => {
								setSlides(
									slides.map( ( s ) =>
										s.id === editing.id ? editing : s
									)
								);
								setEditing( null );
							} }
						>
							Übernehmen
						</Button>
					</div>
				</Modal>
			) }
		</EditorFrame>
	);
}
