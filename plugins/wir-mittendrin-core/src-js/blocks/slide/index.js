/**
 * Block „Slide“: eine Folie im Slider (A12, E06; ADR-031).
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InnerBlocks,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import metadata from './block.json';

const TEMPLATE = [
	[ 'core/image', { sizeSlug: 'large' } ],
	[
		'core/paragraph',
		{ placeholder: __( 'Caption (optional)', 'wir-mittendrin-core' ) },
	],
];

function Edit( { attributes } ) {
	const blockProps = useBlockProps( {
		className: attributes.isHidden ? 'is-slide-hidden' : undefined,
	} );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: TEMPLATE,
		templateLock: false,
	} );
	return <div { ...innerBlocksProps } />;
}

function save( { attributes } ) {
	const blockProps = useBlockProps.save( {
		className: attributes.isHidden ? 'is-slide-hidden' : undefined,
	} );
	return (
		<div { ...blockProps }>
			<InnerBlocks.Content />
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save } );
