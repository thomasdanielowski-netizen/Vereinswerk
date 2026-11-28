# Phasenbericht Phase 2 – Technisches Fundament

| Feld | Wert |
|---|---|
| Phase | 2 – Fundament (Plan Abschnitt 22; Umsetzungsplan Phase 2) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-2-fundament` (von `claude/entwicklungsplan`) |
| Stand | Commit `a75de9e` + Abschlusscommit dieses Berichts (siehe Abschnitt 9); CI grün (Lauf 46119010716) |
| Verfasst von | Claude (Projektteam) |
| Freigabe für Phase 3 | **ausstehend** |

> **Teststatus:** „Bestanden“ steht nur dort, wo ein Test tatsächlich gelaufen ist (lokal und/oder CI; Nachweis jeweils angegeben).
> - **Emuliert:** Bildschirmbreiten in Playwright.
> - **Nicht durchgeführt:** reale Nutzertests, Screenreader-Tests und Tests auf echten Mobilgeräten (Abschnitt 6).

---

## Kurzfassung

- **Fundament steht:**
  - Monorepo mit Build (`@wordpress/scripts` 37), Coding-Standards (WPCS 3, PHPStan Level 6, ESLint 9, Stylelint)
  - Testumgebung (WordPress 7.1.5 + SQLite, ADR-024), CI auf GitHub Actions
  - reproduzierbare Installationspakete mit Manifest
- **Theme und Plugin:**
  - **Theme** und **Begleitplugin** sind installierbar, laufen getrennt und zusammen und bestehen Theme Check bzw. Plugin Check in einer frischen Installation.
  - Inhalte und Vereinsdaten bleiben bei Plugin-Deaktivierung und Theme-Wechsel erhalten (E2E).
- **Gemeinsamer Kern** mit Einstellungs-Registry:
  - Entwurf → Veröffentlichen, Sperrschutz (409) und Prüfung im Server
  - Vereinsdaten mit IBAN-Prüfung und Block-Bindings
- **Alle sechs Spikes sind abgeschlossen und als ADR entschieden:**
  - Seitenaufbau (ADR-016)
  - Designwechsel mit Entwurf ohne Kollision mit dem Site Editor (ADR-005, Q1)
  - Einsteigermodus (ADR-013)
  - Vererbungsanzeige (ADR-019)
  - Update-Signaturprüfung (ADR-018)
  - Sperrschutz bei gleichzeitiger Bearbeitung (ADR-022)
- **Tests:** PHPUnit **43**, Vitest **11**, Playwright-E2E **13** inklusive axe-Barrierefreiheitsprüfung – lokal und in CI (12/12 Jobs) grün.
- **Deutsche Oberfläche in Du-Form** (Übersetzungen für PHP und JavaScript).

## 1. Umgesetzte Funktionen

| Backlog-ID(s) | Ergebnis | Ablage |
|---|---|---|
| A44.07, A03.01, A03.38 | Theme-Grundgerüst: `theme.json` v3 mit allen semantischen Tokens (20 Farben, flüssige Schriftgrößen, Abstände 20–80, Schatten, Radien, Fokus), Templates (index, front-page, home, page, single, archive, search, 404), Kopf-/Fußbereich mit Landmarks, übersetzbare Textbausteine, Bildschirmgrafik | `themes/wir-mittendrin/` |
| A44.08, A03.28 | Plugin-Grundgerüst: Bootstrap, Modul-Registry (8 abschaltbare Modul-Stubs), Einbindung in die Verwaltung, eigenes Menü bei fremdem Theme, Deinstallation ohne Datenlöschung | `plugins/wir-mittendrin-core/` |
| A41.02, A41.03, E05 | Gemeinsamer Kern: Versionsauswahl, Einstellungs-Registry (ein Ort pro Eigenschaft), Speicher mit Entwurfsebene, REST mit If-Match/409/428, Sicherungen vor dem Veröffentlichen | `packages/kernel-php/` |
| A41.18 | Vereinsdaten (Name, Adresse, Kontakt, Bank) mit IBAN-Prüfziffer, BIC-Format, Bereinigung; Block-Bindings-Quelle `wir-mittendrin/organization` (im Fußbereich genutzt) | Kern `Organization` |
| A30.02–A30.07 | Datenschutz: keine externen Anfragen auf der Startseite (E2E), Emoji-Lader entfernt | Kern `Privacy\Defaults` |
| A06.01 | Einsteiger-/Expertenmodus je Benutzer (Spike S3) | Kern `UserMode`, Editor-Menü |
| E01, ADR-016 | Seitenaufbau-Panel (Spike S1) | `src/editor/page-structure.js` |
| E04.01 | Vererbungsanzeige „Global/Individuell“ + „Globale Einstellung verwenden“, Verwendungsindex (Spike S4) | `src/editor/`, Kern `UsageIndex` |
| E09, Q1 | Design-Manager: Wechsel mit Snapshots je Design, Zurücksetzen, Entwurf mit Konflikterkennung, folgenlose Vorschau (Spike S2) | `inc/Design/` |
| E08.01–E08.03, E08.09 | Herkunftsprüfung von Updates (Ed25519 + SHA-256), Kompatibilitätssperre (Spike S5) | Kern `SignatureVerifier` |
| Q3.03, Q3.04 | Optimistisches Sperren mit verständlicher Meldung (Spike S6) | Kern `Settings` |
| A34.02, A34.19, E07 | Verwaltung mit den drei Aufgabenbereichen; Rechte je Bereich serverseitig (Redakteure: 403) | `inc/Admin/AdminShell.php`, `src/admin/` |
| A44.10, A45 | Reproduzierbare ZIPs (`npm run zip`, identische SHA-256 bei zweitem Build), Release-Manifest (unsigniert) | `tools/build-zip.mjs` |
| E10.04 | Systemvoraussetzungen aus einer Quelle, automatische Konsistenzprüfung | `tools/requirements.json`, `tools/check-requirements.mjs` |
| A41.10, ADR-009 | Übersetzungen: POT, `de_DE` (Du-Form) für alle bisherigen Texte, JSON für Skripte | `tools/i18n/`, `languages/` |
| A44.11, A43.05–A43.08 | Coding-Standards und Prüfwerkzeuge (PHPCS, PHPStan, ESLint, Stylelint, theme.json-Schema, Theme Check, Plugin Check) | Root-Konfiguration, `tools/` |
| A44.12 | Testumgebung lokal und in CI (ADR-024) | `tools/local-env/`, `.github/workflows/ci.yml` |
| A40 (Entwicklerhandbuch) | Kapitel Einrichtung, Architektur, Schnittstellen | `docs/entwickler/` |

Bildschirmfotos der Prototypen (lokal, deutsche Oberfläche): [`phase-2/seitenaufbau.png`](phase-2/seitenaufbau.png), [`phase-2/designs.png`](phase-2/designs.png), [`phase-2/vereinsdaten.png`](phase-2/vereinsdaten.png), [`phase-2/frontend-390.png`](phase-2/frontend-390.png). Die Gestaltung der Verwaltung ist bewusst schlicht; die Premium-Oberfläche entsteht nach den UX-Entwürfen (Phase 4a).

## 2. Technische Entscheidungen

| ADR | Ergebnis |
|---|---|
| ADR-002 | entschieden (28.11.2026): WordPress ≥ 7.1, PHP ≥ 8.3 |
| ADR-005 | Designwechsel über Snapshots von `wp_global_styles` je Design + native Revisionen; Entwurf als Differenz mit Basis-Hash; Konflikt bei gleicher Eigenschaft, Zusammenführung bei unabhängigen Änderungen; Vorschau nur für diese Anfrage |
| ADR-013 | Einsteigermodus schränkt nur Editor-Bedienelemente ein (theme.json-Settings im Admin-/REST-Kontext); Block-Supports bleiben, gespeicherte Werte bleiben wirksam |
| ADR-016 | Variante A (Seitenleiste) + B (Direkteinstieg `?vw_panel=seitenaufbau`); Ausblenden in `metadata.wir-mittendrin.hidden`, serverseitig nicht ausgegeben |
| ADR-018 | Eigene Prüfung in `upgrader_pre_download` entschieden; ohne eingebettete Schlüssel werden eigene Updates sicher abgelehnt |
| ADR-019 | Nur Überschreibungen werden gespeichert; Panel zeigt und setzt zurück, Werte werden nur über die nativen Regler gesetzt |
| ADR-022 | ETag/If-Match, 409 mit Name, Zeit und Änderungen der Gegenseite |
| **ADR-024 (neu)** | Testumgebung: lokal WordPress + SQLite ohne Docker; PHPUnit/E2E in CI auf demselben Weg (PHP-Matrix); wp-env/MariaDB als zusätzlicher Job |
| Kern-Text-Domain | Jede Kernkopie erhält beim Synchronisieren die Text-Domain ihres Pakets (Theme Check/Plugin Check); dokumentiert in `docs/entwickler/entwicklung.md` |
| JS-Unit-Tests | Vitest statt Jest (Standard von `@wordpress/scripts` 37) |
| Theme-Schlagwort | `accessibility-ready` entfernt, bis eine echte Barrierefreiheitsprüfung stattgefunden hat |

## 3. Durchgeführte Tests

| Prüfung | Art | Umfang |
|---|---|---|
| PHPUnit (WordPress-Testsuite 7.1) | automatisiert | 43 Tests / 165 Zusicherungen: Registry, Entwurf/Sperren, REST-Rechte (anonym 401, Redakteur 403), 428/409/400, Vereinsdaten und IBAN, Bindungen, ausgeblendete Abschnitte, Einsteigermodus (Frontend unverändert), Verwendungsindex, Update-Signatur (gültig/manipuliert/fremd/ohne Schlüssel/inkompatibel), Design-Manager (Wechsel 1→2→1→2, Zurücksetzen, Entwurfskonflikt, Zusammenführung, Vorschau ohne Schreibzugriff) |
| Vitest | automatisiert | 11 Tests: Vererbungslogik, Abschnittszusammenfassung, Ausblende-Status |
| Playwright E2E (Chromium, **emuliert**) | automatisiert | 13 Tests: Seitenaufbau komplett (inkl. Undo, reines Core-Markup, Markierung im Editor), Einsteigermodus ohne Datenverlust, Vererbung zurücksetzen, Vereinsdaten Entwurf/Veröffentlichen, gleichzeitige Bearbeitung (2 Seiten), Designwechsel + Vorschau-Header, Redakteur-Rechte (UI + 403 + REST), Startseite ohne externe Hosts/Konsolenfehler mit Landmarks und Sprunglink, 390 px ohne Überlauf, 404, Theme-/Plugin-Wechsel ohne Datenverlust |
| axe-core (WCAG 2.0–2.2 A/AA) | automatisiert | Frontend 1440/390 px und drei Verwaltungsseiten: keine Verstöße der Stufen „serious“/„critical“ |
| Theme Check / Plugin Check | automatisiert | Installation der gebauten ZIPs in frischem WordPress 7.1.5; Theme Check ohne Pflichtverstöße; Plugin Check ohne Fehler, 1 Warnung (s. u.) |
| Reproduzierbarer Build | automatisiert | zwei Builds → identische SHA-256 |
| Lint/Analyse | automatisiert | PHPCS, PHPStan Level 6, ESLint, Stylelint, theme.json-Schema (WP 7.1), Konsistenz Voraussetzungen/Kern/Backlog |
| Sichtprüfung | manuell durch Claude (Bildschirmfotos, emuliert) | Seitenaufbau, Designs, Vereinsdaten, Frontend 390 px |

## 4. Testergebnisse

**Lokal (28.11.2026, PHP 8.3.6, WordPress 7.1.5 + SQLite):**

| Prüfung | Ergebnis |
|---|---|
| PHPUnit | bestanden, 43/43 |
| Vitest | bestanden, 11/11 |
| E2E | bestanden, 13/13 |
| PHPCS, PHPStan, ESLint, Stylelint | ohne Befund |
| Projektprüfungen | grün |
| Paketprüfung | grün |

**CI (GitHub Actions):**
- **Lauf 1** (`1421224`): 8 von 11 blockierenden Jobs grün. Rot waren:
  - PHPCS (Testdatei-Formatierung)
  - PHPUnit unter PHP 8.5 (`setAccessible()` veraltet)
  - E2E-Protokollprüfung: 13/13 E2E bestanden, aber eine PHP-Meldung **aus dem WordPress-Core** (Dashboard-RSS-Widget) ließ die Prüfung scheitern
  - Alle drei behoben, die Protokollprüfung wertet jetzt nur Meldungen aus Wir-mittendrin-Code.
- **Lauf 46119010716** für `a75de9e` (Code-Stand identisch mit `0014f79` plus Doku): **alle 12 Jobs grün.** [Lauf ansehen](https://github.com/thomasdanielowski-netizen/Vereinswerk/actions/runs/46119010716)
  - Projektprüfungen: Kern-Synchronität, Voraussetzungen, theme.json-Schema, Backlog, reproduzierbarer ZIP-Build
  - PHP 8.3, 8.4, 8.5 und 8.6 (Vorschau): Syntax; PHPCS und PHPStan unter 8.3
  - JavaScript/CSS: Lint, Vitest, Build
  - PHPUnit mit PHP 8.3, 8.4 und 8.5
  - E2E (13 Tests, inklusive Protokollprüfung)
  - Installationspakete mit Theme Check und Plugin Check
  - wp-env mit MariaDB (Vorschau): Aktivierung und Kern laufen

## 5. Gefundene und behobene Fehler

| Fehler | Gefunden durch | Behebung |
|---|---|---|
| Design-Entwurf meldete falsche Konflikte, wenn im Ausgangsstand ein ganzer Teilbereich (z. B. `styles`) fehlte | PHPUnit | blattgenauer Vergleich; Regressionstest |
| Plugin-Paket enthielt nur 3 Dateien (Ausschlussregel für JS-Quellen traf PHP-Code) | Paketprüfung | Ausschlussregeln je Paket, Pflichtdatei-Prüfung im Build |
| Gemeinsame Kern-Text-Domain wurde von Plugin Check als Fehler gewertet | Plugin Check | Text-Domain je Kopie beim Synchronisieren |
| `base64_decode()` im Theme nicht erlaubt | Theme Check | `sodium_base642bin()` |
| Fehlender Theme-Screenshot | Theme Check | eigene Grafik |
| Ausgeblendete Abschnitte im Editor-Bereich nicht markiert (Stylesheet erreichte den iframe nicht) | Sichtprüfung der Bildschirmfotos | Laden über `enqueue_block_assets`; E2E-Zusicherung ergänzt |
| JS-Übersetzungen wurden nicht geladen (`wp i18n make-json --use-map` erzeugte falsche Dateinamen) | Sichtprüfung | eigenes Skript führt Übersetzungen je Build-Datei zusammen |
| `ReflectionProperty::setAccessible()` veraltet in PHP 8.5 | CI-Matrix | entfernt |
| Überflüssiger DNS-Prefetch-Filter (Fehlalarm in Plugin Check) | Plugin Check, Quellprüfung | entfernt (WP 7.1 setzt ihn nicht mehr) |

## 6. Verbleibende Einschränkungen

- **Nicht durchgeführt:** reale Nutzertests, Screenreader-Tests, Tests auf echten Geräten.
- **Datenbank:** Lokale Tests laufen mit SQLite. MariaDB prüft ein zusätzlicher CI-Job (Aktivierung und Kern); PHPUnit gegen MariaDB/MySQL folgt vor Phase 6 (ADR-024).
- **E2E-Browser:** nur Chromium; Firefox und WebKit ab Phase 3.
- **Gestaltung:** Die Verwaltungsoberfläche und die Vorschaubilder im Seitenaufbau sind Prototypen, gestaltet wird nach den UX-Entwürfen in Phase 4a. Die Designs „Gemeinschaft“ und „Klarheit“ sind nur Platzhalter für den Spike.
- **Leere Vereinsdaten:** Felder ohne Wert erzeugen im Fußbereich leere Absätze; das wird in Phase 3 beim Fußbereich behoben.
- **Design-Snapshots:** Frei im Site Editor bearbeitete Kopf- und Fußbereiche sind noch nicht Teil der Snapshots (Phase 3/4b).
- **Plugin Check:** eine begründete Warnung zu `load_plugin_textdomain()` (nötig für mitgelieferte Übersetzungen bei eigenem Vertrieb).
- **Umgebung von Claude:** Docker Hub war gedrosselt (429), GitHub-Archive blockiert. PHPStan wird dort über eine nicht versionierte Hilfskonfiguration eingebunden; das betrifft CI und normale Umgebungen nicht.

## 7. Offene Anforderungen

- Alle übrigen Backlog-Einträge sind unverändert `offen`.
- Die Phase-2-Anteile mehrphasiger Anforderungen stehen auf `in Arbeit`.
- **Keine Umfangsänderung.**
- Keine neuen Entscheidungen von dir nötig; Rückmeldung zu den Prototypen ist willkommen (siehe unten).

## 8. Nächste Entwicklungsschritte (Phase 3 – Design-System, nach deiner Freigabe)

1. **Vier vollständige Designs** als Style Variations: Gemeinschaft, Lebensfreude, Klarheit, Tradition nach `docs/designs/tradition.md`; Standardfarbe der Flächen `#B9520A` mit Option „Originalfarbe“.
2. **Gestaltungselemente:**
   - Section Styles und Block-Styles mit gleichen Slugs in allen Designs
   - Header-/Footer-Varianten inklusive `header-klassisch`/`footer-klassisch`
   - Wellen-Trenner als eigene SVG
