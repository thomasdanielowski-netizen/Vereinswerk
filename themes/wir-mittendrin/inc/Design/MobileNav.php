<?php
/**
 * Mobile Navigation (Phase 5b, A15.23–32): Darstellung des Menüs auf Smartphones, unabhängig
 * vom Kopfbereich am Computer.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Grundlage ist das Overlay-Menü des Core-Navigationsblocks (Hamburger-Schaltfläche,
 * Dialog mit Fokusfalle, Schließen mit Escape, Rückkehr des Fokus). Das Theme ergänzt:
 * - Darstellung „vollflächig“ (Standard) oder „seitlich einfahrend“ (Einstellung `mobile_nav`),
 * - aufklappbare Untermenüs (`mobile_nav_collapse`, kleines Skript `assets/js/mobile-nav.js`),
 * - eigene Gestaltung des geöffneten Menüs (`assets/css/blocks/core--navigation.css`).
 */
final class MobileNav {

	/** Darstellungen des geöffneten Menüs. */
	public const STYLES = array( 'vollflaeche', 'seitlich' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ), 11 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'register_script' ) );
		add_filter( 'render_block_data', array( self::class, 'navigation_label' ) );
		add_filter( 'render_block_core/navigation', array( self::class, 'render_navigation' ) );
		add_filter( 'render_block_core/navigation', array( self::class, 'nav_fit' ), 25, 2 );
		add_filter( 'render_block_core/template-part', array( self::class, 'print_nav_fit' ), 25, 2 );
	}

	/**
	 * Eindeutige Namen der Menüs (T-A11Y-NAV, Befund 8-1): WordPress benennt eine Navigation nach
	 * dem Titel des Menüs und hängt bei gleichen Namen eine Nummer an. Ohne Titel hieß das
	 * Hauptmenü gar nicht, das Fußmenü „ 2“. Haupt- und Fußmenü des Themes heißen deshalb
	 * „Hauptmenü“ und „Menü im Fußbereich“, solange im Block kein eigener Name steht.
	 *
	 * @param array<string, mixed> $block Geparster Block.
	 * @return array<string, mixed>
	 */
	public static function navigation_label( $block ) {
		if ( ! is_array( $block ) || 'core/navigation' !== ( $block['blockName'] ?? '' ) || '' !== trim( (string) ( $block['attrs']['ariaLabel'] ?? '' ) ) ) {
			return $block;
		}
		$class = ' ' . (string) ( $block['attrs']['className'] ?? '' ) . ' ';
		if ( str_contains( $class, ' vw-main-nav ' ) ) {
			$block['attrs']['ariaLabel'] = __( 'Main menu', 'wir-mittendrin' );
		} elseif ( str_contains( $class, ' vw-footer-nav ' ) ) {
			$block['attrs']['ariaLabel'] = __( 'Footer menu', 'wir-mittendrin' );
		}
		return $block;
	}

	/**
	 * Wurde das Mess-Skript schon ausgegeben?
	 *
	 * @var bool
	 */
	private static bool $fit_printed = false;

	/**
	 * Steht im Kopfbereich ein Hauptmenü, für das das Mess-Skript gebraucht wird?
	 *
	 * @var bool
	 */
	private static bool $fit_pending = false;

	/**
	 * Hauptmenü, das nicht in eine Zeile passt: Menü-Button statt Umbruch (OE-11, Freigabe 16).
	 * Nur für das Hauptmenü mit Overlay. Das Skript folgt erst nach dem ganzen Kopfbereich
	 * (print_nav_fit): Direkt nach dem Menü fehlten noch Suche und Buttons daneben, das Menü
	 * passte scheinbar und brach erst nach dem ersten Bild um – eine Layoutverschiebung von 0,38
	 * am Computer (Lighthouse, Phase 8-3).
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function nav_fit( string $content, array $block ): string {
		if ( ! self::$fit_printed && ! is_admin() && str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'vw-main-nav' ) && str_contains( $content, 'wp-block-navigation__responsive-container-open' ) ) {
			self::$fit_pending = true;
		}
		return $content;
	}

	/**
	 * Mess-Skript direkt nach dem Kopfbereich ausgeben, vor dem ersten Bild.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function print_nav_fit( string $content, array $block ): string {
		if ( ! self::$fit_pending || self::$fit_printed || 'header' !== ( $block['attrs']['area'] ?? $block['attrs']['slug'] ?? '' ) ) {
			return $content;
		}
		$file = Theme::path( 'assets/js/nav-fit.js' );
		$code = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei des Themes.
		$code = trim( (string) preg_replace( array( '#/\*.*?\*/#s', '/\s*\n\s*/' ), array( '', '' ), $code ) );
		if ( '' === $code ) {
			return $content;
		}
		self::$fit_printed = true;
		self::$fit_pending = false;
		return $content . wp_get_inline_script_tag( $code );
	}

	/**
	 * Einstellungen im Bereich `layout`.
	 *
	 * @param Kernel $kernel Kernel.
	 */
	public static function register_settings( Kernel $kernel ): void {
		$registry = $kernel->registry;
		if ( ! $registry->has_section( Layout::SECTION ) ) {
			return;
		}
		$registry->register(
			Layout::SECTION,
			'mobile_nav',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Menu on smartphones', 'wir-mittendrin' ),
				'help'     => __( 'How the menu opens after tapping the menu button. The menu on computers stays unchanged.', 'wir-mittendrin' ),
				'mode'     => 'beginner',
				'keywords' => array( 'mobile', 'hamburger', 'menu', 'smartphone' ),
				'schema'   => array( 'enum' => array_merge( array( '' ), self::STYLES ) ),
			)
		);
		$registry->register(
			Layout::SECTION,
			'mobile_nav_collapse',
			array(
				'type'     => 'boolean',
				'default'  => true,
				'label'    => __( 'Fold submenus on smartphones', 'wir-mittendrin' ),
				'help'     => __( 'Submenus open with an arrow button. Switched off, all entries are shown one below the other.', 'wir-mittendrin' ),
				'mode'     => 'expert',
				'keywords' => array( 'submenu', 'mobile', 'accordion' ),
			)
		);
	}

	/**
	 * Wirksame Werte.
	 *
	 * @return array{mobile_nav: string, mobile_nav_collapse: bool}
	 */
	public static function settings(): array {
		$values = Layout::settings();
		$style  = (string) ( $values['mobile_nav'] ?? '' );
		return array(
			'mobile_nav'          => in_array( $style, self::STYLES, true ) ? $style : 'vollflaeche',
			'mobile_nav_collapse' => (bool) ( $values['mobile_nav_collapse'] ?? true ),
		);
	}

	/**
	 * Klassen am `<body>`.
	 *
	 * @param string[] $classes Klassen.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		$settings  = self::settings();
		$classes[] = 'vw-mnav-' . $settings['mobile_nav'];
		if ( $settings['mobile_nav_collapse'] ) {
			$classes[] = 'vw-mnav-collapse';
		}
		return $classes;
	}

	/**
	 * Skript für aufklappbare Untermenüs registrieren.
	 */
	public static function register_script(): void {
		wp_register_script(
			'wir-mittendrin-mobile-nav',
			Theme::url( 'assets/js/mobile-nav.js' ),
			array(),
			WIR_MITTENDRIN_THEME_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_add_inline_script(
			'wir-mittendrin-mobile-nav',
			'window.vwMobileNav=' . wp_json_encode(
				/* translators: %s: Name des Menüpunkts. */
				array( 'label' => __( 'Submenu of %s', 'wir-mittendrin' ) )
			) . ';',
			'before'
		);
	}

	/**
	 * Skript nur laden, wenn ein Menü mit Untermenüs und Overlay ausgegeben wird.
	 *
	 * @param string $content HTML.
	 */
	public static function render_navigation( string $content ): string {
		if ( ! is_admin() && str_contains( $content, 'has-child' ) && str_contains( $content, 'wp-block-navigation__responsive-container' ) && self::settings()['mobile_nav_collapse'] ) {
			wp_enqueue_script( 'wir-mittendrin-mobile-nav' );
		}
		return $content;
	}
}
