/**
 * Teilphase 6b – Spenden, Einbettungen, SEO-Basis, Integrationen, Verwaltung. Test-IDs laut
 * Testkatalog: T-E2E-DONATION (Bankdaten, IBAN kopieren, QR-Code lesbar und richtig),
 * T-E2E-PRIVACY-EMBED (vor dem Klick keine Anfrage an den Dienst; Übergabe an Complianz),
 * T-E2E-SEO (Angaben ohne SEO-Plugin, keine doppelten mit Yoast SEO), T-E2E-PLUGIN-COMPAT
 * (Kernauswahl 6b: WP Super Cache in forms.spec.js, Yoast SEO, Complianz, WP Mail SMTP),
 * T-E2E-QUICKSTART (Kontakt- und Spendenseite), T-A11Y-ADMIN (neue Bildschirme).
 */
const path = require( 'node:path' );
const { execFileSync } = require( 'node:child_process' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const jsQR = require( 'jsqr' );
const { createPage } = require( './helpers' );
const { clearMails, waitForMails } = require( './mail-helpers' );

const ROOT = path.join( __dirname, '../../..' );
const LOGGED_OUT = { cookies: [], origins: [] };

const wp = ( ...args ) =>
	execFileSync(
		'node',
		[ path.join( ROOT, 'tools/local-env/local-env.mjs' ), 'wp', ...args ],
		{ cwd: ROOT, encoding: 'utf8', stdio: [ 'ignore', 'pipe', 'ignore' ] }
	).trim();

const installed = ( slug ) =>
	!! wp( 'plugin', 'list', `--name=${ slug }`, '--field=name' );

async function publish( requestUtils, section, values ) {
	const state = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }`,
	} );
	const draft = await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }`,
		method: 'PATCH',
		headers: { 'If-Match': `"${ state.etag }"` },
		data: { values },
	} );
	await requestUtils.rest( {
		path: `/wir-mittendrin/v1/settings/${ section }/publish`,
		method: 'POST',
		headers: { 'If-Match': `"${ draft.etag }"` },
	} );
}

