<?php
/**
 * Verwaltungsbereich „Vereinswerk“ – App-Hülle (Plan §10, ADR-020).
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme\Admin;

use Vereinswerk\Theme\Design\DesignManager;
use Vereinswerk\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Top-Level-Menü mit den Aufgabenbereichen. Jede Seite prüft ihre Berechtigung
 * serverseitig (WordPress verweigert den Aufruf ohne Capability). Das Plugin
 * hängt eigene Bereiche über den Filter `vereinswerk_admin_sections` ein.
 */
final class AdminShell {

	public const SLUG = 'vereinswerk';

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ), 9 );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue' ) );
	}

	/**
	 * Aufgabenbereiche.
	 *
	 * @return array<string,array{label: string, capability: string}>
	 */
	public static function areas(): array {
		return array(
			'overview' => array(
				'label'      => __( 'Overview', 'vereinswerk' ),
				'capability' => 'edit_posts',
			),
			'content'  => array(
				'label'      => __( 'Manage content', 'vereinswerk' ),
				'capability' => 'edit_posts',
			),
			'design'   => array(
				'label'      => __( 'Design the website', 'vereinswerk' ),
				'capability' => 'edit_theme_options',
			),
			'manage'   => array(
				'label'      => __( 'Manage the website', 'vereinswerk' ),
				'capability' => 'manage_options',
			),
			'help'     => array(
				'label'      => __( 'Help', 'vereinswerk' ),
				'capability' => 'edit_posts',
			),
		);
	}

	/**
	 * Menü registrieren.
	 */
	public static function menu(): void {
		add_menu_page(
			__( 'Vereinswerk', 'vereinswerk' ),
			__( 'Vereinswerk', 'vereinswerk' ),
			'edit_posts',
			self::SLUG,
			array( self::class, 'render' ),
			'dashicons-groups',
			3
		);
		foreach ( self::areas() as $id => $area ) {
			add_submenu_page(
				self::SLUG,
				$area['label'],
				$area['label'],
				$area['capability'],
				'overview' === $id ? self::SLUG : self::SLUG . '-' . $id,
				array( self::class, 'render' )
			);
		}
		/**
		 * Der Vereinswerk-Verwaltungsbereich des Themes ist registriert
		 * (das Plugin legt dann kein eigenes Menü an).
		 */
		do_action( 'vereinswerk_admin_shell_registered' );
	}

	/**
	 * Aktueller Bereich aus der Seitenkennung.
	 */
	public static function current_area(): string {
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Navigation.
		$area = self::SLUG === $page ? 'overview' : substr( $page, strlen( self::SLUG ) + 1 );
		return array_key_exists( $area, self::areas() ) ? $area : 'overview';
	}

	/**
	 * Container der React-App (Inhalt kommt per REST).
	 */
	public static function render(): void {
		$area = self::current_area();
		if ( ! current_user_can( self::areas()[ $area ]['capability'] ) ) {
			wp_die( esc_html__( 'You are not allowed to open this area.', 'vereinswerk' ), 403 );
		}
		printf(
			'<div class="wrap vereinswerk-admin-wrap"><div id="vereinswerk-admin" data-area="%s"><noscript>%s</noscript></div></div>',
			esc_attr( $area ),
			esc_html__( 'The Vereinswerk administration needs JavaScript.', 'vereinswerk' )
		);
	}

	/**
	 * App-Skript nur auf den Vereinswerk-Seiten laden.
	 *
	 * @param string $hook_suffix Seitenkennung.
	 */
	public static function enqueue( string $hook_suffix ): void {
		if ( ! str_contains( $hook_suffix, self::SLUG ) || ! is_readable( Theme::path( 'build/admin.js' ) ) ) {
			return;
		}
		$asset = Theme::asset( 'admin' );
		wp_enqueue_script( 'vereinswerk-admin', Theme::url( 'build/admin.js' ), $asset['dependencies'], $asset['version'], true );
		wp_set_script_translations( 'vereinswerk-admin', 'vereinswerk', Theme::path( 'languages' ) );
		wp_enqueue_style( 'wp-components' );
		if ( is_readable( Theme::path( 'build/admin.css' ) ) ) {
			wp_enqueue_style( 'vereinswerk-admin', Theme::url( 'build/admin.css' ), array( 'wp-components' ), $asset['version'] );
		}

		$areas = array();
		foreach ( self::areas() as $id => $area ) {
			if ( current_user_can( $area['capability'] ) ) {
				$areas[] = array(
					'id'    => $id,
					'label' => $area['label'],
					'url'   => admin_url( 'admin.php?page=' . ( 'overview' === $id ? self::SLUG : self::SLUG . '-' . $id ) ),
				);
			}
		}
		/**
		 * Zusätzliche Bereiche (z. B. aus dem Plugin): id, area, label, capability, url, description.
		 *
		 * @param array<int,array<string,string>> $sections Bereiche.
		 */
		$sections = array_values(
			array_filter(
				(array) apply_filters( 'vereinswerk_admin_sections', array() ),
				static fn( $s ) => is_array( $s ) && current_user_can( (string) ( $s['capability'] ?? 'manage_options' ) )
			)
		);
		wp_add_inline_script(
			'vereinswerk-admin',
			'window.vereinswerkAdmin = ' . wp_json_encode(
				array(
					'area'         => self::current_area(),
					'areas'        => $areas,
					'sections'     => $sections,
					'siteUrl'      => home_url( '/' ),
					'activeDesign' => DesignManager::active(),
					'pluginActive' => defined( 'VEREINSWERK_CORE_VERSION' ),
					'can'          => array(
						'designs' => current_user_can( 'edit_theme_options' ),
						'manage'  => current_user_can( 'manage_options' ),
					),
				)
			) . ';',
			'before'
		);
	}
}
