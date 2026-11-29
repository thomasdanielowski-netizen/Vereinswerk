/**
 * Block „Filter“ (Plan §12): Formular mit GET-Parametern für den umgebenden Abfrage-Loop.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { CheckboxControl, PanelBody, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes, context } ) {
	const blockProps = useBlockProps( { className: 'wm-filter' } );
	const postType = context.query?.postType || 'post';
	const taxonomies = useSelect(
		( select ) =>
			(
				select( coreStore ).getTaxonomies( {
					type: postType,
					per_page: -1,
				} ) || []
			).filter(
				( t ) =>
					t.visibility?.publicly_queryable !== false &&
					t.slug !== 'post_tag'
			),
		[ postType ]
	);
	const chosen = attributes.taxonomies.length
		? attributes.taxonomies
		: taxonomies.map( ( t ) => t.slug );
	const toggle = ( slug, on ) => {
		const next = taxonomies
			.map( ( t ) => t.slug )
			.filter( ( s ) => ( s === slug ? on : chosen.includes( s ) ) );
		setAttributes( {
			taxonomies: next.length === taxonomies.length ? [] : next,
		} );
	};
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Filter', 'wir-mittendrin-core' ) }>
					{ taxonomies.map( ( t ) => (
						<CheckboxControl
							key={ t.slug }
							__nextHasNoMarginBottom
							label={ t.name }
							checked={ chosen.includes( t.slug ) }
							onChange={ ( on ) => toggle( t.slug, on ) }
						/>
					) ) }
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Name for screen readers',
							'wir-mittendrin-core'
						) }
						placeholder={ __( 'Filter', 'wir-mittendrin-core' ) }
						value={ attributes.label }
						onChange={ ( label ) => setAttributes( { label } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ taxonomies
					.filter( ( t ) => chosen.includes( t.slug ) )
					.map( ( t ) => (
						<p className="wm-filter__field" key={ t.slug }>
							<label htmlFor={ `wm-filter-preview-${ t.slug }` }>
								{ t.labels?.singular_name || t.name }
							</label>
							<select
								id={ `wm-filter-preview-${ t.slug }` }
								disabled
							>
								<option>
									{ __( 'All', 'wir-mittendrin-core' ) }
								</option>
							</select>
						</p>
					) ) }
				<p className="wm-filter__actions">
					<button
						type="button"
						className="wp-element-button"
						disabled
					>
						{ __( 'Apply filter', 'wir-mittendrin-core' ) }
					</button>
				</p>
				{ ! taxonomies.length && (
					<p>
						{ __(
							'This content type has no categories to filter by.',
							'wir-mittendrin-core'
						) }
					</p>
				) }
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
