<?php
/**
 * Standards der Formulare (Webseite verwalten › Formulare).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Einstellungen im Bereich „forms“: Standard-Empfänger, Löschfrist, Rate Limit, Proof-of-Work.
 */
final class Settings {

	public const SECTION = 'forms';

	/**
	 * Schwierigkeit des Proof-of-Work je Stufe (führende Null-Bits von SHA-256).
	 */
	public const POW_BITS = array(
		'off'    => 0,
		'low'    => 12,
		'medium' => 14,
		'high'   => 16,
	);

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
				'label'       => __( 'Forms', 'wir-mittendrin-core' ),
				'description' => __( 'Default recipient, spam protection and how long stored submissions are kept.', 'wir-mittendrin-core' ),
				'capability'  => 'manage_options',
				'owner'       => 'plugin',
				'area'        => 'manage',
			)
		);
		$registry->register(
			self::SECTION,
			'default_recipient',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Default recipient', 'wir-mittendrin-core' ),
				'help'     => __( 'Email address that receives messages when a form has no recipient of its own. Empty: the email address of the organisation, otherwise that of the website.', 'wir-mittendrin-core' ),
				'keywords' => array( __( 'email', 'wir-mittendrin-core' ), __( 'contact', 'wir-mittendrin-core' ) ),
				'schema'   => array( 'maxLength' => 200 ),
			)
		);
		$registry->register(
			self::SECTION,
			'retention_days',
			array(
				'type'    => 'integer',
				'default' => 90,
				'label'   => __( 'Keep stored submissions for (days)', 'wir-mittendrin-core' ),
				'help'    => __( 'Only applies to forms where storing is switched on (off by default). Older submissions are deleted automatically once a day.', 'wir-mittendrin-core' ),
				'schema'  => array(
					'minimum' => 1,
					'maximum' => 730,
				),
			)
		);
		$registry->register(
			self::SECTION,
			'rate_limit',
			array(
				'type'    => 'integer',
				'default' => 5,
				'label'   => __( 'Messages per visitor and form within 10 minutes', 'wir-mittendrin-core' ),
				'help'    => __( 'Protects against floods of messages. Visitors are recognised by a short-lived, encrypted fingerprint of their address, never by the address itself.', 'wir-mittendrin-core' ),
				'mode'    => Registry::MODE_EXPERT,
				'schema'  => array(
					'minimum' => 1,
					'maximum' => 50,
				),
			)
		);
		$registry->register(
			self::SECTION,
			'proof_of_work',
			array(
				'type'    => 'string',
				'default' => 'off',
				'label'   => __( 'Additional spam check in the browser', 'wir-mittendrin-core' ),
				'help'    => __( 'The browser of the visitor solves a small arithmetic task before sending (usually under a second, no external service). Without JavaScript the form still works with the other checks.', 'wir-mittendrin-core' ),
				'mode'    => Registry::MODE_EXPERT,
				'schema'  => array( 'enum' => array_keys( self::POW_BITS ) ),
			)
		);
	}

	/**
	 * Wert lesen.
	 *
	 * @param string $key Schlüssel.
	 * @return mixed
	 */
	public static function get( string $key ) {
		$defaults = array(
			'default_recipient' => '',
			'retention_days'    => 90,
			'rate_limit'        => 5,
			'proof_of_work'     => 'off',
		);
		$value    = null === self::$store ? null : self::$store->get( self::SECTION, $key );
		return $value ?? ( $defaults[ $key ] ?? null );
	}

	/**
	 * Schwierigkeit des Proof-of-Work (0 = aus).
	 */
	public static function pow_bits(): int {
		return self::POW_BITS[ (string) self::get( 'proof_of_work' ) ] ?? 0;
	}
}
