<?php
/**
 * Update-Test (Paket 8-1, A43.28, A46.34): Daten wie auf einer echten Vereinswebseite anlegen.
 *
 * Läuft mit der ALTEN Version (WP-CLI `eval-file`) und nutzt nur Schnittstellen, die es seit
 * 0.9.0 gibt. Neuere Funktionen (Sprachfassungen) werden nur angelegt, wenn vorhanden.
 *
 * - Demo-Webseite Lebensfreude (Seiten, Projekte, Termine, Personen, Formulare, Bilder, Menü).
 * - Eigene Seite, eigenes Projekt, eigener Termin, eigene Person mit Angaben.
 * - In jedem Einstellungsbereich (außer den Modulschaltern) gültige Werte, die vom Standard
 *   abweichen.
 * - Eine verschlüsselte Formular-Einsendung.
 * - Eine Fassung in Einfacher Sprache (ab 0.10.0).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;

// phpcs:disable WordPress.WP.AlternativeFunctions -- Werkzeug für die Kommandozeile.

/**
 * Meldung auf STDERR (STDOUT bleibt frei).
 *
 * @param string $text Text.
 */
function wm_update_log( string $text ): void {
	fwrite( STDERR, $text . "\n" );
}

$wm_result = \WirMittendrin\Core\Demo\Importer::run( 'lebensfreude' );
if ( is_wp_error( $wm_result ) ) {
	wm_update_log( 'FEHLER Demo-Import: ' . $wm_result->get_error_message() );
	exit( 1 );
}
wm_update_log( sprintf( 'Demo Lebensfreude: %d Inhalte, %d Bilder', (int) $wm_result['created'], (int) $wm_result['media'] ) );

// Eigene Inhalte (nicht als Demo gekennzeichnet).
$wm_page = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Unser Sommerfest',
		'post_name'    => 'unser-sommerfest',
		'post_content' => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Alle sind eingeladen</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Am Samstag feiern wir im Garten. Für Essen und Musik ist gesorgt.</p>\n<!-- /wp:paragraph -->",
	)
);
$wm_project = wp_insert_post(
	array(
		'post_type'    => 'vw_project',
		'post_status'  => 'publish',
		'post_title'   => 'Neue Hochbeete',
		'post_excerpt' => 'Hochbeete, an denen alle gärtnern können, auch im Rollstuhl.',
		'meta_input'   => array(
			'wm_goal_amount'   => 4000,
			'wm_raised_amount' => 1250,
			'wm_start_date'    => '2026-04-01',
		),
	)
);
$wm_person = wp_insert_post(
	array(
		'post_type'   => 'vw_person',
		'post_status' => 'publish',
		'post_title'  => 'Erika Muster',
		'meta_input'  => array(
			'wm_role'  => 'Kassenwartin',
			'wm_email' => 'kasse@example.org',
		),
	)
);
$wm_event = wp_insert_post(
	array(
		'post_type'   => 'vw_event',
		'post_status' => 'publish',
		'post_title'  => 'Gartentag',
		'meta_input'  => array(
			'wm_start'    => '2027-05-08T10:00',
			'wm_end'      => '2027-05-08T16:00',
			'wm_location' => 'Vereinsgarten',
		),
	)
);
foreach ( array( $wm_page, $wm_project, $wm_person, $wm_event ) as $wm_id ) {
	if ( ! $wm_id || is_wp_error( $wm_id ) ) {
		wm_update_log( 'FEHLER: eigener Inhalt nicht angelegt' );
		exit( 1 );
	}
}

