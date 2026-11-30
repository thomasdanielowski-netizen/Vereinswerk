/* Bedienungshilfen: stellt die Wahl des Besuchers vor dem ersten Zeichnen her (Konzept §4, W08.03). Wird inline in den <head> gesetzt; vwtHead = { k: Schlüssel, c: Kontrast-CSS }. Nur Attribute an <html>; ohne Speicher passiert nichts. */
/* global vwtHead */
( function () {
	const h = document.documentElement;
	h.classList.add( 'vwt-js' );
	let s = null;
	try {
		s =
			JSON.parse( localStorage.getItem( vwtHead.k ) || 'null' ) ||
			JSON.parse( sessionStorage.getItem( vwtHead.k ) || 'null' );
	} catch {
		return;
	}
	if ( ! s || s.v !== 1 ) {
		return;
	}
	const set = function ( n, v ) {
		if ( v ) {
			h.setAttribute( 'data-vw-' + n, v );
		}
	};
	set( 'text', s.text && s.text !== 100 ? String( s.text ) : '' );
	set( 'contrast', s.contrast || '' );
	set( 'read', ( s.read || [] ).join( ' ' ) );
	set( 'links', ( s.links || [] ).join( ' ' ) );
	set( 'motion', s.motion ? 'aus' : '' );
	set( 'guide', s.guide ? 'linie' : '' );
	if ( s.contrast ) {
		const l = document.createElement( 'link' );
		l.rel = 'stylesheet';
		l.href = vwtHead.c;
		l.id = 'vwt-contrast';
		l.setAttribute( 'blocking', 'render' );
		document.head.appendChild( l );
	}
} )();
