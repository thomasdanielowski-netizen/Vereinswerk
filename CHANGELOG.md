# Changelog

Alle nennenswerten Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

Das Format basiert auf [Keep a Changelog](https://keepachangelog.com/de/1.1.0/), und dieses Projekt folgt [Semantic Versioning](https://semver.org/lang/de/).

## [Unreleased]

## [0.1.0] – 28.11.2026 (Entwicklungsstand Phase 2, nicht für den Produktivbetrieb)

### Added
- Theme `vereinswerk` 0.1.0: theme.json v3 mit semantischen Design-Tokens, Grund-Templates, Kopf-/Fußbereich, Verwaltungsbereich „Vereinswerk“ (Übersicht, Inhalte pflegen, Webseite gestalten, Webseite verwalten, Hilfe), Design-Manager (Wechsel mit Snapshots, Entwurf, Vorschau), Editor-Prototypen Seitenaufbau, Einsteigermodus und Vererbungsanzeige
- Plugin `vereinswerk-core` 0.1.0: Modul-Registry (Stubs), Einbindung in die Verwaltung, eigenes Menü bei fremdem Theme
- Gemeinsamer Kern: Einstellungs-Registry mit Entwurfsebene und optimistischem Sperren, Vereinsdaten mit IBAN-Prüfung und Block-Bindings, ausgeblendete Abschnitte, Update-Signaturprüfung (Ed25519), Datenschutz-Standards
- Deutsche Übersetzung (Du-Form) für alle Texte
- Entwicklungswerkzeuge: lokale WordPress-Umgebung (SQLite), PHPUnit (43), Vitest (11), Playwright-E2E (13) mit axe, reproduzierbarer ZIP-Build, Paketprüfung mit Theme Check/Plugin Check, CI (GitHub Actions)
- ADR-024 Test- und Entwicklungsumgebung, Spike-Ergebnisse in ADR-005/013/016/018/019/022, Entwicklerhandbuch, Phasenbericht 2

### Changed
- Minimum WordPress 7.1 (ADR-002); Nutzerszenario T-USER-22 ergänzt

## [Phase 1/1b] – 27.11.2026

### Added
- Phase 1b: Backlog (1.562 Einträge), Anforderungsmatrix, Testkatalog (257 Test-IDs), Konsistenzprüfung `tools/projekt/check-backlog.py`, Phasenbericht 1b
- Projektdokumentation Phase 1/1b:
  - Entwicklungsplan in freigegebener Fassung (`docs/entwicklungsplan.md`)
  - Projektauftrag sowie Ergänzungen und Freigaben (`docs/projekt/projektauftrag.md`, `docs/projekt/ergaenzungen-freigaben.md`)
  - Architekturentscheidungen ADR-001 bis ADR-023 mit Index und Vorlage (`docs/adr/`)
  - Lizenzregister als Gerüst (`docs/projekt/lizenzen.md`)
  - Vorlage für Phasenberichte (`docs/berichte/vorlage-phasenbericht.md`)
  - Projektüberblick (`README.md`) und dieses Changelog
