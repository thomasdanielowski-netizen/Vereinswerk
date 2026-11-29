/**
 * Entwurf der Barrierefreiheits-Werkzeugleiste für Besucher (Teilphase 7b-1).
 * Konzept: docs/konzepte/werkzeugleiste.md. Vanilla-JS ohne Abhängigkeiten, nah an der
 * späteren Umsetzung im Theme. Einstellungen des Administrators kommen im Entwurf aus der
 * Adresse (?variante=…), damit die Vorschau im Einstellungsbereich sie zeigen kann.
 */
const KEY = 'wir-mittendrin-bedienungshilfen';
const STEPS = [ 100, 125, 150, 175, 200 ];
const html = document.documentElement;
const page = window.vwToolbarConfig || {};
const q = new URLSearchParams( window.location.search );

const cfg = {
	variant: q.get( 'variante' ) || page.variant || 'leiste',
	mobile: q.get( 'mobil' ) || 'symbol',
	position: q.get( 'position' ) === 'links' ? 'links' : 'rechts',
	labels: q.get( 'labels' ) === 'text' ? 'text' : 'symbol-text',
	size: q.get( 'groesse' ) || 'mittel',
	spacing: q.get( 'abstand' ) || 'normal',
	scroll: q.get( 'scroll' ) || 'mit-seite',
	yellow: q.get( 'gelb' ) !== '0',
	remember: q.get( 'merken' ) !== '0',
	speechOnline: q.get( 'online' ) === '1',
	off: ( q.get( 'aus' ) || '' ).split( ',' ).filter( Boolean ),
	colors: {
		bg: q.get( 'bg' ),
		text: q.get( 'text' ),
		icon: q.get( 'icon' ),
	},
	language: page.language || {},
};
const has = ( feature ) => ! cfg.off.includes( feature );

/* ------------------------------------------------------------------ Zustand */

const fresh = () => ( {
	v: 1,
	text: 100,
	contrast: '',
	read: [],
	links: [],
	motion: false,
	guide: false,
	rate: 1,
	voice: '',
	remember: false,
} );

function load() {
	try {
		const stored =
			JSON.parse( window.localStorage.getItem( KEY ) || 'null' ) ||
			JSON.parse( window.sessionStorage.getItem( KEY ) || 'null' );
		return stored && stored.v === 1 ? { ...fresh(), ...stored } : fresh();
	} catch {
		return fresh();
	}
}

const state = load();

function save() {
	// Ohne Häkchen nur für diese Sitzung; mit Häkchen dauerhaft auf dem Gerät (Konzept §5).
	try {
		const data = JSON.stringify( state );
		if ( state.remember && cfg.remember ) {
			window.localStorage.setItem( KEY, data );
			window.sessionStorage.removeItem( KEY );
		} else {
			window.sessionStorage.setItem( KEY, data );
			window.localStorage.removeItem( KEY );
		}
	} catch {
		// Speicher gesperrt: Die Hilfen gelten nur für diese Seite.
	}
}

function forget() {
	try {
		window.localStorage.removeItem( KEY );
		window.sessionStorage.removeItem( KEY );
	} catch {}
}

function attr( name, value ) {
	if ( value ) {
		html.setAttribute( `data-vw-${ name }`, value );
	} else {
		html.removeAttribute( `data-vw-${ name }` );
	}
}

let guide = null;
function apply() {
	attr( 'text', state.text !== 100 ? String( state.text ) : '' );
	attr( 'contrast', state.contrast );
	attr( 'read', state.read.join( ' ' ) );
	attr( 'links', state.links.join( ' ' ) );
	attr( 'motion', state.motion ? 'aus' : '' );
	attr( 'guide', state.guide ? 'linie' : '' );
	if ( state.contrast && ! document.getElementById( 'vwt-contrast' ) ) {
		const link = document.createElement( 'link' );
		link.rel = 'stylesheet';
		link.href = '../toolbar/contrast.css';
		link.id = 'vwt-contrast';
		document.head.appendChild( link );
	}
	document.dispatchEvent(
		new CustomEvent( 'wir-mittendrin:motion', {
			detail: { allowed: ! state.motion },
		} )
	);
	document
		.querySelectorAll( 'video[autoplay]' )
		.forEach( ( v ) => ( state.motion ? v.pause() : null ) );
	if ( state.guide && ! guide ) {
		import( './guide.js' ).then( ( m ) => {
			guide = m;
			guide.start();
		} );
	} else if ( guide ) {
		guide[ state.guide ? 'start' : 'stop' ]();
	}
}

