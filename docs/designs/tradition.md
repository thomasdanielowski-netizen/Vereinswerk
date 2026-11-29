# Design 4 „Tradition – Wir mittendrin“ – Gestaltungsspezifikation

| | |
|---|---|
| Stand | 27.11.2026, Phase 1b, Version 1.0 der Spezifikation |
| Grundlage | `docs/analyse/referenz-wir-mittendrin/analyse.md` + `messwerte.json` (gemessen am 27.11.2026) |
| Ziel | Besucher der bisherigen TYPO3-Seite finden nach dem Wechsel ein **weitgehend vertrautes Erscheinungsbild**. Die Seite wird mit der gemeinsamen Wir-mittendrin-Komponentenbibliothek umgesetzt und ist barriereärmer, schneller und sicherer. |
| Gilt für | Style Variation `styles/tradition.json`, `designs/tradition/design.json`, `designs/tradition/design.css`, Template-Part-Varianten `header-klassisch`, `footer-klassisch`, Demo-Set „Tradition“ |
| Verbindliche Regeln | keine Übernahme von TYPO3-Code, CSS-Dateien oder Originalbildern; keine Ressourcen von der Live-Seite laden; Logo und Fotos lädt der Administrator rechtmäßig hoch; die Schrift wird aus der offiziellen OFL-Quelle neu eingebunden |

Die Werte sind **gemessen** (Spalte „Referenz“) und auf die **semantischen Wir-mittendrin-Tokens** abgebildet (Spalte „Token“). Abweichungen stehen in Abschnitt 11 mit Begründung.

---

## 1. Gestaltungsprinzipien des Designs

1. **Hell und freundlich:** weißer Grund, viel Weißraum, großzügige Abschnittsabstände (bis 200 px).
2. **Orange als Markenanker:** Buttons, hervorgehobene Wörter, Aufzählungspunkte und Fußbereich sind orange, die Wellen-Trenner in Pfirsich.
3. **Weiche Formen:** Pillen-Buttons, Bilder mit großem Radius (40 px) und versetztem Pfirsich-Schatten, wellenförmige Abschnittsübergänge.
4. **Ruhige Typografie:** eine Schrift (Open Sans), Überschriften in normalem Gewicht, einzelne Schlüsselwörter **orange und fett**.
5. **Bildstarke Abschnitte:** Bild und Text im Wechsel, Text auf hellem Bildschleier, orange Box überlappt Bild.

## 2. Farb-Tokens

| Token (Wir-mittendrin) | Referenz | Tradition-Wert | Verwendung |
|---|---|---|---|
| `primary` | `#EA670C` | `#EA670C` | Markenfarbe: Flächen, Rahmen, Symbole, große Hervorhebungen (≥ 24 px oder ≥ 18,66 px fett) |
| `primary-strong` (neu, Textvariante) | `#B9520A` (im Referenz-CSS vorhanden) | `#B9520A` | orange Text in Normalgröße, Links auf Grau, Button-Hover, Flächen mit weißem Fließtext (Kontrast 4,91 : 1 zu Weiß) |
| `primary-soft` | `#F58334` | `#F58334` | nur dekorativ (Unterlisten-Punkte); **nicht** als Hover-Fläche mit weißem Text |
| `accent` | `#F7C6A6` | `#F7C6A6` | Wellen, Linien, versetzter Bildschatten (mit 44 % Deckkraft), Hover-Ring |
| `secondary` | `#2B73BA` | `#2B73BA` | hervorgehobene Absätze (4,92 : 1 auf Weiß) |
| `text`, `heading` | `#110A35` | `#110A35` | Fließtext und Überschriften (18,77 : 1) |
| `text-on-image` | `#323232` | `#323232` | Text über Bildschleier |
| `base` | `#FFFFFF` | `#FFFFFF` | Seitenhintergrund |
| `base-alt` | `#F0F0F0` | `#F0F0F0` | graue Boxen |
| `header-bg` | transparent / `#FFFFFF` | transparent über Banner, sonst `#FFFFFF` | Kopfbereich |
| `header-text` | `#110A35` | `#110A35` | Menülinks |
| `footer-bg` | `#EA670C` | **`#B9520A` (Standard)**, Option „Originalfarbe“ `#EA670C` | Fußbereich (siehe Abweichung A3) |
| `footer-text` | `#FFFFFF` | `#FFFFFF` | |
| `button-bg` / `button-text` | `#EA670C` / `#FFFFFF` | `#EA670C` / `#FFFFFF` mit **fetter Beschriftung 20 px** (große Schrift nach WCAG, 3,26 : 1 ≥ 3 : 1) | siehe A2 |
| `border` | `#E6E6E6` | `#E6E6E6` (dekorativ), Formularfelder `#7A7A7A` (≥ 3 : 1) | |
| `focus` | – (unsichtbar) | `#110A35` (Ring) + `#F7C6A6` (äußerer Halo) | siehe A1 |
| `success` / `warning` / `danger` | (Formular-CSS) | `#2E7D32` / `#8A5A00` / `#B10000` | Hinweisboxen und Formularfehler (Werte in Phase 3 per Validator geprüft) |

