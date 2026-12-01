<?php
/**
 * Vereinsdaten (gemeinsam für Theme und Plugin, Plan §4 Nr. 8).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Organization;

use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert den Einstellungsbereich „organization“ und die Block-Bindings-Quelle
 * `wir-mittendrin/organization`. Die Daten bleiben bei einem Theme-Wechsel erhalten,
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
				'label'       => __( 'Organisation details', 'wir-mittendrin-kernel' ),
				'description' => __( 'Name, address, contact and bank details of your organisation. They are used in the header, footer, contact and donation sections.', 'wir-mittendrin-kernel' ),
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
			'name'             => $text( __( 'Name of the organisation', 'wir-mittendrin-kernel' ), __( 'Shown in the header (if no logo is used), in the footer and in search results.', 'wir-mittendrin-kernel' ), 120 ),
			'description'      => $text( __( 'Short description', 'wir-mittendrin-kernel' ), __( 'One or two sentences about what your organisation does.', 'wir-mittendrin-kernel' ), 300 ),
			'street'           => $text( __( 'Street and number', 'wir-mittendrin-kernel' ), __( 'Shown in the footer and on the contact page.', 'wir-mittendrin-kernel' ), 120 ),
			'postal_code'      => $text( __( 'Postal code', 'wir-mittendrin-kernel' ), __( 'Shown together with the city in the footer and on the contact page.', 'wir-mittendrin-kernel' ), 12 ),
			'city'             => $text( __( 'City', 'wir-mittendrin-kernel' ), __( 'Shown together with the postal code in the footer and on the contact page.', 'wir-mittendrin-kernel' ), 80 ),
			'email'            => $text(
				__( 'Email address', 'wir-mittendrin-kernel' ),
				__( 'Public contact address. Use a general address rather than a personal one.', 'wir-mittendrin-kernel' ),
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
			'phone'            => $text( __( 'Phone number', 'wir-mittendrin-kernel' ), __( 'Shown in the information bar, the footer and the contact sections where you switch it on.', 'wir-mittendrin-kernel' ), 40 ),
			'social_facebook'  => $text(
				__( 'Facebook page', 'wir-mittendrin-kernel' ),
				__( 'Full address of your page, e.g. https://… – shown as a link in the header bar and footer.', 'wir-mittendrin-kernel' ),
				300,
				array(
					'schema' => array(
						'maxLength' => 300,
						'pattern'   => '^(https?://.+)?$',
					),
				)
			),
			'social_instagram' => $text(
				__( 'Instagram profile', 'wir-mittendrin-kernel' ),
				__( 'Full address of your page, e.g. https://… – shown as a link in the header bar and footer.', 'wir-mittendrin-kernel' ),
				300,
				array(
					'schema' => array(
						'maxLength' => 300,
						'pattern'   => '^(https?://.+)?$',
					),
				)
			),
			'social_youtube'   => $text(
				__( 'YouTube channel', 'wir-mittendrin-kernel' ),
				__( 'Full address of your page, e.g. https://… – shown as a link in the header bar and footer.', 'wir-mittendrin-kernel' ),
				300,
				array(
					'schema' => array(
						'maxLength' => 300,
						'pattern'   => '^(https?://.+)?$',
					),
				)
			),
			'social_mastodon'  => $text(
				__( 'Mastodon profile', 'wir-mittendrin-kernel' ),
				__( 'Full address of your page, e.g. https://… – shown as a link in the header bar and footer.', 'wir-mittendrin-kernel' ),
				300,
				array(
					'schema' => array(
						'maxLength' => 300,
						'pattern'   => '^(https?://.+)?$',
					),
				)
			),
			'account_holder'   => $text( __( 'Account holder', 'wir-mittendrin-kernel' ), __( 'Exactly as registered with the bank.', 'wir-mittendrin-kernel' ), 120 ),
			'bank_name'        => $text( __( 'Bank', 'wir-mittendrin-kernel' ), __( 'Name of your bank, shown with the bank details in the donation box.', 'wir-mittendrin-kernel' ), 120 ),
			'iban'             => $text( __( 'IBAN', 'wir-mittendrin-kernel' ), __( 'International bank account number. It is checked for typing errors when you save.', 'wir-mittendrin-kernel' ), 42 ),
			'bic'              => $text( __( 'BIC', 'wir-mittendrin-kernel' ), __( 'Bank identifier code with 8 or 11 characters. Not required for transfers within the euro area.', 'wir-mittendrin-kernel' ), 11 ),
			'imprint_page'     => array(
				'type'    => 'integer',
				'ref'     => 'page',
				'default' => 0,
				'label'   => __( 'Legal notice page', 'wir-mittendrin-kernel' ),
				'help'    => __( 'Linked in the footer next to the privacy policy. Automatic: the published page with the address /impressum/.', 'wir-mittendrin-kernel' ),
				'schema'  => array( 'minimum' => 0 ),
			),
		);
		foreach ( $fields as $key => $args ) {
			$registry->register( self::SECTION, $key, $args );
		}

		add_filter( 'wir_mittendrin_settings_sanitize', array( self::class, 'sanitize' ), 10, 2 );
		add_action( 'init', array( self::class, 'register_binding_source' ) );
		add_filter( 'render_block', array( self::class, 'hide_empty_bindings' ), 20, 2 );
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
			if ( 'imprint_page' === $key ) {
				// Nur vorhandene Seiten; sonst automatisch (0).
				$id             = absint( $value );
				$values[ $key ] = $id && 'page' === get_post_type( $id ) ? $id : 0;
				continue;
			}
			if ( ! is_string( $value ) ) {
				// Zahlen, Schalter und Listen hat das Schema schon geprüft (z. B. Logo-IDs des Themes).
				continue;
			}
			// Mehrzeilige Felder behalten ihre Zeilenumbrüche („eine Zeile je Eintrag“).
			$values[ $key ] = in_array( $key, self::MULTILINE, true ) ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		}
		if ( isset( $values['iban'] ) && '' !== $values['iban'] ) {
			$iban = strtoupper( (string) preg_replace( '/\s+/', '', $values['iban'] ) );
			if ( ! self::is_valid_iban( $iban ) ) {
				return new WP_Error(
					'wir_mittendrin_invalid_iban',
					__( 'The IBAN seems to contain a typing error (the check digits do not match). Please compare it with your bank statement.', 'wir-mittendrin-kernel' ),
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
					'wir_mittendrin_invalid_bic',
					__( 'The BIC must have 8 or 11 characters, for example MARKDEF1.', 'wir-mittendrin-kernel' ),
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
	 * Block-Bindings-Quelle: `{"source":"wir-mittendrin/organization","args":{"key":"email"}}`.
	 */
	public static function register_binding_source(): void {
		if ( ! function_exists( 'register_block_bindings_source' ) || null !== get_block_bindings_source( 'wir-mittendrin/organization' ) ) {
			return;
		}
		register_block_bindings_source(
			'wir-mittendrin/organization',
			array(
				'label'              => __( 'Organisation details', 'wir-mittendrin-kernel' ),
				'get_value_callback' => array( self::class, 'binding_value' ),
			)
		);
	}

	/**
	 * Abgeleitete Schlüssel zusätzlich zu den gespeicherten Feldern.
	 *
	 * - `postal_city`: „PLZ Ort“
	 * - `address`: „Straße, PLZ Ort“
	 * - `email_link`: E-Mail als `mailto:`-Link (gegen einfache Adresssammler kodiert)
	 * - `phone_link`: Telefonnummer als `tel:`-Link
	 * - `copyright`: „© Jahr Name“ (Jahr zur Laufzeit, auch in gespeicherten Template Parts aktuell)
	 * - `privacy_link`: Link zur Datenschutzerklärung (WordPress-Einstellung), falls veröffentlicht
	 * - `imprint_link`: Link zum Impressum (gewählte Seite oder /impressum/), falls veröffentlicht
	 * - `iban_line`, `bic_line`: „IBAN DE12 3456 …“ bzw. „BIC …“ mit Bezeichnung
	 *
	 * @var string[]
	 */
	public const DERIVED_KEYS = array( 'postal_city', 'address', 'email_link', 'phone_link', 'copyright', 'privacy_link', 'imprint_link', 'iban_line', 'bic_line' );

	/**
	 * Mehrzeilige Felder: Zeilenumbrüche bleiben beim Bereinigen erhalten.
	 *
	 * @var string[]
	 */
	public const MULTILINE = array( 'description', 'opening_hours' );

	/**
	 * Übliche Adressen einer Impressum-Seite (wie Einrichtungsassistent und Cockpit).
	 *
	 * @var string[]
	 */
	public const IMPRINT_SLUGS = array( 'impressum', 'imprint', 'legal-notice' );

	/**
	 * Adresse des Impressums: gewählte Seite, sonst die veröffentlichte Seite /impressum/
	 * (bzw. /imprint/, /legal-notice/). Leer, solange keine veröffentlicht ist.
	 */
	public static function imprint_url(): string {
		$url = '';
		$id  = null === self::$store ? 0 : absint( self::$store->get( self::SECTION, 'imprint_page' ) );
		if ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
			$url = (string) get_permalink( $id );
		}
		if ( '' === $url ) {
			foreach ( self::IMPRINT_SLUGS as $slug ) {
				$page = get_page_by_path( $slug );
				if ( $page instanceof \WP_Post && 'publish' === $page->post_status ) {
					$url = (string) get_permalink( $page );
					break;
				}
			}
		}
		/**
		 * Adresse des Impressums (z. B. eine Seite eines anderen Plugins oder eine externe Adresse).
		 *
		 * @param string $url Adresse oder leer.
		 */
		return (string) apply_filters( 'wir_mittendrin_imprint_url', $url );
	}

	/**
	 * Wert für eine Bindung (veröffentlichter Stand, maskiert). Leere Werte ergeben null.
	 *
	 * @param array<string,mixed> $source_args Argumente.
	 */
	public static function binding_value( array $source_args ): ?string {
		$key = isset( $source_args['key'] ) ? sanitize_key( (string) $source_args['key'] ) : '';
		if ( '' === $key || null === self::$store ) {
			return null;
		}
		$get  = function ( string $field ): string {
			$value = null === self::$store ? '' : self::$store->get( self::SECTION, $field );
			return is_string( $value ) ? trim( $value ) : '';
		};
		$html = static fn( string $value ): ?string => '' === $value ? null : $value;
		switch ( $key ) {
			case 'postal_city':
				return $html( esc_html( trim( $get( 'postal_code' ) . ' ' . $get( 'city' ) ) ) );
			case 'address':
				$line = trim( $get( 'postal_code' ) . ' ' . $get( 'city' ) );
				return $html( esc_html( implode( ', ', array_filter( array( $get( 'street' ), $line ) ) ) ) );
			case 'email_link':
				$email = $get( 'email' );
				return '' === $email || ! is_email( $email ) ? null : sprintf( '<a href="%s">%s</a>', esc_url( 'mailto:' . antispambot( $email, 1 ) ), esc_html( antispambot( $email ) ) );
			case 'phone_link':
				$phone = $get( 'phone' );
				$tel   = (string) preg_replace( '/[^0-9+]/', '', $phone );
				return '' === $tel ? null : sprintf( '<a href="%s">%s</a>', esc_url( 'tel:' . $tel, array( 'tel' ) ), esc_html( $phone ) );
			case 'copyright':
				$name = '' !== $get( 'name' ) ? $get( 'name' ) : (string) get_bloginfo( 'name' );
				return $html( esc_html( trim( '© ' . wp_date( 'Y' ) . ' ' . $name ) ) );
			case 'iban_line':
				$iban = strtoupper( (string) preg_replace( '/\s+/', '', $get( 'iban' ) ) );
				return '' === $iban ? null : esc_html( 'IBAN ' . trim( chunk_split( $iban, 4, ' ' ) ) );
			case 'bic_line':
				return '' === $get( 'bic' ) ? null : esc_html( 'BIC ' . strtoupper( $get( 'bic' ) ) );
			case 'privacy_link':
				$url = get_privacy_policy_url();
				return '' === $url ? null : sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Privacy policy', 'wir-mittendrin-kernel' ) );
			case 'imprint_link':
				$url = self::imprint_url();
				return '' === $url ? null : sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Legal notice', 'wir-mittendrin-kernel' ) );
		}//end switch
		$value = $get( $key );
		return $html( esc_html( $value ) );
	}

	/**
	 * Blöcke, deren gebundener Inhalt leer ist, werden nicht ausgegeben (keine leeren
	 * Absätze im Fußbereich, Phase-2-Befund). Im Editor zeigt der Block weiterhin seinen Platzhalter.
	 *
	 * @param string              $content Gerendertes Markup.
	 * @param array<string,mixed> $block   Geparster Block.
	 */
	public static function hide_empty_bindings( string $content, array $block ): string {
		$bindings = $block['attrs']['metadata']['bindings'] ?? null;
		if ( ! is_array( $bindings ) || ! isset( $bindings['content'] ) || ! is_array( $bindings['content'] ) ) {
			return $content;
		}
		if ( 'wir-mittendrin/organization' !== ( $bindings['content']['source'] ?? '' ) ) {
			return $content;
		}
		$args = is_array( $bindings['content']['args'] ?? null ) ? $bindings['content']['args'] : array();
		return null === self::binding_value( $args ) ? '' : $content;
	}
}