/* -------------------------------------------------------------- Bausteine */

function h( tag, props = {}, ...children ) {
	const el = document.createElement( tag );
	for ( const [ key, value ] of Object.entries( props ) ) {
		if ( key === 'class' ) {
			el.className = value;
		} else if ( key.startsWith( 'on' ) ) {
			el.addEventListener( key.slice( 2 ).toLowerCase(), value );
		} else if ( value === true ) {
			el.setAttribute( key, '' );
		} else if ( value !== false && value !== null && value !== undefined ) {
			el.setAttribute( key, value );
		}
	}
	for ( const child of children.flat() ) {
		if ( child !== null && child !== undefined && child !== false ) {
			el.append( child );
		}
	}
	return el;
}

const ICONS = {
	person: '<circle cx="12" cy="4" r="2"/><path d="M4 8h16M12 8v6m0 0-3 7m3-7 3 7"/>',
	plus: '<path d="M12 5v14M5 12h14"/>',
	minus: '<path d="M5 12h14"/>',
	contrast:
		'<circle cx="12" cy="12" r="8"/><path d="M12 4a8 8 0 0 1 0 16z" fill="currentColor"/>',
	speak: '<path d="M4 9v6h4l5 4V5L8 9z"/><path d="M16 9a4 4 0 0 1 0 6M18.5 6.5a8 8 0 0 1 0 11"/>',
	close: '<path d="M6 6l12 12M18 6 6 18"/>',
	reset: '<path d="M4 12a8 8 0 1 0 2.3-5.6M4 4v4h4"/>',
};

function icon( name ) {
	const span = h( 'span', { class: 'vwt-icon', 'aria-hidden': 'true' } );
	span.innerHTML = `<svg viewBox="0 0 24 24" width="24" height="24" focusable="false">${ ICONS[ name ] }</svg>`;
	return span;
}

const live = h( 'div', {
	class: 'vwt-sr',
	'aria-live': 'polite',
	role: 'status',
} );
function say( text ) {
	live.textContent = '';
	window.setTimeout( () => ( live.textContent = text ), 50 );
}

function toggle( label, pressed, onChange ) {
	const button = h(
		'button',
		{
			type: 'button',
			class: 'vwt-switch',
			'aria-pressed': String( pressed ),
		},
		h( 'span', { class: 'vwt-switch__track', 'aria-hidden': 'true' } ),
		h( 'span', { class: 'vwt-switch__label' }, label )
	);
	button.addEventListener( 'click', () => {
		const next = button.getAttribute( 'aria-pressed' ) !== 'true';
		button.setAttribute( 'aria-pressed', String( next ) );
		onChange( next );
		say( `${ label }: ${ next ? 'an' : 'aus' }` );
	} );
	return button;
}

function group( title, ...children ) {
	return h(
		'fieldset',
		{ class: 'vwt-group' },
		h( 'legend', { class: 'vwt-group__title' }, title ),
		...children
	);
}

/* --------------------------------------------------------------- Bedienfeld */

const controls = new Set(); // Funktionen zum Auffrischen nach „Zurücksetzen“.