**Hervorhebung in Überschriften:** Absatzformat „Markenwort“ (`.has-primary-color` + `strong`) ergibt Orange, fett. In Überschriften ab 24 px nutzt es `primary`; in Fließtext automatisch `primary-strong`.

## 3. Typografie-Tokens

| Token | Referenz | Tradition-Wert (theme.json, flüssig) |
|---|---|---|
| `font-family.body` / `heading` | Open Sans | **Open Sans** (OFL-1.1, variable Schrift, lokal, Unicode-Subset Latin + Latin-Ext; Gewichte 400, 600, 700 + 400 kursiv) |
| `font-size.body` | 20 px auf allen Geräten | `1.25rem` (20 px), fest |
| `font-size.small` | 16 px (Fußzeile) | `1rem` |
| `font-size.h1` | 36–52 px (`clamp(36px,7vw,52px)`) | `clamp(2.25rem, 1.6rem + 2.6vw, 3.25rem)` |
| `font-size.h2` | 33–48 px | `clamp(2.0625rem, 1.5rem + 2.3vw, 3rem)` |
| `font-size.h3` | 30–44 px | `clamp(1.875rem, 1.4rem + 2vw, 2.75rem)` |
| `font-size.h4` / `h5` | nicht gemessen (selten) | `1.75rem` / `1.5rem`; H6 `1.25rem` (Herleitung, in Phase 3 visuell prüfen) |
| `font-size.x-large` („großer Text“) | 26–40 px | `clamp(1.625rem, 1.2rem + 1.6vw, 2.5rem)` |
| `line-height` | 1,35 (alles) | Überschriften 1,35; **Fließtext 1,5** (siehe A6) |
| `font-weight.heading` | 400 | 400 |
| `font-weight.strong` | 700 | 700 |
| Absatzabstand nach Überschrift | `1.5em` | `blockGap` für Überschrift + Absatz: `1.5em` |
| Buttons | 20 px / 400, sekundär 600 | 20 px / **700** (siehe A2) |

## 4. Layout-, Abstands- und Form-Tokens

| Token | Referenz | Tradition-Wert |
|---|---|---|
| `layout.wideSize` | 1300 px | `1300px` |
| `layout.contentSize` | 1300 px (Textblöcke volle Breite) | `1300px` für Abschnitte; Lesetext in Rechtstexten `860px` (Lesbarkeit, A7) |
| Seitenrand | 4 % je Seite (92 % Breite) | `padding-inline: max(4vw, 1rem)` |
| Spacing-Skala (`spacing.20 … 80`) | 15/20/30/45/50/70/80/130/200 px | `20`=20, `30`=30, `40`=45, `50`=70, `60`=80, `70`=130, `80`=200 (jeweils flüssig, mobil ca. 40–50 % kleiner) |
| Abschnittsabstand Standard | 130 px (mobil ≈ 50 px) | `spacing.70` |
| Abschnittsabstand groß | 200 px | `spacing.80` |
| Rastersp. Abstand | 80 px (mobil 20 px) | `blockGap` Columns `clamp(1.25rem, 5vw, 5rem)` |
| `radius.image` / `radius.card` | 40 px (≤ 450 px: 20 px) | `clamp(1.25rem, 3vw, 2.5rem)` |
| `radius.button` | 99 px | `999px` |
| `shadow.image-offset` | 20 px versetzt, `rgba(247,198,166,.44)` | `clamp(10px,2.5vw,20px) clamp(10px,2.5vw,20px) 0 0 rgb(247 198 166 / .44)` |
| `shadow.header` | `0 2px 15px rgba(0,0,0,.1)` | dto. |
| Rahmenlinien Abschnitt | 3 px `#F7C6A6` | dto. |

