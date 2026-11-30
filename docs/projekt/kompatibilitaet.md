# Kompatibilitätsmatrix Wir-mittendrin (verifiziert)

**Datum der Prüfung: 27.11.2026** · Grundlage: Plan Abschnitt 2, ADR-002, Ergänzung E10 · Belege im Einzelnen: `docs/projekt/core-funktionen.md` (Quellenkürzel Q…, D…, H… dort in Abschnitt 7).

Geprüft wurde ausschließlich an Primärquellen (api.wordpress.org, wordpress.org, make.wordpress.org, developer.wordpress.org, schemas.wp.org, php.net, Quellcode `WordPress/wordpress-develop` und `WordPress/gutenberg`). Was dort nicht belegt ist, steht als „nicht verifiziert“ in der Tabelle.

---

## 1. Ist-Stand (verifiziert)

### 1.1 WordPress

| Version | Release | Aktueller Wartungsstand | Mindest-PHP | Mindest-MySQL | Quelle |
|---|---|---|---|---|---|
| 7.2 | **geplant 08.12.2026** (Beta 1: 20.10., RC1: 17.11., RC3: 24.11.2026) | 7.2-RC3 | 7.4 | 5.5.5 | Q7, Q8; Branch `7.2`: `src/wp-includes/version.php` |
| **7.1 (aktuell)** | 19.08.2026 | **7.1.5** (18.11.2026, `latest`) | 7.4 | 5.5.5 | Q1, Q2, Q3, Q6; `version.php@7.1.5` |
| 7.0 | 20.05.2026 | 7.0.9 (18.11.2026, `outdated`) | 7.4 (vorher 7.2.24) | 5.5.5 | Q1, Q2, Q3, Q5, Q17; `version.php@7.0.0` |
| 6.9 | 02.12.2025 | 6.9.12 (`outdated`) | 7.2.24 | 5.5.5 | Q1, Q2, Q4 |

Die Stable-Check-API (Q2) führt nur 7.1.5 als `latest`, alle anderen Zweige als `outdated`. Laut Q17 bleiben Sites mit PHP 7.2/7.3 auf dem 6.9-Zweig. Offiziell erhält nur ein Zweig Sicherheitsupdates, Backports gibt es als Kulanz.

### 1.2 PHP (php.net, Q18/Q19)

| Branch | Erstrelease | Aktiver Support bis | Sicherheitssupport bis | aktuell |
|---|---|---|---|---|
| 8.2 | 08.12.2022 | 31.12.2024 | **31.12.2026** | – |
| 8.3 | 23.11.2023 | 31.12.2025 | **31.12.2027** | 8.3.37 (19.11.2026) |
| 8.4 | 21.11.2024 | 31.12.2026 | 31.12.2028 | 8.4.28 (19.11.2026) |
| 8.5 | 20.11.2025 | 31.12.2027 | 31.12.2029 | 8.5.13 (19.11.2026) |
| **8.6** | **19.11.2026 (erschienen)** | 31.12.2028 | 31.12.2030 | 8.6.0 |

WordPress und PHP:
- WP 7.0 und 7.1 sind laut Core-Handbuch (Q16) und Hosting-Handbuch (Q14) mit PHP 7.4 bis 8.5 kompatibel. **PHP 8.6 ist dort noch nicht gelistet.** 7.2 RC1 kündigt „PHP 8.6 compatibility improvements“ an (Q7). Das ist keine Kompatibilitätszusage, daher **nicht verifiziert**.
- Empfehlung von wordpress.org: **PHP 8.3 oder neuer** (Q13). Das Hosting-Handbuch empfiehlt für Produktivumgebungen **PHP 8.4 oder neuer** (Q14, Stand 24.11.2026).

### 1.3 Datenbank

