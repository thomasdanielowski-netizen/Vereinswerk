#!/usr/bin/env node
/**
 * Übersetzungen erzeugen (ADR-009): POT → de_DE.po (aus translations_de.py) → .mo + JSON für JS.
 *
 * JSON für Skripte: `wp i18n make-json` erzeugt je Quelldatei eine Datei; dieses Skript führt
 * sie je Build-Einstiegspunkt (build/admin.js, build/editor.js) zusammen und benennt sie so,
 * wie WordPress sie sucht: {domain}-{locale}-{md5(relativer Skriptpfad)}.json.
 * Benötigt: tools/local-env (WP-CLI im Cache).
 */
import { execFileSync } from 'node:child_process';
import crypto from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../..'
);
const WP_CLI = path.join( ROOT, '.local/cache/wp-cli.phar' );
const ROOTFLAG = process.getuid?.() === 0 ? [ '--allow-root' ] : [];
const wp = ( args, cwd = ROOT ) =>
	execFileSync( 'php', [ WP_CLI, ...ROOTFLAG, ...args ], {
		cwd,
		stdio: 'inherit',
	} );

const PACKAGES = [
	{
		dir: 'themes/wir-mittendrin',
		domain: 'wir-mittendrin',
		po: 'languages/de_DE.po',
		// Bedienbausteine aus packages/admin-ui werden in beide Bundles gebündelt (ADR-026).
		extra: 'packages/admin-ui',
		entries: {
			'src/admin/': 'build/admin.js',
			'src/editor/': 'build/editor.js',
			'src/common/': [ 'build/admin.js', 'build/editor.js' ],
			'packages/admin-ui/': [ 'build/admin.js', 'build/editor.js' ],
		},
	},
	{
		dir: 'plugins/wir-mittendrin-core',
		domain: 'wir-mittendrin-core',
		po: 'languages/wir-mittendrin-core-de_DE.po',
		// Je Block ein Editor-Skript (ADR-031): src-js/blocks/<name>/ → build/blocks/<name>/index.js.
		entries: {
			...blockEntries( 'plugins/wir-mittendrin-core' ),
			// Seitenleisten-Panels der Inhaltsmodule (Phase 6a).
			'src-js/modules/': 'build/modules/index.js',
		},
	},
];

/**
 * Zuordnung Quellordner → Editor-Skript für die Blöcke eines Pakets.
 *
 * @param {string} pkgDir Paketordner relativ zum Projekt.
 * @return {Object<string,string>} Zuordnung.
 */
function blockEntries( pkgDir ) {
	const src = path.join( ROOT, pkgDir, 'src-js/blocks' );
	if ( ! fs.existsSync( src ) ) {
		return {};
	}
	return Object.fromEntries(
		fs
			.readdirSync( src, { withFileTypes: true } )
			.filter( ( entry ) => entry.isDirectory() )
			.map( ( entry ) => [
				`src-js/blocks/${ entry.name }/`,
				`build/blocks/${ entry.name }/index.js`,
			] )
	);
}

for ( const pkg of PACKAGES ) {
	const dir = path.join( ROOT, pkg.dir );
	const pot = path.join( dir, `languages/${ pkg.domain }.pot` );
	const merge = [];
	if ( pkg.extra ) {
		// Eigenes POT für das Zusatzpaket; Fundstellen relativ zum Projekt, damit make-json
		// sie über den Präfix „packages/…“ dem Bundle zuordnen kann.
		const extraPot = path.join(
			ROOT,
			'.local',
			`${ pkg.domain }-extra.pot`
		);
		wp( [
			'i18n',
			'make-pot',
			path.join( ROOT, pkg.extra ),
			extraPot,
			`--domain=${ pkg.domain }`,
			'--exclude=node_modules',
			'--skip-audit',
			'--skip-php',
		] );
		fs.writeFileSync(
			extraPot,
			fs.readFileSync( extraPot, 'utf8' ).replace(
				/^#: (.+)$/gm,
				( line, refs ) =>
					'#: ' +
					refs
						.split( ' ' )
						.map( ( ref ) => `${ pkg.extra }/${ ref }` )
						.join( ' ' )
			)
		);
		merge.push( `--merge=${ extraPot }` );
	}
	wp( [
		'i18n',
		'make-pot',
		dir,
		pot,
		`--domain=${ pkg.domain }`,
		'--exclude=node_modules,build,vendor',
		'--skip-audit',
		...merge,
	] );
	execFileSync(
		'python3',
		[
			path.join( ROOT, 'tools/i18n/fill_po.py' ),
			pot,
			path.join( dir, pkg.po ),
		],
		{ stdio: 'inherit' }
	);
	wp( [ 'i18n', 'make-mo', path.join( dir, 'languages' ) ] );

	if ( Object.keys( pkg.entries ).length === 0 ) {
		continue;
	}
	const tmp = fs.mkdtempSync( path.join( ROOT, '.local/i18n-' ) );
	wp(
		[ 'i18n', 'make-json', path.join( dir, pkg.po ), tmp, '--no-purge' ],
		dir
	);
	const merged = {};
	for ( const file of fs.readdirSync( tmp ) ) {
		const data = JSON.parse(
			fs.readFileSync( path.join( tmp, file ), 'utf8' )
		);
		const prefix = Object.keys( pkg.entries ).find( ( p ) =>
			data.source.startsWith( p )
		);
		if ( ! prefix ) {
			throw new Error( `Keine Zuordnung für ${ data.source }` );
		}
		for ( const target of [].concat( pkg.entries[ prefix ] ) ) {
			merged[ target ] ??= {
				...data,
				source: target,
				locale_data: {
					messages: { '': data.locale_data.messages[ '' ] },
				},
			};
			Object.assign(
				merged[ target ].locale_data.messages,
				data.locale_data.messages
			);
		}
	}
	fs.rmSync( tmp, { recursive: true } );
	for ( const old of fs
		.readdirSync( path.join( dir, 'languages' ) )
		.filter( ( f ) => f.endsWith( '.json' ) ) ) {
		fs.rmSync( path.join( dir, 'languages', old ) );
	}
	for ( const [ target, data ] of Object.entries( merged ) ) {
		const md5 = crypto.createHash( 'md5' ).update( target ).digest( 'hex' );
		const name = `${ pkg.domain }-de_DE-${ md5 }.json`;
		fs.writeFileSync(
			path.join( dir, 'languages', name ),
			JSON.stringify( data )
		);
		console.log(
			`✓ ${ pkg.dir }/languages/${ name } ← ${ target } (${ Object.keys( data.locale_data.messages ).length - 1 } Texte)`
		);
	}
}
