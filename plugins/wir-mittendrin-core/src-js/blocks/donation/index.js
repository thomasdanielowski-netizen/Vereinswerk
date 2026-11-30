/**
 * Block „Spendenbox“ (A23): Vorschau über den Server, Einstellungen in der Seitenleiste.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import './style.scss';

function Empty() {
	return (
		<p className="wm-donation__empty">
			{ __(
				'Enter the bank details under “Manage website › Organisation details” – then they appear here.',
				'wir-mittendrin-core'
			) }
		</p>
	);
}

function Edit( { attributes, setAttributes, context } ) {
	const blockProps = useBlockProps();
	const toggle = ( name, label, help ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			checked={ !! attributes[ name ] }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
		/>
	);
	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Donation box', 'wir-mittendrin-core' ) }
				>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Purpose of payment',
							'wir-mittendrin-core'
						) }
						help={ __(
							'Empty: the default from “Manage website › Donations”; on project pages with the project name.',
							'wir-mittendrin-core'
						) }
						value={ attributes.purpose }
						onChange={ ( purpose ) => setAttributes( { purpose } ) }
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Example amounts', 'wir-mittendrin-core' ) }
						help={ __(
							'For example “25, 50, 100”. Shown as a suggestion only – never as donations received.',
							'wir-mittendrin-core'
						) }
						value={ attributes.amounts }
						onChange={ ( amounts ) => setAttributes( { amounts } ) }
					/>
					{ toggle(
						'showQr',
						__( 'QR code for banking apps', 'wir-mittendrin-core' )
					) }
					{ toggle(
						'showLinks',
						__(
							'PayPal and donation platforms',
							'wir-mittendrin-core'
						)
					) }
					{ toggle(
						'showNotes',
						__(
							'Notes on donation receipts and charitable status',
							'wir-mittendrin-core'
						)
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender
					block={ metadata.name }
					attributes={ attributes }
					urlQueryArgs={ { post_id: context.postId } }
					EmptyResponsePlaceholder={ Empty }
				/>
			</div>
		</>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
