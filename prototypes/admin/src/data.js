/**
 * Beispieldaten des Entwurfs (nichts wird gespeichert).
 * @param {string} name Dateiname im Ordner img.
 */
export const IMG = ( name ) => `img/${ name }`;

export const ORG = {
	name: 'Beispielverein Sonnenseite e. V.',
	short: 'Beispielverein Sonnenseite',
	user: 'Anna',
	logo: IMG( 'logo.png' ),
};

export const DESIGNS = [
	{
		slug: 'gemeinschaft',
		title: 'Gemeinschaft',
		description:
			'Warm, menschlich und einladend: Cremeflächen, dunkelblaue Überschriften, orange Akzente.',
		suitable:
			'Vereine mit vielen Ehrenamtlichen, soziale Initiativen, Sportvereine',
		header: 'Logo links, Menü rechts',
		footer: 'vier Spalten',
		recommended: true,
		snapshot: null,
	},
	{
		slug: 'lebensfreude',
		title: 'Lebensfreude',
		description:
			'Emotional und bildstark: große Fotos, ausdrucksstarke Überschriften, Korallakzente.',
		suitable:
			'Kultur- und Karnevalsvereine, Jugendarbeit, Vereine mit vielen Fotos',
		header: 'transparent über dem Banner',
		footer: 'drei Spalten',
		snapshot: null,
	},
	{
		slug: 'klarheit',
		title: 'Klarheit',
		description:
			'Ruhig und sehr gut lesbar: Weißraum, klare Linien, kräftiges Blau, gelber Fokus.',
		suitable:
			'Viel Information, Selbsthilfe und Beratung, ältere oder sehbeeinträchtigte Menschen',
		header: 'zweizeilig mit Infoleiste',
		footer: 'kompakt',
		snapshot: '12. November 2026',
	},
	{
		slug: 'tradition',
		title: 'Tradition – Wir mittendrin',
		description:
			'Das vertraute Bild der bisherigen Website: Orange, Pfirsich-Wellen, weiche Formen.',
		suitable: 'Wir mittendrin e. V.',
		header: 'klassisch (transparent, beim Scrollen weiß)',
		footer: 'klassisch mit Welle',
		snapshot: null,
		option: {
			label: 'Originalfarbe',
			description:
				'Fußbereich und orange Boxen im Original-Orange #EA670C. Weißer Text ist darauf schwerer lesbar.',
			foreground: '#FFFFFF',
			background: '#EA670C',
		},
	},
];

export const COLOR_SETS = {
	gemeinschaft: [
		{
			value: 'standard',
			label: 'Standard',
			description: 'Creme, Dunkelblau, Orange',
			colors: [ '#F7F3ED', '#254B6D', '#E99438', '#1E2A35' ],
		},
		{
			value: 'kuehl',
			label: 'Kühler',
			description: 'Hellblau statt Creme',
			colors: [ '#E5EDF2', '#254B6D', '#E99438', '#1E2A35' ],
		},
		{
			value: 'gruen',
			label: 'Natur',
			description: 'Salbei und Waldgrün',
			colors: [ '#EEF3EC', '#2F5D46', '#D9A441', '#1F2A24' ],
		},
		{
			value: 'kontrast',
			label: 'Kontrastreich',
			description: 'Weiß, Schwarzblau, Orange',
			colors: [ '#FFFFFF', '#14283B', '#E99438', '#0E1820' ],
		},
	],
};

export const FONT_PAIRS = [
	{
		value: 'standard',
		label: 'Freundlich (Standard)',
		description: 'Figtree und Nunito Sans',
		heading: 'VW Figtree, system-ui, sans-serif',
		body: '"VW Nunito Sans", system-ui, sans-serif',
	},
	{
		value: 'klar',
		label: 'Besonders klar',
		description: 'Atkinson Hyperlegible Next',
		heading: '"VW Atkinson", system-ui, sans-serif',
		body: '"VW Atkinson", system-ui, sans-serif',
	},
	{
		value: 'ausdruck',
		label: 'Ausdrucksstark',
		description: 'Fraunces und Inter',
		heading: '"VW Fraunces", Georgia, serif',
		body: '"VW Inter", system-ui, sans-serif',
	},
];

export const PAGES = [
	{
		id: 1,
		title: 'Startseite',
		status: 'veröffentlicht',
		modified: 'heute, 09:12',
	},
	{ id: 2, title: 'Über uns', status: 'veröffentlicht', modified: 'gestern' },
	{
		id: 3,
		title: 'Aktuelles',
		status: 'veröffentlicht',
		modified: '20. Nov.',
	},
	{ id: 4, title: 'Spenden', status: 'veröffentlicht', modified: '18. Nov.' },
	{ id: 5, title: 'Kontakt', status: 'veröffentlicht', modified: '18. Nov.' },
	{
		id: 6,
		title: 'Datenschutz',
		status: 'veröffentlicht',
		modified: '18. Nov.',
	},
	{
		id: 7,
		title: 'Sommerfest 2027',
		status: 'Entwurf',
		modified: 'vor 2 Std.',
	},
];

