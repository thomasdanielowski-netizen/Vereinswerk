/**
 * Block „Formular“: ein vorhandenes Formular auswählen oder ein neues aus einer Vorlage anlegen
 * (Kontakt, Mitgliedschaftsanfrage, Beitrittsantrag, Veranstaltungsanfrage, Ehrenamt, individuell).
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	BlockControls,
	InspectorControls,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	Placeholder,
	SelectControl,
	Spinner,
	TextControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import './style.scss';
import './editor.scss';

function useForms() {
	const [ data, setData ] = useState( null );
	const [ version, setVersion ] = useState( 0 );
	useEffect( () => {
		apiFetch( { path: '/wir-mittendrin/v1/forms' } )
			.then( setData )
			.catch( () => setData( { forms: [], kinds: [], error: true } ) );
	}, [ version ] );
	return [ data, () => setVersion( ( v ) => v + 1 ) ];
}

function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();
	const [ data, reload ] = useForms();
	const [ kind, setKind ] = useState( attributes.kind || 'contact' );
	const [ title, setTitle ] = useState( '' );
	const [ busy, setBusy ] = useState( false );
	const [ error, setError ] = useState( '' );
	// Ohne gewähltes Formular: erstes Formular der Art aus der Vorlage (wie auf der Webseite).
	const current = attributes.formId
		? data?.forms?.find( ( f ) => f.id === attributes.formId )
		: ( data?.forms || [] )
				.filter(
					( f ) => !! attributes.kind && f.kind === attributes.kind
				)
				.sort( ( a, b ) => a.id - b.id )[ 0 ];

	const create = () => {
		setBusy( true );
		setError( '' );
		apiFetch( {
			path: '/wir-mittendrin/v1/forms',
			method: 'POST',
			data: { kind, title },
		} )
			.then( ( result ) => {
				setAttributes( { formId: result.id } );
				reload();
			} )
			.catch( ( e ) => setError( e.message ) )
			.finally( () => setBusy( false ) );
	};

	if ( ! data ) {
		return (
			<div { ...blockProps }>
				<Spinner />
			</div>
		);
	}
	const choose = (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ __( 'Form', 'wir-mittendrin-core' ) }
			value={ String( attributes.formId || current?.id || '' ) }
			options={ [
				{
					value: '',
					label: __( 'Choose a form', 'wir-mittendrin-core' ),
				},
				...data.forms.map( ( f ) => ( {
					value: String( f.id ),
					label: f.title,
				} ) ),
			] }
			onChange={ ( value ) =>
				setAttributes( { formId: Number( value ) || 0 } )
			}
		/>
	);

	if ( ! current ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon="feedback"
					label={ __( 'Form', 'wir-mittendrin-core' ) }
					instructions={ __(
						'Choose an existing form or create a new one from a template. You can change the fields afterwards.',
						'wir-mittendrin-core'
					) }
				>
					<div className="wm-form-setup">
						{ data.forms.length > 0 && choose }
						{ data.kinds.length > 0 && (
							<>
								<SelectControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									label={ __(
										'New form from template',
										'wir-mittendrin-core'
									) }
									value={ kind }
									options={ data.kinds.map( ( k ) => ( {
										value: k.id,
										label: k.label,
									} ) ) }
									help={
										data.kinds.find(
											( k ) => k.id === kind
										)?.description
									}
									onChange={ setKind }
								/>
								<TextControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									label={ __(
										'Name of the form (optional)',
										'wir-mittendrin-core'
									) }
									value={ title }
									onChange={ setTitle }
								/>
								<Button
									variant="primary"
									onClick={ create }
									isBusy={ busy }
									disabled={ busy }
								>
									{ __(
										'Create form',
										'wir-mittendrin-core'
									) }
								</Button>
							</>
						) }
						{ error && <p role="alert">{ error }</p> }
					</div>
				</Placeholder>
			</div>
		);
	}

	return (
		<>
			<BlockControls>
				{ current.edit && (
					<ToolbarGroup>
						<ToolbarButton href={ current.edit } target="_blank">
							{ __( 'Edit fields', 'wir-mittendrin-core' ) }
						</ToolbarButton>
					</ToolbarGroup>
				) }
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Form', 'wir-mittendrin-core' ) }>
					{ choose }
					<p className="components-base-control__help">
						{ __(
							'Fields, recipients and the confirmation message are set in the form itself (“Edit fields”). Changes apply wherever the form is used.',
							'wir-mittendrin-core'
						) }
					</p>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender
					block={ metadata.name }
					attributes={ {
						formId: attributes.formId,
						kind: attributes.kind,
					} }
				/>
			</div>
		</>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
