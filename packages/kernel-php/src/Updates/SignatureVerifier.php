<?php
/**
 * Herkunftsprüfung von Updates (Spike S5, ADR-018).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Updates;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Prüft Update-Pakete von Theme und Plugin, bevor WordPress sie installiert.
 *
 * Hintergrund (Phase 1b): Die Signaturprüfung von `download_url()` greift bei
 * Theme- und Plugin-Updates nicht, weil `WP_Upgrader::run()` sie immer mit
 * `$check_signatures = false` aufruft. Deshalb prüft Wir-mittendrin selbst im Filter
 * `upgrader_pre_download`:
 *
 * 1. Zum Paket `…/wir-mittendrin-x.y.z.zip` gehört ein Manifest `…zip.json`
 *    (slug, version, sha256, requires) und dessen Ed25519-Signatur `…zip.json.sig` (Base64).
 * 2. Die Signatur muss mit einem der eingebetteten öffentlichen Schlüssel gültig sein.
 * 3. Slug und SHA-256 des heruntergeladenen ZIP müssen zum Manifest passen.
 *
 * Schlägt etwas fehl, bricht das Update mit einer verständlichen Meldung ab.
 * Fremde Pakete und manuelle ZIP-Uploads bleiben unberührt.
 */
final class SignatureVerifier {

	/**
	 * Öffentliche Schlüssel (Base64, Ed25519, 32 Byte). Mehrere Einträge erlauben
	 * eine Schlüsselrotation. Echte Schlüssel werden erst mit dem Release-Prozess
	 * (Phase 9) eingetragen; bis dahin werden eigene Updates sicher abgelehnt.
	 *
	 * @var array<string,string> Schlüssel-ID => Base64-Schlüssel.
	 */
	private const TRUSTED_KEYS = array();

	/**
	 * Eigene Pakete: Kennung im Upgrader-Kontext => Slug im Manifest.
	 *
	 * @var array<string,string>
	 */
	private const PACKAGES = array(
		'theme:wir-mittendrin' => 'wir-mittendrin',
		'plugin:wir-mittendrin-core/wir-mittendrin-core.php' => 'wir-mittendrin-core',
	);