test.describe( 'Spenden, Einbettungen, SEO und Integrationen (Teilphase 6b)', () => {
	test.afterEach( async ( { requestUtils } ) => {
		await requestUtils.deleteAllPages();
	} );

	test( 'Spendenbox: Bankdaten, IBAN kopieren, QR-Code lesbar (T-E2E-DONATION)', async ( {
		browser,
		browserName,
		requestUtils,
	} ) => {
		await publish( requestUtils, 'organization', {
			account_holder: 'Förderverein Grünfläche e. V.',
			iban: 'DE02 1203 0000 0000 2020 51',
			bic: 'BYLADEM1001',
		} );
		await publish( requestUtils, 'donations', {
			paypal_url: 'https://www.paypal.com/donate/?hosted_button_id=TEST',
		} );
		const page0 = await createPage(
			requestUtils,
			'E2E Spenden',
			'<!-- wp:wir-mittendrin/donation {"purpose":"Spende Schulhof","amounts":"25, 50"} /-->',
			'publish'
		);
		const context = await browser.newContext( {
			storageState: LOGGED_OUT,
		} );
		if ( browserName === 'chromium' ) {
			await context.grantPermissions( [
				'clipboard-read',
				'clipboard-write',
			] );
		}
		const page = await context.newPage();
		await page.goto( new URL( page0.link ).pathname );
		const box = page.locator( '.wm-donation' );
		await expect( box ).toContainText( 'DE02 1203 0000 0000 2020 51' );
		await expect( box ).toContainText( 'Spende Schulhof' );
		await expect( box ).toContainText( 'Zum Beispiel 25 €, 50 €' );
		await expect(
			box.getByRole( 'link', { name: /Mit PayPal spenden/ } )
		).toHaveAttribute( 'href', /paypal\.com/ );

		const copy = box.getByRole( 'button', { name: 'IBAN kopieren' } );
		await expect( copy ).toBeVisible();
		await copy.click();
		await expect( box.locator( '.wm-donation__copied' ) ).toHaveText(
			'IBAN kopiert'
		);
		if ( browserName === 'chromium' ) {
			expect(
				await page.evaluate( () => navigator.clipboard.readText() )
			).toBe( 'DE02120300000000202051' );
		}

		// QR-Code im Browser auf eine Fläche zeichnen und unabhängig lesen.
		const image = await page.evaluate( async () => {
			const svg = document.querySelector( '.wm-donation__qr-code' );
			const xml = new window.XMLSerializer().serializeToString( svg );
			const img = new window.Image();
			img.src =
				'data:image/svg+xml;charset=utf-8,' + encodeURIComponent( xml );
			await img.decode();
			const canvas = document.createElement( 'canvas' );
			canvas.width = 400;
			canvas.height = 400;
			const ctx = canvas.getContext( '2d' );
			ctx.imageSmoothingEnabled = false;
			ctx.drawImage( img, 0, 0, 400, 400 );
			return Array.from( ctx.getImageData( 0, 0, 400, 400 ).data );
		} );
		const code = jsQR( new Uint8ClampedArray( image ), 400, 400 );
		expect( code?.data.split( '\n' ) ).toEqual( [
			'BCD',
			'002',
			'1',
			'SCT',
			'BYLADEM1001',
			'Förderverein Grünfläche e. V.',
			'DE02120300000000202051',
			'',
			'',
			'',
			'Spende Schulhof',
		] );
		const results = await new AxeBuilder( { page } )
			.include( '.wm-donation' )
			.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa' ] )
			.analyze();
		expect(
			results.violations.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact )
			)
		).toEqual( [] );
		await context.close();
	} );

	test( 'Einbettung: vor dem Klick keine Anfrage an YouTube (T-E2E-PRIVACY-EMBED)', async ( {
		browser,
		requestUtils,
	} ) => {
		await publish( requestUtils, 'privacy', { embed_mode: 'two-click' } );
		const created = await createPage(
			requestUtils,
			'E2E Video',
			'<!-- wp:html --><iframe title="Vereinsfilm" width="560" height="315" src="https://www.youtube.com/embed/abc123"></iframe><!-- /wp:html -->',
			'publish'
		);
		const context = await browser.newContext( {
			storageState: LOGGED_OUT,
		} );
		const page = await context.newPage();
		const external = [];
		await page.route( /youtube|ytimg|googlevideo/, ( route ) => {
			external.push( route.request().url() );
			return route.fulfill( {
				status: 200,
				contentType: 'text/html',
				body: '<p>Testinhalt</p>',
			} );
		} );
		await page.goto( new URL( created.link ).pathname );
		const box = page.locator( '.wm-embed' );
		await expect( box ).toContainText( 'Inhalt von YouTube' );
		await expect( page.locator( 'iframe' ) ).toHaveCount( 0 );
		await page.waitForLoadState( 'networkidle' );
		expect( external ).toEqual( [] );
		await box
			.getByRole( 'button', { name: 'Inhalt von YouTube laden' } )
			.click();
		await expect( page.locator( '.wm-embed iframe' ) ).toHaveAttribute(
			'src',
			/youtube-nocookie\.com\/embed\/abc123/
		);
		await expect.poll( () => external.length ).toBeGreaterThan( 0 );
		await context.close();

		// Ohne JavaScript: Link zum Dienst.
		const noJs = await browser.newContext( {
			storageState: LOGGED_OUT,
			javaScriptEnabled: false,
		} );
		const plain = await noJs.newPage();
		await plain.goto( new URL( created.link ).pathname );
		await expect(
			plain.getByRole( 'link', { name: 'Auf YouTube öffnen' } )
		).toBeVisible();
		await expect(
			plain.getByRole( 'button', { name: /laden/ } )
		).toBeHidden();
		await noJs.close();
	} );

	test( 'Complianz übernimmt Einbettungen (T-E2E-PLUGIN-COMPAT)', async ( {
		request,
		requestUtils,
	} ) => {
		test.skip(
			! installed( 'complianz-gdpr' ),
			'Complianz nicht installiert.'
		);
		const created = await createPage(
			requestUtils,
			'E2E Complianz',
			'<!-- wp:html --><iframe title="Film" src="https://www.youtube.com/embed/abc123"></iframe><!-- /wp:html -->',
			'publish'
		);
		wp( 'plugin', 'activate', 'complianz-gdpr' );
		try {
			await publish( requestUtils, 'privacy', { embed_mode: 'consent' } );
			const status = await requestUtils.rest( {
				path: '/wir-mittendrin/v1/privacy/checklist',
			} );
			expect( status.integrations.consent ).toBe( 'Complianz' );
			const html = await ( await request.get( created.link ) ).text();
			expect( html ).not.toContain( 'wm-embed__placeholder' );
			expect( html ).not.toContain( 'Fatal error' );
		} finally {
			wp( 'plugin', 'deactivate', 'complianz-gdpr' );
			await publish( requestUtils, 'privacy', {
				embed_mode: 'two-click',
			} );
		}
	} );

	test( 'SEO-Basis ohne Plugin, keine doppelten Angaben mit Yoast SEO (T-E2E-SEO)', async ( {
		playwright,
		requestUtils,
		baseURL,
	} ) => {
		const anon = await playwright.request.newContext( {
			baseURL,
			storageState: LOGGED_OUT,
		} );
		const created = await createPage(
			requestUtils,
			'E2E Suchmaschinen',
			'<!-- wp:paragraph --><p>Wir laden alle Nachbarn zum Sommerfest ein.</p><!-- /wp:paragraph -->',
			'publish'
		);
		const pagePath = new URL( created.link ).pathname;
		const count = ( html, re ) => ( html.match( re ) || [] ).length;
		let html = await ( await anon.get( pagePath ) ).text();
		expect( count( html, /<meta name="description"/g ) ).toBe( 1 );
		expect( html ).toContain(
			'Wir laden alle Nachbarn zum Sommerfest ein.'
		);
		expect( count( html, /property="og:title"/g ) ).toBe( 1 );
		expect( html ).toContain( '"@type":"BreadcrumbList"' );

		test.skip(
			! installed( 'wordpress-seo' ),
			'Yoast SEO nicht installiert.'
		);
		wp( 'plugin', 'activate', 'wordpress-seo' );
		try {
			html = await ( await anon.get( pagePath ) ).text();
			expect( html ).toMatch( /Yoast SEO/ );
			expect( count( html, /property="og:title"/g ) ).toBe( 1 );
			expect(
				count( html, /<meta name="description"/g )
			).toBeLessThanOrEqual( 1 );
			expect(
				count( html, /"@type":"BreadcrumbList"/g )
			).toBeLessThanOrEqual( 1 );
			expect( count( html, /<link rel="canonical"/g ) ).toBe( 1 );
		} finally {
			wp( 'plugin', 'deactivate', 'wordpress-seo' );
		}
		await anon.dispose();
	} );

	test( 'WP Mail SMTP versendet Formularnachrichten (T-E2E-PLUGIN-COMPAT)', async ( {
		playwright,
		requestUtils,
		baseURL,
	} ) => {
		test.skip(
			! installed( 'wp-mail-smtp' ),
			'WP Mail SMTP nicht installiert.'
		);
		const form = await requestUtils.rest( {
			path: '/wir-mittendrin/v1/forms',
			method: 'POST',
			data: { kind: 'contact', title: 'E2E SMTP' },
		} );
		const created = await createPage(
			requestUtils,
			'E2E SMTP',
			`<!-- wp:wir-mittendrin/form {"formId":${ form.id }} /-->`,
			'publish'
		);
		wp( 'plugin', 'activate', 'wp-mail-smtp' );
		wp(
			'eval',
			"update_option( 'wp_mail_smtp', array( 'mail' => array( 'mailer' => 'smtp', 'from_email' => 'verein@localhost.test', 'from_name' => 'Verein', 'from_email_force' => true ), 'smtp' => array( 'host' => '127.0.0.1', 'port' => 2525, 'encryption' => 'none', 'auth' => false, 'autotls' => false ) ) );"
		);
		wp( 'transient', 'delete', '--all' );
		clearMails();
		const anon = await playwright.request.newContext( {
			baseURL,
			storageState: LOGGED_OUT,
		} );
		try {
			const pagePath = new URL( created.link ).pathname;
			const html = await ( await anon.get( pagePath ) ).text();
			const token = html.match( /name="wm_token" value="([^"]+)"/ )[ 1 ];
			const response = await anon.post( pagePath, {
				form: {
					wm_form: String( form.id ),
					wm_token: token,
					'wm[name]': 'Carla',
					'wm[email]': 'carla@example.org',
					'wm[message]': 'Über WP Mail SMTP',
					'wm[privacy]': '1',
				},
				maxRedirects: 0,
			} );
			expect( response.status() ).toBe( 303 );
			const mails = await waitForMails( ( m ) =>
				m.text.includes( 'Über WP Mail SMTP' )
			);
			expect( mails ).toHaveLength( 1 );
			expect( mails[ 0 ].from ).toContain( 'verein@localhost.test' );
		} finally {
			wp( 'plugin', 'deactivate', 'wp-mail-smtp' );
			await anon.dispose();
			await requestUtils.rest( {
				path: `/wp/v2/vw_form/${ form.id }`,
				method: 'DELETE',
				params: { force: true },
			} );
		}
	} );

	test( 'Verwaltung: Formulare, Spenden, Datenschutz, Suchmaschinen (T-A11Y-ADMIN)', async ( {
		page,
	} ) => {
		for ( const [ route, heading ] of [
			[ 'formulare', 'Forms' ],
			[ 'spenden', 'Donations' ],
			[ 'datenschutz', 'Privacy' ],
			[ 'suchmaschinen', 'Search engines' ],
		] ) {
			await page.goto(
				`/wp-admin/admin.php?page=wir-mittendrin-manage#/verwalten/${ route }`
			);
			await expect(
				page.getByRole( 'heading', { level: 1, name: heading } )
			).toBeVisible();
			const results = await new AxeBuilder( { page } )
				.include( '.vw-main' )
				.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa' ] )
				.analyze();
			expect(
				results.violations.filter( ( v ) =>
					[ 'serious', 'critical' ].includes( v.impact )
				),
				route
			).toEqual( [] );
		}
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin-manage#/verwalten/datenschutz'
		);
		await expect(
			page.locator( '.vw-checklist li' ).first()
		).toBeVisible();
		await expect(
			page.getByRole( 'heading', { name: 'Privacy checklist' } )
		).toBeVisible();
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin-manage#/verwalten/formulare'
		);
		await expect(
			page.getByRole( 'heading', {
				name: 'Encryption of stored messages',
			} )
		).toBeVisible();
		await expect(
			page.getByRole( 'heading', {
				name: 'Stored messages',
				exact: true,
			} )
		).toBeVisible();
	} );

	test( 'Schnellstart: Kontaktseite und Spendenseite (T-E2E-QUICKSTART, A07.27/28)', async ( {
		page,
		requestUtils,
	} ) => {
		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/kontaktseite'
		);
		await page.getByLabel( 'Email address for messages' ).fill( 'kaputt' );
		await expect(
			page.getByRole( 'button', { name: 'Next' } )
		).toBeDisabled();
		await page
			.getByLabel( 'Email address for messages' )
			.fill( 'kontakt@example.org' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page.getByLabel( 'Add the page to the menu' ).uncheck();
		await page.getByRole( 'button', { name: /Create draft/ } ).click();
		await page.waitForURL( /post\.php\?post=\d+/ );
		const id = Number( new URL( page.url() ).searchParams.get( 'post' ) );
		const created = await requestUtils.rest( {
			path: `/wp/v2/pages/${ id }`,
			params: { context: 'edit' },
		} );
		const formId = Number(
			created.content.raw.match( /"formId":(\d+)/ )[ 1 ]
		);
		const form = await requestUtils.rest( {
			path: `/wp/v2/vw_form/${ formId }`,
			params: { context: 'edit' },
		} );
		expect( form.meta.wm_recipients ).toBe( 'kontakt@example.org' );

		await page.goto(
			'/wp-admin/admin.php?page=wir-mittendrin#/schnellstart/spendenseite'
		);
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page
			.getByLabel( 'Purpose of payment' )
			.fill( 'Spende Sommerfest' );
		await page.getByRole( 'button', { name: 'Next' } ).click();
		await page.getByLabel( 'Add the page to the menu' ).uncheck();
		await page.getByRole( 'button', { name: /Create draft/ } ).click();
		await page.waitForURL( /post\.php\?post=\d+/ );
		const donation = await requestUtils.rest( {
			path: `/wp/v2/pages/${ new URL( page.url() ).searchParams.get(
				'post'
			) }`,
			params: { context: 'edit' },
		} );
		expect( donation.content.raw ).toContain(
			'"purpose":"Spende Sommerfest"'
		);
		await requestUtils.rest( {
			path: `/wp/v2/vw_form/${ formId }`,
			method: 'DELETE',
			params: { force: true },
		} );
	} );
} );
