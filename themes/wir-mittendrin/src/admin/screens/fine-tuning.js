/**
 * Feineinstellungen (Phase 5a, Freigabe 8): Schrift und Layout (A17), Bewegung und Slider
 * (A27, E06.08), Mobile Darstellung (A05.21, E02.17), Barrierefreiheit (A05.22).
 *
 * Jede Einstellung hat genau einen Ort (ADR-020); „Mobile Darstellung“ und „Barrierefreiheit“
 * bündeln Einstellungen, die dort am ehesten gesucht werden.
 */
import { __ } from '@wordpress/i18n';
import { Button } from '@wordpress/components';
import { HelpBlock, PageHeader } from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingFields } from '../components/settings-fields';

const choices = () => ( {
	type_scale: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		kompakt: __( 'A little smaller', 'wir-mittendrin' ),
		gross: __( 'Larger', 'wir-mittendrin' ),
		'sehr-gross': __( 'Much larger', 'wir-mittendrin' ),
	},
	heading_weight: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		400: __( 'Regular', 'wir-mittendrin' ),
		600: __( 'Semi-bold', 'wir-mittendrin' ),
		700: __( 'Bold', 'wir-mittendrin' ),
		800: __( 'Extra bold', 'wir-mittendrin' ),
	},
	line_height: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		eng: __( 'Tight', 'wir-mittendrin' ),
		normal: __( 'Normal', 'wir-mittendrin' ),
		weit: __( 'Airy', 'wir-mittendrin' ),
	},
	heading_tracking: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		eng: __( 'Tight', 'wir-mittendrin' ),
		normal: __( 'Normal', 'wir-mittendrin' ),
		weit: __( 'Wide', 'wir-mittendrin' ),
	},
	content_width: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		schmal: __( 'Narrow (easy to read)', 'wir-mittendrin' ),
		normal: __( 'Normal', 'wir-mittendrin' ),
		breit: __( 'Wide', 'wir-mittendrin' ),
	},
	max_width: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		normal: __( 'Normal', 'wir-mittendrin' ),
		breit: __( 'Wide', 'wir-mittendrin' ),
		'sehr-breit': __( 'Very wide', 'wir-mittendrin' ),
	},
	section_spacing: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		kompakt: __( 'Compact', 'wir-mittendrin' ),
		normal: __( 'Normal', 'wir-mittendrin' ),
		grosszuegig: __( 'Generous', 'wir-mittendrin' ),
	},
	button_style: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		rund: __( 'Rounded (pill)', 'wir-mittendrin' ),
		eckig: __( 'Square', 'wir-mittendrin' ),
		kontur: __( 'Outline only', 'wir-mittendrin' ),
	},
	image_style: {
		'': __( 'As in the design', 'wir-mittendrin' ),
		abgerundet: __( 'Rounded corners', 'wir-mittendrin' ),
		eckig: __( 'Square', 'wir-mittendrin' ),
		schatten: __( 'With shadow', 'wir-mittendrin' ),
	},
} );

const sliderChoices = () => ( {
	gap: {
		0: __( 'None', 'wir-mittendrin' ),
		'1rem': __( 'Small', 'wir-mittendrin' ),
		'1.5rem': __( 'Medium', 'wir-mittendrin' ),
		'2.5rem': __( 'Large', 'wir-mittendrin' ),
	},
	aspect_ratio: {
		'': __( 'Original', 'wir-mittendrin' ),
		'16/9': '16:9',
		'3/2': '3:2',
		'4/3': '4:3',
		1: __( 'Square', 'wir-mittendrin' ),
		'3/4': __( 'Portrait 3:4', 'wir-mittendrin' ),
	},
	height: {
		'': __( 'Automatic', 'wir-mittendrin' ),
		'40vh': __( 'Low', 'wir-mittendrin' ),
		'60vh': __( 'Medium', 'wir-mittendrin' ),
		'80vh': __( 'High', 'wir-mittendrin' ),
	},
	effect: {
		slide: __( 'Slide sideways', 'wir-mittendrin' ),
		fade: __( 'Fade', 'wir-mittendrin' ),
	},
} );

/**
 * Zustände mehrerer Bereiche laden (je Bereich genau ein Zustand pro Bildschirm, damit
 * Entwürfe und ETags nicht gegeneinander arbeiten).
 *
 * @param {string[]} sections Bereiche.
 * @return {{states:Object, ready:boolean, error:Object|null}} Zustände.
 */
function useSections( sections ) {
	const states = {};
	for ( const name of sections ) {
		// Feste Reihenfolge je Bildschirm: Hook-Regeln bleiben erfüllt.
		// eslint-disable-next-line react-hooks/rules-of-hooks
		states[ name ] = useSection( name );
	}
	const failed = Object.values( states ).find( ( s ) => s.error );
	return {
		states,
		ready: Object.values( states ).every( ( s ) => s.state ),
		error: failed || null,
	};
}

