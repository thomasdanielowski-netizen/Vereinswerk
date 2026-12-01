<?php
/**
 * Modul Veranstaltungen (A20, ADR-007).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Events;

use DateTimeImmutable;
use DateTimeZone;
use WirMittendrin\Core\Modules\Content;
use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Veranstaltungen mit lokaler Zeit und Zeitzone, Wiederholungen, Termin-Tabelle, ICS-Download,
 * Kalender. Erweiterungspunkt für Anmelde- und Ticketlösungen anderer Plugins (A20.30).
 */
final class Module implements ModuleInterface {

	public const TYPE     = 'vw_event';
	public const CATEGORY = 'vw_event_category';
	public const STATUSES = array( 'scheduled', 'cancelled', 'postponed', 'soldout' );

	/**
	 * Inhaltstypen.
	 *
	 * @return list<string>
	 */
	public static function post_types(): array {
		return array( self::TYPE );
	}

	/**
	 * Blöcke.
	 *
	 * @return list<string>
	 */
	public static function blocks(): array {
		return array( 'event-calendar' );
	}

	/**
	 * Status als Text.
	 *
	 * @return array<string,string>
	 */
	public static function status_labels(): array {
		return array(
			'scheduled' => __( 'Scheduled', 'wir-mittendrin-core' ),
			'cancelled' => __( 'Cancelled', 'wir-mittendrin-core' ),
			'postponed' => __( 'Postponed', 'wir-mittendrin-core' ),
			'soldout'   => __( 'Fully booked', 'wir-mittendrin-core' ),
		);
	}

