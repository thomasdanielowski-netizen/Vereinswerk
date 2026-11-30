# Phasenbericht Phase 3 – Design-System

| Feld | Wert |
|---|---|
| Phase | 3 – Design-System (Plan Abschnitt 22; Umsetzungsplan Phase 3) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-3-design-system` (von `claude/phase-2-fundament`) |
| Stand | Commit `04254dc` (Code und Baseline) + Abschlusscommit dieses Berichts; CI grün (Lauf 46128105098, 15/15 Jobs) |
| Verfasst von | Claude (Projektteam) |
| Freigabe für Phase 4 | **erteilt am 28.11.2026** (Designs anhand der Bildschirmfotos; A16 angenommen; Designwechsel nur über Wir-mittendrin; siehe `docs/projekt/ergaenzungen-freigaben.md`, Freigabe 5) |

> **Teststatus:** „Bestanden“ steht nur dort, wo ein Test tatsächlich gelaufen ist (lokal und/oder in der CI, mit Nachweis).
> - **Emuliert:** alle Bildschirmbreiten und die Browser-Engines Firefox/WebKit in Playwright.
> - **Nicht durchgeführt:** die visuelle Abnahme durch dich (T-MAN-DESIGN-REVIEW), reale Nutzertests, Screenreader-Tests und Tests auf echten Geräten.

---

## Kurzfassung

- **Vier vollständige Designwelten** – Gemeinschaft, Lebensfreude, Klarheit und Tradition – Wir mittendrin. Sie unterscheiden sich in:
  - Farben, Schriften und Formen
  - Kopf- und Fußbereich
  - Banner und Karten, Buttons und Bildstil
  - Animationsstufe

  Inhalte bleiben beim Wechsel unverändert (E2E: alle 12 gerichteten Wechsel).
- **Gemeinsame Komponentenbibliothek** auf Core-Blöcken:
  - 11 Section Styles (Abschnitte, Karten, Hinweise)
  - Block-Styles (u. a. Markenwort, Welle, versetzter Bildschatten)
  - 7 Kopf- und 7 Fußbereich-Varianten
- **Kontrast als Build-Regel:** 240 Farbpaare in vier Designs erreichen WCAG 2.2 AA; die CI blockiert bei Verstößen. Nur die bewusst wählbare Tradition-Option „Originalfarbe“ (A3) ist als Warnung ausgewiesen.
- **Schriften lokal** aus `google/fonts` an einem festen Commit, Lizenzregister vollständig:
  - höchstens 2 Familien und 4 Dateien pro Seite
  - keine externen Anfragen
- **Architekturverbesserung im Design-Manager:**
  - Werkswerte kommen über die Theme-Ebene; Theme-Updates erreichen damit auch aktive Designs.
  - Snapshots enthalten jetzt auch angepasste Kopf-/Fußbereiche (offener Punkt aus Phase 2).
- **Tests:**
  - PHPUnit 56, Vitest 20
  - E2E 16 je Browser in Chromium, Firefox und WebKit
  - 129 visuelle Prüfungen: 4 Designs (+ Option) × 6 Seitentypen × 4 Breiten, 320 px, alle Varianten

## 1. Umgesetzte Funktionen

| Backlog-ID(s) | Ergebnis | Ablage |
|---|---|---|
| A04.01–A04.18, A03.19, E09 | Vier Designs als Ordner mit `theme.json` (Werkswerte), Manifest `design.json` und `design.css` (je < 3,2 kB). Wechsel über den Design-Manager | `themes/wir-mittendrin/designs/` |
| A04.20–A04.36 | **Gemeinschaft:** Creme, Dunkelblau, Orange nur als Fläche (Textvariante `#A0560F`), Figtree + Nunito Sans, Karten mit sanftem Schatten, Kopf „links“, Fuß „4 Spalten“ | `designs/gemeinschaft/`, `docs/designs/gemeinschaft.md` |
| A04.37–A04.47 | **Lebensfreude:** Off-White/Sand/Anthrazit, Koralle, Fraunces + Inter, großes Banner mit dunklem Schleier, randlose Bildkarten mit Zoom, Kopf „transparent“, Fuß „3 Spalten“ | `designs/lebensfreude/`, `docs/designs/lebensfreude.md` |
| A04.48–A04.56 | **Klarheit:** Weiß/Hellgrau, kräftiges Blau, gelber Fokushof, 1-px-Rahmen, keine Schatten und Animationen, Atkinson Hyperlegible Next, Kopf „zweizeilig“ mit Infoleiste, Fuß „kompakt“ | `designs/klarheit/`, `docs/designs/klarheit.md` |
| A04.57–A04.60, A01.05 | **Tradition – Wir mittendrin** nach `docs/designs/tradition.md`: Open Sans 20 px, Orange/Pfirsich, Pillen-Buttons, versetzte Bildschatten, Wellen, Kopf „klassisch“ (transparent → weiß, kompaktes Logo), Fuß „klassisch“ mit Welle; Option „Originalfarbe“ | `designs/tradition/` |
| A04.03–A04.18, A44.09 | Token-Modell: 22 Farben mit festen Slugs, Flächen-Schemata, Karten-, Hinweis-, Banner-, Fokus-, Typo-, Form- und Animations-Tokens | `theme.json` |
| A03.24, A13 (Grundlage) | 11 Section Styles: Abschnitte hell/alternativ/dunkel/akzent, Karten Standard/Rahmen/Schatten/Fläche, Hinweise Info/Warnung/Erfolg | `styles/sections/` |
| A03.25 | Block-Styles: Button „Text“, Bild „Abgerundete Ecken“/„Versetzter Schatten“/„Eckig“, Liste „Punkte in Markenfarbe“, Absatz „Zwei Spalten“/„Großer Text“/„Markenwort“, Überschrift „Markenwort“, Trenner „Welle“, Gruppe/Banner „Welle unten“; CSS nur bei Verwendung | `inc/Design/BlockStyles.php`, `assets/css/blocks/` |
| A15.02–A15.08, A16.02–A16.08, A03.21 | 7 Kopf- und 7 Fußbereich-Varianten als Patterns; Auswahl im Einstellungsbereich „Kopf- und Fußbereich“ (leer = Standard des Designs), pro Design gesichert; fixierter Kopfbereich mit Skript < 1 kB | `patterns/header-*.php`, `patterns/footer-*.php`, `inc/Design/Layout.php`, `assets/js/header.js` |
| ADR-005 (Phase-2-Befund) | Angepasste Kopf-/Fußbereiche (Site Editor) werden pro Design gesichert und wiederhergestellt; Werkswerte über die Theme-Ebene | `inc/Design/DesignManager.php` |
| A41.18 (Fortsetzung) | Vereinsdaten-Bindungen mit abgeleiteten Schlüsseln (Adresse, E-Mail-/Telefon-Link, Copyright mit aktuellem Jahr, Datenschutz-Link, IBAN/BIC mit Bezeichnung); leere Bindungen werden **nicht** ausgegeben (Phase-2-Befund „leere Absätze“) | Kern `Organization` |
| A17.25–A17.26, A30.05–A30.06, A44.18 | Schriften lokal (6 Familien, 10 WOFF2-Dateien, 544 kB gesamt, pro Design ≤ 3 Dateien), `font-display: swap`, Preload; Lizenzregister mit Commit-Hash | `assets/fonts/`, `tools/fonts/`, `docs/projekt/lizenzen.md` |
| A04.35, A44.19 | Kontrastprüfung: `packages/contrast` (WCAG-2.2-Berechnung, Token-Auflösung wie WordPress) + `tools/check-contrast.mjs` (CI blockierend) | `docs/designs/kontrast.md` |
| Q6, A43.11 | Bewertungsseite mit eigenen, gekennzeichneten Platzhalterbildern (CC0), Seed-Skript; visuelle Prüfung in 4 Breiten | `tests/fixtures/review-site/`, `tools/local-env/seed-review-site.*`, `tests/visual/` |
| A43.12 (Teil) | E2E zusätzlich in Firefox und WebKit (CI-Matrix) | `.github/workflows/ci.yml` |
| Templates | Beitragslisten als Karten (Raster mit höchstens 3 Spalten), Seitenkopf, Fußbereich bleibt unten, übersetzbarer Titel der Beitragsübersicht | `templates/`, `patterns/hidden-home-title.php` |
| A40 | Entwicklerhandbuch „Design-Tokens und Designs“ (inkl. fünftes Design), Steckbriefe, Kontrastbericht | `docs/entwickler/design-system.md`, `docs/designs/` |

