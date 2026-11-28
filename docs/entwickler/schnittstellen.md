# Schnittstellen (Stand Phase 4b-1)

## REST (`/wp-json/vereinswerk/v1/…`)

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
| `/designs/versions` | GET | dto. | Gestaltungsversionen (Revisionen der Global Styles) |
| `/designs/versions/{id}/restore` | POST | dto. | Gestaltungsversion wiederherstellen |
| `/designs/backups` | GET | dto. | Design-Sicherungen (ohne Daten) |
| `/designs/backups/{id}/restore` | POST | dto. | Design-Sicherung wiederherstellen (aktueller Stand wird vorher gesichert) |
| `/cockpit` | GET | Aufgabe `overview` (`edit_posts`) | Übersicht: Zähler, letzte Inhalte, Entwürfe, Einrichtung, „Fehlt noch“ (Systemhinweise nur für die Verwaltung) |
| `/cockpit/preferences` | POST | dto. | ausgeblendete Hinweise und Bereiche (Benutzer-Meta `vereinswerk_cockpit`) |
| `/drafts` | GET | dto. | unveröffentlichte Entwürfe, die der Benutzer veröffentlichen darf |
| `/usage` | GET | Aufgabe `design` | Verwendung der Kartenstile und Seiten mit eigenen Abweichungen (nur lesend) |

Zusätzlich:
- Benutzer-Meta `vereinswerk_mode` über `/wp/v2/users/me`.
- Heartbeat-Schlüssel `vereinswerk_editing` (Bildschirm) → Antwort: andere Personen auf demselben Bildschirm (weiche Sperre, ADR-027).
- Mediathek-Filter `upload.php?mode=list&vw_missing_alt=1` (Bilder ohne Alternativtext).

## Actions

| Hook | Parameter | Zeitpunkt |
|---|---|---|
| `vereinswerk_kernel_loaded` | `Kernel $kernel` | Kern geladen (`after_setup_theme`, Priorität 1) – hier Einstellungen registrieren |
| `vereinswerk_settings_published` | `string $section, array $changes` | Entwurf veröffentlicht |
| `vereinswerk_design_switched` | `string $design, string $previous` | Design gewechselt |
| `vereinswerk_admin_shell_registered` | – | Verwaltungsbereich des Themes registriert |

## Filter

| Filter | Zweck |
|---|---|
| `vereinswerk_kernel_candidates` | Kernkopien (intern) |
| `vereinswerk_settings_sanitize` | zusätzliche Prüfung/Bereinigung je Bereich (`WP_Error` möglich) |
| `vereinswerk_designs` | Designs ergänzen (fünftes Design ohne Umbau): `slug => {title, file, dir}`, siehe `design-system.md` |
| `vereinswerk_admin_sections` | Bereiche in die Verwaltung einhängen (Plugin) |
| `vereinswerk_user_mode` | Modus eines Nutzers übersteuern (Vorgaben je Rolle aus „Webseite verwalten › Einstellungen“ nutzen ihn bereits) |
| `vereinswerk_capability_map` | Zuordnung Aufgabe → Capability (`overview`, `content`, `design`, `manage`, `help`); leere Werte fallen auf den Standard zurück |
| `vereinswerk_cockpit_checks` | weitere Prüfungen der Übersicht (`id`, `group`, `status`, `title`, `description`, `action`) |
| `vereinswerk_smtp_signs` | Klassen/Konstanten, an denen ein Maildienst erkannt wird (Systemhinweis) |
| `vereinswerk_beginner_blocks` | erlaubte Blöcke im Einsteigermodus |
| `vereinswerk_update_trusted_keys` | öffentliche Update-Schlüssel (Tests, Schlüsselrotation) |
| `vereinswerk_disable_emoji_loader` | Emoji-Lader wieder zulassen (Standard: aus) |

## Einstellungen registrieren (Beispiel)

```php
add_action( 'vereinswerk_kernel_loaded', static function ( \Vereinswerk\Kernel\V1\Kernel $kernel ): void {
	$kernel->registry->register_section( 'beispiel', array(
		'label'      => __( 'Example', 'vereinswerk' ),
		'capability' => 'edit_theme_options',
		'owner'      => 'theme',
		'area'       => 'design',
	) );
	$kernel->registry->register( 'beispiel', 'title', array(
		'type'    => 'string',
		'default' => '',
		'label'   => __( 'Title', 'vereinswerk' ),
		'help'    => __( 'Shown at the top of the page.', 'vereinswerk' ),
		'mode'    => 'beginner',
	) );
} );
```

Ein doppelt registrierter Schlüssel wirft im Debug-Modus eine Ausnahme (E5: ein Ort pro Eigenschaft).

## Block-Bindings

`{"source":"vereinswerk/organization","args":{"key":"email"}}`: liefert den **veröffentlichten** Wert eines Feldes der Vereinsdaten (maskiert). Entwürfe erscheinen nie im Frontend.

Abgeleitete Schlüssel (Phase 3): `postal_city`, `address`, `email_link` (`mailto:`, kodiert), `phone_link` (`tel:`), `copyright` („© Jahr Name“, Jahr zur Laufzeit), `privacy_link`, `iban_line`, `bic_line`. Ist der Wert leer, gibt das Theme den Block gar nicht aus (kein leerer Absatz).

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

Alle Werte gehören zum Design und werden vom Design-Manager pro Design gesichert. In der Vorschau mit Entwurf (`vw_preview_draft`) gelten auch unveröffentlichte Werte.

## Weitere Einstellungen (Phase 4b)

| Bereich › Schlüssel | Eigentümer | Bedeutung |
|---|---|---|
| `organization` › `logo_compact` | Theme | Anhang-ID des kompakten Logos (Smartphone, verkleinerter Kopfbereich) |
| `admin` › `mode_editor`, `mode_author`, `mode_contributor` | Theme | feste Modus-Vorgabe je Rolle (`''`, `beginner`, `expert`); Administratoren wählen immer selbst |

## Design-Manifest (`designs/<slug>/design.json`, Phase 4b)

Zusätzlich zu Phase 3:
- `recommended` (bool)
- `fontPair` (`label`, `description`)
- `colorSets` (`slug` → `label`, `description`, `colors`: Palette-Slug → Farbe); jedes Set wird von `tools/check-contrast.mjs` ohne Ausnahme geprüft
- Optionen mit `sample` (`foreground`, `background`) für die Kontrastanzeige

Texte sind englische Quelltexte; nach Änderungen `node tools/gen-manifest-strings.mjs` ausführen (CI prüft mit `--check`).
