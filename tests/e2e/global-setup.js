/**
 * Globale Vorbereitung: REST-Anmeldung, Theme aktivieren, Plugin aktiv, Testdaten bereinigen.
 * Die Admin-Oberfläche läuft im Test auf Englisch (Quellstrings), damit Hilfsfunktionen greifen.
 */
const path = require( 'node:path' );
const { execFileSync } = require( 'node:child_process' );
const { request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );

module.exports = async function globalSetup( config ) {
	const { storageState, baseURL } = config.projects[ 0 ].use;
	const requestContext = await request.newContext( { baseURL } );
	const requestUtils = new RequestUtils( requestContext, {
		storageStatePath: storageState,
	} );
	await requestUtils.setupRest();
	await requestUtils.activateTheme( 'wir-mittendrin' );
	await requestUtils.activatePlugin( 'wir-mittendrin-core' );
	await requestUtils.rest( {
		path: '/wp/v2/users/me',
		method: 'POST',
		data: { locale: 'en_US', meta: { wir_mittendrin_mode: 'beginner' } },
	} );
	await requestUtils.deleteAllPages();
	await requestContext.dispose();
	// Plugins der Kompatibilitätstests (Teilphase 6b) bereitstellen, nicht aktivieren.
	try {
		execFileSync(
			'node',
			[ path.join( __dirname, '../../tools/local-env/test-plugins.mjs' ) ],
			{ stdio: 'inherit' }
		);
	} catch ( error ) {
		// Ohne Netz: Tests, die ein Plugin brauchen, werden übersprungen.
		// eslint-disable-next-line no-console
		console.warn( 'Testplugins nicht verfügbar:', error.message );
	}
};
