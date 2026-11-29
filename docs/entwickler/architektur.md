# Architektur (Stand Phase 2)

```
themes/wir-mittendrin/            Theme (Darstellung) – funktioniert ohne Plugin
  theme.json, styles/          Design-Tokens, Style Variations (Designs)
  templates/, parts/, patterns/  Block-Templates, Kopf-/Fußbereich, übersetzbare Textbausteine
  inc/                         PHP: Setup, Assets, Design-Manager, Verwaltungs-Hülle, Editor-Laden
  inc/kernel/                  Kopie des gemeinsamen Kerns (nicht direkt bearbeiten)
  src/admin/, src/editor/      React-Quellen → build/
plugins/wir-mittendrin-core/      Begleitplugin (Funktion/Inhalte) – funktioniert mit jedem Block-Theme
  src/                         PHP: Plugin, Modul-Registry, Admin-Integration
  src/kernel/                  Kopie des gemeinsamen Kerns
packages/kernel-php/src/       Quelle des gemeinsamen Kerns
```

## Gemeinsamer Kern (`WirMittendrin\Kernel\V1`)

| Baustein | Aufgabe |
|---|---|
| `Kernel` | lädt einmalig die höchste Version, stellt Registry und Store bereit, Action `wir_mittendrin_kernel_loaded` |
| `Settings\Registry` | einzige Deklaration aller Einstellungen (Schema, Standard, Eigentümer, Modus, Capability, Hilfe) |
| `Settings\Store` | veröffentlichte Ebene + Entwurfsebene je Bereich, Revisionen/ETag, Konflikte, Sicherungen |
| `Settings\RestController` | `wir-mittendrin/v1/settings/*` mit If-Match, 409/428, serverseitigen Rechten |
| `Organization\Organization` | Vereinsdaten (Bereich `organization`), IBAN/BIC-Prüfung, Block-Bindings-Quelle `wir-mittendrin/organization` |
| `Render\HiddenSections` | blendet Abschnitte mit `metadata.wir-mittendrin.hidden` serverseitig aus |
| `Editor\UserMode` | Einsteiger-/Expertenmodus (nur Editor-Kontext) |
| `Editor\UsageIndex` | Verwendungsindex für die Vererbungsanzeige |
| `Updates\SignatureVerifier` | Herkunftsprüfung von Updates (Ed25519 + SHA-256), Kompatibilitätssperre |
| `Privacy\Defaults` | keine externen Anfragen durch den Emoji-Lader |
| `Compat\Requirements` | Hinweis bei zu alter WordPress-/PHP-Version |

## Theme

| Baustein | Aufgabe |
|---|---|
| `Design\DesignManager` | Designs aus `styles/*.json`, Wechsel mit Snapshots je Design, Zurücksetzen, Entwurf (Differenzen + Basis-Hash, Konflikterkennung), Vorschau ohne Schreibzugriff |
| `Admin\AdminShell` | Menü „Wir-mittendrin“ mit Übersicht / Inhalte pflegen / Webseite gestalten / Webseite verwalten / Hilfe; Rechte je Bereich serverseitig |
| `Editor\EditorAssets` | lädt die Editor-Erweiterungen (Seitenaufbau, Moduswechsel, Vererbungsanzeige) |

## Datenhaltung (bisher)

| Speicherort | Inhalt |
|---|---|
| Option `wir_mittendrin_settings_{bereich}` | veröffentlichte Einstellungen (`values`, `revision`, `modified`, `modified_by`) |
| Option `wir_mittendrin_draft_{bereich}` | Entwurf: nur geänderte Werte, Basis-Revision, eigene Revision |
| Option `wir_mittendrin_backup_{bereich}` | letzte 10 Stände vor dem Veröffentlichen |
| Option `wir_mittendrin_design_state` | aktives Design, Snapshots je Design, Design-Entwurf |
| Beitrag `wp_global_styles` | Gestaltung des aktiven Designs (Core, mit Revisionen) |
| Benutzer-Meta `wir_mittendrin_mode` | beginner / expert |
| Post-Meta `_wir_mittendrin_usage` | Verwendungsindex je Inhalt |
| Block-Attribut `metadata.wir-mittendrin.hidden` | ausgeblendeter Abschnitt |

## Barrierefreiheits-Werkzeugleiste (Teilphase 7b, ADR-035)

- **Theme** (`inc/Accessibility/`): `Toolbar` (Einstellungen, Ausgabe nur wenn an, Kopf-Skript, Skriptmodul, Textbaustein Datenschutz) und `ToolbarChecks` (Hinweise in der Übersicht). Darstellung über Attribute an `<html>` und Design-Tokens; Kontrastmodi überschreiben die 22 Farb-Slugs.
- **Plugin** (`Modules/LanguageVersions.php`): Zuordnung der Fassungen in Einfacher und Leichter Sprache als Seiten-Meta, Rückverweis, Block „Link zur ausführlichen Fassung“; Schnittstelle zum Theme über den Filter `wir_mittendrin_language_versions`.
- **Verwaltung:** Bildschirm `/gestalten/werkzeugleiste` mit `DevicePreview` (Vorschau in echter Gerätebreite) und `usePageOptions`.