### Bildschirmfotos (emuliert, Chromium, Demo-Inhalte „Beispielverein Sonnenseite e. V.“)

| Design | Startseite 1440 px | Startseite 390 px | 1024 / 768 px | weitere Seiten 1440 px | Kopfbereich-Varianten |
|---|---|---|---|---|---|
| Gemeinschaft | [ansehen](phase-3/gemeinschaft-startseite-1440.jpg) | [ansehen](phase-3/gemeinschaft-startseite-390.jpg) | [ansehen](phase-3/gemeinschaft-startseite-1024-768.jpg) | [ansehen](phase-3/gemeinschaft-weitere-seiten-1440.jpg) | [ansehen](phase-3/gemeinschaft-kopfbereiche.jpg) |
| Lebensfreude | [ansehen](phase-3/lebensfreude-startseite-1440.jpg) | [ansehen](phase-3/lebensfreude-startseite-390.jpg) | [ansehen](phase-3/lebensfreude-startseite-1024-768.jpg) | [ansehen](phase-3/lebensfreude-weitere-seiten-1440.jpg) | [ansehen](phase-3/lebensfreude-kopfbereiche.jpg) |
| Klarheit | [ansehen](phase-3/klarheit-startseite-1440.jpg) | [ansehen](phase-3/klarheit-startseite-390.jpg) | [ansehen](phase-3/klarheit-startseite-1024-768.jpg) | [ansehen](phase-3/klarheit-weitere-seiten-1440.jpg) | [ansehen](phase-3/klarheit-kopfbereiche.jpg) |
| Tradition | [ansehen](phase-3/tradition-startseite-1440.jpg) | [ansehen](phase-3/tradition-startseite-390.jpg) | [ansehen](phase-3/tradition-startseite-1024-768.jpg) | [ansehen](phase-3/tradition-weitere-seiten-1440.jpg) | [ansehen](phase-3/tradition-kopfbereiche.jpg) |

