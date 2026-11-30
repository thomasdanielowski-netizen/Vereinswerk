/**
 * Panel „Box-Darstellung“ (A13.20–33): Ecken, Lage von Bild und Icon, gleich hohe Boxen.
 * Die Oberfläche (Rahmen, Fläche, Schatten, schlicht) wählt man unter „Stile“.
 */
import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import {
	isBox,
	isCardGrid,
	variantOf,
	withEqualHeight,
	withVariant,
	tokens,
} from './box-variants';

function BoxPanel( { attributes, setAttributes } ) {
	const { className } = attributes;
	const set = ( group ) => ( value ) =>
		setAttributes( { className: withVariant( className, group, value ) } );
	return (
		<PanelBody
			title={ __( 'Box layout', 'wir-mittendrin' ) }
			initialOpen={ false }
		>
			<p className="vw-effects__help">
				{ __(
					'Frame, tinted surface or shadow: choose under “Styles”. Here you decide on corners and the position of image and icon.',
					'wir-mittendrin'
				) }
			</p>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Corners', 'wir-mittendrin' ) }
				value={ variantOf( className, 'corners' ) }
				options={ [
					{
						value: '',
						label: __( 'As in the design', 'wir-mittendrin' ),
					},
					{
						value: 'wm-box--round',
						label: __( 'Rounded', 'wir-mittendrin' ),
					},
					{
						value: 'wm-box--square',
						label: __( 'Square', 'wir-mittendrin' ),
					},
				] }
				onChange={ set( 'corners' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Image', 'wir-mittendrin' ) }
				help={ __(
					'Applies to an image placed first in the box.',
					'wir-mittendrin'
				) }
				value={ variantOf( className, 'media' ) }
				options={ [
					{
						value: '',
						label: __( 'Above the text', 'wir-mittendrin' ),
					},
					{
						value: 'wm-box--media-side',
						label: __( 'Beside the text', 'wir-mittendrin' ),
					},
					{
						value: 'wm-box--media-behind',
						label: __( 'Text on the image', 'wir-mittendrin' ),
					},
					{
						value: 'wm-box--avatar',
						label: __( 'Round photo (people)', 'wir-mittendrin' ),
					},
				] }
				onChange={ set( 'media' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Icon', 'wir-mittendrin' ) }
				help={ __(
					'Applies to an icon placed first in the box.',
					'wir-mittendrin'
				) }
				value={ variantOf( className, 'icon' ) }
				options={ [
					{
						value: '',
						label: __( 'Above the text', 'wir-mittendrin' ),
					},
					{
						value: 'wm-box--icon-side',
						label: __( 'Beside the text', 'wir-mittendrin' ),
					},
				] }
				onChange={ set( 'icon' ) }
			/>
		</PanelBody>
	);
}

function GridPanel( { attributes, setAttributes } ) {
	const equal = ! tokens( attributes.className ).includes(
		'wm-cards--natural'
	);
	return (
		<PanelBody
			title={ __( 'Boxes in this grid', 'wir-mittendrin' ) }
			initialOpen={ false }
		>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Same height for all boxes', 'wir-mittendrin' ) }
				help={ __(
					'Headings, texts and buttons line up, even with texts of different length. Nothing is cut off.',
					'wir-mittendrin'
				) }
				checked={ equal }
				onChange={ ( next ) =>
					setAttributes( {
						className: withEqualHeight(
							attributes.className,
							next
						),
					} )
				}
			/>
		</PanelBody>
	);
}

const withBoxPanel = createHigherOrderComponent(
	( BlockEdit ) =>
		function WirMittendrinBoxPanel( props ) {
			if ( ! props.isSelected ) {
				return <BlockEdit { ...props } />;
			}
			const box = isBox( props.name, props.attributes.className );
			const grid = isCardGrid( props.name, props.attributes );
			if ( ! box && ! grid ) {
				return <BlockEdit { ...props } />;
			}
			return (
				<>
					<BlockEdit { ...props } />
					<InspectorControls>
						{ box && <BoxPanel { ...props } /> }
						{ grid && <GridPanel { ...props } /> }
					</InspectorControls>
				</>
			);
		},
	'withWirMittendrinBoxPanel'
);

addFilter( 'editor.BlockEdit', 'wir-mittendrin/box-panel', withBoxPanel );
