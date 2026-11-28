# ADR-032: Smartphone-Bildfokus und Animationen als Erweiterung von Core-Blöcken

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** (Phase 5a, 28.11.2026; Entscheidung mit der Freigabe von 5a) |
| Datum | 28.11.2026 |
| Betrifft | Theme `inc/Design/Effects.php`, `src/editor/effects.js`, `assets/js/animations.js`, `assets/js/video.js` |
| Bezug | ADR-001, ADR-008, ADR-013, ADR-031; E06.06, A11.16, A11.26, A14.20, A27, A10.54, A17.37 |

## Kontext

- Hero- und Bildabschnitte brauchen auf Smartphones oft einen anderen Bildausschnitt oder ein anderes Bild (E06.06, A11.16/26, A14.20). Core kennt nur einen Fokuspunkt.
- Dezente Animationen sind gewünscht (A27), müssen aber abschaltbar sein, `prefers-reduced-motion` achten und dürfen nie für die Bedienung nötig sein.
- Eigene Blöcke dafür würden Inhalte an das Produkt binden (ADR-031 Nr. 1).

## Entscheidung

1. **Zusätzliche Block-Attribute statt eigener Blöcke**, gespeichert nur im Block-Kommentar:
   - `wirMittendrinFocalMobile` (`{x,y}` 0…1) und `wirMittendrinMobileImage` (`{id,url}`) an `core/cover`, `core/image`, `core/media-text` (und an der Slide)
   - `wirMittendrinAnimation` (`fade`, `slide-up`, `zoom`, `lift`) an Gruppe, Spalten, Bild, Cover, Medien-Text, Galerie, Überschrift, Buttons
2. **Ausgabe beim Rendern** (`render_block`): CSS-Variablen für `object-position` unterhalb des Smartphone-Breakpoints, `<picture>` mit `media`-Quelle für das eigene Smartphone-Bild, Klassen `wm-anim-*`. Ohne Theme bleiben die Blöcke gültig; nur Fokus und Bewegung fallen weg.
3. **Animationen:**
   - Einblenden (`fade`, `slide-up`) über ein kleines Skript-Modul mit IntersectionObserver, nur geladen, wenn eine Seite es braucht; Hover-Effekte (`zoom`, `lift`) nur CSS.
   - Inhalte sind ohne JavaScript sofort sichtbar (die Ausgangslage „unsichtbar“ setzt erst das Skript).
   - Global abschaltbar (Gestalten › Bewegung und Slider, Bereich `effects`), auf Smartphones standardmäßig aus (A27.12), pro Element „Keine Animation“.
   - `prefers-reduced-motion: reduce` schaltet alles ab, auch das Hochzählen der Kennzahl und das Autoplay der Slider (Filter `wir_mittendrin_motion_allowed`, ADR-031 Nr. 7).
4. **Hintergrundvideo von `core/cover`:** nur selbst gehostet; der Server ergänzt eine sichtbare Pause-Schaltfläche, bei reduzierter Bewegung startet das Video nicht (A11.10, WCAG 2.2.2).
5. **Einsteigermodus** (ADR-013): Animation nur als „an/aus“ mit dezentem Standard; die Effektauswahl erscheint im Expertenmodus.

## Folgen

- Plus: keine Bindung von Inhalten an Theme oder Plugin; Core-Funktionen (Fokuspunkt, Sichtbarkeit pro Gerät, responsive Stile) bleiben nutzbar.
- Plus: Bewegung ist an einer Stelle steuerbar und folgt den Systemeinstellungen.
- Minus: Attribute an Core-Blöcken müssen bei Änderungen der Core-Ausgabe geprüft werden (PHPUnit `EffectsTest` deckt die Ausgabe ab).
