# Nutzertest-Runde 2 – Vorbereitung, Ablage und Auswertung

**Status: vorbereitet, nicht durchgeführt** (Teilphase 6b, Version 0.8.0; **auf Version 0.9.0 gebracht in Phase 7**, 29.11.2026; **auf Version 0.10.3 gebracht am 30.11.2026**). **Durchführung (Freigabe 15): in Phase 8 zusammen mit Runde 1 und 3.** **Termin (Freigabe 14):** gemeinsam mit Runde 1 nach Phase 7. Es liegen keine Protokolle vor. Die Runde braucht echte Testpersonen aus dem Verein; Claude kann sie nicht durchführen (BE-01).

- **Leitfaden (Ablauf, Rollen, Einverständnis):** [docs/ux/testleitfaden.md](../../../ux/testleitfaden.md) – gilt unverändert auch für Runde 2.
- **Protokollbogen:** [protokoll-vorlage.md](../protokoll-vorlage.md)
- **Soll-Schritte:** [referenzpfade.md](../referenzpfade.md), Abschnitt „Runde 2“.

## Szenarien

04, 05, 07, 09, 16, 17, 20 und 22 (Testkatalog §4.8). Sie brauchen die Komponenten der Phasen 5 (Boxen, Slider, Galerie) und 6 (Projekte, Veranstaltungen).

| Nr. | Aufgabe (so vorlesen) | Szenario | Zeitlimit |
|---|---|---|---|
| 1 | „Lege das Förderprojekt ‚Spielplatz für alle‘ an: kurze Beschreibung, das Foto vom Spielplatz, Status ‚Laufend‘, Ziel 5.000 €, bisher 1.200 €. Veröffentliche es.“ | 04 | 15 min |
| 2 | „Lege die Veranstaltung ‚Vereinsversammlung‘ am kommenden 15. März von 19 bis 21 Uhr im Gemeindehaus an und veröffentliche sie. Lade danach den Termin in deinen Kalender.“ | 09 | 15 min |
| 3 | „Füge auf der Startseite eine Box ‚Unsere Sprechzeiten‘ mit einem passenden Symbol und kurzem Text ein.“ | 07 | 10 min |
| 4 | „Gib der Box ‚Mitglied werden‘ eine eigene Hintergrundfarbe und rundere Ecken.“ | 16 | 10 min |
| 5 | „Setz die Box ‚Mitglied werden‘ wieder auf die normale Gestaltung zurück.“ | 17 | 5 min |
| 6 | „Mach auf der Seite ‚Über uns‘ eine Slideshow aus vier Bildern der Mediathek, in dieser Reihenfolge: …“ | 05 | 15 min |
| 7 | „Zeig auf der Startseite drei aktuelle Projekte als Karussell.“ (ohne weitere Hinweise) | 20 | 15 min |
| 8 | „Leg auf ‚Über uns‘ eine Galerie mit den sechs Fotos vom Sommerfest an, beschreibe jedes Foto kurz für blinde Menschen und sieh dir die Galerie auf dem Smartphone an.“ | 22 | 15 min |

## Startzustand

1. Frische Testinstallation mit den Paketen 0.10.3 (siehe [docs/testinstallation](../../../testinstallation/README.md)), Sprache Deutsch, Design „Gemeinschaft“. **Keine Demo-Webseite importieren:** Die Aufgaben 4 und 5 brauchen die Box „Mitglied werden“ im Kartenraster des Beispielvereins; in der Demo „Gemeinschaft“ ist „Mitglied werden“ ein Abschnitt, keine Box.
2. Hilfs-Plugin „Wir-mittendrin – Beispielinhalte und Startzustand“ aktivieren und unter Werkzeuge › Wir-mittendrin-Startzustand „Beispielverein“ herstellen.
3. Webseite verwalten › Module: alle Module an; „Beispielinhalte anlegen“ (3 Projekte, 4 Termine, 6 Personen, 6 Partner, ein Kontaktformular).
4. Startseite aus dem Layout „Klassisch“ mit den Abschnitten „Projekte als Karten“, „Kommende Termine als Liste“ und dem Kartenraster mit der Box „Mitglied werden“.
5. Für Aufgabe 6: zehn Bilder in der Mediathek (Beispielbilder des Plugins genügen). Für Aufgabe 1 und 8: Foto „Spielplatz“ und sechs Sommerfest-Fotos auf dem Testrechner (CC0 oder selbst erstellt; Lizenzregister).
6. Testkonto mit der Rolle **Redakteur**, Einsteigermodus, Verwaltung auf Deutsch.
7. Vor jeder Person den Zustand aus der Sicherung wiederherstellen (Werkzeuge › Sicherungen bzw. Datenbank-Abbild).

## Messgrößen

Wie Runde 1: Schritte (Fehlklicks = Ist − Soll), Zeit, Fehler, Hilfebedarf 0–3, SEQ 1–7, Ergebnisqualität. Zusätzlich je Aufgabe: Wurde der passende Weg gefunden (Schnellstart, Vorlagenbibliothek, Seitenleiste)?

## Auswertung (nach den Tests ausfüllen)

| Nr. | Szenario | Personen | ohne Hilfe (Ziel ≥ 80 %) | SEQ Ø (Ziel ≥ 5,5) | Fehlklicks Ø | Ergebnis |
|---|---|---|---|---|---|---|
| 1 | 04 | | | | | |
| 2 | 09 | | | | | |
| 3 | 07 | | | | | |
| 4 | 16 | | | | | |
| 5 | 17 | | | | | |
| 6 | 05 | | | | | |
| 7 | 20 | | | | | |
| 8 | 22 | | | | | |

**Datenverlust:** bei ___ von ___ Personen (Ziel: 0).

## Protokolle

_Noch keine._ Dateien: `P1.md`, `P2.md` … (ohne Namen).
