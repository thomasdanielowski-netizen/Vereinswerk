# Abgleich: 22 Nutzerszenarien × Entwürfe

Quelle der Szenarien: `docs/tests/testkatalog.md` (T-USER-01 … 22). „Abgedeckt“ heißt: Der Ablauf ist im klickbaren Entwurf vollständig bedienbar. Die Wirksamkeit belegen erst die Nutzertest-Runden (4b, 6, 8).

| Szenario | Bildschirm(e) im Entwurf | Abdeckung | Anmerkung / Phase |
|---|---|---|---|
| 01 Webseite erstmals einrichten | Einrichtungsassistent, Übersicht (Fortschritt) | abgedeckt (automatisch geprüft) | echte Anlage von Seiten in 4b |
| 02 Logo ändern | Kopfbereich (Logo, Größe, Vorschau) | abgedeckt | Mediathek nur angedeutet |
| 03 Farben verändern | Farben und Schriften | abgedeckt (automatisch geprüft) | – |
| 04 Förderprojekt erstellen | Inhalte pflegen › Projekte (leerer Zustand) | teilweise | Projekt-Formular mit dem Modul (Phase 6) |
| 05 Slideshow erstellen | Slideshow (Editor nachgebildet) | abgedeckt | Block selbst in Phase 5 |
| 06 Beitrag veröffentlichen | Übersicht (Schnellaktion, Entwürfe) | teilweise | nativer Editor; Entwurfsliste in 4b |
| 07 Neue Box hinzufügen | Seitenaufbau › Vorlagenbibliothek | teilweise | 18 Boxentypen in Phase 5 |
| 08 Navigation verändern | Navigation | abgedeckt | – |
| 09 Veranstaltung erstellen | Übersicht (Termine), Inhalte pflegen | Lücke | Termin-Formular mit dem Modul (Phase 6) |
| 10 Zwischen den Designs wechseln | Designs | abgedeckt (automatisch geprüft) | – |
| 11 Inhalte wiederherstellen | Hilfe (Anleitung), Gestaltungsversionen | teilweise | Revisionen-Einstieg im Editor (4b) |
| 12 Über ein Tablet bearbeiten | alle Bildschirme bei 768 px | abgedeckt (emuliert, automatisch geprüft) | echtes Tablet im Nutzertest |
| 13 Startseitenabschnitt hinzufügen | Seitenaufbau, Vorlagenbibliothek | abgedeckt (automatisch geprüft) | – |
| 14 Reihenfolge ändern | Seitenaufbau | abgedeckt (automatisch geprüft) | – |
| 15 Abschnitt ausblenden | Seitenaufbau | abgedeckt (automatisch geprüft) | – |
| 16 Box individuell gestalten | Editor-Prototyp Phase 2 (Vererbung), Boxen | teilweise | Editor-Panel in 4b |
| 17 Globale Einstellung wiederherstellen | Boxen und Abschnitte (Vererbungsliste) | abgedeckt | – |
| 18 Vorlage anhand einer Vorschau | Vorlagenbibliothek | abgedeckt (automatisch geprüft) | – |
| 19 Layoutänderung korrigieren | Seitenaufbau (Rückgängig), Gestaltungsversionen | abgedeckt | – |
| 20 Slideshow ohne Vorkenntnisse | Slideshow (Einsteiger: 4 Optionen) | abgedeckt | – |
| 21 Änderung nur in der Vorschau | Farben und Schriften (Entwurf, Vorschau, Verwerfen) | abgedeckt (automatisch geprüft) | – |
| 22 Galerie erstellen | Slideshow-Muster (Bildbeschreibungen) | teilweise | Galerie-Block in Phase 5 |

**Ergebnis:**
- 15 abgedeckt, 6 teilweise, 1 Lücke (09, Termine mit Modul in Phase 6).
- Teilweise und Lücken betreffen Formulare der Module bzw. Blöcke späterer Phasen. Ihr Aufbau folgt denselben Bausteinen (ActionBar, ChoiceTiles, HelpBlock).
