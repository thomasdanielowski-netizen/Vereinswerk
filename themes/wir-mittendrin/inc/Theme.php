<?php
/**
 * Einstiegspunkt des Themes.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme;

use WirMittendrin\Theme\Accessibility\Toolbar;
use WirMittendrin\Theme\Accessibility\ToolbarChecks;
use WirMittendrin\Theme\Admin\AdminRestController;
use WirMittendrin\Theme\Admin\TransferController;
use WirMittendrin\Theme\Admin\AdminSettings;
use WirMittendrin\Theme\Admin\AdminShell;
use WirMittendrin\Theme\Admin\Assistant;
use WirMittendrin\Theme\Admin\EditingLock;
use WirMittendrin\Theme\Admin\MediaFilter;
use WirMittendrin\Theme\Admin\QuickStart;
use WirMittendrin\Theme\Design\BlockStyles;
use WirMittendrin\Theme\Design\Blog;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\DesignRestController;
use WirMittendrin\Theme\Design\Effects;
use WirMittendrin\Theme\Design\FontSubsets;
use WirMittendrin\Theme\Design\FooterElements;
use WirMittendrin\Theme\Design\Media;
use WirMittendrin\Theme\Design\MobileNav;
use WirMittendrin\Theme\Design\NoScript;
use WirMittendrin\Theme\Design\Layout;
use WirMittendrin\Theme\Editor\EditorAssets;
use WirMittendrin\Theme\Editor\PatternLibrary;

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
		Blog::register();
		MobileNav::register();
		FooterElements::register();
		Effects::register();
		Toolbar::register();
		ToolbarChecks::register();
		Media::register();
		FontSubsets::register();
		NoScript::register();
		( new DesignRestController() )->register();
		EditorAssets::register();
		PatternLibrary::register();
		AdminShell::register();
		AdminRestController::register();
		TransferController::register();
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
			'version'      => (string) ( $data['version'] ?? WIR_MITTENDRIN_THEME_VERSION ),
		);
	}
}
