=== Wir-mittendrin Core ===
Contributors: wir-mittendrin
Requires at least: 7.1
Tested up to: 7.1
Requires PHP: 8.3
Stable tag: 0.10.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Companion plugin for the Wir-mittendrin theme.

== Description ==

Adds structured content for clubs and associations: projects, events, team and board, partners, donations, membership and privacy-friendly forms. Content is kept when the theme is changed. Works with other block themes, too.

Development status: 0.10.3 (Phase 7b – accessibility toolbar). Not intended for production use yet.

== Copyright ==

Wir-mittendrin Core, (C) 2026 Wir-mittendrin-Projekt.
Wir-mittendrin Core is distributed under the terms of the GNU GPL v2 or later.

Bundled libraries (folder lib/, namespace prefixed with WirMittendrin\Core\Vendor):
* BaconQrCode 3.0.1, (C) Ben Scholzen, BSD-2-Clause, https://github.com/Bacon/BaconQrCode
* DASPRiD Enum 1.0.7, (C) Ben Scholzen, BSD-2-Clause, https://github.com/DASPRiD/Enum

== Changelog ==

= 0.10.3 =
* Demo websites: the unchanged sample post “Hello world!” is set to draft on import and published again on removal; Tradition demo with five menu items like the reference site.

= 0.10.2 =
* Version aligned with the theme (compact sticky header); no changes to the plugin.

= 0.10.1 =
* Version aligned with the theme (accessibility toolbar: quick function “Read aloud”); no changes to the plugin.

= 0.10.0 =
* Versions in plain and easy-to-read language: assign them to a page in the editor, link back with the new block “Link to the full version”; sliders stop when visitors turn off motion; privacy checklist knows the accessibility toolbar.

= 0.9.0 =
* Demo websites: four complete example sites (one per design) with CC0 photos, imported from Manage website › Tools or the setup assistant; removal with preview, trash first and media only after a second confirmation, changed content stays and can be adopted. Responsive per-device and state editing only in expert mode. Event times show “Uhr” only with the 24-hour format.

= 0.8.1 =
* Fix: the footer now links the legal notice (Impressum) next to the privacy policy; the page is detected automatically or chosen in the organisation details.

= 0.8.0 =
* Forms built from field blocks (contact, membership enquiry, membership application, event enquiry, volunteering, custom): sending with and without JavaScript, works with page caches, spam protection without external services (token, honeypot, minimum time, rate limit, optional proof of work), optional encrypted storage with automatic deletion and key management (rotation, recovery key, WP-CLI), privacy export and erasure. Donation box with bank details and EPC QR code (GiroCode), no payment data. Embedded videos and maps only after a click (or via a consent plugin). Basic search engine information when no SEO plugin is active. Detection of SEO, consent, cache, translation and SMTP plugins.

= 0.7.0 =
* Content modules: funded projects with progress, events with repetition, time zones, calendar (without JavaScript) and calendar download (ICS), team and board with contact details only after release, partners and sponsors. Filter block, details block, sample content that can be removed again, own permissions for every content type.

= 0.6.0 =
* Downloads block with format, size, date and description from the media library; large slide preview.

= 0.5.0 =
* Blocks: slider/carousel with slides, before-and-after, gallery filter and counter. Content is saved as plain HTML and stays visible without the plugin. Image categories and photo credits in the media library.

= 0.1.0 =
* Technical foundation: module registry (stubs), administration integration, shared kernel.
