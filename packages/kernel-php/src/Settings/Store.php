<?php
/**
 * Einstellungsspeicher mit Entwurfsebene und optimistischem Sperren (E5, Q1, Q3).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Speichert je Bereich eine veröffentlichte Ebene und eine Entwurfsebene.
 *
 * - Veröffentlicht: Option `wir_mittendrin_settings_{section}` mit `values`, `revision`, `modified`, `modified_by`.
 * - Entwurf: Option `wir_mittendrin_draft_{section}` mit nur den **geänderten** Werten (`changes`),
 *   der Basis-Revision der veröffentlichten Ebene und einer eigenen Revision.
 *
 * Jeder Schreibvorgang verlangt den zuletzt gelesenen Stand (ETag `p{rev}-d{rev}`).
 * Weicht er ab, folgt eine {@see ConflictException} statt stillem Überschreiben.
 */
final class Store {

	private const PUBLISHED_PREFIX = 'wir_mittendrin_settings_';
	private const DRAFT_PREFIX     = 'wir_mittendrin_draft_';

	/**
	 * Konstruktor.
	 *
	 * @param Registry $registry Registry.
	 */
	public function __construct( private readonly Registry $registry ) {}

	/**
	 * Veröffentlichte Werte (mit Standardwerten ergänzt).
	 *
	 * @param string $section Bereich.
	 * @return array<string,mixed>
	 */
	public function published( string $section ): array {
		$stored = $this->read_published( $section );
		return array_merge( $this->registry->defaults( $section ), $stored['values'] );
	}

	/**
	 * Wirksame Werte: veröffentlicht, optional mit dem Entwurf überlagert (Vorschau).
	 *
	 * @param string $section       Bereich.
	 * @param bool   $include_draft Entwurf einbeziehen.
	 * @return array<string,mixed>
	 */
	public function effective( string $section, bool $include_draft = false ): array {
		$values = $this->published( $section );
		if ( $include_draft ) {
			$values = array_merge( $values, $this->read_draft( $section )['changes'] );
		}
		return $values;
	}

	/**
	 * Einzelner veröffentlichter Wert.
	 *
	 * @param string $section Bereich.
	 * @param string $key     Schlüssel.
	 * @return mixed
	 */
	public function get( string $section, string $key ) {
		return $this->published( $section )[ $key ] ?? null;
	}

	/**
	 * Entwurf (nur geänderte Werte).
	 *
	 * @param string $section Bereich.
	 * @return array{changes: array<string,mixed>, base_revision: int, revision: int, modified: string, modified_by: int}
	 */
	public function draft( string $section ): array {
		return $this->read_draft( $section );
	}

	/**
	 * Aktueller Stand als ETag.
	 *
	 * @param string $section Bereich.
	 */
	public function etag( string $section ): string {
		return sprintf( 'p%d-d%d', $this->read_published( $section )['revision'], $this->read_draft( $section )['revision'] );
	}

	/**
	 * Änderungen in den Entwurf übernehmen.
	 *
	 * @param string              $section       Bereich.
	 * @param array<string,mixed> $changes       Neue Werte (bereits validiert und bereinigt).
	 * @param string              $expected_etag Zuletzt gelesener Stand.
	 * @return string Neuer ETag.
	 *
	 * @throws ConflictException Wenn sich der Stand inzwischen geändert hat.
	 */
	public function save_draft( string $section, array $changes, string $expected_etag ): string {
		$this->assert_etag( $section, $expected_etag );
		$draft     = $this->read_draft( $section );
		$published = $this->published( $section );

		$merged = array_merge( $draft['changes'], $changes );
		// Werte, die dem veröffentlichten Stand entsprechen, sind keine Änderung mehr.
		foreach ( $merged as $key => $value ) {
			if ( array_key_exists( $key, $published ) && $published[ $key ] === $value ) {
				unset( $merged[ $key ] );
			}
		}
		$this->write_draft(
			$section,
			array(
				'changes'       => $merged,
				'base_revision' => $this->read_published( $section )['revision'],
				'revision'      => $draft['revision'] + 1,
				'modified'      => current_time( 'mysql', true ),
				'modified_by'   => get_current_user_id(),
			)
		);
		return $this->etag( $section );
	}

