# Testkatalog Wir-mittendrin

Stand: 28.11.2026 · Projektphase: 5a (Ergebnisse in den Abschnitten „Ergebnisse Phase 3“, „Ergebnisse Phase 4a“ und „Ergebnisse Phase 5a“; Ergebnisse 4b stehen in den Phasenberichten 4b-1 und 4b-2) · Grundlage: Entwicklungsplan Abschnitt 20 (Teststrategie) und 27.2

Verwandte Dokumente: [Backlog](../projekt/backlog.md) · [Anforderungsmatrix](../projekt/anforderungsmatrix.md) · [Entwicklungsplan](../entwicklungsplan.md) · Protokolle: `docs/tests/manuell.md`, `docs/tests/nutzertests/`, `docs/tests/performance.md` (entstehen ab Phase 2)

## 1. Zweck

Der Testkatalog beschreibt **alle Test-IDs**, die im Backlog und in der Anforderungsmatrix als Abnahmetests verwendet werden: Kurzbeschreibung, Art (automatisiert / manuell / Nutzertest), Werkzeug, Phase, in der der Test erstmals eingerichtet bzw. durchgeführt wird, aktueller Status und die zugeordneten Anforderungen. Die 22 Nutzerszenarien sind in Abschnitt 5 vollständig ausformuliert.

Seit Phase 2 werden Tests durchgeführt. Dieser Katalog definiert die Tests (Spalte „Status“ = Definitionsstand); der Teststatus je Anforderung steht im Backlog, die Nachweise (CI-Lauf) im jeweiligen Phasenbericht und im Abschnitt „Ergebnisse Phase 3“.

## 2. Ehrliche Statuskennzeichnung (verbindlich, Plan §20 und Ergänzung 11)

Jeder Test trägt in Backlog, Katalog und Phasenberichten **genau einen** Status:

| Status | Pflichtangaben |
|---|---|
| geplant | – |
| automatisiert – bestanden | CI-Lauf bzw. Commit-Hash; bei einem Teilnachweis mit dem Zusatz „teilweise“ und der Lücke (`docs/tests/nachweise.json`) |
| automatisiert – fehlgeschlagen | CI-Lauf bzw. Commit-Hash, Verweis auf Fehler/Backlog |
| manuell – bestanden | Person (ggf. Pseudonym), Datum, Gerät/Browser/Hilfstechnik |
| manuell – fehlgeschlagen | Person, Datum, Gerät/Browser/Hilfstechnik, Befund |
| nicht durchgeführt | Grund |

Regeln:

- **Reale Nutzertests (T-USER-\*), Screenreader-Tests (T-MAN-SCREENREADER) und Tests auf echten Mobilgeräten (T-MAN-MOBILE-DEVICES, T-USER-12) kann Claude in seiner Umgebung nicht selbst durchführen.** Claude bereitet Protokolle, Startzustände und Testumgebungen vor; durchgeführt werden diese Tests von Menschen aus dem Verein bzw. Testenden mit echten Geräten und Hilfstechnik. Sie werden erst als bestanden markiert, wenn ein ausgefülltes Protokoll vorliegt.
- Mit Playwright **emulierte** Geräte, Touch-Gesten oder Medienabfragen werden ausdrücklich als „emuliert“ bezeichnet und ersetzen keine Tests auf echten Geräten.
- Automatisierte Barrierefreiheitsprüfungen (axe) decken nur einen Teil der WCAG-Kriterien ab; sie ersetzen weder manuelle Tastatur- noch Screenreader-Prüfungen.
- Ein Test wird nicht als bestanden geführt, weil ein ähnlicher Test bestanden ist; Teilergebnisse werden als solche benannt.

## 3. Test-ID-Schema

| Präfix | Art | Werkzeug / Durchführung | Gegenstand |
|---|---|---|---|
| T-UNIT-\* | automatisiert | PHPUnit (WP-Testsuite in wp-env), Jest, statische Prüfungen (PHPCS, ESLint, Stylelint, Theme/Plugin Check, Prüfskripte) | Logik, Registry, Datenmodell, Validierung, Lint/Build-Prüfungen |
| T-E2E-\* | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright gegen wp-env | Abläufe in Admin, Editor und Frontend |
| T-A11Y-\* | automatisiert | @axe-core/playwright, Playwright-Tastaturabläufe, emulierte Medienabfragen | Barrierefreiheit (WCAG 2.2 AA, automatisierbarer Anteil) |
| T-VIS-\* | automatisiert | Playwright-Screenshots (4 Designs × Viewports), Vergleich mit Baselines/Referenz | Visuelle Regression, Designabnahme-Material |
| T-PERF-\* | automatisiert | Lighthouse CI gegen wp-env mit festen Demoinhalten, Asset-Inventar | Core Web Vitals, Budgets, bedarfsabhängiges Laden |
| T-SEC-\* | automatisiert | PHPUnit-/Playwright-Negativtests, PHPCS-Security, PHPStan, composer/npm audit, Secret-Scan | Sicherheit und Nicht-Öffentlichkeit |
| T-MAN-\* | manuell | Checklisten (docs/tests/manuell.md), echte Browser/Geräte/Hilfstechnik, Reviews | Was nicht (vollständig) automatisierbar ist |
| T-USER-01 … T-USER-22 | Nutzertest | Protokolle in docs/tests/nutzertests/ mit 3–5 realen Testpersonen ohne Technikkenntnisse | Benutzerfreundlichkeit (12 Szenarien PA 43 + 9 Szenarien E11 + T-USER-22 „Galerie erstellen“) |

Wildcard-Verweise in anderen Dokumenten (z. B. ADRs) bedeuten: `T-VIS-SITE-*` = T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION; `T-UNIT-DEMO-*` = T-UNIT-DEMO-FINGERPRINT, T-UNIT-DEMO-USAGE.

## 4. Testfälle

Spalte „Phase“: Phase, in der der Test erstmals eingerichtet bzw. durchgeführt wird; danach läuft er in jeder folgenden Phase mit (Regressionsschutz). Spalte „Anforderungen“: Backlog-IDs, die den Test als Abnahmetest nennen.

### 4.1 Unit-, Integrations- und statische Prüfungen (T-UNIT-\*) – 69 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-UNIT-LINT-PHP | PHP Coding Standards: WPCS 3 + PHPCompatibilityWP (8.3+) ohne Fehler | automatisiert | PHPCS (phpcs.xml.dist) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A43.05, A44.11 |
| T-UNIT-LINT-JS | JavaScript-Linting und Formatierung ohne Fehler | automatisiert | ESLint + Prettier (@wordpress/scripts) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A43.06, A44.11 |
| T-UNIT-LINT-CSS | CSS-Linting ohne Fehler | automatisiert | Stylelint (@wordpress/scripts) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A43.07, A44.11 |
| T-UNIT-THEMECHECK | Theme Check ohne Fehler; theme.json gegen Schema v3 gültig | automatisiert | Theme Check, JSON-Schema-Validierung | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.01, A03.04, A43.08, A44.07 |
| T-UNIT-PLUGINCHECK | Plugin Check ohne Fehler | automatisiert | Plugin Check (PCP) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.28, A43.08, A44.08 |
| T-UNIT-PATTERN-LINT | Alle Patterns: gültiges Block-Markup, keine hartcodierten Farben/Größen außerhalb der Tokens | automatisiert | tools/pattern-lint + Block-Parser | 3 | automatisiert – bestanden (CI-Lauf 46718616302) | A17.14 |
| T-UNIT-REQUIREMENTS-SYNC | Versionsangaben in style.css, Plugin-Header, readme.txt und Doku stimmen mit tools/requirements.json überein | automatisiert | CI-Skript (tools/) | 2 | automatisiert – bestanden (CI-Lauf 46718616302) | A03.15, A40.23, A44.56, E10.04 |
| T-UNIT-REGISTRY | Einstellungs-Registry: Schema, Standardwerte, Validierung und Sanitizing je Feldtyp | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.02–A33.03, A43.02 |
| T-UNIT-REGISTRY-OWNER | Kein Einstellungsschlüssel doppelt registriert; jeder Schlüssel hat genau einen Eigentümer/Ort | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A05.29, E02.28, E05.09 |
| T-UNIT-REGISTRY-DRAFT | Entwurfsebene: Entwurf speichert nur Differenzen und Basis-Revision; Veröffentlichen erzeugt Backup | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | E05.10, Q1.01, Q1.04 |
| T-UNIT-NO-HARDCODE | Keine vereinsspezifischen Daten (Name, Adresse, Farben der Referenz) im Code | automatisiert | CI-Suchskript (tools/) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A01.04, A41.17 |
| T-UNIT-I18N | Alle Strings übersetzbar (Textdomain), POT aktuell, de_DE vollständig in Du-Form | automatisiert | wp i18n make-pot + Prüfskript | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A05.31, A41.10, E10.05–E10.06 |
| T-UNIT-BUILD-ZIP | ZIP-Build reproduzierbar (gleiche Prüfsummen), ohne Entwicklungsdateien, installierbar | automatisiert | tools/build-zip + Prüfskript | 2 | automatisiert – bestanden (CI-Lauf 46718616302) | A44.10, A44.55, A45.07–A45.10 |
| T-UNIT-LICENSE-REGISTER | Jede Abhängigkeit, Schrift, Icon- und Mediendatei ist in docs/projekt/lizenzen.md mit Lizenz eingetragen | automatisiert | CI-Skript (composer/npm licenses, Dateiscan) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.87, A17.25, A32.15, A37.18, A45.12, A46.33, E10.08 |
| T-UNIT-CONTRAST | Kontrastberechnung korrekt; alle Token-Kontrastpaare jedes Designs ≥ WCAG AA | automatisiert | Jest (@wordpress/scripts) + Kontrast-Validator (packages/contrast) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.03, A04.30–A04.35, A04.45, A04.52, A17.16, A29.10, A43.02, A44.19 |
| T-UNIT-TOKENS | Alle Style Variations definieren denselben semantischen Token-Satz mit gültigen Werten | automatisiert | PHPUnit/JSON-Prüfskript | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.30–A04.34, A04.92, A17.02–A17.14, A44.09 |
| T-UNIT-DESIGN-MANIFEST | design.json gegen Schema gültig; Testdesign per Filter wir_mittendrin_designs registrierbar | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 3 | automatisiert – bestanden (CI-Lauf 46718616302) | A41.08, A41.16 |
| T-UNIT-DESIGN-SNAPSHOT | Design-Manager: Snapshot und Wiederherstellung von Global Styles, Template Parts und Designeinstellungen | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.95–A04.96, A43.03, E09.02–E09.04, E09.06–E09.08 |
| T-UNIT-DESIGN-RESET | Design-Reset löscht nur Snapshot/Global-Styles-Anpassungen dieses Designs und legt Backup an | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A04.99 |
| T-UNIT-MODE | Moduswechsel Einsteiger/Experte ändert keine gespeicherten Werte; Standard ist Einsteiger | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A06.01–A06.02, A06.22 |
| T-UNIT-ORG | Organisationskern wir_mittendrin_organization: versionsgeführte Registrierung, neuere Version gewinnt, Block-Bindings-Quelle | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A41.18 |
| T-UNIT-CPT-PROJECT | vw_project: Registrierung, Meta-Schema, Sanitizing, Capabilities, feste Statusbegriffe | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.30, A18.01–A18.22, A43.03 |
| T-UNIT-CPT-EVENT | vw_event: Registrierung, Meta-Schema, Termin-Tabelle (dbDelta, Indizes) | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.31, A20.01–A20.18 |
| T-UNIT-EVENT-RECURRENCE | Wiederholungsregeln inkl. Ausnahmen, Ablösung und Sommerzeit-Grenzfällen | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A20.18, A20.28–A20.29 |
| T-UNIT-EVENT-ICS | ICS-Export gültig nach RFC 5545 mit VTIMEZONE/TZID | automatisiert | PHPUnit + WP-Testsuite (wp-env) + ICS-Validator | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A20.27–A20.28 |
| T-UNIT-CPT-PERSON | vw_person: Registrierung, Meta, Gruppen-Taxonomie, Freigabe-Flags Standard aus | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.32, A21.01–A21.15 |
| T-UNIT-CPT-PARTNER | vw_partner: Registrierung, Meta, Kategorien, Reihenfolge | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.33, A22.01–A22.08 |
| T-UNIT-PROGRESS | Fortschrittsanzeige nur aus hinterlegten Projektdaten; ohne Daten keine Ausgabe | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A10.28, A18.30–A18.31 |
| T-UNIT-DONATION | IBAN-Validierung, EPC-QR-Inhalt, Beispielbeträge ohne Summenbildung | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A23.10, A23.14–A23.15 |
| T-UNIT-FORM-VALIDATION | Serverseitige Validierung aller Feldtypen inkl. Pflichtfelder und Fehlermeldungen | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.07–A25.16, A25.19, A25.23, A33.02 |
| T-UNIT-FORM-SPAM | Honeypot, Mindestausfüllzeit (signierter Zeitstempel) und optionale Proof-of-Work-Prüfung | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.24, A25.34–A25.35 |
| T-UNIT-FORM-RATELIMIT | Rate Limiting pro gehashter IP und Formular | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.26 |
| T-UNIT-FORM-RETENTION | Löschfristen: Einsendungen nach Ablauf per Cron entfernt | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.33, A30.10 |
| T-UNIT-CRYPTO-KEYRING | Umschlagverschlüsselung: Ver-/Entschlüsselung, KEK-/DEK-Rotation, Wiederherstellungsschlüssel, Prüfwert, Salt-Änderung | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.33, E07.02–E07.06 |
| T-UNIT-MAIL-HEADER | Schutz vor Header-Injection bei Bestätigungs- und Benachrichtigungs-E-Mails | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.29 |
| T-UNIT-IMPORT-VALIDATION | Importdateien gegen versioniertes Schema; ungültige/fremde Formate abgelehnt | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A36.03, A36.05, A36.07, A36.10 |
| T-UNIT-EXPORT-FORMAT | Exportformate wir-mittendrin-settings/-design/-patterns v1 mit schema_version, generator, Prüfsumme | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A36.02–A36.07 |
| T-UNIT-BACKUP-SETTINGS | Automatisches Einstellungs-Backup vor Import/Veröffentlichen; Aufbewahrung der letzten 10 | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A35.08, A36.09 |
| T-UNIT-DEMO-FINGERPRINT | Demo-Import speichert _wir_mittendrin_demo und Fingerabdruck je Objekt | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A37.21, Q2.01 |
| T-UNIT-DEMO-USAGE | Verwendungsprüfung erkennt Nutzung von Demo-Objekten außerhalb der Demo (Blöcke, Bilder, Menüs, Parts, Optionen, Meta) | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | Q2.02–Q2.03 |
| T-UNIT-MIGRATION-SCHEMA | Datenmigrationen idempotent, schrittweise, fortsetzbar; Backup und Rollback je Schritt; Fixtures je Schema-Version | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | nicht durchgeführt (zurückgestellt mit Freigabe 21 Teil vom 01.12.2026 bis zur ersten Änderung des Datenformats; den Datenerhalt prüft bis dahin der Update-Test) | A41.03, A41.05, E07.05, E08.07, E08.12 |
| T-UNIT-UPDATE-SIGNATURE | Ed25519-Signatur von Manifest und Paket sowie SHA-256 werden geprüft; ungültig = Abbruch | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | E08.01–E08.02 |
| T-UNIT-UPDATE-COMPAT | Kompatibilitätsprüfung Theme ↔ Plugin (Integrations-API-Version, Versionsbereich) | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 9 | geplant | E08.03, E08.09 |
| T-UNIT-UPDATE-AUTO | Auto-Update-Filter: getrennt für Theme/Plugin; „nur Fehlerbehebung/Sicherheit“ per SemVer | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 9 | geplant | A45.04, E08.06 |
| T-UNIT-RELEASE-MANIFEST | release.json enthält Version, URL, SHA-256, Voraussetzungen, Kompatibilitätsbereich, Hinweise (Schema) | automatisiert | CI-Skript (Release-Workflow) | 9 | geplant | E08.01 |
| T-UNIT-SEO-DETECT | Erkennung von SEO-Plugins unterdrückt eigene OG-/JSON-LD-Ausgabe | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A31.07–A31.08, A31.15–A31.16 |
| T-UNIT-SCHEMA-JSONLD | JSON-LD für Organisation, Beitrag, Veranstaltung, Breadcrumbs valide | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Schema-Validator | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A31.10, A31.14 |
| T-UNIT-CAPABILITIES | Capability-Matrix: keine neuen Rollen, eigene Caps je Inhaltstyp korrekt vergeben | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.12, A34.03 |
| T-UNIT-ESCAPING | Ausgaben aller Blöcke/Templates kontextbezogen escaped (Payload-Fixtures) | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.04 |
| T-UNIT-USAGE-INDEX | Verwendungsindex _wir_mittendrin_usage zählt Komponenten/Stile korrekt bei save_post | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E04.15 |
| T-UNIT-INHERITANCE | Vererbung: nur Überschreibungen gespeichert; CSS-Variablen mit globalem Fallback | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Jest (@wordpress/scripts) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E04.01–E04.02 |
| T-UNIT-HELP-INDEX | Jede registrierte Einstellung hat Label und Hilfetext; Hilfe-Index baut fehlerfrei (help_anchor entfallen, Freigabe 21 Teil, 01.12.2026) | automatisiert | PHPUnit + Build-Prüfskript | 4b | automatisiert – bestanden (CI-Lauf 46718616302) | A05.33, A05.50, A06.06, A39.02–A39.06, A46.06, E05.03 |
| T-UNIT-SEARCH-SETTINGS | Einstellungssuche findet Labels, Hilfetexte und Synonyme (z. B. „Logo größer“) | automatisiert | Jest (@wordpress/scripts) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.46 |
| T-UNIT-PATTERN-META | Jedes Pattern hat Metadaten (Name, Beschreibung, Beispiel, Kategorie, benötigte Module) | automatisiert | PHPUnit + Prüfskript | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A41.09, E03.05–E03.07 |
| T-UNIT-DOWNLOADS | Download-Block liest Format, Größe und Datum korrekt aus der Mediathek | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.36, A26.11–A26.16 |
| T-UNIT-PRIVACY-API | Privacy-Exporter/-Eraser für Formulardaten und Textvorschlag für Datenschutzerklärung | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A30.11 |
| T-UNIT-CARD-EXCERPT | Serverseitige Kürzung von Anreißertexten auf Wortgrenze; Titel/Pflichtangaben nie gekürzt | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46718616302) | A13.46, E06.10 |
| T-UNIT-MEMBERSHIP | Mitgliedschaftsanfrage und Beitrittsantrag als getrennte form_kind mit eigenen Pflichtangaben | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A24.11 |
| T-UNIT-HOOKS-DOC | Alle öffentlichen Hooks/Filter/REST-Routen mit DocBlock dokumentiert; Hook-Referenz generierbar | automatisiert | Prüfskript (DocBlock-Parser) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.40, A20.30, A23.17, A24.13, A40.40, A41.06, A41.13, A41.15 |
| T-UNIT-SLIDER-ATTR | Slider-Attribute: Standardwerte (Autoplay aus), Vererbung globaler Standards, Validierung | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Jest (@wordpress/scripts) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.22, A12.37 |
| T-UNIT-VISIBILITY | Ausgeblendete Abschnitte bzw. Geräte-Sichtbarkeit: korrekt nicht/bedingt gerendert, Inhalt bleibt | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A10.53, E01.10 |
| T-UNIT-OPTIMISTIC-LOCK | Schreib-APIs verlangen revision/ETag (If-Match); Abweichung ergibt HTTP 409 (Design-Entwurf: Prüfung beim Veröffentlichen genügt, Freigabe 21 Teil, 01.12.2026) | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46718616302) | Q3.03–Q3.04 |
| T-UNIT-PREVIEW-NOWRITE | Designvorschau führt keine Datenbank-Schreibvorgänge aus | automatisiert | PHPUnit + WP-Testsuite (wp-env) (Query-Log) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E09.11 |
| T-UNIT-BACKLOG-CONSISTENCY | Backlog-IDs in Matrix vorhanden, Test-IDs im Testkatalog vorhanden, keine doppelten IDs | automatisiert | tools/check-backlog (ab Phase 2; in 1b einmalig per Skript) | 1b | automatisiert – bestanden (CI-Lauf 46668063631) | E12.12 |
| T-UNIT-HEADER-STICKY | Kopfbereich beim Scrollen: vier Einstellungen im Expertenmodus (leer = Design), Schemaprüfung, Körperklassen, Skript nur bei fixiertem Kopf, Tokens in allen Designs, keine festen Höhen im CSS | automatisiert | PHPUnit | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A15.33, A15.35 |
| T-UNIT-TOOLBAR-SETTINGS | Einstellungen der Werkzeugleiste in der Registry: Standardwerte, Validierung, Kontrastprüfung der gewählten Farben, keine doppelten Einstellungen | automatisiert | PHPUnit | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W01.14, W02.05, W02.08, W09.02, W09.08–W09.10, W11.04, W11.10 |
| T-UNIT-TOOLBAR-LANGVERSIONS | Zuordnung von Fassungen in Einfacher und Leichter Sprache: nur veröffentlichte Seiten, kein Schalter ohne Fassung, verträglich mit Polylang/WPML | automatisiert | PHPUnit | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W07.03–W07.04, W07.06 |
| T-UNIT-TOOLBAR-ASSISTANT | Hinweise des Barrierefreiheits-Assistenten zur Werkzeugleiste und Hinweis „kein Nachweis der WCAG-Konformität“ | automatisiert | PHPUnit | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W10.01–W10.08 |
| T-UNIT-TOOLBAR-SPEECH | Vorlesen: nur Stimmen mit localService, Sprache aus lang, Absatzliste ohne Navigation, dekorative und versteckte Inhalte | automatisiert | Vitest | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W03.02, W03.12, W03.14, W03.18 |

