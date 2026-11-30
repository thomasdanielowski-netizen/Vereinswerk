/**
 * Barrierefreiheits-Werkzeugleiste (Entwurf Teilphase 7b-1, Konzept §12, W09): Einstellungen
 * nach dem Standardaufbau mit Live-Vorschau. Die Vorschau zeigt den Frontend-Entwurf
 * (docs/ux/werkzeugleiste) mit den gewählten Einstellungen in drei Gerätebreiten.
 */
import { Button, SelectControl } from '@wordpress/components';
import { useEffect, useRef, useState } from '@wordpress/element';
import {
	ActionBar,
	Advanced,
	ChoiceTiles,
	ColorField,
	HelpBlock,
	PageHeader,
	SegmentedControl,
	ToggleText,
} from '@wir-mittendrin/admin-ui';
import { useStore } from '../store';

const VARIANTS = [
	{
		value: 'leiste',
		label: 'Leiste über der Navigation',
		badge: 'Empfohlen',
		text: 'Dezent ganz oben; Schrift, Kontrast und Vorlesen direkt erreichbar.',
	},
	{
		value: 'navigation',
		label: 'In der Navigation',
		text: 'Schaltfläche „Bedienungshilfen“ neben dem Menü.',
	},
	{
		value: 'seitlich',
		label: 'Seitlich aufklappbar',
		text: 'Lasche am Rand, das Bedienfeld fährt seitlich ein.',
	},
	{
		value: 'symbol',
		label: 'Symbol mit Menü',
		text: 'Schaltfläche unten in der Ecke.',
	},
];

const FEATURES = [
	[ 'text', 'Schriftgröße', 'Fünf Stufen von 100 % bis 200 %.' ],
	[
		'contrast',
		'Kontrast',
		'Hell, dunkel und (im Expertenmodus wählbar) gelb auf schwarz.',
	],
	[ 'spacing', 'Abstände', 'Mehr Zeilen-, Buchstaben- und Wortabstand.' ],
	[ 'links', 'Links hervorheben', 'Links deutlicher oder unterstrichen.' ],
	[
		'motion',
		'Bewegung aus',
		'Animationen und automatische Slideshows anhalten.',
	],
	[ 'guide', 'Leselinie', 'Ein Band, das beim Lesen der Zeile folgt.' ],
	[ 'speech', 'Vorlesen', 'Mit den Stimmen auf dem Gerät des Besuchers.' ],
	[
		'language',
		'Einfache und Leichte Sprache',
		'Links zu Fassungen, wenn es sie gibt.',
	],
];

/**
 * Schemabild einer Variante: Browserfenster mit Kopfzeile, Leiste und Bedienelement.
 *
 * @param {Object} props
 * @param {string} props.variant leiste | navigation | seitlich | symbol
 */
function VariantScheme( { variant } ) {
	return (
		<svg
			className="vw-variant-scheme"
			viewBox="0 0 160 90"
			aria-hidden="true"
			focusable="false"
		>
			<rect
				x="1"
				y="1"
				width="158"
				height="88"
				rx="6"
				fill="#fff"
				stroke="#c3c4c7"
			/>
			{ variant === 'leiste' && (
				<>
					<rect
						x="1"
						y="1"
						width="158"
						height="12"
						rx="6"
						fill="#dfe6fb"
					/>
					<rect
						x="8"
						y="5"
						width="34"
						height="4"
						rx="2"
						fill="#2c4ea8"
					/>
					<rect
						x="110"
						y="4"
						width="42"
						height="6"
						rx="3"
						fill="#2c4ea8"
					/>
				</>
			) }
			<rect
				x="8"
				y={ variant === 'leiste' ? 18 : 8 }
				width="22"
				height="8"
				rx="2"
				fill="#8c8f94"
			/>
			<rect
				x="70"
				y={ variant === 'leiste' ? 20 : 10 }
				width="50"
				height="4"
				rx="2"
				fill="#c3c4c7"
			/>
			{ variant === 'navigation' && (
				<rect
					x="126"
					y="7"
					width="28"
					height="10"
					rx="3"
					fill="#2c4ea8"
				/>
			) }
			<rect x="8" y="40" width="90" height="5" rx="2" fill="#dcdcde" />
			<rect x="8" y="50" width="70" height="5" rx="2" fill="#dcdcde" />
			<rect x="8" y="60" width="80" height="5" rx="2" fill="#dcdcde" />
			{ variant === 'seitlich' && (
				<rect
					x="146"
					y="32"
					width="13"
					height="28"
					rx="3"
					fill="#2c4ea8"
				/>
			) }
			{ variant === 'symbol' && (
				<rect
					x="118"
					y="70"
					width="34"
					height="12"
					rx="6"
					fill="#2c4ea8"
				/>
			) }
		</svg>
	);
}

