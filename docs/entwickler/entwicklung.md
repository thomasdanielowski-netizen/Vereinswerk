# Entwicklung: Einrichtung, Befehle, Tests

## Voraussetzungen

- PHP 8.3 oder neuer mit den Erweiterungen `sodium`, `pdo_sqlite`, `zip`
- Node.js 22.22 oder neuer (siehe `.nvmrc`), npm
- Composer 2
- Optional: Docker für `@wordpress/env` (`.wp-env.json`)

## Einrichtung

```bash
npm ci
composer install
npm run build
npm run env:start     # WordPress 7.1.5 + SQLite unter http://localhost:8889 (admin / password)
```

`env:start` lädt beim ersten Aufruf WordPress, das SQLite-Plugin, Theme Check, Plugin Check und WP-CLI nach `.local/cache/` und legt die Benutzer `admin`, `redaktion` (Redakteur) und `autor` an (Passwort jeweils `password`, **nur lokal**). WP-CLI: `node tools/local-env/local-env.mjs wp <befehl>`. Hintergründe: ADR-024.

## Befehle

| Zweck | Befehl |
|---|---|
| JS/CSS bauen bzw. beobachten | `npm run build` / `npm run start` |
| Lint | `composer lint` (PHPCS), `composer analyse` (PHPStan, Level 6), `npm run lint:js`, `npm run lint:css` |
| Unit-Tests JS | `npm run test:js` (Vitest) |
| PHPUnit | `composer test` (WordPress-Testsuite, lokal SQLite) |
| E2E | `npm run test:e2e -- --trace off` (Chromium) bzw. `npm run test:e2e:all -- --trace off` (zusätzlich Firefox und WebKit) |
| Visuelle Prüfung | `npm run test:visual` (legt die Bewertungsseite an; 120 Aufnahmen; Baseline aus der CI maßgeblich, siehe `design-system.md`) |
| Bewertungsseite anlegen | `npm run seed:review` |
| Kontrastprüfung | `npm run check:contrast` (alle Designs, WCAG 2.2 AA) |
| Schriften neu bauen | `python3 tools/fonts/build-fonts.py` (venv mit fonttools und brotli, siehe `tools/fonts/fonts.json`) |
| Projektprüfungen | `npm run check` (Voraussetzungen, Kern-Kopien, theme.json-Schema und Vollständigkeit der Designs, Kontrast, Backlog) |
| Kern synchronisieren | `npm run sync:kernel` |
| Übersetzungen | `npm run i18n` (POT, de_DE.po/.mo, JSON für Skripte) |
| Installationspakete | `npm run zip` → `dist/` (reproduzierbar, mit unsigniertem Manifest) |
| Paketprüfung | `tools/local-env/check-packages.sh` (frische Installation, Theme Check, Plugin Check) |

## Gemeinsamer Kern

Code, den Theme **und** Plugin brauchen, wird nur in `packages/kernel-php/src/` bearbeitet. `npm run sync:kernel` kopiert ihn nach `themes/wir-mittendrin/inc/kernel/` und `plugins/wir-mittendrin-core/src/kernel/` und setzt dabei die Text-Domain der jeweiligen Kopie (`wir-mittendrin` bzw. `wir-mittendrin-core`). Zur Laufzeit wird die höchste Kernversion genau einmal geladen. Die CI schlägt bei Abweichungen fehl (`npm run check:kernel`).

## Systemvoraussetzungen ändern

Die Werte stehen genau einmal in `tools/requirements.json` (ADR-002). Danach `node tools/check-requirements.mjs --write` und `npm run sync:kernel` ausführen. Eine Anhebung der Mindestversionen braucht eine ADR.

## Übersetzungen

- Quellstrings sind englisch (ADR-009). Die deutschen Texte (Du-Form) stehen in `tools/i18n/translations_de.py`.
- `npm run i18n` erzeugt POT, PO, MO und JSON und meldet fehlende Übersetzungen mit Exit-Code 1.
- Neue Strings brauchen deshalb immer auch eine deutsche Übersetzung.

## Coding-Standards

- PHP: WordPress Coding Standards 3 (`phpcs.xml.dist`), PHPCompatibilityWP (PHP 8.3+, WP 7.1+), PHPStan Level 6; Präfixe `wir-mittendrin`/`Wir-mittendrin`.
- JS/CSS: `@wordpress/scripts` (ESLint 9, Stylelint, Prettier).
- Für die Admin-Oberfläche gibt es keine experimentellen `@wordpress/components`-APIs; Bestätigungen laufen über `src/common/confirm-dialog.js`.
- Teststatus ehrlich kennzeichnen: Nur tatsächlich gelaufene Tests gelten als bestanden (Plan §20).

## Hinweis zur Umgebung von Claude Code

In der Cloud-Umgebung blockiert der Proxy GitHub-Archive. PHPStan wird dort über eine nicht versionierte `composer.local.json` aus einem Git-Klon eingebunden (ADR-024). In normalen Umgebungen und in CI ist das nicht nötig.
