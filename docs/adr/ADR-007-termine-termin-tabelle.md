# ADR-007: Veranstaltungen als Inhaltstyp mit eigener Termin-Tabelle

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 13, 29.11.2026; umgesetzt in 6a, Blöcke laut ADR-034) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Plugin (Modul Veranstaltungen, Blöcke `event-list`, `event-calendar`, `event-ics`) |

## Kontext

- PA 20 (Veranstaltungen) inkl. wiederkehrender Termine, kommender Termine und Kalenderansicht; die Kalender-Monatsansicht ist laut E6 verbindlicher Bestandteil (darf nicht dauerhaft entfernt werden).
- PA 32 (Performance).

## Entscheidung (Vorschlag)

- Inhaltstyp `vw_event` mit Meta `start`/`end` (lokales Datum und Uhrzeit + `timezone` als IANA-Zeitzone), `all_day`, Ort, Veranstalter, Kosten, Anmeldung, `status` (geplant, abgesagt, verschoben, ausgebucht → schema.org eventStatus), `recurrence` (Regelobjekt: Frequenz, Intervall, Wochentage, bis/Anzahl, Ausnahmedaten) – eigene Wiederholungsregeln als **Teilmenge von RRULE**.
- Eigene Tabelle `{prefix}vw_event_occurrences` (event_id, start_utc, end_utc, is_exception; Index auf start_utc), beim Speichern für ein rollierendes Fenster von 24 Monaten neu berechnet; ein täglicher Cron verlängert das Fenster.
- Einzeltermine einer Serie können „abgelöst“ werden: eigener Beitrag mit Verweis auf die Serie + Ausnahmedatum.
- Zeitzonen/Sommerzeit: Berechnung mit `DateTimeImmutable` + `wp_timezone()`; ICS mit `VTIMEZONE` bzw. TZID.
- Datenbankzugriff nur über `$wpdb->prepare()`, Tabelle über `dbDelta` + Versions-Migration (Plan 13).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Nur Post-Meta + Meta-Abfragen | verworfen: Wiederholungen, „kommende Termine“ und Kalenderansichten lassen sich darüber nicht performant und korrekt abbilden (Plan 7) |
| The Events Calendar als Lösung | nicht als Kern gewählt; bleibt als „grundsätzlich mögliche“ Alternative/Integration (ADR-015) |

## Konsequenzen

**Positiv**
- Performante Abfragen kommender Termine und Monatsansichten.
- Nachvollziehbare, bearbeitbare Ausnahmen in Serien.

**Negativ / Risiken**
- Eigene Tabelle: Migrationen, Uninstall-Verhalten (Daten nur auf ausdrücklichen Wunsch löschen, Plan 7) und Backup-Hinweise nötig.
- Abgeleitete Daten müssen mit den Beiträgen synchron bleiben (Neuberechnung bei Speichern, Cron).
- RRULE-Teilmenge: nicht jede Regel aus externen Kalendern ist abbildbar.

## Offene Punkte und Validierung

- Genaue RRULE-Teilmenge: offen (Phase 6).
- PHPUnit: Wiederholungsregeln mit Sommerzeit-Grenzfällen, ICS (Plan 20); Phase 6 Abnahme „Sommerzeit-Tests grün“. Test-IDs noch zu vergeben.
- Nutzertest-Szenario 9 (Veranstaltung erstellen): `T-USER-09`.

## Verweise

- Plan Abschnitte 7, 12, 13, 16, 20, 22
- Projektauftrag Abschnitte 20, 32; Ergänzung E6
- Verwandt: ADR-015
