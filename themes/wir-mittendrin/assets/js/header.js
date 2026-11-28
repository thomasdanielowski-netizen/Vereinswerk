/**
 * Wir-mittendrin: fixierte Kopfbereiche (klein, ohne Abhängigkeiten).
 * - Setzt `vw-is-scrolled`, sobald die Seite gescrollt ist (Gestaltung im CSS; Übergänge
 *   entfallen bei `prefers-reduced-motion` über das Basis-CSS).
 * - Misst die tatsächliche Höhe als `--vw-header-h`: Bricht das Menü um, liegt ein
 *   transparenter Kopfbereich trotzdem vollständig über dem Banner.
 */
( function () {
	const header = document.querySelector( '.vw-site-header.vw-is-sticky' );
	if ( ! header ) {
		return;
	}
	const root = document.documentElement;
	const measure = function () {
		root.style.setProperty( '--vw-header-h', header.offsetHeight + 'px' );
	};
	if ( 'ResizeObserver' in window ) {
		new window.ResizeObserver( measure ).observe( header );
	}
	measure();
	let ticking = false;
	const update = function () {
		header.classList.toggle( 'vw-is-scrolled', window.scrollY > 8 );
		ticking = false;
	};
	window.addEventListener(
		'scroll',
		function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		},
		{ passive: true }
	);
	update();
} )();
