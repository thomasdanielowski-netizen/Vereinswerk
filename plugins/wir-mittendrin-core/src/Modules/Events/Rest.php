<?php
/**
 * REST-Endpunkte für die Bearbeitung von Terminserien (A20.29).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Events;

defined( 'ABSPATH' ) || exit;

/**
 * `GET  /wir-mittendrin/v1/events/{id}/occurrences` – kommende Termine mit Klartext
 * `POST /wir-mittendrin/v1/events/{id}/skip`        – einen Termin ausfallen lassen (Ausnahmedatum)
 * `POST /wir-mittendrin/v1/events/{id}/detach`      – einen Termin als eigene Veranstaltung ablösen
 * Alle nur mit dem Recht, die Veranstaltung zu bearbeiten.
 */
final class Rest {

	/**
	 * Routen.
	 */
	public static function routes(): void {
		$id   = array(
			'id' => array(
				'type'     => 'integer',
				'required' => true,
			),
		);
		$date = $id + array(
			'date' => array(
				'type'     => 'string',
				'required' => true,
				'pattern'  => '^\d{4}-\d{2}-\d{2}$',
			),
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/events/(?P<id>\d+)/occurrences',
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'occurrences' ),
				'permission_callback' => array( self::class, 'can_edit' ),
				'args'                => $id,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/events/(?P<id>\d+)/skip',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'skip' ),
				'permission_callback' => array( self::class, 'can_edit' ),
				'args'                => $date,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/events/(?P<id>\d+)/detach',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'detach' ),
				'permission_callback' => static fn( \WP_REST_Request $r ): bool => self::can_edit( $r ) && current_user_can( 'edit_vw_events' ), // phpcs:ignore WordPress.WP.Capabilities.Unknown -- Recht des Inhaltstyps (Modules\Capabilities).
				'args'                => $date,
			)
		);
	}

	/**
	 * Darf die Veranstaltung bearbeitet werden?
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function can_edit( \WP_REST_Request $request ): bool {
		$id = (int) $request['id'];
		return Module::TYPE === get_post_type( $id ) && current_user_can( 'edit_post', $id );
	}

	/**
	 * Kommende Termine.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function occurrences( \WP_REST_Request $request ): \WP_REST_Response {
		$id    = (int) $request['id'];
		$items = array();
		foreach ( Occurrences::upcoming_for( $id, 12 ) as $occ ) {
			$when    = Module::when( $id, $occ );
			$items[] = array(
				'date'  => $occ['date'],
				'label' => $when['date'] . ', ' . $when['time'],
			);
		}
		$data = Occurrences::event_data( $id );
		$rule = Recurrence::normalize( $data['rule'] );
		$kids = get_posts(
			array(
				'post_type'      => Module::TYPE,
				'post_status'    => 'any',
				'posts_per_page' => 50,
				'meta_key'       => 'wm_series', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Bearbeitung, selten.
				'meta_value'     => (string) $id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Bearbeitung, selten.
			)
		);
		return new \WP_REST_Response(
			array(
				'rule'     => Recurrence::describe( $rule, $data['start'] ),
				'items'    => $items,
				'exdates'  => $rule['exdates'],
				'detached' => array_map(
					static fn( \WP_Post $p ): array => array(
						'id'    => $p->ID,
						'title' => get_the_title( $p ),
						'date'  => (string) get_post_meta( $p->ID, 'wm_series_date', true ),
						'edit'  => (string) get_edit_post_link( $p->ID, 'raw' ),
					),
					$kids
				),
				'series'   => (int) get_post_meta( $id, 'wm_series', true ),
			)
		);
	}

	/**
	 * Termin ausfallen lassen.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function skip( \WP_REST_Request $request ): \WP_REST_Response {
		$id = (int) $request['id'];
		self::add_exdate( $id, (string) $request['date'] );
		return self::occurrences( $request );
	}

	/**
	 * Ausnahmedatum ergänzen.
	 *
	 * @param int    $id   Veranstaltung.
	 * @param string $date Datum.
	 */
	private static function add_exdate( int $id, string $date ): void {
		$rule              = Recurrence::normalize( get_post_meta( $id, 'wm_recurrence', true ) );
		$rule['exdates'][] = $date;
		update_post_meta( $id, 'wm_recurrence', Recurrence::normalize( $rule ) );
		Occurrences::sync( $id );
	}

	/**
	 * Termin ablösen: neue Veranstaltung (Entwurf) mit Inhalten und Angaben der Serie, Verweis
	 * auf die Serie; in der Serie wird das Datum zur Ausnahme.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function detach( \WP_REST_Request $request ): \WP_REST_Response|\WP_Error {
		$id   = (int) $request['id'];
		$date = (string) $request['date'];
		if ( null === Occurrences::on( $id, $date ) ) {
			return new \WP_Error( 'wm_no_occurrence', __( 'There is no date on this day.', 'wir-mittendrin-core' ), array( 'status' => 404 ) );
		}
		$post = get_post( $id );
		$new  = wp_insert_post(
			// wp_insert_post() erwartet maskierte Daten; ohne wp_slash() gingen Backslashes im
			// Inhalt verloren (Sicherheitsaudit Phase 8-2, Datenintegrität).
			wp_slash(
				array(
					'post_type'    => Module::TYPE,
					'post_status'  => 'draft',
					'post_title'   => $post->post_title,
					'post_content' => $post->post_content,
					'post_excerpt' => $post->post_excerpt,
				)
			),
			true
		);
		if ( is_wp_error( $new ) ) {
			return $new;
		}
		foreach ( get_post_meta( $id ) as $key => $values ) {
			if ( str_starts_with( (string) $key, 'wm_' ) && ! in_array( $key, array( 'wm_recurrence', 'wm_series', 'wm_series_date' ), true ) ) {
				update_post_meta( $new, $key, maybe_unserialize( $values[0] ) );
			}
		}
		$start = (string) get_post_meta( $id, 'wm_start', true );
		$end   = (string) get_post_meta( $id, 'wm_end', true );
		$span  = '' !== $end && strlen( $start ) >= 10 ? (int) ( ( strtotime( substr( $end, 0, 10 ) ) - strtotime( substr( $start, 0, 10 ) ) ) / DAY_IN_SECONDS ) : 0;
		update_post_meta( $new, 'wm_start', $date . substr( $start, 10 ) );
		if ( '' !== $end ) {
			update_post_meta( $new, 'wm_end', gmdate( 'Y-m-d', strtotime( $date ) + $span * DAY_IN_SECONDS ) . substr( $end, 10 ) );
		}
		update_post_meta( $new, 'wm_series', $id );
		update_post_meta( $new, 'wm_series_date', $date );
		$thumb = get_post_thumbnail_id( $id );
		if ( $thumb ) {
			set_post_thumbnail( $new, $thumb );
		}
		$terms = wp_get_object_terms( $id, Module::CATEGORY, array( 'fields' => 'ids' ) );
		if ( is_array( $terms ) ) {
			wp_set_object_terms( $new, $terms, Module::CATEGORY );
		}
		self::add_exdate( $id, $date );
		Occurrences::sync( (int) $new );
		return new \WP_REST_Response(
			array(
				'id'   => (int) $new,
				'edit' => (string) get_edit_post_link( (int) $new, 'raw' ),
			),
			201
		);
	}
}