function fontControls( compact = false ) {
	const value = h( 'output', { class: 'vwt-font__value' } );
	const smaller = h(
		'button',
		{ type: 'button', class: 'vwt-button' },
		icon( 'minus' ),
		h( 'span', { class: compact ? 'vwt-sr' : '' }, 'Schrift kleiner' )
	);
	const bigger = h(
		'button',
		{ type: 'button', class: 'vwt-button' },
		icon( 'plus' ),
		h( 'span', { class: compact ? 'vwt-sr' : '' }, 'Schrift größer' )
	);
	const refresh = () => {
		value.textContent = `${ state.text } %`;
		smaller.setAttribute( 'aria-disabled', String( state.text <= 100 ) );
		bigger.setAttribute( 'aria-disabled', String( state.text >= 200 ) );
	};
	const step = ( dir ) => {
		const i = STEPS.indexOf( state.text ) + dir;
		if ( i < 0 || i >= STEPS.length ) {
			say(
				dir > 0
					? 'Die Schrift ist schon am größten.'
					: 'Die Schrift ist schon in normaler Größe.'
			);
			return;
		}
		state.text = STEPS[ i ];
		apply();
		save();
		controls.forEach( ( fn ) => fn() );
		say( `Schrift ${ state.text } %` );
	};
	smaller.addEventListener( 'click', () => step( -1 ) );
	bigger.addEventListener( 'click', () => step( 1 ) );
	controls.add( refresh );
	refresh();
	return h(
		'div',
		{ class: 'vwt-font', role: 'group', 'aria-label': 'Schriftgröße' },
		smaller,
		value,
		bigger
	);
}

function contrastGroup() {
	const modes = [
		[ '', 'Standard (Design)' ],
		[ 'hell', 'Hoher Kontrast hell' ],
		[ 'dunkel', 'Hoher Kontrast dunkel' ],
		...( cfg.yellow ? [ [ 'gelb', 'Gelb auf Schwarz' ] ] : [] ),
	];
	const inputs = modes.map( ( [ value, label ] ) => {
		const input = h( 'input', {
			type: 'radio',
			name: 'vwt-contrast',
			value,
			class: 'vwt-radio__input',
		} );
		input.addEventListener( 'change', () => {
			state.contrast = value;
			apply();
			save();
			controls.forEach( ( fn ) => fn() );
			say( `Kontrast: ${ label }` );
		} );
		return h(
			'label',
			{ class: 'vwt-radio' },
			input,
			h( 'span', {}, label )
		);
	} );
	controls.add( () =>
		inputs.forEach( ( l ) => {
			const input = l.querySelector( 'input' );
			input.checked = input.value === state.contrast;
		} )
	);
	const forced = window.matchMedia( '(forced-colors: active)' ).matches;
	return group(
		'Kontrast',
		forced
			? h(
					'p',
					{ class: 'vwt-note' },
					'Dein Gerät bestimmt gerade die Farben (Kontrastdesign). Die Kontrastmodi sind deshalb ausgeblendet.'
				)
			: h( 'div', { class: 'vwt-radios' }, inputs )
	);
}

function listToggle( key, item, label ) {
	const button = toggle( label, state[ key ].includes( item ), ( on ) => {
		state[ key ] = on
			? [ ...state[ key ].filter( ( x ) => x !== item ), item ]
			: state[ key ].filter( ( x ) => x !== item );
		apply();
		save();
	} );
	controls.add( () =>
		button.setAttribute(
			'aria-pressed',
			String( state[ key ].includes( item ) )
		)
	);
	return button;
}

function readingGroup() {
	return group(
		'Lesen',
		h(
			'div',
			{ class: 'vwt-switches' },
			listToggle( 'read', 'zeilen', 'Mehr Zeilenabstand' ),
			listToggle( 'read', 'buchstaben', 'Mehr Buchstabenabstand' ),
			listToggle( 'read', 'woerter', 'Mehr Wortabstand' ),
			has( 'links' ) &&
				listToggle( 'links', 'hervorheben', 'Links hervorheben' ),
			has( 'links' ) &&
				listToggle( 'links', 'unterstreichen', 'Links unterstreichen' ),
			has( 'guide' ) && guideToggle()
		)
	);
}

