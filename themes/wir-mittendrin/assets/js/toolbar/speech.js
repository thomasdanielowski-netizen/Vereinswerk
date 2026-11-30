import { format } from './state.js';

/**
 * Vorlesen der Werkzeugleiste (Konzept §10). Wird erst beim ersten Vorlesen
 * geladen. Nur Stimmen, die der Browser als lokal meldet (localService); Online-Stimmen nur,
 * wenn der Administrator sie erlaubt und der Besucher zustimmt (Teil-Freigabe 15).
 * Texte kommen übersetzt vom Server (`t`).
 */

const SKIP =
	'nav, header, footer, aside, [aria-hidden="true"], [hidden], script, style, noscript, form, button, .vwt, .skip-link, .screen-reader-text';
const BLOCKS =
	'h1, h2, h3, h4, h5, h6, p, li, blockquote, figcaption, td, th, dt, dd';

/**
 * Lesbare Absätze aus dem Hauptinhalt, in Lesereihenfolge.
 *
 * @param {Element} main  Hauptbereich der Seite.
 * @param {string}  image Text für Bilder mit %s für den Alternativtext.
 * @return {Array<{el: Element, text: string, lang: string}>} Absätze.
 */
export function paragraphs( main, image = 'Image: %s' ) {
	const out = [];
	for ( const el of main.querySelectorAll( `${ BLOCKS }, img[alt]` ) ) {
		if ( el.closest( SKIP ) ) {
			continue;
		}
		// Verschachtelte Blöcke (z. B. p in li) nur einmal lesen.
		if ( el.parentElement?.closest( BLOCKS ) ) {
			continue;
		}
		const style = window.getComputedStyle( el );
		if ( style.display === 'none' || style.visibility === 'hidden' ) {
			continue;
		}
		const text =
			el.tagName === 'IMG'
				? el.alt.trim() && format( image, el.alt.trim() )
				: el.textContent.replace( /\s+/g, ' ' ).trim();
		if ( text ) {
			out.push( {
				el,
				text,
				lang:
					el.closest( '[lang]' )?.lang ||
					document.documentElement.lang,
			} );
		}
	}
	return out;
}

/**
 * Teilt lange Absätze an Satzgrenzen (manche Browser brechen lange Ausgaben ab).
 *
 * @param {string} text Absatz.
 * @return {string[]} Teile mit höchstens etwa 220 Zeichen.
 */
export function chunks( text ) {
	const sentences = text.match( /[^.!?]+[.!?]*\s*/g ) || [ text ];
	const out = [];
	let current = '';
	for ( const s of sentences ) {
		if ( ( current + s ).length > 220 && current ) {
			out.push( current.trim() );
			current = '';
		}
		current += s;
	}
	if ( current.trim() ) {
		out.push( current.trim() );
	}
	return out;
}

/**
 * Passende Stimmen: Sprache der Seite; lokal, oder online nur wenn erlaubt.
 *
 * @param {SpeechSynthesisVoice[]} voices Stimmen des Browsers.
 * @param {string}                 lang   Sprache der Seite, z. B. „de-DE“.
 * @param {boolean}                online Online-Stimmen zulassen.
 * @return {{local: SpeechSynthesisVoice[], online: SpeechSynthesisVoice[]}} Auswahl.
 */
export function pickVoices( voices, lang, online ) {
	const base = ( lang || 'de' ).slice( 0, 2 ).toLowerCase();
	const match = voices.filter( ( v ) =>
		v.lang.toLowerCase().startsWith( base )
	);
	return {
		local: match.filter( ( v ) => v.localService ),
		online: online ? match.filter( ( v ) => ! v.localService ) : [],
	};
}

const h = ( tag, props = {}, ...children ) => {
	const el = document.createElement( tag );
	Object.entries( props ).forEach( ( [ k, v ] ) =>
		k === 'class' ? ( el.className = v ) : el.setAttribute( k, v )
	);
	el.append( ...children.filter( Boolean ) );
	return el;
};