### 4.2 End-to-End-Tests (T-E2E-\*) – 95 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-E2E-THEME-NO-PLUGIN | Theme ohne Plugin: alle Templates/Core-Patterns fehlerfrei; plugin-abhängige Elemente gekennzeichnet | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.01, A03.20, A03.38–A03.39, A44.07, A44.13, A46.04, E03.14 |
| T-E2E-PLUGIN-NO-THEME | Plugin mit fremdem Block-Theme (Twenty Twenty-Five): Blöcke und Module funktionsfähig, eigenes Menü | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.28–A03.29, A44.08 |
| T-E2E-PLUGIN-DEACTIVATE | Plugin deaktivieren und reaktivieren: keine Daten verloren, keine Fehler | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b, 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.18, A05.28, E09.09 |
| T-E2E-THEME-SWITCH | Wechsel zu Twenty Twenty-Five und zurück: Inhalte, Meta, Optionen, Menüs erhalten | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b, 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.18, A03.37, A46.07, E09.10 |
| T-E2E-MODULES | Module einzeln (de)aktivierbar; deaktiviert keine Assets/Menüs, Daten bleiben | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.36, A18.01, A20.01, A21.01, A22.01, A25.01, A47.13, E02.18 |
| T-E2E-INSTALL-ZIP | Frische Installation aus den ZIP-Paketen ohne weitere Plugins voll funktionsfähig | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 9 | geplant | A03.16–A03.17, A44.55, A45.08–A45.09 |
| T-E2E-NO-ERRORS | 0 PHP-Notices/-Warnings (WP_DEBUG) und 0 JS-Konsolenfehler auf allen Demoseiten und Admin-Bildschirmen | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) + Debug-Log-Auswertung | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A46.30 |
| T-E2E-NO-EXTERNAL | Ausgehende Requests der Demoseiten/Admin zählen; Soll 0 fremde Hosts bei Standardkonfiguration | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (Request-Interception) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.85–A04.86, A17.25–A17.26, A25.34, A29.29, A30.01–A30.08, A30.13, A32.13, A38.17, A46.31 |
| T-E2E-DESIGN-SWITCH | Alle 12 gerichteten Designwechsel und Folgen 1→2→3→4→1, 4→1→4 ohne Datenverlust (Vorher/Nachher-Vergleich) | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A04.01, A04.36, A04.94–A04.96, A43.04, A46.03, E09.02–E09.04, E09.06–E09.08 |
| T-E2E-DESIGN-PREVIEW | Designvorschau Desktop/Tablet/Smartphone ohne Änderung der veröffentlichten Seite | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A04.98, A05.36, A35.02, E05.11 |
| T-E2E-DESIGN-SUMMARY | Übersicht „Bleibt gleich / Ändert sich / wird wiederhergestellt“ vor Aktivierung korrekt | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A04.97 |
| T-E2E-DESIGN-RESET | Design zurücksetzen nach Sicherheitsabfrage; Inhalte unverändert, Backup unter Werkzeuge | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A04.99 |
| T-E2E-DESIGN-CUSTOM-PARTS | Im Site Editor angepasste Header/Footer bleiben pro Design erhalten und werden wiederhergestellt | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E09.05 |
| T-E2E-DRAFT-CONFLICT | Q1: Änderung im Site Editor während eines Wir-mittendrin-Entwurfs wird nicht überschrieben; Zusammenführung angeboten | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | Q1.01–Q1.03, Q1.05 |
| T-E2E-DRAFT-PUBLISH | Entwurfsebene: Autosave nach 2 s, Statusband, Veröffentlichen nur auf Klick, Revision/Backup entsteht | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A35.11, E05.05, E05.10 |
| T-E2E-CONCURRENCY | Q3: Zwei Browser-Kontexte bearbeiten dieselben Einstellungen/Inhalte; 409-Meldung, weiche Sperre, kein stilles Überschreiben | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (2 Kontexte) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A33.12, A34.01, Q3.01, Q3.03–Q3.06 |
| T-E2E-ADMIN-NAV | Admin-Shell: drei Aufgabenbereiche, alle Unterseiten erreichbar, keine Dubletten, Plugin-Bereiche integriert | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.01–A05.29, A30.17, A44.21, E02.01–E02.26, E02.28, Q4.05 |
| T-E2E-ADMIN-ROLES | Sichtbarkeit und Zugriff je Rolle (Administrator, Redakteur, Autor, Mitarbeiter) wie Capability-Matrix | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A34.02, A34.04–A34.19, E02.29 |
| T-E2E-ADMIN-SAVE | Speichern mit Rückmeldung, Warnung bei ungespeicherten Änderungen, Bestätigungsdialoge, verständliche Fehler | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.42–A05.45, A05.48, A35.05, A35.10, E05.02 |
| T-E2E-ADMIN-SEARCH | Suche in den Einstellungen springt zur richtigen Einstellung (inkl. Synonyme) | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.46 |
| T-E2E-ADMIN-RESET-SETTING | Zurücksetzen einzelner Einstellungen und Einstellungsbereiche auf Standard | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.47, A35.09 |
| T-E2E-ADMIN-CONTROLS | Bedienelemente: Farbfeld mit Kontrastampel, Schieberegler + Zahlenfeld, Auswahlkacheln, Schalter mit Klartext | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.37–A05.41 |
| T-E2E-MODE-SWITCH | Umschalten Einsteiger/Experte blendet Optionen ein/aus, ohne Werte zu löschen | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.51, A06.01, A06.12–A06.18, A06.20–A06.22, A44.25 |
| T-E2E-BEGINNER-EDITOR | Einsteigermodus im Editor: kuratierter Inserter, nur Paletten/Presets, max. 5–7 Optionen, Werte bleiben gerendert | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A06.03–A06.10, A10.55, Q5.03 |
| T-E2E-EXPERT-CSS | Individuelles CSS nur für edit_css; Speicherung über Global Styles | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A06.19 |
| T-E2E-WIZARD | Einrichtungsassistent: 9 Bildschirme mit allen 13 Punkten aus A07.03–15 (Freigabe 8), Fortschritt, Überspringen, Fortsetzen, Ergebnis gespeichert | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A04.36, A04.88, A07.01–A07.15, A07.17–A07.18, A37.20, A41.18, A43.04, A44.24, E05.08 |
| T-E2E-WIZARD-NO-OVERWRITE | Assistent mit vorhandenen Seiten/Menüs/Startseite: Rückfrage, nichts überschrieben, Seiten als Entwurf | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A07.10–A07.11, A07.19, E01.16 |
| T-E2E-QUICKSTART | Schnellstart-Abläufe führen in 2–4 Schritten zu einem Entwurf im Editor; Phase 4b: Startseite, Unterseite, Beitrag, Navigation; Phase 5a: Galerie; Projekt, Veranstaltung, Vorstand, Spende und Kontakt in Phase 6 | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b, 5, 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A07.20–A07.30, A44.23 |
| T-E2E-COCKPIT | Cockpit: Kacheln, Zähler, Listen, „Fehlt noch“, Systemhinweise, Schnellaktionen, abschaltbar, Hinweise ausblendbar | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A08.01–A08.23, A44.22, E02.27 |
| T-E2E-LIBRARY | Vorlagenbibliothek: Kategorien, Suche, Favoriten, Zuletzt verwendet, Meine Vorlagen, Detailvorschau, Einfügen, fehlendes Modul | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A03.39, A06.07, A06.09, A09.01–A09.02, E03.01–E03.14 |
| T-E2E-PAGE-STRUCTURE | Seitenaufbau: Liste, Vorschau, Zusammenfassung, Bearbeiten, Verschieben (Maus/Tastatur), Duplizieren, Ausblenden, Löschen, Als Vorlage, Hinzufügen; Undo/Revision | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A10.01–A10.02, A10.42–A10.45, E01.01–E01.14 |
| T-E2E-SECTION-SUPPORTS | Abschnittsoptionen: Hintergrund, Abstände, Breite, Ausrichtung, Rahmen/Ecken, Werte pro Gerät, Geräte-Sichtbarkeit, Animation | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A10.46–A10.54, A28.17 |
| T-E2E-INHERITANCE | Kennzeichen Global/Individuell, „Globale Einstellung verwenden“, Hinweis auf betroffene Elemente | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E04.01, E04.03–E04.15, E06.08, E09.07 |
| T-E2E-WHERE-VISIBLE | Wirkungsort-Hinweis „Sichtbar auf …“ und „Zeigen“ hebt die Stelle in der Vorschau hervor | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E05.04 |
| T-E2E-PATTERNS-INSERT | Jedes registrierte Pattern lässt sich einfügen, speichern und fehlerfrei rendern | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.29, A26.01–A26.02, A26.06–A26.10 |
| T-E2E-HERO | Hero-Eigenschaften (Höhe, Fokus Desktop/Smartphone, Overlay, Text, Buttons, Gerätewerte) wirken im Frontend | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A11.12–A11.27, A28.11, E06.06 |
| T-E2E-SLIDER-CREATE | Slider anlegen: Mediathek-Mehrfachauswahl, Sortierung (Maus/Buttons), Slide-Vorschau, Duplizieren/Ausblenden | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.01, A12.03, A12.15–A12.17, A44.31, E06.03–E06.05, E06.09 |
| T-E2E-SLIDER-CONFIG | Alle Slider-Einstellungen wirken im Frontend; Vererbung globaler Standards | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.18–A12.30, A12.32–A12.36, E06.06–E06.08 |
| T-E2E-SLIDER-QUERY | Slider-Quellen: manuell, Abfragen (Projekte, Beiträge, Termine, Personen, Partner), Übernahme bestehender Karten | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.02, A12.04–A12.14, A44.32, E06.03 |
| T-E2E-SLIDER-NOJS | Slider ohne JavaScript: Scroll-Snap-Liste, alle Inhalte erreichbar | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (JS deaktiviert) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.42 |
| T-E2E-SLIDER-KEYBOARD | Slider per Tastatur: Vor/Zurück, Indikatoren, Pause; Wischgesten emuliert | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.31 |
| T-E2E-BOX | Alle 18 Boxentypen einfügbar; Varianten und Konfiguration (Spalten, Höhe, Rahmen, Schatten, Hover …) wirksam | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A13.01–A13.19, A13.31–A13.45 |
| T-E2E-GALLERY | Galerievarianten und Medienfunktionen (Sortierung, Titel, Bildunterschrift, Urheber, Fokus, Seitenverhältnis) | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A14.02–A14.09, A14.14–A14.21, A44.33, A46.22 |
| T-E2E-LIGHTBOX | Lightbox: Öffnen, Vor/Zurück, Wischen (emuliert), Escape, Fokus-Rückgabe; ohne JS Link aufs Original | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.35, A14.13, A14.27 |
| T-E2E-GALLERY-FILTER | Galerie mit Kategorien/Filter: Filtern per Maus und Tastatur; ohne JS alle Bilder sichtbar | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A14.11–A14.12 |
| T-E2E-BEFORE-AFTER | Vorher-Nachher-Block: Range-Bedienung per Maus/Tastatur; ohne JS beide Bilder untereinander | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A14.10 |
| T-E2E-MEDIA-HINTS | Hinweise zu fehlenden Alternativtexten, Bildgröße und Format im Editor und Cockpit | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A08.12, A14.18, A14.25, A14.31–A14.32, A29.14, A29.23 |
| T-E2E-PRE-PUBLISH-CHECKS | Pre-Publish-Prüfungen: Alternativtexte, Überschriftenhierarchie, Kontrast, Linktexte, PDF-Hinweis | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A14.32, A29.09, A29.23–A29.27 |
| T-E2E-HEADER | Header-Funktionen (Logos, Logo-Größe mobil, Titel, Sticky, Infoleiste, Kontakt, Social, Suche, CTA, Breadcrumbs) | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.88, A15.01, A15.09–A15.21 |
| T-E2E-HEADER-STICKY | Kopfbereich beim Scrollen (Änderung K-1): Höhe, Logo, Mitte, kein Sprung, zurück nach oben in 4 Designs × 3 Breiten × mit/ohne Banner; Sprungmarken und Fokus nicht verdeckt; Adminleiste, mitlaufende Werkzeugleiste, „aus“; 200 %, Kontrast dunkel, reduzierte Bewegung; Einstellungen und Vorschau in der Verwaltung; axe | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A15.33–A15.36 |
| T-E2E-NAV-MOBILE | Mobile Navigation: Hamburger, Untermenüs, seitlich/vollflächig, Escape, Fokussteuerung, kein Überlauf | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A15.23–A15.32, A28.10 |
| T-E2E-NAV-SIMPLE-EDITOR | Vereinfachter Menü-Editor: Seiten hinzufügen, Reihenfolge, Untermenü auf Basis wp_navigation | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E02.14 |
| T-E2E-BREADCRUMBS | Brotkrumennavigation korrekt je Seitentyp inkl. strukturierter Daten | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A15.22, A31.11 |
| T-E2E-FOOTER | Footer-Elemente ein-/ausblendbar, Reihenfolge änderbar (auch per Buttons), Scroll-to-top | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A16.01, A16.09–A16.24 |
| T-E2E-GLOBAL-STYLES | Farben, Typografie und Layout-Einstellungen schreiben in Global Styles und wirken auf alle Komponenten | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.23, A06.08, A17.01–A17.13, A17.15–A17.24, A17.27–A17.37, A44.18 |
| T-E2E-ANIMATION | Animationen pro Element und global abschaltbar; mobil reduziert; Reduced Motion respektiert | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.47, A10.54, A17.37, A27.02–A27.10, A27.12 |
| T-E2E-RESPONSIVE-PREVIEW | Geräteumschalter Desktop/Tablet/Smartphone in Vorschau, Seitenaufbau und Bibliothek | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.36, A28.16 |
| T-E2E-ACCORDION-TABS | Akkordeon/FAQ und Registerkarten bedienbar, Zustand korrekt, ohne JS alle Inhalte sichtbar | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A26.03–A26.04 |
| T-E2E-PROJECT | Projekt anlegen mit allen Feldern; Darstellungen, Filter, automatische Übersicht, Detailseite, Fortschritt | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A18.03–A18.18, A18.23–A18.30, A18.32, A44.34 |
| T-E2E-POSTS | Beitragsfunktionen und -layouts (Karten, Liste, Magazin, Karussell, ähnliche Beiträge, Archiv, Suche, Filter) | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A19.03–A19.19 |
| T-E2E-EVENT | Veranstaltung anlegen inkl. Wiederholung; Listen-, Karten-, Kommend-/Vergangen-Ansichten, Detailseite, ICS-Download | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A20.02–A20.18, A20.20–A20.27, A20.29, A44.35 |
| T-E2E-EVENT-CALENDAR | Kalender-Monatsansicht: Navigation zwischen Monaten, Termine korrekt, tastaturbedienbar, ohne JS nutzbar | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A20.19 |
| T-E2E-PERSON | Personen anlegen, Gruppen, Reihenfolge, Darstellungen; Kontaktdaten nur bei Freigabe sichtbar | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A21.01–A21.10, A21.16–A21.20, A44.36 |
| T-E2E-PARTNER | Partner anlegen, Kategorien, Reihenfolge, Darstellungen, optionale Verlinkung | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A22.02–A22.13, A44.37 |
| T-E2E-DONATION | Spendenblock: Bankdaten, IBAN kopieren, Verwendungszweck, QR-Code, PayPal-/Plattform-Links, Hinweise | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A23.01–A23.13, A44.38 |
| T-E2E-MEMBERSHIP | Mitgliedschaftsblöcke, Beiträge/Arten, Downloads, Anfrageformular vs. Beitrittsantrag | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A24.01–A24.10, A44.39 |
| T-E2E-FORM-BUILDER | Formular im Editor aus Feldblöcken aufbauen: Reihenfolge, Pflicht, Beschriftung, Platzhalter, Hilfetexte | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.07–A25.22, A25.27, A25.31 |
| T-E2E-FORM-SUBMIT | Formular absenden: Bestätigung, Bestätigungs-E-Mail, Empfänger, Testversand (Mailpit) | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) + Mailpit | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.34, A25.01–A25.06, A25.28–A25.30, A25.32, A25.36, A30.08, A44.40 |
| T-E2E-FORM-CACHE | Testmatrix Seiten-Cache (aus, WP Super Cache, Header-Cache) × JS an/aus × Token gültig/abgelaufen/Spam/Rate-Limit | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) + Mailpit | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.25, A32.12, E07.13 |
| T-E2E-DOWNLOADS | Downloadliste/-karten mit Titel, Beschreibung, Format, Größe, Datum, Button | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A26.05, A26.11–A26.16 |
| T-E2E-PRIVACY-EMBED | Zwei-Klick-Einbettung: vor Klick 0 Requests zum Dienst; Consent-Plugin-Delegation | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (Request-Interception) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A10.37, A11.11, A30.12–A30.14 |
| T-E2E-SEO | Titel, Canonical, Meta-Description, OG ohne SEO-Plugin; keine Dubletten mit SEO-Plugin | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A31.01, A31.04–A31.09, A31.12–A31.13, A31.16 |
| T-E2E-PLUGIN-COMPAT | Getestete Integrationen (Yoast, Rank Math, WP Super Cache, LiteSpeed Cache, WP Mail SMTP, Complianz, Real Cookie Banner, Polylang, UpdraftPlus) ohne Konflikte | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (Plugin-Matrix) | 8 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.36, A30.15, A31.15, A41.11, A42.01–A42.02, A42.04–A42.07, A44.50 |
| T-E2E-CHILD-THEME | Child-Theme überschreibt Templates/Styles fehlerfrei | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 8 | automatisiert – bestanden (CI-Lauf 46668063631) | A41.14 |
| T-E2E-REVISIONS | Frühere Inhaltsversion und Gestaltungsversion wiederherstellen; Undo im Editor | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A35.06–A35.08, E05.06, Q5.06 |
| T-E2E-LOCKING | Gesperrte Abschnitte (contentOnly/Locking): Redakteur ändert Text/Bild, aber keine Struktur | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A06.10, A34.20–A34.21 |
| T-E2E-PUBLISH-GUARD | Keine Aktion veröffentlicht oder löscht ohne ausdrückliche Bestätigung | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46718616302) | A35.11–A35.12 |
| T-E2E-PREVIEW-UNPUBLISHED | Vorschau unveröffentlichter Inhalte aus Editor, Seitenaufbau und Cockpit | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A35.03 |
| T-E2E-IMPORT-EXPORT | Export/Import Einstellungen, Designs, Patterns mit Diff-Vorschau; nichts ungefragt überschrieben | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A36.01–A36.07, A36.11, A44.44 |
| T-E2E-DEMO-IMPORT | Demo-Import je Design vollständig, optional, Inhalte als Beispiel gekennzeichnet | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A36.08, A37.01, A37.03–A37.16, A37.20, A44.41 |
| T-E2E-DEMO-REMOVE | Q2: Demo entfernen mit Vorschau; veränderte/verwendete Objekte bleiben; Papierkorb; Medien nach Bestätigung | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A37.21, Q2.02, Q2.04–Q2.06 |
| T-E2E-UPDATE | Update von N-1/N-2 per nativer Update-Oberfläche: Hinweise, Änderungen, Migration, Daten erhalten | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 9 | geplant | A41.04, A45.15, A46.34, E08.04–E08.05, E08.08, E08.10 |
| T-E2E-UPDATE-NEGATIVE | Manipuliertes ZIP, falsche Signatur, inkompatible Kombination, abgebrochene Migration werden sicher abgefangen | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 9 | geplant | E08.02, E08.07, E08.09 |
| T-E2E-HELP | Kontexthilfe, Schritt-für-Schritt-Anleitungen, Handbuchlinks, Suche in der Hilfe, Einführungshinweise | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.34, A29.26, A39.07–A39.12, A39.14, A44.26 |
| T-E2E-EMPTY-STATES | Alle leeren Zustände zeigen Erklärung und genau eine nächste Aktion | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | E05.07 |
| T-E2E-TOOLBAR-VARIANTS | Vier Darstellungsvarianten in 4 Designs, mobile Variante automatisch, Positionen, Scrollverhalten, Beschriftungen | automatisiert | Playwright (Chromium, Firefox, WebKit) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W01.01–W01.02, W01.08, W01.12, W02.01–W02.04, W02.06, W12.01, W12.10 |
| T-E2E-TOOLBAR-KEYBOARD | Werkzeugleiste vollständig per Tastatur: Reihenfolge, Escape, Fokus beim Öffnen und Schließen, sichtbarer Fokus | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W01.09, W01.11, W12.07, W12.09 |
| T-E2E-TOOLBAR-FONTSIZE | Schriftgrößen 100–200 %: Vergrößern, Verkleinern, Zurücksetzen; kein Überlauf, keine Überlappung; Browser-Zoom nicht gesperrt | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W04.01–W04.06, W10.05, W12.03 |
| T-E2E-TOOLBAR-CONTRAST | Kontrastmodi (hell, dunkel, optional gelb): Kontraste gemessen, Medien unverändert, Bausteine bedienbar; prefers-contrast und forced-colors emuliert | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W05.01–W05.06, W05.08–W05.18, W12.04 |
| T-E2E-TOOLBAR-READING | Zeilen-, Buchstaben- und Wortabstände, Linkhervorhebung, Animationen und Slideshows aus, Leseführung, Kombinationen | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W06.01–W06.11, W12.05 |
| T-E2E-TOOLBAR-SPEECH | Vorlesen mit nachgebildeter Web Speech API: Start, Pause, Fortsetzen, Stopp, Absätze, Tempo, Stimmen, Hinweis ohne lokale Stimme, Ende beim Seitenwechsel, keine automatische Wiedergabe; Schnellfunktion der Leiste ohne Bedienfeld, synchron mit „Alle Hilfen“, konstante Breite, Hinweise in der Leiste (Änderung W-1) | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W03.01–W03.11, W03.13, W03.15–W03.16, W03.19, W03.21–W03.24, W12.11 |
| T-E2E-TOOLBAR-PERSIST | Speichern nur auf Wunsch, Wiederherstellen ohne Aufblitzen, gesperrter Speicher, „Alle Einstellungen zurücksetzen“ | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W08.01–W08.08, W08.11–W08.12, W12.12–W12.13 |
| T-E2E-TOOLBAR-NOJS | Ohne JavaScript: keine nutzlosen Bedienelemente, Seite vollständig nutzbar | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W12.18 |
| T-E2E-TOOLBAR-LANGUAGE | Einfache und Leichte Sprache: Zuordnung im Editor, Schalter nur bei vorhandener Fassung, Rückkehr zur Ausgangsfassung, Vorlagen | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46718616302) | W07.01–W07.03, W07.05–W07.08 |
| T-E2E-TOOLBAR-ADMIN | Einstellungsbereich: alle Einstellungen, Einsteiger/Experte, Hilfetexte, Kontrastwarnung, Live-Vorschau in drei Breiten | automatisiert | Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W02.07–W02.08, W09.01–W09.19, W11.05, W11.08 |

