# Phasenbericht Phase 1b – Analyse, Verifikation und Projektgrundlagen

| Feld | Wert |
|---|---|
| Phase | 1b – Analyse (Plan Abschnitt 22) |
| Zeitraum | 27.11.2026 |
| Branch | `claude/entwicklungsplan` |
| Stand | siehe Abschnitt 9 (Commits) |
| Verfasst von | Claude (Projektteam) |
| Freigabe für Phase 2 | **ausstehend** |

> **Teststatus:** In dieser Phase wurde kein Produktcode erstellt, deshalb gibt es keine Produkttests. Die Prüfungen in Abschnitt 3 sind Analyse- und Dokumentprüfungen. Alle Produkttests im Testkatalog stehen auf `geplant`.

---

## Kurzfassung

1. **Projektdokumentation im Repository:**
   - Originalauftrag und Freigaben wörtlich abgelegt
   - Entwicklungsplan (freigegebene Fassung, nachgeführt mit den Ergebnissen dieser Phase)
   - 23 ADRs, Backlog mit **1.562 Einträgen**, Anforderungsmatrix, Testkatalog mit **257 Test-IDs** (davon 21 Nutzerszenarien), Lizenzregister
2. **Referenzseite www.wir-mittendrin.de vollständig analysiert:**
   - alle 10 öffentlichen Seiten in 4 Breiten (1440/1024/768/390 px, emuliert)
   - berechnete Styles, Screenshots, mobiles Menü, Tastatur-Stichprobe
   - 13 Qualitätsbefunde
   - Die Live-Seite wurde nicht verändert (nur lesende Abrufe, keine Formularabsendung, kein Login).
3. **Gestaltungsspezifikation Design 4 „Tradition“:**
   - Tokens, Kopfbereich, Banner, Bausteine, zusätzliche Komponenten, Fußbereich, Bewegung, Responsive-Verhalten
   - 15 begründete Abweichungen und Abnahmeverfahren
4. **Migrationsinventar:** Seitenbestand, 49 Medien und Dokumente, URL-Mapping, Migrationskonzept.
5. **Versionen und Core-Funktionen an Primärquellen verifiziert.** Daraus folgen **wesentliche Planänderungen**: WordPress-Minimum 7.1, drei geplante eigene Blöcke entfallen zugunsten von Core-Blöcken, und die Update-Signaturprüfung muss selbst umgesetzt werden.

---

## 1. Umgesetzte Funktionen (Ergebnisse dieser Phase)

| Backlog-ID | Ergebnis | Ablage | Status |
|---|---|---|---|
| E12.24 | Projektdokumentation: Projektauftrag, Freigaben, Plan, README, CHANGELOG | `docs/projekt/`, `docs/entwicklungsplan.md`, `README.md` | umgesetzt |
| A02.25, E12.23 | Architekturentscheidungen ADR-001 bis ADR-023 mit Index | `docs/adr/` | umgesetzt (ADR-Status einzeln, siehe Abschnitt 2) |
| E12.01–E12.10 | Backlog: alle Aufzählungspunkte des Auftrags (1.092 Punkte, als 1.329 Einträge A01–A47), 195 Einträge E01–E12, 38 Einträge Q1–Q6; offene Entscheidungen, Einschränkungen, Änderungsprotokoll | `docs/projekt/backlog.md` | umgesetzt |
| E12.11 | Anforderungsmatrix (65 Bereiche, Komponente → Phase → Tests) | `docs/projekt/anforderungsmatrix.md` | umgesetzt |
| E11.12, E12.12 | Testkatalog (257 Test-IDs), Konsistenzprüfung als Skript | `docs/tests/testkatalog.md`, `tools/projekt/check-backlog.py` | umgesetzt |
| E10.08 | Lizenzregister (Code, npm-/Composer-Abhängigkeiten, 6 Schriften, Icons, Demomedien, Referenzressourcen) | `docs/projekt/lizenzen.md` | umgesetzt (Gerüst; wird je Phase ergänzt) |
| A02.03, A04.62–A04.82, E12.27 | Analyse der Referenzseite inkl. Seitentypen und mobiler Darstellung | `docs/analyse/referenz-wir-mittendrin/` | umgesetzt |
| A04.91 (Spezifikationsteil), E09.13, E12.28; Grundlage für A04.83–A04.90 (Umsetzung Phase 3/7) | Gestaltungsspezifikation Design 4 | `docs/designs/tradition.md` | umgesetzt |
| A38.01–A38.14 | Migrationsvorbereitung: Bestand, Medien, URL-Mapping, Konzept | `docs/migration/` | Inventar umgesetzt; Umsetzung Phase 7 |
| A03.14, A03.15, E10.01–E10.03, E12.29 | Verifikation der Versionen und Core-Funktionen | `docs/projekt/kompatibilitaet.md`, `docs/projekt/core-funktionen.md` | umgesetzt |
| E12.25 | Netzwerkfreigaben | – | **nicht nötig:** Die Umgebung hatte inzwischen uneingeschränkten Netzzugriff, alle Hosts waren erreichbar. |

