<?php
/**
 * Metadaten der Vorlagenbibliothek (Phase 4b-2, ADR-029): Einsatzbeispiel und benötigtes Modul je Muster.
 * Erzeugt mit dem Startsatz; Ergänzungen über den Filter `wir_mittendrin_pattern_library`.
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;

return array(
	'wir-mittendrin/banner-bild'             => array( 'use' => __( 'Greet visitors on the home page and lead them to the most important pages.', 'wir-mittendrin' ) ),
	'wir-mittendrin/banner-welle'            => array( 'use' => __( 'A warm start into the home page with a soft transition to the next section.', 'wir-mittendrin' ) ),
	'wir-mittendrin/banner-schlicht'         => array( 'use' => __( 'Introduce a page or a topic when no suitable photo is available.', 'wir-mittendrin' ) ),
	'wir-mittendrin/text-bild'               => array( 'use' => __( 'Present a place, a project or a story.', 'wir-mittendrin' ) ),
	'wir-mittendrin/bild-text'               => array( 'use' => __( 'Alternate with “Image and text” so that longer pages stay lively.', 'wir-mittendrin' ) ),
	'wir-mittendrin/text-einleitung'         => array( 'use' => __( 'For longer texts such as “About us” or the history of the club.', 'wir-mittendrin' ) ),
	'wir-mittendrin/karten-bild'             => array( 'use' => __( 'Show offers, projects or areas side by side as equals.', 'wir-mittendrin' ) ),
	'wir-mittendrin/karten-text'             => array( 'use' => __( 'Short pieces of information in three boxes, for example opening hours, contact persons or downloads.', 'wir-mittendrin' ) ),
	'wir-mittendrin/karten-zwei'             => array( 'use' => __( 'Compare two options, for example membership and donation.', 'wir-mittendrin' ) ),
	'wir-mittendrin/zahlen-dunkel'           => array( 'use' => __( 'Members, volunteers or donations at a glance.', 'wir-mittendrin' ) ),
	'wir-mittendrin/zahlen-hell'             => array( 'use' => __( 'Show results, for example of a project or a fundraising campaign.', 'wir-mittendrin' ) ),
	'wir-mittendrin/zitat'                   => array( 'use' => __( 'Let members, guests or partners have their say.', 'wir-mittendrin' ) ),
	'wir-mittendrin/hinweise'                => array( 'use' => __( 'Important announcements such as closing times, changes or good news.', 'wir-mittendrin' ) ),
	'wir-mittendrin/aufruf'                  => array( 'use' => __( 'Invite visitors to donate, take part or get in touch.', 'wir-mittendrin' ) ),
	'wir-mittendrin/aufruf-spenden'          => array( 'use' => __( 'Ask for donations. The bank details are taken from “Manage website › Club data” and update automatically.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-text'                => array( 'use' => __( 'Short, equally important pieces of information, for example what we offer, who we are and how to join.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-info'                => array( 'use' => __( 'Opening hours, meeting place and contact at a glance.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-hinweis'             => array( 'use' => __( 'Draw attention to a change or a piece of information.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-warnung'             => array( 'use' => __( 'Warn about closures, deadlines or risks.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-erfolg'              => array( 'use' => __( 'Share good news or confirm that something worked.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-bild'                => array( 'use' => __( 'Lead into areas or offers with strong photos.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-icon'                => array( 'use' => __( 'Present services or values clearly, even without photos.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-bild-text'           => array( 'use' => __( 'Present two offers in a little more detail.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-projekt'             => array( 'use' => __( 'Present current projects. With the projects module (later) they can be filled automatically.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-veranstaltung'       => array( 'use' => __( 'Announce upcoming events. With the events module (later) they can be filled automatically.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-person'              => array( 'use' => __( 'Introduce contact persons or the board. With the team module (later) they can be filled automatically.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-kontakt'             => array( 'use' => __( 'Show address, e-mail and phone. Changes in “Manage website › Club data” appear here automatically.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-spende'              => array( 'use' => __( 'Ask for donations in the side column or at the end of a page.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-download'            => array( 'use' => __( 'Offer statutes, membership forms or reports for download. Link the button to the file.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-zitat'               => array( 'use' => __( 'Let people have their say, for example on the home page or a project page.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-statistik'           => array( 'use' => __( 'Show what your club has achieved in numbers.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-partner'             => array( 'use' => __( 'Thank partners and sponsors. With the partners module (later) they can be filled automatically.', 'wir-mittendrin' ) ),
	'wir-mittendrin/box-aufruf'              => array( 'use' => __( 'Invite visitors to become a member or to help, side by side.', 'wir-mittendrin' ) ),
	'wir-mittendrin/startseite-klassisch'    => array( 'use' => __( 'A clear home page for most clubs.', 'wir-mittendrin' ) ),
	'wir-mittendrin/startseite-kompakt'      => array( 'use' => __( 'When there are few photos yet: a calm home page that is quickly filled.', 'wir-mittendrin' ) ),
	'wir-mittendrin/startseite-ausfuehrlich' => array( 'use' => __( 'For clubs with a lot to tell and photos to show.', 'wir-mittendrin' ) ),
);
