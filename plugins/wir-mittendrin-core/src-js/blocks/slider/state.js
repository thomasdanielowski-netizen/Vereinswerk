/**
 * Zustandslogik des Sliders (reine Funktionen, Vitest `slider-state.test.js`; ADR-031).
 */

/** Standards, wenn weder Webseite noch Block etwas festlegen (A12.37: Autoplay aus). */
export const FALLBACK = {
	perView: 1,
	perViewTablet: 1,
	perViewMobile: 1,
	gap: '1.5rem',
	aspectRatio: '',
	height: '',
	autoplay: false,
	interval: 6000,
	duration: 450,
	effect: 'slide',
	loop: true,
	arrows: true,
	dots: true,
};

/** Einstellungen, die global vorbelegt und am Block abweichend gesetzt werden können. */
export const SETTING_KEYS = Object.keys( FALLBACK );

/**
 * Wirksame Einstellungen: Block-Werte vor globalen Standards vor Rückfall (E06.08).
 *
 * @param {Object} attributes Block-Attribute (nicht gesetzt = undefined).
 * @param {Object} globals    Globale Standards der Webseite.
 * @return {Object} Einstellungen.
 */
export function effectiveSettings( attributes = {}, globals = {} ) {
	const out = {};
	for ( const key of SETTING_KEYS ) {
		if ( attributes[ key ] !== undefined && attributes[ key ] !== null ) {
			out[ key ] = attributes[ key ];
		} else if ( globals[ key ] !== undefined && globals[ key ] !== null ) {
			out[ key ] = globals[ key ];
		} else {
			out[ key ] = FALLBACK[ key ];
		}
	}
	return out;
}

/**
 * Einstellungen, die am Block abweichend gesetzt sind.
 *
 * @param {Object} attributes Block-Attribute.
 * @return {string[]} Schlüssel.
 */
export function individualKeys( attributes = {} ) {
	return SETTING_KEYS.filter(
		( key ) => attributes[ key ] !== undefined && attributes[ key ] !== null
	);
}

/**
 * Anzahl der Positionen (bei mehreren sichtbaren Slides weniger als Slides).
 *
 * @param {number} count   Slides.
 * @param {number} perView Sichtbare Slides.
 * @return {number} Positionen (mindestens 1).
 */
export function positions( count, perView = 1 ) {
	return Math.max( 1, count - Math.max( 1, perView ) + 1 );
}

/**
 * Nächste oder vorherige Position.
 *
 * @param {number}  index   Aktuelle Position.
 * @param {number}  step    +1 oder -1.
 * @param {number}  count   Slides.
 * @param {number}  perView Sichtbare Slides.
 * @param {boolean} loop    Endlos.
 * @return {number} Neue Position.
 */
export function stepIndex( index, step, count, perView = 1, loop = true ) {
	const total = positions( count, perView );
	const next = index + step;
	if ( next < 0 ) {
		return loop ? total - 1 : 0;
	}
	if ( next > total - 1 ) {
		return loop ? 0 : total - 1;
	}
	return next;
}

/**
 * Position, deren Anfang der Scroll-Position am nächsten liegt.
 *
 * @param {number}   scrollLeft Scroll-Position.
 * @param {number[]} offsets    Anfang jeder Slide.
 * @return {number} Index.
 */
export function nearestIndex( scrollLeft, offsets ) {
	let best = 0;
	let distance = Infinity;
	offsets.forEach( ( offset, i ) => {
		const d = Math.abs( offset - scrollLeft );
		if ( d < distance ) {
			distance = d;
			best = i;
		}
	} );
	return best;
}

/**
 * Läuft die automatische Wiedergabe gerade? Nie bei reduzierter Bewegung (System oder
 * „Bewegung aus“ der Werkzeugleiste), Pause, Maus oder Fokus im Slider oder verborgener Seite
 * (WCAG 2.2.2, W06.07).
 *
 * @param {Object} s Zustand { autoplay, paused, reducedMotion, userMotionOff, hover, focus, hidden }.
 * @return {boolean} Läuft.
 */
export function shouldAutoplay( s ) {
	return Boolean(
		s.autoplay &&
		! s.paused &&
		! s.reducedMotion &&
		! s.userMotionOff &&
		! s.hover &&
		! s.focus &&
		! s.hidden
	);
}

/**
 * CSS-Variablen für Darstellung (Editor und Server nutzen dieselben Namen).
 *
 * @param {Object} s Wirksame Einstellungen.
 * @return {Object} Stil-Objekt.
 */
export function cssVars( s ) {
	const vars = {
		'--wm-per-view': String( s.perView ),
		'--wm-per-view-tablet': String( s.perViewTablet ),
		'--wm-per-view-mobile': String( s.perViewMobile ),
		'--wm-gap': s.gap,
		'--wm-duration': `${ s.duration }ms`,
	};
	if ( s.aspectRatio ) {
		vars[ '--wm-ratio' ] = s.aspectRatio;
	}
	if ( s.height ) {
		vars[ '--wm-height' ] = s.height;
	}
	return vars;
}
