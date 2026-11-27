# ADR-019: Vererbung globaler und individueller Gestaltung

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** |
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
- **Technik:** CSS-Variablen mit Fallback auf globale Tokens, z. B. `border-radius: var(--vw-card-radius, var(--wp--custom--card--radius))`. Core-Blöcke nutzen ihre nativen Style-Attribute; Vereinswerk-Komponenten folgen demselben Prinzip.
- **Anzeige im Editor:** Kennzeichen „Global“ (neutral) oder „Individuell“ (farbig, mit Punkt) und Aktion „Globale Einstellung verwenden“ (entfernt das Attribut). Für Core-Blöcke als Zusatzpanel „Gestaltung dieses Elements“ über `editor.BlockEdit`, das Überschreibungen aus `style`, `backgroundColor`, `className` usw. ausliest und einzeln zurücksetzt. Die nativen Regler bleiben der **einzige** Ort, an dem Werte gesetzt werden.
- **Verwendungsindex:** Post-Meta `_vereinswerk_usage`, aktualisiert bei `save_post` durch Block-Parsing; globale Einstellungsseiten zeigen betroffene Elemente und Ausnahmen mit Links; Vorschau vorher/nachher.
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

## Verweise

- Plan Abschnitte 9.3, 12 (Ergänzung 6), 22, 24
- Projektauftrag Abschnitte 13, 17; Ergänzungen E4, E6, E11
- Verwandt: ADR-013, ADR-020
