/**
 * Block „Vorher-Nachher“ (A14.10; ADR-031).
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InspectorControls,
	MediaPlaceholder,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	RangeControl,
	TextControl,
} from '@wordpress/components';
import metadata from './block.json';
import './style.scss';

function Picker( { which, attributes, setAttributes, label } ) {
	const url = attributes[ `${ which }Url` ];
	const pick = ( media ) =>
		setAttributes( {
			[ `${ which }Id` ]: media.id,
			[ `${ which }Url` ]: media.url,
			[ `${ which }Alt` ]: media.alt || '',
		} );
	if ( url ) {
		return (
			<div className="wp-block-wir-mittendrin-before-after__item">
				<img src={ url } alt={ attributes[ `${ which }Alt` ] } />
				<span className="wp-block-wir-mittendrin-before-after__label">
					{ attributes[ `${ which }Label` ] || label }
				</span>
				<Button
					variant="secondary"
					onClick={ () =>
						setAttributes( {
							[ `${ which }Id` ]: undefined,
							[ `${ which }Url` ]: '',
						} )
					}
				>
					{ __( 'Replace image', 'wir-mittendrin-core' ) }
				</Button>
			</div>
		);
	}
	return (
		<MediaPlaceholder
			labels={ { title: label } }
			accept="image/*"
			allowedTypes={ [ 'image' ] }
			onSelect={ pick }
		/>
	);
}

function Edit( { attributes, setAttributes } ) {
	const before = __( 'Before', 'wir-mittendrin-core' );
	const after = __( 'After', 'wir-mittendrin-core' );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Comparison', 'wir-mittendrin-core' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Label of the first image',
							'wir-mittendrin-core'
						) }
						placeholder={ before }
						value={ attributes.beforeLabel }
						onChange={ ( v ) =>
							setAttributes( { beforeLabel: v } )
						}
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Label of the second image',
							'wir-mittendrin-core'
						) }
						placeholder={ after }
						value={ attributes.afterLabel }
						onChange={ ( v ) => setAttributes( { afterLabel: v } ) }
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Alternative text of the first image',
							'wir-mittendrin-core'
						) }
						value={ attributes.beforeAlt }
						onChange={ ( v ) => setAttributes( { beforeAlt: v } ) }
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Alternative text of the second image',
							'wir-mittendrin-core'
						) }
						value={ attributes.afterAlt }
						onChange={ ( v ) => setAttributes( { afterAlt: v } ) }
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Starting position (%)',
							'wir-mittendrin-core'
						) }
						min={ 10 }
						max={ 90 }
						value={ attributes.position }
						onChange={ ( v ) => setAttributes( { position: v } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<figure { ...useBlockProps() }>
				<div className="wp-block-wir-mittendrin-before-after__images">
					<Picker
						which="before"
						label={ before }
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
					<Picker
						which="after"
						label={ after }
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
				</div>
			</figure>
		</>
	);
}

function save( { attributes } ) {
	const {
		beforeUrl,
		beforeAlt,
		afterUrl,
		afterAlt,
		beforeLabel,
		afterLabel,
		position,
		beforeId,
		afterId,
	} = attributes;
	return (
		<figure
			{ ...useBlockProps.save( {
				style: { '--wm-position': `${ position }%` },
			} ) }
		>
			<div className="wp-block-wir-mittendrin-before-after__images">
				<div className="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__before">
					{ beforeUrl && (
						<img
							src={ beforeUrl }
							alt={ beforeAlt }
							className={
								beforeId ? `wp-image-${ beforeId }` : undefined
							}
						/>
					) }
					<span className="wp-block-wir-mittendrin-before-after__label">
						{ beforeLabel }
					</span>
				</div>
				<div className="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__after">
					{ afterUrl && (
						<img
							src={ afterUrl }
							alt={ afterAlt }
							className={
								afterId ? `wp-image-${ afterId }` : undefined
							}
						/>
					) }
					<span className="wp-block-wir-mittendrin-before-after__label">
						{ afterLabel }
					</span>
				</div>
			</div>
		</figure>
	);
}

registerBlockType( metadata.name, { edit: Edit, save } );
