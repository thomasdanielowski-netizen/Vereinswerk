<?php
/**
 * Angaben für Spenden (Webseite verwalten › Spenden; Bankdaten stehen in den Vereinsdaten).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Donations;

use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Verwendungszweck, PayPal, Spendenplattformen, Hinweise zu Spendenbescheinigung und
 * Gemeinnützigkeit, Seite für Fördermitgliedschaft.
 */
final class Settings {

	public const SECTION = 'donations';

	/**
	 * Speicher.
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
				'label'       => __( 'Donations', 'wir-mittendrin-core' ),
				'description' => __( 'Purpose of payment, PayPal and donation platforms, and notes on donation receipts. The bank details are taken from the organisation details.', 'wir-mittendrin-core' ),
				'capability'  => 'manage_options',
				'owner'       => 'plugin',
				'area'        => 'manage',
			)
		);
		$url  = array(
			'maxLength' => 300,
			'pattern'   => '^(https://.+)?$',
		);
		$list = array(
			'default_purpose' => array(
				'label'  => __( 'Purpose of payment', 'wir-mittendrin-core' ),
				'help'   => __( 'Suggested text for the transfer, for example “Donation”. On project pages the project name is added.', 'wir-mittendrin-core' ),
				'schema' => array( 'maxLength' => 140 ),
			),
			'paypal_url'      => array(
				'label'  => __( 'PayPal link', 'wir-mittendrin-core' ),
				'help'   => __( 'Full address of your PayPal donation page, starting with https://. Empty: no PayPal button.', 'wir-mittendrin-core' ),
				'schema' => $url,
			),
			'platforms'       => array(
				'label'  => __( 'Donation platforms', 'wir-mittendrin-core' ),
				'help'   => __( 'One platform per line in the form “Name | https://…”, for example “betterplace | https://www.betterplace.org/…”.', 'wir-mittendrin-core' ),
				'schema' => array( 'maxLength' => 1000 ),
			),
			'receipt_note'    => array(
				'label'  => __( 'Note on donation receipts', 'wir-mittendrin-core' ),
				'help'   => __( 'For example: “For donations of 300 € or more we send you a donation receipt. Please give your address in the purpose of payment.”', 'wir-mittendrin-core' ),
				'schema' => array( 'maxLength' => 600 ),
			),
			'charity_note'    => array(
				'label'  => __( 'Note on charitable status', 'wir-mittendrin-core' ),
				'help'   => __( 'For example who recognised your organisation as charitable and when. Please check the wording yourself – not legal advice.', 'wir-mittendrin-core' ),
				'schema' => array( 'maxLength' => 600 ),
			),
			'supporting_url'  => array(
				'label'  => __( 'Page about supporting membership', 'wir-mittendrin-core' ),
				'help'   => __( 'Address of the page where people can become supporting members. Empty: no link.', 'wir-mittendrin-core' ),
				'schema' => array(
					'maxLength' => 300,
					'pattern'   => '^(https?://.+|/.*)?$',
				),
			),
		);
		foreach ( $list as $key => $args ) {
			$registry->register(
				self::SECTION,
				$key,
				array(
					'type'    => 'string',
					'default' => '',
				) + $args
			);
		}
	}

	/**
	 * Wert lesen.
	 *
	 * @param string $key Schlüssel.
	 */
	public static function get( string $key ): string {
		return null === self::$store ? '' : (string) self::$store->get( self::SECTION, $key );
	}

	/**
	 * Spendenplattformen aus der Einstellung.
	 *
	 * @return list<array{name:string,url:string}>
	 */
	public static function platforms(): array {
		$out   = array();
		$lines = preg_split( '/\R/', self::get( 'platforms' ) );
		foreach ( is_array( $lines ) ? $lines : array() as $line ) {
			$parts = array_map( 'trim', explode( '|', (string) $line, 2 ) );
			if ( 2 === count( $parts ) && '' !== $parts[0] && str_starts_with( $parts[1], 'https://' ) ) {
				$out[] = array(
					'name' => sanitize_text_field( $parts[0] ),
					'url'  => esc_url_raw( $parts[1] ),
				);
			}
		}
		return array_slice( $out, 0, 8 );
	}
}
