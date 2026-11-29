/**
 * Zwei-Klick-Einbettungen (A30.13): Erst nach dem Klick wird der Inhalt aus der Vorlage
 * (`<template>`) eingesetzt und damit vom fremden Dienst geladen. Ohne JavaScript bleibt der
 * Link zum Dienst. Interactivity API (ADR-008), ohne Build-Schritt.
 */
import { store, getElement } from '@wordpress/interactivity';

store( 'wir-mittendrin/embed', {
	actions: {
		load() {
			const { ref } = getElement();
			const box = ref.closest( '.wm-embed' );
			const template =
				box && box.querySelector( 'template.wm-embed__content' );
			if ( ! template ) {
				return;
			}
			const placeholder = box.querySelector( '.wm-embed__placeholder' );
			box.appendChild( template.content.cloneNode( true ) );
			box.classList.add( 'is-loaded' );
			placeholder.remove();
			template.remove();
			const frame = box.querySelector( 'iframe' );
			if ( frame ) {
				frame.setAttribute( 'tabindex', '0' );
				frame.focus();
			}
		},
	},
	callbacks: {
		init() {
			const { ref } = getElement();
			for ( const button of ref.querySelectorAll( '.wm-embed__load' ) ) {
				button.hidden = false;
			}
		},
	},
} );
