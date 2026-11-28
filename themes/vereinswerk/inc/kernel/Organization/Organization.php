<?php
/**
 * Vereinsdaten (gemeinsam für Theme und Plugin, Plan §4 Nr. 8).
 *
 * @package Vereinswerk\Kernel
 */

namespace Vereinswerk\Kernel\V1\Organization;

use Vereinswerk\Kernel\V1\Settings\Registry;
use Vereinswerk\Kernel\V1\Settings\Store;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert den Einstellungsbereich „organization“ und die Block-Bindings-Quelle
 * `vereinswerk/organization`. Die Daten bleiben bei einem Theme-Wechsel erhalten,
 * weil sie in einer eigenen Option liegen und von Theme und Plugin gelesen werden.
 */
final class Organization {

	public const SECTION = 'organization';

	/**
	 * Speicher (für die Bindungsquelle).
	 *
	 * @var Store|null
	 */
	private static ?Store $store = null;

	/**
	 * Registrieren.
	 *
	 * @param Registry $registry Registry.
	 * @param Store    $store    Speicher.
	 */
	public static function register( Registry $registry, Store $store ): void {
		self::$store = $store;
		$registry->register_section(
			self::SECTION,
			array(
				'label'       => __( 'Organisation details', 'vereinswerk-kernel' ),
				'description' => __( 'Name, address, contact and bank details of your organisation. They are used in the header, footer, contact and donation sections.', 'vereinswerk-kernel' ),
				'capability'  => 'manage_options',
				'owner'       => 'kernel',
				'area'        => 'manage',
			)
		);

		$text   = static fn( string $label, string $help, int $max = 200, array $extra = array() ): array => array_merge(
			array(
				'type'    => 'string',
				'default' => '',
				'label'   => $label,
				'help'    => $help,
				'schema'  => array( 'maxLength' => $max ),
			),
			$extra
		);
		$fields = array(
			'name'           => $text( __( 'Name of the organisation', 'vereinswerk-kernel' ), __( 'Shown in the header (if no logo is used), in the footer and in search results.', 'vereinswerk-kernel' ), 120 ),
			'description'    => $text( __( 'Short description', 'vereinswerk-kernel' ), __( 'One or two sentences about what your organisation does.', 'vereinswerk-kernel' ), 300 ),
			'street'         => $text( __( 'Street and number', 'vereinswerk-kernel' ), '', 120 ),
			'postal_code'    => $text( __( 'Postal code', 'vereinswerk-kernel' ), '', 12 ),
			'city'           => $text( __( 'City', 'vereinswerk-kernel' ), '', 80 ),
			'email'          => $text(
				__( 'Email address', 'vereinswerk-kernel' ),
				__( 'Public contact address. Use a general address rather than a personal one.', 'vereinswerk-kernel' ),
				120,
				array(
					'schema' => array(
						'maxLength' => 120,
						'anyOf'     => array(
							array(
								'type'      => 'string',
								'maxLength' => 0,
							),
							array(
								'type'   => 'string',
								'format' => 'email',
							),
						),
					),
				)
			),
			'phone'          => $text( __( 'Phone number', 'vereinswerk-kernel' ), '', 40 ),
			'account_holder' => $text( __( 'Account holder', 'vereinswerk-kernel' ), __( 'Exactly as registered with the bank.', 'vereinswerk-kernel' ), 120 ),
			'bank_name'      => $text( __( 'Bank', 'vereinswerk-kernel' ), '', 120 ),
			'iban'           => $text( __( 'IBAN', 'vereinswerk-kernel' ), __( 'International bank account number. It is checked for typing errors when you save.', 'vereinswerk-kernel' ), 42 ),
			'bic'            => $text( __( 'BIC', 'vereinswerk-kernel' ), '', 11 ),
		);
		foreach ( $fields as $key => $args ) {
			$registry->register( self::SECTION, $key, $args );
		}

		add_filter( 'vereinswerk_settings_sanitize', array( self::class, 'sanitize' ), 10, 2 );
		add_action( 'init', array( self::class, 'register_binding_source' ) );
	}

