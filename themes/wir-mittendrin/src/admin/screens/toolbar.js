/**
 * Barrierefreiheits-Werkzeugleiste (Ergänzung W09, Konzept §12, ADR-035): Einstellungen nach
 * dem Standardaufbau (Entwurf nach 2 s, Veröffentlichen, Verwerfen) mit Live-Vorschau der
 * Webseite im Entwurfsstand. Eigene Farben werden auf Kontrast geprüft; liegt ein Paar unter
 * dem Grenzwert, fragt das Veröffentlichen nach (W02.08).
 */
import { Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import {
	ChoiceTiles,
	ColorField,
	ConfirmDialog,
	HelpBlock,
	PageHeader,
	contrastRating,
} from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import useDesigns from '../hooks/use-designs';
import usePageOptions from '../hooks/use-page-options';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingField, SettingFields } from '../components/settings-fields';
import DevicePreview from '../components/device-preview';

const VARIANTS = () => [
	{
		value: 'leiste',
		label: __( 'Bar above the navigation', 'wir-mittendrin' ),
		badge: __( 'Recommended', 'wir-mittendrin' ),
		description: __(
			'Discreet at the very top; text size, contrast and reading aloud directly at hand.',
			'wir-mittendrin'
		),
	},
	{
		value: 'navigation',
		label: __( 'In the navigation', 'wir-mittendrin' ),
		description: __(
			'A button “Accessibility aids” next to the menu.',
			'wir-mittendrin'
		),
	},
	{
		value: 'seitlich',
		label: __( 'Tab at the side', 'wir-mittendrin' ),
		description: __(
			'A tab at the edge; the panel slides in from the side.',
			'wir-mittendrin'
		),
	},
	{
		value: 'symbol',
		label: __( 'Round button', 'wir-mittendrin' ),
		description: __(
			'A button in the bottom corner opens the panel.',
			'wir-mittendrin'
		),
	},
];

const OPTIONS = () => ( {
	mobile_variant: {
		menue: __( 'Entry in the mobile menu (recommended)', 'wir-mittendrin' ),
		symbol: __(
			'Button “Aids” at the edge of the screen',
			'wir-mittendrin'
		),
	},
	position: {
		rechts: __( 'Right', 'wir-mittendrin' ),
		links: __( 'Left', 'wir-mittendrin' ),
	},
	mobile_position: {
		'unten-rechts': __( 'Bottom right', 'wir-mittendrin' ),
		'unten-links': __( 'Bottom left', 'wir-mittendrin' ),
	},
	labels: {
		'symbol-text': __( 'Symbol and text', 'wir-mittendrin' ),
		text: __( 'Text only', 'wir-mittendrin' ),
	},
	size: {
		klein: __( 'Small (36 px)', 'wir-mittendrin' ),
		mittel: __( 'Medium (44 px, default)', 'wir-mittendrin' ),
		gross: __( 'Large (52 px)', 'wir-mittendrin' ),
	},
	spacing: {
		kompakt: __( 'Compact', 'wir-mittendrin' ),
		normal: __( 'Normal', 'wir-mittendrin' ),
		weit: __( 'Wide', 'wir-mittendrin' ),
	},
	scroll: {
		'mit-seite': __( 'Scrolls away with the page', 'wir-mittendrin' ),
		mitlaufend: __( 'Stays visible at the top', 'wir-mittendrin' ),
	},
} );

/** Farben der Leiste aus dem Design, solange keine eigenen gewählt sind (Konzept §6.3). */
const DESIGN_SLUGS = {
	color_bg: 'base-alt',
	color_text: 'text',
	color_icon: 'primary-strong',
};

/**
 * Schemabild einer Variante: Browserfenster mit Kopfzeile, Leiste und Bedienelement.
 *
 * @param {Object} props
 * @param {string} props.variant leiste | navigation | seitlich | symbol
 */
function VariantScheme( { variant } ) {
	const top = variant === 'leiste' ? 18 : 8;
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
						x="110"
						y="4"
						width="42"
						height="6"
						rx="3"
						fill="#2c4ea8"
					/>
				</>
			) }
			<rect x="8" y={ top } width="30" height="6" rx="3" fill="#50575e" />
			<rect
				x="70"
				y={ top + 1 }
				width="60"
				height="4"
				rx="2"
				fill="#c3c4c7"
			/>
			{ variant === 'navigation' && (
				<rect
					x="134"
					y={ top - 1 }
					width="20"
					height="8"
					rx="3"
					fill="#2c4ea8"
				/>
			) }
			{ variant === 'seitlich' && (
				<rect
					x="146"
					y="36"
					width="12"
					height="24"
					rx="3"
					fill="#2c4ea8"
				/>
			) }
			{ variant === 'symbol' && (
				<circle cx="144" cy="74" r="9" fill="#2c4ea8" />
			) }
			<rect
				x="8"
				y={ top + 16 }
				width="144"
				height="34"
				rx="4"
				fill="#f0f0f1"
			/>
		</svg>
	);
}

