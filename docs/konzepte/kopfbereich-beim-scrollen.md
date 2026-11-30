# Kopfbereich beim Scrollen (Änderung K-1, Version 0.10.2)

| Feld | Wert |
|---|---|
| Auftrag | Wunsch des Auftraggebers vom 30.11.2026, Wortlaut in `docs/projekt/ergaenzungen-freigaben.md` („Änderung K-1“) |
| Backlog | A15.33–A15.36 (neu), Bezug A15.14 „Sticky Header“ |
| Tests | T-UNIT-HEADER-STICKY, T-E2E-HEADER-STICKY, T-VIS-HEADER-STICKY |
| Stand | umgesetzt, Freigabe 18 ausstehend |

## 1. Ziel

Bleibt der Kopfbereich beim Scrollen oben, soll er kompakt sein:

- nur so hoch wie Logo und Navigation, mit einem ruhigen Innenabstand oben und unten;
- Logo und Navigation vertikal mittig;
- ohne Layoutsprung und mit sanftem Übergang.

Der normale Kopfbereich oben auf der Seite bleibt unverändert.

**Richtwerte des Auftrags auf dem Computer:**

| Wert | Richtwert |
|---|---|
| Logo | 45–55 px |
| Innenabstand oben und unten | 10–15 px |
| Gesamthöhe | 65–85 px |

## 2. Analyse vorher (gemessen, Chromium, emuliert)

Gemessen wurde die Höhe des Kopf-Template-Parts oben auf der Seite und nach dem Scrollen, mit und ohne Banner. Gemeinschaft und Klarheit sind ohne Einstellung nicht fixiert; gemessen mit „Beim Scrollen oben bleiben: an“.

| Design (Kopf-Variante) | 1440 px oben → gescrollt | Ursache |
|---|---|---|
| Tradition (klassisch), mit Banner | 198 → **198** px, Logo 130 → 70 px | **Mindesthöhe des normalen Kopfes** (`min-height: var(--wp--custom--header--height)` = 12,375 rem) galt auch gescrollt; unter dem Logo blieben rund 128 px leer |
| Tradition, ohne Banner | 190 → 70 px | Innenabstand im Design auf 0 gesetzt: Logo 70 px stieß an die Ränder, also gedrängt statt ausgewogen |
| Lebensfreude (transparent) | 104 → **104** px | Kein gescrollter Zustand für Größe und Abstand. Die Mindesthöhe 6 rem galt über dem Banner auch gescrollt. Das Suchfeld war 62 px hoch und lag in einem 72 px hohen Rahmen mit eigenem Polster |
| Gemeinschaft (links) | 88 → 88 px | Kein gescrollter Zustand; Innenabstand `spacing--30` (bis 30 px) |
| Klarheit (zweizeilig) | 141 → 141 px | Die Infoleiste lag im fixierten Kopf; Block-Gap und Abstände der Hauptzeile wurden geerbt |

**Weitere Befunde:**

- **Kein Platzhalter für die frühere Höhe.** Verkleinerte sich ein fixierter Kopf ohne Banner, rückte der Inhalt nach oben (Tradition: 120 px Sprung). Die Scroll-Verankerung des Browsers konnte dabei bei kleinen Scrollwegen den Zustand zurückschalten.
- **Abstand im Banner.** Er folgte der aktuellen Kopfhöhe und wäre beim Verkleinern mitgesprungen.
- **Adminleiste.** Unter 600 px scrollt die Adminleiste von WordPress mit; der Kopf blieb trotzdem 46 px darunter stehen.
- **Werkzeugleiste.** Eine mitlaufende Barrierefreiheits-Werkzeugleiste und der fixierte Kopf lagen beide bei `top: 0` übereinander.
- **Sprungmarken.** `scroll-padding-top` nutzte nur einen festen Richtwert des Designs, ohne Adminleiste und Werkzeugleiste.
- **Einstellung „an“ oder „aus“.** Bei „an“ wurde für nicht fixierte Varianten kein Skript geladen, also kein kompakter Zustand. Bei „aus“ wurde eine fixierte Variante trotzdem verkleinert, obwohl sie nicht fixiert war.

