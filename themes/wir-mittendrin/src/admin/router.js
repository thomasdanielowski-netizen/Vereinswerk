/**
 * Hash-Routen der App (#/gestalten/farben). Aufgabenbereiche und Rechte: ADR-020.
 */
import { useEffect, useState } from '@wordpress/element';

const read = () => window.location.hash.replace( /^#/, '' ) || '';

/**
 * Startroute je WordPress-Unterseite (admin.php?page=wir-mittendrin-…).
 */
export const AREA_ROUTES = {
	overview: '/',
	content: '/inhalte',
	design: '/gestalten',
	manage: '/verwalten',
	help: '/hilfe',
};

/**
 * Welcher Aufgabenbereich (Recht) gehört zu einer Route?
 *
 * @param {string} route Route.
 */
export function areaOf( route ) {
	if ( route.startsWith( '/gestalten' ) ) {
		return 'design';
	}
	if ( route.startsWith( '/verwalten' ) || route === '/assistent' ) {
		return 'manage';
	}
	if ( route.startsWith( '/schnellstart' ) ) {
		return 'content';
	}
	if ( route.startsWith( '/inhalte' ) ) {
		return 'content';
	}
	if ( route.startsWith( '/hilfe' ) ) {
		return 'help';
	}
	return 'overview';
}

/**
 * Aktuelle Route; ohne Hash die Startroute des Bereichs.
 *
 * @param {string} area Bereich der aufgerufenen Unterseite.
 */
export function useRoute( area ) {
	const [ route, setRoute ] = useState(
		() => read() || AREA_ROUTES[ area ] || '/'
	);
	useEffect( () => {
		const update = () => {
			setRoute( read() || AREA_ROUTES[ area ] || '/' );
			window.scrollTo( 0, 0 );
		};
		window.addEventListener( 'hashchange', update );
		return () => window.removeEventListener( 'hashchange', update );
	}, [ area ] );
	return route;
}

/**
 * Zu einer Route wechseln.
 *
 * @param {string} path Route.
 */
export const go = ( path ) => {
	window.location.hash = path;
};
