# ADR-016: Vereinfachte Seitenabschnittsverwaltung „Seitenaufbau“

| Feld | Wert |
|---|---|
| Status | **entschieden: Variante A (Seitenleiste im Block-Editor) mit Direkteinstieg B**; Speicherung des Ausblendens in `metadata.wir-mittendrin.hidden` (Spike S1, 28.11.2026) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme/Plugin-Editor-Erweiterung, Cockpit |

## Kontext

- E1: Der Site Editor darf nicht die einzige Möglichkeit zur Seitengestaltung sein. Gefordert sind für jeden Abschnitt verständliche Bezeichnung, kleine Vorschau, Inhaltszusammenfassung, Bearbeiten, Verschieben per Drag-and-drop und per Tastatur-Schaltflächen, Duplizieren, Ein-/Ausblenden, Löschen nach Sicherheitsabfrage, optional Speichern als Vorlage sowie eine gut sichtbare Schaltfläche „Abschnitt hinzufügen“ (öffnet die Vorlagenbibliothek, E3).
- E1: Bearbeitung muss auf echten Gutenberg-Blöcken basieren; **kein zweites proprietäres Datenmodell**. Integration in den Block-Editor per technischem Prototyp prüfen.
- PA 10 (modularer Seitenbaukasten), PA 35 (Schutz vor Fehlbedienung); E11 Nutzerszenarien 13–15.

## Entscheidung (Vorschlag)

- **Abschnitte = Blöcke der obersten Ebene** in `post_content` (i. d. R. Group/Cover mit Section Style oder eingefügte Patterns).
- Alle Aktionen über die offiziellen Aktionen des Stores `core/block-editor` (`moveBlocksUp/Down`, `moveBlockToPosition`, `duplicateBlocks`, `removeBlocks`, `insertBlocks`, `updateBlockAttributes`); damit greifen Undo/Redo, Autosave, Revisionen und Sperren nativ.
- **Startseite als normale statische Seite**; `front-page.html` rendert deren Inhalt. Der Assistent richtet das ein, ohne Bestehendes zu überschreiben.
- Funktionen je Abschnitt (Plan 9.1): Bezeichnung über `metadata.name`; Vorschau per `BlockPreview` im aktiven Design; abgeleitete Inhaltszusammenfassung; Bearbeiten per `selectBlock` + Scroll; Verschieben per Drag-and-drop und Buttons („Nach oben“, „Nach unten“, „An Position …“) mit `speak()`-Ansage; Duplizieren/Löschen nach Bestätigung; Ein-/Ausblenden bevorzugt über Core-Blocksichtbarkeit, sonst Attribut `wir-mittendrin.hidden` + Filter auf `render_block`; Speichern als Vorlage über `wp_block`.
- **Integrationsvarianten:**
  - **A (bevorzugt):** Panel „Seitenaufbau“ im Block-Editor (`PluginSidebar`/Seitenbereich, im Einsteigermodus standardmäßig geöffnet), direkt auf dem Editor-Store, Live-Vorschau daneben.
  - **B (ergänzend):** Einstieg aus Cockpit bzw. Seitenliste, öffnet den Editor im fokussierten Modus mit diesem Panel; dieselbe Editor-Instanz, keine eigene Speicherlogik.
- Bewertungskriterien: Klickanzahl in den Nutzerszenarien, Zuverlässigkeit (Undo, Autosave, Sperren), Barrierefreiheit, Aufwand und Wartbarkeit gegenüber Core-Änderungen. Deckt der Core-Zoom-out-Modus Teile ab, wird er genutzt.
- Geltungsbereich: Startseite und alle Seiten; bei Beiträgen optional.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Eigenes Datenmodell für Abschnitte (z. B. eigene Meta-Struktur) | verworfen: E1 verbietet ein zweites proprietäres Datenmodell |
| Eigenständige Admin-Seite mit eigener Speicherlogik | verworfen: Variante B nutzt ausdrücklich dieselbe Editor-Instanz, damit Undo, Autosave und Sperren greifen |
| Ausschließlich Core-Zoom-out-Modus | nicht ausgeschlossen: wird genutzt, soweit er Teile abdeckt; Bewertung im Prototyp |

## Konsequenzen

**Positiv**
- Keine Datenmigration, volle Kompatibilität mit Gutenberg, Revisionen und Theme-Wechsel.
- Einfache Bedienung für Einsteiger ohne zweiten Editor.

**Negativ / Risiken**
- Abhängigkeit von Editor-Store-APIs und deren Weiterentwicklung im Core.
- Core-Blocksichtbarkeit ab WP 7.0 muss verifiziert werden (Phase 1b), sonst Fallback-Attribut.
- Performance der Vorschauen bei vielen Abschnitten (lazy Rendering nötig).

## Offene Punkte und Validierung

- **Prototyp Phase 2:** Varianten A/B nach den Bewertungskriterien; Entscheidung als Aktualisierung dieser ADR (Abnahmekriterium Phase 2).
- Phase 1b: Core-Blocksichtbarkeit verifizieren (ADR-002).
- Nutzertests: `T-USER-13` (Startseitenabschnitt hinzufügen), `T-USER-14` (Reihenfolge ändern), `T-USER-15` (Abschnitt ausblenden), `T-USER-19` (versehentliche Layoutänderung korrigieren); Runde 1 nach Phase 4b.

## Ergebnis des Spikes S1 (Phase 2, 28.11.2026)

**Umsetzung:**
- `themes/wir-mittendrin/src/editor/page-structure.js` und `summary.js`
- Kern-Filter `Render/HiddenSections.php`

