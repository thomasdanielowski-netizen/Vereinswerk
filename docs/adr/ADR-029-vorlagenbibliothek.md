# ADR-029: Vorlagenbibliothek, Seitenaufbau-Erweiterungen und Editor-Hilfen

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 9, 28.11.2026; vorgeschlagen in Phase 4b-2) |
| Datum | 28.11.2026 |
| Entscheider | Projektteam |
| Betrifft | `themes/wir-mittendrin/inc/Editor/PatternLibrary.php`, `inc/Editor/pattern-meta.php`, `patterns/`, `src/editor/library*.js`, `src/editor/page-structure.js`, `src/editor/checks.js`, `src/editor/prepublish.js` |

## Kontext

- Plan §9.1–9.3 und E01, E03, E04, A09, A10:
  - visuelle Vorlagenbibliothek mit Kategorien, Suche, Favoriten, „Zuletzt verwendet“, eigenen Vorlagen, Vorschau im aktiven Design, Einfügen in wenigen Klicks, Hinweis bei fehlendem Modul
  - Vererbungsanzeige „betrifft N Elemente“
  - Hinweise vor dem Veröffentlichen
- ADR-016 (Seitenaufbau ohne zweites Datenmodell), ADR-019 (Vererbung), ADR-013 (Einsteigermodus), ADR-026 (Bausteine).

## Entscheidung

1. **Inhalt im Core-Register, Metadaten daneben.**
   - Vorlagen sind gewöhnliche Theme-Muster (`patterns/*.php`, englische Quelltexte, übersetzt).
   - `PatternLibrary` ergänzt Kategorie-Reihenfolge, Einsatzbeispiel und benötigtes Modul (`pattern-meta.php`) und ist über `wir_mittendrin_pattern_library` erweiterbar.
   - Jeder Abschnitt trägt seinen Namen (`metadata.name`), damit der Seitenaufbau „Drei Karten mit Bild“ statt „Gruppe“ zeigt.
   - Startseiten-Aufbauten verweisen auf Abschnitte (`core/pattern`) und werden für Inhalte serverseitig aufgelöst.
2. **Eigenes Modal statt Core-Inserter** für „Abschnitt hinzufügen“:
   - Kategorien, Suche über Titel, Beschreibung, Einsatz und Suchbegriffe (Umlaute vereinheitlicht)
   - Favoriten und Verlauf im Benutzer-Meta `wir_mittendrin_library`
   - „Meine Vorlagen“ = eigene `wp_block` (unsynchronisiert, „Als Vorlage speichern“ im Seitenaufbau)
   - Vorschau mit `BlockPreview` im aktiven Design, erst gerendert, wenn die Kachel sichtbar wird
   - große Vorschau für 1280, 768 und 390 px
   - Einfügen unter dem gewählten Abschnitt; Blöcke werden vorher geklont (eigene `clientId`s)
   - Der Core-Inserter bleibt erreichbar; die Wir-mittendrin-Kategorien erscheinen auch dort.
3. **Statische Vorschaubilder je Design** (A09.02, E03.02) folgen mit dem vollen Mustersatz in Phase 5; bis dahin ist die Live-Vorschau maßgeblich.
4. **Modulsperre:** Ein Eintrag mit `module` ist ohne Begleitplugin oder bei ausgeschaltetem Modul gesperrt, mit Erklärung und (für Administratoren) Link zu „Modul einschalten“.
5. **Layoutschutz im Einsteigermodus (A06.10)** über den Bearbeitungsmodus des Block-Editors (`setBlockEditingMode( id, 'contentOnly' )`) für die Abschnitte der obersten Ebene:
   - **ohne Änderung am gespeicherten Inhalt**
   - abschaltbar im Seitenaufbau, gemerkt in den Editor-Einstellungen
   - gilt **nur im Einsteigermodus**; im Expertenmodus wirkt er nie, auch wenn die gemerkte Einstellung „an“ ist, und der Schalter erscheint dort nicht
   - Verschieben, Duplizieren, Ausblenden und Löschen laufen weiter über den Seitenaufbau.
6. **Vererbung im Editor:**
   - Das Panel „Gestaltung dieses Elements“ zeigt bei Stil-Elementen „Elemente mit diesem Stil: N (auf M Seiten)“ aus dem Verwendungsindex und verlinkt zur globalen Einstellung.
   - Der Link aus „Boxen“ (`vw_panel=gestaltung&vw_style=…`) wählt das Element nach dem Laden des Editors aus.
