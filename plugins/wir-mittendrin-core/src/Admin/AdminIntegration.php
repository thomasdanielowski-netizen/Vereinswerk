<?php
/**
 * Einbindung in den Wir-mittendrin-Verwaltungsbereich.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Mit dem Wir-mittendrin-Theme hängt sich das Plugin in dessen App-Hülle ein
 * (Filter `wir_mittendrin_admin_sections`). Mit einem anderen Theme legt es ein
 * eigenes, schlankes Menü „Wir-mittendrin“ an – nie beides (keine Dopplung).
 */
final class AdminIntegration {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'wir_mittendrin_admin_sections', array( self::class, 'sections' ) );
		add_action( 'admin_menu', array( self::class, 'fallback_menu' ), 20 );
	}

	/**
	 * Bereiche des Plugins.
	 *
	 * @param array<int,array<string,string>> $sections Bereiche.
	 * @return array<int,array<string,string>>
	 */
	public static function sections( array $sections ): array {
		$sections[] = array(
			'id'          => 'modules',
			'area'        => 'manage',
			'label'       => __( 'Modules', 'wir-mittendrin-core' ),
			'description' => __( 'Switch functions on or off without losing content.', 'wir-mittendrin-core' ),
			'capability'  => 'manage_options',
			'settings'    => 'modules',
		);
		return $sections;
	}

	/**
	 * Eigenes Menü nur, wenn das Theme keinen Verwaltungsbereich bereitstellt.
	 */
	public static function fallback_menu(): void {
		if ( did_action( 'wir_mittendrin_admin_shell_registered' ) ) {
			return;
		}
		add_menu_page(
			__( 'Wir-mittendrin', 'wir-mittendrin-core' ),
			__( 'Wir-mittendrin', 'wir-mittendrin-core' ),
			'manage_options',
			'wir-mittendrin-core',
			array( self::class, 'render_fallback' ),
			'dashicons-groups',
			3
		);
	}

	/**
	 * Schlanke Seite für fremde Themes (vollständige Oberfläche ab Phase 4).
	 */
	public static function render_fallback(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to open this area.', 'wir-mittendrin-core' ), 403 );
		}
		echo '<div class="wrap"><h1>' . esc_html__( 'Wir-mittendrin Core', 'wir-mittendrin-core' ) . '</h1><p>'
			. esc_html__( 'Wir-mittendrin Core is active. The full administration is available together with the Wir-mittendrin theme; with other themes, the content functions and blocks of the plugin can be used in the normal WordPress editor.', 'wir-mittendrin-core' )
			. '</p></div>';
	}
}
