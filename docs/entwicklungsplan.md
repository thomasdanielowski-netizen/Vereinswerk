# Entwicklungsplan Wir-mittendrin – Premium-Block-Theme + Begleitplugin „Wir-mittendrin Core“

Stand: 27.11.2026 · Status: **Freigegeben (Freigabe 1 mit Ergänzungen E1–E12, Freigabe 2 mit Qualitätspunkten Q1–Q6)**. Phase 2 beginnt erst nach Vorlage und Freigabe der Ergebnisse von Phase 1b. Wörtliche Freigaben: `docs/projekt/ergaenzungen-freigaben.md`.

---

## 0. Kontext und Ziel

Vereine und gemeinnützige Organisationen brauchen eine professionelle Webseite, die Laien ohne Technikkenntnisse selbst einrichten und dauerhaft pflegen können. Wir-mittendrin wird ein natives WordPress-Block-Theme mit Begleitplugin. Gestaltung, Bedienkomfort und Qualität sollen sich mit kommerziellen Premium-Themes messen können, die Bedienung muss deutlich einfacher sein. Erster Anwendungsfall ist „Wir mittendrin e. V.“ (Migration von TYPO3). Das Produkt bleibt aber universell, und keine Vereinsdaten werden fest einprogrammiert.

**Bereits getroffene Entscheidungen:**
- **Referenzseite:** Nach der Freigabe werden `www.wir-mittendrin.de` und die WordPress-Hosts für die Testumgebung in der Netzwerkfreigabe ergänzt. Die Analyse der Referenzseite ist dann der erste Arbeitsschritt (Phase 1b).
- **Vertrieb:** eigener Vertrieb (ZIP über GitHub Releases, eigener Update-Kanal). Ein schlanker Wir-mittendrin-Verwaltungsbereich liegt deshalb im Theme, das Plugin ergänzt die Inhaltsmodule.
- **Formulare:** eigene Formularlösung im Plugin, **keine Datei-Uploads in 1.0** (bestätigt).
- **Sprache:** englische Quellstrings + vollständige deutsche Übersetzung in Du-Form (bestätigt).
- **Lizenz:** GPL-2.0-or-later für den Code, vorläufig (bestätigt). Für alle Abhängigkeiten, Schriften, Icons und Demomedien wird ein Lizenzregister geführt.
- **Umfang:** Alle Slideshow-, Galerie- und Boxenvarianten des Projektauftrags sind **verbindlich**. Verschiebungen in spätere Phasen sind erlaubt, entfernt wird nichts. Alles bleibt im Backlog (Abschnitt 27).
- **Projektsteuerung:** Backlog, Anforderungsmatrix und Phasenberichte werden dauerhaft im Repository gepflegt (Abschnitt 27).

---

## 1. Analyse von Repository und Entwicklungsumgebung (Ist-Zustand)

| Bereich | Befund | Folge |
|---|---|---|
| Repository | `thomasdanielowski-netizen/Vereinswerk`, **leer** (keine Commits, kein Branch) | Greenfield, die Struktur wird vollständig neu angelegt (Abschnitt 5) |
| PHP (CLI) | 8.3.6 | reicht für Linting, PHPUnit und PHPCS |
| Node / npm | 22.x / 10.9 | reicht für `@wordpress/scripts` und `@wordpress/env` (beide über npm erreichbar) |
| Composer | vorhanden, Packagist erreichbar | PHP-Werkzeuge (WPCS, PHPStan, PHPUnit) |
| Docker | CLI vorhanden, **Daemon läuft nicht** | Phase 2: `dockerd` starten (Spike); Alternative: WordPress Playground CLI |
| MySQL / wp-cli | nicht installiert | über wp-env oder Playground (Container bringen beides mit) |
| Browser | Chromium + Playwright vorinstalliert | E2E-Tests, visuelle Regression, Screenshots der Referenzseite |
| Netzwerk | npm, Packagist und GitHub erreichbar; **blockiert: wir-mittendrin.de, wordpress.org, api.wordpress.org, php.net** | Freigabe nötig für die Referenzanalyse und den WordPress-Core-Download (wp-env/Playground) |

**Hinweis zur Faktenlage:** wordpress.org und php.net waren nicht direkt abrufbar. Die Versionsangaben in Abschnitt 2 stammen aus einer Websuche und werden nach der Netzwerkfreigabe gegen die Primärquellen geprüft. Abweichungen werden im Plan korrigiert.

---

## 2. Kompatibilitätsmatrix

**Ermittelter Stand (Websuche, 27.11.2026):**
- WordPress **7.1.x** ist die aktuelle stabile Version (7.1 erschien im August 2026, Wartungsreleases bis 7.1.5). **7.2** ist für den **08.12.2026** geplant (RC1 am 17.11.2026).
- WordPress 7.0/7.1: Mindestversion PHP 7.4. Das Hosting-Handbuch empfiehlt für Neuinstallationen PHP 8.4/8.5, ein Core-Beitrag nennt 8.3 als empfohlenes Minimum.
- PHP: 8.2 erhält Sicherheitsupdates bis 31.12.2026; 8.3 bis 31.12.2027; 8.4 aktiver Support bis 31.12.2026, Sicherheitsupdates bis 31.12.2028; 8.5 (erschienen am 20.11.2025) bis 31.12.2029; 8.6 ist für etwa November 2026 angekündigt.

**Festlegung (ADR-002):**

| Komponente | Minimum | Getestet (CI) | Begründung |
|---|---|---|---|
| WordPress | **7.1** (Phase 1b; vorher 7.0) | 7.1, 7.2 (nach Release) + Gutenberg-Plugin (aktuell) als „Vorschau“-Job | Ab 7.0 gibt es Content-only-Bearbeitung für Patterns und Template Parts, Pattern Overrides für eigene Blöcke, Sichtbarkeit von Blöcken, Grid-Block, Video im Cover-Block und PHP-only-Blockregistrierung. Unterstützt wird immer die aktuelle und die vorherige Hauptversion (N-1). |
| PHP | **8.3** | 8.3, 8.4, 8.5 (+ 8.6, sobald verfügbar) | Für 8.2 endet der Sicherheitssupport vor dem ersten stabilen Release. |
| MySQL / MariaDB | wie WordPress-Core (5.5.5+); empfohlen MySQL 8.4 LTS+ / MariaDB 10.11 LTS+ (Phase 1b) | MariaDB LTS in wp-env | Eigene Tabelle nur für Termine (Abschnitt 7) |
| theme.json | Schema **Version 3** (aktuell; wird in Phase 2 gegen `schemas.wp.org` geprüft) | – | |
| Browser | jeweils die letzten 2 Versionen von Chrome, Firefox, Edge, Safari (macOS/iOS), Chrome Android | Playwright: Chromium, Firefox, WebKit | |

> **Ergebnis Phase 1b (27.11.2026):** Verifiziert an Primärquellen in `docs/projekt/kompatibilitaet.md` und `docs/projekt/core-funktionen.md`.
> - **Aktueller Stand:** WordPress 7.1.5 aktuell (7.1 seit 19.08.2026; 7.2 RC3 am 24.11.2026, Release geplant 08.12.2026); PHP 8.6.0 erschienen am 19.11.2026; theme.json Version 3.
> - **Minimum:** wird auf **WordPress 7.1** angehoben (Tabs-Block und Icon-API erst ab 7.1); PHP 8.3 bestätigt.
> - **Core statt Eigenentwicklung:** Accordion (6.9), Breadcrumbs (7.0), Icon (7.0) und Tabs (7.1) sind Core-Blöcke. Die Core-Lightbox hat seit 7.0 Galerie-Navigation. Damit entfallen `wir-mittendrin/tabs`, `wir-mittendrin/breadcrumbs` und `wir-mittendrin/gallery-lightbox` (Abschnitte 3 und 12 sind entsprechend zu lesen).
> - **Echtzeit-Zusammenarbeit** ist nicht im Core (Q3 bleibt eigenständig zu lösen).

**Verifikation in Phase 1b (Ergänzung 10):**
- Jede benötigte Core-Funktion wird mit **Primärquelle** (Dev Note auf make.wordpress.org, Block-Editor-Handbuch, Core-Quellcode des Tags) und der Version, ab der sie verfügbar ist, in einer Funktionsliste `docs/projekt/core-funktionen.md` belegt.
- Prüfumfang:
  - Content-only-Bearbeitung von Patterns und Template Parts, Pattern Overrides für eigene Blöcke
  - Block Bindings (Bearbeitung im Editor), Block-Sichtbarkeit (pro Gerät?), Grid-Block, Accordion-, Tabs- und Breadcrumbs-Block
  - Icon-API, Section Styles, Interactivity API inklusive Router
  - `download_url()`-Signaturprüfung, Rollback von Auto-Updates, Font Library, AVIF
- **Entscheidungsregel:** Liegt eine Funktion erst in einer Version über dem Minimum vor, dann
  - gibt es einen **Fallback**, wenn er mit geringem Aufwand und ohne zweites Datenmodell möglich ist (Inhalte bleiben gültig, Funktion wird ausgeblendet oder eingeschränkt);
  - sonst wird das **Minimum angehoben** und als ADR begründet.
- **Konsistenz:** Die Werte stehen genau einmal in `tools/requirements.json`. Daraus erzeugt der Build `Requires at least` / `Requires PHP` / `Tested up to` in `style.css`, im Plugin-Header und in den `readme.txt`-Dateien sowie die Systemvoraussetzungen in der Dokumentation. Eine CI-Prüfung schlägt bei Abweichungen fehl. Theme und Plugin prüfen die Voraussetzungen zur Laufzeit und zeigen verständliche Hinweise.

---

## 3. Was WordPress nativ liefert und was selbst entwickelt wird

Grundsatz: **Erst Core, dann Erweiterung, zuletzt Eigenentwicklung.** Jede Eigenentwicklung braucht einen nachvollziehbaren Nutzen.

| Anforderung | Nativ in WordPress | Wir-mittendrin ergänzt |
|---|---|---|
| Design-Presets | Style Variations (theme.json), Global Styles, Revisionen der Global Styles | Design-Manager: Vorschau, Speicherung pro Design, Reset, Übersicht der Änderungen beim Wechsel |
| Farben/Schriften | Palette, Font Library, lokale `fontFace`, flüssige Typografie | Semantische Tokens, kuratierte Schriftkombinationen, **Kontrastprüfung** |
| Layouts / Abschnitte | Block-Patterns, synchronisierte Patterns, Pattern Overrides, Template Parts, Grid-Block | Kuratierte Pattern-Bibliothek, Layoutbibliothek im Admin mit Live-Vorschau |
| Schutz vor Fehlbedienung | Block Locking, `templateLock`, Content-only-Bearbeitung, Revisionen | Einsteigermodus, Rollenregeln, verständliche Warnhinweise |
| Hero | Cover-Block (Mindesthöhe, Fokuspunkt, Überlagerung, Video) | Hero-Patterns, Einstellungen pro Gerät, Slideshow-Block |
| Akkordeon / FAQ | Details-Block bzw. Accordion-Block (sofern im Core) | Block-Styles, FAQ-Pattern, optional strukturierte Daten |
| Registerkarten | **Core-Tabs-Block seit 7.1** (Phase 1b) | Block-Styles, Patterns |
| Galerie / Lightbox | Galerie-Block, „Bei Klick vergrößern“ **mit Galerie-Navigation, Pfeiltasten, Wischgesten, Escape, Fokussteuerung seit 7.0** (Phase 1b) | Filter- und Kategoriegalerie, Vorher-Nachher-Block, Masonry/Collage als Styles; Lightbox nur gestalten |
| Navigation | Navigation-Block mit Overlay, Untermenüs, Fokussteuerung | Header-Layouts, Varianten des mobilen Menüs (seitlich/vollflächig), Infoleiste |
| Sticky Header | Position „sticky“ (Group-Block) | Einstellung im Admin |
| Breadcrumbs | **Core-Breadcrumbs-Block seit 7.0** (Phase 1b, ohne JSON-LD) | Styles + strukturierte Daten (nur ohne SEO-Plugin) |
| Beiträge / Aktuelles | Beitragssystem, Kategorien, Schlagwörter, Query Loop, Archive, Suche | Layout-Patterns (Karten, Liste, Magazin), Karussell, ähnliche Beiträge |
| Strukturierte Inhalte | `register_post_type`, Taxonomien, `register_post_meta`, Block Bindings API | Inhaltstypen Projekte, Veranstaltungen, Personen, Partner, Formulare |
| Medien | Mediathek, responsive Bildgrößen, WebP/AVIF, Lazy Loading, `fetchpriority` | Hinweise zu Bildgröße und Format, Urheberfelder, Hinweise auf fehlende Alternativtexte |
| Datenschutz | Privacy-API (Export/Löschung), Datenschutzseite | Datenschutzfreundliche Einbettungen, Löschfristen für Formulardaten, Konfigurationshinweise |
| SEO | Titel-Tag, Canonical, XML-Sitemaps, Permalinks | Open Graph und JSON-LD **nur ohne aktives SEO-Plugin**, Breadcrumbs |
| Frontend-Interaktion | Interactivity API | alle interaktiven Blöcke darauf aufbauen (keine jQuery- oder Slider-Bibliotheken) |
| Rollen | Administrator, Redakteur, Autor, Mitarbeiter | eigene Capabilities pro Inhaltstyp, **keine neuen Rollen** |
| E-Mail | `wp_mail` (SMTP über bestehende Plugins) | Testversand, Hinweise |
| Updates | `Update URI` + Filter `update_themes_{hostname}` / `update_plugins_{hostname}` | Update-Endpunkt (GitHub Releases) |
| Icons | Icon-Block und öffentliche Icon-API (ab 7.1) | eigenes lokales Icon-Set über die API registrieren |

**Bewusst nicht entwickelt:** Pagebuilder, Cookie-Consent-System, SEO-Plugin-Kopie, Backup- und Migrationssystem, Ticketing, Zahlungsabwicklung, Mitgliederverwaltung und SEPA, Shop. Für diese Bereiche gibt es Erweiterungspunkte.

---

## 4. Technische Architektur (Überblick)

```
┌──────────────────────── Theme „wir-mittendrin“ (Darstellung) ────────────────────────┐
│ theme.json + 4 Style Variations · Templates · Template Parts · Patterns           │
│ Block-Styles + Section Styles · Schriften/Icons lokal · Design-CSS je Preset      │
│ Admin-Shell „Wir-mittendrin“ (React): Übersicht, Designs, Farben & Schriften,        │
│   Kopf/Fuß, Mobile, Barrierefreiheit, Assistent, Hilfe, Werkzeuge (Design-Export) │
│ Design-Manager (PHP): Snapshots, Vorschau, Reset · Einstellungs-Registry          │
└──────────────▲──────────────────────────────────────────────▲─────────────────────┘
               │ Hooks/Filter + JS-Slot-Registry               │ semantische Tokens/Klassen
┌──────────────┴──────── Plugin „wir-mittendrin-core“ (Funktion/Inhalte) ──────────────┐
│ Inhaltstypen: Projekte, Veranstaltungen (+ Termin-Tabelle), Personen, Partner,    │
│   Formulare, Einsendungen · Taxonomien · Meta (REST, typisiert)                    │
│ Blöcke: Slider/Karussell, Formular + Felder, Spendenbox, Fortschritt, Events,      │
│   Download-Liste, Galerie-Lightbox, Filter, Vorher-Nachher, Datenschutz-Einbettung │
│ Block-Erweiterungen: Geräte-Sichtbarkeit*, Animation, responsive Werte*           │
│ Cockpit-Widgets, Schnellstart-Assistenten, Demo-Import, Inhalts-Export            │
│ SEO-/Schema-Basis (mit Plugin-Erkennung), Datenschutz-Integrationen, REST API     │
└───────────────────────────────────────────────────────────────────────────────────┘
 * nur sofern WordPress-Core das nicht schon kann (Spike in Phase 2)
```

