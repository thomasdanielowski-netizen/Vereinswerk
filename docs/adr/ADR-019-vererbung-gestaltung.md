# ADR-019: Vererbung globaler und individueller Gestaltung

| Feld | Wert |
|---|---|
| Status | **entschieden** (Spike S4, 28.11.2026) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme (Tokens, Registry, Editor-Erweiterung), Plugin-Blöcke (Box, Slider, Karten) |

## Kontext

- E4: nachvollziehbares Vererbungssystem; Komponenten nutzen standardmäßig globale Einstellungen; einzelne Eigenschaften individuell überschreibbar (Hintergrundfarbe, Schriftgröße, Abstände, Eckenradius, Rahmen, Schatten, Button-Stil, Bildseitenverhältnis, Slideshow-Einstellungen); eindeutige Kennzeichnung „global“ vs. „individuell“; Aktion „Globale Einstellung verwenden“; bei globalen Änderungen erkennbar, welche Elemente betroffen sind.
- E6: Slider übernehmen automatisch globale Design-Einstellungen.
- E11 Szenarien 16 und 17.
- PA 13 (Boxen und Karten), PA 17 (globale Gestaltung).

## Entscheidung (Vorschlag)

- **Ebenen:** 1. Design (Werkseinstellung) · 2. Globale Anpassung (Global Styles) · 3. Komponentenstil (Block-Style/Section Style) · 4. individuell am Element (Block-Attribute).
- **Regel:** Ein Wert wird **nur gespeichert, wenn er überschrieben ist**; sonst gilt die Ebene darüber.
- **Technik:** CSS-Variablen mit Fallback auf globale Tokens, z. B. `border-radius: var(--vw-card-radius, var(--wp--custom--card--radius))`. Core-Blöcke nutzen ihre nativen Style-Attribute; Wir-mittendrin-Komponenten folgen demselben Prinzip.
- **Anzeige im Editor:** Kennzeichen „Global“ (neutral) oder „Individuell“ (farbig, mit Punkt) und Aktion „Globale Einstellung verwenden“ (entfernt das Attribut). Für Core-Blöcke als Zusatzpanel „Gestaltung dieses Elements“ über `editor.BlockEdit`, das Überschreibungen aus `style`, `backgroundColor`, `className` usw. ausliest und einzeln zurücksetzt. Die nativen Regler bleiben der **einzige** Ort, an dem Werte gesetzt werden.
- **Verwendungsindex:** Post-Meta `_wir_mittendrin_usage`, aktualisiert bei `save_post` durch Block-Parsing; globale Einstellungsseiten zeigen betroffene Elemente und Ausnahmen mit Links; Vorschau vorher/nachher.
- **Globale Standards für Slider und Karten** liegen in der Einstellungs-Registry, da theme.json dafür keine Struktur bietet.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Vollständige Werte an jedem Element speichern | verworfen (Ableitung aus der Regel): globale Änderungen würden nicht mehr greifen |
| Eigene Regler parallel zu den nativen Reglern | verworfen: widerspricht „ein Ort pro Eigenschaft“ (E5, ADR-020) |

## Konsequenzen

**Positiv**
- Globale Änderungen wirken überall, wo nicht bewusst überschrieben wurde.
- Transparenz über Ausnahmen und betroffene Seiten.

**Negativ / Risiken**
- Verwendungsindex muss bei jedem Speichern aktualisiert werden (Performance bei großen Seiten, Konsistenz bei Massenänderungen).
- Auslesen von Core-Style-Attributen hängt von deren Struktur ab, die sich mit Core-Versionen ändern kann.

## Offene Punkte und Validierung

- **Spike Phase 2:** Vererbungsanzeige (Plan 22, Phase 2).
- Nutzertests `T-USER-16` (Box individuell gestalten), `T-USER-17` (globale Einstellungen einer Box wiederherstellen).

## Ergebnis des Spikes S4 (Phase 2, 28.11.2026)

**Umsetzung:**
- Editor-Panel „Gestaltung dieses Elements“ (`src/editor/index.js`, `inheritance.js`) mit den Kennzeichen „Global“ und „Individuell“ und der Aktion „Globale Einstellung verwenden“ je Eigenschaft. Erfasst werden Hintergrund, Text, Schriftgröße, Innen- und Außenabstand, Ecken, Rahmen, Schatten und Bildformat.
- Verwendungsindex `_wir_mittendrin_usage` (Kern `Editor/UsageIndex.php`) mit Zusammenfassung über alle Inhalte (zwischengespeichert).

**Ergebnis:**
- **Ein Ort pro Eigenschaft:** Die nativen Regler bleiben der einzige Ort, an dem Werte gesetzt werden. Das Panel zeigt nur an und setzt zurück.
- **Nachweise:**
  - E2E: Zurücksetzen entfernt nur die gewählte Eigenschaft (Hintergrund), das Padding bleibt.
  - Vitest: Erkennung und Zurücksetzen, inklusive Entfernen leerer Elternobjekte.
  - PHPUnit: Index über verschachtelte Blöcke, Block-Styles und Überschreibungen, Zusammenfassung über mehrere Beiträge.
- **Konsistenz:** Die Pfadlisten in JS und PHP (`OVERRIDE_PATHS` / `UsageIndex::OVERRIDES`) sind abgeglichen.

**Offene Punkte:**
- Anzeige „betrifft N Elemente auf M Seiten“ auf den globalen Einstellungsseiten: Phase 4b.
- Eigenschaften eigener Wir-mittendrin-Komponenten (Slider, Karten): Phase 5/6.

## Fortschreibung Phase 4b-2 (28.11.2026)

- Das Panel „Gestaltung dieses Elements“ zeigt bei Elementen mit einem gemeinsamen Stil „Elemente mit diesem Stil: N (auf M Seiten)“ aus dem Verwendungsindex und verlinkt zu „Webseite gestalten › Boxen“ (E04.15).
- Der Sprung aus „Boxen“ zu einer Seite mit eigener Gestaltung wählt das betroffene Element aus (`vw_panel=gestaltung&vw_style=…`); vorher öffnete er nur die Seite.
- Die überschreibbaren Eigenschaften (9, `OVERRIDE_PATHS`) bleiben unverändert; Slider- und weitere Kartenwerte folgen in Phase 5/6.

## Fortschreibung Phase 5a (28.11.2026)

- **Boxen:** Der globale Kartenstil (Bildschirm „Boxen“, Bereich `layout`, `--wp--custom--card--*`) bleibt die Grundlage. Varianten am Block (`wm-box--*`, Blockstil) sind bewusste, sichtbare Abweichungen; `OVERRIDE_PATHS` musste dafür nicht erweitert werden, weil Klassen keine überschriebenen Werte sind.
- **Slider (E06.08):** Gleiches Prinzip für Einstellungen: globale Standards im Bereich `slider` (Gestalten › Bewegung und Slider), der Block speichert nur Abweichungen und der Editor markiert sie („weicht ab“, „Standard der Webseite“). Siehe ADR-031 Nr. 6.
- **Experteneinstellungen** (Typografie, Breiten, Abstände, Button- und Bildstil, Kopf- und Fußbereich-Extras) gehören zum Bereich `layout` und werden wie die übrigen Werte pro Design gesichert (ADR-005).

## Verweise

- Plan Abschnitte 9.3, 12 (Ergänzung 6), 22, 24
- Projektauftrag Abschnitte 13, 17; Ergänzungen E4, E6, E11
- Verwandt: ADR-013, ADR-020