## 5. Kopfbereich (`parts/header-klassisch`)

| Merkmal | Spezifikation |
|---|---|
| Aufbau | Logo links, Hauptnavigation rechts, zuletzt hervorgehobener Button „Jetzt Spenden“ (Core-Navigation; Button als eigener Core-Button-Block mit Style „Outline“) |
| Desktop > 1200 px, Seitenanfang | über dem Banner **transparent**, Höhe 198 px, Logo 157 × 138 px (Vollversion mit Schriftzug), Abstand der Menüpunkte 30 px, Linkfarbe `heading`, 20 px/400 |
| Desktop beim Scrollen | weiß + `shadow.header`, Höhe 70 px, Logo wechselt auf das **Bildzeichen** 70 × 70 px (zweites Logo-Feld „kompaktes Logo“ in den Vereinsdaten); Übergang 0,3 s, entfällt bei `prefers-reduced-motion` |
| Aktiver Menüpunkt | Farbe `primary` **und** Unterstreichung 2 px (A4); `aria-current="page"` (Core) |
| Hover Menülink | Farbe `primary-strong` |
| Spenden-Button | Outline-Pille: Rahmen 2 px `primary`, Text `primary-strong` 700, Padding 9/40/11 px; Hover gefüllt `primary-strong` + Halo `accent`; auf der Spendenseite gefüllt |
| Untermenüs | Die Referenz hat keine; Wir-mittendrin zeigt sie im Stil der Referenz-CSS: weiße Fläche, Schatten `shadow.header`, Trennlinien `#F0F0F0`, Links 18 px |
| ≤ 1200 px | weißer Header 70 px, Bildzeichen-Logo, **Menü-Button** (Core-Overlay-Schalter, Symbol: drei orange Striche/„X“, beschriftet „Menü“ für Screenreader) |
| Mobiles Menü | Panel unter dem Header in voller Breite, weiß, Einträge 20 px mit 20 px vertikalem Abstand, Trennlinien `#F0F0F0`, Spenden-Button als letzter Eintrag; Schließen mit Escape, Fokusfalle (Core) |
| Sprungziele | `scroll-padding-top: 90px` (Desktop) / `80px` (mobil), A9 |

## 6. Banner (Hero) – Pattern „Banner Tradition“

| Variante | Spezifikation |
|---|---|
| Startseite (`hero-tradition-gross`) | Cover-Block, Mindesthöhe 830 px Desktop / 400 px Tablet / angepasst an den Inhalt mobil; Fokuspunkt einstellbar (Desktop und Smartphone getrennt); Overlay: kein Schleier (das Referenzbild ist hell), optional weißer Schleier 0–60 %; Inhalt linksbündig im Container, Abstand oben 100 px unterhalb des Headers; H1 52 px mit Markenwort; Unterzeile 20 px; 2 Buttons (gefüllt + Outline), mobil untereinander |
| Unterseiten (`hero-tradition-seite`) | Mindesthöhe 550 px / 400 px / 250 px; **weißer Schleier ca. 60 %** über dem Bild; H1 in `primary` (Seitentitel), optional Einleitungstext |
| Welle | eigene SVG-Form (neu gezeichnet), Farbe `accent`, Höhe `clamp(90px,10vw,164px)`, ragt 40 % in den nächsten Abschnitt; als Block-Style „Welle unten“ für Cover und Group verfügbar (dekorativ, `aria-hidden`) |
| Einblenden | Text fährt sanft von links ein (Wir-mittendrin-Animation „Einschieben links“), nur ohne Reduced Motion |
| Lesbarkeit | Bei Text auf Bild prüft der Editor den Kontrast gegen den Schleier und warnt, falls der Schleier zu schwach ist |

## 7. Inhaltsbausteine (Abbildung auf die Komponentenbibliothek)