**Tradition im Vergleich mit der bisherigen Website** (erster Bildschirm): [1440 px](phase-3/tradition-vergleich-startseite-1440.jpg) · [390 px](phase-3/tradition-vergleich-startseite-390.jpg)

**Alle Aufnahmen:** Die Ganzseiten-Aufnahmen aller 120 Kombinationen und aller Varianten liegen bei jedem CI-Lauf als Artefakt `designs-ganzseiten` vor.

**Lokal ansehen:**

```bash
npm run env:start
```
```bash
npm run seed:review
```

Danach http://localhost:8889 aufrufen. Das Design wechselst du unter Wir-mittendrin → Webseite gestalten.

## 2. Technische Entscheidungen

| ADR | Änderung | Ergebnis |
|---|---|---|
| **ADR-025 (neu)** | Design-System | Designs in `designs/<slug>/` statt als Style Variations; gemeinsames Token-Modell mit 22 Farben; Section Styles und Block-Styles in allen Designs gleich benannt; Varianten als Auto-Patterns; Optionen als Teil-theme.json im Manifest; Kontrast als Build-Regel |
| ADR-005 | fortgeschrieben | Werkswerte über `wp_theme_json_data_theme` statt in den Benutzerdaten (Theme-Updates erreichen aktive Designs, keine doppelten Paletten); Snapshots mit Layout und Template Parts; Vorschau ohne persistenten Theme-JSON-Cache |
| ADR-010 | entschieden | **Nunito Sans statt Source Sans 3** (Reserved Font Name „Source“ verbietet den Namen für ein Subset); Bezug aus `google/fonts` an festem Commit; Achsen außer `wght` fixiert |
| ADR-023 | angewendet | Pixelvergleich nur für den ersten Bildschirm (Ganzseiten-PNGs hätten rund 80 MB im Repository belegt); Ganzseiten als CI-Artefakt; **CI-Baseline maßgeblich** (Schriftglättung lokal und in der CI weicht um 2–4 % der Pixel ab) |
| Spike Section Styles | durchgeführt | Werte unter `styles.blocks.<block>.variations.<slug>` eines Designs greifen in WP 7.1 (pro Block erzeugtes CSS). **Verschachtelte** Variationen *innerhalb* eines Section Styles (z. B. Kontur-Button in dunklem Abschnitt) wertet WordPress nicht aus. Lösung: CSS-Variablen aus Schema-Tokens (`--vw-outline-color` u. a.) |
| Tradition A16 (neu) | ergänzt | Orange Texte und Links in `#A34709` statt `#B9520A`: `#B9520A` erreicht auf den grauen Boxen nur 4,30 : 1 |
| Farbanzahl | Abweichung vom Plan | 22 statt 21 Farb-Slugs: Gemeinschaft braucht zusätzlich `accent-strong` (Orange als Text) |

