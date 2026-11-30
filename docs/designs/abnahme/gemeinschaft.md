# Bewertungsbogen Design „Gemeinschaft“ (ADR-023)

| | |
|---|---|
| Demo-Webseite | Nachbarschaftsverein Beispielstadt-Süd e. V. |
| Bilder | Fotos aus dem WordPress-Fotoverzeichnis (CC0) |
| Stand | 29.11.2026, Version 0.9.0 (in Arbeit) |
| Bewertung durch | Auftraggeber (offen) – vorausgefüllt von Claude, **emuliert** |

## Bewertung

Skala: ++ sehr gut · + gut · o ausreichend · – nachbessern. Spalte „Vorschlag“ von Claude nach Sichtprüfung der Ganzseiten-Bilder (emuliert); **„Bewertung“ trägst du ein.**

| Kriterium | Beobachtung (Claude) | Vorschlag | Bewertung | Anmerkung |
|---|---|---|---|---|
| Gesamteindruck / eigene Designwelt | warm und nahbar: Dunkelblau mit Orange, runde Karten und Buttons, viel Weißraum; wirkt wie ein Nachbarschaftsverein | + | | |
| Konsistenz | Kopf, Karten, Buttons und Fußbereich auf allen 19 Seitentypen gleich; Termine und Projekte als gleiche Kartenfamilie | ++ | | |
| Typografie | klare Sans, gute Hierarchie; langer Vereinsname im Kopf zweizeilig | + | | |
| Farben / Kontrast | AA geprüft (Kontrastprüfung, axe); Orange nur für Buttons und Akzente | ++ | | |
| Abstände | großzügig; Abschnitte klar getrennt | + | | |
| Bilder | echte Fotos tragen die Seiten (Galerie, Projekte); Personen als gezeichnete Silhouetten | + | | |
| Mobile (390 px) | einspaltig, Menü-Button, Karten untereinander; keine Überläufe | + | | |
| Kopf- und Fußbereich | Fußbereich dunkelblau mit Bankverbindung; Spenden-Button im Kopf; Hauptmenü bricht in eine zweite Zeile um (Nachtrag 29.11.2026, siehe „Offen“): bei 1440 und 1024 px stehen „Mitmachen“ und „Kontakt“ allein in der zweiten Zeile | o | | |

**Gesamturteil:** ☐ abgenommen ☐ abgenommen mit Auflagen ☐ nachbessern

## In der Abnahme gefunden und behoben

- Galerie auf dem Smartphone: Bildunterschriften standen als grauer Verlaufskasten unter dem Bild (behoben)
- Zitat-Karten zeigten das Blumenfoto als Porträt (behoben: gezeichnete Personen)
- Button „Spenden“ brach im Kopf mitten im Wort um (behoben)

## Offen bzw. zur Entscheidung

- **Hauptmenü zweizeilig** (Nachtrag 29.11.2026, beim Zusammenstellen des Berichts gefunden): Mit 7–8 Menüpunkten, dem Spenden-Button und dem Vereinsnamen passt die Navigation nicht in eine Zeile; einzelne Punkte stehen allein darunter. Bei 1440 px betrifft das Gemeinschaft, Klarheit und Tradition, bei 1024 px Gemeinschaft, Lebensfreude und Klarheit (Tradition zeigt unter 1200 px den Menü-Button). Lösungsvorschläge: Menü-Button schon ab einer größeren Breite, kleinere Abstände zwischen den Menüpunkten oder kürzere Demo-Menüs (Tradition wie die Referenz mit 5 Punkten). Entscheidung mit Freigabe 15 (OE-11). **Gelöst in 0.10.0:** Passt das Menü nicht in eine Zeile, zeigt der Kopf den Menü-Button (Freigabe 16, bestätigt mit Freigabe 17); das Tradition-Menü mit 5 Punkten bleibt Punkt von Freigabe 15.
- „Hello world!“ der frischen WordPress-Installation erscheint in „Aktuelles“ (die Demo lässt fremde Inhalte unangetastet). **Entscheidung (Freigabe 15, 30.11.2026):** Der Demo-Import setzt den unveränderten Beispielbeitrag auf Entwurf und stellt ihn beim Entfernen wieder her (0.10.3).
- Termin-Zeiten hängen vom Importtag ab (im Vergleichsbild abgedeckt)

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
