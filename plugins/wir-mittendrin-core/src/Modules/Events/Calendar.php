<?php
/**
 * Block „Veranstaltungskalender“ (`wir-mittendrin/event-calendar`, A20.19, Freigabe 12).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Events;

use DateTimeImmutable;
use DateTimeZone;

defined( 'ABSPATH' ) || exit;

/**
 * Monatsansicht, serverseitig gerendert und ohne JavaScript bedienbar: Tabelle mit Beschriftung,
 * Vor-/Zurück-Links über `?wm-month=JJJJ-MM` (jede Seite für sich cachebar). Unter 600 px
 * zeigt das Stylesheet nur die Tage mit Terminen als Liste.
 */
final class Calendar {

	/**
	 * Gewählter Monat (erster Tag, Zeitzone der Webseite).
	 */
	public static function month(): DateTimeImmutable {
		$tz = wp_timezone();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- öffentlicher, lesender Parameter.
		$raw = isset( $_GET['wm-month'] ) && is_string( $_GET['wm-month'] ) ? sanitize_text_field( wp_unslash( $_GET['wm-month'] ) ) : '';
		if ( preg_match( '/^(\d{4})-(\d{2})$/', $raw, $m ) && (int) $m[2] >= 1 && (int) $m[2] <= 12 && (int) $m[1] >= 1970 && (int) $m[1] <= 2100 ) {
			return new DateTimeImmutable( sprintf( '%04d-%02d-01', (int) $m[1], (int) $m[2] ), $tz );
		}
		return ( new DateTimeImmutable( 'now', $tz ) )->modify( 'first day of this month' )->setTime( 0, 0 );
	}

