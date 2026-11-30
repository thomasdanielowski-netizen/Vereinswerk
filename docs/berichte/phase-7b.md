# Bericht Teilphase 7b-2 – Barrierefreiheits-Werkzeugleiste (Version 0.10.0)

| Feld | Wert |
|---|---|
| Phase | 7b-2 – Umsetzung der Barrierefreiheits-Werkzeugleiste für Besucher (Ergänzung W, Freigabe 16) |
| Zeitraum | 29.11.2026 |
| Branch | `claude/phase-7b-werkzeugleiste` |
| Stand | Version 0.10.0; CI-Lauf 46331957216: 17/17 Jobs grün · **Nachträge §10: Änderung W-1 (0.10.1) und §11: Änderung K-1 (0.10.2), freigegeben mit Freigabe 18 (30.11.2026)** |
| Verfasst von | Claude (Projektteam) |
| Freigabe | **erteilt (Freigabe 17, 30.11.2026)** – „Freigabe 17 ok, Empfehlungen übernehmen“ |

> **Hinweis zum Teststatus:** Alle Browser-Tests laufen **emuliert** (Playwright mit Chromium, Firefox, WebKit). Das Vorlesen wird mit einer **nachgebildeten** Sprachausgabe geprüft. Echte Stimmen, Screenreader (NVDA, VoiceOver, TalkBack), echte Geräte und Browser-Zoom bis 400 % sind **nicht geprüft** (Phase 8). Die Live-Webseite wurde nicht aufgerufen und nicht verändert.

---

## Kurzfassung

- **Die Leiste ist im Produkt.** Sie ist standardmäßig aus und wird unter „Webseite gestalten › Barrierefreiheits-Werkzeugleiste“ eingeschaltet. Besucher bekommen:
  - Schrift 100–200 %;
  - Hoher Kontrast hell, dunkel und „Gelb auf Schwarz“, in allen Designs gemessen mindestens 7 : 1;
  - mehr Zeilen-, Buchstaben- und Wortabstand;
  - Links hervorheben;
  - Leselinie;
  - „Bewegung aus“, das auch Slider anhält;
  - Vorlesen mit den Stimmen des Browsers, nur lokale Stimmen;
  - Links zu Fassungen in Einfacher und Leichter Sprache.
- **Speichern nur im Browser:** für die Sitzung, dauerhaft nur nach eigenem Häkchen. Kein Cookie, keine Übertragung; „Alle Einstellungen zurücksetzen“ löscht beides.
- **Die Empfehlungen aus Freigabe 16 sind umgesetzt:**
  - Smartphone-Standard ist der Eintrag im Menü.
  - „Gelb auf Schwarz“ wird angeboten.
  - In dunklen Modi erscheint das Logo für dunkle Flächen.
  - Neue Vorlage „Seite in Einfacher Sprache“.
  - **OE-11:** Passt das Hauptmenü nicht in eine Zeile, zeigt der Kopf den Menü-Button.
- **Verwaltung und Assistent:**
  - Einstellungsbereich mit Live-Vorschau in drei Gerätebreiten.
  - Kontrastprüfung eigener Farben mit Rückfrage vor dem Veröffentlichen.
  - Hinweise in Übersicht, Einrichtungsassistent und Editor.
  - Die Datenschutz-Checkliste kennt die Leiste.
- **Plugin:** Fassungen je Seite im Editor zuordnen, Block „Link zur ausführlichen Fassung“, Rückverweis auch ohne Block.
- **Tests:**
  - PHPUnit 311/311.
  - Vitest 101/101.
  - Neue E2E-Specs in drei Browsern.
  - Gesamte E2E-Suite in Chromium 119/119.
  - axe in Varianten, Modi und Verwaltung.
  - Größenbudget eingehalten.
  - Ergebnis der CI siehe Abschnitt 4.

---

## 1. Umgesetzte Funktionen

### 1.1 Bilder

Alle Bilder sind aus der lokalen Testumgebung bei 1440 px aufgenommen, sofern nicht anders angegeben; die Beispielinhalte kommen aus der Prüfseite der visuellen Tests.

