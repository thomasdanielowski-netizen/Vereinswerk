/**
 * Block „Fortschritt“ (A18.30/31): nur echte Projektdaten; ohne Ziel keine Ausgabe.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { ComboboxControl, PanelBody, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes, context } ) {
	const blockProps = useBlockProps();
	const inProject = context.postType === 'vw_project';
	const projects = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', 'vw_project', {
				per_page: 100,
				_fields: 'id,title',
				status: 'publish',
			} ) || [],
		[]
	);
	const id = attributes.projectId || ( inProject ? context.postId : 0 );
	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title={ __( 'Project', 'wir-mittendrin-core' ) }>
					<ComboboxControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Project', 'wir-mittendrin-core' ) }
						help={ __(
							'Empty: the project this block is in.',
							'wir-mittendrin-core'
						) }
						value={ attributes.projectId || null }
						options={ projects.map( ( p ) => ( {
							value: p.id,
							label: p.title?.rendered || `#${ p.id }`,
						} ) ) }
						onChange={ ( v ) =>
							setAttributes( { projectId: Number( v ) || 0 } )
						}
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Label', 'wir-mittendrin-core' ) }
						placeholder={ __(
							'Funding progress',
							'wir-mittendrin-core'
						) }
						value={ attributes.label }
						onChange={ ( label ) => setAttributes( { label } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<ServerSideRender
				block={ metadata.name }
				attributes={ attributes }
				urlQueryArgs={ { post_id: id || undefined } }
				EmptyResponsePlaceholder={ () => (
					<p className="wm-progress__empty">
						{ __(
							'No funding goal entered for this project, so nothing is shown on the website.',
							'wir-mittendrin-core'
						) }
					</p>
				) }
			/>
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