export function createSpeech( {
	rate,
	voice,
	online,
	t,
	onStatus,
	onReady,
	onSettings,
	onChange = () => {},
} ) {
	const synth = window.speechSynthesis;
	const main = document.querySelector( 'main' ) || document.body;
	let list = [];
	let index = 0;
	let parts = [];
	let part = 0;
	// Ein zentraler Wiedergabestatus für das Bedienfeld und die Schnellschaltfläche der Leiste:
	// idle (nichts läuft), playing, paused. Eigener Merker statt synth.paused, weil manche
	// Browser diesen Wert unzuverlässig melden.
	let playing = false;
	let paused = false;
	// Läuft gerade eine Äußerung? Und welcher „Durchgang“ (nach cancel() veraltete Ereignisse
	// werden ignoriert).
	let pending = false;
	let gen = 0;
	let focusUi = true;
	let waiting = false;
	let chosen = null;
	let onlineOk = false;
	let ui = null;

	const status = () => {
		if ( ! playing ) {
			return 'idle';
		}
		return paused ? 'paused' : 'playing';
	};

	const mark = ( on ) => {
		main.querySelectorAll( '.vwt-reading' ).forEach( ( el ) =>
			el.classList.remove( 'vwt-reading' )
		);
		if ( on && list[ index ] ) {
			list[ index ].el.classList.add( 'vwt-reading' );
			const reduce =
				document.documentElement.dataset.vwMotion === 'aus' ||
				window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			list[ index ].el.scrollIntoView( {
				block: 'center',
				behavior: reduce ? 'auto' : 'smooth',
			} );
		}
	};

	const voices = () => {
		const all = synth ? synth.getVoices() : [];
		return pickVoices( all, document.documentElement.lang, online );
	};

	const speakPart = () => {
		if ( ! playing || paused ) {
			return;
		}
		if ( part >= parts.length ) {
			index++;
			if ( index >= list.length ) {
				stop();
				onStatus( t.done, 'info' );
				return;
			}
			parts = chunks( list[ index ].text );
			part = 0;
			mark( true );
		}
		const u = new window.SpeechSynthesisUtterance( parts[ part ] );
		u.lang = list[ index ].lang;
		u.rate = rate;
		if ( chosen ) {
			u.voice = chosen;
		}
		const mine = gen;
		u.onend = () => {
			if ( mine !== gen ) {
				return;
			}
			pending = false;
			part++;
			speakPart();
		};
		u.onerror = ( e ) => {
			if ( mine !== gen ) {
				return;
			}
			pending = false;
			if ( e.error !== 'interrupted' && e.error !== 'canceled' ) {
				// Fehler: zurück zum Ausgangszustand, Hinweis für beide Bedienelemente.
				playing = false;
				paused = false;
				mark( false );
				onStatus( t.aborted, 'warn' );
				render();
			}
		};
		pending = true;
		synth.speak( u );
	};

	const cancel = () => {
		gen++;
		pending = false;
		synth?.cancel();
	};

	// Springen hält den Zustand: läuft das Vorlesen, geht es am neuen Absatz weiter; ist es
	// angehalten, bleibt es angehalten, bis „Fortsetzen“ gewählt wird.
	const jump = ( to ) => {
		cancel();
		index = Math.max( 0, Math.min( list.length - 1, to ) );
		parts = chunks( list[ index ].text );
		part = 0;
		mark( true );
		speakPart();
	};

	function pause() {
		if ( status() !== 'playing' ) {
			return;
		}
		paused = true;
		synth.pause();
		onStatus( t.paused, 'info' );
		render();
	}

	function resume() {
		if ( status() !== 'paused' ) {
			return;
		}
		paused = false;
		synth.resume();
		// Nach einem Sprung während der Pause ist nichts mehr in der Warteschlange: an der
		// gemerkten Stelle neu beginnen.
		if ( ! pending ) {
			speakPart();
		}
		onStatus( t.reading, 'info' );
		render();
	}

	function stop() {
		playing = false;
		paused = false;
		cancel();
		synth?.resume?.();
		index = 0;
		parts = [];
		part = 0;
		mark( false );
		render();
	}

	const buttons = {};
	// Zeigt den Status im Bedienfeld und meldet ihn an die Leiste (onChange).
	function render() {
		const now = status();
		if ( ui ) {
			const labels = {
				idle: t.start,
				playing: t.pause,
				paused: t.resume,
			};
			buttons.play.querySelector( 'span' ).textContent = labels[ now ];
			buttons.play.setAttribute(
				'aria-pressed',
				String( now === 'playing' )
			);
		}
		onChange( now );
	}

	function buildUi() {
		const btn = ( label, fn ) => {
			const b = h(
				'button',
				{ type: 'button', class: 'vwt-button' },
				h( 'span', {}, label )
			);
			b.addEventListener( 'click', fn );
			return b;
		};
		buttons.play = btn( t.start, () => {
			if ( ! playing ) {
				begin();
			} else if ( paused ) {
				resume();
			} else {
				pause();
			}
		} );
		const stopBtn = btn( t.stop, () => {
			stop();
			onStatus( t.ended, 'info' );
		} );
		const prev = btn( t.prev, () => jump( index - 1 ) );
		const next = btn( t.next, () => jump( index + 1 ) );
		const speed = h( 'select', { class: 'vwt-select', id: 'vwt-rate' } );
		[ 0.75, 1, 1.25, 1.5 ].forEach( ( r ) => {
			const o = h(
				'option',
				{ value: String( r ) },
				format(
					t.rateValue,
					r.toLocaleString(
						document.documentElement.lang || undefined
					)
				)
			);
			o.selected = r === rate;
			speed.append( o );
		} );
		speed.addEventListener( 'change', () => {
			rate = Number( speed.value );
			onSettings( rate, chosen?.name || '' );
		} );
		const { local, online: remote } = voices();
		const pool = [ ...local, ...( onlineOk ? remote : [] ) ];
		let voiceField = null;
		if ( pool.length > 1 ) {
			const select = h( 'select', {
				class: 'vwt-select',
				id: 'vwt-voice',
			} );
			pool.forEach( ( v ) => {
				const o = h(
					'option',
					{ value: v.name },
					v.localService ? v.name : format( t.voiceOnline, v.name )
				);
				o.selected = v === chosen;
				select.append( o );
			} );
			select.addEventListener( 'change', () => {
				chosen = pool.find( ( v ) => v.name === select.value ) || null;
				onSettings( rate, chosen?.name || '' );
			} );
			voiceField = h(
				'label',
				{ class: 'vwt-field', for: 'vwt-voice' },
				t.voice,
				select
			);
		}
		ui = h(
			'div',
			{ class: 'vwt-speech__controls' },
			h( 'div', { class: 'vwt-row' }, buttons.play, stopBtn ),
			h( 'div', { class: 'vwt-row' }, prev, next ),
			h(
				'label',
				{ class: 'vwt-field', for: 'vwt-rate' },
				t.rate,
				speed
			),
			voiceField
		);
		onReady( ui );
		render();
		if ( focusUi ) {
			buttons.play.focus();
		}
	}

	function begin() {
		const selection = main.ownerDocument.defaultView
			.getSelection()
			?.toString()
			.trim();
		list = selection
			? [
					{
						el: main,
						text: selection,
						lang: document.documentElement.lang,
					},
				]
			: paragraphs( main, t.image );
		if ( ! list.length ) {
			onStatus( t.nothing, 'warn' );
			render();
			return;
		}
		index = 0;
		parts = chunks( list[ 0 ].text );
		part = 0;
		playing = true;
		paused = false;
		mark( ! selection );
		onStatus( t.reading, 'info' );
		speakPart();
		render();
	}

	function askOnline( remote ) {
		const yes = h(
			'button',
			{ type: 'button', class: 'vwt-button vwt-button--primary' },
			h( 'span', {}, t.askYes )
		);
		const no = h(
			'button',
			{ type: 'button', class: 'vwt-button' },
			h( 'span', {}, t.askNo )
		);
		const box = h(
			'div',
			{
				class: 'vwt-ask',
				role: 'group',
				'aria-labelledby': 'vwt-ask-text',
			},
			h(
				'p',
				{ id: 'vwt-ask-text' },
				format( t.askOnline, remote[ 0 ].name )
			),
			h( 'div', { class: 'vwt-row' }, yes, no )
		);
		yes.addEventListener( 'click', () => {
			onlineOk = true;
			chosen = remote[ 0 ];
			buildUi();
			begin();
			box.remove();
		} );
		no.addEventListener( 'click', () => {
			box.remove();
			onStatus( t.declined, 'warn' );
			render();
		} );
		onReady( box );
		if ( focusUi ) {
			yes.focus();
		} else {
			// Start aus der Leiste: das Bedienfeld nicht öffnen, nur darauf hinweisen.
			onStatus( t.askHint, 'warn' );
		}
	}

	function startWhenReady() {
		const { local, online: remote } = voices();
		if ( local.length ) {
			chosen = local.find( ( v ) => v.name === voice ) || local[ 0 ];
			if ( ! ui ) {
				buildUi();
			}
			begin();
		} else if ( remote.length && ! onlineOk ) {
			askOnline( remote );
		} else {
			onStatus( t.noVoice, 'warn' );
			render();
		}
	}

	const api = {
		/**
		 * Vorlesen beginnen.
		 *
		 * @param {Object}  options       Optionen.
		 * @param {boolean} options.focus Fokus ins Bedienfeld setzen (nur beim Start aus dem
		 *                                Bedienfeld; aus der Leiste bleibt der Fokus, wo er ist).
		 */
		start( { focus = true } = {} ) {
			focusUi = focus;
			if ( ! synth || ! window.SpeechSynthesisUtterance ) {
				onStatus( t.noApi, 'warn' );
				render();
				return;
			}
			// Stimmen kommen in manchen Browsern erst nach einem Ereignis.
			if ( synth.getVoices().length ) {
				startWhenReady();
			} else if ( ! waiting ) {
				// Mehrfaches Klicken während der Suche startet nur einmal.
				waiting = true;
				onStatus( t.searching, 'info' );
				let done = false;
				const go = () => {
					if ( ! done ) {
						done = true;
						waiting = false;
						startWhenReady();
					}
				};
				synth.addEventListener( 'voiceschanged', go, { once: true } );
				window.setTimeout( go, 1500 );
			}
		},
		stop,
		pause,
		resume,
		/** Ein Klick: starten, anhalten oder fortsetzen (Schnellschaltfläche der Leiste). */
		toggle() {
			const now = status();
			if ( now === 'idle' ) {
				api.start( { focus: false } );
			} else if ( now === 'playing' ) {
				pause();
			} else {
				resume();
			}
		},
		state: status,
	};
	return api;
}
