# Core-Funktionen – Verifikation an Primärquellen (Phase 1b, Ergänzung E10)

Stand der Prüfung: **27.11.2026**. Geprüft wurden ausschließlich offizielle Primärquellen: api.wordpress.org, wordpress.org (Releases, News, Requirements), make.wordpress.org (Core-Blog, Field Guides, Dev Notes, Core- und Hosting-Handbuch), developer.wordpress.org (Block-Editor-Handbuch), schemas.wp.org, php.net sowie der Quellcode von `WordPress/wordpress-develop` (Tags `6.9.0`, `7.0.0`, `7.1.5`, Branch `7.2` auf Stand 7.2-RC3) und `WordPress/gutenberg` (Commit, auf den `package.json` von `wordpress-develop@7.0.0` verweist).

Statuswerte:
- **verifiziert**: in mindestens einer Primärquelle belegt, bei Code-Funktionen zusätzlich im Quellcode des Tags.
- **teilweise verifiziert**: Kernaussage belegt, ein genanntes Detail (z. B. die genaue Einführungsversion) nicht.
- **nicht verifiziert**: kein Beleg in einer Primärquelle gefunden. Die Aussage darf nicht als Planungsgrundlage dienen.

Die Quellenkürzel in der Tabelle werden in Abschnitt 7 aufgelöst. `Datei@Tag` bezieht sich auf `WordPress/wordpress-develop`, sofern nicht anders angegeben.

---

## 1. Versionen und Rahmendaten

| Funktion | verfügbar ab | Status | Primärquelle | Nutzung in Wir-mittendrin | Fallback/Entscheidung |
|---|---|---|---|---|---|
| Aktuelle stabile Version: **WordPress 7.1.5** vom 18.11.2026 (Sicherheitsrelease) | – | verifiziert | Q1 (`"current":"7.1.5"`), Q2 (`7.1.5: latest`), Q3, Q4 | `Tested up to` derzeit 7.1 | – |
| Vorherige Hauptversionen: 7.1 am 19.08.2026, 7.0 am 20.05.2026, 6.9 am 02.12.2025. Aktuelle Wartungsstände: 7.0.9 und 6.9.12 (je 18.11.2026 bzw. laut API) | – | verifiziert | Q3, Q4, Q5, Q6, Q1 | N-1-Regel (Plan 2): Am 27.11.2026 sind das 7.1 und 7.0, ab 08.12.2026 7.2 und 7.1 | siehe `kompatibilitaet.md` |
| **WordPress 7.2**: Beta 1 am 20.10.2026, RC1 am 17.11.2026, RC3 am 24.11.2026 (RC2 entfiel und wurde mit 7.1.5 zusammengelegt). Geplanter Release **08.12.2026** | geplant 08.12.2026 | verifiziert (Planung) | Q7, Q8, Q4; Branch `7.2`: `version.php` = `7.2-RC3-65760-src` | CI-Matrix ab Release ergänzen | Termin kann sich noch verschieben |
| Mindest-PHP von WP 7.0, 7.1 und 7.2: **7.4** (7.0 hat 7.2.24 abgelöst) | 7.0 | verifiziert | `src/wp-includes/version.php@7.0.0`, `@7.1.5`, Branch `7.2` (`$required_php_version = '7.4'`); Q1 (`php_version: 7.4`); Q17; Q15 | Nur Information. Wir-mittendrin setzt ein eigenes, höheres Minimum | – |
| Mindest-MySQL von WP 7.x: **5.5.5** | – | verifiziert | `version.php@7.0.0`, `@7.1.5`, Branch `7.2`; Q1; Q15 | eigene Tabelle (Termine) | – |
| Empfehlungen von wordpress.org: PHP **8.3+**, MariaDB **10.11+** oder MySQL **8.4+**, HTTPS | – | verifiziert | Q13 | Systemvoraussetzungen in der Doku | – |
| Empfehlung im Hosting-Handbuch: PHP **8.4 oder neuer** für Produktivumgebungen. WP 7.0 und 7.1 sind „fully compatible“ mit PHP 7.4 bis 8.5 | – | verifiziert | Q14 (Stand 24.11.2026) | Empfehlung in der Doku | – |
| Offiziell empfohlene DB-LTS-Versionen: MySQL 9.7 LTS, 8.4 LTS; MariaDB 12.3, 11.8, 11.4, 10.11 LTS. **MySQL 8.0 ist seit 30.04.2026 EOL, MariaDB 10.6 seit 06.07.2026** | – | verifiziert | Q14 | Testmatrix der Termin-Tabelle | Planwert „MySQL 8.0+ / MariaDB 10.6+“ ist überholt, siehe `kompatibilitaet.md` |
| PHP-Kompatibilitätstabelle im Core-Handbuch: WP 7.0 und 7.1 = „Y“ für PHP 7.4 bis 8.5. **PHP 8.6 ist noch nicht gelistet.** Das Label „beta support“ wurde im Mai 2026 abgeschafft | – | verifiziert | Q16 | CI-Matrix | PHP 8.6 vorerst als nicht blockierender CI-Job |
| PHP 8.6 in WordPress: 7.2 RC1 nennt „PHP 8.6 compatibility improvements“ | 7.2 (geplant) | teilweise verifiziert (nur Ankündigung, keine Kompatibilitätsaussage) | Q7 | – | 8.6 erst nach Eintrag in Q16 als „unterstützt“ führen |
| theme.json: aktuelle Schema-Version **3** (unverändert in 7.0, 7.1 und 7.2) | 6.6 | verifiziert | Q20 (`version.const = 3` für `trunk`, `wp/7.0`, `wp/7.1`); `class-wp-theme-json.php@7.0.0` und `@7.1.5`, Branch `7.2` (`LATEST_SCHEMA = 3`); D-FG66 („Theme.json version 3“) | `"version": 3`, `$schema` auf `https://schemas.wp.org/wp/7.1/theme.json` | – |

