# Analyse der Referenzwebseite www.wir-mittendrin.de

| | |
|---|---|
| Stand | 27.11.2026 (Phase 1b) |
| Gegenstand | öffentliche Webseite des Vereins „Wir mittendrin e. V.“ (TYPO3) |
| Zweck | Grundlage für Design 4 „Tradition – Wir mittendrin“ (`docs/designs/tradition.md`) und die Migration (`docs/migration/`) |
| Vorgehen | ausschließlich lesend: Abruf der öffentlichen Seiten laut `sitemap.xml` (robots.txt beachtet), keine Formularabsendungen, keine Logins, keine Änderungen an der Live-Seite |
| Werkzeuge | `curl` (HTML, CSS, JS, Sitemap), Playwright/Chromium (berechnete Styles, Screenshots, Tastatur-Stichprobe), Skript `tools/analyse/referenz-analyse.js` |
| Rohdaten | `messwerte.json` (berechnete Styles aller Seiten × 4 Breiten), `screenshots/` |

> **Hinweis zu den Screenshots:** Sie enthalten urheberrechtlich geschützte Fotos und das Logo des Vereins (teilweise Stockfotos). Sie dienen nur der internen Analyse in diesem privaten Repository und dürfen weder veröffentlicht noch in Installationspakete übernommen werden. Der Build schließt `docs/` grundsätzlich aus.

> **Hinweis zur Messung:** Die Bildschirmbreiten 1440, 1024, 768 und 390 px sind im Browser **emuliert**. Echte Geräte wurden nicht getestet. Die Seite lädt beim Aufruf das selbst gehostete Matomo (`matomo.wir-mittendrin.de`); die Analyseaufrufe wurden dort möglicherweise gezählt.

---

## 1. Zusammenfassung

- **Umfang:** 10 öffentliche Seiten, flache Navigation ohne Untermenüs, 2 PDF-Dokumente, 49 unterschiedliche Bild- und Dokumentdateien.
- **Gestaltung:** freundlich, hell, bildstark. Prägend sind das Orange `#EA670C` (Logo, Buttons, Hervorhebungen, Fußbereich), eine sehr dunkle Blau-Violett-Textfarbe `#110A35`, Pfirsich `#F7C6A6` für Wellen-Trenner und versetzte Bildschatten, stark abgerundete Bilder (Radius 40 px) und Pillen-Buttons. Die einzige Schrift ist Open Sans (lokal eingebunden).
- **Seitenaufbau:**
  - Oben ein großes Bildbanner mit hellem Schleier und einer Pfirsich-Welle am unteren Rand.
  - Darunter eine Abfolge von Bild-Text-Abschnitten (Bild-Slider links oder rechts).
  - Dazu ein Bild-mit-Text-Banner, eine orange Kontaktbox, die ein Bild überlappt, und eine Kartenbox mit Einwilligungsschalter.
  - Am Ende ein oranger Fußbereich mit Welle.
- **Wiederkehrende Bausteine:** Die meisten Unterseiten verwenden dieselben Bausteine (Kontaktbox und „Geben, fördern und erhalten!“ als TYPO3-Verweise).
- **Wichtige Qualitätsbefunde** (Details in Abschnitt 9):
  - fehlende Fokusmarkierungen; Menü-Schalter nicht per Tastatur bedienbar
  - Kontrast Weiß auf Orange 3,26 : 1 (für normalen Text zu niedrig)
  - viele Bilder ohne Alternativtext
  - mehrere H1-Überschriften pro Seite
  - Das **Kontaktformular zeigt keine Eingabefelder** (Stand der Analyse).
  - horizontaler Überlauf auf Smartphones auf 2 Seiten
  - Rechtstexte verweisen auf das TMG

## 2. Technische Basis (nur zur Information, es wird nichts übernommen)

