/**
 * Prüflauf für das Importpaket „Wir mittendrin e. V.“ auf einer Testinstallation (emuliert, Chromium).
 *
 * Je Seite in 1440 und 390 px: Status 200, genau eine H1, keine übersprungenen Überschriftenebenen,
 * axe ohne „serious“/„critical“, kein horizontaler Überlauf, keine Anfragen an fremde Hosts.
 * Dazu: alle internen Links und Downloads erreichbar, Kontaktformular ohne JavaScript absenden
 * (Nachricht kommt beim SMTP-Testempfänger an die Admin-Adresse an), GiroCode lesen und mit den
 * Bankdaten vergleichen.
 *
 * Aufruf: node tools/migration/wir-mittendrin/check.mjs [Basis-URL] [Admin-Adresse]
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';

const require = createRequire( import.meta.url );
const { chromium } = require( 'playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const ROOT = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'../../..'
);
const BASE = ( process.argv[ 2 ] || 'http://localhost:8891' ).replace(
	/\/$/,
	''
);
const ADMIN = process.argv[ 3 ] || 'admin@example.org';
const MAIL = path.join( ROOT, '.local/mail' );
const SITE = JSON.parse(
	fs.readFileSync(
		path.join(
			ROOT,
			'.local/migration/wir-mittendrin/paket/wir-mittendrin-import-wir-mittendrin/data/site.json'
		),
		'utf8'
	)
);
const PAGES = [
	...SITE.pages.map( ( p ) => ( p.front ? '/' : `/${ p.slug }/` ) ),
	...SITE.projects.map( ( p ) => `/projekte/${ p.slug }/` ),
];
const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];
const problems = [];
const fail = ( msg ) => {
	problems.push( msg );
	console.log( `  ✗ ${ msg }` );
};

const browser = await chromium.launch();
const links = new Set();
for ( const url of PAGES ) {
	for ( const width of [ 1440, 390 ] ) {
		const context = await browser.newContext( {
			viewport: { width, height: 900 },
			locale: 'de-DE',
			reducedMotion: 'reduce',
		} );
		const page = await context.newPage();
		const external = [];
		page.on( 'request', ( r ) => {
			const u = new URL( r.url() );
			if (
				u.protocol.startsWith( 'http' ) &&
				u.origin !== new URL( BASE ).origin
			) {
				external.push( r.url() );
			}
		} );
		const res = await page.goto( BASE + url, { waitUntil: 'networkidle' } );
		const where = `${ url } (${ width } px)`;
		if ( res.status() !== 200 ) {
			fail( `${ where }: Status ${ res.status() }` );
		}
		const h = await page.evaluate( () => {
			const list = [
				...document.querySelectorAll( 'main :is(h1,h2,h3,h4,h5,h6)' ),
			].filter( ( x ) => x.getClientRects().length );
			let last = 0;
			const skips = [];
			for ( const x of list ) {
				const l = Number( x.tagName[ 1 ] );
				if ( last && l > last + 1 ) {
					skips.push(
						`${ x.tagName } „${ x.textContent.trim().slice( 0, 40 ) }“`
					);
				}
				last = l;
			}
			return {
				h1: list.filter( ( x ) => x.tagName === 'H1' ).length,
				skips,
			};
		} );
		if ( h.h1 !== 1 ) {
			fail( `${ where }: ${ h.h1 } H1` );
		}
		if ( h.skips.length ) {
			fail( `${ where }: Ebenensprung ${ h.skips.join( ', ' ) }` );
		}
		const overflow = await page.evaluate(
			() => document.documentElement.scrollWidth - window.innerWidth
		);
		if ( overflow > 0 ) {
			fail( `${ where }: horizontaler Überlauf ${ overflow } px` );
		}
		if ( external.length ) {
			fail(
				`${ where }: fremde Hosts ${ [ ...new Set( external.map( ( e ) => new URL( e ).host ) ) ].join( ', ' ) }`
			);
		}
		const axe = await new AxeBuilder( { page } ).withTags( TAGS ).analyze();
		for ( const v of axe.violations.filter( ( x ) =>
			[ 'serious', 'critical' ].includes( x.impact )
		) ) {
			fail(
				`${ where }: axe ${ v.id } (${ v.nodes.length }×: ${ v.nodes[ 0 ].target.join( ' ' ) })`
			);
		}
		if ( width === 1440 ) {
			for ( const href of await page.$$eval( 'a[href]', ( as ) =>
				as.map( ( a ) => a.href )
			) ) {
				if ( href.startsWith( BASE ) ) {
					links.add( href.split( '#' )[ 0 ] );
				}
			}
		}
		await context.close();
	}
	console.log( `✓ ${ url }` );
}

// Interne Links und Downloads.
const request = ( await browser.newContext() ).request;
let broken = 0;
for ( const href of links ) {
	const r = await request.get( href, {
		failOnStatusCode: false,
		maxRedirects: 5,
	} );
	if ( r.status() >= 400 ) {
		broken++;
		fail( `Link ${ href.replace( BASE, '' ) }: Status ${ r.status() }` );
	}
}
console.log(
	`✓ ${ links.size } interne Links und Downloads geprüft (${ broken } kaputt)`
);

// Kontaktformular ohne JavaScript.
fs.mkdirSync( MAIL, { recursive: true } );
for ( const f of fs.readdirSync( MAIL ) ) {
	fs.unlinkSync( path.join( MAIL, f ) );
}
{
	const context = await browser.newContext( {
		javaScriptEnabled: false,
		locale: 'de-DE',
	} );
	const page = await context.newPage();
	await page.goto( `${ BASE }/kontakt/` );
	await page.fill( '[name="wm[name]"]', 'Testperson Import' );
	await page.fill( '[name="wm[email]"]', 'test@example.org' );
	await page.fill( '[name="wm[message]"]', 'Testnachricht aus dem Prüflauf' );
	await page.check( '[name="wm[privacy]"]' );
	await page.click( '.wm-form__submit' );
	if ( ! /wm-sent=/.test( page.url() ) ) {
		fail( `Kontaktformular: keine Bestätigung (${ page.url() })` );
	}
	let mail = null;
	for ( let i = 0; i < 20 && ! mail; i++ ) {
		await new Promise( ( r ) => setTimeout( r, 250 ) );
		const files = fs
			.readdirSync( MAIL )
			.filter( ( f ) => f.endsWith( '.json' ) );
		for ( const f of files ) {
			const m = JSON.parse(
				fs.readFileSync( path.join( MAIL, f ), 'utf8' )
			);
			if (
				( m.text || '' ).includes( 'Testnachricht aus dem Prüflauf' )
			) {
				mail = m;
			}
		}
	}
	if ( ! mail ) {
		fail( 'Kontaktformular: keine E-Mail beim Testempfänger' );
	} else if (
		! mail.envelope.to.includes( ADMIN ) ||
		mail.envelope.to.some( ( t ) => t.includes( 'wir-mittendrin.de' ) )
	) {
		fail(
			`Kontaktformular: Empfänger ${ mail.envelope.to.join( ', ' ) } (erwartet nur ${ ADMIN })`
		);
	} else {
		console.log(
			`✓ Kontaktformular: Nachricht an ${ mail.envelope.to.join( ', ' ) }`
		);
	}
	await context.close();
}

// GiroCode lesen.
{
	const context = await browser.newContext( { locale: 'de-DE' } );
	const page = await context.newPage();
	await page.goto( `${ BASE }/spenden/`, { waitUntil: 'networkidle' } );
	await page.addScriptTag( { path: require.resolve( 'jsqr/dist/jsQR.js' ) } );
	const payload = await page.evaluate( async () => {
		const svg = document.querySelector( '.wm-donation__qr svg' );
		if ( ! svg ) {
			return null;
		}
		const img = new Image();
		img.src =
			'data:image/svg+xml;charset=utf-8,' +
			encodeURIComponent( new XMLSerializer().serializeToString( svg ) );
		await img.decode();
		const size = 600;
		const canvas = Object.assign( document.createElement( 'canvas' ), {
			width: size,
			height: size,
		} );
		const ctx = canvas.getContext( '2d' );
		ctx.fillStyle = '#fff';
		ctx.fillRect( 0, 0, size, size );
		ctx.drawImage( img, 40, 40, size - 80, size - 80 );
		const data = ctx.getImageData( 0, 0, size, size );
		return window.jsQR( data.data, size, size )?.data ?? null;
	} );
	const org = SITE.organization;
	if ( ! payload ) {
		fail( 'GiroCode: nicht lesbar' );
	} else {
		const lines = payload.split( '\n' );
		if (
			lines[ 0 ] !== 'BCD' ||
			lines[ 5 ] !== org.account_holder ||
			lines[ 6 ] !== org.iban ||
			lines[ 4 ] !== org.bic
		) {
			fail(
				`GiroCode: Inhalt passt nicht (${ lines.slice( 0, 8 ).join( ' | ' ) })`
			);
		} else {
			console.log(
				`✓ GiroCode gelesen: ${ lines[ 5 ] }, ${ lines[ 6 ] }, ${ lines[ 4 ] }`
			);
		}
	}
	await context.close();
}

// Editor: Alle importierten Inhalte müssen ohne „Dieser Block enthält unerwarteten oder ungültigen
// Inhalt“ öffnen (Markup des Generators = save-Ausgabe der Blöcke dieser WordPress-Version).
{
	const context = await browser.newContext( {
		viewport: { width: 1400, height: 900 },
	} );
	const page = await context.newPage();
	await page.goto( `${ BASE }/wp-login.php` );
	await page.fill( '#user_login', process.env.WP_USER || 'admin' );
	await page.fill( '#user_pass', process.env.WP_PASS || 'password' );
	await page.click( '#wp-submit' );
	await page.waitForURL( /wp-admin/ );
	const nonce = await (
		await page.request.get(
			`${ BASE }/wp-admin/admin-ajax.php?action=rest-nonce`
		)
	).text();
	const ids = [];
	for ( const type of [ 'pages', 'vw_project', 'blocks' ] ) {
		const r = await page.request.get(
			`${ BASE }/?rest_route=/wp/v2/${ type }&per_page=100&context=edit&_fields=id,slug`,
			{ headers: { 'X-WP-Nonce': nonce } }
		);
		const items = r.ok() ? await r.json() : [];
		if ( ! r.ok() ) {
			fail(
				`Editor-Prüfung: ${ type } nicht abrufbar (Status ${ r.status() })`
			);
		}
		ids.push( ...items.map( ( it ) => [ type, it.id, it.slug ] ) );
	}
	let checked = 0;
	for ( const [ type, id, slug ] of ids ) {
		await page.goto(
			`${ BASE }/wp-admin/post.php?post=${ id }&action=edit`
		);
		await page
			.waitForFunction(
				() =>
					window.wp?.data?.select( 'core/block-editor' )?.getBlocks()
						.length > 0,
				null,
				{ timeout: 60000 }
			)
			.catch( () => {} );
		const bad = await page.evaluate( () => {
			const out = [];
			const walk = ( blocks ) =>
				blocks.forEach( ( b ) => {
					if ( ! b.isValid || b.name === 'core/missing' ) {
						out.push( b.name );
					}
					walk( b.innerBlocks );
				} );
			walk( window.wp.data.select( 'core/block-editor' ).getBlocks() );
			return out;
		} );
		checked++;
		if ( bad.length ) {
			fail(
				`Editor ${ type } ${ slug }: ungültige Blöcke ${ bad.join( ', ' ) }`
			);
		}
	}
	console.log( `✓ ${ checked } Inhalte im Editor geöffnet, Blöcke geprüft` );
	await context.close();
}

await browser.close();
console.log(
	problems.length ? `\n${ problems.length } Befunde.` : '\nKeine Befunde.'
);
process.exit( problems.length ? 1 : 0 );
