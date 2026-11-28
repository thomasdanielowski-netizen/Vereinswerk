# ADR-030: Produktname „Wir-mittendrin“ statt „Vereinswerk“

| Feld | Wert |
|---|---|
| Status | **entschieden** (28.11.2026, Vorgabe des Auftraggebers); Nr. 4 offen |
| Datum | 28.11.2026 |
| Entscheider | Auftraggeber |
| Betrifft | gesamtes Repository: Theme, Begleitplugin, Kernel, Admin-App, Tests, Werkzeuge, Dokumentation |

## Kontext

- Der Projektauftrag nannte „Vereinswerk“ als **vorläufigen** Projektnamen (A01.02).
- Am 28.11.2026 stellte der Auftraggeber fest, dass der Name nicht frei ist: Es gibt bereits ein WordPress-Plugin mit diesem Namen.
- Neben der Verwechslungsgefahr gibt es ein technisches Risiko: WordPress prüft Updates von Themes und Plugins anhand des Kurznamens gegen wordpress.org. Ein gleichnamiges Paket im Verzeichnis könnte als „Update“ angeboten werden.
- Es gibt noch keine produktive Installation. Die Live-Webseite des Vereins nutzt das Produkt nicht und bleibt unberührt.

## Entscheidung

1. **Neuer Name:** sichtbar **„Wir-mittendrin“** (mit Bindestrich, „m“ klein), das Begleitplugin heißt **„Wir-mittendrin Core“**. Schreibweise bestätigt mit Freigabe 9 („Schreibweise passt“).
2. **Schreibweisen im Code:**

   | Art | alt | neu |
   |---|---|---|
   | Kurzname Theme, Text-Domain, Ordner | `vereinswerk` | `wir-mittendrin` |
   | Kurzname Plugin, Text-Domain, Ordner | `vereinswerk-core` | `wir-mittendrin-core` |
   | PHP-Namensraum | `Vereinswerk\…` | `WirMittendrin\…` |
   | Konstanten | `VEREINSWERK_…` | `WIR_MITTENDRIN_…` |
   | Optionen, Metafelder, Hooks, Rechte | `vereinswerk_…`, `_vereinswerk_…` | `wir_mittendrin_…`, `_wir_mittendrin_…` |
   | REST-Namensraum | `vereinswerk/v1` | `wir-mittendrin/v1` |
   | Muster, Kategorien, Editor-Einstellungen, Block-Metadaten | `vereinswerk/…`, `vereinswerk-…`, `metadata.vereinswerk` | `wir-mittendrin/…`, `wir-mittendrin-…`, `metadata["wir-mittendrin"]` |
   | JavaScript-Startdaten | `window.vereinswerkEditor`, `window.vereinswerkAdmin` | `window.wirMittendrinEditor`, `window.wirMittendrinAdmin` |
   | npm-Pakete | `@vereinswerk/…` | `@wir-mittendrin/…` |

3. **Unverändert bleiben:**
   - die Kürzel `vw-` und `vwa-` in CSS-Klassen und Bezeichnern (hängen nicht am Namen)
   - die Adresse des GitHub-Repositorys (`…/Vereinswerk`), solange es nicht umbenannt wird
   - der Wortlaut des Projektauftrags (Original, mit Nachtrag)
   - historische Angaben, die den alten Namen als Entscheidung festhalten (A01.02, dieses ADR)
4. **Schutz vor fremden Updates – offen, zur Entscheidung:**
   - Der Header `Update URI` würde WordPress daran hindern, für unsere Kurznamen bei wordpress.org nach Updates zu fragen.
   - Theme Check meldet ihn aber als Pflichtfehler („nur für Themes außerhalb des Verzeichnisses“), Plugin Check ebenso. Das widerspricht den Abnahmekriterien von **A03.01** („Theme Check ohne Fehler“) und **A03.28** („Plugin Check ohne Fehler“).
   - Deshalb ist der Header **nicht** gesetzt. Ein erster Versuch in diesem Schritt fiel in der CI am Theme Check durch und wurde zurückgenommen.
   - Bis zur Entscheidung gilt: Die Kurznamen sind derzeit im Verzeichnis frei (Nr. 5), das Risiko besteht nur, wenn dort später jemand denselben Kurznamen anmeldet.
   - Entscheidung mit dem Update-Weg in Phase 9 (ADR-018): entweder Verteilung außerhalb von wordpress.org mit `Update URI` (dann gelten A03.01/A03.28 mit dieser einen Ausnahme), oder Verteilung über das Verzeichnis (dann sichern die eigenen, dort registrierten Kurznamen ab).
5. **Verfügbarkeit (Stand 28.11.2026):**
   - `wir-mittendrin` und `wir-mittendrin-core` sind im Plugin- und im Theme-Verzeichnis von wordpress.org nicht vergeben.
   - Die Suche nach „mittendrin“ liefert dort keine Treffer.
   - Markenrecht und Domain sind **nicht geprüft**; das liegt beim Auftraggeber.
6. **Keine Datenmigration.** Es gibt keine produktiven Installationen. Testinstallationen werden neu aufgesetzt; Einstellungen unter den alten Schlüsseln werden nicht übernommen.
7. **Version 0.4.1:** gleicher Funktionsumfang wie 0.4.0, neuer Name.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Name behalten, nur `Update URI` ergänzen | verworfen: Verwechslung mit dem vorhandenen Plugin bleibt; zudem Konflikt mit A03.01/A03.28 (Nr. 4) |
| Nur sichtbaren Namen ändern, interne Kurznamen behalten | verworfen: Text-Domain, Ordner und Kurznamen sind in WordPress sichtbar (Sprachpakete, Update-Prüfung, Plugin-Liste) |
| Umbenennung später (nach Phase 5) | verworfen: Jede weitere Phase vergrößert den Aufwand; Nutzertest-Runde 1 soll mit dem endgültigen Namen laufen |
| Migration alter Einstellungen | nicht nötig: keine produktiven Installationen |

## Konsequenzen

**Positiv**
- Kein Namenskonflikt mit dem vorhandenen Plugin; die neuen Kurznamen sind im Verzeichnis frei.
- Nutzertest-Runde 1 und Phase 5 laufen mit dem endgültigen Namen.

**Negativ / Risiken**
- Der Produktname gleicht dem Namen des ersten Anwendungsfalls „Wir mittendrin e. V.“. In der Dokumentation heißt das Produkt **„Wir-mittendrin“** (mit Bindestrich), der Verein **„Wir mittendrin e. V.“**.
- Für andere Vereine trägt das Produkt den Namen eines bestimmten Vereins. Wenn es später breiter angeboten werden soll, ist das bei der Marke zu bedenken.
- Testinstallationen mit 0.4.0 müssen entfernt und mit 0.4.1 neu aufgesetzt werden.
- Die visuelle Baseline der Verwaltung wird neu erzeugt (Name in Menü und Kopfzeile).

## Validierung

- Keine Fundstelle von `vereinswerk` mehr im Code, außer der Repository-Adresse und den historischen Angaben in Nr. 3.
- PHPUnit, Vitest, PHPCS, PHPStan, Lint lokal
- E2E in Chromium, Firefox und WebKit
- Paketbau mit Theme Check und Plugin Check
- visuelle Prüfung gegen die neue Baseline in der CI

## Verweise

- A01.02, Projektauftrag (Nachtrag)
- ADR-018 (Updates), Entwicklungsplan Abschnitt „Updates“
