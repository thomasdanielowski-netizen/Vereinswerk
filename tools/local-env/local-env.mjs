#!/usr/bin/env node
/**
 * Lokale Entwicklungs- und Testumgebung ohne Docker (ADR-024).
 *
 * WordPress-Core + offizielles Plugin „SQLite Database Integration“, ausgeliefert
 * mit dem eingebauten PHP-Server. Theme und Plugin werden per Symlink eingebunden.
 * In CI läuft stattdessen `@wordpress/env` (Docker, MariaDB) – siehe .wp-env.json.
 *
 * Aufruf: node tools/local-env/local-env.mjs <setup|start|stop|reset|status|wp …>
 */
import { execFileSync, spawn } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..',
	'..'
);
const REQ = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'tools/requirements.json' ), 'utf8' )
);
const LOCAL = path.join( ROOT, '.local' );
const CACHE = path.join( LOCAL, 'cache' );
const WP_DIR = path.join( LOCAL, 'wordpress' );
const PORT = Number( process.env.WIR_MITTENDRIN_PORT || 8889 );
const URL = `http://localhost:${ PORT }`;
const WP_VERSION = process.env.WIR_MITTENDRIN_WP_VERSION || '7.1.5';
const PID_FILE = path.join( LOCAL, 'server.pid' );
const SINK_PID_FILE = path.join( LOCAL, 'smtp-sink.pid' );
const LOG_FILE = path.join( LOCAL, 'server.log' );
const WP_CLI = path.join( CACHE, 'wp-cli.phar' );

const DOWNLOADS = {
	[ `wordpress-${ WP_VERSION }.zip` ]: `https://wordpress.org/wordpress-${ WP_VERSION }.zip`,
	'sqlite-database-integration.zip':
		'https://downloads.wordpress.org/plugin/sqlite-database-integration.latest-stable.zip',
	'theme-check.zip':
		'https://downloads.wordpress.org/plugin/theme-check.latest-stable.zip',
	'plugin-check.zip':
		'https://downloads.wordpress.org/plugin/plugin-check.latest-stable.zip',
	// Feste Version: WP-CLI 2.13 kennt `i18n make-json --no-purge` nicht mehr (CI-Lauf 46704790442).
	'wp-cli.phar':
		'https://github.com/wp-cli/wp-cli/releases/download/v2.12.0/wp-cli-2.12.0.phar',
};

function run( cmd, args, opts = {} ) {
	return execFileSync( cmd, args, { stdio: 'inherit', ...opts } );
}

function download() {
	fs.mkdirSync( CACHE, { recursive: true } );
	for ( const [ file, url ] of Object.entries( DOWNLOADS ) ) {
		const target = path.join( CACHE, file );
		if ( ! fs.existsSync( target ) ) {
			console.log( `↓ ${ url }` );
			run( 'curl', [ '-fsSL', '-o', target, url ] );
		}
	}
}

function unzip( zip, dest ) {
	run( 'unzip', [ '-q', '-o', path.join( CACHE, zip ), '-d', dest ] );
}

export function wp( args, opts = {} ) {
	// --allow-root: nur für Container-Umgebungen, in denen als root gearbeitet wird.
	const root =
		typeof process.getuid === 'function' && process.getuid() === 0
			? [ '--allow-root' ]
			: [];
	return execFileSync(
		'php',
		[ WP_CLI, `--path=${ WP_DIR }`, ...root, ...args ],
		{ stdio: 'inherit', ...opts }
	);
}

