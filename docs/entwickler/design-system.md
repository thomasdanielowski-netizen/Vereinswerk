# Design-Tokens und Designs

Stand: Phase 3 (28.11.2026). Entscheidungen: ADR-025 (Design-System), ADR-005 (Designwechsel), ADR-010 (Schriften).

## Überblick

```
themes/wir-mittendrin/
├── theme.json                 Basis: Token-Modell mit Standardwerten, Elemente, Blöcke
├── designs/<slug>/
│   ├── theme.json             Werkswerte des Designs (alle Tokens belegt)
│   ├── design.json            Manifest (Varianten, Eignung, Optionen)
│   └── design.css             nur, was theme.json nicht kann (≤ 8 kB)
├── styles/sections/*.json     Section Styles (gleich in allen Designs)
├── inc/Design/
│   ├── DesignManager.php      Wechsel, Snapshots, Vorschau, Theme-Ebene
│   ├── Layout.php             Kopf-/Fußbereich-Varianten, Bereich „layout“, Optionen
│   └── BlockStyles.php        Block-Styles der Komponentenbibliothek
├── patterns/header-*.php      7 Kopfbereich-Varianten + header-auto
├── patterns/footer-*.php      7 Fußbereich-Varianten + footer-auto
└── assets/css/
    ├── base.css               gemeinsame Regeln (Fokus, Formulare, Kopfbereich, Banner …)
    └── blocks/<block>.css     nur geladen, wenn der Block vorkommt
```

**Datenfluss:**
1. WordPress lädt die Basis-`theme.json`.
2. `DesignManager::theme_layer()` legt über `wp_theme_json_data_theme` die Werte von `designs/<aktiv>/theme.json` darüber und ergänzt aktivierte Optionen aus dem Manifest.
3. Darüber liegen die Anpassungen der Nutzerin bzw. des Nutzers aus dem Site Editor (`wp_global_styles`).

## Token-Modell

| Gruppe | Wo | Beispiele |
|---|---|---|
| Farben (22, feste Slugs) | `settings.color.palette` | `primary`, `primary-strong`, `accent`, `accent-strong`, `base`, `base-alt`, `surface`, `text`, `heading`, `link`, `button-bg`, `button-text`, `border`, `header-*`, `footer-*`, `success`, `warning`, `danger`, `focus` |
| Flächen-Schemata | `custom.scheme.{light,alt,dark,accent}` | `background`, `text`, `heading`, `link`, `button-bg`, `button-text`, `border`, `focus` |
| Karten, Hinweise | `custom.card`, `custom.notice.{info,warning,success}` | Hintergrund, Rahmen, Schatten, Radius, Innenabstand |
| Banner | `custom.on-image` | `text`, `scrim` (Schleier), `brandword`, optional `outline` |
| Typografie | `fontFamilies` (`body`, `heading`), `fontSizes` (`small` … `xx-large`, `display`), `custom.heading.level-1…6`, `custom.line-height`, `custom.font-weight` | |
| Formen | `custom.radius`, `custom.button`, `custom.image`, `custom.form`, `shadow.presets` (`card`, `raised`, `header`, `offset`) | |
| Fokus | Palette `focus`, `custom.focus.{width,offset,halo}`, `custom.header.focus`, `custom.footer.focus` | |
| Sonstiges | `custom.layout.reading`, `custom.section.padding`, `custom.wave`, `custom.list`, `custom.brandword`, `custom.animation` | |

**Wichtig – Schlüsselnamen:** WordPress wandelt Schlüssel unter `settings.custom` in CSS-Variablen um und trennt dabei Buchstaben und Ziffern. Aus `h2` wird `--wp--custom--…--h-2`. Deshalb heißen die Überschriftengrößen `level-1` … `level-6`.

**Flächenfarben im CSS:** WordPress wertet verschachtelte Block-Variationen innerhalb eines Section Styles nicht aus. Für Fokus, Text-Buttons und Kontur-Buttons innerhalb einer Fläche setzt `base.css` deshalb CSS-Variablen aus den Schema-Tokens: `--vw-focus`, `--vw-link-color`, `--vw-outline-color`, `--vw-outline-border`.

## Komponenten (in allen Designs gleich benannt)