## 2. theme.json und Gestaltung

| Funktion | verfügbar ab | Status | Primärquelle | Nutzung in Wir-mittendrin | Fallback/Entscheidung |
|---|---|---|---|---|---|
| **Section Styles** (Block-Style-Variationen per theme.json, Partials in `styles/` mit `blockTypes`) | 6.6 | verifiziert | `class-wp-theme-json-resolver.php@7.0.0` (`style_variation_has_scope()`, `get_style_variations( $scope )`, beide `@since 6.6.0`); `block-supports/block-style-variations.php@7.0.0` (`wp_register_block_style_variations_from_theme_json_partials`, `@since 6.6.0`); D-FG66 | Boxenvarianten, Abschnittsstile je Design (Plan 8, 12) | – |
| **Teil-Variationen** für Farben bzw. Typografie („color or font sets“) | 6.6 | verifiziert | Q-R66 („Create color or font sets …“) | Farb- und Schriftsets innerhalb eines Designs | – |
| **Pseudo-Klassen für Buttons in theme.json** (`:hover`, `:focus`, `:focus-visible`, `:active` unter `styles.blocks.core/button`) | **7.0** | verifiziert | `class-wp-theme-json.php@7.0.0` (`VALID_BLOCK_PSEUDO_SELECTORS = [ 'core/button' => … ]`, nicht vorhanden in `@6.9.0`); Q9 | Button-Zustände je Design | – |
| Pseudo-Zustände **im Editor** (UI) für Button und Navigation Link, Custom State `-current` für Navigation Link; abschaltbar per `blockStatesEditingEnabled` | **7.1** | verifiziert | D9; Q6; `class-wp-theme-json.php@7.1.5` | Redakteure können Hover-Zustände setzen. Im Einsteigermodus abschalten (ADR-013) | Auf 7.0 nur per theme.json, das reicht für die Designs |
| **Dimension-Presets** `settings.dimensions.dimensionSizes` sowie die Block-Supports `dimensions.width` und `dimensions.height` | **7.0** | verifiziert | D5; `class-wp-theme-json.php@7.0.0` (`dimensionSizes`, fehlt in `@6.9.0`) | Größenraster als Tokens (Plan 8.1) | – |
| **Responsive Stile pro Block** (`@mobile`/`@tablet` in Global Styles und im Block-Attribut `style`), abschaltbar per `responsiveEditingEnabled` | **7.1** | verifiziert | D10; Q6; `block-supports/states.php` neu in `@7.1.5` (fehlt in `@7.0.0`) | Hero- und Abschnittseinstellungen pro Gerät (Plan 3, „Hero“) | **Anlass für Minimum 7.1**, siehe Abschnitt 6.3 |
| **Konfigurierbare Breakpoints** `settings.viewport` (mobile/tablet), wirken auf responsive Stile und Block-Sichtbarkeit. Standard: 480 px und 782 px | **7.1** | verifiziert | D10; `class-wp-theme-json.php@7.1.5` (`'viewport'`) | Breakpoint-Tokens je Design | Auf 7.0 feste Werte |
| Text-Schatten: Stil-Eigenschaft (7.1), Block-Support und Presets `settings.typography.textShadowPresets` (7.2) | 7.1 / 7.2 (geplant) | verifiziert (7.2 laut Field Guide eines RC) | Q10, Q11 | optional für Hero-Texte | nicht im Pflichtumfang |
| **Custom CSS pro Block** (Bereich „Erweitert“). Ohne Capability `edit_css` wird das CSS beim Speichern entfernt | **7.0** | verifiziert | Q9; `block-supports/custom-css.php@7.0.0` (`wp_custom_css_kses_init()`, `@since 7.0.0`) | Nicht für Redakteure gedacht. Einsteigermodus blendet es aus (ADR-013) | Spike ADR-013: Ausblenden ohne Entfernen des Supports |
| Font Library (Core) | 6.5. Ab 7.0 eigene Schriftverwaltungsseite, auch für klassische und hybride Themes | verifiziert | `fonts/class-wp-font-library.php@7.0.0` (`@since 6.5.0`); D-FG65; Q9 | Lokale OFL-Schriften via `fontFace` (ADR-010). Font Library als optionale Erweiterung durch Nutzer | – |

## 3. Editor und Blöcke

