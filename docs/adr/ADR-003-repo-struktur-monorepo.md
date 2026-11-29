# ADR-003: Repository-Struktur als Monorepo

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 14, 29.11.2026; umgesetzt seit Phase 2) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Repository, Build, CI |

## Kontext

- Das Repository ist leer (Greenfield, Plan 1).
- PA 45 verlangt Git, nachvollziehbare Commits, SemVer, Changelog, reproduzierbaren Build, getrennte installierbare ZIP-Dateien für Theme und Plugin, Ausschluss unnötiger Entwicklungsdateien, keine Geheimnisse im Repository sowie Dokumentation der Abhängigkeiten und Lizenzen.
- Theme und Plugin teilen sich Komponenten (Admin-UI, Tokens, Kontrastberechnung, Icons) und müssen gemeinsam getestet werden (ADR-001, ADR-018).
- E12 verlangt, Backlog, Anforderungsmatrix und Phasenberichte dauerhaft im Repository zu pflegen.

## Entscheidung (Vorschlag)

Ein Monorepo mit npm-Workspaces und Composer, Struktur gemäß Plan Abschnitt 5 (gekürzt):

```
themes/wir-mittendrin/        Theme
plugins/wir-mittendrin-core/  Plugin
packages/                  interne npm-Workspaces: admin-ui, tokens, contrast, icons
docs/                      Plan, Projekt, Berichte, Designs, UX, ADRs, Analyse, Migration, Tests, Handbücher
tests/                     php/ (PHPUnit), e2e/ (Playwright), visual/, a11y/, perf/
demo/{design}/             Demo-Inhalte + CC0-Medien + Lizenznachweise
tools/                     build-zip, Kontrast-Validator, Pattern-Lint, i18n
.github/workflows/         lint, test, e2e, visual, release
```

Wurzel: `package.json` (npm workspaces), `composer.json`, `.wp-env.json`, `phpcs.xml.dist`, `phpstan.neon`, `README.md`, `CHANGELOG.md`, `LICENSE`, `CONTRIBUTING.md`, `SECURITY.md`.

Build mit `@wordpress/scripts`; `npm run build:zip` erzeugt `wir-mittendrin-x.y.z.zip` und `wir-mittendrin-core-x.y.z.zip` ohne Entwicklungsdateien.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Getrennte Repositories für Theme und Plugin | im Plan nicht ausdrücklich bewertet (Ableitung): gemeinsame Pakete müssten separat veröffentlicht werden, kombinierte Tests Theme+Plugin und eine gemeinsame CI wären aufwendiger |

## Konsequenzen

**Positiv**
- Eine CI für Lint, Tests, E2E, visuelle Regression und Release.
- Gemeinsame Pakete ohne separate Veröffentlichung; Kompatibilität Theme ↔ Plugin in jedem Commit prüfbar.
- Projektsteuerung (Backlog, Matrix, Berichte, ADRs) liegt neben dem Code.

**Negativ / Risiken**
- Der ZIP-Build muss zuverlässig Entwicklungsdateien und Workspace-Abhängigkeiten ausschließen bzw. einbetten.
- Lokale Testumgebung: Docker-Daemon läuft in der aktuellen Umgebung nicht (Plan 1); `wp-env` braucht Docker, Alternative ist die WordPress Playground CLI (Spike Phase 2).

## Offene Punkte und Validierung

- Phase 2: Monorepo, Build, Composer, wp-env, CI und Coding-Standards anlegen; Abnahmekriterium „CI grün“.
- Phase 9: reproduzierbarer Build (gleiche Eingabe ergibt gleiche ZIP-Inhalte), ZIPs ohne Entwicklungsdateien.
- Offen: Wahl wp-env vs. Playground CLI je nach Spike-Ergebnis.

## Verweise

- Plan Abschnitte 1, 5, 22, Verifikation
- Projektauftrag Abschnitt 45; Ergänzung E12
- Verwandt: ADR-001, ADR-004, ADR-012
