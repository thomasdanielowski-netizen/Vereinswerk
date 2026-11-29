/**
 * ESLint-Konfiguration: Standard von @wordpress/scripts plus Ausnahmen für
 * Kommandozeilen-Werkzeuge und Tests.
 */
const defaultConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );
const globals = require( 'globals' );

module.exports = [
	...defaultConfig,
	{
		files: [ 'tools/**/*.{js,mjs,cjs}', 'tests/**/*.{js,mjs,cjs}' ],
		languageOptions: { globals: { ...globals.node } },
		rules: {
			'no-console': 'off',
		},
	},
	{
		// Analyse- und Migrationsskripte: Code in page.evaluate() läuft im Browser.
		files: [ 'tools/analyse/**/*.js', 'tools/migration/**/*.mjs' ],
		languageOptions: { globals: { ...globals.node, ...globals.browser } },
		rules: {
			'no-shadow': 'off',
			'@wordpress/no-global-active-element': 'off',
			// Nutzt das in der Entwicklungsumgebung vorinstallierte Playwright.
			'import/no-unresolved': 'off',
			'import/no-extraneous-dependencies': 'off',
		},
	},
	{
		// Das ZIP-Format erfordert Bit-Operationen (Zeitstempel, Dateiattribute).
		files: [ 'tools/build-zip.mjs' ],
		rules: { 'no-bitwise': 'off' },
	},
	{
		files: [ 'tests/e2e/**/*.js' ],
		rules: {
			// Playwright-Testdateien importieren @playwright/test (Entwicklungsabhängigkeit).
			'import/no-extraneous-dependencies': 'off',
		},
	},
];
