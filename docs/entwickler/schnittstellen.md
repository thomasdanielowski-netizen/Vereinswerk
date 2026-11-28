# Schnittstellen (Stand Phase 2)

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
| `/designs` | GET | `edit_theme_options` | Designs, aktives Design, Entwurf, Vorschau-URLs |
| `/designs/switch` | POST | dto. | Design wechseln (`design`) |
| `/designs/{design}/reset` | POST | dto. | Gestaltung eines Designs zurücksetzen |
| `/designs/draft` | PATCH / DELETE | dto. | Design-Entwurf ändern / verwerfen (`changes`: Pfad → Wert) |
| `/designs/draft/publish` | POST | dto. | Design-Entwurf veröffentlichen (409 bei Konflikt mit Site Editor) |

Zusätzlich: Benutzer-Meta `vereinswerk_mode` über `/wp/v2/users/me`.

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
| `vereinswerk_user_mode` | Modus eines Nutzers übersteuern (z. B. je Rolle) |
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

Variante und Optionen gehören zum Design und werden vom Design-Manager pro Design gesichert.
