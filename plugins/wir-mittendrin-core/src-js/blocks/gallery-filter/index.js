/**
 * Block „Galerie mit Filter“ (A14.11, A14.12; ADR-031): umschließt eine Galerie von Core.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InnerBlocks,
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import metadata from './block.json';
import './style.scss';

function Edit() {
	const innerBlocksProps = useInnerBlocksProps( useBlockProps(), {
		allowedBlocks: [ 'core/gallery' ],
		template: [ [ 'core/gallery', { linkTo: 'none' } ] ],
		templateLock: 'all',
	} );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Filter', 'wir-mittendrin-core' ) }>
					<p>
						{ __(
							'The filter buttons are created from the image categories. Assign one or more categories to each image in the media library (field “Image categories”). Images without a category are only shown under “All”.',
							'wir-mittendrin-core'
						) }
					</p>
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
		</>
	);
}

function save() {
	return (
		<div { ...useBlockProps.save() }>
			<InnerBlocks.Content />
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save } );
