/**
 * Zugriff auf die REST-Schnittstellen der Verwaltung (wir-mittendrin/v1, ADR-027).
 */
import apiFetch from '@wordpress/api-fetch';

export const NS = '/wir-mittendrin/v1';

/**
 * Anfrage an wir-mittendrin/v1.
 *
 * @param {string} path    Pfad unterhalb des Namensraums.
 * @param {Object} options apiFetch-Optionen.
 */
export const api = ( path, options = {} ) =>
	apiFetch( { path: `${ NS }${ path }`, ...options } );

/**
 * Einstellungsbereich der Registry lesen oder schreiben (ETag/If-Match, ADR-022).
 *
 * @param {string} section Bereich.
 * @param {string} action  '' (lesen/Entwurf), publish, discard, reset, restore, backups.
 * @param {Object} options method, data, etag.
 */
export const settings = ( section, action = '', options = {} ) =>
	apiFetch( {
		path: `${ NS }/settings/${ section }${ action ? `/${ action }` : '' }`,
		method:
			options.method ??
			( action && action !== 'backups' ? 'POST' : 'GET' ),
		data: options.data,
		headers: options.etag ? { 'If-Match': `"${ options.etag }"` } : {},
	} );

/**
 * Lesbare Fehlermeldung.
 *
 * @param {Object} error Fehler von apiFetch.
 */
export const errorText = ( error ) => error?.message ?? String( error );