| Quelle | Aussage |
|---|---|
| Core-Minimum (alle 7.x) | MySQL 5.5.5+ bzw. MariaDB 5.5.5+ (`version.php`; Q15) |
| wordpress.org-Empfehlung (Q13) | **MariaDB 10.11+ oder MySQL 8.4+** |
| Hosting-Handbuch, offiziell empfohlene LTS (Q14) | MySQL 9.7 LTS (EOL 04/2034), **8.4 LTS** (04/2032); MariaDB 12.3 LTS (12.06.2029), 11.8 LTS (04.06.2028), 11.4 LTS (29.05.2029), **10.11 LTS** (16.02.2028) |
| EOL laut Hosting-Handbuch (Q14) | **MySQL 8.0: EOL 30.04.2026**; **MariaDB 10.6: EOL 06.07.2026** |

### 1.4 theme.json und Browser

- theme.json-Schema: **Version 3** (Q20: `schemas.wp.org/trunk`, `/wp/7.0`, `/wp/7.1`; `LATEST_SCHEMA = 3` in `class-wp-theme-json.php@7.0.0`, `@7.1.5` und Branch `7.2`).
- Browser-Policy von WordPress (Q21; identisch mit `@wordpress/browserslist-config` in Gutenberg): `> 1%`, last 1 Android, last 1 ChromeAndroid, last 2 Chrome, Firefox, Safari, iOS, Edge und Opera.
- Hinweis aus Q11: Die clientseitige Bildverarbeitung in 7.1/7.2 läuft nur in Chromium ≥ 137, sonst serverseitig. Wir-mittendrin ist davon nicht abhängig.

---

## 2. Abgleich mit dem Plan (Abschnitt 2)

| Planaussage (Websuche) | Befund Primärquelle | Ergebnis |
|---|---|---|
| WP 7.1.x aktuell, 7.1 im August 2026, Wartung bis 7.1.5 | 7.1 am 19.08.2026, 7.1.5 am 18.11.2026 | bestätigt |
| 7.2 geplant 08.12.2026, RC1 17.11.2026 | bestätigt. Zusätzlich RC3 am 24.11.2026 (RC2 entfiel) | bestätigt |
| WP 7.0/7.1: Mindest-PHP 7.4 | bestätigt, gilt auch für 7.2 (Branch) | bestätigt |
| Hosting-Handbuch empfiehlt PHP 8.4/8.5, Core-Beitrag nennt 8.3 | Hosting-Handbuch: „8.4 or later“. wordpress.org/about/requirements: „8.3 or greater“. Q17: „minimum recommended version of PHP will remain at 8.3“ | bestätigt |
| PHP 8.2 Sicherheit bis 31.12.2026, 8.3 bis 31.12.2027, 8.4 aktiv bis 31.12.2026 / Sicherheit bis 31.12.2028, 8.5 (20.11.2025) bis 31.12.2029 | bestätigt. Ergänzung: 8.5 aktiver Support bis 31.12.2027 | bestätigt |
| PHP 8.6 „für etwa November 2026 angekündigt“ | **8.6.0 erschienen am 19.11.2026** | **angepasst** |
| Empfohlen MySQL 8.0+ / MariaDB 10.6+ | beide EOL. Empfehlung jetzt MySQL 8.4+ / MariaDB 10.11+ | **angepasst** |
| theme.json Schema Version 3 | bestätigt | bestätigt |
| Browser: letzte 2 Versionen Chrome, Firefox, Edge, Safari (macOS/iOS), Chrome Android | WordPress-Policy nennt zusätzlich Opera und `> 1%` und für Chrome Android nur die letzte Version | Wir-mittendrin-Policy ist strenger als WP für Chrome Android, aber vereinbar. Beibehalten |
| Begründung WP 7.0: Content-only, Pattern Overrides eigene Blöcke, Sichtbarkeit, **Grid-Block**, **Video im Cover-Block**, PHP-only-Registrierung | Content-only, Overrides, Sichtbarkeit pro Gerät und PHP-only stimmen für 7.0. **Grid ist kein 7.0-Block** (Layout-Typ seit 6.3, Group-Variante). In 7.0 neu ist im Cover-Block das **eingebettete** Video | Begründung korrigieren |
| Icon-API ab 7.1 | bestätigt (`icons.php@7.1.5`, `@since 7.1.0`) | bestätigt |

