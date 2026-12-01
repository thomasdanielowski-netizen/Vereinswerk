/**
 * Import wie im echten Einsatz (Verwaltungsbereich): anmelden, Werkzeuge › Wir mittendrin
 * importieren, „Jetzt importieren“. Nicht per WP-CLI: Ohne Verwaltungsbereich und ohne sprechende
 * Adressen beim Laden registriert WordPress die Adressen der Förderprojekte nicht (`?vw_project=…`).
 *
 * Aufruf: node tools/migration/wir-mittendrin/import-admin.mjs [Basis-URL]
 */
import { createRequire } from 'node:module';
const require = createRequire( '/home/user/vereinswerk/package.json' );
const { chromium } = require( 'playwright' );
const BASE = process.argv[ 2 ] || 'http://localhost:8891';
const b = await chromium.launch();
const p = await b.newPage();
await p.goto( `${ BASE }/wp-login.php` );
await p.fill( '#user_login', 'admin' );
await p.fill( '#user_pass', 'password' );
await p.click( '#wp-submit' );
await p.waitForURL( /wp-admin/ );
await p.goto( `${ BASE }/wp-admin/tools.php?page=wir-mittendrin-import` );
await p.getByRole( 'button', { name: 'Jetzt importieren' } ).click();
await p.waitForSelector( '.notice-success', { timeout: 300000 } );
console.log(
	( await p.textContent( '.notice-success' ) )
		.replace( /\s+/g, ' ' )
		.trim()
		.slice( 0, 300 )
);
await b.close();
