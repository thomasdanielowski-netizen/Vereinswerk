/**
 * Gemeinsame Hilfsfunktionen für die E2E-Tests.
 */

/**
 * Seite per REST anlegen.
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {string} title        Titel.
 * @param {string} content      Block-Markup.
 * @param {string} status       Status.
 * @return {Promise<Object>} Seite.
 */
async function createPage( requestUtils, title, content, status = 'draft' ) {
	return requestUtils.rest( {
		path: '/wp/v2/pages',
		method: 'POST',
		data: { title, content, status },
	} );
}

/**
 * Rohinhalt und gerenderten Inhalt einer Seite lesen.
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {number} id           Seiten-ID.
 * @return {Promise<{raw: string, rendered: string}>} Inhalt.
 */
async function getContent( requestUtils, id ) {
	const page = await requestUtils.rest( {
		path: `/wp/v2/pages/${ id }`,
		params: { context: 'edit' },
	} );
	return { raw: page.content.raw, rendered: page.content.rendered };
}

/**
 * Modus des aktuellen Nutzers setzen.
 *
 * @param {Object} requestUtils RequestUtils.
 * @param {string} mode         beginner|expert.
 */
async function setMode( requestUtils, mode ) {
	await requestUtils.rest( {
		path: '/wp/v2/users/me',
		method: 'POST',
		data: { meta: { wir_mittendrin_mode: mode } },
	} );
}

const group = ( heading, extra = '' ) =>
	`<!-- wp:group {"metadata":{"name":"${ heading }"}${ extra }} --><div class="wp-block-group"><!-- wp:heading --><h2 class="wp-block-heading">${ heading }</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Text ${ heading }</p><!-- /wp:paragraph --></div><!-- /wp:group -->`;

module.exports = { createPage, getContent, setMode, group };
