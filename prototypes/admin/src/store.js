/**
 * Zustand des Entwurfs (nur im Speicher; nichts wird gespeichert).
 */
import {
	createContext,
	useCallback,
	useContext,
	useEffect,
	useState,
} from '@wordpress/element';

const Store = createContext( null );

export function StoreProvider( { children } ) {
	const [ role, setRole ] = useState( 'admin' );
	const [ mode, setMode ] = useState( 'einsteiger' );
	const [ activeDesign, setActiveDesign ] = useState( 'gemeinschaft' );
	const [ draftCount, setDraftCount ] = useState( 0 );
	const [ setupDone, setSetupDone ] = useState( 5 );
	const [ notices, setNotices ] = useState( [] );

	const notify = useCallback( ( content, actions = [] ) => {
		const id = String( Date.now() + Math.random() );
		setNotices( ( list ) => [
			...list,
			{ id, content, actions, explicitDismiss: actions.length > 0 },
		] );
	}, [] );
	const dismiss = useCallback(
		( id ) => setNotices( ( list ) => list.filter( ( n ) => n.id !== id ) ),
		[]
	);

	const value = {
		role,
		setRole,
		mode,
		setMode,
		activeDesign,
		setActiveDesign,
		draftCount,
		setDraftCount,
		setupDone,
		setSetupDone,
		notices,
		notify,
		dismiss,
		isExpert: mode === 'experte',
		isAdmin: role === 'admin',
	};
	return <Store.Provider value={ value }>{ children }</Store.Provider>;
}

export const useStore = () => useContext( Store );

/** Hash-Routen (#/pfad). */
const readRoute = () => window.location.hash.replace( /^#/, '' ) || '/';

export function useRoute() {
	const [ route, setRoute ] = useState( readRoute );
	useEffect( () => {
		const update = () => {
			setRoute( readRoute() );
			window.scrollTo( 0, 0 );
		};
		window.addEventListener( 'hashchange', update );
		return () => window.removeEventListener( 'hashchange', update );
	}, [] );
	return route;
}

export const go = ( path ) => {
	window.location.hash = path;
};
