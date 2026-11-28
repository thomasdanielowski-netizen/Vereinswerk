<?php
/**
 * Editor-Erweiterungen (Spikes S1 Seitenaufbau, S3 Modus, S4 Vererbung).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Editor;

use WirMittendrin\Kernel\V1\Editor\UsageIndex;
use WirMittendrin\Kernel\V1\Editor\UserMode;
use WirMittendrin\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Lädt das Editor-Skript nur im Block-Editor.
 */
final class EditorAssets {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'enqueue_block_editor_assets', array( self::class, 'enqueue' ) );
		add_action( 'enqueue_block_assets', array( self::class, 'enqueue_canvas' ) );
	}

	/**
	 * Markierungen im Editor-Rahmen (iframe); nur im Admin, nie im Frontend.
	 */
	public static function enqueue_canvas(): void {
		if ( ! is_admin() ) {
			return;
		}
		wp_enqueue_style( 'wir-mittendrin-editor-canvas', Theme::url( 'assets/css/editor-canvas.css' ), array(), WIR_MITTENDRIN_THEME_VERSION );
	}

	/**
	 * Skript und Styles laden.
	 */
	public static function enqueue(): void {
		if ( ! is_readable( Theme::path( 'build/editor.js' ) ) ) {
			return;
		}
		$asset = Theme::asset( 'editor' );
		wp_enqueue_script( 'wir-mittendrin-editor', Theme::url( 'build/editor.js' ), $asset['dependencies'], $asset['version'], true );
		wp_set_script_translations( 'wir-mittendrin-editor', 'wir-mittendrin', Theme::path( 'languages' ) );
		if ( is_readable( Theme::path( 'build/editor.css' ) ) ) {
			wp_enqueue_style( 'wir-mittendrin-editor', Theme::url( 'build/editor.css' ), array(), $asset['version'] );
		}
		$mode = class_exists( UserMode::class ) ? UserMode::get() : 'beginner';
		wp_add_inline_script(
			'wir-mittendrin-editor',
			'window.wirMittendrinEditor = ' . wp_json_encode(
				array(
					'mode'        => $mode,
					'openPanel'   => isset( $_GET['vw_panel'] ) ? sanitize_key( wp_unslash( $_GET['vw_panel'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige-Steuerung.
					'style'       => isset( $_GET['vw_style'] ) ? sanitize_key( wp_unslash( $_GET['vw_style'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige-Steuerung.
					'tour'        => isset( $_GET['vw_tour'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige-Steuerung.
					'adminUrl'    => admin_url( '/' ),
					'boxesUrl'    => current_user_can( 'edit_theme_options' ) ? admin_url( 'admin.php?page=wir-mittendrin#/gestalten/boxen' ) : '',
					'helpUrl'     => admin_url( 'admin.php?page=wir-mittendrin#/hilfe' ),
					'library'     => PatternLibrary::editor_data(),
					'usage'       => self::style_usage(),
					'siteEditor'  => self::site_editor_drafts(),
					'frontPageId' => 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0,
				)
			) . ';',
			'before'
		);
	}

	/**
	 * Verwendung der Block-Stile über alle Seiten (für „betrifft N Elemente auf M Seiten“, E04.15).
	 *
	 * @return array<string,array{elements: int, pages: int}> Stilname => Zahlen.
	 */
	public static function style_usage(): array {
		if ( ! class_exists( UsageIndex::class ) ) {
			return array();
		}
		$out = array();
		foreach ( (array) ( UsageIndex::summary()['styles'] ?? array() ) as $key => $entry ) {
			$style                     = substr( (string) $key, (int) strrpos( (string) $key, '/' ) + 1 );
			$out[ $style ]['elements'] = ( $out[ $style ]['elements'] ?? 0 ) + (int) ( $entry['count'] ?? 0 );
			$out[ $style ]['pages']    = max( $out[ $style ]['pages'] ?? 0, (int) ( $entry['posts'] ?? 0 ) );
		}
		return $out;
	}

	/**
	 * Im Website-Editor: offene Wir-mittendrin-Entwürfe (Q1.05). Sonst null.
	 *
	 * @return array{drafts: int, url: string}|null
	 */
	public static function site_editor_drafts(): ?array {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( null === $screen || 'site-editor' !== $screen->id ) {
			return null;
		}
		$drafts = \WirMittendrin\Theme\Admin\AdminRestController::drafts();
		return array(
			'drafts' => (int) $drafts['total'],
			'url'    => admin_url( 'admin.php?page=wir-mittendrin#/gestalten/farben' ),
		);
	}
}
