/**
 * Phase 8-1: Datenerhalt der Module über Theme-Wechsel und Plugin-Deaktivierung
 * (T-E2E-THEME-SWITCH und T-E2E-PLUGIN-DEACTIVATE, Modulanteil; A03.37, A43.29, A43.30).
 * Der Designanteil steht in design-roundtrip.spec.js.
 *
 * Projekte, Personen, Sprachfassungen und SEO-Beschreibung liegen im Plugin (Inhaltstypen und
 * Seiten-Meta). Nach einem Wechsel zu Twenty Twenty-Five und zurück sowie nach Aus- und
 * Einschalten des Plugins sind alle Werte unverändert; Inhalte bleiben ohne Plugin lesbar.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

const META = {
	vw_project: [ 'wm_start_date', 'wm_funding_goal', 'wm_funding_raised' ],
	vw_person: [ 'wm_role_title', 'wm_email', 'wm_publish_email' ],
	pages: [ 'wm_meta_description', 'wm_easy_language_page' ],
};

test.describe( 'Datenerhalt der Module (Phase 8-1)', () => {
	test.describe.configure( { mode: 'serial' } );

	/** @type {{type:string,id:number}[]} */
	const items = [];

	test.beforeAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		const create = ( type, data ) =>
			requestUtils.rest( {
				path: `/wp/v2/${ type }`,
				method: 'POST',
				data: { status: 'publish', ...data },
			} );
		const easy = await create( 'pages', {
			title: 'Erhalt – Leichte Sprache',
			content:
				'<!-- wp:paragraph --><p>Leicht gesagt, das bleibt so.</p><!-- /wp:paragraph -->',
		} );
		const page = await create( 'pages', {
			title: 'Erhalt – Ausgangsseite',
			content:
				'<!-- wp:paragraph --><p>Inhalt der Ausgangsseite bleibt.</p><!-- /wp:paragraph -->',
			meta: {
				wm_meta_description:
					'Beschreibung für Suchmaschinen, bleibt erhalten.',
				wm_easy_language_page: easy.id,
			},
		} );
		const project = await create( 'vw_project', {
			title: 'Erhalt – Projekt',
			content:
				'<!-- wp:paragraph --><p>Projektbeschreibung bleibt.</p><!-- /wp:paragraph -->',
			meta: {
				wm_start_date: '2026-05-01',
				wm_funding_goal: 5000,
				wm_funding_raised: 1250,
			},
		} );
		const person = await create( 'vw_person', {
			title: 'Erhalt – Person',
			meta: {
				wm_role_title: 'Kassenwartin',
				wm_email: 'kasse@example.org',
				wm_publish_email: true,
			},
		} );
		items.push(
			{ type: 'pages', id: easy.id },
			{ type: 'pages', id: page.id },
			{ type: 'vw_project', id: project.id },
			{ type: 'vw_person', id: person.id }
		);
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.activateTheme( 'wir-mittendrin' );
		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		for ( const { type, id } of items ) {
			await requestUtils.rest( {
				path: `/wp/v2/${ type }/${ id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	/**
	 * Titel, Inhalt und Meta aller Einträge (Bearbeitungsansicht).
	 *
	 * @param {Object} requestUtils RequestUtils.
	 */
	async function snapshot( requestUtils ) {
		const out = {};
		for ( const { type, id } of items ) {
			const item = await requestUtils.rest( {
				path: `/wp/v2/${ type }/${ id }`,
				params: { context: 'edit' },
			} );
			const keys = META[ type ] || [];
			out[ `${ type }:${ id }` ] = {
				title: item.title.raw,
				content: item.content.raw,
				meta: Object.fromEntries(
					keys
						.filter( ( k ) => k in ( item.meta || {} ) )
						.map( ( k ) => [ k, item.meta[ k ] ] )
				),
			};
		}
		return out;
	}

	test( 'Wechsel zu Twenty Twenty-Five und zurück: Module unverändert, Inhalte lesbar (T-E2E-THEME-SWITCH)', async ( {
		requestUtils,
	} ) => {
		const before = await snapshot( requestUtils );
		expect(
			Object.values( before ).some(
				( v ) => v.meta.wm_easy_language_page === items[ 0 ].id
			)
		).toBe( true );

		await requestUtils.activateTheme( 'twentytwentyfive' );
		for ( const { type, id } of items.filter(
			( i ) => 'vw_person' !== i.type
		) ) {
			const res = await requestUtils.request.get(
				'pages' === type
					? `/?page_id=${ id }`
					: `/?post_type=${ type }&p=${ id }`
			);
			expect( res.status(), `${ type } ${ id }` ).toBe( 200 );
			expect( await res.text() ).toContain( 'bleibt' );
		}
		// Plugin-Daten bleiben auch unter einem fremden Theme vollständig (Zuordnung im Plugin).
		expect( await snapshot( requestUtils ) ).toEqual( before );

		await requestUtils.activateTheme( 'wir-mittendrin' );
		expect( await snapshot( requestUtils ) ).toEqual( before );
		const page = await requestUtils.request.get(
			`/?page_id=${ items[ 1 ].id }`
		);
		const html = await page.text();
		expect( html ).toContain(
			'content="Beschreibung für Suchmaschinen, bleibt erhalten."'
		);
	} );

	test( 'Plugin aus und wieder an: Module und Seiten-Meta unverändert (T-E2E-PLUGIN-DEACTIVATE)', async ( {
		requestUtils,
	} ) => {
		const before = await snapshot( requestUtils );

		await requestUtils.deactivatePlugin( 'wir-mittendrin-core' );
		const page = await requestUtils.request.get(
			`/?page_id=${ items[ 1 ].id }`
		);
		expect( page.status() ).toBe( 200 );
		expect( await page.text() ).toContain(
			'Inhalt der Ausgangsseite bleibt.'
		);

		await requestUtils.activatePlugin( 'wir-mittendrin-core' );
		expect( await snapshot( requestUtils ) ).toEqual( before );
		const project = await requestUtils.request.get(
			`/?post_type=vw_project&p=${ items[ 2 ].id }`
		);
		expect( project.status() ).toBe( 200 );
	} );
} );