// Einstellungen: je Bereich alle Werte, die sich gültig vom Standard abweichend setzen lassen.
$wm_kernel  = Kernel::instance();
$wm_changed = 0;
foreach ( array_keys( $wm_kernel->registry->sections() ) as $wm_section ) {
	// Module bleiben eingeschaltet, wie auf einer echten Vereinswebseite mit Demo-Inhalten.
	if ( 'modules' === $wm_section ) {
		continue;
	}
	$wm_changes = array();
	foreach ( $wm_kernel->registry->settings( $wm_section ) as $wm_key => $wm_setting ) {
		if ( '' !== ( $wm_setting['ref'] ?? '' ) ) {
			continue;
		}
		$wm_schema  = array_merge( array( 'type' => $wm_setting['type'] ), (array) $wm_setting['schema'] );
		$wm_default = $wm_setting['default'];
		$wm_value   = null;
		if ( ! empty( $wm_schema['enum'] ) ) {
			foreach ( $wm_schema['enum'] as $wm_option ) {
				if ( $wm_option !== $wm_default ) {
					$wm_value = $wm_option;
					break;
				}
			}
		} elseif ( 'boolean' === $wm_schema['type'] ) {
			$wm_value = ! $wm_default;
		} elseif ( in_array( $wm_schema['type'], array( 'integer', 'number' ), true ) ) {
			$wm_min   = $wm_schema['minimum'] ?? null;
			$wm_max   = $wm_schema['maximum'] ?? null;
			$wm_value = (int) $wm_default + 1;
			if ( null !== $wm_max && $wm_value > $wm_max ) {
				$wm_value = null !== $wm_min && $wm_min !== $wm_default ? $wm_min : (int) $wm_default - 1;
			}
		} elseif ( 'string' === $wm_schema['type'] && empty( $wm_schema['format'] ) && empty( $wm_schema['pattern'] ) ) {
			$wm_value = 'Update-Test ' . $wm_key;
		}
		if ( null === $wm_value || $wm_value === $wm_default ) {
			continue;
		}
		$wm_valid = $wm_kernel->registry->validate( $wm_section, array( $wm_key => $wm_value ) );
		if ( ! is_wp_error( $wm_valid ) ) {
			$wm_changes[ $wm_key ] = $wm_value;
		}
	}//end foreach
	if ( array() === $wm_changes ) {
		continue;
	}
	try {
		$wm_etag = $wm_kernel->store->save_draft( $wm_section, $wm_changes, $wm_kernel->store->etag( $wm_section ) );
		$wm_kernel->store->publish( $wm_section, $wm_etag );
		$wm_changed += count( $wm_changes );
	} catch ( \Throwable $wm_error ) {
		wm_update_log( "FEHLER Einstellungen {$wm_section}: " . $wm_error->getMessage() );
		exit( 1 );
	}
}//end foreach
wm_update_log( "Einstellungen: {$wm_changed} Werte in " . count( $wm_kernel->registry->sections() ) . ' Bereichen geändert' );

// Verschlüsselte Einsendung für das erste Formular der Demo.
$wm_forms = get_posts(
	array(
		'post_type'   => 'vw_form',
		'numberposts' => 1,
		'orderby'     => 'ID',
		'order'       => 'ASC',
	)
);
if ( array() === $wm_forms ) {
	wm_update_log( 'FEHLER: kein Formular in der Demo' );
	exit( 1 );
}
$wm_fields = \WirMittendrin\Core\Modules\Forms\Definition::fields( $wm_forms[0]->ID );
$wm_values = array();
foreach ( $wm_fields as $wm_field ) {
	$wm_values[ $wm_field['name'] ] = 'email' === $wm_field['type'] ? 'anfrage@example.org' : 'Update-Test ' . $wm_field['name'];
}
$wm_entry = \WirMittendrin\Core\Modules\Forms\Submissions::store( $wm_forms[0], $wm_fields, $wm_values );
if ( is_wp_error( $wm_entry ) ) {
	wm_update_log( 'FEHLER Einsendung: ' . $wm_entry->get_error_message() );
	exit( 1 );
}
wm_update_log( "Einsendung {$wm_entry} verschlüsselt gespeichert" );

// Sprachfassung (ab 0.10.0).
if ( isset( get_registered_meta_keys( 'post', 'page' )['wm_simple_language_page'] ) ) {
	$wm_simple = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Unser Sommerfest in Einfacher Sprache',
			'post_content' => "<!-- wp:paragraph -->\n<p>Wir feiern ein Fest. Alle können kommen.</p>\n<!-- /wp:paragraph -->",
		)
	);
	update_post_meta( (int) $wm_page, 'wm_simple_language_page', (int) $wm_simple );
	wm_update_log( 'Sprachfassung angelegt' );
}