### 4.3 Automatisierte Barrierefreiheitstests (T-A11Y-\*) – 18 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-A11Y-TEMPLATES | axe auf allen Templates × 4 Designs × 4 Breiten: 0 Verstöße „serious“/„critical“ | automatisiert | @axe-core/playwright | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.90, A29.01–A29.03, A29.09, A29.14, A29.22, A43.10, A44.47, A47.22 |
| T-A11Y-PATTERNS | axe auf allen Patterns (eingefügt in Testseite) × 4 Designs | automatisiert | @axe-core/playwright | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A09.03–A09.29, A09.32–A09.37, A10.04–A10.41, A11.02–A11.11, A29.02 |
| T-A11Y-ADMIN | axe auf allen Admin-App-Bildschirmen | automatisiert | @axe-core/playwright | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A29.02, Q4.03–Q4.04 |
| T-A11Y-KEYBOARD | Tastatur-Abläufe aller interaktiven Komponenten (E2E): erreichbar, bedienbar, keine Fallen | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (Tastatur) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.17, A12.31, A14.10, A14.12, A15.28, A16.24, A18.28, A20.19, A23.06, A26.17, A29.04, E01.08, E06.09 |
| T-A11Y-FOCUS | Sichtbarer Fokus ≥ 2 px, Kontrast ≥ 3 : 1, nicht durch Sticky Header verdeckt | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) + Screenshot-Prüfung | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.39, A15.14, A29.05 |
| T-A11Y-SLIDER | Slider nach ARIA APG: Pause, Beschriftungen, keine Auto-Rotation bei Fokus/Hover | automatisiert | @axe-core/playwright + Playwright | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.01, A12.27–A12.29, A12.38, A12.41, A29.17 |
| T-A11Y-LIGHTBOX | Lightbox als dialog: Fokusfalle, Escape, Fokus-Rückgabe, Beschriftung | automatisiert | @axe-core/playwright + Playwright | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A14.13, A14.26, A14.28–A14.29, A29.19 |
| T-A11Y-DIALOG | Alle Dialoge (Bestätigungen, Modals): Fokus, Escape, Beschriftung, Rückgabe | automatisiert | @axe-core/playwright + Playwright | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.45, A29.16, A35.05, E01.11 |
| T-A11Y-NAV | Navigation: benannte Landmarks, Untermenüs, mobiles Menü mit Escape/Fokussteuerung | automatisiert | @axe-core/playwright + Playwright | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A15.21, A15.23–A15.31, A29.15 |
| T-A11Y-FORMS | Formulare: Labels, Pflichtkennzeichnung, Fehlermeldungen mit Bezug, mobile Eingabetypen | automatisiert | @axe-core/playwright + Playwright | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.07–A25.16, A25.20, A25.31, A25.35, A28.14, A29.12–A29.13 |
| T-A11Y-ACCORDION-TABS | Akkordeon (details) und Tabs (Pfeiltasten) zugänglich | automatisiert | @axe-core/playwright + Playwright | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A10.32–A10.34, A26.02–A26.04, A26.17, A29.18 |
| T-A11Y-REDUCED-MOTION | Bei prefers-reduced-motion keine Bewegungsanimation, kein Autoplay | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (emulierte Medienabfrage) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.25, A12.40, A13.45, A27.11, A27.13, A29.20 |
| T-A11Y-ZOOM | 400 % Zoom / 320 px Breite ohne horizontales Scrollen; Textabstände (WCAG 1.4.12) | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) + Screenshot-Prüfung | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A29.21 |
| T-A11Y-CONTRAST | Kontraste auf gerenderten Seiten inkl. Text auf Bildern/Overlays ≥ AA | automatisiert | @axe-core/playwright + Kontrast-Validator | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.35, A04.42, A11.03, A13.05, A13.28, A15.07, A29.10 |
| T-A11Y-TARGET-SIZE | Zielgrößen ≥ 24×24 px (WCAG 2.5.8), Navigation/Buttons mobil 44×44 px | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (Messskript) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A15.24, A28.07 |
| T-A11Y-HEADINGS | Skip-Link als erstes Element, eine H1, korrekte Überschriftenhierarchie, Landmarks | automatisiert | @axe-core/playwright + Playwright | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A29.03, A29.06–A29.08, A31.02–A31.03 |
| T-A11Y-TOOLBAR | axe mit Werkzeugleiste in 4 Designs × Varianten × Kontrastmodi × Schriftstufen; Namen, Rollen, Zustände; Seite ohne Leiste unverändert | automatisiert | @axe-core/playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W01.10, W01.12–W01.13, W01.16, W05.02–W05.04, W05.08–W05.17, W06.09, W12.02, W12.19 |

### 4.4 Visuelle Regressionstests (T-VIS-\*) – 22 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-VIS-DESIGNS | Visuelle Baseline: Demoseiten × 4 Designs × 4 Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.19, A04.01–A04.18, A04.20–A04.29, A04.37–A04.60, A06.05, A17.15, A28.01, A28.18, A43.11, A44.15, E09.01, Q6.07 |
| T-VIS-PATTERNS | Jedes Pattern in 4 Designs (Desktop/Smartphone) | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.22, A03.25–A03.26, A04.19, A04.93, A09.02, A10.04–A10.41, A10.56, A23.01, A24.01, A26.01–A26.02, A26.06–A26.10, A44.14, A44.27, A46.05, E03.02, E03.11, Q6.06 |
| T-VIS-HEADER-FOOTER | Alle Header-/Footer-Varianten × 4 Designs × 4 Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.21, A15.01–A15.08, A16.01–A16.08, A44.16–A44.17 |
| T-VIS-HERO | 10 Hero-Layouts × 4 Designs × 4 Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A11.01–A11.11, A11.26, A44.29 |
| T-VIS-BOX | 18 Boxentypen × Darstellungsvarianten × 4 Designs | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.24, A13.01–A13.30, A44.30, A46.15 |
| T-VIS-CARDS-EXTREME | Kartenraster mit extremen Textlängen: gleiche Ausrichtung, keine abgeschnittenen Pflichtinhalte | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A13.33, A13.46, E06.10 |
| T-VIS-GALLERY | Alle Galerievarianten × 4 Designs × 4 Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A14.01–A14.11, A28.12 |
| T-VIS-SLIDER | Alle Slideshow-Typen × 4 Designs × 4 Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.03–A12.14, A12.36 |
| T-VIS-STARTPAGES | 6 Startseitenlayouts × 4 Designs × 4 Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A09.31–A09.38 |
| T-VIS-PAGE-TEMPLATES | 27 Seitenvorlagen × 4 Designs × 4 Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.20, A04.19, A09.03–A09.29, A29.28, A44.28, A46.04 |
| T-VIS-ARCHIVES | Übersichten (Projekte, Beiträge, Termine, Personen, Partner) × 4 Designs | automatisiert | Playwright-Screenshots (visuelle Regression) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A18.23–A18.29, A19.02, A19.15–A19.17, A20.19–A20.26, A21.16–A21.20, A22.09–A22.13 |
| T-VIS-LOGOS | Logoraster/-karussell mit unterschiedlichen Logo-Seitenverhältnissen harmonisch | automatisiert | Playwright-Screenshots (visuelle Regression) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.12, A22.14 |
| T-VIS-RESPONSIVE | Viewports 320–1440 px: keine horizontalen Überläufe, keine abgeschnittenen Inhalte (inkl. Überlauf-Messung) | automatisiert | Playwright-Screenshots (visuelle Regression) + Überlauf-Skript | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.27, A04.18, A13.32, A15.31, A17.24, A28.01–A28.15, A44.20, A44.49, A46.17 |
| T-VIS-RTL | RTL-Darstellung (Testsprache) ohne Layoutbruch | automatisiert | Playwright-Screenshots (visuelle Regression) | 8 | automatisiert – bestanden (CI-Lauf 46668063631) | A41.12 |
| T-VIS-TRAD-COMPARE | Design 4 ↔ Referenz-Screenshots: Screenshot-Paare + Overlay je Seitentyp und Breakpoint | automatisiert | Playwright-Screenshots (visuelle Regression) (Vergleich mit 1b-Screenshots) | 7 | automatisiert – bestanden (CI-Lauf 46718616302) | A01.03, A04.61, A04.83, A44.42, A46.38, A47.22 |
| T-VIS-SITE-GEMEINSCHAFT | Q6: Vollständige Demowebsite Design 1, alle Seitentypen, Ganzseiten-Screenshots 1440/1024/768/390 | automatisiert | Playwright-Screenshots (visuelle Regression) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A01.05, A37.01, A46.02, A46.09–A46.17, A47.21, Q6.01–Q6.04 |
| T-VIS-SITE-LEBENSFREUDE | Q6: Vollständige Demowebsite Design 2, alle Seitentypen, Ganzseiten-Screenshots 1440/1024/768/390 | automatisiert | Playwright-Screenshots (visuelle Regression) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A01.05, A37.01, A46.02, A46.09–A46.17, A47.21, Q6.01–Q6.04 |
| T-VIS-SITE-KLARHEIT | Q6: Vollständige Demowebsite Design 3, alle Seitentypen, Ganzseiten-Screenshots 1440/1024/768/390 | automatisiert | Playwright-Screenshots (visuelle Regression) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A01.05, A37.01, A46.02, A46.09–A46.17, A47.21, Q6.01–Q6.04 |
| T-VIS-SITE-TRADITION | Q6: Vollständige Demowebsite Design 4, alle Seitentypen, Ganzseiten-Screenshots 1440/1024/768/390 | automatisiert | Playwright-Screenshots (visuelle Regression) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A01.05, A37.01, A37.17, A46.02, A46.09–A46.17, A47.21, Q6.01–Q6.04 |
| T-VIS-ADMIN | Q4: Admin-App (Cockpit, Designs, Einstellungsseiten, Dialoge, Zustände) visuell gegen freigegebene Entwürfe | automatisiert | Playwright-Screenshots (visuelle Regression) | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A05.30, A05.32, A35.13, E05.01–E05.02, E05.12, Q4.01–Q4.03 |
| T-VIS-HEADER-STICKY | Kopfbereich beim Scrollen in 4 Designs × 1440/1024/390 px (oberer Bildschirmrand nach dem Scrollen) | automatisiert | Playwright-Screenshots (visuelle Regression) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A15.33 |
| T-VIS-TOOLBAR | Werkzeugleiste und Beispielseiten (Formulare, Menüs, Slideshows, Galerien) in 4 Designs × Varianten × Modi × Stufen × Breiten | automatisiert | Playwright-Screenshots (visuelle Regression) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W01.02–W01.03, W01.08, W01.11, W02.01–W02.04, W02.06, W04.05, W05.02–W05.04, W05.07–W05.17, W06.11, W12.02, W12.06, W12.15 |

### 4.5 Performance-Tests (T-PERF-\*) – 10 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-PERF-LIGHTHOUSE | Lighthouse mobil: LCP < 2,5 s, CLS < 0,1, Performance ≥ 90; Demoseiten × 4 Designs | automatisiert | Lighthouse CI (wp-env, feste Demoinhalte) | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.90, A27.08, A27.12, A32.01, A32.09, A32.16–A32.17, A44.48, A46.35 |
| T-PERF-BUDGET-ASSETS | Theme-CSS < 35 kB (gzip), JS < 30 kB ohne interaktive Blöcke, keine Drittbibliotheken | automatisiert | Lighthouse CI (wp-env, feste Demoinhalte) (Budgets) + Bundle-Analyse | 3 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.43, A32.01, A32.04, A32.15 |
| T-PERF-CONDITIONAL-ASSETS | Block-CSS/JS nur auf Seiten mit dem Block; Design-CSS nur für aktives Design | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) (Asset-Inventar) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A12.01, A12.44, A32.02–A32.03, A32.18 |
| T-PERF-HERO-IMAGE | Hero-Bild mit fetchpriority=high, ohne Lazy Loading, korrekten sizes | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A04.38, A11.02, A32.08 |
| T-PERF-IMAGES | Responsive srcset/sizes, Lazy Loading unterhalb des Falzes, WebP/AVIF je Server | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) + Lighthouse CI (wp-env, feste Demoinhalte) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A14.22–A14.25, A28.05, A32.06–A32.07 |
| T-PERF-FONTS | Max. 2 Schriftfamilien/4 Dateien, woff2, Subset, font-display: swap, Preload | automatisiert | Lighthouse CI (wp-env, feste Demoinhalte) + Playwright | 3 | automatisiert – bestanden (CI-Lauf 46718616302) | A32.14, A44.18 |
| T-PERF-QUERIES | Datenbankabfragen je Seite (Anzahl, Dauer) im Budget; no_found_rows, Cache-Priming | automatisiert | PHPUnit (Query-Zählung) / Query Monitor | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A19.10, A32.10–A32.11 |
| T-PERF-CACHE | Seiten-Cache (WP Super Cache, LiteSpeed) ohne Funktionsverlust; Formulare funktionsfähig | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) | 8 | geplant | A32.12 |
| T-PERF-TOOLBAR | Bedarfsabhängiges Laden: Grundlast der Leiste im Budget, Vorlesen und Leseführung erst bei Nutzung; LCP und CLS unverändert | automatisiert | Lighthouse CI, Playwright | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W01.14–W01.15, W12.16 |

### 4.6 Sicherheitstests (T-SEC-\*) – 18 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-SEC-STATIC | Statische Sicherheitsanalyse: PHPCS-Security-Sniffs, PHPStan (Level 6+, phpstan-wordpress) | automatisiert | PHPCS + PHPStan | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.01, A33.03, A43.09 |
| T-SEC-DEPS | Abhängigkeiten ohne bekannte Schwachstellen | automatisiert | composer audit + npm audit | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A43.09, A46.29 |
| T-SEC-REST-PERMISSIONS | Jede Wir-mittendrin-REST-Route hat permission_callback ≠ __return_true (außer Positivliste) und args-Schema | automatisiert | PHPUnit + WP-Testsuite (wp-env) (Routen-Inventar) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A03.10, A33.07, A41.15, E07.09, E07.14 |
| T-SEC-SUBMISSIONS-PRIVATE | Negativtests Einsendungen: REST inkl. ?rest_route, _embed, _fields, Suche, ?p=, post_type, Feeds, Sitemap, Export, Privacy-Exporter, Admin-AJAX | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Playwright | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A31.09, A33.13, E07.08–E07.12 |
| T-SEC-PERSON-DATA | Personen-E-Mail/-Telefon ohne Freigabe weder im HTML noch in REST/_embed | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Playwright | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A13.12, A21.07–A21.08, A21.21, A33.13 |
| T-SEC-PREVIEW | Anonyme Anfrage mit Vorschauparametern liefert veröffentlichte Seite; Vorschau nicht gecacht, noindex | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright (wp-env) + Cache-Plugin | 4b | automatisiert – bestanden (CI-Lauf 46668063631) | A04.98, A35.02, E05.11, E09.11–E09.12 |
| T-SEC-NONCE-CSRF | Alle schreibenden Aktionen mit Nonce/Token; Aktionen ohne gültiges Token abgelehnt; keine Aktionen per GET | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Playwright | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.25, A33.05 |
| T-SEC-XSS | XSS-Payloads in allen Eingabefeldern/Attributen werden neutralisiert | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Playwright (Payload-Liste) | 5 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.04, A33.10 |
| T-SEC-SQLI | Alle Datenbankzugriffe über $wpdb->prepare(); SQLi-Payloads wirkungslos | automatisiert | PHPUnit + WP-Testsuite (wp-env) + PHPCS-Sniff | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.11 |
| T-SEC-IMPORT | Präparierte Importdateien (PHP/JS, serialisierte Objekte, ungültiges Markup) werden abgelehnt/bereinigt | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.15, A36.01, A36.12 |
| T-SEC-UPLOAD | Nur erlaubte Dateitypen (wp_check_filetype_and_ext); keine Uploads in öffentlichen Formularen 1.0 | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.08–A33.09, E10.09 |
| T-SEC-CAPS | Serverseitige Capability-Prüfung je Rolle für Admin-Seiten, REST, AJAX (direkte Aufrufe ohne Recht abgelehnt) | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Playwright | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A06.19, A33.06, A33.12, A34.02, A34.04–A34.19, E02.29, E07.12, E07.14 |
| T-SEC-SECRETS | Keine Zugangsdaten/Geheimnisse im Repository und in Paketen | automatisiert | Secret-Scan in CI (z. B. gitleaks) | 2 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.14, A45.11 |
| T-SEC-FORMS | Missbrauch öffentlicher Formulare (Spam, Flut, Header-Injection, Token-Wiederverwendung) abgewehrt | automatisiert | PHPUnit + WP-Testsuite (wp-env) + Playwright | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A25.24 |
| T-SEC-DEFAULTS | Sichere Standardkonfiguration: Speicherung aus, Einbettungen zwei-klick, Kontaktdaten nicht veröffentlicht | automatisiert | PHPUnit + WP-Testsuite (wp-env) | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A33.16 |
| T-SEC-PAYMENT | Keine Verarbeitung von Zahlungs-/Kreditkartendaten (Code-Suche nach Zahlungsfeldern, Review) | automatisiert | Prüfskript + Code-Review | 6 | automatisiert – bestanden (CI-Lauf 46668063631) | A23.16 |
| T-SEC-TOOLBAR-PRIVACY | Keine Anfragen an fremde Hosts oder den Server durch die Leiste, kein Cookie, lokaler Speicher nur nach Zustimmung, keine Online-Stimmen ohne Rückfrage | automatisiert | Playwright (Request-Interception) | 7 | automatisiert – bestanden (CI-Lauf 46668063631) | W01.05, W01.07, W03.18, W08.09, W12.17 |

