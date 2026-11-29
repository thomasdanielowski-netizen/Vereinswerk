/**
 * Leselinie für die Entwurfs-Werkzeugleiste (Konzept §9, W06.08/09): ein waagerechtes Band
 * folgt Maus und Tastaturfokus, der Rest wird leicht abgedunkelt. Klicks gehen durch
 * (pointer-events: none); Escape blendet die Linie aus, bis sich Maus oder Fokus bewegen.
 */
let band = null;
let hidden = false;

function place( y ) {
	if ( ! band ) {
		return;
	}
	band.style.setProperty( '--vwt-guide-y', `${ Math.round( y ) }px` );
	if ( hidden ) {
		hidden = false;
		band.hidden = false;
	}
}

const onMove = ( e ) => place( e.clientY );
const onFocus = ( e ) => {
	const r = e.target.getBoundingClientRect?.();
	if ( r ) {
		place( r.top + r.height / 2 );
	}
};
const onKey = ( e ) => {
	if ( e.key === 'Escape' && band ) {
		hidden = true;
		band.hidden = true;
	}
};

export function start() {
	if ( band ) {
		return;
	}
	band = document.createElement( 'div' );
	band.className = 'vwt-guide';
	band.setAttribute( 'aria-hidden', 'true' );
	band.style.setProperty( '--vwt-guide-y', `${ window.innerHeight / 2 }px` );
	document.body.append( band );
	window.addEventListener( 'pointermove', onMove, { passive: true } );
	document.addEventListener( 'focusin', onFocus );
	document.addEventListener( 'keydown', onKey );
}

export function stop() {
	band?.remove();
	band = null;
	window.removeEventListener( 'pointermove', onMove );
	document.removeEventListener( 'focusin', onFocus );
	document.removeEventListener( 'keydown', onKey );
}