| Bild | Inhalt |
|---|---|
| ![Leiste Gemeinschaft](phase-7b/21-leiste-gemeinschaft.jpg) | Gemeinschaft: Leiste über der Navigation (Standard) |
| ![Bedienfeld Tradition](phase-7b/22-bedienfeld-tradition.jpg) | Tradition: Bedienfeld „Alle Hilfen“ |
| ![Dunkel 200 %](phase-7b/23-dunkel-200-lebensfreude.jpg) | Lebensfreude: Hoher Kontrast dunkel mit Schrift 200 %; der Kopf zeigt den Menü-Button, die Infoleiste ist lesbar |
| ![Smartphone Klarheit](phase-7b/24-smartphone-menue-klarheit.jpg) | Klarheit, 390 px: Eintrag „Bedienungshilfen“ im mobilen Menü (Standard nach Freigabe 16) |
| ![Klarheit 1024](phase-7b/25-leiste-klarheit-1024.jpg) | Klarheit, 1024 px, mit Infoleiste |
| ![Verwaltung](phase-7b/26-verwaltung-werkzeugleiste.jpg) | Verwaltung: Einstellungsbereich mit Vorschau (Einsteigermodus, Verwaltung auf Englisch, weil der Testbenutzer Englisch eingestellt hat) |
| ![Übersicht](phase-7b/27-uebersicht-hinweise.jpg) | Übersicht: Hinweis „Bedienungshilfen für Besucher sind aus“ |

### 1.2 Theme

| Teil | Dateien |
|---|---|
| Einstellungen, Ausgabe, Kopf-Skript, Textbaustein Datenschutz | `inc/Accessibility/Toolbar.php` |
| Hinweise in der Übersicht (W10) | `inc/Accessibility/ToolbarChecks.php` |
| Skriptmodul, Zustand, Vorlesen, Leseführung | `assets/js/toolbar/` (`head.js`, `toolbar.js`, `state.js`, `speech.js`, `guide.js`) |
| Gestaltung, Kontrastmodi | `assets/css/toolbar.css`, `assets/css/toolbar-contrast.css` |
| Schriftstufe, `prefers-contrast`, `forced-colors`, Menü-Button | `assets/css/base.css` |
| Menü-Button bei Umbruch (OE-11) | `assets/js/nav-fit.js`, `inc/Design/MobileNav.php` |
| Verwaltung | `src/admin/screens/toolbar.js`, `components/device-preview.js`, `hooks/use-page-options.js` |
| Editor-Prüfungen | `src/editor/checks.js`, `prepublish.js` |
| Vorlage „Seite in Einfacher Sprache“ | `patterns/seite-einfache-sprache.php`, `abschnitt-einfache-sprache.php` |

### 1.3 Plugin

| Teil | Dateien |
|---|---|
| Sprachfassungen (Meta, Filter, Rückverweis) | `src/Modules/LanguageVersions.php`, `wpml-config.xml` |
| Editor-Feld | `src-js/modules/language-versions.js` |
| Block „Link zur ausführlichen Fassung“ | `src-js/blocks/original-version/` |
| Slider hält bei „Bewegung aus“ | `src-js/blocks/slider/view.js`, `state.js` |
| Datenschutz-Checkliste | `src/Modules/Privacy/Checklist.php` |

### 1.4 Demos

Alle vier Demo-Webseiten schalten die Leiste beim Import ein (Variante „Leiste über der Navigation“). Wo die Seite schon eigene Werte hat, bleiben diese (Zusammenführen).

---

## 2. Technische Entscheidungen

- **ADR-035 angenommen** (Freigabe 16).
- **Abweichungen vom Konzept** stehen im Konzept, §18:
  - Logo-Breiten bleiben in px.
  - Rückverweis zusätzlich automatisch.
  - Hinweis „Leiste ist aus“ zählt nicht zur Einrichtung.
  - `DevicePreview` und `usePageOptions` liegen im Verwaltungs-Code des Themes.
  - Kontrast-CSS wird mit `blocking="render"` geladen.
- **Auswirkung von OE-11 auf bestehende Seiten:** Hauptmenüs mit vielen Punkten zeigen auf breiten Bildschirmen jetzt den Menü-Button statt einer zweiten Zeile. Das ändert Referenzbilder der Designs und Demos; sie werden aus der CI neu erzeugt (`[visual-baseline]`).

---

## 3. Durchgeführte Tests

| Art | Umfang | Durchführung |
|---|---|---|
| PHPUnit | 21 neue Tests (`ToolbarTest`, `ToolbarAssistantTest`, `LanguageVersionsTest`), ganze Suite | lokal, CI |
| Vitest | 14 neue Tests (Speicher, Stimmen, Editor-Prüfungen, Slider) | lokal, CI |
| E2E | `toolbar.spec.js` (13 Tests), `toolbar-admin.spec.js` (3) in Chromium, Firefox, WebKit; ganze Suite | lokal, CI |
| axe | Varianten × Designs, Kontrastmodi, Verwaltung mit neuem Bereich | lokal, CI |
| Bildvergleich | `toolbar.visual.js` (4 Designs × 5 Breiten, Bedienfeld, dunkel 200 %) | CI |
| Größenbudget | `tools/check-toolbar-budget.mjs` | lokal, CI |
| Screenreader, Zoom 400 %, echte Stimmen und Geräte | – | **nicht durchgeführt** (Phase 8) |

