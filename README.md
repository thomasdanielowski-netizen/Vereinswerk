# Wir-mittendrin

Premium-WordPress-Block-Theme mit Begleitplugin „Wir-mittendrin Core“ für Vereine, Fördervereine, gemeinnützige Organisationen, soziale Einrichtungen, Stiftungen und Initiativen.

> **Status (28.11.2026): Phase 2 – Technisches Fundament abgeschlossen, Freigabe für Phase 3 ausstehend.** Version 0.1.0 (Entwicklungsstand, **nicht für den Produktivbetrieb**). Vorhanden sind:
> - Monorepo, Build, Tests und CI
> - Grundgerüste von Theme und Plugin, gemeinsamer Kern mit Einstellungs-Registry
> - Prototypen für Seitenaufbau, Designwechsel, Einsteigermodus, Vererbungsanzeige, Update-Signaturprüfung und Sperrschutz
>
> Die vier Designs folgen in Phase 3. Bericht: [`docs/berichte/phase-2.md`](docs/berichte/phase-2.md).

## Was ist Wir-mittendrin?

Wir-mittendrin wird ein natives WordPress-Block-Theme mit Begleitplugin. Laien ohne Technikkenntnisse sollen damit eine professionelle Vereinswebseite selbst einrichten und dauerhaft pflegen können – ohne Pagebuilder, ohne HTML, CSS oder JavaScript. Gestaltung, Bedienkomfort und Qualität sollen sich mit kommerziellen Premium-Themes messen können, die Bedienung soll deutlich einfacher sein.

Erster Anwendungsfall ist die Webseite von „Wir mittendrin e. V.“ (Migration von TYPO3). Das Produkt bleibt universell einsetzbar; Vereinsdaten werden nicht fest einprogrammiert.

**Leitgedanke:** So viele Gestaltungsmöglichkeiten wie sinnvoll, so wenig Komplexität für den Anwender wie möglich.

## Bestandteile

| Bestandteil | Aufgabe |
|---|---|
| **Theme `wir-mittendrin`** (Darstellung) | theme.json mit semantischen Tokens, vier Designs als Style Variations (Gemeinschaft, Lebensfreude, Klarheit, Tradition – Wir mittendrin), Templates, Template Parts, Patterns, Block- und Section Styles, lokale Schriften und Icons, Admin-Oberfläche „Wir-mittendrin“ mit Design-Manager und Einstellungs-Registry |
| **Plugin `wir-mittendrin-core`** (Funktion/Inhalte) | Inhaltstypen Projekte, Veranstaltungen, Personen, Partner, Formulare; eigene Blöcke (u. a. Slider, Formular, Spendenbox, Termine; Galerie-Lightbox, Tabs und Breadcrumbs liefert inzwischen der WordPress-Core); Cockpit-Widgets, Assistenten, Demo-Import, SEO-/Datenschutz-Basis. Module einzeln aktivierbar |

Das Theme funktioniert ohne Plugin, das Plugin mit jedem Block-Theme; Inhalte bleiben bei einem Theme-Wechsel erhalten (ADR-001).

## Schnellstart für die Entwicklung

```bash
npm ci
composer install
npm run build
npm run env:start   # http://localhost:8889 (admin / password, nur lokal)
composer test && npm run test:js && npm run test:e2e -- --trace off
```

Details: [`docs/entwickler/entwicklung.md`](docs/entwickler/entwicklung.md).

## Repository-Struktur (Kurzfassung)

```
themes/wir-mittendrin/        Theme
plugins/wir-mittendrin-core/  Plugin
packages/kernel-php/       gemeinsamer Kern (wird in Theme und Plugin synchronisiert)
docs/                      Projektdokumentation
tests/                     PHPUnit, Playwright (E2E, visuell, a11y), Performance
demo/                      Demo-Inhalte (CC0-Medien mit Lizenznachweis)
tools/                     Build, Kontrast-Validator, Pattern-Lint, i18n
.github/workflows/         CI
```

Details: Entwicklungsplan Abschnitt 5, ADR-003 und [`docs/entwickler/architektur.md`](docs/entwickler/architektur.md). `demo/` folgt in Phase 7.

## Dokumentation

| Pfad | Inhalt | Stand |
|---|---|---|
| [docs/entwicklungsplan.md](docs/entwicklungsplan.md) | Entwicklungsplan (freigegebene Fassung) | vorhanden |
| [docs/projekt/projektauftrag.md](docs/projekt/projektauftrag.md) | ursprünglicher Projektauftrag (wörtlich) | vorhanden |
| [docs/projekt/ergaenzungen-freigaben.md](docs/projekt/ergaenzungen-freigaben.md) | Ergänzungen E1–E12 und Qualitätspunkte Q1–Q6 (wörtlich) | vorhanden |
| [docs/projekt/lizenzen.md](docs/projekt/lizenzen.md) | Lizenzregister | Gerüst |
| `docs/projekt/backlog.md` | Backlog aller Anforderungen (1.562 Einträge) | angelegt, laufend gepflegt |
| `docs/projekt/anforderungsmatrix.md` | Anforderung → Komponente → Phase → Test | angelegt |
| `docs/projekt/core-funktionen.md` + `kompatibilitaet.md` | Verifikation der WordPress-Core-Funktionen und Versionen an Primärquellen | abgeschlossen (27.11.2026) |
| [docs/adr/](docs/adr/README.md) | Architekturentscheidungen ADR-001 bis ADR-023 mit Index | vorhanden |
| [docs/berichte/](docs/berichte/) | Phasenberichte und [Vorlage](docs/berichte/vorlage-phasenbericht.md) | Vorlage vorhanden |
| [docs/designs/](docs/designs/) | Gestaltungsspezifikationen je Design (u. a. `tradition.md`) | offen (Phase 1b) |
| [docs/analyse/](docs/analyse/) | Analyse der Referenzseite (Messwerte, Screenshots, Abweichungsliste) | offen (Phase 1b) |
| [docs/migration/](docs/migration/) | Bestandsaufnahme, URL-Mapping, Weiterleitungen | in Arbeit (Phase 1b) |
| [docs/tests/](docs/tests/) | Testkatalog, Testprotokolle, Nutzertest-Szenarien | offen |

## Lizenz

Code: **GPL-2.0-or-later** (vorläufig, bestätigt mit Freigabe 1; ADR-012). Schriften: OFL, Demomedien: CC0 oder selbst erstellt. Alle Abhängigkeiten, Schriften, Icons und Medien werden im [Lizenzregister](docs/projekt/lizenzen.md) geführt. Eine `LICENSE`-Datei ist laut Entwicklungsplan Abschnitt 5 vorgesehen und noch nicht angelegt.

## Abgrenzung zur Referenzseite

Wir-mittendrin ist ein eigenständiges Produkt. Es ist **nicht mit der bestehenden TYPO3-Seite von „Wir mittendrin e. V.“ verbunden und enthält keinen Code von ihr.** Die Referenzseite wird ausschließlich lesend und schonend analysiert (öffentliche Seiten, niedrige Anfragerate, keine Formularabsendungen, keine Logins) und nicht verändert. Logo, Bilder und Schriften des Vereins werden nur mit Rechtenachweis des Vereins verwendet.