**Kernprinzipien (ADR-001):**
1. **Trennung von Darstellung und Funktion:** Alles, was Inhalte speichert oder bei einem Theme-Wechsel erhalten bleiben muss, liegt im Plugin. Das Theme gestaltet ausschließlich über Core-Blöcke, Block-Styles und Section Styles.
2. **Graceful Degradation:** Ohne Plugin funktionieren alle Templates und Core-Patterns vollständig. Patterns, die Plugin-Blöcke brauchen, werden nur registriert, wenn das Plugin aktiv ist. Im Admin erscheinen sie als „Benötigt Wir-mittendrin Core“ mit Erklärung. Ohne Theme bleiben die Plugin-Blöcke voll funktionsfähig und bringen ein neutrales Basis-Styling mit.
3. **Eine Komponentenbibliothek für alle Designs:** Designs unterscheiden sich nur über Tokens, Style Variations, Section- und Block-Styles, Template-Part-Varianten und ein kleines, über Design-Klassen abgegrenztes CSS. Es gibt keine getrennten Templates pro Design (Voraussetzung für Design 4).
4. **Einstellungs-Registry als einzige Quelle:** Jede Einstellung wird einmal in PHP deklariert (Schlüssel, Typ/JSON-Schema, Standardwert, Bereich, Einsteiger/Experte, Label, Hilfetext, Suchbegriffe, Capability). Daraus entstehen REST-Schema, Validierung, Admin-Oberfläche, Suche, Reset, Import/Export und Hilfe-Index.
5. **Frontend:** Interactivity API, natives `<dialog>`, CSS Scroll Snap, IntersectionObserver. Skripte und Styles werden pro Block nur bei Verwendung geladen (`viewScriptModule`, `wp_enqueue_block_style`).
6. **Admin:** React mit `@wordpress/components`, `@wordpress/data` und `@wordpress/dataviews` (Listen). Es entsteht kein eigenes UI-Framework.
7. **Namespaces:** PHP `WirMittendrin\Theme\…` / `WirMittendrin\Core\…` (PSR-4), Blöcke `wir-mittendrin/…`, Optionen, Meta und Hooks mit Präfix `wir_mittendrin_`, Inhaltstypen `vw_…`.
8. **Gemeinsamer Kern:** Die Vereinsdaten (Name, Adresse, Kontakt, Bank, Social Media) liegen in einer gemeinsamen Option `wir_mittendrin_organization`. Theme und Plugin registrieren sie über dieselbe versionsgeführte Klasse (die neuere Version gewinnt). Die Daten bleiben bei einem Theme-Wechsel erhalten und sind über eine Block-Bindings-Quelle `wir-mittendrin/organization` in Templates und Patterns nutzbar.

---

## 5. Verzeichnisstruktur (Monorepo, ADR-003)

```
wir-mittendrin/
├─ themes/wir-mittendrin/
│  ├─ style.css · theme.json · functions.php · readme.txt · screenshot.png
│  ├─ styles/                 # Style Variations: gemeinschaft.json, lebensfreude.json, klarheit.json, tradition.json
│  │  ├─ colors/ typography/  # optionale Teil-Variationen (Farbsets, Schriftpaare) je Design
│  │  └─ blocks/              # Section Styles / Block-Style-Variationen (section-hell, section-alt, karte, ...)
│  ├─ templates/              # index, front-page, home, single, page, archive, search, 404, single-vw_project, archive-vw_project, ...
│  ├─ parts/                  # header-*, footer-*, sidebar, post-meta, top-bar
│  ├─ patterns/               # *.php, nach Kategorien (hero-, seite-, start-, box-, ...)
│  ├─ designs/{slug}/         # design.json (Manifest), design.css, preview.webp, demo/ (Verweis auf Demo-Set)
│  ├─ assets/fonts/{familie}/ # woff2 + LICENSE (OFL)
│  ├─ assets/icons/           # SVG-Set (lokal)
│  ├─ assets/css/blocks/      # CSS pro Core-Block, nur bei Verwendung geladen
│  ├─ inc/                    # PHP: Setup, Assets, DesignManager, SettingsRegistry, Admin, Rest, Organization, Compat
│  ├─ src/admin/ src/editor/  # React-Quellen → build/
│  └─ languages/
├─ plugins/wir-mittendrin-core/
│  ├─ wir-mittendrin-core.php · readme.txt · uninstall.php
│  ├─ src/                    # PHP PSR-4: Modules/{Projects,Events,People,Partners,Forms,Donations,Membership,Downloads}, Seo, Privacy, ImportExport, Cockpit, Help, Rest, Migrations
│  ├─ blocks/{name}/          # block.json, edit.js, render.php, view.js (Interactivity), style.css
│  ├─ src-js/                 # Editor-Erweiterungen, Assistenten, Cockpit
│  └─ languages/
├─ packages/                  # interne npm-Workspaces: admin-ui (gemeinsame Komponenten), tokens, contrast, icons
├─ docs/
│  ├─ entwicklungsplan.md     # dieses Dokument (versioniert)
│  ├─ projekt/                # Projektauftrag, Ergänzungen, backlog.md, anforderungsmatrix.md, core-funktionen.md, lizenzen.md
│  ├─ berichte/               # Phasenberichte + Vorlage
│  ├─ designs/                # Gestaltungsspezifikationen je Design (u. a. tradition.md)
│  ├─ ux/                     # UX-Entwürfe, Benutzerflüsse, Admin-Gestaltungsrichtlinien
│  ├─ adr/                    # Architekturentscheidungen (ADR-001 …)
│  ├─ analyse/referenz-wir-mittendrin/   # Analyse, Screenshots, Messwerte, Abweichungsliste
│  ├─ migration/              # Bestandsaufnahme, URL-Mapping (CSV), Weiterleitungen
│  ├─ anwender/ administrator/ entwickler/
│  └─ tests/                  # Testprotokolle, Nutzertest-Szenarien
├─ tests/ php/ (PHPUnit) · e2e/ (Playwright) · visual/ · a11y/ · perf/ (Lighthouse-CI-Konfiguration)
├─ demo/{design}/             # Demo-Inhalte (JSON) + Medien (CC0) + Lizenznachweise
├─ tools/                     # build-zip, Kontrast-Validator, Pattern-Lint, i18n
├─ .github/workflows/         # lint, test, e2e, visual, release
├─ package.json (npm workspaces) · composer.json · .wp-env.json · phpcs.xml.dist · phpstan.neon
└─ README.md · CHANGELOG.md · LICENSE (GPL-2.0-or-later) · CONTRIBUTING.md · SECURITY.md
```

---

## 6. Theme- und Plugin-Architektur im Detail

### 6.1 Theme
- **theme.json (Basis):** semantische Token-Namen, die **in allen Designs identisch** sind:
  - Farben: `primary`, `secondary`, `accent`, `base`, `base-alt`, `surface`, `text`, `heading`, `link`, `button-bg`, `button-text`, `border`, `header-bg`, `header-text`, `footer-bg`, `footer-text`, `success`, `warning`, `danger`, `focus`
  - Schriftgrößen: `small` bis `xx-large` (flüssig), Abstände `20` bis `80`, Schatten `soft`/`medium`, Breiten `narrow`/`content`/`wide`
  - `settings.custom`: Radius, Rahmenstärke, Button-Form, Kartenstil, Animationsstufe
- **Style Variations:** eine Datei pro Design mit eigenen Werten für dieselben Tokens + Element- und Block-Styles.
- **Section Styles** (Block-Style-Variationen für Group/Columns/Cover): `abschnitt-hell`, `abschnitt-alternativ`, `abschnitt-dunkel`, `abschnitt-akzent`, `karte`, `karte-rahmen`, `karte-schatten`, `hinweis-info/-warnung/-erfolg`. Gleiche Slugs in allen Designs, unterschiedliche Ausprägung.
- **Template-Part-Varianten:**
  - `header-links` (Logo links, Navigation rechts), `header-zentriert`, `header-geteilt`, `header-zweizeilig`, `header-kompakt`, `header-transparent`, `header-klassisch` (Tradition)
  - `footer-1sp` bis `footer-4sp`, `footer-kompakt`, `footer-umfangreich`, `footer-klassisch`
  - `top-bar`
- Die Templates verweisen immer auf die Parts `header` und `footer`. Diese enthalten das Pattern der gewählten Variante, das der Design-Manager je nach Einstellung setzt (Abschnitt 8).
- **Admin-Shell „Wir-mittendrin“** (Abschnitt 10): als einziges Top-Level-Menü; das Plugin hängt seine Bereiche per Filter `wir_mittendrin_admin_sections` und über eine JS-Slot-Registry ein.
- **Design-CSS** `designs/{slug}/design.css`, abgegrenzt über `body.vw-design-{slug}`, Ziel unter 8 kB pro Design. Nur für das, was theme.json nicht abbildet (z. B. dekorative Formen, Tradition-spezifische Rahmen).

### 6.2 Plugin „Wir-mittendrin Core“
- **Modulsystem:** Jedes Modul (Projekte, Veranstaltungen, Personen, Partner, Formulare, Spenden, Mitgliedschaft, Downloads, SEO-Basis, Datenschutz-Einbettung, Demo) ist einzeln aktivierbar. Deaktivierte Module laden keinen Code und keine Assets und erzeugen keine Menüeinträge. Ihre Daten bleiben erhalten.
- **Blöcke:** dynamisch (`render.php`), wo Daten aktuell sein müssen (Listen, Fortschritt, Termine), sonst statisch.
- **Block-Erweiterungen** für Core-Blöcke (zusätzliche Attribute, über Klassen und CSS-Variablen gerendert): Animation, Geräte-Sichtbarkeit und responsive Werte, jeweils **nur, falls Core das nicht schon leistet**.
- **Erweiterungspunkte:** dokumentierte Actions und Filter (z. B. `wir_mittendrin_event_registration_providers`, `wir_mittendrin_donation_providers`, `wir_mittendrin_membership_providers`, `wir_mittendrin_designs`, `wir_mittendrin_form_spam_checks`), REST-Namespace `wir-mittendrin/v1`.
- **Unabhängigkeit:** Ohne Theme funktioniert das Plugin mit jedem Block-Theme. Dann registriert es ein eigenes Top-Level-Menü „Wir-mittendrin“ nur für seine Module.

---

## 7. Datenmodell

**Inhaltstypen (Plugin, `show_in_rest`, Revisionen aktiv, eigene Capabilities `capability_type => ['vw_project','vw_projects']` usw.):**

| Typ | Native Felder | Meta (typisiert, mit sanitize/auth) | Taxonomien |
|---|---|---|---|
| `vw_project` Förderprojekt | Titel, Inhalt, Auszug (= Kurzbeschreibung), Beitragsbild | `gallery` (int[]), `start_date`, `end_date` (ISO-Datum), `funding_goal`, `funding_raised` (Cent-Ganzzahl, optional), `currency`, `partners` (int[] → vw_partner), `contact_person` (→ vw_person), `links` ({label,url}[]), `donation_url`, `featured` (bool) | `vw_project_category`, `vw_project_status` (feste Begriffe: geplant, in-vorbereitung, laufend, abgeschlossen; nicht löschbar) |
| `vw_event` Veranstaltung | Titel, Inhalt, Auszug, Beitragsbild | `start` / `end` (lokales Datum und Uhrzeit + `timezone`, IANA-Zeitzone), `all_day`, `venue_name`, `venue_address`, `organizer`, `contact_person`, `cost`, `registration_info`, `registration_url`, `capacity_info`, `status` (geplant, abgesagt, verschoben, ausgebucht → schema.org eventStatus), `recurrence` (Regelobjekt: Frequenz, Intervall, Wochentage, bis/Anzahl, Ausnahmedaten) | `vw_event_category` |
| `vw_person` Person | Name (Titel), Inhalt (ausführlich), Auszug (kurz), Beitragsbild (Foto), `menu_order` | `role_title` (Funktion), `email`, `phone`, `publish_email` (bool, Standard **false**), `publish_phone` (bool, Standard **false**), `has_detail_page` | `vw_person_group` (Vorstand, Team, Ehrenamtliche, Ansprechpartner + eigene) |
| `vw_partner` Partner | Name, Beschreibung, Logo (Beitragsbild), `menu_order` | `url`, `link_enabled`, `featured` | `vw_partner_category` |
| `vw_form` Formular | Titel, Inhalt (Feld-Blöcke) | `recipients`, `confirmation_message`, `confirmation_email` (an/aus + Text), `store_submissions`, `retention_days`, `form_kind` (Kontakt, Mitgliedschaftsanfrage, Beitrittsantrag, Veranstaltung, Ehrenamt, individuell) | – |
| `vw_submission` Einsendung | privat (`public=false`, nicht in REST öffentlich) | `form_id`, verschlüsselte Felder (Umschlagverschlüsselung, Schlüsselverwaltung siehe 13.1; **nicht** aus `wp_salt` abgeleitet), `key_id`, `expires_at` | – |

- **Termin-Tabelle `{prefix}vw_event_occurrences`** (event_id, start_utc, end_utc, is_exception; Indizes auf start_utc). Wird beim Speichern für ein rollierendes Fenster von 24 Monaten neu berechnet, ein täglicher Cron verlängert das Fenster.
  - **Begründung (ADR-007):** Wiederholungen, „kommende Termine“ und Kalenderansichten lassen sich über Meta-Abfragen nicht performant und korrekt abbilden.
  - Einzeltermine einer Serie können „abgelöst“ werden: Dann entsteht ein eigener Beitrag mit Verweis auf die Serie, und ein Ausnahmedatum wird gesetzt. Das ist nachvollziehbar und bearbeitbar.
  - Zeitzonen und Sommerzeit: Gespeichert werden lokale Zeit und Zeitzone, berechnet wird über `DateTimeImmutable` + `wp_timezone()`. Die ICS-Datei enthält `VTIMEZONE` bzw. TZID.
- **Optionen (versioniert, `schema_version` + Migrationsroutinen):**
  - `wir_mittendrin_settings` (Theme): Kopf- und Fußbereich, Mobile, Barrierefreiheit, Animationen, Cockpit an/aus
  - `wir_mittendrin_design_state` (Theme): aktives Design + Snapshots pro Design
  - `wir_mittendrin_organization` (gemeinsam)
  - `wir_mittendrin_core_settings` (Plugin): Module, Formular-Standards, Löschfristen, Einbettungsmodus, SEO-Basis, Spendendaten
- **Benutzer-Meta:** `wir_mittendrin_mode` (Einsteiger/Experte), `wir_mittendrin_dismissed_hints`
- **Demo-Kennzeichnung:** Meta `_wir_mittendrin_demo = {set-id}` an allen importierten Beiträgen, Begriffen und Medien. Damit lassen sie sich gezielt entfernen.
- **Uninstall:** Daten werden **nur** gelöscht, wenn der Administrator das ausdrücklich wählt (Standard: behalten).

---

## 8. Konzept der vier Design-Presets

### 8.1 Bestandteile eines Designs
1. Style Variation (Tokens, Element- und Block-Styles, Section Styles)
2. Design-Manifest `design.json` mit:
   - Name, Beschreibung, Eignung, Vorschaubild
   - Standards für Header-, Footer-, Hero-, Karten- und Startseitenlayout
   - Button-Form, Bildstil, Animationsstufe, empfohlene Schriftpaare und Farbsets