| Bereich | Befund |
|---|---|
| CMS | TYPO3 (Version im HTML nicht angegeben), Seiten-Extension `pxwirmittendrin` der Agentur Homepage Helden |
| Formulare | TYPO3-Extension Powermail |
| JavaScript | jQuery 3.6.0, Modernizr, `main.min.js` (125 kB, enthält slick-Slider und Scroll-Animationen) |
| Slider | slick: `fade: true`, `infinite: true`, Pfeile + Punkte, **kein Autoplay** (Standard `autoplay: false`) |
| Schriften | Open Sans 400/600/700 + Kursiv, lokal (`/typo3conf/ext/…/Fonts/`, EOT/WOFF/TTF/SVG) |
| Statistik | Matomo, selbst gehostet unter `matomo.wir-mittendrin.de` (Einwilligung ungeklärt, siehe Abschnitt 9) |
| Karte | Mapbox, erst nach Klick (Einwilligungsschalter mit Platzhalterbild) |
| Externe Anfragen beim Laden | keine; alle geladenen Ressourcen kommen von `*.wir-mittendrin.de` (gemessen in allen 4 Breiten) |
| Hosting | laut Datenschutzerklärung Mittwald |
| HTTP | `cache-control: max-age≈3000`, `x-content-type-options: nosniff`; keine CSP |

## 3. Seiten und Struktur

| Seite | URL | Typ | Inhaltsbausteine (TYPO3) |
|---|---|---|---|
| Startseite | `/` | Startseite (`layout_pagets__home`) | großes Banner, Text, 2-spaltiger Text, 2× Raster Bild-Slider/Text, Text-Bild mit Hintergrund, Text auf Bild, orange Kontaktbox, Kartenbox |
| Anna-Roles-Haus | `/anna-roles-haus/` | Inhaltsseite | Banner, Text-Bild, Text, Bild-Slider, Text auf Bild, Verweise (Kontaktbox, Karte) |
| Über uns | `/ueber-uns/` | Inhaltsseite | Banner, Text, 2-spaltiger Text, 3-spaltiges Raster „Vorstandsmitglieder“ |
| Förderprojekte | `/foerderprojekte/` | Inhaltsseite | Banner, Text-Bild, Text, 4× Raster Bild-Slider/Text (Snoezelraum, Hühner, Karnevals-Fußgruppe), Text auf Bild, Verweise |
| Freunde & Förderer | `/freunde-foerderer/` | Inhaltsseite | Banner, Text, 2-spaltiger Text, orange Box mit Namensliste der Unterstützer, Text auf Bild, Verweise |
| Spenden | `/spenden/` | Inhaltsseite | Banner, Text-Bild, Hinweis + PayPal-Button, orange Bankdaten-Box mit QR-Code, Text auf Bild, Box „Wir sagen Danke“, Logo-Download |
| Kontakt | `/kontakt/` | Inhaltsseite | Banner, orange Kontaktbox, „Schreiben Sie uns!“, Powermail-Formular (**leer**), 2 graue Download-Boxen (Mitgliedsantrag, Einverständniserklärung Foto) |
| Impressum | `/impressum/` | Rechtstext | Banner der Startseite (als Verweis), Kontaktbox, Text |
| Datenschutz | `/datenschutz/` | Rechtstext | Banner der Startseite, Text, HTML |
| Sitemap | `/sitemap/` | Hilfsseite | Banner der Startseite, Seitenliste |

**Navigation:**
- **Hauptmenü:** Anna-Roles-Haus · Über uns · Förderprojekte · Freunde & Förderer · Kontakt · Trenner · **Jetzt Spenden** (als Outline-Button). Es gibt **keine Untermenüs**; das CSS unterstützt welche, sie werden aber nicht genutzt. Die aktive Seite ist orange markiert, „Jetzt Spenden“ ist auf der Spendenseite gefüllt.
- **Footer-Navigation:** Förderprojekte · Anna-Roles-Haus · Spenden · Kontakt
- **Rechtliche Links:** Datenschutz · Impressum
- **Agenturlink:** „Homepage Erstellung: Homepage Helden“

Die vollständige Seiten-, Bild- und Dokumentliste steht in `docs/migration/bestand.csv` und `docs/migration/medien.csv`.

## 4. Gemessene Gestaltungswerte (berechnete Styles)

### 4.1 Farben

