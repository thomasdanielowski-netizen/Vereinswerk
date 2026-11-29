<?php
/**
 * Termin-Tabelle `{prefix}vw_event_occurrences` (ADR-007).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Events;

use DateTimeImmutable;
use DateTimeZone;

defined( 'ABSPATH' ) || exit;

/**
 * Speichert jeden Termin einer Veranstaltung als Zeile (Beginn und Ende in UTC). Wiederholte
 * Veranstaltungen werden für ein rollierendes Fenster berechnet (24 Monate zurück und voraus);
 * ein täglicher Cron verlängert das Fenster. „Kommende Termine“ und Kalender lesen nur hier.
 */
final class Occurrences {

	public const SCHEMA = '1';
	public const OPTION = 'wir_mittendrin_occurrences_schema';
	public const MONTHS = 24;
	public const CRON   = 'wir_mittendrin_extend_occurrences';

	/**
	 * Tabellenname.
	 */
	public static function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'vw_event_occurrences';
	}

	/**
	 * Tabelle anlegen bzw. aktualisieren.
	 */
	public static function install(): void {
		if ( self::SCHEMA === get_option( self::OPTION ) ) {
			return;
		}
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$charset = $wpdb->get_charset_collate();
		dbDelta(
			"CREATE TABLE {$table} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  event_id bigint(20) unsigned NOT NULL,
  start_utc datetime NOT NULL,
  end_utc datetime NOT NULL,
  local_date date NOT NULL,
  is_exception tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY  (id),
  KEY event_id (event_id),
  KEY start_utc (start_utc),
  KEY end_utc (end_utc)
) {$charset};"
		);
		update_option( self::OPTION, self::SCHEMA, true );
	}

	/**
	 * Daten der Veranstaltung für die Berechnung.
	 *
	 * @param int $post_id Veranstaltung.
	 * @return array<string,mixed>
	 */
	public static function event_data( int $post_id ): array {
		return array(
			'start'    => (string) get_post_meta( $post_id, 'wm_start', true ),
			'end'      => (string) get_post_meta( $post_id, 'wm_end', true ),
			'all_day'  => (bool) get_post_meta( $post_id, 'wm_all_day', true ),
			'timezone' => (string) get_post_meta( $post_id, 'wm_timezone', true ),
			'rule'     => get_post_meta( $post_id, 'wm_recurrence', true ),
		);
	}

	/**
	 * Termine einer Veranstaltung neu berechnen.
	 *
	 * @param int                    $post_id Veranstaltung.
	 * @param DateTimeImmutable|null $now     Bezugszeitpunkt (Tests).
	 */
	public static function sync( int $post_id, ?DateTimeImmutable $now = null ): int {
		global $wpdb;
		self::install();
		self::delete( $post_id );
		$post = get_post( $post_id );
		if ( ! $post || Module::TYPE !== $post->post_type || in_array( $post->post_status, array( 'trash', 'auto-draft', 'inherit' ), true ) ) {
			return 0;
		}
		$utc   = new DateTimeZone( 'UTC' );
		$now   = ( $now ?? new DateTimeImmutable( 'now', $utc ) )->setTimezone( $utc );
		$data  = self::event_data( $post_id );
		$rule  = Recurrence::normalize( $data['rule'] );
		$from  = 'none' === $rule['freq'] ? new DateTimeImmutable( '1970-01-01', $utc ) : $now->modify( '-' . self::MONTHS . ' months' );
		$to    = 'none' === $rule['freq'] ? new DateTimeImmutable( '2100-01-01', $utc ) : $now->modify( '+' . self::MONTHS . ' months' );
		$items = Recurrence::instances( $data, $from, $to );
		$exc   = (int) get_post_meta( $post_id, 'wm_series', true ) > 0 ? 1 : 0;
		foreach ( $items as $item ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- eigene Tabelle, Cache über last_changed.
				self::table(),
				array(
					'event_id'     => $post_id,
					'start_utc'    => $item['start']->setTimezone( $utc )->format( 'Y-m-d H:i:s' ),
					'end_utc'      => $item['end']->setTimezone( $utc )->format( 'Y-m-d H:i:s' ),
					'local_date'   => $item['date'],
					'is_exception' => $exc,
				),
				array( '%d', '%s', '%s', '%s', '%d' )
			);
		}
		wp_cache_set_last_changed( 'wir_mittendrin_occurrences' );
		return count( $items );
	}

	/**
	 * Termine einer Veranstaltung löschen.
	 *
	 * @param int $post_id Veranstaltung.
	 */
	public static function delete( int $post_id ): void {
		global $wpdb;
		self::install();
		$wpdb->delete( self::table(), array( 'event_id' => $post_id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- eigene Tabelle.
		wp_cache_set_last_changed( 'wir_mittendrin_occurrences' );
	}

	/**
	 * Fenster verlängern (täglicher Cron): alle wiederholten Veranstaltungen neu berechnen.
	 */
	public static function extend(): void {
		$ids = get_posts(
			array(
				'post_type'      => Module::TYPE,
				'post_status'    => array( 'publish', 'future', 'private', 'draft', 'pending' ),
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- täglich, nur Veranstaltungen.
					array(
						'key'     => 'wm_recurrence',
						'compare' => 'EXISTS',
					),
				),
			)
		);
		foreach ( $ids as $id ) {
			self::sync( (int) $id );
		}
	}

	/**
	 * Veranstaltungen nach Zeitraum, sortiert (kommend: nach nächstem Beginn; vergangen: nach
	 * letztem Ende, neueste zuerst). Nur veröffentlichte Veranstaltungen.
	 *
	 * @param string                 $scope `upcoming` oder `past`.
	 * @param DateTimeImmutable|null $now   Bezugszeitpunkt.
	 * @return list<int>
	 */
	public static function event_ids( string $scope, ?DateTimeImmutable $now = null ): array {
		global $wpdb;
		self::install();
		$now   = ( $now ?? new DateTimeImmutable( 'now', new DateTimeZone( 'UTC' ) ) )->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );
		$key   = 'ids:' . $scope . ':' . substr( $now, 0, 15 ) . ':' . wp_cache_get_last_changed( 'wir_mittendrin_occurrences' ) . ':' . wp_cache_get_last_changed( 'posts' );
		$found = wp_cache_get( $key, 'wir_mittendrin' );
		if ( is_array( $found ) ) {
			return $found;
		}
		$table = self::table();
		if ( 'past' === $scope ) {
			$sql = $wpdb->prepare(
				"SELECT o.event_id FROM {$table} o INNER JOIN {$wpdb->posts} p ON p.ID = o.event_id AND p.post_status = 'publish' GROUP BY o.event_id HAVING MAX(o.end_utc) < %s ORDER BY MAX(o.end_utc) DESC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Tabellennamen.
				$now
			);
		} else {
			$sql = $wpdb->prepare(
				"SELECT o.event_id FROM {$table} o INNER JOIN {$wpdb->posts} p ON p.ID = o.event_id AND p.post_status = 'publish' WHERE o.end_utc >= %s GROUP BY o.event_id ORDER BY MIN(o.start_utc) ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Tabellennamen.
				$now
			);
		}
		$ids = array_map( 'intval', (array) $wpdb->get_col( $sql ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared -- vorbereitet, eigener Cache.
		wp_cache_set( $key, $ids, 'wir_mittendrin', HOUR_IN_SECONDS );
		return $ids;
	}

	/**
	 * Nächster Termin einer Veranstaltung (sonst der letzte).
	 *
	 * @param int                    $post_id Veranstaltung.
	 * @param DateTimeImmutable|null $now     Bezugszeitpunkt.
	 * @return array{start:string,end:string,date:string}|null UTC-Zeitpunkte.
	 */
	public static function next( int $post_id, ?DateTimeImmutable $now = null ): ?array {
		global $wpdb;
		self::install();
		$table = self::table();
		$now   = ( $now ?? new DateTimeImmutable( 'now', new DateTimeZone( 'UTC' ) ) )->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );
		// phpcs:disable WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- eigene Tabelle.
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT start_utc, end_utc, local_date FROM {$table} WHERE event_id = %d AND end_utc >= %s ORDER BY start_utc ASC LIMIT 1", $post_id, $now ), ARRAY_A );
		if ( ! $row ) {
			$row = $wpdb->get_row( $wpdb->prepare( "SELECT start_utc, end_utc, local_date FROM {$table} WHERE event_id = %d ORDER BY start_utc DESC LIMIT 1", $post_id ), ARRAY_A );
		}
		// phpcs:enable
		return $row ? array(
			'start' => (string) $row['start_utc'],
			'end'   => (string) $row['end_utc'],
			'date'  => (string) $row['local_date'],
		) : null;
	}

	/**
	 * Termin einer Veranstaltung an einem lokalen Tag.
	 *
	 * @param int    $post_id Veranstaltung.
	 * @param string $date    Y-m-d.
	 * @return array{start:string,end:string,date:string}|null
	 */
	public static function on( int $post_id, string $date ): ?array {
		global $wpdb;
		$table = self::table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- eigene Tabelle.
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT start_utc, end_utc, local_date FROM {$table} WHERE event_id = %d AND local_date = %s LIMIT 1", $post_id, $date ), ARRAY_A );
		return $row ? array(
			'start' => (string) $row['start_utc'],
			'end'   => (string) $row['end_utc'],
			'date'  => (string) $row['local_date'],
		) : null;
	}

	/**
	 * Termine einer Veranstaltung ab jetzt (für die Bearbeitung).
	 *
	 * @param int $post_id Veranstaltung.
	 * @param int $limit   Anzahl.
	 * @return list<array{start:string,end:string,date:string}>
	 */
	public static function upcoming_for( int $post_id, int $limit = 12 ): array {
		global $wpdb;
		$table = self::table();
		$now   = gmdate( 'Y-m-d H:i:s' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- eigene Tabelle.
		$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT start_utc, end_utc, local_date FROM {$table} WHERE event_id = %d AND end_utc >= %s ORDER BY start_utc ASC LIMIT %d", $post_id, $now, $limit ), ARRAY_A );
		return array_map(
			static fn( array $r ): array => array(
				'start' => (string) $r['start_utc'],
				'end'   => (string) $r['end_utc'],
				'date'  => (string) $r['local_date'],
			),
			$rows
		);
	}

	/**
	 * Termine in einem Zeitraum (Kalender), nur veröffentlichte Veranstaltungen.
	 *
	 * @param string   $from_utc Beginn (UTC, Y-m-d H:i:s).
	 * @param string   $to_utc   Ende (UTC).
	 * @param int|null $term     Kategorie (Begriffs-ID) oder null.
	 * @return list<array{event_id:int,start:string,end:string,date:string}>
	 */
	public static function between( string $from_utc, string $to_utc, ?int $term = null ): array {
		global $wpdb;
		self::install();
		$table = self::table();
		$join  = '';
		$args  = array( $to_utc, $from_utc );
		if ( $term ) {
			$join = " INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = o.event_id INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.term_id = %d";
			$args = array( $term, $to_utc, $from_utc );
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- eigene Tabelle, Platzhalter vorbereitet (Anzahl je nach Kategorie).
		$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT o.event_id, o.start_utc, o.end_utc, o.local_date FROM {$table} o INNER JOIN {$wpdb->posts} p ON p.ID = o.event_id AND p.post_status = 'publish'{$join} WHERE o.start_utc < %s AND o.end_utc > %s ORDER BY o.start_utc ASC LIMIT 500", ...$args ), ARRAY_A );
		return array_map(
			static fn( array $r ): array => array(
				'event_id' => (int) $r['event_id'],
				'start'    => (string) $r['start_utc'],
				'end'      => (string) $r['end_utc'],
				'date'     => (string) $r['local_date'],
			),
			$rows
		);
	}
}