| Referenzbaustein | Wir-mittendrin-Umsetzung | Tradition-Ausprägung |
|---|---|---|
| Text zentriert mit Markenwort | Core Heading/Paragraph, Pattern „Überschrift mit Einleitung“ | H2 zentriert, Markenwort orange fett |
| 2-spaltiger Text | Core Paragraph mit Block-Style „Zwei Spalten“ (CSS `column-count: 2`, Abstand 40 px, mobil einspaltig) | dto. |
| Bild-Slider + Text (Raster 2-spaltig, Bild links/rechts) | Pattern „Bild mit Text“ / „Text mit Bild“: Core Columns + `wir-mittendrin/slider` (Bild-Slideshow) bzw. Core Image | Bild quadratisch 1:1, Radius `radius.image`, **versetzter Pfirsich-Schatten**, Slider-Steuerung: Punkte (aktiv `primary`) + Pfeile, unten im Bild, **beschriftet** („Vorheriges Bild“/„Nächstes Bild“/„Bild 2 von 4“), kein Autoplay, Überblendung |
| Text-Bild mit Hintergrund | Pattern „Text mit Hochformatbild auf Hintergrund“: Cover (Bild + 90 % Weißschleier) mit Section Style „Linien oben/unten“ (3 px `accent`) | Hochformatbild rechts (1:2), Radius, Pfirsich-Schatten (statisch; Animation optional, A8) |
| Text auf Bild | Pattern „Text auf Bild“: Cover mit hellem Schleier, Text `text-on-image`, Überschrift fett, großer Text `x-large`, Outline-Button, Welle unten | dto. |
| Kontaktbox (orange Box überlappt Bild) | Pattern „Box mit Bild (überlappend)“: Group mit Section Style `abschnitt-akzent` + Image, CSS-Grid-Überlappung (Theme-CSS, ohne Positionierungs-Hacks) | Box `primary-strong` (Standard) bzw. `primary` (Option), Radius, Text weiß, Button weiß mit `heading`-Text; mobil: Bild oben, Box darunter |
| Graue Box | Section Style `karte-flaeche` (`base-alt`, Radius, Innenabstand 80 px / 4 %) | dto.; Downloads als `wir-mittendrin/downloads` statt H1-Links (A5) |
| Kartenbox mit Einwilligung | `wir-mittendrin/map-link` bzw. `wir-mittendrin/privacy-embed` | lokales Platzhalterbild (vom Verein: eigener Kartenausschnitt mit Lizenz, z. B. OpenStreetMap-Export), weiße Box mit Rahmen, Button `primary` |
| Vorstandsliste | Personen-Modul, Darstellung „Kompakte Liste 3-spaltig“ | Funktion `primary-strong` klein (16 px, 600), Name 20 px |
| Unterstützerliste (orange Box) | Partner-Modul (Darstellung „Namensliste“) oder Pattern „Dankesliste“ | Box `abschnitt-akzent`, zentriert |
| Spendenbox | `wir-mittendrin/donation` | Box `abschnitt-akzent`; IBAN mit Kopieren-Button, BIC, Bank, EPC-QR-Code auf weißem Feld, PayPal-Button |
| Listen | Core List mit Block-Style „Punkte Marke“ | Punkte 14 px `primary`, Einzug 32 px; Unterlisten `primary-soft` |
| Externe Links | Theme-CSS | Symbol „extern“ + Text „(öffnet externe Seite)“ für Screenreader |

### Zusätzliche moderne Komponenten im Tradition-Stil

Diese Komponenten gibt es auf der Referenzseite nicht. Sie folgen denselben Regeln: Radius, Pfirsich-Schatten, Pillen-Buttons, Markenwort, Wellen.

| Komponente | Tradition-Ausprägung |
|---|---|
| Projektkarten / Beitragskarten | Bild 1:1 oder 4:3 mit Radius und Pfirsich-Schatten, Titel 24–28 px (400), Statusabzeichen als orange Pille, Textlink „Mehr erfahren“ in `primary-strong` |
| Veranstaltungsliste | Datum als oranges Feld mit Radius (Tag groß, Monat klein), Titel, Ort mit Orts-Symbol |
| Akkordeon / FAQ | Fragen 20 px/600, Trennlinie `#F0F0F0`, Plus/Minus-Symbol in `primary` |
| Registerkarten | Pillen-Reiter; aktiver Reiter gefüllt `primary-strong` |
| Formulare | Felder mit Radius 12 px, Rahmen `#7A7A7A`, Fokus-Ring wie A1, Pflichtfeld-Stern `primary-strong`, Absenden-Button primär |
| Galerie | Kacheln mit Radius `radius.image` (kleiner Wert 20 px), Abstand 20 px; Lightbox dunkel |
| Kennzahlen | Zahl 52 px in `primary` (fett), Beschriftung 20 px |
| Zitat | großes Anführungszeichen in `accent`, Text 26 px kursiv |
| Hinweisboxen | `base-alt` + linke Leiste 6 px in Statusfarbe |
| Breadcrumbs | 16 px, Trenner „›“, aktuelle Seite `heading` |
| Fortschrittsanzeige | Balken 12 px, Radius voll, Füllung `primary`, Hintergrund `accent` 44 % |