	/**
	 * Entwurf veröffentlichen.
	 *
	 * @param string $section       Bereich.
	 * @param string $expected_etag Zuletzt gelesener Stand.
	 * @return string Neuer ETag.
	 *
	 * @throws ConflictException Wenn sich der Stand inzwischen geändert hat.
	 */
	public function publish( string $section, string $expected_etag ): string {
		$this->assert_etag( $section, $expected_etag );
		$draft = $this->read_draft( $section );
		if ( array() === $draft['changes'] ) {
			return $this->etag( $section );
		}
		$stored = $this->read_published( $section );
		$this->backup( $section, $stored );
		update_option(
			self::PUBLISHED_PREFIX . $section,
			array(
				'values'      => array_merge( $stored['values'], $draft['changes'] ),
				'revision'    => $stored['revision'] + 1,
				'modified'    => current_time( 'mysql', true ),
				'modified_by' => get_current_user_id(),
			),
			true
		);
		$this->write_draft( $section, $this->empty_draft( $draft['revision'] + 1, $stored['revision'] + 1 ) );

		/**
		 * Ein Einstellungsbereich wurde veröffentlicht.
		 *
		 * @param string              $section Bereich.
		 * @param array<string,mixed> $changes Übernommene Änderungen.
		 */
		do_action( 'wir_mittendrin_settings_published', $section, $draft['changes'] );
		return $this->etag( $section );
	}

	/**
	 * Entwurf verwerfen.
	 *
	 * @param string $section       Bereich.
	 * @param string $expected_etag Zuletzt gelesener Stand.
	 * @return string Neuer ETag.
	 *
	 * @throws ConflictException Wenn sich der Stand inzwischen geändert hat.
	 */
	public function discard( string $section, string $expected_etag ): string {
		$this->assert_etag( $section, $expected_etag );
		$draft = $this->read_draft( $section );
		$this->write_draft( $section, $this->empty_draft( $draft['revision'] + 1, $this->read_published( $section )['revision'] ) );
		return $this->etag( $section );
	}

	/**
	 * Einzelne Einstellungen im Entwurf auf den Standard zurücksetzen.
	 *
	 * @param string   $section       Bereich.
	 * @param string[] $keys          Schlüssel; leer = alle.
	 * @param string   $expected_etag Zuletzt gelesener Stand.
	 * @return string Neuer ETag.
	 */
	public function reset( string $section, array $keys, string $expected_etag ): string {
		$defaults = $this->registry->defaults( $section );
		$keys     = array() === $keys ? array_keys( $defaults ) : array_intersect( $keys, array_keys( $defaults ) );
		$changes  = array();
		foreach ( $keys as $key ) {
			$changes[ $key ] = $defaults[ $key ];
		}
		return $this->save_draft( $section, $changes, $expected_etag );
	}

	/**
	 * Letzte Sicherungen eines Bereichs (vor jeder Veröffentlichung, max. 10).
	 *
	 * @param string $section Bereich.
	 * @return array<int,array<string,mixed>>
	 */
	public function backups( string $section ): array {
		return (array) get_option( 'wir_mittendrin_backup_' . $section, array() );
	}

	/**
	 * Sicherung wiederherstellen: Die Werte der Sicherung landen im Entwurf (Vorschau möglich) und
	 * werden erst mit „Veröffentlichen“ wirksam. Nichts wird ohne Bestätigung veröffentlicht.
	 *
	 * @param string $section       Bereich.
	 * @param int    $index         Position in backups() (0 = neueste).
	 * @param string $expected_etag Zuletzt gelesener Stand.
	 * @return string Neuer ETag.
	 *
	 * @throws \OutOfRangeException Wenn es die Sicherung nicht gibt.
	 */
	public function restore( string $section, int $index, string $expected_etag ): string {
		$backups = $this->backups( $section );
		if ( ! isset( $backups[ $index ] ) || ! is_array( $backups[ $index ]['values'] ?? null ) ) {
			throw new \OutOfRangeException( 'Unknown backup.' );
		}
		$defaults = $this->registry->defaults( $section );
		$values   = array_merge( $defaults, array_intersect_key( $backups[ $index ]['values'], $defaults ) );
		return $this->save_draft( $section, $values, $expected_etag );
	}

