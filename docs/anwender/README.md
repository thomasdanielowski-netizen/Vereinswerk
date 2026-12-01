# Handbücher für Anwenderinnen und Anwender

Zwei Handbücher für alle, die die Vereinswebseite mit Wir-mittendrin pflegen – auch ohne WordPress-Erfahrung.

| Handbuch | Wofür | Datei |
|---|---|---|
| **Bedienungsanleitung** | Schritt für Schritt: „Wie mache ich …?“ – von der Installation über das Gestalten bis zu Projekten, Terminen und Spenden | [bedienungsanleitung.md](bedienungsanleitung.md) |
| **Funktionshandbuch** | Nachschlagewerk: „Was gibt es, und was bewirkt jede Einstellung?“ – alle Bildschirme, Blöcke, Module und die Werkzeugleiste | [funktionshandbuch.md](funktionshandbuch.md) |

Beide gibt es auch als PDF zum Weitergeben und Ausdrucken (siehe unten).

## Stand und Grenzen

- **Version:** 0.10.3 (Dezember 2026).
- **Bildschirmfotos:** automatisch aufgenommen in einer Testinstallation mit dem erfundenen Beispielverein „Miteinander im Haus Beispielhof e. V.“ (Demo „Tradition“, Fotos unter CC0). Sie enthalten keine Vereins- oder Personendaten. Teststatus: **emuliert** (Chromium); auf echten Geräten kann die Darstellung abweichen.
- **Geprüft:** automatisch (Bilder, Sprungmarken, Bezeichnungen der Oberfläche, siehe unten). **Noch nicht von Menschen geprüft** (T-MAN-DOC-REVIEW, geplant; Vorschlag: Gruppe F der [Testaufgaben für den Verein](../tests/aufgaben-verein.md)).
- **Noch offen (Phase 9):** die Handbücher in der Verwaltung unter „Hilfe“ durchsuchbar machen (A40.02–A40.22).

## Für die Pflege

| Aufgabe | Befehl |
|---|---|
| Testinstallation für die Bilder starten | `tools/handbuch/umgebung.sh` (Port 8894; `… stop` beendet sie) |
| Bildschirmfotos aufnehmen | `node tools/handbuch/screenshots.mjs` (alles), `… B` (ohne Einrichtung), `… c05` (nur Bilder mit „c05“ im Namen) |
| Bilder verkleinern und übernehmen | `python3 tools/handbuch/bilder-optimieren.py` |
| Handbücher prüfen | `node tools/handbuch/check-handbuch.mjs` (läuft auch in `npm run check`) |
| PDFs bauen | `node tools/handbuch/build-pdf.mjs` → `dist/handbuch/` |

**Regeln für Änderungen:**

- Bezeichnungen von Knöpfen und Menüs genau so schreiben, wie sie auf dem Bildschirm stehen (deutsche Übersetzung in `themes/wir-mittendrin/languages/de_DE.po` und `plugins/wir-mittendrin-core/languages/wir-mittendrin-core-de_DE.po`).
- Du-Form, kurze Sätze, Fachwörter erklären.
- Jedes Bild bekommt einen beschreibenden Alternativtext.
- Ändert sich die Oberfläche, Bilder neu aufnehmen und die betroffenen Abschnitte anpassen; jeder Phasenbericht nennt die aktualisierten Kapitel (A40.47).
