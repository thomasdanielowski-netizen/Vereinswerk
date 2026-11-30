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
 * laden keinen Code und keine Assets, ihre Blöcke sind nicht registriert; ihre Daten bleiben
 * erhalten (ADR-034).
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
	 * @return array<string,array{label: string, help: string, class: class-string<ModuleInterface>|''}>
	 */
	public static function definitions(): array {
		return array(
			'projects'   => array(
				'label' => __( 'Funded projects', 'wir-mittendrin-core' ),
				'help'  => __( 'Present the projects your organisation supports, with status, pictures and optional funding progress.', 'wir-mittendrin-core' ),
				'class' => Projects\Module::class,
			),
			'events'     => array(
				'label' => __( 'Events', 'wir-mittendrin-core' ),
				'help'  => __( 'Publish dates with calendar, list and calendar download (ICS).', 'wir-mittendrin-core' ),
				'class' => Events\Module::class,
			),
			'people'     => array(
				'label' => __( 'Team and board', 'wir-mittendrin-core' ),
				'help'  => __( 'Show board members, team and contact persons. Contact details are only shown if you allow it.', 'wir-mittendrin-core' ),
				'class' => People\Module::class,
			),
			'partners'   => array(
				'label' => __( 'Partners and sponsors', 'wir-mittendrin-core' ),
				'help'  => __( 'Show logos and descriptions of partners and sponsors.', 'wir-mittendrin-core' ),
				'class' => Partners\Module::class,
			),
			'donations'  => array(
				'label' => __( 'Donations', 'wir-mittendrin-core' ),
				'help'  => __( 'Donation box with bank details, copy button for the IBAN and payment QR code.', 'wir-mittendrin-core' ),
				'class' => Donations\Module::class,
			),
			'membership' => array(
				'label' => __( 'Membership', 'wir-mittendrin-core' ),
				'help'  => __( 'Membership enquiry and membership application as forms (requires the forms module).', 'wir-mittendrin-core' ),
				'class' => Membership\Module::class,
			),
			'forms'      => array(
				'label' => __( 'Forms', 'wir-mittendrin-core' ),
				'help'  => __( 'Contact and enquiry forms with spam protection that does not use external services.', 'wir-mittendrin-core' ),
				'class' => Forms\Module::class,
			),
			'downloads'  => array(
				'label' => __( 'Downloads', 'wir-mittendrin-core' ),
				'help'  => __( 'Download lists with file type, size and date.', 'wir-mittendrin-core' ),
				'class' => Downloads\Module::class,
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
	 * Aktive Module starten; Rechte, Abfragen und Permalinks nachziehen.
	 */
	public static function boot_modules(): void {
		Capabilities::maybe_grant();
		foreach ( self::active() as $class ) {
			call_user_func( array( $class, 'boot' ) );
		}
		if ( self::enabled( 'events' ) ) {
			Events\Occurrences::install();
		}
		// Aufbewahrungsfrist der Einsendungen gilt auch bei ausgeschaltetem Formularmodul: Sonst
		// blieben personenbezogene Daten über die zugesagte Frist hinaus gespeichert
		// (Sicherheitsaudit Phase 8-2). Bei eingeschaltetem Modul registriert es den Auftrag selbst.
		if ( ! self::enabled( 'forms' ) ) {
			add_action(
				Forms\Submissions::CRON,
				static function (): void {
					Forms\Submissions::purge_expired();
				}
			);
		}
		Query::register();
		Templates::register();
		Editor::register();
		Ordering::register();
		\WirMittendrin\Core\Demo\ModuleSamples::register();
		\WirMittendrin\Core\Demo\DemoRest::register();
		add_action( 'init', array( self::class, 'maybe_flush' ), 99 );
	}

	/**
	 * Klassen der eingeschalteten Module.
	 *
	 * @return array<string,class-string<ModuleInterface>>
	 */
	public static function active(): array {
		$out = array();
		foreach ( self::definitions() as $id => $module ) {
			if ( self::enabled( $id ) && '' !== $module['class'] && class_exists( $module['class'] ) ) {
				$out[ $id ] = $module['class'];
			}
		}
		return $out;
	}

	/**
	 * Blöcke der ausgeschalteten Module (werden nicht registriert).
	 *
	 * @return list<string> Blocknamen mit Präfix.
	 */
	public static function disabled_blocks(): array {
		$off     = array();
		$content = false;
		foreach ( self::definitions() as $id => $module ) {
			if ( '' === $module['class'] ) {
				continue;
			}
			$on      = self::enabled( $id );
			$content = $content || ( $on && in_array( $id, array( 'projects', 'events', 'people', 'partners' ), true ) );
			if ( ! $on ) {
				foreach ( call_user_func( array( $module['class'], 'blocks' ) ) as $block ) {
					$off[] = 'wir-mittendrin/' . $block;
				}
			}
		}
		if ( ! $content ) {
			$off[] = 'wir-mittendrin/details';
		}
		return $off;
	}

	/**
	 * Aktivierung des Plugins: Rechte verteilen, Termin-Tabelle anlegen, Permalinks beim
	 * nächsten Laden neu schreiben.
	 */
	public static function activate(): void {
		Capabilities::grant();
		update_option( Capabilities::OPTION, Capabilities::VERSION, true );
		Events\Occurrences::install();
		delete_option( 'wir_mittendrin_modules_rewrite' );
	}

	/**
	 * Deaktivierung: Cron beenden. Inhalte, Termine und Rechte bleiben erhalten (A03.37).
	 */
	public static function deactivate(): void {
		wp_clear_scheduled_hook( Events\Occurrences::CRON );
		wp_clear_scheduled_hook( Forms\Submissions::CRON );
		wp_clear_scheduled_hook( Forms\Submissions::REENCRYPT );
		delete_option( 'wir_mittendrin_modules_rewrite' );
		flush_rewrite_rules( false );
	}

	/**
	 * Permalinks neu schreiben, wenn sich die eingeschalteten Module geändert haben.
	 */
	public static function maybe_flush(): void {
		$hash = md5( implode( ',', array_keys( self::active() ) ) . '|' . WIR_MITTENDRIN_CORE_VERSION );
		if ( get_option( 'wir_mittendrin_modules_rewrite' ) !== $hash ) {
			flush_rewrite_rules( false );
			update_option( 'wir_mittendrin_modules_rewrite', $hash, true );
		}
	}
}
