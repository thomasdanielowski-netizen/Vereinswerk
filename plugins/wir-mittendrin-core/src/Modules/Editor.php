<?php
/**
 * Editor-Skript der Inhaltsmodule.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Lädt die Seitenleisten-Panels nur beim Bearbeiten eines Projekts, einer Veranstaltung, einer
 * Person oder eines Partners (sonst kein zusätzliches Skript).
 */
final class Editor {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'enqueue_block_editor_assets', array( self::class, 'enqueue' ) );
	}

	/**
	 * Skript und Stil laden.
	 */
	public static function enqueue(): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$types  = array();
		foreach ( ModuleRegistry::active() as $class ) {
			$types = array_merge( $types, call_user_func( array( $class, 'post_types' ) ) );
		}
		$seo  = \WirMittendrin\Core\Modules\Seo\Seo::active() && $screen && registered_meta_key_exists( 'post', \WirMittendrin\Core\Modules\Seo\Seo::META, $screen->post_type );
		$lang = $screen && in_array( $screen->post_type, LanguageVersions::POST_TYPES, true );
		if ( ! $screen || ( ! in_array( $screen->post_type, $types, true ) && ! $seo && ! $lang ) ) {
			return;
		}
		$dir   = dirname( WIR_MITTENDRIN_CORE_FILE ) . '/build/modules/';
		$asset = $dir . 'index.asset.php';
		if ( ! is_readable( $asset ) ) {
			return;
		}
		$info = require $asset;
		$url  = plugins_url( 'build/modules/', WIR_MITTENDRIN_CORE_FILE );
		wp_enqueue_script( 'wir-mittendrin-modules', $url . 'index.js', $info['dependencies'], $info['version'], true );
		wp_set_script_translations( 'wir-mittendrin-modules', 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages' );
		wp_add_inline_script( 'wir-mittendrin-modules', 'window.wirMittendrinSeo = ' . wp_json_encode( array( 'active' => $seo ) ) . ';', 'before' );
		wp_enqueue_style( 'wir-mittendrin-modules', $url . 'index.css', array( 'wp-components' ), $info['version'] );
	}
}
