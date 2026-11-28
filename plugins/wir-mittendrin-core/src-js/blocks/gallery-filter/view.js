/**
 * Galerie filtern (A14.12). Die Schaltflächen erzeugt der Server aus den Bildkategorien;
 * ohne JavaScript bleiben sie verborgen und alle Bilder sichtbar.
 */
import { store, getElement } from '@wordpress/interactivity';

store( 'wir-mittendrin/gallery-filter', {
	callbacks: {
		init() {
			const { ref } = getElement();
			const bar = ref?.querySelector(
				'.wp-block-wir-mittendrin-gallery-filter__filters'
			);
			if ( ! bar ) {
				return;
			}
			const live = ref.querySelector(
				'.wp-block-wir-mittendrin-gallery-filter__live'
			);
			const items = Array.from(
				ref.querySelectorAll( '.wp-block-gallery > .wp-block-image' )
			);
			const buttons = Array.from( bar.querySelectorAll( 'button' ) );
			bar.hidden = false;
			buttons.forEach( ( button ) =>
				button.addEventListener( 'click', () => {
					const filter = button.dataset.filter || '';
					let shown = 0;
					items.forEach( ( item ) => {
						const cats = ( item.dataset.wmCats || '' ).split( ' ' );
						const visible = ! filter || cats.includes( filter );
						item.hidden = ! visible;
						shown += visible ? 1 : 0;
					} );
					buttons.forEach( ( b ) =>
						b.setAttribute(
							'aria-pressed',
							b === button ? 'true' : 'false'
						)
					);
					if ( live && live.dataset.template ) {
						live.textContent = live.dataset.template.replace(
							'%d',
							shown
						);
					}
				} )
			);
		},
	},
} );