Einzelheiten je Test-ID: `docs/tests/testkatalog.md`, Abschnitt „Ergebnisse Teilphase 7b-2“.

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| PHPUnit (lokal) | **311 / 311** |
| Vitest (lokal) | **101 / 101** |
| E2E Chromium, ganze Suite (lokal) | **119 / 119**, dazu `toolbar-admin` und `a11y` 6 / 6 |
| E2E Firefox und WebKit, neue Specs (lokal) | **26 / 26** (`toolbar`) und **6 / 6** (`toolbar-admin`) |
| Größenbudget | Kopf-Skript 818 B (≤ 1 KB), CSS 3,9 KB, JS 4,0 KB gzip (≤ 4 / 6 KB) |
| Lint, PHPCS, PHPStan, `npm run check` | ohne Fehler |
| CI | Lauf 46324934328 (`[visual-baseline]`): 16/17, PHPUnit unter PHP 8.5 rot (`setAccessible()` veraltet); Bildvergleich deckte eine ungewollte Textänderung in Vorlagen auf (Abschnitt 5). Lauf 46328662399 (`[visual-baseline]`): **17/17**, Referenzbilder neu erzeugt. Kontrolllauf **46331957216 ohne Marker: 17/17 Jobs grün** |
| Referenzbilder | 40 neu (Werkzeugleiste), 370 aktualisiert: Verwaltung (neuer Menüpunkt), Kopfbereiche mit Menü-Button bei Umbruch (OE-11), Demos mit eingeschalteter Leiste. Etwa 190 Vorlagenbilder weichen nur um Subpixel bzw. 1 px Höhe ab; in Stichproben ohne sichtbaren Unterschied, Ursache nicht eindeutig (Schriftglättung oder Rundung der neuen Schriftgrößen-Regel) |

---

## 5. Gefundene und behobene Fehler

| Fehler | Fundstelle | Status |
|---|---|---|
| Infoleiste im Modus „dunkel“ weiß mit hellen Links (1,8 : 1) | Bildvergleich (Lebensfreude) | behoben; E2E misst jetzt auch die Infoleiste |
| Kontrastmodi blieben trotz Systemkontrastdesign sichtbar (`[hidden]` von `display: grid` überdeckt) | E2E | behoben |
| Test des Hauptmenüs fand zwei Elemente mit `vw-main-nav` (der Navigationsblock kennzeichnet auch die Liste) | E2E | Test präzisiert (`nav.vw-main-nav`); das Mess-Skript war nicht betroffen |
| „Hoher Kontrast“ übersetzt als „Kontrastreich“ (vorhandener Text), „Start“ als „Beginn“ | Sichtprüfung | behoben (eigener Kontext) |
| Feld „Fassungen“ im Editor nicht sichtbar, solange die Seitenleiste „Seitenaufbau“ offen ist | E2E | Test öffnet die Einstellungen; Verhalten des Editors unverändert |
| Hinweis „Leiste ist aus“ zählte als offener Einrichtungsschritt (4 → 5) | PHPUnit `AdminRestTest` | behoben (Gruppe „Inhalte“) |
| Erzeugen der neuen Vorlage entfernte vorhandene Übersetzungen der Vorlagen (z. B. „Mitgliedschaft“ wurde zu „Art der Mitgliedschaft“) | Bildvergleich (CI-Lauf 46324934328) | behoben: alte Einträge wiederhergestellt; Abgleich aller Übersetzungen mit dem Stand vor 7b-2 ohne Abweichung |
| PHP-Test nutzte `ReflectionProperty::setAccessible()` (in PHP 8.5 veraltet) | CI (PHPUnit, PHP 8.5) | behoben |

---

## 6. Verbleibende Einschränkungen

- **Vorlesen** hängt von den Stimmen des Browsers ab. Unter Linux gibt es oft keine deutsche lokale Stimme; dann erscheint ein Hinweis. Ob mobile Browser Stimmen als lokal melden, ist in Phase 8 zu prüfen.
- **Kontrast-CSS:** Firefox und Safari kennen `blocking="render"` nicht. Beim allerersten Aufruf mit gespeichertem Kontrastmodus können dort kurz die Designfarben erscheinen.
- **Lighthouse** gibt es im Projekt noch nicht (Phase 8). Das Größenbudget ist automatisiert geprüft.
- **Handbücher** (W13.05–07) folgen in Phase 9.

---

## 7. Offene Anforderungen

