/**
 * E-Mails aus dem SMTP-Testempfänger (tools/local-env/smtp-sink.mjs, `.local/mail/`).
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );

const DIR = path.join( __dirname, '../../../.local/mail' );

function read() {
	if ( ! fs.existsSync( DIR ) ) {
		return [];
	}
	return fs
		.readdirSync( DIR )
		.filter( ( f ) => f.endsWith( '.json' ) )
		.sort()
		.map( ( f ) =>
			JSON.parse( fs.readFileSync( path.join( DIR, f ), 'utf8' ) )
		);
}

function clearMails() {
	if ( fs.existsSync( DIR ) ) {
		for ( const f of fs.readdirSync( DIR ) ) {
			fs.rmSync( path.join( DIR, f ), { force: true } );
		}
	}
}

/**
 * Auf E-Mails warten.
 *
 * @param {Function} match   Bedingung je E-Mail.
 * @param {number}   count   Erwartete Anzahl.
 * @param {number}   timeout Höchstdauer (ms).
 * @return {Promise<Object[]>} Gefundene E-Mails.
 */
async function waitForMails( match = () => true, count = 1, timeout = 10000 ) {
	const end = Date.now() + timeout;
	let found = [];
	while ( Date.now() < end ) {
		found = read().filter( match );
		if ( found.length >= count ) {
			return found;
		}
		await new Promise( ( r ) => setTimeout( r, 200 ) );
	}
	return found;
}

module.exports = { clearMails, readMails: read, waitForMails };