## 3. Lösung (Ursachen behoben, keine feste Höhe)

### 3.1 Gestaltung beim Scrollen (`assets/css/base.css`)

Gilt im Zustand `.vw-site-header.vw-is-scrolled`:

| Regel | Umsetzung |
|---|---|
| Innenabstand | `padding-block: var(--vw-sticky-pad)` |
| Mindesthöhe | `min-height: 0` |
| Schatten und Linie | als `box-shadow`. Die Linie ist ein Schatten nach innen und verändert die Höhe nicht |
| Logo | Höhe `min(--vw-sticky-logo, Logo oben)`. Die Breite wird aus dem Seitenverhältnis der `width`/`height`-Attribute berechnet, damit sie weich übergehen kann. Das Logo wird nie größer als oben auf der Seite |
| Zweizeilig | nur die Hauptzeile, die Infoleiste bleibt oben auf der Seite; kein Block-Gap |
| Suche | ohne zusätzliche Polster, das Feld bleibt 44 px hoch |
| Mindesthöhe über dem Banner | gilt nur noch im normalen Zustand (`:where(:not(.vw-is-scrolled))`, gleiche Spezifität wie vorher) |
| Tradition | Unter 1200 px darf der Kopf beim Scrollen nicht höher werden als der kompakte Kopf oben: Logo 46 px + 2 × 12 px = 70 px. Die eigenen Regeln für den gescrollten Zustand sind entfernt; es gelten nur die Tokens |

### 3.2 Messung ohne Sprung (`assets/js/header.js`)

**Wann das Skript wirkt:**

- Es wird geladen bei einer fixierten Variante, bei der Einstellung „an“ und in der Vorschau.
- Es schaltet nur, wenn der Kopf wirklich fixiert ist (`position: sticky`). Bei „aus“ bleibt der Kopf, wie er ist.

**Gemessene Werte:** Beide Zustände werden ohne Übergang gemessen; der aktuelle Zustand wird danach wiederhergestellt. Die Werte stehen als CSS-Variablen auf `<html>`:

| Variable | Bedeutung |
|---|---|
| `--vw-header-h` | aktuelle Höhe |
| `--vw-header-full` | Höhe oben auf der Seite |
| `--vw-header-compact` | Höhe beim Scrollen |
| `--vw-header-shrink` | frei gewordener Platz |
| `--vw-toolbar-h` | mitlaufende Werkzeugleiste |

`--vw-logo-full-h` (Logo oben) steht am Kopfbereich selbst.

**Kein Layoutsprung:**

- Der frei gewordene Platz bleibt als Abstand unter dem Kopf. Der Inhalt bleibt also, wo er ist; gemessen ±1 px.
- Über einem Banner gilt wie bisher die Regel für den transparenten Kopf. Der Abstand im Banner nutzt die Höhe oben und springt nicht.
- Während des Wechsels ist die Scroll-Verankerung des Browsers aus (`overflow-anchor: none`).

**Neue Messung:** bei jeder Größenänderung (Breite, Schriftstufe, Schriften), außerhalb des Beobachter-Rückrufs; sonst meldet WebKit eine Schleife.

### 3.3 Abstände für Sprungmarken und Fokus

```css
:root {
  --vw-sticky-top: calc(Adminleiste + --vw-toolbar-h);
  scroll-padding-top: calc(var(--vw-sticky-top) + var(--vw-header-compact) + 1rem);
}
```

- Ohne Skript gilt weiter der Richtwert des Designs.
- Unter 600 px ist `--vw-sticky-top` 0: Dort scrollt die Adminleiste mit, und die Werkzeugleiste ist auf Smartphones ohnehin nicht zu sehen.
- Die mitlaufende Werkzeugleiste liegt bei angemeldeten Personen unter der Adminleiste.

## 4. Tokens und Einstellungen

### 4.1 Tokens

Tokens in `settings.custom.header` jedes Designs; der Standard steht in `theme.json`:

| Token | Gemeinschaft | Lebensfreude | Klarheit | Tradition |
|---|---|---|---|---|
| `sticky-logo` | 48px | 48px | 44px | 56px (unter 1200 px: 46px) |
| `sticky-padding` | 12px | 12px | 10px | 12px |
| `sticky-shadow` | Schatten „Header“ | Schatten „Header“ | keiner | Schatten „Header“ |
| `sticky-line` | keine | keine | Linie in der Rahmenfarbe | keine |

### 4.2 Einstellungen

Einstellungen unter „Webseite gestalten › Kopfbereich › Kopfbereich beim Scrollen“, nur im Expertenmodus, Bereich `layout`. Leer bedeutet immer: Wert des Designs.

| Einstellung | Werte | Körperklasse |
|---|---|---|
| `sticky_logo` | klein 40 px, mittel 48 px, groß 56 px | `vw-sticky-logo-*` |
| `sticky_padding` | eng 8 px, normal 12 px, weit 16 px | `vw-sticky-pad-*` |
| `sticky_shadow` | an, aus | `vw-sticky-shadow-*` |
| `sticky_border` | an, aus | `vw-sticky-border-*` |

**Vorschau:** Neben den Feldern zeigt eine echte Vorschau des Entwurfs den Zustand beim Scrollen in drei Gerätebreiten.

- Parameter `vw_sticky_preview=1`, nur in der geprüften Vorschau-Anfrage.
- Die Körperklasse `vw-sticky-preview` zeigt den Zustand sofort, auch oben auf der Seite.

## 5. Ergebnis nachher (gemessen, Chromium, emuliert, „an“)

| Design | 1440 px oben → gescrollt | 390 px oben → gescrollt | Sprung des Inhalts |
|---|---|---|---|
| Gemeinschaft | 88 → 72 px (Logo 48) | 77 → 72 px | 0 px |
| Lebensfreude | 104 → 72 px (Logo 48) | 77 → 77 px | 0 px |
| Klarheit | 130–141 → 65 px (Logo 44, Linie) | 110 → 65 px | ≤ 1 px |
| Tradition | 190–198 → 80 px (Logo 56) | 70 → 70 px (Logo 46) | 0 px |

Die Werte schwanken je nach Inhalt des Kopfes, etwa mit Suche, Menü und Titel; deshalb gibt es keine festen Höhen.

## 6. Barrierefreiheit

| Anforderung | Umsetzung |
|---|---|
| Keine abgeschnittenen Inhalte | keine feste Höhe, kein `overflow: hidden`. Bei 150–200 % bricht der Kopf wie bisher um, beim Scrollen ebenso |
| Navigation | Menüpunkte und Menü-Button bleiben mindestens 44 px groß |
| Fokus | Fokusmarkierung unverändert. Fokussierte Elemente und Sprungziele liegen unter dem Kopf (WCAG 2.4.11), geprüft mit der Tastatur |
| Kontrastmodi | Die Farben des Kopfes kommen weiter aus den Kontrastregeln |
| Systemkontrastdesign | Linie in `CanvasText`, weil Schatten dort entfallen |
| Bewegung | `prefers-reduced-motion` und „Bewegung aus“ schalten die Übergänge ab |

## 7. Grenzen

- **Kopf über einem Banner:** In Lebensfreude und Tradition bleibt der transparente Kopf über dem Banner wie bisher. Beim Scrollen bekommt er die Kopffarbe.
- **Smartphone:** Ist der Kopf schon klein (etwa 70–77 px), ändert sich seine Höhe beim Scrollen kaum. Sie wird aber nie größer.
- **Zweizeilig (Klarheit):** Beim Scrollen fehlt die Infoleiste mit Telefon und E-Mail; oben auf der Seite ist sie unverändert. Das ist eine Frage zur Freigabe 18.
- **Teststatus:** emuliert in Chromium, Firefox und WebKit. Echte Geräte, Screenreader und Zoom bis 400 % sind Prüfungen in Phase 8.