---

## 3. Entscheidung nach der Entscheidungsregel (Plan 2)

**Regel:** Liegt eine benötigte Funktion erst oberhalb des Minimums vor, dann gibt es einen Fallback, wenn er mit geringem Aufwand und ohne zweites Datenmodell möglich ist; sonst wird das Minimum angehoben.

Benötigte Funktionen, die erst ab **7.1** vorliegen (Details in `core-funktionen.md`, Abschnitt 6.3):

| Funktion | Fallback auf 7.0 ohne zweites Datenmodell? |
|---|---|
| Tabs-Block `core/tabs` (Pflicht-Pattern „Tabs“, Plan 12) | **nein**: Eigenbau `wir-mittendrin/tabs` wäre ein zweites Datenmodell mit späterer Migration |
| Öffentliche Icon-API (eigenes lokales Icon-Set, Plan 3) | **nein**: Eigene Icons würden auf 7.0 nicht gerendert. Ersatz wäre eine eigene Icon-Mechanik |
| Responsive Stile pro Block (Hero „Einstellungen pro Gerät“) | eingeschränkt. Verhalten von 7.0 bei `style.@mobile` ist **nicht verifiziert** |
| Konfigurierbare Breakpoints, Pseudo-Zustände im Editor | ja |

Zusätzlich spricht die **N-1-Regel** des Plans für die Anhebung: Mit dem Release von 7.2 (geplant 08.12.2026) sind die unterstützten Versionen 7.2 und 7.1. Version 7.0 fällt also ohnehin heraus, bevor Wir-mittendrin 1.0 erscheint. Plan 22 sieht dafür mehrere Phasen vor, ein Releasetermin ist noch nicht festgelegt.

### Ergebnis

| Komponente | Plan (ADR-002) | **Verifizierte Festlegung** | Status |
|---|---|---|---|
| WordPress-Minimum | 7.0 | **7.1** | **angepasst** (Regel: zwei Pflichtfunktionen ohne zulässigen Fallback, N-1-Regel) |
| PHP-Minimum | 8.3 | **8.3** | **bestätigt** |
| MySQL / MariaDB | 5.5.5+; empfohlen MySQL 8.0+ / MariaDB 10.6+ | Minimum wie Core **5.5.5+**; empfohlen **MySQL 8.4+ / MariaDB 10.11+** | **angepasst** (Empfehlung) |
| theme.json | Version 3 | **Version 3**, `$schema` `https://schemas.wp.org/wp/7.1/theme.json` | bestätigt |
| Browser | letzte 2 Versionen Chrome, Firefox, Edge, Safari (macOS/iOS), Chrome Android | unverändert. WP-Policy (Q21) als Untergrenze für Editor-Erweiterungen | bestätigt |

**Begründung PHP 8.3 (bestätigt):**
- wordpress.org empfiehlt 8.3+ (Q13).
- php.net: Sicherheitssupport für 8.3 bis 31.12.2027. 8.2 endet am 31.12.2026, also vor dem ersten stabilen Release.
- WordPress 7.1 ist mit 8.3 voll kompatibel (Q14, Q16).
- Ein höheres Minimum (8.4, Empfehlung des Hosting-Handbuchs) würde Hosting-Angebote ohne Not ausschließen. Laut Q17 lag der Anteil von PHP 8.3 im Januar 2026 bei 16,7 %, der von 8.4 bei 4,9 %. Das sind die neuesten verfügbaren Zahlen, aktuelle Werte sind nicht verifiziert.
- **Vorausschau:** Für Releases nach dem 31.12.2027 ist das PHP-Minimum auf 8.4 zu prüfen (neue ADR).

**Begründung WordPress 7.1 (angepasst):** Alle in Plan 2 genannten 7.0-Funktionen sind in 7.1 enthalten. Hinzu kommen Tabs-Block, Icon-API, responsive Stile, konfigurierbare Breakpoints und Pseudo-Zustände im Editor. Damit entfallen die Eigenentwicklungen `wir-mittendrin/tabs` und eine eigene Icon-Mechanik sowie zwei Fallbacks.

