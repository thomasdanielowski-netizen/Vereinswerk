/**
 * Vorlesen für die Entwurfs-Werkzeugleiste (Konzept §10). Wird erst beim ersten Vorlesen
 * geladen. Nur Stimmen, die der Browser als lokal meldet (localService); Online-Stimmen nur,
 * wenn der Administrator sie erlaubt und der Besucher zustimmt (Teil-Freigabe 15).
 */

const SKIP =
	'nav, header, footer, aside, [aria-hidden="true"], [hidden], script, style, noscript, form, button, .vwt, .skip-link, .screen-reader-text';
const BLOCKS =
	'h1, h2, h3, h4, h5, h6, p, li, blockquote, figcaption, td, th, dt, dd';

/**
 * Lesbare Absätze aus dem Hauptinhalt, in Lesereihenfolge.
 *
 * @param {Element} main Hauptbereich der Seite.
 * @return {Array<{el: Element, text: string, lang: string}>} Absätze.
 */
export function paragraphs( main ) {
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
				? el.alt.trim() && `Bild: ${ el.alt.trim() }`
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
	onStatus,
	onReady,
	onSettings,
} ) {
	const synth = window.speechSynthesis;
	const main = document.querySelector( 'main' ) || document.body;
	let list = [];
	let index = 0;
	let parts = [];
	let part = 0;
	let playing = false;
	let chosen = null;
	let onlineOk = false;
	let ui = null;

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
		if ( ! playing ) {
			return;
		}
		if ( part >= parts.length ) {
			index++;
			if ( index >= list.length ) {
				stop();
				onStatus( 'Fertig vorgelesen.' );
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
		u.onend = () => {
			part++;
			speakPart();
		};
		u.onerror = ( e ) => {
			if ( e.error !== 'interrupted' && e.error !== 'canceled' ) {
				onStatus( 'Das Vorlesen wurde vom Browser abgebrochen.' );
				playing = false;
				render();
			}
		};
		synth.speak( u );
	};

	const jump = ( to ) => {
		synth.cancel();
		index = Math.max( 0, Math.min( list.length - 1, to ) );
		parts = chunks( list[ index ].text );
		part = 0;
		mark( true );
		if ( playing ) {
			speakPart();
		}
	};

	function stop() {
		playing = false;
		synth?.cancel();
		index = 0;
		parts = [];
		part = 0;
		mark( false );
		render();
	}

	const buttons = {};
	function render() {
		if ( ! ui ) {
			return;
		}
		const paused = synth.paused;
		let label = 'Pause';
		if ( ! playing ) {
			label = 'Start';
		} else if ( paused ) {
			label = 'Fortsetzen';
		}
		buttons.play.querySelector( 'span' ).textContent = label;
		buttons.play.setAttribute(
			'aria-pressed',
			String( playing && ! paused )
		);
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
		buttons.play = btn( 'Start', () => {
			if ( ! playing ) {
				begin();
			} else if ( synth.paused ) {
				synth.resume();
				onStatus( 'Wird vorgelesen …' );
			} else {
				synth.pause();
				onStatus( 'Angehalten.' );
			}
			window.setTimeout( render, 50 );
		} );
		const stopBtn = btn( 'Stopp', () => {
			stop();
			onStatus( 'Vorlesen beendet.' );
		} );
		const prev = btn( 'Voriger Absatz', () => jump( index - 1 ) );
		const next = btn( 'Nächster Absatz', () => jump( index + 1 ) );
		const speed = h( 'select', { class: 'vwt-select', id: 'vwt-rate' } );
		[ 0.75, 1, 1.25, 1.5 ].forEach( ( r ) => {
			const o = h(
				'option',
				{ value: String( r ) },
				`${ String( r ).replace( '.', ',' ) }-fach`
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
					v.localService ? v.name : `${ v.name } (online)`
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
				'Stimme',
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
				'Tempo',
				speed
			),
			voiceField
		);
		onReady( ui );
		buttons.play.focus();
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
			: paragraphs( main );
		if ( ! list.length ) {
			onStatus( 'Auf dieser Seite gibt es nichts zum Vorlesen.' );
			return;
		}
		index = 0;
		parts = chunks( list[ 0 ].text );
		part = 0;
		playing = true;
		mark( ! selection );
		onStatus( 'Wird vorgelesen …' );
		speakPart();
		render();
	}

	function askOnline( remote ) {
		const yes = h(
			'button',
			{ type: 'button', class: 'vwt-button vwt-button--primary' },
			h( 'span', {}, 'Ja, Online-Stimme nutzen' )
		);
		const no = h(
			'button',
			{ type: 'button', class: 'vwt-button' },
			h( 'span', {}, 'Nein' )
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
				`Auf deinem Gerät gibt es keine deutsche Stimme. Dein Browser bietet eine Online-Stimme an („${ remote[ 0 ].name }“). Dabei sendet dein Browser den Text der Seite an den Anbieter dieser Stimme. Möchtest du das?`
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
			onStatus(
				'Ohne Online-Stimme kann diese Seite nicht vorgelesen werden. Tipp: Viele Geräte haben eine eingebaute Vorlesefunktion in den Einstellungen für Bedienungshilfen.'
			);
		} );
		onReady( box );
		yes.focus();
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
			onStatus(
				'Dein Browser bietet keine Stimme an, die auf deinem Gerät liest. Deshalb kann diese Seite hier nicht vorgelesen werden. Tipp: Viele Geräte haben eine eingebaute Vorlesefunktion in den Einstellungen für Bedienungshilfen.'
			);
		}
	}

	return {
		start() {
			if ( ! synth || ! window.SpeechSynthesisUtterance ) {
				onStatus( 'Dein Browser kann keine Texte vorlesen.' );
				return;
			}
			// Stimmen kommen in manchen Browsern erst nach einem Ereignis.
			if ( synth.getVoices().length ) {
				startWhenReady();
			} else {
				onStatus( 'Stimmen werden gesucht …' );
				let done = false;
				const go = () => {
					if ( ! done ) {
						done = true;
						startWhenReady();
					}
				};
				synth.addEventListener( 'voiceschanged', go, { once: true } );
				window.setTimeout( go, 1500 );
			}
		},
		stop,
	};
}
