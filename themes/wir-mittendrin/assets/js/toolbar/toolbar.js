/**
 * Barrierefreiheits-Werkzeugleiste für Besucher (Ergänzung W, ADR-035, Konzept
 * docs/konzepte/werkzeugleiste.md). Das Markup kommt vom Server (verborgen); dieses Modul
 * zeigt es, verbindet die Bedienelemente und merkt sich die Wahl nur im Browser.
 * Vorlesen und Leseführung werden erst bei Nutzung nachgeladen (§14).
 */

import { format, fresh, load, save, forget } from './state.js';

const DATA_ID = 'wp-script-module-data-wir-mittendrin/toolbar';
const STEPS = [ 100, 125, 150, 175, 200 ];
const MOBILE = window.matchMedia( '(max-width: 599px)' );
const html = document.documentElement;

function readConfig() {
	try {
		return JSON.parse(
			document.getElementById( DATA_ID )?.textContent || '{}'
		);
	} catch {
		return {};
	}
}

const cfg = readConfig();
const t = cfg.t || {};
const root = document.getElementById( 'vwt' );

function browserStorage() {
	try {
		return { local: window.localStorage, session: window.sessionStorage };
	} catch {
		const none = {
			getItem: () => null,
			setItem: () => {
				throw new Error( 'blocked' );
			},
			removeItem: () => {},
		};
		return { local: none, session: none };
	}
}

/* -------------------------------------------------------------- Darstellung */

function attr( name, value ) {
	if ( value ) {
		html.setAttribute( `data-vw-${ name }`, value );
	} else {
		html.removeAttribute( `data-vw-${ name }` );
	}
}

let guide = null;

function applyState( state ) {
	attr( 'text', state.text !== 100 ? String( state.text ) : '' );
	attr( 'contrast', state.contrast );
	attr( 'read', state.read.join( ' ' ) );
	attr( 'links', state.links.join( ' ' ) );
	attr( 'motion', state.motion ? 'aus' : '' );
	attr( 'guide', state.guide ? 'linie' : '' );
	if ( state.contrast && ! document.getElementById( 'vwt-contrast' ) ) {
		const link = document.createElement( 'link' );
		link.rel = 'stylesheet';
		link.href = cfg.urls?.contrast || '';
		link.id = 'vwt-contrast';
		document.head.appendChild( link );
	}
	// Slider des Plugins und andere Bewegung hören darauf (Konzept §9).
	document.dispatchEvent(
		new CustomEvent( 'wir-mittendrin:motion', {
			detail: { allowed: ! state.motion },
		} )
	);
	if ( state.motion ) {
		document
			.querySelectorAll( 'video[autoplay]' )
			.forEach( ( v ) => v.pause() );
	}
	if ( state.guide && ! guide && cfg.urls?.guide ) {
		import( cfg.urls.guide ).then( ( m ) => {
			guide = m;
			if ( state.guide ) {
				guide.start();
			}
		} );
	} else if ( guide ) {
		guide[ state.guide ? 'start' : 'stop' ]();
	}
}

/* -------------------------------------------------------------------- Start */

