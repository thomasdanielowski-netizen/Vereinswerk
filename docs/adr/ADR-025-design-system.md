# ADR-025: Design-System – Tokens, Section Styles, Varianten

| Feld | Wert |
|---|---|
| Status | **entschieden und bestätigt** (Phase 3; Bestätigung durch den Auftraggeber am 28.11.2026, inkl. „Designwechsel nur über Wir-mittendrin“) |
| Datum | 28.11.2026 |
| Entscheider | Projektteam |
| Betrifft | `themes/wir-mittendrin/theme.json`, `designs/`, `styles/sections/`, `patterns/header-*`/`footer-*`, `inc/Design/`, `assets/css/`, `packages/contrast/`, `tools/check-contrast.mjs`, `tools/check-theme-json.mjs` |

## Kontext

- Projektauftrag Abschnitt 4 und Ergänzung 9: vier echte Designwelten statt Farbtausch; Inhalte bleiben beim Wechsel erhalten.
- Plan §4 Nr. 3: Designs unterscheiden sich über Tokens und Variationswerte, nicht über eigene Komponenten.
- Plan §8.2: Header-/Footer-Variante und angepasste Template Parts wechseln mit dem Design.
- WCAG 2.2 AA, Plan §16 (Performance), §14 (keine externen Anfragen).

## Entscheidung

1. **Designs als Ordner `designs/<slug>/`** mit
   - `theme.json` (Werkswerte: Palette, Schriften, Größen, Abstände, Formen, Element-, Block- und Section-Werte),
   - `design.json` (Manifest: Titel, Beschreibung, Eignung, Standard-Varianten für Kopf und Fuß, Hero, Karten, Buttons, Bilder, Animationsstufe, Schriften, Optionen),
   - `design.css` (höchstens 8 kB; nur, was theme.json nicht abbildet).

   Die Designs sind bewusst **keine Style Variations unter `styles/`**. Der Wechsel läuft nur über den Design-Manager, damit Snapshots, Varianten und Optionen konsistent mitwechseln; die Site-Editor-Auswahl „Stile durchsuchen“ entfällt dafür.
2. **Werkswerte in der Theme-Ebene** (`wp_theme_json_data_theme`), Anpassungen in der Benutzerebene (`wp_global_styles`). Damit erreichen Theme-Updates auch aktive Designs. Die Paletten erscheinen im Editor als Theme-Farben statt als eigene Farben. Die Snapshots enthalten nur echte Anpassungen. Siehe ADR-005, Fortschreibung Phase 3.
3. **Ein gemeinsames Token-Modell** in der Basis-`theme.json`; jedes Design liefert Werte für alle Tokens:
   - **22 Farben mit festen Slugs.** Neu sind `primary-strong` (Markenfarbe für Flächen mit weißem Text und als Text) und `accent-strong` (Akzent als Text). Das sind 22 statt der im Plan genannten 21, weil Gemeinschaft eine Textvariante des Orange-Akzents braucht.
   - **Schemata je Fläche** unter `custom.scheme.{light,alt,dark,accent}`: Hintergrund, Text, Überschrift, Link, Button, Rahmen, Fokus.
   - **Weitere Tokens** für Karten, Hinweise, Banner (`on-image`), Kopf-/Fußbereich-Fokus, Markenwort, Liste, Welle, Radien, Schatten, Formulare, Fokus (Breite, Abstand, Hof), Zeilenhöhen, Schriftstärken, Überschriftengrößen (`heading.level-1…6`), Lesebreite, Abschnittsabstände und Animationsstufe.
   - **Prüfung:** `tools/check-theme-json.mjs` stellt sicher, dass jedes Design alle Farb-Slugs, beide Schriftfamilien, lokale Schriftdateien und ein vollständiges Manifest hat.
4. **Komponentenbibliothek auf Core-Blöcken:**
   - **11 Section Styles** in `styles/sections/`: Abschnitte hell/alternativ/dunkel/akzent, Karten Standard/Rahmen/Schatten/Fläche, Hinweise Info/Warnung/Erfolg. Sie greifen nur auf Tokens zu.
   - **Block-Styles** in `inc/Design/BlockStyles.php`: Button „Text“, Bild „Abgerundete Ecken“/„Versetzter Schatten“/„Eckig“, Liste „Punkte in Markenfarbe“, Absatz „Zwei Spalten“/„Großer Text“/„Markenwort“, Überschrift „Markenwort“, Trenner „Welle“, Gruppe und Banner „Welle unten“.
   - **Block-CSS** liegt in `assets/css/blocks/` und wird nur geladen, wenn der Block vorkommt.
