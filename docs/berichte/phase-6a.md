# Phasenbericht Teilphase 6a – Inhaltsmodule

| Feld | Wert |
|---|---|
| Phase | 6a – erster Teil von Phase 6 „Module“ (Plan §6.2, §7, §12, §13.2, §17, §22; Plan „Teilphase 6a“ mit Freigabe 12) |
| Zeitraum | 28.–29.11.2026 |
| Branch | `claude/phase-6a-module` (von `claude/phase-5b-seiten`) |
| Stand | Version **0.7.0**; CI: siehe Abschnitt 4 |
| Verfasst von | Claude (Projektteam) |
| Freigabe von 6a | ausstehend |

> **Hinweis zum Teststatus:** Alle Tests in diesem Bericht sind automatisiert und laufen in nachgebildeten Browsern (Chromium, Firefox, WebKit) – „emuliert“. Es gab keine Tests mit Menschen, keine Screenreader-Stichproben und keine echten Geräte.

---

## Kurzfassung

- **Vier Module im Begleitplugin:** Förderprojekte, Veranstaltungen, Team und Vorstand, Partner und Sponsoren – jeweils einzeln abschaltbar, mit eigenem Inhaltstyp, Kategorien, eigenen Rechten und Angaben rechts im Editor. Ausgeschaltet verschwinden sie aus Verwaltung und Webseite; die Inhalte bleiben gespeichert.
- **Veranstaltungen** mit lokaler Zeit und Zeitzone, Wiederholungen (mit Beschreibung in Worten), einzelnen Ausfällen und einzeln bearbeitbaren Terminen, Kalenderdatei (ICS) und einem **Monatskalender ohne JavaScript** (Freigabe 12). Die Sommerzeit-Fälle sind mit PHPUnit abgesichert.
- **Kontaktdaten von Personen** erscheinen nur nach Freigabe – auch nicht in der öffentlichen REST-API.
- **Theme:** 19 neue Abschnitte, 5 Seitenvorlagen (Vorstand, Team, Förderprojekte, Veranstaltungskalender, Partner und Sponsoren), Detailseiten und Übersichten in allen vier Designs. Die Projekt-, Termin-, Personen- und Partnerboxen aus Phase 5 werden in ganzen Seiten automatisch gefüllt, sobald das Modul an ist.
- **Verwaltung:** Übersicht mit aktuellen Projekten und kommenden Terminen, drei neue Schnellstart-Abläufe, **Beispielinhalte** zum Ausprobieren, die sich wieder entfernen lassen (geänderte bleiben).
- **Tests:** PHPUnit 209 Tests (Abdeckung der Modul-Logik **87,6 %** in der CI, Ziel ≥ 80 %), Vitest 81, E2E neu `module.spec.js`, visuelle Prüfung der Modulseiten in 4 Designs × 5 Breiten.
- **Gefundene Fehler**, u. a.: Wiederholungen, die vor Jahren begonnen haben, hätten ihre künftigen Termine verloren; URL-Teile hingen von der Sprache der angemeldeten Person ab (Links aus der Verwaltung führten ins Leere). Beides behoben (Abschnitt 5).

---

## 1. Umgesetzte Funktionen

### 1.1 Webseite (Bildschirmfotos, Beispielinhalte, 1440 px bzw. 390 px, emuliert in Chromium)

| Bild | Inhalt |
|---|---|
| ![Projekt](phase-6a/01-projekt-gemeinschaft.jpg) | Projektseite (Gemeinschaft): Status und Kategorie, Titelbild, Beschreibung, „Auf einen Blick“ mit Finanzierungsstand, Zeitraum, Partnern, Ansprechperson, Links und Spendenknopf; weitere Projekte |
| ![Förderprojekte](phase-6a/02-foerderprojekte-klarheit.jpg) | Seitenvorlage „Förderprojekte“ (Klarheit): hervorgehobenes Projekt, alle Projekte mit Filter nach Kategorie und Status, Spendenaufruf |
| ![Veranstaltung](phase-6a/03-veranstaltung-lebensfreude.jpg) | Veranstaltungsseite (Lebensfreude): Datum, Uhrzeit, Ort, Kosten, Anmeldung, Ansprechperson, „In den Kalender übernehmen (ICS)“ |
| ![Kalender](phase-6a/04-kalender-tradition.jpg) | Seitenvorlage „Veranstaltungskalender“ (Tradition): hervorgehobener Termin, nächste Termine, Monatskalender, Rückblick |
| ![Kalender Smartphone](phase-6a/07-kalender-smartphone.jpg) | Kalender bei 390 px: nur Tage mit Terminen, untereinander |
| ![Team](phase-6a/05-team-gemeinschaft.jpg) | Seitenvorlage „Team“: Team als Raster, Teamkarussell, Einladung; Kontaktdaten nur bei freigegebenen Personen |
| ![Partner](phase-6a/06-partner-lebensfreude.jpg) | Seitenvorlage „Partner und Sponsoren“: gleichmäßiges Logoraster, Partnerkarten mit Webseite |

