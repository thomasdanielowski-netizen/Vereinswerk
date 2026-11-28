<?php
/**
 * Einstiegspunkt des Themes.
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme;

use Vereinswerk\Theme\Admin\AdminRestController;
use Vereinswerk\Theme\Admin\AdminSettings;
use Vereinswerk\Theme\Admin\AdminShell;
use Vereinswerk\Theme\Admin\Assistant;
use Vereinswerk\Theme\Admin\EditingLock;
use Vereinswerk\Theme\Admin\MediaFilter;
use Vereinswerk\Theme\Admin\QuickStart;
use Vereinswerk\Theme\Design\BlockStyles;
use Vereinswerk\Theme\Design\DesignManager;
use Vereinswerk\Theme\Design\DesignRestController;
use Vereinswerk\Theme\Design\Layout;
use Vereinswerk\Theme\Editor\EditorAssets;
use Vereinswerk\Theme\Editor\PatternLibrary;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert die Bestandteile des Themes. Das Theme funktioniert vollständig
 * ohne Begleitplugin (ADR-001).
 */
final class Theme {

	/**
	 * Start.
	 */
	public static function boot(): void {
		Setup::register();
		Assets::register();
		DesignManager::register();
		BlockStyles::register();
		Layout::register();
		( new DesignRestController() )->register();
		EditorAssets::register();
		PatternLibrary::register();
		AdminShell::register();
		AdminRestController::register();
		MediaFilter::register();
		AdminSettings::register();
		EditingLock::register();
		Assistant::register();
		QuickStart::register();
	}

	/**
	 * Pfad im Theme.
	 *
	 * @param string $relative Relativer Pfad.
	 */
	public static function path( string $relative = '' ): string {
		return get_template_directory() . '/' . ltrim( $relative, '/' );
	}

	/**
	 * URL im Theme.
	 *
	 * @param string $relative Relativer Pfad.
	 */
	public static function url( string $relative = '' ): string {
		return get_template_directory_uri() . '/' . ltrim( $relative, '/' );
	}

	/**
	 * Asset-Metadaten eines Builds (Abhängigkeiten, Version).
	 *
	 * @param string $entry Name des Einstiegspunkts.
	 * @return array{dependencies: string[], version: string}
	 */
	public static function asset( string $entry ): array {
		$file = self::path( 'build/' . $entry . '.asset.php' );
		$data = is_readable( $file ) ? require $file : array();
		return array(
			'dependencies' => (array) ( $data['dependencies'] ?? array() ),
			'version'      => (string) ( $data['version'] ?? VEREINSWERK_THEME_VERSION ),
		);
	}
}
