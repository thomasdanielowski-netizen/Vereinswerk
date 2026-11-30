/* Hauptmenü: Passt es nicht in eine Zeile, zeigt der Kopf den Menü-Button (OE-11, Freigabe 16). Inline direkt nach dem ganzen Kopfbereich ausgegeben (vor dem ersten Bild, mit allen Nachbarn des Menüs), damit nichts umbricht und springt; misst erneut, wenn sich die Größe ändert (auch bei größerer Schrift). Ohne JavaScript bleibt der Umbruch. */
/* global ResizeObserver */
( function ( s ) {
	const head = s && s.previousElementSibling;
	const n = head && head.querySelector( '.vw-main-nav.is-responsive' );
	const l = n && n.querySelector( '.wp-block-navigation__container' );
	if ( ! l || ! window.ResizeObserver ) {
		return;
	}
	const m = window.matchMedia( '(min-width: 600px)' );
	const fit = function () {
		n.classList.remove( 'vw-nav-collapsed' );
		const items = l.children;
		if ( ! m.matches || items.length < 2 ) {
			return;
		}
		const first = items[ 0 ].getBoundingClientRect();
		const last = items[ items.length - 1 ].getBoundingClientRect();
		if ( last.top >= first.bottom - 1 ) {
			n.classList.add( 'vw-nav-collapsed' );
		}
	};
	fit();
	new ResizeObserver( fit ).observe(
		n.closest( '.vw-site-header' ) || n.parentElement
	);
	m.addEventListener( 'change', fit );
} )( document.currentScript );
