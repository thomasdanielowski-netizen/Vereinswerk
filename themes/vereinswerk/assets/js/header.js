/**
 * Vereinswerk: Zustand „beim Scrollen“ für fixierte Kopfbereiche (unter 1 kB, ohne Abhängigkeiten).
 * Setzt `vw-is-scrolled` am Kopfbereich, sobald die Seite gescrollt ist. Die Gestaltung
 * (Hintergrund, Schatten, kompaktes Logo) liegt im CSS; Übergänge entfallen bei
 * `prefers-reduced-motion` über das Basis-CSS.
 */
( function () {
	const header = document.querySelector( '.vw-site-header.vw-is-sticky' );
	if ( ! header ) {
		return;
	}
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