## 2. Technische Entscheidungen

| ADR | Änderung in dieser Phase | Ergebnis |
|---|---|---|
| ADR-001 … 023 | neu angelegt | Status je ADR: bestätigt (001, 009, 012, 020), entschieden (004, 006), vorgeschlagen bzw. Spike in Phase 2 (übrige) |
| **ADR-002 Kompatibilität** | **angepasst** | **Minimum WordPress 7.1** statt 7.0: Der Tabs-Block und die öffentliche Icon-API gibt es erst ab 7.1, ein Fallback würde ein zweites Datenmodell erfordern. **PHP 8.3 bestätigt.** Datenbank-Empfehlung: MySQL 8.4 LTS+ / MariaDB 10.11 LTS+ (MySQL 8.0 und MariaDB 10.6 haben 2026 ihr Support-Ende erreicht). → **Deine Bestätigung nötig** |
| ADR-010 Schriften | ergänzt | Design 4 nutzt **Open Sans** (wie die Referenz, OFL-1.1, aus offizieller Quelle). Offen: Der Reserved Font Name von Source Sans 3 verträgt sich womöglich nicht mit Subsetting (Entscheidung in Phase 3). |
| ADR-018 Updates | präzisiert | Die Core-Signaturprüfung greift bei Theme- und Plugin-Updates **nicht** (`WP_Upgrader::run()` übergibt immer `false`, geprüft in 7.0.0, 7.1.5 und Branch 7.2). Deshalb wird die Signatur selbst in `upgrader_pre_download` geprüft. Der Auto-Update-Rollback bei Fatal Error gilt nur für aktive Plugins, nicht für Themes. |
| ADR-022 Gleichzeitige Bearbeitung | bestätigt notwendig | Echtzeit-Zusammenarbeit ist **nicht** im Core (aus 7.0 entfernt, in 7.1 nicht aktiv, nicht auf der 7.2-Roadmap). |
| Plan Abschnitt 3 und 12 | angepasst | Core statt Eigenentwicklung: Accordion (seit 6.9), Breadcrumbs (seit 7.0, ohne JSON-LD), Icon (seit 7.0), Tabs (seit 7.1), Lightbox mit Galerie-Navigation, Pfeiltasten, Wischen, Escape und Fokussteuerung (seit 7.0). **Damit entfallen `wir-mittendrin/tabs`, `wir-mittendrin/breadcrumbs` und `wir-mittendrin/gallery-lightbox`.** Die Anforderungen bleiben vollständig im Umfang (Backlog-Änderungsprotokoll). |
| Plan 9.1 (Seitenaufbau) | präzisiert | Die Core-Blocksichtbarkeit (7.0) arbeitet nur per CSS mit festen Breakpoints (Markup bleibt im DOM). Für „Abschnitt ausblenden“ bleibt das eigene Attribut über `render_block` vorgesehen (Spike in Phase 2). |
| Plan / Q6 | vereinheitlicht | Visuelle Abnahme in **4 Breiten** (1440/1024/768/390 px) statt 3 Viewports |

## 3. Durchgeführte Prüfungen

