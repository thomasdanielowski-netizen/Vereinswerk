/**
 * Einstiegsseiten der drei Aufgabenbereiche (Plan §10, ADR-020). Inhalte bleiben in den
 * WordPress-Listen; Bereiche späterer Phasen (Projekte, Termine, Formulare …) erscheinen erst,
 * wenn es sie gibt.
 */
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { PageHeader } from '@wir-mittendrin/admin-ui';
import { api } from '../api';
import { useApp } from '../context';

function LinkTiles( { items } ) {
	return (
		<ul className="vw-link-tiles">
			{ items.map( ( item ) => {
				const id = `vw-tile-${ item.id }`;
				return (
					<li key={ item.id }>
						<a
							href={ item.href ?? `#${ item.route }` }
							className="vw-link-tile"
							aria-describedby={ id }
						>
							<span className="vw-link-tile__title">
								{ item.title }
							</span>
							{ item.count !== undefined && (
								<span className="vw-link-tile__count">
									{ item.count }
								</span>
							) }
						</a>
						<p id={ id } className="vw-link-tile__text">
							{ item.text }
						</p>
					</li>
				);
			} ) }
		</ul>
	);
}

function useCounts() {
	const [ counts, setCounts ] = useState( {} );
	useEffect( () => {
		api( '/cockpit' )
			.then( ( data ) => setCounts( data.counts ?? {} ) )
			.catch( () => setCounts( {} ) );
	}, [] );
	return counts;
}

export function ContentHub() {
	const { config } = useApp();
	const counts = useCounts();
	const admin = ( path ) => `${ config.adminUrl }${ path }`;
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage content', 'wir-mittendrin' ) }
				title={ __( 'What would you like to edit?', 'wir-mittendrin' ) }
				description={ __(
					'All content of your organisation in one place. Pages and posts are also available in the usual WordPress menu.',
					'wir-mittendrin'
				) }
			/>
			<LinkTiles
				items={ [
					{
						id: 'pages',
						title: __( 'Pages', 'wir-mittendrin' ),
						count: counts.pages,
						text: __(
							'Home page, About us, Contact …',
							'wir-mittendrin'
						),
						href: admin( 'edit.php?post_type=page' ),
					},
					{
						id: 'posts',
						title: __( 'Posts', 'wir-mittendrin' ),
						count: counts.posts,
						text: __( 'News and reports', 'wir-mittendrin' ),
						href: admin( 'edit.php' ),
					},
					{
						id: 'media',
						title: __( 'Images and documents', 'wir-mittendrin' ),
						count: counts.images,
						text: __(
							'Photos, logos and downloads',
							'wir-mittendrin'
						),
						href: admin( 'upload.php' ),
					},
				] }
			/>
			{ ! config.pluginActive && (
				<p className="vw-note">
					{ __(
						'Projects, events, team and partners are added by the companion plugin “Wir-mittendrin Core”.',
						'wir-mittendrin'
					) }
				</p>
			) }
		</>
	);
}

