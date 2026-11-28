/**
 * Einstiegsseiten der drei Aufgabenbereiche (Plan §10, ADR-020). Inhalte bleiben in den
 * WordPress-Listen; Bereiche späterer Phasen (Projekte, Termine, Formulare …) erscheinen erst,
 * wenn es sie gibt.
 */
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { PageHeader } from '@vereinswerk/admin-ui';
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
				eyebrow={ __( 'Manage content', 'vereinswerk' ) }
				title={ __( 'What would you like to edit?', 'vereinswerk' ) }
				description={ __(
					'All content of your organisation in one place. Pages and posts are also available in the usual WordPress menu.',
					'vereinswerk'
				) }
			/>
			<LinkTiles
				items={ [
					{
						id: 'pages',
						title: __( 'Pages', 'vereinswerk' ),
						count: counts.pages,
						text: __(
							'Home page, About us, Contact …',
							'vereinswerk'
						),
						href: admin( 'edit.php?post_type=page' ),
					},
					{
						id: 'posts',
						title: __( 'Posts', 'vereinswerk' ),
						count: counts.posts,
						text: __( 'News and reports', 'vereinswerk' ),
						href: admin( 'edit.php' ),
					},
					{
						id: 'media',
						title: __( 'Images and documents', 'vereinswerk' ),
						count: counts.images,
						text: __(
							'Photos, logos and downloads',
							'vereinswerk'
						),
						href: admin( 'upload.php' ),
					},
				] }
			/>
			{ ! config.pluginActive && (
				<p className="vw-note">
					{ __(
						'Projects, events, team and partners are added by the companion plugin “Vereinswerk Core”.',
						'vereinswerk'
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
				eyebrow={ __( 'Design the website', 'vereinswerk' ) }
				title={ __( 'How should your website look?', 'vereinswerk' ) }
				description={ __(
					'Everything you change here is first saved as a draft. You decide when it becomes visible.',
					'vereinswerk'
				) }
			/>
			<LinkTiles
				items={ [
					{
						id: 'designs',
						title: __( 'Designs', 'vereinswerk' ),
						text: activeDesign
							? activeDesign.title
							: __(
									'Choose the design of your website',
									'vereinswerk'
								),
						route: '/gestalten/designs',
					},
					{
						id: 'colours',
						title: __( 'Colours and fonts', 'vereinswerk' ),
						text: __(
							'Colour sets, font pairs, readability',
							'vereinswerk'
						),
						route: '/gestalten/farben',
					},
					{
						id: 'header',
						title: __( 'Header', 'vereinswerk' ),
						text: __(
							'Logo, layout and highlighted button',
							'vereinswerk'
						),
						route: '/gestalten/kopfbereich',
					},
					{
						id: 'footer',
						title: __( 'Footer', 'vereinswerk' ),
						text: __( 'Layout and “Back to top”', 'vereinswerk' ),
						route: '/gestalten/fussbereich',
					},
					{
						id: 'navigation',
						title: __( 'Navigation', 'vereinswerk' ),
						text: __( 'Menu items and their order', 'vereinswerk' ),
						route: '/gestalten/navigation',
					},
					{
						id: 'boxes',
						title: __( 'Boxes and sections', 'vereinswerk' ),
						text: __(
							'Look of all cards and boxes',
							'vereinswerk'
						),
						route: '/gestalten/boxen',
					},
					{
						id: 'home-page',
						title: __( 'Home page', 'vereinswerk' ),
						text: __(
							'Sections of the home page in the page structure',
							'vereinswerk'
						),
						route: '/gestalten/startseite',
					},
					{
						id: 'page-layouts',
						title: __( 'Page layouts', 'vereinswerk' ),
						text: __(
							'Ready-made sections and home pages',
							'vereinswerk'
						),
						route: '/gestalten/seitenlayouts',
					},
					...( isExpert
						? [
								{
									id: 'site-editor',
									title: __(
										'Site Editor (WordPress)',
										'vereinswerk'
									),
									text: __(
										'Templates and template parts in detail',
										'vereinswerk'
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
				eyebrow={ __( 'Manage the website', 'vereinswerk' ) }
				title={ __( 'Settings of your website', 'vereinswerk' ) }
				description={ __(
					'Organisation details, functions and backups. Privacy, forms and search engines follow with the modules.',
					'vereinswerk'
				) }
			/>
			<LinkTiles
				items={ [
					{
						id: 'organisation',
						title: __( 'Organisation details', 'vereinswerk' ),
						text: __(
							'Name, address, contact and bank details',
							'vereinswerk'
						),
						route: '/verwalten/vereinsdaten',
					},
					...( config.pluginActive
						? [
								{
									id: 'modules',
									title: __( 'Modules', 'vereinswerk' ),
									text: __(
										'Switch functions on or off without losing content',
										'vereinswerk'
									),
									route: '/verwalten/module',
								},
							]
						: [] ),
					{
						id: 'settings',
						title: __( 'Settings', 'vereinswerk' ),
						text: __(
							'Operating mode for the roles of your team',
							'vereinswerk'
						),
						route: '/verwalten/einstellungen',
					},
					{
						id: 'tools',
						title: __( 'Tools', 'vereinswerk' ),
						text: __(
							'Backups and earlier versions',
							'vereinswerk'
						),
						route: '/verwalten/werkzeuge',
					},
					{
						id: 'privacy',
						title: __( 'Privacy (WordPress)', 'vereinswerk' ),
						text: __(
							'Page with your privacy policy',
							'vereinswerk'
						),
						href: `${ config.adminUrl }options-privacy.php`,
					},
				] }
			/>
		</>
	);
}
