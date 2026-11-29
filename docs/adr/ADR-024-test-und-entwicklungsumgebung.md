# ADR-024: Test- und Entwicklungsumgebung

| Feld | Wert |
|---|---|
| Status | **entschieden** (Phase 2, 28.11.2026) |
| Datum | 28.11.2026 |
| Entscheider | Projektteam; Bestätigung durch Auftraggeber mit Phasenbericht 2 |
| Betrifft | `tools/local-env/`, `.wp-env.json`, `tests/`, `.github/workflows/ci.yml`, `composer.json` |

## Kontext

- Plan Schritt 2 sah `@wordpress/env` (Docker, MariaDB) vor und als Ersatz WordPress mit SQLite.
- **Befunde in der Entwicklungsumgebung von Claude (28.11.2026):**
  - Der Docker-Daemon ließ sich starten, aber Docker Hub antwortete mit **429 (Rate Limit)**. Über `mirror.gcr.io` ließen sich Images laden.
  - Container erreichen den Proxy dieser Umgebung nicht. wp-env wäre damit nicht zuverlässig nutzbar.
  - GitHub-Archive (`api.github.com/.../zipball`, `codeload.github.com`) blockiert der Proxy; Git-Klone und Release-Assets funktionieren. Composer kann deshalb einige Pakete nur aus der Quelle installieren, und **PHPStan** (nur als Archiv verfügbar) lässt sich lokal nicht direkt installieren.
- Projektauftrag Abschnitte 43/44: reproduzierbare automatisierte Tests, Kompatibilität mit mehreren PHP-Versionen.

## Entscheidung

1. **Lokal (ohne Docker): `tools/local-env/`**
   - Umfang: WordPress 7.1.5 mit dem offiziellen Plugin „SQLite Database Integration“ und dem eingebauten PHP-Server (Port 8889, Router `router.php`); Theme und Plugin sind per Symlink eingebunden.
   - Befehle: `npm run env:start` / `env:stop` / `env:reset`, WP-CLI über `node tools/local-env/local-env.mjs wp …`.
   - Benutzer: `admin`, `redaktion`, `autor` (Passwort jeweils `password`, **nur lokal**).
2. **PHPUnit:** WordPress-Testsuite über `wp-phpunit/wp-phpunit` 7.1 mit PHPUnit 9.6 (wie der Core selbst, Polyfills 1.x). Lokal gegen SQLite (`tests/php/wp-tests-config.php`); eine extern gesetzte Konfiguration (`WP_PHPUNIT__TESTS_CONFIG`, z. B. wp-env) hat Vorrang.
3. **E2E:** Playwright 1.63 mit `@wordpress/e2e-test-utils-playwright` gegen dieselbe lokale Umgebung. Die Oberflächensprache des Test-Admins wird auf Englisch gesetzt (Quellstrings), die Prüfungen sind möglichst sprachunabhängig.
4. **JS-Unit-Tests:** Vitest 5 über `wp-scripts test-unit-js`; das ist der Standard von `@wordpress/scripts` 37, Jest wurde dort abgelöst.
5. **CI (GitHub Actions):**
   - PHPUnit und E2E laufen **wie lokal** (SQLite), PHPUnit in der Matrix PHP 8.3/8.4/8.5, Lint auch mit 8.6 (nicht blockierend).
   - Ein zusätzlicher Job prüft mit **wp-env und MariaDB** (nicht blockierend, bis er stabil läuft) Aktivierung und Kern.
   - Paketprüfung: frische Installation der ZIPs, Theme Check und Plugin Check.
6. **Composer-Workaround nur lokal:** `composer.local.json` (nicht versioniert) bindet PHPStan aus einem Git-Klon ein. Die versionierte `composer.json`/`composer.lock` bleibt unverändert und funktioniert in CI normal.
7. **`.wp-env.json`** bleibt für Entwicklerinnen und Entwickler mit Docker erhalten (WordPress 7.1.5, PHP 8.3).

## Betrachtete Alternativen

- **Nur wp-env:** In dieser Umgebung nicht zuverlässig (Rate Limit, kein Netz in Containern).
- **WordPress Playground CLI:** Wäre möglich, die WordPress-Testsuite (PHPUnit) wird dort aber nicht nativ unterstützt; für E2E bringt Playground gegenüber dem PHP-Server keinen Vorteil.
- **MySQL/MariaDB lokal installieren:** Kein Paketzugriff auf Systemebene vorgesehen. Die Datenbankvielfalt deckt die CI ab.

## Konsequenzen

- **Positiv:** schnell (PHPUnit ≈ 1 s, E2E ≈ 25 s), reproduzierbar, ohne Docker; gleicher Weg lokal und in CI.
- **Negativ:** SQLite ist nicht die Produktionsdatenbank. MySQL-/MariaDB-spezifisches Verhalten (z. B. die geplante Termin-Tabelle, ADR-007) muss zwingend im MariaDB-Job geprüft werden. Dieser Job muss vor Phase 6 **blockierend** werden.
- **Risiko:** Das SQLite-Plugin übersetzt SQL; Abweichungen sind möglich. Die Gegenprobe erfolgt in CI mit MariaDB.

## Offene Punkte und Validierung

- MariaDB-Job in CI zum Laufen bringen und blockierend schalten (spätestens vor Phase 6, Termin-Tabelle).
- MySQL 8.4 als zweite Datenbank in der Matrix (Phase 6).
- Firefox und WebKit in E2E ab Phase 3.

## Verweise

Entwicklungsplan Abschnitt 20 und Phase-2-Plan Schritt 2; ADR-002; `docs/projekt/kompatibilitaet.md`.

## Ergänzung Teilphase 6b (29.11.2026)

- **E-Mail-Tests:** Mailpit ist in der Umgebung nicht verfügbar (kein Docker, GitHub-Downloads gesperrt). Stattdessen startet `tools/local-env/local-env.mjs start` einen SMTP-Testempfänger in Node (`tools/local-env/smtp-sink.mjs`, `smtp-server` + `mailparser`, MIT/MIT-0) auf 127.0.0.1:2525; Nachrichten landen als JSON in `.local/mail/`. Ein mu-plugin (`tests/e2e/fixtures/vw-e2e-mail.php`) leitet PHPMailer dorthin, solange der Empfänger läuft – lokal und in der CI gleich.
- **Plugins für Kompatibilitätstests:** `tools/local-env/test-plugins.mjs` installiert WP Super Cache, Yoast SEO, Complianz und WP Mail SMTP von downloads.wordpress.org (nicht aktiviert); die E2E-Tests schalten sie einzeln ein und aus.
- **Header-Cache emuliert:** `tools/local-env/cache-proxy.mjs` (Proxy mit Seiten-Cache nach Art von LiteSpeed/Varnish); im Testkatalog als „emuliert“ gekennzeichnet.
- **wp-env mit MariaDB:** grün in CI-Lauf 46236345107 (MariaDB 12.3, 29.11.2026) und seitdem **blockierend**. Der Job prüft neben Aktivierung und Kern das Formularmodul: Nachricht verschlüsselt speichern (kein Klartext in der Datenbank), Datenschlüssel wechseln, Plugin deaktivieren (Nachricht und Schlüsselbund bleiben), wieder aktivieren (lesbar). Außerdem die Termin-Tabelle (ADR-007): wöchentliche Serie über die Sommerzeit-Umstellung, Termine in UTC richtig gespeichert und abgefragt.
