# ADR-023: Designabnahme an vollständigen Webseiten

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 14, 29.11.2026; Bewertungsbogen von Claude vorausgefüllt, Bewertung durch den Auftraggeber); **umgesetzt** in Phase 7 (Abschnitt „Umsetzung“); Bewertung ausstehend |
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

## Anwendung in Phase 3 (28.11.2026)

- **Demo-Seite:** `tests/fixtures/review-site/` mit 6 Seitentypen: Start, Inhaltsseite, Beitragsübersicht, Beitrag, Suche, 404. Weitere Seitentypen folgen mit den Modulen (Phase 5–7).
  - Seed: `npm run seed:review` (idempotent).
  - Bilder: eigene, sichtbar gekennzeichnete Platzhalter (CC0, `tools/fixtures/make-placeholders.py`).
- **Automatisch (`tests/visual/`, CI-Job `visual`):**
  - Umfang: 4 Designs + Tradition „Originalfarbe“ × 6 Seiten × 4 Breiten = 120 Aufnahmen.
  - Je Aufnahme geprüft: kein horizontaler Überlauf, keine externen Anfragen, axe ohne schwere Verstöße (bei 1440 und 390 px).
  - Pixelvergleich mit Toleranz 1 %.
- **Abweichung vom Plan – Baseline nur für den ersten Bildschirm:**
  - Ganzseiten-PNGs aller Aufnahmen hätten rund 80 MB im Repository belegt.
  - Der Pixelvergleich nutzt deshalb den ersten Bildschirm je Seite (Baseline 15 MB in `tests/visual/__snapshots__/`).
  - Die Ganzseiten-Aufnahmen (JPEG) entstehen bei jedem Lauf und liegen als CI-Artefakt `designs-ganzseiten` vor.
  - Eine Auswahl liegt im Phasenbericht (`docs/berichte/phase-3/`).
  - Weichen lokale und CI-Darstellung ab, gilt die in der CI erzeugte Baseline.
- **Ablage der Bewertungsbögen:** im jeweiligen Phasenbericht (offener Punkt damit entschieden).
- **Tradition:** Vergleich des ersten Bildschirms mit der Referenz bei 1440 und 390 px (`docs/berichte/phase-3/tradition-vergleich-*.jpg`). Ganzseiten-Vergleiche sind erst mit dem Demo-Set „Tradition“ sinnvoll, das die Inhalte der Referenz nachbildet (Phase 5/7).

## Umsetzung (Phase 7, 29.11.2026)

- **Demo-Webseiten:** vier vollständige Sets (`plugins/wir-mittendrin-core/demo/`), je Design eines; importierbar und rückstandsfrei entfernbar (ADR-021).
- **Automatisch:** `tests/visual/demo-sites.visual.js` mit eigener Konfiguration `demo.config.js` und CI-Job „Demo-Webseiten“ auf frischer Installation.
  - 19 Seitentypen × 1440/1024/768/390 px: Status, Überlauf, fremde Hosts, kaputte Bilder, statische Startseite.
  - Bei 1440 und 390 px zusätzlich: axe, eine H1, keine übersprungenen Ebenen, Pixelvergleich des ersten Bildschirms (Datumsangaben abgedeckt).
  - Danach Entfernen und Prüfung auf Reste.
  - Ganzseiten-Bilder als Artefakt „demo-ganzseiten“; Baseline aus CI-Lauf 46273668244, Prüflauf 46277270037 grün.
- **Bewertungsbögen:** `docs/designs/abnahme/{design}.md`, vorausgefüllt (emuliert). Die Bewertung durch den Auftraggeber steht aus (Freigabe 15).
- **Design 4:** Seite-für-Seite-Vergleich mit Messwerten und Bildpaaren (`tools/migration/wir-mittendrin/compare.mjs`, `docs/designs/tradition.md` §13a); 354 → 32 Abweichungen, alle erklärt.
- **Erfahrung:** Die Sichtprüfung der Ganzseiten-Bilder fand Fehler, die die automatischen Prüfungen nicht melden. Beispiele: Bildunterschriften auf Farbverläufen (axe kann den Kontrast dort nicht bewerten) und unpassende Vorlagentexte. Sie bleibt deshalb Teil jeder Abnahme.

## Verweise

- Plan Abschnitte 8.3, 8.4, 20, 22 (Phase 3, 7, 8), 23, 28 (Q6)
- Projektauftrag Abschnitte 4, 43, 46; Ergänzung E9; Qualitätspunkt Q6
- Verwandt: ADR-005, ADR-011
