# ADR-016: Vereinfachte Seitenabschnittsverwaltung „Seitenaufbau“

| Feld | Wert |
|---|---|
| Status | **Spike in Phase 2 ausstehend** (technischer Prototyp, Varianten A/B) |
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
- Funktionen je Abschnitt (Plan 9.1): Bezeichnung über `metadata.name`; Vorschau per `BlockPreview` im aktiven Design; abgeleitete Inhaltszusammenfassung; Bearbeiten per `selectBlock` + Scroll; Verschieben per Drag-and-drop und Buttons („Nach oben“, „Nach unten“, „An Position …“) mit `speak()`-Ansage; Duplizieren/Löschen nach Bestätigung; Ein-/Ausblenden bevorzugt über Core-Blocksichtbarkeit, sonst Attribut `vereinswerk.hidden` + Filter auf `render_block`; Speichern als Vorlage über `wp_block`.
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

## Verweise

- Plan Abschnitte 9, 9.1, 9.2, 20, 22 (Phase 2, 4b)
- Projektauftrag Abschnitte 10, 35; Ergänzungen E1, E3, E11
- Verwandt: ADR-002, ADR-013, ADR-019
