<?php
/**
 * Wiederholungsregeln für Veranstaltungen (ADR-007, A20.18, A20.28, A20.29).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Events;

use DateInterval;
use DateTimeImmutable;
use DateTimeZone;

defined( 'ABSPATH' ) || exit;

/**
 * Teilmenge von RRULE (RFC 5545): täglich, wöchentlich an Wochentagen, monatlich am selben Tag
 * oder am n-ten bzw. letzten Wochentag, jährlich; Intervall; Ende nach Datum oder Anzahl;
 * Ausnahmedaten.
 *
 * Gerechnet wird in **lokaler Zeit der Veranstaltung** (IANA-Zeitzone): Ein Termin um 19 Uhr
 * bleibt über die Zeitumstellung 19 Uhr. Eine Uhrzeit, die es am Umstellungstag nicht gibt
 * (z. B. 02:30 Ende März), verschiebt PHP auf die nächste gültige Zeit (03:30); eine Uhrzeit,
 * die es Ende Oktober zweimal gibt, gilt als Winterzeit. Erst danach wird nach UTC umgerechnet.
 */
final class Recurrence {

	public const MAX_INSTANCES = 500;
	public const MAX_OUTPUT    = 1500;
	public const DAYS          = array( 'MO', 'TU', 'WE', 'TH', 'FR', 'SA', 'SU' );

