/**
 * SMTP-Testempfänger für die lokale Umgebung und die CI (ADR-024, Ersatz für Mailpit, das in
 * der Testumgebung nicht verfügbar ist). Nimmt jede Nachricht auf 127.0.0.1:2525 an und legt sie
 * als JSON in `.local/mail/` ab (Empfänger, Betreff, Kopfzeilen, Text). Versendet nichts.
 *
 * Aufruf: node tools/local-env/smtp-sink.mjs [Port]
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { SMTPServer } from 'smtp-server';
import { simpleParser } from 'mailparser';

const ROOT = path.resolve( path.dirname( fileURLToPath( import.meta.url ) ), '../..' );
const DIR = path.join( ROOT, '.local/mail' );
const PORT = Number( process.argv[ 2 ] || process.env.WM_SMTP_PORT || 2525 );

fs.mkdirSync( DIR, { recursive: true } );

const server = new SMTPServer( {
	authOptional: true,
	disabledCommands: [ 'STARTTLS', 'AUTH' ],
	logger: false,
	onData( stream, session, callback ) {
		simpleParser( stream )
			.then( ( mail ) => {
				const record = {
					received: new Date().toISOString(),
					envelope: {
						from: session.envelope.mailFrom?.address || '',
						to: session.envelope.rcptTo.map( ( r ) => r.address ),
					},
					subject: mail.subject || '',
					from: mail.from?.text || '',
					to: mail.to?.text || '',
					replyTo: mail.replyTo?.text || '',
					headers: Object.fromEntries(
						[ ...mail.headers ].map( ( [ k, v ] ) => [
							k,
							typeof v === 'string' ? v : JSON.stringify( v ),
						] )
					),
					text: mail.text || '',
				};
				const name = `${ Date.now() }-${ Math.random().toString( 36 ).slice( 2, 8 ) }.json`;
				fs.writeFileSync( path.join( DIR, name ), JSON.stringify( record, null, 2 ) );
				callback();
			} )
			.catch( callback );
	},
} );

server.listen( PORT, '127.0.0.1', () => {
	// eslint-disable-next-line no-console
	console.log( `SMTP-Testempfänger: 127.0.0.1:${ PORT } → ${ DIR }` );
} );
