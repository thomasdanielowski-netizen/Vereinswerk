# Bewertungsbogen Design „Lebensfreude“ (ADR-023)

| | |
|---|---|
| Demo-Webseite | Kinderkultur Beispielstadt e. V. |
| Bilder | Fotos aus dem WordPress-Fotoverzeichnis (CC0) |
| Stand | 29.11.2026, Version 0.9.0 (in Arbeit) |
| Bewertung durch | Auftraggeber (offen) – vorausgefüllt von Claude, **emuliert** |

## Bewertung

Skala: ++ sehr gut · + gut · o ausreichend · – nachbessern. Spalte „Vorschlag“ von Claude nach Sichtprüfung der Ganzseiten-Bilder (emuliert); **„Bewertung“ trägst du ein.**

| Kriterium | Beobachtung (Claude) | Vorschlag | Bewertung | Anmerkung |
|---|---|---|---|---|
| Gesamteindruck / eigene Designwelt | bildstark und lebendig: Serifen-Überschriften, Koralle, dunkler Kopf- und Fußbereich; klar anders als Gemeinschaft | + | | |
| Konsistenz | einheitlich; Startseiten-Banner mit Bühnenfoto setzt den Ton | + | | |
| Typografie | Serifen geben Charakter, Fließtext gut lesbar | ++ | | |
| Farben / Kontrast | AA geprüft; Koralle auf Weiß nur für Buttons in fetter Schrift | ++ | | |
| Abstände | luftig; Galerie dicht und abwechslungsreich | + | | |
| Bilder | Instrumente, Masken, Stifte, Marionette – ohne Gesichter, passend zum Thema | + | | |
| Mobile (390 px) | gut; Hochformatbilder werden lang | + | | |
| Kopf- und Fußbereich | dunkle Leiste mit Koralle-Button, Fußbereich dunkel; Hauptmenü passt bei 1440 px in eine Zeile, bricht aber bei 1024 px um („Mitmachen“, „Kontakt“ in der zweiten Zeile; Nachtrag 29.11.2026, siehe „Offen“) | o | | |

**Gesamturteil:** ☐ abgenommen ☐ abgenommen mit Auflagen ☐ nachbessern

## In der Abnahme gefunden und behoben

- Vorlagen-Zitate („Donnerstags koche ich …“) und „Arbeit im Viertel“ passten nicht zur Kinderkultur (behoben: eigene Texte)
- „Bild des Monats“ mit Gartentext (behoben)
- Marionette als Porträt in den Zitat-Karten (behoben)

## Offen bzw. zur Entscheidung

- **Hauptmenü zweizeilig** (Nachtrag 29.11.2026, beim Zusammenstellen des Berichts gefunden): Mit 7–8 Menüpunkten, dem Spenden-Button und dem Vereinsnamen passt die Navigation nicht in eine Zeile; einzelne Punkte stehen allein darunter. Bei 1440 px betrifft das Gemeinschaft, Klarheit und Tradition, bei 1024 px Gemeinschaft, Lebensfreude und Klarheit (Tradition zeigt unter 1200 px den Menü-Button). Lösungsvorschläge: Menü-Button schon ab einer größeren Breite, kleinere Abstände zwischen den Menüpunkten oder kürzere Demo-Menüs (Tradition wie die Referenz mit 5 Punkten). Entscheidung mit Freigabe 15 (OE-11). **Gelöst in 0.10.0:** Passt das Menü nicht in eine Zeile, zeigt der Kopf den Menü-Button (Freigabe 16, bestätigt mit Freigabe 17); das Tradition-Menü mit 5 Punkten bleibt Punkt von Freigabe 15.
- „Hello world!“ in „Aktuelles“ (siehe oben). **Entscheidung (Freigabe 15, 30.11.2026):** auf Entwurf beim Demo-Import (0.10.3).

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
