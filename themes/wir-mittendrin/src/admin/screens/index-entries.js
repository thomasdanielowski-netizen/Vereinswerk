/**
 * Navigation und Suchindex der Bildschirme. Synonyme sind übersetzbar, damit die Suche auch
 * mit deutschen Alltagswörtern funktioniert („Logo größer“).
 */
import { __ } from '@wordpress/i18n';

/**
 * Seitennavigation (Aufgabenbereiche, ADR-020). `task` = benötigtes Recht.
 */
export const NAV = () => [
	{ path: '/', label: __( 'Overview', 'wir-mittendrin' ), task: 'overview' },
	{
		path: '/inhalte',
		label: __( 'Manage content', 'wir-mittendrin' ),
		task: 'content',
	},
	{
		path: '/gestalten',
		label: __( 'Design the website', 'wir-mittendrin' ),
		task: 'design',
		children: [
			{
				path: '/gestalten/designs',
				label: __( 'Designs', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/farben',
				label: __( 'Colours and fonts', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/kopfbereich',
				label: __( 'Header', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/fussbereich',
				label: __( 'Footer', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/navigation',
				label: __( 'Navigation', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/boxen',
				label: __( 'Boxes and sections', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/schrift-layout',
				label: __( 'Fonts and layout', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/beitraege',
				label: __( 'Posts', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/bewegung',
				label: __( 'Motion and sliders', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/mobil',
				label: __( 'Mobile view', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/barrierefreiheit',
				label: __( 'Accessibility', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/werkzeugleiste',
				label: __( 'Accessibility toolbar', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/startseite',
				label: __( 'Home page', 'wir-mittendrin' ),
			},
			{
				path: '/gestalten/seitenlayouts',
				label: __( 'Page layouts', 'wir-mittendrin' ),
			},
		],
	},
	{
		path: '/verwalten',
		label: __( 'Manage the website', 'wir-mittendrin' ),
		task: 'manage',
		children: [
			{
				path: '/verwalten/vereinsdaten',
				label: __( 'Organisation details', 'wir-mittendrin' ),
			},
			{
				path: '/verwalten/module',
				label: __( 'Modules', 'wir-mittendrin' ),
				plugin: true,
			},
			{
				path: '/verwalten/formulare',
				label: __( 'Forms', 'wir-mittendrin' ),
				plugin: true,
			},
			{
				path: '/verwalten/spenden',
				label: __( 'Donations', 'wir-mittendrin' ),
				plugin: true,
			},
			{
				path: '/verwalten/datenschutz',
				label: __( 'Privacy', 'wir-mittendrin' ),
				plugin: true,
			},
			{
				path: '/verwalten/suchmaschinen',
				label: __( 'Search engines', 'wir-mittendrin' ),
				plugin: true,
			},
			{
				path: '/verwalten/einstellungen',
				label: __( 'Settings', 'wir-mittendrin' ),
			},
			{
				path: '/verwalten/werkzeuge',
				label: __( 'Tools', 'wir-mittendrin' ),
			},
			{
				path: '/verwalten/import-export',
				label: __( 'Import and export', 'wir-mittendrin' ),
			},
		],
	},
	{ path: '/hilfe', label: __( 'Help', 'wir-mittendrin' ), task: 'help' },
];

/**
 * Bildschirme mit Synonymen.
 */
export const SCREEN_INDEX = () => [
	{
		id: 'screen-home-page',
		task: 'design',
		route: '/gestalten/startseite',
		label: __( 'Home page', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'start page, front page, first page, sections, page structure, banner',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-page-layouts',
		task: 'design',
		route: '/gestalten/seitenlayouts',
		label: __( 'Page layouts', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'templates, patterns, sections, layout, ready-made, page template',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-assistant',
		task: 'manage',
		route: '/assistent',
		label: __( 'Setup assistant', 'wir-mittendrin' ),
		area: __( 'Overview', 'wir-mittendrin' ),
		keywords: [
			__( 'set up, first steps, wizard, start, setup', 'wir-mittendrin' ),
		],
	},
	{
		id: 'screen-quick-start',
		task: 'content',
		route: '/schnellstart',
		label: __( 'Quick start', 'wir-mittendrin' ),
		area: __( 'Overview', 'wir-mittendrin' ),
		keywords: [
			__(
				'new page, new post, create, write, add to menu',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-designs',
		task: 'design',
		route: '/gestalten/designs',
		label: __( 'Designs', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'change design, look, appearance, theme, style, switch design',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-colours',
		task: 'design',
		route: '/gestalten/farben',
		label: __( 'Colours and fonts', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'colour, main colour, background, font, typeface, text size, readable',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-header',
		task: 'design',
		route: '/gestalten/kopfbereich',
		target: 'vw-setting-layout-logo_size',
		label: __( 'Logo and logo size', 'wir-mittendrin' ),
		area: __( 'Header', 'wir-mittendrin' ),
		keywords: [
			__(
				'bigger logo, smaller logo, logo size, header, top of the page, donate button',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-footer',
		task: 'design',
		route: '/gestalten/fussbereich',
		label: __( 'Footer', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'bottom of the page, imprint link, back to top',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-navigation',
		task: 'design',
		route: '/gestalten/navigation',
		label: __( 'Navigation', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__( 'menu, menu item, submenu, order of pages', 'wir-mittendrin' ),
		],
	},
	{
		id: 'screen-boxes',
		task: 'design',
		route: '/gestalten/boxen',
		label: __( 'Boxes and sections', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'cards, boxes, shadow, corners, rounded, spacing',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-posts',
		task: 'design',
		route: '/gestalten/beitraege',
		label: __( 'Posts', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'blog, news, cards, list, magazine, author, related posts',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-type-layout',
		task: 'design',
		route: '/gestalten/schrift-layout',
		label: __( 'Fonts and layout', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'font size, line height, bold, width, spacing, buttons, images',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-motion',
		task: 'design',
		route: '/gestalten/bewegung',
		label: __( 'Motion and sliders', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'animation, slider, slideshow, carousel, autoplay',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-mobile',
		task: 'design',
		route: '/gestalten/mobil',
		label: __( 'Mobile view', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__( 'smartphone, tablet, mobile, small screen', 'wir-mittendrin' ),
		],
	},
	{
		id: 'screen-accessibility',
		task: 'design',
		route: '/gestalten/barrierefreiheit',
		label: __( 'Accessibility', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'accessible, barrier-free, readability, contrast, reduce motion',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-toolbar',
		task: 'design',
		route: '/gestalten/werkzeugleiste',
		label: __( 'Accessibility toolbar', 'wir-mittendrin' ),
		area: __( 'Design the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'read aloud, contrast, easy-to-read language, plain language, larger text for visitors, toolbar, aids',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-organisation',
		task: 'manage',
		route: '/verwalten/vereinsdaten',
		label: __( 'Organisation details', 'wir-mittendrin' ),
		area: __( 'Manage the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'address, email, phone, bank account, iban, contact',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-tools',
		task: 'manage',
		route: '/verwalten/werkzeuge',
		label: __( 'Backups and earlier versions', 'wir-mittendrin' ),
		area: __( 'Tools', 'wir-mittendrin' ),
		keywords: [
			__( 'backup, restore, undo, earlier version', 'wir-mittendrin' ),
		],
	},
	{
		id: 'screen-import-export',
		task: 'manage',
		route: '/verwalten/import-export',
		label: __( 'Import and export', 'wir-mittendrin' ),
		area: __( 'Manage the website', 'wir-mittendrin' ),
		keywords: [
			__(
				'export, import, file, transfer, move, copy settings, another website',
				'wir-mittendrin'
			),
		],
	},
	{
		id: 'screen-mode',
		task: 'overview',
		route: '/hilfe',
		target: 'vw-help-mode',
		label: __( 'Beginner and expert mode', 'wir-mittendrin' ),
		area: __( 'Help', 'wir-mittendrin' ),
		keywords: [
			__( 'more settings, all options, simple view', 'wir-mittendrin' ),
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
		sticky_logo: '/gestalten/kopfbereich',
		sticky_padding: '/gestalten/kopfbereich',
		sticky_shadow: '/gestalten/kopfbereich',
		sticky_border: '/gestalten/kopfbereich',
		footer_variant: '/gestalten/fussbereich',
		footer_top_link: '/gestalten/fussbereich',
		card_look: '/gestalten/boxen',
		card_radius: '/gestalten/boxen',
		card_spacing: '/gestalten/boxen',
		design_options: '/gestalten/designs',
		header_site_title: '/gestalten/kopfbereich',
		header_tagline: '/gestalten/kopfbereich',
		topbar: '/gestalten/kopfbereich',
		topbar_phone: '/gestalten/kopfbereich',
		topbar_email: '/gestalten/kopfbereich',
		topbar_social: '/gestalten/kopfbereich',
		header_search: '/gestalten/kopfbereich',
		breadcrumbs: '/gestalten/kopfbereich',
		mobile_nav: '/gestalten/kopfbereich',
		mobile_nav_collapse: '/gestalten/kopfbereich',
		footer_order: '/gestalten/fussbereich',
		links_underlined: '/gestalten/barrierefreiheit',
		blog_layout: '/gestalten/beitraege',
		blog_filter: '/gestalten/beitraege',
		blog_author: '/gestalten/beitraege',
		blog_related: '/gestalten/beitraege',
		blog_latest: '/gestalten/beitraege',
		'*': '/gestalten/schrift-layout',
	},
	effects: { '*': '/gestalten/bewegung' },
	toolbar: { '*': '/gestalten/werkzeugleiste' },
	slider: { '*': '/gestalten/bewegung' },
	organization: {
		logo_compact: '/gestalten/kopfbereich',
		logo_dark: '/gestalten/kopfbereich',
		'*': '/verwalten/vereinsdaten',
	},
	modules: { '*': '/verwalten/module' },
	forms: { '*': '/verwalten/formulare' },
	donations: { '*': '/verwalten/spenden' },
	privacy: { '*': '/verwalten/datenschutz' },
	seo: { '*': '/verwalten/suchmaschinen' },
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
