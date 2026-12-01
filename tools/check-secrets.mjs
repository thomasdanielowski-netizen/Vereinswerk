#!/usr/bin/env node
/**
 * Secret-Scan ohne fremden Dienst (T-SEC-SECRETS, Phase 8-2).
 *
 * Prüft alle versionierten Dateien und – wenn vorhanden – den Inhalt der Installationspakete in
 * `dist/*.zip` auf Zugangsdaten: private Schlüssel, bekannte Token-Formate (GitHub, Slack,
 * AWS, Google, Stripe, npm, OpenAI/Anthropic), Passwörter in Konfigurationsdateien und
 * Dateien, die nicht ins Repository gehören (.env, *.pem, id_rsa).
 *
 * Bewusste Ausnahmen stehen in ALLOW (Datei + Grund), z. B. das Test-Passwort der lokalen
 * Umgebung („admin / password“), die nur auf localhost läuft.
 *
 * Aufruf: node tools/check-secrets.mjs [--dist]
 */
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';

const ROOT = path.resolve(
	path.dirname( new URL( import.meta.url ).pathname ),
	'..'
);

const PATTERNS = [
	[
		'privater Schlüssel',
		/-----BEGIN (?:RSA |EC |DSA |OPENSSH |PGP )?PRIVATE KEY( BLOCK)?-----/,
	],
	[
		'GitHub-Token',
		/\b(?:ghp|gho|ghu|ghs|ghr)_[A-Za-z0-9]{36}\b|\bgithub_pat_[A-Za-z0-9_]{60,}\b/,
	],
	[ 'Slack-Token', /\bxox[abposr]-[A-Za-z0-9-]{10,}\b/ ],
	[ 'AWS-Schlüssel', /\b(?:AKIA|ASIA)[0-9A-Z]{16}\b/ ],
	[ 'Google-API-Schlüssel', /\bAIza[0-9A-Za-z_-]{35}\b/ ],
	[ 'Stripe-Schlüssel', /\b(?:sk|rk)_live_[0-9A-Za-z]{20,}\b/ ],
	[ 'npm-Token', /\bnpm_[A-Za-z0-9]{36}\b/ ],
	[ 'KI-API-Schlüssel', /\bsk-(?:ant-|proj-)?[A-Za-z0-9_-]{32,}\b/ ],
	[
		'JWT',
		/\beyJ[A-Za-z0-9_-]{10,}\.eyJ[A-Za-z0-9_-]{10,}\.[A-Za-z0-9_-]{10,}\b/,
	],
	[
		'Passwort im Klartext',
		/\b(?:DB_PASSWORD|SMTP_PASS(?:WORD)?|password|passwd|api[_-]?key|secret)\b\s*[:=]>?\s*['"](?![a-z_]+['"])[^'"\s]{8,}['"]/i,
	],
];
// „Passwort im Klartext“ meldet keine reinen Bezeichner wie Optionsnamen
// (`SECRET = 'wir_mittendrin_form_secret'`): nur Kleinbuchstaben und Unterstriche sind kein Geheimnis.

const BAD_FILES =
	/(^|\/)(\.env(\..+)?|id_rsa|id_ed25519|.*\.pem|.*\.p12|.*\.pfx|credentials\.json)$/;

/** Bewusste Ausnahmen: Datei (Präfix) => Grund. */
const ALLOW = {
	'tools/check-secrets.mjs': 'Muster dieses Prüfskripts',
	'tests/':
		'Testdaten (keine echten Zugangsdaten); Testschlüssel werden zur Laufzeit erzeugt',
	'package-lock.json': 'Integritäts-Hashes der Pakete',
	'composer.lock': 'Integritäts-Hashes der Pakete',
	'docs/': 'Dokumentation (Beispiele, keine Zugangsdaten)',
};

const allowed = ( file ) =>
	Object.keys( ALLOW ).some(
		( prefix ) => file === prefix || file.startsWith( prefix )
	);

const findings = [];

function scan( name, text ) {
	if ( BAD_FILES.test( name ) ) {
		findings.push(
			`${ name }: Datei gehört nicht ins Repository oder Paket`
		);
	}
	if ( allowed( name ) ) {
		return;
	}
	const lines = text.split( '\n' );
	lines.forEach( ( line, i ) => {
		for ( const [ label, re ] of PATTERNS ) {
			if ( re.test( line ) ) {
				findings.push( `${ name }:${ i + 1 }: ${ label }` );
			}
		}
	} );
}

const binary =
	/\.(png|jpe?g|gif|webp|avif|ico|woff2?|ttf|otf|zip|pdf|mo|mp4|webm)$/i;

const files = execFileSync( 'git', [ 'ls-files', '-z' ], { cwd: ROOT } )
	.toString()
	.split( '\0' )
	.filter( Boolean );
for ( const file of files ) {
	if ( binary.test( file ) ) {
		if ( BAD_FILES.test( file ) ) {
			findings.push( `${ file }: Datei gehört nicht ins Repository` );
		}
		continue;
	}
	const abs = path.join( ROOT, file );
	if ( ! fs.existsSync( abs ) || fs.statSync( abs ).size > 2_000_000 ) {
		continue;
	}
	scan( file, fs.readFileSync( abs, 'utf8' ) );
}

let zips = 0;
if ( process.argv.includes( '--dist' ) ) {
	const dist = path.join( ROOT, 'dist' );
	for ( const zip of fs.existsSync( dist ) ? fs.readdirSync( dist ) : [] ) {
		if ( ! zip.endsWith( '.zip' ) ) {
			continue;
		}
		zips++;
		const zipPath = path.join( dist, zip );
		const list = execFileSync( 'unzip', [ '-Z1', zipPath ] )
			.toString()
			.split( '\n' )
			.filter( ( e ) => e && ! e.endsWith( '/' ) );
		for ( const entry of list ) {
			const name = `${ zip }!${ entry }`;
			if ( BAD_FILES.test( entry ) ) {
				findings.push( `${ name }: Datei gehört nicht ins Paket` );
			}
			if ( binary.test( entry ) ) {
				continue;
			}
			const text = execFileSync( 'unzip', [ '-p', zipPath, entry ], {
				maxBuffer: 64 * 1024 * 1024,
			} ).toString();
			// Pakete enthalten weder Tests noch Doku: dort gelten keine Ausnahmen.
			for ( const [ label, re ] of PATTERNS ) {
				text.split( '\n' ).forEach( ( line, i ) => {
					if ( re.test( line ) ) {
						findings.push( `${ name }:${ i + 1 }: ${ label }` );
					}
				} );
			}
		}
	}
}

if ( findings.length ) {
	console.error( `✗ Secret-Scan: ${ findings.length } Fund(e)` );
	console.error( findings.join( '\n' ) );
	process.exit( 1 );
}
console.log(
	`✓ Secret-Scan: ${ files.length } Dateien${ zips ? `, ${ zips } Pakete` : '' } ohne Zugangsdaten`
);
