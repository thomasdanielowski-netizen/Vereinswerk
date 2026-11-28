# Design „Lebensfreude“ – Steckbrief

| | |
|---|---|
| Charakter | Emotional, bildstark, kontrastreich |
| Geeignet für | Kultur- und Karnevalsvereine, Jugendarbeit, Vereine mit vielen Fotos |
| Dateien | `themes/wir-mittendrin/designs/lebensfreude/` (`theme.json`, `design.json`, `design.css`) |
| Schriften | Inter, Fraunces (lokal, OFL-1.1, ADR-010) |
| Inhaltsbreite / weite Breite | 760px / 1320px |
| Kontrast | alle Paare WCAG 2.2 AA (`docs/designs/kontrast.md`) |
| Stand | Phase 3, 28.11.2026 |

## Gestaltung

- Warmes Off-White (`#FBF8F4`) und Sand (`#F1E8DC`), Text Anthrazit (`#1F2326`)
- Überschriften Fraunces (Serifen, 600), Fließtext Inter
- Koralle (`#F26B5B`) für Buttons mit dunkler Schrift (5,3 : 1); als Text `#B23A2C`; auf dunklem Grund das helle Korall `#F7A79D`
- Großes Banner mit dunklem Schleier und heller Schrift; Bildkarten mit randlosem Bild oben und leichtem Zoom
- Kopfbereich „transparent“ (über dem Banner, darunter und beim Scrollen dunkel), Fußbereich „3 Spalten“ dunkel
- Buttons kräftig mit Radius 6 px, Bilder randlos

## Farben (Theme-Palette)

| Token | Wert |
|---|---|
| `primary` | `#2B2F33` |
| `primary-strong` | `#1F2326` |
| `secondary` | `#5A646B` |
| `accent` | `#F26B5B` |
| `accent-strong` | `#B23A2C` |
| `base` | `#FBF8F4` |
| `base-alt` | `#F1E8DC` |
| `surface` | `#FFFFFF` |
| `text` | `#1F2326` |
| `heading` | `#1F2326` |
| `link` | `#B23A2C` |
| `button-bg` | `#F26B5B` |
| `button-text` | `#1F2326` |
| `border` | `#DCCFBE` |
| `header-bg` | `#1F2326` |
| `header-text` | `#FFFFFF` |
| `footer-bg` | `#1F2326` |
| `footer-text` | `#F1E8DC` |
| `success` | `#2C7A3F` |
| `warning` | `#8A5300` |
| `danger` | `#B3261E` |
| `focus` | `#1F2326` |

Schemata der Flächen (hell, alternativ, dunkel, akzent), Karten, Hinweise und Banner stehen unter `settings.custom` in `theme.json`; die Kontrastprüfung löst sie vollständig auf.
