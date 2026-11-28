<?php
/**
 * Module des Plugins (einzeln abschaltbar, Plan §6.2).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert die Module als Einstellungen im Bereich „modules“. Deaktivierte Module
 * laden keinen Code und keine Assets; ihre Daten bleiben erhalten.
 * In Phase 2 sind die Module leere Stubs – die Inhalte folgen in Phase 6.
 */
final class ModuleRegistry {

	public const SECTION = 'modules';

	/**
	 * Speicher.
	 *
	 * @var Store|null
	 */
	private static ?Store $store = null;

	/**
	 * Modul-Definitionen.
	 *
	 * @return array<string,array{label: string, help: string, class: string}>
	 */
	public static function definitions(): array {
		return array(
			'projects'   => array(
				'label' => __( 'Funded projects', 'wir-mittendrin-core' ),
				'help'  => __( 'Present the projects your organisation supports, with status, pictures and optional funding progress.', 'wir-mittendrin-core' ),
				'class' => '',
			),
			'events'     => array(
				'label' => __( 'Events', 'wir-mittendrin-core' ),
				'help'  => __( 'Publish dates with calendar, list and calendar download (ICS).', 'wir-mittendrin-core' ),
				'class' => '',
			),
			'people'     => array(
				'label' => __( 'Team and board', 'wir-mittendrin-core' ),
				'help'  => __( 'Show board members, team and contact persons. Contact details are only shown if you allow it.', 'wir-mittendrin-core' ),
				'class' => '',
			),
			'partners'   => array(
				'label' => __( 'Partners and sponsors', 'wir-mittendrin-core' ),
				'help'  => __( 'Show logos and descriptions of partners and sponsors.', 'wir-mittendrin-core' ),
				'class' => '',
			),
			'donations'  => array(
				'label' => __( 'Donations', 'wir-mittendrin-core' ),
				'help'  => __( 'Donation box with bank details, copy button for the IBAN and payment QR code.', 'wir-mittendrin-core' ),
				'class' => '',
			),
			'membership' => array(
				'label' => __( 'Membership', 'wir-mittendrin-core' ),
				'help'  => __( 'Membership types, fees and membership enquiries.', 'wir-mittendrin-core' ),
				'class' => '',
			),
			'forms'      => array(
				'label' => __( 'Forms', 'wir-mittendrin-core' ),
				'help'  => __( 'Contact and enquiry forms with spam protection that does not use external services.', 'wir-mittendrin-core' ),
				'class' => '',
			),
			'downloads'  => array(
				'label' => __( 'Downloads', 'wir-mittendrin-core' ),
				'help'  => __( 'Download lists with file type, size and date.', 'wir-mittendrin-core' ),
				'class' => '',
			),
		);
	}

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
				'label'       => __( 'Modules', 'wir-mittendrin-core' ),
				'description' => __( 'Switch the functions of Wir-mittendrin Core on or off. Switching a module off hides it but never deletes its content.', 'wir-mittendrin-core' ),
				'capability'  => 'manage_options',
				'owner'       => 'plugin',
				'area'        => 'manage',
			)
		);
		foreach ( self::definitions() as $id => $module ) {
			$registry->register(
				self::SECTION,
				$id,
				array(
					'type'    => 'boolean',
					'default' => true,
					'label'   => $module['label'],
					'help'    => $module['help'],
				)
			);
		}
		add_action( 'init', array( self::class, 'boot_modules' ), 5 );
	}

	/**
	 * Ist ein Modul aktiv?
	 *
	 * @param string $id Modul.
	 */
	public static function enabled( string $id ): bool {
		return null !== self::$store && true === self::$store->get( self::SECTION, $id );
	}

	/**
	 * Aktive Module starten (Phase 2: noch keine Modulklassen).
	 */
	public static function boot_modules(): void {
		foreach ( self::definitions() as $id => $module ) {
			if ( self::enabled( $id ) && '' !== $module['class'] && class_exists( $module['class'] ) ) {
				call_user_func( array( $module['class'], 'boot' ) );
			}
		}
	}
}