/**
 * Farbfeld mit Kontrastampel; leer = Farbe des Designs.
 *
 * @param {Object}  props               Eigenschaften.
 * @param {Object}  props.state         useSection-Ergebnis.
 * @param {string}  props.name          Schlüssel.
 * @param {string}  props.value         Angezeigte Farbe (eigene oder des Designs).
 * @param {Array}   props.colors        Palette des Designs.
 * @param {string}  props.contrastWith  Vergleichsfarbe.
 * @param {string}  props.contrastLabel Bezeichnung der Vergleichsfarbe.
 * @param {boolean} props.large         Grenzwert 3 : 1 (Symbole).
 */
function ToolbarColor( {
	state,
	name,
	value,
	colors,
	contrastWith,
	contrastLabel,
	large = false,
} ) {
	const meta = state.meta[ name ] ?? {};
	const own = !! state.values[ name ];
	return (
		<div className="vw-field" id={ `vw-setting-toolbar-${ name }` }>
			<ColorField
				label={ meta.label }
				help={
					own
						? meta.help
						: __(
								'Currently: colour of the design.',
								'wir-mittendrin'
							)
				}
				value={ value }
				colors={ colors }
				onChange={ ( v ) => state.change( name, v || '' ) }
				contrastWith={ contrastWith }
				contrastLabel={ contrastLabel }
				large={ large }
			/>
			{ own && (
				<Button
					variant="link"
					onClick={ () => state.change( name, '' ) }
				>
					{ __( 'Use the colour of the design', 'wir-mittendrin' ) }
				</Button>
			) }
		</div>
	);
}