## 8. Fußbereich (`parts/footer-klassisch`)

| Merkmal | Spezifikation |
|---|---|
| Übergang | Welle (`accent` über `footer-bg`), wie Referenz |
| Fläche | `footer-bg` (Standard `#B9520A`, Option `#EA670C`), Text Weiß 20 px, Innenabstand 80 px oben und unten |
| Spalten (Desktop 3, ≤ 960 px 1) | 1: Logo in Weiß (eigenes Logo-Feld „Logo auf dunklem Grund“), 2: E-Mail (als `mailto:`-Link) + Adresse mit Orts-Symbol (Bindung an die Vereinsdaten), 3: Footer-Menü als Liste mit weißen Punkten |
| Unterzeile | 16 px: © {aktuelles Jahr} {Vereinsname} · Datenschutz · Impressum · optional Zusatzlink; Links unterstrichen beim Hover **und** bei Fokus |
| Optionen (aus dem Projektauftrag, abschaltbar) | Bankverbindung, Spenden-Button, Social-Media-Links, „Nach oben“-Button (rund, weiß mit orangem Pfeil, ab 600 px Scrolltiefe, mobil sichtbar) |

## 9. Bewegung

| Effekt | Referenz | Tradition |
|---|---|---|
| Einblenden beim Scrollen | fadeInLeft/Right/Up | Wir-mittendrin-Animation „sanft einblenden“ (Standard: an, Desktop); mobil aus; aus bei Reduced Motion |
| Animierter Bildschatten | Endlosschleife 8 s | **standardmäßig aus** (A8), optional „lebendiger Schatten“, nie bei Reduced Motion |
| Header-Übergang | 0,3 s | dto., nicht bei Reduced Motion |
| Slider | Überblenden, kein Autoplay | dto.; Autoplay nur optional mit Pause-Schalter |

## 10. Responsive Verhalten

| Breite | Verhalten |
|---|---|
| > 1200 px | voller Header (transparent über dem Banner), Raster mehrspaltig |
| 961–1200 px | Header kompakt mit Menü-Button (wie Referenz). **Option:** voller Header bis 1024 px, wenn die Menüpunkte passen (Messung in Phase 3) |
| ≤ 960 px | alle Raster einspaltig; Bild vor Text; Kontaktbox: Bild oben |
| ≤ 450 px | Radien klein (20 px), Buttons volle Breite bei Platzmangel, Abstände ca. 40–50 % |
| Allgemein | kein horizontaler Überlauf (Test bei 320 px), Bedienelemente ≥ 44 × 44 px, Fließtext bleibt 20 px |

## 11. Abweichungen vom Original mit Begründung

