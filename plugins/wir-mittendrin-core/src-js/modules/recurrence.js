/**
 * Wiederholungsregeln im Editor (gleiche Regeln wie Modules\Events\Recurrence im Plugin):
 * Klartext und Prüfung der Eingaben.
 */
import { __, _n, sprintf } from '@wordpress/i18n';

export const DAYS = [ 'MO', 'TU', 'WE', 'TH', 'FR', 'SA', 'SU' ];

export const dayNames = () => [
	__( 'Monday', 'wir-mittendrin-core' ),
	__( 'Tuesday', 'wir-mittendrin-core' ),
	__( 'Wednesday', 'wir-mittendrin-core' ),
	__( 'Thursday', 'wir-mittendrin-core' ),
	__( 'Friday', 'wir-mittendrin-core' ),
	__( 'Saturday', 'wir-mittendrin-core' ),
	__( 'Sunday', 'wir-mittendrin-core' ),
];

/**
 * Regel vereinheitlichen.
 *
 * @param {Object} rule Regel.
 * @return {Object} Regel.
 */
export function normalize( rule = {} ) {
	const freq = [ 'daily', 'weekly', 'monthly', 'yearly' ].includes(
		rule?.freq
	)
		? rule.freq
		: 'none';
	const until = /^\d{4}-\d{2}-\d{2}$/.test( rule?.until || '' )
		? rule.until
		: '';
	let end = [ 'until', 'count' ].includes( rule?.end ) ? rule.end : 'never';
	if ( end === 'until' && ! until ) {
		end = 'never';
	}
	return {
		freq,
		interval: Math.max( 1, Math.min( 99, parseInt( rule?.interval, 10 ) || 1 ) ),
		byday: DAYS.filter( ( d ) => ( rule?.byday || [] ).includes( d ) ),
		monthly: [ 'weekday', 'last' ].includes( rule?.monthly )
			? rule.monthly
			: 'day',
		end,
		until,
		count: Math.max( 0, Math.min( 500, parseInt( rule?.count, 10 ) || 0 ) ),
		exdates: [
			...new Set(
				( rule?.exdates || [] ).filter( ( d ) =>
					/^\d{4}-\d{2}-\d{2}$/.test( d )
				)
			),
		].sort(),
	};
}

/**
 * Wochentag (0 = Montag) eines Datums `YYYY-MM-DD`.
 *
 * @param {string} date Datum.
 * @return {number} Index.
 */
export function weekdayIndex( date ) {
	const [ y, m, d ] = date.slice( 0, 10 ).split( '-' ).map( Number );
	return ( new Date( Date.UTC( y, m - 1, d ) ).getUTCDay() + 6 ) % 7;
}

/**
 * Der wievielte Wochentag im Monat (1–5).
 *
 * @param {string} date Datum.
 * @return {number} n.
 */
export function nth( date ) {
	return Math.floor( ( Number( date.slice( 8, 10 ) ) - 1 ) / 7 ) + 1;
}

/**
 * Datum in der Sprache des Editors.
 *
 * @param {string} date   Datum `YYYY-MM-DD`.
 * @param {Object} format Intl-Optionen.
 * @return {string} Text.
 */
function formatDate( date, format ) {
	const [ y, m, d ] = date.split( '-' ).map( Number );
	const locale =
		( typeof document !== 'undefined' &&
			document.documentElement.lang ) ||
		'de-DE';
	return new Intl.DateTimeFormat( locale, { timeZone: 'UTC', ...format } ).format(
		new Date( Date.UTC( y, m - 1, d ) )
	);
}

/**
 * Regel in Klartext.
 *
 * @param {Object} raw   Regel.
 * @param {string} start Beginn `YYYY-MM-DD…`.
 * @return {string} Text ('' ohne Wiederholung).
 */
