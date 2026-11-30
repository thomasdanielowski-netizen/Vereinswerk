# Schnittstellen (Stand Teilphase 7b)

## REST (`/wp-json/wir-mittendrin/v1/…`)

Alle Antworten mit vertraulichen Daten senden `Cache-Control: private, no-store`. Rechte werden serverseitig geprüft.

| Route | Methode | Recht | Zweck |
|---|---|---|---|
| `/settings-index` | GET | `edit_posts` | Such- und Hilfeindex (nur sichtbare Bereiche) |
| `/settings/{bereich}` | GET | Capability des Bereichs | Werte, Entwurf, Schema, `etag` (auch als Header) |
| `/settings/{bereich}` | PATCH | dto. | Entwurf ändern; `If-Match` Pflicht (428), Konflikt 409, Validierung 400 |
| `/settings/{bereich}/publish` | POST | dto. | Entwurf veröffentlichen (If-Match) |
| `/settings/{bereich}/discard` | POST | dto. | Entwurf verwerfen (If-Match) |
| `/settings/{bereich}/reset` | POST | dto. | Werte im Entwurf auf Standard (`keys`, If-Match) |
| `/settings/{bereich}/backups` | GET | dto. | Sicherungen (ohne Werte): `index`, `revision`, `modified`, `modifiedBy` |
| `/settings/{bereich}/restore` | POST | dto. | Sicherung in den Entwurf laden (`index`, If-Match); nichts wird veröffentlicht |
| `/designs` | GET | Aufgabe `design` (`edit_theme_options`) | Designs mit übersetztem Steckbrief (Beschreibung, Eignung, Kopf-/Fußbereich, Optionen, Farbsets, Schriftpaare, Palette), Entwurf, Vorschau-URLs, eigene Werte (`custom`), Variantenbezeichnungen |
| `/designs/switch` | POST | dto. | Design wechseln (`design`) |
| `/designs/{design}/summary` | GET | dto. | Übersicht vor dem Wechsel: bleibt gleich, ändert sich, wird wiederhergestellt |
| `/designs/{design}/reset` | POST | dto. | Gestaltung eines Designs zurücksetzen (legt vorher eine Sicherung an) |
| `/designs/draft` | PATCH / DELETE | dto. | Design-Entwurf ändern / verwerfen (`changes`: Pfad → Wert, `null` entfernt) |
| `/designs/draft/publish` | POST | dto. | Design-Entwurf veröffentlichen (409 bei Konflikt mit Site Editor; `force: true` nach ausdrücklicher Wahl) |
| `/transfer` | GET | Aufgabe `manage` (`manage_options`) | Was sich exportieren lässt: erlaubte Einstellungsbereiche, Designs (nur mit Aufgabe `design`), Zahl eigener Muster |
| `/transfer/export` | GET | dto. | Export-Datei: `type=settings` (`sections[]`), `design` (`design`) oder `patterns` |
| `/transfer/preview` | POST | dto. | Vorschau je Bereich (`file`: Dateiinhalt als Text); Status `changed`, `same`, `error`, `unknown`; Änderungen je Modus, Hinweise, Fehler |
| `/transfer/import` | POST | dto.; je Bereich zusätzlich dessen Capability | Import (`file`, `choices`: Bereich → `apply`, `merge`, `skip`); vorher Sicherung (Store bzw. Design-Sicherung `import`) |
| `/demo` | GET | `manage_options` | Demo-Webseiten (`id`, `title`, `club`, `design`, `installed`, `count`, `changed`) und aktives Design |
| `/demo/{set}` | POST | dto. | Demo-Set importieren (`design`: zum Design des Sets wechseln, Standard an); 409, wenn schon importiert |
| `/demo/{set}/removal` | GET | dto. | Vorschau: `remove`, `kept` (Grund `changed` oder `used` mit `usedIn`), `media`, `keptMedia` |
| `/demo/{set}/remove` | POST | dto. | Unverändertes und Unbenutztes in den Papierkorb; Startseite, Design und Einstellungen zurück; Ergebnis mit `media` für Schritt 2 |
| `/demo/{set}/remove-media` | POST | dto. | Ungenutzte Demo-Bilder endgültig löschen (`confirm: true` Pflicht) |
| `/demo/entries/adopt` | POST | dto. und `edit_post` je Eintrag | Als eigenen Inhalt übernehmen (`ids`): Demo-Kennzeichnung entfernen |
| `/designs/versions` | GET | dto. | Gestaltungsversionen (Revisionen der Global Styles) |
| `/designs/versions/{id}/restore` | POST | dto. | Gestaltungsversion wiederherstellen |
| `/designs/backups` | GET | dto. | Design-Sicherungen (ohne Daten) |
| `/designs/backups/{id}/restore` | POST | dto. | Design-Sicherung wiederherstellen (aktueller Stand wird vorher gesichert) |
| `/cockpit` | GET | Aufgabe `overview` (`edit_posts`) | Übersicht: Zähler, letzte Inhalte, Entwürfe, Einrichtung, „Fehlt noch“ (Systemhinweise nur für die Verwaltung) |
| `/cockpit/preferences` | POST | dto. | ausgeblendete Hinweise und Bereiche (Benutzer-Meta `wir_mittendrin_cockpit`) |
| `/drafts` | GET | dto. | unveröffentlichte Entwürfe, die der Benutzer veröffentlichen darf |
| `/usage` | GET | Aufgabe `design` | Verwendung der Kartenstile und Seiten mit eigenen Abweichungen (nur lesend); `editUrl` mit `vw_panel=gestaltung&vw_style=…` |
| `/setup` | GET / POST | Aufgabe `manage` | Einrichtungsassistent: Zustand, Schritte, Stand der Webseite (Vorbelegung, vorhandene Seiten, Menü, Startseite); POST speichert nur den Zustand (Phase 4b-2, ADR-028) |
| `/setup/restart` | POST | dto. | Assistent erneut starten (Fortschritt zurück, Webseite unverändert) |
| `/setup/finish` | POST | `manage` + `edit_theme_options` + `publish_pages` | Abschließen: Sicherung, dann Übernahme; Ergebnis je Schritt (`report`) |
| `/quickstart/startseite` | POST | `manage` + `publish_pages` | neue Startseite als Entwurf (`layout`); wird beim Veröffentlichen zur Startseite |
| `/quickstart/seite` | POST | `content` + `edit_pages` | Unterseite als Entwurf (`title`, `layout`, `addToMenu`) |
| `/quickstart/beitrag` | POST | `content` + `edit_posts` | Beitrag als Entwurf (`title`, `image`, `category`) |
| `/quickstart/navigation` | POST | Aufgabe `design` | Seiten in der gewählten Reihenfolge ans Menü anhängen (`ids`) |
| `/quickstart/pages` | GET | dto. | Seiten mit Kennzeichen „schon im Menü“ |
| `/library` | GET | `edit_posts` | Vorlagenbibliothek: Kategorien und Einträge (ohne Inhalt) |