export const POSTS = [
	{
		id: 11,
		title: 'Rückblick: Unser Sommerfest',
		date: '4. Juli 2026',
		status: 'veröffentlicht',
	},
	{
		id: 12,
		title: 'Neue Hochbeete im Garten',
		date: '12. Mai 2026',
		status: 'veröffentlicht',
	},
	{
		id: 13,
		title: 'Der Sinnesraum ist finanziert',
		date: '20. März 2026',
		status: 'veröffentlicht',
	},
	{
		id: 14,
		title: 'Einladung zur Mitgliederversammlung',
		date: '–',
		status: 'Entwurf',
	},
];

export const EVENTS = [
	{ title: 'Offener Treff', date: 'Mi., 3. Dez.', time: '15:00 Uhr' },
	{ title: 'Adventscafé', date: 'Sa., 13. Dez.', time: '14:00 Uhr' },
	{
		title: 'Mitgliederversammlung',
		date: 'Do., 15. Jan.',
		time: '19:00 Uhr',
	},
];

export const MEDIA = [
	'banner',
	'gemeinschaft',
	'garten',
	'fest',
	'hochformat',
	'beitrag-1',
	'beitrag-2',
	'beitrag-3',
].map( ( name, i ) => ( {
	id: name,
	src: IMG( `medien-${ name }.jpg` ),
	title: [
		'Banner Gruppe',
		'Gemeinschaftsraum',
		'Garten',
		'Sommerfest',
		'Haus',
		'Sommerfest Bühne',
		'Hochbeete',
		'Sinnesraum',
	][ i ],
	alt:
		i % 3 === 1
			? ''
			: [
					'Gruppe mit Luftballons vor dem Haus',
					'',
					'Hochbeete im Garten',
					'Gäste beim Sommerfest',
					'Haus des Vereins',
					'',
					'Neue Hochbeete mit Tomaten',
					'Sinnesraum mit Lichtsäule',
				][ i ],
} ) );

export const SECTIONS = [
	{
		id: 's1',
		name: 'Banner',
		summary: '„Gemeinsam mittendrin im Leben“, 2 Buttons',
		kind: 'banner',
	},
	{
		id: 's2',
		name: 'Was wir tun',
		summary: 'Überschrift, 3 Karten',
		kind: 'karten',
	},
	{
		id: 's3',
		name: 'Ein Haus, viele Möglichkeiten',
		summary: 'Bild und Text',
		kind: 'text-bild',
	},
	{
		id: 's4',
		name: 'Unser Verein in Zahlen',
		summary: '3 Kennzahlen, 2 Buttons',
		kind: 'zahlen',
	},
	{
		id: 's5',
		name: 'Zitat und Hinweise',
		summary: 'Zitat, 3 Hinweise',
		kind: 'hinweise',
	},
	{
		id: 's6',
		name: 'Werde Teil unserer Gemeinschaft',
		summary: 'Aufruf mit Button',
		kind: 'aufruf',
	},
];

export const TEMPLATES = [
	{
		id: 'banner',
		title: 'Banner mit Bild',
		category: 'Banner',
		image: IMG( 'vorlage-banner.jpg' ),
		use: 'Für den Anfang der Startseite: große Botschaft und zwei Buttons.',
	},
	{
		id: 'banner-tradition',
		title: 'Banner Tradition',
		category: 'Banner',
		image: IMG( 'vorlage-banner-tradition.jpg' ),
		use: 'Banner im Stil der bisherigen Website mit Welle.',
	},
	{
		id: 'karten',
		title: 'Drei Karten mit Bild',
		category: 'Karten',
		image: IMG( 'vorlage-karten.jpg' ),
		use: 'Angebote, Projekte oder Bereiche gleichwertig nebeneinander zeigen.',
	},
	{
		id: 'text-bild',
		title: 'Bild und Text',
		category: 'Text und Bild',
		image: IMG( 'vorlage-text-bild.jpg' ),
		use: 'Einen Ort, ein Projekt oder eine Geschichte vorstellen.',
	},
	{
		id: 'zahlen',
		title: 'Kennzahlen',
		category: 'Zahlen',
		image: IMG( 'vorlage-zahlen.jpg' ),
		use: 'Mitglieder, Ehrenamtliche oder Spenden auf einen Blick.',
	},
	{
		id: 'hinweise',
		title: 'Zitat und Hinweise',
		category: 'Zitate und Hinweise',
		image: IMG( 'vorlage-hinweise.jpg' ),
		use: 'Stimmen aus dem Verein und wichtige Mitteilungen.',
	},
	{
		id: 'kartenstile',
		title: 'Karten ohne Bild',
		category: 'Karten',
		image: IMG( 'vorlage-kartenstile.jpg' ),
		use: 'Kurze Informationen in drei Kästen.',
	},
	{
		id: 'aufruf',
		title: 'Aufruf zum Mitmachen',
		category: 'Aufrufe',
		image: IMG( 'vorlage-aufruf.jpg' ),
		use: 'Zum Spenden, Mitmachen oder Kontaktieren einladen.',
	},
];

