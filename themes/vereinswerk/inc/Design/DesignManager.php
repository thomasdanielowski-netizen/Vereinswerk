<?php
/**
 * Design-Manager: Designwechsel, Snapshots pro Design, Entwurfsebene, Vorschau (Spike S2, ADR-005, Q1).
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme\Design;

use Vereinswerk\Theme\Theme;
use WP_Error;
use WP_Theme_JSON_Data;
use WP_Theme_JSON_Resolver;

defined( 'ABSPATH' ) || exit;

/**
 * Prinzip:
 * - Ein Design ist eine Style Variation (`styles/{slug}.json`).
 * - Die Anpassungen eines Nutzers liegen – wie im Site Editor – im Beitrag `wp_global_styles`.
 *   Beim Wechsel wird dieser Stand als Snapshot des bisherigen Designs gesichert und der
 *   Snapshot des Zieldesigns (oder dessen Werkseinstellung) eingespielt. Jede Änderung
 *   erzeugt eine native Global-Styles-Revision (Rückgängig über WordPress).
 * - Ein Entwurf speichert nur geänderte Pfade und die Basis (Hash + Kopie) des Stands,
 *   auf dem er beruht. Hat jemand inzwischen im Site Editor dieselben Eigenschaften
 *   geändert, wird beim Veröffentlichen ein Konflikt gemeldet statt überschrieben;
 *   unabhängige Änderungen werden zusammengeführt (Q1).
 * - Die Vorschau blendet ein Design nur für die aktuelle Anfrage ein, ohne Datenbankänderung.
 */
final class DesignManager {