| Funktion | verfügbar ab | Status | Primärquelle | Nutzung in Wir-mittendrin | Fallback/Entscheidung |
|---|---|---|---|---|---|
| **Content-only-Bearbeitung** für **unsynced Patterns und Template Parts** (Standard). Opt-out per `disableContentOnlyForUnsyncedPatterns`. Template Parts und synced Patterns bleiben immer Section-Blöcke | **7.0** | verifiziert | D1; Q9 | Kern des Fehlbedienungsschutzes (Plan 10.1, ADR-013). Alle Patterns brauchen `role: content` für die bearbeitbaren Attribute | Opt-out nur für Experten. Patterns bei Buttons, Liste, Social Icons und Navigation gezielt testen (D1) |
| `supports.contentRole` | 6.9 | verifiziert | H1 („Since WordPress 6.9“), D1 | eigene Blöcke ohne passendes Content-Attribut | – |
| `supports.listView` (List-View-Tab im Inspector) | 7.0 | verifiziert | H1 („Since WordPress 7.0“), D1 | Slider, Galerie-Filter, Formular | – |
| **Pattern Overrides für eigene Blöcke**: jedes Attribut, das Block Bindings unterstützt (Opt-in über Filter `block_bindings_supported_attributes`) | **7.0** (Core-Blöcke seit 6.6, Filter seit 6.9) | verifiziert | D2; Q9; Q-R66 (Overrides für Heading, Paragraph, Button, Image); D-FG69 (Filter); H2 („Since WordPress 6.9“) | Synced Patterns mit eigenen Blöcken (Karten, Kennzahlen) | Bei statischen Blöcken mit komplexen Selektoren ist ein `render_callback` nötig (D2) |
| **Block Bindings API**: eigene Quellen in PHP (`register_block_bindings_source`) | 6.5 | verifiziert | `block-bindings.php@7.0.0` (`@since 6.5.0`); H2 | Inhaltstypen (Termine, Personen, Projekte) an Core-Blöcke binden | – |
| Block Bindings: **Bearbeitung im Editor** (`core/post-meta` bearbeitbar), eigene Quellen in JS (`registerBlockBindingsSource` mit `setValues`, `canUserEditValue`) | 6.7 (`getFieldsList` 6.9) | verifiziert | H2 („Since WordPress 6.7“ / „6.9“); D-FG67 („Block Bindings: Improvements to the Editor Experience in 6.7“) | Bearbeitung von Termin- und Personendaten direkt im Block | Meta braucht `show_in_rest`, Schlüssel ohne Unterstrich (H2) |
| **Block-Sichtbarkeit**: global ausblenden (`blockVisibility: false`, nicht gerendert) | 6.9 | verifiziert | D3; H1 (`supports.visibility`, „Since WordPress 6.9“); `block-supports/block-visibility.php@6.9.0` | Abschnitte ausblenden im Seitenaufbau (Plan 9.1) | – |
| Block-Sichtbarkeit **pro Gerät** (`blockVisibility.viewport.{mobile,tablet,desktop}`). Ausblenden per CSS, das Markup bleibt im DOM. 7.0 mit festen Breakpoints 480 px/782 px, ab 7.1 konfigurierbar | **7.0** | verifiziert | D3; Q9; `block-supports/block-visibility.php@7.0.0` (`@since 7.0.0 Added support for viewport visibility`); `@7.1.5` (liest `settings.viewport`) | Hero-Varianten mobil/Desktop | Hinweis in der Doku: ausgeblendete Inhalte werden trotzdem geladen (Performance, Screenreader-Prüfung im Spike) |
| **Grid**: Layout-Typ `grid` und Variante „Grid“ des Group-Blocks. **Kein eigener Grid-Block, nicht neu in 7.0** | Layout-Typ 6.3, Variante spätestens 6.6.1 | teilweise verifiziert (Erstversion der Variante nicht verifiziert) | `block-supports/layout.php@7.0.0` (`@since 6.3.0 Added grid layout type`, `@since 6.6.1 Removed inner container from Grid variations`); Gutenberg `packages/block-library/src/group/variations.js@a2a354c` (`group-grid`); D-FG66 („Grid layout type“) | Karten- und Boxenraster | Plan 2/ADR-002 korrigieren: Grid ist kein Argument für das Minimum 7.0 |
| Video im Cover-Block: neu in 7.0 sind **eingebettete Videos** (Embed) als Hintergrund | 7.0 | teilweise verifiziert (dass hochgeladene Hintergrundvideos schon früher möglich waren, ist hier nicht verifiziert) | Q9 („Videos can now be embedded as section backgrounds in the Cover block“) | Hero „Video“. **Datenschutz:** Embeds laden Drittinhalte. Zwei-Klick-Lösung prüfen (Plan 14) | Spike: Verhalten mit `wir-mittendrin/privacy-embed` |
| **Zoom-out-Modus** | 6.7 | verifiziert | Q-R67 („The new Zoom Out feature …“) | Abschnittsweise Bearbeitung, Seitenaufbau (ADR-016) | – |
| **Block umbenennen** (`metadata.name`, Support `renaming`, Standard true) | 6.5 | verifiziert | H1 („renaming – Since WordPress 6.5“) | Abschnittsnamen im Seitenaufbau (Plan 9.1) | Speicherung in `metadata.name` (kein eigenes Datenmodell) |
| **Echtzeit-Zusammenarbeit** (gemeinsames Bearbeiten) | **nicht im Core** (7.0 entfernt, 7.1 nicht aktiviert, nicht auf der Roadmap 7.2; nur im Gutenberg-Plugin) | verifiziert | D12 („hard decision … to remove collaborative editing from WordPress 7.0“); Q10 („not enabled in the final release“); Q12 („intentionally not on the roadmap for 7.2“) | – | ADR-022 (optimistisches Sperren) bleibt nötig |
| **PHP-only-Blockregistrierung** (`supports.autoRegister` + `render_callback`, automatische Inspector-Controls) | **7.0** | verifiziert | D4; Q9; H1 (`autoRegister`); `block-supports/auto-register.php@7.0.0` (fehlt in `@6.9.0`) | Einfache serverseitige Blöcke (z. B. Kartenlink, Downloads) ohne eigenes JS | Nicht für interaktive Blöcke (D4) |
| Iframe-Editor: in 7.0 erzwungen, wenn alle Blöcke API-Version ≥ 3 nutzen. In 7.1 auch mit Meta-Boxen | 7.0 / 7.1 | verifiziert | Q9; Q10 | Alle eigenen Blöcke `apiVersion: 3`. Editor-CSS iframe-tauglich | – |
| Visuelle Revisionen | 7.0 | verifiziert | Q9 | Ergänzt den Design-Manager (ADR-005) | – |