| Nr. | Abweichung | Begründung | Sichtbarkeit |
|---|---|---|---|
| A1 | sichtbarer Fokusindikator: 3 px `#110A35` mit 2 px Abstand + Pfirsich-Halo | WCAG 2.4.7 / 2.4.11 / 1.4.11; das Original hat keinen sichtbaren Fokus (B1) | nur bei Tastaturbedienung |
| A2 | Button-Beschriftung fett (700) statt 400; Hover dunkler (`#B9520A`) statt heller (`#F58334`) | Weiß auf `#EA670C` (3,26 : 1) ist nur für große bzw. fette Schrift ausreichend; Hover `#F58334` hätte 2,57 : 1 | gering |
| A3 | Fußbereich und orange Boxen standardmäßig `#B9520A` statt `#EA670C`; Option „Originalfarbe“ mit Kontrastwarnung im Admin | Weißer Fließtext 20 px auf `#EA670C` = 3,26 : 1 < 4,5 : 1 | **deutlich** (dunkleres Orange) – **entschieden 28.11.2026** (Option „Originalfarbe“ bleibt) |
| A4 | aktiver Menüpunkt zusätzlich unterstrichen | Information nicht nur über Farbe (WCAG 1.4.1) | gering |
| A5 | Downloads als Download-Liste (mit Dateityp und -größe) statt als H1-Überschrift | Überschriftenhierarchie (B5), bessere Information | mittel |
| A6 | Zeilenhöhe Fließtext 1,5 statt 1,35 | Lesbarkeit und WCAG 1.4.12 | gering |
| A7 | lange Rechtstexte mit begrenzter Zeilenlänge (860 px) | Lesbarkeit | gering |
| A8 | animierter Bildschatten standardmäßig aus | keine dauerhafte Bewegung ohne Nutzen (Projektauftrag Abschnitt 27) | gering |
| A9 | `scroll-padding-top` für Sprungziele | Fokus nicht verdeckt (B12) | keine |
| A10 | ein H1 pro Seite; Startseiten-Banner nicht auf Rechtstexten wiederholt | Semantik (B5) | Rechtstexte erhalten das Unterseiten-Banner |
| A11 | Slider-Steuerung beschriftet und deutsch; Slider ohne jQuery | Barrierefreiheit (B8), Performance (B13) | keine |
| A12 | Menü-Button echtes `<button>` mit „Menü“-Beschriftung | Tastaturbedienbarkeit (B2) | keine |
| A13 | Kartenplatzhalter: eigenes, lizenziertes Bild statt Google-Maps-Screenshot | Urheberrecht | gering |
| A14 | Wellen-SVG neu gezeichnet (ähnliche Form) | keine Übernahme fremder Gestaltungsdateien | minimal |
| A15 | Agentur-Link der bisherigen Seite entfällt (frei konfigurierbarer Zusatzlink) | gehört nicht zum Theme | – |
| A16 | Links, Markenwort im Fließtext und orange Textstellen in `#A34709` statt `#B9520A` (Token `accent-strong`); aktiver Menüpunkt ebenfalls in dieser Farbe statt `#EA670C` | `#B9520A` erreicht auf Weiß 4,91 : 1, auf den grauen Boxen (`#F0F0F0`) aber nur 4,30 : 1; `#EA670C` als Menütext in 20 px/400 nur 3,25 : 1. Ergänzt in Phase 3 (Befund der Kontrastprüfung); **entschieden 28.11.2026, Auftraggeber** | gering (etwas dunkleres Orange in Texten) |
| A17 | Startseiten-Banner mit weißem Schleier 60 % (Token `on-image.scrim`) statt ohne Schleier | Text bleibt auf jedem Foto lesbar, nicht nur auf dem hellen Referenzbild (§6 erlaubt 0–60 %). **Vorschlag Phase 7**, Entscheidung bei Freigabe 15 | mittel (Bild wirkt heller als im Original) |
| A18 | Seitentitel im Unterseiten-Banner in `accent-strong` (`#A34709`) statt `primary` (`#EA670C`) | dasselbe Token wie das Markenwort auf Bildern (A16): Orange auf dem Schleier über einem Foto erreicht nicht sicher 3 : 1. **Vorschlag Phase 7**, Entscheidung bei Freigabe 15 | gering (etwas dunkleres Orange) |
| A19 | Spenden-Button im Kopfbereich bleibt zwischen 600 und 1199 px neben dem Menü-Button sichtbar (Referenz: nur im Menü) | „Spenden“ steht nicht im Hauptmenü und wäre sonst auf Tablets nicht erreichbar. **Vorschlag Phase 7** | gering |

## 12. Benötigte Originalressourcen (vom Verein bereitzustellen)

| Ressource | Format | Status |
|---|---|---|
| Logo voll (Bildzeichen + Schriftzug), farbig | SVG | offen |
| Logo-Bildzeichen (kompakter Header) | SVG | offen |
| Logo weiß (Fußbereich) | SVG | offen |
| Bannerfoto „Gruppe mit Luftballons“ in Originalauflösung + Rechte | JPG ≥ 2400 px | offen |
| Fotos der Abschnitte (Haus, Hühner, Snoezelraum, Karneval, Sommerfest, Personen) + Einverständnis der abgebildeten Personen | JPG | offen |
| Hintergrundbild Text-Bild (AdobeStock) – Lizenz für die neue Website | JPG | offen |
| PDF Mitgliedsantrag, PDF Foto-Einverständnis (möglichst barrierefrei) | PDF | offen |
| Kartenplatzhalter (lizenziert) | JPG/WebP | offen |

