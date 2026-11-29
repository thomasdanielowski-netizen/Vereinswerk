<?php
/**
 * Fallback-Templates der Inhaltsmodule für beliebige Block-Themes (ADR-001, A03.37).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert schlichte Templates für Detailseiten und Übersichten der Module. Ein Theme mit
 * eigenen Templates gleichen Namens (z. B. Wir-mittendrin) hat Vorrang; mit jedem anderen
 * Block-Theme bleiben die Inhalte so ohne Anpassung erreichbar und lesbar.
 */
final class Templates {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'templates' ), 20 );
	}

	/**
	 * Templates registrieren.
	 */
	public static function templates(): void {
		if ( ! function_exists( 'register_block_template' ) || ! wp_is_block_theme() ) {
			return;
		}
		$types = array(
			'vw_project' => array( __( 'Project', 'wir-mittendrin-core' ), __( 'Projects', 'wir-mittendrin-core' ), true ),
			'vw_event'   => array( __( 'Event', 'wir-mittendrin-core' ), __( 'Events', 'wir-mittendrin-core' ), true ),
			'vw_person'  => array( __( 'Person', 'wir-mittendrin-core' ), '', false ),
			'vw_partner' => array( '', __( 'Partners and sponsors', 'wir-mittendrin-core' ), true ),
		);
		foreach ( $types as $type => $names ) {
			if ( ! post_type_exists( $type ) ) {
				continue;
			}
			if ( '' !== $names[0] ) {
				register_block_template(
					'wir-mittendrin-core//single-' . $type,
					array(
						/* translators: %s: Inhaltstyp. */
						'title'       => sprintf( __( 'Single: %s', 'wir-mittendrin-core' ), $names[0] ),
						'description' => __( 'Detail page provided by Wir-mittendrin Core.', 'wir-mittendrin-core' ),
						'content'     => self::single( $type ),
						'post_types'  => array( $type ),
					)
				);
			}
			if ( '' !== $names[1] && $names[2] ) {
				register_block_template(
					'wir-mittendrin-core//archive-' . $type,
					array(
						/* translators: %s: Inhaltstyp. */
						'title'       => sprintf( __( 'Archive: %s', 'wir-mittendrin-core' ), $names[1] ),
						'description' => __( 'Overview provided by Wir-mittendrin Core.', 'wir-mittendrin-core' ),
						'content'     => self::archive( $type ),
					)
				);
			}
		}//end foreach
	}

	/**
	 * Detailseite.
	 *
	 * @param string $type Inhaltstyp.
	 */
	public static function single( string $type ): string {
		$progress = 'vw_project' === $type ? '<!-- wp:wir-mittendrin/progress /-->' : '';
		return '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->'
			. '<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} --><main class="wp-block-group">'
			. '<!-- wp:post-title {"level":1} /-->'
			. '<!-- wp:post-featured-image /-->'
			. '<!-- wp:wir-mittendrin/details /-->' . $progress
			. '<!-- wp:post-content {"layout":{"type":"constrained"}} /-->'
			. '</main><!-- /wp:group -->'
			. '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->';
	}

	/**
	 * Übersicht.
	 *
	 * @param string $type Inhaltstyp.
	 */
	public static function archive( string $type ): string {
		$image = 'vw_partner' === $type ? '<!-- wp:post-featured-image {"aspectRatio":"3/2","scale":"contain"} /-->' : '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->';
		$title = 'vw_partner' === $type ? '<!-- wp:post-title {"level":2} /-->' : '<!-- wp:post-title {"level":2,"isLink":true} /-->';
		return '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->'
			. '<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} --><main class="wp-block-group">'
			. '<!-- wp:query-title {"type":"archive","level":1} /-->'
			. '<!-- wp:query {"queryId":1,"query":{"inherit":true,"postType":"' . $type . '"}} --><div class="wp-block-query">'
			. '<!-- wp:wir-mittendrin/query-filter /-->'
			. '<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->'
			. $image . $title . '<!-- wp:wir-mittendrin/details {"layout":"inline"} /--><!-- wp:post-excerpt /-->'
			. '<!-- /wp:post-template -->'
			. '<!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination -->'
			. '<!-- wp:query-no-results --><!-- wp:paragraph --><p>' . esc_html__( 'Nothing here yet.', 'wir-mittendrin-core' ) . '</p><!-- /wp:paragraph --><!-- /wp:query-no-results -->'
			. '</div><!-- /wp:query -->'
			. '</main><!-- /wp:group -->'
			. '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->';
	}
}