3. **Schriften und Lizenzen:** lokal und lizenziert (Open Sans, Figtree, Source Sans 3 – RFN-Frage klären –, Fraunces, Inter, Atkinson Hyperlegible Next); Lizenzregister vervollständigen.
4. **Kontrast:** Kontrast-Validator für alle Farbpaare jedes Designs (≥ AA).
5. **Visuelle Baseline:** 4 Designs × 4 Breiten; E2E zusätzlich mit Firefox und WebKit.
6. **Fehlerkorrekturen:** leere Absätze im Fußbereich vermeiden; Template Parts in Design-Snapshots einbeziehen.

## 9. Git-Commits (Branch `claude/phase-2-fundament`)

| Commit | Nachricht |
|---|---|
| `84ce47e` | Phase 2/Schritt 0: Entscheidungen aus Phasenbericht 1b dokumentiert |
| `d4df9d0` | Monorepo-Werkzeuge, gemeinsamer Kern, Theme- und Plugin-Grundgerüst, Editor- und Admin-Prototypen |
| `c2b14ef` | Tests (PHPUnit 43, Vitest 11), Lint-Konfiguration, Fehlerbehebungen |
| `0616f38` | E2E-Tests (13, Playwright) für Spikes, Rechte, Wechsel und Barrierefreiheit |
| `1421224` | Paket-Build, Prüfwerkzeuge, Übersetzungen (de_DE Du-Form), CI |
| `0ecbd1e` | CI-Befunde behoben, ADR-Ergebnisse der Spikes, Entwicklerhandbuch, Backlog |
| `0014f79` | Markierung ausgeblendeter Abschnitte im Editor-Rahmen, Bildschirmfotos |
| `a75de9e` | Phasenbericht (Entwurf) und CHANGELOG 0.1.0 |
| (dieser Bericht) | Phasenbericht 2 – Hash im Git-Log |
