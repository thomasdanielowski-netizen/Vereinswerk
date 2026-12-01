#!/usr/bin/env node
/**
 * Erzeugt reproduzierbare Installationspakete (Plan §18, ADR-018):
 *   dist/wir-mittendrin-<version>.zip, dist/wir-mittendrin-core-<version>.zip
 * sowie je ein (noch unsigniertes) Release-Manifest `<zip>.json` mit SHA-256.
 *
 * Reproduzierbar: sortierte Einträge, feste Zeitstempel und Rechte, keine
 * Entwicklungsdateien. Zwei Builds aus demselben Stand ergeben identische Hashes.
 */
import crypto from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const REQ = JSON.parse(
	fs.readFileSync( path.join( ROOT, 'tools/requirements.json' ), 'utf8' )
);
// Zielordner; der Update-Test baut die aktuelle Version getrennt von den Paketen in dist/.
const DIST = process.env.WIR_MITTENDRIN_DIST
	? path.resolve( process.env.WIR_MITTENDRIN_DIST )
	: path.join( ROOT, 'dist' );

/** Auszuschließende Pfade (relativ zum Paket), gemeinsam für beide Pakete. */
const EXCLUDE = [
	/^node_modules(\/|$)/,
	/^tests?(\/|$)/,
	/^package(-lock)?\.json$/,
	/\.map$/,
	/(^|\/)\.[^/]+$/,
	/\.scss$/,
];

const PACKAGES = [
	{
		dir: 'themes/wir-mittendrin',
		slug: REQ.packages.theme.slug,
		version: REQ.packages.theme.version,
		requires: { 'wir-mittendrin-core': null },
		// JavaScript-Quellen (das Theme liefert nur build/ aus).
		exclude: [ /^src(\/|$)/ ],
	},
	{
		dir: 'plugins/wir-mittendrin-core',
		slug: REQ.packages.plugin.slug,
		version: REQ.packages.plugin.version,
		requires: { 'wir-mittendrin': null },
		// PHP liegt im Plugin unter src/ und wird ausgeliefert; JS-Quellen unter src-js/ nicht.
		exclude: [ /^src-js(\/|$)/ ],
	},
];

// Fester Zeitstempel (MS-DOS-Format): 1980-01-01 00:00.
const DOS_TIME = 0;
const DOS_DATE = ( 0 << 9 ) | ( 1 << 5 ) | 1;

function listFiles( dir, exclude, base = dir ) {
	return fs
		.readdirSync( dir, { withFileTypes: true } )
		.flatMap( ( entry ) => {
			const full = path.join( dir, entry.name );
			const rel = path
				.relative( base, full )
				.split( path.sep )
				.join( '/' );
			if ( [ ...EXCLUDE, ...exclude ].some( ( rx ) => rx.test( rel ) ) ) {
				return [];
			}
			if ( entry.isSymbolicLink() ) {
				throw new Error(
					`Symlinks sind in Paketen nicht erlaubt: ${ rel }`
				);
			}
			return entry.isDirectory()
				? listFiles( full, exclude, base )
				: [ rel ];
		} )
		.sort();
}