### 3.1 Core-Blöcke

| Funktion | verfügbar ab | Status | Primärquelle | Nutzung in Wir-mittendrin | Fallback/Entscheidung |
|---|---|---|---|---|---|
| **Accordion-Block** (`core/accordion`, `accordion-item`, `accordion-heading`, `accordion-panel`) | **6.9** | verifiziert | `src/wp-includes/blocks/accordion*@6.9.0`; D-FG69 („Collapsible Content with the new Accordion“) | FAQ-Pattern, Block-Styles. Strukturierte Daten optional (ADR-014) | Kein eigener Block |
| **Tabs-Block** (`core/tabs`, `tab-list`, `tab-panel`, `tab-panels`; Interactivity API, Tastatursteuerung, `aria-controls`/`aria-selected`) | **7.1** | verifiziert | `src/wp-includes/blocks/tabs*@7.1.5` (fehlt in `@7.0.0`); Q6 („Two new blocks, Playlist and Tabs“) | Tabs-Pattern | `wir-mittendrin/tabs` **entfällt**, wenn das Minimum auf 7.1 steigt (Abschnitt 6.3). A11y-Prüfung (Pfeiltasten, Plan 15) im Spike |
| **Breadcrumbs-Block** (`core/breadcrumbs`, `<nav aria-label><ol>`, `aria-current="page"`; Filter `block_core_breadcrumbs_items`, `block_core_breadcrumbs_post_type_settings`) | **7.0** | verifiziert | `src/wp-includes/blocks/breadcrumbs.php@7.0.0`; D7; Q5; Q9 | Theme-Templates. JSON-LD `BreadcrumbList` ergänzt Wir-mittendrin nur ohne SEO-Plugin (ADR-014). Der Core-Block erzeugt kein JSON-LD | `wir-mittendrin/breadcrumbs` **entfällt**. Ob sich die Trail-Daten für JSON-LD über die Filter wiederverwenden lassen: Spike, nicht verifiziert |
| **Icon-Block** (`core/icon`) mit Core-Icons. Registry in 7.0 nur intern (`register()` ist `protected`) | **7.0** | verifiziert | `src/wp-includes/blocks/icon.php@7.0.0`, `class-wp-icons-registry.php@7.0.0`; Q9 | Icon-Boxen, Infoleisten | – |
| **Öffentliche SVG-Icon-API** (`wp_register_icon_collection()`, `wp_register_icon()`, `wp_get_icon()`, REST-Endpunkte) | **7.1** | verifiziert | `src/wp-includes/icons.php@7.1.5` (`@since 7.1.0`), fehlt in `@7.0.0`; D11; Q6 | Eigenes lokales Icon-Set (Plan 3, „Icons“) | **Anlass für Minimum 7.1** (Abschnitt 6.3) |
| **Navigation-Overlay anpassbar** (Template-Part-Bereich `navigation-overlay`, Block `core/navigation-overlay-close`, Overlays als Template Parts und Patterns im Theme mitlieferbar, Opt-in) | **7.0** | verifiziert | D6; Q9; `src/wp-includes/blocks/navigation-overlay-close@7.0.0` (fehlt in `@6.9.0`) | Varianten des mobilen Menüs (seitlich/vollflächig) als Overlay-Patterns statt Eigenbau | Eigenentwicklung des mobilen Menüs entfällt weitgehend. Fokusführung im Spike prüfen |
| **Image-/Galerie-Lightbox mit Galerie-Navigation**: Vor/Zurück-Buttons, Zähler „Enlarged image X of Y“, Pfeiltasten, Wischgesten (horizontal > 50 px, < 800 ms), Escape, Fokusfalle, Fokus-Rückgabe, Attribut `navigationButtonType` | **7.0** (Einzelbild-Lightbox schon früher) | verifiziert | `src/wp-includes/blocks/image.php@7.0.0` (`showPreviousImage`, `galleryId`, fehlt in `@6.9.0`); Gutenberg `packages/block-library/src/image/view.js@a2a354c` (`handleKeydown`, `handleTouchEnd`, `buttonRef.focus`); `packages/block-library/src/gallery/block.json@a2a354c`; Q5, Q9 | Galerien | `wir-mittendrin/gallery-lightbox` **entfällt**. Plan 3 („nur Einzelbild“) ist überholt |
| Playlist-Block | 7.1 | verifiziert | `src/wp-includes/blocks/playlist*@7.1.5`; Q6 | nicht benötigt | – |

## 4. Frontend, Medien, Performance