function setup() {
	download();
	if ( ! fs.existsSync( path.join( WP_DIR, 'wp-settings.php' ) ) ) {
		unzip( `wordpress-${ WP_VERSION }.zip`, LOCAL );
	}
	const content = path.join( WP_DIR, 'wp-content' );
	for ( const p of [
		'sqlite-database-integration',
		'theme-check',
		'plugin-check',
	] ) {
		if ( ! fs.existsSync( path.join( content, 'plugins', p ) ) ) {
			unzip( `${ p }.zip`, path.join( content, 'plugins' ) );
		}
	}
	// db.php-Drop-in der SQLite-Integration einrichten (Platzhalter ersetzen).
	const sqliteDir = path.join(
		content,
		'plugins',
		'sqlite-database-integration'
	);
	const dbCopy = fs
		.readFileSync( path.join( sqliteDir, 'db.copy' ), 'utf8' )
		.replace( '{SQLITE_IMPLEMENTATION_FOLDER_PATH}', sqliteDir )
		.replace( '{SQLITE_PLUGIN}', 'sqlite-database-integration/load.php' );
	fs.writeFileSync( path.join( content, 'db.php' ), dbCopy );

	// Theme und Plugin aus dem Repository einbinden.
	const links = [
		[
			path.join( ROOT, 'themes/wir-mittendrin' ),
			path.join( content, 'themes/wir-mittendrin' ),
		],
		[
			path.join( ROOT, 'plugins/wir-mittendrin-core' ),
			path.join( content, 'plugins/wir-mittendrin-core' ),
		],
		// Kind-Theme nur für den E2E-Test T-E2E-CHILD-THEME (Paket 8-1).
		[
			path.join( ROOT, 'tests/e2e/fixtures/themes/wir-mittendrin-kind' ),
			path.join( content, 'themes/wir-mittendrin-kind' ),
		],
	];
	for ( const [ src, dest ] of links ) {
		if ( ! fs.existsSync( dest ) ) {
			fs.symlinkSync( src, dest, 'dir' );
		}
	}
	// Test-Hilfen für E2E: Hinweis eines „fremden“ Plugins (nur mit Parameter aktiv) und
	// Versand an den SMTP-Testempfänger (nur wenn er läuft).
	fs.mkdirSync( path.join( content, 'mu-plugins' ), { recursive: true } );
	for ( const name of [
		'vw-e2e-notice.php',
		'vw-e2e-mail.php',
		'vw-e2e-rtl.php',
	] ) {
		const target = path.join( content, 'mu-plugins', name );
		if ( ! fs.existsSync( target ) ) {
			fs.symlinkSync(
				path.join( ROOT, 'tests/e2e/fixtures', name ),
				target,
				'file'
			);
		}
	}

	const config = path.join( WP_DIR, 'wp-config.php' );
	if ( ! fs.existsSync( config ) ) {
		const salts = Array.from( { length: 8 }, () =>
			Math.random().toString( 36 ).slice( 2 )
		);
		fs.writeFileSync(
			config,
			`<?php
// Lokale Entwicklungsumgebung (tools/local-env) – nicht für Produktivbetrieb.
define( 'DB_NAME', 'wordpress' );
define( 'DB_USER', '' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', '' );
define( 'DB_DIR', __DIR__ . '/../db/' );
define( 'DB_FILE', 'dev.sqlite' );
define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );
${ [ 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ].map( ( k, i ) => `define( '${ k }', 'local-${ salts[ i ] }' );` ).join( '\n' ) }
$table_prefix = 'wp_';
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', __DIR__ . '/../debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
define( 'WP_HOME', '${ URL }' );
define( 'WP_SITEURL', '${ URL }' );
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
`
		);
	}
	fs.mkdirSync( path.join( LOCAL, 'db' ), { recursive: true } );
	fs.copyFileSync(
		path.join( ROOT, 'tools/local-env/router.php' ),
		path.join( LOCAL, 'router.php' )
	);

	let installed = true;
	try {
		wp( [ 'core', 'is-installed' ], { stdio: 'ignore' } );
	} catch {
		installed = false;
	}
	if ( ! installed ) {
		wp( [
			'core',
			'install',
			`--url=${ URL }`,
			'--title=Wir-mittendrin Entwicklung',
			'--admin_user=admin',
			'--admin_password=password',
			'--admin_email=admin@example.org',
			'--skip-email',
		] );
		wp( [ 'option', 'update', 'permalink_structure', '/%postname%/' ] );
		wp( [ 'language', 'core', 'install', 'de_DE' ] );
		wp( [ 'site', 'switch-language', 'de_DE' ] );
		wp( [
			'user',
			'create',
			'redaktion',
			'redaktion@example.org',
			'--role=editor',
			'--user_pass=password',
		] );
		wp( [
			'user',
			'create',
			'autor',
			'autor@example.org',
			'--role=author',
			'--user_pass=password',
		] );
	}
	wp( [ 'theme', 'activate', 'wir-mittendrin' ] );
	if (
		fs.existsSync(
			path.join(
				ROOT,
				'plugins/wir-mittendrin-core/wir-mittendrin-core.php'
			)
		)
	) {
		wp( [ 'plugin', 'activate', 'wir-mittendrin-core' ] );
	}
	const php = execFileSync( 'php', [ '-r', 'echo PHP_VERSION;' ] ).toString();
	console.log(
		`✓ Lokale Umgebung eingerichtet: WordPress ${ WP_VERSION }, PHP ${ php } (Mindestanforderung: WP ${ REQ.wordpress.requires }, PHP ${ REQ.php.requires })`
	);
}