export default function ToolbarScreen() {
	const { isExpert, config } = useApp();
	const section = useSection( 'toolbar' );
	const designs = useDesigns();
	const pages = usePageOptions( __( '– none –', 'wir-mittendrin' ) );
	const [ confirm, setConfirm ] = useState( false );

	if ( section.error ) {
		return (
			<LoadError message={ section.error } onRetry={ section.reload } />
		);
	}
	if ( ! section.state ) {
		return <Loading />;
	}

	const values = section.values;
	const palette = designs.active?.palette ?? {};
	const swatches = Object.entries( palette ).map( ( [ slug, color ] ) => ( {
		name: designs.active?.paletteNames?.[ slug ] ?? slug,
		color,
	} ) );
	const resolve = ( name ) => {
		const v = values[ name ] || '';
		if ( /^#[0-9a-f]{6}$/i.test( v ) ) {
			return v;
		}
		return palette[ v ] || palette[ DESIGN_SLUGS[ name ] ] || '#ffffff';
	};
	const bg = resolve( 'color_bg' );
	const text = resolve( 'color_text' );
	const icon = resolve( 'color_icon' );
	const textOk = contrastRating( text, bg ).level === 'good';
	const iconOk = contrastRating( icon, bg, true ).level === 'good';

	const options = OPTIONS();
	const previewUrl = config.draftPreviewUrl
		? config.draftPreviewUrl +
			( config.draftPreviewUrl.includes( '?' ) ? '&' : '?' ) +
			'vwt_preview=1'
		: '';
	const publish = () => {
		if ( textOk && iconOk ) {
			return section.publish();
		}
		setConfirm( true );
		return undefined;
	};

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Accessibility toolbar', 'wir-mittendrin' ) }
				description={ __(
					'Helps visitors adapt the website to their needs: larger text, more contrast, more spacing, reading aloud.',
					'wir-mittendrin'
				) }
			/>
			<HelpBlock
				what={ __(
					'A toolbar for visitors of your website. Each person only sets what helps them.',
					'wir-mittendrin'
				) }
				effect={ __(
					'The choice only applies in the browser of that person. Your website and your settings under “Accessibility” stay as they are.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'The bar above the navigation with all functions; on smartphones the entry in the menu.',
					'wir-mittendrin'
				) }
				where={ __(
					'On all pages; in the header or at the edge, depending on the display.',
					'wir-mittendrin'
				) }
				undo={ __(
					'Switch “Show the toolbar” off. Visitors can undo their choice at any time with “Reset all settings”.',
					'wir-mittendrin'
				) }
			/>
			<p className="vw-callout">
				{ __(
					'The aids do not replace accessible design and are no proof that the website meets the WCAG.',
					'wir-mittendrin'
				) }
			</p>
			<div className="vw-toolbar-layout">
				<div className="vw-toolbar-layout__form vw-stack">
					<section
						className="vw-card vw-stack"
						aria-labelledby="vwt-onoff"
					>
						<h2 id="vwt-onoff" className="vw-card__title">
							{ __( 'Toolbar', 'wir-mittendrin' ) }
						</h2>
						<SettingFields
							section="toolbar"
							names={ [ 'enabled' ] }
							state={ section }
						/>
					</section>

					<section
						className="vw-card vw-stack"
						aria-labelledby="vwt-look"
					>
						<h2 id="vwt-look" className="vw-card__title">
							{ __( 'Display', 'wir-mittendrin' ) }
						</h2>
						<div
							className="vw-field"
							id="vw-setting-toolbar-variant"
						>
							<ChoiceTiles
								label={ section.meta.variant?.label }
								columns={ 2 }
								size="small"
								value={ values.variant }
								onChange={ ( v ) =>
									section.change( 'variant', v )
								}
								options={ VARIANTS().map( ( v ) => ( {
									...v,
									preview: (
										<VariantScheme variant={ v.value } />
									),
								} ) ) }
							/>
						</div>
						<SettingFields
							section="toolbar"
							names={ [
								'mobile_variant',
								'position',
								'mobile_position',
								'scroll',
								'labels',
							] }
							state={ section }
							options={ options }
						/>
					</section>

					<section
						className="vw-card vw-stack"
						aria-labelledby="vwt-features"
					>
						<h2 id="vwt-features" className="vw-card__title">
							{ __( 'Functions', 'wir-mittendrin' ) }
						</h2>
						<SettingFields
							section="toolbar"
							names={ [
								'f_text',
								'f_contrast',
								'contrast_yellow',
								'f_spacing',
								'f_links',
								'f_motion',
								'f_guide',
								'f_speech',
								'speech_online',
								'f_language',
							] }
							state={ section }
						/>
					</section>

					<section
						className="vw-card vw-stack"
						aria-labelledby="vwt-lang"
					>
						<h2 id="vwt-lang" className="vw-card__title">
							{ __(
								'Plain and easy-to-read language',
								'wir-mittendrin'
							) }
						</h2>
						<p className="vw-muted">
							{ __(
								'The toolbar only shows a link if a version exists. You assign versions of single pages in the editor (“Versions in other language forms”). Here you choose general information pages. The page templates “Plain-language page” and “Easy-to-read page” help to get started.',
								'wir-mittendrin'
							) }
						</p>
						{ [ 'simple_page', 'easy_page' ].map( ( name ) => (
							<SettingField
								key={ name }
								section="toolbar"
								name={ name }
								state={ section }
								options={ pages }
							/>
						) ) }
					</section>

					<section
						className="vw-card vw-stack"
						aria-labelledby="vwt-save"
					>
						<h2 id="vwt-save" className="vw-card__title">
							{ __( 'Storing in the browser', 'wir-mittendrin' ) }
						</h2>
						<SettingFields
							section="toolbar"
							names={ [ 'remember' ] }
							state={ section }
						/>
					</section>

					{ isExpert && (
						<section
							className="vw-card vw-stack"
							aria-labelledby="vwt-design"
						>
							<h2 id="vwt-design" className="vw-card__title">
								{ __( 'Look', 'wir-mittendrin' ) }
							</h2>
							<ToolbarColor
								state={ section }
								name="color_bg"
								value={ bg }
								colors={ swatches }
							/>
							<ToolbarColor
								state={ section }
								name="color_text"
								value={ text }
								colors={ swatches }
								contrastWith={ bg }
								contrastLabel={ __(
									'background of the bar',
									'wir-mittendrin'
								) }
							/>
							<ToolbarColor
								state={ section }
								name="color_icon"
								value={ icon }
								colors={ swatches }
								contrastWith={ bg }
								contrastLabel={ __(
									'background of the bar',
									'wir-mittendrin'
								) }
								large
							/>
							<SettingFields
								section="toolbar"
								names={ [ 'size', 'spacing' ] }
								state={ section }
								options={ options }
							/>
						</section>
					) }
					{ ! isExpert && (
						<p className="vw-muted">
							{ __(
								'Colours, size, spacing and position are in expert mode. In beginner mode the toolbar takes colours and shapes from your design.',
								'wir-mittendrin'
							) }
						</p>
					) }

					<SectionActions section={ section } onPublish={ publish } />
				</div>
				{ previewUrl && (
					<aside
						className="vw-toolbar-layout__preview"
						aria-label={ __(
							'Preview of the toolbar',
							'wir-mittendrin'
						) }
					>
						<DevicePreview
							scaled
							src={ previewUrl }
							reloadKey={ `${ section.state.etag }` }
							label={ __( 'Preview on', 'wir-mittendrin' ) }
							title={ __(
								'Preview of the website with the toolbar (draft)',
								'wir-mittendrin'
							) }
						>
							<p className="vw-muted">
								{ __(
									'The preview shows the draft and the toolbar even while it is still switched off. Try it out in the preview.',
									'wir-mittendrin'
								) }
							</p>
						</DevicePreview>
					</aside>
				) }
			</div>
			{ confirm && (
				<ConfirmDialog
					title={ __(
						'Publish with weak contrast?',
						'wir-mittendrin'
					) }
					confirmLabel={ __( 'Publish anyway', 'wir-mittendrin' ) }
					onConfirm={ () => {
						setConfirm( false );
						section.publish();
					} }
					onCancel={ () => setConfirm( false ) }
				>
					<p>
						{ sprintf(
							/* translators: 1: contrast of text, 2: contrast of symbols. */
							__(
								'The colours of the toolbar are hard to see for some people: text %1$s (needed: 4.5 : 1), symbols %2$s (needed: 3 : 1). The overview will point this out until it is fixed.',
								'wir-mittendrin'
							),
							contrastRating( text, bg ).ratio,
							contrastRating( icon, bg, true ).ratio
						) }
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}
