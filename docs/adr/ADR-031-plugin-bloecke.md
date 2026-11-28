# ADR-031: Eigene Blöcke im Begleitplugin – statisch gespeichert, Skript-Module, Sperre ohne Plugin

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** (Phase 5a, 28.11.2026; Entscheidung mit der Freigabe von 5a) |
| Datum | 28.11.2026 |
| Betrifft | `plugins/wir-mittendrin-core` (Blöcke, Build), Theme-Vorlagenbibliothek (ADR-029), Übersetzungswerkzeug |
| Bezug | ADR-001 (Trennung Theme/Plugin), ADR-008 (Interactivity API), ADR-016, ADR-029, A12, A14.10–12, A10.26, A27.06, E06 |

## Kontext

- Gestaltung soll bei Core-Blöcken, Mustern und Stilen bleiben (ADR-001, ADR-016). Core 7.1 bringt Akkordeon, Tabs, Lightbox mit Navigation, Brotkrumen und Sichtbarkeit pro Gerät mit (`docs/projekt/core-funktionen.md`).
- Für vier Anforderungen bietet Core nichts: **Slider/Karussell** (A12, E06), **Vorher-Nachher** (A14.10), **Galerie-Filter** (A14.11/12) und eine **hochzählende Kennzahl** (A10.26, A27.06).
- Inhalte dürfen nicht verloren gehen, wenn das Plugin deaktiviert, das Theme gewechselt oder JavaScript abgeschaltet ist (A01, A03).

## Entscheidung

1. **Nur vier eigene Blöcke** (plus Kindblock): `wir-mittendrin/slider` mit `wir-mittendrin/slide`, `wir-mittendrin/before-after`, `wir-mittendrin/gallery-filter`, `wir-mittendrin/counter`. Alles andere bleibt Core.
2. **Ort und Build:** Quellen in `plugins/wir-mittendrin-core/src-js/blocks/<name>/` mit `block.json` (apiVersion 3). Build mit `wp-scripts build --experimental-modules` nach `build/blocks/`, dazu ein Manifest (`build-blocks-manifest`). Registrierung gesammelt über `wp_register_block_types_from_metadata_collection` (`src/Blocks/Blocks.php`).
3. **Statisch gespeichert:** Jeder Block speichert vollständiges HTML (`save`). Ohne Plugin rendert WordPress dieses HTML weiter:
   - Slider: eine waagerechte Scroll-Snap-Liste, per Wischen, Scrollen und Tastatur bedienbar
   - Vorher-Nachher: beide Bilder untereinander
   - Galerie-Filter: eine normale Core-Galerie
   - Kennzahl: die Zahl als Text
4. **Server ergänzt, was sich ändern darf:** ARIA-Angaben (`role="region"`, `aria-roledescription`, „2 von 5“), Bedienelemente (Pfeile, Punkte, Pause, Range-Regler, Filter-Schaltflächen) und übersetzte Beschriftungen entstehen beim Rendern (`render_block_wir-mittendrin/*`). So bleiben gespeicherte Inhalte gültig, wenn sich Texte oder Bedienung weiterentwickeln, und Bedienelemente sind ohne JavaScript `hidden`.
5. **Frontend-Logik als Skript-Modul** (`viewScriptModule`, Interactivity API als Ladepunkt, ADR-008). Es wird nur auf Seiten geladen, die den Block enthalten (A12.44), ohne Fremdbibliotheken (A12.43). Größe (gemessen 28.11.2026, gzip): Slider 1,6 KB JS + 1,1 KB CSS; Vorher-Nachher 0,3 KB; Galerie-Filter 0,4 KB; Kennzahl 0,7 KB.
6. **Globale Standards und Abweichung:** Slider-Einstellungen liegen in der Settings-Registry (Bereich `slider`, Entwurf und Vorschau wie alle Einstellungen, ADR-005/027). Der Block speichert nur Abweichungen; der Editor markiert sie (E06.08). Registry-Schlüssel sind `snake_case` (`per_view`), Block-Attribute `camelCase` (`perView`); `Blocks::setting_key()` übersetzt.
7. **Bewegung zentral:** Autoplay ist standardmäßig aus (A12.37). Filter `wir_mittendrin_motion_allowed` (vom Theme über „Bewegung“ gesteuert, ADR-032) schaltet Autoplay, Überblenden und Hochzählen ab; `prefers-reduced-motion` ebenso.
8. **Sperre ohne Plugin:** Die Vorlagenbibliothek (ADR-029) prüft den Inhalt jedes Musters auf unregistrierte `wir-mittendrin/*`-Blöcke (`PatternLibrary::missing_blocks`). Solche Muster sind ohne Plugin gesperrt (Grund `plugin`) und erklären warum; sie verschwinden nicht.
9. **Übersetzung:** Skript-Module bekommen JSON-Übersetzungen; `tools/i18n/build.mjs` ordnet `src-js/blocks/<name>/` der gebauten Datei zu.

## Folgen

- Plus: Inhalte überleben Plugin-Deaktivierung, Theme-Wechsel und abgeschaltetes JavaScript (E2E `bausteine.spec.js`, PHPUnit `SliderTest`, `MediaTest`).
- Plus: kleine, nur bei Bedarf geladene Skripte; keine fremden Hosts.
- Minus: Statisches Markup muss bei Änderungen am `save` mit Deprecations gepflegt werden. Regel: Bedienelemente und Texte gehören in den Render-Filter, nicht ins gespeicherte Markup.
- Minus: Ohne Plugin fehlen Pfeile, Punkte und Filter; das ist gewollt (Inhalt vor Bedienkomfort).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Dynamische Blöcke (nur `render.php`) | verworfen: ohne Plugin verschwindet der Inhalt |
| Fremde Slider-Bibliothek (Swiper o. Ä.) | verworfen: Größe, Fremdcode, Barrierefreiheit nicht steuerbar (A12.43) |
| Slider nur als Blockstil von `core/group` | verworfen: Einstellungen, Autoplay, Pause und Slide-Verwaltung (E06.04–09) nicht abbildbar |
| Blöcke im Theme | verworfen: Inhalte wären an das Theme gebunden (ADR-001, Theme-Check-Regeln) |