| Rolle | Wert | Verwendung |
|---|---|---|
| Markenfarbe Orange | `#EA670C` | Logo, Buttons (Fläche/Rahmen), hervorgehobene Wörter (`maincolortext`), Links, Aufzählungspunkte, Fußbereich, Kontaktbox, `theme-color` |
| Orange hell (Hover) | `#F58334` | Hover-Fläche der Buttons, Unterlisten-Punkte |
| Orange dunkel | `#B9520A`, `#A14708` | im CSS vorhanden (Randfälle) |
| Pfirsich | `#F7C6A6` | Wellen-Trenner, Hover-/Fokus-Ring der Buttons (5 px), Linien des Text-Bild-Abschnitts |
| Pfirsich transparent | `rgba(247,198,166,.44)` | versetzter Bildschatten |
| Text / Überschriften | `#110A35` | Fließtext und Überschriften |
| Sekundärblau | `#2B73BA` | hervorgehobene Absätze (`secondarycolortext`), Logo-Schriftzug |
| Text auf Bild | `#323232` | Text im „Text auf Bild“-Abschnitt |
| Hellgrau | `#F0F0F0` | Hintergrund der grauen Boxen (Downloads) |
| Weiß | `#FFFFFF` | Seitenhintergrund, Header beim Scrollen |
| Schatten Header | `0 2px 15px rgba(0,0,0,.1)` | Header im Scroll-Zustand, Untermenüs |

### 4.2 Typografie (Open Sans, Gewicht 400; Hervorhebungen 700)

| Element | 1440 px | 1024 px | 768 px | 390 px | Zeilenhöhe |
|---|---|---|---|---|---|
| Fließtext | 20 px | 20 px | 20 px | 20 px | 1,35 (27 px) |
| H1 (Banner) | 52 px | 52 px | 52 px | 36 px | 1,35 (`clamp(36px, 7vw, 52px)`) |
| H2 | 48 px | 48 px | 48 px | 33 px | 1,35 |
| H3 | 44 px | 44 px | 44 px | 30 px | 1,35 |
| Großer Text („largetext“) | 40 px | 30,7 px | 26 px | 26 px | 1,35 |
| Buttons | 20 px / 400 (sekundär 600) | 20 px | 20 px | 20 px | 27 px |
| Fußzeile unten | 16 px | 16 px | 16 px | 16 px | 1,35 |

- Überschriften sind **normal gewichtet (400)**. Einzelne Wörter werden **orange und fett** hervorgehoben (z. B. „Wir **Mittendrin** statt außen vor“).
- Auf Absätze nach einer Überschrift folgt ein Abstand von `1.5em`.

### 4.3 Layout, Breiten, Abstände

| Merkmal | Wert |
|---|---|
| Inhaltsbreite | `width: 92%; max-width: 1300px` (zentriert). Bei 1440 px ergibt das 1300 px Inhalt und 70 px Rand. |
| Raster 2-spaltig | 2 × 610 px, Abstand 80 px (≤ 960 px: 1-spaltig, Abstand 20 px); Varianten „Bild links/rechts“ (`reverse-flow`) |
| Raster Fußbereich | 3 Spalten à 420 px, Abstand 20 px; ≤ 960 px 1-spaltig |
| Abschnittsabstände Desktop | 30 / 45 / 70 / 130 / 200 px (extra-small … extra-large) |
| Abschnittsabstände Mobil | 15 / 20 / 50 px … (verkleinert) |
| Erster und letzter Inhaltsblock | `margin-top: clamp(80px,10vh,130px)`, `margin-bottom: clamp(60px,8vh,90px)` |
| Breakpoints | 1500, **1200** (Hamburger-Menü), 1024, **960** (Raster einspaltig), 890, 768, 640, **450** (kleine Radien) |

### 4.4 Kopfbereich

| Zustand | Messung |
|---|---|
| Desktop (> 1200 px), oben | `position: fixed`, **transparent über dem Banner**, Höhe 198 px; Logo (SVG mit Bildzeichen + Schriftzug „WIR MITTENDRIN“) 157 × 138 px, 30 px Rand oben und unten; Menü rechtsbündig, Abstand 30 px, Links 20 px `#110A35`, Padding 10 px vertikal |
| Desktop beim Scrollen | Klasse `is-sticky`: weißer Hintergrund, Schatten, Höhe **70 px**, Logo wechselt auf das **Bildzeichen ohne Schriftzug** (70 × 70 px), Übergang 0,3 s |
| ≤ 1200 px | Header durchgehend weiß, 70 px, Bildzeichen-Logo, Hamburger-Symbol (orange, 3 Striche) rechts |
| Mobiles Menü geöffnet | Liste unter dem Header, volle Breite, weiße Fläche, Einträge 20 px mit 20 px Padding, Trennlinien `#F0F0F0`, Schließen-Symbol „X“ in Orange; Menü max. `100vh − 125px` hoch und scrollbar |
| „Jetzt Spenden“ | Outline-Pille: 2 px Rahmen Orange, Text Orange 600, Padding 9/40/11 px, Radius 99 px; Hover gefüllt mit Pfirsich-Ring |

