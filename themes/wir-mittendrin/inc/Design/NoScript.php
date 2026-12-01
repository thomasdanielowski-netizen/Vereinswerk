<?php
/**
 * Aufklappbare Inhalte ohne JavaScript (A26.03–A26.04, T-E2E-ACCORDION-TABS, Befund 8-1).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Akkordeon und Registerkarten von WordPress geben ihre Inhalte mit `hidden` aus und blenden sie
 * erst per JavaScript ein. Ohne JavaScript (abgeschaltet, Skript nicht geladen) blieben alle
 * Antworten und Karteninhalte unsichtbar. Ein `<noscript>`-Stil zeigt dann alle Inhalte und
 * blendet die wirkungslose Kartenleiste aus; jede Karte trägt ihre Beschriftung als Zeile davor.
 * Mit JavaScript ändert sich nichts: Die Beschriftung bleibt per `hidden` unsichtbar und wird
 * nicht vorgelesen.
 */
final class NoScript {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'wp_head', array( self::class, 'style' ), 20 );
		add_filter( 'render_block_core/tab-panel', array( self::class, 'tab_label' ), 20, 2 );
	}

	/**
	 * Stil nur für Besucher ohne JavaScript.
	 */
	public static function style(): void {
		echo '<noscript><style id="wm-noscript">'
			. 'html body .wp-block-accordion-panel[hidden],html body .wp-block-tabs .wp-block-tab-panel[hidden],html body .wm-noscript-label[hidden]{display:block!important;content-visibility:visible!important}'
			. 'html body .wp-block-tabs .wp-block-tab-list,html body .wp-block-accordion-heading__toggle-icon{display:none!important}'
			. 'html body .wp-block-tabs .wp-block-tab-panel+.wp-block-tab-panel{margin-block-start:var(--wp--preset--spacing--40,1.5rem)}'
			. '.wm-noscript-label{font-weight:700;margin-block:0 .5em}'
			. '</style></noscript>' . "\n";
	}

	/**
	 * Beschriftung der Karte am Anfang des Inhalts (nur ohne JavaScript sichtbar).
	 *
	 * @param string               $content HTML der Karte.
	 * @param array<string, mixed> $block   Geparster Block.
	 * @return string
	 */
	public static function tab_label( $content, $block ) {
		$label = trim( wp_strip_all_tags( (string) ( $block['attrs']['label'] ?? '' ) ) );
		if ( ! is_string( $content ) || '' === $label ) {
			return $content;
		}
		$end = strpos( $content, '>' );
		if ( false === $end || ! str_contains( substr( $content, 0, $end ), 'wp-block-tab-panel' ) ) {
			return $content;
		}
		return substr( $content, 0, $end + 1 ) . '<p class="wm-noscript-label" hidden>' . esc_html( $label ) . '</p>' . substr( $content, $end + 1 );
	}
}
