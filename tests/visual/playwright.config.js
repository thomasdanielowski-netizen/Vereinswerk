/**
 * Visuelle Prüfung der Designs (Phase 3, Q6, ADR-023).
 *
 * 4 Designs (+ Tradition „Originalfarbe“) × 6 Seiten × 4 Breiten an vollständig gerenderten
 * Demo-Seiten. Pixelvergleich des ersten Bildschirms (Baseline in __snapshots__), an der ganzen
 * Seite: kein horizontaler Überlauf, keine externen Anfragen, axe ohne schwere Verstöße.
 * Ganzseiten-Aufnahmen (JPEG) landen in test-results/visual/full/ (CI-Artefakt).
 */
const path = require( 'node:path' );
const { defineConfig, devices } = require( '@playwright/test' );

process.env.WP_BASE_URL = process.env.WP_BASE_URL || 'http://localhost:8889';
process.env.STORAGE_STATE_PATH =
	process.env.STORAGE_STATE_PATH ||
	path.join( __dirname, '../../test-results/storage-states/admin.json' );

module.exports = defineConfig( {
	testDir: '.',
	testMatch: /.*\.visual\.js$/,
	// Demo-Webseiten brauchen eine frische Installation: eigene Konfiguration demo.config.js.
	testIgnore: /demo-sites\.visual\.js$/,
	outputDir: '../../test-results/visual/output',
	snapshotPathTemplate: '{testDir}/__snapshots__/{arg}{ext}',
	globalSetup: require.resolve( './global-setup.js' ),
	fullyParallel: false,
	workers: 1,
	retries: 0,
	reporter: process.env.CI ? [ [ 'github' ], [ 'list' ] ] : 'list',
	timeout: 120_000,
	expect: {
		toHaveScreenshot: {
			maxDiffPixelRatio: 0.01,
			animations: 'disabled',
			caret: 'hide',
		},
	},
	use: {
		baseURL: process.env.WP_BASE_URL,
		trace: 'off',
		locale: 'de-DE',
	},
	projects: [
		{
			name: 'chromium',
			use: { ...devices[ 'Desktop Chrome' ], deviceScaleFactor: 1 },
		},
	],
} );