Bis diese Ressourcen vorliegen, verwendet die Demo **deutlich gekennzeichnete Platzhalter** („Platzhalter – Foto vom Verein einsetzen“).

## 12a. Umsetzungsstand Phase 3 (28.11.2026)

| Bereich | Stand |
|---|---|
| Tokens (Farben, Typografie, Abstände, Formen) | umgesetzt in `designs/tradition/theme.json` gemäß §2–4, inkl. A16 |
| Kopfbereich „klassisch“ | umgesetzt: transparent über dem Banner, beim Scrollen weiß mit Schatten und kompaktem Logo (70 px); Spenden-Button als Kontur-Pille. **Offen:** kompaktes Bildzeichen-Logo als zweites Logo-Feld (Phase 4, Vereinsdaten); ~~Menü-Umbruch bei 1200 px~~ (erledigt Phase 7: unter 1200 px Menü-Button, Kopfbereich 70 px) |
| Banner | Mindesthöhe 830 px ab 1200 px Breite, weißer Schleier 60 %, Markenwort orange; die Banner-Patterns „Tradition groß/Seite“ folgen in Phase 5; **Phase 7:** 830 px nur auf der Startseite (ab 1000 px), Unterseiten 550 / 400 / 250 px, Seitentitel orange (A18) |
| Welle | eigene SVG (A14) als Trenner, „Welle unten“ für Gruppe/Banner und im Fußbereich |
| Bilder | Block-Style „Versetzter Schatten“ (Pfirsich 44 %), Radius `clamp(1.25rem, 3vw, 2.5rem)` |
| Fußbereich „klassisch“ | Welle, drei Spalten (Logo + Name, Kontakt aus den Vereinsdaten, Menü mit weißen Punkten), Unterzeile; Fläche `#B9520A` (A3) |
| Option „Originalfarbe“ | im Manifest (`design.json`), Kontrastwarnung in der Kontrastprüfung und im visuellen Test; Anzeige in der Verwaltung ab Phase 4b |
| Vergleich mit der Referenz | erster Bildschirm bei 1440 und 390 px in `docs/berichte/phase-3/tradition-vergleich-*.jpg`; Ganzseiten-Vergleich mit dem Demo-Set „Tradition“ (Phase 5/7) |

## 13. Abnahme

- **Visueller Vergleich (T-VIS-SITE-TRADITION):** Für jede der 10 Referenzseiten wird die Tradition-Demo bei 1440, 1024, 768 und 390 px aufgenommen und neben bzw. über die Referenz-Screenshots (`docs/analyse/.../screenshots/`) gelegt. Bewertet werden Gesamteindruck, Header, Banner, Typografie, Farben, Abstände, Bilder, Boxen und Fußbereich nach dem Bogen aus ADR-023.
- **Messbarer Abgleich:** Die Abweichung der gemessenen Werte (Schriftgrößen, Breiten, Radien, Farben) bleibt innerhalb von ±2 px bzw. identischen Farbwerten, außer bei den Abweichungen A1–A15.
- **Bewertung an vollständig gerenderten Seiten** (Q6), nicht an Einzelkomponenten.
- **A3 entschieden (28.11.2026, Auftraggeber):** Standard `#B9520A` für Flächen mit weißem Fließtext; Originalorange `#EA670C` als wählbare Option mit Kontrastwarnung im Admin. Abstimmung mit dem Verein bleibt empfohlen.

## 13a. Vergleich mit der Referenz (Phase 7, 29.11.2026, emuliert)

**Vorgehen:** `tools/migration/wir-mittendrin/compare.mjs` nimmt eine Testinstallation mit dem Importpaket und dem Design Tradition in 1440, 1024, 768 und 390 px auf (Chromium, Bewegung reduziert) und vergleicht 16 Messpunkte mit den Messwerten der Analyse vom 27.11.2026 (die Live-Seite wurde dafür nicht erneut abgerufen). Toleranz ±2 px, Farben exakt; A1–A19 gelten als begründet. Neun Referenzseiten; `/sitemap/` wird laut Migrationskonzept nicht importiert.

