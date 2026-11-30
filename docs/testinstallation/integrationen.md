# Zusammenarbeit mit anderen Plugins (A42.12, ADR-015)

Stand: Version 0.8.0 (Teilphase 6b). „Getestet“ heißt: automatisch in der Testumgebung geprüft, mit der genannten Version. Zugesichert wird die Zusammenarbeit nur für getestete Plugins (BE-14).

| Bereich | Plugin | Stand | Was Wir-mittendrin tut |
|---|---|---|---|
| Seiten-Cache | WP Super Cache 3.1.5 | **getestet (6b)** | Formulare funktionieren aus gecachten Seiten, mit und ohne JavaScript; Antworten auf Formulare werden nicht gecacht |
| Seiten-Cache | LiteSpeed Cache | getestet ab Phase 8; bis dahin Header-Cache **emuliert** | sendet `no-cache` bzw. ruft `litespeed_control_set_nocache` für Formular-Antworten |
| SEO | Yoast SEO 28.9 | **getestet (6b)** | eigene Beschreibung, Open Graph und strukturierte Daten aus, keine doppelten Angaben |
| SEO | Rank Math | Phase 8 | wie Yoast (erkannt) |
| SEO | SEOPress, The SEO Framework, All in One SEO | grundsätzlich möglich | erkannt, eigene Angaben aus |
| Einwilligung (Cookies) | Complianz 7.5.9 | **getestet (6b)** | Einstellung „Cookie-Plugin entscheidet“: Einbettungen gehen unverändert an Complianz |
| Einwilligung | Real Cookie Banner | Phase 8 | erkannt |
| Einwilligung | Borlabs Cookie | grundsätzlich möglich (kostenpflichtig, nicht in der CI) | erkannt |
| E-Mail-Versand | WP Mail SMTP 4.10.5 | **getestet (6b)** | Formularnachrichten gehen über den eingestellten SMTP-Dienst |
| Mehrsprachigkeit | Polylang | Phase 8 | Inhaltstypen und Kategorien übersetzbar gemeldet |
| Mehrsprachigkeit | WPML | grundsätzlich möglich | `wpml-config.xml` im Plugin |
| Sicherung | UpdraftPlus | Phase 8 | – |
| Sicherheit | Wordfence | Phase 8 (Freigabe 13) | – |
| Spenden | GiveWP | grundsätzlich möglich | Filter `wir_mittendrin_donation_providers` ersetzt die Spendenbox |
| Mitgliederverwaltung | kein bestimmtes Plugin (Freigabe 13) | Schnittstelle | Filter `wir_mittendrin_membership_providers` ersetzt das Formular; Aktion `wir_mittendrin_form_submitted` |
| Veranstaltungen | The Events Calendar | grundsätzlich möglich | Filter `wir_mittendrin_event_registration_providers` |
| Shop | WooCommerce | nach 1.0 | – |

Nicht nachgebaut werden: Cookie-Banner, SEO-Plugin, Zahlungsabwicklung, Mitgliederverwaltung, SEPA (Plan §3, A42.13/14).
