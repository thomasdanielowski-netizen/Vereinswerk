/**
 * Gespeichertes Markup: die Zahl steht immer im Text (ohne Plugin, ohne JavaScript, für
 * Suchmaschinen und Screenreader). Zum Hochzählen braucht es nur die Daten-Attribute.
 */
import { RichText, useBlockProps } from '@wordpress/block-editor';
import { parseTarget } from './format';

export default function save( { attributes } ) {
	const { value, prefix, suffix, label, animate } = attributes;
	const counting = animate && parseTarget( value ) !== null;
	const interactive = counting
		? {
				'data-wp-interactive': 'wir-mittendrin/counter',
				'data-wp-init': 'callbacks.init',
				'data-value': value,
			}
		: {};
	return (
		<div { ...useBlockProps.save() } { ...interactive }>
			<p className="wp-block-wir-mittendrin-counter__number">
				{ prefix }
				<span className="wp-block-wir-mittendrin-counter__value">
					{ value }
				</span>
				{ suffix }
			</p>
			{ ! RichText.isEmpty( label ) && (
				<RichText.Content
					tagName="p"
					className="wp-block-wir-mittendrin-counter__label"
					value={ label }
				/>
			) }
		</div>
	);
}
