<?php
/**
 * Kalenderdatei (ICS, RFC 5545) für einzelne Termine (A20.27, A20.28).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Events;

use DateTimeImmutable;
use DateTimeZone;

defined( 'ABSPATH' ) || exit;

/**
 * Ein Termin als VEVENT mit TZID und passender VTIMEZONE (Übergänge aus der PHP-Zeitzonen-
 * datenbank); ganztägige Termine als DATE. Texte werden nach RFC 5545 maskiert und gefaltet.
 */
final class Ics {

	/**
	 * Kalenderdatei erzeugen.
	 *
	 * @param \WP_Post                                  $post       Veranstaltung.
	 * @param array{start:string,end:string,date:string} $occurrence Termin (UTC).
	 * @param DateTimeImmutable|null                    $stamp      DTSTAMP (Tests).
	 */
	public static function build( \WP_Post $post, array $occurrence, ?DateTimeImmutable $stamp = null ): string {
		$utc     = new DateTimeZone( 'UTC' );
		$data    = Occurrences::event_data( $post->ID );
		$tz      = Recurrence::timezone( $data['timezone'] );
		$start   = new DateTimeImmutable( $occurrence['start'], $utc );
		$end     = new DateTimeImmutable( $occurrence['end'], $utc );
		$stamp   = $stamp ?? new DateTimeImmutable( 'now', $utc );
		$host    = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$lines   = array(
			'BEGIN:VCALENDAR',
			'VERSION:2.0',
			'PRODID:-//Wir-mittendrin//Wir-mittendrin Core//DE',
			'CALSCALE:GREGORIAN',
			'METHOD:PUBLISH',
		);
		$tzid = $tz->getName();
		$zone = ! $data['all_day'] && preg_match( '#^[A-Za-z_]+/[A-Za-z_/-]+$#', $tzid );
		if ( $zone ) {
			$lines = array_merge( $lines, self::vtimezone( $tz, $start ) );
		}
		$lines[] = 'BEGIN:VEVENT';
		$lines[] = 'UID:' . 'event-' . $post->ID . '-' . $occurrence['date'] . '@' . ( '' !== $host ? $host : 'localhost' );
		$lines[] = 'DTSTAMP:' . $stamp->setTimezone( $utc )->format( 'Ymd\THis\Z' );
		if ( $data['all_day'] ) {
			$lines[] = 'DTSTART;VALUE=DATE:' . $start->setTimezone( $tz )->format( 'Ymd' );
			$lines[] = 'DTEND;VALUE=DATE:' . $end->setTimezone( $tz )->format( 'Ymd' );
		} elseif ( $zone ) {
			$lines[] = 'DTSTART;TZID=' . $tzid . ':' . $start->setTimezone( $tz )->format( 'Ymd\THis' );
			$lines[] = 'DTEND;TZID=' . $tzid . ':' . $end->setTimezone( $tz )->format( 'Ymd\THis' );
		} else {
			$lines[] = 'DTSTART:' . $start->format( 'Ymd\THis\Z' );
			$lines[] = 'DTEND:' . $end->format( 'Ymd\THis\Z' );
		}
		$lines[] = 'SUMMARY:' . self::text( get_the_title( $post ) );
		$summary = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 60, '…' );
		if ( '' !== trim( $summary ) ) {
			$lines[] = 'DESCRIPTION:' . self::text( html_entity_decode( $summary, ENT_QUOTES, 'UTF-8' ) );
		}
		$where = trim( implode( ', ', array_filter( array( (string) get_post_meta( $post->ID, 'wm_venue_name', true ), str_replace( array( "\r\n", "\n" ), ', ', (string) get_post_meta( $post->ID, 'wm_venue_address', true ) ) ) ) ) );
		if ( '' !== $where ) {
			$lines[] = 'LOCATION:' . self::text( $where );
		}
		$lines[] = 'URL:' . get_permalink( $post );
		$status  = (string) get_post_meta( $post->ID, 'wm_status', true );
		$lines[] = 'STATUS:' . ( 'cancelled' === $status ? 'CANCELLED' : 'CONFIRMED' );
		$lines[] = 'END:VEVENT';
		$lines[] = 'END:VCALENDAR';
		return implode( "\r\n", array_map( array( self::class, 'fold' ), $lines ) ) . "\r\n";
	}

	/**
	 * VTIMEZONE mit den Übergängen rund um den Termin.
	 *
	 * @param DateTimeZone      $tz    Zeitzone.
	 * @param DateTimeImmutable $start Beginn.
	 * @return list<string>
	 */
	public static function vtimezone( DateTimeZone $tz, DateTimeImmutable $start ): array {
		$year  = (int) $start->setTimezone( $tz )->format( 'Y' );
		$from  = ( new DateTimeImmutable( ( $year - 1 ) . '-01-01', new DateTimeZone( 'UTC' ) ) )->getTimestamp();
		$to    = ( new DateTimeImmutable( ( $year + 1 ) . '-12-31', new DateTimeZone( 'UTC' ) ) )->getTimestamp();
		$trans = $tz->getTransitions( $from, $to );
		$out   = array( 'BEGIN:VTIMEZONE', 'TZID:' . $tz->getName() );
		$prev  = $trans ? (int) $trans[0]['offset'] : 0;
		$parts = 0;
		foreach ( array_slice( (array) $trans, 1 ) as $t ) {
			$offset = (int) $t['offset'];
			$kind   = $t['isdst'] ? 'DAYLIGHT' : 'STANDARD';
			$local  = ( new DateTimeImmutable( '@' . $t['ts'] ) )->modify( ( $prev >= 0 ? '+' : '' ) . $prev . ' seconds' );
			$out[]  = 'BEGIN:' . $kind;
			$out[]  = 'DTSTART:' . $local->format( 'Ymd\THis' );
			$out[]  = 'TZOFFSETFROM:' . self::offset( $prev );
			$out[]  = 'TZOFFSETTO:' . self::offset( $offset );
			$out[]  = 'TZNAME:' . $t['abbr'];
			$out[]  = 'END:' . $kind;
			$prev   = $offset;
			++$parts;
		}
		if ( 0 === $parts ) {
			// Zeitzone ohne Umstellung: ein einziger STANDARD-Abschnitt.
			$out = array_merge( $out, array( 'BEGIN:STANDARD', 'DTSTART:19700101T000000', 'TZOFFSETFROM:' . self::offset( $prev ), 'TZOFFSETTO:' . self::offset( $prev ), 'END:STANDARD' ) );
		}
		$out[] = 'END:VTIMEZONE';
		return $out;
	}

	/**
	 * Versatz als ±HHMM.
	 *
	 * @param int $seconds Sekunden.
	 */
	private static function offset( int $seconds ): string {
		$sign = $seconds < 0 ? '-' : '+';
		$abs  = abs( $seconds );
		return sprintf( '%s%02d%02d', $sign, intdiv( $abs, 3600 ), intdiv( $abs % 3600, 60 ) );
	}

	/**
	 * Text maskieren (RFC 5545 3.3.11).
	 *
	 * @param string $text Text.
	 */
	public static function text( string $text ): string {
		$text = str_replace( array( '\\', ';', ',' ), array( '\\\\', '\;', '\\,' ), $text );
		return str_replace( array( "\r\n", "\r", "\n" ), '\\n', $text );
	}

	/**
	 * Zeile nach 75 Oktetten falten, ohne UTF-8-Zeichen zu zerteilen.
	 *
	 * @param string $line Zeile.
	 */
	public static function fold( string $line ): string {
		if ( strlen( $line ) <= 75 ) {
			return $line;
		}
		$out   = '';
		$len   = 0;
		$limit = 75;
		foreach ( (array) preg_split( '//u', $line, -1, PREG_SPLIT_NO_EMPTY ) as $char ) {
			$bytes = strlen( (string) $char );
			if ( $len + $bytes > $limit && $len > 0 ) {
				// Folgezeilen beginnen mit einem Leerzeichen: höchstens 74 Oktette Inhalt.
				$out  .= "\r\n ";
				$len   = 0;
				$limit = 74;
			}
			$out .= $char;
			$len += $bytes;
		}
		return $out;
	}
}
