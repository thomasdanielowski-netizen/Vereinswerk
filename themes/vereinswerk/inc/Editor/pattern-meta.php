<?php
/**
 * Metadaten der Vorlagenbibliothek (Phase 4b-2, ADR-029): Einsatzbeispiel und benötigtes Modul je Muster.
 * Erzeugt mit dem Startsatz; Ergänzungen über den Filter `vereinswerk_pattern_library`.
 *
 * @package Vereinswerk
 */

defined( 'ABSPATH' ) || exit;

return array(
	'vereinswerk/banner-bild'             => array( 'use' => __( 'Greet visitors on the home page and lead them to the most important pages.', 'vereinswerk' ) ),
	'vereinswerk/banner-welle'            => array( 'use' => __( 'A warm start into the home page with a soft transition to the next section.', 'vereinswerk' ) ),
	'vereinswerk/banner-schlicht'         => array( 'use' => __( 'Introduce a page or a topic when no suitable photo is available.', 'vereinswerk' ) ),
	'vereinswerk/text-bild'               => array( 'use' => __( 'Present a place, a project or a story.', 'vereinswerk' ) ),
	'vereinswerk/bild-text'               => array( 'use' => __( 'Alternate with “Image and text” so that longer pages stay lively.', 'vereinswerk' ) ),
	'vereinswerk/text-einleitung'         => array( 'use' => __( 'For longer texts such as “About us” or the history of the club.', 'vereinswerk' ) ),
	'vereinswerk/karten-bild'             => array( 'use' => __( 'Show offers, projects or areas side by side as equals.', 'vereinswerk' ) ),
	'vereinswerk/karten-text'             => array( 'use' => __( 'Short pieces of information in three boxes, for example opening hours, contact persons or downloads.', 'vereinswerk' ) ),
	'vereinswerk/karten-zwei'             => array( 'use' => __( 'Compare two options, for example membership and donation.', 'vereinswerk' ) ),
	'vereinswerk/zahlen-dunkel'           => array( 'use' => __( 'Members, volunteers or donations at a glance.', 'vereinswerk' ) ),
	'vereinswerk/zahlen-hell'             => array( 'use' => __( 'Show results, for example of a project or a fundraising campaign.', 'vereinswerk' ) ),
	'vereinswerk/zitat'                   => array( 'use' => __( 'Let members, guests or partners have their say.', 'vereinswerk' ) ),
	'vereinswerk/hinweise'                => array( 'use' => __( 'Important announcements such as closing times, changes or good news.', 'vereinswerk' ) ),
	'vereinswerk/aufruf'                  => array( 'use' => __( 'Invite visitors to donate, take part or get in touch.', 'vereinswerk' ) ),
	'vereinswerk/aufruf-spenden'          => array( 'use' => __( 'Ask for donations. The bank details are taken from “Manage website › Club data” and update automatically.', 'vereinswerk' ) ),
	'vereinswerk/startseite-klassisch'    => array( 'use' => __( 'A clear home page for most clubs.', 'vereinswerk' ) ),
	'vereinswerk/startseite-kompakt'      => array( 'use' => __( 'When there are few photos yet: a calm home page that is quickly filled.', 'vereinswerk' ) ),
	'vereinswerk/startseite-ausfuehrlich' => array( 'use' => __( 'For clubs with a lot to tell and photos to show.', 'vereinswerk' ) ),
);