function guideToggle() {
	const button = toggle( 'Leselinie', state.guide, ( on ) => {
		state.guide = on;
		apply();
		save();
	} );
	controls.add( () =>
		button.setAttribute( 'aria-pressed', String( state.guide ) )
	);
	return button;
}

function motionGroup() {
	const system = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;
	const button = toggle(
		'Animationen und automatische Slideshows aus',
		state.motion || system,
		( on ) => {
			state.motion = on;
			apply();
			save();
		}
	);
	if ( system ) {
		button.setAttribute( 'aria-disabled', 'true' );
	}
	controls.add( () =>
		button.setAttribute( 'aria-pressed', String( state.motion || system ) )
	);
	return group(
		'Bewegung',
		button,
		system &&
			h(
				'p',
				{ class: 'vwt-note' },
				'An – so ist es auf deinem Gerät eingestellt.'
			)
	);
}

function speechGroup() {
	const status = h( 'p', { class: 'vwt-note', role: 'status' } );
	const body = h( 'div', { class: 'vwt-speech' } );
	const slot = h( 'div', { class: 'vwt-speech__slot' } );
	const start = h(
		'button',
		{ type: 'button', class: 'vwt-button vwt-button--primary' },
		icon( 'speak' ),
		h( 'span', {}, 'Seite vorlesen' )
	);
	slot.append( start );
	let speech = null;
	start.addEventListener( 'click', async () => {
		if ( ! speech ) {
			const m = await import( './speech.js' );
			speech = m.createSpeech( {
				rate: state.rate,
				voice: state.voice,
				online: cfg.speechOnline,
				onStatus: ( text ) => ( status.textContent = text ),
				onReady: ( ui ) => slot.replaceChildren( ui ),
				onSettings: ( rate, voice ) => {
					state.rate = rate;
					state.voice = voice;
					save();
				},
			} );
		}
		speech.start();
	} );
	body.append( slot, status );
	return group( 'Vorlesen', body );
}

function languageGroup() {
	const lang = cfg.language;
	const links = [
		lang.easy &&
			h(
				'a',
				{ href: lang.easy, class: 'vwt-link' },
				'Diese Seite in Leichter Sprache'
			),
		! lang.easy &&
			lang.siteEasy &&
			h(
				'a',
				{ href: lang.siteEasy, class: 'vwt-link' },
				'Informationen in Leichter Sprache'
			),
		lang.simple &&
			h(
				'a',
				{ href: lang.simple, class: 'vwt-link' },
				'Diese Seite in Einfacher Sprache'
			),
		! lang.simple &&
			lang.siteSimple &&
			h(
				'a',
				{ href: lang.siteSimple, class: 'vwt-link' },
				'Informationen in Einfacher Sprache'
			),
		lang.original &&
			h(
				'a',
				{ href: lang.original, class: 'vwt-link' },
				'Zur ausführlichen Fassung'
			),
	].filter( Boolean );
	return links.length
		? group( 'Sprache', h( 'div', { class: 'vwt-links' }, links ) )
		: null;
}

function footer() {
	const remember =
		cfg.remember &&
		h(
			'label',
			{ class: 'vwt-check' },
			h( 'input', {
				type: 'checkbox',
				checked: state.remember,
				onChange: ( e ) => {
					state.remember = e.target.checked;
					save();
					say(
						state.remember
							? 'Deine Einstellungen werden auf diesem Gerät gemerkt.'
							: 'Deine Einstellungen gelten nur, bis du das Fenster schließt.'
					);
				},
			} ),
			h(
				'span',
				{},
				'Einstellungen auf diesem Gerät merken',
				h(
					'small',
					{},
					'Nur in deinem Browser gespeichert, nicht an uns übertragen.'
				)
			)
		);
	const reset = h(
		'button',
		{ type: 'button', class: 'vwt-button vwt-button--reset' },
		icon( 'reset' ),
		h( 'span', {}, 'Alle Einstellungen zurücksetzen' )
	);
	reset.addEventListener( 'click', () => {
		Object.assign( state, fresh() );
		forget();
		apply();
		controls.forEach( ( fn ) => fn() );
		document
			.querySelectorAll( '.vwt-check input' )
			.forEach( ( input ) => ( input.checked = false ) );
		say( 'Alle Einstellungen zurückgesetzt.' );
	} );
	return h(
		'div',
		{ class: 'vwt-footer' },
		remember,
		reset,
		h(
			'p',
			{ class: 'vwt-hint' },
			'Diese Hilfen ändern nur die Darstellung. Sie ersetzen keinen Screenreader.'
		)
	);
}