- **W12.08, W12.14:** Screenreader, Zoom 400 %.
- **Manuelle Teile in W01, W03, W12:** Browser und Geräte, Phase 8.
- **W13.05–07:** Handbücher, Phase 9.
- **Aus Freigabe 15 weiterhin offen:** Phase 7, A17–A19, Tradition-Menü mit 5 Punkten, Designbewertung, Fragen aus den Bögen, Nutzertests, Merge.

---

## 8. Nächste Schritte (nach deiner Freigabe)

**Entscheidungen der Freigabe 17 (30.11.2026):** 0.10.0 freigegeben; Menü-Button bei Umbruch bleibt (OE-11 erledigt); Logo bleibt in px; automatischer Rückverweis bleibt. Die Fragen, wie sie vorlagen:
1. **Teilphase 7b-2 und Version 0.10.0** freigeben? ZIPs liegen bei; die Leiste ist nach dem Update aus und wird unter „Webseite gestalten › Barrierefreiheits-Werkzeugleiste“ eingeschaltet. Mit den Demo-Webseiten ist sie gleich an.
2. **Hauptmenü (OE-11):** Passt der Menü-Button auf breiten Bildschirmen, wenn das Menü nicht in eine Zeile passt?
3. **Logo bleibt in px** statt rem (Konzept §18): einverstanden?
4. **Automatischer Rückverweis** auf Fassungen in Einfacher und Leichter Sprache (zusätzlich zum Block): einverstanden?
5. Danach: die übrigen Punkte von Freigabe 15 und der Übergang zu Phase 8.

---

## 9. Git-Commits (Branch `claude/phase-7b-werkzeugleiste`)

| Commit | Inhalt |
|---|---|
| `0af316c` | Freigabe 16 dokumentiert, ADR-035 angenommen |
| `f7b50cb` | Theme: Leiste, Kopf-Skript, Skriptmodul, CSS, Kontrastmodi, Menü-Button bei Umbruch |
| `444b20b` | Plugin: Sprachfassungen, Block, Slider, Datenschutz; Vorlage „Seite in Einfacher Sprache“ |
| `0f1282c` | Verwaltung mit Vorschau, Hinweise in Cockpit, Assistent und Editor |
| `bcc73f9` | Demos mit Leiste, Übersetzungen |
| `4e9f4c5` … `4fe9180` | Tests, Version 0.10.0, Doku, Backlog, Bericht, Korrekturen aus der CI, Referenzbilder |

---

## 10. Nachtrag: Änderung W-1 – „Vorlesen“ in der Leiste als Schnellfunktion (Version 0.10.1, 30.11.2026)

**Auftrag:** Wunsch des Auftraggebers vom 30.11.2026 nach Freigabe 17, Wortlaut in `docs/projekt/ergaenzungen-freigaben.md` („Änderung W-1“). Gezielte Änderung, keine Neugestaltung. Backlog: W03.21–W03.24 neu (P1, „umgesetzt“); keine Anforderung entfällt.

> **Teststatus:** emuliert (Playwright mit Chromium, Firefox, WebKit) mit **nachgebildeter** Sprachausgabe. Echte Stimmen und Screenreader sind nicht geprüft (Phase 8). Die Live-Webseite wurde nicht aufgerufen und nicht verändert.

### 10.1 Was sich ändert

| Vorher | Nachher |
|---|---|
| „Vorlesen“ in der schmalen Leiste öffnete „Alle Hilfen“ und startete dort; der Fokus sprang ins Bedienfeld | Ein Klick startet, der nächste hält an, der nächste setzt fort: „Vorlesen“ → „Pause“ → „Fortsetzen“ mit Lautsprecher-, Pause- und Wiedergabesymbol. Bedienfeld bleibt zu, Fokus bleibt auf der Schaltfläche |
| Status nur im Bedienfeld, aus `speechSynthesis.paused` gelesen | **ein** Status `idle`, `playing`, `paused` in `speech.js` mit eigener Benachrichtigung (`onChange`); Leiste und Bedienfeld zeigen ihn beide |
| Hinweise (keine Stimme, keine Sprachausgabe) nur im Bedienfeld | zusätzlich als Zeile in der Leiste und angesagt, ohne das Bedienfeld zu öffnen |
| – | Breite der Schaltfläche konstant (drei Beschriftungen im selben Rasterfeld); während der Wiedergabe hervorgehoben wie ein gewählter Zustand |

- **Unverändert:** alle anderen Varianten (Navigation, seitlich, Symbol, Smartphone) – dort gibt es keine Schnellschaltfläche –, alle Funktionen in „Alle Hilfen“, Rückfrage vor Online-Stimmen, kein automatisches Vorlesen, Stopp bei Seitenwechsel und „Alle Einstellungen zurücksetzen“.
- **Dabei behoben:**
  - Ereignisse einer abgebrochenen Äußerung werden ignoriert. Manche Browser melden nach `cancel()` ein „Ende“, das sonst einen Absatz übersprungen hätte.
  - Mehrfaches Klicken während der Stimmensuche startet nur einmal.
  - Springen während der Pause bleibt angehalten, statt still weiterzulesen.
