/**
 * Block „Zur ausführlichen Fassung“ (Ergänzung W07): Weg zurück von einer Fassung in
 * Einfacher oder Leichter Sprache, auch ohne Werkzeugleiste. Ausgabe auf dem Server.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import metadata from './block.json';

function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( { className: 'wm-original-version' } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Link', 'wir-mittendrin-core' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Link text', 'wir-mittendrin-core' ) }
						placeholder={ __(
							'To the full version',
							'wir-mittendrin-core'
						) }
						value={ attributes.label }
						onChange={ ( label ) => setAttributes( { label } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<p { ...blockProps }>
				<a href="#wm-original-version" aria-disabled="true">
					{ attributes.label ||
						__( 'To the full version', 'wir-mittendrin-core' ) }
				</a>
				<br />
				<small>
					{ __(
						'Shown only when this page is assigned as a version in plain or easy-to-read language of another page.',
						'wir-mittendrin-core'
					) }
				</small>
			</p>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
