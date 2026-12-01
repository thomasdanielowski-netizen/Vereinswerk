<?php
/**
 * Verwaltungsbereich „Wir-mittendrin“ – App-Hülle (Plan §10, ADR-020).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WirMittendrin\Kernel\V1\Editor\UserMode;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Top-Level-Menü mit den Aufgabenbereichen. Jede Seite prüft ihre Berechtigung
 * serverseitig (WordPress verweigert den Aufruf ohne Capability). Das Plugin
 * hängt eigene Bereiche über den Filter `wir_mittendrin_admin_sections` ein.
 *
 * Auf den Wir-mittendrin-Seiten ist das WordPress-Menü eingeklappt (Symbolleiste, weiter
 * erreichbar), die App nutzt die volle Fläche (Q4). Hinweise von WordPress und anderen
 * Plugins landen in einem eigenen Hinweisbereich (Q4.05, ADR-027).
 */
final class AdminShell {

	public const SLUG = 'wir-mittendrin';

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ), 9 );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_filter( 'admin_body_class', array( self::class, 'body_class' ) );
	}

	/**
	 * Ist die aktuelle Admin-Seite eine Wir-mittendrin-Seite?
	 */
	public static function is_app_page(): bool {
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Navigation.
		return self::SLUG === $page || ( str_starts_with( $page, self::SLUG . '-' ) && array_key_exists( substr( $page, strlen( self::SLUG ) + 1 ), self::areas() ) );
	}

	/**
	 * Body-Klassen: WordPress-Menü einklappen, App-Layout.
	 *
	 * @param string $classes Klassen.
	 */
	public static function body_class( string $classes ): string {
		return self::is_app_page() ? $classes . ' folded wir-mittendrin-app-page ' : $classes;
	}

	/**
	 * Aufgabenbereiche.
	 *
	 * @return array<string,array{label: string, capability: string}>
	 */
	public static function areas(): array {
		return array(
			'overview' => array(
				'label'      => __( 'Overview', 'wir-mittendrin' ),
				'capability' => Capabilities::cap( 'overview' ),
			),
			'content'  => array(
				'label'      => __( 'Manage content', 'wir-mittendrin' ),
				'capability' => Capabilities::cap( 'content' ),
			),
			'design'   => array(
				'label'      => __( 'Design the website', 'wir-mittendrin' ),
				'capability' => Capabilities::cap( 'design' ),
			),
			'manage'   => array(
				'label'      => __( 'Manage the website', 'wir-mittendrin' ),
				'capability' => Capabilities::cap( 'manage' ),
			),
			'help'     => array(
				'label'      => __( 'Help', 'wir-mittendrin' ),
				'capability' => Capabilities::cap( 'help' ),
			),
		);
	}

	/**
	 * Menü registrieren.
	 */
	public static function menu(): void {
		add_menu_page(
			__( 'Wir-mittendrin', 'wir-mittendrin' ),
			__( 'Wir-mittendrin', 'wir-mittendrin' ),
			Capabilities::cap( 'overview' ),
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
		 * Der Wir-mittendrin-Verwaltungsbereich des Themes ist registriert
		 * (das Plugin legt dann kein eigenes Menü an).
		 */
		do_action( 'wir_mittendrin_admin_shell_registered' );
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
			wp_die( esc_html__( 'You are not allowed to open this area.', 'wir-mittendrin' ), 403 );
		}
		// WordPress verschiebt Hinweise (common.js) hinter `.wp-header-end`; die App hängt diesen
		// Container in ihren Hinweisbereich ein, ohne die Hinweise selbst zu verändern.
		printf(
			'<div class="wrap wir-mittendrin-admin-wrap"><div id="wir-mittendrin-foreign-notices" class="vw-foreign-notices"><hr class="wp-header-end"></div><div id="wir-mittendrin-admin" data-area="%s"><noscript>%s</noscript></div></div>',
			esc_attr( $area ),
			esc_html__( 'The Wir-mittendrin administration needs JavaScript.', 'wir-mittendrin' )
		);
	}

	/**
	 * App-Skript nur auf den Wir-mittendrin-Seiten laden.
	 *
	 * @param string $hook_suffix Seitenkennung.
	 */
	public static function enqueue( string $hook_suffix ): void {
		if ( ! str_contains( $hook_suffix, self::SLUG ) || ! is_readable( Theme::path( 'build/admin.js' ) ) ) {
			return;
		}
		$asset = Theme::asset( 'admin' );
		wp_enqueue_script( 'wir-mittendrin-admin', Theme::url( 'build/admin.js' ), $asset['dependencies'], $asset['version'], true );
		wp_set_script_translations( 'wir-mittendrin-admin', 'wir-mittendrin', Theme::path( 'languages' ) );
		wp_enqueue_script( 'heartbeat' );
		if ( Capabilities::can( 'design' ) || Capabilities::can( 'manage' ) ) {
			// Mediathek für Logo-Auswahl (Kopfbereich, Vereinsdaten).
			wp_enqueue_media();
		}
		wp_enqueue_style( 'wp-components' );
		if ( is_readable( Theme::path( 'build/admin.css' ) ) ) {
			wp_enqueue_style( 'wir-mittendrin-admin', Theme::url( 'build/admin.css' ), array( 'wp-components' ), $asset['version'] );
			wp_add_inline_style( 'wir-mittendrin-admin', self::font_faces() );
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
				(array) apply_filters( 'wir_mittendrin_admin_sections', array() ),
				static fn( $s ) => is_array( $s ) && current_user_can( (string) ( $s['capability'] ?? 'manage_options' ) )
			)
		);
		wp_add_inline_script(
			'wir-mittendrin-admin',
			'window.wirMittendrinAdmin = ' . wp_json_encode( self::bootstrap( $areas, $sections ) ) . ';',
			'before'
		);
	}

	/**
	 * Startdaten der App. Enthält nur, was der Benutzer sehen darf.
	 *
	 * @param array<int,array<string,string>> $areas    Erlaubte Bereiche.
	 * @param array<int,array<string,mixed>>  $sections Zusätzliche Bereiche (Plugin).
	 * @return array<string,mixed>
	 */
	public static function bootstrap( array $areas = array(), array $sections = array() ): array {
		$user    = wp_get_current_user();
		$logo_id = (int) get_theme_mod( 'custom_logo', (int) get_option( 'site_logo', 0 ) );
		$designs = DesignManager::designs();
		$active  = DesignManager::active();
		$can     = Capabilities::for_current_user();
		return array(
			'area'            => self::current_area(),
			'areas'           => $areas,
			'sections'        => $sections,
			'siteUrl'         => home_url( '/' ),
			'adminUrl'        => admin_url( '/' ),
			'siteName'        => get_bloginfo( 'name' ),
			'logo'            => $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'thumbnail' ) : '',
			'activeDesign'    => $can['design'] ? array(
				'slug'  => $active,
				'title' => (string) ( $designs[ $active ]['title'] ?? $active ),
			) : null,
			'pluginActive'    => defined( 'WIR_MITTENDRIN_CORE_VERSION' ),
			// Inhaltsmodule, deren Einträge die Person anlegen darf (Schnellstart, Phase 6a).
			'modules'         => self::creatable_modules(),
			'draftPreviewUrl' => $can['design'] ? DesignManager::preview_url( $active, true ) : '',
			'postsUrl'        => (string) ( get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : ( 'posts' === get_option( 'show_on_front' ) ? home_url( '/' ) : '' ) ),
			'user'            => array(
				'id'          => (int) $user->ID,
				'displayName' => (string) $user->display_name,
				'mode'        => UserMode::get( (int) $user->ID ),
				'modeFixed'   => '' !== AdminSettings::fixed_mode( (int) $user->ID ),
			),
			'drafts'          => AdminRestController::drafts(),
			'setup'           => $can['manage'] ? Assistant::progress() : null,
			'frontPageEdit'   => self::front_page_structure_url(),
			'can'             => $can,
			'version'         => WIR_MITTENDRIN_THEME_VERSION,
		);
	}

	/**
	 * Startseite im Seitenaufbau öffnen (nur mit statischer Startseite, E01.16, E02.11).
	 */
	private static function front_page_structure_url(): string {
		$front = (int) get_option( 'page_on_front' );
		if ( 'page' !== get_option( 'show_on_front' ) || ! $front || ! current_user_can( 'edit_post', $front ) ) {
			return '';
		}
		return add_query_arg( 'vw_panel', 'seitenaufbau', (string) get_edit_post_link( $front, 'raw' ) );
	}

	/**
	 * Schrift-Regeln (font-face) aller Design-Schriften für die Schriftvorschau (lokal, ADR-010).
	 */
	public static function font_faces(): string {
		$css  = '';
		$seen = array();
		foreach ( array_keys( DesignManager::designs() ) as $slug ) {
			$data = DesignManager::factory_data( $slug );
			foreach ( (array) ( $data['settings']['typography']['fontFamilies'] ?? array() ) as $family ) {
				foreach ( (array) ( $family['fontFace'] ?? array() ) as $face ) {
					$src = (string) ( (array) ( $face['src'] ?? array() ) )[0];
					if ( ! str_starts_with( $src, 'file:./' ) || isset( $seen[ $src ] ) ) {
						continue;
					}
					$seen[ $src ] = true;
					$range        = preg_replace( '/[^0-9A-Fa-fU+,\- ]/', '', (string) ( $face['unicodeRange'] ?? '' ) );
					$css         .= sprintf(
						'@font-face{font-family:"%s";font-style:%s;font-weight:%s;font-display:swap;src:url("%s") format("woff2");%s}',
						esc_attr( (string) ( $face['fontFamily'] ?? '' ) ),
						esc_attr( (string) ( $face['fontStyle'] ?? 'normal' ) ),
						esc_attr( (string) ( $face['fontWeight'] ?? '400' ) ),
						esc_url( Theme::url( substr( $src, 7 ) ) ),
						'' === $range ? '' : 'unicode-range:' . $range . ';'
					);
				}
			}
		}//end foreach
		return $css;
	}

	/**
	 * Inhaltsmodule, deren Einträge die Person anlegen darf.
	 *
	 * @return list<string>
	 */
	public static function creatable_modules(): array {
		$map = array(
			'projects' => 'vw_project',
			'events'   => 'vw_event',
			'people'   => 'vw_person',
			'partners' => 'vw_partner',
		);
		$out = array();
		foreach ( $map as $id => $type ) {
			$object = get_post_type_object( $type );
			if ( $object && current_user_can( (string) $object->cap->create_posts ) ) {
				$out[] = $id;
			}
		}
		// Kontaktseite: Formular anlegen dürfen; Spendenseite: Block der Spendenbox registriert.
		$form = get_post_type_object( 'vw_form' );
		if ( $form && current_user_can( (string) $form->cap->publish_posts ) && current_user_can( 'edit_pages' ) ) {
			$out[] = 'forms';
		}
		if ( \WP_Block_Type_Registry::get_instance()->is_registered( 'wir-mittendrin/donation' ) && current_user_can( 'edit_pages' ) ) {
			$out[] = 'donations';
		}
		return $out;
	}
}
