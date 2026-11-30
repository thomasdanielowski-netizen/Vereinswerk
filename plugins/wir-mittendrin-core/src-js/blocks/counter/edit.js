/**
 * Editor der Kennzahl.
 */
import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import { parseTarget } from './format';

export default function Edit( { attributes, setAttributes } ) {
	const { value, prefix, suffix, label, animate } = attributes;
	const countable = parseTarget( value ) !== null;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Key figure', 'wir-mittendrin-core' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Number', 'wir-mittendrin-core' ) }
						help={ __(
							'For example 250 or 1.250. Other entries such as 3,5 or 24/7 are shown as they are.',
							'wir-mittendrin-core'
						) }
						value={ value }
						onChange={ ( next ) =>
							setAttributes( { value: next } )
						}
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Before the number',
							'wir-mittendrin-core'
						) }
						value={ prefix }
						onChange={ ( next ) =>
							setAttributes( { prefix: next } )
						}
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'After the number',
							'wir-mittendrin-core'
						) }
						help={ __(
							'For example +, % or a unit.',
							'wir-mittendrin-core'
						) }
						value={ suffix }
						onChange={ ( next ) =>
							setAttributes( { suffix: next } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Count up when the number comes into view',
							'wir-mittendrin-core'
						) }
						help={
							countable
								? __(
										'Only for visitors who allow motion. The final number is always readable.',
										'wir-mittendrin-core'
									)
								: __(
										'This entry is not a whole number, so it is shown without counting.',
										'wir-mittendrin-core'
									)
						}
						checked={ animate }
						onChange={ ( next ) =>
							setAttributes( { animate: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<p className="wp-block-wir-mittendrin-counter__number">
					{ prefix }
					{ value }
					{ suffix }
				</p>
				<RichText
					tagName="p"
					className="wp-block-wir-mittendrin-counter__label"
					value={ label }
					onChange={ ( next ) => setAttributes( { label: next } ) }
					placeholder={ __(
						'What is counted, e.g. members',
						'wir-mittendrin-core'
					) }
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
				/>
			</div>
		</>
	);
}
