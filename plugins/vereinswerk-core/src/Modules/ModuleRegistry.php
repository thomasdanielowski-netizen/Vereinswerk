<?php
/**
 * Module des Plugins (einzeln abschaltbar, Plan §6.2).
 *
 * @package VereinswerkCore
 */

namespace Vereinswerk\Core\Modules;

use Vereinswerk\Kernel\V1\Settings\Registry;
use Vereinswerk\Kernel\V1\Settings\Store;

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
				'label' => __( 'Funded projects', 'vereinswerk-core' ),
				'help'  => __( 'Present the projects your organisation supports, with status, pictures and optional funding progress.', 'vereinswerk-core' ),
				'class' => '',
			),
			'events'     => array(
				'label' => __( 'Events', 'vereinswerk-core' ),
				'help'  => __( 'Publish dates with calendar, list and calendar download (ICS).', 'vereinswerk-core' ),
				'class' => '',
			),
			'people'     => array(
				'label' => __( 'Team and board', 'vereinswerk-core' ),
				'help'  => __( 'Show board members, team and contact persons. Contact details are only shown if you allow it.', 'vereinswerk-core' ),
				'class' => '',
			),
			'partners'   => array(
				'label' => __( 'Partners and sponsors', 'vereinswerk-core' ),
				'help'  => __( 'Show logos and descriptions of partners and sponsors.', 'vereinswerk-core' ),
				'class' => '',
			),
			'donations'  => array(
				'label' => __( 'Donations', 'vereinswerk-core' ),
				'help'  => __( 'Donation box with bank details, copy button for the IBAN and payment QR code.', 'vereinswerk-core' ),
				'class' => '',
			),
			'membership' => array(
				'label' => __( 'Membership', 'vereinswerk-core' ),
				'help'  => __( 'Membership types, fees and membership enquiries.', 'vereinswerk-core' ),
				'class' => '',
			),
			'forms'      => array(
				'label' => __( 'Forms', 'vereinswerk-core' ),
				'help'  => __( 'Contact and enquiry forms with spam protection that does not use external services.', 'vereinswerk-core' ),
				'class' => '',
			),
			'downloads'  => array(
				'label' => __( 'Downloads', 'vereinswerk-core' ),
				'help'  => __( 'Download lists with file type, size and date.', 'vereinswerk-core' ),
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
				'label'       => __( 'Modules', 'vereinswerk-core' ),
				'description' => __( 'Switch the functions of Vereinswerk Core on or off. Switching a module off hides it but never deletes its content.', 'vereinswerk-core' ),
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
