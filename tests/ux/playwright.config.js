/**
 * Prüfung der klickbaren Entwürfe: Verwaltung (Phase 4a, ergänzt 7b-1) und Barrierefreiheits-
 * Werkzeugleiste (7b-1). Barrierefreiheit (axe), Überlauf, Tastaturabläufe, Bildschirmfotos.
 * Die Entwürfe werden zuvor mit `npm run build:ux` gebaut und hier über einen statischen Server
 * ausgeliefert (docs/ux: /entwurf/ und /werkzeugleiste/).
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
		baseURL: `http://localhost:${ PORT }/entwurf/`,
		trace: 'off',
		locale: 'de-DE',
		// Ruhige Darstellung: Meldungen ohne Einblend-Animation (stabile Klickziele).
		contextOptions: { reducedMotion: 'reduce' },
	},
	webServer: {
		command: `python3 -m http.server ${ PORT } -d docs/ux`,
		cwd: '../..',
		url: `http://localhost:${ PORT }/entwurf/`,
		reuseExistingServer: ! process.env.CI,
	},
	projects: [ { name: 'chromium', use: { ...devices[ 'Desktop Chrome' ] } } ],
} );