| Funktion | verfügbar ab | Status | Primärquelle | Nutzung in Wir-mittendrin | Fallback/Entscheidung |
|---|---|---|---|---|---|
| **Interactivity API** | 6.5 | verifiziert | `interactivity-api/class-wp-interactivity-api.php@7.0.0` (`@since 6.5.0`); D-FG65 | Alle interaktiven Blöcke (ADR-008) | – |
| Interactivity API 7.0: `watch()`, `state.url` serverseitig befüllt, `state.navigation` im Router veraltet | 7.0 | verifiziert | D8 | Analyse- und State-Logik | Kein `state.navigation` verwenden |
| Interactivity API 7.2: Direktive `data-wp-html`, `state.navigating` / `state.initiator` im Router, Entfernung veralteter Verhaltensweisen | 7.2 (geplant) | verifiziert (Field Guide eines RC) | Q11 | Ladezustände bei Filtern | Nur mit Feature-Erkennung nutzen, solange das Minimum unter 7.2 liegt |
| **Router** (`@wordpress/interactivity-router`, `core/router`, `navigate`, `prefetch`, `data-wp-router-region`): **regionsbasierte** Navigation stabil. **Volle Client-side Navigation ist experimentell** | Router-Module in 7.0 registriert. Erstversion nicht verifiziert (Router-Regionen in D-FG69 genannt) | teilweise verifiziert | H3 („Full ‚client-side navigation‘ is still in experimental phase“); `script-modules.php@7.0.0`; D-FG69 | Galerie-Filter, Query-Filter, Paginierung ohne Neuladen | Nur regionsbasierte Navigation. Ohne JS funktionieren die GET-Formulare (Plan 12) |
| **Script Modules** und `viewScriptModule` in `block.json` | 6.5 | verifiziert | `class-wp-script-modules.php@7.0.0` (`@since 6.5.0`); D-FG65 („Block metadata viewScriptModule field in 6.5“) | Frontend-JS aller Blöcke | – |
| **AVIF** (Upload, Bearbeitung, Unterformate, wenn die Bildbibliothek des Servers es kann) | 6.5 | verifiziert | `functions.php@7.0.0` und `media.php@7.0.0` (`@since 6.5.0 Added support for AVIF images`); D-FG65 | Bildhinweise im Admin (Plan 3, „Medien“) | Fehlende Serverunterstützung führt zu einem Hinweis, nicht zu einem Fehler |
| Clientseitige Bildverarbeitung (WebAssembly/libvips, u. a. AVIF, HEIC) | 7.1 (7.2: weitere Oberflächen) | verifiziert | Q6; Q10; Q11 (nur Chromium ≥ 137 und > 2 GB RAM, sonst serverseitig) | keine eigene Nutzung | Für Bildgrößen-Tipps nicht auf Client-Verarbeitung verlassen |
| **Speculative Loading** (Speculation Rules) | 6.8. Ab 7.1 per Konstante oder Umgebungsvariable konfigurierbar | verifiziert | `speculative-loading.php@7.0.0` (`@since 6.8.0`); D-FG68; Q6 | Standard übernehmen. Wechselwirkung mit Formular-Nonces und Seiten-Cache prüfen (Plan 13.3) | Spike in Phase 2 |
| **`fetchpriority`** (automatisch `high` für das vermutete LCP-Bild; ab 7.0 auch `low`/`auto` berücksichtigt) | 6.3 | verifiziert | `media.php@7.0.0` (`wp_get_loading_optimization_attributes`: `@since 6.3.0`, `@since 7.0.0 Support fetchpriority=low …`); D-FG63 | Hero-Bilder, Slider (erstes Bild `high`, weitere `low`) | – |

## 5. Updates, Sicherheit, Datenschutz

