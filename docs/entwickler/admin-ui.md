# Bedienbausteine der Verwaltung (`packages/admin-ui`)

Stand Phase 4a (28.11.2026). Entscheidung: ADR-026. Gestaltungsregeln: `docs/ux/richtlinien.md`.

## Einbinden

```js
import { ActionBar, ChoiceTiles, HelpBlock } from '@vereinswerk/admin-ui';
import '@vereinswerk/admin-ui/src/style.scss';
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
  - Nebenergebnis: Bildschirmfotos in `docs/berichte/phase-4a/`