### 1.2 Verwaltung und Editor

| Bild | Inhalt |
|---|---|
| ![Übersicht](phase-6a/08-uebersicht-projekte-termine.jpg) | Übersicht: „Aktuelle Projekte“ und „Kommende Veranstaltungen“ mit „Projekt hinzufügen“ und „Veranstaltung anlegen“ (A08.06/07/16/17) |
| ![Editor](phase-6a/09-editor-termin.jpg) | Veranstaltung im Editor: Wiederholung mit Wochentagen, Ende, Beschreibung in Worten, nächste Termine mit „Ausfallen lassen“ und „Einzeln bearbeiten“ (Verwaltung im Test auf Englisch) |
| ![Module](phase-6a/10-module-beispielinhalte.jpg) | Webseite verwalten › Module: Schalter je Modul und „Beispielinhalte anlegen/entfernen“ |

- **Angaben im Editor** je Inhaltstyp: Projekt (Status, Zeitraum, Finanzierung in Euro, Spendenlink, Hervorhebung, Ansprechperson, beteiligte Partner, Links, Galerie), Veranstaltung (ganztägig, Beginn, Ende, Zeitzone, Status, Ort, Adresse, Veranstalter, Ansprechperson, Kosten, Anmeldung, Plätze, Hervorhebung; Wiederholung), Person (Funktion, E-Mail, Telefon mit getrennter Freigabe, eigene Seite), Partner (Webseite, Verlinkung, Hervorhebung). Hinweise bei widersprüchlichen Angaben (Ende vor Beginn, Wiederholung endet vor dem ersten Termin, Link ohne https).
- **Schnellstart:** „Mein erstes Förderprojekt“, „Meine erste Veranstaltung“, „Mein erstes Vorstandsmitglied“ (A07.22/25/26) – zwei bis drei Fragen, dann ein Entwurf im Editor.
- **Reihenfolge** von Personen und Partnern: „Seiten-Attribute › Reihenfolge“ und „Nach oben/Nach unten“ in der Liste (Tastatur).
- **Vorlagenbibliothek:** neue Kategorie „Projekte, Termine und Team“ (19 Abschnitte, 2 Inhaltsvorlagen für neue Projekte und Veranstaltungen); fünf Seiten in „Seiten“; 26 neue Vorschaubilder (139 insgesamt, 0,75 MB). Ohne Plugin oder mit ausgeschaltetem Modul sind die Vorlagen gesperrt.

### 1.3 Serverseite und Schnittstellen

- Modulsystem (`ModuleInterface`), eigene Rechte je Inhaltstyp, typisierte Metadaten mit Rechteprüfung, feste Projektstatus und Personengruppen in der Sprache der Webseite (ADR-034).
- Termin-Tabelle `{prefix}vw_event_occurrences` mit 24-Monats-Fenster und täglichem Cron; Wiederholungsregeln als RRULE-Teilmenge; ICS mit VTIMEZONE (ADR-007).
- Abfrage-Loop-Erweiterungen (`wmScope`, `wmFeatured`, `wmStatus`, `wmGroup`, `wmRelated`), GET-Filter, dynamische Blöcke „Angaben“, „Finanzierungsstand“, „Veranstaltungskalender“, „Filter“.
- REST: Terminserien (`/events/{id}/occurrences|skip|detach`), Beispielinhalte (`/samples`). Erweiterungspunkt `wir_mittendrin_event_registration_providers` für Anmelde-Plugins (A20.30), `wir_mittendrin_cockpit_data`.
- Fallback-Templates für fremde Block-Themes; schema.org-Event nur ohne erkanntes SEO-Plugin; Partner-Einzelseiten leiten zur Übersicht; Personen ohne eigene Seite: 404 und nicht in der Sitemap.
- Deinstallation mit ausdrücklicher Wahl entfernt Moduldaten, Tabelle und Rechte; ohne Wahl bleibt alles.

### 1.4 Dokumentation und Projektpflege