## 3. Durchgeführte Tests

| Prüfung | Art | Umfang |
|---|---|---|
| PHPUnit (WordPress-Testsuite 7.1) | automatisiert | 56 Tests, 261 Zusicherungen. Neu in `DesignSystemTest` (11 Tests):<br>• Block-Styles und Section Styles registriert<br>• Manifeste vollständig<br>• Varianten folgen Design und Einstellung, pro Design gesichert<br>• Kopfbereich-Button nur mit Ziel<br>• Option „Originalfarbe“ nach Slug zusammengeführt, unbekannte Optionen ignoriert<br>• angepasster Kopfbereich pro Design gesichert und wiederhergestellt<br>• Zurücksetzen setzt Kopf/Fuß zurück<br>• leere Bindungen ohne Ausgabe, abgeleitete Schlüssel<br>• Banner-Body-Klasse<br><br>`DesignManagerTest` angepasst: Werkswerte in der Theme-Ebene, keine eigenen Paletten |
| Vitest | automatisiert | 20 Tests, davon 9 neu für `packages/contrast`: WCAG-Referenzwerte, Farbformate, Transparenz, große Schrift, Rundung, Schlüsselumwandlung wie WordPress, Token-Auflösung, flüssige Größen, Zusammenführung |
| Kontrastprüfung | automatisiert | 240 Paare (60 je Design), zusätzlich die Option „Originalfarbe“ |
| theme.json-Prüfung | automatisiert | 16 Dateien gegen das Schema von WP 7.1; Vollständigkeit der 4 Designs (Farb-Slugs, Schriften, lokale Dateien, Manifest) |
| Playwright E2E | automatisiert, **emuliert** | 16 Tests je Browser in **Chromium, Firefox und WebKit**. Neu:<br>• alle 12 gerichteten Designwechsel (Kopf-/Fußbereich-Variante und Body-Klasse prüfen, Inhalt unverändert)<br>• angepasster Kopfbereich gehört zu seinem Design<br>• **Gültigkeit aller Theme-Patterns und Templates im Editor** |
| Visuelle Prüfung `tests/visual` | automatisiert, **emuliert** (Chromium) | **120 Seitenaufnahmen** (4 Designs + Option × 6 Seitentypen × 1440/1024/768/390 px). Je Aufnahme:<br>• kein Überlauf<br>• keine externen Anfragen<br>• genau eine H1, Sprunglink, `main`<br>• Schriftbudget (≤ 2 Familien, ≤ 4 WOFF2, lokal)<br>• axe ohne „serious“/„critical“<br>• Pixelvergleich des ersten Bildschirms (Toleranz 1 %)<br><br>Zusätzlich:<br>• alle Seiten bei **320 px** (5 Prüfungen)<br>• **alle 7 Kopf- + 7 Fußbereich-Varianten × 4 Designs** bei 1440/390 px (Überlauf, axe) |
| Theme Check / Plugin Check | automatisiert | ZIPs in frischem WordPress 7.1.5 (CI-Job „Installationspakete“) |
| Lint/Analyse | automatisiert | PHPCS, PHPStan Level 6, ESLint, Stylelint, Konsistenz Kern/Voraussetzungen/Backlog |
| Sichtprüfung | manuell durch Claude (Bildschirmfotos, emuliert) | alle Designs, Seitentypen, 1440/390 px, Varianten; Selbstbewertung in Abschnitt 4 |

