# ADR-002: Kompatibilität (WordPress-, PHP- und Browser-Mindestversionen)

| Feld | Wert |
|---|---|
| Status | **entschieden** (28.11.2026, Zustimmung Auftraggeber): Minimum WordPress 7.1, PHP 8.3; Matrix gemäß `docs/projekt/kompatibilitaet.md`, Abschnitt 4 |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme, Plugin, CI, Dokumentation, Installationspakete |

## Kontext

- PA 3 verlangt, die zum Entwicklungszeitpunkt aktuellen stabilen WordPress- und PHP-Versionen zu ermitteln und eine nachvollziehbare Kompatibilitätsmatrix zu definieren.
- E10 verlangt die Verifikation der Mindestversionen und aller benötigten WordPress-Funktionen an **offiziellen Primärquellen**, eine nachvollziehbare Entscheidung zwischen Fallback und Anhebung der Mindestversion sowie konsistente Angaben in Dokumentation und Installationspaketen.
- Faktenlage zum Planungszeitpunkt (Plan 1, 2): wordpress.org und php.net waren nicht erreichbar; die Versionsangaben stammen aus einer Websuche vom 27.11.2026 und sind **noch nicht an Primärquellen geprüft**.

## Ergebnis der Verifikation (Phase 1b, 27.11.2026)

Die Prüfung an Primärquellen (`docs/projekt/kompatibilitaet.md`, `docs/projekt/core-funktionen.md`) ergibt folgende Änderungen am Vorschlag:
- **Minimum WordPress 7.1 statt 7.0:** Tabs-Block und öffentliche Icon-API gibt es erst ab 7.1. Ein Fallback auf 7.0 bräuchte ein zweites Datenmodell, was die Entscheidungsregel ausschließt. Ab dem Release von 7.2 (geplant 08.12.2026) deckt die N-1-Regel 7.2 und 7.1 ab.
- **PHP 8.3 als Minimum bestätigt.** Getestet blockierend: 8.3, 8.4, 8.5. PHP 8.6 (erschienen 19.11.2026) läuft als nicht blockierender Job, bis WordPress die Unterstützung listet.
- **Datenbank-Empfehlung:** MySQL 8.4 LTS+ bzw. MariaDB 10.11 LTS+. MySQL 8.0 und MariaDB 10.6 haben 2026 ihr Support-Ende erreicht.
- **Korrektur der Begründung:** Der „Grid-Block“ ist kein neuer 7.0-Block (Layout-Typ `grid` seit 6.3); beim Cover-Block ist in 7.0 nur das eingebettete Video neu.

Die folgende Entscheidung ist der **ursprüngliche Vorschlag**. Maßgeblich ist die Matrix in `kompatibilitaet.md`, Abschnitt 4.

## Entscheidung (ursprünglicher Vorschlag)

| Komponente | Minimum | Getestet (CI) |
|---|---|---|
| WordPress | **7.0** | 7.0, 7.1, 7.2 (nach Release) + aktuelles Gutenberg-Plugin als „Vorschau“-Job; Unterstützung der aktuellen und der vorherigen Hauptversion (N-1) |
| PHP | **8.3** | 8.3, 8.4, 8.5 (+ 8.6, sobald verfügbar) |
| MySQL / MariaDB | wie WordPress-Core (5.5.5+); empfohlen MySQL 8.0+ / MariaDB 10.6+ | MariaDB LTS in wp-env |
| theme.json | Schema Version 3 (Prüfung gegen `schemas.wp.org` in Phase 2) | – |
| Browser | jeweils die letzten 2 Versionen von Chrome, Firefox, Edge, Safari (macOS/iOS), Chrome Android | Playwright: Chromium, Firefox, WebKit |

