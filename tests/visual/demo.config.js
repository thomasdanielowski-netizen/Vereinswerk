/**
 * Ganzseiten-Abnahme der Demo-Webseiten (Phase 7, ADR-023): eigene Konfiguration, weil sie eine
 * frische Installation ohne die Bewertungsseite der übrigen visuellen Tests braucht.
 *
 * Aufruf: WP_BASE_URL=http://localhost:8889 npx playwright test --config tests/visual/demo.config.js
 */
const path = require( 'node:path' );
const base = require( './playwright.config.js' );

process.env.STORAGE_STATE_PATH =
	process.env.STORAGE_STATE_PATH ||
	path.join( __dirname, '../../test-results/storage-states/admin-demo.json' );

module.exports = {
	...base,
	testMatch: /demo-sites\.visual\.js$/,
	testIgnore: [],
	outputDir: '../../test-results/visual/demo-output',
	globalSetup: require.resolve( './demo-setup.js' ),
	timeout: 1_200_000,
};
