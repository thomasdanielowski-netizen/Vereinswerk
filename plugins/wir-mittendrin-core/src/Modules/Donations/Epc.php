<?php
/**
 * Inhalt des Überweisungs-QR-Codes (EPC069-12 „GiroCode“, A23.10, A23.15).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Donations;

use WirMittendrin\Kernel\V1\Organization\Organization;

defined( 'ABSPATH' ) || exit;

/**
 * Baut den Inhalt nach EPC069-12, Version 002: Kennung, Zeichensatz UTF-8, SEPA-Überweisung,
 * BIC (optional), Name, IBAN, Betrag (leer – die spendende Person trägt ihn selbst ein),
 * Verwendungszweck. Höchstens 331 Byte. Ungültige Bankdaten ergeben keinen Code.
 */
final class Epc {

	public const MAX_BYTES = 331;

	/**
	 * Inhalt des Codes oder null, wenn die Angaben nicht ausreichen.
	 *
	 * @param string $name    Empfänger.
	 * @param string $iban    IBAN.
	 * @param string $bic     BIC (optional).
	 * @param string $purpose Verwendungszweck (optional).
	 * @param int    $cents   Betrag in Cent (0: offen).
	 */
	public static function payload( string $name, string $iban, string $bic = '', string $purpose = '', int $cents = 0 ): ?string {
		$iban = strtoupper( (string) preg_replace( '/\s+/', '', $iban ) );
		$bic  = strtoupper( (string) preg_replace( '/\s+/', '', $bic ) );
		$name = self::clean( $name, 70 );
		if ( '' === $name || ! Organization::is_valid_iban( $iban ) ) {
			return null;
		}
		if ( '' !== $bic && ! preg_match( '/^[A-Z]{6}[A-Z0-9]{2}([A-Z0-9]{3})?$/', $bic ) ) {
			$bic = '';
		}
		$amount = $cents > 0 && $cents <= 99999999999 ? 'EUR' . number_format( $cents / 100, 2, '.', '' ) : '';
		$lines  = array( 'BCD', '002', '1', 'SCT', $bic, $name, $iban, $amount, '', '', self::clean( $purpose, 140 ) );
		while ( '' === end( $lines ) ) {
			array_pop( $lines );
		}
		$payload = implode( "\n", $lines );
		return strlen( $payload ) <= self::MAX_BYTES ? $payload : null;
	}

	/**
	 * Text für eine Zeile: ohne Zeilenumbrüche und Steuerzeichen, gekürzt.
	 *
	 * @param string $text Text.
	 * @param int    $max  Höchstlänge (Zeichen).
	 */
	public static function clean( string $text, int $max ): string {
		$text = trim( (string) preg_replace( '/[\x00-\x1f\x7f]+/u', ' ', wp_strip_all_tags( $text ) ) );
		return mb_substr( (string) preg_replace( '/\s+/u', ' ', $text ), 0, $max );
	}
}