function panel( id, onClose ) {
	const close = h(
		'button',
		{ type: 'button', class: 'vwt-close' },
		icon( 'close' ),
		h( 'span', { class: 'vwt-sr' }, 'Bedienungshilfen schließen' )
	);
	close.addEventListener( 'click', onClose );
	return h(
		'div',
		{
			class: 'vwt-panel',
			id,
			role: 'region',
			'aria-labelledby': `${ id }-title`,
			hidden: true,
		},
		h(
			'div',
			{ class: 'vwt-panel__head' },
			h(
				'h2',
				{ class: 'vwt-panel__title', id: `${ id }-title` },
				'Bedienungshilfen'
			),
			close
		),
		h(
			'div',
			{ class: 'vwt-panel__body' },
			has( 'text' ) && group( 'Schrift', fontControls() ),
			has( 'contrast' ) && contrastGroup(),
			has( 'spacing' ) && readingGroup(),
			has( 'motion' ) && motionGroup(),
			has( 'speech' ) && speechGroup(),
			has( 'language' ) && languageGroup()
		),
		footer()
	);
}

/* ---------------------------------------------------------------- Varianten */

let root = null;
const mobileQuery = window.matchMedia( '(max-width: 599px)' );

function opener( label, id, extraClass = '' ) {
	return h(
		'button',
		{
			type: 'button',
			class: `vwt-opener ${ extraClass }`,
			'aria-expanded': 'false',
			'aria-controls': id,
		},
		cfg.labels === 'symbol-text' && icon( 'person' ),
		h( 'span', { class: 'vwt-opener__label' }, label )
	);
}

function wire( button, box ) {
	const set = ( open ) => {
		button.setAttribute( 'aria-expanded', String( open ) );
		box.hidden = ! open;
		root.classList.toggle( 'is-open', open );
		if ( open ) {
			box.querySelector( 'button, input, a' )?.focus();
		}
	};
	button.addEventListener( 'click', () =>
		set( button.getAttribute( 'aria-expanded' ) !== 'true' )
	);
	box.querySelector( '.vwt-close' ).addEventListener( 'click', () => {
		set( false );
		button.focus();
	} );
	root.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' && ! box.hidden ) {
			e.preventDefault();
			set( false );
			button.focus();
		}
	} );
}

