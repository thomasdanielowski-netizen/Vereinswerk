/**
 * Einstellungsbereich der Registry mit Entwurf, automatischem Zwischenspeichern (2 s),
 * Veröffentlichen, Verwerfen, Zurücksetzen und Konflikterkennung (Plan §10.1, ADR-022).
 * Veröffentlicht wird nie automatisch.
 */
import { useCallback, useEffect, useRef, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import { errorText, settings } from '../api';
import { useApp } from '../context';

export const AUTOSAVE_DELAY = 2000;

/**
 * @param {string} section Bereich (z. B. layout, organization).
 */
export default function useSection( section ) {
	const { notify, refreshDrafts, setDirty } = useApp();
	const [ state, setState ] = useState( null );
	const [ values, setValues ] = useState( {} );
	const [ pending, setPending ] = useState( {} );
	const [ error, setError ] = useState( null );
	const [ conflict, setConflict ] = useState( null );
	const [ busy, setBusy ] = useState( false );
	const etag = useRef( '' );
	const timer = useRef( null );
	const dirtyKey = `section:${ section }`;

	const apply = useCallback( ( data ) => {
		etag.current = data.etag;
		setState( data );
		setValues( data.effective );
	}, [] );

	const load = useCallback( async () => {
		setError( null );
		try {
			apply( await settings( section ) );
		} catch ( e ) {
			setError( errorText( e ) );
		}
	}, [ section, apply ] );

	useEffect( () => {
		load();
	}, [ load ] );

	const handle = useCallback(
		( e ) => {
			if ( e?.code === 'wir_mittendrin_conflict' ) {
				setConflict( {
					message: e.message,
					changedBy: e.data?.changedBy,
					changedAt: e.data?.changedAt,
					changes: e.data?.changes ?? {},
				} );
				return;
			}
			notify( errorText( e ), [], 'error' );
		},
		[ notify ]
	);

	const saveDraft = useCallback(
		async ( changes ) => {
			if ( ! Object.keys( changes ).length ) {
				return true;
			}
			setBusy( true );
			try {
				apply(
					await settings( section, '', {
						method: 'PATCH',
						data: { values: changes },
						etag: etag.current,
					} )
				);
				setPending( {} );
				setDirty( dirtyKey, false );
				refreshDrafts();
				return true;
			} catch ( e ) {
				handle( e );
				return false;
			} finally {
				setBusy( false );
			}
		},
		[ section, apply, handle, refreshDrafts, setDirty, dirtyKey ]
	);

	// Änderung übernehmen und nach 2 s Pause als Entwurf speichern.
	const change = useCallback(
		( key, value ) => {
			setValues( ( current ) => ( { ...current, [ key ]: value } ) );
			setPending( ( current ) => {
				const next = { ...current, [ key ]: value };
				clearTimeout( timer.current );
				timer.current = setTimeout(
					() => saveDraft( next ),
					AUTOSAVE_DELAY
				);
				return next;
			} );
			setDirty( dirtyKey, true );
		},
		[ saveDraft, setDirty, dirtyKey ]
	);

	useEffect( () => () => clearTimeout( timer.current ), [] );

	const flush = useCallback( async () => {
		clearTimeout( timer.current );
		return saveDraft( pending );
	}, [ pending, saveDraft ] );

	const action = useCallback(
		async ( name, data, message ) => {
			if ( ! ( await flush() ) ) {
				return false;
			}
			setBusy( true );
			try {
				apply(
					await settings( section, name, {
						data,
						etag: etag.current,
					} )
				);
				refreshDrafts();
				if ( message ) {
					notify( message );
				}
				return true;
			} catch ( e ) {
				handle( e );
				return false;
			} finally {
				setBusy( false );
			}
		},
		[ flush, section, apply, refreshDrafts, notify, handle ]
	);

	const publish = useCallback(
		() =>
			action(
				'publish',
				undefined,
				__(
					'Published. The changes are now visible on your website.',
					'wir-mittendrin'
				)
			),
		[ action ]
	);
	const discard = useCallback( async () => {
		clearTimeout( timer.current );
		setPending( {} );
		setDirty( dirtyKey, false );
		return action(
			'discard',
			undefined,
			__(
				'The draft was discarded. The published state applies again.',
				'wir-mittendrin'
			)
		);
	}, [ action, setDirty, dirtyKey ] );
	const reset = useCallback(
		( keys = [] ) => action( 'reset', { keys } ),
		[ action ]
	);

	// Konflikt: eigene Änderungen auf den neuen Stand legen oder neu laden.
	const resolveKeepMine = useCallback( async () => {
		const mine = { ...( state?.draft ?? {} ), ...pending };
		setConflict( null );
		const fresh = await settings( section );
		apply( fresh );
		etag.current = fresh.etag;
		await saveDraft( mine );
	}, [ state, pending, section, apply, saveDraft ] );
	const resolveReload = useCallback( async () => {
		setConflict( null );
		setPending( {} );
		setDirty( dirtyKey, false );
		await load();
	}, [ load, setDirty, dirtyKey ] );

	const draftCount = Object.keys( {
		...( state?.draft ?? {} ),
		...pending,
	} ).length;

	return {
		state,
		values,
		meta: state?.settings ?? {},
		published: state?.published ?? {},
		error,
		busy,
		conflict,
		draftCount,
		isSaving: Object.keys( pending ).length > 0,
		change,
		flush,
		publish,
		discard,
		reset,
		reload: load,
		resolveKeepMine,
		resolveReload,
	};
}

/**
 * Zeitangabe für Meldungen.
 *
 * @param {string|null} iso Zeitpunkt.
 */
export function formatTime( iso ) {
	if ( ! iso ) {
		return '';
	}
	const date = new Date( iso );
	return sprintf(
		/* translators: 1: date, 2: time. */
		__( '%1$s at %2$s', 'wir-mittendrin' ),
		date.toLocaleDateString( undefined, {
			day: 'numeric',
			month: 'long',
			year: 'numeric',
		} ),
		date.toLocaleTimeString( undefined, {
			hour: '2-digit',
			minute: '2-digit',
		} )
	);
}