### 4.7 Manuelle Prüfungen und Reviews (T-MAN-\*) – 33 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-MAN-BROWSER | Aktuelle Chrome, Firefox, Edge, Safari (macOS): Kernabläufe und Demoseiten | manuell | Checkliste docs/tests/manuell.md (echte Browser) | 8 | geplant | A43.12, A44.50 |
| T-MAN-MOBILE-DEVICES | Echte Android- und iOS-Geräte: Touch, Wischgesten, mobile Navigation, Formulare | manuell | Checkliste docs/tests/manuell.md (echte Geräte) | 8 | geplant | A12.30, A14.27, A28.15, A43.13, A43.16, A44.49, A46.16, E11.13 |
| T-MAN-VIEWPORTS | Desktop, Tablet, Smartphone: Sichtprüfung aller Seitentypen | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A28.01, A28.18, A43.14–A43.16 |
| T-MAN-KEYBOARD | Vollständige Tastaturbedienung Frontend und Admin (manuelle Stichprobe) | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A29.04, A43.17 |
| T-MAN-SCREENREADER | Screenreader-Stichproben: NVDA/Firefox, VoiceOver/Safari (macOS, iOS), TalkBack | manuell | Checkliste docs/tests/manuell.md (Hilfstechnik) | 8 | geplant | A12.38, A29.11, A43.18, A44.47, E11.13 |
| T-MAN-EXTREME-CONTENT | Extremdaten: Textlängen, Bildformate, fehlende Bilder/Inhalte, lange Menüs, viele Projekte/Beiträge | manuell | Checkliste docs/tests/manuell.md + Testdatengenerator | 8 | geplant | A04.60, A43.19–A43.25 |
| T-MAN-DESIGN-SWITCH | Designwechsel mit realistisch angepasster Seite (manuelle Gegenprobe zu T-E2E-DESIGN-SWITCH) | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A04.95, A43.26, A46.03 |
| T-MAN-IMPORT-EXPORT | Import/Export zwischen zwei Installationen | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A43.27 |
| T-MAN-UPDATE | Update einer realistischen Installation von älterer Version | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A43.28, E08.08 |
| T-MAN-PLUGIN-DEACTIVATE | Deaktivierung des Begleitplugins auf realistischer Installation | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A43.29 |
| T-MAN-THEME-SWITCH | Wechsel zu einem anderen WordPress-Theme und zurück auf realistischer Installation | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A03.37, A43.30, A46.07 |
| T-MAN-BACKUP-RESTORE | Backup und Restore inkl. Schlüsselbund auf neuem Server mit Wiederherstellungsschlüssel | manuell | Checkliste docs/tests/manuell.md + UpdraftPlus | 6 | geplant | E07.06 |
| T-MAN-DESIGN-REVIEW | Q6-Bewertungsbogen je Design (Gesamteindruck, Konsistenz, Typografie, Farben, Abstände, Bilder, Mobile) | manuell | Bewertungsbogen (docs/tests/) | 3 | geplant | A01.01, A01.04–A01.05, A04.02–A04.18, A04.20–A04.29, A04.37–A04.60, A10.56, A14.01, A27.01, A37.02, A46.09–A46.17, A47.19, E09.01, Q6.01–Q6.07 |
| T-MAN-TRAD-REVIEW | Seite-für-Seite-Vergleich Design 4 ↔ Referenz mit Abweichungsliste und Begründungen | manuell | Vergleichsprotokoll (docs/designs/tradition.md) | 7 | geplant | A04.61, A04.83, A04.89, A04.91, A04.93, A37.17, A46.38–A46.39 |
| T-MAN-SEC-AUDIT | Security-Audit vor 1.0: alle Eingabepfade nach OWASP- und WP-Checkliste, Bericht mit Behebungen | manuell | Audit-Checkliste (docs/sicherheit/audit-1.0.md) | 8 | geplant | A33.01, A33.17–A33.18, A44.46, A46.29 |
| T-MAN-UX-REVIEW | UX-Review je Bildschirm mit Einsteiger-Checkliste (Q5), Aktionslogik, progressive Offenlegung | manuell | UX-Checkliste (docs/ux/) | 4a | geplant | A01.07, A01.09–A01.10, A05.30, A05.32, A05.35, A05.37–A05.41, A05.51, A06.03–A06.11, A08.23, A10.02, A25.17, A27.13, A35.13, A47.14, E05.01, E05.08, E05.12–E05.14, E11.01, Q4.06, Q5.01–Q5.07 |
| T-MAN-TEXT-REVIEW | Textreview: Du-Form, verständlich, Fachbegriffe erklärt, Fehlermeldungen hilfreich | manuell | Text-Checkliste | 4b | geplant | A05.31, A05.48–A05.50, A07.16, A23.14, A35.04, A39.13, A39.15–A39.16, A46.08, E05.03, E08.04, E10.05, Q5.05 |
| T-MAN-HELP-REVIEW | Hilfetexte je Einstellungsseite beantworten die 5 Fragen aus Abschnitt 39 | manuell | Hilfe-Checkliste | 4b | geplant | A39.01–A39.06, A46.06 |
| T-MAN-DOC-REVIEW | Handbücher vollständig, aktuell, mit Screenshots; keine ungeprüften Konformitätsaussagen | manuell | Doku-Checkliste | 9 | geplant | A29.30, A36.13, A40.01–A40.47, A42.12, A44.52–A44.54, A46.32, E07.07, E08.11 |
| T-MAN-LEGAL-PLACEHOLDER | Rechtstextvorlagen/Datenschutzhinweise als Platzhalter gekennzeichnet, ohne Rechtsversprechen | manuell | Text-Checkliste | 5 | geplant | A09.24–A09.25, A09.30, A30.17 |
| T-MAN-LICENSE-REVIEW | Lizenzprüfung aller Abhängigkeiten, Schriften, Icons, Medien; Lizenzmodell vor Release festgelegt | manuell | Lizenzregister-Review | 9 | geplant | A04.87, A45.13, E10.08 |
| T-MAN-DEMO-REVIEW | Demoinhalte: nur rechtmäßige Medien, Platzhalter und Beispieldaten eindeutig gekennzeichnet | manuell | Demo-Checkliste | 7 | geplant | A04.89, A37.18–A37.19 |
| T-MAN-MIGRATION | Migration auf Staging: URL-Mapping/301 geprüft, Inhalte vollständig, Live-Seite unverändert | manuell | Migrationsprotokoll (docs/migration/) | 7 | geplant | A38.01, A38.13–A38.16, A44.43 |
| T-MAN-PLUGIN-COMPAT | Grundsätzlich mögliche Integrationen (WPML, Borlabs, GiveWP, The Events Calendar, WooCommerce u. a.) stichprobenartig | manuell | Checkliste docs/tests/manuell.md | 8 | geplant | A20.30, A23.17, A42.03, A42.08–A42.11 |
| T-MAN-CODE-REVIEW | Architektur-/Code-Review: Core-first, keine Parallelentwicklung, Modulgrenzen, keine Provisorien | manuell | Review-Checkliste (Pull Requests) | 2 | geplant | A01.01, A02.24, A03.02–A03.03, A03.05–A03.09, A03.11, A03.13, A03.16, A03.40, A04.84, A04.92, A10.03, A14.30, A19.01, A24.12, A28.02, A29.22, A29.29, A30.01, A30.03, A30.09, A30.16, A31.17, A32.05, A36.14, A38.17, A41.01–A41.02, A41.07, A42.13–A42.14, A46.32–A46.33, A47.15, A47.17, E01.14, Q4.04 |
| T-MAN-PROCESS-REVIEW | Prozess-Review: Commits, ADRs, Backlog-Pflege, Änderungsprotokoll, Rangfolge der Grundsätze | manuell | Review-Checkliste je Phasenbericht | 2 | geplant | A01.09, A29.01, A39.01, A40.47, A45.01–A45.03, A47.01–A47.12, A47.16, E06.01–E06.02, E06.11, E12.10, E12.35 |
| T-MAN-RELEASE | Release-Checkliste: SemVer, Changelog, Release-Notes, signiertes Manifest, Installationstest | manuell | Release-Checkliste (docs/entwickler/release.md) | 9 | geplant | A44.56–A44.57, A45.04–A45.06 |
| T-MAN-PHASE-REPORT | Phasenbericht vollständig (9 Abschnitte) mit ehrlicher Teststatus-Kennzeichnung; Freigabe durch Auftraggeber | manuell | Vorlage docs/berichte/vorlage-phasenbericht.md | 2 | geplant | A43.44, A44.12, A44.45, A44.51, A44.59, A46.01, A46.36–A46.37, E01.15, E11.11–E11.13 |
| T-MAN-TOOLBAR-CONCEPT | Technisches Konzept, ADR und klickbare Entwürfe der Werkzeugleiste und des Einstellungsbereichs durch den Auftraggeber freigegeben | manuell | Review | 7 | geplant | W03.17, W11.02, W13.04, W13.12–W13.13 |
| T-MAN-TOOLBAR-SCREENREADER | Werkzeugleiste mit NVDA, VoiceOver und TalkBack: Ansage, Zustände, Bedienung (Protokoll) | manuell | Screenreader-Protokoll | 8 | geplant | W01.10, W01.13, W12.01, W12.08, W12.19 |
| T-MAN-TOOLBAR-ZOOM | Browser-Zoom bis 400 % und Reflow bei 320 CSS-px mit aktiver Leiste in echten Browsern (Protokoll) | manuell | Prüfprotokoll | 8 | geplant | W04.06, W12.14 |
| T-MAN-TOOLBAR-BROWSERS | Echte Browser und Geräte (Chrome, Firefox, Safari, Edge; Android, iOS): Leiste und verfügbare lokale Stimmen (Protokoll) | manuell | Prüfprotokoll | 8 | geplant | W03.18, W12.10–W12.11 |

### 4.8 Nutzertests mit unerfahrenen Anwendern (T-USER-\*) – 23 Tests

| Test-ID | Kurzbeschreibung | Art | Werkzeug | Phase | Status | Anforderungen |
|---|---|---|---|---|---|---|
| T-USER-01 | Nutzertest-Szenario 1: Webseite erstmals einrichten | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A01.06–A01.08, A05.01, A05.03, A07.16, A07.30, A43.31, A43.43, A46.18, A47.14, A47.20, Q5.08 |
| T-USER-02 | Nutzertest-Szenario 2: Logo ändern | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A07.05, A15.09, A43.32, A43.43 |
| T-USER-03 | Nutzertest-Szenario 3: Farben verändern | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A17.01, A43.33, A43.43, A46.27 |
| T-USER-04 | Nutzertest-Szenario 4: Förderprojekt erstellen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | A07.22, A18.32, A43.34, A43.43, A46.23 |
| T-USER-05 | Nutzertest-Szenario 5: Slideshow erstellen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | A43.35, A43.43, A46.21 |
| T-USER-06 | Nutzertest-Szenario 6: Beitrag veröffentlichen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A01.08, A07.23, A19.19, A43.36, A43.43, A46.24 |
| T-USER-07 | Nutzertest-Szenario 7: Neue Box hinzufügen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | A13.01, A13.03, A43.37, A43.43, A46.26 |
| T-USER-08 | Nutzertest-Szenario 8: Navigation verändern | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A07.29, A43.38, A43.43 |
| T-USER-09 | Nutzertest-Szenario 9: Veranstaltung erstellen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | A07.25, A43.39, A43.43, A46.25 |
| T-USER-10 | Nutzertest-Szenario 10: Zwischen den vier Designs wechseln | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A01.06, A04.94, A43.40, A43.43, A46.19, A46.27 |
| T-USER-11 | Nutzertest-Szenario 11: Versehentlich geänderte Inhalte wiederherstellen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A01.08, A06.11, A35.01, A35.07, A43.41, A43.43, A46.28, A47.20, E05.06 |
| T-USER-12 | Nutzertest-Szenario 12: Webseite über ein Tablet bearbeiten | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A43.15, A43.42–A43.43 |
| T-USER-13 | Nutzertest-Szenario 13: Startseitenabschnitt hinzufügen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A01.06, A10.01, A46.20, E01.01, E01.13, E11.02, Q5.08 |
| T-USER-14 | Nutzertest-Szenario 14: Reihenfolge von Abschnitten verändern | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A46.20, E01.07–E01.08, E11.03 |
| T-USER-15 | Nutzertest-Szenario 15: Abschnitt vorübergehend ausblenden | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | E01.10, E11.04 |
| T-USER-16 | Nutzertest-Szenario 16: Eine Box individuell gestalten | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | E04.03, E11.05, Q5.08 |
| T-USER-17 | Nutzertest-Szenario 17: Globale Einstellungen einer Box wiederherstellen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | E04.14, E11.06 |
| T-USER-18 | Nutzertest-Szenario 18: Vorlage anhand einer Vorschau auswählen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | E03.01, E03.12–E03.13, E11.07, Q5.08 |
| T-USER-19 | Nutzertest-Szenario 19: Versehentliche Layoutänderung korrigieren | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | A06.11, A34.21, A35.01, A46.28, E11.08 |
| T-USER-20 | Nutzertest-Szenario 20: Slideshow ohne technische Vorkenntnisse erstellen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | A46.21, E11.09, Q5.08 |
| T-USER-21 | Nutzertest-Szenario 21: Änderung zunächst nur in der Vorschau ansehen | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 4b | geplant | E05.11, E11.10 |
| T-USER-22 | Nutzertest-Szenario 22: Galerie erstellen (ergänzt 28.11.2026, OE-05) | Nutzertest | Protokoll docs/tests/nutzertests/ (reale Testpersonen) | 6 | geplant | A46.22 |

## 5. Nutzerszenarien T-USER-01 … T-USER-22 (ausformuliert)

Gemeinsame Rahmenbedingungen für alle Szenarien:

- **Testpersonen:** 3–5 Vereinsmitglieder ohne Technik- und WordPress-Kenntnisse je Runde; keine Einweisung, keine externe Anleitung (integrierte Hilfe ist erlaubt).
- **Durchführung:** Moderation nach Leitfaden, lautes Denken, Bildschirmaufzeichnung nur mit Einwilligung; Moderator greift nur bei Abbruchzeit oder auf Bitte ein (zählt als Hilfebedarf).
- **Runden:** Runde 1 nach Phase 4b (Prototyp), Runde 2 nach Phase 6, Runde 3 vor dem Release (Plan §20). Szenarien, die Module oder Phase-5-Komponenten brauchen, starten in Runde 2.
- **Umgebung:** Staging bzw. wp-env mit definiertem Startzustand (Snapshot); Desktop-Browser, außer bei T-USER-12 (echtes Tablet).
- **Ziele (Plan §23):** ≥ 80 % der Testpersonen lösen das Szenario ohne Hilfe; durchschnittliche SEQ ≥ 5,5; kein Datenverlust.
- **Status:** bis zur tatsächlichen Durchführung „geplant“; „manuell – bestanden/fehlgeschlagen“ nur mit ausgefülltem Protokoll (Person/Pseudonym, Datum, Gerät). Claude kann diese Tests nicht selbst durchführen.

**Messgrößen je Szenario und Testperson (Beobachtungsbogen):**

| Messgröße | Erfassung |
|---|---|
| Schritte | Anzahl Klicks/Eingaben bis zum Ergebnis; Abweichung vom Referenzpfad (Referenzpfad wird nach Freigabe der UX-Entwürfe in Phase 4a festgelegt) |
| Zeit | Minuten vom Start bis zum Ergebnis bzw. Abbruch (Abbruchzeit je Szenario) |
| Fehler | Fehlklicks, Irrwege, falsche Ergebnisse, nicht rückgängig gemachte Fehlbedienungen |
| Hilfebedarf | 0 = keine Hilfe · 1 = integrierte Hilfe genutzt · 2 = Hinweis des Moderators · 3 = Eingriff/Abbruch |
| SEQ 1–7 | Single Ease Question direkt nach dem Szenario: „Wie leicht oder schwer war diese Aufgabe?“ (1 = sehr schwer, 7 = sehr leicht) |
| Ergebnisqualität | erreicht / teilweise / nicht erreicht, gemessen am erwarteten Ergebnis |
| Beobachtungen | Zitate, Verständnisprobleme, Verbesserungsvorschläge → Backlog |