3. `design.css` (klein, abgegrenzt)
4. Demo-Set

**Erweiterbar:** Ein fünftes Design entsteht aus einem neuen Ordner plus Registrierung über den Filter `wir_mittendrin_designs`. Ein Umbau des Systems ist dafür nicht nötig.

### 8.2 Designwechsel (Design-Manager, ADR-005)
- **Was erhalten bleibt (designunabhängig):** alle Inhalte, Medien, Menüs (Navigation-Posts), Projekte, Vereinsdaten, Logo, Formulare, Modul-Einstellungen
- **Was designspezifisch angewendet wird:** Global Styles (Farben, Schriften, Abstände), Header- und Footer-Variante, Kartenstil, Hero-Standard, Animationsstufe, ggf. individuell angepasste Header- und Footer-Template-Parts
- **Ablauf beim Wechsel:**
  1. Den aktuellen Zustand speichern: die Benutzeranpassungen der Global Styles (Inhalt des `wp_global_styles`-Beitrags), die IDs und den Inhalt angepasster `header`/`footer`-Template-Parts und die designspezifischen Wir-mittendrin-Einstellungen. Ziel ist `wir_mittendrin_design_state[alt]`.
  2. Für das Zieldesign einen vorhandenen Snapshot laden, sonst die Werkseinstellungen.
  3. Den Wechsel als Global-Styles-Revision speichern, damit er über die WordPress-Bordmittel rückgängig gemacht werden kann.
- **Vorschau:** Ein Live-iframe der eigenen Seite mit `?vw_preview_design={slug}&_wpnonce=…`, nur für Nutzer mit `edit_theme_options`. Das Design wird nur für diese Anfrage über die Filter `wp_theme_json_data_theme`/`_user` eingeblendet, ohne Datenbankänderung. Zur Wahl stehen die Ansichten Desktop, Tablet und Smartphone.
- **Vor dem Aktivieren** erscheint eine Übersicht: „Bleibt gleich: … / Ändert sich: … / Deine früheren Anpassungen in diesem Design werden wiederhergestellt (Stand: Datum)“.
- **Design zurücksetzen:** Löscht nur den Snapshot und die Global-Styles-Anpassungen dieses Designs, nach Sicherheitsabfrage und mit automatischem Backup im Bereich Werkzeuge.
- **Risiko:** Template Parts, die Nutzer im Site Editor frei bearbeitet haben, werden pro Design gesichert. Ein Spike in Phase 2 validiert das Verhalten.

**Echte Designwelt statt Farbtausch (Ergänzung 9):** Ein Wechsel stellt um:
- Tokens, Schriften und Section Styles, die alle bestehenden Abschnitte neu einkleiden
- Header- und Footer-Variante, Kartenstil (Rahmen, Schatten, Radius), Button-Form, Bildstil
- Hero-Darstellung (Höhe, Overlay, Typografie), Archiv- und Übersichtslayouts (Templates nutzen designabhängige Patterns für Projekt- und Beitragslisten)
- Navigation-Stil und mobiles Menü, Animationsstufe

Die **Struktur** einer Seite (welche Abschnitte in welcher Reihenfolge) ist Inhalt und bleibt erhalten. Optional bietet der Wechsel an, „die Startseite zusätzlich im typischen Aufbau des neuen Designs als **Entwurf**“ anzulegen. Dabei werden vorhandene Texte und Bilder in den neuen Aufbau übernommen, das Original wird nie überschrieben.

**Vorschau sicher und folgenlos:**
- **Zugriff:** nur angemeldet mit `edit_theme_options`, Nonce-geschützt.
- **Keine Schreibvorgänge:** Die Vorschau speichert nichts in der Datenbank, der Entwurfsstand wird nur gelesen.
- **Nicht cachebar und nicht indexierbar:** `nocache_headers()`, `DONOTCACHEPAGE`, `Cache-Control: private, no-store`, `X-Robots-Tag: noindex`.
- **Kein Abfluss von Entwurfsdaten:** Entwurfsdaten gelangen nie in öffentliche REST-Antworten.
- **Prüfung per Test:** Eine anonyme Anfrage mit Vorschauparametern liefert die veröffentlichte Seite, und ein Seiten-Cache-Plugin speichert keine Vorschauvariante.

**Pflicht-Testfälle (E2E + PHPUnit):**
- alle 12 gerichteten Wechsel zwischen den 4 Designs, mehrfach hin und zurück (1→2→3→4→1, 4→1→4)
- individuell bearbeitete Header und Footer, individuelle Seitenabschnitte
- globale und lokale Gestaltungswerte, Wiederherstellung designspezifischer Einstellungen
- Reset eines Designs
- Plugin deaktivieren und reaktivieren, Theme-Wechsel zu Twenty Twenty-Five und zurück

Prüfkriterium ist jeweils der Vergleich von Inhalten, Menüs, Meta, Optionen und Template Parts vor und nach dem Wechsel sowie ein Screenshot-Vergleich.

### 8.3 Die vier Designs (gestalterische Spezifikation, Werte werden in Phase 3 finalisiert)

> **Stand 28.11.2026 (Phase 3 umgesetzt):**
> - Die finalen Werte stehen in `themes/wir-mittendrin/designs/<slug>/theme.json` und in den Steckbriefen `docs/designs/`.
> - Abweichungen von dieser Tabelle:
>   - Gemeinschaft nutzt **Nunito Sans** statt Source Sans 3 (ADR-010).
>   - Die Designs liegen in `designs/` statt als Style Variations in `styles/` (ADR-025).
>   - Die Palette hat 22 Farben.

| Merkmal | 1 Gemeinschaft (Standard) | 2 Lebensfreude | 3 Klarheit | 4 Tradition – Wir mittendrin |
|---|---|---|---|---|
| Charakter | warm, menschlich, einladend | emotional, bildstark, kontrastreich | ruhig, minimal, maximal lesbar | vertrautes Bild der Referenzseite |
| Farben | Dunkelblau `#254B6D`, Orange `#E99438`, Creme `#F7F3ED`, Hellblau `#E5EDF2`, Weiß | Entwurf: Anthrazit, Koralle als Akzent, Off-White, Sand; dunkle Flächen für Bildbereiche | Weiß, Hellgrau `#F5F6F7`, Text nahezu Schwarz, Primärblau mit hohem Kontrast, gelber Fokusindikator | aus der Analyse (Phase 1b), Werte gemessen |
| Schriften (lokal, OFL) | Überschriften: Figtree · Text: Source Sans 3 | Überschriften: Fraunces (ausdrucksstark) · Text: Inter | Atkinson Hyperlegible Next (Überschriften und Text) | möglichst nahe OFL-Alternative zur Originalschrift; Originalschrift nur bei nachgewiesener Lizenz |
| Header | Logo links, Navigation rechts, Spenden-Button | transparent über dem Hero, Wechsel zu „sticky solid“ beim Scrollen | Logo links, gut sichtbare Navigation, optionale Infoleiste | `header-klassisch` gemäß Referenz |
| Hero | zweispaltig (Text/Bild), dezente runde Formen | vollflächiges Bild, Text-Overlay, optional Slideshow | ohne Bild oder kleines Bild, klare Botschaft + 2 Buttons | gemäß Referenz (z. B. Bildband/Slider) |
| Breiten / Abstände | Inhalt 720, weit 1200; großzügig | weit 1320 + Vollbreite-Sektionen; luftig | Inhalt 680, weit 1140; kompakt-ruhig | gemessen |
| Karten / Boxen | Radius 12–16 px, sanfter Schatten, Creme-Flächen | Bild dominant, Text auf Bild, Hover-Zoom | 1-px-Rahmen, kein Schatten, Radius 4 px | gemäß Referenz |
| Buttons | gefüllt, Radius 999 px (Pille) | groß, kontraststark | rechteckig, klare Fokusmarkierung, unterstrichene Links | gemäß Referenz |
| Bilder | abgerundet, natürliche Bildsprache | groß, randlos, Galerien | optional, mit Rahmen | gemäß Referenz |
| Projekte / Beiträge | Karten 3-spaltig mit Status-Badge | großformatige Bildkarten, Magazin | Liste mit Metadaten | gemäß Referenz |
| Footer | 4-spaltig, Dunkelblau | dunkel, bildnah, groß | hell, kompakt, klare Links | `footer-klassisch` |
| Animationen | dezent (Einblenden) | dezent bis mittel (optional Parallax, auf Mobilgeräten aus) | keine | keine/minimal |

**Kontrastbefund zur vorgegebenen Palette von Design 1** (WCAG-Formel, wird in Phase 3 automatisiert geprüft):
- Dunkelblau `#254B6D` auf Creme `#F7F3ED` ≈ **8,2 : 1** → erfüllt AA und AAA.
- **Orange `#E99438` auf Weiß ≈ 2,4 : 1** → **ungeeignet** für Text, Links, weiße Button-Beschriftung und Bedienelement-Konturen (unter 3 : 1). Dunkelblau auf Orange ≈ 3,8 : 1 reicht nur für großen Text.
- **Anpassung:** Orange bleibt Flächen- und Dekorfarbe. Orange Buttons bekommen dunkle Schrift `#1B2A3A` (≈ 6 : 1). Für orangefarbenen Text gibt es eine dunklere Textvariante, etwa `#A85A12` (≈ 5 : 1 auf Weiß).

### 8.4 Design 4 „Tradition“ – Vorgehen

> **Stand 27.11.2026 (Phase 1b abgeschlossen):** Die Analyse liegt in `docs/analyse/referenz-wir-mittendrin/analyse.md`, die verbindliche Spezifikation in `docs/designs/tradition.md`. Die gemessenen Werte ersetzen die Platzhalter „gemäß Referenz“ in der Tabelle 8.3:
> - **Farben:** Orange `#EA670C`, Text `#110A35`, Pfirsich `#F7C6A6`, Blau `#2B73BA`, Grau `#F0F0F0`
> - **Schrift und Typografie:** Schrift Open Sans; Fließtext 20 px
> - **Layout und Formen:** Container 1300 px; Radien 40 px; Pillen-Buttons
> - **Kopf- und Fußbereich:** transparenter fester Header 198 → 70 px; oranger Footer mit Welle
> 
> Die Abweichungen A1–A15 sind dort begründet. Offen ist die Entscheidung des Vereins zu A3 (Standard dunkleres Orange `#B9520A` für Flächen mit weißem Fließtext).
Die Referenzseite war in dieser Umgebung bisher nicht erreichbar. Nach der Netzwerkfreigabe folgt **Phase 1b:**
- Crawl aller öffentlichen Seiten (Sitemap + Linkverfolgung)
- Screenshots aller Seitentypen bei 1440 / 1024 / 768 / 390 px
- Auslesen der berechneten Styles per Playwright: Farben, `font-family`/-größe/-gewicht/Zeilenhöhe, Container-Breiten, Abstände, Rahmen, Breakpoints, Menü- und Untermenüverhalten
- Ergebnisse in `docs/analyse/referenz-wir-mittendrin/`. Daraus entsteht die **belastbare Gestaltungsspezifikation** `docs/designs/tradition.md`:
  - Token-Tabelle mit gemessenen Werten und Quelle (Seite/Element/Breakpoint)
  - Komponentenspezifikation (Header, Navigation und Untermenüs, Inhaltsbereiche, Boxen, Buttons, Links, Footer, Mobile)
  - Abbildung auf die gemeinsame Komponentenbibliothek
  - Gestaltung der zusätzlichen modernen Komponenten im Tradition-Stil
  - Liste benötigter Originalressourcen
  - Abweichungen mit Begründung
- **Abweichungsliste** mit Begründung (Barrierefreiheit, Mobile, Performance, Lizenz)
- Keine Übernahme von TYPO3-Code, keine extern geladenen Originalressourcen, keine Bilder oder Schriften ohne Rechtsnachweis. Logo und Bilder lädt der Administrator selbst hoch, bis dahin werden gekennzeichnete Platzhalter genutzt.
- **Abnahme:** visueller Vergleich Seite für Seite (Screenshot-Paare plus Overlay) mit dokumentierten Unterschieden.

---

## 9. Gutenberg-Integration

- **Editor-Styles = Frontend-Styles** (theme.json + `add_editor_style`), damit die Designs im Editor identisch aussehen.
- **Pattern-Kategorien** auf Deutsch, sortiert nach Aufgabe: Kopfbereiche, Einleitungen, Text & Bild, Boxen & Karten, Bilder & Galerien, Projekte, Aktuelles, Veranstaltungen, Menschen, Partner, Spenden & Mitgliedschaft, Kontakt, FAQ & Downloads, Ganze Seiten, Startseiten.
- **Seitenvorlagen-Auswahl beim Anlegen einer neuen Seite:** Das native Modal für Start-Patterns (`blockTypes: core/post-content`) zeigt die ganzen Seiten.
- **Schutz:** Seitenvorlagen setzen Abschnitte als `contentOnly`. Redakteure ändern dann Texte und Bilder, nicht die Struktur. Im Expertenmodus lassen sich Abschnitte per Klick entsperren.
- **CPT-Editoren** mit `template` + `templateLock: 'insert'`. Felder werden über Block Bindings direkt im Inhalt bearbeitet, dazu kommt eine Seitenleiste „Projektdaten“ bzw. „Veranstaltungsdaten“ mit verständlichen Feldern.
- **Editor-Plugin „Wir-mittendrin-Hilfe“:**
  - Seitenleiste mit Kontexthilfe zum gewählten Block
  - Umschalter für den Modus
  - Hinweise vor dem Veröffentlichen: fehlende Alternativtexte, Überschriftenhierarchie, Kontrast, leere Links, PDF-Hinweise (über die Pre-Publish-Checks)
- **Einsteigermodus im Editor:**
  - eingeschränkte Freiwahl von Farben, Größen und Abständen (nur Palette und Presets) über theme.json-Settings und `block_editor_settings_all`
  - kuratierter Inserter über `allowed_block_types_all`
  - Pattern-Bibliothek im Vordergrund
  - Spike in Phase 2: Bestehende Abstandswerte sollen beim Ausblenden der Regler weiter korrekt gerendert werden.

---

### 9.1 Vereinfachte visuelle Seitenabschnittsverwaltung „Seitenaufbau“ (Ergänzung 1)

**Grundsatz:** Es gibt kein zweites Datenmodell. Abschnitte sind die **Blöcke der obersten Ebene** im Inhalt der Seite (`post_content`, in der Regel Group/Cover mit Section Style oder eingefügte Patterns). Alle Aktionen nutzen die offiziellen Aktionen des Block-Editor-Stores (`core/block-editor`: `moveBlocksUp/Down`, `moveBlockToPosition`, `duplicateBlocks`, `removeBlocks`, `insertBlocks`, `updateBlockAttributes`). Damit greifen Undo/Redo, Autosave, Revisionen und Sperren nativ.

**Voraussetzung:** Die Startseite ist eine **normale statische Seite** (Einstellung „Startseite zeigt: eine statische Seite“). `front-page.html` rendert deren Inhalt. Dadurch ist die Startseite mit dem Seitenaufbau bearbeitbar, besitzt Revisionen und bleibt bei einem Theme-Wechsel erhalten. Der Assistent richtet das ein, ohne Bestehendes zu überschreiben.

**Funktionen je Abschnitt:**