	/**
	 * Block ausgeben.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 */
	public static function render( array $attributes ): string {
		$tz    = wp_timezone();
		$utc   = new DateTimeZone( 'UTC' );
		$first = self::month();
		$next  = $first->modify( '+1 month' );
		$term  = null;
		if ( ! empty( $attributes['category'] ) ) {
			$t    = get_term_by( 'slug', (string) $attributes['category'], Module::CATEGORY );
			$term = $t instanceof \WP_Term ? $t->term_id : null;
		}
		$rows = Occurrences::between( $first->setTimezone( $utc )->format( 'Y-m-d H:i:s' ), $next->setTimezone( $utc )->format( 'Y-m-d H:i:s' ), $term );
		$days = array();
		foreach ( $rows as $row ) {
			$s = ( new DateTimeImmutable( $row['start'], $utc ) )->setTimezone( $tz );
			$e = ( new DateTimeImmutable( $row['end'], $utc ) )->setTimezone( $tz )->modify( '-1 second' );
			// Mehrtägige Termine erscheinen an jedem Tag des Monats.
			for ( $d = $s->setTime( 0, 0 ); $d <= $e && $d < $next; $d = $d->modify( '+1 day' ) ) {
				if ( $d >= $first ) {
					$days[ $d->format( 'Y-m-d' ) ][] = $row + array( 'first' => $d->format( 'Y-m-d' ) === $s->format( 'Y-m-d' ) );
				}
			}
		}
		$title   = wp_date( 'F Y', $first->getTimestamp(), $tz );
		$id      = wp_unique_id( 'wm-calendar-' );
		$heading = (int) ( $attributes['headingLevel'] ?? 2 );
		$heading = $heading >= 2 && $heading <= 4 ? $heading : 2;
		$base    = remove_query_arg( 'wm-month' );
		$prev    = $first->modify( '-1 month' );
		$nav     = '<nav class="wm-calendar__nav" aria-label="' . esc_attr__( 'Change month', 'wir-mittendrin-core' ) . '">'
			/* translators: %s: Monat und Jahr. */
			. '<a rel="nofollow" href="' . esc_url( add_query_arg( 'wm-month', $prev->format( 'Y-m' ), $base ) ) . '" aria-label="' . esc_attr( sprintf( __( 'Previous month: %s', 'wir-mittendrin-core' ), wp_date( 'F Y', $prev->getTimestamp(), $tz ) ) ) . '">← ' . esc_html( wp_date( 'F', $prev->getTimestamp(), $tz ) ) . '</a>'
			. '<a rel="nofollow" href="' . esc_url( $base ) . '">' . esc_html__( 'Today', 'wir-mittendrin-core' ) . '</a>'
			/* translators: %s: Monat und Jahr. */
			. '<a rel="nofollow" href="' . esc_url( add_query_arg( 'wm-month', $next->format( 'Y-m' ), $base ) ) . '" aria-label="' . esc_attr( sprintf( __( 'Next month: %s', 'wir-mittendrin-core' ), wp_date( 'F Y', $next->getTimestamp(), $tz ) ) ) . '">' . esc_html( wp_date( 'F', $next->getTimestamp(), $tz ) ) . ' →</a>'
			. '</nav>';

		$start_of_week = (int) get_option( 'start_of_week', 1 );
		global $wp_locale;
		$head = '';
		for ( $i = 0; $i < 7; $i++ ) {
			$wd    = ( $start_of_week + $i ) % 7;
			$head .= '<th scope="col"><abbr title="' . esc_attr( $wp_locale->get_weekday( $wd ) ) . '">' . esc_html( $wp_locale->get_weekday_abbrev( $wp_locale->get_weekday( $wd ) ) ) . '</abbr></th>';
		}
		$offset = ( (int) $first->format( 'w' ) - $start_of_week + 7 ) % 7;
		$cells  = array_fill( 0, $offset, '<td class="wm-calendar__pad" aria-hidden="true"></td>' );
		$today  = ( new DateTimeImmutable( 'now', $tz ) )->format( 'Y-m-d' );
		for ( $d = $first; $d < $next; $d = $d->modify( '+1 day' ) ) {
			$key   = $d->format( 'Y-m-d' );
			$items = $days[ $key ] ?? array();
			$class = 'wm-calendar__day' . ( $items ? ' has-events' : '' ) . ( $key === $today ? ' is-today' : '' );
			$label = wp_date( 'l, ' . (string) get_option( 'date_format' ), $d->getTimestamp(), $tz );
			$cell  = '<td class="' . esc_attr( $class ) . '"' . ( $key === $today ? ' aria-current="date"' : '' ) . '>'
				. '<span class="wm-calendar__date"><span aria-hidden="true">' . esc_html( $d->format( 'j' ) ) . '</span><span class="screen-reader-text">' . esc_html( $label ) . '</span></span>';
			if ( $items ) {
				$cell .= '<ul class="wm-calendar__events">';
				foreach ( $items as $item ) {
					$status = (string) get_post_meta( $item['event_id'], 'wm_status', true );
					$badge  = in_array( $status, array( 'cancelled', 'postponed' ), true ) ? ' <span class="wm-badge wm-badge--' . esc_attr( $status ) . '">' . esc_html( Module::status_labels()[ $status ] ) . '</span>' : '';
					$time   = $item['first'] && ! get_post_meta( $item['event_id'], 'wm_all_day', true ) ? '<span class="wm-calendar__time">' . esc_html( wp_date( (string) get_option( 'time_format' ), strtotime( $item['start'] . ' UTC' ), $tz ) ) . '</span> ' : '';
					$cell  .= '<li>' . $time . '<a href="' . esc_url( (string) get_permalink( $item['event_id'] ) ) . '" aria-describedby="' . esc_attr( $id ) . '-' . esc_attr( $key ) . '">' . esc_html( get_the_title( $item['event_id'] ) ) . '</a>' . $badge . '</li>';
				}
				$cell .= '</ul><span hidden id="' . esc_attr( $id . '-' . $key ) . '">' . esc_html( $label ) . '</span>';
			}
			$cells[] = $cell . '</td>';
		}
		$missing = ( 7 - count( $cells ) % 7 ) % 7;
		for ( $i = 0; $i < $missing; $i++ ) {
			$cells[] = '<td class="wm-calendar__pad" aria-hidden="true"></td>';
		}
		$body = '';
		foreach ( array_chunk( $cells, 7 ) as $week ) {
			$body .= '<tr>' . implode( '', $week ) . '</tr>';
		}
		$empty   = $rows ? '' : '<p class="wm-calendar__empty">' . esc_html__( 'No events this month.', 'wir-mittendrin-core' ) . '</p>';
		$wrapper = get_block_wrapper_attributes( array( 'class' => 'wm-calendar' ) );
		return '<div ' . $wrapper . '>'
			. '<div class="wm-calendar__header"><h' . $heading . ' class="wm-calendar__title" id="' . esc_attr( $id ) . '">' . esc_html( $title ) . '</h' . $heading . '>' . $nav . '</div>'
			. '<div class="wm-calendar__scroll"><table class="wm-calendar__table" aria-labelledby="' . esc_attr( $id ) . '"><thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>'
			. $empty . '</div>';
	}
}