function init() {
	if ( ! root ) {
		return;
	}
	const storage = browserStorage();
	const key = cfg.key || 'wir-mittendrin-bedienungshilfen';
	const state = load( key, storage );
	const persist = () => save( key, state, !! cfg.remember, storage );
	const panel = root.querySelector( '.vwt-panel' );
	const live = root.querySelector( '[data-vwt-live]' );
	const refreshers = new Set();
	let speech = null;
	const refresh = () => refreshers.forEach( ( fn ) => fn() );
	const change = ( fn, message ) => {
		fn();
		applyState( state );
		persist();
		refresh();
		if ( message ) {
			say( message );
		}
	};

	function say( text ) {
		live.textContent = '';
		window.setTimeout( () => ( live.textContent = text ), 50 );
	}

	/* Schrift */
	root.querySelectorAll( '[data-vwt-text]' ).forEach( ( button ) => {
		const dir = Number( button.dataset.vwtText );
		button.addEventListener( 'click', () => {
			const i = STEPS.indexOf( state.text ) + dir;
			if ( i < 0 || i >= STEPS.length ) {
				say( dir > 0 ? t.textMax : t.textMin );
				return;
			}
			change(
				() => ( state.text = STEPS[ i ] ),
				format( t.textNow, String( STEPS[ i ] ) )
			);
		} );
		refreshers.add( () =>
			button.setAttribute(
				'aria-disabled',
				String( dir > 0 ? state.text >= 200 : state.text <= 100 )
			)
		);
	} );
	root.querySelectorAll( '[data-vwt-text-value]' ).forEach( ( out ) =>
		refreshers.add( () => ( out.textContent = `${ state.text } %` ) )
	);

	/* Kontrast */
	const radios = [ ...root.querySelectorAll( 'input[name="vwt-contrast"]' ) ];
	radios.forEach( ( input ) => {
		input.addEventListener( 'change', () =>
			change(
				() => ( state.contrast = input.value ),
				format(
					t.contrastNow,
					input.closest( 'label' )?.textContent.trim() || ''
				)
			)
		);
	} );
	refreshers.add( () =>
		radios.forEach(
			( input ) => ( input.checked = input.value === state.contrast )
		)
	);
	if ( window.matchMedia( '(forced-colors: active)' ).matches ) {
		root.querySelector( '[data-vwt-contrast]' )?.setAttribute(
			'hidden',
			''
		);
		root.querySelector( '[data-vwt-forced]' )?.removeAttribute( 'hidden' );
		root.querySelector( '[data-vwt-toggle="contrast-quick"]' )?.remove();
	}

	/* Schalter */
	const system = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	root.querySelectorAll( '[data-vwt-toggle]' ).forEach( ( button ) => {
		const [ group, item ] = button.dataset.vwtToggle.split( ':' );
		const label =
			button.querySelector( '.vwt-switch__label' )?.textContent || '';
		const fixed = button.hasAttribute( 'data-vwt-fixed' );
		const isOn = () => {
			if ( fixed ) {
				return true;
			}
			if ( group === 'contrast-quick' ) {
				return !! state.contrast;
			}
			if ( group === 'motion' ) {
				return state.motion || system.matches;
			}
			if ( group === 'guide' ) {
				return state.guide;
			}
			return state[ group ].includes( item );
		};
		refreshers.add( () =>
			button.setAttribute( 'aria-pressed', String( isOn() ) )
		);
		if ( group === 'motion' && system.matches ) {
			button.setAttribute( 'aria-disabled', 'true' );
			root.querySelector( '[data-vwt-system-motion]' )?.removeAttribute(
				'hidden'
			);
		}
		button.addEventListener( 'click', () => {
			if ( button.getAttribute( 'aria-disabled' ) === 'true' ) {
				return;
			}
			const next = ! isOn();
			change(
				() => {
					if ( group === 'contrast-quick' ) {
						state.contrast = next ? 'hell' : '';
					} else if ( group === 'motion' ) {
						state.motion = next;
					} else if ( group === 'guide' ) {
						state.guide = next;
					} else {
						state[ group ] = state[ group ].filter(
							( x ) => x !== item
						);
						if ( next ) {
							state[ group ].push( item );
						}
					}
				},
				format( t.toggled, label, next ? t.on : t.off )
			);
		} );
	} );

	/* Speichern und Zurücksetzen */
	const remember = root.querySelector( '[data-vwt-remember]' );
	remember?.addEventListener( 'change', () => {
		state.remember = remember.checked;
		persist();
		say( state.remember ? t.remembered : t.session );
	} );
	refreshers.add( () => {
		if ( remember ) {
			remember.checked = !! state.remember;
		}
	} );
	root.querySelector( '[data-vwt-reset]' )?.addEventListener( 'click', () => {
		speech?.stop();
		Object.assign( state, fresh() );
		forget( key, storage );
		applyState( state );
		refresh();
		say( t.reset );
	} );

	/* Vorlesen (Modul erst beim ersten Start) */
	const slot = root.querySelector( '[data-vwt-speech-slot]' );
	const status = root.querySelector( '[data-vwt-speech-status]' );
	// Schnellschaltfläche der Leiste (Änderung W-1) mit Hinweiszeile; beide zeigen denselben
	// Status wie das Bedienfeld, es gibt nur eine Vorlesefunktion.
	const quick = root.querySelector( '[data-vwt-speech-quick]' );
	const hint = root.querySelector( '[data-vwt-speech-hint]' );
	const showHint = ( text ) => {
		if ( hint ) {
			hint.textContent = text;
			hint.hidden = ! text;
		}
	};
	const ensureSpeech = async () => {
		if ( ! speech ) {
			const m = await import( cfg.urls.speech );
			speech = m.createSpeech( {
				rate: state.rate,
				voice: state.voice,
				online: !! cfg.speechOnline,
				t,
				onStatus: ( text, kind ) => {
					status.textContent = text;
					// Bedienfeld zu: Meldung über die Live-Region, Hinweise sichtbar in der Leiste.
					if ( panel.hidden ) {
						say( text );
						if ( kind === 'warn' ) {
							showHint( text );
						}
					}
				},
				onReady: ( ui ) => slot.replaceChildren( ui ),
				onSettings: ( rate, voice ) => {
					state.rate = rate;
					state.voice = voice;
					persist();
				},
				onChange: ( now ) => {
					quick?.setAttribute( 'data-state', now );
					// Hervorhebung während der Wiedergabe wie eine Hauptschaltfläche.
					quick?.classList.toggle(
						'vwt-button--primary',
						now === 'playing'
					);
					quick
						?.querySelectorAll( '[data-for]' )
						.forEach( ( el ) =>
							el.toggleAttribute(
								'data-on',
								el.dataset.for === now
							)
						);
					if ( now === 'playing' ) {
						showHint( '' );
					}
				},
			} );
		}
		return speech;
	};
	root.querySelector( '[data-vwt-speech-start]' )?.addEventListener(
		'click',
		async () => ( await ensureSpeech() ).start()
	);
	// Kein Öffnen des Bedienfelds, kein Fokuswechsel: starten, anhalten, fortsetzen.
	quick?.addEventListener( 'click', async () => {
		showHint( '' );
		( await ensureSpeech() ).toggle();
	} );

	/* Aufklappen (Disclosure, §6.2): Escape schließt, Fokus zurück. */
	const openers = [ ...document.querySelectorAll( '[data-vwt-open]' ) ];
	let current = null;
	const setOpen = ( open, button = current ) => {
		openers.forEach( ( b ) =>
			b.setAttribute( 'aria-expanded', String( open && b === button ) )
		);
		panel.hidden = ! open;
		root.classList.toggle( 'is-open', open );
		current = open ? button : null;
		if ( open ) {
			panel.querySelector( 'button, input, a, select' )?.focus();
		}
	};
	openers.forEach( ( button ) => {
		button.hidden = false;
		button.addEventListener( 'click', () =>
			setOpen( button.getAttribute( 'aria-expanded' ) !== 'true', button )
		);
	} );
	const closeAndReturn = () => {
		const back = current;
		setOpen( false );
		back?.focus();
	};
	root.querySelector( '[data-vwt-close]' )?.addEventListener(
		'click',
		closeAndReturn
	);
	panel.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' ) {
			e.preventDefault();
			e.stopPropagation();
			closeAndReturn();
		}
	} );

	/* Smartphone: Eintrag im mobilen Menü oder Schaltfläche am Rand (§6.1). */
	const home = panel.parentElement;
	const entry = root.querySelector( '.vwt-menu-entry' );
	const menu = document.querySelector(
		'.vw-site-header .wp-block-navigation__responsive-container-content'
	);
	const place = () => {
		const mobile = MOBILE.matches;
		const inMenu = mobile && cfg.mobile === 'menue' && !! menu;
		root.classList.toggle( 'vwt--mobil-symbol', mobile && ! inMenu );
		root.classList.toggle( 'vwt--mobil-menue', inMenu );
		root.classList.toggle( 'vwt--desktop', ! mobile );
		if ( inMenu ) {
			menu.append( entry );
			entry.append( panel );
		} else {
			root.prepend( entry );
			home.append( panel );
		}
		if ( current && current.offsetParent === null ) {
			setOpen( false );
		}
	};
	MOBILE.addEventListener( 'change', place );
	place();

	window.addEventListener( 'pagehide', () => speech?.stop() );
	applyState( state );
	refresh();
	root.hidden = false;
}

init();
