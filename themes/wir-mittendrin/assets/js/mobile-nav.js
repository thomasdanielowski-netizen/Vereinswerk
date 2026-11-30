/**
 * Mobile Navigation (A15.25): aufklappbare Untermenüs im geöffneten Menü auf Smartphones.
 *
 * Das Core-Menü zeigt Untermenüs im Overlay immer offen. Dieses Skript ergänzt je Untermenü
 * eine echte Schaltfläche (aria-expanded, aria-controls); die Klasse `vw-mnav-collapse` am
 * <body> blendet geschlossene Untermenüs nur im geöffneten Overlay aus. Ohne JavaScript
 * bleiben alle Untermenüs sichtbar. Fokusfalle und Escape kommen vom Core-Menü.
 */
( () => {
	const config = window.vwMobileNav || {};
	const chevron =
		'<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="M17.5 11.6 12 16l-5.5-4.4.9-1.2L12 14l4.5-3.6 1 1.2Z" fill="currentColor"/></svg>';

	function enhance( container, n ) {
		const items = container.querySelectorAll(
			'.wp-block-navigation-item.has-child'
		);
		items.forEach( ( item, i ) => {
			const sub = item.querySelector(
				':scope > .wp-block-navigation__submenu-container'
			);
			if ( ! sub || item.querySelector( ':scope > .vw-subnav-toggle' ) ) {
				return;
			}
			if ( ! sub.id ) {
				sub.id = `vw-subnav-${ n }-${ i }`;
			}
			const label = (
				item.querySelector(
					':scope > .wp-block-navigation-item__content'
				)?.textContent || ''
			).trim();
			const button = document.createElement( 'button' );
			button.type = 'button';
			button.className = 'vw-subnav-toggle';
			button.setAttribute( 'aria-expanded', 'false' );
			button.setAttribute( 'aria-controls', sub.id );
			button.setAttribute(
				'aria-label',
				( config.label || 'Submenu of %s' ).replace( '%s', label )
			);
			button.innerHTML = chevron;
			button.addEventListener( 'click', () => {
				const open = button.getAttribute( 'aria-expanded' ) !== 'true';
				button.setAttribute( 'aria-expanded', String( open ) );
				item.classList.toggle( 'vw-sub-open', open );
			} );
			item.classList.add( 'vw-has-toggle' );
			sub.before( button );
		} );
	}

	document
		.querySelectorAll( '.wp-block-navigation__responsive-container' )
		.forEach( enhance );
} )();