| Funktion | verfügbar ab | Status | Primärquelle | Nutzung in Wir-mittendrin | Fallback/Entscheidung |
|---|---|---|---|---|---|
| **`Update URI`-Header** für Plugins und Filter `update_plugins_{$hostname}` | 5.8 | verifiziert | `wp-admin/includes/plugin.php@7.0.0` (`@since 5.8.0 Added support for Update URI header`); `wp-includes/update.php@7.0.0` (Filter `@since 5.8.0`) | Update-Kanal des Plugins (ADR-004, ADR-018) | – |
| **`Update URI`-Header** für Themes und Filter `update_themes_{$hostname}` | 6.1 | verifiziert | `class-wp-theme.php@7.0.0` (`@since 6.1.0 Added Update URI header`); `update.php@7.0.0` (Filter `@since 6.1.0`) | Update-Kanal des Themes | – |
| **`download_url( $url, $timeout, $signature_verification )`** mit Ed25519-Prüfung (`verify_file_signature()`, SHA-384 der Datei, Signatur aus Header `X-Content-Signature` oder `<url>.sig`). Filter `wp_signature_hosts` (Standard: wordpress.org, downloads.wordpress.org, s.w.org), `wp_signature_url`, `wp_trusted_keys`, `wp_signature_softfail` (Standard **true** = weich scheitern) | 5.2 | verifiziert | `wp-admin/includes/file.php@7.0.0` und `@7.1.5` (`download_url`, `verify_file_signature`, `wp_trusted_keys`, alle `@since 5.2.0`) | Basis für signierte Pakete (ADR-018) | siehe nächste Zeile |
| **Greift die Signaturprüfung im Upgrader für Themes und Plugins? Nein.** `WP_Upgrader::run()` ruft `download_package( $package, false, … )` auf, also immer **ohne** Signaturprüfung. Auch der Core-Upgrader übergibt `false`. Zusätzlich liefert `wp_trusted_keys()` seit dem 01.04.2021 standardmäßig **keinen** Schlüssel (`// TODO: Add key #2`) | – | verifiziert | `class-wp-upgrader.php@7.0.0` Zeile 849, `@7.1.5` Zeile 880, Branch `7.2` Zeile 880; `class-core-upgrader.php@7.0.0` Zeile 128; `file.php@7.0.0` (`time() < 1617235200`) | ADR-018: Die „bevorzugte“ Variante (Core-Prüfung über Filter) **funktioniert nicht** | **Entscheidung:** eigene Prüfung im Filter `upgrader_pre_download` (`@since 3.7.0`, `$hook_extra` seit 5.5): nur für eigene Pakete selbst herunterladen (`download_url( $url, 300, false )`), `verify_file_signature()` mit eigenem Schlüssel aufrufen (Schlüssel nur lokal und nur für diesen Aufruf über `wp_trusted_keys` einbringen) und bei Fehler `WP_Error` zurückgeben (harter Abbruch). Den Spike auf diesen Weg beschränken |
| Rollback **fehlgeschlagener** Updates (temporäre Sicherung in `upgrade-temp-backup`, Wiederherstellung bei Installationsfehler; Plugins und Themes) | 6.3 | verifiziert | `class-wp-upgrader.php@7.0.0` (`move_to_temp_backup_dir`, `restore_temp_backup`: `@since 6.3.0`); `class-plugin-upgrader.php` / `class-theme-upgrader.php@7.0.0` (`temp_backup`); D-FG63 („only applicable to failed manual updates“) | Sicherheitsnetz für Dateien | Gilt nicht für Datenmigrationen. Eigene Migrations-Backups bleiben (ADR-018) |
| Rollback von **Auto-Updates bei PHP-Fatal-Error** | 6.6, **nur für aktive Plugins**, nicht für Themes | verifiziert | `class-wp-automatic-updater.php@7.0.0` (`has_fatal_error()` `@since 6.6.0`; Prüfung nur bei `'plugin' === $type` und aktivem Plugin); D-FG66 | Plugin „Wir-mittendrin Core“ | **Theme ohne Core-Absicherung:** Kompatibilitätssperre und Selbsttest nach dem Update im Theme (ADR-018) |
| **`Requires Plugins`-Header** (nur Plugin-Header, wordpress.org-Slugs; Filter `wp_plugin_dependencies_slug`) | 6.5 | verifiziert | `wp-admin/includes/plugin.php@7.0.0` (`@since 6.5.0 Added support for Requires Plugins header`); `class-wp-plugin-dependencies.php@7.0.0`; `class-wp-theme.php@7.0.0` (Theme-Header ohne `Requires Plugins`) | Kaum relevant: Das Theme kann keine Plugin-Abhängigkeit deklarieren | Theme prüft das Plugin zur Laufzeit (Plan 2, „Konsistenz“) |
| **Privacy-API**: Filter `wp_privacy_personal_data_exporters` / `wp_privacy_personal_data_erasers` | 4.9.6 | verifiziert | `wp-admin/includes/ajax-actions.php@7.0.0` (`@since 4.9.6`) | Export und Löschung von Formulareinsendungen und Personen (Plan 14) | – |
| **`wp_add_privacy_policy_content()`** | 4.9.6 | verifiziert | `wp-admin/includes/plugin.php@7.0.0` (`@since 4.9.6`) | Textbausteine für die Datenschutzerklärung | – |
| Privacy: `_wp_personal_data_cleanup_requests()` läuft per Cron | 7.1 | verifiziert | Q10 (#44498) | – | – |

---

## 6. Konsequenzen für Wir-mittendrin

### 6.1 Eigene Blöcke, die entfallen (Core deckt sie ab)

| Bisher geplant (Plan 12) | Ersatz im Core | ab | Verbleibende Wir-mittendrin-Leistung |
|---|---|---|---|
| `wir-mittendrin/breadcrumbs` | `core/breadcrumbs` | 7.0 | Block-Styles je Design. JSON-LD `BreadcrumbList` nur ohne SEO-Plugin (ADR-014) |
| `wir-mittendrin/tabs` | `core/tabs` | 7.1 | Block-Styles, Tabs-Pattern, A11y-Abnahme |
| `wir-mittendrin/gallery-lightbox` | Galerie-Lightbox im Core mit Vor/Zurück, Tasten, Wischen, Fokus-Rückgabe | 7.0 | Styles für die Lightbox-Buttons je Design. Eine Erweiterung nur, wenn der Abnahmetest Lücken zeigt (z. B. Bildunterschrift im Overlay, nicht verifiziert) |
| Akkordeon als eigene Komponente (Plan 15: `<details>`) | `core/accordion` | 6.9 | FAQ-Pattern, Styles, optional FAQ-JSON-LD |
| Eigene Varianten des mobilen Menüs | anpassbare Navigation-Overlays (Template Parts + Patterns) | 7.0 | Overlay-Patterns „seitlich“/„vollflächig“ je Design |
| Eigene Icon-Mechanik | `core/icon` + SVG-Icon-API | 7.0 / 7.1 | lokales Icon-Set als Collection `wir-mittendrin` registrieren, Lizenzregister |

Die übrigen eigenen Blöcke (Slider, Galerie-Filter, Vorher-Nachher, Termine, Formular, Spenden, Downloads, Privacy-Embed, Kennzahl, Fortschritt, Mitgliedschaften, Kartenlink, Query-Filter) bleiben, denn der Core hat dafür keine Entsprechung. Für die serverseitig gerenderten Blöcke ohne Interaktion (z. B. Kartenlink, Downloads) ist die PHP-only-Registrierung (7.0) zu prüfen.

### 6.2 Korrekturen an Plan und ADRs

1. **Grid** ist kein neuer Block in 7.0. Gemeint ist der Layout-Typ `grid` (6.3) bzw. die Group-Variante „Grid“. Er taugt nicht als Begründung für das Minimum (Plan 2, ADR-002).
2. **Video im Cover-Block** in 7.0 betrifft eingebettete Videos (Datenschutz beachten), nicht Video-Hintergründe allgemein.
3. **Pseudo-Klassen für Buttons**: in theme.json ab 7.0, im Editor (UI) und für Navigation Link ab 7.1.
4. **Block-Sichtbarkeit pro Gerät** gibt es ab 7.0, aber nur per CSS (Markup bleibt im DOM) und mit festen Breakpoints. **Responsive Stile** und konfigurierbare Breakpoints kommen erst mit 7.1.
5. **Echtzeit-Zusammenarbeit** ist weder in 7.0 noch 7.1 noch 7.2 im Core. ADR-022 bleibt unverändert nötig.
6. **ADR-018:** Die Core-Signaturprüfung greift im Upgrader nicht und hat keinen Standardschlüssel. Eigene Prüfung in `upgrader_pre_download` ist damit gesetzt. Rollback bei Fatal Error gilt nur für aktive Plugins, nicht für das Theme.
7. **Lightbox:** Plan 3 („nur Einzelbild“) ist für 7.0 falsch.
8. **Datenbank-Empfehlung:** MySQL 8.0 und MariaDB 10.6 sind EOL (siehe `kompatibilitaet.md`).

### 6.3 Funktionen oberhalb von 7.0 und Anwendung der Entscheidungsregel (Plan 2)

| Funktion (ab 7.1) | Fallback auf 7.0 mit geringem Aufwand und ohne zweites Datenmodell? | Bewertung |
|---|---|---|
| Tabs-Block | Nein. Entweder eigener Block (zweites Datenmodell, später Migration nötig) oder Tabs auf 7.0 nicht anbieten (Pflicht-Pattern fehlt) | spricht für Anhebung |
| Öffentliche Icon-API | Nein. Eigene Icons in Patterns (`wir-mittendrin/*`) würden auf 7.0 nicht gerendert (`render_block_core_icon` gibt bei unbekanntem Icon nichts aus). Ein Ersatz wäre eine eigene Icon-Mechanik (zweites Datenmodell) | spricht für Anhebung |
| Responsive Stile pro Block | Eingeschränkt möglich (Attribut `style.@mobile` bleibt gespeichert). Ob 7.0 die Schlüssel unverändert erhält oder beim Speichern entfernt, ist **nicht verifiziert** | Spike nötig, bei Anhebung hinfällig |
| Konfigurierbare Breakpoints | ja (feste Werte 480/782 px auf 7.0) | Fallback möglich |
| Pseudo-Zustände im Editor | ja (theme.json reicht ab 7.0) | Fallback möglich |

**Ergebnis:** Für mindestens zwei Pflichtfunktionen (Tabs, eigenes Icon-Set) ist nach der Entscheidungsregel kein Fallback ohne zweites Datenmodell möglich. **Das WordPress-Minimum ist deshalb auf 7.1 anzuheben** (Begründung und Abgleich mit der N-1-Regel in `kompatibilitaet.md`; ADR-002 entsprechend fortschreiben). Für die Funktionen aus 7.2 (`data-wp-html`, Router-Zustände, Text-Schatten-Presets) gilt: nur per Feature-Erkennung nutzen, nicht voraussetzen.

### 6.4 Verbleibende Spikes (Phase 2)

1. **Update-Signatur (ADR-018):** Prüfung in `upgrader_pre_download` inklusive Negativtests (manipuliertes ZIP, fehlende `.sig`). Klären, wie Auto-Updates und manuelle Updates gleich behandelt werden.
2. **Content-only (ADR-013/016):** alle Patterns mit `role: content` prüfen. Verhalten von Buttons, Liste, Social Icons und Navigation in Content-only-Patterns (D1). Abschalten von Custom CSS, Pseudo-Zustands- und Responsive-Bearbeitung im Einsteigermodus (`blockStatesEditingEnabled`, `responsiveEditingEnabled`).
3. **Pattern Overrides für eigene Blöcke** (Filter `block_bindings_supported_attributes`) an einem statischen und einem dynamischen Wir-mittendrin-Block.
4. **Block-Sichtbarkeit pro Gerät:** A11y (per CSS ausgeblendete Inhalte) und Performance (Bilder in ausgeblendeten Blöcken).
5. **Navigation-Overlay:** Fokusführung und Escape in eigenen Overlay-Patterns, Abnahme nach Plan 15.
6. **Galerie-Lightbox und Tabs im Core:** A11y-Abnahme (Tastatur, Screenreader, 400 % Zoom). Nur bei Lücken eine minimale Erweiterung.
7. **Breadcrumbs:** JSON-LD aus `block_core_breadcrumbs_items` ableiten (nicht verifiziert, ob die Filterdaten reichen).
8. **Speculative Loading** zusammen mit Formular-Nonces und Seiten-Cache (Plan 13.3).
9. **Cover mit Embed-Video** zusammen mit `wir-mittendrin/privacy-embed`.

---

## 7. Quellenverzeichnis (abgerufen am 27.11.2026)

**api.wordpress.org / wordpress.org**
- Q1 https://api.wordpress.org/core/version-check/1.7/
- Q2 https://api.wordpress.org/core/stable-check/1.0/
- Q3 https://wordpress.org/download/releases/
- Q4 https://wordpress.org/news/category/releases/
- Q5 https://wordpress.org/news/2026/05/armstrong/ (WordPress 7.0)
- Q6 https://wordpress.org/news/2026/08/mary-lou/ (WordPress 7.1)
- Q7 https://wordpress.org/news/2026/11/wordpress-7-2-release-candidate-1/
- Q8 https://wordpress.org/news/2026/11/wordpress-7-2-release-candidate-3/
- Q13 https://wordpress.org/about/requirements/
- Q-R66 https://wordpress.org/news/2024/07/dorsey/ (6.6)
- Q-R67 https://wordpress.org/news/2024/11/rollins/ (6.7)

**make.wordpress.org**
- Q9 https://make.wordpress.org/core/2026/05/14/wordpress-7-0-field-guide/
- Q10 https://make.wordpress.org/core/2026/08/05/wordpress-7-1-field-guide/
- Q11 https://make.wordpress.org/core/2026/11/20/wordpress-7-2-field-guide/
- Q12 https://make.wordpress.org/core/2026/09/18/roadmap-to-7-2/
- Q14 https://make.wordpress.org/hosting/handbook/server-environment/ (zuletzt geändert 24.11.2026)
- Q15 https://make.wordpress.org/hosting/handbook/compatibility/
- Q16 https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/
- Q17 https://make.wordpress.org/core/2026/01/09/dropping-support-for-php-7-2-and-7-3/
- Q21 https://make.wordpress.org/core/handbook/best-practices/browser-support/
- D1 https://make.wordpress.org/core/2026/03/15/pattern-editing-in-wordpress-7-0/
- D2 https://make.wordpress.org/core/2026/03/16/pattern-overrides-in-wp-7-0-support-for-custom-blocks/
- D3 https://make.wordpress.org/core/2026/03/15/block-visibility-in-wordpress-7-0/
- D4 https://make.wordpress.org/core/2026/03/03/php-only-block-registration/
- D5 https://make.wordpress.org/core/2026/03/15/dimensions-support-enhancements-in-wordpress-7-0/
- D6 https://make.wordpress.org/core/2026/03/04/customisable-navigation-overlays-in-wordpress-7-0/
- D7 https://make.wordpress.org/core/2026/03/04/breadcrumb-block-filters/
- D8 https://make.wordpress.org/core/2026/02/23/changes-to-the-interactivity-api-in-wordpress-7-0/
- D9 https://make.wordpress.org/core/2026/08/05/pseudo-and-custom-style-states-in-wordpress-7-1/
- D10 https://make.wordpress.org/core/2026/08/05/responsive-block-styles-and-configurable-viewports-in-wordpress-7-1/
- D11 https://make.wordpress.org/core/2026/07/24/registering-and-rendering-svg-icons-in-wordpress-7-1/
- D12 https://make.wordpress.org/core/2026/06/03/announcing-a-collaborative-editing-outreach-effort-for-7-1/
- D-FG63 https://make.wordpress.org/core/2023/07/18/wordpress-6-3-field-guide/
- D-FG65 https://make.wordpress.org/core/2024/03/15/wordpress-6-5-field-guide/
- D-FG66 https://make.wordpress.org/core/2024/06/25/wordpress-6-6-field-guide/
- D-FG67 https://make.wordpress.org/core/2024/10/23/wordpress-6-7-field-guide/
- D-FG68 https://make.wordpress.org/core/2025/03/28/wordpress-6-8-field-guide/
- D-FG69 https://make.wordpress.org/core/2025/11/25/wordpress-6-9-field-guide/

**developer.wordpress.org (Block-Editor-Handbuch)**
- H1 https://developer.wordpress.org/block-editor/reference-guides/block-api/block-supports/ (zuletzt geändert 25.11.2026)
- H2 https://developer.wordpress.org/block-editor/reference-guides/block-api/block-bindings/
- H3 https://developer.wordpress.org/block-editor/reference-guides/packages/packages-interactivity-router/

**schemas.wp.org / php.net**
- Q20 https://schemas.wp.org/trunk/theme.json, https://schemas.wp.org/wp/7.0/theme.json, https://schemas.wp.org/wp/7.1/theme.json
- Q18 https://www.php.net/supported-versions.php
- Q19 https://www.php.net/releases/index.php?json&version=8 (sowie `version=8.3` … `8.6`)

**Quellcode**
- `WordPress/wordpress-develop` Tag `6.9.0`, Tag `7.0.0` (Commit `26b68024931348d267b70e2a29910e1320d0094f`, 20.05.2026), Tag `7.1.5` (Commit `984163c92ef66b6186538ecf01bacb97fc097541`, 18.11.2026), Branch `7.2` (`7.2-RC3-65760-src`) und `trunk` (`7.3-alpha-65762-src`) über raw.githubusercontent.com
- `WordPress/gutenberg` Commit `a2a354cf35e5b69c3330d6c1cfd42d8dc2efb9fd` (Gutenberg-Referenz in `package.json` von `wordpress-develop@7.0.0`)