- **Begründung WordPress 7.0:** Laut Plan ab 7.0 verfügbar: Content-only-Bearbeitung für Patterns und Template Parts, Pattern Overrides für eigene Blöcke, Block-Sichtbarkeit, Grid-Block, Video im Cover-Block, PHP-only-Blockregistrierung (zu verifizieren).
- **Begründung PHP 8.3:** Für 8.2 endet der Sicherheitssupport (31.12.2026) vor dem ersten stabilen Release.
- **Entscheidungsregel** für Funktionen, die erst oberhalb des Minimums vorliegen: Fallback, wenn mit geringem Aufwand und ohne zweites Datenmodell möglich (Inhalte bleiben gültig, Funktion wird ausgeblendet oder eingeschränkt); sonst Anhebung des Minimums mit eigener ADR.
- **Eine Quelle:** Die Werte stehen genau einmal in `tools/requirements.json`. Daraus erzeugt der Build `Requires at least` / `Requires PHP` / `Tested up to` in `style.css`, Plugin-Header und `readme.txt` sowie die Systemvoraussetzungen in der Dokumentation. Eine CI-Prüfung schlägt bei Abweichungen fehl. Theme und Plugin prüfen die Voraussetzungen zur Laufzeit und zeigen verständliche Hinweise.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| PHP-Minimum 8.2 | verworfen: Sicherheitssupport endet laut Websuche am 31.12.2026, also vor dem ersten stabilen Release (Verifikation an php.net ausstehend) |
| WordPress-Minimum unter 7.0 | nicht vorgeschlagen: die oben genannten Core-Funktionen wären nicht verfügbar; jeweilige Fallbacks müssten gebaut werden. Wird nach der Verifikation in Phase 1b gemäß Entscheidungsregel neu bewertet |
| Versionsangaben in jeder Datei einzeln pflegen | verworfen: Inkonsistenzrisiko, widerspricht E10 (konsistente Angaben) |

## Konsequenzen

**Positiv**
- Moderne Core-Funktionen nutzbar, weniger Eigenentwicklung („Erst Core, dann Erweiterung, zuletzt Eigenentwicklung“, Plan 3).
- Konsistente Voraussetzungen in allen Artefakten durch eine Quelle und CI-Prüfung.

**Negativ / Risiken**
- Hosting mit älteren PHP- oder WordPress-Versionen ist ausgeschlossen.
- Die Annahmen stützen sich bis zur Verifikation auf Sekundärquellen; Abweichungen können das Minimum verschieben (Plan 25: Abhängigkeit von Core-Funktionen ab WP 7.0).
- CI-Matrix mit mehreren WP-/PHP-Versionen erhöht die Laufzeit.

## Offene Punkte und Validierung

- **Phase 1b (läuft):** Jede benötigte Core-Funktion wird mit Primärquelle (Dev Note auf make.wordpress.org, Block-Editor-Handbuch, Core-Quellcode des Tags) und Einführungsversion in `docs/projekt/core-funktionen.md` belegt. Prüfumfang laut Plan 2: Content-only-Bearbeitung, Pattern Overrides, Block Bindings (Bearbeitung im Editor), Block-Sichtbarkeit (pro Gerät?), Grid-, Accordion-, Tabs-, Breadcrumbs-Block, Icon-API, Section Styles, Interactivity API inkl. Router, `download_url()`-Signaturprüfung, Rollback von Auto-Updates, Font Library, AVIF; zusätzlich Echtzeit-Zusammenarbeit (Q3, ADR-022).
- Ergebnis: Kompatibilitätsmatrix bestätigt oder begründet angepasst (Abnahmekriterium Phase 1b). Danach Statuswechsel dieser ADR.
- WordPress 7.2 ist laut Websuche für den 08.12.2026 geplant; PHP 8.6 für etwa November 2026 angekündigt – beides zu bestätigen.
- Phase 2: theme.json-Schema gegen `schemas.wp.org` prüfen; `tools/requirements.json` und CI-Prüfung anlegen.

## Verweise

- Plan Abschnitte 1, 2, 3, 25, 26
- Projektauftrag Abschnitt 3; Ergänzung E10
- `docs/projekt/core-funktionen.md` (in Erstellung, Phase 1b)
- Verwandt: ADR-013, ADR-016, ADR-018, ADR-022