| Funktion | Umsetzung (nativ, wo möglich) |
|---|---|
| Verständliche Bezeichnung | `metadata.name` des Blocks (Core-Funktion „Umbenennen“); Patterns setzen ihn vor (z. B. „Kopfbereich mit Bild“), Fallback ist der Pattern- oder Blocktitel |
| Kleine Vorschau | `BlockPreview` des echten Blocks im aktiven Design (verkleinert, lazy) |
| Inhaltszusammenfassung | aus dem Block abgeleitet: erste Überschrift + Textanfang + Anzahl der Bilder und Buttons („Überschrift ‚Gemeinsam stark‘ · 2 Buttons · 1 Bild“) |
| Bearbeiten | springt im Editor zum Block (`selectBlock` + Scroll) bzw. öffnet die Seite im Editor an dieser Stelle |
| Verschieben | Drag-and-drop **und** Buttons „Nach oben“/„Nach unten“, „An Position …“, tastaturbedienbar, Ansage über `speak()` (aria-live) |
| Duplizieren / Löschen | `duplicateBlocks` / `removeBlocks` nach Bestätigungsdialog (Rückgängig über Undo, zusätzlich ist der Stand in den Revisionen) |
| Ein- und Ausblenden | Phase 1b: Core-Blocksichtbarkeit gibt es ab 7.0, aber nur per CSS (Markup bleibt im DOM) und mit festen Breakpoints. Zum vollständigen Ausblenden ist deshalb vorgesehen: das Attribut `wir-mittendrin.hidden` über einen Filter auf `render_block`. Ausgeblendete Abschnitte werden im Frontend nicht ausgegeben, bleiben im Inhalt und sind im Editor als „ausgeblendet“ markiert. |
| Als Vorlage speichern | nativer **Pattern-Mechanismus** (`wp_block`, wahlweise synchronisiert oder nicht); erscheint unter „Meine Vorlagen“ in der Bibliothek |
| „Abschnitt hinzufügen“ | großer, gut sichtbarer Button zwischen und unter den Abschnitten, öffnet die Vorlagenbibliothek (9.2) |

**Integrationsvarianten (technischer Prototyp in Phase 2, Entscheidung als ADR-016):**
- **A (bevorzugt):** Ein Panel „Seitenaufbau“ im Block-Editor (`PluginSidebar` / Seitenbereich, standardmäßig im Einsteigermodus geöffnet). Es arbeitet direkt auf dem Editor-Store, die Live-Vorschau zeigt die Seite daneben.
- **B (ergänzend):** Ein Einstieg „Seitenaufbau“ aus dem Cockpit bzw. der Seitenliste. Er öffnet den Editor im fokussierten Modus mit diesem Panel. Es gibt keine eigene Speicherlogik, sondern dieselbe Editor-Instanz.
- **Bewertungskriterien:** Klickanzahl in den Nutzerszenarien, Zuverlässigkeit (Undo, Autosave, Sperren), Barrierefreiheit, Aufwand und Wartbarkeit gegenüber Core-Änderungen (z. B. Zoom-out-Modus von Core: Wenn dieser bereits Teile davon abdeckt, wird er genutzt).
- **Geltungsbereich:** Startseite und alle Seiten. Bei Beiträgen ist das Panel optional, weil Beiträge eher fließender Text sind.

### 9.2 Visuelle Vorlagenbibliothek (Ergänzung 3)

- **Eigenes Modal** im Editor und im Seitenaufbau. Als Datenquelle dienen die **registrierten Block-Patterns** (Core-Store) + eigene Muster des Nutzers (`wp_block`) + ein Metadaten-Register von Wir-mittendrin.
- **Metadaten-Register:** pro Pattern-Slug verständlicher Name, Kurzbeschreibung, Anwendungsbeispiel („Ideal für: Einladung zum Sommerfest“), Kategorie, Suchbegriffe, benötigte Module, empfohlene Designs. Es wird über den Filter `wir_mittendrin_pattern_library` erweitert.
- **Vorschauen:**
  - live per `BlockPreview` mit den **Global Styles des aktiven Designs**, also immer in Farben, Schriften und Formen des gewählten Designs
  - virtualisierte Liste + Lazy Rendering für Performance
  - zusätzlich statische Vorschaugrafiken (beim Build automatisch per Playwright je Design erzeugt) als schneller Platzhalter und für die Admin-Seite „Seitenlayouts“
- **Bedienung:**
  - Kategorien, Suche (Name, Beschreibung, Suchbegriffe, Synonyme)
  - **Favoriten** und **zuletzt verwendet** (Benutzer-Meta), Bereich **„Meine Vorlagen“**
  - Detailansicht mit großer Vorschau (Desktop/Tablet/Smartphone) vor dem Einfügen
  - Einfügen mit **einem Klick** aus der Kachel bzw. mit einem zweiten Klick aus der Detailansicht, an der gewählten Position
- **Fehlendes Modul:** Die Vorlage bleibt sichtbar (Metadaten liegen auch ohne Plugin im Theme-Manifest) und trägt das Schloss-Symbol. Der Text dazu erklärt, was fehlt: „Diese Vorlage zeigt automatisch deine Veranstaltungen. Dafür wird das Modul ‚Veranstaltungen‘ aus Wir-mittendrin Core benötigt.“ Administratoren erhalten den Button „Modul aktivieren“ bzw. „Plugin aktivieren“, alle anderen den Hinweis „Bitte wende dich an die Administration“.

### 9.3 Vererbung globaler und individueller Gestaltung (Ergänzung 4)

- **Ebenen:**
  1. Design (Werkseinstellung)
  2. Globale Anpassung (Global Styles)
  3. Komponentenstil (Block-Style/Section Style)
  4. Individuell am Element (Block-Attribute)
- **Regel:** Ein Wert wird **nur gespeichert, wenn er überschrieben ist**. Fehlt er, gilt die Ebene darüber.
- **Technik:**
  - Das Frontend rendert über CSS-Variablen mit Fallback auf die globalen Tokens (z. B. `border-radius: var(--vw-card-radius, var(--wp--custom--card--radius))`).
  - Core-Blöcke nutzen ihre nativen Style-Attribute, Wir-mittendrin-Komponenten (Box, Slider, Karten) dasselbe Prinzip.
- **Anzeige im Editor:** An jeder unterstützten Eigenschaft steht ein Kennzeichen „Global“ (neutral) oder „Individuell“ (farbig markiert, mit Punkt) und die Aktion **„Globale Einstellung verwenden“**, die das Attribut entfernt.
  - Für Core-Blöcke wird das über `editor.BlockEdit` als Zusatzpanel „Gestaltung dieses Elements“ ergänzt, das die gesetzten Überschreibungen aus `style`, `backgroundColor`, `className` usw. ausliest und einzeln zurücksetzt.
  - Die nativen Regler bleiben der **einzige** Ort, an dem Werte gesetzt werden; die Markierung zeigt nur an, sie speichert nichts doppelt.
- **Betroffene Elemente sichtbar machen:**
  - Ein **Verwendungsindex** (Post-Meta `_wir_mittendrin_usage`, aktualisiert bei `save_post` durch Block-Parsing) zählt, welche Komponenten und Stile wo verwendet werden.
  - Globale Einstellungsseiten zeigen damit zum Beispiel „Diese Änderung betrifft alle Karten (34 auf 9 Seiten) – Ausnahmen: 3 Karten mit individueller Farbe“, mit Links.
  - Die Vorschau zeigt vorher und nachher.
- **Abgedeckte Eigenschaften:** Hintergrundfarbe, Schriftgröße, Abstände, Eckenradius, Rahmen, Schatten, Button-Stil, Bildseitenverhältnis, Slideshow-Einstellungen (Autoplay, Geschwindigkeit, Effekt, Indikatoren …).
- **Globale Standards für Slider und Karten** liegen in der Einstellungs-Registry, da theme.json dafür keine Struktur bietet. Jeder Slider erbt diese Standards und kann sie überschreiben.

## 10. Administrationsoberfläche „Wir-mittendrin“

**Technik:** React-App unter `admin.php?page=wir-mittendrin` mit Hash-Routen, Daten über `wir-mittendrin/v1` und Einstellungs-Registry, Speichern mit Bestätigung (Snackbar), Warnung bei ungespeicherten Änderungen (`beforeunload` + Routenwechsel), Sicherheitsabfragen über `ConfirmDialog`.

**Bedienelemente (gemeinsames Paket `packages/admin-ui`):**
- Farbfeld mit Kontrastampel
- Schieberegler mit Zahlenfeld und Einheit
- visuelle Auswahlkacheln mit Mini-Vorschau
- Ein/Aus-Schalter mit Klartext („Sichtbar“ / „Ausgeblendet“)
- Reset pro Einstellung („↺ Standard: 1200 px“)
- „Erweitert“-Aufklappbereich (progressive Offenlegung)
- Hilfeblock je Seite mit den 5 Fragen aus Anforderung 39

**Menüstruktur nach Benutzeraufgaben (Ergänzung 2):** Es gibt drei Aufgabenbereiche plus Übersicht und Hilfe. Die Detailseiten aus dem ursprünglichen Menüvorschlag bleiben als Unterseiten erhalten. **Jede Einstellung hat genau einen Ort.** Andere Stellen verlinken nur dorthin.

| WP-Untermenü | Inhalt (Unterseiten in der App) | Liegt in | Sichtbar für |
|---|---|---|---|
| **Übersicht** | Cockpit mit drei großen Einstiegskacheln „Inhalte pflegen“, „Webseite gestalten“, „Webseite verwalten“ + Schnellaktionen + „Fehlt noch“-Liste + Schnellstart-Assistenten | Theme (Widgets aus dem Plugin) | alle Redaktionsrollen (inhaltlich gefiltert) |
| **Inhalte pflegen** | Seiten (mit „Seitenaufbau“) · Beiträge · Projekte · Veranstaltungen · Bilder und Galerien · Team und Vorstand · Partner und Sponsoren | Hub im Theme; Listen nativ (Seiten und Beiträge bleiben zusätzlich im WP-Standardmenü, die CPTs hängen per `show_in_menu => 'wir-mittendrin'` **nur** hier) | Redaktion, Administrator |
| **Webseite gestalten** | Designs · Farben und Schriften · Startseite · Seitenlayouts · Kopfbereich · Navigation · Fußbereich · Boxen und Inhaltsabschnitte · Mobile Darstellung | Theme | nur `edit_theme_options` |
| **Webseite verwalten** | Module · Datenschutz (inkl. Barrierefreiheits-Hinweise) · Formulare (inkl. Einsendungen, Spenden- und Mitgliedschaftsdaten) · Suchmaschinen · Einstellungen (Modus, Cockpit) · Import und Export · Updates · Werkzeuge · Barrierefreiheit | Theme + Plugin | nur `manage_options` (Einsendungen zusätzlich mit eigener Capability) |
| **Hilfe** | durchsuchbares Handbuch, Kontexthilfe, Einrichtungsassistent erneut starten | Theme + Plugin | alle |

Anmerkungen:
- „Spenden und Mitgliedschaft“ sind **Inhalte** (Spendenseite, Mitgliedschaftsseite, Bankdaten in den Vereinsdaten) und werden über Vorlagen gepflegt. Die zugehörigen Einstellungen liegen unter „Webseite verwalten“ › Formulare bzw. in den Vereinsdaten.
- „Navigation“ öffnet einen vereinfachten Menü-Editor auf Basis der nativen `wp_navigation`-Einträge (Seiten hinzufügen, Reihenfolge, Untermenü) mit Link zum vollen Editor im Expertenmodus.
- **Berechtigungen werden serverseitig durchgesetzt:** Menüeinträge, REST-Routen und Seiten prüfen Capabilities einzeln. Ausblenden ist nur Komfort, nie Schutz.

**Suche:** Ein clientseitiger Index aus der Registry (Labels, Hilfetexte, Synonyme wie „Logo größer“ → Kopfbereich › Logo-Größe) springt direkt zur Einstellung.

**Rechte:** Gestaltung und Website-Bereich nur mit `edit_theme_options` bzw. `manage_options`. Redakteure sehen Übersicht, Schnellstart (Inhalte), Inhaltsbereiche und Hilfe.

**Cockpit:**
- Inhalte:
  - aktives Design mit Vorschau
  - Zählerstände
  - letzte Beiträge, aktuelle Projekte, kommende Termine, Entwürfe
  - Einrichtungsfortschritt
  - Checkliste „Fehlt noch“: Impressum, Datenschutzseite, Logo, Kontakt, Alternativtexte (Anzahl, mit Link zur gefilterten Mediathek), Kontrastwarnungen, Systemhinweise (PHP-Version, fehlendes SMTP-Plugin, Seite nicht öffentlich)
- Schnellaktionen
- **Keine Werbung**; jeder Hinweis lässt sich ausblenden.

---

### 10.1 Bedienkomfort und Fehlbedienungsschutz (Ergänzung 5)

- **Aktionslogik (überall gleich):**

  | Aktion | Darstellung | Verhalten |
  |---|---|---|
  | Veröffentlichen | Primär, gefüllt, Primärfarbe, Symbol ✓, Text „Veröffentlichen“ | macht Änderungen sichtbar; vorher Zusammenfassung bei Design- und globalen Änderungen |
  | Speichern / Entwurf speichern | Sekundär, Rahmen | speichert ohne Sichtbarkeit nach außen |
  | Vorschau | Sekundär mit Auge-Symbol | öffnet die sichere Vorschau |
  | Abbrechen / Verwerfen | Tertiär, Textlink | verwirft ungespeicherte Änderungen nach Rückfrage |
  | Löschen / Zurücksetzen | Destruktiv, rot, immer räumlich getrennt | Bestätigungsdialog mit Klartext über die Folgen und „Rückgängig“-Hinweis |

  Sie wird als Komponente in `packages/admin-ui` umgesetzt, die Admin-App nutzt keine Einzelbuttons.
- **Entwurf und Veröffentlichung getrennt:**
  - Inhalte nutzen die nativen Status Entwurf/Veröffentlicht + Autosave + Revisionen.
  - Gestaltungs- und globale Einstellungen erhalten eine **Entwurfsebene** (`wir_mittendrin_settings_draft`, Design-Entwurf im Design-Manager). Änderungen landen zuerst im Entwurf, sind in der Vorschau sichtbar und werden mit „Veröffentlichen“ übernommen. Beim Veröffentlichen entsteht eine Revision bzw. ein Einstellungs-Backup.
  - Ein Statusband zeigt: „Du siehst einen unveröffentlichten Entwurf (3 Änderungen)“.
- **Automatische Zwischenspeicherung:** Inhalte über den nativen Autosave; Einstellungsentwürfe werden nach 2 s Inaktivität automatisch als Entwurf gespeichert, **nie automatisch veröffentlicht**.
- **Wiederherstellen:**
  - Für Inhalte gibt es eine verständliche Revisionsansicht (Einstieg „Frühere Version wiederherstellen“ mit Datum, Autor, Vorschau; technisch die native Revisions-UI).
  - Für Gestaltung gibt es den Verlauf „Gestaltungsversionen“ (Global-Styles-Revisionen + Einstellungs-Backups) mit Vorschau und Wiederherstellung.