Zusätzlich:
- Benutzer-Meta `wir_mittendrin_mode` über `/wp/v2/users/me`.
- Heartbeat-Schlüssel `wir_mittendrin_editing` (Bildschirm) → Antwort: andere Personen auf demselben Bildschirm (weiche Sperre, ADR-027).
- Mediathek-Filter `upload.php?mode=list&vw_missing_alt=1` (Bilder ohne Alternativtext).
- Benutzer-Meta `wir_mittendrin_library` (`favorites`, `recent`) über `/wp/v2/users/me` (Vorlagenbibliothek).
- Editor-Parameter: `vw_panel=seitenaufbau` (Seitenaufbau öffnen), `vw_panel=gestaltung&vw_style=<stil>` (Element mit eigener Gestaltung auswählen), `vw_tour=1` (Einführung nach einem Schnellstart).
- Editor-Einstellungen (Preferences, Bereich `wir-mittendrin`): `protectLayout`, `tourDone`, `tourShow`.
- Option `wir_mittendrin_setup` (Zustand des Assistenten); Post-Meta `_wir_mittendrin_setup_page` (vom Assistenten oder Schnellstart angelegt), `_wir_mittendrin_front_candidate` (wird beim Veröffentlichen zur Startseite).

## Actions

| Hook | Parameter | Zeitpunkt |
|---|---|---|
| `wir_mittendrin_kernel_loaded` | `Kernel $kernel` | Kern geladen (`after_setup_theme`, Priorität 1) – hier Einstellungen registrieren |
| `wir_mittendrin_settings_published` | `string $section, array $changes` | Entwurf veröffentlicht |
| `wir_mittendrin_design_switched` | `string $design, string $previous` | Design gewechselt |
| `wir_mittendrin_admin_shell_registered` | – | Verwaltungsbereich des Themes registriert |
| `wir_mittendrin_setup_finished` | `array $report` | Einrichtungsassistent abgeschlossen (Ergebnis je Schritt) |
| `wir_mittendrin_imported` | `string $format, array $results` | Export-Datei importiert (Ergebnis je Bereich) |
| `wir_mittendrin_demo_imported` | `string $set, int[] $created` | Demo-Webseite importiert |
| `wir_mittendrin_demo_removed` | `string $set, int $removed` | Demo- oder Beispielinhalte in den Papierkorb gelegt |

## Filter

| Filter | Zweck |
|---|---|
| `wir_mittendrin_kernel_candidates` | Kernkopien (intern) |
| `wir_mittendrin_settings_sanitize` | zusätzliche Prüfung/Bereinigung je Bereich (`WP_Error` möglich) |
| `wir_mittendrin_demo_set_dirs` | weitere Demo-Sets: Kennung => Ordner mit `manifest.json` (Format: `docs/entwickler/demo-sets.md`) |
| `wir_mittendrin_designs` | Designs ergänzen (fünftes Design ohne Umbau): `slug => {title, file, dir}`, siehe `design-system.md` |
| `wir_mittendrin_admin_sections` | Bereiche in die Verwaltung einhängen (Plugin) |
| `wir_mittendrin_user_mode` | Modus eines Nutzers übersteuern (Vorgaben je Rolle aus „Webseite verwalten › Einstellungen“ nutzen ihn bereits) |
| `wir_mittendrin_capability_map` | Zuordnung Aufgabe → Capability (`overview`, `content`, `design`, `manage`, `help`); leere Werte fallen auf den Standard zurück |
| `wir_mittendrin_cockpit_checks` | weitere Prüfungen der Übersicht (`id`, `group`, `status`, `title`, `description`, `action`) |
| `wir_mittendrin_smtp_signs` | Klassen/Konstanten, an denen ein Maildienst erkannt wird (Systemhinweis) |
| `wir_mittendrin_beginner_blocks` | erlaubte Blöcke im Einsteigermodus |
| `wir_mittendrin_pattern_library` | Einträge der Vorlagenbibliothek ergänzen oder ändern (`name`, `title`, `description`, `categories`, `keywords`, `use`, `module`, `available`, `reason`, `postTypes`); Kategorien `wir-mittendrin-*` |
| `wir_mittendrin_update_trusted_keys` | öffentliche Update-Schlüssel (Tests, Schlüsselrotation) |
| `wir_mittendrin_disable_emoji_loader` | Emoji-Lader wieder zulassen (Standard: aus) |
| `wir_mittendrin_motion_allowed` | Bewegung auf der Webseite erlaubt (bool; Theme: Gestalten › Bewegung). `false` schaltet Autoplay, Überblenden und Hochzählen der Plugin-Blöcke ab (ADR-031/032) |

## Einstellungen registrieren (Beispiel)