	/**
	 * Zusätzliche Prüfung: IBAN-Prüfsumme, BIC-Format, Bereinigung.
	 *
	 * @param array<string,mixed>|WP_Error $values  Werte.
	 * @param string                       $section Bereich.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function sanitize( $values, string $section ) {
		if ( self::SECTION !== $section || is_wp_error( $values ) ) {
			return $values;
		}
		foreach ( $values as $key => $value ) {
			$values[ $key ] = sanitize_text_field( (string) $value );
		}
		if ( isset( $values['iban'] ) && '' !== $values['iban'] ) {
			$iban = strtoupper( (string) preg_replace( '/\s+/', '', $values['iban'] ) );
			if ( ! self::is_valid_iban( $iban ) ) {
				return new WP_Error(
					'vereinswerk_invalid_iban',
					__( 'The IBAN seems to contain a typing error (the check digits do not match). Please compare it with your bank statement.', 'vereinswerk-kernel' ),
					array(
						'status' => 400,
						'field'  => 'iban',
					)
				);
			}
			$values['iban'] = trim( chunk_split( $iban, 4, ' ' ) );
		}
		if ( isset( $values['bic'] ) && '' !== $values['bic'] ) {
			$bic = strtoupper( str_replace( ' ', '', $values['bic'] ) );
			if ( ! preg_match( '/^[A-Z]{6}[A-Z0-9]{2}([A-Z0-9]{3})?$/', $bic ) ) {
				return new WP_Error(
					'vereinswerk_invalid_bic',
					__( 'The BIC must have 8 or 11 characters, for example COLSDE33.', 'vereinswerk-kernel' ),
					array(
						'status' => 400,
						'field'  => 'bic',
					)
				);
			}
			$values['bic'] = $bic;
		}
		return $values;
	}

	/**
	 * IBAN-Prüfung nach ISO 13616 (Modulo 97).
	 *
	 * @param string $iban IBAN ohne Leerzeichen, in Großbuchstaben.
	 */
	public static function is_valid_iban( string $iban ): bool {
		if ( ! preg_match( '/^[A-Z]{2}[0-9]{2}[A-Z0-9]{11,30}$/', $iban ) ) {
			return false;
		}
		$rearranged = substr( $iban, 4 ) . substr( $iban, 0, 4 );
		$numeric    = '';
		foreach ( str_split( $rearranged ) as $char ) {
			$numeric .= ctype_alpha( $char ) ? (string) ( ord( $char ) - 55 ) : $char;
		}
		$remainder = 0;
		foreach ( str_split( $numeric, 7 ) as $chunk ) {
			$remainder = (int) ( $remainder . $chunk ) % 97;
		}
		return 1 === $remainder;
	}

	/**
	 * Block-Bindings-Quelle: `{"source":"vereinswerk/organization","args":{"key":"email"}}`.
	 */
	public static function register_binding_source(): void {
		if ( ! function_exists( 'register_block_bindings_source' ) || null !== get_block_bindings_source( 'vereinswerk/organization' ) ) {
			return;
		}
		register_block_bindings_source(
			'vereinswerk/organization',
			array(
				'label'              => __( 'Organisation details', 'vereinswerk-kernel' ),
				'get_value_callback' => array( self::class, 'binding_value' ),
			)
		);
	}

	/**
	 * Wert für eine Bindung (veröffentlichter Stand, maskiert).
	 *
	 * @param array<string,mixed> $source_args Argumente.
	 */
	public static function binding_value( array $source_args ): ?string {
		$key = isset( $source_args['key'] ) ? sanitize_key( (string) $source_args['key'] ) : '';
		if ( '' === $key || null === self::$store ) {
			return null;
		}
		$value = self::$store->get( self::SECTION, $key );
		return is_string( $value ) && '' !== $value ? esc_html( $value ) : null;
	}
}