function mount() {
	controls.clear();
	root?.remove();
	document
		.querySelectorAll( '.vwt-nav-item' )
		.forEach( ( el ) => el.remove() );
	const mobile = mobileQuery.matches;
	const variant = mobile ? `mobil-${ cfg.mobile }` : cfg.variant;
	const id = 'vwt-panel';
	root = h( 'div', {
		class: [
			'vwt',
			`vwt--${ variant }`,
			`vwt--${ cfg.position }`,
			`vwt--size-${ cfg.size }`,
			`vwt--spacing-${ cfg.spacing }`,
			cfg.scroll === 'mitlaufend' ? 'vwt--sticky' : '',
		].join( ' ' ),
		'data-variant': variant,
	} );
	for ( const [ key, value ] of Object.entries( cfg.colors ) ) {
		if ( value && /^[0-9a-f]{3,8}$/i.test( value ) ) {
			root.style.setProperty( `--vwt-${ key }`, `#${ value }` );
		}
	}
	const box = panel( id, () => {} );
	const site = document.querySelector( '.wp-site-blocks' ) || document.body;
	const header = site.querySelector( 'header' );

	if ( variant === 'leiste' ) {
		const button = opener( 'Alle Hilfen', id, 'vwt-opener--more' );
		const contrastQuick = toggle(
			'Hoher Kontrast',
			!! state.contrast,
			( on ) => {
				state.contrast = on ? 'hell' : '';
				apply();
				save();
				controls.forEach( ( fn ) => fn() );
			}
		);
		controls.add( () =>
			contrastQuick.setAttribute(
				'aria-pressed',
				String( !! state.contrast )
			)
		);
		const quickSpeech =
			has( 'speech' ) &&
			h(
				'button',
				{ type: 'button', class: 'vwt-button' },
				icon( 'speak' ),
				h( 'span', {}, 'Vorlesen' )
			);
		const bar = h(
			'div',
			{
				class: 'vwt-bar',
				role: 'region',
				'aria-label': 'Bedienungshilfen',
			},
			h(
				'div',
				{ class: 'vwt-bar__inner' },
				h(
					'span',
					{ class: 'vwt-bar__title', 'aria-hidden': 'true' },
					icon( 'person' ),
					'Bedienungshilfen'
				),
				has( 'text' ) && fontControls( true ),
				has( 'contrast' ) && contrastQuick,
				quickSpeech,
				...quickLanguage(),
				button
			),
			box
		);
		root.append( bar, live );
		site.prepend( root );
		wire( button, box );
		if ( quickSpeech ) {
			quickSpeech.addEventListener( 'click', () => {
				if ( button.getAttribute( 'aria-expanded' ) !== 'true' ) {
					button.click();
				}
				box.querySelector(
					'.vwt-speech__slot .vwt-button--primary'
				)?.click();
			} );
		}
	} else if ( variant === 'navigation' ) {
		const button = opener( 'Bedienungshilfen', id, 'vwt-opener--nav' );
		const slot =
			header?.querySelector( '.vw-header-actions, .vw-header-end' ) ||
			header?.querySelector( '.alignwide' );
		const item = h( 'div', { class: 'vwt-nav-item' }, button );
		const headerButton = slot?.querySelector( '.vw-header-button' );
		if ( headerButton ) {
			headerButton.before( item );
		} else {
			slot?.append( item );
		}
		root.append( box, live );
		( header?.closest( 'header' ) || header || site ).after( root );
		wire( button, box );
	} else if ( variant === 'mobil-menue' ) {
		const button = opener( 'Bedienungshilfen', id, 'vwt-opener--menu' );
		const content = document.querySelector(
			'.wp-block-navigation__responsive-container-content'
		);
		root.append( button, box, live );
		( content || site ).append( root );
		wire( button, box );
	} else {
		// seitlich, symbol, mobil-symbol
		const label =
			variant === 'mobil-symbol' ? 'Hilfen' : 'Bedienungshilfen';
		const button = opener( label, id, 'vwt-opener--float' );
		root.append( button, box, live );
		document.body.append( root );
		wire( button, box );
	}
	controls.forEach( ( fn ) => fn() );
}

function quickLanguage() {
	const lang = cfg.language;
	if ( ! has( 'language' ) ) {
		return [];
	}
	const link = lang.easy
		? [ lang.easy, 'Leichte Sprache' ]
		: lang.original && [ lang.original, 'Ausführliche Fassung' ];
	return link
		? [
				h(
					'a',
					{ href: link[ 0 ], class: 'vwt-link vwt-link--quick' },
					link[ 1 ]
				),
			]
		: [];
}

/* ------------------------------------------------------------------- Start */

apply();
mount();
mobileQuery.addEventListener( 'change', mount );
// Links zwischen den Entwurfsseiten behalten die Einstellungen des Administrators.
document.querySelectorAll( 'a[href$=".html"]' ).forEach( ( a ) => {
	if ( window.location.search && ! a.href.includes( '?' ) ) {
		a.href += window.location.search;
	}
} );
window.addEventListener( 'pagehide', () => window.speechSynthesis?.cancel() );