```php
add_action( 'wir_mittendrin_kernel_loaded', static function ( \WirMittendrin\Kernel\V1\Kernel $kernel ): void {
	$kernel->registry->register_section( 'beispiel', array(
		'label'      => __( 'Example', 'wir-mittendrin' ),
		'capability' => 'edit_theme_options',
		'owner'      => 'theme',
		'area'       => 'design',
	) );
	$kernel->registry->register( 'beispiel', 'title', array(
		'type'    => 'string',
		'default' => '',
		'label'   => __( 'Title', 'wir-mittendrin' ),
		'help'    => __( 'Shown at the top of the page.', 'wir-mittendrin' ),
		'mode'    => 'beginner',
	) );
} );
```

Ein doppelt registrierter Schlüssel wirft im Debug-Modus eine Ausnahme (E5: ein Ort pro Eigenschaft).

## Export-Dateien (Phase 7, A36)

```json
{
  "format": "wir-mittendrin-settings | wir-mittendrin-design | wir-mittendrin-patterns",
  "schema_version": 1,
  "generator": { "name": "Wir-mittendrin", "version": "0.9.0" },
  "exported_at": "2026-11-29T12:00:00+00:00",
  "site_locale": "de_DE",
  "checksum": "sha256:…",
  "payload": { … }
}
```

- **Prüfsumme:** sha256 über `payload` als JSON mit sortierten Schlüsseln (`Envelope::checksum()`); Listen behalten ihre Reihenfolge.
- **Grenzen:** höchstens 2 MB und 32 Ebenen; gelesen wird nur JSON, nie `unserialize`.
- **Payload je Format:**
  - Einstellungen: `{ "sections": { "<bereich>": { "<schlüssel>": wert } } }`.
  - Design: `{ design, title, data (Global Styles), layout, parts[] }`. Globale Stile laufen beim Import durch `WP_Theme_JSON::remove_insecure_properties()`, Kopf- und Fußbereiche durch `wp_kses_post`.
  - Muster: `{ "patterns": [ { title, content, sync, categories[] } ] }`. Muster werden immer neu angelegt, bei gleichem Namen mit „(importiert)“.
- **Registry-Argument `ref`** (`attachment`, `page`, `post`): Der Wert verweist auf Inhalte dieser Installation und wird beim Import nicht übernommen. `Registry::references()` liefert die Liste, `Registry::validate()` ist der gemeinsame Prüfweg für REST, Import und Demo-Inhalte.
- **Import-Modi:**
  - Übernehmen: Werte der Datei; fehlende Schlüssel gehen auf den Standard.
  - Zusammenführen: Werte der Datei nur dort, wo diese Webseite noch den Standard hat.
  - Überspringen: nichts ändern.
  - Unbekannte Schlüssel werden gemeldet und nicht übernommen. Ein offener Entwurf im Bereich verhindert den Import.

## Block-Bindings

`{"source":"wir-mittendrin/organization","args":{"key":"email"}}`: liefert den **veröffentlichten** Wert eines Feldes der Vereinsdaten (maskiert). Entwürfe erscheinen nie im Frontend.

Abgeleitete Schlüssel (Phase 3): `postal_city`, `address`, `email_link` (`mailto:`, kodiert), `phone_link` (`tel:`), `copyright` („© Jahr Name“, Jahr zur Laufzeit), `privacy_link`, `imprint_link` (seit 0.8.1: gewählte Seite aus dem Feld `imprint_page`, sonst die veröffentlichte Seite `/impressum/`, `/imprint/` oder `/legal-notice/`; Filter `wir_mittendrin_imprint_url` für eine andere Adresse), `iban_line`, `bic_line`. Ist der Wert leer, gibt das Theme den Block gar nicht aus (kein leerer Absatz).

## Einstellungsbereich `layout` (Theme, Phase 3)

| Schlüssel | Typ | Bedeutung |
|---|---|---|
| `header_variant` | string | `''` (Standard des Designs) oder `links`, `zentriert`, `geteilt`, `zweizeilig`, `kompakt`, `transparent`, `klassisch` |
| `footer_variant` | string | `''` oder `1sp`, `2sp`, `3sp`, `4sp`, `kompakt`, `umfangreich`, `klassisch` |
| `header_button_label`, `header_button_url` | string | hervorgehobener Button im Kopfbereich (nur mit Ziel sichtbar; wechselt mit allen Designs) |
| `design_options` | string[] | aktivierte Optionen des Designs (z. B. `originalfarbe`) |
| `logo_size` | string | `''`, `small`, `medium`, `large` → Body-Klasse `vw-logo-*` (Phase 4b) |
| `header_sticky` | string | `''` (wie Variante), `on`, `off` → `vw-sticky-*` |
| `footer_top_link` | bool | Link „Nach oben“ am Ende des Fußbereichs (Standard an) |
| `card_look` | string | `''`, `flaeche`, `rahmen`, `schatten`, `ohne` → `vw-cards-*` (setzt `--wp--custom--card--*`) |
| `card_radius` | string | `''`, `eckig`, `leicht`, `rund` → `vw-card-radius-*` |
| `card_spacing` | string | `''`, `kompakt`, `normal`, `grosszuegig` → `vw-card-space-*` |

