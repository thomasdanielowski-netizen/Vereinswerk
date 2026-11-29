/**
 * Block „Angaben“ (ADR-034): Steckbrief eines Projekts, einer Veranstaltung, einer Person oder
 * eines Partners. Ausgabe auf dem Server (Modules\Details); im Editor als Vorschau.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	CheckboxControl,
	PanelBody,
	Placeholder,
	SelectControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import { FIELDS, LABELS } from './fields';
import './style.scss';

function Edit( { attributes, setAttributes, context } ) {
	const blockProps = useBlockProps();
	const type = context.postType;
	const available = FIELDS[ type ] || [];
	const chosen = attributes.fields.length
		? attributes.fields
		: available.filter( ( f ) => f !== 'gallery' );
	const toggle = ( field, on ) => {
		const next = available.filter( ( f ) =>
			f === field ? on : chosen.includes( f )
		);
		setAttributes( {
			fields: next.length === available.length ? [] : next,
		} );
	};
	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title={ __( 'Details', 'wir-mittendrin-core' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Layout', 'wir-mittendrin-core' ) }
						value={ attributes.layout }
						options={ [
							{
								value: 'list',
								label: __(
									'List with labels',
									'wir-mittendrin-core'
								),
							},
							{
								value: 'inline',
								label: __(
									'One line (for cards)',
									'wir-mittendrin-core'
								),
							},
						] }
						onChange={ ( layout ) => setAttributes( { layout } ) }
					/>
					{ available.map( ( field ) => (
						<CheckboxControl
							key={ field }
							__nextHasNoMarginBottom
							label={ LABELS()[ field ] }
							checked={ chosen.includes( field ) }
							onChange={ ( on ) => toggle( field, on ) }
						/>
					) ) }
				</PanelBody>
			</InspectorControls>
			{ available.length ? (
				<ServerSideRender
					block={ metadata.name }
					attributes={ attributes }
					urlQueryArgs={ { post_id: context.postId } }
					EmptyResponsePlaceholder={ () => (
						<p className="wm-details__empty">
							{ __(
								'No details entered yet. Fill them in on the right side of the editor of this entry.',
								'wir-mittendrin-core'
							) }
						</p>
					) }
				/>
			) : (
				<Placeholder
					icon="list-view"
					label={ __( 'Details', 'wir-mittendrin-core' ) }
					instructions={ __(
						'Use this block in a project, event, person or partner, or inside a query loop showing them.',
						'wir-mittendrin-core'
					) }
				/>
			) }
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