	/**
	 * Zuletzt geprüfte Manifeste (für die Kompatibilitätsprüfung vor der Installation).
	 *
	 * @var array<string,array<string,mixed>>
	 */
	private static array $verified = array();

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_filter( 'upgrader_pre_download', array( self::class, 'pre_download' ), 10, 4 );
		add_filter( 'upgrader_pre_install', array( self::class, 'pre_install' ), 10, 2 );
	}

	/**
	 * Vertrauenswürdige Schlüssel.
	 *
	 * @return array<string,string>
	 */
	public static function trusted_keys(): array {
		/**
		 * Vertrauenswürdige öffentliche Schlüssel (nur für Tests und Schlüsselrotation).
		 *
		 * @param array<string,string> $keys Schlüssel-ID => Base64.
		 */
		return (array) apply_filters( 'wir_mittendrin_update_trusted_keys', self::TRUSTED_KEYS );
	}

	/**
	 * Eigenes Paket? Liefert den erwarteten Slug oder null.
	 *
	 * @param array<string,mixed> $hook_extra Upgrader-Kontext.
	 */
	public static function own_slug( array $hook_extra ): ?string {
		foreach ( array( 'theme', 'plugin' ) as $type ) {
			if ( ! empty( $hook_extra[ $type ] ) && is_string( $hook_extra[ $type ] ) ) {
				$id = $type . ':' . $hook_extra[ $type ];
				if ( isset( self::PACKAGES[ $id ] ) ) {
					return self::PACKAGES[ $id ];
				}
			}
		}
		return null;
	}

	/**
	 * Filter `upgrader_pre_download`.
	 *
	 * @param bool|string|WP_Error $reply      Bisherige Antwort.
	 * @param string               $package    Paket-URL oder Pfad.
	 * @param mixed                $upgrader   Upgrader.
	 * @param array<string,mixed>  $hook_extra Kontext.
	 * @return bool|string|WP_Error
	 */
	public static function pre_download( $reply, $package, $upgrader, $hook_extra = array() ) {
		if ( false !== $reply || ! is_string( $package ) ) {
			return $reply;
		}
		$slug = self::own_slug( is_array( $hook_extra ) ? $hook_extra : array() );
		if ( null === $slug ) {
			return $reply;
		}
		// Lokale Dateien (manuell hochgeladene Pakete) bleiben unberührt. Eigene Pakete von einem
		// anderen Server kommen nur über HTTPS – unverschlüsselt ließen sie sich unterwegs
		// austauschen, ohne dass eine Signatur geladen würde (Sicherheitsaudit Phase 8-2).
		if ( ! preg_match( '#^https://#i', $package ) ) {
			if ( preg_match( '#^[a-z][a-z0-9+.-]*://#i', $package ) ) {
				return self::error( 'wir_mittendrin_update_insecure', __( 'The update was offered over an insecure connection and was not installed. Wir-mittendrin updates are only loaded via HTTPS.', 'wir-mittendrin-kernel' ) );
			}
			return $reply;
		}
		if ( is_object( $upgrader ) && isset( $upgrader->skin ) && is_object( $upgrader->skin ) && method_exists( $upgrader->skin, 'feedback' ) ) {
			$upgrader->skin->feedback( __( 'Checking the origin of the Wir-mittendrin update …', 'wir-mittendrin-kernel' ) );
		}

		$manifest  = self::fetch( $package . '.json', 65536 );
		$signature = self::fetch( $package . '.json.sig', 1024 );
		if ( is_wp_error( $manifest ) || is_wp_error( $signature ) ) {
			return self::error( 'wir_mittendrin_update_unverifiable', __( 'The update could not be verified because its signature could not be loaded. Nothing was changed. Please try again later.', 'wir-mittendrin-kernel' ) );
		}

		if ( ! function_exists( 'download_url' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		$file = download_url( $package, 300 );
		if ( is_wp_error( $file ) ) {
			return $file;
		}
		$result = self::verify( $file, $manifest, $signature, $slug );
		// Kein Zurückstufen: Eine ältere, ebenfalls signierte Version mit bekannten Fehlern darf
		// nicht als Update angeboten werden (Sicherheitsaudit Phase 8-2).
		$installed = self::installed_version( $slug );
		if ( ! is_wp_error( $result ) && null !== $installed && version_compare( (string) $result['version'], $installed, '<' ) ) {
			$result = self::error(
				'wir_mittendrin_update_downgrade',
				sprintf(
					/* translators: 1: offered version, 2: installed version. */
					__( 'The offered version %1$s is older than the installed version %2$s. The update was not installed.', 'wir-mittendrin-kernel' ),
					(string) $result['version'],
					$installed
				)
			);
		}
		if ( is_wp_error( $result ) ) {
			wp_delete_file( $file );
			return $result;
		}
		self::$verified[ $slug ] = $result;
		return $file;
	}

	/**
	 * Prüft Paket, Manifest und Signatur.
	 *
	 * @param string $file          Pfad zum heruntergeladenen ZIP.
	 * @param string $manifest_json Manifest (Rohdaten, genau so signiert).
	 * @param string $signature_b64 Signatur (Base64).
	 * @param string $slug          Erwarteter Slug.
	 * @return array<string,mixed>|WP_Error Geprüftes Manifest oder Fehler.
	 */
	public static function verify( string $file, string $manifest_json, string $signature_b64, string $slug ) {
		$keys = self::trusted_keys();
		if ( array() === $keys ) {
			return self::error( 'wir_mittendrin_update_no_keys', __( 'This installation has no trusted key for Wir-mittendrin updates yet, so the update was not installed. Please install updates manually from the official release page.', 'wir-mittendrin-kernel' ) );
		}
		$signature = self::decode( $signature_b64 );
		if ( null === $signature || SODIUM_CRYPTO_SIGN_BYTES !== strlen( $signature ) ) {
			return self::error( 'wir_mittendrin_update_bad_signature', __( 'The update signature is invalid. The update was not installed.', 'wir-mittendrin-kernel' ) );
		}
		$valid = false;
		foreach ( $keys as $key_b64 ) {
			$key = self::decode( (string) $key_b64 );
			if ( null === $key || SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES !== strlen( $key ) ) {
				continue;
			}
			if ( sodium_crypto_sign_verify_detached( $signature, $manifest_json, $key ) ) {
				$valid = true;
				break;
			}
		}
		if ( ! $valid ) {
			return self::error( 'wir_mittendrin_update_bad_signature', __( 'The update could not be confirmed as an official Wir-mittendrin release (signature check failed). The update was not installed.', 'wir-mittendrin-kernel' ) );
		}
		$manifest = json_decode( $manifest_json, true );
		if ( ! is_array( $manifest ) || ( $manifest['slug'] ?? '' ) !== $slug || empty( $manifest['sha256'] ) || empty( $manifest['version'] ) ) {
			return self::error( 'wir_mittendrin_update_manifest_mismatch', __( 'The update information does not belong to this package. The update was not installed.', 'wir-mittendrin-kernel' ) );
		}
		$hash = hash_file( 'sha256', $file );
		if ( false === $hash || ! hash_equals( strtolower( (string) $manifest['sha256'] ), $hash ) ) {
			return self::error( 'wir_mittendrin_update_hash_mismatch', __( 'The downloaded update file is damaged or was modified (checksum does not match). The update was not installed.', 'wir-mittendrin-kernel' ) );
		}
		return $manifest;
	}

	/**
	 * Filter `upgrader_pre_install`: Schutz vor inkompatiblen Kombinationen (Stub, Phase 9 vollständig).
	 *
	 * Manifest-Feld `requires`: z. B. `{"wir-mittendrin-core": "0.2.0"}` (Mindestversion der Gegenseite).
	 *
	 * @param bool|WP_Error       $response   Bisherige Antwort.
	 * @param array<string,mixed> $hook_extra Kontext.
	 * @return bool|WP_Error
	 */
	public static function pre_install( $response, $hook_extra ) {
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		$slug = self::own_slug( is_array( $hook_extra ) ? $hook_extra : array() );
		if ( null === $slug || empty( self::$verified[ $slug ]['requires'] ) || ! is_array( self::$verified[ $slug ]['requires'] ) ) {
			return $response;
		}
		foreach ( self::$verified[ $slug ]['requires'] as $other => $min_version ) {
			$installed = self::installed_version( (string) $other );
			if ( null !== $installed && version_compare( $installed, (string) $min_version, '<' ) ) {
				return self::error(
					'wir_mittendrin_update_incompatible',
					sprintf(
						/* translators: 1: package name, 2: required version. */
						__( 'This update needs %1$s in version %2$s or newer. Please update %1$s first. Nothing was changed.', 'wir-mittendrin-kernel' ),
						'wir-mittendrin' === $other ? 'Wir-mittendrin (Theme)' : 'Wir-mittendrin Core',
						(string) $min_version
					)
				);
			}
		}
		return $response;
	}

	/**
	 * Installierte Version der Gegenseite.
	 *
	 * @param string $slug wir-mittendrin|wir-mittendrin-core.
	 */
	private static function installed_version( string $slug ): ?string {
		if ( 'wir-mittendrin' === $slug ) {
			$theme = wp_get_theme( 'wir-mittendrin' );
			return $theme->exists() ? (string) $theme->get( 'Version' ) : null;
		}
		if ( 'wir-mittendrin-core' === $slug ) {
			if ( ! function_exists( 'get_plugins' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}
			$plugins = get_plugins();
			return isset( $plugins['wir-mittendrin-core/wir-mittendrin-core.php'] ) ? (string) $plugins['wir-mittendrin-core/wir-mittendrin-core.php']['Version'] : null;
		}
		return null;
	}

	/**
	 * Kleine Datei per HTTPS laden.
	 *
	 * @param string $url       Adresse.
	 * @param int    $max_bytes Höchstgröße.
	 * @return string|WP_Error
	 */
	private static function fetch( string $url, int $max_bytes ) {
		$response = wp_safe_remote_get(
			$url,
			array(
				'timeout'             => 20,
				'limit_response_size' => $max_bytes,
			)
		);
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return new WP_Error( 'wir_mittendrin_http', 'HTTP ' . (int) wp_remote_retrieve_response_code( $response ) );
		}
		return (string) wp_remote_retrieve_body( $response );
	}

	/**
	 * Base64 (Standardalphabet) strikt dekodieren; null bei ungültiger Eingabe.
	 *
	 * @param string $value Base64-Text.
	 */
	private static function decode( string $value ): ?string {
		try {
			return sodium_base642bin( trim( $value ), SODIUM_BASE64_VARIANT_ORIGINAL );
		} catch ( \SodiumException $e ) {
			return null;
		}
	}

	/**
	 * Fehlerobjekt.
	 *
	 * @param string $code    Code.
	 * @param string $message Meldung.
	 */
	private static function error( string $code, string $message ): WP_Error {
		return new WP_Error( $code, $message );
	}
}