| `header_site_title`, `header_tagline` | bool | Vereinsname und Untertitel neben dem Logo (ohne Dopplung, wenn die Variante den Namen schon zeigt) |
| `topbar`, `topbar_phone`, `topbar_email`, `topbar_social` | bool | Infoleiste über dem Kopfbereich mit Telefon, E-Mail und Social Media aus `organization` (in `zweizeilig` nur Social Media) |
| `header_search` | bool | Suche im Kopfbereich (Smartphone: eigene Zeile `.vw-mobile-search`) |
| `breadcrumbs` | bool | `core/breadcrumbs` unter dem Kopfbereich, nicht auf der Startseite |
| `footer_order` | string | Reihenfolge der Spalten im Fußbereich, z. B. `2,1,3` (Muster `^([1-4](,[1-4]){0,3})?$`) |
| `type_scale` | string | `''`, `kompakt`, `gross`, `sehr-gross` → `vw-type-*` |
| `heading_weight` | string | `''`, `400`, `600`, `700`, `800` → `vw-heading-weight-*` |
| `line_height`, `heading_tracking` | string | `''`, `eng`, `normal`, `weit` → `vw-leading-*`, `vw-tracking-*` |
| `fluid_type` | bool | fließende Schriftgrößen (Standard an); aus → `settings.typography.fluid = false` |
| `content_width` | string | `''`, `schmal`, `normal`, `breit` → `vw-content-*` |
| `max_width` | string | `''`, `normal`, `breit`, `sehr-breit` → `vw-wide-*` |
| `section_spacing` | string | `''`, `kompakt`, `normal`, `grosszuegig` → `vw-section-space-*` |
| `button_style` | string | `''`, `rund`, `eckig`, `kontur` → `vw-buttons-*` |
| `image_style` | string | `''`, `abgerundet`, `eckig`, `schatten` → `vw-images-*` (nur Bilder im Inhalt) |
| `links_underlined` | bool | Links in Texten unterstreichen (Standard an) → `vw-links-underlined` |
| `blog_layout` | string | `''` (Karten), `liste`, `magazin` → `vw-blog-*` (Phase 5b, `Blog`) |
| `blog_filter`, `blog_author`, `blog_related`, `blog_latest` | bool | Kategorien-Filter über der Übersicht, Autor am Beitrag, ähnliche (Abfrage 91) und neueste Beiträge (Abfrage 92) unter dem Beitrag |
| `mobile_nav` | string | `''` (vollflächig), `seitlich` → `vw-mnav-*` (Phase 5b, `MobileNav`) |
| `mobile_nav_collapse` | bool | aufklappbare Untermenüs im geöffneten Menü (`vw-mnav-collapse`, Skript `assets/js/mobile-nav.js`) |
| `footer_show_<element>` | bool | Elemente des Fußbereichs: `description`, `address`, `contact`, `nav`, `bank`, `legal`, `copyright` (Standard an, aus → `vw-fh-*`); `hours`, `social`, `donation`, `newsletter`, `partners` (Standard aus, Zeile `.vw-footer-extras`) |
| `footer_show_logo` | string | `''` (wie Variante), `an`, `aus` |
| `footer_donation_text`, `footer_newsletter_url` | string | Text der Spendeninformation, Adresse der Newsletter-Anmeldung |
| `footer_partner_logos` | int[] | Anhang-IDs der Partnerlogos (höchstens 12) |

Ab Phase 5a; Modus (Einsteiger/Experte) je Schlüssel steht in der Registry (`mode`).

Alle Werte gehören zum Design und werden vom Design-Manager pro Design gesichert. In der Vorschau mit Entwurf (`vw_preview_draft`) gelten auch unveröffentlichte Werte.

## Weitere Einstellungen (Phase 4b)

| Bereich › Schlüssel | Eigentümer | Bedeutung |
|---|---|---|
| `organization` › `logo_compact` | Theme | Anhang-ID des kompakten Logos (Smartphone, verkleinerter Kopfbereich) |
| `organization` › `logo_dark` | Theme | Anhang-ID des Logos für dunkle Hintergründe (Fußbereich, transparenter Kopfbereich), Phase 5b |
| `organization` › `opening_hours` | Theme | Öffnungszeiten (mehrzeilig), Phase 5b |
| `admin` › `mode_editor`, `mode_author`, `mode_contributor` | Theme | feste Modus-Vorgabe je Rolle (`''`, `beginner`, `expert`); Administratoren wählen immer selbst |

## Design-Manifest (`designs/<slug>/design.json`, Phase 4b)

Zusätzlich zu Phase 3:
- `recommended` (bool)
- `fontPair` (`label`, `description`)
- `colorSets` (`slug` → `label`, `description`, `colors`: Palette-Slug → Farbe); jedes Set wird von `tools/check-contrast.mjs` ohne Ausnahme geprüft
- Optionen mit `sample` (`foreground`, `background`) für die Kontrastanzeige

Texte sind englische Quelltexte; nach Änderungen `node tools/gen-manifest-strings.mjs` ausführen (CI prüft mit `--check`).

## Vorlagen (Phase 4b-2, ADR-029)

- Theme-Muster in `themes/wir-mittendrin/patterns/`, Kategorien `wir-mittendrin-banner`, `-text-bild`, `-karten`, `-zahlen`, `-hinweise`, `-aufrufe`, `-startseiten`.
- Jeder Abschnitt setzt `metadata.name` (übersetzbar).
- Einsatzbeispiel und benötigtes Modul stehen in `inc/Editor/pattern-meta.php`.
- Startseiten-Aufbauten verweisen mit `core/pattern` auf Abschnitte; `PatternLibrary::content()` löst die Verweise für serverseitig angelegte Seiten auf.
- Bilder sind eigene Platzhalter in `assets/images/vorlagen/` (CC0, mit Hinweis „Platzhalter“). Die Prüfung vor dem Veröffentlichen erkennt nicht ersetzte Platzhalter.
- Ab Phase 5a weitere Kategorien `-boxen`, `-informationen`, `-medien`, `-beitraege`, `-elemente`. Muster mit Blöcken des Begleitplugins sind ohne Plugin gesperrt (`reason: plugin`, ADR-031).
- Ab Phase 5b (ADR-033): Kategorien `-seiten` (ganze Seiten) und `-faq-downloads`. Ganze Seiten bestehen aus `core/pattern`-Verweisen; die Sperre prüft den aufgelösten Inhalt. Generatoren in `tools/patterns/` (`gen_*.py`, danach `apply.py`).
- Einträge von `/wir-mittendrin/v1/library` haben zusätzlich `template` (Seiten-Template der Vorlage, Zuordnung in `inc/Editor/pattern-templates.php`) und `preview` (URL des statischen Vorschaubilds `assets/previews/<slug>.webp`).
- Vorschaubilder: `node tools/patterns/previews.mjs [slug …]` erzeugt sie in der lokalen Umgebung; `node tools/patterns/check-previews.mjs` (CI, `npm run check`) prüft Vollständigkeit, Prüfsumme der Quelldateien (`manifest.json`) und Budget 2 MB.
- Werte aus den Vereinsdaten (`Layout::bound()`) tragen die Klasse `vw-bound-<schlüssel>`.
- Klassen für Platzhalter: `wm-placeholder` (Text in eckigen Klammern wird vor dem Veröffentlichen gemeldet), `wm-legal-note`; Block „Downloads“ mit `id: 0` bzw. `url: "#"` gilt als Beispieleintrag.