- **Wirkungsort-Hinweis** an jeder Einstellung: „Sichtbar auf: allen Seiten im Kopfbereich“ mit Link „Zeigen“, der die Vorschau an diese Stelle scrollt und den Bereich hervorhebt.
- **Leere Zustände:** jeweils Erklärung, Illustration und genau eine nächste Aktion (z. B. „Noch keine Projekte. Projekte zeigen, wofür euer Verein Spenden sammelt. → Erstes Projekt anlegen“).
- **Ersteinrichtung ohne Technikentscheidungen:** Der Assistent fragt nur nach Inhalten und Geschmack. Technische Werte (Breiten, Permalinks, Bildgrößen) setzt er mit sinnvollen Standards und erklärt sie nur auf Nachfrage.
- **Ein Ort pro Eigenschaft:** Das Register markiert pro Einstellung ihren **Eigentümer**. Farben und Schriften schreibt die Wir-mittendrin-Seite direkt in die Global Styles (derselbe Speicher wie im Site Editor, keine Kopie). Ein CI-Test prüft, dass kein Schlüssel zweimal registriert ist.
- **Premium-Optik und UX-Entwürfe vor der Umsetzung:** Phase 4 beginnt mit **4a UX-Entwürfe**, und es gibt eine Freigabe, bevor die Admin-Oberfläche final implementiert wird.
  - Klickbare HTML-Entwürfe der Bereiche Cockpit, Designs (Auswahl, Vorschau, Wechsel), Farben und Schriften, Seitenaufbau, Vorlagenbibliothek, Einrichtungsassistent, Slideshow-Bearbeitung und Einstellungsseite mit Vererbungsanzeige.
  - Dazu dokumentierte Benutzerflüsse (`docs/ux/`), Gestaltungsrichtlinien der Admin-Oberfläche (Typografie, Abstände, Farben, Zustände, Tonalität) und ein Abgleich mit den Nutzerszenarien.

## 11. Benutzerführung

- **Einrichtungsassistent** (13 Schritte wie gefordert):
  - Fortschrittsbalken, „Überspringen“ und „Später fortsetzen“; der Zustand wird gespeichert.
  - Wird nach der Theme-Aktivierung **angeboten**, nicht erzwungen, und ist jederzeit wieder aufrufbar.
  - **Nie überschreiben:** Bei Seiten mit gleichem Namen oder Slug, vorhandener Startseite oder vorhandenen Menüs stellt er eine Rückfrage („Vorhandene verwenden“ / „Neue anlegen“ / „Überspringen“).
  - Erstellt Seiten als **Entwurf** oder veröffentlicht sie nur auf ausdrückliche Wahl.
- **Schnellstart-Assistenten:** jeweils 2–4 Schritte, Ergebnis ist ein fertiger Entwurf mit passendem Pattern im Editor, geöffnet mit Hinweis-Tour (optional, abschaltbar).
- **Sprache:** Du-Form (wie im Beispieltext), Fachbegriffe nur als Zusatz („Kopfbereich (Header)“).
- **Einsteiger-/Expertenmodus:** pro Benutzer, Standard ist Einsteiger. Administratoren können den Modus für Rollen fest vorgeben. Ein Wechsel blendet nur ein oder aus und löscht nichts.
- **Expertenmodus zusätzlich:** freie Abstände, Typografie im Detail, Werte pro Gerät, Layoutparameter, CSS-Klassen, individuelles CSS (nur `edit_css` / `unfiltered_html`, gespeichert über den nativen Mechanismus der Global Styles), erweiterter Kopf- und Fußbereich, Animationsdetails.

---

## 12. Eigene Blöcke und Block-Patterns

**Eigene Blöcke (Plugin):**

| Block | Zweck | Ohne JS |
|---|---|---|
| `wir-mittendrin/slider` + `slide` | Slideshow/Karussell für Bilder, Bild-Text, Hero, Karten, Zitate; Quelle manuell oder aus einer Abfrage (Projekte, Beiträge, Termine, Personen, Partner) | horizontale Scroll-Snap-Liste, alle Inhalte erreichbar |
| `wir-mittendrin/query-filter` | Filter (Kategorie, Status) für Query Loops | Formular mit GET-Parametern |
| `wir-mittendrin/event-list`, `event-calendar`, `event-ics` | Termine aus der Termin-Tabelle, Kalender, ICS-Download | serverseitig gerendert |
| `wir-mittendrin/progress` | Fortschritt nur aus echten Projektdaten; ohne Daten wird nichts ausgegeben | ja |
| `wir-mittendrin/donation` | Bankverbindung, IBAN kopieren, Verwendungszweck, EPC-QR-Code (GiroCode), Beispielbeträge **als Links/Hinweise**, PayPal und externe Plattformen als Links | Kopieren ist optional |
| `wir-mittendrin/membership-tiers` | Mitgliedschaftsarten/Beiträge | ja |
| `wir-mittendrin/downloads` | Dateiliste mit Format, Größe, Datum aus der Mediathek | ja |
| `wir-mittendrin/form` + `field-*` | Formularbaukasten (Text, Mehrzeilig, E-Mail, Telefon, Auswahl, Mehrfachauswahl, Checkbox, Datum, Überschrift, Info) | normaler POST, serverseitige Validierung |
| ~~`wir-mittendrin/gallery-lightbox`~~ | **entfällt (Phase 1b):** Core-Lightbox kann seit 7.0 Galerie-Navigation | – |
| `wir-mittendrin/gallery-filter` | Galerie mit Kategorien/Filter | alle Bilder sichtbar |
| `wir-mittendrin/before-after` | Vorher-Nachher (Range-Input, tastaturbedienbar) | beide Bilder untereinander |
| `wir-mittendrin/privacy-embed` + Filter auf `core/embed` | Zwei-Klick-Lösung für YouTube/Vimeo/Karten, Consent-Plugin-Hooks | Link zum Dienst |
| `wir-mittendrin/map-link` | Kartenlink mit lokalem Platzhalterbild | ja |
| `wir-mittendrin/counter` | Kennzahl, optional animiert hochzählend | Zahl statisch |
| ~~`wir-mittendrin/tabs`~~ | **entfällt (Phase 1b):** Core-Tabs seit 7.1 | – |
| ~~`wir-mittendrin/breadcrumbs`~~ | **entfällt (Phase 1b):** Core-Breadcrumbs seit 7.0; JSON-LD ergänzt das SEO-Modul | – |

**Patterns (Theme, Core-Blöcke; plugin-abhängige werden nur mit Plugin registriert):**
- **Abschnitte:**
  - Hero ×10 (vollflächig, Overlay, Bild links, Bild rechts, ohne Bild, Slideshow, Infokarten, Spendenaufruf, Veranstaltungshinweis, Video)
  - Text und Bild: Überschrift + Einleitung, Vollbild, Bild/Text, Text/Bild, 2-/3-spaltig
  - Boxen und Karten: Info-, Icon- und Kartenraster
  - Medien und Inhaltslisten: Galerien, Karussells, Projekte, Beiträge, Termine, Team, Vorstand, Sponsoren, Logos
  - Weitere Abschnitte: Zitat, Erfahrungsbericht, Kennzahlen, Zeitleiste, Fortschritt, Spenden-CTA, Mitglieds-CTA, Downloads, Akkordeon, Tabs, FAQ, Kontakt, Formular, Video, Kartenlink, Trenner, Buttons, CTA
- **Boxen:** 18 Boxentypen als Patterns + Section Styles. Die Varianten (Rahmen, Fläche, Schatten, rund oder kantig, Bild oben, Bild seitlich, Text auf Bild, Icon oben oder seitlich) sind über Block-Styles umschaltbar. Gleich hohe Karten entstehen über CSS Grid + **Subgrid**: Bild, Titel, Text und Button stehen in allen Karten einer Reihe auf derselben Linie, Buttons am Kartenfuß. **Titel, Pflichtangaben und Buttons werden nie abgeschnitten.** Gekürzt werden höchstens Anreißertexte in automatischen Übersichten, und zwar serverseitig auf Wortgrenze mit „…“, wobei der volle Text auf der Detailseite steht. Der Editor warnt bei sehr langen Kartentexten („Dieser Text ist deutlich länger als in den anderen Karten“).

**Slideshow und Karussell, verbindliche Ergänzungen (Ergänzung 6):**
- **Inhalte wählen:** Bilder aus der Mediathek (Mehrfachauswahl) oder vorhandene Inhalte (Projekte, Beiträge, Termine, Personen, Partner) per Suchauswahl bzw. automatisch nach Regel („die 6 neuesten laufenden Projekte“). Bestehende Karten oder Abschnitte lassen sich als Slide übernehmen.
- **Visuelle Slide-Verwaltung** im Editor: Leiste mit Miniaturen, Drag-and-drop **und** Buttons/Tastatur (Pfeile, „Nach vorne“/„Nach hinten“), Einzel-Vorschau eines Slides, Duplizieren und Ausblenden einzelner Slides.
- **Zwei Bildfokuspunkte (Desktop und Smartphone)** pro Slide und im Hero (`focalPoint` + `focalPointMobile`, ausgegeben als `object-position` über CSS-Variablen pro Breakpoint), optional ein eigenes Smartphone-Bild (`<picture>` mit `media`).
- **Beschriftung pro Slide** (Überschrift, Text, bis zu zwei Buttons, Link, Bildunterschrift/Urheber), ohne Beschriftung funktioniert es auch.
- **Vererbung:** Alle Slider übernehmen die globalen Standards (9.3), Abweichungen werden markiert und lassen sich zurücksetzen.
- **Zugänglich ohne Drag-and-drop**, ohne Maus und ohne JavaScript (Scroll-Snap-Liste).

**Verbindlicher Umfang:** Alle Galerievarianten (inkl. Masonry, Collage, filterbare und kategorisierte Galerie, Vorher-Nachher, horizontale Galerie), alle Slideshow-Typen, alle 18 Boxentypen + Darstellungsvarianten sowie die Kalender-Monatsansicht sind Bestandteil des Gesamtprojekts. Abschnitt 22 regelt nur die **Reihenfolge**.
- **Ganze Seiten:** die 27 geforderten Vorlagen (Rechtstexte als deutlich markierte Platzhalter ohne Rechtsversprechen) + **6 Startseiten**. Alle funktionieren mit allen 4 Designs, das prüft die visuelle Regression.
- **Templates:**
  - index, front-page, home, page, page-ohne-titel, page-breit, single, archive, category, search, 404
  - single-/archive-vw_project, -vw_event, -vw_person, -vw_partner, taxonomy-*

---

## 13. Sicherheitskonzept