- **Größenbudget:** CSS 4093 von 4096 B gzip; zwei doppelte `[hidden]`-Regeln wurden zusammengefasst, damit das Budget hält. JS 4,4 von 6 KB.

### 10.2 Tests

| Test | Ergebnis |
|---|---|
| E2E „Vorlesen in der Leiste“ (neu) | Chromium, Firefox, WebKit **bestanden**. Geprüft werden: Tastatur (Enter, Leertaste); Fokus bleibt; Bedienfeld bleibt zu; Ansage in der Live-Region; Pause und Fortsetzen ohne Neustart; Öffnen, Escape und Schließen unterbrechen nicht; das Bedienfeld zeigt denselben Status; Pause im Bedienfeld → Leiste „Fortsetzen“; Tempo 1,5 gilt nach Start aus der Leiste; Springen in der Pause; Stopp im Bedienfeld → „Vorlesen“; Ende und Fehler → „Vorlesen“; Hinweise ohne API und ohne lokale Stimme; Online-Rückfrage wartet in „Alle Hilfen“; axe im Zustand „Pause“ (Chromium) |
| E2E „konstante Breite“ (neu) | alle vier Designs, drei Zustände, Abweichung ≤ 1 px, kein Überlauf: **bestanden** (3 Browser) |
| Werkzeugleisten-Specs gesamt (`toolbar`, `toolbar-admin`) | **54/54 bestanden** (18 Tests × 3 Browser, lokal) |
| PHPUnit | **312/312** (neu: Markup der drei Zustände, Hinweiszeile, nur in der Leiste) |
| Vitest | 101/101 (unverändert; für den Status fehlt im Unit-Umfeld ein DOM, daher im E2E-Test in drei Browsern geprüft) |
| Lint JS/CSS/PHP, PHPStan, `npm run check` (Kontraste, Budget, Backlog) | bestanden (49 JS-Warnungen wie vorher, keine in geänderten Dateien) |
| CI | siehe 10.4 |

### 10.3 Fragen zur Freigabe 18

1. **Änderung W-1 und Version 0.10.1** freigeben?
2. **Hervorhebung:** Während der Wiedergabe ist die Schaltfläche gefüllt in der Farbe des gewählten Zustands, bei „Fortsetzen“ wieder neutral. Passt das so, oder soll auch „Fortsetzen“ hervorgehoben sein?
3. **Hinweiszeile:** Hinweise erscheinen als zweite Zeile der Leiste und verschwinden beim nächsten Klick auf „Vorlesen“ oder mit dem Start. Einverstanden?
4. **Smartphone:** Unter 600 px gibt es die schmale Leiste nicht; dort bleibt das Vorlesen im Bedienfeld (wie bisher, laut Auftrag unverändert). Soll es dort später auch eine Schnellfunktion geben?

### 10.4 CI und Pakete

- Paketprüfung lokal (`tools/local-env/check-packages.sh`): Pakete installiert, Theme Check ohne Pflichtverstöße, Plugin Check ohne Fehler (zugelassen: „Update URI“, ADR-004).
- CI: Lauf 46369518398 mit `[visual-baseline]` (16/17; E2E Chromium: Zeitlimit des axe-Tests der Verwaltung überschritten, 10 Minuten bei zuletzt 9,5 Minuten Laufzeit – kein Fehler der Änderung; Limit auf 20 Minuten erhöht). Referenzbilder übernommen (Commit 0b84951, 104 Bilder, davon die Werkzeugleiste mit neuer Schaltfläche). **Kontrolllauf 46374354417 ohne Marker: 17/17 Jobs grün.**
- ZIPs (lokal gebaut, `dist/`): `wir-mittendrin-0.10.1.zip`, `wir-mittendrin-core-0.10.1.zip`, `wir-mittendrin-beispielinhalte-0.10.1.zip`, `wir-mittendrin-import-wir-mittendrin-0.10.1.zip`.

---

## 11. Nachtrag: Änderung K-1 – kompakter Kopfbereich beim Scrollen (Version 0.10.2, 30.11.2026)

**Auftrag:** Wunsch des Auftraggebers vom 30.11.2026, Wortlaut in `docs/projekt/ergaenzungen-freigaben.md` („Änderung K-1“). Analyse, Lösung und Messwerte: `docs/konzepte/kopfbereich-beim-scrollen.md`. Backlog: A15.33–A15.36 neu (P1, „umgesetzt“); keine Anforderung entfällt.