function zip( entries ) {
	const locals = [];
	const centrals = [];
	let offset = 0;
	for ( const { name, data } of entries ) {
		const nameBuf = Buffer.from( name, 'utf8' );
		const deflated = zlib.deflateRawSync( data, { level: 9 } );
		const useDeflate = deflated.length < data.length;
		const body = useDeflate ? deflated : data;
		const crc = zlib.crc32( data );
		const local = Buffer.alloc( 30 );
		local.writeUInt32LE( 0x04034b50, 0 );
		local.writeUInt16LE( 20, 4 );
		local.writeUInt16LE( 0x0800, 6 ); // UTF-8-Dateinamen.
		local.writeUInt16LE( useDeflate ? 8 : 0, 8 );
		local.writeUInt16LE( DOS_TIME, 10 );
		local.writeUInt16LE( DOS_DATE, 12 );
		local.writeUInt32LE( crc, 14 );
		local.writeUInt32LE( body.length, 18 );
		local.writeUInt32LE( data.length, 22 );
		local.writeUInt16LE( nameBuf.length, 26 );
		local.writeUInt16LE( 0, 28 );
		locals.push( local, nameBuf, body );

		const central = Buffer.alloc( 46 );
		central.writeUInt32LE( 0x02014b50, 0 );
		central.writeUInt16LE( ( 3 << 8 ) | 20, 4 ); // Unix, Version 2.0.
		central.writeUInt16LE( 20, 6 );
		central.writeUInt16LE( 0x0800, 8 );
		central.writeUInt16LE( useDeflate ? 8 : 0, 10 );
		central.writeUInt16LE( DOS_TIME, 12 );
		central.writeUInt16LE( DOS_DATE, 14 );
		central.writeUInt32LE( crc, 16 );
		central.writeUInt32LE( body.length, 20 );
		central.writeUInt32LE( data.length, 24 );
		central.writeUInt16LE( nameBuf.length, 28 );
		central.writeUInt32LE( ( 0o100644 << 16 ) >>> 0, 38 ); // -rw-r--r--
		central.writeUInt32LE( offset, 42 );
		centrals.push( central, nameBuf );
		offset += local.length + nameBuf.length + body.length;
	}
	const centralBuf = Buffer.concat( centrals );
	const end = Buffer.alloc( 22 );
	end.writeUInt32LE( 0x06054b50, 0 );
	end.writeUInt16LE( entries.length, 8 );
	end.writeUInt16LE( entries.length, 10 );
	end.writeUInt32LE( centralBuf.length, 12 );
	end.writeUInt32LE( offset, 16 );
	return Buffer.concat( [ ...locals, centralBuf, end ] );
}

fs.mkdirSync( DIST, { recursive: true } );
for ( const pkg of PACKAGES ) {
	const dir = path.join( ROOT, pkg.dir );
	const files = listFiles( dir, pkg.exclude );
	const required = pkg.dir.startsWith( 'themes/' )
		? [
				'style.css',
				'theme.json',
				'functions.php',
				'inc/kernel/loader.php',
			]
		: [
				'wir-mittendrin-core.php',
				'src/Plugin.php',
				'src/kernel/loader.php',
			];
	for ( const file of required ) {
		if ( ! files.includes( file ) ) {
			throw new Error(
				`${ pkg.slug }: Pflichtdatei fehlt im Paket: ${ file }`
			);
		}
	}
	if (
		pkg.dir.startsWith( 'themes/' ) &&
		! files.includes( 'build/admin.js' )
	) {
		throw new Error(
			'Build fehlt – bitte zuerst `npm run build` ausführen.'
		);
	}
	// Veralteter Build (Befund 8-1: Core 0.10.3 wurde mit block.json-Version 0.10.0 gepackt):
	// Jeder gebaute Block muss dieselbe Version tragen wie das Paket.
	for ( const rel of files.filter( ( f ) =>
		/^build\/blocks\/[^/]+\/block\.json$/.test( f )
	) ) {
		const { version } = JSON.parse(
			fs.readFileSync( path.join( dir, rel ), 'utf8' )
		);
		if ( version && version !== pkg.version ) {
			throw new Error(
				`${ pkg.slug }: ${ rel } hat Version ${ version } statt ${ pkg.version } – bitte zuerst \`npm run build\` ausführen.`
			);
		}
	}
	const entries = files.map( ( rel ) => ( {
		name: `${ pkg.slug }/${ rel }`,
		data: fs.readFileSync( path.join( dir, rel ) ),
	} ) );
	const archive = zip( entries );
	const name = `${ pkg.slug }-${ pkg.version }.zip`;
	fs.writeFileSync( path.join( DIST, name ), archive );
	const sha256 = crypto
		.createHash( 'sha256' )
		.update( archive )
		.digest( 'hex' );
	const manifest = {
		slug: pkg.slug,
		version: pkg.version,
		sha256,
		requiresWordPress: REQ.wordpress.requires,
		requiresPHP: REQ.php.requires,
		requires: Object.fromEntries(
			Object.keys( pkg.requires ).map( ( other ) => [
				other,
				REQ.packages[ other === 'wir-mittendrin' ? 'theme' : 'plugin' ]
					.version,
			] )
		),
		$comment:
			'Unsigniert. Die Ed25519-Signatur (<zip>.json.sig) erzeugt der Release-Prozess (Phase 9).',
	};
	fs.writeFileSync(
		path.join( DIST, `${ name }.json` ),
		JSON.stringify( manifest, null, 2 ) + '\n'
	);
	console.log(
		`✓ dist/${ name } (${ files.length } Dateien, SHA-256 ${ sha256 })`
	);
}
