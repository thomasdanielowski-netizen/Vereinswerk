#!/usr/bin/env node
/**
 * Prüft, dass die Systemvoraussetzungen überall mit tools/requirements.json übereinstimmen
 * (Plan §2 „Konsistenz“). `--write` aktualisiert die Angaben.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const REQ = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'tools/requirements.json' ), 'utf8' )
);
const write = process.argv.includes( '--write' );

const WP = REQ.wordpress.requires;
const TESTED = REQ.wordpress.testedUpTo;
const PHP = REQ.php.requires;
const THEME_V = REQ.packages.theme.version;
const PLUGIN_V = REQ.packages.plugin.version;

/** Datei => Liste [regulärer Ausdruck, erwarteter Wert, Beschreibung]. */
const checks = {
	'themes/wir-mittendrin/style.css': [
		[ /^(Requires at least:\s*)(.+)$/m, WP ],
		[ /^(Tested up to:\s*)(.+)$/m, TESTED ],
		[ /^(Requires PHP:\s*)(.+)$/m, PHP ],
		[ /^(Version:\s*)(.+)$/m, THEME_V ],
	],
	'themes/wir-mittendrin/readme.txt': [
		[ /^(Requires at least:\s*)(.+)$/m, WP ],
		[ /^(Tested up to:\s*)(.+)$/m, TESTED ],
		[ /^(Requires PHP:\s*)(.+)$/m, PHP ],
		[ /^(Stable tag:\s*)(.+)$/m, THEME_V ],
	],
	'themes/wir-mittendrin/functions.php': [
		[ /(define\( 'WIR_MITTENDRIN_THEME_VERSION', ')([^']+)/, THEME_V ],
	],
	'plugins/wir-mittendrin-core/wir-mittendrin-core.php': [
		[ /^( \* Requires at least:\s*)(.+)$/m, WP ],
		[ /^( \* Requires PHP:\s*)(.+)$/m, PHP ],
		[ /^( \* Version:\s*)(.+)$/m, PLUGIN_V ],
		[ /(define\( 'WIR_MITTENDRIN_CORE_VERSION', ')([^']+)/, PLUGIN_V ],
	],
	'plugins/wir-mittendrin-core/readme.txt': [
		[ /^(Requires at least:\s*)(.+)$/m, WP ],
		[ /^(Tested up to:\s*)(.+)$/m, TESTED ],
		[ /^(Requires PHP:\s*)(.+)$/m, PHP ],
		[ /^(Stable tag:\s*)(.+)$/m, PLUGIN_V ],
	],
	'packages/kernel-php/src/Compat/Requirements.php': [
		[ /(MIN_WP\s*=\s*')([^']+)/, WP ],
		[ /(MIN_PHP\s*=\s*')([^']+)/, PHP ],
	],
	'themes/wir-mittendrin/package.json': [
		[ /("version":\s*")([^"]+)/, THEME_V ],
	],
	'plugins/wir-mittendrin-core/package.json': [
		[ /("version":\s*")([^"]+)/, PLUGIN_V ],
	],
	'composer.json': [ [ /("php":\s*">=)([^"]+)/, PHP ] ],
	'phpcs.xml.dist': [
		[ /(name="minimum_wp_version" value=")([^"]+)/, WP ],
		[ /(name="testVersion" value=")([^-"]+)/, PHP ],
	],
};

const problems = [];
for ( const [ file, rules ] of Object.entries( checks ) ) {
	const full = path.join( ROOT, file );
	let text = fs.readFileSync( full, 'utf8' );
	for ( const [ regex, expected ] of rules ) {
		const match = text.match( regex );
		if ( ! match ) {
			problems.push( `${ file }: Angabe ${ regex } nicht gefunden` );
			continue;
		}
		if ( match[ 2 ].trim() !== expected ) {
			if ( write ) {
				text = text.replace( regex, `$1${ expected }` );
			} else {
				problems.push(
					`${ file }: „${ match[ 2 ].trim() }“ statt „${ expected }“`
				);
			}
		}
	}
	if ( write ) {
		fs.writeFileSync( full, text );
	}
}

if ( problems.length ) {
	console.error(
		'Systemvoraussetzungen weichen von tools/requirements.json ab:\n  ' +
			problems.join( '\n  ' ) +
			'\nKorrektur: node tools/check-requirements.mjs --write'
	);
	process.exit( 1 );
}
console.log(
	`✓ Systemvoraussetzungen konsistent (WordPress ≥ ${ WP }, getestet bis ${ TESTED }, PHP ≥ ${ PHP }; Theme ${ THEME_V }, Plugin ${ PLUGIN_V }).`
);
