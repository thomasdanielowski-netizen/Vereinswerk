# Testaufgaben für den Verein

| Feld | Wert |
|---|---|
| Stand | 01.12.2026, Version 0.10.3 (Phase 8, Vorbereitung 8-4 bis 8-6) |
| Zweck | Liste zum Weitergeben an Helferinnen und Helfer aus dem Verein: was Menschen prüfen müssen, gegliedert nach Gruppe |
| Fassung zum Weitergeben | Claude Docs (vom Auftraggeber teilbar, als Word/PDF exportierbar); diese Datei ist die Kopie im Repository mit der Zuordnung zu den Test-IDs |
| Grundlage | [manuell.md](manuell.md) (T-MAN-\*), Testkatalog §4.7/§4.8/§5, [nutzertests/](nutzertests/), [docs/ux/testleitfaden.md](../ux/testleitfaden.md) |
| Teststatus | Keine Änderung. Alle Prüfungen bleiben „geplant“ bzw. „nicht durchgeführt“, bis ausgefüllte Rückmeldungen vorliegen. Diese werden in [manuell.md](manuell.md) §4 bzw. in die Protokolle der Nutzertest-Runden übertragen. |

## Worum es geht

Die neue Vereinswebseite ist gebaut und automatisch getestet. Was eine Maschine nicht prüfen kann, brauchen wir von dir: echte Handys, echte Browser, echte Menschen, die die Seite zum ersten Mal bedienen.

- **Du testest auf der Testseite, nicht auf der echten Vereinsseite.** Dort kannst du nichts kaputt machen.
- **Getestet wird die Webseite, nicht du.** Wenn etwas nicht klappt, ist das ein Fund.
- **Such dir aus, was zu dir passt.** Jede Gruppe sagt, was du brauchst und wie lange es dauert.
- **Zugang zur Testseite** bekommst du vom Projektverantwortlichen. Gib dein Passwort nicht weiter.

## So meldest du, was du gefunden hast

| Datum | Aufgabe | Name oder Kürzel | Gerät und System | Browser | Hilfstechnik | Ergebnis | Was ist passiert, und wo? |
|---|---|---|---|---|---|---|---|
| | | | | | | | |

- **Ergebnis:** „geklappt“, „nicht geklappt“ oder „nicht gemacht“ (mit kurzem Grund).
- **Bei „nicht geklappt“:** Was hast du gemacht, was ist passiert, was hast du erwartet? Auf welcher Seite?
- **Bildschirmfoto:** ohne Namen, E-Mail-Adressen oder andere persönliche Daten.
- **Name:** Ein Vorname oder Kürzel genügt.

## Übersicht zum Planen

Insgesamt etwa 20 bis 30 Personen; Gruppen lassen sich kombinieren. Nur Gruppe A braucht feste Termine mit Testleitung.

| Gruppe | Für wen | Wie viele | Was du brauchst | Dauer je Person | Test-IDs |
|---|---|---|---|---|---|
| A Ausprobieren wie ein Neuling | Vereinsmitglieder ohne Technikkenntnisse | 3–5 je Runde, 3 Runden, Runde 3 mit neuen Personen (9–15) + Testleitung | Termin vor Ort | 60–75 Min. je Runde | T-USER-01 … T-USER-22 |
| B Handy und Tablet | alle mit Smartphone oder Tablet | je mind. 1 Android, 1 iPhone, 1 Tablet | eigenes Gerät | 30 Min. | T-MAN-MOBILE-DEVICES, T-MAN-VIEWPORTS, T-MAN-TOOLBAR-BROWSERS |
| C Browser am Computer | alle mit Computer | je 1 für Chrome, Firefox, Edge, Safari (Mac) | Zugang zur Verwaltung | 45 Min. | T-MAN-BROWSER, T-MAN-TOOLBAR-BROWSERS |
| D1 Tastatur und Zoom | alle mit Computer | 2 | Tastatur | 30 Min. | T-MAN-KEYBOARD, T-MAN-TOOLBAR-ZOOM |
| D2 Screenreader | Menschen, die im Alltag einen Screenreader nutzen | je 1 für NVDA, VoiceOver Mac, VoiceOver iPhone, TalkBack | eigenes Gerät | 45 Min. | T-MAN-SCREENREADER, T-MAN-TOOLBAR-SCREENREADER |
| E Einfache und Leichte Sprache | Menschen aus der Zielgruppe, gern mit Begleitung | 2–4 | Computer, Tablet oder Ausdruck | 30–60 Min. | Leichte Sprache durch Betroffene (Prüfgruppe), T-MAN-TEXT-REVIEW |
| F Texte in der Verwaltung | wer gern genau liest | 1–2 | Zugang zur Verwaltung | 45 Min. | T-MAN-TEXT-REVIEW, T-MAN-HELP-REVIEW |
| G Vereinsinhalte prüfen | wer die jetzige Vereinsseite gut kennt | 1–2 | Zugang zur Verwaltung | 60 Min. | T-MAN-MIGRATION (Abnahme), Liste „Bitte prüfen“ |
| H Technik (optional) | jemand mit WordPress-Erfahrung | 1 | zweite Testseite, Hoster | 2–4 Std. | T-MAN-UPDATE, T-MAN-BACKUP-RESTORE, T-MAN-IMPORT-EXPORT, T-MAN-PLUGIN-DEACTIVATE, T-MAN-THEME-SWITCH, T-MAN-PLUGIN-COMPAT, T-MAN-EXTREME-CONTENT, T-MAN-DESIGN-SWITCH |
| Projektverantwortlicher | Auftraggeber | 1 | – | – | T-MAN-DESIGN-REVIEW, T-MAN-TRAD-REVIEW, T-MAN-DEMO-REVIEW, T-MAN-LEGAL-PLACEHOLDER |

