/**
 * Block „Formularfeld“ (A25.07–22): Beschriftung, Hilfetext, Platzhalter, Pflichtfeld,
 * Auswahlmöglichkeiten. Reihenfolge per Ziehen oder mit den Pfeilen der Block-Werkzeugleiste.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';
import metadata from './block.json';
import { slugify, optionsFromText } from './util';
import './editor.scss';

const CHOICES = [ 'select', 'choices' ];

function Preview( { attributes } ) {
	const { type, label, placeholder, options, help } = attributes;
	const required = attributes.required || type === 'privacy';
	const mark = required ? (
		<span className="wm-field__required" aria-hidden="true">
			{ ' *' }
		</span>
	) : null;
	const shown = label || __( '(no label yet)', 'wir-mittendrin-core' );
	if ( type === 'checkbox' || type === 'privacy' ) {
		return (
			<div className="wm-field__option">
				<input type="checkbox" disabled />
				<span>
					{ shown }
					{ mark }
				</span>
			</div>
		);
	}
	let control;
	if ( type === 'textarea' ) {
		control = <textarea disabled rows="3" placeholder={ placeholder } />;
	} else if ( type === 'select' ) {
		control = (
			<select disabled>
				<option>
					{ __( 'Please choose', 'wir-mittendrin-core' ) }
				</option>
			</select>
		);
	} else if ( type === 'choices' ) {
		control = ( options.length ? options : [ '…' ] ).map( ( o ) => (
			<div className="wm-field__option" key={ o }>
				<input type="checkbox" disabled />
				<span>{ o }</span>
			</div>
		) );
	} else {
		control = (
			<input
				type={
					{ email: 'email', phone: 'tel', date: 'date' }[ type ] ||
					'text'
				}
				disabled
				placeholder={ placeholder }
			/>
		);
	}
	return (
		<>
			<span className="wm-field__label">
				{ shown }
				{ mark }
			</span>
			{ help && <span className="wm-field__help">{ help }</span> }
			{ control }
		</>
	);
}

function Edit( { attributes, setAttributes } ) {
	const { type, label, name } = attributes;
	const blockProps = useBlockProps( {
		className: `wm-field wm-field--${ type }`,
	} );
	const setLabel = ( value ) => {
		const next = { label: value };
		// Der technische Name folgt der Beschriftung, solange er nicht von Hand geändert wurde.
		if ( ! name || name === slugify( label ) ) {
			next.name = slugify( value );
		}
		setAttributes( next );
	};
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Field', 'wir-mittendrin-core' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={
							type === 'privacy' || type === 'checkbox'
								? __(
										'Text next to the box',
										'wir-mittendrin-core'
									)
								: __( 'Label', 'wir-mittendrin-core' )
						}
						help={ __(
							'Visible above the field. Say clearly what you are asking for.',
							'wir-mittendrin-core'
						) }
						value={ label }
						onChange={ setLabel }
					/>
					{ type !== 'privacy' && (
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Required field',
								'wir-mittendrin-core'
							) }
							checked={ !! attributes.required }
							onChange={ ( required ) =>
								setAttributes( { required } )
							}
						/>
					) }
					{ type === 'privacy' && (
						<p className="components-base-control__help">
							{ __(
								'Always required. A link to your privacy policy (Settings › Privacy) is added automatically.',
								'wir-mittendrin-core'
							) }
						</p>
					) }
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Help text', 'wir-mittendrin-core' ) }
						help={ __(
							'Optional hint below the label, for example what the information is used for.',
							'wir-mittendrin-core'
						) }
						value={ attributes.help }
						onChange={ ( help ) => setAttributes( { help } ) }
					/>
					{ [ 'text', 'textarea', 'email', 'phone' ].includes(
						type
					) && (
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Placeholder', 'wir-mittendrin-core' ) }
							help={ __(
								'Example inside the empty field. Does not replace the label.',
								'wir-mittendrin-core'
							) }
							value={ attributes.placeholder }
							onChange={ ( placeholder ) =>
								setAttributes( { placeholder } )
							}
						/>
					) }
					{ CHOICES.includes( type ) && (
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __( 'Options', 'wir-mittendrin-core' ) }
							help={ __(
								'One option per line.',
								'wir-mittendrin-core'
							) }
							value={ attributes.options.join( '\n' ) }
							onChange={ ( text ) =>
								setAttributes( {
									options: optionsFromText( text ),
								} )
							}
						/>
					) }
					{ type === 'date' && (
						<>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								type="date"
								label={ __(
									'Earliest date',
									'wir-mittendrin-core'
								) }
								value={ attributes.min }
								onChange={ ( min ) => setAttributes( { min } ) }
							/>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								type="date"
								label={ __(
									'Latest date',
									'wir-mittendrin-core'
								) }
								value={ attributes.max }
								onChange={ ( max ) => setAttributes( { max } ) }
							/>
						</>
					) }
				</PanelBody>
				<PanelBody
					title={ __( 'Advanced', 'wir-mittendrin-core' ) }
					initialOpen={ false }
				>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Technical name', 'wir-mittendrin-core' ) }
						help={ __(
							'Used internally and in stored submissions. Lowercase letters, digits and dashes.',
							'wir-mittendrin-core'
						) }
						value={ name }
						onChange={ ( value ) =>
							setAttributes( { name: slugify( value ) } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Preview attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