- ADR-034 (neu, vorgeschlagen), ADR-007 (umgesetzt), `docs/entwickler/schnittstellen.md` (Inhaltsmodule), CHANGELOG 0.7.0, readme-Dateien, Testinstallation, Lizenzregister (Bilder der Beispielinhalte), Testkatalog „Ergebnisse 6a“, Backlog und Matrix.

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| Übersichten als Core-Abfrage-Loop mit Zusatzschlüsseln statt eigener Listen-Blöcke | in jedem Design gestaltet, im Editor bekannt, Vorlagen statt Code | ADR-034 Nr. 3, PHPUnit `EventsTest`, `ContentModulesTest` |
| **Abweichung:** kein `event-list`- und kein `event-ics`-Block (Plan §12) | Abfrage-Loop mit `wmScope` zeigt eine Karte je Veranstaltung mit ihrem nächsten Termin; die Kalenderdatei ist eine Angabe im Block „Angaben“ | ADR-034 Nr. 3 |
| Ein Block „Angaben“ für alle vier Inhaltstypen | eine Stelle für Datum/Uhrzeit, Wiederholung, Freigabe von Kontaktdaten; leere Angaben entfallen | ADR-034 Nr. 4 |
| Rechnen in lokaler Zeit der Veranstaltung, dann UTC | 19 Uhr bleibt 19 Uhr über die Zeitumstellung; nicht vorhandene Zeit (02:30 Ende März) → 03:30, doppelte (Ende Oktober) → Winterzeit | `RecurrenceTest` |
| Kalender serverseitig mit `?wm-month=` | ohne JavaScript, jede Monatsseite cachebar (Freigabe 12) | `EventsTest`, T-E2E-EVENT-CALENDAR |
| Kontaktdaten: REST-Antwort ohne `edit_post` gefiltert | Freigabe gilt auf allen Wegen, nicht nur in der Ausgabe | T-SEC-PERSON-DATA |
| URL-Teile in der Sprache der Webseite | Permalinks gleich für alle, unabhängig von der Sprache der Verwaltung | ADR-034 Nr. 9 |
| **Abweichung:** Reihenfolge per Schaltflächen statt Ziehen | bedienbar mit Tastatur und ohne JavaScript; Ziehen in der WordPress-Liste wäre eigene Bibliothek | ADR-034 Nr. 10, T-E2E-PARTNER |
| Beispielinhalte mit Fingerabdruck | nur Unverändertes wird entfernt (ADR-021) | `ContentModulesTest` |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| PHPUnit | 209 Tests (neu: `RecurrenceTest` 17, `EventsTest` 17, `ModulesTest` 12, `ContentModulesTest` 16, `ThemeModulesTest` 7); Abdeckung der Modul-Logik mit pcov | automatisiert |
| Vitest | 81 Tests (neu: `recurrence.test.js` 5) | automatisiert |
| E2E neu (Chromium, Firefox, WebKit) | `module.spec.js` mit 6 Tests (× 3 Engines): Schnellstart Projekt mit Panel im Editor, Wiederholung im Editor mit Klartext und Terminliste, Detailseite und ICS, Kalender und Filter **ohne JavaScript**, Kontaktdaten nur mit Freigabe (Seite und REST), Reihenfolge per Tastatur, Modul aus/an | automatisiert, emuliert |
| E2E angepasst | `quick-start` (acht Abläufe) | automatisiert, emuliert |
| T-VIS-ARCHIVES / T-VIS-LOGOS (`modules.visual.js`) | 5 Modul-Seitenvorlagen, 5 weitere Abschnitte, Projekt-, Veranstaltungs- und Personenseite, Projekt mit Extremtexten, zwei Übersichten × 4 Designs × 5 Breiten (1440/1024/768/390/320): Überlauf, fremde Hosts; axe bei 1440 und 390; genau eine H1, keine Ebenensprünge; Pixelvergleich 390 px; Termine fest auf 2030 | automatisiert, emuliert |
| Bestehende Prüfungen | Lint, PHPCS, PHPStan (PHP 8.3–8.6), Kontrast, Theme- und Plugin-Check, Paketbau, UX-Entwurf, Projektprüfungen mit Vorschaubildern, Vorlagen-Prüfung (167 Muster gültig) | automatisiert |
| Screenreader, echte Geräte, Designbewertung, Nutzertests | – | **nicht durchgeführt** |

---

## 4. Testergebnisse

CI_ERGEBNISSE

---

## 5. Gefundene und behobene Fehler

