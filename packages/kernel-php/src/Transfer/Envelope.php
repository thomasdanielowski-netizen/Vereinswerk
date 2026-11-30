<?php
/**
 * Hülle der Export-Dateien (A36.10/11): Format, Version, Erzeuger, Prüfsumme.
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Transfer;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Erzeugt und prüft Export-Dateien.
 *
 * Gelesen wird ausschließlich JSON (`json_decode`), nie `unserialize`. Die
 * Prüfsumme ist sha256 über das Payload als JSON mit sortierten Schlüsseln;
 * sie erkennt beschädigte oder von Hand veränderte Dateien.
 */
final class Envelope {

	public const SETTINGS = 'wir-mittendrin-settings';
	public const DESIGN   = 'wir-mittendrin-design';
	public const PATTERNS = 'wir-mittendrin-patterns';
	public const FORMATS  = array( self::SETTINGS, self::DESIGN, self::PATTERNS );

	public const SCHEMA_VERSION = 1;
	public const MAX_BYTES      = 2097152;
	public const MAX_DEPTH      = 32;

	/**
	 * Hülle um ein Payload legen.
	 *
	 * @param string              $format  Format.
	 * @param array<string,mixed> $payload Inhalt.
	 * @return array<string,mixed>
	 */
	public static function create( string $format, array $payload ): array {
		return array(
			'format'         => $format,
			'schema_version' => self::SCHEMA_VERSION,
			'generator'      => self::generator(),
			'exported_at'    => gmdate( 'c' ),
			'site_locale'    => get_locale(),
			'checksum'       => self::checksum( $payload ),
			'payload'        => $payload,
		);
	}

	/**
	 * Prüfsumme eines Payloads.
	 *
	 * @param mixed $payload Inhalt.
	 */
	public static function checksum( $payload ): string {
		return 'sha256:' . hash( 'sha256', (string) wp_json_encode( self::canonical( $payload ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
	}

	/**
	 * Datei lesen und prüfen.
	 *
	 * @param string $json   Dateiinhalt.
	 * @param string $format Erwartetes Format ('' = eines der bekannten).
	 * @return array<string,mixed>|WP_Error Geprüfte Hülle.
	 */
	public static function parse( string $json, string $format = '' ) {
		if ( strlen( $json ) > self::MAX_BYTES ) {
			return self::error( 'too_large', __( 'The file is larger than 2 MB. Export files of Wir-mittendrin are much smaller – please check that you chose the right file.', 'wir-mittendrin-kernel' ) );
		}
		$data = json_decode( $json, true, self::MAX_DEPTH );
		if ( ! is_array( $data ) || JSON_ERROR_NONE !== json_last_error() ) {
			return self::error( 'not_json', __( 'This is not an export file of Wir-mittendrin (no valid JSON).', 'wir-mittendrin-kernel' ) );
		}
		if ( ! in_array( $data['format'] ?? '', self::FORMATS, true ) || ( '' !== $format && $format !== $data['format'] ) ) {
			return self::error( 'format', __( 'This file has a different format. Choose an export file of Wir-mittendrin (settings, design or patterns).', 'wir-mittendrin-kernel' ) );
		}
		if ( self::SCHEMA_VERSION !== ( $data['schema_version'] ?? null ) ) {
			return self::error( 'version', __( 'This file was created by a newer or unknown version of Wir-mittendrin and cannot be imported here. Please update Wir-mittendrin first.', 'wir-mittendrin-kernel' ) );
		}
		if ( ! isset( $data['payload'] ) || ! is_array( $data['payload'] ) ) {
			return self::error( 'payload', __( 'The file is incomplete.', 'wir-mittendrin-kernel' ) );
		}
		if ( ! is_string( $data['checksum'] ?? null ) || ! hash_equals( self::checksum( $data['payload'] ), $data['checksum'] ) ) {
			return self::error( 'checksum', __( 'The file was changed or damaged after the export (checksum does not match). Export it again.', 'wir-mittendrin-kernel' ) );
		}
		return array(
			'format'         => $data['format'],
			'schema_version' => self::SCHEMA_VERSION,
			'generator'      => array(
				'name'    => sanitize_text_field( (string) ( $data['generator']['name'] ?? '' ) ),
				'version' => sanitize_text_field( (string) ( $data['generator']['version'] ?? '' ) ),
			),
			'exported_at'    => sanitize_text_field( (string) ( $data['exported_at'] ?? '' ) ),
			'site_locale'    => sanitize_text_field( (string) ( $data['site_locale'] ?? '' ) ),
			'payload'        => $data['payload'],
		);
	}

	/**
	 * Werte mit sortierten Schlüsseln (Listen bleiben in ihrer Reihenfolge).
	 *
	 * @param mixed $value Wert.
	 * @return mixed
	 */
	public static function canonical( $value ) {
		if ( ! is_array( $value ) ) {
			return $value;
		}
		$value = array_map( array( self::class, 'canonical' ), $value );
		if ( ! array_is_list( $value ) ) {
			ksort( $value, SORT_STRING );
		}
		return $value;
	}

	/**
	 * Erzeuger (Produkt und Version).
	 *
	 * @return array{name:string,version:string}
	 */
	private static function generator(): array {
		$theme = wp_get_theme( get_template() );
		return array(
			'name'    => 'Wir-mittendrin',
			'version' => 'wir-mittendrin' === get_template() ? (string) $theme->get( 'Version' ) : '',
		);
	}

	/**
	 * Fehler mit Status 400.
	 *
	 * @param string $code    Code.
	 * @param string $message Meldung.
	 */
	private static function error( string $code, string $message ): WP_Error {
		return new WP_Error( 'wir_mittendrin_import_' . $code, $message, array( 'status' => 400 ) );
	}
}