> **Teststatus:** emuliert (Playwright mit Chromium, Firefox, WebKit). Echte Geräte, Screenreader und Zoom bis 400 % sind nicht geprüft (Phase 8). Die Live-Webseite wurde nicht aufgerufen und nicht verändert.

### 11.1 Ursachen und Lösung

| Ursache (gemessen) | Lösung |
|---|---|
| Tradition: Die Mindesthöhe des normalen Kopfes (12,375 rem) galt beim Scrollen über einem Banner weiter: 198 px hoch, Logo 70 px | Mindesthöhe nur noch oben auf der Seite |
| Tradition ohne Banner: Innenabstand 0, Logo stößt an den Rand (gedrängt) | Innenabstand aus Token (12 px), Logo 56 px (unter 1200 px 46 px, damit der Kopf nicht höher wird als oben) |
| Lebensfreude und Gemeinschaft: kein eigener Zustand für Abstand und Logo; Suchfeld mit eigenem Polster (72 px) | gemeinsame Regel für den gescrollten Zustand mit Design-Tokens; Suche ohne Polster, Feld 44 px |
| Klarheit (zweizeilig): Infoleiste und Block-Gap im fixierten Kopf | beim Scrollen nur die Hauptzeile |
| Kein Platzhalter: Inhalt sprang beim Verkleinern bis zu 120 px; Scroll-Verankerung konnte zurückschalten | frei gewordener Platz bleibt als Abstand; Banner-Abstand nach der Höhe oben; Verankerung während des Wechsels aus |
| Adminleiste auf Smartphones, mitlaufende Werkzeugleiste, Sprungmarken | gemeinsamer Wert `--vw-sticky-top`; `scroll-padding-top` mit gemessener Höhe |
| „an“ wirkte bei nicht fixierten Varianten nicht, „aus“ verkleinerte trotzdem | Skript bei „an“ geladen, schaltet nur bei wirklich fixiertem Kopf |

**Ergebnis bei 1440 px (gescrollt):**

| Design | Höhe | Logo |
|---|---|---|
| Gemeinschaft | 72 px | 48 px |
| Lebensfreude | 72 px | 48 px |
| Klarheit | 65 px | 44 px, mit Linie |
| Tradition | 80 px | 56 px |

- Logo und Navigation stehen mittig, ohne Sprung (±1 px).
- Der normale Kopfbereich ist unverändert.
- **Einstellungen:** „Kopfbereich › Kopfbereich beim Scrollen“ (Expertenmodus): Logogröße, Innenabstand, Schatten, Linie; leer = Design. Dazu eine echte Vorschau des Entwurfs im gescrollten Zustand.

### 11.2 Tests

| Test | Ergebnis |
|---|---|
| E2E `sticky-header.spec.js` (neu, 5 Tests) | Chromium, Firefox, WebKit **bestanden**. Geprüft werden: 4 Designs (Firefox und WebKit: Gemeinschaft und Tradition) × 1440/1024/390 px × mit und ohne Banner (Höhe nie größer als oben, Richtwerte bei 1440 px, Mitte, nichts abgeschnitten, kein Sprung, zurück nach oben, axe); Sprungmarke und Tastaturfokus nicht verdeckt; Adminleiste (auch 390 px), mitlaufende Werkzeugleiste, „aus“; 200 % mit Kontrast „dunkel“ und reduzierter Bewegung; Einstellungen und Vorschau in der Verwaltung |
| PHPUnit `StickyHeaderTest` (neu, 5) | bestanden; PHPUnit gesamt **317/317** |
| Bildvergleich `sticky-header.visual.js` (neu) | Referenzbilder aus der CI (`[visual-baseline]`), siehe 11.4 |
| Lint JS/CSS/PHP, PHPStan, `npm run check` | bestanden |
| E2E gesamt Chromium (lokal) | **129/129 bestanden** |
| Paketprüfung (`check-packages.sh`) | Pakete installiert, Theme Check ohne Pflichtverstöße, Plugin Check ohne Fehler (zugelassen: „Update URI“) |

**Dabei gefunden und behoben:** Beim Aufruf mit Sprungmarke scrollte der Browser, bevor die Höhe des kompakten Kopfes feststand; ohne Logo (Wechsel nur im Innenabstand) meldete der Größenbeobachter die Änderung nicht. Jetzt: kompakter Zustand ohne Übergang beim Laden, Sprungziel neu ausgerichtet, Beobachtung der vollen Höhe. Der Test prüft beide Fälle.

### 11.3 Fragen zur Freigabe 18