Nicht in dieser Liste: Prüfungen, die Claude macht oder die Phase 9 betreffen (T-MAN-SEC-AUDIT, T-MAN-CODE-REVIEW, T-MAN-PROCESS-REVIEW, T-MAN-UX-REVIEW, T-MAN-DOC-REVIEW, T-MAN-LICENSE-REVIEW, T-MAN-RELEASE, T-MAN-PHASE-REPORT, T-MAN-TOOLBAR-CONCEPT).

## Aufgaben nach Gruppe

### A – Ausprobieren wie ein Neuling

- **Für wen:** Vereinsmitglieder, die sonst keine Webseiten pflegen. Wer an Runde 1 oder 2 teilgenommen hat, macht bei Runde 3 nicht mehr mit.
- **Ablauf:** Eine Testleitung liest Aufgaben vor und schaut still zu. Die Testperson denkt laut und bewertet jede Aufgabe von 1 bis 7 (SEQ). 60–75 Minuten.

**Runde 1** (Szenarien 01, 02, 03, 06, 08, 10, 11, 12, 13, 14, 15, 18, 19, 21):

1. Webseite zum ersten Mal einrichten (01)
2. Logo ändern (02)
3. Farben ändern und erst in der Vorschau ansehen (03, 21)
4. Zwischen den vier Designs wechseln (10)
5. Menü ändern (08)
6. Startseitenabschnitt hinzufügen, Vorlage anhand der Vorschau wählen (13, 18)
7. Abschnitte umsortieren und vorübergehend ausblenden (14, 15)
8. Beitrag veröffentlichen (06)
9. Versehentliche Änderung rückgängig machen (11, 19)
10. Webseite auf einem Tablet bearbeiten (12)

**Runde 2** (Szenarien 04, 05, 07, 09, 16, 17, 20, 22): Förderprojekt anlegen, Veranstaltung anlegen und in den Kalender laden, Box hinzufügen, Box gestalten und zurücksetzen, Slideshow, Karussell mit drei Projekten, Galerie mit Bildbeschreibungen.

**Runde 3:** alle 22 Szenarien mit neuen Personen, nach Behebung der Funde aus Runde 1 und 2.

**Für die Testleitung:** [testleitfaden.md](../ux/testleitfaden.md), [nutzertests/](nutzertests/) (Aufgabenkarten, Protokollbogen, Soll-Schritte). Vor jeder Person den Startzustand unter Werkzeuge › Wir-mittendrin-Startzustand herstellen.

### B – Handy und Tablet

- [ ] B1 Startseite, Projekte, Termine, Kontakt und Spenden ansehen: lesbar, nichts über den Rand, kein seitliches Wischen
- [ ] B2 Menü öffnen, Unterpunkt wählen, Menü schließen
- [ ] B3 Im Slider wischen, Pfeile antippen
- [ ] B4 Kontaktformular mit Testdaten absenden; Bestätigung?
- [ ] B5 Leiste „Barrierefreiheit“: Schrift größer, hoher Kontrast, Vorlesen; welche Stimmen bietet das Gerät?
- [ ] B6 Lange Seite zügig bis ganz unten wischen: Bleibt die Seite hängen? (Befund T-1 aus Paket 8-1, im emulierten Chromium 12 von 90 Läufen)
- [ ] B7 Nur Tablet: in der Verwaltung einen kurzen Text ändern

### C – Am Computer in verschiedenen Browsern