export const OVERRIDES = [
	{
		id: 'o1',
		page: 'Über uns',
		section: 'Vorstand',
		change: 'Karten mit Rahmen statt Fläche',
	},
	{
		id: 'o2',
		page: 'Spenden',
		section: 'Spendenkonto',
		change: 'größerer Innenabstand',
	},
	{
		id: 'o3',
		page: 'Startseite',
		section: 'Kartenstile im Vergleich',
		change: 'eckige Ecken',
	},
];

export const VERSIONS = [
	{
		id: 'v4',
		label: 'Aktuell veröffentlicht',
		when: 'heute, 09:10',
		who: 'Anna',
	},
	{
		id: 'v3',
		label: 'Farben „Kühler“ ausprobiert',
		when: 'gestern, 18:42',
		who: 'Ben',
	},
	{
		id: 'v2',
		label: 'Schrift „Besonders klar“',
		when: '20. Nov., 10:05',
		who: 'Anna',
	},
	{
		id: 'v1',
		label: 'Nach der Einrichtung',
		when: '18. Nov., 16:30',
		who: 'Anna',
	},
];

/** Suchindex mit Synonymen (Plan §10). */
export const SEARCH_INDEX = [
	{
		id: 'logo',
		label: 'Logo und Logo-Größe',
		area: 'Webseite gestalten › Kopfbereich',
		route: '/gestalten/kopfbereich',
		keywords: [ 'logo größer', 'bild oben', 'vereinslogo', 'kleiner' ],
	},
	{
		id: 'header',
		label: 'Aufbau des Kopfbereichs',
		area: 'Webseite gestalten › Kopfbereich',
		route: '/gestalten/kopfbereich',
		keywords: [ 'header', 'menü oben', 'spenden button' ],
	},
	{
		id: 'colors',
		label: 'Farben',
		area: 'Webseite gestalten › Farben und Schriften',
		route: '/gestalten/farben',
		keywords: [ 'farbe', 'hauptfarbe', 'orange', 'blau', 'hintergrund' ],
	},
	{
		id: 'fonts',
		label: 'Schriften',
		area: 'Webseite gestalten › Farben und Schriften',
		route: '/gestalten/farben',
		keywords: [ 'schriftart', 'text größer', 'typografie' ],
	},
	{
		id: 'designs',
		label: 'Design wechseln',
		area: 'Webseite gestalten › Designs',
		route: '/gestalten/designs',
		keywords: [ 'aussehen', 'vorlage', 'theme', 'stil' ],
	},
	{
		id: 'boxes',
		label: 'Boxen und Karten',
		area: 'Webseite gestalten › Boxen und Inhaltsabschnitte',
		route: '/gestalten/boxen',
		keywords: [ 'kasten', 'karte', 'schatten', 'ecken' ],
	},
	{
		id: 'toolbar',
		label: 'Barrierefreiheits-Werkzeugleiste für Besucher',
		area: 'Webseite gestalten › Barrierefreiheits-Werkzeugleiste',
		route: '/gestalten/werkzeugleiste',
		keywords: [
			'vorlesen',
			'kontrast',
			'leichte sprache',
			'einfache sprache',
			'schrift größer für besucher',
			'bedienungshilfen',
			'barrierefreiheit',
		],
	},
	{
		id: 'nav',
		label: 'Navigation (Menü)',
		area: 'Webseite gestalten › Navigation',
		route: '/gestalten/navigation',
		keywords: [ 'menü', 'menüpunkt', 'reihenfolge' ],
	},
	{
		id: 'assistant',
		label: 'Einrichtungsassistent',
		area: 'Hilfe',
		route: '/assistent',
		keywords: [ 'einrichten', 'start', 'erste schritte' ],
	},
	{
		id: 'structure',
		label: 'Abschnitte einer Seite ordnen',
		area: 'Inhalte pflegen › Seiten',
		route: '/editor/seitenaufbau',
		keywords: [ 'reihenfolge', 'ausblenden', 'verschieben', 'abschnitt' ],
	},
	{
		id: 'slider',
		label: 'Slideshow bearbeiten',
		area: 'Inhalte pflegen › Seiten',
		route: '/editor/slideshow',
		keywords: [ 'bilder', 'karussell', 'galerie' ],
	},
];