function isRunning() {
	if ( ! fs.existsSync( PID_FILE ) ) {
		return false;
	}
	try {
		process.kill( Number( fs.readFileSync( PID_FILE, 'utf8' ) ), 0 );
		return true;
	} catch {
		return false;
	}
}

function start() {
	setup();
	if ( isRunning() ) {
		console.log( `Server läuft bereits: ${ URL }` );
		return;
	}
	const out = fs.openSync( LOG_FILE, 'a' );
	const child = spawn(
		'php',
		[
			'-d',
			'memory_limit=512M',
			'-S',
			`localhost:${ PORT }`,
			'-t',
			WP_DIR,
			path.join( LOCAL, 'router.php' ),
		],
		{
			detached: true,
			stdio: [ 'ignore', out, out ],
			env: { ...process.env, PHP_CLI_SERVER_WORKERS: '4' },
		}
	);
	child.unref();
	fs.writeFileSync( PID_FILE, String( child.pid ) );
	const sink = spawn(
		process.execPath,
		[ path.join( ROOT, 'tools/local-env/smtp-sink.mjs' ) ],
		{ detached: true, stdio: [ 'ignore', out, out ] }
	);
	sink.unref();
	fs.writeFileSync( SINK_PID_FILE, String( sink.pid ) );
	console.log( `✓ Server gestartet: ${ URL } (admin / password)` );
	console.log( '✓ SMTP-Testempfänger: 127.0.0.1:2525 → .local/mail/' );
}

function stop() {
	if ( isRunning() ) {
		process.kill( Number( fs.readFileSync( PID_FILE, 'utf8' ) ) );
		console.log( 'Server gestoppt.' );
	}
	fs.rmSync( PID_FILE, { force: true } );
	try {
		process.kill( Number( fs.readFileSync( SINK_PID_FILE, 'utf8' ) ) );
	} catch {}
	fs.rmSync( SINK_PID_FILE, { force: true } );
}

const [ cmd = 'start', ...rest ] = process.argv.slice( 2 );
switch ( cmd ) {
	case 'setup':
		setup();
		break;
	case 'start':
		start();
		break;
	case 'stop':
		stop();
		break;
	case 'reset':
		stop();
		fs.rmSync( path.join( LOCAL, 'db' ), { recursive: true, force: true } );
		start();
		break;
	case 'status':
		console.log( isRunning() ? `läuft: ${ URL }` : 'gestoppt' );
		break;
	case 'wp':
		wp( rest );
		break;
	default:
		console.error( `Unbekannter Befehl: ${ cmd }` );
		process.exit( 1 );
}