const DEVICES = [
	{ value: '1440', label: 'Computer' },
	{ value: '768', label: 'Tablet' },
	{ value: '390', label: 'Smartphone' },
];

const PALETTE = [
	{ name: 'Design (Standard)', color: '#F7F3ED' },
	{ name: 'Weiß', color: '#FFFFFF' },
	{ name: 'Dunkelblau', color: '#254B6D' },
	{ name: 'Fast schwarz', color: '#1E2A35' },
	{ name: 'Orange', color: '#E99438' },
	{ name: 'Hellgrau', color: '#D9D2C7' },
];

function Preview( { src } ) {
	const [ device, setDevice ] = useState( '1440' );
	const box = useRef();
	const [ scale, setScale ] = useState( 0.3 );
	const width = Number( device );
	const height = width === 390 ? 844 : 900;
	useEffect( () => {
		const fit = () =>
			box.current &&
			setScale( Math.min( 1, box.current.clientWidth / width ) );
		fit();
		window.addEventListener( 'resize', fit );
		return () => window.removeEventListener( 'resize', fit );
	}, [ width ] );
	return (
		<div className="vw-toolbar-preview">
			<SegmentedControl
				label="Vorschau auf"
				options={ DEVICES }
				value={ device }
				onChange={ setDevice }
			/>
			<div
				className="vw-toolbar-preview__frame"
				ref={ box }
				style={ { height: Math.round( height * scale ) } }
			>
				<iframe
					title={ `Vorschau der Webseite mit Werkzeugleiste (${
						DEVICES.find( ( d ) => d.value === device ).label
					})` }
					src={ src }
					style={ {
						width,
						height,
						transform: `scale(${ scale })`,
					} }
				/>
			</div>
			<p className="vw-muted">
				Entwurf: Vorschau mit Beispielinhalten. Probier die Leiste in
				der Vorschau aus.{ ' ' }
				<a href={ src } target="_blank" rel="noreferrer">
					In neuem Tab öffnen
				</a>
			</p>
		</div>
	);
}

