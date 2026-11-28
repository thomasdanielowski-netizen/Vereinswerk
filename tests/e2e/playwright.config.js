/**
 * Playwright-Konfiguration (E2E). Lokal gegen tools/local-env (Port 8889),
 * in CI gegen wp-env (Tests-Instanz, ebenfalls Port 8889).
 */
const path = require( 'node:path' );
const { defineConfig, devices } = require( '@playwright/test' );

process.env.WP_BASE_URL = process.env.WP_BASE_URL || 'http://localhost:8889';
process.env.STORAGE_STATE_PATH =
	process.env.STORAGE_STATE_PATH ||
	path.join( __dirname, '../../test-results/storage-states/admin.json' );

module.exports = defineConfig( {
	testDir: './specs',
	outputDir: '../../test-results/e2e',
	globalSetup: require.resolve( './global-setup.js' ),
	fullyParallel: false,
	workers: 1,
	retries: process.env.CI ? 1 : 0,
	reporter: process.env.CI ? [ [ 'github' ], [ 'list' ] ] : 'list',
	timeout: 60_000,
	use: {
		baseURL: process.env.WP_BASE_URL,
		storageState: process.env.STORAGE_STATE_PATH,
		trace: 'off',
		screenshot: 'only-on-failure',
		locale: 'en-US',
		viewport: { width: 1440, height: 900 },
	},
	projects: [
		{
			name: 'chromium',
			use: {
				...devices[ 'Desktop Chrome' ],
				viewport: { width: 1440, height: 900 },
			},
		},
		// Phase 3: zusätzlich Firefox und WebKit (Safari-Engine), in CI als eigene Jobs.
		{
			name: 'firefox',
			use: {
				...devices[ 'Desktop Firefox' ],
				viewport: { width: 1440, height: 900 },
			},
		},
		{
			name: 'webkit',
			use: {
				...devices[ 'Desktop Safari' ],
				viewport: { width: 1440, height: 900 },
			},
		},
	],
} );
