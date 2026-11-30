/**
 * Visuelle Prüfung: Demo-Inhalte anlegen (idempotent) und REST-Anmeldung vorbereiten.
 */
const { execFileSync } = require( 'node:child_process' );
const path = require( 'node:path' );
const { request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );

module.exports = async function globalSetup() {
	execFileSync(
		process.execPath,
		[
			path.join(
				__dirname,
				'../../tools/local-env/seed-review-site.mjs'
			),
		],
		{ stdio: 'inherit' }
	);
	const requestContext = await request.newContext( {
		baseURL: process.env.WP_BASE_URL,
	} );
	const requestUtils = new RequestUtils( requestContext, {
		storageStatePath: process.env.STORAGE_STATE_PATH,
	} );
	await requestUtils.setupRest();
	await requestContext.dispose();
};