| Fehler | Fundstelle | Status |
|---|---|---|
| Wiederholte Veranstaltungen brachen nach 500 Terminen **ab Beginn** ab – ein täglicher Termin seit zwei Jahren oder ein wöchentlicher seit zehn Jahren hätte keine künftigen Termine mehr gehabt | PHPUnit `EventsTest` (Fenster) | behoben: Berechnung beginnt kurz vor dem Zeitfenster; Test mit Serie seit 2000 |
| URL-Teile der Inhaltstypen hingen von der Sprache der angemeldeten Person ab (Verwaltung Englisch, Webseite Deutsch: Links aus der Verwaltung führten zu „Seite nicht gefunden“) | E2E | behoben (`Content::slug()`), E2E |
| Feste Projektstatus und Personengruppen erschienen in der Sprache, in der sie angelegt wurden („Ongoing“ auf einer deutschen Webseite) | Durchsicht der Vorschaubilder | behoben (Namen zur Laufzeit übersetzt) |
| Partnerlogos leer: Abfrage-ID 91 war schon von der Beitragsseite belegt (ähnliche Beiträge) | Sichtprüfung | behoben (eigene Nummernbereiche, im Generator dokumentiert) |
| Übersichten: Einträge als H3 direkt unter der H1 (Ebenensprung) | T-VIS-ARCHIVES | behoben (H2) |
| Slider: bei vielen Slides ragte die Punkte-Navigation bei 320 px über den Rand | T-VIS-ARCHIVES | behoben (Umbruch) |
| Hauptpanel der Angaben war im Editor zugeklappt | E2E | behoben (öffnet sich beim Laden) |
| Namensraum-Fehler in der Abfrage-Erweiterung (Detailseiten leer) | Sichtprüfung | behoben |
| Fortschrittsbalken zeigte bei 0 % einen kleinen Balken | Code-Durchsicht | behoben (nur echte Werte) |

---

## 6. Verbleibende Einschränkungen

- **Abweichungen vom Plan 6a** (ADR-034): keine eigenen Blöcke `event-list`/`event-ics`; Reihenfolge per Schaltflächen statt Ziehen; ein Abfrage-Loop mit `wmScope` zeigt im **Editor** die Veranstaltungen nach Veröffentlichungsdatum (auf der Webseite nach Termin).
- **Kalenderdatei:** je Termin eine Datei; ganze Serien als Abonnement gibt es nicht.
- **Uhrzeiten:** Die Webseite nutzt das Zeitformat aus „Einstellungen › Allgemein“; in der lokalen Testumgebung ist das „7:00 pm“ – auf einer deutschen Installation „19:00 Uhr“.
- **Beispielinhalte** stehen nur zur Verfügung, wenn die Module eingeschaltet sind; die vollständigen Demos je Design folgen in Phase 7.
- **Teilphase 6b:** Formulare (Kontakt, Mitgliedsanfrage, Veranstaltungsanfrage), Spendenblock mit QR-Code, Mitgliedschaft, Datenschutz-Einbettungen, SEO-Basis, Integrationen; Schnellstart „Spendenseite“ und „Kontaktseite“ (A07.27/28).
- **Nicht automatisiert prüfbar:** Screenreader, echte Smartphones und Tablets, Designbewertung, Nutzertests (Szenarien 4 und 9 der Nutzertest-Runde 2 sind jetzt möglich; Vorbereitung in 6b).

---

## 7. Offene Anforderungen

BACKLOG_STAND

---

## 8. Nächste Schritte (nach deiner Freigabe)

1. **Teilphase 6b planen:** Formulare mit Umschlagverschlüsselung, Spendenblock, Mitgliedschaft, Datenschutz-Einbettungen, SEO-Basis, Integrationen, Vorbereitung der Nutzertest-Runde 2.

**Bitte prüfen und entscheiden:**
1. **Freigabe von 6a:** Probier auf deiner Testinstallation (ZIP-Pakete 0.7.0 schicke ich mit diesem Bericht): Webseite verwalten › Module › „Beispielinhalte anlegen“, dann die Seitenvorlagen „Förderprojekte“, „Veranstaltungskalender“ und „Team“ über den Schnellstart anlegen; eine Veranstaltung wöchentlich wiederholen und einen Termin ausfallen lassen.
2. **ADR-034:** Einverstanden mit den Abweichungen (Abfrage-Loop statt `event-list`, Kalenderdatei als Angabe statt eigenem Block, Reihenfolge per Schaltflächen statt Ziehen)?
3. **ADR-007:** Die Termin-Tabelle ist umgesetzt; kann sie als „entschieden“ gelten?

---

## 9. Git-Commits (Branch `claude/phase-6a-module`)

GIT_COMMITS