## Einstellungsbereiche `effects` (Theme) und `slider` (Plugin), Phase 5a

| Bereich › Schlüssel | Typ | Bedeutung |
|---|---|---|
| `effects` › `animations` | bool | Animationen auf der ganzen Webseite (Standard an; `prefers-reduced-motion` gilt immer) |
| `effects` › `animations_mobile` | bool | Animationen auch auf Smartphones (Standard aus) |
| `slider` › `per_view`, `per_view_tablet`, `per_view_mobile` | int 1–5 | sichtbare Slides je Gerät |
| `slider` › `gap`, `aspect_ratio`, `height` | string | Abstand, Seitenverhältnis, Höhe |
| `slider` › `autoplay`, `interval`, `duration`, `effect` | bool, int, int, `slide`/`fade` | Wiedergabe (Autoplay Standard aus, A12.37) |
| `slider` › `loop`, `arrows`, `dots` | bool | Endlosschleife, Pfeile, Punkte |

Registry-Schlüssel sind `snake_case`, die Block-Attribute `camelCase` (`Blocks::setting_key()`). Rückfallwerte: `Blocks::SLIDER_FALLBACK`.

## Blöcke des Begleitplugins (Phase 5a, ADR-031)

| Block | Attribute | Ausgabe ohne Plugin |
|---|---|---|
| `wir-mittendrin/slider` | `type`, `label`, `perView`, `perViewTablet`, `perViewMobile`, `gap`, `aspectRatio`, `height`, `autoplay`, `interval`, `duration`, `effect`, `loop`, `arrows`, `dots` (nur Abweichungen vom globalen Standard) | Scroll-Snap-Liste |
| `wir-mittendrin/slide` | `isHidden` | Inhalt der Slide (ausgeblendete Slides rendert das Plugin nicht) |
| `wir-mittendrin/before-after` | `beforeId`, `beforeUrl`, `beforeAlt`, `afterId`, `afterUrl`, `afterAlt`, `beforeLabel`, `afterLabel`, `position` | beide Bilder untereinander |
| `wir-mittendrin/gallery-filter` | – (umschließt `core/gallery`; Kategorien aus `wm_media_category`) | normale Galerie |
| `wir-mittendrin/counter` | `value`, `prefix`, `suffix`, `label`, `animate` | Zahl als Text |
| `wir-mittendrin/downloads` (5b) | `files` (`[{id,url,title}]`), `showTitle`, `showFormat`, `showSize`, `showDate`, `showDescription`, `showButton` | Liste von Links |

Die Server-Ausgabe ergänzt ARIA-Angaben, Bedienelemente und übersetzte Texte (`render_block_wir-mittendrin/*`). Medien: Taxonomie `wm_media_category` (REST `wp/v2/wm_media_category`), Metafeld `_wir_mittendrin_credit` (Urheberangabe, in der Bildunterschrift ausgegeben).

## Block-Erweiterungen des Themes (Phase 5a, ADR-032)

| Attribut | Blöcke | Wirkung |
|---|---|---|
| `wirMittendrinAnimation` | Gruppe, Spalten, Spalte, Bild, Cover, Medien-Text, Galerie, Überschrift, Buttons | `fade`, `slide-up` (Skript-Modul), `zoom`, `lift` (CSS) |
| `wirMittendrinFocalMobile` | Cover, Bild, Medien-Text | Bildfokus `{x,y}` unterhalb des Smartphone-Breakpoints |
| `wirMittendrinMobileImage` | Cover, Bild, Medien-Text | eigenes Smartphone-Bild `{id,url}` als `<picture>`-Quelle |

Box-Varianten (A13.20–33) sind Klassen: `wm-box--round`, `wm-box--square`, `wm-box--media-side`, `wm-box--media-behind`, `wm-box--avatar`, `wm-box--icon-side`; Kartenraster `wm-cards` (gleich hohe Boxen mit Subgrid) und `wm-cards--natural` (freie Höhe).

## Templates und Vererbung (Phase 5b)

- Eigene Templates (`theme.json` › `customTemplates`): `page-ohne-titel`, `page-breit`, `page-schmal` (Seiten), `single-ohne-titelbild` (Beiträge). Archive: `home`, `archive`, `category`, `tag`, `author`, `date`, `search`, `index` nutzen die Vorlage `hidden-post-loop` (Klasse `vw-overview`).
- Zeigt die Startseite die neuesten Beiträge, entfernt `Blog::front_page_hierarchy()` `front-page.html` aus der Template-Hierarchie (Filter `frontpage_template_hierarchy`).
- Vererbungsanzeige im Editor (`src/editor/inheritance.js`): zusätzlich `buttonStyle` (Pfad `className~is-style-`, nur `core/button`) und `slider` (Attribute des Sliders, nur `wir-mittendrin/slider`); blockbezogene Eigenschaften in `OVERRIDE_BLOCKS`.
- `edit_css` gilt nur im Expertenmodus (`map_meta_cap`, `EditorAssets::expert_css_only()`); der Bereich „Erweitert“ ist im Einsteigermodus ausgeblendet.
- Editor-Konfiguration `window.wirMittendrinEditor.canUnlock`: Layoutschutz im Einsteigermodus nur mit `edit_theme_options` abschaltbar.