1. **Änderung K-1 und Version 0.10.2** freigeben?
2. **Klarheit (zweizeilig):** Beim Scrollen ist nur die Hauptzeile zu sehen, die Infoleiste mit Telefon und E-Mail bleibt oben auf der Seite. Einverstanden, oder soll sie mitlaufen?
3. **Tradition:** Logo beim Scrollen 56 px (Richtwert 45–55 px), damit das runde Emblem lesbar bleibt; Höhe 80 px. Passt das, oder lieber 48 px (72 px Höhe)?
4. **Schatten:** Alle Designs außer Klarheit nutzen den vorhandenen Schatten „Header“ (0 2 px 15 px, 10 % Schwarz); Klarheit eine feine Linie. Passt das?

### 11.4 CI und Pakete

- CI: Lauf 46381174260 mit `[visual-baseline]`: 17/17. Referenzbilder übernommen (Commit ad7de54): 12 neue Bilder des Kopfbereichs beim Scrollen, Verwaltung „Kopfbereich“ mit neuer Karte, zwei Formular-Fehlerseiten (die Seite ist dort gescrollt: jetzt kompakter Kopf). In allen übrigen geänderten Bildern ist der normale Kopfbereich pixelgleich (Abweichung unter der Schwelle). **Kontrolllauf 46385603937 ohne Marker: 17/17 Jobs grün.**
- ZIPs (`dist/`): `wir-mittendrin-0.10.2.zip`, `wir-mittendrin-core-0.10.2.zip`, `wir-mittendrin-beispielinhalte-0.10.2.zip`, `wir-mittendrin-import-wir-mittendrin-0.10.2.zip`. Sie enthalten auch Änderung W-1 (0.10.1).

---

## 12. Nachtrag: Freigaben 15 und 18, Nachbesserungen (Version 0.10.3, 30.11.2026)

**Freigaben:** Freigegeben sind Phase 7 (Freigabe 15) sowie die Änderungen W-1 und K-1 mit Version 0.10.2 (Freigabe 18). Alle Entscheidungen stehen in `docs/projekt/ergaenzungen-freigaben.md`, Abschnitt „Freigabe 15 und Freigabe 18“.

Im Backlog sind damit 69 Einträge abgenommen: 61 aus Phase 7, 8 aus W-1 und K-1.

> **Teststatus:** emuliert (Playwright mit Chromium, Firefox, WebKit). Die Live-Webseite wurde nicht aufgerufen und nicht verändert.

### 12.1 Nachbesserungen

| Entscheidung | Umsetzung | Nachweis |
|---|---|---|
| Silbentrennung: nur lange Wörter | Überschriften: `hyphenate-limit-chars: 10 4 4` (Chromium, Firefox), `-webkit-hyphenate-limit-before/after: 4` (WebKit) | „außen“ bleibt in allen drei Browsern ganz, solange es in die Zeile passt (gemessen); H1 der Tradition-Demo bei 390 px: „Mittendrin statt / außen vor“ |
| Tradition-Demo: 5 Menüpunkte | wie die Referenz: Haus Beispielhof · Über uns · Förderprojekte · Freunde & Förderer · Kontakt. Die Planskizze nannte Aktuelles und Mitmachen; die Referenz hat stattdessen „Freunde & Förderer“, dem folgt die Demo | bei 1440 px eine Zeile ohne Menü-Button (gemessen) |
| Beitragstabelle (Mitgliedsbeiträge) als Karten | neuer Tabellenstil „Gestreift, auf Smartphones als Karten“. Ein Render-Filter setzt die Spaltenköpfe als `data-label`. CSS unter 600 px zeigt je Zeile eine Karte, mit der Überschrift vor jedem Wert. Angewendet in der Vorlage „Mitgliedsbeiträge“ und damit auf den Mitmachen-Seiten aller vier Demos | 390 px ohne seitliches Scrollen (gemessen; zuerst 13–17 px Überlauf durch `width: 100%` mit Rand, behoben); die Tabelle bleibt für Screenreader eine Tabelle |
| „Hello world!“ beim Demo-Import | Ist der Beispielbeitrag unverändert, setzt der Import ihn auf Entwurf. Beim Entfernen wird er wieder veröffentlicht, mit seiner ursprünglichen Änderungszeit, damit er beim nächsten Import wieder als unverändert gilt. Bearbeitete Beispielbeiträge bleiben unberührt | Tradition und Klarheit nacheinander: Entwurf → veröffentlicht → Entwurf → veröffentlicht (lokal gemessen) |

**Abweichung vom Plan:** Die Vorschau des Entfernens nennt den Beispielbeitrag nicht eigens. Er erscheint nach dem Entfernen in der Liste „zurückgenommen“; die Oberfläche musste dafür nicht geändert werden.