- **Eingaben:**
  - jede REST-Route mit `permission_callback` (Capability-Prüfung, niemals `__return_true` bei schreibenden Routen) und `args`-Schema
  - Sanitizing pro Feldtyp aus der Registry
  - Escaping kontextbezogen bei der Ausgabe (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`, `wp_json_encode` für JSON-LD)
- **Admin-Formulare/AJAX:** Nonces (REST-Nonce `wp_rest`, Formular-Nonces), keine Aktionen per GET.
- **Datenbank:** ausschließlich `$wpdb->prepare()`, eigene Tabelle mit `dbDelta` + Versions-Migration.
- **Frontend-Formulare:**
  - Nonce sowie Honeypot, Mindestausfüllzeit (signierter Zeitstempel), Rate Limiting pro gehashter IP und Formular (Transients/Objekt-Cache)
  - optionale Proof-of-Work-Prüfung ohne externe Dienste
  - Header-Injection-Schutz bei `wp_mail`
  - **keine Datei-Uploads in Version 1** (zu hohes Risiko gegenüber dem Nutzen)
- **Importe:**
  - nur JSON gegen ein versioniertes Schema
  - Pattern-Markup durch `wp_kses_post` + Block-Parser-Validierung
  - kein `unserialize`, kein PHP- oder JS-Code
  - Medien nur aus dem mitgelieferten Demo-Paket mit Prüfung auf Typ und Endung (`wp_check_filetype_and_ext`)
- **Individuelles CSS:** nur für `edit_css`; wird über den Core-Mechanismus gespeichert und gefiltert.
- **Ausgabe sensibler Daten:**
  - Personen-E-Mail und -Telefon nur, wenn `publish_*` aktiv ist, auch nicht in REST/`_embed`. Dafür gibt es ein eigenes `prepare_item_for_response`-Filtering bzw. `show_in_rest` mit Kontext `edit`.
  - Einsendungen nie öffentlich
- **Updates:** signierte Release-Manifeste und Pakete (Ed25519) + SHA-256, Details in 18.1.
- **Werkzeuge:**
  - PHPCS mit WordPress-Coding-Standards + Security-Sniffs, PHPStan (Level 6+, `phpstan-wordpress`)
  - `composer audit` / `npm audit` in CI
  - Plugin Check / Theme Check
- **Security-Audit vor 1.0:** manuelles Review aller Eingabepfade (Checkliste OWASP + WP-spezifisch), Bericht mit Befunden und Behebungen in `docs/sicherheit/audit-1.0.md`, `SECURITY.md` mit Meldeweg.

---

### 13.1 Schlüsselverwaltung für gespeicherte Formulardaten (Ergänzung 7, ADR-017)

**Befund zum ursprünglichen Vorschlag:** Ein aus `wp_salt()` abgeleiteter Schlüssel ist ungeeignet. Das Ändern der Sicherheitsschlüssel in `wp-config.php` (eine übliche Maßnahme nach einem Vorfall, die viele Sicherheits-Plugins automatisieren) würde alle Einsendungen unlesbar machen. **Der Vorschlag wird verworfen.**

**Neues Konzept: Umschlagverschlüsselung**
- **Datenschlüssel (DEK):** zufällige 256-Bit-Schlüssel (`random_bytes`), versioniert (`key_id`). Jede Einsendung wird mit XChaCha20-Poly1305 (`sodium_crypto_aead_xchacha20poly1305_ietf_*`, Zusatzdaten = Formular-ID und Einsendungs-ID) mit dem aktiven DEK verschlüsselt.
- **Hauptschlüssel (KEK):** schützt die DEKs, die nur „eingepackt“ in der Option `wir_mittendrin_keyring` liegen. Mögliche Quellen in absteigender Priorität:
  1. **Konstante `WIR_MITTENDRIN_ENCRYPTION_KEY` in `wp-config.php`** (empfohlen, liegt außerhalb der Datenbank; ein Datenbank-Leak allein reicht dann nicht zum Entschlüsseln)
  2. Ersatzweise ein bei der Einrichtung zufällig erzeugter KEK in einer eigenen Option. Das Cockpit warnt dann verständlich, dass ein Datenbank-Backup die Daten nicht schützt, mit Schritt-für-Schritt-Anleitung zum Umzug in die Konstante.
- **Rotation:**
  - *KEK-Rotation:* DEKs werden neu eingepackt; das geht schnell, die Einsendungen bleiben unverändert.
  - *DEK-Rotation:* Ein neuer DEK wird aktiv. Alte Einsendungen werden per Hintergrund-Batch (WP-Cron, fortsetzbar, mit Fortschrittsanzeige) neu verschlüsselt. Der alte DEK wird erst entfernt, wenn keine Einsendung ihn mehr nutzt.
  - Beide Varianten sind als Werkzeug im Admin mit Bestätigung verfügbar und zusätzlich per WP-CLI-Befehl.
- **Wiederherstellung:**
  - Bei der Aktivierung der Speicherung wird ein **Wiederherstellungsschlüssel** angezeigt und als Datei angeboten (der KEK, Base64, mit Prüfsumme), verbunden mit dem Hinweis, ihn offline zu verwahren.
  - Mit diesem Schlüssel lässt sich der Schlüsselbund nach Verlust der Konstante oder bei einem Serverumzug wiederherstellen.
  - Ohne Schlüssel bleiben Daten unlesbar. Das ist beabsichtigt und dokumentiert, die Daten werden **nicht** gelöscht, und das Cockpit erklärt die Lage.
- **Prüfwert:** Der Schlüsselbund enthält einen verschlüsselten Testwert. Beim Laden wird geprüft, ob der KEK passt. Ist das nicht der Fall, gibt es eine klare Fehlermeldung statt stiller Fehler, und neue Einsendungen werden dann nicht gespeichert, sondern nur per E-Mail zugestellt (mit Hinweis an den Administrator).
- **Backup und Restore:** Das Datenbank-Backup enthält Einsendungen + eingepackte DEKs, die `wp-config.php` den KEK. Das Administratorhandbuch beschreibt, welche Teile zusammen gesichert werden müssen und wie die Wiederherstellung auf einem neuen Server mit dem Wiederherstellungsschlüssel funktioniert.
- **Migration:** Schlüsselbund und Einsendungen tragen eine `schema_version`. Künftige Verfahrenswechsel laufen als fortsetzbare Neu-Verschlüsselung. Vor jeder Migration wird eine Sicherung der betroffenen Daten angelegt (18.1).
- **Grundsatz Datenminimierung:** Die Speicherung bleibt standardmäßig **aus**; Löschfristen gelten auch für verschlüsselte Daten.

### 13.2 Nicht-Öffentlichkeit von Einsendungen und serverseitige Berechtigungen

- **Registrierung von `vw_submission`:** `public=false`, `publicly_queryable=false`, `show_in_rest=false`, `exclude_from_search=true`, `rewrite=false`, `query_var=false`, `can_export=false`, eigene Capabilities (`read_vw_submissions` usw., standardmäßig nur Administrator).
- **Ausschlüsse:** Einsendungen sind ausgeschlossen aus Sitemaps (`wp_sitemaps_post_types`), Feeds, Suche, oEmbed und dem WXR-Export.
- **Zugriff** nur über eine eigene REST-Route mit `permission_callback` + Nonce. Antworten mit `Cache-Control: private, no-store`.
- **Automatisierte Negativtests** (anonym, als Mitarbeiter, Autor und Redakteur):
  - `/wp-json/wp/v2/*` inklusive `?rest_route=`-Variante, `_embed`, `_fields`, Suche (`/wp/v2/search`)
  - `?p=ID`, `?post_type=vw_submission`, Feeds, Sitemap, Export, Privacy-Exporter (nur verifizierte Anfragen)
  - Wir-mittendrin-Routen, Admin-AJAX
  - **Erwartung überall:** kein Zugriff und keine Metadaten in der Antwort.
- **Weitere öffentliche Daten:** Dasselbe Testmuster gilt für Personen-Kontaktdaten (nur bei Freigabe), Entwürfe und die Design-Vorschau.
- **Grundsatz:** Jede schreibende oder vertrauliche Aktion prüft die Capability serverseitig; ausgeblendete Bedienelemente gelten nie als Schutz. Ein CI-Test prüft, dass jede registrierte Wir-mittendrin-REST-Route einen `permission_callback` außer `__return_true` hat (Ausnahme: ausdrücklich öffentliche Lese-Routen auf einer Positivliste).

### 13.3 Öffentliche Formulare mit Seiten-Cache, mit und ohne JavaScript

- **Problem:** Nonces in gecachtem HTML veralten bzw. werden zwischen Besuchern geteilt.
- **Mit JavaScript:** Vor dem Absenden wird über eine nicht gecachte REST-Route ein frisches, kurzlebiges Formular-Token geholt (HMAC über Formular-ID + Zeitfenster), das Absenden läuft per `fetch`.
- **Ohne JavaScript:**
  - Das Formular sendet per `POST` an `admin-post.php`, das von Seiten-Caches nicht gecacht wird.
  - Das HTML enthält ein HMAC-signiertes Zeit-Token mit längerer Gültigkeit (Standard 7 Tage, passend zu typischen Cache-Laufzeiten), dazu Honeypot, Mindestausfüllzeit, Origin/Referer-Prüfung und Rate Limiting.
  - Ist das Token abgelaufen, erscheint eine verständliche Seite, die Eingaben erhalten bleiben, und der Nutzer sendet erneut ab. Es entsteht nie ein stiller Verlust.
- **Testmatrix (E2E):** {Cache aus, WP Super Cache, LiteSpeed-ähnlicher Header-Cache} × {JS an, JS aus} × {gültig, abgelaufen, Spam-Honeypot, Rate-Limit}, jeweils mit erwarteter Rückmeldung und erwarteter E-Mail (Mailpit in wp-env).

## 14. Datenschutzkonzept (Privacy by Design)

- **Standardmäßig keine externen Anfragen:**
  - Schriften, Icons, Skripte und Styles lokal
  - keine Telemetrie, kein Tracking, keine Google Fonts
  - Gravatar-Hinweis im Cockpit mit Option zum Abschalten
  - automatischer Test, der ausgehende Requests der Demoseiten zählt; Soll: 0 fremde Hosts
- **Einbettungen:**
  - Standardmodus „Zwei-Klick“ für `core/embed`, `core/video` mit externer Quelle und Karten
  - Platzhalter lokal mit Dienstnamen und Datenschutzhinweis
  - Wird eines der unterstützten Consent-Plugins erkannt (Ziel: Complianz, Real Cookie Banner, Borlabs Cookie; Liste wird in Phase 6 verifiziert), delegiert Wir-mittendrin an dieses Plugin.
  - **Kein eigenes Cookie-Banner.**
- **Formulare:**
  - Datenminimierung (Standardfelder sparsam), Datenschutzhinweis-Feld
  - Speicherung standardmäßig **aus**; wenn aktiv, verschlüsselt mit Löschfrist (Standard 90 Tage) per Cron
  - Anbindung an die WordPress-Privacy-API: Exporter und Eraser per E-Mail, Textvorschlag für die Datenschutzerklärung über `wp_add_privacy_policy_content`
- **IP-Adressen** nur gehasht und kurzlebig für das Rate Limiting.
- **Hinweisseite „Datenschutz“ im Admin:** Checkliste (Impressum, Datenschutzseite, eingebettete Dienste, SMTP, Formularspeicherung) mit dem Hinweis „keine Rechtsberatung“.

---

## 15. Barrierefreiheitskonzept (Ziel WCAG 2.2 AA)

- **Struktur:** Landmarks (header/nav/main/footer, benannte navs), Skip-Link als erstes fokussierbares Element, eine H1 pro Seite in den Templates, semantische Listen und Tabellen.
- **Fokus:** sichtbare Fokusindikatoren in jedem Design (mindestens 2 px, Kontrast ≥ 3 : 1, `:focus-visible`), keine Verdeckung durch einen Sticky Header (`scroll-padding-top`).
- **Zielgrößen:** mindestens 24×24 px (WCAG 2.5.8), Ziel 44×44 px für Navigation und Buttons auf Mobilgeräten.
- **Interaktive Komponenten** nach den Mustern des ARIA Authoring Practices Guide:
  - Slider (Pause-Button, Autoplay standardmäßig aus, keine Auto-Rotation bei Fokus oder Hover, `prefers-reduced-motion`)
  - Lightbox/Dialog (`<dialog>`, Fokusfalle, Escape, Fokus-Rückgabe)
  - Akkordeon (`<details>`), Tabs (Pfeiltasten), mobiles Menü (Escape, Fokussteuerung)
- **Native Elemente zuerst,** ARIA nur ergänzend.
- **Vergrößerung:** bei 400 % Zoom und 320 px Breite ohne horizontales Scrollen bedienbar, Textabstände anpassbar (WCAG 1.4.12).
- **Redaktionshilfen:** Prüfungen auf Alternativtexte, Überschriftenhierarchie, Kontrast (Design und Block), Linktexte („hier klicken“), Hinweise zu barrierefreien PDFs, Vorlage für Leichte Sprache, Schreibtipps.
- **Keine Overlays.** Es gibt keine Konformitätsbehauptung ohne Prüfung. Die Dokumentation enthält eine Vorlage für eine Barrierefreiheitserklärung.
- **Tests:** axe-core automatisiert für alle Templates × 4 Designs × 4 Breiten, manuell Tastatur sowie Stichproben mit NVDA/Firefox, VoiceOver/Safari (macOS und iOS) und TalkBack.

---

## 16. Performancekonzept

- **Budgets pro Seite (Demoseiten, mobil, Lighthouse-Throttling):**
  - LCP < 2,5 s, CLS < 0,1, INP < 200 ms (Feldziel), Lighthouse Performance ≥ 90
  - Theme-CSS gesamt (gzip) < 35 kB auf einer typischen Seite
  - JS < 30 kB auf Seiten ohne interaktive Blöcke
  - Schriften: maximal 2 Familien und 4 Dateien geladen, `woff2`, Unicode-Subset Latin + Latin-Ext, `font-display: swap`, Preload der Hauptschrift
- **Laden nach Bedarf:**
  - Block-CSS über `wp_enqueue_block_style` und `should_load_separate_core_block_assets`
  - Script-Module nur in gerenderten Blöcken (Interactivity API)
  - Design-CSS nur für das aktive Design
- **Hero:** erstes Bild mit `fetchpriority="high"` und ohne Lazy Loading, korrekte `sizes`; Seitenverhältnisse fest gegen Layoutverschiebungen.
- **Datenbank:**
  - Abfragen mit `no_found_rows`, wo keine Paginierung nötig ist; Meta-Cache-Priming
  - Termin-Tabelle mit Index
  - Transients/Objekt-Cache für berechnete Daten (QR-Code als gecachtes SVG, Zählerstände im Cockpit)
- **Kompatibilität** mit Seiten-Caches: Formular-Nonces werden über einen nicht gecachten REST-Request nachgeladen, sodass das Caching ganzer Seiten möglich bleibt.
- **Reproduzierbares Verfahren:**
  - Lighthouse CI gegen wp-env mit festen Demoinhalten (Startseite, Projektliste, Projekt, Terminliste, Galerie, Beitrag) × 4 Designs
  - Ergebnisse als Artefakt und dokumentierte Umgebung in `docs/tests/performance.md`

---

## 17. Rollen und redaktionelle Pflege

| Fähigkeit | Administrator | Redakteur (Redaktion) | Autor/Mitarbeiter (eingeschränkt) |
|---|---|---|---|
| Design, globale Einstellungen, Import/Export, Module | ✔ (`edit_theme_options`, `manage_options`) | – | – |
| Seiten, Beiträge, Projekte, Termine, Personen, Partner, Formulare | ✔ | ✔ (eigene CPT-Caps, bei Aktivierung vergeben) | eigene Entwürfe; Autor veröffentlicht eigene Beiträge, Mitarbeiter nicht |
| Formulareinsendungen lesen | ✔ | optional (Einstellung) | – |
| Medien hochladen | ✔ | ✔ | Autor ✔ / Mitarbeiter – (WordPress-Standard) |

Es entstehen keine neuen Rollen. Eine Capability-Matrix und der Filter `wir_mittendrin_capability_map` erlauben Anpassungen. Rollen-Plugins wie „Members“ sind kompatibel.

---

## 18. Import, Export, Demoinhalte, Updates

- **Formate:**
  - `wir-mittendrin-settings` v1 (JSON): Bereiche wählbar (Design X, Kopfbereich, Farben …)
  - `wir-mittendrin-design` v1
  - `wir-mittendrin-patterns` v1
  - jeweils mit `schema_version`, `generator`, `exported_at` und Prüfsumme
- **Import mit Vorschau:** eine Diff-Ansicht zeigt pro Bereich, was sich ändert. Zur Wahl stehen „Übernehmen“, „Überspringen“ und „Zusammenführen“; vor dem Import wird automatisch ein Backup der Einstellungen angelegt (die letzten 10 werden behalten).
- **Demoinhalte:**
  - pro Design ein Set; Design 4 mit einer Demo nahe der Referenzstruktur, aber mit Platzhaltern
  - Medien ausschließlich CC0 oder selbst erstellt, mit Lizenzliste
  - Inhalte als „Beispiel“ gekennzeichnet, Import optional, Entfernen per Werkzeug
- **Vollmigration und Backups:** Verweis auf etablierte Plugins wie UpdraftPlus, Duplicator oder All-in-One WP Migration (Empfehlung, keine Abhängigkeit).
### 18.1 Update- und Wiederherstellungskonzept (Ergänzung 8, ADR-018)

- **Nativer Mechanismus:**
  - `Update URI` im Theme- und Plugin-Header
  - Die Filter `update_themes_{hostname}` / `update_plugins_{hostname}` liefern die Update-Information an die **normale WordPress-Update-Oberfläche** (Dashboard › Aktualisierungen, Auto-Update-Schalter, Upgrader). Es gibt keinen eigenen Installer.
- **Herkunftsprüfung:**
  - Das Release-Manifest (`release.json`: Version, Paket-URL, SHA-256, Mindestvoraussetzungen, Kompatibilitätsbereich, Hinweise) ist mit **Ed25519** signiert (`release.json.sig`).
  - Theme und Plugin enthalten die **fest eingebetteten öffentlichen Schlüssel** (Liste für die Schlüsselrotation).
  - Das ZIP selbst wird ebenfalls signiert. Bevorzugt wird die Core-Signaturprüfung von `download_url()` über die Filter `wp_signature_hosts` / `wp_trusted_keys` genutzt (Spike: ob sie für Theme- und Plugin-Upgrades greift). Sonst prüft Wir-mittendrin im Hook `upgrader_pre_download` selbst, mit `sodium_crypto_sign_verify_detached` und SHA-256-Abgleich.
  - Bei fehlender oder ungültiger Signatur wird das Update **abgebrochen**, mit verständlicher Meldung.
  - Der Signierschlüssel liegt nur offline bzw. als geschütztes CI-Secret. Ablauf für Schlüsselrotation und Kompromittierung ist in `docs/entwickler/release.md` dokumentiert.
- **Kompatibilität Theme ↔ Plugin:**
  - Beide deklarieren eine **Integrations-API-Version** und einen kompatiblen Versionsbereich der Gegenseite (im Manifest und im Code).
  - Vor dem Update prüft `upgrader_pre_install`: Würde die Kombination inkompatibel, wird das Update gestoppt mit Hinweis wie „Bitte zuerst Wir-mittendrin Core auf 1.3 aktualisieren“.
  - Zur Laufzeit wird bei Inkompatibilität nur die Integration deaktiviert (beide bleiben einzeln funktionsfähig), mit Hinweis im Cockpit.
- **Hinweise und Änderungen:**
  - deutsche Kurzinfo zu den wichtigsten Änderungen (aus dem Manifest) im Update-Dialog („Details ansehen“) und im Cockpit
  - Kennzeichnung von Sicherheitsupdates
  - Warnung bei Versionen mit Datenmigration („Dieses Update passt gespeicherte Daten an, ein Backup wird empfohlen“)
- **Automatische Updates:** native Schalter getrennt für Theme und Plugin. Zusätzlich gibt es die Einstellung „Nur Fehlerbehebungs- und Sicherheitsupdates automatisch“ (Filter `auto_update_theme`/`auto_update_plugin`, SemVer-Vergleich). Standard: aus, Empfehlung im Cockpit.
- **Datenmigrationen und Wiederherstellung:**
  - Migrationen sind versioniert, idempotent, schrittweise und fortsetzbar und laufen beim ersten Admin-Request nach dem Update oder per WP-CLI.
  - **Vor jedem Schritt** werden genau die betroffenen Optionen, Meta und Tabellenzeilen in `vw_migration_backup` gesichert (mit Ablaufdatum).
  - Bei einem Fehler: Rollback des Schritts, verständlicher Hinweis, die alte Datenversion bleibt nutzbar (Lesecode unterstützt N-1), dazu ein „Erneut versuchen“-Button.
  - Fehlgeschlagene Paket-Updates fängt der native Rollback von WordPress bzw. der Recovery-Modus auf. Ein manuelles Downgrade auf das vorige Release ist dokumentiert (ZIP-Upload ersetzt die Version, Migrationen sind N-1-lesbar).
- **Backups:** Es gibt kein eigenes Backup-System. Das Administratorhandbuch dokumentiert UpdraftPlus, BackWPup und hosterseitige Backups mit einer Checkliste vor Updates.
- **Tests:**
  - PHPUnit-Migrationstests mit Daten-Fixtures jeder veröffentlichten Schema-Version
  - E2E: Installation der Vorversionen N-1 und N-2 per ZIP, Inhalte anlegen, Update, Prüfung
  - Negativtests: manipuliertes ZIP, falsche Signatur, inkompatible Kombination, abgebrochene Migration

---

## 19. Migration „Wir mittendrin“ (TYPO3 → WordPress)

Phase 1b (Inventar) und Phase 7 (Umsetzung):
- Crawl der öffentlichen Seiten ergibt `docs/migration/bestand.csv` mit URL, Titel, Seitentyp, Überschriften, Bilder, Dokumente (PDF), interne Links und HTTP-Status.
- Vorschlag für die neue Seitenstruktur + `docs/migration/url-mapping.csv` (alt → neu → 301).
- Weiterleitungen: Empfehlung des Plugins „Redirection“ (CSV-Import) oder einer Serverregel. Kein eigenes Weiterleitungsmodul.
- Liste benötigter Originalressourcen (Logo, Bilder, PDFs, Schriftlizenz), möglicherweise veralteter Inhalte und fehlender Informationen.
- Arbeit ausschließlich gegen Staging (wp-env bzw. eine vom Verein bereitgestellte Staging-Instanz). Die Live-Seite bleibt unverändert.
- Nicht-öffentliche TYPO3-Inhalte werden nur mit bereitgestellten Zugängen übernommen.

---

## 20. Teststrategie

**Automatisiert (CI, GitHub Actions):**
- **PHP:** PHPCS (WPCS 3, PHPCompatibilityWP 8.3+), PHPStan, PHPUnit mit der WordPress-Testsuite in wp-env. Schwerpunkte: Registry/Validierung, Design-Manager (Snapshot und Restore), Wiederholungsregeln (Sommerzeit-Grenzfälle), ICS, Formularvalidierung und Spamschutz, Importvalidierung, Capabilities, Escaping-Ausgaben.
- **JS/CSS:** ESLint, Stylelint, Prettier (`@wordpress/scripts`), Jest für die Admin-Logik (Kontrastberechnung, Suche).
- **E2E:** Playwright mit `@wordpress/e2e-test-utils-playwright` für die Kernabläufe: Assistent, Designwechsel ohne Datenverlust, Projekt anlegen, Slider anlegen, Formular absenden, Plugin deaktivieren, Wechsel auf ein Core-Theme (Twenty Twenty-Five) und Prüfung, dass die Inhalte erhalten bleiben.
- **Barrierefreiheit:** `@axe-core/playwright` auf allen Templates × Designs × Viewports, Tastatur-Abläufe als E2E-Tests.
- **Visuelle Regression:** Playwright-Screenshots (Demoseiten × 4 Designs × 4 Breiten: 1440/1024/768/390 px), dazu der Vergleich Design 4 ↔ Referenz-Screenshots.
- **Qualität:** Theme Check, Plugin Check, Pattern-Lint (gültiges Block-Markup, keine hartcodierten Farben außerhalb der Tokens), Test auf externe Requests, Lighthouse CI.

**Manuell** gemäß Checkliste in `docs/tests/manuell.md`: alle unter Abschnitt 43 der Anforderungen genannten Fälle, darunter Browser und Geräte, Screenreader-Stichproben, Extremdaten (lange Texte und Menüs, fehlende Bilder, viele Projekte und Beiträge), Updates, Import und Export.

**Nutzertests:** die 12 Szenarien des Projektauftrags **plus 9 ergänzte Szenarien (Ergänzung 11) plus T-USER-22 „Galerie erstellen“ (Entscheidung 28.11.2026)**, insgesamt 22, mit 3–5 Vereinsmitgliedern ohne Technikkenntnisse:
- 13 Startseitenabschnitt hinzufügen
- 14 Reihenfolge von Abschnitten ändern
- 15 Abschnitt vorübergehend ausblenden
- 16 Eine Box individuell gestalten
- 17 Globale Einstellungen einer Box wiederherstellen
- 18 Vorlage anhand einer Vorschau auswählen
- 19 Versehentliche Layoutänderung korrigieren
- 20 Slideshow ohne Vorkenntnisse erstellen
- 21 Änderung zunächst nur in der Vorschau ansehen

Jedes Szenario hat ein Protokoll in `docs/tests/nutzertests/` mit Aufgabe, Startzustand, erwartetem Ergebnis, Messgrößen und Beobachtungsbogen.

**Ehrliche Kennzeichnung des Teststatus (verbindlich):** Jeder Test im Backlog und in den Berichten trägt genau einen Status:
- `geplant`
- `automatisiert – bestanden` / `automatisiert – fehlgeschlagen` (mit CI-Lauf/Commit)
- `manuell – bestanden` / `manuell – fehlgeschlagen` (mit Person, Datum, Gerät/Browser/Hilfstechnik)
- `nicht durchgeführt` (mit Grund)

Reale Nutzertests, Screenreader-Tests und Tests auf echten Mobilgeräten **kann ich (Claude) in dieser Umgebung nicht selbst durchführen**. Ich bereite Protokolle und Testumgebungen vor; durchführen müssen das Menschen aus dem Verein bzw. Testende mit echten Geräten. Solche Tests werden erst als bestanden markiert, wenn ein ausgefülltes Protokoll vorliegt. Emulierte Geräte (Playwright) heißen ausdrücklich „emuliert“.
- Gemessen werden Schrittzahl, Zeit, Fehler, Hilfebedarf, Zufriedenheit (SEQ 1–7) und Ergebnisqualität.
- Erste Runde nach Phase 4 (Prototyp), zweite nach Phase 6, dritte vor dem Release.
- Ergebnisse fließen in Backlog und Abnahme ein.

---

## 21. Dokumentationskonzept

- **Wo:** in `docs/` als Markdown (Quelle) **und** integriert ins Admin („Hilfe und Dokumentation“: dieselben Inhalte, beim Build als JSON-Index erzeugt, durchsuchbar, Kontextlinks aus jeder Einstellung über `help_anchor` in der Registry).
- **Anwenderhandbuch:** die 20 geforderten Kapitel, mit Screenshots, die per Playwright automatisch aktualisiert werden.
- **Administrator- und Entwicklerhandbuch:** gemäß Anforderung 40; das Entwicklerhandbuch enthält eine Hook-Referenz, die aus DocBlocks erzeugt wird.
- **ADRs** für jede wesentliche Entscheidung, CHANGELOG nach „Keep a Changelog“, SemVer.
- **Pflege:** Die Definition of Done jeder Funktion umfasst Hilfetexte und Doku-Kapitel.

---

## 22. Entwicklungsphasen mit Abnahmekriterien

| Phase | Inhalt | Abnahmekriterien (Auswahl) |
|---|---|---|
| **1 Planung** (dieses Dokument) | Architektur, Anforderungen, Prioritäten | Plan freigegeben |
| **1b Analyse** (direkt nach Freigabe) | Aktualisierter Plan + ADRs + Backlog + Anforderungsmatrix im Repository; Netzwerkfreigabe; Analyse und Inventar der Referenzseite; Spezifikation Design 4; Verifikation von Versionen und Core-Funktionen an Primärquellen | Analysebericht mit gemessenen Werten und Screenshots aller Seitentypen und Breakpoints; `docs/designs/tradition.md`; URL-Inventar + Mapping-Entwurf; `core-funktionen.md` mit Belegen; Kompatibilitätsmatrix bestätigt oder begründet angepasst; **Bericht vorgelegt, Freigabe für Phase 2** |
| **2 Fundament** | Monorepo, Build (`@wordpress/scripts`, npm-Workspaces), Composer, wp-env, CI, Coding-Standards, Theme- und Plugin-Grundgerüst, Basis-theme.json mit Tokens, Grund-Templates, Einstellungs-Registry (inkl. Entwurfsebene und Eigentümerprüfung), gemeinsamer Organisationskern, `requirements.json`; **Prototypen/Spikes:** Seitenaufbau-Panel (Variante A/B), Design-Manager-Snapshots, Ausblenden der Einsteiger-Regler, Vererbungsanzeige, Core-Verfügbarkeit (Tabs, Breadcrumbs, Sichtbarkeit, Accordion), Update-Signaturprüfung | CI grün; Theme ohne Plugin aktivierbar und fehlerfrei; Theme Check ohne Fehler; jeder Spike mit Ergebnis als ADR (016 Seitenaufbau, 005, 013, 018) |
| **3 Design-System** | Tokens, 4 Style Variations als vollständige Designwelten, Section- und Block-Styles, alle Header-/Footer-Varianten, Typografie, Schriften (lokal und lizenziert), Responsive-Basis, Kontrast-Validator | Alle Kontrastpaare jedes Designs ≥ AA; visuelle Baseline für 4 Designs × 4 Breiten (1440/1024/768/390 px, vgl. Q6); keine externen Requests; Lizenzregister für Schriften und Icons |
| **4a UX-Entwürfe** | klickbare HTML-Entwürfe der wichtigsten Admin-Bereiche + Benutzerflüsse + Gestaltungsrichtlinien der Admin-Oberfläche (10.1) | **Freigabe der Entwürfe durch dich**, bevor 4b beginnt |
| **4b Bedienoberfläche** | Admin-Shell mit den drei Aufgabenbereichen, Cockpit, Designs (Vorschau, Entwurf, Wechsel, Reset), Farben und Schriften, Kopf/Fuß/Navigation, Einrichtungsassistent, Modi, Hilfe-System, Seitenaufbau, Vorlagenbibliothek, Vererbungsanzeige | E2E: alle Testfälle zum Designwechsel aus 8.2; Assistent überschreibt nichts; Vorschau ohne Folgen für die veröffentlichte Seite; Rechte serverseitig getestet; **Nutzertest-Runde 1** (inkl. Szenarien 13–15, 18, 21) |
| **5 Seitenbaukasten** | alle Patterns, Seitenvorlagen, 6 Startseiten, Hero ×10, Boxensystem (alle 18 Typen), Slider/Karussell (alle Typen), Galerien (alle Varianten) und Lightbox | Jedes Pattern in 4 Designs visuell abgenommen; axe ohne Verstöße; Slider-Tastatur- und Reduced-Motion-Tests grün; Karten bei Extremtexten ohne abgeschnittene Pflichtinhalte |
| **6 Module** | Projekte, Veranstaltungen (+ ICS, Wiederholungen), Team, Partner, Spenden, Mitgliedschaft, Formulare, Downloads, Datenschutz-Einbettungen, SEO-Basis | PHPUnit-Abdeckung der Module ≥ 80 % der Logik; Sommerzeit-Tests grün; Formular-Sicherheitstests grün; Plugin-Deaktivierung und Theme-Wechsel ohne Datenverlust; **Nutzertest-Runde 2** |
| **7 Demo und Migration** | 4 Demos, Feinschliff Tradition, Mapping, Import/Export | Demo-Import und -Entfernung rückstandsfrei; visueller Vergleich Tradition ↔ Referenz mit Abweichungsliste. **Stand 30.11.2026: abgeschlossen** (Freigabe 15; Nachbesserungen 0.10.3) |
| **7b Barrierefreiheits-Werkzeugleiste** (Ergänzung W, Freigabe 15) | 7b-1: technisches Konzept (`docs/konzepte/werkzeugleiste.md`), ADR-035, klickbare Entwürfe der Leiste in 4 Designs und des Einstellungsbereichs; 7b-2: Umsetzung als 0.10.0 (Leiste, Kontrastmodi, Schriftstufen, Lesehilfen, Vorlesen, Sprachfassungen, Verwaltung, Assistent) | **Freigabe von Konzept und Entwürfen durch dich** (Freigabe 16), bevor 7b-2 beginnt; 7b-2: alle Funktionen in 4 Designs automatisiert geprüft (W12), keine fremden Hosts, nichts geladen, wenn aus; manuelle Prüfungen (Screenreader, Zoom 400 %, echte Browser) in Phase 8. **Stand 30.11.2026: abgeschlossen** (Freigabe 16 und 17, Version 0.10.0) |
| **8 Qualitätssicherung** | Funktions-, Security-, A11y-, Performance- und Kompatibilitätstests, Fehlerbehebung; Nutzertest-Runden 1 und 2 mit Runde 3 (Freigabe 15); Plan: `docs/projekt/plan-phase-8.md` | Security-Audit ohne offene kritische oder hohe Befunde; Performance-Budgets erfüllt; manuelle Testmatrix dokumentiert; **Nutzertest-Runde 3** erfüllt die Ziele aus Abschnitt 23 |
| **9 Doku und Release** | Handbücher, ZIP-Builds, Release-Prozess, 1.0.0 | Reproduzierbarer Build (gleiche Eingabe ergibt gleiche ZIP-Inhalte); ZIPs ohne Entwicklungsdateien; Lizenzübersicht vollständig |

**Priorisierung (nur Reihenfolge, nichts wird entfernt):** Alle Anforderungen des Projektauftrags sind Gesamtumfang.
- **P1** – trägt die Abnahmekriterien aus Abschnitt 46 der Anforderungen und gehört in 1.0.
- **P2** – 1.0 angestrebt. Bei Zeitdruck kann eine Anforderung nach 1.1 verschoben werden, aber **nur mit Dokumentation im Backlog und ausdrücklicher Abstimmung mit dir.** Kandidaten: Masonry/Collage, filterbare und kategorisierte Galerie, Vorher-Nachher, Parallax, Kalender-Monatsansicht, Proof-of-Work-Spamschutz.
- **P3** – Erweiterungen außerhalb des Auftrags (z. B. weitere Designs, WooCommerce-Styling, `de_DE_formal`).

Nach jeder Phase gibt es einen **strukturierten Phasenbericht** (Abschnitt 27.3) und Commits auf einem Feature-Branch.

---

## 23. Verbindliche Abnahmekriterien (Gesamtprojekt)

Übernommen aus Abschnitt 46 der Anforderungen, ergänzt um messbare Ziele:
- **Nutzertests:** Jedes der **22** Szenarien schaffen mindestens 80 % der Testpersonen ohne Hilfe; durchschnittliche SEQ ≥ 5,5; kein Szenario mit Datenverlust. Nachweis nur durch ausgefüllte Protokolle realer Tests.
- **Technik:**
  - 0 PHP-Notices oder -Warnings bei `WP_DEBUG`, 0 JS-Konsolenfehler auf den Demoseiten
  - 0 fremde Hosts bei Standardkonfiguration
  - axe: 0 Verstöße der Stufen „serious“ und „critical“
  - Lighthouse-Budgets erfüllt
  - alle CI-Jobs grün
- **Design 4:** dokumentierter Seite-für-Seite-Vergleich mit begründeten Abweichungen.

---

## 24. Übersicht notwendiger technischer Entscheidungen (ADRs)

| Nr. | Entscheidung | Vorschlag | Status |
|---|---|---|---|
| ADR-001 | Trennung Theme/Plugin | wie Abschnitt 4 | **bestätigt** |
| ADR-002 | Kompatibilität | **WP ≥ 7.1**, PHP ≥ 8.3, eine Quelle (`requirements.json`) | **entschieden 28.11.2026** |
| ADR-003 | Repo-Struktur | Monorepo mit npm-Workspaces + Composer | vorgeschlagen |
| ADR-004 | Vertrieb | eigener Vertrieb, GitHub Releases | **entschieden** |
| ADR-005 | Designwechsel | Snapshots pro Design + Global-Styles-Revisionen + Entwurfsebene, sichere Vorschau | Spike in Phase 2 |
| ADR-006 | Formulare | eigene Lösung im Plugin, keine Datei-Uploads in 1.0 | **entschieden** |
| ADR-007 | Termine | CPT + Termin-Tabelle, eigene Wiederholungsregeln (Teilmenge von RRULE) | vorgeschlagen |
| ADR-008 | Frontend-JS | Interactivity API, keine Drittbibliotheken (Ausnahme: serverseitige QR-Bibliothek, z. B. `bacon/bacon-qr-code`, BSD, mit Namespace-Prefix via Strauss) | vorgeschlagen |
| ADR-009 | Sprache | englische Quellstrings + vollständige Übersetzung `de_DE` (Du-Form); `de_DE_formal` als P3 | **bestätigt** |
| ADR-010 | Schriften | lokal, OFL, Paare wie in 8.3 | vorgeschlagen |
| ADR-011 | Demomedien | CC0 oder selbst erstellt, Lizenzregister | vorgeschlagen |
| ADR-012 | Lizenz | GPL-2.0-or-later (Code, vorläufig), OFL (Schriften), Lizenzregister `docs/projekt/lizenzen.md` für alle Abhängigkeiten, Icons und Medien | **bestätigt (vorläufig)** |
| ADR-016 | Seitenaufbau | Panel im Block-Editor auf Basis des Editor-Stores, kein eigenes Datenmodell; Startseite als statische Seite | Prototyp in Phase 2 |
| ADR-017 | Schlüsselverwaltung | Umschlagverschlüsselung, KEK in `wp-config.php`, Rotation, Wiederherstellungsschlüssel (13.1) | vorgeschlagen (ersetzt `wp_salt`-Ansatz) |
| ADR-018 | Updates | nativer Upgrader + Ed25519-signierte Manifeste und Pakete, Kompatibilitätssperre, Migrations-Backups (18.1) | vorgeschlagen, Spike Signaturprüfung |
| ADR-019 | Vererbung | nur Überschreibungen speichern, CSS-Variablen mit Fallback, Verwendungsindex (9.3) | vorgeschlagen |
| ADR-020 | Admin-Informationsarchitektur | drei Aufgabenbereiche, ein Ort pro Einstellung (10) | **bestätigt** |
| ADR-013 | Einsteigermodus-Mechanik | theme.json-Settings + Editor-Settings pro Benutzer, keine Entfernung von Block-Supports | Spike in Phase 2 |
| ADR-014 | SEO-Basis | OG/JSON-LD nur ohne erkanntes SEO-Plugin (Yoast, Rank Math, SEOPress, The SEO Framework, AIOSEO) | vorgeschlagen |
| ADR-015 | Unterstützte Integrationen | **getestet:** Yoast SEO, Rank Math, WP Super Cache, LiteSpeed Cache, WP Mail SMTP, Complianz, Real Cookie Banner, Polylang, UpdraftPlus · **grundsätzlich möglich:** WPML, Borlabs (kostenpflichtig, nicht in CI), GiveWP, The Events Calendar (als Alternative), WooCommerce (nur Basis-Styling, nach 1.0) | vorgeschlagen |

---

## 25. Offene Punkte und Risiken

- **Referenzseite noch nicht analysiert:** blockiert die Detailspezifikation von Design 4, aber nicht Phase 2. Wird sofort nach der Netzwerkfreigabe nachgeholt.
- **Originalschrift, Logo und Bilder von „Wir mittendrin“:** Rechte und Dateien muss der Verein bereitstellen.
- **Umfang:** Das Projekt ist sehr groß. Die Phasen sind so geschnitten, dass nach Phase 4 und Phase 6 nutzbare Zwischenstände entstehen.
- **Abhängigkeit von Core-Funktionen** ab WP 7.0 (Content-only, Sichtbarkeit): werden in Phase 2 per Spike verifiziert, Alternativen sind dokumentiert.
- **Nutzertests** brauchen reale Testpersonen aus dem Verein. Das muss organisiert werden.

---

## 26. Nächste Schritte (gemäß Freigabe 1)

1. **Dokumente ins Repository** (Branch `claude/entwicklungsplan`, Commit und Push):
   - `docs/projekt/projektauftrag.md` (Originalauftrag, wörtlich) + `docs/projekt/ergaenzungen-freigaben.md` (Ergänzungen E1–E12 und Qualitätspunkte Q1–Q6, wörtlich)
   - `docs/entwicklungsplan.md` (diese Fassung)
   - `docs/adr/ADR-001` … `ADR-023` (vorgeschlagene, entschiedene und Spike-ADRs; Status jeweils markiert; ADR-021–023 aus Q2, Q3, Q6)
   - `docs/projekt/backlog.md`, `docs/projekt/anforderungsmatrix.md`, `docs/projekt/lizenzen.md` (Gerüst), `docs/berichte/vorlage-phasenbericht.md`
   - `README.md` (Projektüberblick, Status, Verweise)
2. **Netzwerkfreigabe:** war am 27.11.2026 nicht mehr nötig. Die Umgebung hatte inzwischen uneingeschränkten Netzwerkzugriff; alle benötigten Hosts waren erreichbar.
3. **Phase 1b:**
   - Versionen und Core-Funktionen an Primärquellen verifizieren (`core-funktionen.md`), Kompatibilitätsmatrix bestätigen oder per ADR anpassen
   - Referenzseite crawlen (nur öffentliche Seiten, schonend: niedrige Anfragerate, robots.txt beachten), per Playwright messen und Screenshots erstellen (1440/1024/768/390 px)
   - Analysebericht, `docs/designs/tradition.md`, Migrationsinventar und URL-Mapping-Entwurf erstellen
   - Backlog und Matrix aktualisieren
   - Commit und Push
4. **Phasenbericht 1b vorlegen und auf Freigabe warten.** Erst danach beginnt Phase 2.

---

## 27. Projektsteuerung (Ergänzung 12)

### 27.1 Backlog `docs/projekt/backlog.md`
- **Vollständigkeit:** Enthält **jede** Anforderung des Projektauftrags (Abschnitte 1–47) und der Ergänzungen (E1–E12).
- **Stabile IDs:** nach Auftragsabschnitt, z. B. `A12.07` = Abschnitt 12, Punkt 7 „Endlosschleife“; Ergänzungen als `E06.04`.
- **Felder je Eintrag:** ID · Anforderung (Kurztext) · Quelle · Priorität (P1/P2/P3) · Phase · Komponente(n) · Abhängigkeiten · Abnahmekriterium · Test-ID(s) · Teststatus (Statuswerte aus Abschnitt 20) · Status (`offen`, `in Arbeit`, `umgesetzt`, `abgenommen`, `verschoben → Version`, `zurückgestellt (mit Abstimmung)`) · Bekannte Einschränkungen · Offene Entscheidung (ADR-Verweis).
- **Regel:** Keine Zeile wird gelöscht. Eine Änderung des Umfangs braucht einen Vermerk mit Datum, Begründung und deiner Zustimmung.
- **Format:** Markdown-Tabellen pro Auftragsabschnitt, damit sie im Repository gut lesbar und per Diff nachvollziehbar sind. Optional wird später zusätzlich ein GitHub-Projekt gespiegelt.

### 27.2 Anforderungsmatrix `docs/projekt/anforderungsmatrix.md`
- Kompakte Zuordnung **Anforderung → Komponente (Theme/Plugin/Modul/Block/Pattern/Template) → Phase → Abnahmetest(s) → Teststatus**, gruppiert nach Auftragsabschnitt.
- Abnahmetests haben IDs (`T-E2E-…`, `T-UNIT-…`, `T-A11Y-…`, `T-VIS-…`, `T-PERF-…`, `T-MAN-…`, `T-USER-01…22`) und sind in `docs/tests/testkatalog.md` beschrieben.
- Ein Konsistenz-Skript (`tools/check-backlog`, ab Phase 2) prüft, dass jede Backlog-ID in der Matrix vorkommt und jede Test-ID existiert.

### 27.3 Phasenbericht (Vorlage `docs/berichte/vorlage-phasenbericht.md`)
Gliederung:
1. Umgesetzte Funktionen (mit Backlog-IDs)
2. Technische Entscheidungen (ADR-Verweise)
3. Durchgeführte Tests
4. Testergebnisse (mit Statuskennzeichnung, CI-Links)
5. Gefundene und behobene Fehler
6. Verbleibende Einschränkungen
7. Offene Anforderungen
8. Nächste Entwicklungsschritte
9. Git-Commits (Hash, Nachricht)

Ablage als `docs/berichte/phase-<n>.md`, zusätzlich eine Zusammenfassung im Chat.

---

## 28. Zusätzliche Qualitätspunkte (Freigabe 2, für die Implementierung verbindlich)

| ID | Qualitätspunkt | Konzept | Phase / Test |
|---|---|---|---|
| Q1 | **Die Entwurfsebene kollidiert nicht mit dem Site Editor** | Der Entwurf speichert die **Basis-Revision** der Global Styles (ID + `post_modified` + Hash des `wp_global_styles`-Inhalts). Beim Veröffentlichen wird verglichen: Hat sich die Basis im Site Editor geändert, wird nichts überschrieben. Stattdessen öffnet sich eine verständliche Zusammenführung pro Eigenschaft („Im Site Editor geändert: Linkfarbe. Dein Entwurf: Buttonfarbe. Beides übernehmen?“). Der Entwurf enthält nur **Differenzen** (geänderte Pfade), kein vollständiges Abbild. Der Site Editor zeigt einen Hinweis, wenn ein Wir-mittendrin-Entwurf existiert. | Phase 2 Spike (ADR-005), Phase 4b E2E `T-E2E-DRAFT-CONFLICT` |
| Q2 | **Demo entfernen löscht nichts Produktives** | Beim Import werden pro Objekt `_wir_mittendrin_demo` + **Fingerabdruck** gespeichert (Hash von Inhalt bzw. Datei, `post_modified`). Entfernt wird nur, was unverändert ist **und** nirgends außerhalb von Demo-Inhalten verwendet wird. Die Verwendungsprüfung umfasst Block-Referenzen, Beitragsbilder, Galerien, Menüs, Template Parts, Optionen, Patterns und Meta. Alles Veränderte oder Verwendete wird **behalten und aufgelistet**, mit Option „Demo-Kennzeichnung entfernen (als eigenen Inhalt übernehmen)“. Vor dem Löschen gibt es eine Vorschau mit der Liste; Inhalte wandern in den Papierkorb, Medien werden erst nach erneuter Bestätigung gelöscht. | Phase 7, PHPUnit `T-UNIT-DEMO-*`, E2E `T-E2E-DEMO-REMOVE` |
| Q3 | **Gleichzeitige Bearbeitung ohne stilles Überschreiben** | Inhalte: native Beitragssperre („wird gerade von … bearbeitet“). Echtzeit-Zusammenarbeit ist laut Phase 1b **nicht** im Core (aus 7.0 entfernt, in 7.1 nicht aktiv, nicht auf der 7.2-Roadmap). Wir-mittendrin-Einstellungen, Designs und Assistenten: **optimistisches Sperren**. Jede Schreib-API verlangt die gelesene `revision`/ETag (`If-Match`); bei Abweichung antwortet sie mit HTTP 409 und einer verständlichen Meldung („Anna hat diese Einstellungen vor 2 Minuten geändert – Änderungen ansehen / zusammenführen“). Zusätzlich gibt es eine weiche Sperre per Heartbeat-API mit Anzeige, wer einen Bereich gerade geöffnet hat. Formular-, Projekt- und Termin-Meta laufen über den Beitrags-Lock. | Phase 2 (Registry-API), Phase 4b E2E mit 2 Browser-Kontexten `T-E2E-CONCURRENCY` |
| Q4 | **Admin wirkt wie eine eigenständige Premium-Anwendung** | eigene App-Hülle innerhalb von wp-admin: Vollflächen-Layout mit eigener Navigation (drei Aufgabenbereiche), eigener Kopfzeile (Vereinslogo, Design-Status, Vorschau-/Veröffentlichen-Leiste) und eigenem Admin-Designsystem (Typografie, Abstände, Farben, Zustände, Mikro-Animationen mit Reduced Motion, Illustrationen für leere Zustände). Es basiert auf `@wordpress/components`, damit Barrierefreiheit und Updates von Core profitieren. Die WP-Admin-Menüleiste bleibt erreichbar, Core-Hinweise anderer Plugins werden in einen eigenen Hinweisbereich verschoben statt die App zu zerstören. Die Qualität wird in Phase 4a anhand der Entwürfe abgenommen. | Phase 4a/4b, visuelle Regression der Admin-App |
| Q5 | **Einsteigermodus konsequent für Laien** | Er wird **aus den Nutzertests abgeleitet**, nicht aus der Technik: Jede Option im Einsteigermodus braucht eine Begründung aus einem Nutzerszenario. Grundsätze: Standard zuerst, maximal 5–7 sichtbare Optionen pro Bereich, Auswahl über Bilder statt Zahlen, keine Einheiten (px/rem) und keine Fachbegriffe, jede Aktion umkehrbar. Prüfung über eine „Einsteiger-Checkliste“ pro Bildschirm im UX-Review und die Messwerte der Nutzertests (Fehlklicks, Hilfebedarf). | Phase 4a Review, Nutzertest-Runden 1–3 |
| Q6 | **Designbewertung an vollständigen Webseiten** | Die Abnahme jedes Designs erfolgt an einer **vollständig gerenderten Demowebsite**: alle Seitentypen (Start, Über uns, Projekte-Übersicht und -Detail, Aktuelles und Beitrag, Termine und Termin, Team, Partner, Spenden, Mitgliedschaft, Kontakt, Galerie, FAQ, Downloads, Suche, 404) in 1440/1024/768/390 px als Ganzseiten-Screenshots und als begehbare Instanz. Bewertungsbogen: Gesamteindruck, Konsistenz, Typografie, Farben, Abstände, Bilder, Mobile. Einzelkomponenten-Tests ergänzen das nur. | Phase 3 (Baseline), Phase 7/8 Abnahme `T-VIS-SITE-*`, `T-MAN-DESIGN-REVIEW` |

**Weiterhin gilt:** Die Live-Webseite www.wir-mittendrin.de wird **nicht verändert**. Die Analyse ist ausschließlich lesend und schonend (öffentliche Seiten, niedrige Anfragerate, keine Formularabsendungen, keine Logins).

---

## Verifikation (wie die Umsetzung überprüft wird)

- **Lokal/CI:**
  - `npm run lint`, `npm run test:unit`, `composer run lint`, `composer run test` (PHPUnit in wp-env)
  - `npm run test:e2e -- --trace off`, `npm run test:visual`, `npm run test:a11y`, `npm run test:perf` (Lighthouse CI)
- **Laufende Instanz:** `npx wp-env start`. Theme und Plugin sind gemountet, Demo-Import per Assistent, Sichtprüfung der 4 Designs bei 1440/1024/768/390 px per Playwright-Screenshots.
- **Datenverlust-Tests:**
  - Designwechsel 1→4→1 mit Anpassungen
  - Plugin deaktivieren und wieder aktivieren
  - Theme-Wechsel auf Twenty Twenty-Five und zurück
  - Prüfung, dass alle Inhalte, Meta und Optionen erhalten bleiben (automatisiert als E2E-Test)
- **Release:** `npm run build:zip` erzeugt `wir-mittendrin-x.y.z.zip` und `wir-mittendrin-core-x.y.z.zip`, die in einer frischen wp-env-Instanz installiert und geprüft werden.