export function DesignHub() {
	const { activeDesign, isExpert, config } = useApp();
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __(
					'How should your website look?',
					'wir-mittendrin'
				) }
				description={ __(
					'Everything you change here is first saved as a draft. You decide when it becomes visible.',
					'wir-mittendrin'
				) }
			/>
			<LinkTiles
				items={ [
					{
						id: 'designs',
						title: __( 'Designs', 'wir-mittendrin' ),
						text: activeDesign
							? activeDesign.title
							: __(
									'Choose the design of your website',
									'wir-mittendrin'
								),
						route: '/gestalten/designs',
					},
					{
						id: 'colours',
						title: __( 'Colours and fonts', 'wir-mittendrin' ),
						text: __(
							'Colour sets, font pairs, readability',
							'wir-mittendrin'
						),
						route: '/gestalten/farben',
					},
					{
						id: 'header',
						title: __( 'Header', 'wir-mittendrin' ),
						text: __(
							'Logo, layout and highlighted button',
							'wir-mittendrin'
						),
						route: '/gestalten/kopfbereich',
					},
					{
						id: 'footer',
						title: __( 'Footer', 'wir-mittendrin' ),
						text: __(
							'Layout and “Back to top”',
							'wir-mittendrin'
						),
						route: '/gestalten/fussbereich',
					},
					{
						id: 'navigation',
						title: __( 'Navigation', 'wir-mittendrin' ),
						text: __(
							'Menu items and their order',
							'wir-mittendrin'
						),
						route: '/gestalten/navigation',
					},
					{
						id: 'boxes',
						title: __( 'Boxes and sections', 'wir-mittendrin' ),
						text: __(
							'Look of all cards and boxes',
							'wir-mittendrin'
						),
						route: '/gestalten/boxen',
					},
					{
						id: 'type-layout',
						title: __( 'Fonts and layout', 'wir-mittendrin' ),
						text: __(
							'Font sizes, widths, buttons and images',
							'wir-mittendrin'
						),
						route: '/gestalten/schrift-layout',
					},
					{
						id: 'posts',
						title: __( 'Posts', 'wir-mittendrin' ),
						text: __(
							'Cards, list or magazine; related posts',
							'wir-mittendrin'
						),
						route: '/gestalten/beitraege',
					},
					{
						id: 'motion',
						title: __( 'Motion and sliders', 'wir-mittendrin' ),
						text: __(
							'Animations and standard settings of sliders',
							'wir-mittendrin'
						),
						route: '/gestalten/bewegung',
					},
					{
						id: 'mobile',
						title: __( 'Mobile view', 'wir-mittendrin' ),
						text: __(
							'Details for smartphones and tablets',
							'wir-mittendrin'
						),
						route: '/gestalten/mobil',
					},
					{
						id: 'accessibility',
						title: __( 'Accessibility', 'wir-mittendrin' ),
						text: __(
							'Readability, links and motion',
							'wir-mittendrin'
						),
						route: '/gestalten/barrierefreiheit',
					},
					{
						id: 'toolbar',
						title: __( 'Accessibility toolbar', 'wir-mittendrin' ),
						text: __(
							'Text size, contrast and reading aloud for visitors',
							'wir-mittendrin'
						),
						route: '/gestalten/werkzeugleiste',
					},
					{
						id: 'home-page',
						title: __( 'Home page', 'wir-mittendrin' ),
						text: __(
							'Sections of the home page in the page structure',
							'wir-mittendrin'
						),
						route: '/gestalten/startseite',
					},
					{
						id: 'page-layouts',
						title: __( 'Page layouts', 'wir-mittendrin' ),
						text: __(
							'Ready-made sections and home pages',
							'wir-mittendrin'
						),
						route: '/gestalten/seitenlayouts',
					},
					...( isExpert
						? [
								{
									id: 'site-editor',
									title: __(
										'Site Editor (WordPress)',
										'wir-mittendrin'
									),
									text: __(
										'Templates and template parts in detail',
										'wir-mittendrin'
									),
									href: `${ config.adminUrl }site-editor.php`,
								},
							]
						: [] ),
				] }
			/>
		</>
	);
}

export function ManageHub() {
	const { config } = useApp();
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage the website', 'wir-mittendrin' ) }
				title={ __( 'Settings of your website', 'wir-mittendrin' ) }
				description={ __(
					'Organisation details, functions, forms, donations, privacy, search engines and backups.',
					'wir-mittendrin'
				) }
			/>
			<LinkTiles
				items={ [
					{
						id: 'organisation',
						title: __( 'Organisation details', 'wir-mittendrin' ),
						text: __(
							'Name, address, contact and bank details',
							'wir-mittendrin'
						),
						route: '/verwalten/vereinsdaten',
					},
					...( config.pluginActive
						? [
								{
									id: 'modules',
									title: __( 'Modules', 'wir-mittendrin' ),
									text: __(
										'Switch functions on or off without losing content',
										'wir-mittendrin'
									),
									route: '/verwalten/module',
								},
								{
									id: 'forms',
									title: __( 'Forms', 'wir-mittendrin' ),
									text: __(
										'Recipients, spam protection and stored messages',
										'wir-mittendrin'
									),
									route: '/verwalten/formulare',
								},
								{
									id: 'donations',
									title: __( 'Donations', 'wir-mittendrin' ),
									text: __(
										'Purpose of payment, PayPal, notes on receipts',
										'wir-mittendrin'
									),
									route: '/verwalten/spenden',
								},
								{
									id: 'privacy-embeds',
									title: __( 'Privacy', 'wir-mittendrin' ),
									text: __(
										'Embedded videos and maps, privacy checklist',
										'wir-mittendrin'
									),
									route: '/verwalten/datenschutz',
								},
								{
									id: 'seo',
									title: __(
										'Search engines',
										'wir-mittendrin'
									),
									text: __(
										'Descriptions and preview pictures',
										'wir-mittendrin'
									),
									route: '/verwalten/suchmaschinen',
								},
							]
						: [] ),
					{
						id: 'settings',
						title: __( 'Settings', 'wir-mittendrin' ),
						text: __(
							'Operating mode for the roles of your team',
							'wir-mittendrin'
						),
						route: '/verwalten/einstellungen',
					},
					{
						id: 'tools',
						title: __( 'Tools', 'wir-mittendrin' ),
						text: __(
							'Backups and earlier versions',
							'wir-mittendrin'
						),
						route: '/verwalten/werkzeuge',
					},
					{
						id: 'import-export',
						title: __( 'Import and export', 'wir-mittendrin' ),
						text: __(
							'Transfer settings, a design or patterns',
							'wir-mittendrin'
						),
						route: '/verwalten/import-export',
					},
					{
						id: 'privacy',
						title: __( 'Privacy (WordPress)', 'wir-mittendrin' ),
						text: __(
							'Page with your privacy policy',
							'wir-mittendrin'
						),
						href: `${ config.adminUrl }options-privacy.php`,
					},
				] }
			/>
		</>
	);
}
