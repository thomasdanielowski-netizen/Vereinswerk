/**
 * Navigation und Suchindex der Bildschirme. Synonyme sind übersetzbar, damit die Suche auch
 * mit deutschen Alltagswörtern funktioniert („Logo größer“).
 */
import { __ } from '@wordpress/i18n';

/**
 * Seitennavigation (Aufgabenbereiche, ADR-020). `task` = benötigtes Recht.
 */
export const NAV = () => [
	{ path: '/', label: __( 'Overview', 'vereinswerk' ), task: 'overview' },
	{
		path: '/inhalte',
		label: __( 'Manage content', 'vereinswerk' ),
		task: 'content',
	},
	{
		path: '/gestalten',
		label: __( 'Design the website', 'vereinswerk' ),
		task: 'design',
		children: [
			{
				path: '/gestalten/designs',
				label: __( 'Designs', 'vereinswerk' ),
			},
			{
				path: '/gestalten/farben',
				label: __( 'Colours and fonts', 'vereinswerk' ),
			},
			{
				path: '/gestalten/kopfbereich',
				label: __( 'Header', 'vereinswerk' ),
			},
			{
				path: '/gestalten/fussbereich',
				label: __( 'Footer', 'vereinswerk' ),
			},
			{
				path: '/gestalten/navigation',
				label: __( 'Navigation', 'vereinswerk' ),
			},
			{
				path: '/gestalten/boxen',
				label: __( 'Boxes and sections', 'vereinswerk' ),
			},
			{
				path: '/gestalten/startseite',
				label: __( 'Home page', 'vereinswerk' ),
			},
			{
				path: '/gestalten/seitenlayouts',
				label: __( 'Page layouts', 'vereinswerk' ),
			},
		],
	},
	{
		path: '/verwalten',
		label: __( 'Manage the website', 'vereinswerk' ),
		task: 'manage',
		children: [
			{
				path: '/verwalten/vereinsdaten',
				label: __( 'Organisation details', 'vereinswerk' ),
			},
			{
				path: '/verwalten/module',
				label: __( 'Modules', 'vereinswerk' ),
				plugin: true,
			},
			{
				path: '/verwalten/einstellungen',
				label: __( 'Settings', 'vereinswerk' ),
			},
			{
				path: '/verwalten/werkzeuge',
				label: __( 'Tools', 'vereinswerk' ),
			},
		],
	},
	{ path: '/hilfe', label: __( 'Help', 'vereinswerk' ), task: 'help' },
];

/**
 * Bildschirme mit Synonymen.
 */
