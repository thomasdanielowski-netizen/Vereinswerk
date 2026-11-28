/**
 * Globale Vorbereitung: REST-Anmeldung, Theme aktivieren, Plugin aktiv, Testdaten bereinigen.
 * Die Admin-Oberfläche läuft im Test auf Englisch (Quellstrings), damit Hilfsfunktionen greifen.
 */
const { request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );

module.exports = async function globalSetup( config ) {
	const { storageState, baseURL } = config.projects[ 0 ].use;
	const requestContext = await request.newContext( { baseURL } );
	const requestUtils = new RequestUtils( requestContext, {
		storageStatePath: storageState,
	} );
	await requestUtils.setupRest();
	await requestUtils.activateTheme( 'vereinswerk' );
	await requestUtils.activatePlugin( 'vereinswerk-core' );
	await requestUtils.rest( {
		path: '/wp/v2/users/me',
		method: 'POST',
		data: { locale: 'en_US', meta: { vereinswerk_mode: 'beginner' } },
	} );
	await requestUtils.deleteAllPages();
	await requestContext.dispose();
};
