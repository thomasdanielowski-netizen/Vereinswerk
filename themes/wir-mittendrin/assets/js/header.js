/**
 * Wir-mittendrin: Kopfbereich beim Scrollen (klein, ohne Abhängigkeiten).
 *
 * - Setzt `vw-is-scrolled`, sobald die Seite gescrollt ist – nur wenn der Kopfbereich wirklich
 *   fixiert ist (Variante oder Einstellung). Die Gestaltung steht im CSS; Übergänge entfallen bei
 *   `prefers-reduced-motion` und „Bewegung aus“.
 * - Misst die Höhen (Änderung K-1):
 *   `--vw-header-h`       aktuelle Höhe (transparenter Kopf über dem Banner),
 *   `--vw-header-full`    Höhe oben auf der Seite (Abstand im Banner, springt beim Scrollen nicht),
 *   `--vw-header-compact` Höhe beim Scrollen (Abstand für Sprungmarken und Fokus),
 *   `--vw-header-shrink`  frei gewordener Platz; bleibt als Abstand, damit nichts springt,
 *   `--vw-toolbar-h`      mitlaufende Barrierefreiheits-Werkzeugleiste (Kopf darunter),
 *   `--vw-logo-full-h`    Logo oben; beim Scrollen wird es nie größer.
 * - Logo: Seitenverhältnis aus `width`/`height` für einen weichen Übergang der Breite.
 * - `body.vw-sticky-preview` (Vorschau in der Verwaltung) zeigt den Zustand beim Scrollen sofort.
 */
( function () {
	const header = document.querySelector( '.vw-site-header' );
	const part = header && header.closest( 'header' );
	if ( ! part ) {
		return;
	}
	const root = document.documentElement;
	const forced = document.body.classList.contains( 'vw-sticky-preview' );
	const bar = document.getElementById( 'vwt' );
	const px = function ( name, value ) {
		root.style.setProperty( name, value.toFixed( 2 ) + 'px' );
	};
	const logos = function () {
		return Array.prototype.slice.call(
			header.querySelectorAll( '.wp-block-site-logo img' )
		);
	};
	logos().forEach( function ( img ) {
		const w = Number( img.getAttribute( 'width' ) );
		const h = Number( img.getAttribute( 'height' ) );
		if ( w > 0 && h > 0 ) {
			img.style.setProperty( '--vw-logo-ratio', String( w / h ) );
		}
	} );

	let sticky = false;
	let scrolled = false;
	let full = 0;
	let moving = false;
	let timer = 0;

	const height = function ( el ) {
		return el.getBoundingClientRect().height;
	};
	const toggle = function ( on ) {
		header.classList.toggle( 'vw-is-scrolled', on );
	};
	// Beide Zustände ohne Übergang messen und den aktuellen wiederherstellen.
	const measure = function () {
		sticky =
			forced || window.getComputedStyle( part ).position === 'sticky';
		root.classList.add( 'vw-header-measuring' );
		toggle( false );
		full = height( header );
		const logo = logos().filter( function ( img ) {
			return img.offsetWidth > 0;
		} )[ 0 ];
		if ( logo ) {
			header.style.setProperty(
				'--vw-logo-full-h',
				logo.offsetHeight + 'px'
			);
		}
		toggle( true );
		const compact = height( header );
		toggle( scrolled );
		px( '--vw-header-full', full );
		px( '--vw-header-compact', sticky ? compact : 0 );
		px(
			'--vw-toolbar-h',
			bar && window.getComputedStyle( bar ).position === 'sticky'
				? height( bar )
				: 0
		);
		// Stil vor dem Entfernen der Klasse übernehmen, damit kein Übergang startet.
		window.getComputedStyle( header ).paddingTop; // eslint-disable-line no-unused-expressions
		root.classList.remove( 'vw-header-measuring' );
	};
	const apply = function () {
		const now = height( header );
		px( '--vw-header-h', now );
		px( '--vw-header-shrink', scrolled ? Math.max( 0, full - now ) : 0 );
	};
	// Größenänderung: Abstand sofort nachführen (ändert die Höhe des Kopfes nicht), neu messen
	// erst im nächsten Bild – das Umschalten beim Messen darf den Beobachter nicht erneut auslösen.
	let frame = 0;
	const refresh = function () {
		apply();
		if ( moving || frame ) {
			return;
		}
		frame = window.requestAnimationFrame( function () {
			frame = 0;
			if ( ! moving ) {
				measure();
				apply();
			}
		} );
	};
	const update = function () {
		ticking = false;
		const on = sticky && ( forced || window.scrollY > 8 );
		if ( on === scrolled ) {
			return;
		}
		scrolled = on;
		moving = true;
		// Ohne Scroll-Verankerung, solange die Höhe wechselt (sonst schiebt der Browser zurück).
		root.classList.add( 'vw-header-moving' );
		toggle( on );
		apply();
		window.clearTimeout( timer );
		timer = window.setTimeout( function () {
			moving = false;
			measure();
			apply();
			root.classList.remove( 'vw-header-moving' );
		}, 700 );
	};

	measure();
	if ( 'ResizeObserver' in window ) {
		const observer = new window.ResizeObserver( refresh );
		// Volle Höhe beobachten: Beim Wechsel ändert sich oft nur der Innenabstand.
		observer.observe( header, { box: 'border-box' } );
		if ( bar ) {
			observer.observe( bar, { box: 'border-box' } );
		}
	}
	apply();
	let ticking = false;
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
	// Schon gescrollt geladen (Sprungmarke, zurück im Verlauf): kompakter Zustand ohne Übergang
	// und Sprungziel neu ausrichten – der Browser hat vor dem Skript mit dem Richtwert gescrollt.
	if ( sticky && ( forced || window.scrollY > 8 ) ) {
		root.classList.add( 'vw-header-measuring' );
		scrolled = true;
		toggle( true );
		apply();
		window.getComputedStyle( header ).paddingTop; // eslint-disable-line no-unused-expressions
		root.classList.remove( 'vw-header-measuring' );
		let target = null;
		try {
			target = document.getElementById(
				decodeURIComponent( window.location.hash.slice( 1 ) )
			);
		} catch {
			target = null;
		}
		if ( target ) {
			target.scrollIntoView( { block: 'start', behavior: 'instant' } );
		}
	}
	update();
} )();