## Inhaltsmodule (Phase 6a, ADR-034, ADR-007)

### Inhaltstypen und Taxonomien

| Typ | Archiv (URL-Teil in der Sprache der Webseite) | Taxonomien | Rechte (`capability_type`) |
|---|---|---|---|
| `vw_project` | `projects` → `projekte` | `vw_project_category`, `vw_project_status` (fest: `geplant`, `in-vorbereitung`, `laufend`, `abgeschlossen`; ein Status je Projekt) | `vw_project` / `vw_projects` |
| `vw_event` | `events` → `veranstaltungen` | `vw_event_category` | `vw_event` / `vw_events` |
| `vw_person` | – (Einzelseite nur mit `wm_detail_page`) | `vw_person_group` (fest: `vorstand`, `team`, `ehrenamtliche`, `ansprechpartner`; weitere frei; nicht öffentlich) | `vw_person` / `vw_people` |
| `vw_partner` | `partners` → `partner` (Einzelseiten leiten zur Übersicht) | `vw_partner_category` | `vw_partner` / `vw_partners` |

Alle Typen: `show_in_rest`, Revisionen, Auszug, Beitragsbild, `menu_order`. Rechte wie bei Beiträgen (Administrator und Redakteur alles, Autor eigene inkl. Veröffentlichen, Mitarbeiter eigene Entwürfe); verteilt bei Aktivierung (Option `wir_mittendrin_core_caps`).

### Metadaten (REST `meta`, schreibbar nur mit `edit_post`)

- **Projekt:** `wm_gallery` (int[]), `wm_start_date`, `wm_end_date` (Y-m-d), `wm_funding_goal`, `wm_funding_raised` (Cent), `wm_currency` (`EUR`|`CHF`), `wm_partners` (int[]), `wm_contact_person` (int), `wm_links` ([{label,url}], max. 20), `wm_donation_url`, `wm_featured`.
- **Veranstaltung:** `wm_start`, `wm_end` (`Y-m-d` oder `Y-m-dTH:i`, lokale Zeit), `wm_all_day`, `wm_timezone` (IANA, leer = Webseite), `wm_venue_name`, `wm_venue_address`, `wm_organizer`, `wm_contact_person`, `wm_cost`, `wm_registration_info`, `wm_registration_url`, `wm_capacity_info`, `wm_status` (`scheduled`|`cancelled`|`postponed`|`soldout`), `wm_featured`, `wm_recurrence` ({`freq`: none|daily|weekly|monthly|yearly, `interval` 1–99, `byday` [MO…SU], `monthly`: day|weekday|last, `end`: never|until|count, `until`, `count` ≤ 500, `exdates` [Y-m-d]}), `wm_series`, `wm_series_date` (abgelöster Termin).
- **Person:** `wm_role_title`, `wm_email`, `wm_phone`, `wm_publish_email`, `wm_publish_phone` (Standard aus), `wm_detail_page`. Öffentliche REST-Antworten enthalten E-Mail/Telefon nur, wenn freigegeben.
- **Partner:** `wm_url`, `wm_link_enabled` (Standard an), `wm_featured`.

### Termin-Tabelle `{prefix}vw_event_occurrences`

`id`, `event_id`, `start_utc`, `end_utc`, `local_date`, `is_exception` (abgelöster Termin). Neu berechnet nach jedem Speichern (`wp_after_insert_post`), beim Papierkorb/Löschen entfernt; wiederholte Veranstaltungen 24 Monate zurück und voraus, Cron `wir_mittendrin_extend_occurrences` täglich. Lesen: `Occurrences::event_ids( 'upcoming'|'past' )`, `next()`, `on()`, `between()`.

### REST

| Route | Methode | Recht | Zweck |
|---|---|---|---|
| `/events/{id}/occurrences` | GET | `edit_post` | kommende Termine mit Klartext, Ausnahmen, abgelöste Termine |
| `/events/{id}/skip` | POST `{date}` | `edit_post` | Termin ausfallen lassen (Ausnahmedatum) |
| `/events/{id}/detach` | POST `{date}` | `edit_post` + `edit_vw_events` | Termin als eigene Veranstaltung (Entwurf) |
| `/samples` | GET/POST/DELETE | `manage_options` | Beispielinhalte: Stand, anlegen, unveränderte entfernen |

Kalenderdatei: `<Permalink der Veranstaltung>?wm-ics=<Y-m-d>` (bzw. `=1` für den nächsten Termin), `text/calendar` mit `VTIMEZONE`.

### Abfrage-Loop (Attribut `query` von `core/query`)

| Schlüssel | Wirkung |
|---|---|
| `wmScope`: `upcoming`\|`past` | Veranstaltungen nach nächstem bzw. letztem Termin (aus der Termin-Tabelle) |
| `wmFeatured`: `true` | nur hervorgehobene Einträge |
| `wmStatus`: [Slugs] | Projektstatus |
| `wmGroup`: Slug | Personengruppe |
| `wmRelated`: `true` | auf Detailseiten: ohne den aktuellen Eintrag, bei Projekten gleiche Kategorie |

Filter-Parameter (Block „Filter“): `wm-q{queryId}-{taxonomie}` im Abfrage-Loop, `wm-{taxonomie}` in Archiven (Unterstriche als Bindestriche). Kalendermonat: `wm-month=JJJJ-MM`; vergangene Veranstaltungen im Archiv: `wm-past=1`.

### Blöcke (dynamisch)

