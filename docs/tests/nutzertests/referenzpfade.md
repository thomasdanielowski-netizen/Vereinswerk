# Referenzpfade der Nutzerszenarien (Soll-Schrittzahl, OE-08)

Stand: 29.11.2026 · Phase 4b-2, durchgesehen in Phase 7 für Version 0.9.0 (nach Durchsicht der Änderungen aus Phase 5–7 keine geänderten Wege erkannt, aber nicht erneut Schritt für Schritt geprüft; neu ist das Kästchen „Demo-Inhalte ergänzen“ in der Zusammenfassung des Assistenten, das für Szenario 01 aus bleibt) · Grundlage: Wir-mittendrin 0.4.0, Einsteigermodus, Webseite auf Deutsch, Start in der WordPress-Verwaltung (Dashboard). Startzustand nach [Testleitfaden](../../ux/testleitfaden.md): „Leer“ für Szenario 01, sonst „Beispielverein“.

**Zählregel:**
- Ein **Schritt** ist eine Handlung mit Ziel: ein Klick auf einen Menüpunkt, eine Kachel oder eine Schaltfläche, eine Auswahl, eine Texteingabe (ein Feld = ein Schritt).
- Bestätigungsdialoge zählen mit.
- Die Soll-Schrittzahl ist der kürzeste sinnvolle Weg ohne Suche.
- Kürzere Wege über die Suche und über die Kacheln der Übersicht sind erlaubt und zählen nicht als Fehlklicks.
- Im Nutzertest wird die tatsächliche Schrittzahl gemessen: Fehlklicks = Ist − Soll.

Die mit **E2E** markierten Pfade sind als automatischer Test abgebildet (`tests/e2e/specs/referenzpfade.spec.js` bzw. die genannte Spec). Damit ist gesichert, dass der Weg im Produkt existiert und die Schrittzahl stimmt.

## Szenarien der Nutzertest-Runde 1

| Szenario | Aufgabe im Leitfaden | Referenzpfad | Soll | Geprüft |
|---|---|---|---|---|
| T-USER-01 Webseite erstmals einrichten | 1 | Wir-mittendrin › „Einrichtung starten“ › Name eingeben › „Weiter“ › „Logo wählen“ › Bild wählen › „Auswählen“ › „Weiter“ › „Weiter“ (Design) › „Weiter“ (Farben und Schrift) › E-Mail eingeben › „Weiter“ › „Weiter“ (Seiten) › „Weiter“ (Navigation) › „Weiter“ (Startseite) › „Einrichtung abschließen“ | 16 (+1 bei Upload) | E2E (`setup-assistant.spec.js`, Ablauf) |
| T-USER-02 Logo ändern | 2 | Wir-mittendrin › Webseite gestalten › Kopfbereich › „Bild ersetzen“ › Bild wählen bzw. hochladen › „Dieses Bild verwenden“ | 6 (+1 bei Upload) | Phase 4b-1 |
| T-USER-03 Farben verändern | 3 | Wir-mittendrin › Webseite gestalten › Farben und Schriften › Farbset wählen › „Veröffentlichen“ | 5 | Phase 4b-1 |
| T-USER-21 Änderung zunächst nur in der Vorschau ansehen | 3 | wie T-USER-03, vor „Veröffentlichen“ zusätzlich „Vorschau“ (Tab danach schließen) | 6 | Phase 4b-1 |
| T-USER-10 Zwischen den Designs wechseln (und zurück) | 4 | Wir-mittendrin › Webseite gestalten › Designs › „Verwenden“ › „Design wechseln“ › „Rückgängig“ | 6 (+2 mit Vorschau) | Phase 4b-1 (`admin-design.spec.js`) |
| T-USER-08 Navigation verändern | 5 | Wir-mittendrin › Webseite gestalten › Navigation › Seite „Mitmachen“ wählen › „Hinzufügen“ › „Nach oben“ › „Menü speichern“ | 7 | Phase 4b-1 (Teilpfade) |
| T-USER-13 Startseitenabschnitt hinzufügen | 6 | Wir-mittendrin › „Startseite bearbeiten“ › Abschnitt „Was wir gemeinsam tun“ im Seitenaufbau wählen › „Abschnitt hinzufügen“ › „Einfügen“ › „Aktualisieren“ | 6 | E2E |
| T-USER-18 Vorlage anhand einer Vorschau auswählen | 6 | wie T-USER-13, statt „Einfügen“: Vorschau der Vorlage öffnen › „Diese Vorlage einfügen“ | 7 | E2E |
| T-USER-14 Reihenfolge von Abschnitten verändern | 7 | Wir-mittendrin › „Startseite bearbeiten“ › „Nach oben“ am Abschnitt (je Position ein Schritt; Ziehen mit der Maus zählt als ein Schritt) › „Aktualisieren“ | 3 + Positionen | E2E |
| T-USER-15 Abschnitt vorübergehend ausblenden | 7 | Wir-mittendrin › „Startseite bearbeiten“ › „Auf der Webseite ausblenden“ (Auge) › „Aktualisieren“ | 4 | E2E |
| T-USER-06 Beitrag veröffentlichen | 8 | Wir-mittendrin › „Schnellstart“ › „Beitrag schreiben“ › Titel eingeben › „Weiter“ › „Weiter“ › „Entwurf anlegen und öffnen“ › Einführung schließen › Text schreiben › „Veröffentlichen“ › „Veröffentlichen“ (bestätigen) | 11 | E2E (bis zum Editor) |
| T-USER-11 Versehentlich geänderte Inhalte wiederherstellen | 9 | Wir-mittendrin › „Inhalte pflegen“ › „Seiten“ › „Über uns“ › „Eine frühere Version wiederherstellen“ › frühere Version wählen › „Diese Revision wiederherstellen“ | 7 | E2E (bis zur Versionsansicht) |
| T-USER-19 Versehentliche Layoutänderung korrigieren | 9 | nach einer versehentlichen Änderung im Editor: „Rückgängig“; nach dem Speichern wie T-USER-11 | 1 bzw. 7 | – |
| T-USER-12 Webseite über ein Tablet bearbeiten | 10 | wie T-USER-15 auf dem Tablet: Wir-mittendrin › „Startseite bearbeiten“ › Auge › „Aktualisieren“ | 4 | nur mit echtem Gerät |