### 12.2 Tests

| Test | Ergebnis |
|---|---|
| PHPUnit | **323/323**. Neu: `TableCardsTest` (4) prüft Stil, Spaltenköpfe, `colspan` und unveränderte andere Tabellen. `DemoTest` hat 2 neue Fälle zum Beispielbeitrag |
| Vitest, Lint, PHPStan, `npm run check` | bestanden; Vorschaubilder der drei betroffenen Vorlagen neu erzeugt |
| Demo-Webseiten (`demo-sites.visual.js`) | ergänzt um Tradition-Menü, H1 ohne Trennung, Tabelle als Karten und den Beispielbeitrag nach Import und Entfernen; Lauf in der CI auf frischer Installation, siehe 12.3 |
| E2E gesamt Chromium (lokal) | 128/129. Rot war nur „Mobile Navigation (seitlich)“: ein Zustand der lokalen Umgebung. Der Test ist allein lokal grün und in der CI in allen drei Browsern grün |

### 12.3 CI und Pakete

| Lauf | Art | Ergebnis |
|---|---|---|
| 46403421267 | `[visual-baseline]` | 17/17. Referenzbilder übernommen (Commit 9a3424a) nach Durchsicht aller 269 echten Abweichungen: Überschriften ohne Trennung kurzer Wörter, Tabelle als Karten, Tradition-Menü, Demo-Beitragsseiten ohne „Hello world!“ |
| 46408717524 | Kontrolllauf | 16/17. Rot: Bildvergleich „Formular-Fehlerseite Lebensfreude“, ein Zeitfehler: Die Fehlerübersicht wurde gescrollt, bevor der kompakte Kopf gemessen war. Test stabilisiert: erst warten, dann gezielt scrollen (Commit 07a3f70) |
| 46413660793 | `[visual-baseline]` | 17/17. Neues Bild der Formular-Fehlerseite übernommen (Commit 34cade6) |
| 46424584418 | Kontrolllauf | 16/17. Bildvergleich der Formularseiten jetzt grün. Rot: „Demo-Webseiten“, weil der Test für Lebensfreude nach 50 von 76 Aufnahmen 20 Minuten an einem einzigen Seitenaufruf hing (Downloads, 768 px). Der Aufruf antwortete nie; alle übrigen dauerten Sekunden, die drei anderen Demos waren grün. Ein Seitenaufruf hatte keine eigene Zeitgrenze. Jetzt: höchstens 90 s je Versuch und ein zweiter Versuch nach einer Zeitüberschreitung (Commit e9177d6) |
| 46429641741 | Kontrolllauf | 16/17. Wieder hing nur Lebensfreude, diesmal nach 28 Aufnahmen (vor „Spenden“), und nicht beim Seitenaufruf: Ein zweiter Versuch wurde nicht gemeldet. Lokal lief derselbe Test vollständig durch (76 Aufnahmen, kein Hänger). Jetzt hat jeder Schritt (Scrollen, Schriften, Prüfungen, axe, Aufnahme) eine Grenze von 60 s; ein hängender Schritt scheitert mit seinem Namen und den Anfragen ohne Antwort (Commit c6d3a2d) |
| 46436345614 | Kontrolllauf | **17/17 Jobs grün.** Demo-Webseiten 4/4 in je etwa 1,6 Minuten, ohne zweiten Versuch und ohne Zeitgrenze |

**Offen:** Die Ursache des Hängers ist nicht gefunden. Er trat in zwei Läufen nacheinander nur in der CI und nur bei Lebensfreude auf, an wechselnden Seiten; lokal und im letzten Lauf nicht. Tritt er wieder auf, nennt der Test jetzt Schritt und offene Anfragen. Das ist ein Punkt für Phase 8 (8-1).

**Pakete** (`dist/`, Paketprüfung `tools/local-env/check-packages.sh` bestanden):

- `wir-mittendrin-0.10.3.zip`
- `wir-mittendrin-core-0.10.3.zip`
- `wir-mittendrin-beispielinhalte-0.10.3.zip`
- `wir-mittendrin-import-wir-mittendrin-0.10.3.zip`

**Anleitung:** neu `docs/anleitungen/seiten-in-einfacher-und-leichter-sprache.md` (Wunsch des Auftraggebers vom 30.11.2026), verlinkt aus der Testinstallation.

### 12.4 Freigabe 19 und Übergang zu Phase 8

Der Plan Phase 8 ist mit **Freigabe 19** vom 30.11.2026 freigegeben. Die Antworten stehen in `docs/projekt/ergaenzungen-freigaben.md`.

Es geht weiter auf dem Branch `claude/phase-8-qualitaet`.