	/**
	 * Start.
	 */
	public static function boot(): void {
		Content::register_type(
			self::TYPE,
			array(
				'labels'        => array(
					'name'                   => __( 'Events', 'wir-mittendrin-core' ),
					'singular_name'          => __( 'Event', 'wir-mittendrin-core' ),
					'add_new'                => __( 'Add event', 'wir-mittendrin-core' ),
					'add_new_item'           => __( 'Add event', 'wir-mittendrin-core' ),
					'edit_item'              => __( 'Edit event', 'wir-mittendrin-core' ),
					'new_item'               => __( 'New event', 'wir-mittendrin-core' ),
					'view_item'              => __( 'View event', 'wir-mittendrin-core' ),
					'search_items'           => __( 'Search events', 'wir-mittendrin-core' ),
					'not_found'              => __( 'No events yet.', 'wir-mittendrin-core' ),
					'not_found_in_trash'     => __( 'No events in the trash.', 'wir-mittendrin-core' ),
					'all_items'              => __( 'All events', 'wir-mittendrin-core' ),
					'item_published'         => __( 'Event published.', 'wir-mittendrin-core' ),
					'item_updated'           => __( 'Event updated.', 'wir-mittendrin-core' ),
					'item_reverted_to_draft' => __( 'Event reverted to draft.', 'wir-mittendrin-core' ),
					'item_scheduled'         => __( 'Event scheduled.', 'wir-mittendrin-core' ),
					'archives'               => __( 'Events', 'wir-mittendrin-core' ),
					'menu_name'              => __( 'Events', 'wir-mittendrin-core' ),
				),
				'menu_icon'     => 'dashicons-calendar-alt',
				'has_archive'   => Content::slug( 'events', 'URL slug of the event archive' ),
				'rewrite'       => array(
					'slug'       => Content::slug( 'events', 'URL slug of the event archive' ),
					'with_front' => false,
				),
				'template'      => array(
					array( 'core/paragraph', array( 'placeholder' => __( 'Describe the event: programme, who it is for, what to bring.', 'wir-mittendrin-core' ) ) ),
				),
				'menu_position' => 7,
			)
		);
		Content::register_taxonomy(
			self::CATEGORY,
			self::TYPE,
			array(
				'labels'  => array(
					'name'          => __( 'Event categories', 'wir-mittendrin-core' ),
					'singular_name' => __( 'Event category', 'wir-mittendrin-core' ),
					'menu_name'     => __( 'Categories', 'wir-mittendrin-core' ),
				),
				'rewrite' => array(
					'slug'       => Content::slug( 'event-category', 'URL slug' ),
					'with_front' => false,
				),
			)
		);
		$local = static fn( $v ): string => is_string( $v ) && preg_match( '/^\d{4}-\d{2}-\d{2}(T\d{2}:\d{2})?$/', $v ) ? $v : '';
		$meta  = array(
			'wm_start'             => array(
				'type'     => 'string',
				'sanitize' => $local,
			),
			'wm_end'               => array(
				'type'     => 'string',
				'sanitize' => $local,
			),
			'wm_all_day'           => array( 'type' => 'boolean' ),
			'wm_timezone'          => array(
				'type'     => 'string',
				'sanitize' => static fn( $v ): string => is_string( $v ) && in_array( $v, timezone_identifiers_list(), true ) ? $v : '',
			),
			'wm_venue_name'        => array( 'type' => 'string' ),
			'wm_venue_address'     => array(
				'type'   => 'string',
				'format' => 'textarea',
			),
			'wm_organizer'         => array( 'type' => 'string' ),
			'wm_contact_person'    => array( 'type' => 'integer' ),
			'wm_cost'              => array( 'type' => 'string' ),
			'wm_registration_info' => array(
				'type'   => 'string',
				'format' => 'textarea',
			),
			'wm_registration_url'  => array(
				'type'   => 'string',
				'format' => 'uri',
			),
			'wm_capacity_info'     => array( 'type' => 'string' ),
			'wm_status'            => array(
				'type'    => 'string',
				'default' => 'scheduled',
				'enum'    => self::STATUSES,
			),
			'wm_featured'          => array( 'type' => 'boolean' ),
			'wm_recurrence'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'freq'     => array( 'type' => 'string' ),
					'interval' => array( 'type' => 'integer' ),
					'byday'    => array(
						'type'  => 'array',
						'items' => array( 'type' => 'string' ),
					),
					'monthly'  => array( 'type' => 'string' ),
					'end'      => array( 'type' => 'string' ),
					'until'    => array( 'type' => 'string' ),
					'count'    => array( 'type' => 'integer' ),
					'exdates'  => array(
						'type'  => 'array',
						'items' => array( 'type' => 'string' ),
					),
				),
				'additionalProperties' => false,
				'sanitize'             => static fn( $v ): array => Recurrence::normalize( $v ),
			),
			'wm_series'            => array( 'type' => 'integer' ),
			'wm_series_date'       => array(
				'type'     => 'string',
				'sanitize' => array( Content::class, 'date' ),
			),
		);
		foreach ( $meta as $key => $schema ) {
			Content::register_meta( self::TYPE, $key, $schema );
		}

		add_action( 'wp_after_insert_post', array( self::class, 'after_save' ), 10, 2 );
		add_action( 'trashed_post', array( self::class, 'remove' ) );
		add_action( 'deleted_post', array( self::class, 'remove' ) );
		add_action( 'untrashed_post', array( self::class, 'resync' ) );
		add_action( Occurrences::CRON, array( Occurrences::class, 'extend' ) );
		if ( ! wp_next_scheduled( Occurrences::CRON ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', Occurrences::CRON );
		}
		add_filter( 'query_vars', array( self::class, 'query_vars' ) );
		add_action( 'template_redirect', array( self::class, 'serve_ics' ) );
		add_action( 'pre_get_posts', array( self::class, 'archive_order' ) );
		add_action( 'rest_api_init', array( Rest::class, 'routes' ) );
		add_action( 'wp_head', array( self::class, 'json_ld' ) );
	}

	/**
	 * Nach dem Speichern (inkl. Metadaten aus dem Editor) Termine neu berechnen.
	 *
	 * @param int      $post_id Beitrag.
	 * @param \WP_Post $post    Beitrag.
	 */
	public static function after_save( int $post_id, \WP_Post $post ): void {
		if ( self::TYPE === $post->post_type && ! wp_is_post_revision( $post_id ) ) {
			Occurrences::sync( $post_id );
		}
	}

	/**
	 * Termine beim Löschen oder im Papierkorb entfernen.
	 *
	 * @param int $post_id Beitrag.
	 */
	public static function remove( int $post_id ): void {
		if ( self::TYPE === get_post_type( $post_id ) || ! get_post( $post_id ) ) {
			Occurrences::delete( $post_id );
		}
	}

	/**
	 * Termine nach Wiederherstellung neu berechnen.
	 *
	 * @param int $post_id Beitrag.
	 */
	public static function resync( int $post_id ): void {
		if ( self::TYPE === get_post_type( $post_id ) ) {
			Occurrences::sync( $post_id );
		}
	}

	/**
	 * Öffentliche Parameter (ICS-Download, Kalendermonat, vergangene Termine).
	 *
	 * @param string[] $vars Variablen.
	 * @return string[]
	 */
	public static function query_vars( array $vars ): array {
		return array_merge( $vars, array( 'wm-ics', 'wm-month', 'wm-past' ) );
	}

	/**
	 * Link zur Kalenderdatei eines Termins.
	 *
	 * @param int    $post_id Veranstaltung.
	 * @param string $date    Lokales Datum (leer = nächster Termin).
	 */
	public static function ics_url( int $post_id, string $date = '' ): string {
		$args = array( 'wm-ics' => '1' );
		if ( '' !== $date ) {
			$args['wm-ics'] = $date;
		}
		return add_query_arg( $args, (string) get_permalink( $post_id ) );
	}

	/**
	 * Darf die Kalenderdatei dieses Termins ausgeliefert werden? Nur für veröffentlichte oder für
	 * die Person lesbare Termine, nie für passwortgeschützte ohne eingegebenes Passwort – sonst
	 * stünden Inhalt und Ort darin (Sicherheitsaudit Phase 8-2).
	 *
	 * @param \WP_Post $post Termin.
	 */
	public static function ics_allowed( \WP_Post $post ): bool {
		if ( self::TYPE !== $post->post_type || ( 'publish' !== $post->post_status && ! current_user_can( 'read_post', $post->ID ) ) ) {
			return false;
		}
		return ! post_password_required( $post );
	}

	/**
	 * Kalenderdatei ausliefern (nur veröffentlichte oder für die Person lesbare Termine).
	 */
	public static function serve_ics(): void {
		$value = (string) get_query_var( 'wm-ics' );
		if ( '' === $value || ! is_singular( self::TYPE ) ) {
			return;
		}
		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post || ! self::ics_allowed( $post ) ) {
			return;
		}
		$occ = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? Occurrences::on( $post->ID, $value ) : Occurrences::next( $post->ID );
		if ( null === $occ ) {
			return;
		}
		nocache_headers();
		header( 'Content-Type: text/calendar; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $post->post_name . '-' . $occ['date'] ) . '.ics"' );
		header( 'X-Robots-Tag: noindex' );
		echo Ics::build( $post, $occ ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text/calendar, Werte maskiert.
		exit;
	}

	/**
	 * Archiv: kommende Veranstaltungen nach nächstem Termin, mit `?wm-past=1` vergangene.
	 *
	 * @param \WP_Query $query Abfrage.
	 */
	public static function archive_order( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_post_type_archive( self::TYPE ) || $query->is_tax( self::CATEGORY ) ) ) {
			return;
		}
		$ids = Occurrences::event_ids( $query->get( 'wm-past' ) ? 'past' : 'upcoming' );
		$query->set( 'post__in', $ids ? $ids : array( 0 ) );
		$query->set( 'orderby', 'post__in' );
	}

	/**
	 * Zeitraum eines Termins in der Sprache der Webseite („Samstag, 14. März 2026, 19:00–21:00 Uhr“).
	 *
	 * @param int                                        $post_id    Veranstaltung.
	 * @param array{start:string,end:string,date:string} $occurrence Termin (UTC).
	 * @return array{date:string,time:string,datetime:string}
	 */
	public static function when( int $post_id, array $occurrence ): array {
		$utc   = new DateTimeZone( 'UTC' );
		$data  = Occurrences::event_data( $post_id );
		$tz    = Recurrence::timezone( $data['timezone'] );
		$start = ( new DateTimeImmutable( $occurrence['start'], $utc ) )->setTimezone( $tz );
		$end   = ( new DateTimeImmutable( $occurrence['end'], $utc ) )->setTimezone( $tz );
		$fmt   = (string) get_option( 'date_format', 'F j, Y' );
		$tfmt  = (string) get_option( 'time_format', 'H:i' );
		$day   = static fn( DateTimeImmutable $d ): string => wp_date( 'l', $d->getTimestamp(), $tz ) . ', ' . wp_date( $fmt, $d->getTimestamp(), $tz );
		if ( $data['all_day'] ) {
			$last = $end->modify( '-1 day' );
			$date = $last->format( 'Y-m-d' ) === $start->format( 'Y-m-d' ) ? $day( $start ) : $day( $start ) . ' – ' . $day( $last );
			return array(
				'date'     => $date,
				'time'     => __( 'All day', 'wir-mittendrin-core' ),
				'datetime' => $start->format( 'Y-m-d' ),
			);
		}
		$same = $end->format( 'Y-m-d' ) === $start->format( 'Y-m-d' );
		$time = wp_date( $tfmt, $start->getTimestamp(), $tz ) . '–' . wp_date( $tfmt, $end->getTimestamp(), $tz );
		if ( ! $same ) {
			$time = wp_date( $tfmt, $start->getTimestamp(), $tz ) . ' – ' . $day( $end ) . ', ' . wp_date( $tfmt, $end->getTimestamp(), $tz );
		}
		if ( $tz->getName() !== wp_timezone()->getName() ) {
			$time .= ' (' . $start->format( 'T' ) . ')';
		}
		// Format, damit Übersetzungen ergänzen können (Deutsch: „… Uhr“) – nur beim
		// 24-Stunden-Format; bei „am/pm“ ergäbe das „3:00 p.m. Uhr“.
		/* translators: %s: Uhrzeit(en), z. B. „19:00–21:00“. */
		$format = _x( '%s', 'event time, e.g. 19:00–21:00 (German adds “Uhr”)', 'wir-mittendrin-core' ); // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
		if ( preg_match( '/(?<!\\\\)[aA]/', $tfmt ) ) {
			$format = '%s';
		}
		return array(
			'date'     => $day( $start ),
			'time'     => sprintf( $format, $time ),
			'datetime' => $start->format( 'c' ),
		);
	}

	/**
	 * Angaben für Suchmaschinen (schema.org Event), nur ohne erkanntes SEO-Plugin (ADR-014).
	 */
	public static function json_ld(): void {
		if ( ! is_singular( self::TYPE ) || ! \WirMittendrin\Core\Modules\Seo\Seo::active() ) {
			return;
		}
		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post ) {
			return;
		}
		$occ = Occurrences::next( $post->ID );
		if ( null === $occ ) {
			return;
		}
		$utc    = new DateTimeZone( 'UTC' );
		$tz     = Recurrence::timezone( (string) get_post_meta( $post->ID, 'wm_timezone', true ) );
		$status = array(
			'cancelled' => 'EventCancelled',
			'postponed' => 'EventPostponed',
		);
		$data   = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Event',
			'name'        => get_the_title( $post ),
			'startDate'   => ( new DateTimeImmutable( $occ['start'], $utc ) )->setTimezone( $tz )->format( 'c' ),
			'endDate'     => ( new DateTimeImmutable( $occ['end'], $utc ) )->setTimezone( $tz )->format( 'c' ),
			'eventStatus' => 'https://schema.org/' . ( $status[ (string) get_post_meta( $post->ID, 'wm_status', true ) ] ?? 'EventScheduled' ),
			'url'         => get_permalink( $post ),
		);
		$venue  = (string) get_post_meta( $post->ID, 'wm_venue_name', true );
		$addr   = (string) get_post_meta( $post->ID, 'wm_venue_address', true );
		if ( '' !== $venue || '' !== $addr ) {
			$data['location'] = array(
				'@type'   => 'Place',
				'name'    => '' !== $venue ? $venue : $addr,
				'address' => $addr,
			);
		}
		if ( has_post_thumbnail( $post ) ) {
			$data['image'] = (string) get_the_post_thumbnail_url( $post, 'large' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
	}

	/**
	 * Anmeldelösungen anderer Plugins (A20.30): Filter `wir_mittendrin_event_registration_providers`
	 * liefert Einträge `[ 'id' => …, 'label' => …, 'render' => callable( int $post_id ): string ]`.
	 *
	 * @param int $post_id Veranstaltung.
	 */
	public static function registration_html( int $post_id ): string {
		/**
		 * Anmeldelösungen anderer Plugins (A20.30).
		 *
		 * @param array<int,array{id:string,label:string,render:callable}> $providers Einträge, `render` erhält die ID der Veranstaltung.
		 * @param int                                                       $post_id   Veranstaltung.
		 */
		$providers = (array) apply_filters( 'wir_mittendrin_event_registration_providers', array(), $post_id );
		$out       = '';
		foreach ( $providers as $provider ) {
			if ( is_array( $provider ) && isset( $provider['render'] ) && is_callable( $provider['render'] ) ) {
				$out .= (string) call_user_func( $provider['render'], $post_id );
			}
		}
		return $out;
	}
}