	/**
	 * Regel vereinheitlichen.
	 *
	 * @param mixed $rule Regel.
	 * @return array{freq:string,interval:int,byday:list<string>,monthly:string,end:string,until:string,count:int,exdates:list<string>}
	 */
	public static function normalize( $rule ): array {
		$rule  = is_array( $rule ) ? $rule : array();
		$freq  = in_array( $rule['freq'] ?? '', array( 'daily', 'weekly', 'monthly', 'yearly' ), true ) ? $rule['freq'] : 'none';
		$byday = array_values( array_intersect( self::DAYS, array_map( 'strval', (array) ( $rule['byday'] ?? array() ) ) ) );
		$end   = in_array( $rule['end'] ?? '', array( 'until', 'count' ), true ) ? $rule['end'] : 'never';
		$ex    = array();
		foreach ( (array) ( $rule['exdates'] ?? array() ) as $d ) {
			if ( is_string( $d ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ) {
				$ex[] = $d;
			}
		}
		$ex = array_values( array_unique( $ex ) );
		sort( $ex );
		$until = is_string( $rule['until'] ?? null ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $rule['until'] ) ? $rule['until'] : '';
		return array(
			'freq'     => $freq,
			'interval' => max( 1, min( 99, (int) ( $rule['interval'] ?? 1 ) ) ),
			'byday'    => $byday,
			'monthly'  => in_array( $rule['monthly'] ?? '', array( 'weekday', 'last' ), true ) ? $rule['monthly'] : 'day',
			'end'      => 'until' === $end && '' === $until ? 'never' : $end,
			'until'    => $until,
			'count'    => max( 0, min( self::MAX_INSTANCES, (int) ( $rule['count'] ?? 0 ) ) ),
			'exdates'  => $ex,
		);
	}

	/**
	 * Zeitzone (leer = Zeitzone der Webseite).
	 *
	 * @param string $name IANA-Name.
	 */
	public static function timezone( string $name ): DateTimeZone {
		if ( '' !== $name ) {
			try {
				return new DateTimeZone( $name );
			} catch ( \Exception $e ) {
				unset( $e );
			}
		}
		return function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
	}

	/**
	 * Beginn und Ende einer Veranstaltung als lokale Zeitpunkte.
	 *
	 * @param array<string,mixed> $event start, end, all_day, timezone.
	 * @return array{0:DateTimeImmutable,1:DateTimeImmutable}|null
	 */
	public static function bounds( array $event ): ?array {
		$tz      = self::timezone( (string) ( $event['timezone'] ?? '' ) );
		$all_day = ! empty( $event['all_day'] );
		$start   = self::parse( (string) ( $event['start'] ?? '' ), $tz, $all_day );
		if ( null === $start ) {
			return null;
		}
		$end = self::parse( (string) ( $event['end'] ?? '' ), $tz, $all_day );
		if ( $all_day ) {
			$end = ( null === $end || $end < $start ) ? $start : $end;
			$end = $end->modify( '+1 day' );
		} elseif ( null === $end || $end <= $start ) {
			$end = $start->add( new DateInterval( 'PT2H' ) );
		}
		return array( $start, $end );
	}

	/**
	 * Lokales Datum (mit Uhrzeit) lesen.
	 *
	 * @param string       $value   `Y-m-d` oder `Y-m-d\TH:i`.
	 * @param DateTimeZone $tz      Zeitzone.
	 * @param bool         $all_day Ganztägig (Uhrzeit wird ignoriert).
	 */
	public static function parse( string $value, DateTimeZone $tz, bool $all_day ): ?DateTimeImmutable {
		if ( ! preg_match( '/^(\d{4}-\d{2}-\d{2})(?:[T ](\d{2}:\d{2}))?/', trim( $value ), $m ) ) {
			return null;
		}
		$time = $all_day || empty( $m[2] ) ? '00:00' : $m[2];
		$date = DateTimeImmutable::createFromFormat( '!Y-m-d H:i', $m[1] . ' ' . $time, $tz );
		return $date ? $date : null;
	}

	/**
	 * Termine einer Veranstaltung im Zeitfenster.
	 *
	 * @param array<string,mixed> $event        start, end, all_day, timezone, rule.
	 * @param DateTimeImmutable   $window_start Fensterbeginn.
	 * @param DateTimeImmutable   $window_end   Fensterende.
	 * @return list<array{date:string,start:DateTimeImmutable,end:DateTimeImmutable}>
	 */
	public static function instances( array $event, DateTimeImmutable $window_start, DateTimeImmutable $window_end ): array {
		$bounds = self::bounds( $event );
		if ( null === $bounds ) {
			return array();
		}
		[ $start, $end ] = $bounds;
		$tz              = $start->getTimezone();
		$all_day         = ! empty( $event['all_day'] );
		$rule            = self::normalize( $event['rule'] ?? array() );
		$span            = (int) $start->setTime( 0, 0 )->diff( $end->setTime( 0, 0 ) )->format( '%r%a' );
		$s_time          = $start->format( 'H:i' );
		$e_time          = $end->format( 'H:i' );
		$out             = array();
		foreach ( self::dates( $rule, $start, $window_end->setTimezone( $tz ), $window_start->setTimezone( $tz ) ) as $date ) {
			if ( in_array( $date, $rule['exdates'], true ) ) {
				continue;
			}
			$day = DateTimeImmutable::createFromFormat( '!Y-m-d', $date, $tz );
			if ( ! $day ) {
				continue;
			}
			if ( $all_day ) {
				$s = $day;
				$e = $day->modify( '+' . max( 1, $span ) . ' days' );
			} else {
				$s = self::at( $day, $s_time );
				$e = self::at( $day->modify( '+' . $span . ' days' ), $e_time );
				if ( $e <= $s ) {
					$e = $s->add( new DateInterval( 'PT1H' ) );
				}
			}
			if ( $e > $window_start && $s < $window_end ) {
				$out[] = array(
					'date'  => $date,
					'start' => $s,
					'end'   => $e,
				);
			}
		}//end foreach
		return $out;
	}

	/**
	 * Lokale Uhrzeit an einem Tag (PHP verschiebt nicht existierende Zeiten nach vorn).
	 *
	 * @param DateTimeImmutable $day  Tag (00:00).
	 * @param string            $time H:i.
	 */
	private static function at( DateTimeImmutable $day, string $time ): DateTimeImmutable {
		$value = DateTimeImmutable::createFromFormat( '!Y-m-d H:i', $day->format( 'Y-m-d' ) . ' ' . $time, $day->getTimezone() );
		return $value ? $value : $day;
	}

	/**
	 * Termindaten (lokale Kalendertage) nach Regel, bis höchstens zum Fensterende.
	 *
	 * Ohne Anzahl-Grenze beginnt die Berechnung kurz vor dem Fensterbeginn, damit auch lange
	 * laufende Serien (z. B. ein wöchentlicher Stammtisch seit Jahren) im Fenster vollständig sind.
	 *
	 * @param array<string,mixed>    $rule  Regel (normalisiert).
	 * @param DateTimeImmutable      $start Erster Termin.
	 * @param DateTimeImmutable      $limit Fensterende.
	 * @param DateTimeImmutable|null $from  Fensterbeginn.
	 * @return list<string>
	 */
	public static function dates( array $rule, DateTimeImmutable $start, DateTimeImmutable $limit, ?DateTimeImmutable $from = null ): array {
		$first = $start->format( 'Y-m-d' );
		if ( 'none' === $rule['freq'] ) {
			return array( $first );
		}
		$until = 'until' === $rule['end'] ? $rule['until'] : '';
		$count = 'count' === $rule['end'] ? max( 1, (int) $rule['count'] ) : 0;
		$stop  = $limit->format( 'Y-m-d' );
		$day0  = $start->setTime( 0, 0 );
		$out   = array();
		$n     = 0;
		$step0 = ( 0 === $count && null !== $from ) ? self::first_step( $rule, $day0, $from ) : 0;
		for ( $step = $step0; $step < $step0 + 5000; $step++ ) {
			$batch = self::step_dates( $rule, $day0, $step );
			if ( null === $batch ) {
				break;
			}
			foreach ( $batch as $date ) {
				if ( $date < $first ) {
					continue;
				}
				if ( ( '' !== $until && $date > $until ) || $date > $stop ) {
					return $out;
				}
				$out[] = $date;
				++$n;
				if ( ( $count && $n >= $count ) || count( $out ) >= self::MAX_OUTPUT ) {
					return $out;
				}
			}
		}
		return $out;
	}

	/**
	 * Erster Schritt, der das Fenster erreichen kann (ein Schritt Sicherheitsabstand).
	 *
	 * @param array<string,mixed> $rule Regel.
	 * @param DateTimeImmutable   $day0 Erster Tag.
	 * @param DateTimeImmutable   $from Fensterbeginn.
	 */
	private static function first_step( array $rule, DateTimeImmutable $day0, DateTimeImmutable $from ): int {
		if ( $from <= $day0 ) {
			return 0;
		}
		$diff = $day0->diff( $from->setTime( 0, 0 ) );
		$unit = match ( $rule['freq'] ) {
			'daily'   => (int) $diff->format( '%a' ),
			'weekly'  => intdiv( (int) $diff->format( '%a' ), 7 ),
			'monthly' => (int) $diff->y * 12 + (int) $diff->m,
			default   => (int) $diff->y,
		};
		return max( 0, intdiv( $unit, (int) $rule['interval'] ) - 1 );
	}

	/**
	 * Termindaten eines Schritts (Tag, Woche, Monat oder Jahr).
	 *
	 * @param array<string,mixed> $rule Regel.
	 * @param DateTimeImmutable   $day0 Erster Tag (00:00).
	 * @param int                 $step Schritt.
	 * @return list<string>|null
	 */
	private static function step_dates( array $rule, DateTimeImmutable $day0, int $step ): ?array {
		$i = (int) $rule['interval'] * $step;
		switch ( $rule['freq'] ) {
			case 'daily':
				return array( $day0->modify( "+{$i} days" )->format( 'Y-m-d' ) );
			case 'weekly':
				$days   = $rule['byday'] ? $rule['byday'] : array( self::DAYS[ (int) $day0->format( 'N' ) - 1 ] );
				$monday = $day0->modify( '-' . ( (int) $day0->format( 'N' ) - 1 ) . ' days' )->modify( "+{$i} weeks" );
				$out    = array();
				foreach ( self::DAYS as $offset => $code ) {
					if ( in_array( $code, $days, true ) ) {
						$out[] = $monday->modify( "+{$offset} days" )->format( 'Y-m-d' );
					}
				}
				return $out;
			case 'monthly':
				$month = $day0->modify( 'first day of this month' )->modify( "+{$i} months" );
				if ( 'day' === $rule['monthly'] ) {
					$d = (int) $day0->format( 'j' );
					return $d <= (int) $month->format( 't' ) ? array( $month->setDate( (int) $month->format( 'Y' ), (int) $month->format( 'n' ), $d )->format( 'Y-m-d' ) ) : array();
				}
				$weekday = (int) $day0->format( 'N' );
				if ( 'last' === $rule['monthly'] || self::nth( $day0 ) > 4 ) {
					$last = $month->modify( 'last day of this month' );
					$back = ( (int) $last->format( 'N' ) - $weekday + 7 ) % 7;
					return array( $last->modify( "-{$back} days" )->format( 'Y-m-d' ) );
				}
				$fwd  = ( $weekday - (int) $month->format( 'N' ) + 7 ) % 7;
				$date = $month->modify( '+' . ( $fwd + 7 * ( self::nth( $day0 ) - 1 ) ) . ' days' );
				return $date->format( 'm' ) === $month->format( 'm' ) ? array( $date->format( 'Y-m-d' ) ) : array();
			case 'yearly':
				$y = (int) $day0->format( 'Y' ) + $i;
				$m = (int) $day0->format( 'n' );
				$d = (int) $day0->format( 'j' );
				return checkdate( $m, $d, $y ) ? array( sprintf( '%04d-%02d-%02d', $y, $m, $d ) ) : array();
		}//end switch
		return null;
	}

	/**
	 * Der wievielte Wochentag des Monats (1–5).
	 *
	 * @param DateTimeImmutable $day Tag.
	 */
	public static function nth( DateTimeImmutable $day ): int {
		return intdiv( (int) $day->format( 'j' ) - 1, 7 ) + 1;
	}

	/**
	 * Regel in Klartext („Jeden 2. Dienstag im Monat, bis 31.12.2027“).
	 *
	 * @param array<string,mixed> $rule  Regel.
	 * @param string              $start Beginn (`Y-m-d…`).
	 */
	public static function describe( array $rule, string $start ): string {
		$rule = self::normalize( $rule );
		$day  = DateTimeImmutable::createFromFormat( '!Y-m-d', substr( $start, 0, 10 ), new DateTimeZone( 'UTC' ) );
		if ( 'none' === $rule['freq'] || ! $day ) {
			return '';
		}
		$n       = $rule['interval'];
		$weekday = static fn( string $code ): string => self::weekday_name( array_search( $code, self::DAYS, true ) );
		switch ( $rule['freq'] ) {
			case 'daily':
				/* translators: %d: Anzahl Tage. */
				$text = 1 === $n ? __( 'Every day', 'wir-mittendrin-core' ) : sprintf( __( 'Every %d days', 'wir-mittendrin-core' ), $n );
				break;
			case 'weekly':
				$codes = $rule['byday'] ? $rule['byday'] : array( self::DAYS[ (int) $day->format( 'N' ) - 1 ] );
				$names = wp_sprintf_l( '%l', array_map( $weekday, $codes ) );
				/* translators: 1: Wochentage, 2: Anzahl Wochen. */
				$text = 1 === $n ? sprintf( __( 'Every week on %s', 'wir-mittendrin-core' ), $names ) : sprintf( __( 'Every %2$d weeks on %1$s', 'wir-mittendrin-core' ), $names, $n );
				break;
			case 'monthly':
				if ( 'day' === $rule['monthly'] ) {
					/* translators: 1: Tag des Monats, 2: Anzahl Monate. */
					$text = 1 === $n ? sprintf( __( 'Every month on day %1$d', 'wir-mittendrin-core' ), (int) $day->format( 'j' ) ) : sprintf( __( 'Every %2$d months on day %1$d', 'wir-mittendrin-core' ), (int) $day->format( 'j' ), $n );
				} else {
					$nth      = 'last' === $rule['monthly'] || self::nth( $day ) > 4 ? 5 : self::nth( $day );
					$ordinals = array(
						1 => __( 'first', 'wir-mittendrin-core' ),
						2 => __( 'second', 'wir-mittendrin-core' ),
						3 => __( 'third', 'wir-mittendrin-core' ),
						4 => __( 'fourth', 'wir-mittendrin-core' ),
						5 => __( 'last', 'wir-mittendrin-core' ),
					);
					$name     = self::weekday_name( (int) $day->format( 'N' ) - 1 );
					/* translators: 1: Ordnungszahl (erste, zweite …), 2: Wochentag, 3: Anzahl Monate. */
					$text = 1 === $n ? sprintf( __( 'Every month on the %1$s %2$s', 'wir-mittendrin-core' ), $ordinals[ $nth ], $name ) : sprintf( __( 'Every %3$d months on the %1$s %2$s', 'wir-mittendrin-core' ), $ordinals[ $nth ], $name, $n );
				}
				break;
			default:
				$date = function_exists( 'wp_date' ) ? wp_date( _x( 'F j', 'yearly recurrence date', 'wir-mittendrin-core' ), $day->getTimestamp(), new DateTimeZone( 'UTC' ) ) : $day->format( 'F j' );
				/* translators: 1: Datum (Tag und Monat), 2: Anzahl Jahre. */
				$text = 1 === $n ? sprintf( __( 'Every year on %1$s', 'wir-mittendrin-core' ), $date ) : sprintf( __( 'Every %2$d years on %1$s', 'wir-mittendrin-core' ), $date, $n );
		}//end switch
		if ( 'until' === $rule['end'] ) {
			$until = DateTimeImmutable::createFromFormat( '!Y-m-d', $rule['until'], new DateTimeZone( 'UTC' ) );
			if ( $until ) {
				/* translators: 1: Regel, 2: Enddatum. */
				$text = sprintf( __( '%1$s, until %2$s', 'wir-mittendrin-core' ), $text, wp_date( (string) get_option( 'date_format' ), $until->getTimestamp(), new DateTimeZone( 'UTC' ) ) );
			}
		} elseif ( 'count' === $rule['end'] ) {
			/* translators: 1: Regel, 2: Anzahl Termine. */
			$text = sprintf( _n( '%1$s, %2$d time', '%1$s, %2$d times', $rule['count'], 'wir-mittendrin-core' ), $text, $rule['count'] );
		}
		return $text;
	}

	/**
	 * Wochentag in der Sprache der Webseite (0 = Montag).
	 *
	 * @param int|false $index Index.
	 */
	private static function weekday_name( $index ): string {
		global $wp_locale;
		$index = false === $index ? 0 : (int) $index;
		$names = array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
		return $wp_locale ? (string) $wp_locale->get_weekday( ( $index + 1 ) % 7 ) : $names[ $index ];
	}
}
