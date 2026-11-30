# Design „Klarheit“ – Steckbrief

| | |
|---|---|
| Charakter | Ruhig, minimal, maximal lesbar |
| Geeignet für | Vereine mit viel Information, Selbsthilfe- und Beratungsorganisationen, ältere oder sehbeeinträchtigte Zielgruppen |
| Dateien | `themes/wir-mittendrin/designs/klarheit/` (`theme.json`, `design.json`, `design.css`) |
| Schriften | Atkinson Hyperlegible Next, Atkinson Hyperlegible Next (lokal, OFL-1.1, ADR-010) |
| Inhaltsbreite / weite Breite | 680px / 1140px |
| Kontrast | alle Paare WCAG 2.2 AA (`docs/designs/kontrast.md`) |
| Stand | Phase 3, 28.11.2026 |

## Gestaltung

- Weiß und Hellgrau (`#F5F6F7`), Text nahezu Schwarz (`#111418`)
- Atkinson Hyperlegible Next für Überschriften und Text, Fließtext 18–19 px
- Kräftiges Blau (`#0B4F8A`) für Links und Buttons; Links immer unterstrichen
- Fokus: dunkler Ring mit gelbem Hof (`#FFBF47`), Links im Fokus gelb hinterlegt
- 1-px-Rahmen (`#8C949C`, 3 : 1) statt Schatten, Radius 4 px, eckige Buttons
- Kopfbereich „zweizeilig“ mit Infoleiste (Telefon, E-Mail, Button), Fußbereich „kompakt“ hell
- Keine Animationen

## Farben (Theme-Palette)

| Token | Wert |
|---|---|
| `primary` | `#0B4F8A` |
| `primary-strong` | `#083B68` |
| `secondary` | `#3B4B5C` |
| `accent` | `#FFBF47` |
| `accent-strong` | `#6E4A00` |
| `base` | `#FFFFFF` |
| `base-alt` | `#F5F6F7` |
| `surface` | `#FFFFFF` |
| `text` | `#111418` |
| `heading` | `#111418` |
| `link` | `#0B4F8A` |
| `button-bg` | `#0B4F8A` |
| `button-text` | `#FFFFFF` |
| `border` | `#8C949C` |
| `header-bg` | `#FFFFFF` |
| `header-text` | `#111418` |
| `footer-bg` | `#F5F6F7` |
| `footer-text` | `#111418` |
| `success` | `#1E6B30` |
| `warning` | `#7A4D00` |
| `danger` | `#A4161A` |
| `focus` | `#111418` |

Schemata der Flächen (hell, alternativ, dunkel, akzent), Karten, Hinweise und Banner stehen unter `settings.custom` in `theme.json`; die Kontrastprüfung löst sie vollständig auf.
