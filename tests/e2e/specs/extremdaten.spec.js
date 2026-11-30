/**
 * Phase 8-1: Extremdaten (T-E2E-EXTREME-CONTENT, automatisierter Teil von T-MAN-EXTREME-CONTENT;
 * A43.19–A43.25). Sehr lange Titel und Wörter, fehlende Bilder, viele Projekte und Beiträge und
 * leere Archive: Die Seiten antworten, haben genau eine H1 und laufen bei 390 und 1440 px nicht
 * seitlich über. PHP-Meldungen prüft der CI-Schritt nach den E2E-Tests (debug.log).
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

const LONG_WORD =
	'Donaudampfschifffahrtselektrizitätenhauptbetriebswerkbauunterbeamtengesellschaft';
const LONG_TITLE = `${ LONG_WORD } – ${ 'Ein sehr langer Titel mit vielen Wörtern, '.repeat(
	5
) }Ende`;

test.describe( 'Extremdaten (Phase 8-1)', () => {
	test.describe.configure( { mode: 'serial' } );
	test.setTimeout( 300_000 );

	/** @type {{type:string,id:number}[]} */
	const created = [];
	let pageLink = '';
	let postLink = '';

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		const create = async ( type, data ) => {
			const item = await requestUtils.rest( {
				path: `/wp/v2/${ type }`,
				method: 'POST',
				data: { status: 'publish', ...data },
			} );
			created.push( { type, id: item.id } );
			return item;
		};
		const page = await create( 'pages', {
			title: LONG_TITLE,
			content: [
				`<!-- wp:paragraph --><p>${ LONG_WORD.repeat( 3 ) }</p><!-- /wp:paragraph -->`,
				// Bild, dessen Datei fehlt (gelöschter Anhang, umgezogene Seite).
				'<!-- wp:image --><figure class="wp-block-image"><img src="/wp-content/uploads/gibt-es-nicht.jpg" alt="Fehlendes Bild"/></figure><!-- /wp:image -->',
				`<!-- wp:heading --><h2 class="wp-block-heading">${ LONG_TITLE }</h2><!-- /wp:heading -->`,
				'<!-- wp:table --><figure class="wp-block-table"><table><tbody><tr>' +
					`<td>${ LONG_WORD }</td><td>${ LONG_WORD }</td><td>${ LONG_WORD }</td>` +
					'</tr></tbody></table></figure><!-- /wp:table -->',
			].join( '\n' ),
		} );
		pageLink = page.link;
		const post = await create( 'posts', {
			title: LONG_TITLE,
			content: `<!-- wp:paragraph --><p>${ LONG_WORD }</p><!-- /wp:paragraph -->`,
			excerpt: LONG_WORD.repeat( 4 ),
		} );
		postLink = post.link;
		for ( let i = 1; i <= 40; i++ ) {
			await create( 'vw_project', {
				title: `Projekt ${ i } ${ 0 === i % 7 ? LONG_WORD : '' }`,
				excerpt: 0 === i % 5 ? LONG_WORD.repeat( 2 ) : '',
			} );
			await create( 'posts', { title: `Beitrag ${ i }` } );
		}
	} );

	test.afterAll( async ( { requestUtils } ) => {
		for ( const { type, id } of created ) {
			await requestUtils.rest( {
				path: `/wp/v2/${ type }/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	for ( const width of [ 390, 1440 ] ) {
		test( `Seiten mit Extremdaten bei ${ width } px`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height: 900 } );
			const targets = [
				[
					'Seite mit langem Titel, fehlendem Bild, breiter Tabelle',
					pageLink,
				],
				[ 'Beitrag mit langem Titel', postLink ],
				[ 'Projektarchiv mit 40 Einträgen', '/?post_type=vw_project' ],
				[
					'Beitragsübersicht mit vielen Beiträgen',
					'/?post_type=post',
				],
				[ 'leeres Archiv (Veranstaltungen)', '/?post_type=vw_event' ],
				[ 'Suche ohne Treffer', '/?s=gibtesnichtxyz' ],
			];
			for ( const [ label, url ] of targets ) {
				const res = await page.goto( url );
				expect( res.status(), label ).toBeLessThan( 400 );
				const metrics = await page.evaluate( () => ( {
					overflow:
						document.documentElement.scrollWidth -
						window.innerWidth,
					h1: document.querySelectorAll( 'h1' ).length,
					fatal: /Fatal error|Warning:|Notice:/.test(
						document.body.innerText
					),
				} ) );
				expect( metrics.overflow, `Überlauf: ${ label }` ).toBe( 0 );
				expect( metrics.h1, `eine H1: ${ label }` ).toBe( 1 );
				expect( metrics.fatal, `PHP-Meldung: ${ label }` ).toBe(
					false
				);
			}
		} );
	}
} );
