# ADR-023: Designabnahme an vollständigen Webseiten

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Design-System (4 Designs), Demo-Sets, visuelle Regression, Abnahmeprozess |

## Kontext

- PA 4 (vier vollständig ausgearbeitete Design-Presets), PA 43 (Teststrategie), PA 46 (Abnahmekriterien).
- E9: Ein Designwechsel soll die vorgesehene Designwelt tatsächlich umsetzen.
- **Q6 (Freigabe 2):** Sämtliche vier Designs sollen nach Fertigstellung anhand vollständiger gerenderter Webseiten und nicht lediglich anhand einzelner Komponenten bewertet werden.

## Entscheidung (Vorschlag)

- Die Abnahme jedes Designs erfolgt an einer **vollständig gerenderten Demowebsite**.
- Seitentypen: Start, Über uns, Projekte-Übersicht und -Detail, Aktuelles und Beitrag, Termine und Termin, Team, Partner, Spenden, Mitgliedschaft, Kontakt, Galerie, FAQ, Downloads, Suche, 404.
- Breakpoints 1440 / 1024 / 768 / 390 px als **Ganzseiten-Screenshots** und als **begehbare Instanz**.
- Bewertungsbogen: Gesamteindruck, Konsistenz, Typografie, Farben, Abstände, Bilder, Mobile.
- Einzelkomponenten-Tests ergänzen das nur.
- Für Design 4 zusätzlich: Seite-für-Seite-Vergleich mit der Referenz (Screenshot-Paare plus Overlay) mit dokumentierten, begründeten Abweichungen (Plan 8.4, 23).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Abnahme nur an Einzelkomponenten bzw. Pattern-Screenshots | verworfen (Q6): Gesamteindruck und Konsistenz sind so nicht beurteilbar |

## Konsequenzen

**Positiv**
- Bewertung entspricht dem, was Besucher tatsächlich sehen; Designwelt (E9) wird prüfbar.

**Negativ / Risiken**
- Setzt vollständige Demo-Sets pro Design voraus (Abhängigkeit von Phase 7 und ADR-011).
- Hoher Screenshot- und Prüfaufwand (Seitentypen × 4 Designs × 4 Breakpoints).
- Die Bewertung durch Menschen ist subjektiv; der Bewertungsbogen und die Teststatus-Regeln (Plan 20) sorgen für Nachvollziehbarkeit. Emulierte Viewports heißen ausdrücklich „emuliert“.

## Offene Punkte und Validierung

- Phase 3: Baseline (visuelle Baseline 4 Designs × 4 Breiten 1440/1024/768/390 px; Abgleich mit Q6 am 27.11.2026 im Plan vereinheitlicht).
- Phase 7/8: Abnahme `T-VIS-SITE-*`, `T-MAN-DESIGN-REVIEW`.
- Ablage der Bewertungsbögen: im Plan nicht festgelegt (Vorschlag `docs/tests/`, offen).

## Verweise

- Plan Abschnitte 8.3, 8.4, 20, 22 (Phase 3, 7, 8), 23, 28 (Q6)
- Projektauftrag Abschnitte 4, 43, 46; Ergänzung E9; Qualitätspunkt Q6
- Verwandt: ADR-005, ADR-011