	public const OPTION        = 'vereinswerk_design_state';
	public const PREVIEW_PARAM = 'vw_preview_design';
	public const PREVIEW_DRAFT = 'vw_preview_draft';
	public const NONCE_ACTION  = 'vereinswerk_preview_design';
	public const DEFAULT       = 'gemeinschaft';

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_filter( 'wp_theme_json_data_user', array( self::class, 'preview_filter' ), 20 );
		add_action( 'template_redirect', array( self::class, 'preview_headers' ), 0 );
		add_filter( 'wp_robots', array( self::class, 'preview_robots' ) );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}

	/**
	 * Verfügbare Designs aus `styles/*.json` (nur vollständige Variationen, keine Teil-Variationen).
	 *
	 * @return array<string,array{title: string, file: string}>
	 */
	public static function designs(): array {
		$designs = array();
		$files   = glob( Theme::path( 'styles/*.json' ) );
		foreach ( false === $files ? array() : $files as $file ) {
			$data = wp_json_file_decode( $file, array( 'associative' => true ) );
			if ( ! is_array( $data ) || ! empty( $data['blockTypes'] ) ) {
				continue;
			}
			$slug             = basename( $file, '.json' );
			$designs[ $slug ] = array(
				'title' => (string) ( $data['title'] ?? $slug ),
				'file'  => $file,
			);
		}
		/**
		 * Designs erweitern (z. B. ein fünftes Design, Plan §8.1).
		 *
		 * @param array<string,array{title: string, file: string}> $designs Designs.
		 */
		return (array) apply_filters( 'vereinswerk_designs', $designs );
	}

	/**
	 * Gespeicherter Zustand.
	 *
	 * @return array{active: string, snapshots: array<string,array<string,mixed>>, draft: array<string,mixed>}
	 */
	public static function state(): array {
		$state = get_option( self::OPTION, array() );
		$state = is_array( $state ) ? $state : array();
		return array(
			'active'    => (string) ( $state['active'] ?? self::DEFAULT ),
			'snapshots' => is_array( $state['snapshots'] ?? null ) ? $state['snapshots'] : array(),
			'draft'     => is_array( $state['draft'] ?? null ) ? $state['draft'] : array(),
		);
	}

	/**
	 * Aktives Design.
	 */
	public static function active(): string {
		return self::state()['active'];
	}

	/**
	 * Werkseinstellung eines Designs (settings + styles der Variation).
	 *
	 * @param string $slug Design.
	 * @return array<string,mixed>|null
	 */
	public static function factory_data( string $slug ): ?array {
		$designs = self::designs();
		if ( ! isset( $designs[ $slug ] ) ) {
			return null;
		}
		$data = wp_json_file_decode( $designs[ $slug ]['file'], array( 'associative' => true ) );
		return array(
			'version'                     => 3,
			'isGlobalStylesUserThemeJSON' => true,
			'settings'                    => is_array( $data['settings'] ?? null ) ? $data['settings'] : array(),
			'styles'                      => is_array( $data['styles'] ?? null ) ? $data['styles'] : array(),
		);
	}

	/**
	 * Aktuelle Benutzer-Global-Styles (Inhalt des `wp_global_styles`-Beitrags).
	 *
	 * @return array<string,mixed>
	 */
	public static function current_user_data(): array {
		$post_id = WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		$post    = $post_id ? get_post( $post_id ) : null;
		$data    = $post ? json_decode( $post->post_content, true ) : null;
		return is_array( $data ) ? $data : array(
			'version'                     => 3,
			'isGlobalStylesUserThemeJSON' => true,
		);
	}

	/**
	 * Zu einem Design wechseln. Die Anpassungen des bisherigen Designs werden gesichert.
	 *
	 * @param string $slug Zieldesign.
	 * @return true|WP_Error
	 */
	public static function switch_to( string $slug ) {
		if ( null === self::factory_data( $slug ) ) {
			return new WP_Error( 'vereinswerk_unknown_design', __( 'This design does not exist.', 'vereinswerk' ), array( 'status' => 404 ) );
		}
		$state = self::state();
		if ( $state['active'] === $slug ) {
			return true;
		}
		$previous                        = $state['active'];
		$state['snapshots'][ $previous ] = array(
			'data'     => self::current_user_data(),
			'saved_at' => current_time( 'mysql', true ),
			'saved_by' => get_current_user_id(),
		);
		$target                          = isset( $state['snapshots'][ $slug ]['data'] ) && is_array( $state['snapshots'][ $slug ]['data'] )
			? $state['snapshots'][ $slug ]['data']
			: self::factory_data( $slug );
		$result                          = self::write_user_data( (array) $target );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		$state['active'] = $slug;
		$state['draft']  = array();
		update_option( self::OPTION, $state, false );

		/**
		 * Das Design wurde gewechselt.
		 *
		 * @param string $slug     Neues Design.
		 * @param string $previous Bisheriges Design.
		 */
		do_action( 'vereinswerk_design_switched', $slug, $previous );
		return true;
	}

	/**
	 * Gestaltung eines Designs auf Werkseinstellung zurücksetzen (Inhalte bleiben unberührt).
	 *
	 * @param string $slug Design.
	 * @return true|WP_Error
	 */
	public static function reset( string $slug ) {
		$factory = self::factory_data( $slug );
		if ( null === $factory ) {
			return new WP_Error( 'vereinswerk_unknown_design', __( 'This design does not exist.', 'vereinswerk' ), array( 'status' => 404 ) );
		}
		$state = self::state();
		unset( $state['snapshots'][ $slug ] );
		if ( $state['active'] === $slug ) {
			$result = self::write_user_data( $factory );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			$state['draft'] = array();
		}
		update_option( self::OPTION, $state, false );
		return true;
	}

	/**
	 * Entwurf speichern: nur geänderte Pfade + Basis des aktuellen Stands.
	 *
	 * @param array<string,mixed> $changes Pfad (z. B. "styles.color.background") => Wert.
	 */
	public static function save_draft( array $changes ): void {
		$state          = self::state();
		$base           = $state['draft']['base'] ?? self::current_user_data();
		$state['draft'] = array(
			'changes'   => array_merge( (array) ( $state['draft']['changes'] ?? array() ), $changes ),
			'base'      => $base,
			'base_hash' => self::hash( (array) $base ),
			'modified'  => current_time( 'mysql', true ),
			'user'      => get_current_user_id(),
		);
		update_option( self::OPTION, $state, false );
	}

	/**
	 * Entwurf veröffentlichen. Änderungen anderer (z. B. im Site Editor) an denselben
	 * Eigenschaften führen zu einem Konflikt; unabhängige Änderungen werden zusammengeführt.
	 *
	 * @return array{merged: string[]}|WP_Error
	 */
	public static function publish_draft() {
		$state = self::state();
		$draft = $state['draft'];
		if ( empty( $draft['changes'] ) ) {
			return array( 'merged' => array() );
		}
		$current = self::current_user_data();
		$merged  = array();
		if ( self::hash( $current ) !== ( $draft['base_hash'] ?? '' ) ) {
			$changed_elsewhere = self::diff_paths( (array) ( $draft['base'] ?? array() ), $current );
			$overlap           = array_values(
				array_filter(
					array_keys( (array) $draft['changes'] ),
					static function ( string $path ) use ( $changed_elsewhere ): bool {
						foreach ( $changed_elsewhere as $other ) {
							if ( str_starts_with( $path . '.', $other . '.' ) || str_starts_with( $other . '.', $path . '.' ) ) {
								return true;
							}
						}
						return false;
					}
				)
			);
			if ( array() !== $overlap ) {
				return new WP_Error(
					'vereinswerk_design_conflict',
					__( 'Some of the properties in your draft were changed in the meantime (for example in the Site Editor). To avoid overwriting these changes, nothing was published. Review both versions and decide which one to keep.', 'vereinswerk' ),
					array(
						'status'   => 409,
						'paths'    => $overlap,
						'external' => $changed_elsewhere,
					)
				);
			}
			$merged = $changed_elsewhere;
		}//end if
		foreach ( (array) $draft['changes'] as $path => $value ) {
			$current = self::set_path( $current, (string) $path, $value );
		}
		$result = self::write_user_data( $current );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		$state['draft'] = array();
		update_option( self::OPTION, $state, false );
		return array( 'merged' => $merged );
	}

	/**
	 * Entwurf verwerfen.
	 */
	public static function discard_draft(): void {
		$state          = self::state();
		$state['draft'] = array();
		update_option( self::OPTION, $state, false );
	}

	/**
	 * Vorschau: Design (und optional Entwurf) nur für diese Anfrage einblenden.
	 * Keine Datenbankänderung. Nur für berechtigte, angemeldete Nutzer mit gültigem Nonce.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Benutzerdaten.
	 */
	public static function preview_filter( WP_Theme_JSON_Data $theme_json ): WP_Theme_JSON_Data {
		$slug = self::requested_preview();
		if ( null === $slug ) {
			return $theme_json;
		}
		$state = self::state();
		if ( $slug === $state['active'] ) {
			$data = self::current_user_data();
		} elseif ( isset( $state['snapshots'][ $slug ]['data'] ) ) {
			$data = (array) $state['snapshots'][ $slug ]['data'];
		} else {
			$data = (array) self::factory_data( $slug );
		}
		if ( $slug === $state['active'] && ! empty( $_GET[ self::PREVIEW_DRAFT ] ) && ! empty( $state['draft']['changes'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce in requested_preview() geprüft.
			foreach ( (array) $state['draft']['changes'] as $path => $value ) {
				$data = self::set_path( $data, (string) $path, $value );
			}
		}
		return new WP_Theme_JSON_Data( $data, 'custom' );
	}

	/**
	 * Vorschau-URL (mit Nonce).
	 *
	 * @param string $slug       Design.
	 * @param bool   $with_draft Entwurf einbeziehen.
	 * @param string $url        Basis-URL.
	 */
	public static function preview_url( string $slug, bool $with_draft = false, string $url = '' ): string {
		$args = array(
			self::PREVIEW_PARAM => $slug,
			'_wpnonce'          => wp_create_nonce( self::NONCE_ACTION ),
		);
		if ( $with_draft ) {
			$args[ self::PREVIEW_DRAFT ] = '1';
		}
		return add_query_arg( $args, '' !== $url ? $url : home_url( '/' ) );
	}

	/**
	 * Angeforderte, erlaubte Vorschau oder null.
	 */
	public static function requested_preview(): ?string {
		if ( empty( $_GET[ self::PREVIEW_PARAM ] ) || empty( $_GET['_wpnonce'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Prüfung folgt.
			return null;
		}
		if ( ! is_user_logged_in() || ! current_user_can( 'edit_theme_options' ) ) {
			return null;
		}
		if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET['_wpnonce'] ) ), self::NONCE_ACTION ) ) {
			return null;
		}
		$slug = sanitize_key( wp_unslash( $_GET[ self::PREVIEW_PARAM ] ) );
		return array_key_exists( $slug, self::designs() ) ? $slug : null;
	}

	/**
	 * Vorschauseiten dürfen nicht zwischengespeichert oder indexiert werden.
	 */
	public static function preview_headers(): void {
		if ( null === self::requested_preview() ) {
			return;
		}
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Konvention der Cache-Plugins.
		}
		nocache_headers();
		header( 'Cache-Control: private, no-store, max-age=0' );
		header( 'X-Robots-Tag: noindex, nofollow' );
	}

	/**
	 * Robots-Meta für Vorschauseiten.
	 *
	 * @param array<string,bool|string> $robots Direktiven.
	 * @return array<string,bool|string>
	 */
	public static function preview_robots( array $robots ): array {
		if ( null !== self::requested_preview() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}

	/**
	 * Body-Klasse `vw-design-{slug}` für design-spezifisches CSS.
	 *
	 * @param string[] $classes Klassen.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		$classes[] = 'vw-design-' . sanitize_html_class( self::requested_preview() ?? self::active() );
		return $classes;
	}

	/**
	 * Pfade, die sich zwischen zwei Ständen unterscheiden.
	 *
	 * @param array<string,mixed> $a      Stand A.
	 * @param array<string,mixed> $b      Stand B.
	 * @param string              $prefix Präfix.
	 * @return string[]
	 */
	public static function diff_paths( array $a, array $b, string $prefix = '' ): array {
		$paths = array();
		foreach ( array_unique( array_merge( array_keys( $a ), array_keys( $b ) ) ) as $key ) {
			if ( in_array( $key, array( 'version', 'isGlobalStylesUserThemeJSON' ), true ) && '' === $prefix ) {
				continue;
			}
			$path = '' === $prefix ? (string) $key : $prefix . '.' . $key;
			$va   = $a[ $key ] ?? null;
			$vb   = $b[ $key ] ?? null;
			// Fehlt ein Teilbaum auf einer Seite, werden nur die tatsächlich gesetzten Blätter verglichen.
			$is_map = static fn( $value ): bool => is_array( $value ) && ( array() === $value || ! array_is_list( $value ) );
			$va     = ( null === $va && $is_map( $vb ) ) ? array() : $va;
			$vb     = ( null === $vb && $is_map( $va ) ) ? array() : $vb;
			if ( $is_map( $va ) && $is_map( $vb ) ) {
				$paths = array_merge( $paths, self::diff_paths( $va, $vb, $path ) );
			} elseif ( $va !== $vb ) {
				$paths[] = $path;
			}
		}
		return $paths;
	}

	/**
	 * Wert an einem Pfad setzen.
	 *
	 * @param array<string,mixed> $data  Daten.
	 * @param string              $path  Pfad mit Punkten.
	 * @param mixed               $value Wert (null entfernt den Pfad).
	 * @return array<string,mixed>
	 */
	public static function set_path( array $data, string $path, $value ): array {
		$keys = explode( '.', $path );
		$ref  = &$data;
		foreach ( array_slice( $keys, 0, -1 ) as $key ) {
			if ( ! isset( $ref[ $key ] ) || ! is_array( $ref[ $key ] ) ) {
				$ref[ $key ] = array();
			}
			$ref = &$ref[ $key ];
		}
		$last = (string) end( $keys );
		if ( null === $value ) {
			unset( $ref[ $last ] );
		} else {
			$ref[ $last ] = $value;
		}
		unset( $ref );
		return $data;
	}

	/**
	 * Stabiler Hash eines Stands.
	 *
	 * @param array<string,mixed> $data Daten.
	 */
	public static function hash( array $data ): string {
		$normalize = static function ( $value ) use ( &$normalize ) {
			if ( is_array( $value ) ) {
				if ( ! array_is_list( $value ) ) {
					ksort( $value );
				}
				return array_map( $normalize, $value );
			}
			return $value;
		};
		return hash( 'sha256', (string) wp_json_encode( $normalize( $data ) ) );
	}

	/**
	 * Benutzer-Global-Styles schreiben (erzeugt eine native Revision).
	 *
	 * @param array<string,mixed> $data Daten.
	 * @return true|WP_Error
	 */
	private static function write_user_data( array $data ) {
		$post_id = WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		if ( ! $post_id ) {
			return new WP_Error( 'vereinswerk_no_global_styles', __( 'The design settings could not be saved.', 'vereinswerk' ) );
		}
		$data['version']                     = 3;
		$data['isGlobalStylesUserThemeJSON'] = true;
		$result                              = wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => wp_slash( (string) wp_json_encode( $data ) ),
			),
			true
		);
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		WP_Theme_JSON_Resolver::clean_cached_data();
		return true;
	}
}
