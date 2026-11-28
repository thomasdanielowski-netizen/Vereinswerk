<?php
/**
 * Datenschutzfreundliche Standards (Plan §14: keine ungefragten externen Anfragen).
 *
 * @package Vereinswerk\Kernel
 */

namespace Vereinswerk\Kernel\V1\Privacy;

defined( 'ABSPATH' ) || exit;

/**
 * Entfernt den Emoji-Lader von WordPress, der bei fehlender Emoji-Unterstützung
 * Grafiken von s.w.org nachlädt, sowie den zugehörigen DNS-Prefetch.
 * Abschaltbar über den Filter `vereinswerk_disable_emoji_loader`.
 */
final class Defaults {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'disable_emoji_loader' ) );
	}

	/**
	 * Emoji-Lader entfernen.
	 */
	public static function disable_emoji_loader(): void {
		/**
		 * Emoji-Lader deaktivieren (Standard: ja).
		 *
		 * @param bool $disable Deaktivieren.
		 */
		if ( ! apply_filters( 'vereinswerk_disable_emoji_loader', true ) ) {
			return;
		}
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
		add_filter(
			'wp_resource_hints',
			static function ( array $urls, string $relation ): array {
				if ( 'dns-prefetch' !== $relation ) {
					return $urls;
				}
				return array_values(
					array_filter(
						$urls,
						static fn( $url ) => ! is_string( $url ) || ! str_contains( $url, 's.w.org' )
					)
				);
			},
			10,
			2
		);
	}
}