- [ ] C1 Webseite ansehen wie in B1, auch mit schmalem Fenster
- [ ] C2 Seite bearbeiten: Text ändern, Bild einfügen, speichern
- [ ] C3 Beitrag schreiben und veröffentlichen
- [ ] C4 Design wechseln und zurück
- [ ] C5 Leiste „Barrierefreiheit“ einschließlich Vorlesen

### D – Ohne Maus und mit Vergrößerung

**D1 Tastatur und Zoom**

- [ ] Webseite nur mit der Tastatur: Fokus immer sichtbar, nicht hinter dem Kopfbereich
- [ ] Verwaltung nur mit der Tastatur: eine Einstellung ändern und veröffentlichen
- [ ] Zoom 200 % und 400 %: alles lesbar und bedienbar, seitliches Scrollen höchstens in Tabellen
- [ ] Bei 400 % die Leiste „Barrierefreiheit“ benutzen

**D2 Screenreader** (NVDA mit Firefox, VoiceOver mit Safari auf Mac und iPhone, TalkBack mit Chrome; Kurzanleitung in [manuell.md](manuell.md) §3)

- [ ] Startseite: Überschriften und Bereiche anspringen
- [ ] Menü öffnen, Unterseite aufrufen
- [ ] Beitrag lesen; Bildbeschreibungen sinnvoll?
- [ ] Kontaktformular mit leerem Pflichtfeld absenden: Fehler angesagt?
- [ ] Leiste „Barrierefreiheit“: Funktion und Zustand (an/aus) angesagt?

### E – Einfache und Leichte Sprache

Die Schalter stehen in der Leiste „Barrierefreiheit“ (Handy: Menü „Hilfen“). Alle 26 Fassungen sind ungeprüfte Entwürfe (Importpaket 0.10.3.1).

- [ ] Startseite, Über uns, Projekte, Spenden, Kontakt in Leichter Sprache lesen
- [ ] Verstanden? Schwere Wörter? Passen die Bilder?
- [ ] Wechsel-Knöpfe finden und zurück zur normalen Seite
- [ ] Dieselben Seiten in Einfacher Sprache: verständlich, nichts Wichtiges fehlt?

### F – Texte und Hilfen in der Verwaltung

- [ ] „Gestalten“ und „Webseite verwalten“ durchklicken, ohne zu veröffentlichen
- [ ] Hinweise, Hilfetexte, Knöpfe: verständlich, Du-Form?
- [ ] Unerklärte Fachwörter notieren
- [ ] Fehlermeldung auslösen: sagt sie, was zu tun ist?
- [ ] Unter „Hilfe“ eine echte Frage suchen

### G – Vereinsinhalte nach dem Import prüfen

Nur wenn die Vereinsinhalte auf der Testseite importiert sind. Die echte Seite nur ansehen.

- [ ] Liste „Bitte prüfen“ (Werkzeuge › Wir mittendrin importieren, 19 Punkte): je Punkt erledigt, offen oder wer klärt
- [ ] Jede Seite neben der echten Vereinsseite vergleichen: Text, Namen, Termine, Zahlen, Bilder
- [ ] 24 Bildbeschreibungen mit „(Alternativtext bitte prüfen)“
- [ ] Bildrechte und Einverständnis abgebildeter Personen
- [ ] Förderprojekte, Freunde & Förderer, Spenden, „Mitglied werden“; Spenden-QR-Code mit einer Banking-App scannen (nicht überweisen)

Impressum und Datenschutzerklärung müssen vor dem Start ohnehin fachlich aktualisiert werden ([docs/migration/importpaket-beschreibung.md](../migration/importpaket-beschreibung.md) §7).

### H – Technik (optional)

- [ ] Update einer Testseite mit älterem Stand auf die neue Version
- [ ] Sicherung und Wiederherstellung auf einem zweiten Server mit Wiederherstellungsschlüssel; Formulare danach funktionsfähig?
- [ ] Einstellungen von Testseite A nach B übertragen
- [ ] Begleitplugin deaktivieren und aktivieren; Standard-Theme und zurück
- [ ] Stichprobe mit anderen Plugins (Polylang oder WPML, Cookie-Plugin, Cache-Plugin)
- [ ] Extremdaten: sehr lange Titel und Menüs, Seiten ohne Bilder, viele Beiträge
- [ ] Designwechsel mit selbst angepasster Seite

## Was der Projektverantwortliche selbst übernimmt

- Testseite bereitstellen, Zugänge verteilen und vor jeder Runde auf den neuesten Stand bringen
- Termine und Testleitung für Gruppe A
- Bewertungsbögen der vier Designs, Vergleich „Tradition“ mit der jetzigen Vereinsseite
- Demo-Fotos rechtmäßig, Platzhalter für Rechtstexte erkennbar
- Rückmeldungen sammeln und weitergeben; Claude überträgt sie in die Protokolle und wertet sie aus