export default function ToolbarSettings() {
	const { isExpert, notify, activeDesign } = useStore();
	const [ enabled, setEnabled ] = useState( false );
	const [ variant, setVariant ] = useState( 'leiste' );
	const [ mobile, setMobile ] = useState( 'symbol' );
	const [ features, setFeatures ] = useState(
		Object.fromEntries( FEATURES.map( ( [ id ] ) => [ id, true ] ) )
	);
	const [ remember, setRemember ] = useState( true );
	const [ simplePage, setSimplePage ] = useState( '' );
	const [ easyPage, setEasyPage ] = useState( 'leichte-sprache' );
	const [ bg, setBg ] = useState( '#F7F3ED' );
	const [ text, setText ] = useState( '#1E2A35' );
	const [ iconColor, setIconColor ] = useState( '#1C3A55' );
	const [ size, setSize ] = useState( 'mittel' );
	const [ spacing, setSpacing ] = useState( 'normal' );
	const [ position, setPosition ] = useState( 'rechts' );
	const [ scroll, setScroll ] = useState( 'mit-seite' );
	const [ labels, setLabels ] = useState( 'symbol-text' );
	const [ yellow, setYellow ] = useState( true );
	const [ online, setOnline ] = useState( false );
	const [ changed, setChanged ] = useState( false );
	const mark = ( fn ) => ( value ) => {
		fn( value );
		setChanged( true );
	};

	const params = new URLSearchParams( {
		variante: variant,
		mobil: mobile,
		aus: Object.entries( features )
			.filter( ( [ , on ] ) => ! on )
			.map( ( [ id ] ) => id )
			.join( ',' ),
		merken: remember ? '1' : '0',
		gelb: yellow ? '1' : '0',
		online: online ? '1' : '0',
		...( isExpert
			? {
					groesse: size,
					abstand: spacing,
					position,
					scroll,
					labels,
					bg: bg.slice( 1 ),
					text: text.slice( 1 ),
					icon: iconColor.slice( 1 ),
				}
			: {} ),
	} );
	const src = `../werkzeugleiste/${ activeDesign }/index.html?${ params }`;

	return (
		<>
			<PageHeader
				eyebrow="Webseite gestalten"
				title="Barrierefreiheits-Werkzeugleiste"
				description="Hilft Besuchern, die Webseite an ihre Bedürfnisse anzupassen: größere Schrift, mehr Kontrast, mehr Abstand, Vorlesen."
			/>
			<HelpBlock
				what="Eine Leiste für Besucher deiner Webseite. Jede Person stellt nur für sich ein, was ihr hilft."
				effect="Die Wahl gilt nur im Browser der Person. Deine Webseite und deine Einstellungen unter „Barrierefreiheit“ bleiben, wie sie sind."
				recommended="Die Leiste über der Navigation mit allen Funktionen. Auf Smartphones die Schaltfläche „Hilfen“."
				where="Auf allen Seiten; im Kopfbereich oder am Rand, je nach Darstellung."
				undo="Schalter „Leiste zeigen“ aus. Besucher können ihre Wahl jederzeit mit „Alle Einstellungen zurücksetzen“ zurücknehmen."
			/>
			<p className="vw-callout">
				Die Bedienungshilfen ersetzen keine barrierefreie Gestaltung und
				sind kein Nachweis, dass die Webseite die WCAG erfüllt.
			</p>
			<div className="vw-toolbar-layout">
				<div className="vw-editor-layout__form">
					<section className="vw-card" aria-labelledby="vwt-onoff">
						<h2 id="vwt-onoff" className="vw-card__title">
							Leiste
						</h2>
						<ToggleText
							label="Leiste auf der Webseite zeigen"
							checked={ enabled }
							on="An"
							off="Aus"
							onChange={ mark( setEnabled ) }
							help="Standard: aus. Die Vorschau rechts zeigt die Leiste auch, wenn sie noch aus ist."
						/>
					</section>

					<section className="vw-card" aria-labelledby="vwt-look">
						<h2 id="vwt-look" className="vw-card__title">
							Darstellung
						</h2>
						<ChoiceTiles
							label="Darstellung auf Computer und Tablet"
							columns={ 2 }
							size="small"
							value={ variant }
							onChange={ mark( setVariant ) }
							options={ VARIANTS.map( ( v ) => ( {
								value: v.value,
								label: v.label,
								badge: v.badge,
								preview: <VariantScheme variant={ v.value } />,
							} ) ) }
						/>
						<ul className="vw-variant-notes">
							{ VARIANTS.map( ( v ) => (
								<li key={ v.value }>
									<strong>{ v.label }:</strong> { v.text }
								</li>
							) ) }
						</ul>
						<SelectControl
							__nextHasNoMarginBottom
							label="Auf Smartphones"
							value={ mobile }
							onChange={ mark( setMobile ) }
							options={ [
								{
									value: 'symbol',
									label: 'Schaltfläche „Hilfen“ am unteren Rand (Standard)',
								},
								{ value: 'menue', label: 'Eintrag im Menü' },
							] }
							help="Auf Smartphones ist wenig Platz. Die Schaltfläche öffnet die Hilfen als Fläche von unten."
						/>
					</section>

					<section className="vw-card" aria-labelledby="vwt-features">
						<h2 id="vwt-features" className="vw-card__title">
							Funktionen
						</h2>
						<div className="vw-stack">
							{ FEATURES.map( ( [ id, label, help ] ) => (
								<ToggleText
									key={ id }
									label={ label }
									checked={ features[ id ] }
									on="An"
									off="Aus"
									help={ help }
									onChange={ mark( ( on ) =>
										setFeatures( ( f ) => ( {
											...f,
											[ id ]: on,
										} ) )
									) }
								/>
							) ) }
						</div>
					</section>

					<section className="vw-card" aria-labelledby="vwt-lang">
						<h2 id="vwt-lang" className="vw-card__title">
							Einfache und Leichte Sprache
						</h2>
						<p className="vw-muted">
							Die Leiste zeigt einen Link nur, wenn es eine
							Fassung gibt. Fassungen einzelner Seiten ordnest du
							im Editor zu („Fassungen in anderer Sprachform“).
							Hier wählst du eine allgemeine Informationsseite.
						</p>
						<SelectControl
							__nextHasNoMarginBottom
							label="Informationen in Einfacher Sprache"
							value={ simplePage }
							onChange={ mark( setSimplePage ) }
							options={ [
								{ value: '', label: '– keine –' },
								{
									value: 'ueber-uns-einfach',
									label: 'Über uns (Einfache Sprache)',
								},
							] }
						/>
						<SelectControl
							__nextHasNoMarginBottom
							label="Informationen in Leichter Sprache"
							value={ easyPage }
							onChange={ mark( setEasyPage ) }
							options={ [
								{ value: '', label: '– keine –' },
								{
									value: 'leichte-sprache',
									label: 'Leichte Sprache',
								},
							] }
						/>
						<Button
							variant="secondary"
							onClick={ () =>
								notify(
									'Eine neue Seite aus der Vorlage „Seite in Einfacher Sprache“ öffnet sich im Editor (im Entwurf nicht ausgeführt).'
								)
							}
						>
							Seite in Einfacher Sprache aus Vorlage anlegen
						</Button>
					</section>

					<section className="vw-card" aria-labelledby="vwt-save">
						<h2 id="vwt-save" className="vw-card__title">
							Speichern im Browser
						</h2>
						<ToggleText
							label="Besuchern anbieten, ihre Wahl auf dem Gerät zu merken"
							checked={ remember }
							on="An"
							off="Aus"
							onChange={ mark( setRemember ) }
							help="Ohne Häkchen gilt die Wahl nur, bis das Fenster geschlossen wird. Gespeichert wird nur im Browser der Person, ohne Cookie und ohne Übertragung. Der Text für die Datenschutzerklärung steht unter „Webseite verwalten › Datenschutz“."
						/>
					</section>

					{ isExpert ? (
						<>
							<section
								className="vw-card"
								aria-labelledby="vwt-design"
							>
								<h2 id="vwt-design" className="vw-card__title">
									Gestaltung
								</h2>
								<div className="vw-stack">
									<ColorField
										label="Hintergrundfarbe der Leiste"
										value={ bg }
										onChange={ mark( setBg ) }
										colors={ PALETTE }
									/>
									<ColorField
										label="Textfarbe"
										value={ text }
										onChange={ mark( setText ) }
										colors={ PALETTE }
										contrastWith={ bg }
										contrastLabel="Hintergrund der Leiste"
									/>
									<ColorField
										label="Farbe der Symbole"
										value={ iconColor }
										onChange={ mark( setIconColor ) }
										colors={ PALETTE }
										contrastWith={ bg }
										contrastLabel="Hintergrund der Leiste"
										large
										help="Symbole brauchen mindestens 3 : 1."
									/>
									<SelectControl
										__nextHasNoMarginBottom
										label="Größe der Bedienelemente"
										value={ size }
										onChange={ mark( setSize ) }
										options={ [
											{
												value: 'klein',
												label: 'Klein (36 px)',
											},
											{
												value: 'mittel',
												label: 'Mittel (44 px, Standard)',
											},
											{
												value: 'gross',
												label: 'Groß (52 px)',
											},
										] }
									/>
									<SelectControl
										__nextHasNoMarginBottom
										label="Abstände"
										value={ spacing }
										onChange={ mark( setSpacing ) }
										options={ [
											{
												value: 'kompakt',
												label: 'Kompakt',
											},
											{
												value: 'normal',
												label: 'Normal',
											},
											{ value: 'weit', label: 'Weit' },
										] }
									/>
									<SelectControl
										__nextHasNoMarginBottom
										label="Beschriftung"
										value={ labels }
										onChange={ mark( setLabels ) }
										options={ [
											{
												value: 'symbol-text',
												label: 'Symbol und Text',
											},
											{
												value: 'text',
												label: 'Nur Text',
											},
										] }
										help="Nur ein Symbol ohne Text ist nicht möglich: Beschriftungen helfen allen."
									/>
									<SelectControl
										__nextHasNoMarginBottom
										label="Seite für „seitlich“ und „Symbol“"
										value={ position }
										onChange={ mark( setPosition ) }
										options={ [
											{
												value: 'rechts',
												label: 'Rechts',
											},
											{ value: 'links', label: 'Links' },
										] }
									/>
									<SelectControl
										__nextHasNoMarginBottom
										label="Beim Scrollen (Leiste über der Navigation)"
										value={ scroll }
										onChange={ mark( setScroll ) }
										options={ [
											{
												value: 'mit-seite',
												label: 'Scrollt mit der Seite weg',
											},
											{
												value: 'mitlaufend',
												label: 'Bleibt oben sichtbar',
											},
										] }
									/>
									<ToggleText
										label="Modus „Gelb auf Schwarz“ anbieten"
										checked={ yellow }
										on="An"
										off="Aus"
										onChange={ mark( setYellow ) }
									/>
								</div>
							</section>
							<section
								className="vw-card"
								aria-labelledby="vwt-voice"
							>
								<h2 id="vwt-voice" className="vw-card__title">
									Vorlesen
								</h2>
								<ToggleText
									label="Online-Stimmen nach Rückfrage erlauben"
									checked={ online }
									on="Erlaubt"
									off="Nur lokale Stimmen"
									onChange={ mark( setOnline ) }
									help="Standard: nur Stimmen, die auf dem Gerät lesen. Erlaubst du Online-Stimmen, fragt die Leiste Besucher vorher, weil ihr Browser den Text dann an den Anbieter der Stimme sendet."
								/>
							</section>
						</>
					) : (
						<Advanced
							label="Gestaltung und Vorlesen"
							initialOpen={ false }
						>
							<p className="vw-muted">
								Farben, Größe, Abstände, Position und
								Online-Stimmen stehen im Expertenmodus. Im
								Einsteigermodus übernimmt die Leiste Farben und
								Formen aus deinem Design.
							</p>
						</Advanced>
					) }

					<ActionBar
						hasChanges={ changed }
						onPublish={ () => {
							setChanged( false );
							notify(
								enabled
									? 'Veröffentlicht. Die Leiste erscheint jetzt auf allen Seiten.'
									: 'Veröffentlicht. Die Leiste ist aus.'
							);
						} }
						onSaveDraft={ () => notify( 'Entwurf gespeichert.' ) }
						onPreview={ () => window.open( src, '_blank' ) }
						onDiscard={ () => {
							setVariant( 'leiste' );
							setEnabled( false );
							setChanged( false );
						} }
					/>
				</div>
				<aside
					className="vw-toolbar-layout__preview"
					aria-label="Vorschau der Werkzeugleiste"
				>
					<Preview src={ src } />
				</aside>
			</div>
		</>
	);
}