export function describe( raw, start ) {
	const rule = normalize( raw );
	if ( rule.freq === 'none' || ! /^\d{4}-\d{2}-\d{2}/.test( start || '' ) ) {
		return '';
	}
	const n = rule.interval;
	const names = dayNames();
	let text;
	if ( rule.freq === 'daily' ) {
		text =
			n === 1
				? __( 'Every day', 'wir-mittendrin-core' )
				: /* translators: %d: Anzahl Tage. */
				  sprintf( __( 'Every %d days', 'wir-mittendrin-core' ), n );
	} else if ( rule.freq === 'weekly' ) {
		const codes = rule.byday.length
			? rule.byday
			: [ DAYS[ weekdayIndex( start ) ] ];
		const list = codes.map( ( c ) => names[ DAYS.indexOf( c ) ] );
		const joined =
			list.length > 1
				? sprintf(
						/* translators: 1: Aufzählung, 2: letzter Eintrag. */
						__( '%1$s and %2$s', 'wir-mittendrin-core' ),
						list.slice( 0, -1 ).join( ', ' ),
						list[ list.length - 1 ]
				  )
				: list[ 0 ];
		text =
			n === 1
				? /* translators: 1: Wochentage. */
				  sprintf( __( 'Every week on %s', 'wir-mittendrin-core' ), joined )
				: /* translators: 1: Wochentage, 2: Anzahl Wochen. */
				  sprintf(
						__( 'Every %2$d weeks on %1$s', 'wir-mittendrin-core' ),
						joined,
						n
				  );
	} else if ( rule.freq === 'monthly' ) {
		const day = Number( start.slice( 8, 10 ) );
		if ( rule.monthly === 'day' ) {
			text =
				n === 1
					? /* translators: 1: Tag des Monats, 2: Anzahl Monate. */
					  sprintf(
							__( 'Every month on day %1$d', 'wir-mittendrin-core' ),
							day
					  )
					: /* translators: 1: Tag des Monats, 2: Anzahl Monate. */
					  sprintf(
							__( 'Every %2$d months on day %1$d', 'wir-mittendrin-core' ),
							day,
							n
					  );
		} else {
			const ordinals = [
				'',
				__( 'first', 'wir-mittendrin-core' ),
				__( 'second', 'wir-mittendrin-core' ),
				__( 'third', 'wir-mittendrin-core' ),
				__( 'fourth', 'wir-mittendrin-core' ),
				__( 'last', 'wir-mittendrin-core' ),
			];
			const which =
				rule.monthly === 'last' || nth( start ) > 4 ? 5 : nth( start );
			const name = names[ weekdayIndex( start ) ];
			text =
				n === 1
					? /* translators: 1: Ordnungszahl, 2: Wochentag, 3: Anzahl Monate. */
					  sprintf(
							__( 'Every month on the %1$s %2$s', 'wir-mittendrin-core' ),
							ordinals[ which ],
							name
					  )
					: /* translators: 1: Ordnungszahl, 2: Wochentag, 3: Anzahl Monate. */
					  sprintf(
							__( 'Every %3$d months on the %1$s %2$s', 'wir-mittendrin-core' ),
							ordinals[ which ],
							name,
							n
					  );
		}
	} else {
		const date = formatDate( start.slice( 0, 10 ), {
			day: 'numeric',
			month: 'long',
		} );
		text =
			n === 1
				? /* translators: 1: Datum, 2: Anzahl Jahre. */
				  sprintf( __( 'Every year on %1$s', 'wir-mittendrin-core' ), date )
				: /* translators: 1: Datum, 2: Anzahl Jahre. */
				  sprintf(
						__( 'Every %2$d years on %1$s', 'wir-mittendrin-core' ),
						date,
						n
				  );
	}
	if ( rule.end === 'until' ) {
		text = sprintf(
			/* translators: 1: Regel, 2: Enddatum. */
			__( '%1$s, until %2$s', 'wir-mittendrin-core' ),
			text,
			formatDate( rule.until, { dateStyle: 'long' } )
		);
	} else if ( rule.end === 'count' ) {
		text = sprintf(
			/* translators: 1: Regel, 2: Anzahl Termine. */
			_n(
				'%1$s, %2$d time',
				'%1$s, %2$d times',
				rule.count,
				'wir-mittendrin-core'
			),
			text,
			rule.count
		);
	}
	return text;
}

/**
 * Hinweise zu den Termindaten (leere Liste = in Ordnung).
 *
 * @param {Object} meta Metadaten der Veranstaltung.
 * @return {string[]} Hinweise.
 */
export function problems( meta ) {
	const out = [];
	const start = meta.wm_start || '';
	const end = meta.wm_end || '';
	if ( ! start ) {
		out.push(
			__(
				'Please enter a start date, otherwise the event will not appear in lists and the calendar.',
				'wir-mittendrin-core'
			)
		);
	}
	if ( start && end && end.slice( 0, meta.wm_all_day ? 10 : 16 ) < start.slice( 0, meta.wm_all_day ? 10 : 16 ) ) {
		out.push(
			__( 'The end is before the start.', 'wir-mittendrin-core' )
		);
	}
	const rule = normalize( meta.wm_recurrence );
	if (
		rule.freq !== 'none' &&
		rule.end === 'until' &&
		start &&
		rule.until < start.slice( 0, 10 )
	) {
		out.push(
			__(
				'The repetition ends before the first date.',
				'wir-mittendrin-core'
			)
		);
	}
	if ( rule.freq !== 'none' && rule.end === 'count' && rule.count < 1 ) {
		out.push(
			__( 'Please enter how many times it repeats.', 'wir-mittendrin-core' )
		);
	}
	if ( meta.wm_registration_url && ! /^https?:\/\//i.test( meta.wm_registration_url ) ) {
		out.push(
			__(
				'The registration link should start with https://.',
				'wir-mittendrin-core'
			)
		);
	}
	return out;
}
