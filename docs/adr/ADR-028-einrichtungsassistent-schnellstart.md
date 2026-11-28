# ADR-028: Einrichtungsassistent und Schnellstart

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** (Phase 4b-2, 28.11.2026); Bestätigung mit der Freigabe von 4b-2 |
| Datum | 28.11.2026 |
| Entscheider | Projektteam |
| Betrifft | `themes/wir-mittendrin/inc/Admin/Assistant.php`, `inc/Admin/QuickStart.php`, `src/admin/screens/assistant.js`, `src/admin/screens/quick-start.js` |

## Kontext

- Plan §11 und A07: Einrichtungsassistent mit 13 Punkten, Fortschritt, „Überspringen“, „Später fortsetzen“, erneut startbar; angeboten, nicht erzwungen; überschreibt nie etwas; Seiten als Entwurf.
- Schnellstarts: 2–4 Schritte, Ende in einem Entwurf mit passender Vorlage.
- Freigabe 8: neun Bildschirme wie im freigegebenen Entwurf 4a, die alle 13 Punkte abdecken.
- Grundsatz aller Phasen: Nichts wird ungefragt veröffentlicht (A35.10, ADR-027).

## Entscheidung

1. **Zustand statt sofortiger Änderung.**
   - Die Auswahl des Assistenten liegt bis zum Abschluss im Option-Wert `wir_mittendrin_setup` (Status `new`, `in_progress`, `done`, `dismissed`; Schritt; erledigte und übersprungene Schritte; Auswahl).
   - „Weiter“, „Überspringen“ und „Später fortsetzen“ speichern nur diesen Zustand; an der Webseite ändert sich nichts.
   - Die Zusammenfassung zeigt, was geschehen wird, und bietet die Vorschau des gewählten Designs.
2. **Abschluss als ausdrückliche Handlung.** „Einrichtung abschließen“ ist die Zustimmung; der Server führt die Schritte in fester Reihenfolge aus:
   - zuerst eine Design-Sicherung (`DesignManager::backup`, wiederherstellbar unter Werkzeuge)
   - Vereinsdaten nur mit geänderten, nicht leeren Werten
     - Liegt bereits ein Entwurf vor, kommen die Angaben in diesen Entwurf und werden **nicht** veröffentlicht – fremde Entwurfsänderungen werden nie mitveröffentlicht.
   - Titel der Webseite nur auf Wunsch; Logo nur, wenn gewählt
   - Design, Farbset und Schriftpaar; bei offenem Gestaltungsentwurf unterbleibt das mit Hinweis
   - Seiten als **Entwurf**; vorhandene Seiten werden erkannt (Slug, Titel, Datenschutzseite) und nie verändert – Wahl „Vorhandene verwenden“ oder „Zusätzlich neu anlegen“
   - Menü: vorhandenes Menü wird ergänzt oder in Ruhe gelassen, nie ersetzt; ohne Menü wird eines angelegt. Links auf Entwürfe zeigt WordPress erst nach dem Veröffentlichen.
   - neue Startseite als Entwurf; sie wird erst **beim Veröffentlichen** zur Startseite (`_wir_mittendrin_front_candidate`, `transition_post_status`)
   - Das Ergebnis jedes Schritts kommt als Liste zurück (ok / Entwurf / Fehler) und wird angezeigt.
3. **Inhalte in der Sprache der Webseite.**
   - Seitentitel und Vorlagentexte entstehen mit `switch_to_locale( WPLANG )`, nicht in der Sprache der angemeldeten Person.
   - Das Theme lädt dafür seine Übersetzung beim Sprachwechsel nach (`Setup::reload_textdomain`).
   - Vorlagen werden für Inhalte frisch aus der Datei gelesen (`PatternLibrary::content`), weil das Core-Register sie in der Sprache der ersten Abfrage vorhält.
4. **Angeboten, nicht erzwungen.**
   - Nach der Theme-Aktivierung: Status `new`, ein einmaliger Hinweis auf der Theme-Seite, eine Karte in der Übersicht.
   - Keine Umleitung, nichts wird angelegt.
   - „Assistent erneut starten“ in Übersicht und Hilfe setzt nur den Fortschritt zurück.
5. **Schnellstart als Vollbild-Abläufe** (`/schnellstart/startseite|seite|beitrag|navigation`):
   - Jeder Ablauf endet in einem Entwurf und öffnet den Editor mit Seitenaufbau und einer einmaligen Einführung (`vw_tour`).
   - Die Navigation hängt Seiten an das vorhandene Menü an.
   - Rechte: Startseite = Verwaltung; Seite und Beitrag = Inhalte (`edit_pages` bzw. `edit_posts`); Navigation = Gestaltung.
6. **Markierung** aller vom Assistenten und Schnellstart angelegten Inhalte (`_wir_mittendrin_setup_page`), damit Testwerkzeuge (Startzustand „Leer“) gezielt nur diese entfernen können.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Jeder Schritt schreibt sofort in Entwürfe der Bereiche | verworfen: Designwechsel und Seiten lassen sich nicht sinnvoll als Entwurf führen; Mischzustände wären schwer erklärbar |
| 13 einzelne Bildschirme wie im Wortlaut A07 | verworfen (Freigabe 8): mehr Klicks, freigegebener Entwurf hat 9 |
| Startseite sofort als statische Startseite eintragen | verworfen: würde einen Entwurf zur sichtbaren Startseite machen (leere Startseite für Besucher) |
| Assistent nach Aktivierung automatisch öffnen | verworfen: „angeboten, nicht erzwungen“; stört Administratoren bestehender Seiten |

## Konsequenzen

**Positiv**
- Abbrechen ist jederzeit folgenlos; der Abschluss ist umkehrbar (Sicherung, Entwürfe, Revisionen).
- Bestehende Webseiten werden nicht beschädigt (PHPUnit `AssistantTest`, E2E `setup-assistant.spec.js`).

**Negativ / Risiken**
- Die Vorschau in der Zusammenfassung zeigt das gewählte Design mit den veröffentlichten Inhalten; Farbset und Logo erscheinen dort noch nicht (Abweichung vom Wortlaut A07.14, in der Zusammenfassung benannt).
- Projekte und Termine fehlen in der Seitenauswahl, bis es die Module gibt (Phase 6).

## Offene Punkte und Validierung

- PHPUnit `AssistantTest` (11)
- E2E `setup-assistant.spec.js`, `quick-start.spec.js`, `referenzpfade.spec.js`
- axe in `a11y.spec.js`
- Nutzertest-Szenario 01 (Runde 1, vorbereitet)

## Verweise

- Plan §11, §10.1, §20
- A07, E05.08, E01.16
- ADR-005, ADR-020, ADR-027, ADR-029
- Freigabe 8