| Prüfung | Art | Ergebnis |
|---|---|---|
| Abruf und Messung der Referenzseite (10 Seiten × 4 Breiten, Playwright/Chromium) | automatisiert, **emuliert** | durchgeführt; Messwerte in `messwerte.json` |
| Tastatur-Stichprobe Startseite (Tab-Reihenfolge, Fokusdarstellung) | automatisiert (Playwright) | durchgeführt; Befund B1 (kein sichtbarer Fokus) |
| Kontrastberechnung der Referenzfarben (WCAG-Formel) | Berechnung | durchgeführt; siehe Analyse Abschnitt 9 / Spezifikation Abschnitt 2 |
| Externe Anfragen der Referenzseite | automatisiert | keine Fremd-Hosts außerhalb `*.wir-mittendrin.de` |
| Stichproben zur Verifikation der Agentenbefunde | manuell durch Claude (curl) | bestätigt: WP 7.1.5 aktuell; Tabs erst 7.1, Breadcrumbs und Icon 7.0, Accordion 6.9; `download_package(..., false, ...)` im Upgrader |
| Konsistenz Backlog ↔ Matrix ↔ Testkatalog | automatisiert (`tools/projekt/check-backlog.py`) | **OK**: 1.562 Einträge, 65 Bereiche, 257 Test-IDs, 0 Fehler |
| Abdeckung Auftrag → Backlog | automatisiert (Agentenskript) | alle 1.092 Aufzählungspunkte gefunden (5 sinngemäß umformuliert) |
| Echte Geräte, Screenreader | – | **nicht durchgeführt** (in dieser Umgebung nicht möglich) |

## 4. Testergebnisse

- **Produkttests:** keine (kein Code). Alle 257 Tests im Katalog stehen auf `geplant`.
- **Analyseprüfungen:** siehe Abschnitt 3, alle erfolgreich durchgeführt. Die Ergebnisse sind Befunde über die Referenzseite und keine Tests von Wir-mittendrin.

## 5. Gefundene und behobene Fehler

| Fehler (in der Planung) | Behebung |
|---|---|
| Plan nannte „Grid-Block“ und Cover-Video als 7.0-Gründe; der Grid-Block ist nicht neu in 7.0 | ADR-002 korrigiert |
| Plan nahm an, die Core-Lightbox könne nur Einzelbilder | Plan Abschnitt 3 und 12 korrigiert, `gallery-lightbox` entfällt |
| Plan nahm an, die Core-Signaturprüfung könne für Updates genutzt werden | ADR-018 korrigiert |
| Plan nannte veraltete Datenbank-Empfehlungen (MySQL 8.0, MariaDB 10.6) | Plan Abschnitt 2 und ADR-002 korrigiert |
| Abweichende Viewport-Anzahl (3 im Plan, 4 in Q6) | auf 4 Breiten vereinheitlicht |
| Dateiname der Freigabedokumente im Plan falsch | korrigiert (`ergaenzungen-freigaben.md`) |

**Befunde über die Referenzseite** (keine Fehler von Wir-mittendrin; Details in Analyse Abschnitt 9):
- kein sichtbarer Tastaturfokus
- Menü-Schalter nicht per Tastatur bedienbar
- Kontrast Weiß auf Orange 3,26 : 1
- viele Bilder ohne Alternativtext
- mehrere H1 pro Seite
- **Kontaktformular ohne Eingabefelder**
- horizontaler Überlauf auf 2 Seiten (390 px)
- Rechtstexte mit TMG-Bezug
- Matomo ohne erkennbare Einwilligung

Diese Punkte sollte der Verein unabhängig von Wir-mittendrin kennen.

## 6. Verbleibende Einschränkungen

