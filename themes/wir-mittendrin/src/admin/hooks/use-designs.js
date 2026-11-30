/**
 * Design-Manager: Designs, Wechsel, Zurücksetzen und Gestaltungs-Entwurf (Global Styles,
 * ADR-005). Der Entwurf wird nach 2 s automatisch gespeichert, aber nie automatisch veröffentlicht.
 */
import { useCallback, useEffect, useRef, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import { api, errorText } from '../api';
import { useApp } from '../context';
import { AUTOSAVE_DELAY } from './use-section';

export default function useDesigns() {
	const { notify, refreshDrafts, setActiveDesign, setDirty } = useApp();
	const [ data, setData ] = useState( null );
	const [ error, setError ] = useState( null );
	const [ busy, setBusy ] = useState( false );
	const [ conflict, setConflict ] = useState( null );
	const [ pending, setPending ] = useState( {} );
	const timer = useRef( null );

	const apply = useCallback(
		( next ) => {
			setData( next );
			const active = next.designs.find( ( d ) => d.active );
			if ( active ) {
				setActiveDesign( { slug: active.slug, title: active.title } );
			}
			return next;
		},
		[ setActiveDesign ]
	);

	const load = useCallback( async () => {
		setError( null );
		try {
			return apply( await api( '/designs' ) );
		} catch ( e ) {
			setError( errorText( e ) );
			return null;
		}
	}, [ apply ] );

	useEffect( () => {
		load();
	}, [ load ] );

	const run = useCallback(
		async ( request ) => {
			setBusy( true );
			try {
				const next = apply( await request() );
				refreshDrafts();
				return next;
			} catch ( e ) {
				if ( e?.code === 'wir_mittendrin_design_conflict' ) {
					setConflict( {
						message: e.message,
						paths: e.data?.paths ?? [],
					} );
				} else {
					notify( errorText( e ), [], 'error' );
				}
				return null;
			} finally {
				setBusy( false );
			}
		},
		[ apply, notify, refreshDrafts ]
	);

	const switchTo = useCallback(
		async ( design ) => {
			const previous = data?.designs.find( ( d ) => d.active );
			const next = await run( () =>
				api( '/designs/switch', {
					method: 'POST',
					data: { design: design.slug },
				} )
			);
			if ( next && previous ) {
				notify(
					sprintf(
						/* translators: %s: design name. */
						__(
							'Done: “%s” is active. Your content, menus and images were not changed.',
							'wir-mittendrin'
						),
						design.title
					),
					[
						{
							label: __( 'Undo', 'wir-mittendrin' ),
							onClick: () => switchBack( previous ),
						},
					]
				);
			}
			return next;
		},
		// eslint-disable-next-line react-hooks/exhaustive-deps -- switchBack ist stabil (unten).
		[ data, run, notify ]
	);

	const switchBack = useCallback(
		( design ) =>
			run( () =>
				api( '/designs/switch', {
					method: 'POST',
					data: { design: design.slug },
				} )
			).then(
				( next ) =>
					next &&
					notify(
						sprintf(
							/* translators: %s: design name. */
							__( '“%s” is active again.', 'wir-mittendrin' ),
							design.title
						)
					)
			),
		[ run, notify ]
	);

	const reset = useCallback(
		( design ) =>
			run( () =>
				api( `/designs/${ design.slug }/reset`, { method: 'POST' } )
			).then( ( next ) => {
				if ( next ) {
					notify(
						__(
							'The design was reset. A backup is available under “Manage the website › Tools”.',
							'wir-mittendrin'
						),
						[
							{
								label: __( 'Open tools', 'wir-mittendrin' ),
								onClick: () => {
									window.location.hash =
										'/verwalten/werkzeuge';
								},
							},
						]
					);
				}
				return next;
			} ),
		[ run, notify ]
	);

	const summary = useCallback(
		( design ) => api( `/designs/${ design.slug }/summary` ),
		[]
	);

	// Gestaltungs-Entwurf (Pfad => Wert; null entfernt eine Anpassung).
	const saveDraft = useCallback(
		( changes ) =>
			run( () =>
				api( '/designs/draft', {
					method: 'PATCH',
					data: { changes },
				} )
			).then( ( next ) => {
				setPending( {} );
				setDirty( 'design-draft', false );
				return next;
			} ),
		[ run, setDirty ]
	);

	const changeDraft = useCallback(
		( path, value ) => {
			setPending( ( current ) => {
				const next = { ...current, [ path ]: value };
				clearTimeout( timer.current );
				timer.current = setTimeout(
					() => saveDraft( next ),
					AUTOSAVE_DELAY
				);
				return next;
			} );
			setDirty( 'design-draft', true );
		},
		[ saveDraft, setDirty ]
	);

	useEffect( () => () => clearTimeout( timer.current ), [] );

	const flush = useCallback( async () => {
		clearTimeout( timer.current );
		if ( Object.keys( pending ).length ) {
			await saveDraft( pending );
		}
	}, [ pending, saveDraft ] );

	const publishDraft = useCallback(
		async ( force = false ) => {
			await flush();
			const next = await run( () =>
				api( '/designs/draft/publish', {
					method: 'POST',
					data: { force },
				} )
			);
			if ( next ) {
				setConflict( null );
				notify(
					next.merged?.length
						? __(
								'Published. Changes made elsewhere in the meantime (for example in the Site Editor) were kept.',
								'wir-mittendrin'
							)
						: __(
								'Published. The changes are now visible on your website.',
								'wir-mittendrin'
							)
				);
			}
			return next;
		},
		[ flush, run, notify ]
	);

	const discardDraft = useCallback( async () => {
		clearTimeout( timer.current );
		setPending( {} );
		setDirty( 'design-draft', false );
		const next = await run( () =>
			api( '/designs/draft', { method: 'DELETE' } )
		);
		if ( next ) {
			setConflict( null );
			notify(
				__(
					'The draft was discarded. The published design applies again.',
					'wir-mittendrin'
				)
			);
		}
		return next;
	}, [ run, notify, setDirty ] );

	const active = data?.designs.find( ( d ) => d.active ) ?? null;
	const draft = { ...( data?.draft?.changes ?? {} ), ...pending };

	return {
		data,
		designs: data?.designs ?? [],
		active,
		draft,
		draftCount: Object.keys( draft ).length,
		isSaving: Object.keys( pending ).length > 0,
		error,
		busy,
		conflict,
		dismissConflict: () => setConflict( null ),
		reload: load,
		switchTo,
		reset,
		summary,
		changeDraft,
		flush,
		publishDraft,
		discardDraft,
	};
}
