# Bewertungsbogen Design „Klarheit“ (ADR-023)

| | |
|---|---|
| Demo-Webseite | Förderverein Bürgerstiftung Beispielstadt e. V. |
| Bilder | Fotos aus dem WordPress-Fotoverzeichnis (CC0) |
| Stand | 29.11.2026, Version 0.9.0 (in Arbeit) |
| Bewertung durch | Auftraggeber (offen) – vorausgefüllt von Claude, **emuliert** |

## Bewertung

Skala: ++ sehr gut · + gut · o ausreichend · – nachbessern. Spalte „Vorschlag“ von Claude nach Sichtprüfung der Ganzseiten-Bilder (emuliert); **„Bewertung“ trägst du ein.**

| Kriterium | Beobachtung (Claude) | Vorschlag | Bewertung | Anmerkung |
|---|---|---|---|---|
| Gesamteindruck / eigene Designwelt | ruhig, sachlich, vertrauenswürdig: gelber Einstieg, Blau für Aktionen, Infoleiste mit Telefon und E-Mail | ++ | | |
| Konsistenz | Tabellen, Download-Listen, Projektkarten mit Finanzierungsstand wirken aus einem Guss | ++ | | |
| Typografie | klar; Ziffern mit durchgestrichener Null (Schriftmerkmal) – bitte bewerten | + | | |
| Farben / Kontrast | AA geprüft | ++ | | |
| Abstände | kompakt, aber geordnet | + | | |
| Bilder | Bilder eher Beiwerk; Motive (Saal, Bücher, Treppe, Baum) passen, wirken aber kühl | o | | |
| Mobile (390 px) | gut; Tabelle „Mitgliedsbeiträge“ scrollt waagerecht in sich (Text rechts angeschnitten, kein Seitenüberlauf) | + | | |
| Kopf- und Fußbereich | zweizeiliger Kopf mit Infoleiste; schlichter Fußbereich mit Menü | + | | |

**Gesamturteil:** ☐ abgenommen ☐ abgenommen mit Auflagen ☐ nachbessern

## In der Abnahme gefunden und behoben

- Vorlagen-Zitate und „Bild des Monats“ (behoben: eigene Texte)

## Offen bzw. zur Entscheidung

- Beitragstabelle auf dem Smartphone: waagerechtes Scrollen ohne sichtbaren Hinweis – bewusst so lassen oder als Karten zeigen?
- „Hello world!“ in „Aktuelles“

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