/**
 * Gruppe von Einstellungen eines Bereichs.
 *
 * @param {Object}   props         Eigenschaften.
 * @param {string}   props.title   Überschrift.
 * @param {string}   props.name    Bereich.
 * @param {Object}   props.state   Zustand des Bereichs.
 * @param {string[]} props.names   Schlüssel.
 * @param {Object}   props.options Auswahlwerte.
 */
function Group( { title, name, state, names, options = {} } ) {
	return (
		<section className="vw-card vw-stack" aria-label={ title }>
			<h2 className="vw-card__title">{ title }</h2>
			<SettingFields
				section={ name }
				names={ names }
				state={ state }
				options={ options }
			/>
		</section>
	);
}

/**
 * Bildschirm mit Gruppen aus einem oder mehreren Bereichen; Aktionen je Bereich am Ende.
 *
 * @param {Object} props        Eigenschaften.
 * @param {Array}  props.groups [{ section, title, names, options }].
 * @param {Object} props.header Kopf (PageHeader, Hilfe).
 */
function Screen( { groups, header } ) {
	const sections = [ ...new Set( groups.map( ( g ) => g.section ) ) ];
	const { states, ready, error } = useSections( sections );
	if ( error ) {
		return <LoadError message={ error.error } onRetry={ error.reload } />;
	}
	if ( ! ready ) {
		return <Loading />;
	}
	return (
		<>
			{ header }
			{ groups.map( ( g ) => (
				<Group
					key={ g.title }
					title={ g.title }
					name={ g.section }
					state={ states[ g.section ] }
					names={ g.names }
					options={ g.options }
				/>
			) ) }
			{ sections.map( ( name ) => (
				<SectionActions key={ name } section={ states[ name ] } />
			) ) }
		</>
	);
}

export function TypeLayoutScreen() {
	const header = (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Fonts and layout', 'wir-mittendrin' ) }
				description={ __(
					'Fine-tune font sizes, line spacing, widths and the look of buttons and images. Each design remembers its own settings.',
					'wir-mittendrin'
				) }
			/>
			<HelpBlock
				what={ __(
					'Details of typography and layout that apply to all pages.',
					'wir-mittendrin'
				) }
				effect={ __(
					'Changes are saved as a draft; you can check them in the preview before publishing.',
					'wir-mittendrin'
				) }
			/>
		</>
	);
	return (
		<Screen
			header={ header }
			groups={ [
				{
					section: 'layout',
					title: __( 'Font', 'wir-mittendrin' ),
					names: [
						'type_scale',
						'heading_weight',
						'line_height',
						'heading_tracking',
						'fluid_type',
					],
					options: choices(),
				},
				{
					section: 'layout',
					title: __( 'Widths and spacing', 'wir-mittendrin' ),
					names: [ 'content_width', 'max_width', 'section_spacing' ],
					options: choices(),
				},
				{
					section: 'layout',
					title: __( 'Buttons and images', 'wir-mittendrin' ),
					names: [ 'button_style', 'image_style' ],
					options: choices(),
				},
			] }
		/>
	);
}

export function MotionScreen() {
	const { config } = useApp();
	const groups = [
		{
			section: 'effects',
			title: __( 'Animations', 'wir-mittendrin' ),
			names: [ 'animations', 'animations_mobile' ],
		},
	];
	if ( config.pluginActive ) {
		groups.push( {
			section: 'slider',
			title: __( 'Standard settings of sliders', 'wir-mittendrin' ),
			names: [
				'per_view',
				'per_view_tablet',
				'per_view_mobile',
				'gap',
				'aspect_ratio',
				'height',
				'autoplay',
				'interval',
				'effect',
				'duration',
				'loop',
				'arrows',
				'dots',
			],
			options: sliderChoices(),
		} );
	}
	return (
		<Screen
			header={
				<>
					<PageHeader
						eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
						title={ __( 'Motion and sliders', 'wir-mittendrin' ) }
						description={ __(
							'Animations and the standard settings of all slideshows and carousels. Each slider can deviate individually in the editor.',
							'wir-mittendrin'
						) }
					/>
					{ ! config.pluginActive && (
						<p className="vw-muted">
							{ __(
								'Sliders are part of the companion plugin Wir-mittendrin Core.',
								'wir-mittendrin'
							) }
						</p>
					) }
				</>
			}
			groups={ groups }
		/>
	);
}

