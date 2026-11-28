<?php
/**
 * Rechte der Verwaltung (Plan §10, §17; ADR-020).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Eine Quelle für die Zuordnung „Aufgabe → Capability“. Menü, Seiten, REST-Routen und die App
 * fragen hier nach. Es entstehen keine neuen Rollen; Anpassungen über den Filter
 * `wir_mittendrin_capability_map`. Ausblenden in der App ist nur Komfort – geprüft wird serverseitig.
 */
final class Capabilities {

	/**
	 * Zuordnung Aufgabe → Capability.
	 *
	 * @return array<string,string>
	 */
	public static function map(): array {
		$map = array(
			// Übersicht, Inhalte, Hilfe: alle Redaktionsrollen.
			'overview' => 'edit_posts',
			'content'  => 'edit_posts',
			'help'     => 'edit_posts',
			// Gestaltung: Designs, Farben, Kopf-/Fußbereich, Navigation, Boxen.
			'design'   => 'edit_theme_options',
			// Verwaltung: Vereinsdaten, Module, Einstellungen, Werkzeuge.
			'manage'   => 'manage_options',
		);
		/**
		 * Zuordnung der Aufgabenbereiche zu Capabilities anpassen (Plan §17).
		 *
		 * @param array<string,string> $map Aufgabe => Capability.
		 */
		$filtered = (array) apply_filters( 'wir_mittendrin_capability_map', $map );
		foreach ( $map as $task => $cap ) {
			$map[ $task ] = is_string( $filtered[ $task ] ?? null ) && '' !== $filtered[ $task ] ? $filtered[ $task ] : $cap;
		}
		return $map;
	}

	/**
	 * Capability einer Aufgabe.
	 *
	 * @param string $task Aufgabe (overview, content, design, manage, help).
	 */
	public static function cap( string $task ): string {
		return self::map()[ $task ] ?? 'manage_options';
	}

	/**
	 * Darf der aktuelle Benutzer die Aufgabe ausführen?
	 *
	 * @param string $task Aufgabe.
	 */
	public static function can( string $task ): bool {
		return current_user_can( self::cap( $task ) );
	}

	/**
	 * Rechte des aktuellen Benutzers für die App.
	 *
	 * @return array<string,bool>
	 */
	public static function for_current_user(): array {
		$result = array();
		foreach ( array_keys( self::map() ) as $task ) {
			$result[ $task ] = self::can( $task );
		}
		$result['editCss'] = current_user_can( 'edit_css' );
		return $result;
	}
}
