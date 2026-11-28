# Bedienbausteine der Verwaltung (`packages/admin-ui`)

Stand Phase 4a (28.11.2026). Entscheidung: ADR-026. Gestaltungsregeln: `docs/ux/richtlinien.md`.

## Einbinden

```js
import { ActionBar, ChoiceTiles, HelpBlock } from '@wir-mittendrin/admin-ui';
import '@wir-mittendrin/admin-ui/src/style.scss';
```

- **Paket:** npm-Workspace, Build über `@wordpress/scripts` des jeweiligen Pakets.
- **Container:** Die App muss die Klasse `vwa-app` (oder `vwa-scope`) tragen, damit die Tokens (`--vwa-*`) gelten.

## Bausteine

| Baustein | Wofür | Wichtigste Eigenschaften |
|---|---|---|
| `ActionBar` | einheitliche Aktionen | `onPublish`, `onSaveDraft`, `onPreview`, `onDiscard`, `destructive: {label, onClick}`, `hasChanges` |
| `DraftBanner` | Statusband „unveröffentlichter Entwurf“ | `count`, `onPreview`, `onPublish`, `onDiscard` |
| `ColorField`, `ContrastLight` | Farbe mit Kontrastampel (Text + Symbol) | `value`, `onChange`, `colors`, `contrastWith`, `contrastLabel`, `large` |
| `ChoiceTiles` | Auswahl über Bildkacheln (Radiogruppe) | `options: [{value, label, description, image \| preview, badge}]`, `columns`, `size` |
| `SegmentedControl` | wenige gleichrangige Optionen | `options`, `value`, `onChange`, `label` |
| `ToggleText` | Ein/Aus mit Klartext | `checked`, `on`, `off`, `help` |
| `ResetToDefault` | „Standard wiederherstellen“ | `isDefault`, `defaultLabel`, `onReset` |
| `Advanced` | zugeklappte Experteneinstellungen | `label`, `initialOpen` |
| `WhereVisible` | Wirkungsort | `where`, `onShow` |
| `InheritanceBadge` | Global/Individuell | `isGlobal`, `onUseGlobal` |
| `HelpBlock` | fünf Hilfefragen (A39) | `what`, `effect`, `recommended`, `where`, `undo` |
| `EmptyState` | leerer Zustand | `illustration`, `title`, `action` |
| `ConfirmDialog` | Sicherheitsabfrage | `title`, `confirmLabel`, `isDestructive`, `onConfirm`, `onCancel` |
| `Notices` | Rückmeldungen nach Aktionen (statt Snackbar) | `notices: [{id, content, actions}]`, `onRemove` |
| `PageHeader` | Seitenkopf | `eyebrow`, `title`, `description`, `actions` |

**Logik ohne React** (`src/logic.js`, Tests in `tests/js/admin-ui.test.js`):
- `contrastRating( vorne, hinten, groß )`
- `searchSettings( index, suchtext )`
- `draftLabel( anzahl )`

## Klickbarer Entwurf

- **Quellen:**
  - Code: `prototypes/admin/src/`
  - Bilder: `prototypes/admin/public/img/`, erzeugt mit `tools/ux/prepare-images.py`
  - Schriften: `prototypes/admin/fonts/`
- **Bauen:** `npm run build:ux` erzeugt `docs/ux/entwurf/`. Die WordPress-Pakete werden mitgebündelt (`WP_NO_EXTERNALS=1`).
- **Ansehen:** `npm run start:ux`, dann http://localhost:8890
- **Prüfen:** `npm run test:ux`
  - Umfang: 14 Bildschirme × 2 Modi × 4 Breiten, je mit axe, Überlauf und Konsolenfehlern, dazu 7 Tastaturabläufe
  - Nebenergebnis: Bildschirmfotos in `test-results/ux-shots/`; die freigegebene Referenz in `docs/berichte/phase-4a/` wird nur mit `UX_SHOTS=1` neu geschrieben

## Verwaltungs-App (Phase 4b-1, ADR-027)

**Ort:** `themes/wir-mittendrin/src/admin/` (Bundle `build/admin.js`, `build/admin.css`); Server: `themes/wir-mittendrin/inc/Admin/`.

| Datei | Aufgabe |
|---|---|
| `index.js`, `app.js` | Einstieg, Hülle (Kopfzeile, Navigation, Routen, „Alles veröffentlichen“, Warnung beim Verlassen) |
| `context.js` | Startdaten (`window.wirMittendrinAdmin`), Modus, Meldungen, Entwurfszähler, ungespeicherte Änderungen |
| `api.js`, `router.js` | REST-Hilfen (`wir-mittendrin/v1`, ETag), Hash-Routen und Zuordnung Route → Aufgabe |
| `hooks/use-section.js` | Registry-Bereich mit Entwurf, Autospeichern (2 s), Veröffentlichen, Verwerfen, Zurücksetzen, Konflikt |
| `hooks/use-designs.js` | Designs, Wechsel mit Rückgängig, Zurücksetzen, Gestaltungs-Entwurf |
| `components/` | Hinweisbereich, Suche, Konflikt, weiche Sperre, Mediathek, Aktionen einer Einstellungsseite, Registry-Felder |
| `screens/` | Bildschirme (Übersicht, Einstiege, Designs, Farben und Schriften, Kopf-/Fußbereich, Navigation, Boxen, Vereinsdaten, Module, Einstellungen, Werkzeuge, Hilfe) |
| `navigation-model.js` | Menü-Editor: `wp_navigation`-Inhalt ↔ Liste (Vitest `tests/js/navigation-model.test.js`) |

**Neuen Bildschirm ergänzen:**
1. Komponente in `screens/` anlegen (Aufbau: `PageHeader`, `HelpBlock` mit fünf Fragen, Karten, `SectionActions`).
2. Route in `app.js` (`SCREENS`) und Navigation in `screens/index-entries.js` (`NAV`, Suchindex mit übersetzbaren Synonymen).
3. Recht: Die Route erbt die Aufgabe aus `router.js` (`areaOf`); REST-Routen prüfen serverseitig `Capabilities::can()`.
4. Texte englisch mit `__()`, Übersetzung in `tools/i18n/translations_de_admin.py`, dann `npm run i18n`.
5. Tests: E2E in `tests/e2e/specs/admin*.spec.js`, Route in die axe-Liste von `a11y.spec.js` und in `tests/visual/admin.visual.js`.

**Lokal:** `npm run build`, `npm run env:start`, dann http://localhost:8889/wp-admin/admin.php?page=wir-mittendrin (admin / password).
