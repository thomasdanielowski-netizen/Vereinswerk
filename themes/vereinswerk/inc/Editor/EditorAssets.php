<?php
/**
 * Editor-Erweiterungen (Spikes S1 Seitenaufbau, S3 Modus, S4 Vererbung).
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme\Editor;

use Vereinswerk\Kernel\V1\Editor\UserMode;
use Vereinswerk\Theme\Theme;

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
		wp_enqueue_style( 'vereinswerk-editor-canvas', Theme::url( 'assets/css/editor-canvas.css' ), array(), VEREINSWERK_THEME_VERSION );
	}

	/**
	 * Skript und Styles laden.
	 */
	public static function enqueue(): void {
		if ( ! is_readable( Theme::path( 'build/editor.js' ) ) ) {
			return;
		}
		$asset = Theme::asset( 'editor' );
		wp_enqueue_script( 'vereinswerk-editor', Theme::url( 'build/editor.js' ), $asset['dependencies'], $asset['version'], true );
		wp_set_script_translations( 'vereinswerk-editor', 'vereinswerk', Theme::path( 'languages' ) );
		if ( is_readable( Theme::path( 'build/editor.css' ) ) ) {
			wp_enqueue_style( 'vereinswerk-editor', Theme::url( 'build/editor.css' ), array(), $asset['version'] );
		}
		$mode = class_exists( UserMode::class ) ? UserMode::get() : 'beginner';
		wp_add_inline_script(
			'vereinswerk-editor',
			'window.vereinswerkEditor = ' . wp_json_encode(
				array(
					'mode'      => $mode,
					'openPanel' => isset( $_GET['vw_panel'] ) ? sanitize_key( wp_unslash( $_GET['vw_panel'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige-Steuerung.
				)
			) . ';',
			'before'
		);
	}
}