## 4. Testergebnisse

**Lokal (28.11.2026, PHP 8.3, WordPress 7.1.5 + SQLite, Chromium/Firefox/WebKit aus Playwright 1.63):**

| Prüfung | Ergebnis |
|---|---|
| PHPUnit | bestanden, 56/56 |
| Vitest | bestanden, 20/20 |
| E2E Chromium | bestanden, 16/16 |
| E2E Firefox + WebKit | bestanden, 32/32 |
| Visuelle Prüfung | bestanden, 129/129 (mit lokal erzeugter Baseline) |
| Kontrast | 0 Fehler, 4 Warnungen (nur Option „Originalfarbe“) |
| PHPCS, PHPStan, ESLint, Stylelint, Projektprüfungen | ohne Befund |

**CI (GitHub Actions):**
- **Lauf 46125483028:** alle 15 Jobs grün, darunter E2E in Firefox und WebKit (Zwischenstand).
- **Lauf 46127465127** (`b938348`, Baseline-Erzeugung): **alle 15 Jobs grün**. Er erzeugte die maßgebliche visuelle Baseline (120 Aufnahmen), die in den folgenden Commit übernommen wurde. [Lauf ansehen](https://github.com/thomasdanielowski-netizen/Vereinswerk/actions/runs/46127465127)
  - Projektprüfungen: inklusive Kontrastprüfung und Vollständigkeit der Designs, reproduzierbarer ZIP-Build
  - PHP 8.3, 8.4, 8.5 und 8.6 (Vorschau): Syntax, PHPCS, PHPStan
  - JavaScript/CSS: Lint, Vitest, Build
  - PHPUnit mit PHP 8.3, 8.4 und 8.5
  - E2E in Chromium, Firefox und WebKit
  - visuelle Prüfung (129)
  - Installationspakete mit Theme Check und Plugin Check
  - wp-env mit MariaDB (Vorschau)
- **Abschluss-Lauf 46128105098** (`04254dc`, mit übernommener Baseline; der Pixelvergleich lief gegen die CI-Baseline): **alle 15 Jobs grün.** [Lauf ansehen](https://github.com/thomasdanielowski-netizen/Vereinswerk/actions/runs/46128105098)

### Bewertungsbogen (ADR-023) – Selbsteinschätzung durch Claude

Die Bewertung beruht auf Bildschirmfotos in **emulierten** Breiten. Sie ersetzt nicht deine Abnahme (T-MAN-DESIGN-REVIEW: **nicht durchgeführt**, ausstehend). Skala: ++ sehr gut · + gut · o ausreichend · – nachzubessern.

| Kriterium | Gemeinschaft | Lebensfreude | Klarheit | Tradition |
|---|---|---|---|---|
| Gesamteindruck / eigene Designwelt | + warm, freundlich | + bildstark, Serifen geben Charakter | ++ ruhig, sehr klar | + gut wiedererkennbar (Kopf, Buttons, Wellen, Orange) |
| Konsistenz | ++ | + | ++ | + |
| Typografie | + | ++ | ++ | + (nahe Referenz, Fließtext 20 px) |
| Farben / Kontrast | ++ (AA geprüft) | ++ (AA geprüft) | ++ (AA geprüft) | ++ Standard; Option „Originalfarbe“ bewusst unter AA |
| Abstände | + | + | + | + großzügig wie Referenz |
| Bilder | o (nur Platzhalter) | o (Bildwirkung erst mit echten Fotos beurteilbar) | + | + versetzter Schatten |
| Mobile (390 px) | + | + | + | + |
| Kopf- und Fußbereich | + | + | + | + |

**Erkannte Grenzen dieser Phase:**
- Alle Designs nutzen **dieselben Demo-Inhalte und dasselbe Seitenraster.** Der typische Aufbau je Design entsteht mit den Patterns und Hero-Varianten in Phase 5:
  - zweispaltiger Hero für Gemeinschaft
  - Magazin-Raster für Lebensfreude
  - Listenansicht für Klarheit
  - Bildband für Tradition

  Die Designwelten unterscheiden sich daher heute vor allem über Farben, Schriften, Formen, Flächen, Kopf- und Fußbereich.
- **Platzhalterbilder** schränken die Beurteilung der Bildwirkung ein, besonders bei Lebensfreude.

## 5. Gefundene und behobene Fehler

| Fehler | Gefunden durch | Behebung |
|---|---|---|
| Updates der Designwerte erreichten bestehende Installationen nicht; Paletten doppelt im Editor | Spike/Code-Analyse | Werkswerte über die Theme-Ebene (ADR-005) |
| Überschriftengrößen wirkten nicht: WordPress macht aus dem Custom-Schlüssel `h2` die Variable `--…--h-2` | Sichtprüfung | Schlüssel `level-1…6`; die Token-Auflösung der Kontrastprüfung bildet die WordPress-Umwandlung nach (Test) |
| Neue Pattern-Dateien wurden nicht erkannt (WordPress puffert die Pattern-Liste je Theme-Version) | Sichtprüfung (Kopf/Fuß fehlten) | Puffer im Seed-Skript leeren; bei Releases wechselt die Version |
| Kontur-Buttons in dunklen Abschnitten unsichtbar | Sichtprüfung | CSS-Variablen aus Schema-Tokens (siehe Abschnitt 2) |
| Markenwort im Lebensfreude-Banner zu kontrastarm | Sichtprüfung → Kontrastprüfung erweitert | eigenes Token `on-image.brandword`; Prüfregel für Banner |
| Mobiler transparenter Kopfbereich brach um, Titel unlesbar über hellem Bereich | Sichtprüfung 390 px | transparent erst ab 782 px; Kopfzeile ohne Umbruch; Spenden-Button unter 600 px im Menü statt in der Zeile |
| Gefüllter Kopfbereich-Button war im Editor ungültig (`[]` statt Objekt als Blockattribut) | neuer E2E-Test „Gültigkeit aller Patterns“ | Attribut nur bei Bedarf ausgeben |
| Button in der Infoleiste zu klein für die Kontrastregel „große Schrift“ (Tradition) | neuer Varianten-Test (axe) | Buttons behalten die normale Größe |
| Kartenauswahl im E2E-Test mehrdeutig; Testdaten der Bewertungsseite störten E2E | E2E | eindeutiger Selektor; Vereinsdaten vor jedem Test zurücksetzen |
| axe lief in der CI mitten im Farbübergang des Kopfbereichs | CI (visuelle Prüfung) | Übergänge im Test abgeschaltet |
| Brach das Menü um (in der CI bei 1024 px wegen breiterer Schriftglättung), ragte der transparente Kopfbereich über den Banner hinaus; weiße Menüpunkte standen auf hellem Grund | CI (axe, Lebensfreude) | `header.js` misst die tatsächliche Höhe (`--vw-header-h`); geprüft mit erzwungenem Umbruch bei 800–1440 px |
| Fußbereich auf kurzen Seiten mitten im Bild; Menüabstände; Welle über Inhaltsbreite; leere 4. Spalte im Beitragsraster | Sichtprüfung | behoben |

## 6. Verbleibende Einschränkungen

- **Nicht durchgeführt:**
  - visuelle Abnahme durch dich (T-MAN-DESIGN-REVIEW)
  - reale Nutzertests, Screenreader-Tests, echte Geräte, echte Browser von Hand (T-MAN-BROWSER)
- **Emuliert:** Firefox und WebKit sind die Playwright-Engines und kein installierter Safari oder Firefox.
- **Mobiles Menü:** Der Umbruch liegt im Core fest bei 600 px. Tradition wünscht ihn bei 1200 px (Spezifikation §5) → Backlog, Phase 4b/5.
- **Kompaktes Logo** (Bildzeichen) für den Tradition-Kopfbereich braucht ein zweites Logo-Feld in den Vereinsdaten → Phase 4b.
- **Banner-Patterns und Animationen:**
  - Die Banner-Patterns je Design („Tradition groß/Seite“, zweispaltiger Hero) und Einblende-Animationen folgen in Phase 5/6.
  - Die Editor-Warnung bei zu schwachem Bildschleier folgt in Phase 5.
- **Site Editor:** Die Designs erscheinen dort nicht mehr unter „Stile durchsuchen“. Der Wechsel erfolgt nur über Wir-mittendrin → Webseite gestalten (ADR-025); die Hilfe erklärt das ab Phase 4.
- **Manifest-Texte** (Beschreibung, Eignung, Optionsname) sind noch englisch und nicht übersetzbar → mit der Design-Oberfläche in Phase 4b.
- **Baseline:** Sie ist an die Schriftglättung der CI gebunden. Lokale Läufe vergleichen mit `--update-snapshots`; maßgeblich ist die CI.
- **Schriftgröße bei Buttons:** Wählt jemand für einen Button die Größe „Klein“, gilt bei Tradition die Kontrastregel „große Schrift“ nicht mehr. Ein Hinweis im Editor folgt mit der Kontrastanzeige (Phase 4b).

## 7. Offene Anforderungen

Stand des Backlogs nach Phase 3 (Übersicht neu berechnet):

| Status | Anzahl |
|---|---|
| umgesetzt | 211 |
| in Arbeit | 57 |
| offen | 1.294 |

Teststatus „automatisiert – bestanden“: 82 Einträge.

- **Phase-3-Einträge:** 90 nachgeführt:
  - 36 umgesetzt und automatisiert bestanden
  - 42 umgesetzt, warten auf deine Designbewertung
  - 12 weiterhin in Arbeit, weil sie Teile späterer Phasen brauchen (Patterns, Assistent, Animationen, Projektkarten, Lizenzabgleich, Global-Styles-E2E)
- **Konsistenzprüfung:** OK (65 Bereiche, 258 Test-IDs).

## 8. Nächste Entwicklungsschritte (Phase 4a – UX-Entwürfe, nach deiner Freigabe)

1. UX-Entwürfe der Verwaltung zur Freigabe vor der Umsetzung (Plan Phase 4a):
   - Cockpit und Designs mit Vorschau und Wechsel-Dialog
   - Assistent, Einsteiger-/Expertenmodus
   - Vorlagenbibliothek, Seitenaufbau, Vererbungsanzeige
2. Designbereich in den Entwürfen:
   - Auswahl von Kopf-/Fußbereich-Variante und Design-Optionen inklusive Kontrastwarnung „Originalfarbe“ (`packages/contrast` steht bereit)
   - Erklärung des Wechsels und des Zurücksetzens
3. Offene Punkte dieser Phase einplanen:
   - zweites Logo-Feld
   - Menü-Umbruch
   - übersetzbare Manifest-Texte

**Bitte prüfen und entscheiden:**
1. **Designabnahme:** Gefallen dir die vier Designwelten in dieser Richtung? Was soll geändert werden (Bildschirmfotos in Abschnitt 1 bzw. lokal)?
2. **Tradition A16:** Bist du einverstanden mit dem etwas dunkleren Orange `#A34709` für Texte und Links, damit sie auch auf grauen Boxen AA erreichen?
3. **Designs nicht mehr im Site Editor unter „Stile durchsuchen“:** Der Wechsel läuft nur über Wir-mittendrin. Einverstanden?
4. **Freigabe für Phase 4a.**

## 9. Git-Commits (Branch `claude/phase-3-design-system`)

| Commit | Inhalt |
|---|---|
| `b15859c` | Schriften lokal (google/fonts, festgelegter Commit), Build-Werkzeug |
| `43496e7` | Design-System: Token-Modell, Komponenten, Varianten, vier Designs, Kontrastprüfung, Bewertungsseite |
| `2193efa` | Visuelle Prüfung, E2E in Firefox/WebKit, Feinschliff |
| `0d44751` | ADR-025, ADR-005/010/023 fortgeschrieben, Tradition-Vergleich, CI-Baseline-Mechanik |
| `7270f25`, `f2c9c3f` | Varianten-Prüfung, 320 px, H1/Schriftbudget, Doku |
| `b3b6103` | Version 0.2.0, Übersetzungen, Backlog/Testkatalog, stabile visuelle Tests |
| `b938348` | Kopfbereich misst seine Höhe (Menü-Umbruch über dem Banner), Phasenbericht |
| `04254dc` | visuelle Baseline aus der CI übernommen (Lauf 46127465127) |
| (folgender) | Nachweis des Abschluss-Laufs in diesem Bericht |