7. **Hinweise vor dem Veröffentlichen** (`PluginPrePublishPanel`) aus reinen Funktionen (`checks.js`):
   - fehlende Alternativtexte, Platzhalterbilder aus Vorlagen
   - Überschriftenhierarchie (übersprungene Ebenen, weitere H1, leere Überschriften)
   - Links ohne Ziel, PDF-Links
   - Kontrast eigener Farben, sehr lange Absätze
   - Sie **blockieren nie**; „Zeigen“ wählt den Block aus.
   - Bildhinweise (Dateigröße, Breite, Format) erscheinen direkt am Bild-Block.
8. **Hinweis im Website-Editor** (Q1.05): Liegt ein Wir-mittendrin-Entwurf vor, erscheint eine dauerhafte Meldung mit Link zur Verwaltung.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Core-Inserter (Tab „Muster“) weiter nutzen | verworfen: keine Favoriten, keine Einsatzbeispiele, keine Modulsperre, für Laien zu dicht (E03) |
| Eigenes Muster-Register mit eigenem Inhalt | verworfen: doppelte Datenhaltung; Core-Muster funktionieren auch im Site Editor und ohne Wir-mittendrin-Code |
| Layoutschutz über `templateLock: contentOnly` im Inhalt | verworfen: ändert gespeicherte Daten und gilt dann auch für Experten |
| Prüfungen als Sperre vor dem Veröffentlichen | verworfen: Vereinsalltag darf nicht blockiert werden; Hinweise genügen (Q5) |

## Konsequenzen

**Positiv**
- Die Bibliothek zeigt sofort, wie ein Abschnitt im eigenen Design aussieht; eingefügt wird mit Rückgängig, Autospeichern und Revisionen des Editors.
- Prüfungen sind ohne Browser testbar (Vitest `checks.test.js`, `library-model.test.js`).

**Negativ / Risiken**
- `BlockPreview` je Kachel kostet Rechenzeit; mit dem vollen Mustersatz (Phase 5) werden statische Vorschaubilder nötig.
- Im Einsteigermodus lassen sich innerhalb eines geschützten Abschnitts keine neuen Blöcke einfügen, solange der Schutz aktiv ist (bewusst; Schalter im Seitenaufbau).

## Offene Punkte und Validierung

- Vitest: `checks.test.js`, `library-model.test.js`
- PHPUnit: `AssistantTest` (Bibliothek)
- E2E:
  - `library.spec.js`, `editor-help.spec.js`, `referenzpfade.spec.js`
  - Chromium, Firefox, WebKit
- Visuell: `patterns.visual.js` (4 Designs, 390 px Pixelvergleich, 1440 px Sichtprüfung)
- Nutzertest-Szenarien 13, 14, 15, 18, 19 (Runde 1, vorbereitet)

## Fortschreibung Phase 5a (28.11.2026)

- **Umfang:** 74 Vorlagen in der Bibliothek (vorher 18): 71 Abschnitte und 3 Startseiten; neu sind 18 Boxen, 10 Hero-Layouts, 14 weitere Abschnitte, Galerien, Slider und Kennzahlen. Dazu kommen 20 Muster für Kopf-, Fußbereich und Systemseiten, die nicht in der Bibliothek erscheinen.
- **Kategorien** ergänzt: „Informationen“, „Medien“, „Beiträge“, „Kleine Elemente“; „Banner“ heißt jetzt „Hero und Banner“.
- **Sperrgrund `plugin`:** Muster mit Blöcken des Begleitplugins (Slider, Vorher-Nachher, Galerie-Filter, Kennzahl) werden ohne Plugin automatisch gesperrt (`PatternLibrary::missing_blocks`, ADR-031 Nr. 8). Ein Eintrag in `pattern-meta.php` ist dafür nicht nötig.
- **Prüfung der Muster:** `tools/patterns/check-patterns.cjs` lädt jedes Muster im Editor und vergleicht gespeichertes mit erwartetem Markup (keine „ungültigen Blöcke“). Die Muster entstehen aus Generatoren (`tools/patterns/gen_*.py`), damit Markup, Metadaten und Übersetzungen zusammenpassen.

## Verweise

- Plan §9, §9.1–9.3
- E01, E03, E04, A06.09/10, A09.01/02, A10.01/02, A14.31/32, A29.25–27, Q1.05
- ADR-013, ADR-016, ADR-019, ADR-026, ADR-028