### 4.5 Banner (Hero)

| Merkmal | Startseite | Unterseiten |
|---|---|---|
| Höhe | Mindesthöhe 830 px (768 px: 400; 390 px: 250, Inhalt bestimmt Höhe ≈ 490 px) | Mindesthöhe 550 px (768 px: 400; 390 px: 250) |
| Bild | vollflächig, `<picture>` mit 3 Größen | dasselbe Gruppenbild mit stärkerem weißem Schleier |
| Text | linksbündig im Container, `padding-top: 100px`; H1 52 px (Wörter orange), Unterzeile 20 px, 2 Buttons (gefüllt + Outline) | H1 orange, optional Einleitungstext |
| Unterkante | **Pfirsich-Welle** (SVG, Höhe `clamp(90px,10vw,164px)`, um 40 % nach unten versetzt) | dto. |
| Animation | Text fährt von links ein (`fadeInLeft`) | dto. |

### 4.6 Buttons und Links

| Element | Normal | Hover / Fokus |
|---|---|---|
| Button primär | Fläche `#EA670C`, Text Weiß 20 px/400, Rahmen 2 px, Padding 9/40/11 px (mobil 9/18/11), Radius 99 px | Fläche `#F58334` + Ring `0 0 0 5px #F7C6A6`; **Fokus nur Ring in Pfirsich** |
| Button sekundär | transparent, Rahmen und Text `#EA670C`, 600 | wie primär |
| Button in oranger Box | Weiß mit Text `#110A35` | `rgba(255,255,255,.75)` + weißer Ring |
| Link im Text | `#EA670C`, fett (700), keine Unterstreichung | – |
| Link im Fußbereich | Weiß, ohne Unterstreichung | unterstrichen |
| Externe Links | Symbol „extern“ vor dem Text | – |
| Listenpunkte | oranger Kreis 14 px, Einzug 32 px | – |

### 4.7 Bilder, Boxen, Abschnitte

| Baustein | Gestaltung |
|---|---|
| Bild im Raster / Slider | quadratisch (650 × 650), **Radius 40 px** (≤ 450 px: 20 px), **versetzter Pfirsich-Schatten** 20 px nach rechts und unten (`clamp(10px,2.5vw,20px)`), Slider-Steuerung als Punkte (aktiv orange) mit kleinen Pfeilen im Bild unten |
| Text-Bild mit Hintergrund | volle Breite, Hintergrundbild mit 90 % weißem Schleier, oben und unten 3-px-Linie Pfirsich, rechts ein hochformatiges Bild (610 × 1220) mit Radius 40 px und animiertem Pfirsich-Schatten |
| Text auf Bild | vollflächiges Bild mit hellem Schleier, zentrierter Text (`#323232`, Überschrift fett, großer Text 40 px), Outline-Button, Welle am unteren Rand |
| Kontaktbox (Box-Bild) | 20-Spalten-Raster: orange Fläche (Radius 40 px, Text weiß, Innenabstand 100/130 px) überlappt ein Bild mit Radius 40 px und Pfirsich-Schatten; weißer Button; Adresse mit Orts-Symbol |
| Graue Box | `#F0F0F0`, Radius 40 px (mobil 20 px), Innenabstand 80 px 4 %; Überschrift zentriert und verlinkt (Downloads) |
| Kartenbox | Platzhalterbild (unscharfe Karte), Radius, mittig weiße Box mit grauem Rahmen, Einwilligungstext, Button „Klicken Sie hier, um die interaktive Karte zu laden.“ |
| Vorstand | 3-spaltige Liste: Funktion (orange, klein) + Name |
| Spendenbox | orange Fläche: Vereinsname, Bank, IBAN, BIC, QR-Code (weißer Rahmen) |

