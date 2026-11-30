/**
 * Effekte beim Erscheinen (ADR-032, A27): dezentes Einblenden und sanftes Einschieben.
 *
 * - Ohne JavaScript ist alles sofort sichtbar; versteckt wird nur, was unterhalb des sichtbaren
 *   Bereichs liegt und gleich erscheinen soll (kein Aufblitzen).
 * - Bei „Bewegung reduzieren“ im System passiert nichts.
 * - Auf Smartphones hebt eine CSS-Regel mit dem Breakpoint des Themes die Effekte auf, außer die
 *   Webseite erlaubt sie dort ausdrücklich (Klasse `wm-motion-mobile`).
 */
const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );
const body = document.body;

function start() {
	if (
		reduce.matches ||
		body.classList.contains( 'wm-no-motion' ) ||
		! ( 'IntersectionObserver' in window )
	) {
		return;
	}
	const items = document.querySelectorAll(
		'.wm-anim--fade, .wm-anim--slide-up'
	);
	const observer = new window.IntersectionObserver(
		( entries ) => {
			for ( const entry of entries ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.remove( 'wm-anim--pending' );
					entry.target.classList.add( 'wm-anim--in' );
					observer.unobserve( entry.target );
				}
			}
		},
		{ rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
	);
	const fold = window.innerHeight;
	for ( const item of items ) {
		if ( item.getBoundingClientRect().top < fold ) {
			continue; // Bereits sichtbar: nicht verstecken, nicht animieren.
		}
		item.classList.add( 'wm-anim--pending' );
		observer.observe( item );
	}
}

start();
