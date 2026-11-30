# Testleitfaden Nutzertest-Runde 1 (Produkt, Version 0.4.0; gültig für 0.9.0)

**Ziel:** prüfen, ob Vereinsmitglieder ohne Technik- und WordPress-Kenntnisse die wichtigsten Aufgaben mit Wir-mittendrin ohne Hilfe lösen. Grundlage sind Plan §20 und die Szenarien im [Testkatalog](../tests/testkatalog.md#5-nutzerszenarien-t-user-01--t-user-22-ausformuliert).

**Ziele der Runde (Plan §23):**
- mindestens 80 % der Testpersonen lösen jede Aufgabe ohne Hilfe
- durchschnittliche Bewertung (SEQ) mindestens 5,5
- kein Datenverlust

**Status:** vorbereitet, **nicht durchgeführt**. Die Runde gilt erst als durchgeführt, wenn ausgefüllte Protokolle vorliegen (Ablage: `docs/tests/nutzertests/runde-1/`).

> Dieser Leitfaden ersetzt die Fassung für den UX-Entwurf aus Phase 4a. Der Test am Entwurf wurde nicht durchgeführt (Freigabe 6: „Nutzertest erst am Produkt“).

## 1. Vorbereitung (einmalig, etwa 30 Minuten)

- **Testseite:** eigene Test-WordPress-Seite nach [Testinstallation](../testinstallation/README.md), **nicht** die Live-Webseite. Sprache der Webseite: Deutsch.
- **Plugins:** Theme „Wir-mittendrin“, Plugin „Wir-mittendrin Core“ und das Hilfs-Plugin „Wir-mittendrin – Beispielinhalte und Startzustand“.
- **Benutzerkonto für die Testpersonen:** eigenes Konto mit der Rolle **Administrator**, Sprache „Deutsch“, Modus **Einsteiger** (Standard).
- **Startzustand** (vor jeder Testperson, Werkzeuge › Wir-mittendrin-Startzustand):
  - vor Aufgabe 1 den Zustand **„Leer“**
  - vor Aufgabe 2 den Zustand **„Beispielverein“** (dauert etwa eine Minute; die Testperson macht in der Zeit eine kurze Pause)
- **Geräte:** Computer mit Maus und einem Bildschirm von mindestens 1280 px Breite. Für Aufgabe 10 ein echtes Tablet; ohne Tablet entfällt Aufgabe 10 und wird als „nicht durchgeführt“ vermerkt.
- **Material je Person:** ein ausgedruckter [Protokollbogen](../tests/nutzertests/protokoll-vorlage.md), ein Bild als Logo auf dem Gerät (z. B. `logo-test.png` auf dem Schreibtisch).
- **Rollen:** eine Person moderiert, eine zweite schreibt mit. Bildschirmaufnahme nur mit schriftlicher Einwilligung.

## 2. Ablauf je Testperson (60–75 Minuten)

1. **Begrüßung und Einwilligung** (5 Minuten): Text unten vorlesen, Einwilligung unterschreiben lassen.
2. **Aufgaben 1–10** (je höchstens 6 Minuten, danach Abbruch): Aufgabe vorlesen, Karte hinlegen, still beobachten.
3. **Nach jeder Aufgabe:** SEQ erfragen.
4. **Abschlussgespräch** (10 Minuten).

### Einleitung (vorlesen)

> „Danke, dass du mitmachst. Wir testen die Verwaltung der Vereinswebseite – nicht dich. Es gibt kein Falsch. Sag bitte laut, was du denkst, was du suchst und was dich überrascht. Ich darf dir während der Aufgaben nicht helfen; wenn du gar nicht weiterkommst, sag Bescheid. Du kannst jederzeit aufhören. Alles passiert auf einer Testseite, du kannst also nichts kaputtmachen.“

### Einwilligung (unterschreiben lassen)

> „Ich bin einverstanden, dass meine Beobachtungen in anonymisierter Form (P1, P2 …) für die Verbesserung von Wir-mittendrin ausgewertet werden. [ ] Ich bin außerdem mit einer Bildschirmaufnahme ohne Ton einverstanden. Ich kann meine Einwilligung jederzeit zurückziehen.“

## 3. Aufgaben

Die Aufgabentexte bewusst ohne Fachwörter vorlesen. Erfolg bemisst sich am Ergebnis, nicht am Weg. Die **Soll-Schritte** stehen in den [Referenzpfaden](../tests/nutzertests/referenzpfade.md).

| Nr. | Aufgabe (so vorlesen) | Szenario | Startzustand | Erfolg, wenn … |
|---|---|---|---|---|
| 1 | „Ihr möchtet eine Webseite für euren Verein einrichten. Der Verein heißt ‚Gartenfreunde Lindenhof‘, die E-Mail-Adresse ist info@example.org. Nimm das Logo vom Schreibtisch und leg eine Startseite an.“ | 01 | Leer | Assistent abgeschlossen; Name, E-Mail und Logo gesetzt; Startseite als Entwurf |
| 2 | „Der Verein hat ein neues Logo. Tausche das Logo der Webseite aus.“ | 02 | Beispielverein | neues Logo auf der Webseite sichtbar |
| 3 | „Die Farben sollen etwas kühler wirken. Sieh dir das zuerst an, ohne dass es jemand sieht. Wenn es dir gefällt, mach es sichtbar.“ | 03, 21 | – | Farbset „Kühler“ in der Vorschau angesehen, danach veröffentlicht |
| 4 | „Probiere das Design ‚Klarheit‘ aus. Wenn es dir nicht gefällt, geh zum vorherigen Design zurück.“ | 10 | – | Wechsel und Rückwechsel (oder „Rückgängig“) ohne Hilfe |
| 5 | „Die Seite ‚Mitmachen‘ soll im Menü stehen, und zwar direkt vor ‚Kontakt‘.“ | 08 | – | „Mitmachen“ im Menü vor „Kontakt“, gespeichert |
| 6 | „Auf der Startseite soll unter ‚Was wir gemeinsam tun‘ ein Abschnitt mit Zahlen stehen. Schau dir vorher an, wie er aussieht.“ | 13, 18 | – | Vorschau geöffnet; Abschnitt an der richtigen Stelle eingefügt und gespeichert |
| 7 | „Der Abschnitt ‚Unser Verein in Zahlen‘ soll ganz nach oben unter das Bild. Das Zitat soll vorübergehend nicht zu sehen sein.“ | 14, 15 | – | Abschnitt verschoben; Zitat ausgeblendet (nicht gelöscht); gespeichert |
| 8 | „Schreib eine kurze Nachricht über das Sommerfest und veröffentliche sie.“ | 06 | – | Beitrag veröffentlicht |
| 9 | „Auf der Seite ‚Über uns‘ hat jemand aus Versehen den Text gelöscht. Hol den alten Text zurück.“ | 11, 19 | – | frühere Version von „Über uns“ wiederhergestellt |
| 10 | „Mach Aufgabe 7 bitte noch einmal auf dem Tablet – diesmal soll das Zitat wieder zu sehen sein.“ | 12 | – | Zitat auf dem Tablet wieder eingeblendet und gespeichert |

**Nach jeder Aufgabe fragen (SEQ):** „Wie leicht oder schwer war das?“ – 1 = sehr schwer … 7 = sehr leicht.

## 4. Was du notierst

| Messgröße | So erfasst |
|---|---|
| Schritte (Ist) | Klicks und Eingaben bis zum Ergebnis; Fehlklicks = Ist − Soll |
| Zeit | Minuten von „Los“ bis Ergebnis oder Abbruch |
| Fehler | Irrwege, falsche Ergebnisse, nicht rückgängig gemachte Fehlbedienungen |
| Hilfebedarf | 0 = keine Hilfe · 1 = integrierte Hilfe genutzt (Hilfe, Suche, Hinweistexte) · 2 = Hinweis der Moderation · 3 = Eingriff oder Abbruch |
| SEQ | 1–7, direkt nach der Aufgabe |
| Ergebnisqualität | erreicht / teilweise / nicht erreicht |
| Beobachtungen | wörtliche Aussagen, besonders „Wo ist …?“ und „Was heißt …?“ |

Die Hilfebedarf-Skala entspricht dem Testkatalog (§5). Die abweichende Skala der 4a-Fassung gilt nicht mehr.

## 5. Abschlussgespräch

1. Was war am einfachsten, was am schwierigsten?
2. Gab es Wörter, die du nicht verstanden hast?
3. Hast du dich irgendwann unsicher gefühlt, ob etwas schon sichtbar ist?
4. Würdest du dir zutrauen, die Webseite eures Vereins damit zu pflegen? (ja / eher ja / eher nein / nein)

## 6. Auswertung und Ablage

- Je Person ein Protokoll als Datei unter `docs/tests/nutzertests/runde-1/P1.md`, `P2.md` …, ohne Namen.
- Die Auswertungstabelle in [runde-1/README.md](../tests/nutzertests/runde-1/README.md) füllen (oder die Protokolle an Claude schicken, dann übernimmt Claude Ablage und Auswertung).
- Befunde werden als Backlog-Einträge mit Szenario-Bezug angelegt.
- Teststatus: Szenarien mit ausgefüllten Protokollen werden „manuell – bestanden“ oder „manuell – fehlgeschlagen“, sonst bleibt der Status „nicht durchgeführt“.
