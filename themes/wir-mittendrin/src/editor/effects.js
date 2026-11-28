/**
 * Bewegung und Smartphone-Bildfokus im Editor (ADR-032).
 *
 * Gespeichert wird nur im Block-Kommentar; ausgegeben wird beim Rendern (`inc/Design/Effects.php`).
 */
import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';
import {
	Button,
	FocalPointPicker,
	PanelBody,
	SelectControl,
} from '@wordpress/components';

const config = window.wirMittendrinEditor || { mode: 'beginner' };

export const ANIMATED_BLOCKS = [
	'core/group',
	'core/columns',
	'core/column',
	'core/image',
	'core/cover',
	'core/media-text',
	'core/gallery',
	'core/heading',
	'core/buttons',
];

export const FOCAL_BLOCKS = [ 'core/cover', 'core/image', 'core/media-text' ];

const IMAGE_BLOCKS = [
	'core/image',
	'core/cover',
	'core/media-text',
	'core/gallery',
];

/**
 * Wählbare Effekte für einen Block (Einsteiger: nur „sanft einblenden“).
 *
 * @param {string}  name   Blockname.
 * @param {boolean} expert Expertenmodus.
 * @return {Array<{value:string,label:string}>} Optionen.
 */
export function effectOptions( name, expert ) {
	const options = [
		{ value: '', label: __( 'No animation', 'wir-mittendrin' ) },
		{ value: 'fade', label: __( 'Fade in gently', 'wir-mittendrin' ) },
	];
	if ( ! expert ) {
		return options;
	}
	options.push( {
		value: 'slide-up',
		label: __( 'Slide in gently', 'wir-mittendrin' ),
	} );
	if ( [ 'core/group', 'core/column' ].includes( name ) ) {
		options.push( {
			value: 'lift',
			label: __( 'Lift slightly on hover (cards)', 'wir-mittendrin' ),
		} );
	}
	if ( IMAGE_BLOCKS.includes( name ) || name === 'core/group' ) {
		options.push( {
			value: 'zoom',
			label: __( 'Zoom image slightly on hover', 'wir-mittendrin' ),
		} );
	}
	return options;
}

/**
 * Bildadresse eines Blocks für die Fokus-Vorschau.
 *
 * @param {string} name       Blockname.
 * @param {Object} attributes Attribute.
 * @return {string} URL oder ''.
 */
export function imageUrlOf( name, attributes ) {
	if ( name === 'core/media-text' ) {
		return attributes.mediaType === 'image'
			? attributes.mediaUrl || ''
			: '';
	}
	return attributes.url || '';
}

addFilter(
	'blocks.registerBlockType',
	'wir-mittendrin/effects-attributes',
	( settings, name ) => {
		const attributes = { ...settings.attributes };
		if ( ANIMATED_BLOCKS.includes( name ) ) {
			attributes.wirMittendrinAnimation = { type: 'string' };
		}
		if ( FOCAL_BLOCKS.includes( name ) ) {
			attributes.wirMittendrinFocalMobile = { type: 'object' };
			attributes.wirMittendrinMobileImage = { type: 'object' };
		}
		return { ...settings, attributes };
	}
);

function MotionPanel( { name, attributes, setAttributes } ) {
	const expert = config.mode === 'expert';
	const options = effectOptions( name, expert );
	const value = attributes.wirMittendrinAnimation || '';
	// Ein im Expertenmodus gewählter Effekt bleibt erhalten und wird angezeigt.
	if ( value && ! options.some( ( option ) => option.value === value ) ) {
		options.push( {
			value,
			label: __( 'Effect chosen in expert mode', 'wir-mittendrin' ),
		} );
	}
	return (
		<PanelBody
			title={ __( 'Motion', 'wir-mittendrin' ) }
			initialOpen={ false }
		>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Animation', 'wir-mittendrin' ) }
				help={ __(
					'Gentle and optional. Visitors who reduce motion in their system settings see the content without animation. The website can switch all animations off (Design the website › Motion and sliders).',
					'wir-mittendrin'
				) }
				value={ value }
				options={ options }
				onChange={ ( next ) =>
					setAttributes( {
						wirMittendrinAnimation: next || undefined,
					} )
				}
			/>
		</PanelBody>
	);
}

function MobileImagePanel( { name, attributes, setAttributes } ) {
	const url = imageUrlOf( name, attributes );
	const own = attributes.wirMittendrinMobileImage;
	const focal = attributes.wirMittendrinFocalMobile;
	const previewUrl = own?.url || url;
	return (
		<PanelBody
			title={ __( 'Image on smartphones', 'wir-mittendrin' ) }
			initialOpen={ false }
		>
			<p className="vw-effects__help">
				{ __(
					'Choose which part of the image stays visible on small screens, or use a different image there.',
					'wir-mittendrin'
				) }
			</p>
			{ previewUrl ? (
				<FocalPointPicker
					__nextHasNoMarginBottom
					label={ __(
						'Focus point on smartphones',
						'wir-mittendrin'
					) }
					url={ previewUrl }
					value={ focal || { x: 0.5, y: 0.5 } }
					onChange={ ( next ) =>
						setAttributes( { wirMittendrinFocalMobile: next } )
					}
				/>
			) : (
				<p>{ __( 'Choose an image first.', 'wir-mittendrin' ) }</p>
			) }
			{ focal && (
				<Button
					variant="link"
					onClick={ () =>
						setAttributes( { wirMittendrinFocalMobile: undefined } )
					}
				>
					{ __(
						'Use the same focus as on large screens',
						'wir-mittendrin'
					) }
				</Button>
			) }
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ own?.id }
					onSelect={ ( media ) =>
						setAttributes( {
							wirMittendrinMobileImage: {
								id: media.id,
								url: media.url,
							},
						} )
					}
					render={ ( { open } ) => (
						<div className="vw-effects__mobile-image">
							<Button variant="secondary" onClick={ open }>
								{ own
									? __(
											'Replace smartphone image',
											'wir-mittendrin'
										)
									: __(
											'Use a different image on smartphones',
											'wir-mittendrin'
										) }
							</Button>
							{ own && (
								<Button
									variant="link"
									isDestructive
									onClick={ () =>
										setAttributes( {
											wirMittendrinMobileImage: undefined,
										} )
									}
								>
									{ __(
										'Remove smartphone image',
										'wir-mittendrin'
									) }
								</Button>
							) }
						</div>
					) }
				/>
			</MediaUploadCheck>
		</PanelBody>
	);
}

const withEffectControls = createHigherOrderComponent(
	( BlockEdit ) =>
		function WirMittendrinEffects( props ) {
			const animated = ANIMATED_BLOCKS.includes( props.name );
			const focal = FOCAL_BLOCKS.includes( props.name );
			if ( ! props.isSelected || ( ! animated && ! focal ) ) {
				return <BlockEdit { ...props } />;
			}
			return (
				<>
					<BlockEdit { ...props } />
					<InspectorControls>
						{ focal && <MobileImagePanel { ...props } /> }
						{ animated && <MotionPanel { ...props } /> }
					</InspectorControls>
				</>
			);
		},
	'withWirMittendrinEffectControls'
);

addFilter(
	'editor.BlockEdit',
	'wir-mittendrin/effects-controls',
	withEffectControls
);
