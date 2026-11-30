/**
 * Block „Downloads“ (A26.05–16; ADR-031): gespeichert wird eine einfache Linkliste, die ohne
 * Plugin lesbar bleibt. Format, Größe, Datum, Beschreibung und die Schaltfläche ergänzt der
 * Server beim Ausgeben aus der Mediathek (Plugin: Blocks::render_downloads).
 */
import { __, sprintf } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InspectorControls,
	MediaPlaceholder,
	MediaUpload,
	MediaUploadCheck,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import metadata from './block.json';
import './style.scss';

const fromMedia = ( media ) => ( {
	id: media.id,
	url: media.url,
	title: media.title || media.filename || media.url,
} );

function Edit( { attributes, setAttributes } ) {
	const { files } = attributes;
	const blockProps = useBlockProps();
	const setFiles = ( next ) => setAttributes( { files: next } );
	const move = ( index, by ) => {
		const next = [ ...files ];
		const [ item ] = next.splice( index, 1 );
		next.splice( index + by, 0, item );
		setFiles( next );
	};
	const toggles = [
		[ 'showTitle', __( 'Show document title', 'wir-mittendrin-core' ) ],
		[ 'showFormat', __( 'Show file format', 'wir-mittendrin-core' ) ],
		[ 'showSize', __( 'Show file size', 'wir-mittendrin-core' ) ],
		[ 'showDate', __( 'Show date of last update', 'wir-mittendrin-core' ) ],
		[
			'showDescription',
			__(
				'Show description from the media library',
				'wir-mittendrin-core'
			),
		],
		[ 'showButton', __( 'Show “Download” button', 'wir-mittendrin-core' ) ],
	];
	const inspector = (
		<InspectorControls>
			<PanelBody title={ __( 'Details', 'wir-mittendrin-core' ) }>
				{ toggles.map( ( [ key, label ] ) => (
					<ToggleControl
						key={ key }
						__nextHasNoMarginBottom
						label={ label }
						checked={ attributes[ key ] }
						onChange={ ( v ) => setAttributes( { [ key ]: v } ) }
					/>
				) ) }
				<p className="components-base-control__help">
					{ __(
						'Format, size, date and description are taken from the media library and always stay up to date.',
						'wir-mittendrin-core'
					) }
				</p>
			</PanelBody>
		</InspectorControls>
	);
	if ( files.length === 0 ) {
		return (
			<div { ...blockProps }>
				{ inspector }
				<MediaPlaceholder
					icon="download"
					labels={ {
						title: __( 'Downloads', 'wir-mittendrin-core' ),
						instructions: __(
							'Choose files from the media library or upload new ones, for example the statutes or a membership form as PDF.',
							'wir-mittendrin-core'
						),
					} }
					multiple
					onSelect={ ( media ) =>
						setFiles(
							( Array.isArray( media ) ? media : [ media ] ).map(
								fromMedia
							)
						)
					}
				/>
			</div>
		);
	}
	return (
		<div { ...blockProps }>
			{ inspector }
			<ul className="wp-block-wir-mittendrin-downloads__list">
				{ files.map( ( file, index ) => (
					<li
						key={ `${ file.id }-${ index }` }
						className="wp-block-wir-mittendrin-downloads__item"
					>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ sprintf(
								/* translators: %d: Nummer der Datei. */
								__( 'Name of file %d', 'wir-mittendrin-core' ),
								index + 1
							) }
							value={ file.title }
							onChange={ ( title ) =>
								setFiles(
									files.map( ( f, i ) =>
										i === index ? { ...f, title } : f
									)
								)
							}
						/>
						<div className="wp-block-wir-mittendrin-downloads__tools">
							<Button
								size="compact"
								variant="tertiary"
								disabled={ index === 0 }
								onClick={ () => move( index, -1 ) }
							>
								{ __( 'Move up', 'wir-mittendrin-core' ) }
							</Button>
							<Button
								size="compact"
								variant="tertiary"
								disabled={ index === files.length - 1 }
								onClick={ () => move( index, 1 ) }
							>
								{ __( 'Move down', 'wir-mittendrin-core' ) }
							</Button>
							<Button
								size="compact"
								variant="tertiary"
								isDestructive
								onClick={ () =>
									setFiles(
										files.filter( ( f, i ) => i !== index )
									)
								}
							>
								{ __( 'Remove', 'wir-mittendrin-core' ) }
							</Button>
						</div>
					</li>
				) ) }
			</ul>
			<MediaUploadCheck>
				<MediaUpload
					multiple
					onSelect={ ( media ) =>
						setFiles( [
							...files,
							...( Array.isArray( media )
								? media
								: [ media ]
							).map( fromMedia ),
						] )
					}
					render={ ( { open } ) => (
						<Button variant="secondary" onClick={ open }>
							{ __( 'Add files', 'wir-mittendrin-core' ) }
						</Button>
					) }
				/>
			</MediaUploadCheck>
		</div>
	);
}

function save( { attributes } ) {
	const { files } = attributes;
	if ( ! files.length ) {
		return null;
	}
	return (
		<div { ...useBlockProps.save() }>
			<ul className="wp-block-wir-mittendrin-downloads__list">
				{ files.map( ( file, index ) => (
					<li
						key={ index }
						className="wp-block-wir-mittendrin-downloads__item"
					>
						<a
							className="wp-block-wir-mittendrin-downloads__link"
							href={ file.url }
							data-id={ file.id || undefined }
						>
							{ file.title }
						</a>
					</li>
				) ) }
			</ul>
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save } );