**Hinweise zu den Pfaden:**
- „Startseite bearbeiten“ ist die Schnellaktion der Übersicht. Im Einsteigermodus öffnet sich der Seitenaufbau dabei von selbst.
- Der Weg über Webseite gestalten › Startseite › „Startseite im Seitenaufbau bearbeiten“ ist zwei Schritte länger und gilt nicht als Fehlweg.
- Ohne gewählten Abschnitt fügt die Bibliothek am Ende der Seite ein; dann ist zusätzlich ein Verschieben nötig.
- Im Einsteigermodus erscheint im Editor keine allgemeine WordPress-Begrüßung. Nach einem Schnellstart erscheint die kurze Wir-mittendrin-Einführung (ein Schritt zum Schließen).

## Szenarien der Nutzertest-Runde 2 (Stand 29.11.2026, Version 0.8.0)

Startzustand laut [runde-2/README.md](runde-2/README.md). Die Wege für 04, 09 und 22 führen über den Schnellstart und sind bis zum Editor als E2E-Test abgebildet. Bei den übrigen ist die Schrittzahl ein Soll nach Durchsicht der Oberfläche, **nicht automatisch geprüft**.

| Szenario | Aufgabe in Runde 2 | Referenzpfad | Soll | Geprüft |
|---|---|---|---|---|
| T-USER-04 Förderprojekt erstellen | 1 | Wir-mittendrin › „Schnellstart“ › „Mein erstes Förderprojekt“ › Name › Kurzbeschreibung › „Weiter“ › Status „Laufend“ › „Entwurf anlegen und öffnen“ › Einführung schließen › Ziel eingeben › bisher eingeben › „Beitragsbild festlegen“ › Bild wählen › „Beitragsbild festlegen“ › „Veröffentlichen“ › „Veröffentlichen“ | 15 (+1 bei Upload) | E2E bis zum Editor (`module.spec.js`) |
| T-USER-09 Veranstaltung erstellen | 2 | Wir-mittendrin › „Schnellstart“ › „Meine erste Veranstaltung“ › Titel › Datum › Beginn › Ende › „Weiter“ › Ort › „Entwurf anlegen und öffnen“ › Einführung schließen › „Veröffentlichen“ › „Veröffentlichen“ › Seite ansehen › „In den Kalender übernehmen“ | 14 | E2E bis zum Editor (`module.spec.js`); ICS-Download E2E |
| T-USER-07 Neue Box hinzufügen | 3 | Wir-mittendrin › „Startseite bearbeiten“ › Abschnitt wählen › „Abschnitt hinzufügen“ › Kategorie „Boxen“ › „Infobox“ › „Einfügen“ › Titel ändern › Text ändern › Symbol wählen › „Aktualisieren“ | 11 | – |
| T-USER-16 Box individuell gestalten | 4 | Box anklicken › Seitenleiste „Gestaltung dieser Box“ › Hintergrundfarbe wählen › Eckenradius erhöhen › „Aktualisieren“ | 5 | – |
| T-USER-17 Globale Einstellung wiederherstellen | 5 | Box anklicken › „Globale Einstellung verwenden“ › „Aktualisieren“ | 3 | – |
| T-USER-05 Slideshow erstellen | 6 | Wir-mittendrin › „Inhalte pflegen“ › „Seiten“ › „Über uns“ › Einfügen („+“) › „Slider“ › „Bilder wählen“ › vier Bilder anklicken › „Auswählen“ › Reihenfolge („Nach oben/unten“ je Position) › „Aktualisieren“ | 10 + Positionen | – |
| T-USER-20 Projektkarussell | 7 | Wir-mittendrin › „Startseite bearbeiten“ › „Abschnitt hinzufügen“ › Kategorie „Projekte, Termine und Team“ › „Projektkarussell“ › „Einfügen“ › „Aktualisieren“ | 7 | – |
| T-USER-22 Galerie erstellen | 8 | Wir-mittendrin › „Schnellstart“ › „Meine erste Bildergalerie“ › „Bilder wählen“ › sechs Bilder hochladen und wählen › „Auswählen“ › je Bild Beschreibung (6 Eingaben) › Darstellung wählen › „Entwurf anlegen und öffnen“ › „Veröffentlichen“ › „Veröffentlichen“ | 17 (+ Upload) | E2E bis zum Editor (`quick-start.spec.js`) |