| Block | Attribute | Hinweis |
|---|---|---|
| `wir-mittendrin/details` | `fields` (siehe `Details::fields()`), `layout` (`list`\|`inline`) | Kontext `postId`/`postType`; `gallery` nur, wenn gewählt |
| `wir-mittendrin/progress` | `projectId`, `label` | ohne Ziel keine Ausgabe |
| `wir-mittendrin/event-calendar` | `category`, `headingLevel` | ohne JavaScript; einmal je Seite |
| `wir-mittendrin/query-filter` | `taxonomies`, `label` | nur innerhalb `core/query` |

Ausgeschaltete Module: Blöcke nicht registriert (`ModuleRegistry::disabled_blocks()`), gespeicherte dynamische Blöcke geben nichts aus; Downloads bleiben als Linkliste.

### Erweiterungspunkte

- Filter `wir_mittendrin_event_registration_providers` (`$providers`, `$post_id`): Einträge `[ 'id', 'label', 'render' => callable( int $post_id ): string ]` erscheinen unter „Anmeldung“ (A20.30; kein eigenes Ticketsystem).
- Filter `wir_mittendrin_cockpit_data` (Theme): Daten der Übersicht ergänzen.
- `PatternLibrary::module_variants()`: statische Boxen → modulgebundene Abschnitte in ganzen Seiten.
- Beispieldaten: Meta `_wir_mittendrin_demo = modules-v1`, Fingerabdruck `_wir_mittendrin_demo_hash` (Beiträge, Begriffe, Medien).

## Formulare, Spenden, Datenschutz, SEO, Integrationen (Teilphase 6b, ADR-006/008/014/015/017)

**Inhaltstypen und Rechte**

| Typ | Öffentlich | REST | Rechte |
|---|---|---|---|
| `vw_form` | nein (`public=false`) | `/wp/v2/vw_form` nur mit `edit_vw_forms` (`FormsController`) | `capability_type` `vw_form`/`vw_forms`, nur Administrator und Redakteur |
| `vw_submission` | nein, Status `private` | keine | `wir_mittendrin_manage_submissions` (nur Administrator) |

Metadaten von `vw_form`: `wm_form_kind` (contact, membership, application, event, volunteer, custom), `wm_recipients`, `wm_confirmation_message`, `wm_confirmation_mail`, `wm_confirmation_text`, `wm_store` (Standard aus), `wm_retention_days`, `wm_submit_label`. Metadaten einer Einsendung (nicht registriert, nur intern): `_wm_payload` (verschlüsselt), `_wm_key`, `_wm_expires`, `_wm_email` (HMAC der Adresse), `_wm_schema`.

**Blöcke**

| Block | Zweck |
|---|---|
| `wir-mittendrin/form` | bindet ein Formular ein (`formId`; ohne ID das erste veröffentlichte Formular der Art `kind`) |
| `wir-mittendrin/form-field` | Feld eines Formulars (`type`: text, textarea, email, phone, select, choices, checkbox, date, privacy; nur im Formular-Editor) |
| `wir-mittendrin/donation` | Spendenbox (`purpose`, `amounts`, `showQr`, `showLinks`, `showNotes`) |

**REST (`wir-mittendrin/v1`, Antworten `Cache-Control: no-store, private`)**

| Route | Methode | Recht |
|---|---|---|
| `/forms/{id}/token` | GET | öffentlich, nur veröffentlichte Formulare |
| `/forms` | GET / POST (`kind`, `title`) | `edit_posts` / `publish_vw_forms` |
| `/forms/{id}/test` | POST (Testversand) | `edit_post` am Formular |
| `/forms/submissions[?form,page]`, `/forms/submissions/{id}` | GET, DELETE | `wir_mittendrin_manage_submissions` |
| `/keys`, `/keys/{rotate-dek,rotate-kek,recovery,restore}` | GET, POST | `manage_options` |
| `/privacy/checklist` | GET | `manage_options` |

**Absenden:** POST an die Seite des Formulars mit `wm_form`, `wm_token`, `wm_pow`, Honeypot `wm_website` und `wm[<feldname>]`. Erfolg: 303 auf `?wm-sent=<id>`.

**Filter und Aktionen**

| Name | Zweck |
|---|---|
| `wir_mittendrin_form_spam_checks` | weitere Spamprüfung; `WP_Error` lehnt ab |
| `wir_mittendrin_form_client_ip` | IP-Adresse für das Rate Limit (z. B. hinter einem Proxy) |
| `wir_mittendrin_form_submitted` (Aktion) | nach dem Absenden (`$form_id`, `$values`, `$stored`); enthält personenbezogene Daten |
| `wir_mittendrin_encryption_key`, `wir_mittendrin_encryption_key_previous` | Schlüssel statt der Konstanten |
| `wir_mittendrin_membership_providers` | HTML eines externen Anbieters statt Mitgliedschaftsformular |
| `wir_mittendrin_donation_providers` | HTML eines externen Anbieters statt Spendenbox |
| `wir_mittendrin_seo_plugin`, `…_consent_plugin`, `…_cache_plugin`, `…_multilingual_plugin`, `…_smtp_plugin` | Erkennung anderer Plugins |

**Konstanten:** `WIR_MITTENDRIN_ENCRYPTION_KEY`, `WIR_MITTENDRIN_ENCRYPTION_KEY_PREVIOUS`.

**WP-CLI:** `wp wir-mittendrin keys status | generate-constant | rotate-dek | rotate-kek | recovery-key | restore <schlüssel>`.

**Einstellungsbereiche:** `forms` (default_recipient, retention_days, rate_limit, proof_of_work), `donations` (default_purpose, paypal_url, platforms, receipt_note, charity_note, supporting_url), `privacy` (embed_mode: two-click | consent | direct), `seo` (enabled).

**Datenschutz-API:** Exporter und Eraser `wir-mittendrin-forms` (Suche über den HMAC der E-Mail-Adresse); Textvorschlag für die Datenschutzerklärung.

## Barrierefreiheits-Werkzeugleiste (Teilphase 7b, ADR-035)

