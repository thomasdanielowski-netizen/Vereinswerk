<?php
/**
 * Serverseitige Prüfung der Eingaben (A25.23, A25.31).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

defined( 'ABSPATH' ) || exit;

/**
 * Prüft die Eingaben gegen die gespeicherte Felddefinition und liefert bereinigte Werte und
 * verständliche Fehlermeldungen je Feld. Unbekannte Felder werden verworfen.
 */
final class Validator {

	/**
	 * Eingaben prüfen.
	 *
	 * @param list<array<string,mixed>> $fields Felder (Definition).
	 * @param array<string,mixed>       $input  Rohwerte je Feldname.
	 * @return array{values:array<string,string|list<string>>,errors:array<string,string>}
	 */
	public static function validate( array $fields, array $input ): array {
		$values = array();
		$errors = array();
		foreach ( $fields as $field ) {
			$name            = (string) $field['name'];
			$raw             = $input[ $name ] ?? null;
			$value           = self::clean( $field, $raw );
			$values[ $name ] = $value;
			$error           = self::check( $field, $value );
			if ( null !== $error ) {
				$errors[ $name ] = $error;
			}
		}
		return array(
			'values' => $values,
			'errors' => $errors,
		);
	}

	/**
	 * Rohwert bereinigen.
	 *
	 * @param array<string,mixed> $field Feld.
	 * @param mixed               $raw   Rohwert.
	 * @return string|list<string>
	 */
	public static function clean( array $field, $raw ) {
		if ( 'choices' === $field['type'] ) {
			$out = array();
			foreach ( is_array( $raw ) ? $raw : array() as $item ) {
				$item = sanitize_text_field( wp_unslash( (string) $item ) );
				if ( '' !== $item && ! in_array( $item, $out, true ) ) {
					$out[] = $item;
				}
			}
			return $out;
		}
		if ( is_array( $raw ) ) {
			return '';
		}
		$raw = wp_unslash( (string) $raw );
		if ( in_array( $field['type'], array( 'checkbox', 'privacy' ), true ) ) {
			return '' === $raw ? '' : '1';
		}
		if ( 'textarea' === $field['type'] ) {
			return trim( sanitize_textarea_field( $raw ) );
		}
		if ( 'email' === $field['type'] ) {
			return trim( preg_replace( '/[\r\n]+/', '', $raw ) );
		}
		return trim( sanitize_text_field( $raw ) );
	}

	/**
	 * Fehlermeldung zu einem Wert (oder null).
	 *
	 * @param array<string,mixed> $field Feld.
	 * @param string|list<string> $value Bereinigter Wert.
	 */
	public static function check( array $field, $value ): ?string {
		$empty = is_array( $value ) ? array() === $value : '' === $value;
		if ( $empty ) {
			if ( ! $field['required'] ) {
				return null;
			}
			switch ( $field['type'] ) {
				case 'privacy':
					return __( 'Please confirm that you have read the privacy information.', 'wir-mittendrin-core' );
				case 'checkbox':
					return __( 'Please tick this box to continue.', 'wir-mittendrin-core' );
				case 'select':
				case 'choices':
					return __( 'Please choose an option.', 'wir-mittendrin-core' );
				default:
					return __( 'Please fill in this field.', 'wir-mittendrin-core' );
			}
		}
		if ( is_array( $value ) ) {
			foreach ( $value as $item ) {
				if ( ! in_array( $item, $field['options'], true ) ) {
					return __( 'Please choose from the options shown.', 'wir-mittendrin-core' );
				}
			}
			return null;
		}
		if ( mb_strlen( $value ) > (int) $field['maxLength'] ) {
			/* translators: %d: maximum number of characters. */
			return sprintf( __( 'Please use at most %d characters.', 'wir-mittendrin-core' ), (int) $field['maxLength'] );
		}
		switch ( $field['type'] ) {
			case 'email':
				return is_email( $value ) && sanitize_email( $value ) === $value ? null : __( 'Please enter a valid email address, for example name@example.org.', 'wir-mittendrin-core' );
			case 'phone':
				return 1 === preg_match( '/^\+?[0-9 ()\/.\-]{5,30}$/', $value ) ? null : __( 'Please enter a phone number using digits, spaces and + ( ) / - only.', 'wir-mittendrin-core' );
			case 'select':
				return in_array( $value, $field['options'], true ) ? null : __( 'Please choose from the options shown.', 'wir-mittendrin-core' );
			case 'date':
				return self::check_date( $field, $value );
		}
		return null;
	}

	/**
	 * Datum prüfen.
	 *
	 * @param array<string,mixed> $field Feld.
	 * @param string              $value Wert.
	 */
	private static function check_date( array $field, string $value ): ?string {
		$date = \DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
		if ( false === $date || $date->format( 'Y-m-d' ) !== $value ) {
			return __( 'Please enter a date in the form YYYY-MM-DD.', 'wir-mittendrin-core' );
		}
		if ( '' !== $field['min'] && $value < $field['min'] ) {
			/* translators: %s: earliest date. */
			return sprintf( __( 'Please choose a date on or after %s.', 'wir-mittendrin-core' ), wp_date( get_option( 'date_format' ), (int) strtotime( $field['min'] . ' 12:00' ) ) );
		}
		if ( '' !== $field['max'] && $value > $field['max'] ) {
			/* translators: %s: latest date. */
			return sprintf( __( 'Please choose a date on or before %s.', 'wir-mittendrin-core' ), wp_date( get_option( 'date_format' ), (int) strtotime( $field['max'] . ' 12:00' ) ) );
		}
		return null;
	}
}
