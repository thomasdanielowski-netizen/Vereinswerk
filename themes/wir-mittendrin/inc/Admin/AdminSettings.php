<?php
/**
 * Einstellungen der Verwaltung selbst: Modus-Vorgaben je Rolle (ADR-013, Plan §11).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Bereich `admin` (Eigentümer Theme, nur `manage_options`). Eine Vorgabe ersetzt die persönliche
 * Wahl der Rolle; der Wechsel löscht keine Werte (er blendet nur ein und aus).
 */
final class AdminSettings {

	public const SECTION = 'admin';

	/**
	 * Rollen, für die eine Vorgabe möglich ist.
	 */
	public const ROLES = array( 'editor', 'author', 'contributor' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ) );
		add_filter( 'wir_mittendrin_user_mode', array( self::class, 'apply_role_mode' ), 10, 2 );
	}

	/**
	 * Einstellungsbereich registrieren.
	 *
	 * @param Kernel $kernel Kern.
	 */
	public static function register_settings( Kernel $kernel ): void {
		$registry = $kernel->registry;
		if ( $registry->has_section( self::SECTION ) ) {
			return;
		}
		$registry->register_section(
			self::SECTION,
			array(
				'label'       => __( 'Administration', 'wir-mittendrin' ),
				'description' => __( 'How the Wir-mittendrin administration behaves for the people who work on the website.', 'wir-mittendrin' ),
				'capability'  => Capabilities::cap( 'manage' ),
				'owner'       => 'theme',
				'area'        => 'manage',
			)
		);
		$labels = array(
			'editor'      => __( 'Operating mode for editors', 'wir-mittendrin' ),
			'author'      => __( 'Operating mode for authors', 'wir-mittendrin' ),
			'contributor' => __( 'Operating mode for contributors', 'wir-mittendrin' ),
		);
		foreach ( self::ROLES as $role ) {
			$registry->register(
				self::SECTION,
				'mode_' . $role,
				array(
					'type'     => 'string',
					'default'  => '',
					'label'    => $labels[ $role ],
					'help'     => __( 'Empty: everybody chooses for themselves. Otherwise the mode is fixed for this role. Switching never deletes anything.', 'wir-mittendrin' ),
					'keywords' => array( 'beginner', 'expert', 'mode', 'role' ),
					'schema'   => array( 'enum' => array( '', 'beginner', 'expert' ) ),
				)
			);
		}
	}

	/**
	 * Feste Vorgabe der Rolle anwenden (Filter `wir_mittendrin_user_mode`).
	 *
	 * @param string $mode    beginner|expert.
	 * @param int    $user_id Benutzer.
	 */
	public static function apply_role_mode( string $mode, int $user_id ): string {
		$fixed = self::fixed_mode( $user_id );
		return '' !== $fixed ? $fixed : $mode;
	}

	/**
	 * Vorgegebener Modus eines Benutzers ('' = frei wählbar).
	 *
	 * @param int $user_id Benutzer.
	 */
	public static function fixed_mode( int $user_id ): string {
		$user = get_userdata( $user_id );
		if ( ! $user || user_can( $user, 'manage_options' ) ) {
			return '';
		}
		try {
			$values = Kernel::instance()->store->published( self::SECTION );
		} catch ( \LogicException $e ) {
			return '';
		}
		foreach ( self::ROLES as $role ) {
			if ( in_array( $role, (array) $user->roles, true ) && in_array( $values[ 'mode_' . $role ] ?? '', array( 'beginner', 'expert' ), true ) ) {
				return (string) $values[ 'mode_' . $role ];
			}
		}
		return '';
	}
}