### 4.8 Fußbereich

- Fläche `#EA670C`, Text Weiß 20 px, `padding: 80px 0`, oben eine Pfirsich-/Orange-Welle.
- **Spalten:**
  1. Logo in Weiß (Bildzeichen + Schriftzug)
  2. E-Mail, Adresse mit Orts-Symbol
  3. Linkliste mit weißen Punkten
- **Unterste Zeile (16 px):** © Jahr Vereinsname · Datenschutz · Impressum · Agenturlink.
- Ausrichtung: Spalten unten bündig (`align-bottom`).

### 4.9 Bewegung

- Einblend-Animationen beim Scrollen (`fadeInLeft`, `fadeInRight`, `fadeInUp`), verzögert über `data-delay`.
- Endlos animierter Pfirsich-Bildschatten (`animateOrangeShadow`, 8 s), **nur** bei `prefers-reduced-motion: no-preference`.
- Header-Übergang beim Scrollen (0,3 s).

## 5. Mobile Darstellung (390 px, emuliert)

- Header 70 px weiß mit Bildzeichen-Logo und Hamburger-Symbol. Das Menü klappt unter dem Header als Liste auf (siehe `screenshots/phone-390/*-nav-open.jpg`).
- Banner: Text oben, Bild als heller Hintergrund, Buttons untereinander.
- Alle Raster einspaltig. Bild-Slider über dem Text, Kontaktbox: Bild oben, orange Box darunter. Bildradius 20 px.
- Fließtext bleibt 20 px groß (gut lesbar), Überschriften 30–36 px.
- **Horizontaler Überlauf** auf `/kontakt/` und `/datenschutz/` (Seite breiter als der Bildschirm).

## 6. Tablet und Laptop (768 / 1024 px, emuliert)

- Bis 1200 px gilt das mobile Header-Muster (Hamburger). Bei 1024 px wirkt das auf einem Laptop-Bildschirm ungewohnt.
- Bei 1024 px bleiben die Raster zweispaltig, bei 768 px einspaltig.

## 7. Inhalte mit Strukturpotenzial für Wir-mittendrin

| Inhalt heute | Wir-mittendrin-Entsprechung |
|---|---|
| Förderprojekte als Text-Bild-Abschnitte (Snoezelraum, Hühner, Karnevals-Fußgruppe) | Inhaltstyp **Projekte** (`vw_project`) mit Galerie, Status, Übersicht |
| Vorstandsliste (Funktion + Name) | Inhaltstyp **Personen** (`vw_person`), Gruppe „Vorstand“ |
| Namensliste „Freunde & Förderer“ | Inhaltstyp **Partner** (`vw_partner`) oder Text-Pattern „Dankesliste“ |
| Bankdaten + QR + PayPal | Block **Spendenbox** (`wir-mittendrin/donation`) mit IBAN-Kopierfunktion und EPC-QR |
| Mitgliedsantrag / Foto-Einverständnis (PDF) | Block **Downloads** (`wir-mittendrin/downloads`) + Seite „Mitglied werden“ |
| Kontaktformular (Powermail) | Formular-Block (`wir-mittendrin/form`) |
| Mapbox mit Einwilligung | Block **Kartenlink / Datenschutz-Einbettung** (`wir-mittendrin/map-link`, `privacy-embed`) |
| wiederkehrende Kontaktbox und „Geben, fördern …“ | **synchronisierte Patterns** (Core) |

## 8. Ressourcen, die der Verein bereitstellen muss

Das Logo als SVG (Voll- und Bildzeichen-Variante, farbig und weiß), Originalfotos in voller Auflösung mit Nutzungsrechten (insbesondere das Banner „Gruppe mit Luftballons“), die Lizenzklärung für das **AdobeStock-Hintergrundbild** (Impressum nennt AdobeStock), die PDFs (Mitgliedsantrag, Foto-Einverständnis), ein aktuelles Impressum und eine aktuelle Datenschutzerklärung, die Bankdaten zur Bestätigung und die Unterstützerliste.

