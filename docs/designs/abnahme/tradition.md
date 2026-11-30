# Bewertungsbogen Design „Tradition“ (ADR-023)

| | |
|---|---|
| Demo-Webseite | Miteinander im Haus Beispielhof e. V. (Seitenstruktur wie wir-mittendrin.de, eigene Texte) |
| Bilder | gestaltete Platzhalter (A37.17) – die Fotos gehören dem Verein |
| Stand | 29.11.2026, Version 0.9.0 (in Arbeit) |
| Bewertung durch | Auftraggeber (offen) – vorausgefüllt von Claude, **emuliert** |

## Bewertung

Skala: ++ sehr gut · + gut · o ausreichend · – nachbessern. Spalte „Vorschlag“ von Claude nach Sichtprüfung der Ganzseiten-Bilder (emuliert); **„Bewertung“ trägst du ein.**

| Kriterium | Beobachtung (Claude) | Vorschlag | Bewertung | Anmerkung |
|---|---|---|---|---|
| Gesamteindruck / eigene Designwelt | deutlich die Welt der Referenz: Orange, Wellen, Open Sans 20 px, Kontur-Button im Kopf, Zahlen-Band in Dunkelblau | + | | |
| Konsistenz | Banner, Wellen und Boxen durchgängig; Abweichungsliste in `docs/designs/tradition.md` §13a | + | | |
| Typografie | nah an der Referenz (52/48/44 px ab 768 px); Silbentrennung trennt „au-ßen“ in der H1 auf dem Smartphone | + | | |
| Farben / Kontrast | Standard AA; Orange auf Bildern in `accent-strong` (A16/A18); Option „Originalfarbe“ bewusst unter AA | ++ | | |
| Abstände | großzügig wie die Referenz | + | | |
| Bilder | nur Platzhalter – Bildwirkung erst mit Vereinsfotos beurteilbar | o | | |
| Mobile (390 px) | Menü-Button, einspaltig, Fußbereich mit großem Logo | + | | |
| Kopf- und Fußbereich | Kopf transparent über dem Banner, kompakt unter 1200 px; Fußbereich `#B9520A` mit Welle (A3); Hauptmenü bricht in eine zweite Zeile um (Nachtrag 29.11.2026, siehe „Offen“): bei 1440 px steht „Kontakt“ allein darunter (8 Menüpunkte statt 5 wie in der Referenz; unter 1200 px Menü-Button) | o | | |

**Gesamturteil:** ☐ abgenommen ☐ abgenommen mit Auflagen ☐ nachbessern

## In der Abnahme gefunden und behoben

- Kontur-Buttons auf grauen Boxen unter 4,5 : 1 (axe, behoben: `accent-strong`)
- Platzhalter-Etikett im Startbanner halb hinter der Welle (behoben: rechts in halber Höhe; Platzhalter jetzt reproduzierbar mit `placeholders.py tradition tradition --clubs`)
- Alle Korrekturen aus dem Referenzvergleich (§13a): Bannerhöhen, Menü-Button unter 1200 px, Buttons, Überschriften

## Offen bzw. zur Entscheidung

- **Hauptmenü zweizeilig** (Nachtrag 29.11.2026, beim Zusammenstellen des Berichts gefunden): Mit 7–8 Menüpunkten, dem Spenden-Button und dem Vereinsnamen passt die Navigation nicht in eine Zeile; einzelne Punkte stehen allein darunter. Bei 1440 px betrifft das Gemeinschaft, Klarheit und Tradition, bei 1024 px Gemeinschaft, Lebensfreude und Klarheit (Tradition zeigt unter 1200 px den Menü-Button). Lösungsvorschläge: Menü-Button schon ab einer größeren Breite, kleinere Abstände zwischen den Menüpunkten oder kürzere Demo-Menüs (Tradition wie die Referenz mit 5 Punkten). Entscheidung mit Freigabe 15 (OE-11). **Gelöst in 0.10.0:** Passt das Menü nicht in eine Zeile, zeigt der Kopf den Menü-Button (Freigabe 16, bestätigt mit Freigabe 17); das Tradition-Menü mit 5 Punkten bleibt Punkt von Freigabe 15. **Entscheidung (Freigabe 15, 30.11.2026):** Tradition-Demo mit 5 Menüpunkten wie die Referenz (0.10.3).
- Silbentrennung „au-ßen“ in der H1 (390 px). **Entscheidung (Freigabe 15, 30.11.2026):** Überschriften trennen nur lange Wörter (0.10.3).
- Vorschläge A17–A19 zur Entscheidung (tradition.md §11). **Entscheidung (Freigabe 15, 30.11.2026):** alle drei beibehalten.

## Automatische Prüfung (emuliert, Chromium, 29.11.2026)

`tests/visual/demo-sites.visual.js`, lokaler Lauf auf einer frischen Installation (WordPress 7.1.5, SQLite):

| Prüfung | Ergebnis |
|---|---|
| 19 Seitentypen × 4 Breiten (1440/1024/768/390 px): Status, kein Überlauf, keine fremden Hosts, keine kaputten Bilder | bestanden (76 Aufnahmen) |
| axe (WCAG 2.2 AA, schwere Verstöße), genau eine H1, keine übersprungenen Ebenen – bei 1440 und 390 px | bestanden |
| Startseite ist die statische Demo-Startseite | bestanden |
| Entfernen: nichts bleibt stehen, keine Demo-Inhalte übrig | bestanden |
| Pixelvergleich erster Bildschirm | Baseline entsteht in der CI (`[visual-baseline]`), lokal nicht maßgeblich |

Ganzseiten-Bilder: CI-Artefakt „demo-ganzseiten“ bzw. lokal `test-results/visual/demo/{set}-{seite}-{breite}.jpg`.
