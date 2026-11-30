/**
 * Entwurf Werkzeugleiste (Teilphase 7b-1): stellt die Wahl des Besuchers wieder her, bevor die
 * Seite gezeichnet wird (Konzept §4, W08.03). Wird inline in den <head> eingesetzt.
 * Nur Attribute an <html>; fehlt der Speicher oder ist er gesperrt, passiert nichts.
 */
( function () {
	const KEY = 'wir-mittendrin-bedienungshilfen';
	let s = null;
	try {
		s =
			JSON.parse( window.localStorage.getItem( KEY ) || 'null' ) ||
			JSON.parse( window.sessionStorage.getItem( KEY ) || 'null' );
	} catch {
		return;
	}
	if ( ! s || s.v !== 1 ) {
		return;
	}
	const html = document.documentElement;
	const set = function ( name, value ) {
		if ( value ) {
			html.setAttribute( 'data-vw-' + name, value );
		}
	};
	set( 'text', s.text && s.text !== 100 ? String( s.text ) : '' );
	set( 'contrast', s.contrast || '' );
	set( 'read', ( s.read || [] ).join( ' ' ) );
	set( 'links', ( s.links || [] ).join( ' ' ) );
	set( 'motion', s.motion ? 'aus' : '' );
	set( 'guide', s.guide ? 'linie' : '' );
	if ( s.contrast ) {
		// Kontrast-CSS sofort laden und bis dahin nicht zeichnen (kein Aufblitzen).
		const link = document.createElement( 'link' );
		link.rel = 'stylesheet';
		link.href = '../toolbar/contrast.css';
		link.id = 'vwt-contrast';
		link.setAttribute( 'blocking', 'render' );
		document.head.appendChild( link );
	}
} )();