export function MobileScreen() {
	const { config } = useApp();
	const groups = [
		{
			section: 'layout',
			title: __( 'Header and text on smartphones', 'wir-mittendrin' ),
			names: [ 'header_search', 'topbar', 'type_scale' ],
			options: choices(),
		},
		{
			section: 'effects',
			title: __( 'Motion on smartphones', 'wir-mittendrin' ),
			names: [ 'animations_mobile' ],
		},
	];
	if ( config.pluginActive ) {
		groups.push( {
			section: 'slider',
			title: __( 'Sliders on small screens', 'wir-mittendrin' ),
			names: [ 'per_view_mobile', 'per_view_tablet' ],
		} );
	}
	return (
		<Screen
			header={
				<>
					<PageHeader
						eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
						title={ __( 'Mobile view', 'wir-mittendrin' ) }
						description={ __(
							'Everything that affects how the website looks on smartphones and tablets.',
							'wir-mittendrin'
						) }
					/>
					<HelpBlock
						what={ __(
							'The website adapts automatically. Here you decide on a few details for small screens.',
							'wir-mittendrin'
						) }
						effect={ __(
							'Tip: check every change in the preview with the smartphone view.',
							'wir-mittendrin'
						) }
					/>
					<p>
						<Button
							variant="secondary"
							href={ config.draftPreviewUrl }
							target="_blank"
						>
							{ __( 'Open preview', 'wir-mittendrin' ) }
						</Button>
					</p>
				</>
			}
			groups={ groups }
		/>
	);
}

export function AccessibilityScreen() {
	return (
		<Screen
			header={
				<>
					<PageHeader
						eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
						title={ __( 'Accessibility', 'wir-mittendrin' ) }
						description={ __(
							'Settings that make the website easier to use for everyone – for example for people with poor eyesight or who are sensitive to motion.',
							'wir-mittendrin'
						) }
					/>
					<HelpBlock
						what={ __(
							'All designs already meet the requirements for contrast, keyboard use and screen readers. These settings go a little further.',
							'wir-mittendrin'
						) }
						effect={ __(
							'Before publishing a page, the editor also points out missing alternative texts and skipped heading levels.',
							'wir-mittendrin'
						) }
					/>
					<p className="vw-muted">
						{ __(
							'These settings apply to everyone. With the accessibility toolbar, visitors can additionally adapt the website for themselves.',
							'wir-mittendrin'
						) }{ ' ' }
						<Button
							variant="link"
							href="#/gestalten/werkzeugleiste"
						>
							{ __( 'Accessibility toolbar', 'wir-mittendrin' ) }
						</Button>
					</p>
				</>
			}
			groups={ [
				{
					section: 'layout',
					title: __( 'Readability', 'wir-mittendrin' ),
					names: [ 'type_scale', 'line_height', 'links_underlined' ],
					options: choices(),
				},
				{
					section: 'effects',
					title: __( 'Motion', 'wir-mittendrin' ),
					names: [ 'animations' ],
				},
			] }
		/>
	);
}

/**
 * Webseite gestalten › Beiträge (Phase 5b, A19): Darstellung der Beitragsübersicht und
 * Angaben am Beitrag. Gilt für alle Beiträge; ein neuer Beitrag braucht keine Gestaltung.
 */
export function PostsScreen() {
	const { config } = useApp();
	return (
		<Screen
			header={
				<>
					<PageHeader
						eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
						title={ __( 'Posts', 'wir-mittendrin' ) }
						description={ __(
							'How news and posts are shown: as cards, as a list or as a magazine, with or without author and related posts.',
							'wir-mittendrin'
						) }
					/>
					<HelpBlock
						what={ __(
							'The overview of all posts, the category and tag pages, the archive and the search results, as well as the area below a post.',
							'wir-mittendrin'
						) }
						effect={ __(
							'Every post appears automatically in the chosen layout – you only write the text and choose a picture.',
							'wir-mittendrin'
						) }
					/>
					{ config.postsUrl && (
						<p>
							<Button
								variant="secondary"
								href={ config.postsUrl }
								target="_blank"
							>
								{ __(
									'Open the post overview',
									'wir-mittendrin'
								) }
							</Button>
						</p>
					) }
				</>
			}
			groups={ [
				{
					section: 'layout',
					title: __( 'Overview', 'wir-mittendrin' ),
					names: [ 'blog_layout', 'blog_filter' ],
					options: {
						blog_layout: {
							'': __( 'Cards (standard)', 'wir-mittendrin' ),
							liste: __(
								'List with picture next to the text',
								'wir-mittendrin'
							),
							magazin: __(
								'Magazine: latest post large',
								'wir-mittendrin'
							),
						},
					},
				},
				{
					section: 'layout',
					title: __( 'Single post', 'wir-mittendrin' ),
					names: [ 'blog_author', 'blog_related', 'blog_latest' ],
				},
			] }
		/>
	);
}