Konzept: [docs/konzepte/werkzeugleiste.md](../konzepte/werkzeugleiste.md).

**Einstellungsbereich `toolbar`** (Theme, `inc/Accessibility/Toolbar.php`, Recht `edit_theme_options`): `enabled` (Standard **aus**), `variant` (leiste, navigation, seitlich, symbol), `mobile_variant` (menue, symbol), `position`, `mobile_position`, `f_text`, `f_contrast`, `f_spacing`, `f_links`, `f_motion`, `f_guide`, `f_speech`, `f_language`, `contrast_yellow`, `labels`, `color_bg`, `color_text`, `color_icon` (Slug der Palette oder `#rrggbb`), `size`, `spacing`, `scroll`, `remember`, `speech_online` (Standard aus), `simple_page`, `easy_page` (`ref: page`, nicht importiert). In der Entwurfsvorschau zeigt der Parameter `vwt_preview=1` die Leiste auch, solange sie aus ist.

**Zustand des Besuchers** (nur im Browser): Attribute an `<html>` – `data-vw-text` (125/150/175/200), `data-vw-contrast` (hell/dunkel/gelb), `data-vw-read` (zeilen buchstaben woerter), `data-vw-links` (hervorheben unterstreichen), `data-vw-motion` (aus), `data-vw-guide` (linie). Speicher: `sessionStorage`, nach Häkchen `localStorage`, Schlüssel `wir-mittendrin-bedienungshilfen` (`{ v: 1, … }`). Kein Cookie, keine Anfrage an den Server.

| Name | Art | Zweck |
|---|---|---|
| `wir_mittendrin_language_versions` | Filter (`$versions`, `$post_id`) | Links der aktuellen Seite: `simple`, `easy`, `original` (Adresse oder `null`). Das Plugin liefert sie aus den Seiten-Metadaten; ohne Plugin bleibt der Sprachbereich leer |
| `wir_mittendrin_language_versions_count` | Filter | Zahl der Seiten mit zugeordneter Fassung (Hinweis in der Übersicht) |
| `wir-mittendrin:motion` | DOM-Ereignis an `document` | `detail.allowed` = false, wenn der Besucher „Bewegung aus“ wählt; der Slider hält dann an (auch `data-vw-motion` beim Start) |
| `script_module_data_wir-mittendrin/toolbar` | Filter von WordPress | Daten des Skriptmoduls (Funktionen, Texte, Adressen der nachgeladenen Teile) |

**Seiten-Meta** (Plugin, `Modules/LanguageVersions.php`, REST `meta`, schreibbar mit `edit_post`): `wm_simple_language_page`, `wm_easy_language_page` (Seiten-ID der Fassung). In `wpml-config.xml` als `ignore`: Je Sprache wird die eigene Fassung zugeordnet.

**Block** `wir-mittendrin/original-version` („Link zur ausführlichen Fassung“, dynamisch): erscheint nur auf einer Fassung. Ohne Block setzt das Plugin den Link an den Anfang des Inhalts.

**Dateien:** `assets/js/toolbar/head.js` (inline im `<head>`, ≤ 1 KB), `toolbar.js` und `state.js` (Skriptmodul), `speech.js` und `guide.js` (bei Nutzung nachgeladen), `assets/css/toolbar.css`, `toolbar-contrast.css` (bei Nutzung). Budget: `node tools/check-toolbar-budget.mjs`.

**Vorlesen (`assets/js/toolbar/speech.js`, Änderung W-1):** `createSpeech( { rate, voice, online, t, onStatus, onReady, onSettings, onChange } )` gibt `{ start( { focus } ), stop, pause, resume, toggle, state }` zurück. `state()` liefert `idle`, `playing` oder `paused`; `onChange( state )` meldet jeden Wechsel (auch Ende und Fehler, dann `idle`). `onStatus( text, kind )` mit `kind` `info` oder `warn` (Hinweis ohne API, ohne Stimme, Abbruch, Rückfrage nötig). `toggle()` ist die Schnellschaltfläche der Leiste (`[data-vwt-speech-quick]`, Zustand in `data-state`, sichtbare Beschriftung `[data-on]`) und startet ohne Fokuswechsel; die Steuerung im Bedienfeld nutzt dieselben Methoden. Hinweise ohne Bedienfeld stehen in `[data-vwt-speech-hint]`.

**Kopfbereich beim Scrollen (Änderung K-1, `docs/konzepte/kopfbereich-beim-scrollen.md`):** Einstellungen `sticky_logo` (`klein`, `mittel`, `gross`), `sticky_padding` (`eng`, `normal`, `weit`), `sticky_shadow` und `sticky_border` (`on`, `off`) im Bereich `layout`, leer = Design; Körperklassen `vw-sticky-logo-*`, `vw-sticky-pad-*`, `vw-sticky-shadow-*`, `vw-sticky-border-*`. Tokens `settings.custom.header.sticky-logo`, `sticky-padding`, `sticky-shadow`, `sticky-line` je Design. `assets/js/header.js` setzt `vw-is-scrolled` (nur bei fixiertem Kopf) und die CSS-Variablen `--vw-header-h`, `--vw-header-full`, `--vw-header-compact`, `--vw-header-shrink`, `--vw-toolbar-h` auf `<html>` sowie `--vw-logo-full-h` am Kopfbereich; `--vw-sticky-top` (Adminleiste + mitlaufende Werkzeugleiste) bestimmt `top` und `scroll-padding-top`. Vorschau „beim Scrollen“: Parameter `vw_sticky_preview=1` in der geprüften Vorschau-Anfrage, Körperklasse `vw-sticky-preview`.

**Hauptmenü (OE-11):** `assets/js/nav-fit.js` wird inline nach dem Hauptmenü ausgegeben und setzt `vw-nav-collapsed`, wenn die Menüpunkte nicht in eine Zeile passen; dann zeigt der Kopf den Menü-Button.
