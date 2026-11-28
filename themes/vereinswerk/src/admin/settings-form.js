/**
 * Generisches Einstellungsformular auf Basis der Registry (Entwurf → Veröffentlichen, ADR-022 Sperren).
 * Gestaltung bewusst schlicht – die Premium-Oberfläche folgt nach den UX-Entwürfen (Phase 4a).
 */
import apiFetch from '@wordpress/api-fetch';
import {
	Button,
	Flex,
	Notice,
	Spinner,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useCallback, useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

function request( path, method, etag, data ) {
	return apiFetch( {
		path: `/vereinswerk/v1/settings/${ path }`,
		method,
		data,
		headers: etag ? { 'If-Match': `"${ etag }"` } : {},
	} );
}

export default function SettingsForm( { section } ) {
	const [ state, setState ] = useState( null );
	const [ values, setValues ] = useState( {} );
	const [ dirty, setDirty ] = useState( false );
	const [ busy, setBusy ] = useState( false );
	const [ notice, setNotice ] = useState( null );

	const load = useCallback( async () => {
		const data = await request( section, 'GET' );
		setState( data );
		setValues( data.effective );
		setDirty( false );
	}, [ section ] );

	useEffect( () => {
		load().catch( ( error ) =>
			setNotice( { status: 'error', text: error.message } )
		);
	}, [ load ] );

	// Warnung bei ungespeicherten Änderungen (E5).
	useEffect( () => {
		const warn = ( event ) => {
			if ( dirty ) {
				event.preventDefault();
				event.returnValue = '';
			}
		};
		window.addEventListener( 'beforeunload', warn );
		return () => window.removeEventListener( 'beforeunload', warn );
	}, [ dirty ] );

	const run = async ( action ) => {
		setBusy( true );
		setNotice( null );
		try {
			const data = await action();
			setState( data );
			setValues( data.effective );
			setDirty( false );
			return data;
		} catch ( error ) {
			setNotice( {
				status: 'error',
				text: error.message,
				conflict: error.code === 'vereinswerk_conflict',
			} );
			return null;
		} finally {
			setBusy( false );
		}
	};

	if ( ! state ) {
		return notice ? (
			<Notice status="error" isDismissible={ false }>
				{ notice.text }
			</Notice>
		) : (
			<Spinner />
		);
	}

	const changedValues = Object.fromEntries(
		Object.entries( values ).filter(
			( [ key, value ] ) => value !== state.effective[ key ]
		)
	);
	const saveDraft = () =>
		run( () =>
			request( section, 'PATCH', state.etag, { values: changedValues } )
		).then(
			( data ) =>
				data &&
				setNotice( {
					status: 'success',
					text: __(
						'Draft saved. It is not visible on the website yet.',
						'vereinswerk'
					),
				} )
		);
	const publish = async () => {
		let current = state;
		if ( dirty ) {
			current = await run( () =>
				request( section, 'PATCH', state.etag, {
					values: changedValues,
				} )
			);
			if ( ! current ) {
				return;
			}
		}
		const data = await run( () =>
			request( `${ section }/publish`, 'POST', current.etag )
		);
		if ( data ) {
			setNotice( {
				status: 'success',
				text: __(
					'Published. The changes are now visible on the website.',
					'vereinswerk'
				),
			} );
		}
	};
	const discard = () =>
		run( () => request( `${ section }/discard`, 'POST', state.etag ) );
	const resetField = ( key ) =>
		run( () =>
			request( `${ section }/reset`, 'POST', state.etag, {
				keys: [ key ],
			} )
		);

	return (
		<div className="vw-settings-form">
			{ state.meta?.description && (
				<p className="vw-settings-form__intro">
					{ state.meta.description }
				</p>
			) }
			{ state.hasDraft && (
				<Notice
					status="warning"
					isDismissible={ false }
					className="vw-settings-form__draft-band"
				>
					{ __(
						'You are looking at an unpublished draft. Visitors still see the published version.',
						'vereinswerk'
					) }
				</Notice>
			) }
			{ notice && (
				<Notice
					status={ notice.status }
					onRemove={ () => setNotice( null ) }
					actions={
						notice.conflict
							? [
									{
										label: __(
											'Load current version',
											'vereinswerk'
										),
										onClick: load,
									},
								]
							: []
					}
				>
					{ notice.text }
				</Notice>
			) }
			{ Object.entries( state.settings ).map( ( [ key, setting ] ) => {
				const value = values[ key ];
				const isDefault = value === setting.default;
				const common = {
					key,
					label: setting.label,
					help: setting.help,
					__nextHasNoMarginBottom: true,
				};
				const control =
					setting.type === 'boolean' ? (
						<ToggleControl
							{ ...common }
							checked={ !! value }
							onChange={ ( v ) => {
								setValues( { ...values, [ key ]: v } );
								setDirty( true );
							} }
						/>
					) : (
						<TextControl
							{ ...common }
							__next40pxDefaultSize
							value={ value ?? '' }
							onChange={ ( v ) => {
								setValues( { ...values, [ key ]: v } );
								setDirty( true );
							} }
						/>
					);
				return (
					<div className="vw-settings-form__field" key={ key }>
						{ control }
						{ ! isDefault && setting.type !== 'boolean' && (
							<Button
								variant="link"
								size="small"
								onClick={ () => resetField( key ) }
								disabled={ busy }
							>
								{ sprintf(
									/* translators: %s: setting name */ __(
										'Reset “%s” to the default',
										'vereinswerk'
									),
									setting.label
								) }
							</Button>
						) }
					</div>
				);
			} ) }
			<Flex
				justify="flex-start"
				gap={ 3 }
				className="vw-settings-form__actions"
			>
				<Button
					variant="primary"
					onClick={ publish }
					isBusy={ busy }
					disabled={ busy || ( ! dirty && ! state.hasDraft ) }
				>
					{ __( 'Publish', 'vereinswerk' ) }
				</Button>
				<Button
					variant="secondary"
					onClick={ saveDraft }
					disabled={ busy || ! dirty }
				>
					{ __( 'Save draft', 'vereinswerk' ) }
				</Button>
				<Button
					variant="tertiary"
					onClick={ discard }
					disabled={ busy || ( ! dirty && ! state.hasDraft ) }
				>
					{ __( 'Discard changes', 'vereinswerk' ) }
				</Button>
			</Flex>
		</div>
	);
}