Die Schrift Open Sans wird **nicht** von der Live-Seite übernommen, sondern aus der offiziellen Quelle (SIL Open Font License) neu eingebunden. Auch die Wellenform wird als eigene SVG neu gezeichnet.

## 9. Qualitätsbefunde (Ausgangslage, kein Mangelbericht an Dritte)

| Nr. | Befund | Kriterium | Konsequenz für Design 4 |
|---|---|---|---|
| B1 | Fokus unsichtbar: `:focus { outline: transparent }`; Buttons erhalten nur einen Pfirsich-Ring (1,55 : 1 auf Weiß) | WCAG 2.4.7, 1.4.11 | sichtbarer Fokusindikator (Abschnitt Abweichungen in `tradition.md`) |
| B2 | Menü-Schalter ist ein `div`/`span`: nicht fokussierbar, ohne Namen, ohne `aria-expanded` | WCAG 2.1.1, 4.1.2 | Core-Navigation mit Button |
| B3 | Weiß auf Orange `#EA670C` = **3,26 : 1** (Buttons 20 px/400, Fußbereich, Kontaktbox); Hover `#F58334` = 2,57 : 1; oranger Link auf Grau = 2,86 : 1 | WCAG 1.4.3 | Kontrastregeln in `tradition.md` |
| B4 | Bilder ohne Alternativtext: Startseite 6/14, Förderprojekte 21/24, Spenden 7/7, Freunde & Förderer 4/4 (teils dekorativ, teils inhaltlich) | WCAG 1.1.1 | Hinweise im Redaktionssystem; Migration ergänzt Alt-Texte |
| B5 | Mehrere H1 pro Seite (Impressum, Datenschutz, Sitemap zeigen zusätzlich das Startseiten-Banner als H1; Kontakt nutzt H1 für Download-Links); Überschriften für Zeilenumbrüche missbraucht (Förderprojekte: 3 H3 für einen Satz) | WCAG 1.3.1 | eine H1 pro Seite in Templates |
| B6 | **Kontaktformular ohne Eingabefelder und ohne Absenden-Button** (nur versteckte Felder und Honeypot) | Funktion | neues Formular in der Migration |
| B7 | Horizontaler Überlauf bei 390 px auf `/kontakt/` und `/datenschutz/` | WCAG 1.4.10 | Responsive-Tests |
| B8 | Slider-Pfeile mit englischem Text „prev/next“, Punkte ohne Beschriftung | WCAG 2.4.6, 4.1.2 | barrierefreier Slider-Block |
| B9 | Rechtstexte nennen das TMG (seit 14.05.2024 durch das DDG abgelöst); die Datenschutzerklärung erwähnt Google Fonts, obwohl die Schriften lokal geladen werden | Aktualität (keine Rechtsberatung) | Hinweis an den Verein, Prüfung durch Fachleute |
| B10 | Matomo wird ohne erkennbare Einwilligungsabfrage geladen (ob es cookielos/anonymisiert konfiguriert ist, ist von außen nicht feststellbar) | Datenschutz (Prüfung durch den Verein) | Wir-mittendrin: Tracking nur optional über externe Lösungen |
| B11 | Der Dateiname des Mitgliedsantrags enthält einen Tippfehler („Mietgliedsantrag“) | Redaktion | bei Migration neue URL + Weiterleitung |
| B12 | Der feste Header (198 px) verdeckt Sprungziele; eine Ausgleichsregel gibt es nur für `.anchor` | WCAG 2.4.11 (Fokus nicht verdeckt) | `scroll-padding-top` |
| B13 | 125 kB JavaScript inklusive jQuery für Slider und Animationen | Performance | Interactivity API, bedarfsabhängiges Laden |

## 10. Offene Punkte

- **Seiten außerhalb der Sitemap:** Nicht in der Sitemap enthaltene Seiten (z. B. versteckte Unterseiten) waren nicht auffindbar. Geprüfte Kandidaten wie `/aktuelles/` oder `/mitglied-werden/` lieferten 404.
- **Ausgangsdaten:** Die Bildmaße beziehen sich auf die ausgelieferten, von TYPO3 verkleinerten Varianten. Die Originale müssen vom Verein kommen.
- **Gerätetests:** Echte Geräte (iOS, Android) und Screenreader wurden **nicht** getestet (Status: nicht durchgeführt).