- **Emulierte Messungen:** Alle Darstellungen wurden emuliert. Echte iOS- und Android-Geräte und Screenreader wurden nicht geprüft.
- **Seiten außerhalb der Sitemap:** Nicht verlinkte, nicht in der Sitemap stehende Seiten der Referenz waren nicht auffindbar.
- **Bildmaße:** Sie stammen aus den von TYPO3 verkleinerten Auslieferungen; Originale fehlen.
- **Screenshots:** Sie enthalten fremde, geschützte Fotos und liegen nur zur internen Analyse im privaten Repository. Nicht veröffentlichen.
- **Nicht verifiziert** (laut `kompatibilitaet.md`):
  - Umgang von 7.0 mit `style.@mobile`
  - PHP-8.6-Unterstützung durch WordPress 7.2
  - Datenbankversion in wp-env
  - Nachnutzung der Breadcrumbs-Daten für JSON-LD
- **Testumgebung:** Der Docker-Daemon lief in der Umgebung nicht. wp-env bzw. WordPress Playground werden in Phase 2 geklärt (OE-06).

## 7. Offene Anforderungen und Entscheidungen für dich

| Nr. | Frage | Empfehlung |
|---|---|---|
| 1 | **Minimum WordPress 7.1** statt 7.0 (ADR-002) bestätigen? | Ja. 7.1 ist seit August 2026 stabil, 7.2 erscheint am 08.12.2026; ein neues Produkt braucht 7.0 nicht zu unterstützen. |
| 2 | **Design 4, Abweichung A3:** Fußbereich und orange Boxen mit weißem Fließtext standardmäßig im dunkleren Orange `#B9520A` (WCAG-konform) oder im Originalorange `#EA670C` (3,26 : 1, verfehlt AA für normalen Text)? | Standard `#B9520A`, Originalfarbe als Option mit Kontrastwarnung. Bitte mit dem Verein abstimmen. |
| 3 | **Nutzerszenario „Galerie erstellen“** (Abnahmekriterium A46, OE-05): zusätzliches Szenario T-USER-22 aufnehmen? | Ja, als eigenes Szenario. Das ist eine Umfangserweiterung der Tests und braucht deine Zustimmung. |
| 4 | **Originalressourcen** vom Verein anfordern: Logo-Varianten (SVG), Fotos mit Rechten und Einverständnissen, Lizenz des AdobeStock-Hintergrunds, PDFs | Liste in `docs/designs/tradition.md`, Abschnitt 12 |
| 5 | **Hinweise an den Verein** zur Live-Seite (leeres Kontaktformular, Rechtstexte, Matomo) weitergeben? | Ja, mit dem Hinweis, dass das keine Rechtsberatung ist. |

Alle übrigen Anforderungen sind mit Phase, Komponente, Abnahmekriterium und Test im Backlog erfasst (1.440 Einträge `offen`).

## 8. Nächste Entwicklungsschritte (nach deiner Freigabe: Phase 2 Fundament)

1. Monorepo-Grundgerüst: npm-Workspaces, Composer, `@wordpress/scripts`, Coding-Standards, CI (GitHub Actions), `tools/requirements.json` mit den verifizierten Werten.
2. Testumgebung: wp-env (Docker-Daemon starten) oder WordPress Playground CLI, festgelegte DB-Version.
3. Theme- und Plugin-Grundgerüst: Basis-theme.json mit semantischen Tokens, Grund-Templates, Einstellungs-Registry (inkl. Entwurfsebene, Eigentümerprüfung, optimistischem Sperren), gemeinsamer Organisationskern.
4. Spikes mit ADR-Ergebnis:
   - Seitenaufbau-Panel (ADR-016)
   - Design-Snapshots und Entwurfsebene ohne Kollision mit dem Site Editor (ADR-005/Q1)
   - Einsteigermodus-Mechanik (ADR-013)
   - Vererbungsanzeige (ADR-019)
   - Ausblenden per Attribut
   - Signaturprüfung im Upgrader (ADR-018)
5. Phasenbericht 2.

## 9. Git-Commits

| Commit | Nachricht |
|---|---|
| `e97ecbe` | Phase 1/1b: Projektdokumentation, ADRs, Referenzanalyse, Design-4-Spezifikation |
| `8663f45` | Phase 1b: Kompatibilität und Core-Funktionen an Primärquellen verifiziert |
| (dieser Bericht) | Phase 1b: Backlog, Anforderungsmatrix, Testkatalog und Phasenbericht – Hash im Git-Log des Branches |
