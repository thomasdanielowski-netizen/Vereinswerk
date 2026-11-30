<?php
/**
 * Verfügbare Demo-Webseiten (A37, ADR-011): ein Set je Design.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Demo;

defined( 'ABSPATH' ) || exit;

/**
 * Ein Set ist ein Ordner mit `manifest.json`, Inhaltsdateien (`content/*.html`) und
 * Medien (`medien/*`). Die Sets liegen im Plugin unter `demo/{set}/`; weitere Ordner
 * lassen sich über den Filter `wir_mittendrin_demo_set_dirs` ergänzen (Tests,
 * eigene Demo-Pakete).
 *
 * Zustand je importiertem Set (Option `wir_mittendrin_demo_state`): vorherige Optionen
 * (Startseite, Logo …), vorheriges Design, übernommene Einstellungen – damit das
 * Entfernen alles zurücknehmen kann, was der Import geändert hat.
 */
final class DemoSets {

	public const STATE = 'wir_mittendrin_demo_state';

	/**
	 * Ordner aller Sets.
	 *
	 * @return array<string,string> Set-Kennung => Ordner.
	 */
	public static function dirs(): array {
		$dirs = array();
		foreach ( (array) glob( dirname( WIR_MITTENDRIN_CORE_FILE ) . '/demo/*/manifest.json' ) as $file ) {
			$dirs[ basename( dirname( (string) $file ) ) ] = dirname( (string) $file );
		}
		/**
		 * Weitere Demo-Sets (Kennung => Ordner mit manifest.json).
		 *
		 * @param array<string,string> $dirs Sets.
		 */
		$dirs = (array) apply_filters( 'wir_mittendrin_demo_set_dirs', $dirs );
		return array_filter(
			$dirs,
			static fn( $dir, $id ): bool => is_string( $id ) && (bool) preg_match( '/^[a-z0-9-]{2,40}$/', $id ) && is_readable( $dir . '/manifest.json' ),
			ARRAY_FILTER_USE_BOTH
		);
	}

	/**
	 * Manifest eines Sets.
	 *
	 * @param string $id Set-Kennung.
	 * @return array<string,mixed>|null
	 */
	public static function manifest( string $id ): ?array {
		$dir = self::dirs()[ $id ] ?? null;
		if ( null === $dir ) {
			return null;
		}
		$data = json_decode( (string) file_get_contents( $dir . '/manifest.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		if ( ! is_array( $data ) ) {
			return null;
		}
		$data['id']  = $id;
		$data['dir'] = $dir;
		return $data;
	}

	/**
	 * Übersicht für die Verwaltung.
	 *
	 * @return list<array<string,mixed>>
	 */
	public static function overview(): array {
		$out = array();
		foreach ( array_keys( self::dirs() ) as $id ) {
			$manifest = self::manifest( $id );
			if ( null === $manifest ) {
				continue;
			}
			$items = self::items( $id );
			$out[] = array(
				'id'          => $id,
				'title'       => (string) ( $manifest['title'] ?? $id ),
				'club'        => (string) ( $manifest['club'] ?? '' ),
				'description' => (string) ( $manifest['description'] ?? '' ),
				'design'      => (string) ( $manifest['design'] ?? '' ),
				'installed'   => array() !== $items,
				'count'       => count( $items ),
				'changed'     => count( array_filter( $items, static fn( \WP_Post $post ): bool => ! Fingerprint::unchanged( $post ) ) ),
			);
		}
		return $out;
	}

	/**
	 * Alle Einträge eines Sets (ohne Papierkorb), auch Bilder.
	 *
	 * @param string $id       Set-Kennung.
	 * @param bool   $media    Bilder einschließen.
	 * @return list<\WP_Post>
	 */
	public static function items( string $id, bool $media = true ): array {
		$types = array_values( array_diff( get_post_types(), array( 'revision', 'customize_changeset', 'oembed_cache', 'user_request' ) ) );
		if ( ! $media ) {
			$types = array_values( array_diff( $types, array( 'attachment' ) ) );
		}
		return get_posts(
			array(
				'post_type'      => $types,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'inherit' ),
				'posts_per_page' => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Ein Set hat unter 100 Einträge; die Grenze schützt nur vor Endlosmengen.
				'meta_key'       => Fingerprint::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Verwaltung.
				'meta_value'     => $id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Verwaltung.
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);
	}

	/**
	 * Gespeicherter Zustand eines Sets.
	 *
	 * @param string $id Set-Kennung.
	 * @return array<string,mixed>
	 */
	public static function state( string $id ): array {
		$all = get_option( self::STATE, array() );
		return is_array( $all ) && is_array( $all[ $id ] ?? null ) ? $all[ $id ] : array();
	}

	/**
	 * Zustand speichern (null = löschen).
	 *
	 * @param string                   $id    Set-Kennung.
	 * @param array<string,mixed>|null $state Zustand.
	 */
	public static function save_state( string $id, ?array $state ): void {
		$all = get_option( self::STATE, array() );
		$all = is_array( $all ) ? $all : array();
		if ( null === $state ) {
			unset( $all[ $id ] );
		} else {
			$all[ $id ] = $state;
		}
		if ( array() === $all ) {
			delete_option( self::STATE );
			return;
		}
		update_option( self::STATE, $all, false );
	}
}
