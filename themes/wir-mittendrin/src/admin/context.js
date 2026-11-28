/**
 * Gemeinsamer Zustand der App: Startdaten, Bedienmodus, Meldungen, Entwürfe, ungespeicherte
 * Änderungen (ADR-027). Bewusst ein schlanker React-Kontext statt eines @wordpress/data-Stores:
 * Daten der Bildschirme gehören den Bildschirmen, hier liegt nur, was die Hülle braucht.
 */
import apiFetch from '@wordpress/api-fetch';
import {
	createContext,
	useCallback,
	useContext,
	useEffect,
	useMemo,
	useRef,
	useState,
} from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { api } from './api';

const AppContext = createContext( null );

export function AppProvider( { config, children } ) {
	const [ mode, setModeState ] = useState( config.user?.mode ?? 'beginner' );
	const [ notices, setNotices ] = useState( [] );
	const [ drafts, setDrafts ] = useState(
		config.drafts ?? { total: 0, design: 0, sections: {} }
	);
	const [ activeDesign, setActiveDesign ] = useState( config.activeDesign );
	const dirty = useRef( new Set() );
	const [ dirtyCount, setDirtyCount ] = useState( 0 );

	const notify = useCallback( ( content, actions = [], status = 'info' ) => {
		const id = String( Date.now() + Math.random() );
		setNotices( ( list ) => [
			...list.slice( -2 ),
			{ id, content, actions, status },
		] );
		return id;
	}, [] );
	const dismiss = useCallback(
		( id ) => setNotices( ( list ) => list.filter( ( n ) => n.id !== id ) ),
		[]
	);

	const refreshDrafts = useCallback(
		() =>
			api( '/drafts' )
				.then( setDrafts )
				.catch( () => {} ),
		[]
	);

	const setMode = useCallback(
		async ( next ) => {
			const previous = mode;
			setModeState( next );
			try {
				await apiFetch( {
					path: '/wp/v2/users/me',
					method: 'POST',
					data: { meta: { wir_mittendrin_mode: next } },
				} );
				notify(
					next === 'expert'
						? __(
								'Expert mode: you now see all settings. Your values stay as they are.',
								'wir-mittendrin'
							)
						: __(
								'Beginner mode: you only see the most important settings. Your values stay as they are.',
								'wir-mittendrin'
							)
				);
			} catch ( error ) {
				setModeState( previous );
				notify( error.message, [], 'error' );
			}
		},
		[ mode, notify ]
	);

	// Ungespeicherte Änderungen je Bildschirm (Warnung beim Verlassen, E05.03).
	const setDirty = useCallback( ( key, isDirty ) => {
		if ( isDirty ) {
			dirty.current.add( key );
		} else {
			dirty.current.delete( key );
		}
		setDirtyCount( dirty.current.size );
	}, [] );
	const clearDirty = useCallback( () => {
		dirty.current.clear();
		setDirtyCount( 0 );
	}, [] );

	useEffect( () => {
		const warn = ( event ) => {
			if ( dirty.current.size ) {
				event.preventDefault();
				event.returnValue = '';
			}
		};
		window.addEventListener( 'beforeunload', warn );
		return () => window.removeEventListener( 'beforeunload', warn );
	}, [] );

	const value = useMemo(
		() => ( {
			config,
			can: config.can ?? {},
			mode,
			isExpert: mode === 'expert',
			modeFixed: !! config.user?.modeFixed,
			setMode,
			notices,
			notify,
			dismiss,
			drafts,
			refreshDrafts,
			activeDesign,
			setActiveDesign,
			isDirty: dirtyCount > 0,
			setDirty,
			clearDirty,
		} ),
		[
			config,
			mode,
			setMode,
			notices,
			notify,
			dismiss,
			drafts,
			refreshDrafts,
			activeDesign,
			dirtyCount,
			setDirty,
			clearDirty,
		]
	);
	return (
		<AppContext.Provider value={ value }>{ children }</AppContext.Provider>
	);
}

export const useApp = () => useContext( AppContext );
