/**
 * Plugins für die Kompatibilitätstests der Teilphase 6b (Freigabe 13): WP Super Cache, Yoast SEO,
 * Complianz, WP Mail SMTP. Werden – falls noch nicht vorhanden – von downloads.wordpress.org in
 * die lokale Umgebung installiert, aber nicht aktiviert; die E2E-Tests schalten sie einzeln ein
 * und wieder aus. Die installierte Version steht im Bericht.
 *
 * Aufruf: node tools/local-env/test-plugins.mjs
 */
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const PLUGINS = path.join( ROOT, '.local/wordpress/wp-content/plugins' );
export const TEST_PLUGINS = [
	'wp-super-cache',
	'wordpress-seo',
	'complianz-gdpr',
	'wp-mail-smtp',
];

const wp = ( ...args ) =>
	execFileSync(
		'node',
		[ path.join( ROOT, 'tools/local-env/local-env.mjs' ), 'wp', ...args ],
		{
			cwd: ROOT,
			encoding: 'utf8',
			stdio: [ 'ignore', 'pipe', 'inherit' ],
		}
	).trim();

for ( const slug of TEST_PLUGINS ) {
	if ( fs.existsSync( path.join( PLUGINS, slug ) ) ) {
		continue;
	}
	wp(
		'plugin',
		'install',
		`https://downloads.wordpress.org/plugin/${ slug }.latest-stable.zip`
	);
}

console.log(
	wp(
		'plugin',
		'list',
		`--name=${ TEST_PLUGINS.join( ',' ) }`,
		'--fields=name,status,version',
		'--format=csv'
	)
);
