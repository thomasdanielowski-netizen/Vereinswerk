<?php
/**
 * WP-CLI: Schlüsselverwaltung (`wp wir-mittendrin keys …`, ADR-017).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

use WirMittendrin\Core\Modules\Forms\Crypto\Keyring;

defined( 'ABSPATH' ) || exit;

/**
 * Status, Schlüsselwechsel und Wiederherstellung der Verschlüsselung gespeicherter Formulardaten.
 */
class Cli {

	/**
	 * Zeigt den Zustand der Verschlüsselung.
	 *
	 * @subcommand status
	 */
	public function status(): void {
		foreach ( Keyring::status() as $key => $value ) {
			\WP_CLI::line( sprintf( '%-12s %s', $key, is_scalar( $value ) || null === $value ? var_export( $value, true ) : (string) wp_json_encode( $value ) ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export -- Ausgabe auf der Kommandozeile.
		}
	}

	/**
	 * Gibt eine neue Zeile für die wp-config.php aus (ändert nichts).
	 *
	 * @subcommand generate-constant
	 */
	public function generate_constant(): void {
		\WP_CLI::line( Keyring::generate_constant() );
	}

	/**
	 * Neuer Datenschlüssel; vorhandene Einsendungen werden stapelweise neu verschlüsselt.
	 *
	 * @subcommand rotate-dek
	 */
	public function rotate_dek(): void {
		if ( null === Keyring::rotate_dek() ) {
			\WP_CLI::error( 'Der Schlüsselbund ist gesperrt (falscher Schlüssel).' );
		}
		do {
			$done = Submissions::reencrypt_batch();
			\WP_CLI::line( sprintf( '%d neu verschlüsselt', $done ) );
		} while ( null !== Keyring::status()['rotation'] && $done > 0 );
		\WP_CLI::success( 'Datenschlüssel gewechselt.' );
	}

	/**
	 * Verpackt die Datenschlüssel mit dem aktuellen Schlüssel neu.
	 *
	 * @subcommand rotate-kek
	 */
	public function rotate_kek(): void {
		Keyring::rotate_kek() ? \WP_CLI::success( 'Schlüssel gewechselt.' ) : \WP_CLI::error( 'Der Schlüsselbund ist gesperrt.' );
	}

	/**
	 * Erzeugt einen Wiederherstellungsschlüssel (einmalig angezeigt, sicher aufbewahren).
	 *
	 * @subcommand recovery-key
	 */
	public function recovery_key(): void {
		$key = Keyring::create_recovery_key();
		null === $key ? \WP_CLI::error( 'Der Schlüsselbund ist gesperrt.' ) : \WP_CLI::line( $key );
	}

	/**
	 * Stellt die Datenschlüssel mit dem Wiederherstellungsschlüssel wieder her.
	 *
	 * ## OPTIONS
	 *
	 * <recovery-key>
	 * : Der Wiederherstellungsschlüssel (WMR1-…).
	 *
	 * @param string[] $args Argumente.
	 */
	public function restore( array $args ): void {
		$result = Keyring::restore( (string) ( $args[0] ?? '' ) );
		if ( is_wp_error( $result ) ) {
			\WP_CLI::error( $result->get_error_message() );
		}
		\WP_CLI::success( sprintf( '%d Datenschlüssel wiederhergestellt.', $result ) );
	}
}
