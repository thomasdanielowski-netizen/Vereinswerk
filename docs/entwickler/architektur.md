# Architektur (Stand Phase 2)

```
themes/vereinswerk/            Theme (Darstellung) – funktioniert ohne Plugin
  theme.json, styles/          Design-Tokens, Style Variations (Designs)
  templates/, parts/, patterns/  Block-Templates, Kopf-/Fußbereich, übersetzbare Textbausteine
  inc/                         PHP: Setup, Assets, Design-Manager, Verwaltungs-Hülle, Editor-Laden
  inc/kernel/                  Kopie des gemeinsamen Kerns (nicht direkt bearbeiten)
  src/admin/, src/editor/      React-Quellen → build/
plugins/vereinswerk-core/      Begleitplugin (Funktion/Inhalte) – funktioniert mit jedem Block-Theme
  src/                         PHP: Plugin, Modul-Registry, Admin-Integration
  src/kernel/                  Kopie des gemeinsamen Kerns
packages/kernel-php/src/       Quelle des gemeinsamen Kerns
```

## Gemeinsamer Kern (`Vereinswerk\Kernel\V1`)

| Baustein | Aufgabe |
|---|---|
| `Kernel` | lädt einmalig die höchste Version, stellt Registry und Store bereit, Action `vereinswerk_kernel_loaded` |
| `Settings\Registry` | einzige Deklaration aller Einstellungen (Schema, Standard, Eigentümer, Modus, Capability, Hilfe) |
| `Settings\Store` | veröffentlichte Ebene + Entwurfsebene je Bereich, Revisionen/ETag, Konflikte, Sicherungen |
| `Settings\RestController` | `vereinswerk/v1/settings/*` mit If-Match, 409/428, serverseitigen Rechten |
| `Organization\Organization` | Vereinsdaten (Bereich `organization`), IBAN/BIC-Prüfung, Block-Bindings-Quelle `vereinswerk/organization` |
| `Render\HiddenSections` | blendet Abschnitte mit `metadata.vereinswerk.hidden` serverseitig aus |
| `Editor\UserMode` | Einsteiger-/Expertenmodus (nur Editor-Kontext) |
| `Editor\UsageIndex` | Verwendungsindex für die Vererbungsanzeige |
| `Updates\SignatureVerifier` | Herkunftsprüfung von Updates (Ed25519 + SHA-256), Kompatibilitätssperre |
| `Privacy\Defaults` | keine externen Anfragen durch den Emoji-Lader |
| `Compat\Requirements` | Hinweis bei zu alter WordPress-/PHP-Version |

## Theme

| Baustein | Aufgabe |
|---|---|
| `Design\DesignManager` | Designs aus `styles/*.json`, Wechsel mit Snapshots je Design, Zurücksetzen, Entwurf (Differenzen + Basis-Hash, Konflikterkennung), Vorschau ohne Schreibzugriff |
| `Admin\AdminShell` | Menü „Vereinswerk“ mit Übersicht / Inhalte pflegen / Webseite gestalten / Webseite verwalten / Hilfe; Rechte je Bereich serverseitig |
| `Editor\EditorAssets` | lädt die Editor-Erweiterungen (Seitenaufbau, Moduswechsel, Vererbungsanzeige) |

## Datenhaltung (bisher)

| Speicherort | Inhalt |
|---|---|
| Option `vereinswerk_settings_{bereich}` | veröffentlichte Einstellungen (`values`, `revision`, `modified`, `modified_by`) |
| Option `vereinswerk_draft_{bereich}` | Entwurf: nur geänderte Werte, Basis-Revision, eigene Revision |
| Option `vereinswerk_backup_{bereich}` | letzte 10 Stände vor dem Veröffentlichen |
| Option `vereinswerk_design_state` | aktives Design, Snapshots je Design, Design-Entwurf |
| Beitrag `wp_global_styles` | Gestaltung des aktiven Designs (Core, mit Revisionen) |
| Benutzer-Meta `vereinswerk_mode` | beginner / expert |
| Post-Meta `_vereinswerk_usage` | Verwendungsindex je Inhalt |
| Block-Attribut `metadata.vereinswerk.hidden` | ausgeblendeter Abschnitt |
