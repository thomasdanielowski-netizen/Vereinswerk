<?php
/**
 * Rechte der Inhaltstypen (A34, Plan §17).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Jeder Inhaltstyp hat eigene Rechte (`capability_type` je Typ, `map_meta_cap`). Sie werden
 * wie bei Beiträgen auf die vorhandenen Rollen verteilt: Administrator und Redakteur alles,
 * Autor eigene Einträge inkl. Veröffentlichen, Mitarbeiter eigene Entwürfe. Rechte bleiben
 * beim Abschalten eines Moduls bestehen (ohne Modul sind die Typen gar nicht registriert).
 */
final class Capabilities {

	public const VERSION     = '2';
	public const SUBMISSIONS = 'wir_mittendrin_manage_submissions';
	public const OPTION      = 'wir_mittendrin_core_caps';

	/**
	 * Inhaltstypen mit Singular und Plural.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	public static function types(): array {
		return array(
			'vw_project' => array( 'vw_project', 'vw_projects' ),
			'vw_event'   => array( 'vw_event', 'vw_events' ),
			'vw_person'  => array( 'vw_person', 'vw_people' ),
			'vw_partner' => array( 'vw_partner', 'vw_partners' ),
			'vw_form'    => array( 'vw_form', 'vw_forms' ),
		);
	}

	/**
	 * Typen, die nur Administrator und Redakteur bearbeiten (Formulare legen Empfänger fest).
	 *
	 * @return list<string>
	 */
	public static function editor_only(): array {
		return array( 'vw_forms' );
	}

	/**
	 * Primitive Rechte eines Typs.
	 *
	 * @param string $plural Plural.
	 * @return array<string,list<string>> Recht => Rollen.
	 */
	public static function caps_for( string $plural ): array {
		$all    = array( 'administrator', 'editor' );
		$author = in_array( $plural, self::editor_only(), true ) ? $all : array( 'administrator', 'editor', 'author' );
		$own    = in_array( $plural, self::editor_only(), true ) ? $all : array( 'administrator', 'editor', 'author', 'contributor' );
		return array(
			"edit_{$plural}"             => $own,
			"delete_{$plural}"           => $own,
			"publish_{$plural}"          => $author,
			"edit_published_{$plural}"   => $author,
			"delete_published_{$plural}" => $author,
			"edit_others_{$plural}"      => $all,
			"delete_others_{$plural}"    => $all,
			"read_private_{$plural}"     => $all,
			"edit_private_{$plural}"     => $all,
			"delete_private_{$plural}"   => $all,
		);
	}

	/**
	 * Rechte bei Bedarf (neue Version) an die Rollen verteilen.
	 */
	public static function maybe_grant(): void {
		if ( self::VERSION === get_option( self::OPTION ) ) {
			return;
		}
		self::grant();
		update_option( self::OPTION, self::VERSION, true );
	}

	/**
	 * Rechte verteilen.
	 */
	public static function grant(): void {
		$admin = get_role( 'administrator' );
		if ( $admin && ! $admin->has_cap( self::SUBMISSIONS ) ) {
			$admin->add_cap( self::SUBMISSIONS );
		}
		foreach ( self::types() as $names ) {
			foreach ( self::caps_for( $names[1] ) as $cap => $roles ) {
				foreach ( $roles as $role_name ) {
					$role = get_role( $role_name );
					if ( $role && ! $role->has_cap( $cap ) ) {
						$role->add_cap( $cap );
					}
				}
			}
		}
	}

	/**
	 * Rechte entfernen (nur bei der ausdrücklich gewählten Deinstallation).
	 */
	public static function revoke(): void {
		foreach ( self::types() as $names ) {
			foreach ( array_keys( self::caps_for( $names[1] ) ) as $cap ) {
				foreach ( wp_roles()->role_objects as $role ) {
					$role->remove_cap( $cap );
				}
			}
		}
		foreach ( wp_roles()->role_objects as $role ) {
			$role->remove_cap( self::SUBMISSIONS );
		}
		delete_option( self::OPTION );
	}

	/**
	 * Argumente für `register_post_type`.
	 *
	 * @param string $type Inhaltstyp.
	 * @return array<string,mixed>
	 */
	public static function post_type_args( string $type ): array {
		$names = self::types()[ $type ];
		return array(
			'capability_type' => $names,
			'map_meta_cap'    => true,
		);
	}

	/**
	 * Rechte für Taxonomien eines Typs: Begriffe verwalten wie „fremde Einträge bearbeiten“,
	 * zuordnen wie „Einträge bearbeiten“.
	 *
	 * @param string $type Inhaltstyp.
	 * @return array<string,string>
	 */
	public static function taxonomy_caps( string $type ): array {
		$plural = self::types()[ $type ][1];
		return array(
			'manage_terms' => "edit_others_{$plural}",
			'edit_terms'   => "edit_others_{$plural}",
			'delete_terms' => "edit_others_{$plural}",
			'assign_terms' => "edit_{$plural}",
		);
	}
}
