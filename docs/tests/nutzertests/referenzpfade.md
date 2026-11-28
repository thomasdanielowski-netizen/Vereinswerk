# Referenzpfade der Nutzerszenarien (Soll-Schrittzahl, OE-08)

Stand: 28.11.2026 · Phase 4b-2 · Grundlage: Wir-mittendrin 0.4.0, Einsteigermodus, Webseite auf Deutsch, Start in der WordPress-Verwaltung (Dashboard). Startzustand nach [Testleitfaden](../../ux/testleitfaden.md): „Leer“ für Szenario 01, sonst „Beispielverein“.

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

## Übrige Szenarien (Runde 2)

T-USER-04, 05, 07, 09, 16, 17, 20 und 22 brauchen Module oder Komponenten der Phasen 5 und 6. Ihre Referenzpfade folgen mit diesen Phasen.
