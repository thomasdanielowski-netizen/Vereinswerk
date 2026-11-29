/**
 * Block „Veranstaltungskalender“ (A20.19): Monatsansicht ohne JavaScript, serverseitig gerendert.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();
	const terms = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords(
				'taxonomy',
				'vw_event_category',
				{ per_page: 100, _fields: 'id,name,slug' }
			) || [],
		[]
	);
	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title={ __( 'Calendar', 'wir-mittendrin-core' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Category', 'wir-mittendrin-core' ) }
						value={ attributes.category }
						options={ [
							{
								value: '',
								label: __(
									'All events',
									'wir-mittendrin-core'
								),
							},
							...terms.map( ( t ) => ( {
								value: t.slug,
								label: t.name,
							} ) ),
						] }
						onChange={ ( category ) =>
							setAttributes( { category } )
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Heading level of the month',
							'wir-mittendrin-core'
						) }
						value={ String( attributes.headingLevel ) }
						options={ [ 2, 3, 4 ].map( ( n ) => ( {
							value: String( n ),
							label: `H${ n }`,
						} ) ) }
						onChange={ ( v ) =>
							setAttributes( { headingLevel: Number( v ) } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<ServerSideRender
				block={ metadata.name }
				attributes={ attributes }
			/>
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
