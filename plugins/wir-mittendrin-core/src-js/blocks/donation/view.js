/**
 * „IBAN kopieren“ (A23.06; Interactivity API, ADR-008). Ohne JavaScript bleibt die Schaltfläche
 * verborgen; die IBAN ist markierbarer Text.
 */
import { store, getElement } from '@wordpress/interactivity';

function selectText( node ) {
	const range = document.createRange();
	range.selectNodeContents( node );
	const selection = node.ownerDocument.defaultView.getSelection();
	selection.removeAllRanges();
	selection.addRange( range );
}

store( 'wir-mittendrin/donation', {
	callbacks: {
		init() {
			const { ref } = getElement();
			for ( const button of ref.querySelectorAll( '[data-wm-copy]' ) ) {
				button.hidden = false;
				button.addEventListener( 'click', async () => {
					const status = button.parentElement.querySelector(
						'.wm-donation__copied'
					);
					const iban =
						button.parentElement.querySelector(
							'.wm-donation__iban'
						);
					try {
						await window.navigator.clipboard.writeText(
							button.dataset.wmCopy
						);
					} catch {
						if ( iban ) {
							selectText( iban );
						}
					}
					if ( status ) {
						status.textContent = button.dataset.wmDone;
						window.setTimeout( () => {
							status.textContent = '';
						}, 4000 );
					}
				} );
			}
		},
	},
} );