**Funktionen, alle über die offiziellen Aktionen von `core/block-editor`:**
- Liste der obersten Blöcke mit Name (`metadata.name`), Mini-Vorschau (`BlockPreview`) und Zusammenfassung (Überschrift, Textanfang, Anzahl Bilder/Buttons)
- Hoch/Runter (mit Ansage über `speak()`), natives Drag-and-drop
- Duplizieren, Ausblenden, Löschen mit Bestätigungsdialog
- „Abschnitt hinzufügen“ öffnet den Inserter (Reiter Vorlagen)

**Variantenentscheidung:**
- **Variante A** (Seitenleiste) ist die Hauptlösung. Sie öffnet sich im Einsteigermodus bei Seiten automatisch.
- **Variante B** wird als Direkteinstieg genutzt (`post.php?…&vw_panel=seitenaufbau`) und verwendet dieselbe Editor-Instanz. Es gibt keine zweite Speicherlogik.

**Ausblenden: Speicherort `metadata.wir-mittendrin.hidden` (Variante b) statt eines eigenen Attributs.**
- **Begründung:** `metadata` ist ein Core-Attribut aller Blöcke. Ein eigenes Attribut müsste für jeden Blocktyp registriert werden; ohne aktiven Code würde der Block dann als ungültig markiert. Zusätzliche Schlüssel in `metadata` bleiben beim Bearbeiten, Kopieren und Undo erhalten (E2E).
- **Ausgabe:** Ausgeblendete Abschnitte werden serverseitig **nicht ausgegeben** (`render_block`). Die CSS-basierte Core-Sichtbarkeit aus 7.0 würde dagegen das Markup im DOM belassen.
- **Einschränkung:** Ohne Wir-mittendrin-Theme **und** ohne Plugin sind ausgeblendete Abschnitte wieder sichtbar, weil der Filter im Kern liegt. Das ist dokumentiert.

**Nachweise:**
- E2E `T-E2E-PAGE-STRUCTURE`: Verschieben, Duplizieren, Ausblenden, Löschen (Abbrechen und Bestätigen), Undo und Speichern. Das gespeicherte `post_content` ist reines Core-Block-Markup ohne `wp:wir-mittendrin/`-Blöcke, und der ausgeblendete Abschnitt fehlt im gerenderten Inhalt.
- Vitest: Zusammenfassung, Kürzung und Ausblende-Status.
- Core-Zoom-out-Modus: Er wird als zusätzliche Ansicht nicht ersetzt. Eine Kombination (z. B. „Seitenaufbau“-Kacheln im Zoom-out) wird in Phase 4a/4b bewertet.

**Offene Punkte:**
- Die Miniatur-Vorschauen sind im Prototyp zu klein und teils leer (Skalierung von `BlockPreview`). Gestaltung und Performance (Lazy Rendering) folgen in Phase 4b.
- Bezeichnungen der Abschnitte aus der Vorlagenbibliothek (Phase 5).

## Fortschreibung Phase 4b-2 (28.11.2026)

- **„Abschnitt hinzufügen“** öffnet die eigene Vorlagenbibliothek (ADR-029) statt des Core-Inserters; eingefügt wird unter dem gewählten Abschnitt.
- **Neue Aktionen je Abschnitt:**
  - „Als Vorlage speichern“: unsynchronisierter `wp_block`, erscheint unter „Meine Vorlagen“
  - Einstieg „Eine frühere Version wiederherstellen“ (Revisionen)
- **Layoutschutz im Einsteigermodus** über den Bearbeitungsmodus des Editors (`contentOnly`), ohne Datenänderung, abschaltbar (A06.10).
- **Öffnen:** Im Einsteigermodus öffnet sich der Seitenaufbau bei Seiten jetzt zuverlässig – erst, wenn der Editor den Beitragstyp kennt (vorher zu früh geprüft).
- **Abschnittsnamen** kommen aus `metadata.name` der Vorlagen.
- **Offen:** Die Miniaturen der Abschnitte bleiben klein; die Bibliothek rendert ihre Vorschauen erst, wenn sie sichtbar werden.

## Fortschreibung Phase 5a (28.11.2026)

- **Abschnittsoptionen (A10.42–56) über Core-Unterstützungen:** Hintergrund, Bild, Abstände, Breite, Ausrichtung, Rahmen, Ecken, Sichtbarkeit pro Gerät und responsive Stile kommen aus Core 7.1; es gibt keine eigenen Regler dafür. Neu ist nur die Animation je Abschnitt (ADR-032).
- **Einsteigermodus (ADR-013):** Die Liste der erlaubten Blöcke ist um die Registerkarten (`core/tab-list`, `core/tab-panels`, `core/tab-panel`) und die Bausteine der Beitragsübersicht (`core/query` mit Kindblöcken) ergänzt, damit Vorlagen aus der Bibliothek auch im Einsteigermodus vollständig bearbeitbar sind.
- **Layoutschutz** aus 4b-2 gilt unverändert für alle neuen Abschnittsmuster (Hero, Boxen, Abschnitte, Galerien, Slider): Im Einsteigermodus sind nur Inhalte änderbar (A34.20/21). Ein `templateLock` im Muster ist deshalb nicht nötig.
- **Box-Darstellung (A13.20–33):** Panel „Box-Darstellung“ (`src/editor/box-panel.js`) mit Ecken, Lage von Bild/Icon und „gleich hohe Boxen“; die Oberfläche (Rahmen, Fläche, Schatten, schlicht) bleibt bei den Blockstilen.

## Verweise

- Plan Abschnitte 9, 9.1, 9.2, 20, 22 (Phase 2, 4b)
- Projektauftrag Abschnitte 10, 35; Ergänzungen E1, E3, E11
- Verwandt: ADR-002, ADR-013, ADR-019