### T-USER-01 – Webseite erstmals einrichten

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 1, PA 46 |
| Aufgabe (an die Testperson) | Richte mit dem Einrichtungsassistenten eine Webseite für euren Verein ein: Name, Beschreibung, Logo, Design, Farben, Schrift, Kontaktdaten, Seiten, Navigation und Startseite. |
| Startzustand | Frische WordPress-Installation mit aktiviertem Theme und Plugin, keine Inhalte; Logo-Datei und Vereinsangaben liegen der Testperson vor. |
| Erwartetes Ergebnis | Veröffentlichte Startseite mit Logo, gewähltem Design, Kontaktdaten und Navigation; Pflichtseiten (Impressum/Datenschutz) als gekennzeichnete Platzhalter-Entwürfe. |
| Messgrößen | Schritte, Zeit (Abbruch nach 30 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Verständlichkeit der Schritte, Überspringen/Fortsetzen, Rückfragen bei Vorhandenem |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A01.06–A01.08, A05.01, A05.03, A07.16, A07.30, A43.31, A43.43, A46.18, A47.14, A47.20, Q5.08 |
| Status | geplant |

### T-USER-02 – Logo ändern

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 2 |
| Aufgabe (an die Testperson) | Ersetze das Logo der Webseite durch die neue Datei „logo-neu.png“ und prüfe, wie es auf dem Smartphone aussieht. |
| Startzustand | Eingerichtete Webseite (Demo Design 1) mit altem Logo; neue Logo-Datei auf dem Testrechner. |
| Erwartetes Ergebnis | Neues Logo in Header (und ggf. Footer) auf Desktop und Smartphone sichtbar; altes Logo bleibt in der Mediathek. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Auffinden der Einstellung (Kopfbereich), Logo-Größe mobil |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A07.05, A15.09, A43.32, A43.43 |
| Status | geplant |

### T-USER-03 – Farben verändern

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 3, PA 46 |
| Aufgabe (an die Testperson) | Passe die Hauptfarbe der Webseite an die Vereinsfarbe Grün (#2E7D32) an und kontrolliere das Ergebnis vor dem Veröffentlichen. |
| Startzustand | Eingerichtete Webseite (Demo Design 1). |
| Erwartetes Ergebnis | Primärfarbe geändert, konsistent auf Buttons/Links/Flächen; Kontrastwarnung verstanden bzw. beachtet; Änderung veröffentlicht. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Verständnis der Kontrastampel, Entwurf vs. Veröffentlichen |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A17.01, A43.33, A43.43, A46.27 |
| Status | geplant |

### T-USER-04 – Förderprojekt erstellen

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 4, PA 46 |
| Aufgabe (an die Testperson) | Lege das Förderprojekt „Spielplatz für alle“ mit Kurzbeschreibung, Titelbild, Status „Laufend“, Finanzierungsziel 5.000 € und bisher 1.200 € an und veröffentliche es. |
| Startzustand | Webseite mit aktivem Modul Projekte und Projektübersicht auf der Startseite; Bild und Texte liegen vor. |
| Erwartetes Ergebnis | Projekt veröffentlicht; erscheint automatisch in Übersicht und Startseite; Fortschritt 24 % korrekt. |
| Messgrößen | Schritte, Zeit (Abbruch nach 15 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Seitenleiste „Projektdaten“, Status, Fortschrittsanzeige |
| Runden | 2, 3 |
| Backlog-Bezug | A07.22, A18.32, A43.34, A43.43, A46.23 |
| Status | geplant |

### T-USER-05 – Slideshow erstellen

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 5, PA 46 |
| Aufgabe (an die Testperson) | Erstelle auf der Seite „Über uns“ eine Bild-Slideshow aus vier vorhandenen Bildern der Mediathek und bringe sie in die gewünschte Reihenfolge. |
| Startzustand | Seite „Über uns“ ohne Slideshow; mind. 10 Bilder in der Mediathek. |
| Erwartetes Ergebnis | Slideshow mit 4 Bildern in gewünschter Reihenfolge, Autoplay aus, im Frontend bedienbar. |
| Messgrößen | Schritte, Zeit (Abbruch nach 15 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Auswahl aus Mediathek, Sortierung, Vorschau einzelner Slides |
| Runden | 2, 3 |
| Backlog-Bezug | A43.35, A43.43, A46.21 |
| Status | geplant |

### T-USER-06 – Beitrag veröffentlichen

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 6, PA 46 |
| Aufgabe (an die Testperson) | Schreibe einen kurzen Beitrag „Rückblick Sommerfest“ mit Titelbild und Kategorie „Aktuelles“ und veröffentliche ihn. |
| Startzustand | Eingerichtete Webseite mit Kategorie „Aktuelles“; Text und Bild liegen vor. |
| Erwartetes Ergebnis | Beitrag veröffentlicht, erscheint in „Aktuelles“ und auf der Startseite im Design-Layout ohne manuelle Gestaltung. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Titelbild, Kategorie, Kurzbeschreibung |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A01.08, A07.23, A19.19, A43.36, A43.43, A46.24 |
| Status | geplant |

### T-USER-07 – Neue Box hinzufügen

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 7, PA 46 |
| Aufgabe (an die Testperson) | Füge auf der Startseite eine Informationsbox „Unsere Sprechzeiten“ mit Icon und kurzem Text hinzu. |
| Startzustand | Startseite aus Startseitenlayout „Klassisch“. |
| Erwartetes Ergebnis | Infobox an gewünschter Stelle, im Design passend, auf Smartphone korrekt. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Auffinden in der Vorlagenbibliothek, Platzierung |
| Runden | 2, 3 |
| Backlog-Bezug | A13.01, A13.03, A43.37, A43.43, A46.26 |
| Status | geplant |

### T-USER-08 – Navigation verändern

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 8 |
| Aufgabe (an die Testperson) | Nimm die Seite „Spenden“ in die Hauptnavigation auf und ordne „Kontakt“ als letzten Punkt ein. |
| Startzustand | Webseite mit Hauptnavigation (5 Punkte) und unveröffentlichter/fehlender Spenden-Seite im Menü. |
| Erwartetes Ergebnis | Navigation enthält „Spenden“; „Kontakt“ steht zuletzt; Desktop und mobil korrekt. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Vereinfachter Menü-Editor, Reihenfolge ohne Drag-and-drop |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A07.29, A43.38, A43.43 |
| Status | geplant |

### T-USER-09 – Veranstaltung erstellen

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 9, PA 46 |
| Aufgabe (an die Testperson) | Lege die Veranstaltung „Vereinsversammlung“ am kommenden 15. März, 19:00–21:00 Uhr, im Gemeindehaus an und veröffentliche sie. |
| Startzustand | Webseite mit aktivem Modul Veranstaltungen und Terminliste auf der Startseite. |
| Erwartetes Ergebnis | Termin veröffentlicht, korrekt in kommenden Veranstaltungen (Zeitzone/Sommerzeit), ICS-Download funktioniert. |
| Messgrößen | Schritte, Zeit (Abbruch nach 15 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Datum/Uhrzeit-Eingabe, Ort, Veröffentlichung |
| Runden | 2, 3 |
| Backlog-Bezug | A07.25, A43.39, A43.43, A46.25 |
| Status | geplant |

### T-USER-10 – Zwischen den vier Designs wechseln

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 10, PA 46 |
| Aufgabe (an die Testperson) | Sieh dir alle vier Designs in der Vorschau an, aktiviere „Klarheit“ und kehre anschließend zu „Gemeinschaft“ zurück. |
| Startzustand | Eingerichtete Webseite (Design 1) mit individuellen Anpassungen (Farbe, Logo, Startseite). |
| Erwartetes Ergebnis | Design gewechselt und zurückgewechselt; Inhalte, Menüs und frühere Anpassungen von Design 1 vollständig wiederhergestellt. |
| Messgrößen | Schritte, Zeit (Abbruch nach 15 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Verständnis der Übersicht „Bleibt gleich / Ändert sich“ |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A01.06, A04.94, A43.40, A43.43, A46.19, A46.27 |
| Status | geplant |

### T-USER-11 – Versehentlich geänderte Inhalte wiederherstellen

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 11, PA 46 |
| Aufgabe (an die Testperson) | Auf der Seite „Über uns“ wurde versehentlich ein Absatz gelöscht und gespeichert. Stelle die vorherige Version wieder her. |
| Startzustand | Seite „Über uns“ mit mind. zwei Revisionen; letzte Revision ohne den Absatz. |
| Erwartetes Ergebnis | Vorherige Version wiederhergestellt; Absatz wieder vorhanden; keine weiteren Inhalte verloren. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Auffinden „Frühere Version wiederherstellen“ |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A01.08, A06.11, A35.01, A35.07, A43.41, A43.43, A46.28, A47.20, E05.06 |
| Status | geplant |

### T-USER-12 – Webseite über ein Tablet bearbeiten

| Feld | Inhalt |
|---|---|
| Quelle | PA 43 Nr. 12 |
| Aufgabe (an die Testperson) | Ändere auf einem Tablet den Text der Startseiten-Begrüßung und tausche das Bild im Kopfbereich. |
| Startzustand | Eingerichtete Webseite; echtes Tablet (iPadOS oder Android) mit Browser, angemeldet. |
| Erwartetes Ergebnis | Text und Bild geändert und veröffentlicht; Bedienung per Touch ohne Hilfsmittel möglich. |
| Messgrößen | Schritte, Zeit (Abbruch nach 15 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Touch-Bedienung, Seitenaufbau auf kleinem Bildschirm (echtes Gerät nötig) |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A43.15, A43.42–A43.43 |
| Status | geplant |

### T-USER-13 – Startseitenabschnitt hinzufügen

| Feld | Inhalt |
|---|---|
| Quelle | E11 |
| Aufgabe (an die Testperson) | Füge der Startseite einen Abschnitt „Spendenaufruf“ aus der Vorlagenbibliothek oberhalb des Footers hinzu. |
| Startzustand | Startseite mit 5 Abschnitten, Seitenaufbau-Panel verfügbar. |
| Erwartetes Ergebnis | Abschnitt an richtiger Position eingefügt, im aktiven Design dargestellt, gespeichert. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Schaltfläche „Abschnitt hinzufügen“, Position, Bibliothek |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A01.06, A10.01, A46.20, E01.01, E01.13, E11.02, Q5.08 |
| Status | geplant |

### T-USER-14 – Reihenfolge von Abschnitten verändern

| Feld | Inhalt |
|---|---|
| Quelle | E11 |
| Aufgabe (an die Testperson) | Verschiebe den Abschnitt „Aktuelles“ auf der Startseite an die zweite Position. |
| Startzustand | Startseite mit 6 Abschnitten. |
| Erwartetes Ergebnis | Reihenfolge geändert (per Drag-and-drop oder Buttons), gespeichert, im Frontend korrekt. |
| Messgrößen | Schritte, Zeit (Abbruch nach 5 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Verschieben ohne Drag-and-drop, Rückmeldung |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A46.20, E01.07–E01.08, E11.03 |
| Status | geplant |

### T-USER-15 – Abschnitt vorübergehend ausblenden

| Feld | Inhalt |
|---|---|
| Quelle | E11 |
| Aufgabe (an die Testperson) | Blende den Abschnitt „Sommerfest“ auf der Startseite vorübergehend aus, ohne ihn zu löschen. |
| Startzustand | Startseite mit Abschnitt „Sommerfest“. |
| Erwartetes Ergebnis | Abschnitt im Frontend nicht sichtbar, im Seitenaufbau als ausgeblendet markiert, wieder einblendbar. |
| Messgrößen | Schritte, Zeit (Abbruch nach 5 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Unterscheidung Ausblenden vs. Löschen |
| Runden | 1, 2, 3 |
| Backlog-Bezug | E01.10, E11.04 |
| Status | geplant |

### T-USER-16 – Eine Box individuell gestalten

| Feld | Inhalt |
|---|---|
| Quelle | E11 |
| Aufgabe (an die Testperson) | Gib der Box „Mitglied werden“ eine eigene Hintergrundfarbe und stärker abgerundete Ecken. |
| Startzustand | Seite mit Kartenraster aus 3 Boxen im globalen Stil. |
| Erwartetes Ergebnis | Nur diese Box geändert; Markierung „Individuell“ sichtbar; übrige Boxen unverändert. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Verständnis Global/Individuell |
| Runden | 2, 3 |
| Backlog-Bezug | E04.03, E11.05, Q5.08 |
| Status | geplant |

### T-USER-17 – Globale Einstellungen einer Box wiederherstellen

| Feld | Inhalt |
|---|---|
| Quelle | E11 |
| Aufgabe (an die Testperson) | Setze die zuvor individuell gestaltete Box wieder auf die globale Gestaltung zurück. |
| Startzustand | Box mit individueller Hintergrundfarbe und Eckenradius (Ergebnis von Szenario 16). |
| Erwartetes Ergebnis | Box nutzt wieder die globale Gestaltung („Globale Einstellung verwenden“); Markierung entfernt. |
| Messgrößen | Schritte, Zeit (Abbruch nach 5 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Auffinden „Globale Einstellung verwenden“ |
| Runden | 2, 3 |
| Backlog-Bezug | E04.14, E11.06 |
| Status | geplant |

### T-USER-18 – Vorlage anhand einer Vorschau auswählen

| Feld | Inhalt |
|---|---|
| Quelle | E11 |
| Aufgabe (an die Testperson) | Suche in der Vorlagenbibliothek eine passende Vorlage für die Seite „Unser Team“, sieh sie dir in der Vorschau an und füge sie ein. |
| Startzustand | Neue leere Seite „Unser Team“. |
| Erwartetes Ergebnis | Passende Vorlage nach Vorschau eingefügt (≤ 2 Klicks nach Auswahl); ggf. fehlendes Modul verstanden. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Suche, Kategorien, Detailvorschau, Hinweis bei fehlendem Modul |
| Runden | 1, 2, 3 |
| Backlog-Bezug | E03.01, E03.12–E03.13, E11.07, Q5.08 |
| Status | geplant |

### T-USER-19 – Versehentliche Layoutänderung korrigieren

| Feld | Inhalt |
|---|---|
| Quelle | E11, PA 46 |
| Aufgabe (an die Testperson) | Auf der Startseite wurden versehentlich zwei Abschnitte vertauscht und einer gelöscht. Stelle den vorherigen Zustand her. |
| Startzustand | Startseite mit gespeicherter fehlerhafter Änderung; frühere Revision vorhanden. |
| Erwartetes Ergebnis | Vorheriger Aufbau vollständig wiederhergestellt (Undo oder Revision); keine Inhalte verloren. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Undo, Revisionen, Verständnis der Wiederherstellung |
| Runden | 1, 2, 3 |
| Backlog-Bezug | A06.11, A34.21, A35.01, A46.28, E11.08 |
| Status | geplant |

### T-USER-20 – Slideshow ohne technische Vorkenntnisse erstellen

| Feld | Inhalt |
|---|---|
| Quelle | E11, PA 46 |
| Aufgabe (an die Testperson) | Erstelle auf der Startseite eine Slideshow mit drei aktuellen Projekten als Karten, ohne Anleitung. |
| Startzustand | Startseite ohne Slideshow; mind. 5 Projekte vorhanden. |
| Erwartetes Ergebnis | Projektkarussell mit 3 Projekten, Autoplay aus, im Design passend, auf Smartphone bedienbar. |
| Messgrößen | Schritte, Zeit (Abbruch nach 15 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Auswahl vorhandener Inhalte, Beschriftung, Vorschau |
| Runden | 2, 3 |
| Backlog-Bezug | A46.21, E11.09, Q5.08 |
| Status | geplant |

### T-USER-21 – Änderung zunächst nur in der Vorschau ansehen

| Feld | Inhalt |
|---|---|
| Quelle | E11 |
| Aufgabe (an die Testperson) | Ändere die Schriftart der Überschriften und sieh dir das Ergebnis an, ohne es zu veröffentlichen. Verwirf die Änderung anschließend. |
| Startzustand | Eingerichtete Webseite; zweites Browserfenster zeigt die öffentliche Seite. |
| Erwartetes Ergebnis | Änderung nur in Vorschau/Entwurf sichtbar, öffentliche Seite unverändert; Entwurf verworfen. |
| Messgrößen | Schritte, Zeit (Abbruch nach 10 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Statusband Entwurf, Unterschied Vorschau/Veröffentlichen |
| Runden | 1, 2, 3 |
| Backlog-Bezug | E05.11, E11.10 |
| Status | geplant |

### T-USER-22 – Galerie erstellen

| Feld | Inhalt |
|---|---|
| Quelle | PA 46 (Benutzerfreundlichkeit: „Eine Galerie erstellen“), ergänzt mit Zustimmung des Auftraggebers am 28.11.2026 (OE-05) |
| Aufgabe (an die Testperson) | Lege auf der Seite „Über uns“ eine Bildergalerie mit sechs Fotos vom Sommerfest an, ergänze bei jedem Foto eine kurze Beschreibung für blinde Menschen und prüfe die Galerie auf dem Smartphone. |
| Startzustand | Eingerichtete Webseite (Demo Design 1); sechs Fotos liegen auf dem Testrechner, noch nicht in der Mediathek. |
| Erwartetes Ergebnis | Galerie mit sechs Bildern veröffentlicht, Alternativtexte vorhanden, Vollbildansicht mit Blättern funktioniert, Darstellung auf dem Smartphone ohne Überlauf. |
| Messgrößen | Schritte, Zeit (Abbruch nach 15 min), Fehler, Hilfebedarf (0–3), SEQ 1–7, Ergebnisqualität |
| Beobachtungsschwerpunkt | Hochladen mehrerer Bilder, Galerie-Variante wählen, Verständnis „Alternativtext“, Hinweis auf fehlende Alternativtexte |
| Runden | 2, 3 |
| Backlog-Bezug | A46.22, A14.01–A14.30 (Auswahl) |
| Status | geplant |

## 6. Änderungsprotokoll

| Datum | Änderung |
|---|---|
| 27.11.2026 | Erstanlage: alle im Backlog und in der Anforderungsmatrix verwendeten Test-IDs, Nutzerszenarien T-USER-01 … T-USER-21 ausformuliert; Status aller Tests „geplant“ |
| 28.11.2026 | T-USER-22 „Galerie erstellen“ ergänzt (Zustimmung Auftraggeber 28.11.2026, schließt OE-05) |
| 28.11.2026 | T-E2E-PLUGIN-DEACTIVATE und T-E2E-THEME-SWITCH zusätzlich in Phase 4b (Designanteil, Plan §8.2 verlangt sie für 4b); Modulanteil weiter in Phase 6 |

## Ergebnisse Phase 3 (28.11.2026)

CI-Lauf siehe Phasenbericht 3 (Branch `claude/phase-3-design-system`). Emulierte Viewports; echte Geräte, Browser-Handtests und Hilfstechnik sind nicht Teil dieser Ergebnisse (Plan §20).

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-UNIT-CONTRAST` | Vitest contrast.test.js + tools/check-contrast.mjs (240 Paare) |
| `T-UNIT-TOKENS` | tools/check-theme-json.mjs (Schema, 22 Farb-Slugs, Schriften, Manifest) |
| `T-E2E-NO-EXTERNAL` | tests/visual (alle Seiten × Designs × Breiten) + frontend.spec.js |
| `T-E2E-DESIGN-SWITCH` | design-system.spec.js: alle 12 gerichteten Wechsel, angepasster Kopfbereich; admin.spec.js |
| `T-A11Y-TEMPLATES` | axe auf 6 Templates × 4 Designs × 4 Breiten; weitere Templates mit den Modulen |
| `T-A11Y-CONTRAST` | axe color-contrast auf gerenderten Seiten + Kontrastprüfung der Tokens; Text auf Fotos prüft axe nicht (Editor-Warnung Phase 5) |
| `T-A11Y-HEADINGS` | Sprunglink, genau eine H1, main-Landmark auf allen Seitentypen × Designs |
| `T-VIS-DESIGNS` | 4 Designs + Option × 6 Seitentypen × 4 Breiten (tests/visual) |
| `T-VIS-HEADER-FOOTER` | alle 7 + 7 Varianten × 4 Designs bei 1440/390 px (Überlauf, axe); Pixelvergleich nur Standardvarianten |
| `T-VIS-RESPONSIVE` | Überlauf 320/390/768/1024/1440 px, alle Designs und Seitentypen |
| `T-PERF-FONTS` | Playwright-Zählung: ≤ 2 Familien, ≤ 4 WOFF2-Dateien, lokal; Lighthouse CI folgt (Phase 9) |
| `T-MAN-DESIGN-REVIEW` | **nicht durchgeführt** – Bewertung durch den Auftraggeber anhand Phasenbericht 3; Selbsteinschätzung im Bericht |
| E2E in Firefox und WebKit | alle E2E-Tests (16) zusätzlich in Firefox und WebKit (Playwright-Engines, emuliert; ersetzt nicht T-MAN-BROWSER) |

## Ergebnisse Phase 4a (28.11.2026)

Geprüft wurde der klickbare Entwurf (`docs/ux/entwurf/`, Beispieldaten), nicht das Produkt. CI-Job „ux“ siehe Phasenbericht 4a (Branch `claude/phase-4a-ux-entwuerfe`). Alle Prüfungen laufen emuliert in Chromium. Tests mit Menschen, Screenreadern und echten Geräten sind nicht Teil dieser Ergebnisse (Plan §20).

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-A11Y-ADMIN` | **Vorprüfung am Entwurf**: axe (keine „serious“/„critical“) auf 14 Bildschirmen × Einsteiger/Experte × 1440/1024/768/390 px (112 Prüfungen, tests/ux). Der Nachweis am Produkt folgt in 4b. |
| `T-VIS-ADMIN` | Referenz für 4b: 56 Bildschirmfotos der Entwürfe (14 Bildschirme, beide Modi, 1440/768 px) in docs/berichte/phase-4a/. Der Pixelvergleich am Produkt folgt in 4b. |
| `T-MAN-UX-REVIEW` | **nicht durchgeführt** – Selbstprüfung mit der Einsteiger-Checkliste (docs/ux/einsteiger-checkliste.md); Entwürfe vom Auftraggeber am 28.11.2026 freigegeben (Freigabe 6), ohne ausgefüllten Bewertungsbogen. |
| Tastaturabläufe Entwurf | 7 Abläufe in tests/ux: Designwechsel mit Dialog und Rückgängig, Assistent komplett, Abschnitt ausblenden/verschieben und Rückgängig, Vorlage einfügen, Farbset als Entwurf und Veröffentlichen, Rollen, Suche (emuliert) |
| Überlauf und Konsolenfehler Entwurf | kein horizontaler Überlauf und keine Konsolenfehler in allen 112 Kombinationen aus Bildschirm, Modus und Breite |
| Logik der Bedienbausteine | Vitest tests/js/admin-ui.test.js (Kontrastampel, Suche mit Synonymen und Umlauten, Entwurfstext) |
| Informeller Nutzertest | **nicht durchgeführt** – Entscheidung des Auftraggebers am 28.11.2026: erst am Produkt in 4b. Testleitfaden und Protokollvorlage liegen in docs/ux/ bereit; Protokolle gehören nach docs/tests/nutzertests/ |

## Ergebnisse Phase 5a (28.11.2026)

Geprüft am Produkt (Theme und Plugin 0.5.0), lokal und in der CI (CI-Läufe 46169187281 und 46170302763). E2E in Chromium, Firefox und WebKit (Playwright-Engines, **emuliert**; ersetzt keine echten Geräte und Browser). Tests mit Menschen, Screenreadern und echten Geräten sind nicht Teil dieser Ergebnisse (Plan §20).

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-VIS-PATTERNS`, `T-A11Y-PATTERNS`, `T-VIS-HERO`, `T-VIS-BOX`, `T-VIS-GALLERY`, `T-VIS-SLIDER` | alle 71 Abschnittsvorlagen der Bibliothek (74 Vorlagen ohne die 3 Startseiten) in 4 Designs × 1440/390 px: kein Überlauf, axe ohne „serious“/„critical“, keine fremden Hosts, reduzierte Bewegung; Pixelvergleich 390 px, Sichtprüfung 1440 px (tests/visual/patterns.visual.js) |
| `T-E2E-SLIDER-KEYBOARD`, `T-A11Y-SLIDER` | Pfeiltasten, Ansage „2 von 3“, Punkte mit `aria-current`, sichtbare Pause nur mit Autoplay, Live-Region still während Autoplay |
| `T-E2E-SLIDER-NOJS` | ohne JavaScript: Bedienelemente verborgen, Spur per Tastatur erreichbar und waagerecht scrollbar, alle Slides im Markup |
| `T-E2E-SLIDER-CREATE` | Slide-Verwaltung im Editor nur mit Schaltflächen: später/früher, duplizieren, ausblenden (Ziehen nicht automatisiert geprüft) |
| `T-E2E-SLIDER-CONFIG` | geerbte globale Standards (2 je Ansicht, ohne Punkte), Abweichungen je Block (3 je Ansicht, Abstand 2 rem, 16:9, ohne Pfeile), 1 je Ansicht auf Smartphones |
| `T-E2E-SLIDER-QUERY` | Beitragskarussell aus einer Abfrage, drei Slides, Weiterblättern |
| `T-UNIT-SLIDER-ATTR` | PHPUnit SliderTest: Vererbung, Begrenzung, Autoplay aus ohne ausdrückliche Wahl, Bewegung global aus |
| `T-A11Y-REDUCED-MOTION` | bei `prefers-reduced-motion` kein Autoplay, kein Einblenden; Animationen immer sichtbar |
| `T-E2E-LIGHTBOX`, `T-A11Y-LIGHTBOX` | Core-Lightbox: Öffnen per Tastatur, Fokus im Dialog, Escape schließt, Fokus zurück auf das Bild (Wischen nicht geprüft) |
| `T-E2E-BEFORE-AFTER` | Range-Regler per Tastatur (Ende → 100 %), Ansagetext; ohne JavaScript beide Bilder |
| `T-E2E-GALLERY-FILTER` | mit JavaScript: Filter blendet aus, „Alle“ zeigt alles; ohne JavaScript alle Bilder sichtbar, keine Filterleiste |
| `T-E2E-GALLERY`, `T-PERF-IMAGES` | Stile Kacheln, Masonry, Collage, waagerecht bei 1440/390 px ohne Überlauf; Bildunterschrift, Urheberangabe, Seitenverhältnis 4:3; `srcset`, `sizes`, `loading="lazy"` |
| `T-E2E-HERO` | Mindesthöhe 75 vh, Bildfokus 20 %/30 % (Desktop) und 80 %/60 % (Smartphone), Überlagerung 60 %, Textposition unten links, drei Schaltflächen |
| `T-E2E-SECTION-SUPPORTS` | Core-Unterstützungen der Gruppe (Hintergrund, Bild, Abstände, Layout, Ecken, Sichtbarkeit) und Animationsattribut; Sichtbarkeit pro Gerät im Frontend |
| `T-E2E-ANIMATION` | Einblenden erst beim Scrollen, aus bei reduzierter Bewegung, auf Smartphones aus, global abschaltbar |
| `T-E2E-BOX` | Panel „Box-Darstellung“: Ecken, Bild neben dem Text, gleich hohe Boxen; Kartenstile vorhanden |
| `T-VIS-CARDS-EXTREME` | sehr lange Titel, sehr langes Wort, dreifacher Text in Spaltenkarten (4b-2) und Kartenraster mit Subgrid bei 1440/390/320 px (400 % Zoom **emuliert**): nichts abgeschnitten, kein Überlauf |
| `T-PERF-CONDITIONAL-ASSETS` | Slider-Skript nur auf Seiten mit Slider; keine Block-Skripte auf Seiten ohne Block; keine fremden Hosts. Größe (gemessen): Slider 1,6 KB JS + 1,1 KB CSS gzip |
| `T-E2E-THEME-NO-PLUGIN` | Plugin aus: Slider-Inhalte sichtbar, keine Fehler; Slider-Vorlagen gesperrt mit Grund „plugin“ |
| `T-E2E-GLOBAL-STYLES`, `T-E2E-MODE-SWITCH` | Schrift und Layout: Expertenfelder nur im Expertenmodus, Entwurf ist nicht öffentlich, nach „Veröffentlichen“ wirken Klassen im Frontend; PHPUnit LayoutExtrasTest |
| `T-E2E-HEADER`, `T-E2E-FOOTER` | Suche (auf Smartphones eigene Zeile) und Brotkrumen im Frontend; Infoleiste und Name per PHPUnit; Fußbereich-Reihenfolge per Schaltflächen als Entwurf |
| `T-E2E-QUICKSTART` | fünfter Ablauf „Meine erste Bildergalerie“: Titel, Mehrfachauswahl aus der Mediathek, Darstellung, Entwurf im Editor |
| `T-A11Y-ADMIN`, `T-VIS-ADMIN` | vier neue Bildschirme (Schrift und Layout, Bewegung und Slider, Mobile Darstellung, Barrierefreiheit) in beiden Modi und vier Breiten |
| `T-MAN-SCREENREADER`, `T-MAN-MOBILE-DEVICES`, `T-MAN-DESIGN-REVIEW` | **nicht durchgeführt** |

## Ergebnisse Phase 5b (28.11.2026)

Geprüft am Produkt (Theme und Plugin 0.6.0), lokal und in der CI (Lauf-IDs im Bericht 5b, Abschnitt 4). E2E in Chromium, Firefox und WebKit (Playwright-Engines, **emuliert**; ersetzt keine echten Geräte und Browser). Tests mit Menschen, Screenreadern und echten Geräten sind nicht Teil dieser Ergebnisse (Plan §20).

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-VIS-PAGE-TEMPLATES`, `T-VIS-STARTPAGES`, `T-VIS-ARCHIVES`, `T-A11Y-HEADINGS` | 17 Seitenvorlagen, 8 Startseiten und 7 Archivansichten (Karten, Liste, Magazin, Kategorie, Suche, 404, Beitrag) in 4 Designs × 1440/1024/768/390/320 px: kein Überlauf, keine fremden Hosts; axe ohne „serious“/„critical“ bei 1440 und 390 px; genau eine H1 und keine übersprungenen Ebenen; Pixelvergleich 390 px (tests/visual/pages.visual.js) |
| `T-E2E-PATTERNS-INSERT`, `T-E2E-LIBRARY` | ganze Seite „Mitglied werden“ über die Bibliothek eingefügt, Verweise aufgelöst; Übersicht mit statischem Vorschaubild |
| `T-E2E-QUICKSTART` | Unterseite mit Seitenvorlage; Landingpage mit Template „Seite ohne Titel“ |
| `T-E2E-POSTS` | Darstellung „Liste“ in der Verwaltung veröffentlicht, Kategorie-Archiv in der Liste, Autor am Beitrag, zwei ähnliche Beiträge, benannte Beitragsnavigation; PHPUnit BlogTest (Abfragen, Schalter, hervorgehobene Beiträge, Startseite mit neuesten Beiträgen) |
| `T-E2E-DOWNLOADS` | Format und Beschreibung aus der Mediathek, Schaltfläche mit Namen „Download: Satzung (PDF …)“ und `download`; Angaben abgeschaltet, Titel als Link; PHPUnit DownloadsTest |
| `T-E2E-NAV-MOBILE` | 390 px, vollflächig und seitlich: Öffnen per Tastatur, Untermenü per Tastatur auf und zu (`aria-expanded`), Zielgröße ≥ 44 px, kein Überlauf, Escape schließt, Fokus zurück auf die Menü-Schaltfläche – in Chromium, Firefox und WebKit |
| `T-E2E-FOOTER` | Öffnungszeiten aus den Vereinsdaten im Fußbereich, Copyright ausgeblendet; PHPUnit FooterNavTest (Klassen, Zusatzzeile, Logo für dunkle Hintergründe) |
| `T-E2E-LOCKING` (Nutzertest T-USER-19 steht aus) | Redakteur im Einsteigermodus: kein Schalter für den Layoutschutz, Abschnitt im Modus „contentOnly“ |
| `T-E2E-BEGINNER-EDITOR`, `T-E2E-MODE-SWITCH` | Bereich „Erweitert“ im Einsteigermodus ausgeblendet; Schieberegler mit Zahlenfeld (Bewegung und Slider) |
| `T-E2E-EXPERT-CSS`, `T-SEC-CAPS` | `edit_css` im Einsteigermodus verweigert, im Expertenmodus erlaubt (PHPUnit FooterNavTest) |
| `T-PERF-QUERIES` | ähnliche und neueste Beiträge: je eine Abfrage ohne Seitenzählung, aktueller Beitrag ausgeschlossen (PHPUnit BlogTest) |
| Vorschaubilder (ohne eigene Test-ID) | 113 Bilder vorhanden und aktuell, 0,58 MB; CI `check-previews` |
| `T-MAN-SCREENREADER`, `T-MAN-MOBILE-DEVICES`, `T-MAN-DESIGN-REVIEW`, Leichte Sprache durch Betroffene | **nicht durchgeführt** |

## Ergebnisse Teilphase 6a (29.11.2026)

Geprüft am Produkt (Theme und Plugin 0.7.0), lokal und in der CI (Lauf-IDs im Bericht 6a, Abschnitt 4). E2E in Chromium, Firefox und WebKit (Playwright-Engines, **emuliert**). Tests mit Menschen, Screenreadern und echten Geräten sind nicht Teil dieser Ergebnisse (Plan §20).

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-UNIT-EVENT-RECURRENCE` | PHPUnit RecurrenceTest (17): wöchentliche Serie über Frühjahrs- und Herbstumstellung (lokale Zeit bleibt), nicht vorhandene (02:30 → 03:30) und doppelte Uhrzeit (Winterzeit), ganztägig über die Umstellung, Server-Zeitzone ≠ Webseite, Zeitzone der Webseite, Intervall mit Wochentagen und Ausnahme, Anzahl inkl. Ausnahmen (RRULE), 31. ohne kurze Monate, n-ter und letzter Wochentag, 29. Februar, Fenster, Serie seit 2000; Vitest recurrence (Klartext, Prüfung der Eingaben) |
| `T-UNIT-CPT-EVENT`, `T-UNIT-EVENT-ICS` | PHPUnit EventsTest (17): Registrierung, Bereinigung, Termin-Tabelle (Papierkorb, Wiederherstellen, Löschen, Fenster und Cron), kommend/vergangen nur veröffentlicht, Abfrage-Loop nach Termin, Zeitformat, ICS (TZID, VTIMEZONE, Maskierung, Faltung ≤ 75 Oktette, UTF-8, ganztägig als DATE), Kalender (Monat, mehrtägig, abgesagt, Kategorie, ungültige Eingabe), Ausfallen lassen und Ablösen per REST, Rechte, JSON-LD, Archiv-Reihenfolge |
| `T-UNIT-CPT-PROJECT`, `T-UNIT-PROGRESS`, `T-UNIT-CPT-PERSON`, `T-UNIT-CPT-PARTNER`, `T-SEC-PERSON-DATA` | PHPUnit ContentModulesTest (16) und ModulesTest (12): Fortschritt nur mit Ziel, über 100 % als 100 % mit echtem Betrag, Entwürfe nicht öffentlich; ein Status je Projekt, Standard „laufend“; Angaben (Links ohne `javascript:`, Galerie nur gewählt); Kontaktdaten ohne Freigabe weder im HTML noch in der öffentlichen REST-API noch im Feed; Personenseite nur mit Freigabe; Partnerlogo verlinkt auf die Webseite; Filter; Beispielinhalte (19 anlegen, geänderte bleiben); Rechte je Rolle serverseitig; feste Begriffe nicht löschbar; Deaktivierung, Theme-Wechsel und Deinstallation ohne Datenverlust; Fallback-Templates |
| `T-E2E-PROJECT`, `T-E2E-EVENT`, `T-E2E-EVENT-CALENDAR`, `T-E2E-PERSON`, `T-E2E-PARTNER`, `T-E2E-MODULES` | module.spec.js in Chromium, Firefox und WebKit: Schnellstart Projekt bis Editor mit Panel; Wiederholung im Editor (Klartext, vier Termine nach dem Speichern), Detailseite, ICS-Download (`text/calendar`, TZID); Kalender blättern und Filter anwenden/zurücksetzen **ohne JavaScript**; Kontaktdaten erst nach Freigabe (Seite und REST); „Nach oben“ per Tastatur; Modul aus → 404, an → Seite wieder da |
| `T-VIS-ARCHIVES`, `T-VIS-LOGOS`, `T-A11Y-HEADINGS` | modules.visual.js: 5 Modul-Seitenvorlagen, 5 weitere Abschnitte, Projekt-, Veranstaltungs- und Personenseite, Projekt mit Extremtexten, Projekt- und Veranstaltungsübersicht in 4 Designs × 1440/1024/768/390/320 px: kein Überlauf, keine fremden Hosts, axe ohne „serious“/„critical“ (1440, 390), genau eine H1, keine Ebenensprünge, Pixelvergleich 390 px |
| Abdeckung (Plan §22, ohne eigene Test-ID) | Modul-Logik (`src/Modules`, `src/Demo`) 87,6 % der Anweisungen in der CI (pcov, `tools/check-coverage.mjs`, Mindestwert 80 %) |
| `T-USER-04`, `T-USER-09` (Nutzertest-Runde 2), `T-MAN-SCREENREADER`, `T-MAN-MOBILE-DEVICES`, `T-MAN-DESIGN-REVIEW` | **nicht durchgeführt** |

## Ergebnisse Teilphase 6b (29.11.2026)

Geprüft am Produkt (Theme und Plugin 0.8.0), lokal (PHP 8.3, SQLite) und in CI-Lauf 46236345107 (16 von 16 Jobs grün: PHPUnit PHP 8.3/8.4/8.5, E2E in Chromium, Firefox und WebKit – Playwright-Engines, **emuliert** –, visuelle Prüfung, wp-env mit MariaDB 12.3; Bericht 6b, Abschnitt 4). WP Super Cache 3.1.5, Yoast SEO 28.9, Complianz 7.5.9 und WP Mail SMTP 4.10.5 liefen als echte Plugins; der Header-Cache ist **emuliert** (`tools/local-env/cache-proxy.mjs`). E-Mails empfängt der SMTP-Testempfänger in Node (statt Mailpit, ADR-024). Tests mit Menschen, Screenreadern und echten Geräten sind nicht Teil dieser Ergebnisse (Plan §20).

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-UNIT-CRYPTO-KEYRING` | PHPUnit KeyringTest (12): Hin und zurück mit Ersatzschlüssel in der Datenbank, Zusatzdaten (Formular/Einsendung) und Manipulation erkannt, falscher Hauptschlüssel sperrt ohne zu löschen, Wechsel der WordPress-Salts ohne Folgen, Umzug von der Option in die Konstante packt neu, Hauptschlüsselwechsel mit `…_PREVIOUS` und mit Option, Datenschlüsselwechsel mit Entfernen ungenutzter Schlüssel, Wiederherstellung nach Verlust des Hauptschlüssels, fremder Wiederherstellungsschlüssel abgelehnt, kurzes Geheimnis abgeleitet, keine Schreibzugriffe ohne Bedarf |
| `T-UNIT-FORM-VALIDATION`, `T-UNIT-MEMBERSHIP` | PHPUnit FormsTest: alle neun Feldtypen (Pflicht, Länge, E-Mail, Telefon, Auswahl nur aus der Definition, Datum mit Grenzen, Einwilligung), unbekannte Feldtypen abgewiesen, eigene Pflichtangaben je Formularart (Mitgliedschaftsanfrage ≠ Beitrittsantrag) |
| `T-UNIT-FORM-SPAM`, `T-UNIT-FORM-RATELIMIT`, `T-SEC-FORMS` | PHPUnit FormsTest: Tokens (Seiten-Token 7 Tage, frisches Token einmalig, fremdes Formular, manipuliert), Guard (Honeypot, Herkunft, Mindestzeit), Proof-of-Work, Rate Limit je Formular und Webseite mit gehashter IP; Vitest form-pow (Lösung, die der Server annimmt) |
| `T-UNIT-MAIL-HEADER` | PHPUnit FormsTest: Zeilenumbrüche in Name, Betreff und Reply-To abgewiesen; Bestätigung nur mit eingestelltem Text |
| `T-UNIT-FORM-RETENTION`, `T-UNIT-PRIVACY-API` | PHPUnit FormsTest: Speicherung verschlüsselt (kein Klartext in der Datenbank), Ablauf per Cron, gesperrter Schlüsselbund speichert nichts und sendet nur E-Mail, Neuverschlüsselung nach Datenschlüsselwechsel, Export und Löschung je E-Mail-Adresse, Textbaustein der Datenschutzerklärung |
| `T-SEC-SUBMISSIONS-PRIVATE` | PHPUnit `test_submissions_are_never_public` (anonym, Mitarbeiter, Autor, Redakteur; `/wp/v2/*`, `?rest_route=`, `_embed`, `_fields`, Suche, `?p=`, `?post_type=`, Feed, Sitemap, WXR, Exporter, admin-ajax); E2E mit gespeicherter Nachricht über 9 öffentliche Wege ohne Anmeldung |
| `T-SEC-REST-PERMISSIONS` | PHPUnit RestPermissionsTest (4): alle eigenen Routen von Theme und Plugin haben einen aufrufbaren `permission_callback` ≠ `__return_true`; ohne Anmeldung und als Abonnent lässt keine Route etwas durch; einzige öffentliche Route ist das Formular-Token für veröffentlichte Formulare. *Das `args`-Schema wird noch nicht geprüft.* |
| `T-UNIT-DONATION`, `T-SEC-PAYMENT` | PHPUnit DonationsTest (6): EPC-Inhalt (Version 002, UTF-8, ≤ 331 Byte), QR-Matrix gleich der Referenz, Ausgabe (IBAN in Vierergruppen, Hinweise), Zweck auf Projektseiten, ohne Bankdaten bzw. mit Anbieter-Filter, **keine Zahlungsfelder** (Code-Suche nach Karten-/Zahlungsfeldern im Modul); Vitest donation-qr: QR-Codes mit jsQR zurückgelesen und inhaltlich geprüft |
| `T-UNIT-SEO-DETECT` | PHPUnit PrivacySeoTest: Ausgaben ohne SEO-Plugin (Beschreibung, Open Graph, JSON-LD mit `JSON_HEX_TAG`), keine bei erkanntem SEO-Plugin (über den Filter `wir_mittendrin_seo_plugin` nachgestellt), Organisation auf der Startseite, Schalter, Feld „Beschreibung“; Polylang-Typen, `wpml-config.xml`. Die Erkennung der einzelnen Plugins ist mit echtem Plugin nur für Yoast SEO geprüft (E2E); Rank Math, SEOPress, The SEO Framework, AIOSEO in Phase 8 |
| `T-E2E-FORM-SUBMIT`, `T-E2E-FORM-BUILDER`, `T-A11Y-FORMS` | forms.spec.js: ohne JavaScript absenden mit Bestätigung und beiden E-Mails; Feld im Editor einfügen, beschriften, Pflicht, nach oben schieben, Testversand an den Empfänger, Ergebnis auf der Seite (serverseitig Pflicht); Fehlerübersicht mit Fokus, `aria-invalid`, Eingaben bleiben |
| `T-E2E-FORM-CACHE` | forms.spec.js: {kein Cache, WP Super Cache, Header-Cache emuliert} × {JavaScript an, aus} × {gültig, abgelaufenes Token, Honeypot, Rate Limit} – bei abgelaufenem Token verständliche Meldung, Eingaben bleiben, neues Token |
| `T-E2E-DONATION`, `T-E2E-PRIVACY-EMBED`, `T-E2E-SEO`, `T-E2E-PLUGIN-COMPAT` | modules-6b.spec.js: Spendenbox (Bankdaten, IBAN kopieren, QR-Code im Browser gelesen), Einbettung ohne Anfrage an YouTube vor dem Klick, Complianz übernimmt, SEO-Basis ohne Plugin und keine doppelten Angaben mit Yoast SEO, WP Mail SMTP versendet; Firefox und WebKit wie Chromium |
| `T-E2E-QUICKSTART`, `T-A11Y-ADMIN` | modules-6b.spec.js und quick-start.spec.js: zehn Abläufe, Kontaktseite (Formular mit Empfänger) und Spendenseite bis zum Editor; Verwaltungsbildschirme Formulare, Spenden, Datenschutz, Suchmaschinen mit axe |
| `T-VIS-PATTERNS` (Formulare), `T-A11Y-FORMS` | forms.visual.js: 6 Vorlagen mit Formular bzw. Spendenbox, Einbettung und Formular mit Fehlern in 4 Designs × 1440/1024/768/390/320 px: Überlauf, fremde Hosts, axe (1440, 390), eine H1, Ebenen; Pixelvergleich 390 px (Referenzbilder aus CI-Lauf 46236345107) |
| Abdeckung (Plan §22, ohne eigene Test-ID) | Modul-Logik (`src/Modules`, `src/Demo`) 86,1 % der Anweisungen in der CI (lokal 86,0 %; pcov, `tools/check-coverage.mjs`, Mindestwert 80 %) |
| `T-USER-04/05/07/09/16/17/20/22` (Nutzertest-Runde 2, vorbereitet), `T-MAN-SCREENREADER`, `T-MAN-MOBILE-DEVICES`, `T-MAN-DESIGN-REVIEW`, Sicherheitsaudit durch Dritte | **nicht durchgeführt** |

## Nachtrag 0.8.1 (29.11.2026): Impressum-Link im Fußbereich

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-E2E-FOOTER` | seiten.spec.js „Impressum-Link automatisch und gewählt“: veröffentlichte Seite /impressum/ erscheint als „Impressum“ im Fußbereich; andere Seite in den Vereinsdaten gewählt und veröffentlicht → Link zeigt dorthin; Schalter „Rechtliche Links“ blendet ihn aus |
| `T-E2E-FOOTER` (Unit-Anteil) | PHPUnit ImprintLinkTest (7): ohne Seite und bei Entwurf kein Link; automatische Erkennung; gewählte Seite hat Vorrang; Bereinigung (nur vorhandene Seiten); Filter; alle Fußbereich-Varianten mit Impressum vor Datenschutz; Zusatzzeile vor der Rechtszeile; Cockpit mit derselben Erkennung |


## Ergebnisse Phase 7 (29.11.2026)

Geprüft am Produkt (Theme und Plugin, Stand Phase 7), lokal (PHP 8.3, SQLite; Chromium, **emuliert**) und in den CI-Läufen 46273668244 (Baseline neu erzeugt; danach behoben: PHPCS-Warnungen, Plugin Check `suppress_filters`, Theme Check `_n()`) und 46277270037 (Prüflauf gegen die neue Baseline: **17 von 17 Jobs grün** – PHPUnit PHP 8.3/8.4/8.5, E2E in Chromium, Firefox und WebKit, visuelle Prüfung, Demo-Webseiten, Pakete mit Theme Check und Plugin Check, wp-env mit MariaDB; früher hier als „18 von 18“ angegeben, die CI hat 17 Jobs). **Abschluss 0.9.0:** Läufe 46283186510, 46286070481, 46289355775 und 46292602955 mit je einem roten Job, behoben (siehe unten); Abschlusslauf **46299236219** (Commit b7c755c): **17 von 17 Jobs grün**. Tests mit Menschen, Screenreadern und echten Geräten sind nicht Teil dieser Ergebnisse (Plan §20).

| Test-ID | Umfang des Nachweises |
|---|---|
| `T-UNIT-EXPORT-FORMAT`, `T-UNIT-IMPORT-VALIDATION`, `T-SEC-IMPORT` | PHPUnit TransferTest: Hülle mit Format, `schema_version`, Generator und sha256-Prüfsumme; beschädigte, fremde, zu große und zu tief verschachtelte Dateien abgelehnt, nur `json_decode` (serialisierte Objekte bleiben Text); Muster werden nur hinzugefügt, nie überschrieben, Inhalt bereinigt |
| `T-UNIT-BACKUP-SETTINGS` | PHPUnit TransferTest: Übernehmen, Zusammenführen und Überspringen je Bereich; Sicherung vor dem Import und Wiederherstellung; Verweise (Bilder, Seiten) werden nie übertragen; offene Entwürfe blockieren; jedes ID-Feld als Verweis gekennzeichnet |
| `T-E2E-IMPORT-EXPORT` | import-export.spec.js: Einstellungen exportieren, ändern, mit Vorschau zurückholen; fremde oder veränderte Dateien abgelehnt |
| `T-UNIT-DEMO-FINGERPRINT`, `T-UNIT-DEMO-USAGE` | PHPUnit DemoTest (6): markierte Inhalte mit aufgelösten Links, nichts Vorhandenes überschrieben, Fingerabdruck erkennt Änderungen (alte Hashes gelten weiter), Verwendungsprüfung findet jede Art von Verweis, Entfernen in Schritten mit Wiederherstellung des Zustands, REST-Rechte und Bestätigung |
| `T-E2E-DEMO-REMOVE` | demo.spec.js: Vorschau, Papierkorb, Übernehmen, Bilder erst nach Bestätigung |
| `T-E2E-DEMO-IMPORT` | `tools/demo/check.mjs` (Protokoll `docs/berichte/phase-7/demo-check.txt`): alle vier Sets ohne Hinweise importiert, jeder Inhalt mit Blöcken im Editor gültig (24/24 bzw. 25/25), nach dem Entfernen keine Reste – nur die beim Import angelegten Sicherungen ändern sich |
| `T-VIS-SITE-GEMEINSCHAFT`, `-LEBENSFREUDE`, `-KLARHEIT`, `-TRADITION` | demo-sites.visual.js (eigener CI-Job „Demo-Webseiten“, frische Installation): je Set 19 Seitentypen × 1440/1024/768/390 px (Status, Überlauf, fremde Hosts, kaputte Bilder, statische Startseite), bei 1440/390 px axe, eine H1, Ebenen und Pixelvergleich (Datumsangaben abgedeckt); danach Entfernen ohne Reste. Lokal 4 × 76 Aufnahmen bestanden; Baseline aus der CI |
| `T-MAN-DESIGN-REVIEW` | Bewertungsbögen `docs/designs/abnahme/` von Claude vorausgefüllt (Sichtprüfung der Ganzseiten-Bilder, emuliert); **Bewertung durch den Auftraggeber offen** |
| Vergleich Tradition ↔ Referenz (A04.61, ohne eigene Test-ID) | `tools/migration/wir-mittendrin/compare.mjs`: 9 Referenzseiten × 4 Breiten, 16 Messpunkte, ±2 px bzw. Farben exakt; 354 → 32 Abweichungen, alle erklärt (`docs/designs/tradition.md` §13a) |
| `T-E2E-MODE-SWITCH` (A06.15) | PHPUnit KernelFeaturesTest `test_responsive_and_state_editing_only_in_expert_mode`: im Einsteigermodus `responsiveEditingEnabled` und `blockStatesEditingEnabled` aus, im Expertenmodus WordPress-Standard; gespeicherte Werte je Gerät wirken weiter im Frontend |
| `T-UNIT-EVENT-RECURRENCE` (Nachtrag Zeitangabe) | PHPUnit EventsTest `test_when_adds_uhr_only_for_24_hour_format`: „Uhr“ nur beim 24-Stunden-Format (vorher „3:00 pm Uhr“) |
| Statische Prüfungen | `npm run check` (Systemvoraussetzungen, Kernel, theme.json, Vorschaubilder, Manifest-Texte, Kontrast, Backlog), lint:js, lint:css, PHPCS (0 Fehler), PHPStan (0 Fehler), PHPUnit 290 Tests, Vitest 87 Tests, E2E Chromium 106 Tests |
| Abschluss 0.9.0: unzuverlässige Tests | `T-VIS-SITE-*`: Suchtreffer nach Titel sortiert (Reihenfolge bei gleicher Relevanz zufällig; Referenzbilder der Suche aus Lauf 46286070481). `T-E2E-FORM-BUILDER`: neuer Feldblock ausdrücklich ausgewählt (Firefox). `T-E2E-IMPORT-EXPORT`: Häkchen erst nach dem Laden gezählt (WebKit). Danach alle Engines grün (Lauf 46299236219) |
| `T-USER-*` (Runde 1 und 2), `T-MAN-SCREENREADER`, `T-MAN-MOBILE-DEVICES`, `T-MAN-DESIGN-REVIEW` (Bewertung) | **nicht durchgeführt** – Unterlagen auf 0.9.0 gebracht |

## Ergebnisse Teilphase 7b-1 (29.11.2026): Entwürfe der Werkzeugleiste

Geprüft wurden nur die klickbaren Entwürfe (`docs/ux/werkzeugleiste/`, `docs/ux/entwurf/`), nicht das Produkt. Lokal in Chromium, **emuliert**; Vorlesen mit **nachgebildeter** Sprachausgabe.

| Test | Umfang des Nachweises |
|---|---|
| `T-MAN-TOOLBAR-CONCEPT` | vorbereitet: Konzept, ADR-035 und Entwürfe liegen zur Freigabe 16 vor; **Freigabe ausstehend** |
| UX-Tests (`tests/ux/werkzeugleiste.spec.js`, `tests/ux/entwurf.spec.js`) | 185/185: Leiste in 4 Designs × 4 Varianten × 3 Breiten ohne schwere axe-Verstöße, ohne Überlauf und Skriptfehler; Tastaturablauf; Sitzung, „merken“, gesperrter Speicher, Zurücksetzen; Kontrast dunkel; Sprachfassungen; Vorlesen (lokal, nur online, online nach Rückfrage); ohne JavaScript; neuer Verwaltungsbildschirm in 4 Breiten × 2 Modi |
| `T-UNIT-TOOLBAR-*`, `T-E2E-TOOLBAR-*`, `T-A11Y-TOOLBAR`, `T-VIS-TOOLBAR`, `T-PERF-TOOLBAR`, `T-SEC-TOOLBAR-PRIVACY` | **nicht durchgeführt** – gelten für das Produkt (7b-2); die Entwurfstests nehmen die Abläufe vorweg |
| `T-MAN-TOOLBAR-SCREENREADER`, `-ZOOM`, `-BROWSERS` | **nicht durchgeführt** (Phase 8) |
| CI-Job „UX-Entwürfe“ | Lauf 46306967172 fehlgeschlagen (Dateien durch `.gitignore` ausgeschlossen), nach Fix Lauf 46308039796: 17/17 Jobs grün |


## Ergebnisse Teilphase 7b-2 (29.11.2026): Barrierefreiheits-Werkzeugleiste, Version 0.10.0

Lokal auf der Testumgebung (WordPress 7.1.5, PHP 8.3, SQLite) und in der CI (Lauf 46331957216: 17/17 Jobs grün; Referenzbilder aus Lauf 46328662399). Alle Browser-Tests laufen **emuliert** (Playwright: Chromium, Firefox, WebKit); Vorlesen mit **nachgebildeter** Sprachausgabe.

| Test | Umfang des Nachweises |
|---|---|
| `T-UNIT-TOOLBAR-SETTINGS` | PHPUnit `ToolbarTest` (11 Tests): Abschnitt und Standards (aus, Smartphone im Menü, nur lokale Stimmen), Schema lehnt ungültige Werte ab, keine Ausgabe wenn aus, Markup und Kopf-Skript (≤ 1 KB) wenn an, Varianten an den Einhängestellen, abgeschaltete Funktionen fehlen, Farben nur als Tokens, Sprachlinks ohne Vortäuschen, `<noscript>`-Links, Vorschau zeigt die Leiste auch wenn aus |
| `T-UNIT-TOOLBAR-ASSISTANT` | PHPUnit `ToolbarAssistantTest` (6): Kontrastformel, Hinweis „aus“ ohne Einfluss auf die Einrichtung, Funktionen und „kein WCAG-Nachweis“, fehlende Sprachfassung, schwache Farben, nur mit Recht „Gestalten“; Vitest `checks.test.js` (feste Höhen, Bedienelemente ohne Namen, iframe ohne Titel) |
| `T-UNIT-TOOLBAR-LANGVERSIONS` | PHPUnit `LanguageVersionsTest` (4): Meta und Rechte, Fassungen und Rückverweis, nur veröffentlichte Seiten, Selbstverweis ignoriert, Block und automatischer Rückverweis |
| `T-UNIT-TOOLBAR-SPEECH` | Vitest `toolbar.test.js` (11): nur lokale Stimmen in der Seitensprache, Online nur wenn erlaubt, lange Absätze an Satzgrenzen; Speicher: Sitzung, merken, gesperrt, alte Daten, Zurücksetzen |
| `T-E2E-TOOLBAR-VARIANTS` | 4 Varianten × 4 Designs × 1440/390 px (Chromium; Firefox und WebKit mit Design Gemeinschaft): sichtbar, Bedienfeld öffnet, kein Überlauf, keine Skriptfehler; Smartphone-Eintrag im Menü und Schaltfläche am Rand mit Abstand |
| `T-E2E-TOOLBAR-KEYBOARD` | Öffnen mit Enter, Fokus im Bedienfeld, Escape schließt mit Fokus zurück, Schalter mit Leertaste, Ansage in der Live-Region |
| `T-E2E-TOOLBAR-FONTSIZE` | Stufen 125–200 % gemessen (Wurzelschrift), kein Überlauf bei 1440 und 390 px, Menü-Button ab 150 % |
| `T-E2E-TOOLBAR-CONTRAST` | Kontraste im Browser gemessen (`packages/contrast`): Text, Links und Infoleiste ≥ 7 : 1 in hell, dunkel, gelb; Links unterstrichen; Bilder ohne Filter; axe je Modus (Chromium); Kontrastdesign des Systems blendet die Modi aus |
| `T-E2E-TOOLBAR-READING` | Zeilen-, Buchstaben-, Wortabstand gemessen (1,8 / 0,12 em / 0,16 em), Links hervorheben, Leselinie, Bewegung aus hält den Slider an, kombiniert mit 150 % ohne Überlauf |
| `T-E2E-TOOLBAR-SPEECH` | nachgebildete `speechSynthesis`: liest Hauptinhalt ohne Leiste/Navigation mit lokaler Stimme, Steuerung erscheint, Ende bei `pagehide`; nur Online-Stimme → Hinweis, nichts gesprochen; Online erlaubt → erst nach Rückfrage |
| `T-E2E-TOOLBAR-PERSIST` | Sitzung über Seiten, neuer Tab ohne Wahl, „merken“ dauerhaft, Zurücksetzen löscht beide Speicher, gesperrter Speicher ohne Fehler |
| `T-E2E-TOOLBAR-NOJS` | ohne JavaScript keine Leiste, Link zur Informationsseite in Leichter Sprache vorhanden |
| `T-E2E-TOOLBAR-LANGUAGE` | Feld im Editor, Zuordnung, Links in Leiste und Bedienfeld, Rückverweis auf der Fassung |
| `T-E2E-TOOLBAR-ADMIN` | Bereich in beiden Modi, Vorschau mit Leiste, Einschalten und Veröffentlichen, Rückfrage bei schwachem Kontrast, Hinweis in der Übersicht, Suche/Übersicht/Export (Chromium, Firefox, WebKit) |
| `T-A11Y-TOOLBAR` | axe ohne schwere Verstöße: Varianten in allen Designs (1440/390), Kontrastmodi; Verwaltung inkl. neuem Bereich in 4 Breiten × 2 Modi (`a11y.spec.js`) |
| `T-SEC-TOOLBAR-PRIVACY` | Anfragen mitgeschnitten: nur der eigene Host, kein Cookie, Speicher leer bis zur Wahl, kein `localStorage` ohne Häkchen |
| `T-VIS-TOOLBAR` | Bildvergleich `toolbar.visual.js`: 4 Designs × 5 Breiten, Bedienfeld 1440/390, dunkel mit 200 %; Referenzbilder aus der CI (`[visual-baseline]`) |
| `T-PERF-TOOLBAR` | **teilweise:** Größenbudget automatisiert (`tools/check-toolbar-budget.mjs`: Kopf-Skript 818 B, CSS 3,9 KB, JS 4,0 KB gzip), nichts geladen wenn aus (E2E); Lighthouse **nicht durchgeführt** (Phase 8) |
| OE-11 (Hauptmenü) | E2E „Hauptmenü“: 4 Menüpunkte bleiben, 11 Menüpunkte → Menü-Button, ohne JavaScript Umbruch |
| `T-MAN-TOOLBAR-CONCEPT` | Freigabe 16 (29.11.2026) |
| `T-MAN-TOOLBAR-SCREENREADER`, `-ZOOM`, `-BROWSERS` | **nicht durchgeführt** (Phase 8) |
| Gesamte E2E-Suite Chromium | 119/119 bestanden (lokal), neue Specs zusätzlich in Firefox und WebKit |

## Ergebnisse Änderung W-1 (30.11.2026): Schnellfunktion „Vorlesen“, Version 0.10.1

Lokal auf der Testumgebung (WordPress 7.1.5, PHP 8.3, SQLite) und in der CI (Kontrolllauf 46374354417: 17/17 Jobs grün; Referenzbilder aus Lauf 46369518398), **emuliert** (Playwright: Chromium, Firefox, WebKit) mit **nachgebildeter** Sprachausgabe.

| Test | Umfang des Nachweises |
|---|---|
| `T-E2E-TOOLBAR-SPEECH` | zusätzlich: Schnellfunktion der Leiste mit Tastatur, Fokus bleibt, Bedienfeld bleibt zu, Ansagen; Pause/Fortsetzen ohne Neustart; Öffnen und Schließen von „Alle Hilfen“ unterbricht nicht; Status in Leiste und Bedienfeld gleich (Pause, Stopp, Tempo); Springen in der Pause; Ende und Fehler → „Vorlesen“; Hinweise ohne API und ohne Stimme in der Leiste; Online-Rückfrage im Bedienfeld; konstante Breite in vier Designs (≤ 1 px); axe (Chromium). Werkzeugleisten-Specs 54/54 in drei Browsern |
| `T-UNIT-TOOLBAR-SETTINGS` | PHPUnit `ToolbarTest` (12): zusätzlich Markup der drei Zustände, Symbole, Hinweiszeile, nur in der Variante „Leiste“ |
| `T-PERF-TOOLBAR` | Größenbudget: CSS 4093 / 4096 B, JS 4,4 / 6 KB gzip |
| `T-MAN-TOOLBAR-SCREENREADER`, `-BROWSERS` | **nicht durchgeführt** (Phase 8): Ansage des wechselnden Namens und echte Stimmen |

## Ergebnisse Änderung K-1 (30.11.2026): Kopfbereich beim Scrollen, Version 0.10.2

Lokal auf der Testumgebung (WordPress 7.1.5, PHP 8.3, SQLite) und in der CI (Kontrolllauf 46385603937: 17/17 Jobs grün; Referenzbilder aus Lauf 46381174260). Alle Browser-Tests laufen **emuliert** (Playwright: Chromium, Firefox, WebKit).

| Test | Umfang des Nachweises |
|---|---|
| `T-E2E-HEADER-STICKY` | `sticky-header.spec.js` (5 Tests, 3 Browser): Höhe nie größer als oben, Richtwerte bei 1440 px, Logo und Navigation mittig, nichts abgeschnitten, kein Sprung (±1 px), zurück nach oben – in 4 Designs (Firefox/WebKit: 2) × 1440/1024/390 px × mit/ohne Banner; Sprungmarke mit und ohne Logo, Tastaturfokus; Adminleiste (1440 und 390 px), mitlaufende Werkzeugleiste, „aus“; 200 % + Kontrast dunkel + reduzierte Bewegung; Einstellungen und Vorschau in der Verwaltung; axe |
| `T-UNIT-HEADER-STICKY` | PHPUnit `StickyHeaderTest` (5): Einstellungen im Expertenmodus mit Designstandard, Schemaprüfung, Körperklassen, Skript nur bei fixiertem Kopf, Tokens in allen Designs, keine festen Höhen und kein Abschneiden im CSS |
| `T-VIS-HEADER-STICKY` | `sticky-header.visual.js`: 4 Designs × 1440/1024/390 px im gescrollten Zustand; Referenzbilder aus der CI |
| E2E gesamt | Chromium lokal 129/129; CI in drei Browsern grün |
| `T-MAN-*` (echte Geräte, Screenreader, Zoom 400 %) | **nicht durchgeführt** (Phase 8) |

## Ergebnisse Nachbesserungen 0.10.3 (30.11.2026): Freigaben 15 und 18

Lokal auf der Testumgebung (WordPress 7.1.5, PHP 8.3, SQLite) und in der CI (Kontrolllauf 46436345614: 17/17 Jobs grün; Referenzbilder aus den Läufen 46403421267 und 46413660793). Alle Browser-Tests laufen **emuliert** (Playwright: Chromium, Firefox, WebKit).

| Test | Umfang des Nachweises |
|---|---|
| `T-UNIT-*` (PHPUnit) | 323/323. Neu: `TableCardsTest` (4): Stil, Spaltenköpfe als `data-label`, `colspan`, andere Tabellen unverändert. `DemoTest` (+2): unveränderter Beispielbeitrag wird beim Import Entwurf und beim Entfernen wieder veröffentlicht, mit ursprünglicher Änderungszeit; ein bearbeiteter Beispielbeitrag bleibt unberührt |
| `T-VIS-SITE-*` | `demo-sites.visual.js` ergänzt: Tradition-Menü mit 5 Punkten in einer Zeile bei 1440 px; H1 mit „außen“ bei 390 px ohne Trennung; Mitgliedsbeiträge als Karten bei 390 px ohne seitliches Scrollen; „Hello world!“ nach Import Entwurf, nach Entfernen veröffentlicht. Seitenaufruf jetzt mit Zeitgrenze 90 s und einem zweiten Versuch, jeder weitere Schritt mit 60 s; ein hängender Schritt meldet Namen und offene Anfragen. Anlass: Lebensfreude hing in den Läufen 46424584418 und 46429641741 je 20 Minuten an wechselnden Seiten, lokal und im Lauf 46436345614 nicht; Ursache offen (Phase 8) |
| `T-VIS-PATTERNS` (Formulare, forms.visual.js) | Formular-Fehlerseite: erst warten, bis der Kopf gemessen ist, dann die Fehlerübersicht gezielt in den Blick scrollen (Zeitfehler im Lauf 46408717524) |
| Bildvergleich gesamt | 296 geänderte Referenzbilder durchgesehen: alle erwartet (Zeilenumbrüche durch die Silbentrennung, Karten, Tradition-Menü, Demo-Beitragslisten ohne „Hello world!“) |
| E2E gesamt | Chromium lokal 128/129 (der eine Fehlschlag ist ein Zustand der lokalen Umgebung, allein und in der CI grün); CI in drei Browsern grün |
| `T-MAN-*` (echte Geräte, Screenreader, Zoom 400 %) | **nicht durchgeführt** (Phase 8) |

## Ergebnisse Importpaket 0.10.3.1 (30.11.2026): Einfache und Leichte Sprache

Ohne neue Test-ID: Werkzeuge des Importpakets, Nachweis in `docs/migration/import-bericht.md` (Nachtrag 0.10.3.1). Teststatus: **automatisiert, emuliert** (Chromium, WP-CLI, frische Testinstallation). Keine Prüfung durch Menschen, keine Prüfgruppe für Leichte Sprache.

| Werkzeug | Umfang des Nachweises |
|---|---|
| `tools/migration/wir-mittendrin/check.mjs` | 39 Adressen in 1440/390 px (H1, Ebenen, axe, Überlauf, fremde Hosts); Links der Fassungen nur in derselben Sprachform; Rückverweis; Links der Werkzeugleiste; 20 Zuordnungen per REST; Menü und Startseite; 42 Inhalte im Editor gültig. Ergebnis: Fassungen ohne Befund. 8 Befunde axe `color-contrast` auf 4 Originalseiten, vorbestehend im Theme (Phase-8-Zwischenbericht A-1). Nachprüfung 01.12.2026 mit korrigiertem Theme und Import über den Verwaltungsbereich (`import-admin.mjs`): keine Befunde |
| `tools/migration/wir-mittendrin/ablauftest.sh` | 36 Prüfungen, bestanden: erneuter Import ohne Duplikate, bearbeitete Fassung bleibt beim Entfernen und wird wieder übernommen, „Als eigene Inhalte übernehmen“, „Sprachfassungen ergänzen“ nach einem Import mit 0.10.3 (Originale unverändert, keine neuen Medien), Entfernen mit Rücksetzen der Werkzeugleiste |

## Ergebnisse Phase 8, Pakete 8-0 bis 8-3 (30.11.2026, Zwischenstand)

Lokal (WordPress 7.1.5, PHP 8.3, SQLite) und in der CI (Lauf: siehe Zwischenbericht `docs/berichte/phase-8-zwischenbericht.md`). Alle Browser-Tests laufen **emuliert**. Manuelle Prüfungen und Nutzertests sind **nicht durchgeführt**; sie werden vom Auftraggeber organisiert (Freigabe 19, Matrix `docs/tests/manuell.md`).

| Test | Umfang des Nachweises |
|---|---|
| `T-SEC-PREVIEW` | `SecurityAuditTest`: Vorschau nur mit Anmeldung, `edit_theme_options` und gültigem Nonce; Klasse der Scroll-Vorschau ohne gültige Vorschau wirkungslos |
| `T-SEC-NONCE-CSRF` | `SecurityAuditTest`: Reihenfolge ändern nur mit Nonce und Recht (die einzige schreibende Admin-Aktion; keine AJAX-Aktionen) |
| `T-SEC-XSS` | `SecurityAuditTest`: alle dynamischen Blöcke von Theme und Plugin mit Angriffswerten in jedem Text-Attribut |
| `T-SEC-PERSON-DATA` | zusätzlich `SecurityAuditTest::test_s1_…`: Kontaktdaten nicht über die Blockbindung `core/post-meta` (Befund S-1) |
| `T-SEC-DEPS`, `T-SEC-SECRETS` | CI-Job „Sicherheit“: `composer audit`, `npm audit --omit=dev`, `tools/check-secrets.mjs`; Secret-Scan der ZIPs im Paket-Job |
| `T-SEC-UPDATE-SIGNATURE` | zusätzlich: eigene Pakete nur über HTTPS, kein Zurückstufen (`SignatureVerifierTest`) |
| `T-MAN-SEC-AUDIT` | durchgeführt durch Claude (Freigabe 19, kein externer Audit): `docs/berichte/phase-8-sicherheitsaudit.md`, 0 kritisch/hoch, 1 mittel, 3 niedrig – alle behoben |
| `T-PERF-LIGHTHOUSE` | `tools/perf/lighthouse.mjs`, 32 Messungen (emuliert): Computer 98–100; mobil 9 von 16 Seiten mit LCP über 2,5 s. Protokoll `docs/berichte/phase-8/lighthouse-messung.md`; CI-Job „Performance“ (nicht blockierend) |
| `T-PERF-BUDGET-ASSETS` | aus derselben Messung: JS 22–28 kB, CSS 16–25 kB (gzip) auf allen Seiten |
| `T-PERF-HERO-IMAGE` | `HeroImageTest` (3): erstes Cover-Bild mit `fetchpriority="high"`, ohne `loading`, mit `srcset`; danach Laden bei Bedarf |
| `T-E2E-THEME-SWITCH`, `T-E2E-PLUGIN-DEACTIVATE` | zusätzlich Modulanteil: `datenerhalt.spec.js` (Projekte, Personen, Sprachfassung, SEO-Beschreibung unverändert) |
| `T-E2E-GALLERY` (Teil Bildhöhen) | `galerie-bildhoehen.spec.js`: Raster, Kacheln, Masonry, Collage, waagerecht mit Bild-IDs und Bildunterschriften bei 390 und 1440 px; jedes Bild höher als 20 px, Masonry und Raster (Smartphone) im eigenen Format, Kacheln quadratisch. Gegenprobe ohne die Korrektur: schlägt fehl (Befund G-1) |
| `T-A11Y-CONTRAST` (Teil Markenwort) | `tools/check-contrast.mjs`: zusätzlich Markenwort in Überschriften auf „Abschnitt alternativ“; 244 Paare, 0 Fehler. Gegenprobe ohne Tradition-Token: 1 Fehler (2,85 : 1, Befund A-1) |
| `T-E2E-TOOLBAR-LANGUAGE` (Schnelllinks, 01.12.2026) | `toolbar.spec.js` in Chromium, Firefox und WebKit: nur Einfach, nur Leicht, beide (Reihenfolge Leicht, Einfach), keine; Entwurf und Papierkorb nicht als Link; auf der Fassung nur „Ausführliche Fassung“; Tab erreicht beide Schnelllinks mit sichtbarem Fokus; 200 % Text: sichtbar, nichts abgeschnitten, kein Überlauf; 320 und 390 px: beide im Menü „Hilfen“, Fokus sichtbar, kein Überlauf. `ToolbarTest` (PHPUnit): dieselben Fälle plus privat, gelöscht, Informationsseiten. Gegenprobe ohne Änderung: beide schlagen fehl |
| `T-MAN-EXTREME-CONTENT` (automatisierter Teil) | `extremdaten.spec.js` bei 390 und 1440 px: langer Titel und Wort, fehlendes Bild, breite Tabelle, 40 Projekte, viele Beiträge, leeres Archiv, Suche ohne Treffer. Befund: überlange Wörter im Fließtext (1591 px Überlauf) → `overflow-wrap` behoben |

## Ergebnisse Paket 8-1 (01.12.2026): Nachweis-Abgleich, Lücken, Update-Test

Lokal (WordPress 7.1.5, PHP 8.3, SQLite) und in der CI; Kontrolllauf **46668063631 grün** (alle Pflicht-Jobs, Läufe: Zwischenbericht §7.4). Alle Browser-Tests laufen **emuliert** (Chromium, Firefox, WebKit). Manuelle Prüfungen, echte Geräte und Nutzertests sind **nicht durchgeführt** (8-4 bis 8-6).

**Nachweis-Abgleich** (`tools/projekt/check-testnachweise.py`, in `npm run check` und CI): 229 automatisierte Tests – 212 belegt, 9 teilweise (Lücke je ID in `docs/tests/nachweise.json`), 6 Phase 9, 2 zurückgestellt (T-PERF-CACHE → 8-5; T-UNIT-MIGRATION-SCHEMA → Frage zur Freigabe 21), **0 ohne Nachweis**. Vorher hatten 93 automatisierte Tests keinen Ergebnisnachweis, 59 davon kamen im Testcode nicht vor. Die Statusspalte in §4 folgt diesem Abgleich und dem Kontrolllauf.

Korrektur: Seit Phase 3 stand in der Statustabelle (§2) „geplant“ statt „automatisiert – bestanden“ (Ersetzungsfehler, Commit b3b6103).

| Test | Umfang des Nachweises |
|---|---|
| `T-UNIT-NO-HARDCODE` | `tools/check-no-hardcode.mjs`: keine Adresse, Bankverbindung, Steuernummer, E-Mail-Adresse und Einrichtung des Referenzvereins in Theme, Plugin, Paketen (654 Dateien); Ausnahme Design „Tradition“ (Name). Befund: Beispiel-BIC in einer Fehlermeldung war die des Vereins → ersetzt |
| `T-UNIT-LICENSE-REGISTER` | `tools/check-licenses.mjs`: 261 Mediendateien, 2 mitgelieferte Bibliotheken, 45 Abhängigkeiten gegen `docs/projekt/lizenzen.md`. Befund: 6 Dateien und 25 Abhängigkeiten fehlten → ergänzt |
| `T-UNIT-HOOKS-DOC` | `tools/check-hooks-doc.mjs`: 39 Hooks mit eigenem DocBlock, 46 REST-Routen mit DocBlock (Aufruf oder registrierende Methode), Referenz `docs/entwickler/hook-referenz.md` aktuell. Befund: 8 Hooks ohne DocBlock → ergänzt |
| `T-UNIT-I18N` | CI-Job „Pakete“: `npm run i18n` ergibt keine fehlende de_DE-Übersetzung, POT/PO unverändert (bis auf das Datum) |
| `T-UNIT-HELP-INDEX` (teilweise) | `CompletenessTest`: jede der 140 Einstellungen mit Beschriftung und Hilfetext. Befund: 32 ohne Hilfetext → ergänzt. Lücke: `help_anchor` nirgends gesetzt (Frage zur Freigabe 21) |
| `T-UNIT-SEARCH-SETTINGS` | Vitest `admin-ui.test.js`: Suche findet auch Hilfetexte, Beschriftung zuerst. Befund: Hilfetexte wurden nicht durchsucht → behoben (Gegenprobe ohne Änderung: schlägt fehl) |
| `T-UNIT-CAPABILITIES`, `T-UNIT-ORG`, `T-UNIT-ESCAPING`, `T-SEC-SQLI`, `T-E2E-BREADCRUMBS` | `CompletenessTest`: keine neuen Rollen, Rechte je Inhaltstyp und Rolle vollständig; neuere Kernkopie gewinnt (0.10.3 vor 0.9.0, kein Textvergleich); alle Templates, Template-Teile und über 100 Muster mit Angriffswerten in den Vereinsdaten maskiert; fünf SQL-Injection-Werte an Terminabfragen, REST, Kalender und Suche ohne Datenbankfehler und ohne Datenänderung; Brotkrumen für Seite mit Eltern, Beitrag, Projekt, Termin, Person, keine strukturierten Brotkrumen auf Start, Archiv, Suche, 404 |
| `T-UNIT-DESIGN-MANIFEST` (teilweise) | `CompletenessTest`: Design per Filter registrierbar. Lücke: kein formales Schema für design.json |
| `T-UNIT-OPTIMISTIC-LOCK` (teilweise) | `SettingsRestTest`: jeder Einstellungsbereich, PATCH/Veröffentlichen/Verwerfen/Zurücksetzen ohne ETag 428, veraltetes ETag 409, nichts verändert. Lücke: Design-Entwurf ohne If-Match (Konflikt beim Veröffentlichen) |
| `T-UNIT-REGISTRY-DRAFT`, `T-UNIT-DOWNLOADS` | Basis-Revision und Sicherung beim Veröffentlichen; Datum des Downloads aus der Mediathek |
| `T-E2E-ACCORDION-TABS`, `T-A11Y-ACCORDION-TABS` | `akkordeon-tabs.spec.js` (3 Browser): Maus und Tastatur, manuelle Aktivierung der Registerkarten, ohne JavaScript alles lesbar, axe offen und geschlossen. **Befund:** ohne JavaScript waren alle Inhalte verborgen → `inc/Design/NoScript.php` (Gegenprobe: schlägt fehl) |
| `T-E2E-PREVIEW-UNPUBLISHED` | `vorschau-entwurf.spec.js`: Entwurf in der Übersicht → Editor mit Seitenaufbau → Vorschau im neuen Tab; ohne Anmeldung keine Vorschau, 404 |
| `T-E2E-CHILD-THEME` | `kind-theme.spec.js` mit Testvorlage: Vorlage, Stylesheet und theme.json des Kind-Themes wirken, übrige Vorlagen, Kopf, Fuß und Verwaltung vom Eltern-Theme, keine JS-Fehler, kein PHP-Fehler |
| `T-VIS-RTL` | `rtl.spec.js`: vier Designs bei 320, 390, 1440 px mit `dir="rtl"` ohne Überlauf, nichts außerhalb, Text rechtsbündig; Aufnahmen gesichtet |
| `T-A11Y-ZOOM`, `T-A11Y-TARGET-SIZE`, `T-A11Y-FOCUS`, `T-A11Y-KEYBOARD` | `a11y-durchlauf.spec.js`, vier Designs: Textabstände nach WCAG 1.4.12 bei 320/1440 px ohne Überlauf und Abschneiden; 44 × 44 px für Menü-Knopf, Hilfen, Schaltflächen, 24 × 24 px sonst; Fokusrahmen ≥ 2 px an jedem Tab-Halt; keine Tastaturfalle, Umschalt+Tab zurück zum Anfang (ohne Gegenprobe) |
| `T-A11Y-NAV` | `seiten.spec.js`: Untermenü am Computer per Tab, Enter, Escape, Fokus zurück; benannte Menüs. **Befund:** Hauptmenü ohne Namen, Fußmenü „ 2“ → „Hauptmenü“, „Menü im Fußbereich“ |
| `T-E2E-PLUGIN-NO-THEME` | `plugin-fremdes-theme.spec.js`: Twenty Twenty-Five, Slider weiterschalten, Spendenbox, Kalender Monat wechseln, Projekt-Übersicht und -Seite, eigenes Menü |
| `T-E2E-MEMBERSHIP` | `mitgliedschaft.spec.js`: Mitgliedsarten, Anfrage ohne JavaScript absenden mit E-Mail an den Verein, Antrag mit mehr Pflichtfeldern und Hinweis „verbindlich“ |
| `T-E2E-DESIGN-CUSTOM-PARTS` | `design-system.spec.js`: angepasster Kopf- und Fußbereich je Design (wie im Website-Editor gespeichert), Zurücksetzen |
| `T-PERF-HERO-IMAGE` (P-6), `T-PERF-LIGHTHOUSE` | `HeroImageTest`: hohe Priorität nur im ersten Abschnitt (Gegenprobe: 3 Tests schlagen fehl); Lighthouse nach P-5/P-6: 26 von 32 Messungen im Budget, alle Scores ≥ 92 (`docs/berichte/phase-8/lighthouse-messung-8-1.md`) |
| Update 0.9.0 / 0.10.3 → aktuell (A43.28, A46.34, automatisierter Teil) | `tools/update-test/`, CI-Job „Update-Test“: Demo, eigene Inhalte, 87 bzw. 111 geänderte Einstellungen, verschlüsselte Einsendung, Sprachfassung (ab 0.10.0); nach dem Ersetzen 2 847 bzw. 2 944 Einzelwerte unverändert, Einsendung lesbar, neuer Bereich „Werkzeugleiste“ auf Standard (aus), 10 Seiten je Stand ohne Fehler, PHP-Protokoll leer. Gegenprobe mit verfälschtem Ergebnis: erkannt |

## Ergebnisse Freigabe 21 (Teil) (01.12.2026): Teilnachweise geschlossen

Kontrolllauf **46718616302 grün** (alle Pflicht-Jobs). Alle Browser-Tests laufen **emuliert**.

| Test | Nachweis |
|---|---|
| `T-E2E-PUBLISH-GUARD` | `veroeffentlichungsschutz.spec.js`: <br>– 43 Aktionen auf 23 Verwaltungsbildschirmen; alle schreibenden Anfragen werden abgefangen. <br>– Keine Veröffentlichung oder Löschung ohne Bestätigung; „Veröffentlichen“ fragt nach. <br>`PublishGuardRoutesTest`: alle 35 schreibenden Routen eingeordnet, alle 22 Live-Routen in der E2E-Prüfung |
| `T-UNIT-BUILD-ZIP` | CI: zweimal bauen, gleiche Prüfsummen. `tools/check-zip.mjs`: <br>– 892 Dateien in zwei ZIPs; <br>– keine Entwicklungsdateien; <br>– alles aus dem Repository oder `build/`; <br>– Prüfsumme wie Begleitdatei. <br>Gegenprobe erkennt Testdatei, fremde Datei und Prüfsumme |
| `T-UNIT-CARD-EXCERPT` | `CardExcerptTest`: Auszug auf Wortgrenze (20 Wörter), Umlaute, Ł/Ž, überlanges Wort ganz, Titel und Datum ungekürzt, kurzer Text ohne Auslassung |
| `T-UNIT-DESIGN-MANIFEST` | `schemas/design.schema.json`, geprüft in `check-theme-json.mjs` (Gegenprobe: 3 Fehler erkannt). `DesignManifestTest`: ungültige Designs aus dem Filter verworfen, kaputtes design.json ergibt Standardwerte mit Warnung |
| `T-UNIT-PATTERN-LINT` | `tools/check-patterns.mjs`: 206 Dateien, 1800 Blöcke. Markup geschlossen; Farben und Schriftgrößen nur über Tokens; Pixel nur in Layoutmaßen (Gegenprobe: 6 Verstöße erkannt) |
| `T-UNIT-REQUIREMENTS-SYNC` | `check-requirements.mjs` prüft auch Angaben zur Mindestversion in README und docs/ (Gegenprobe erkannt). Berichte, ADRs und Backlog sind ausgenommen |
| `T-VIS-TRAD-COMPARE` | CI-Job „Tradition-Vergleich“: Demo Tradition gegen die Referenzaufnahmen aus Phase 1b, Überlagerungsbilder als Artefakt; scheitert bei neuen Abweichungen (104 bekannte, eigene Demo-Inhalte). Mit Vereinsinhalten nur lokal und nur auf Anfrage des Auftraggebers (`compare-ci.sh`, 59 bekannte Abweichungen; Entscheidungen 01.12.2026) |
| `T-UNIT-HELP-INDEX` | `CompletenessTest`: jede Einstellung mit Beschriftung und Hilfetext; `help_anchor` entfallen (Freigabe 21 Teil) |
| `T-UNIT-OPTIMISTIC-LOCK` | wie 8-1; Design-Entwurf: Prüfung beim Veröffentlichen genügt (Freigabe 21 Teil) |
| `T-PERF-FONTS` | `FontSubsetsTest` und `schriften-teilmengen.spec.js` (3 Browser): Latin und Latin-Ext getrennt, nur Latin vorgeladen, Ext lädt nur bei Bedarf |
| `T-E2E-TOOLBAR-LANGUAGE` | zusätzlich: kein Abstand zwischen Leiste und Kopfbereich (Befund V-10; Gegenprobe 24 px) |

Zurückgestellt: `T-UNIT-MIGRATION-SCHEMA`, bis zur ersten Änderung des Datenformats.

Hinweis T-PERF-LIGHTHOUSE: LCP mobil auf drei Demo-Seiten knapp über 2,5 s; mit Zustimmung belassen (BE-15). Der Job „Performance“ ist dauerhaft berichtend.
