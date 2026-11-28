# Phasenbericht Phase 5a – Bausteine

| Feld | Wert |
|---|---|
| Phase | 5a – erster Teil des Seitenbaukastens (Plan §12, §22, §9.1–9.3, §15, §16; Plan „Phase 5“ mit Freigabe 10) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-5a-bausteine` (von `claude/umbenennung-wir-mittendrin`) |
| Stand | Version **0.5.0**; CI grün (Lauf 46172839231, Abschnitt 4) |
| Verfasst von | Claude (Projektteam) |
| Freigabe von 5a | **erteilt** am 28.11.2026 (Freigabe 11: „5a freigegeben, plane Phase 5b“) |

> **Teststatus:** „Bestanden“ steht nur dort, wo ein Test tatsächlich gelaufen ist (lokal und in der CI).
> - **Emuliert:** Bildschirmbreiten, Geräte und 400 % Zoom (als 320 px) in Playwright (Chromium, Firefox, WebKit), Tastatur per Skript.
> - **Nicht durchgeführt:** Screenreader-Stichproben, echte Smartphones (Wischen), deine Designbewertung, Nutzertests.

---

## Kurzfassung

- **Vorlagenbibliothek:** 56 neue Vorlagen, jetzt **74** (71 Abschnitte, 3 Startseiten), alle in vier Designs bei 1440 und 390 px geprüft (axe, kein Überlauf, keine fremden Hosts, Bildvergleich).
  - **10 Hero-Layouts:** vollflächig, Text auf Bild, Bild links/rechts, ohne Bild, Slideshow, Infokarten, Spendenaufruf, Veranstaltungshinweis, Video (selbst gehostet, mit Pause)
  - **18 Boxentypen** mit Darstellungsvarianten (Rahmen, Fläche, Schatten, schlicht; Ecken; Bild oben/seitlich/hinterlegt; Icon oben/seitlich); Kartenraster mit **Subgrid**: Titel, Texte und Buttons stehen auf einer Linie, nichts wird abgeschnitten
  - **Abschnitte:** Zeitleiste, Registerkarten, FAQ/Akkordeon, Erfahrungsberichte, Kontakt, Kartenlink, Video, Trenner, Schaltflächen, Mitgliedsaufruf, Beitragsübersicht u. a.
  - **Galerien:** Raster, Kacheln, Masonry, Collage, waagerecht, Einzelbild; Core-Lightbox
- **Vier eigene Blöcke im Begleitplugin** (ADR-031), statisch gespeichert, ohne Plugin weiter sichtbar:
  - **Slider/Karussell** mit acht Varianten, Slide-Verwaltung (Miniaturen, Sortieren auch ohne Ziehen, Duplizieren, Ausblenden), globale Standards mit Abweichung je Slider, WAI-ARIA-Karussell, ohne JavaScript eine scrollbare Liste, **Autoplay standardmäßig aus**, sichtbare Pause
  - **Vorher-Nachher**, **Galerie mit Filter** (Bildkategorien der Mediathek), **Kennzahl** (zählt nur bei erlaubter Bewegung hoch)
- **Bildfokus für Smartphones** und eigenes Smartphone-Bild an Titelbild, Bild und Medien-Text; **dezente Animationen** je Element, global abschaltbar, auf Smartphones aus, bei reduzierter Bewegung immer aus (ADR-032).
- **Experteneinstellungen** (aus Freigabe 8): Schrift und Layout, Bewegung und Slider, Mobile Darstellung, Barrierefreiheit; Kopfbereich mit Vereinsname, Untertitel, Infoleiste, Suche, Brotkrumen; Reihenfolge der Spalten im Fußbereich.
- **Medien:** Urheberangabe in der Mediathek (erscheint in der Bildunterschrift), Bildkategorien, Schnellstart **„Meine erste Bildergalerie“**.
- **Elf Fehler** durch die neuen Tests und Prüfungen gefunden und behoben, darunter drei aus früheren Phasen (Abschnitt 5).

---

## 1. Umgesetzte Funktionen

### 1.1 Bausteine im Frontend (Bildschirmfotos, Beispielverein, emuliert in Chromium)

Hero „vollflächig“ in den vier Designs:

| | |
|---|---|
| ![Hero Gemeinschaft](phase-5a/01-hero-gemeinschaft.jpg) | ![Hero Lebensfreude](phase-5a/02-hero-lebensfreude.jpg) |
| ![Hero Klarheit](phase-5a/03-hero-klarheit.jpg) | ![Hero Tradition](phase-5a/04-hero-tradition.jpg) |

Projektboxen (Kartenraster mit Subgrid) in den vier Designs:

| | |
|---|---|
| ![Boxen Gemeinschaft](phase-5a/05-boxen-gemeinschaft.jpg) | ![Boxen Lebensfreude](phase-5a/06-boxen-lebensfreude.jpg) |
| ![Boxen Klarheit](phase-5a/07-boxen-klarheit.jpg) | ![Boxen Tradition](phase-5a/08-boxen-tradition.jpg) |

Weitere Bausteine:

| | |
|---|---|
| ![Galerie Masonry](phase-5a/09-galerie-masonry-lebensfreude.jpg) | ![Zeitleiste](phase-5a/10-zeitleiste-lebensfreude.jpg) |
| ![Kartenkarussell](phase-5a/11-slider-karten-klarheit.jpg) | ![Registerkarten](phase-5a/12-registerkarten-klarheit.jpg) |
| ![Icon-Boxen](phase-5a/13-icon-boxen-klarheit.jpg) | ![Vorher-Nachher](phase-5a/14-vorher-nachher-tradition.jpg) |
| ![Kennzahlen](phase-5a/15-kennzahlen-tradition.jpg) | ![Hero mit Infokarten, 390 px](phase-5a/16-hero-infokarten-tradition-390.jpg) ![Boxen, 390 px](phase-5a/17-boxen-tradition-390.jpg) |

Alle Vorlagen in allen vier Designs (Ganzseiten, 1440 und 390 px) liegen als CI-Artefakt „designs-ganzseiten“ (Ordner `vorlagen/`) vor.

### 1.2 Editor und Verwaltung

| | |
|---|---|
| ![Bibliothek: Hero und Banner](phase-5a/21-bibliothek-hero.jpg) | ![Slider: Slides verwalten](phase-5a/18-editor-slider-slides.jpg) |
| ![Box-Darstellung](phase-5a/19-editor-box-darstellung.jpg) | ![Bild auf Smartphones](phase-5a/20-editor-bild-smartphone.jpg) |
| ![Schrift und Layout](phase-5a/22-verwaltung-schrift-layout.jpg) | ![Bewegung und Slider](phase-5a/23-verwaltung-bewegung-slider.jpg) |
| ![Kopfbereich: Name, Infoleiste, Suche](phase-5a/24-verwaltung-kopfbereich.jpg) | ![Schnellstart Galerie](phase-5a/25-schnellstart-galerie.jpg) |

- **Editor:**
  - Panel „Slides“ am Slider: Miniaturen, früher/später, Duplizieren, Ausblenden; „Bilder hinzufügen“ mit Mehrfachauswahl aus der Mediathek
  - Panel „Box-Darstellung“ an Boxen, „Boxen in diesem Raster“ am Kartenraster (gleich hohe Boxen an/aus)
  - Panel „Bild auf Smartphones“ an Titelbild, Bild, Medien-Text
  - Panel „Bewegung“ an Gruppen, Spalten, Bildern, Überschriften, Buttons
  - Hinweis vor dem Veröffentlichen, wenn ein Kartentext deutlich länger ist als die anderen
- **Webseite gestalten:** vier neue Bereiche „Schrift und Layout“, „Bewegung und Slider“, „Mobile Darstellung“, „Barrierefreiheit“; Kopfbereich „Name, Infoleiste und Suche“; Fußbereich „Reihenfolge der Spalten“ (Expertenmodus).
- **Einsteigermodus:** Expertenfelder erscheinen erst im Expertenmodus („N weitere Einstellungen im Expertenmodus“); Registerkarten und Beitragsübersichten sind im Einsteigermodus bearbeitbar.

### 1.3 Serverseite und Schnittstellen

- **Plugin:** `Blocks\Blocks` (Registrierung aus dem Block-Manifest, Render-Filter für ARIA-Angaben und Bedienelemente, Slider-Einstellungen), `Media\Media` (Taxonomie `wm_media_category`, Metafeld `_wir_mittendrin_credit`).
- **Theme:** `Design\Effects` (Bewegung, Bildfokus, Video-Pause), `Design\Media` (waagerechte Galerie per Tastatur scrollbar), `Design\Layout` (Experteneinstellungen, Kopf- und Fußbereich-Extras).
- **Einstellungsbereiche:** `layout` (20 neue Schlüssel), `effects`, `slider`; Filter `wir_mittendrin_motion_allowed`.
- Alles beschrieben in `docs/entwickler/schnittstellen.md`.

### 1.4 Dokumentation und Projektpflege

- **ADRs:** neu **ADR-031** „Eigene Blöcke im Begleitplugin“ und **ADR-032** „Bildfokus und Animationen“ (beide vorgeschlagen); fortgeschrieben ADR-016, ADR-019, ADR-029.
- **Freigabe 10** dokumentiert (zwei Teilphasen, Modulansichten nach Phase 6, `Update URI` mit genau einer zugelassenen Meldung).
- **Backlog:** 268 Einträge geprüft (Abschnitt 7); Übersicht und Matrix neu berechnet; die Konsistenzprüfung läuft jetzt mit Phase 5.
- **Testkatalog:** „Ergebnisse Phase 5a“.
- **Weitere Dokumente:** Lizenzregister (Vorlagenmedien: Video, SVGs, Platzhalterbilder), Testinstallation 0.5.0, CHANGELOG 0.5.0.

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| Nur vier eigene Blöcke, alles andere Core (Akkordeon, Registerkarten, Lightbox, Brotkrumen, Sichtbarkeit pro Gerät) | Inhalte bleiben ohne unser Produkt gültig | ADR-031 Nr. 1 |
| Blöcke speichern statisches HTML; Bedienelemente, ARIA und Texte ergänzt der Server | ohne Plugin, ohne JavaScript und nach Theme-Wechsel bleibt der Inhalt sichtbar; Texte können sich ändern, ohne Blöcke ungültig zu machen | ADR-031 Nr. 3–4, E2E |
| Vorlagen mit Plugin-Blöcken werden ohne Plugin automatisch gesperrt | kein Pflegeaufwand in den Metadaten | ADR-031 Nr. 8, E2E |
| Smartphone-Fokus und Animation als Attribute an Core-Blöcken | keine Bindung der Inhalte an Theme oder Plugin | ADR-032 |
| Box-Varianten als Klassen am Block statt neuer Blockstile je Kombination | kombinierbar (Ecken × Bildlage × Oberfläche) ohne Dutzende Stile | ADR-019 Fortschreibung |
| Kartenraster mit `subgrid` | Buttons auf einer Linie bei unterschiedlich langen Texten (A13.46, E06.10) | E2E Extremtexte |
| Experteneinstellungen als Klassen am `body` statt Global Styles (**Abweichung vom Plan**, dort „schreiben in Global Styles“) | Entwurf, Vorschau und Rückgängig laufen über die vorhandene Registry; pro Design gesichert; der Website-Editor bleibt unberührt | LayoutExtrasTest, E2E |
| Pixelvergleich der Vorlagen bei 390 px, bei 1440 px Sichtprüfung (wie 4b-2) | Baseline klein halten | `tests/visual/patterns.visual.js` |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| PHPUnit | 114 Tests (neu: `SliderTest` 6, `MediaTest` 8, `EffectsTest`, `LayoutExtrasTest` 7) | automatisiert |
| Vitest | 71 Tests (neu u. a. Kennzahl-Format, Slider-Zustand, Box-Varianten, Kartenlängen) | automatisiert |
| E2E neu (Chromium, Firefox, WebKit) | `bausteine.spec.js` mit 18 Tests (× 3 Engines): Slider (Tastatur, Pause, reduzierte Bewegung, ohne JavaScript, Einstellungen, Beitragskarussell, Slide-Verwaltung), Lightbox, Vorher-Nachher, Galerie-Filter, Galerien und Bildgrößen, Hero, Abschnittsoptionen, Animationen, Box-Darstellung, Karten mit Extremtexten, Skripte nur bei Verwendung, Plugin aus, Experteneinstellungen, Kopf- und Fußbereich, Schnellstart Galerie | automatisiert, emuliert |
| E2E angepasst | `library` (wachsende Bibliothek), `quick-start` (fünf Abläufe), `a11y` (vier neue Bildschirme) | automatisiert, emuliert |
| T-VIS-PATTERNS | 71 Abschnitte × 4 Designs: Pixelvergleich 390 px, Überlauf, axe und fremde Hosts bei 1440 und 390 px | automatisiert, emuliert |
| T-VIS-ADMIN | neue Bildschirme in beiden Modi, 1440/768 px | automatisiert, emuliert |
| Kontrast Infoleiste | Text auf der Leiste in allen Designs ≥ 4,5 : 1 (Tradition 4,91 : 1) | gemessen |
| Größe der Skripte | Slider 1,6 KB JS + 1,1 KB CSS (gzip), Vorher-Nachher 0,3 KB, Filter 0,4 KB, Kennzahl 0,7 KB | gemessen |
| Bestehende Prüfungen | Lint, PHPCS, PHPStan, Kontrast, Theme- und Plugin-Check (mit der einen zugelassenen `Update URI`-Meldung), Paketbau, visuelle Designs, UX-Entwurf, Projektprüfungen | automatisiert |
| Screenreader, echte Geräte, Designbewertung, Nutzertests | – | **nicht durchgeführt** |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | **114 / 114 bestanden** |
| Vitest lokal | **71 / 71 bestanden** |
| E2E lokal | `bausteine.spec.js` in Chromium, Firefox und WebKit grün; Chromium-Gesamtlauf grün nach Anpassung der Bibliothekstests |
| axe/Überlauf Vorlagen lokal | 71 Abschnitte × 4 Designs × 2 Breiten **ohne Befund** (nach den Korrekturen aus Abschnitt 5) |
| CI 1 | Lauf **46165547217** (Commit `8f9e2fa`, `[visual-baseline]`): 15 von 16 Jobs grün, E2E in allen drei Engines grün. Rot: visuelle Prüfung, weil axe im Beitragskarussell einen Fehler fand (Abschnitt 5); die übrigen drei Designs liefen deshalb nicht mehr. |
| CI 2 | Lauf **46167236014** (Commit `63143f5`, `[visual-baseline]`): **alle 16 Jobs grün**. Baseline nicht übernommen, weil danach noch Silbentrennung und Übersetzungen dazukamen. |
| CI 3 | Lauf **46169187281** (Commit `5e217df`, `[visual-baseline]`): **alle 16 Jobs grün**. Bei der Durchsicht der neuen Referenzbilder fiel auf, dass „Links immer unterstreichen“ auch den Namen im Kopfbereich und das Menü im Fußbereich unterstrich (Abschnitt 5); Baseline deshalb nicht übernommen. |
| CI 4 (Baseline) | Lauf **46170302763** (Commit `e0fbb61`, `[visual-baseline]`): **15 von 16 Jobs grün**, visuelle Prüfung grün; daraus die Baseline übernommen (240 neue Referenzbilder, 151 geänderte: neue Navigationseinträge der Verwaltung, Silbentrennung in schmalen Karten, geänderte Vorlagen; durchgesehen). Rot: E2E WebKit, Test `T-E2E-BOX` – WebKit hob beim Öffnen der Seitenleiste die Blockauswahl auf und erzeugte die Blöcke neu (Testablauf, kein Produktfehler; im Lauf davor war derselbe Test grün). Test korrigiert, lokal 3 × in drei Engines grün. |
| CI 5 (Prüflauf) | Lauf **46171871066** (Commit `71971da`): **15 von 16 Jobs grün** – E2E in Chromium, Firefox und WebKit, visuelle Prüfung gegen die übernommene Baseline, Paketbau mit Theme- und Plugin-Check. Rot: Projektprüfungen, weil die CI die Backlog-Prüfung noch mit Phase „4b“ aufrief (nur in `package.json` auf Phase 5 umgestellt). Workflow korrigiert. |
| CI 6 (Prüflauf) | Lauf **46172839231** (Commit `16468eb`): **alle 16 Jobs grün** – PHPUnit (PHP 8.3/8.4/8.5), PHPCS/PHPStan (PHP 8.3–8.6), E2E Chromium/Firefox/WebKit, Lint/Unit/Build, Paketbau mit Theme- und Plugin-Check, visuelle Prüfung gegen die übernommene Baseline, UX-Entwurf, Projektprüfungen, MariaDB-Vorschau. |

---

## 5. Gefundene und behobene Fehler

| Fehler | Fundstelle | Status |
|---|---|---|
| Slider: Die Pause-Schaltfläche reagierte in Safari (WebKit) nicht auf Mausklicks (Text wurde bei jeder Mausbewegung neu gesetzt) | E2E WebKit | behoben |
| Slider: „Duplizieren“ in der Slide-Verwaltung schloss das Panel | E2E | behoben |
| Beitragskarussell: Die Liste enthielt keine Listeneinträge mehr (nur mit vorhandenen Beiträgen) | axe in der CI | behoben |
| Galerien: Bildunterschriften waren auf Smartphones abgeschnitten und nur per Scrollen lesbar | axe lokal | behoben (stehen dort unter dem Bild) |
| Lange Wörter in Überschriften wurden in Titelbildern auf Smartphones abgeschnitten (z. B. „Nachbarschaftszentrum“) | Bildschirmfotos für diesen Bericht | behoben (Silbentrennung) |
| Kopfbereich: Suche fehlte in den Varianten „zentriert“ und „geteilt“, Telefon/E-Mail doppelt in „zweizeilig“, Name doppelt in „zentriert“, weißer Spalt unter der Infoleiste | Sichtprüfung | behoben |
| **Aus 4b-1:** Texte des Begleitplugins erschienen auf Englisch (z. B. „Before/After“, Beschriftungen der Einstellungen): Die Übersetzung wurde zu spät geladen. In einer echten ZIP-Installation mit deutscher Webseite nachgestellt (alter Stand englisch, neuer Stand deutsch) | Bildschirmfotos für diesen Bericht | behoben, PHPUnit |
| **Aus 4b-1:** Vorschau unter „Farben und Schriften“ hatte im Design Tradition zu wenig Kontrast | axe lokal (Design Tradition aktiv) | behoben |
| **Aus 4b-1:** Vorschaubilder der Fußbereich-Varianten füllten ihre Kachel nicht | Sichtprüfung | behoben |
| „Links in Texten immer unterstreichen“ (standardmäßig an) unterstrich auch den Namen im Kopfbereich und Menüs im Fußbereich – in allen Designs | Durchsicht der neuen Referenzbilder | behoben (nur Seiten- und Beitragsinhalt) |
| Paketprüfung lokal: installierte bei mehreren Versionen in `dist/` das älteste Paket (in der CI ohne Wirkung, dort liegt nur das aktuelle) | Handprüfung | behoben (neueste Version) |

Außerdem an den Tests: Bibliothekstests an die gewachsene Bibliothek angepasst; Lightbox-Test wartet auf den Fokus im Dialog; E2E unabhängig von der Sprache der Webseite.

---

## 6. Verbleibende Einschränkungen

- **Nicht in 5a** (wie geplant): Seitenvorlagen, sechs Startseiten, Templates, Blog, FAQ/Downloads als eigene Bereiche, statische Vorschaubilder, Gesamtabnahme Responsive und Barrierefreiheit → **5b**; Modulinhalte, Formulare, Fremdvideos und Karten mit Zwei-Klick-Lösung → **Phase 6**.
- **Abweichend vom Umsetzungsplan noch offen:**
  - Im Einsteigermodus ist der Bereich „Erweitert“ (CSS-Klassen, Anker) noch sichtbar (A06.17/18, A10.55) → 5b
  - Großansicht einzelner Slides für Computer/Smartphone fehlt; man kann eine Slide auswählen und im Editor ansehen (E06.05) → 5b
  - Fußbereich-Reihenfolge nur per Schaltflächen, nicht per Ziehen (A16.23)
  - Parallax-Effekt (A27.08, P2) nicht umgesetzt
  - Die Karten-Vorlagen aus 4b-2 („Karten mit Bild“ u. a.) nutzen noch Spalten statt des neuen Kartenrasters mit Subgrid; sie bestehen den Extremtext-Test, Buttons stehen aber nicht auf einer Linie → Umstellung in 5b
  - Mediathek-Funktionen sind kein eigener Modulschalter (A03.35) → mit den Modulen in Phase 6
- **Nicht eigens automatisiert geprüft** (Teststatus „geplant“ im Backlog): Mediathek-Auswahl im Slider, Wiedergabegeschwindigkeit, Übergangsdauer, Endlosschleife, Höhe des Sliders, einzelne Kartenoptionen (Abstände, Rahmen, Schatten), Hover-Effekte, Wischen.
- **Infoleiste in Tradition:** Kontrast 4,91 : 1, knapp über der Grenze.
- **Teststatus:** nur Playwright-Engines; keine Menschen, keine echten Geräte, kein Screenreader.

---

## 7. Offene Anforderungen

| Bereich | Stand nach 5a |
|---|---|
| A10, A11, A12, A13, A14, A27 (ohne Parallax), E06 (ohne .05), A15.12–22, A17 (Experteneinstellungen), A05.21/22, A06.13/14/16/20/21, A07.24, A26.02–04, A28.11/12/17, A29.17/19/20, A44.29–33 | umgesetzt, Abnahme ausstehend; wo kein eigener automatisierter Nachweis läuft, steht der Teststatus auf „geplant“ |
| A10.55/56, A06.15, A16.23, E06.05, A03.29, A03.35, A04.19/40/93, A44.27 | teilweise (Rest in 5b, Phase 6 oder 7, siehe Bemerkung im Backlog) |
| A06.17/18, A27.08 | offen (5b bzw. P2) |
| A09, A19, A23/A24 (statische Seiten), A26 (ohne .02–.04), A28/A29 (Gesamtabnahme), A34.20/21, A44.28 | Teilphase 5b |

**Backlog gesamt:** 745 offen · 96 in Arbeit · 254 umgesetzt · 467 abgenommen (von 1562). Teststatus: 443 automatisiert – bestanden, 1 manuell – bestanden (Größenmessung), 1008 geplant, 110 ohne Test („–“).

---

## 8. Nächste Schritte (nach deiner Freigabe)

1. **Teilphase 5b planen** (ganze Seiten und Abnahme): 27 Seitenvorlagen, 6 Startseiten, Templates, Blog, FAQ/Downloads, statische Vorschaubilder, Abnahme aller Vorlagen in vier Designs und vier Breiten, dazu die offenen Punkte aus Abschnitt 6.
2. Nutzertest-Runde 1 kann weiterhin parallel laufen; die neuen Bausteine wären ein guter Zusatz für Aufgabe 6 („Abschnitt einfügen“).

**Bitte prüfen und entscheiden:**
1. **Freigabe von 5a:** Probier Vorlagen, Slider, Galerien und die neuen Bereiche unter „Webseite gestalten“ auf deiner Testinstallation aus (ZIP-Pakete 0.5.0 schicke ich mit diesem Bericht). Passen Hero, Boxen und Galerien zu deinem Bild der vier Designs?
2. **ADR-031 und ADR-032:** Einverstanden mit den vier eigenen Blöcken (statisch gespeichert) und mit Bildfokus und Animation als Erweiterung der Core-Blöcke?
3. **Abweichung Experteneinstellungen:** Einverstanden, dass sie über die Wir-mittendrin-Einstellungen (Entwurf, Vorschau, pro Design) statt über die Global Styles des Website-Editors laufen?
4. **Offene Punkte aus Abschnitt 6:** Sollen sie in 5b mit (Bereich „Erweitert“, Slide-Großansicht, Ziehen im Fußbereich, Umstellung der alten Karten-Vorlagen)? Parallax (P2) würde ich weglassen, solange niemand ihn braucht.

---

## 9. Git-Commits (Branch `claude/phase-5a-bausteine`)

| Commit | Inhalt |
|---|---|
| `69304a5` | Freigabe 10 dokumentiert, `Update URI` mit einer zugelassenen Meldung, ADR-030 korrigiert |
| `5dc8ed1` | Block-Infrastruktur im Plugin, Kennzahl, Bewegung und Smartphone-Bildfokus, Sperre von Vorlagen ohne Plugin |
| `91a2de8` | Boxensystem: 18 Boxentypen, Box-Darstellung, Kartenraster mit Subgrid |
| `9d4ae9b` | 9 Hero-Layouts und 14 Abschnitte, Video mit Pause, Vorlagen-Generatoren |
| `17deec0` | Slider und Karussell, Beitragskarussell, Slider-Vorlagen |
| `6673f4f` | Galerien, Vorher-Nachher, Galerie mit Filter, Urheberangabe, Schnellstart Galerie |
| `23b2e8f` | Experteneinstellungen |
| `8f9e2fa` | E2E-Tests, Version 0.5.0, ADR-031/032, Doku |
| `63143f5` | weitere E2E-Nachweise, Beitragskarussell und Bildunterschriften barrierefrei |
| `5e217df` | Plugin-Übersetzungen, Silbentrennung, Bildschirmfotos, Testkatalog |
| `04779f6` | Berichtsentwurf, ADR-031/032 vorgeschlagen, Vorlagenzahl korrigiert, Paketprüfung |
| `e0fbb61` | „Links immer unterstreichen“ nur im Inhalt |
| `71971da` | Baseline aus Lauf 46170302763, Box-Test für WebKit, Backlog, Bericht |
| `16468eb` | CI: Backlog-Prüfung mit Phase 5 |