5. **Kopf- und Fußbereich-Varianten als Patterns:**
   - 7 Kopfbereiche: links, zentriert, geteilt, zweizeilig, kompakt, transparent, klassisch. 7 Fußbereiche: 1–4 Spalten, kompakt, umfangreich, klassisch.
   - `parts/header.html` und `parts/footer.html` enthalten nur `wir-mittendrin/header-auto` bzw. `footer-auto`.
   - Die Auswahl steht im Registry-Bereich `layout` (leer = Standard des Designs) und wird pro Design im Snapshot gesichert.
   - Im Site Editor angepasste Kopf-/Fußbereiche werden pro Design gesichert, beim Wechsel in den Papierkorb verschoben und wiederhergestellt.
6. **Design-Optionen** sind Teil-theme.json-Daten im Manifest, die nach `slug` über die Werkswerte gelegt werden (Tradition „Originalfarbe“). `contrastWarning: true` kennzeichnet bewusst wählbare Kontrastunterschreitungen.
7. **Kontrast als Build-Regel:**
   - `packages/contrast` (WCAG-2.2-Berechnung, Token-Auflösung wie WordPress) und `tools/check-contrast.mjs` prüfen 240 Paare im Standard aller Designs. Der Check ist in der CI blockierend.
   - Optionen mit Kontrastwarnung erscheinen als Warnung.
   - **Regel für Banner:** Text auf dem Bildschleier wird über einem hellen und einem dunklen Bild geprüft. Markenwort und Kontur-Button werden über einem mittleren Bildton und dem Ton geprüft, für den der Schleier gedacht ist. Ungünstige Einzelbilder meldet der Editor pro Bild (Phase 5).
8. **Flächenfarben über CSS-Variablen:** WordPress wertet verschachtelte Block-Variationen in Section Styles nicht aus (Befund Phase 3). Fokus-, Link- und Kontur-Button-Farben innerhalb einer Fläche setzt `base.css` deshalb über `--vw-focus`, `--vw-link-color` und `--vw-outline-color` aus den Schema-Tokens.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Designs als Style Variations unter `styles/` (Plan-Wortlaut) | verworfen: Werte landen beim Wechsel in den Benutzerdaten, Theme-Updates erreichen aktive Designs nicht, doppelte Paletten im Editor; der Site Editor würde einen zweiten Wechselweg ohne Snapshots anbieten |
| Eigene Komponenten-Blöcke je Design | verworfen: widerspricht Plan §4 Nr. 3, Inhalte wären beim Wechsel nicht übertragbar |
| Werte je Design direkt in `styles.blocks.*.variations` | teilweise genutzt (z. B. Klarheit „Karte mit Schatten“ als Rahmen). Der Spike zeigt, dass es in WP 7.1 greift, ist aber für die Kontrastprüfung schwerer auswertbar als Tokens |
| Header/Footer als eigene Template-Part-Dateien je Variante | verworfen: Ein Wechsel müsste den Template Part austauschen; Auto-Pattern plus Einstellung ist ohne Datenbankänderung umschaltbar |

## Konsequenzen

**Positiv**
- Ein fünftes Design braucht nur einen neuen Ordner unter `designs/`, der alle Tokens belegt, und ist sofort prüfbar (Schema, Vollständigkeit, Kontrast, visuelle Tests).
- Inhalte sind designunabhängig: Section-Style-Namen und Block-Styles sind in allen Designs gleich.

**Negativ / Risiken**
- Im Site Editor gibt es keine Auswahl „Stile durchsuchen“ für die vier Designs (Wechsel nur über Wir-mittendrin → Design). Das wird in der Hilfe erklärt (Phase 4).
- Theme-Pattern-Puffer: WordPress liest neue Pattern-Dateien erst mit einer neuen Theme-Version ein. Für die Entwicklung leert `seed-review-site.php` den Puffer.
- Der Umbruch des mobilen Menüs ist im Core fest (600 px); Tradition wünscht ihn bei 1200 px (Spezifikation §5). Das ist offen und im Backlog vermerkt.

## Offene Punkte und Validierung

- Tests:
  - PHPUnit `DesignSystemTest`, `DesignManagerTest`
  - Vitest `contrast.test.js`
  - E2E `design-system.spec.js` (12 gerichtete Wechsel, angepasster Kopfbereich, Gültigkeit aller Patterns und Templates)
  - visuelle Prüfung `tests/visual/` (120 Seitenaufnahmen)
- Editor-Kontrastwarnung für Text auf Bild sowie Animationen (Einblenden): Phase 5/6.

## Verweise

- Plan §4, §8, §12, §14, §16; Projektauftrag Abschnitte 4, 17, 27; Ergänzung 9
- ADR-005 (Designwechsel), ADR-010 (Schriften), ADR-019 (Vererbung), ADR-023 (Designabnahme)
- `docs/designs/` (Steckbriefe, Kontrastbericht), `docs/entwickler/design-system.md`
