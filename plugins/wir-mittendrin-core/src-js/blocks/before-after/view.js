/**
 * Vorher-Nachher (A14.10): Bilder übereinander, Schieberegler zeigt mehr vom einen oder anderen.
 * Der Regler ist ein natives Range-Feld (Tastatur: Pfeile, Pos1, Ende).
 */
import { store, getElement } from '@wordpress/interactivity';

store( 'wir-mittendrin/before-after', {
	callbacks: {
		init() {
			const { ref } = getElement();
			const range = ref?.querySelector(
				'.wp-block-wir-mittendrin-before-after__range'
			);
			if ( ! range ) {
				return;
			}
			const update = () => {
				ref.style.setProperty( '--wm-position', `${ range.value }%` );
				range.setAttribute(
					'aria-valuetext',
					( range.dataset.valuetext || '%s %' ).replace(
						'%s',
						range.value
					)
				);
			};
			range.hidden = false;
			ref.classList.add( 'is-enhanced' );
			range.addEventListener( 'input', update );
			update();
		},
	},
} );
