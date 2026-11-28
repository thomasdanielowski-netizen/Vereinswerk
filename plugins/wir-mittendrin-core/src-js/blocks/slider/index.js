/**
 * Block „Slider“ (A12, E06; ADR-031).
 */
import { __ } from '@wordpress/i18n';
import { createBlock, registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import save from './save';
import './style.scss';
import './editor.scss';

const slide = ( inner ) => [ 'wir-mittendrin/slide', {}, inner ];
const image = [ 'core/image', { sizeSlug: 'large' } ];
const text = ( placeholder ) => [ 'core/paragraph', { placeholder } ];

const variations = [
	{
		name: 'images',
		title: __( 'Image slideshow', 'wir-mittendrin-core' ),
		description: __(
			'Photos one after the other, with optional caption.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'images' },
		innerBlocks: [
			slide( [ image ] ),
			slide( [ image ] ),
			slide( [ image ] ),
		],
		isDefault: true,
	},
	{
		name: 'hero',
		title: __( 'Hero slideshow', 'wir-mittendrin-core' ),
		description: __(
			'Large header images with heading and button, for the top of a page.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'hero', align: 'full' },
		innerBlocks: [
			slide( [
				[
					'core/cover',
					{ dimRatio: 40 },
					[ [ 'core/heading', { level: 2 } ] ],
				],
			] ),
			slide( [
				[
					'core/cover',
					{ dimRatio: 40 },
					[ [ 'core/heading', { level: 2 } ] ],
				],
			] ),
		],
	},
	{
		name: 'image-text',
		title: __( 'Image and text slideshow', 'wir-mittendrin-core' ),
		description: __(
			'Image beside text, one slide at a time.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'image-text' },
		innerBlocks: [
			slide( [ [ 'core/media-text', {} ] ] ),
			slide( [ [ 'core/media-text', {} ] ] ),
		],
	},
	{
		name: 'cards',
		title: __( 'Card carousel', 'wir-mittendrin-core' ),
		description: __(
			'Several cards side by side that can be scrolled.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'cards', perView: 3, perViewTablet: 2 },
		innerBlocks: [ 1, 2, 3, 4 ].map( () =>
			slide( [
				[
					'core/group',
					{ className: 'is-style-karte' },
					[ image, [ 'core/heading', { level: 3 } ], text( '' ) ],
				],
			] )
		),
	},
	{
		name: 'info',
		title: __( 'Information box carousel', 'wir-mittendrin-core' ),
		description: __(
			'Boxes with short information, several visible at once.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'info', perView: 3, perViewTablet: 2 },
		innerBlocks: [ 1, 2, 3, 4 ].map( () =>
			slide( [
				[
					'core/group',
					{ className: 'is-style-karte-flaeche' },
					[ [ 'core/heading', { level: 3 } ], text( '' ) ],
				],
			] )
		),
	},
	{
		name: 'posts',
		title: __( 'Post carousel', 'wir-mittendrin-core' ),
		description: __(
			'The latest posts, updated automatically.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'posts', perView: 3, perViewTablet: 2 },
		innerBlocks: [
			[
				'core/query',
				{
					query: {
						perPage: 6,
						pages: 0,
						offset: 0,
						postType: 'post',
						order: 'desc',
						orderBy: 'date',
						inherit: false,
					},
				},
				[
					[
						'core/post-template',
						{},
						[
							[
								'core/post-featured-image',
								{ isLink: true, aspectRatio: '4/3' },
							],
							[ 'core/post-title', { level: 3, isLink: true } ],
							[ 'core/post-excerpt', { excerptLength: 18 } ],
						],
					],
				],
			],
		],
	},
	{
		name: 'quotes',
		title: __( 'Quote carousel', 'wir-mittendrin-core' ),
		description: __(
			'Short quotes, one after the other.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'quotes' },
		innerBlocks: [
			slide( [ [ 'core/quote', {}, [ text( '' ) ] ] ] ),
			slide( [ [ 'core/quote', {}, [ text( '' ) ] ] ] ),
		],
	},
	{
		name: 'testimonials',
		title: __( 'Testimonials', 'wir-mittendrin-core' ),
		description: __(
			'Photo, quote and name of members or partners.',
			'wir-mittendrin-core'
		),
		attributes: { type: 'testimonials', perView: 2, perViewTablet: 1 },
		innerBlocks: [ 1, 2, 3 ].map( () =>
			slide( [
				[
					'core/group',
					{ className: 'is-style-karte wm-box--avatar' },
					[ image, [ 'core/quote', {}, [ text( '' ) ] ] ],
				],
			] )
		),
	},
];
variations.forEach( ( v ) => {
	v.scope = [ 'inserter', 'block', 'transform' ];
	v.isActive = ( attributes ) => attributes.type === v.attributes.type;
} );

const WRAPPABLE = [
	'core/group',
	'core/cover',
	'core/media-text',
	'core/image',
	'core/column',
	'core/quote',
];

const transforms = {
	from: [
		{
			// E06.03: vorhandene Karten oder Abschnitte als Slides übernehmen.
			type: 'block',
			isMultiBlock: true,
			blocks: WRAPPABLE,
			__experimentalConvert: ( blocks ) =>
				createBlock(
					metadata.name,
					{
						type: blocks.every( ( b ) => b.name === 'core/image' )
							? 'images'
							: 'cards',
					},
					blocks.map( ( b ) =>
						createBlock( 'wir-mittendrin/slide', {}, [
							createBlock( b.name, b.attributes, b.innerBlocks ),
						] )
					)
				),
		},
		{
			// Galerie als Bild-Slideshow.
			type: 'block',
			blocks: [ 'core/gallery' ],
			transform: ( attributes, innerBlocks ) =>
				createBlock(
					metadata.name,
					{ type: 'images' },
					innerBlocks.map( ( img ) =>
						createBlock( 'wir-mittendrin/slide', {}, [
							createBlock( 'core/image', img.attributes ),
						] )
					)
				),
		},
	],
};

registerBlockType( metadata.name, {
	edit: Edit,
	save,
	variations,
	transforms,
} );
