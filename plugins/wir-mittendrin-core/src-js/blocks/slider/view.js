/**
 * Slider im Frontend (Interactivity API als Ladepunkt, ADR-008; A12.22–42).
 *
 * Grundlage ist die Scroll-Snap-Liste aus dem gespeicherten Markup: Wischen und Scrollen
 * funktionieren ohne JavaScript. Hier kommen Pfeile, Punkte, Tastatur, Ansage der Position,
 * Einblenden und die automatische Wiedergabe mit Pause dazu.
 */
import { store, getElement } from '@wordpress/interactivity';
import { nearestIndex, positions, shouldAutoplay, stepIndex } from './state';

const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

function perViewNow( slider ) {
	const value = parseFloat(
		window
			.getComputedStyle( slider )
			.getPropertyValue( '--wm-per-view-now' )
	);
	return Number.isFinite( value ) && value > 0 ? Math.round( value ) : 1;
}

function setup( slider ) {
	const track =
		slider.querySelector( '.wp-block-post-template' ) ||
		slider.querySelector( '.wp-block-wir-mittendrin-slider__track' );
	if ( ! track ) {
		return;
	}
	const settings = JSON.parse( slider.dataset.wmSettings || '{}' );
	const slides = Array.from( track.children );
	const controls = slider.querySelector(
		'.wp-block-wir-mittendrin-slider__controls'
	);
	const live = slider.querySelector(
		'.wp-block-wir-mittendrin-slider__live'
	);
	const dots = Array.from(
		slider.querySelectorAll( '.wp-block-wir-mittendrin-slider__dot' )
	);
	const pauseButton = slider.querySelector(
		'.wp-block-wir-mittendrin-slider__pause'
	);
	const fade = settings.effect === 'fade' && ! reduceMotion.matches;
	const state = {
		index: 0,
		paused: false,
		hover: false,
		focus: false,
		hidden: document.hidden,
		reducedMotion: reduceMotion.matches,
		// „Bewegung aus“ der Werkzeugleiste (Attribut an <html>, gesetzt vor dem Laden).
		userMotionOff: document.documentElement.dataset.vwMotion === 'aus',
		autoplay: Boolean( settings.autoplay ),
	};
	let timer = null;

	slider.classList.add( 'is-enhanced' );
	if ( fade && perViewNow( slider ) === 1 ) {
		slider.classList.add( 'is-fading' );
	}
	if ( controls ) {
		controls.hidden = false;
	}

	const announce = () => {
		if ( live && ! shouldAutoplay( state ) && live.dataset.template ) {
			live.textContent = live.dataset.template
				.replace( '%1$d', state.index + 1 )
				.replace(
					'%2$d',
					positions( slides.length, perViewNow( slider ) )
				);
		}
	};

	const render = ( scroll = true ) => {
		const total = positions( slides.length, perViewNow( slider ) );
		dots.forEach( ( dot, i ) => {
			dot.hidden = i >= total;
			if ( i === state.index ) {
				dot.setAttribute( 'aria-current', 'true' );
			} else {
				dot.removeAttribute( 'aria-current' );
			}
		} );
		slides.forEach( ( slide, i ) =>
			slide.classList.toggle( 'is-active', i === state.index )
		);
		if ( scroll && ! slider.classList.contains( 'is-fading' ) ) {
			const target = slides[ state.index ];
			if ( target ) {
				track.scrollTo( {
					left: target.offsetLeft - track.offsetLeft,
					behavior: reduceMotion.matches ? 'auto' : 'smooth',
				} );
			}
		}
	};

	const go = ( index, announceIt = true ) => {
		state.index = index;
		render();
		if ( announceIt ) {
			announce();
		}
	};

	const step = ( direction ) =>
		go(
			stepIndex(
				state.index,
				direction,
				slides.length,
				perViewNow( slider ),
				settings.loop !== false
			)
		);

	const schedule = () => {
		window.clearInterval( timer );
		timer = null;
		if ( pauseButton ) {
			const running = shouldAutoplay( {
				...state,
				hover: false,
				focus: false,
			} );
			const label = running
				? pauseButton.dataset.labelPause
				: pauseButton.dataset.labelPlay;
			// Nur bei Änderung schreiben: WebKit verwirft sonst den Klick, wenn der Textknoten
			// zwischen Drücken und Loslassen ersetzt wird (mouseenter/focusin rufen schedule auf).
			if ( pauseButton.textContent !== label ) {
				pauseButton.textContent = label;
			}
			pauseButton.setAttribute(
				'aria-pressed',
				state.paused ? 'true' : 'false'
			);
		}
		if ( live ) {
			live.setAttribute(
				'aria-live',
				shouldAutoplay( state ) ? 'off' : 'polite'
			);
		}
		if ( shouldAutoplay( state ) ) {
			timer = window.setInterval(
				() => step( 1 ),
				Math.max( 2000, Number( settings.interval ) || 6000 )
			);
		}
	};

	slider
		.querySelector( '.wp-block-wir-mittendrin-slider__prev' )
		?.addEventListener( 'click', () => step( -1 ) );
	slider
		.querySelector( '.wp-block-wir-mittendrin-slider__next' )
		?.addEventListener( 'click', () => step( 1 ) );
	dots.forEach( ( dot, i ) =>
		dot.addEventListener( 'click', () => go( i ) )
	);
	pauseButton?.addEventListener( 'click', () => {
		state.paused = ! state.paused;
		schedule();
	} );
	slider.addEventListener( 'keydown', ( event ) => {
		if ( event.target.closest( 'input, textarea, select' ) ) {
			return;
		}
		if ( event.key === 'ArrowRight' ) {
			event.preventDefault();
			step( 1 );
		} else if ( event.key === 'ArrowLeft' ) {
			event.preventDefault();
			step( -1 );
		}
	} );
	slider.addEventListener( 'mouseenter', () => {
		state.hover = true;
		schedule();
	} );
	slider.addEventListener( 'mouseleave', () => {
		state.hover = false;
		schedule();
	} );
	slider.addEventListener( 'focusin', () => {
		state.focus = true;
		schedule();
	} );
	slider.addEventListener( 'focusout', ( event ) => {
		if ( ! slider.contains( event.relatedTarget ) ) {
			state.focus = false;
			schedule();
		}
	} );
	document.addEventListener( 'visibilitychange', () => {
		state.hidden = document.hidden;
		schedule();
	} );
	reduceMotion.addEventListener?.( 'change', () => {
		state.reducedMotion = reduceMotion.matches;
		schedule();
	} );
	// Werkzeugleiste: „Animationen und automatische Slideshows aus“ (W06.07).
	document.addEventListener( 'wir-mittendrin:motion', ( event ) => {
		state.userMotionOff = event.detail?.allowed === false;
		schedule();
	} );
	// Wischen und Scrollen ohne Knöpfe: Position nachführen.
	let scrollTimer = null;
	track.addEventListener( 'scroll', () => {
		window.clearTimeout( scrollTimer );
		scrollTimer = window.setTimeout( () => {
			const offsets = slides.map(
				( s ) => s.offsetLeft - track.offsetLeft
			);
			const index = Math.min(
				nearestIndex( track.scrollLeft, offsets ),
				positions( slides.length, perViewNow( slider ) ) - 1
			);
			if ( index !== state.index ) {
				state.index = index;
				render( false );
			}
		}, 120 );
	} );
	window.addEventListener( 'resize', () => render( false ) );

	render( false );
	schedule();
}

store( 'wir-mittendrin/slider', {
	callbacks: {
		init() {
			const { ref } = getElement();
			if ( ref ) {
				setup( ref );
			}
		},
	},
} );
