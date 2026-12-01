<?php
/**
 * Schriften in zwei Teilmengen (Freigabe 21, Teil).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Theme\Theme;
use WP_Theme_JSON_Data;

defined( 'ABSPATH' ) || exit;

/**
 * Jede mitgelieferte Schrift liegt als Latin- und als Latin-Ext-Datei vor
 * (`tools/fonts/build-fonts.py`). Die Designs binden beide mit `unicode-range` ein; der Browser
 * lädt Latin-Ext nur, wenn eine Seite solche Zeichen enthält.
 *
 * Gespeicherte Schriftpaare aus der Zeit vor der Teilung (Assistent „Schriftpaar“, Version
 * 0.10.3 und älter) stehen in den Benutzer-Stilen ohne `unicode-range` und zeigen auf die Datei,
 * die jetzt nur noch Latin enthält. Beim Ausliefern ergänzt with_subsets() für sie die
 * Latin-Ext-Datei – die gespeicherten Daten bleiben unverändert.
 */
final class FontSubsets {

	/**
	 * Zeichen der Latin-Datei (wie `subsets.latin` in tools/fonts/fonts.json).
	 */
	public const LATIN = 'U+0000-00FF, U+0131, U+0152-0153, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2190-21FF, U+2212, U+2215, U+FEFF, U+FFFD';

	/**
	 * Zeichen der Latin-Ext-Datei (wie `subsets.latin-ext` in tools/fonts/fonts.json).
	 */
	public const LATIN_EXT = 'U+0100-0130, U+0132-0151, U+0154-024F, U+0259, U+1E00-1EFF, U+20A0-20AB, U+20AD-20CF, U+2100-2121, U+2123-214F';

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'wp_theme_json_data_user', array( self::class, 'user_layer' ), 30 );
	}

	/**
	 * Filter `wp_theme_json_data_user`: gespeicherte Schriften um Latin-Ext ergänzen.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Benutzerdaten.
	 */
	public static function user_layer( WP_Theme_JSON_Data $theme_json ): WP_Theme_JSON_Data {
		$data     = $theme_json->get_data();
		$families = $data['settings']['typography']['fontFamilies'] ?? null;
		if ( ! is_array( $families ) || array() === $families ) {
			return $theme_json;
		}
		$fixed = array_is_list( $families )
			? self::with_subsets( $families )
			: array_map( static fn( $origin ) => is_array( $origin ) ? self::with_subsets( $origin ) : $origin, $families );
		if ( $fixed === $families ) {
			return $theme_json;
		}
		$data['settings']['typography']['fontFamilies'] = $fixed;
		return new WP_Theme_JSON_Data( $data, 'custom' );
	}

	/**
	 * Schriftfamilien: Jede Schnittdefinition einer mitgelieferten Schrift ohne `unicodeRange`
	 * bekommt die Latin-Zeichen und eine zweite Definition für die Latin-Ext-Datei.
	 *
	 * @param array<int|string, mixed> $families Schriftfamilien (theme.json).
	 * @return array<int|string, mixed>
	 */
	public static function with_subsets( array $families ): array {
		foreach ( $families as $i => $family ) {
			if ( ! is_array( $family ) || ! is_array( $family['fontFace'] ?? null ) ) {
				continue;
			}
			$faces = array();
			foreach ( $family['fontFace'] as $face ) {
				$src = is_array( $face ) ? (string) ( ( (array) ( $face['src'] ?? array() ) )[0] ?? '' ) : '';
				if ( ! self::splittable( $face, $src ) ) {
					$faces[] = $face;
					continue;
				}
				$ext                  = substr( $src, 0, -6 ) . '-ext.woff2';
				$face['unicodeRange'] = self::LATIN;
				$faces[]              = $face;
				$face['src']          = array( $ext );
				$face['unicodeRange'] = self::LATIN_EXT;
				$faces[]              = $face;
			}
			$families[ $i ]['fontFace'] = $faces;
		}
		return $families;
	}

	/**
	 * Mitgelieferte Schrift ohne Zeichenbereich, für die es eine Latin-Ext-Datei gibt?
	 *
	 * @param mixed  $face Schnittdefinition.
	 * @param string $src  Erste Quelle.
	 */
	private static function splittable( $face, string $src ): bool {
		if ( ! is_array( $face ) || isset( $face['unicodeRange'] ) || ! str_starts_with( $src, 'file:./assets/fonts/' ) ) {
			return false;
		}
		if ( ! str_ends_with( $src, '.woff2' ) || str_ends_with( $src, '-ext.woff2' ) ) {
			return false;
		}
		return is_readable( Theme::path( substr( $src, 7, -6 ) . '-ext.woff2' ) );
	}
}