	/**
	 * Prüft den erwarteten Stand.
	 *
	 * @param string $section       Bereich.
	 * @param string $expected_etag Erwarteter ETag.
	 *
	 * @throws ConflictException Bei Abweichung.
	 */
	private function assert_etag( string $section, string $expected_etag ): void {
		$current = $this->etag( $section );
		if ( $current === $expected_etag ) {
			return;
		}
		$draft       = $this->read_draft( $section );
		$published   = $this->read_published( $section );
		$draft_newer = strtotime( $draft['modified'] . ' UTC' ) >= strtotime( $published['modified'] . ' UTC' );
		// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Daten, keine Ausgabe; die Meldung wird im RestController maskiert.
		throw new ConflictException(
			$current,
			$draft_newer ? $draft['modified_by'] : $published['modified_by'],
			$draft_newer ? $draft['modified'] : $published['modified'],
			$draft['changes']
		);
		// phpcs:enable
	}

	/**
	 * Veröffentlichten Stand lesen.
	 *
	 * @param string $section Bereich.
	 * @return array{values: array<string,mixed>, revision: int, modified: string, modified_by: int}
	 */
	private function read_published( string $section ): array {
		$raw = get_option( self::PUBLISHED_PREFIX . $section, array() );
		$raw = is_array( $raw ) ? $raw : array();
		return array(
			'values'      => isset( $raw['values'] ) && is_array( $raw['values'] ) ? array_intersect_key( $raw['values'], $this->registry->defaults( $section ) ) : array(),
			'revision'    => (int) ( $raw['revision'] ?? 0 ),
			'modified'    => (string) ( $raw['modified'] ?? '1970-01-01 00:00:00' ),
			'modified_by' => (int) ( $raw['modified_by'] ?? 0 ),
		);
	}

	/**
	 * Entwurf lesen.
	 *
	 * @param string $section Bereich.
	 * @return array{changes: array<string,mixed>, base_revision: int, revision: int, modified: string, modified_by: int}
	 */
	private function read_draft( string $section ): array {
		$raw = get_option( self::DRAFT_PREFIX . $section, array() );
		$raw = is_array( $raw ) ? $raw : array();
		return array(
			'changes'       => isset( $raw['changes'] ) && is_array( $raw['changes'] ) ? array_intersect_key( $raw['changes'], $this->registry->defaults( $section ) ) : array(),
			'base_revision' => (int) ( $raw['base_revision'] ?? 0 ),
			'revision'      => (int) ( $raw['revision'] ?? 0 ),
			'modified'      => (string) ( $raw['modified'] ?? '1970-01-01 00:00:00' ),
			'modified_by'   => (int) ( $raw['modified_by'] ?? 0 ),
		);
	}

	/**
	 * Entwurf schreiben (nicht automatisch geladen).
	 *
	 * @param string              $section Bereich.
	 * @param array<string,mixed> $draft   Entwurf.
	 */
	private function write_draft( string $section, array $draft ): void {
		update_option( self::DRAFT_PREFIX . $section, $draft, false );
	}

	/**
	 * Leerer Entwurf.
	 *
	 * @param int $revision      Neue Entwurfsrevision.
	 * @param int $base_revision Basis.
	 * @return array<string,mixed>
	 */
	private function empty_draft( int $revision, int $base_revision ): array {
		return array(
			'changes'       => array(),
			'base_revision' => $base_revision,
			'revision'      => $revision,
			'modified'      => current_time( 'mysql', true ),
			'modified_by'   => get_current_user_id(),
		);
	}

	/**
	 * Sicherung vor dem Veröffentlichen (letzte 10).
	 *
	 * @param string              $section Bereich.
	 * @param array<string,mixed> $stored  Bisheriger Stand.
	 */
	private function backup( string $section, array $stored ): void {
		$backups = $this->backups( $section );
		array_unshift( $backups, $stored );
		update_option( 'wir_mittendrin_backup_' . $section, array_slice( $backups, 0, 10 ), false );
	}
}
