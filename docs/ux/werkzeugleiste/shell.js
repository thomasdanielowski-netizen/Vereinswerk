/**
 * Übersicht des Entwurfs (Teilphase 7b-1): wählt Design, Seite, Variante und Gerät und zeigt
 * die Demo-Seite verkleinert in einem Rahmen. Kein Build, keine Abhängigkeiten.
 */
( function () {
	const form = document.getElementById( 'steuerung' );
	const frame = document.getElementById( 'rahmen' );
	const iframe = document.getElementById( 'seite' );
	const single = document.getElementById( 'einzeln' );
	const caption = document.getElementById( 'beschreibung' );
	const NAMES = {
		gemeinschaft: 'Gemeinschaft',
		lebensfreude: 'Lebensfreude',
		klarheit: 'Klarheit',
		tradition: 'Tradition',
		'index.html': 'Startseite',
		'kontakt.html': 'Kontakt',
		'leichte-sprache.html': 'Leichte Sprache',
		leiste: 'Leiste über der Navigation',
		navigation: 'in der Navigation',
		seitlich: 'seitlich',
		symbol: 'Symbol mit Menü',
	};

	function value( name ) {
		return form.querySelector( 'input[name="' + name + '"]:checked' ).value;
	}

	// Wahl aus der Adresse übernehmen (#design=…&variante=…), damit Links darauf zeigen können.
	function fromHash() {
		const params = new URLSearchParams( window.location.hash.slice( 1 ) );
		params.forEach( function ( v, k ) {
			const input = form.querySelector(
				'input[name="' + k + '"][value="' + v + '"]'
			);
			if ( input ) {
				input.checked = true;
			}
		} );
	}

	function fit() {
		const width = Number( value( 'geraet' ) );
		const available = frame.clientWidth;
		const scale = Math.min( 1, available / width );
		const height = { 390: 844, 768: 1024 }[ width ] || 900;
		iframe.style.width = width + 'px';
		iframe.style.height = height + 'px';
		iframe.style.transform = 'scale(' + scale + ')';
		frame.style.height = Math.round( height * scale ) + 'px';
	}

	function update() {
		const src =
			value( 'design' ) +
			'/' +
			value( 'seite' ) +
			'?variante=' +
			value( 'variante' ) +
			'&mobil=' +
			value( 'mobil' );
		if ( iframe.getAttribute( 'src' ) !== src ) {
			iframe.setAttribute( 'src', src );
		}
		single.href = src;
		caption.textContent =
			NAMES[ value( 'design' ) ] +
			' · ' +
			NAMES[ value( 'seite' ) ] +
			' · Leiste ' +
			NAMES[ value( 'variante' ) ] +
			' · ' +
			value( 'geraet' ) +
			' px breit';
		fit();
	}

	fromHash();
	form.addEventListener( 'change', update );
	window.addEventListener( 'resize', fit );
	update();
} )();
