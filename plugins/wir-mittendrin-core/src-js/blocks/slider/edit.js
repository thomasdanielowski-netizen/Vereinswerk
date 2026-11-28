/**
 * Editor des Sliders: Slides verwalten, Darstellung und Verhalten mit Vererbung (E06.08).
 */
import { __, sprintf } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	useBlockProps,
	useInnerBlocksProps,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';
import { createBlock } from '@wordpress/blocks';
import { useDispatch } from '@wordpress/data';
import { cssVars, effectiveSettings, individualKeys } from './state';
import SlidesPanel from './slides-panel';

const globals = () => window.wirMittendrinSlider?.defaults || {};

function Inherited( { name, attributes, setAttributes } ) {
	if ( ! individualKeys( attributes ).includes( name ) ) {
		return (
			<p className="wm-slider-inherit">
				{ __( 'Global setting of the website', 'wir-mittendrin-core' ) }
			</p>
		);
	}
	return (
		<p className="wm-slider-inherit is-individual">
			{ __( 'Individual for this slider', 'wir-mittendrin-core' ) }{ ' ' }
			<Button
				variant="link"
				onClick={ () => setAttributes( { [ name ]: undefined } ) }
			>
				{ __( 'Use global setting', 'wir-mittendrin-core' ) }
			</Button>
		</p>
	);
}

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { type, label } = attributes;
	const s = effectiveSettings( attributes, globals() );
	const blockProps = useBlockProps( {
		className: `is-type-${ type || 'images' }`,
		style: cssVars( s ),
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-wir-mittendrin-slider__track' },
		{
			allowedBlocks:
				type === 'posts'
					? [ 'core/query' ]
					: [ 'wir-mittendrin/slide' ],
			orientation: 'horizontal',
			template:
				type === 'posts'
					? undefined
					: [
							[ 'wir-mittendrin/slide' ],
							[ 'wir-mittendrin/slide' ],
						],
		}
	);
	const { insertBlocks } = useDispatch( blockEditorStore );
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );
	const inherit = ( name ) => (
		<Inherited
			name={ name }
			attributes={ attributes }
			setAttributes={ setAttributes }
		/>
	);

	const addImages = ( media ) => {
		const list = Array.isArray( media ) ? media : [ media ];
		insertBlocks(
			list.map( ( m ) =>
				createBlock( 'wir-mittendrin/slide', {}, [
					createBlock( 'core/image', {
						id: m.id,
						url: m.url,
						alt: m.alt,
						sizeSlug: 'large',
					} ),
				] )
			),
			undefined,
			clientId,
			false
		);
	};

	return (
		<>
			{ type !== 'posts' && (
				<BlockControls>
					<ToolbarGroup>
						<MediaUploadCheck>
							<MediaUpload
								multiple
								gallery={ false }
								allowedTypes={ [ 'image' ] }
								onSelect={ addImages }
								render={ ( { open } ) => (
									<ToolbarButton onClick={ open }>
										{ __(
											'Add images',
											'wir-mittendrin-core'
										) }
									</ToolbarButton>
								) }
							/>
						</MediaUploadCheck>
					</ToolbarGroup>
				</BlockControls>
			) }
			<InspectorControls>
				{ type !== 'posts' && <SlidesPanel clientId={ clientId } /> }
				<PanelBody title={ __( 'Display', 'wir-mittendrin-core' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Name of the slider',
							'wir-mittendrin-core'
						) }
						help={ __(
							'Read out by screen readers, e.g. “Photos of the summer festival”.',
							'wir-mittendrin-core'
						) }
						value={ label }
						onChange={ set( 'label' ) }
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Visible slides on large screens',
							'wir-mittendrin-core'
						) }
						min={ 1 }
						max={ 5 }
						value={ s.perView }
						onChange={ set( 'perView' ) }
					/>
					{ inherit( 'perView' ) }
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Visible slides on tablets',
							'wir-mittendrin-core'
						) }
						min={ 1 }
						max={ 3 }
						value={ s.perViewTablet }
						onChange={ set( 'perViewTablet' ) }
					/>
					{ inherit( 'perViewTablet' ) }
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Visible slides on smartphones',
							'wir-mittendrin-core'
						) }
						min={ 1 }
						max={ 2 }
						value={ s.perViewMobile }
						onChange={ set( 'perViewMobile' ) }
					/>
					{ inherit( 'perViewMobile' ) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Space between slides',
							'wir-mittendrin-core'
						) }
						value={ s.gap }
						options={ [
							{
								value: '0',
								label: __( 'None', 'wir-mittendrin-core' ),
							},
							{
								value: '1rem',
								label: __( 'Small', 'wir-mittendrin-core' ),
							},
							{
								value: '1.5rem',
								label: __( 'Medium', 'wir-mittendrin-core' ),
							},
							{
								value: '2.5rem',
								label: __( 'Large', 'wir-mittendrin-core' ),
							},
						] }
						onChange={ set( 'gap' ) }
					/>
					{ inherit( 'gap' ) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Image aspect ratio',
							'wir-mittendrin-core'
						) }
						value={ s.aspectRatio }
						options={ [
							{
								value: '',
								label: __( 'Original', 'wir-mittendrin-core' ),
							},
							{ value: '16/9', label: '16:9' },
							{ value: '3/2', label: '3:2' },
							{ value: '4/3', label: '4:3' },
							{
								value: '1',
								label: __( 'Square', 'wir-mittendrin-core' ),
							},
							{
								value: '3/4',
								label: __(
									'Portrait 3:4',
									'wir-mittendrin-core'
								),
							},
						] }
						onChange={ set( 'aspectRatio' ) }
					/>
					{ inherit( 'aspectRatio' ) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Height', 'wir-mittendrin-core' ) }
						value={ s.height }
						options={ [
							{
								value: '',
								label: __( 'Automatic', 'wir-mittendrin-core' ),
							},
							{
								value: '40vh',
								label: __( 'Low', 'wir-mittendrin-core' ),
							},
							{
								value: '60vh',
								label: __( 'Medium', 'wir-mittendrin-core' ),
							},
							{
								value: '80vh',
								label: __( 'High', 'wir-mittendrin-core' ),
							},
						] }
						onChange={ set( 'height' ) }
					/>
					{ inherit( 'height' ) }
				</PanelBody>
				<PanelBody
					title={ __( 'Behaviour', 'wir-mittendrin-core' ) }
					initialOpen={ false }
				>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Play automatically',
							'wir-mittendrin-core'
						) }
						help={ __(
							'Off by default. If switched on, a clearly visible pause button appears, playback stops on mouse-over and focus, and never runs for visitors who reduce motion.',
							'wir-mittendrin-core'
						) }
						checked={ s.autoplay }
						onChange={ set( 'autoplay' ) }
					/>
					{ inherit( 'autoplay' ) }
					{ s.autoplay && (
						<>
							<RangeControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Seconds per slide',
									'wir-mittendrin-core'
								) }
								min={ 3 }
								max={ 15 }
								value={ Math.round( s.interval / 1000 ) }
								onChange={ ( v ) =>
									setAttributes( { interval: v * 1000 } )
								}
							/>
							{ inherit( 'interval' ) }
						</>
					) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Transition', 'wir-mittendrin-core' ) }
						value={ s.effect }
						options={ [
							{
								value: 'slide',
								label: __( 'Slide', 'wir-mittendrin-core' ),
							},
							{
								value: 'fade',
								label: __(
									'Fade (one slide at a time)',
									'wir-mittendrin-core'
								),
							},
						] }
						onChange={ set( 'effect' ) }
					/>
					{ inherit( 'effect' ) }
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Duration of the transition (ms)',
							'wir-mittendrin-core'
						) }
						min={ 200 }
						max={ 1200 }
						step={ 50 }
						value={ s.duration }
						onChange={ set( 'duration' ) }
					/>
					{ inherit( 'duration' ) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Start again after the last slide',
							'wir-mittendrin-core'
						) }
						checked={ s.loop }
						onChange={ set( 'loop' ) }
					/>
					{ inherit( 'loop' ) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Previous and next buttons',
							'wir-mittendrin-core'
						) }
						checked={ s.arrows }
						onChange={ set( 'arrows' ) }
					/>
					{ inherit( 'arrows' ) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Position dots', 'wir-mittendrin-core' ) }
						checked={ s.dots }
						onChange={ set( 'dots' ) }
					/>
					{ inherit( 'dots' ) }
					<p className="wm-slider-inherit">
						{ sprintf(
							/* translators: %s: Anzahl individueller Einstellungen. */
							__(
								'Individual settings: %s',
								'wir-mittendrin-core'
							),
							individualKeys( attributes ).length
						) }
					</p>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
