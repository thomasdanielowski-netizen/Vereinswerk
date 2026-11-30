/**
 * Gespeichertes Markup: nur Struktur und Inhalt. Bedienelemente, ARIA-Angaben und die wirksamen
 * Einstellungen setzt der Server beim Ausgeben (Sprache der Webseite, globale Standards).
 */
import { InnerBlocks, useBlockProps } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	return (
		<div
			{ ...useBlockProps.save( {
				className: `is-type-${ attributes.type || 'images' }`,
			} ) }
		>
			<div className="wp-block-wir-mittendrin-slider__track">
				<InnerBlocks.Content />
			</div>
		</div>
	);
}