**Funktionen aus 7.2** (`data-wp-html`, Router-Zustände `state.navigating`/`state.initiator`, Text-Schatten-Presets): nicht voraussetzen, nur per Feature-Erkennung nutzen.

---

## 4. Verifizierte Kompatibilitätsmatrix (Vorschlag für ADR-002 und `tools/requirements.json`)

| Komponente | Minimum | Getestet (CI) | Empfohlen (Doku) | Begründung / Quelle |
|---|---|---|---|---|
| WordPress | **7.1** | 7.1 (aktuell 7.1.5), **7.2 ab Release** (geplant 08.12.2026; bis dahin 7.2-RC als Vorschau-Job), Gutenberg-Plugin aktuell als „Vorschau“-Job (nicht blockierend) | jeweils aktuelle Version | Abschnitt 3; Q1–Q8 |
| PHP | **8.3** | 8.3, 8.4, 8.5 (blockierend); **8.6** als nicht blockierender Job, bis Q16 die Unterstützung durch WordPress listet | 8.4 oder neuer (Q14) | Q13, Q14, Q16, Q18 |
| MySQL | 5.5.5 (Core) | MySQL 8.4 LTS | 8.4 LTS oder 9.7 LTS | Q13, Q14 |
| MariaDB | 5.5.5 (Core) | MariaDB 10.11 LTS und 11.8 LTS (Termin-Tabelle) | 10.11 LTS oder neuer | Q13, Q14 |
| theme.json | Version 3 | Schema-Validierung in CI gegen `schemas.wp.org/wp/7.1/theme.json` | – | Q20 |
| Browser (Frontend) | letzte 2 Versionen Chrome, Firefox, Edge, Safari (macOS/iOS), letzte Version Chrome Android | Playwright: Chromium, Firefox, WebKit | – | Plan 2; Q21 |
| `Tested up to` | 7.1 (ab Release von 7.2: 7.2) | – | – | Q8 (Hinweis an Autoren zu „Tested up to“ 7.2) |

**Hinweis zur CI-Datenbank:** Ob wp-env standardmäßig MariaDB oder MySQL und welche Version es mitbringt, wurde hier nicht geprüft (**nicht verifiziert**). Die Versionen sind in Phase 2 in der wp-env-Konfiguration festzulegen.

**Unterstützungsregel (N-1), konkret:** bis zum Release von 7.2 wird nur 7.1 unterstützt, danach 7.2 und 7.1. Unter 7.1 zeigen Theme und Plugin über die Laufzeitprüfung (Plan 2) einen verständlichen Hinweis. Das Minimum steigt danach nur über eine neue ADR (Plan 2, „Konsistenz“).

---

## 5. Folgearbeiten

1. ADR-002 fortschreiben: Minimum WP 7.1, PHP 8.3 bestätigt, DB-Empfehlung angepasst, Begründung „Grid/Video“ korrigiert. Status nach Freigabe „entschieden“.
2. Plan Abschnitt 2, 3, 12 und 25 anpassen: Wegfall von `wir-mittendrin/tabs`, `wir-mittendrin/breadcrumbs` und `wir-mittendrin/gallery-lightbox`; Lightbox-Angabe „nur Einzelbild“ korrigieren (siehe `core-funktionen.md`, Abschnitt 6).
3. ADR-018 anpassen: Die Core-Signaturprüfung greift im Upgrader nicht, also eigene Prüfung in `upgrader_pre_download`. Der Rollback bei Fatal Error deckt nur aktive Plugins ab, nicht das Theme.
4. Phase 2: `tools/requirements.json` mit den Werten aus Abschnitt 4 anlegen, CI-Matrix und Laufzeitprüfung entsprechend umsetzen.
5. Erneute Prüfung am Tag des Releases von 7.2 (Versionen, PHP-8.6-Eintrag in Q16) und vor dem ersten stabilen Wir-mittendrin-Release.