export const SCREEN_INDEX = () => [
	{
		id: 'screen-home-page',
		task: 'design',
		route: '/gestalten/startseite',
		label: __( 'Home page', 'vereinswerk' ),
		area: __( 'Design the website', 'vereinswerk' ),
		keywords: [
			__(
				'start page, front page, first page, sections, page structure, banner',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-page-layouts',
		task: 'design',
		route: '/gestalten/seitenlayouts',
		label: __( 'Page layouts', 'vereinswerk' ),
		area: __( 'Design the website', 'vereinswerk' ),
		keywords: [
			__(
				'templates, patterns, sections, layout, ready-made, page template',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-assistant',
		task: 'manage',
		route: '/assistent',
		label: __( 'Setup assistant', 'vereinswerk' ),
		area: __( 'Overview', 'vereinswerk' ),
		keywords: [
			__( 'set up, first steps, wizard, start, setup', 'vereinswerk' ),
		],
	},
	{
		id: 'screen-quick-start',
		task: 'content',
		route: '/schnellstart',
		label: __( 'Quick start', 'vereinswerk' ),
		area: __( 'Overview', 'vereinswerk' ),
		keywords: [
			__(
				'new page, new post, create, write, add to menu',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-designs',
		task: 'design',
		route: '/gestalten/designs',
		label: __( 'Designs', 'vereinswerk' ),
		area: __( 'Design the website', 'vereinswerk' ),
		keywords: [
			__(
				'change design, look, appearance, theme, style, switch design',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-colours',
		task: 'design',
		route: '/gestalten/farben',
		label: __( 'Colours and fonts', 'vereinswerk' ),
		area: __( 'Design the website', 'vereinswerk' ),
		keywords: [
			__(
				'colour, main colour, background, font, typeface, text size, readable',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-header',
		task: 'design',
		route: '/gestalten/kopfbereich',
		target: 'vw-setting-layout-logo_size',
		label: __( 'Logo and logo size', 'vereinswerk' ),
		area: __( 'Header', 'vereinswerk' ),
		keywords: [
			__(
				'bigger logo, smaller logo, logo size, header, top of the page, donate button',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-footer',
		task: 'design',
		route: '/gestalten/fussbereich',
		label: __( 'Footer', 'vereinswerk' ),
		area: __( 'Design the website', 'vereinswerk' ),
		keywords: [
			__(
				'bottom of the page, imprint link, back to top',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-navigation',
		task: 'design',
		route: '/gestalten/navigation',
		label: __( 'Navigation', 'vereinswerk' ),
		area: __( 'Design the website', 'vereinswerk' ),
		keywords: [
			__( 'menu, menu item, submenu, order of pages', 'vereinswerk' ),
		],
	},
	{
		id: 'screen-boxes',
		task: 'design',
		route: '/gestalten/boxen',
		label: __( 'Boxes and sections', 'vereinswerk' ),
		area: __( 'Design the website', 'vereinswerk' ),
		keywords: [
			__(
				'cards, boxes, shadow, corners, rounded, spacing',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-organisation',
		task: 'manage',
		route: '/verwalten/vereinsdaten',
		label: __( 'Organisation details', 'vereinswerk' ),
		area: __( 'Manage the website', 'vereinswerk' ),
		keywords: [
			__(
				'address, email, phone, bank account, iban, contact',
				'vereinswerk'
			),
		],
	},
	{
		id: 'screen-tools',
		task: 'manage',
		route: '/verwalten/werkzeuge',
		label: __( 'Backups and earlier versions', 'vereinswerk' ),
		area: __( 'Tools', 'vereinswerk' ),
		keywords: [
			__( 'backup, restore, undo, earlier version', 'vereinswerk' ),
		],
	},
	{
		id: 'screen-mode',
		task: 'overview',
		route: '/hilfe',
		target: 'vw-help-mode',
		label: __( 'Beginner and expert mode', 'vereinswerk' ),
		area: __( 'Help', 'vereinswerk' ),
		keywords: [
			__( 'more settings, all options, simple view', 'vereinswerk' ),
		],
	},
];

const SETTING_ROUTES = {
	layout: {
		header_variant: '/gestalten/kopfbereich',
		header_button_label: '/gestalten/kopfbereich',
		header_button_url: '/gestalten/kopfbereich',
		logo_size: '/gestalten/kopfbereich',
		header_sticky: '/gestalten/kopfbereich',
		footer_variant: '/gestalten/fussbereich',
		footer_top_link: '/gestalten/fussbereich',
		card_look: '/gestalten/boxen',
		card_radius: '/gestalten/boxen',
		card_spacing: '/gestalten/boxen',
		design_options: '/gestalten/designs',
	},
	organization: {
		logo_compact: '/gestalten/kopfbereich',
		'*': '/verwalten/vereinsdaten',
	},
	modules: { '*': '/verwalten/module' },
	admin: { '*': '/verwalten/einstellungen' },
};

/**
 * Route einer Registry-Einstellung (ein Ort pro Einstellung, ADR-020).
 *
 * @param {string} section Bereich.
 * @param {string} key     Schlüssel.
 */
export function routeForSetting( section, key ) {
	const map = SETTING_ROUTES[ section ];
	return map ? ( map[ key ] ?? map[ '*' ] ?? null ) : null;
}
