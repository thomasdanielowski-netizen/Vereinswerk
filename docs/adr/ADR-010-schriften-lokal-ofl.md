# ADR-010: Schriften lokal eingebunden, OFL-lizenziert, kuratierte Paare

| Feld | Wert |
|---|---|
| Status | **entschieden** (Phase 3, 28.11.2026; Nunito Sans statt Source Sans 3) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme (`assets/fonts/`, Style Variations, Font Library) |

## Kontext

- PA 17 (Farben, Typografie, globale Gestaltung), PA 30 (Datenschutz, externe Dienste), PA 32 (Performance), PA 45 (Dokumentation der Lizenzen).
- E10: Lizenzen aller Schriften dokumentieren.
- Datenschutz: standardmäßig keine externen Anfragen, keine Google Fonts (Plan 14).

## Entscheidung (Vorschlag)

- Schriften werden **lokal** ausgeliefert (`themes/wir-mittendrin/assets/fonts/{familie}/` mit woff2 + LICENSE), Lizenz **OFL**.
- Paare je Design (Plan 8.3):
  - Design 1 Gemeinschaft: Figtree (Überschriften) + **Nunito Sans** (Text; ersetzt Source Sans 3, siehe „Entscheidung Phase 3“)
  - Design 2 Lebensfreude: Fraunces (Überschriften) + Inter (Text)
  - Design 3 Klarheit: Atkinson Hyperlegible Next (Überschriften und Text)
  - Design 4 Tradition: **Open Sans** (Phase 1b: die Referenzseite nutzt Open Sans, lokal eingebunden). Open Sans ist selbst OFL-1.1; sie wird aus der offiziellen Quelle (`google/fonts`/`googlefonts/opensans`) neu eingebunden, nicht von der Referenzseite übernommen (`docs/designs/tradition.md`).
- Performance-Budget: maximal 2 Familien und 4 Dateien geladen, `woff2`, Unicode-Subset Latin + Latin-Ext, `font-display: swap`, Preload der Hauptschrift (Plan 16).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Laden über Google Fonts (CDN) | verworfen: externe Anfragen, widerspricht Plan 14 (Soll: 0 fremde Hosts) |
| Originalschrift der Referenzseite ohne Lizenznachweis | verworfen: Rechtsrisiko (Plan 8.3, 8.4) |

## Konsequenzen

**Positiv**
- Keine externen Requests, DSGVO-freundlich; OFL ist mit der Bündelung in GPL-Software vereinbar (Lizenzkompatibilität im Register zu dokumentieren).
- Planbare Ladezeiten durch Subsetting und Dateibudget.

**Negativ / Risiken**
- Subsetting kann nach OFL als „Modified Version“ gelten. **Source Sans 3** führt laut OFL.txt den **Reserved Font Name „Source“**; ob ein Subset unter dem Originalnamen ausgeliefert werden darf, ist zu prüfen (offen, siehe Lizenzregister).
- Variable Fonts vs. Einzelschnitte beeinflussen das Budget „4 Dateien“ (offen, Phase 3).
- Für Design 4 hängt die Schriftwahl von der Analyse in Phase 1b und von Lizenznachweisen des Vereins ab.

## Offene Punkte und Validierung

- Lizenzangabe der sechs Familien (inkl. Open Sans) in `google/fonts` (METADATA.pb `license: "OFL"`, OFL.txt „SIL Open Font License, Version 1.1“) am 27.11.2026 geprüft; Bezugsquelle und Version der tatsächlich gebündelten Dateien sind in Phase 3 festzulegen.
- Phase 1b: Font-Library-Verfügbarkeit verifizieren (ADR-002).
- Phase 3 Abnahme: keine externen Requests; Lizenzregister für Schriften vollständig.
- Source Sans 3 hat den Reserved Font Name „Source“: Ein Subset gilt nach OFL als „Modified Version“ und dürfte den Namen dann womöglich nicht tragen. In Phase 3 ist zu entscheiden: Originaldateien ohne Subsetting ausliefern, das Subset umbenennen oder eine Alternative ohne RFN wählen.

## Entscheidung Phase 3 (28.11.2026)

- **Source Sans 3 wird ersetzt durch Nunito Sans.**
  - Source Sans 3 führt den Reserved Font Name „Source“; ein verkleinertes Subset ist eine „Modified Version“ und dürfte den Namen nicht tragen. Die Originaldateien ohne Subset hätten das Budget gesprengt.
  - Nunito Sans (OFL-1.1, **ohne** reservierten Namen, geprüft in `OFL.txt`) ist freundlich, sehr gut lesbar und passt zu Figtree.
  - Auch die übrigen Familien haben keinen reservierten Namen (geprüft am 28.11.2026).
- **Bezugsquelle:** `github.com/google/fonts`, fester Commit `5026800714d07231937d92eb4cceabf06e05d74e` (`tools/fonts/fonts.json`).
- **Werkzeug:** `tools/fonts/build-fonts.py` (fonttools 4.60.1 + brotli 1.1.0, nur Entwicklungswerkzeug):
  - Achsen außer `wght` werden auf feste Werte instanziert (z. B. Fraunces opsz 72, SOFT 50, WONK 0).
  - Teilmenge Latin + Latin-Ext, WOFF2 ohne Hinting.
  - `OFL.txt` wird je Familie mitkopiert.
  - Ergebnis: 10 Dateien, zusammen 544 kB, davon pro Design höchstens 3 Dateien.
- **Einbindung:**
  - über `fontFace` in `designs/<slug>/theme.json`, `font-display: swap`;
  - `<link rel="preload">` für höchstens 2 Dateien (Text- und Überschriftenschrift, normal) des wirksamen Designs.
- **Budget:** Pro Seite werden höchstens 2 Familien und höchstens 3 Dateien geladen (normal + kursiv der Textschrift, Überschriftenschrift). Das Budget „4 Dateien“ ist eingehalten.

## Verweise

- Plan Abschnitte 5, 8.3, 8.4, 14, 16, 22 (Phase 3)
- Projektauftrag Abschnitte 17, 30, 32, 45; Ergänzung E10
- `docs/projekt/lizenzen.md`
- Verwandt: ADR-012

## Nachtrag 01.12.2026 (Freigabe 21, Teil): zwei Teilmengen je Schnitt

- Jeder Schnitt liegt als **Latin** (`<familie>-<stil>.woff2`) und **Latin-Ext** (`<familie>-<stil>-ext.woff2`) vor; Bereiche in `tools/fonts/fonts.json` (`subsets`).
- Die Designs binden beide mit `unicodeRange` ein. Vorgeladen wird nur Latin; Latin-Ext lädt der Browser nur, wenn eine Seite solche Zeichen enthält (polnische, tschechische oder türkische Namen). Abdeckung und Aussehen bleiben gleich.
- Anlass: LCP mobil (Lighthouse, Phase 8). Lebensfreude lädt anfangs 81 statt 135 kB Schrift.
- Gespeicherte Schriftpaare aus älteren Versionen (ohne `unicodeRange`) ergänzt `Design/FontSubsets` beim Ausliefern um die Latin-Ext-Datei. Die gespeicherten Daten bleiben unverändert.
- „Höchstens 4 Dateien“ bezieht sich weiter auf die tatsächlich geladenen Dateien; bei deutschem Text sind das nur die Latin-Dateien.
- Tests: `FontSubsetsTest` (PHPUnit), `schriften-teilmengen.spec.js` (Chromium, Firefox, WebKit).