- **Section Styles:** `abschnitt-hell`, `abschnitt-alternativ`, `abschnitt-dunkel`, `abschnitt-akzent`, `karte`, `karte-rahmen`, `karte-schatten`, `karte-flaeche`, `hinweis-info`, `hinweis-warnung`, `hinweis-erfolg`
- **Block-Styles:** Button `text`; Bild `abgerundet`, `versetzter-schatten`, `randlos`; Liste `punkte-marke`; Absatz `zwei-spalten`, `grosser-text`, `markenwort`; Überschrift `markenwort`; Trenner `welle`; Gruppe/Banner `welle-unten`
- **Banner:** Ein Cover-Block mit der Klasse `vw-hero` nutzt Schleier und Textfarbe aus `custom.on-image`. Beginnt eine Seite mit einem vollbreiten Banner, setzt das Theme die Body-Klasse `vw-has-hero`; transparente Kopfbereiche liegen dann ab 782 px über dem Banner.
- **Vereinsdaten im Kopf-/Fußbereich:** Absätze mit Bindung `wir-mittendrin/organization`.
  - Neben den Feldern gibt es die abgeleiteten Schlüssel `postal_city`, `address`, `email_link`, `phone_link`, `copyright`, `privacy_link`, `iban_line` und `bic_line`.
  - Leere Bindungen werden nicht ausgegeben.
  - Hilfsfunktion: `Layout::bound( 'email_link' )`.

## Ein fünftes Design hinzufügen

1. Einen Ordner `themes/wir-mittendrin/designs/<slug>/` anlegen, oder in einem Plugin ein Verzeichnis über den Filter `wir_mittendrin_designs` registrieren:
   ```php
   add_filter( 'wir_mittendrin_designs', function ( $designs ) {
       $designs['meer'] = array( 'title' => 'Meer', 'file' => __DIR__ . '/meer/theme.json', 'dir' => __DIR__ . '/meer' );
       return $designs;
   } );
   ```
2. `theme.json` (Version 3):
   - **alle 22 Farb-Slugs** der Basis belegen; Namen nie ändern, nur Werte;
   - Schriftfamilien `body` und `heading` mit lokalen Dateien (`file:./assets/fonts/…`);
   - Größen, Formen, Schemata, Karten und Hinweise unter `settings.custom`.
3. `design.json`: `title`, `description`, `suitableFor`, `header` (eine von `links`, `zentriert`, `geteilt`, `zweizeilig`, `kompakt`, `transparent`, `klassisch`), `footer` (`1sp` … `4sp`, `kompakt`, `umfangreich`, `klassisch`), `hero`, `cards`, `buttons`, `images`, `animation`, `fonts`, `options`.
4. Optional `design.css` (höchstens 8 kB).
5. Prüfen:
   ```bash
   npm run check:theme-json
   ```
   ```bash
   npm run check:contrast
   ```
   ```bash
   npm run test:visual -- --update-snapshots
   ```
   Für das neue Design den Eintrag in `DESIGNS` von `tests/visual/designs.visual.js` ergänzen. Maßgeblich ist danach die Baseline aus der CI (Commit mit `[visual-baseline]`, Artefakt `visuelle-baseline` übernehmen).

## Design-Optionen

Optionen sind Teil-`theme.json`-Daten im Manifest:

```json
"options": {
	"originalfarbe": {
		"label": "Original colour",
		"contrastWarning": true,
		"theme": { "settings": { "color": { "palette": [ { "slug": "footer-bg", "color": "#EA670C" } ] } } }
	}
}
```

- Aktiviert wird eine Option über den Einstellungsbereich `layout`, Schlüssel `design_options`.
- Preset-Listen werden nach `slug` zusammengeführt (`DesignManager::merge_design_data()`).
- `contrastWarning: true` macht Kontrastunterschreitungen dieser Option zur Warnung statt zum Fehler. Das ist nur für bewusst wählbare Abweichungen gedacht, etwa Tradition A3.

## Kontrastprüfung

- **Ablauf:** `tools/check-contrast.mjs` löst für jedes Design (und jede Option) alle Token-Verweise auf und prüft 60 Paare je Design nach WCAG 2.2 AA. Bei Fehlern scheitert die CI.
- **Bericht:** `test-results/contrast/report.md`; mit `--write-docs` zusätzlich `docs/designs/kontrast.md`.
- **Berechnung:** Sie liegt in `packages/contrast/` (`index.js`: Farben und Verhältnis, `tokens.js`: Auflösung wie WordPress) und wird ab Phase 4b auch in der Verwaltung genutzt.

## Lokale Bewertungsseite

```bash
npm run env:start
```
```bash
npm run seed:review
```

Legt Startseite, Inhaltsseite, Aktuelles, drei Beiträge, Spenden, Kontakt und Datenschutz mit Platzhalterbildern an (idempotent). Die E2E-Tests löschen Seiten; danach `seed:review` erneut ausführen.
