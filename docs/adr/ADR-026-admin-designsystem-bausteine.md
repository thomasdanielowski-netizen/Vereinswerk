# ADR-026: Admin-Designsystem und Bedienbausteine

| Feld | Wert |
|---|---|
| Status | **entschieden** (vorgeschlagen in Phase 4a; mit der Freigabe der UX-Entwürfe am 28.11.2026 bestätigt, Freigabe 6) |
| Datum | 28.11.2026 |
| Entscheider | Auftraggeber (Freigabe der Entwürfe) / Projektteam |
| Betrifft | `packages/admin-ui/`, Theme-Verwaltung (`themes/wir-mittendrin/src/admin/`, Phase 4b), Plugin-Bereiche |

## Kontext

- Plan §10 und §10.1, Ergänzung 5:
  - einheitliche Aktionslogik als Komponente
  - Bedienelemente: Farbfeld mit Kontrastampel, Auswahlkacheln, Ein/Aus mit Klartext, Zurücksetzen, „Erweitert“, Hilfeblock
- Q4: eigenständige Premium-Anwendung auf Basis von `@wordpress/components`.
- Q5: konsequent einfache Bedienung im Einsteigermodus.
- Phase 4a: klickbare Entwürfe vor der Umsetzung.

## Entscheidung

1. **Eigenes Paket `@wir-mittendrin/admin-ui`** (npm-Workspace `packages/admin-ui`). Theme-Verwaltung, Editor-Panels und Plugin-Bereiche nutzen dieselben Bausteine:
   - `ActionBar`, `DraftBanner`, `ColorField`/`ContrastLight`, `ChoiceTiles`, `SegmentedControl`, `ToggleText`
   - `ResetToDefault`, `Advanced`, `WhereVisible`, `InheritanceBadge`, `HelpBlock` (fünf Fragen aus A39), `EmptyState`, `ConfirmDialog`, `PageHeader`, `Notices`
   - Logik ohne React (`logic.js`): Kontrastbewertung über `packages/contrast`, Suche mit Synonymen, Entwurfstexte; per Vitest getestet.
2. **Admin-Tokens als CSS-Variablen** (`--vwa-*`, `src/tokens.scss`):
   - Grundlage sind Systemschrift und Admin-Farbschema (`--wp-admin-theme-color`).
   - Regeln: Abstände im 4er-Raster, Radien 6/10/16 px, Bewegung 160 ms (0 bei weniger Bewegung).
   - Details: `docs/ux/richtlinien.md`.
3. **Nur stabile Komponenten aus `@wordpress/components`.** Experimentelle (`__experimental*`) sind ausgeschlossen (ESLint). Wo nur experimentelle Lösungen existieren, gibt es schlanke eigene Bausteine:
   - `SegmentedControl` statt `ToggleGroupControl`
   - `ChoiceTiles` als Radiogruppe mit echten Eingabefeldern
4. **Eigener Meldungsbaustein `Notices` statt `SnackbarList`.**
   - **Befund (axe, Phase 4a):** Die Snackbar aus `@wordpress/components` 45 ist ohne `explicitDismiss` als Ganzes eine Schaltfläche mit dem Namen „Dismiss this notice“. Mit `explicitDismiss` hat das Schließen-Element ein Label, das nicht zum sichtbaren „×“ passt. Beides verstößt gegen `label-content-name-mismatch`.
   - **Verhalten von `Notices`:** Ankündigung über eine `aria-live`-Region. Meldungen mit Aktion bleiben stehen, bis sie geschlossen werden (WCAG 2.2.1).
   - **Vorgesehen:** Meldung an das Gutenberg-Projekt (offen).
5. **Klickbarer Entwurf** in `prototypes/admin/` mit Beispieldaten:
   - statischer Build mit gebündelten WordPress-Paketen (`WP_NO_EXTERNALS`) nach `docs/ux/entwurf/`
   - Prüfung in `tests/ux/`, CI-Job „UX-Entwürfe“
   - In Phase 4b ersetzen echte Daten (REST, Registry) die Beispieldaten; die Bausteine bleiben.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Freie HTML/CSS-Entwürfe | verworfen (Auftraggeber 28.11.2026): weniger nah an der Umsetzung, in 4b neu zu bauen |
| Eigenes UI-Framework | verworfen (ADR-001, ADR-020): Barrierefreiheit und Updates von Core gingen verloren |
| `@wordpress/admin-ui` (Core-Paket) | geprüft: liefert Seitengerüste für Core-Bildschirme, keine der benötigten Bedienbausteine; kann in 4b für das Seitengerüst ergänzend genutzt werden |

## Konsequenzen

**Positiv**
- Einheitliche Bedienung überall; Bausteine sind einzeln testbar.
- Entwürfe und Produkt teilen den Code.

**Negativ / Risiken**
- **Eigene Bausteine wie `Notices` und `SegmentedControl`:** Wir pflegen sie selbst. Wird die Core-Variante stabil und barrierefrei, wechseln wir.
- **Gebündelte Entwürfe sind groß** (ca. 1,1 MB JavaScript). Für das Produkt gilt das nicht, dort laden die WordPress-Pakete aus dem Core.

## Offene Punkte und Validierung

- Freigabe der Entwürfe durch den Auftraggeber (Phase 4a).
- Visuelle Regression der echten Verwaltung, Rechte serverseitig: Phase 4b.
- Nutzertest-Runde 1 (Phase 4b) mit den Bausteinen.

## Verweise

- Plan §10, §10.1, §22 (4a/4b), Q4, Q5; Projektauftrag Abschnitte 5, 6, 39; Ergänzungen E2, E5
- ADR-001, ADR-013, ADR-019, ADR-020, ADR-025
- `docs/ux/`
