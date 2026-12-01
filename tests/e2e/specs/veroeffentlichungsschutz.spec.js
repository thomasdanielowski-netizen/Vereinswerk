/**
 * T-E2E-PUBLISH-GUARD (Freigabe 21 Teil): Keine Aktion veröffentlicht oder löscht ohne
 * ausdrückliche Bestätigung, emuliert.
 *
 * Auf jedem Bildschirm der Verwaltung wird jede sichtbare Schaltfläche geklickt, deren Name
 * veröffentlichen, zurücksetzen, wiederherstellen, entfernen, löschen, importieren, neu starten
 * oder Schlüssel tauschen bedeutet (gleiche Namen je Bildschirm einmal). Alle schreibenden
 * Anfragen werden abgefangen und abgebrochen – der Test verändert nichts.
 *
 * Erlaubt ist nach einem Klick:
 * - ein Bestätigungsdialog (der Test bricht ihn ab; danach darf nichts gesendet worden sein),
 * - eine Anfrage, die nur den Entwurf ändert,
 * - eine Veröffentlichung, wenn die Schaltfläche selbst „Veröffentlichen“ heißt (ausdrücklich).
 * Ein Fehler ist jede andere Anfrage, die veröffentlicht oder löscht (Liste LIVE).
 * Beim Laden der Bildschirme darf nichts Schreibendes gesendet werden.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

/**
 * Bildschirm frisch laden (nicht nur das Sprungziel wechseln) und warten, bis er steht.
 *
 * @param {import('@playwright/test').Page} page   Seite.
 * @param {string}                          screen Hash-Route.
 */
async function open( page, screen ) {
	await page.goto( 'about:blank' );
	await page.goto( `/wp-admin/admin.php?page=wir-mittendrin#${ screen }` );
	await expect( page.locator( '.vw-app .vw-main h1' ).first() ).toBeVisible();
	await page.waitForLoadState( 'networkidle' );
	await page.waitForTimeout( 300 );
}

const SCREENS = [
	'/gestalten/designs',
	'/gestalten/farben',
	'/gestalten/schrift-layout',
	'/gestalten/kopfbereich',
	'/gestalten/fussbereich',
	'/gestalten/navigation',
	'/gestalten/boxen',
	'/gestalten/beitraege',
	'/gestalten/bewegung',
	'/gestalten/barrierefreiheit',
	'/gestalten/mobil',
	'/gestalten/seitenlayouts',
	'/gestalten/startseite',
	'/gestalten/werkzeugleiste',
	'/verwalten/einstellungen',
	'/verwalten/vereinsdaten',
	'/verwalten/datenschutz',
	'/verwalten/formulare',
	'/verwalten/import-export',
	'/verwalten/module',
	'/verwalten/spenden',
	'/verwalten/suchmaschinen',
	'/verwalten/werkzeuge',
];

/** Schaltflächen mit Wirkung auf die Webseite (Englisch in der Verwaltung, Deutsch zur Sicherheit). */
const ACTION =
	/publish|reset|restore|remove|delete|import|start again|restart|rotate|discard|veröffentl|zurücksetz|wiederherst|entfern|lösch|importier|verwerf|neu starten/i;
const EXPLICIT_PUBLISH = /^(publish|veröffentlichen)\b/i;