**Ergebnis:** Erster Lauf 354 Abweichungen außerhalb der Toleranz, nach den Korrekturen 32 (alle erklärt, siehe unten). Messwerte: `docs/designs/abnahme/tradition-vergleich/messwerte.md`; Bildpaare (erster Bildschirm 1440 und 390 px): `docs/designs/abnahme/tradition-vergleich/*.jpg`; alle Breiten und ganze Seiten nur lokal (`.local/compare/`).

**Korrigiert (Theme, Design Tradition):**

| Befund | Korrektur |
|---|---|
| Unterseiten-Banner 830 statt 550 px hoch | Höhen nach §6: Startseite 830 px ab 1000 px, Unterseiten 550 / 400 / 250 px |
| zwischen 600 und 1199 px volles Menü in zwei Zeilen, Kopfbereich 162–198 px | Menü-Button unter 1200 px, Kopfbereich und Logo 70 px (§10) |
| Überschriften bei 768 px 13 % kleiner (fließende Größen bis 1440 px) | Größen erreichen den Höchstwert bei 768 px (52 / 48 / 44 px), wie die Referenz |
| gefüllte Buttons 48 statt 51 px hoch; Kontur-Buttons 55 px | Innenabstand 0,575em; Kontur-Buttons nutzen dieselben Innenabstände (gilt für alle Designs) |
| Kontur-Buttons fett (700) statt halbfett | 600 wie die Referenz (A2 betrifft nur Weiß auf Orange) |
| Text im Banner `#323232` statt `#110A35` | Banner-Text in `text`; `#323232` bleibt für „Text auf Bild“ |
| orange und graue Boxen eckig | runde Ecken (Karten-Radius), wenn die Box nicht die volle Breite hat |
| Smartphone: lange Button-Beschriftungen zweizeilig | schmalere Innenabstände unter 600 px |

**Korrigiert (Importpaket):** Markenwörter (`maincolortext`) als Stil „Markenwort“ statt fett-dunkel; Banner-Inhalt über die volle Containerbreite (H1 einzeilig); Banner-Unterzeile in Fließtextgröße; Rechtstexte mit Unterseiten-Banner (A10); Text in zwei Spalten (`textcolumns`) mit dem Absatzstil „Zwei Spalten“; große Schrift (`largetext`) als „Großer Text“. Die Extraktion wurde dafür offline aus den gespeicherten Seiten neu ausgewertet.

**Verbleibende Abweichungen:**

| Bereich | Abweichung | Einordnung |
|---|---|---|
| Logo (1440 px) | 130 statt 138 px hoch, ohne Schriftzug „WIR MITTENDRIN“ | Ressource: Logo voll als SVG fehlt noch (§12) |
| Bannerhöhe Smartphone | 250 statt 307 px | Referenz misst den darüberliegenden Kopfbereich mit; bei uns liegt er erst ab 782 px über dem Banner (70 + 250 = 320 px) |
| Bannerhöhe einzelne Seiten | 572 / 652 statt 550 px (Über uns, Spenden) | inhaltsabhängig (längerer Text im Banner) |
| Button auf „Freunde & Förderer“ | erster gefüllter Button weiß statt orange | Messartefakt: Der synchronisierte Block „Geben“ stammt von der Startseite (dort Kontur-Button) |
| Slider | Steuerung unter dem Bild mit Vor/Zurück | A11 |
| Text-Bild mit Hintergrundbild | graue Fläche statt Foto im Hintergrund | Ressource: Lizenz des AdobeStock-Bildes offen (§12) |
| Karte auf „Freunde & Förderer“ | fehlt (nur auf der Startseite) | A13; Mapbox-Einwilligung entfällt |
| „Werden auch Sie ein Teil dieses Weges.“ | dunkel statt blau (`secondary`) | nicht übernommen (Extraktion kennt `secondarycolortext` nicht) – kleiner Nachtrag möglich |
| Silbentrennung | lange Wörter in Überschriften werden getrennt („För-derprojekte“) | gewollt für schmale Spalten; in der Referenz ohne Trennung |

Alle Werte sind emuliert (Chromium); keine echten Geräte. Die Bewertung des Gesamteindrucks (ADR-023) triffst du im Bewertungsbogen.
