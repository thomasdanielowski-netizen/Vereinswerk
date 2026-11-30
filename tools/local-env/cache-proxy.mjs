/**
 * Emulierter Seiten-Cache nach Art von LiteSpeed/Varnish (Plan §13.3, „emuliert“ im Testkatalog):
 * Ein Proxy vor der lokalen Umgebung speichert GET-Antworten (HTML, Status 200) ohne Cookies und
 * ohne `Cache-Control: no-store|no-cache|private` und liefert sie danach unverändert aus.
 * Anfragen mit Anmelde-Cookie und alle POST-Anfragen gehen immer an WordPress. Adressen in
 * Antworten werden auf den Proxy umgeschrieben. Kopfzeile `X-Wm-Cache: HIT|MISS|BYPASS`.
 *
 * Aufruf: node tools/local-env/cache-proxy.mjs [Port] [Ziel]
 */
import http from 'node:http';

const PORT = Number( process.argv[ 2 ] || 8890 );
const TARGET = new URL( process.argv[ 3 ] || 'http://localhost:8889' );
const cache = new Map();

function rewrite( text ) {
	return text.split( TARGET.host ).join( `localhost:${ PORT }` );
}

const server = http.createServer( ( req, res ) => {
	const cookie = req.headers.cookie || '';
	const bypass =
		req.method !== 'GET' || /wordpress_logged_in_/.test( cookie );
	if ( req.url === '/__purge' ) {
		cache.clear();
		res.end( 'purged' );
		return;
	}
	if ( ! bypass && cache.has( req.url ) ) {
		const hit = cache.get( req.url );
		res.writeHead( hit.status, { ...hit.headers, 'x-wm-cache': 'HIT' } );
		res.end( hit.body );
		return;
	}
	const chunks = [];
	req.on( 'data', ( c ) => chunks.push( c ) );
	req.on( 'end', () => {
		const headers = { ...req.headers, host: TARGET.host };
		for ( const key of [ 'origin', 'referer' ] ) {
			if ( headers[ key ] ) {
				headers[ key ] = headers[ key ]
					.split( `localhost:${ PORT }` )
					.join( TARGET.host );
			}
		}
		const upstream = http.request(
			{
				host: TARGET.hostname,
				port: TARGET.port,
				path: req.url,
				method: req.method,
				headers,
			},
			( up ) => {
				const body = [];
				up.on( 'data', ( c ) => body.push( c ) );
				up.on( 'end', () => {
					let data = Buffer.concat( body );
					const type = String( up.headers[ 'content-type' ] || '' );
					const out = { ...up.headers };
					delete out[ 'content-length' ];
					delete out[ 'transfer-encoding' ];
					if ( out.location ) {
						out.location = rewrite( out.location );
					}
					if ( /text\/html|json|javascript|css/.test( type ) ) {
						data = Buffer.from(
							rewrite( data.toString( 'utf8' ) )
						);
					}
					const cc = String( up.headers[ 'cache-control' ] || '' );
					const cacheable =
						! bypass &&
						up.statusCode === 200 &&
						/text\/html/.test( type ) &&
						! up.headers[ 'set-cookie' ] &&
						! /no-store|no-cache|private/.test( cc );
					if ( cacheable ) {
						cache.set( req.url, {
							status: 200,
							headers: out,
							body: data,
						} );
					}
					res.writeHead( up.statusCode, {
						...out,
						'x-wm-cache': bypass ? 'BYPASS' : 'MISS',
					} );
					res.end( data );
				} );
			}
		);
		upstream.on( 'error', ( e ) => {
			res.writeHead( 502 );
			res.end( String( e ) );
		} );
		upstream.end( Buffer.concat( chunks ) );
	} );
} );

server.listen( PORT, '127.0.0.1', () => {
	console.log(
		`Cache-Proxy (emuliert): http://localhost:${ PORT } → ${ TARGET.origin }`
	);
} );