/** Anfragen, die veröffentlichen oder löschen (Methode und Pfad). */
const LIVE = [
	[ /POST|PUT|PATCH/, /\/settings\/[a-z0-9-]+\/(publish|reset|restore)$/ ],
	[ /POST/, /\/designs\/(draft\/publish|switch|[a-z0-9-]+\/reset)$/ ],
	[ /POST/, /\/designs\/(versions|backups)\/[^/]+\/restore$/ ],
	[ /POST/, /\/transfer\/import$/ ],
	[ /POST/, /\/setup\/(restart|finish)$/ ],
	[ /POST/, /\/keys\// ],
	[ /POST/, /\/events\/\d+\/(skip|detach)$/ ],
	[ /POST/, /\/demo\// ],
	[ /POST|DELETE/, /\/samples$/ ],
	[ /DELETE/, /./ ],
	[ /POST|PUT|PATCH/, /\/wp\/v2\/(menu-items|navigation|pages|posts)\b/ ],
];
const PUBLISH_ROUTE = /\/(settings\/[a-z0-9-]+|designs\/draft)\/publish$/;

/**
 * REST-Pfad einer Anfrage (wp-json oder rest_route).
 *
 * @param {string} url Adresse.
 */
function restPath( url ) {
	const u = new URL( url );
	return decodeURIComponent(
		u.searchParams.get( 'rest_route' ) ||
			u.pathname.replace( /^.*\/wp-json/, '' )
	);
}

test.describe( 'Veröffentlichungsschutz (Freigabe 21)', () => {
	test( 'keine Veröffentlichung oder Löschung ohne Bestätigung (T-E2E-PUBLISH-GUARD)', async ( {
		page,
		requestUtils,
	} ) => {
		test.setTimeout( 900_000 );
		const sent = [];
		let allowDraft = false;
		const drafts = new Set();
		await page.route( '**/*', ( route ) => {
			const req = route.request();
			const url = req.url();
			if (
				'GET' !== req.method() &&
				( url.includes( '/wp-json/' ) || url.includes( 'rest_route=' ) )
			) {
				// X-HTTP-Method-Override von apiFetch berücksichtigen.
				const method =
					req.headers()[ 'x-http-method-override' ] || req.method();
				const entry = { method, path: restPath( url ) };
				sent.push( entry );
				// Entwurf speichern (PATCH ohne Aktion) darf durch; alles andere wird abgebrochen.
				if (
					allowDraft &&
					'PATCH' === method &&
					/\/settings\/[a-z0-9-]+$/.test( entry.path )
				) {
					drafts.add( entry.path.split( '/' ).pop() );
					return route.continue();
				}
				return route.abort();
			}
			return route.continue();
		} );
		const live = ( r ) =>
			LIVE.some(
				( [ method, path ] ) =>
					method.test( r.method ) && path.test( r.path )
			);

		const violations = [];
		const clicked = [];
		for ( const screen of SCREENS ) {
			sent.length = 0;
			await open( page, screen );
			expect(
				sent.filter( live ),
				`${ screen }: beim Laden nichts Schreibendes`
			).toEqual( [] );
			const names = await page.evaluate( ( source ) => {
				const rx = new RegExp( source, 'i' );
				return [
					...new Set(
						[ ...document.querySelectorAll( '#wpbody button' ) ]
							.filter( ( b ) => b.offsetParent && ! b.disabled )
							.map( ( b ) =>
								(
									b.getAttribute( 'aria-label' ) ||
									b.textContent
								).trim()
							)
							.filter( ( n ) => rx.test( n ) )
					),
				];
			}, ACTION.source );
			for ( const name of names ) {
				sent.length = 0;
				await open( page, screen );
				const button = page
					.locator( '#wpbody' )
					.getByRole( 'button', { name, exact: true } )
					.first();
				if (
					! ( await button.count() ) ||
					! ( await button.isEnabled() )
				) {
					continue;
				}
				await button.click();
				await page.waitForTimeout( 600 );
				const dialog = page.locator( '[role="dialog"]' );
				const hasDialog = await dialog.isVisible().catch( () => false );
				const label = `${ screen }: „${ name }“`;
				clicked.push(
					`${ label } → ${ hasDialog ? 'Dialog' : 'direkt' }`
				);
				const direct = sent.filter( live );
				const allowed = direct.every(
					( r ) =>
						EXPLICIT_PUBLISH.test( name ) &&
						PUBLISH_ROUTE.test( r.path )
				);
				if ( direct.length && ! allowed ) {
					violations.push(
						`${ label }: ${ direct.map( ( r ) => `${ r.method } ${ r.path }` ).join( ', ' ) } ohne Bestätigung`
					);
				}
				if ( hasDialog ) {
					sent.length = 0;
					await page.keyboard.press( 'Escape' );
					await expect( dialog ).toBeHidden();
					if ( sent.filter( live ).length ) {
						violations.push(
							`${ label }: nach Abbrechen gesendet`
						);
					}
				}
			}
		}
		// „Veröffentlichen“ ist ohne Änderung gesperrt. Nach einer Änderung im Entwurf sendet nur
		// die ausdrückliche Schaltfläche die Veröffentlichung, das Ändern selbst nicht.
		allowDraft = true;
		for ( const screen of [
			'/gestalten/bewegung',
			'/verwalten/suchmaschinen',
		] ) {
			await open( page, screen );
			sent.length = 0;
			const field = page
				.locator( '.vw-main input[type="checkbox"]:visible' )
				.first();
			await field.click( { timeout: 15_000 } );
			await page.waitForTimeout( 800 );
			if ( sent.filter( live ).length ) {
				violations.push( `${ screen }: Ändern veröffentlicht sofort` );
			}
			sent.length = 0;
			const publish = page
				.locator( '#wpbody' )
				.getByRole( 'button', { name: EXPLICIT_PUBLISH } )
				.first();
			await expect( publish ).toBeEnabled();
			await publish.click();
			await page.waitForTimeout( 800 );
			// Mit Rückfrage: erst die Bestätigung im Dialog sendet die Veröffentlichung.
			const confirm = page.locator( '[role="dialog"]' );
			if ( await confirm.isVisible().catch( () => false ) ) {
				if ( sent.filter( live ).length ) {
					violations.push(
						`${ screen }: vor der Bestätigung gesendet`
					);
				}
				await confirm
					.getByRole( 'button', { name: EXPLICIT_PUBLISH } )
					.click();
				await page.waitForTimeout( 800 );
			}
			clicked.push( `${ screen }: „Publish“ nach Änderung` );
			const published = sent.filter( live );
			if (
				! published.some( ( r ) => PUBLISH_ROUTE.test( r.path ) ) ||
				published.some( ( r ) => ! PUBLISH_ROUTE.test( r.path ) )
			) {
				violations.push(
					`${ screen }: Veröffentlichen sendet ${ JSON.stringify( published ) }`
				);
			}
		}
		// Entwürfe aus dem zweiten Teil verwerfen (veröffentlicht wurde nichts).
		for ( const section of drafts ) {
			const current = await requestUtils.rest( {
				path: `/wir-mittendrin/v1/settings/${ section }`,
			} );
			await requestUtils.rest( {
				path: `/wir-mittendrin/v1/settings/${ section }/discard`,
				method: 'POST',
				headers: { 'If-Match': `"${ current.etag }"` },
			} );
		}
		console.log( `Geklickt:\n  ${ clicked.join( '\n  ' ) }` );
		expect( violations ).toEqual( [] );
		// Mindestumfang: die zentralen Aktionen wurden tatsächlich geprüft.
		for ( const expected of [
			/Reset design/,
			/Publish/,
			/Import/,
			/Restore/,
		] ) {
			expect(
				clicked.some( ( c ) => expected.test( c ) ),
				`${ expected } geprüft`
			).toBe( true );
		}
	} );
} );
