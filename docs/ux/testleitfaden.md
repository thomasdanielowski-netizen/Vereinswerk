# Testleitfaden: Entwurf mit 2–3 Personen ausprobieren

**Ziel:** früh erkennen, ob Laien die Verwaltung ohne Hilfe verstehen. Das ist **kein** Ersatz für die Nutzertest-Runde 1 in Phase 4b, aber deren Generalprobe.

## Vorbereitung (15 Minuten)

- **Testpersonen:** 2–3 Personen aus dem Verein, möglichst ohne WordPress-Erfahrung, gern unterschiedlich alt.
- **Entwurf öffnen:**
  - Artifact-Link aus dem Phasenbericht 4a im Browser, oder
  - lokal mit `npm run build:ux` und `npm run start:ux`, dann http://localhost:8890
- **Ausstattung:** Computer oder Tablet; ein ausgedruckter [Protokollbogen](testprotokoll-vorlage.md) pro Person.
- **Rollen:** Du moderierst, eine zweite Person schreibt mit (oder Bildschirmaufnahme **mit Einwilligung**).

## Einleitung für die Testperson (vorlesen)

> „Wir testen die Verwaltung, nicht dich. Es gibt kein Falsch. Sag bitte laut, was du denkst und suchst. Es ist ein Entwurf: Es wird nichts gespeichert, und manche Knöpfe zeigen nur einen Hinweis.“

## Aufgaben (je höchstens 5 Minuten)

| Nr. | Aufgabe (so vorlesen) | Szenario | Erfolg, wenn … |
|---|---|---|---|
| 1 | „Richte die Webseite mit dem Assistenten ein. Behalte die vorhandene Startseite.“ | 01 | „Geschafft“ erscheint; die Option „Startseite behalten“ ist gewählt |
| 2 | „Die Farben sollen etwas kühler wirken. Sieh dir das an, aber veröffentliche es noch nicht.“ | 03, 21 | Farbset „Kühler“ gewählt; Entwurfsband sichtbar; nicht veröffentlicht |
| 3 | „Probiere das Design ‚Klarheit‘ aus. Wenn es dir nicht gefällt, geh zurück.“ | 10 | Wechsel über die Übersicht; „Rückgängig“ oder Rückwechsel gefunden |
| 4 | „Auf der Startseite soll der Abschnitt ‚Unser Verein in Zahlen‘ weiter nach oben. Blende das Zitat vorübergehend aus.“ | 14, 15 | Abschnitt verschoben; Abschnitt ausgeblendet |
| 5 | „Füge unter ‚Was wir tun‘ einen Abschnitt mit Kennzahlen ein. Schau dir vorher an, wie er aussieht.“ | 13, 18 | große Vorschau geöffnet, eingefügt |
| 6 | „Füge der Slideshow auf ‚Über uns‘ zwei Bilder hinzu und ergänze die fehlende Bildbeschreibung.“ | 20, 22 | 2 Bilder hinzugefügt, Beschreibung ergänzt |

**Nach jeder Aufgabe fragen:** „Wie leicht oder schwer war das?“ (1 = sehr schwer … 7 = sehr leicht, SEQ).

## Was du notierst

- **Zeit** bis zum Erfolg oder Abbruch.
- **Fehlklicks:** Klicks, die nicht zum Ziel führen.
- **Hilfebedarf:**
  - 0 = keine Hilfe
  - 1 = Hinweis auf den Bereich
  - 2 = Hinweis auf das Bedienelement
  - 3 = vorgemacht
- **Wörtliche Aussagen**, besonders Verwirrung („Wo ist …?“, „Was heißt …?“).

## Abschlussfragen (5 Minuten)

1. Was war am einfachsten, was am schwierigsten?
2. Gab es Wörter, die du nicht verstanden hast?
3. Würdest du dir zutrauen, die Webseite des Vereins damit zu pflegen?

## Auswertung und Ablage

- **Ablage:** Ausgefüllte Protokolle als Datei unter `docs/tests/nutzertests/phase-4a/` ablegen (Namen der Personen anonymisieren: P1, P2 …). Oder schick sie mir; ich lege sie ab und werte sie aus.
- **Status:** Ergebnisse fließen in Phase 4b ein. Im Teststatus gilt der Test erst mit ausgefüllten Protokollen als „manuell – durchgeführt“.
