/**
 * Prüfung des klickbaren Verwaltungsentwurfs (Phase 4a): Barrierefreiheit (axe), Überlauf,
 * Tastaturabläufe, Bildschirmfotos. Der Entwurf wird zuvor mit `npm run build:ux` gebaut und
 * hier über einen statischen Server ausgeliefert.
 */
const { defineConfig, devices } = require( '@playwright/test' );

const PORT = Number( process.env.WIR_MITTENDRIN_UX_PORT || 8891 );

module.exports = defineConfig( {
	testDir: '.',
	testMatch: /.*\.spec\.js$/,
	outputDir: '../../test-results/ux/output',
	fullyParallel: true,
	retries: process.env.CI ? 1 : 0,
	reporter: process.env.CI ? [ [ 'github' ], [ 'list' ] ] : 'list',
	use: {
		baseURL: `http://localhost:${ PORT }/`,
		trace: 'off',
		locale: 'de-DE',
		// Ruhige Darstellung: Meldungen ohne Einblend-Animation (stabile Klickziele).
		contextOptions: { reducedMotion: 'reduce' },
	},
	webServer: {
		command: `python3 -m http.server ${ PORT } -d docs/ux/entwurf`,
		cwd: '../..',
		url: `http://localhost:${ PORT }/`,
		reuseExistingServer: ! process.env.CI,
	},
	projects: [ { name: 'chromium', use: { ...devices[ 'Desktop Chrome' ] } } ],
} );
