/**
 * Formular im Frontend (Interactivity API, ADR-008). Ohne JavaScript funktioniert alles mit dem
 * Token aus der Seite. Mit JavaScript: frisches, einmaliges Token beim ersten Eingeben, kurze
 * Wartezeit bei sehr schnellem Absenden, optional Proof-of-Work – danach normales Absenden.
 */
import { store, getContext, withSyncEvent } from '@wordpress/interactivity';
import { solve } from './pow';

const MIN_TIME = 3200;
const tokens = new WeakMap();

function request( form, url ) {
	if ( ! tokens.has( form ) ) {
		const started = Date.now();
		tokens.set(
			form,
			window
				.fetch( url, { credentials: 'same-origin', cache: 'no-store' } )
				.then( ( r ) => ( r.ok ? r.json() : null ) )
				.then( ( data ) => ( data ? { ...data, started } : null ) )
				.catch( () => null )
		);
	}
	return tokens.get( form );
}

const wait = ( ms ) => new Promise( ( resolve ) => setTimeout( resolve, ms ) );

store( 'wir-mittendrin/form', {
	actions: {
		prepare( event ) {
			const form = event.currentTarget;
			request( form, getContext().token );
		},
		submit: withSyncEvent( function* ( event ) {
			const form = event.currentTarget;
			if ( form.dataset.wmReady === '1' ) {
				return;
			}
			event.preventDefault();
			const { token: url } = getContext();
			const button = form.querySelector( '.wm-form__submit' );
			const status = form.querySelector( '.wm-form__status' );
			if ( button ) {
				button.disabled = true;
				button.setAttribute( 'aria-disabled', 'true' );
			}
			const data = yield request( form, url );
			if ( data && data.token ) {
				const elapsed = Date.now() - data.started;
				if ( elapsed < MIN_TIME ) {
					yield wait( MIN_TIME - elapsed );
				}
				form.elements.namedItem( 'wm_token' ).value = data.token;
				if ( data.pow > 0 ) {
					if ( status ) {
						status.textContent =
							form.dataset.wmChecking || status.textContent;
					}
					form.elements.namedItem( 'wm_pow' ).value = yield solve(
						data.token,
						data.pow
					);
				}
			}
			form.dataset.wmReady = '1';
			form.submit();
		} ),
	},
} );

// Nach dem Absenden: Meldung bzw. Fehlerübersicht in den Fokus (auch für Screenreader).
const focus = document.querySelector( '.wm-form [data-wm-focus]' );
if ( focus ) {
	focus.focus();
}
