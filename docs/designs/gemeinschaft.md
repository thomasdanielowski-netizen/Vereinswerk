# Design „Gemeinschaft“ – Steckbrief

| | |
|---|---|
| Charakter | Standarddesign. Warm, menschlich, einladend |
| Geeignet für | Vereine mit vielen Ehrenamtlichen, soziale und nachbarschaftliche Initiativen, Sportvereine |
| Dateien | `themes/wir-mittendrin/designs/gemeinschaft/` (`theme.json`, `design.json`, `design.css`) |
| Schriften | Nunito Sans, Figtree (lokal, OFL-1.1, ADR-010) |
| Inhaltsbreite / weite Breite | 720px / 1200px |
| Kontrast | alle Paare WCAG 2.2 AA (`docs/designs/kontrast.md`) |
| Stand | Phase 3, 28.11.2026 |

## Gestaltung

- Creme-Flächen (`#F7F3ED`) und weiße Karten mit sanftem Schatten, Radius 16 px
- Überschriften Dunkelblau (`#254B6D`) in Figtree, Fließtext Nunito Sans 18 px
- Orange (`#E99438`) nur als Fläche und Dekor; als Text die dunkle Variante `#A0560F`; orange Buttons mit dunkler Schrift (Kontrastbefund Plan §8.3)
- Pillen-Buttons, abgerundete Bilder, Akzentstrich unter zentrierten Abschnittsüberschriften, weiche runde Form im Banner
- Kopfbereich „links“ (Logo links, Menü und Spenden-Button rechts), Fußbereich „4 Spalten“ in Dunkelblau
- Animation: dezent (Karten heben sich beim Überfahren leicht an, nur ohne Bewegungsreduktion)

## Farben (Theme-Palette)

| Token | Wert |
|---|---|
| `primary` | `#254B6D` |
| `primary-strong` | `#1C3A55` |
| `secondary` | `#3D6A8F` |
| `accent` | `#E99438` |
| `accent-strong` | `#A0560F` |
| `base` | `#FFFFFF` |
| `base-alt` | `#F7F3ED` |
| `surface` | `#FFFFFF` |
| `text` | `#1E2A35` |
| `heading` | `#254B6D` |
| `link` | `#254B6D` |
| `button-bg` | `#E99438` |
| `button-text` | `#1B2A3A` |
| `border` | `#D9D2C7` |
| `header-bg` | `#FFFFFF` |
| `header-text` | `#1E2A35` |
| `footer-bg` | `#254B6D` |
| `footer-text` | `#FFFFFF` |
| `success` | `#2E7D32` |
| `warning` | `#8A5A00` |
| `danger` | `#B3261E` |
| `focus` | `#1B2A3A` |

Schemata der Flächen (hell, alternativ, dunkel, akzent), Karten, Hinweise und Banner stehen unter `settings.custom` in `theme.json`; die Kontrastprüfung löst sie vollständig auf.
