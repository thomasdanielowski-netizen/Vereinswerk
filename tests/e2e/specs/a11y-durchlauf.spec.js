/**
 * Barrierefreiheit im Durchlauf (Paket 8-1), emuliert, in allen vier Designs:
 *
 * - T-A11Y-ZOOM: Textabstände nach WCAG 1.4.12 (Zeilenhöhe 1,5, Absatzabstand 2em, Zeichen-
 *   abstand 0,12em, Wortabstand 0,16em) bei 320 und 1440 px: kein horizontaler Überlauf,
 *   kein abgeschnittener Text in Schaltflächen, Überschriften, Navigation und Karten.
 * - T-A11Y-TARGET-SIZE: bei 390 px sind Menü-Knopf, Hilfen-Knopf, Schaltflächen und
 *   Formular-Schaltflächen mindestens 44 × 44 px groß; jedes andere Bedienelement außer Links im
 *   Fließtext mindestens 24 × 24 px (WCAG 2.5.8).
 * - T-A11Y-FOCUS: Jeder Halt der Tab-Reihenfolge zeigt einen Fokusrahmen von mindestens 2 px
 *   (outline) oder einen gleichwertigen Schatten.
 * - T-A11Y-KEYBOARD: keine Tastaturfalle; mit Tab erreicht man das Ende der Seite, mit
 *   Umschalt+Tab wieder den Anfang.
 *
 * Die Seite enthält Banner, Spalten, Karten, Akkordeon, Registerkarten, Galerie, Formular und
 * Schaltflächen aus der Vorlagenbibliothek. Echte Hilfstechnik und echte Geräte ersetzen diese
 * Prüfung nicht (T-MAN-*).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const { createPage } = require( './helpers' );

const DESIGNS = [ 'gemeinschaft', 'lebensfreude', 'klarheit', 'tradition' ];
const PATTERNS = [
	'hero-bild-rechts',
	'abschnitt-drei-spalten',
	'abschnitt-schaltflaechen',
	'abschnitt-faq',
	'abschnitt-registerkarten',
	'abschnitt-kontakt-formular',
	'abschnitt-kartenlink',
];
const SPACING = `
	* { line-height: 1.5 !important; letter-spacing: 0.12em !important; word-spacing: 0.16em !important; }
	p { margin-bottom: 2em !important; }
`;

test.describe( 'Barrierefreiheit im Durchlauf (8-1)', () => {
	test.describe.configure( { mode: 'serial' } );
	let link = '';
	let id = 0;

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		const page = await createPage(
			requestUtils,
			'Durchlauf Barrierefreiheit',
			PATTERNS.map(
				( p ) => `<!-- wp:pattern {"slug":"wir-mittendrin/${ p }"} /-->`
			).join( '\n\n' ),
			'publish'
		);
		link = new URL( page.link ).pathname;
		id = page.id;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			path: '/wir-mittendrin/v1/designs/switch',
			method: 'POST',
			data: { design: 'gemeinschaft' },
		} );
		if ( id ) {
			await requestUtils.rest( {
				path: `/wp/v2/pages/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	for ( const design of DESIGNS ) {
		test( `${ design }: Textabstände, Zielgrößen, Fokus, Tastatur`, async ( {
			browser,
			requestUtils,
		} ) => {
			await requestUtils.rest( {
				path: '/wir-mittendrin/v1/designs/switch',
				method: 'POST',
				data: { design },
			} );

			// T-A11Y-ZOOM: Textabstände nach WCAG 1.4.12.
			for ( const width of [ 320, 1440 ] ) {
				const context = await browser.newContext( {
					storageState: { cookies: [], origins: [] },
					viewport: { width, height: 900 },
				} );
				const page = await context.newPage();
				for ( const url of [ link, '/' ] ) {
					await page.goto( url );
					await page.addStyleTag( { content: SPACING } );
					await page.waitForTimeout( 100 );
					const result = await page.evaluate( () => {
						const root = document.documentElement;
						const clipped = [
							...document.querySelectorAll(
								'h1, h2, h3, .wp-block-button__link, button, nav a, .wp-block-navigation-item__content, label, summary, .wp-block-accordion-heading__toggle'
							),
						]
							.filter( ( el ) => {
								const r = el.getBoundingClientRect();
								if ( r.width === 0 || r.height === 0 ) {
									return false;
								}
								const s = window.getComputedStyle( el );
								const hides = [
									s.overflow,
									s.overflowX,
									s.overflowY,
								].some( ( o ) =>
									[ 'hidden', 'clip' ].includes( o )
								);
								return (
									hides &&
									( el.scrollWidth > el.clientWidth + 1 ||
										el.scrollHeight > el.clientHeight + 1 )
								);
							} )
							.map( ( el ) => el.outerHTML.slice( 0, 90 ) );
						return {
							overflow: root.scrollWidth - root.clientWidth,
							clipped,
						};
					} );
					const where = `${ design } ${ url } bei ${ width } px mit Textabständen`;
					expect(
						result.overflow,
						`${ where }: Überlauf`
					).toBeLessThanOrEqual( 0 );
					expect(
						result.clipped,
						`${ where }: abgeschnitten`
					).toEqual( [] );
				}
				await context.close();
			}

			// T-A11Y-TARGET-SIZE bei 390 px.
			const mobile = await browser.newContext( {
				storageState: { cookies: [], origins: [] },
				viewport: { width: 390, height: 844 },
			} );
			const phone = await mobile.newPage();
			await phone.goto( link );
			const sizes = await phone.evaluate( () => {
				const large = [];
				const small = [];
				const visible = ( el ) => {
					const r = el.getBoundingClientRect();
					const s = window.getComputedStyle( el );
					// Sprunglinks und andere Texte nur für Bildschirmleser werden erst bei Fokus sichtbar.
					return (
						r.width > 1 &&
						r.height > 1 &&
						'hidden' !== s.visibility &&
						! el.closest( '.screen-reader-text' )
					);
				};
				for ( const el of document.querySelectorAll(
					'.wp-block-navigation__responsive-container-open, .vwt-opener, .wp-block-button__link, form button, form [type="submit"]'
				) ) {
					const r = el.getBoundingClientRect();
					if (
						visible( el ) &&
						( r.width < 44 - 0.5 || r.height < 44 - 0.5 )
					) {
						large.push(
							`${ el.className || el.tagName } ${ Math.round( r.width ) }×${ Math.round( r.height ) }`
						);
					}
				}
				for ( const el of document.querySelectorAll(
					'a[href], button, input:not([type="hidden"]), select, textarea, [role="tab"], summary'
				) ) {
					if ( ! visible( el ) ) {
						continue;
					}
					// Ausnahme WCAG 2.5.8: Links im Fließtext.
					if (
						'A' === el.tagName &&
						el.closest( 'p, li, figcaption, td' ) &&
						! el.closest( 'nav' )
					) {
						continue;
					}
					// Ausnahme: Kontrollkästchen mit beschriftendem Label (Fläche gilt mit Label).
					if (
						[ 'checkbox', 'radio' ].includes( el.type ) &&
						el.closest( 'label' )
					) {
						continue;
					}
					const r = el.getBoundingClientRect();
					if ( r.width < 24 - 0.5 || r.height < 24 - 0.5 ) {
						small.push(
							`${ el.tagName.toLowerCase() }.${ el.className } ${ Math.round( r.width ) }×${ Math.round( r.height ) }`
						);
					}
				}
				return { large, small };
			} );
			expect( sizes.large, `${ design }: 44 × 44 px` ).toEqual( [] );
			expect( sizes.small, `${ design }: 24 × 24 px` ).toEqual( [] );
			await mobile.close();

			// T-A11Y-FOCUS und T-A11Y-KEYBOARD bei 1440 px.
			const desk = await browser.newContext( {
				storageState: { cookies: [], origins: [] },
				viewport: { width: 1440, height: 900 },
			} );
			const page = await desk.newPage();
			await page.goto( link );
			const stops = [];
			const weak = [];
			let repeated = 0;
			let last = '';
			for ( let i = 0; i < 120; i++ ) {
				await page.keyboard.press( 'Tab' );
				const info = await page.evaluate( () => {
					const el = document.body.ownerDocument.activeElement;
					// Nach dem letzten Element verlässt der Fokus die Seite (Firefox lässt
					// activeElement dabei stehen).
					if (
						! el ||
						el === document.body ||
						! document.hasFocus()
					) {
						return null;
					}
					const s = window.getComputedStyle( el );
					const outline =
						'none' !== s.outlineStyle
							? parseFloat( s.outlineWidth )
							: 0;
					const shadow = 'none' !== s.boxShadow;
					const path = [];
					for (
						let n = el;
						n && n !== document.body;
						n = n.parentElement
					) {
						path.unshift(
							n.tagName +
								[ ...n.parentElement.children ].indexOf( n )
						);
					}
					return {
						key: path.join( '>' ),
						label: `${ el.tagName.toLowerCase() } „${ ( el.textContent || el.getAttribute( 'aria-label' ) || '' ).trim().slice( 0, 30 ) }“`,
						ok: outline >= 2 || shadow,
						isLast:
							[
								...document.querySelectorAll(
									'a[href], button, input, select, textarea, summary, [tabindex]'
								),
							]
								.filter(
									( n ) =>
										n.tabIndex >= 0 &&
										! n.disabled &&
										n.getClientRects().length > 0
								)
								.pop() === el,
						footer: !! el.closest( 'footer' ),
					};
				} );
				if ( ! info ) {
					break;
				}
				// Bleibt der Fokus auf dem letzten tabbaren Element stehen, ist die Seite zu Ende
				// (Firefox lässt den Fokus dort); anderswo wäre es eine Tastaturfalle.
				if ( info.key === last && info.isLast ) {
					break;
				}
				repeated = info.key === last ? repeated + 1 : 0;
				expect(
					repeated,
					`Tastaturfalle bei ${ info.label }`
				).toBeLessThan( 2 );
				last = info.key;
				stops.push( info );
				if ( ! info.ok ) {
					weak.push( info.label );
				}
			}
			expect( stops.length, `${ design }: Tab-Halte` ).toBeGreaterThan(
				10
			);
			expect(
				stops.some( ( s ) => s.footer ),
				`${ design }: Fußbereich per Tab erreicht`
			).toBe( true );
			expect( weak, `${ design }: Fokusrahmen unter 2 px` ).toEqual( [] );
			// Zurück mit Umschalt+Tab: nach genau so vielen Schritten wie Halten am ersten Halt.
			for ( let i = 0; i < stops.length; i++ ) {
				await page.keyboard.press( 'Shift+Tab' );
			}
			const first = await page.evaluate( () => {
				const path = [];
				for (
					let n = document.body.ownerDocument.activeElement;
					n && n !== document.body;
					n = n.parentElement
				) {
					path.unshift(
						n.tagName + [ ...n.parentElement.children ].indexOf( n )
					);
				}
				return path.join( '>' );
			} );
			expect(
				first,
				`${ design }: Umschalt+Tab erreicht den Anfang`
			).toBe( stops[ 0 ].key );
			await desk.close();
		} );
	}
} );
