/**
 * Hochzählen (Interactivity API, ADR-008): erst wenn die Zahl sichtbar wird, nur bei erlaubter
 * Bewegung. Screenreader hören nur die endgültige Zahl.
 */
import { store, getElement } from '@wordpress/interactivity';
import { formatLike, parseTarget, valueAt } from './format';

const DURATION = 1200;

function animate( element ) {
	const valueNode = element.querySelector(
		'.wp-block-wir-mittendrin-counter__value'
	);
	const parsed = parseTarget( element.dataset.value );
	if ( ! valueNode || ! parsed ) {
		return;
	}
	const finalText = valueNode.textContent;
	valueNode.setAttribute( 'aria-hidden', 'true' );
	const spoken = document.createElement( 'span' );
	spoken.className = 'wp-block-wir-mittendrin-counter__spoken';
	spoken.textContent = finalText;
	valueNode.after( spoken );
	const start = performance.now();
	const step = ( now ) => {
		const t = ( now - start ) / DURATION;
		valueNode.textContent = formatLike(
			valueAt( parsed.target, t ),
			parsed.separator
		);
		if ( t < 1 ) {
			window.requestAnimationFrame( step );
		} else {
			valueNode.textContent = finalText;
		}
	};
	valueNode.textContent = formatLike( 0, parsed.separator );
	window.requestAnimationFrame( step );
}

store( 'wir-mittendrin/counter', {
	callbacks: {
		init() {
			const { ref } = getElement();
			if (
				! ref ||
				! ( 'IntersectionObserver' in window ) ||
				window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches
			) {
				return;
			}
			const observer = new window.IntersectionObserver(
				( entries ) => {
					if ( entries.some( ( entry ) => entry.isIntersecting ) ) {
						observer.disconnect();
						animate( ref );
					}
				},
				{ threshold: 0.6 }
			);
			observer.observe( ref );
		},
	},
} );
