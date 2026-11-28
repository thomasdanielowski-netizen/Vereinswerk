# Phasenbericht Phase 4b-2 – Einrichtung, Editor, Nutzertest-Vorbereitung

| Feld | Wert |
|---|---|
| Phase | 4b-2 – zweiter Teil der Bedienoberfläche (Plan §9, §9.1–9.3, §11, §20, §22; Freigaben 7 und 8) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-4b-einrichtung-editor` (von `claude/phase-4b-verwaltung`) |
| Stand | Version **0.4.0**; CI grün (Lauf 46153579814, Abschnitt 4) |
| Verfasst von | Claude (Projektteam) |
| Referenz | freigegebene UX-Entwürfe aus Phase 4a (Freigabe 6), Plan 4b-2 (Freigabe 8) |
| Freigabe von 4b-2 | **erteilt** am 28.11.2026 (Freigabe 9: „Schreibweise passt, 4b-2 freigegeben“) |
| Nachtrag | Seit 0.4.1 heißt das Produkt **„Wir-mittendrin“** (ADR-030, Bericht `umbenennung-wir-mittendrin.md`). Namen, Pfade und Paketnamen in diesem Bericht sind entsprechend angepasst; ausgeliefert wurden die 0.4.0-Pakete noch als `vereinswerk-*.zip`. |

> **Teststatus:** „Bestanden“ steht nur dort, wo ein Test tatsächlich gelaufen ist (lokal und in der CI).
> - **Emuliert:** Bildschirmbreiten und Geräte in Playwright (Chromium, Firefox, WebKit), Tastaturbedienung per Skript.
> - **Nicht durchgeführt:** Nutzertest-Runde 1 (vorbereitet, keine Protokolle), deine Bewertung (T-MAN-UX-REVIEW), Textprüfung (T-MAN-TEXT-REVIEW), Screenreader-Tests, echte Geräte.

---

## Kurzfassung

- **Einrichtungsassistent:** neun Bildschirme, die alle 13 Punkte abdecken.
  - überspringbar, „Später fortsetzen“, jederzeit erneut startbar
  - Bis „Einrichtung abschließen“ ändert sich an der Webseite nichts.
  - Danach: zuerst automatische Sicherung; vorhandene Seiten, Menüs und Startseite werden nie überschrieben; neue Seiten entstehen als Entwurf.
  - Inhalte entstehen in der Sprache der Webseite.
- **Schnellstart:** Startseite, Unterseite, Beitrag und Navigation in 2–4 Schritten bis zum Entwurf im Editor; danach eine kurze, abschaltbare Einführung.
- **Vorlagenbibliothek im Editor:**
  - 15 Abschnitte und 3 Startseiten, in allen vier Designs geprüft
  - Kategorien, Suche, Favoriten, „Zuletzt verwendet“, „Meine Vorlagen“
  - große Vorschau für Computer, Tablet und Smartphone im aktiven Design
  - Hinweis, wenn ein Modul fehlt
- **Seitenaufbau:**
  - Einfügen unter dem gewählten Abschnitt
  - „Als Vorlage speichern“
  - „Eine frühere Version wiederherstellen“
  - **Layoutschutz im Einsteigermodus** (Texte und Bilder bleiben bearbeitbar, am Inhalt ändert sich nichts)
- **Hinweise vor dem Veröffentlichen:** Bildbeschreibungen, Platzhalterbilder, Überschriften, Links ohne Ziel, PDF, Kontrast, lange Absätze – sie blockieren nie. Dazu Bildhinweise direkt am Bild.
- **Vererbung:** „Elemente mit diesem Stil: N (auf M Seiten)“; der Link aus „Boxen“ führt jetzt direkt zum Element.
- **Nutzertest-Runde 1 vorbereitet:**
  - Leitfaden mit 10 Aufgaben für 14 Szenarien, Protokollbogen, Auswertung
  - Referenzpfade (Soll-Schritte) für alle 14 Szenarien, die neuen davon per E2E-Test belegt
  - Startzustands-Werkzeug („Leer“ / „Beispielverein“)
  - Status: **nicht durchgeführt**
- **Fehler gefunden und behoben**, darunter zwei aus früheren Phasen (siehe Abschnitt 5).

---

## 1. Umgesetzte Funktionen

### 1.1 Einrichtung und Schnellstart

| Bereich | Funktion |
|---|---|
| Einrichtungsassistent (A07.01–19, E05.08) | Euer Verein (Name, Kurzbeschreibung, optional als Titel) · Logo · Design (mit Vorschau) · Farben und Schrift · Kontakt · Seiten (vorhandene werden erkannt: „verwenden“ oder „zusätzlich neu“; Impressum und Datenschutz Pflicht; „Mit Beispieltexten füllen“) · Navigation (vorhandenes Menü ergänzen oder in Ruhe lassen) · Startseite (behalten oder neu als Entwurf mit einem von 3 Aufbauten) · Zusammenfassung mit Vorschau · Ergebnisliste mit Links zu den neuen Entwürfen |
| Einstieg | Karte in der Übersicht („Einrichtung starten“ / „fortsetzen, Schritt X von 9“ / „erneut starten“), einmaliger Hinweis nach der Theme-Aktivierung, Hilfe; keine Umleitung |
| Neue Startseite | entsteht als Entwurf und wird **beim Veröffentlichen** zur Startseite (E01.16) |
| Schnellstart (A07.20, 21, 23, 29, 30) | Vollbild-Abläufe mit Schrittanzeige; Ende im Editor mit Seitenaufbau und einmaliger Einführung |
| Webseite gestalten | neue Einträge „Startseite“ (öffnet sie im Seitenaufbau) und „Seitenlayouts“ (Bibliothek als Übersicht, „Seite damit anlegen“) |

### 1.2 Editor

| Bereich | Funktion |
|---|---|
| Vorlagenbibliothek (E03, A09.01/02) | eigenes Fenster statt Core-Inserter; Vorschauen rendern erst, wenn sie sichtbar werden; Suche über Name, Beschreibung, Einsatz, Suchbegriffe (Umlaute egal); Einfügen in 1–2 Klicks |
| Startsatz der Vorlagen | Banner (3), Text und Bild (3), Karten (3), Zahlen (2), Zitate und Hinweise (2), Aufrufe (2, davon Spendenaufruf mit Bankverbindung aus den Vereinsdaten), Startseiten (3); eigene Platzhalterbilder, keine fremden Hosts; Texte englisch/deutsch |
| Seitenaufbau (E01) | wie Phase 2 plus Bibliothek, „Als Vorlage speichern“, Revisionen-Einstieg, Layoutschutz-Schalter; Abschnittsnamen aus den Vorlagen |
| Vererbung (E04) | Verwendungszahl je Stil im Panel, Link „Global ändern“; Sprung aus „Boxen“ wählt das Element aus |
| Vor dem Veröffentlichen (A29.25–27, A14.32) | eigenes Feld im Veröffentlichen-Dialog, je Hinweis „Zeigen“ |
| Bildhinweise (A14.31) | am Bild-Block: große Datei, zu klein für volle Breite, PNG-Foto |
| Website-Editor (Q1.05) | Meldung bei offenem Wir-mittendrin-Entwurf mit Link zur Verwaltung |
| Einsteigermodus | Seitenaufbau öffnet sich bei Seiten von selbst; keine allgemeine WordPress-Begrüßung |

### 1.3 Bildschirmfotos (Produkt, deutsch, Beispielverein, emuliert in Chromium)

Alle 17 Aufnahmen: `docs/berichte/phase-4b-2/`.

| | |
|---|---|
| ![Übersicht mit Einrichtung](phase-4b-2/01-uebersicht-einrichtung.jpg) | ![Assistent: Euer Verein](phase-4b-2/02-assistent-verein.jpg) |
| ![Assistent: Seiten](phase-4b-2/04-assistent-seiten.jpg) | ![Assistent: Zusammenfassung](phase-4b-2/06-assistent-zusammenfassung.jpg) |
| ![Schnellstart](phase-4b-2/07-schnellstart.jpg) | ![Seitenlayouts](phase-4b-2/09-seitenlayouts.jpg) |
| ![Seitenaufbau](phase-4b-2/11-editor-seitenaufbau.jpg) | ![Vorlagenbibliothek](phase-4b-2/12-bibliothek.jpg) |
| ![Vorschau Smartphone](phase-4b-2/13-bibliothek-vorschau-smartphone.jpg) | ![Vor dem Veröffentlichen](phase-4b-2/14-vor-dem-veroeffentlichen.jpg) |
| ![Vererbung](phase-4b-2/15-vererbung-verwendung.jpg) | ![Einführung](phase-4b-2/16-einfuehrung.jpg) |

Die Vorlagen in allen vier Designs (Ganzseiten, 1440 und 390 px) liegen als CI-Artefakt „designs-ganzseiten“ (Ordner `vorlagen/`) vor.

### 1.4 Serverseite

- **REST** (Doku: `docs/entwickler/schnittstellen.md`): `/setup`, `/setup/restart`, `/setup/finish`, `/quickstart/startseite|seite|beitrag|navigation|pages`, `/library`
- **Klassen:**
  - `Admin\Assistant`: Zustand, Vorbelegung, Abschluss
  - `Admin\QuickStart`
  - `Editor\PatternLibrary`: Kategorien, Metadaten, Modulsperre, Favoriten-Meta, Auflösen von Vorlagenverweisen
- **Neue Erweiterungspunkte:**
  - Filter `wir_mittendrin_pattern_library`
  - Aktion `wir_mittendrin_setup_finished`
  - Option `wir_mittendrin_setup`
  - Benutzer-Meta `wir_mittendrin_library`
  - Post-Meta `_wir_mittendrin_setup_page`, `_wir_mittendrin_front_candidate`
- **Sprache:** Inhalte in der Sprache der Webseite (`switch_to_locale`); das Theme lädt dazu seine Übersetzung beim Sprachwechsel nach.

### 1.5 Nutzertest-Runde 1 (vorbereitet)

| Unterlage | Ort |
|---|---|
| Leitfaden (10 Aufgaben, 14 Szenarien, Einwilligung, Ablauf 60–75 min) | `docs/ux/testleitfaden.md` |
| Protokollbogen mit Soll-Schritten | `docs/tests/nutzertests/protokoll-vorlage.md` |
| Ablage und Auswertungstabelle | `docs/tests/nutzertests/runde-1/README.md` |
| Referenzpfade (OE-08) für alle 14 Szenarien | `docs/tests/nutzertests/referenzpfade.md`, E2E `referenzpfade.spec.js` |
| Startzustand „Leer“ / „Beispielverein“ | Hilfs-Plugin, Werkzeuge › Wir-mittendrin-Startzustand (nur außerhalb von `production`, löscht nur markierte Test- und Assistentinhalte) |

### 1.6 Dokumentation und Projektpflege

- **ADRs:**
  - neu: **ADR-028** „Einrichtungsassistent und Schnellstart“, **ADR-029** „Vorlagenbibliothek, Layoutschutz, Vererbungsanzeige, Hinweise“ (beide vorgeschlagen)
  - fortgeschrieben: ADR-016, ADR-019
- **Freigabe 8** dokumentiert (inklusive Verschiebung von 33 Experteneinstellungen nach Phase 5).
- **Backlog:**
  - 78 Einträge umgesetzt, 95 in Arbeit, 175 aus 4b-1 abgenommen
  - Übersicht und Teststatus der Matrix neu berechnet
- **Testkatalog:** Schnellstart-Umfang je Phase, Assistent „9 Bildschirme / 13 Punkte“, Zählung 22 Szenarien.
- **Weitere Dokumente:**
  - `schnittstellen.md`
  - Testinstallation 0.4.0
  - CHANGELOG 0.4.0

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| Assistent speichert nur einen Zustand; erst „Abschließen“ ändert die Webseite, nach einer Sicherung | Abbrechen ist folgenlos; nichts wird ungefragt veröffentlicht | ADR-028 Nr. 1–2 |
| Bei offenem Entwurf der Vereinsdaten kommen die Angaben in diesen Entwurf, ohne zu veröffentlichen | fremde Entwurfsänderungen dürfen nicht mitveröffentlicht werden | ADR-028, PHPUnit |
| Neue Startseite wird erst beim Veröffentlichen zur Startseite | sonst sähen Besucher eine leere Startseite | ADR-028, E2E |
| Inhalte in der Sprache der Webseite | Seiten einer deutschen Webseite sollen deutsch sein, auch wenn die Verwaltung englisch eingestellt ist | ADR-028 Nr. 3, PHPUnit |
| Vorlagen als Core-Muster, Metadaten daneben | keine doppelte Datenhaltung; funktioniert auch im Website-Editor und ohne Wir-mittendrin-Code | ADR-029 Nr. 1 |
| Eigenes Bibliotheksfenster statt Core-Inserter | Favoriten, Einsatzbeispiele, Modulsperre, laienverständlich (E03) | ADR-029 Nr. 2 |
| Layoutschutz über den Bearbeitungsmodus des Editors | keine Änderung am gespeicherten Inhalt; nur im Einsteigermodus, dort abschaltbar; im Expertenmodus nie | ADR-029 Nr. 5, E2E |
| Hinweise vor dem Veröffentlichen blockieren nie | Vereinsalltag darf nicht blockiert werden (Q5) | ADR-029 Nr. 7 |
| Verwendungszahlen als Startdaten des Editors statt eigener Route `/usage/style` (**Abweichung vom Plan**) | eine Anfrage weniger; Stand beim Öffnen des Editors genügt | ADR-029 Nr. 6 |
| Pixelvergleich der Vorlagen bei 390 px, bei 1440 px Sichtprüfung über Ganzseiten-Aufnahmen (**Abweichung**) | Baseline bleibt klein (60 Bilder, 2,9 MB statt rund 12 MB) | `tests/visual/patterns.visual.js` |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| PHPUnit | 86 Tests (neu: `AssistantTest` mit 11): Rechte der neuen Routen für vier Rollen, Zustand ohne Wirkung auf die Webseite, Abschluss mit Sicherung und Entwürfen, nichts überschrieben, Menü ergänzen/behalten, übersprungene Schritte, offener Gestaltungsentwurf, Sprache der Webseite, Schnellstart, Bibliothek (Metadaten, Reihenfolge, Modulsperre, Favoriten-Bereinigung, Vorlagenverweise), Aktivierung | automatisiert |
| Vitest | 50 Tests (neu: `checks.test.js` 12, `library-model.test.js` 7) | automatisiert |
| E2E neu (Chromium, Firefox, WebKit) | `setup-assistant` (1, alle 9 Schritte), `quick-start` (5), `library` (3), `editor-help` (5: Hinweise vor dem Veröffentlichen, Sprung aus Boxen, Website-Editor, Revisionen-Einstieg, Layoutschutz), `referenzpfade` (4) | automatisiert, emuliert |
| E2E angepasst | `admin.spec` (Navigation inkl. neuer Bereiche), `a11y.spec` (neue Bildschirme) | automatisiert, emuliert |
| Barrierefreiheit | axe und Überlauf: 23 Bildschirme × Einsteiger/Experte × 1440/1024/768/390 px = 184 Prüfungen; Bibliotheksfenster: Escape schließt, Fokus kehrt zurück | automatisiert, emuliert |
| T-VIS-PATTERNS | 15 Abschnitte × 4 Designs: Pixelvergleich bei 390 px, Überlauf, axe und fremde Hosts bei 1440 und 390 px | automatisiert, emuliert |
| T-VIS-ADMIN | 18 Bildschirme × 2 Modi × 1440/768 px | automatisiert, emuliert |
| Bestehende Prüfungen | Lint, PHPCS, PHPStan, Kontrast, Theme- und Plugin-Check, Paketbau, visuelle Designs, UX-Entwurf, Projektprüfungen | automatisiert |
| Startzustand | „Leer“ und „Beispielverein“ lokal hergestellt; „Über uns“ mit früherer Version | manuell durch Claude, lokal |
| Nutzertest-Runde 1, T-MAN-UX-REVIEW, T-MAN-TEXT-REVIEW, Screenreader, echte Geräte | – | **nicht durchgeführt** |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | **86 / 86 bestanden** |
| Vitest lokal | **50 / 50 bestanden** |
| E2E lokal | neue Specs in Chromium, Firefox und WebKit grün; Chromium-Gesamtlauf grün (nach Bereinigung lokaler Testreste) |
| axe/Überlauf Verwaltung | **184 / 184** ohne schwere Verstöße und ohne Überlauf (lokal) |
| T-VIS-PATTERNS lokal | Überlauf, axe, fremde Hosts in 4 Designs × 2 Breiten **ohne Befund** |
| CI Baseline | Lauf **46150813882** (Commit `ff5d46b`, `[visual-baseline]`): **alle 16 Jobs grün** – PHPUnit (PHP 8.3/8.4/8.5), PHPCS/PHPStan (PHP 8.3–8.6), E2E Chromium/Firefox/WebKit, Lint/Unit/Build, Paketbau mit Theme- und Plugin-Check, visuelle Prüfung (Baseline neu: 76 neue Aufnahmen, 36 geänderte Verwaltungsaufnahmen wegen neuer Navigationseinträge und Schaltflächen; Aufnahmen der Webseiten unverändert), UX-Entwurf, MariaDB-Vorschau |
| CI Prüflauf 1 | Lauf **46151699311** (Commit `022c528`): **13 von 16 Jobs grün, E2E in allen drei Engines rot.** Ursache war ein **Produktfehler**, den der neue Layoutschutz-Test aufgedeckt hat: Wer den Schalter „Abschnitte vor Layoutänderungen schützen“ einmal umgelegt hatte, behielt den Schutz auch nach dem Wechsel in den Expertenmodus. Der folgende Test `editor-modes` fand deshalb dort keinen Abstandsregler. Behoben: Der Schutz gilt nur im Einsteigermodus, der Schalter erscheint nur dort. Der Layoutschutz-Test prüft jetzt den Wechsel in den Expertenmodus mit (ohne die Korrektur nachweislich rot). Außerdem lief `admin.spec.js` „Suche findet Einstellungen“ in Firefox erst im zweiten Versuch grün (instabil, beobachten). |
| CI Prüflauf 2 | Lauf **46152719272** (Commit `aa495ac`): **15 von 16 Jobs grün**, E2E in Chromium, Firefox und WebKit grün. Rot war nur die Formatprüfung (Prettier) im neuen Testabschnitt; korrigiert. |
| Korrektur 28.11.2026 | Die CI hat **16** Jobs, nicht 17 wie zuerst angegeben (auch in den Berichten 4a und 4b-1 korrigiert). An den Ergebnissen ändert das nichts: Es waren jeweils alle Jobs grün. |
| CI Prüflauf 3 | Lauf **46153579814** (Commit `ea5d705`): **alle 16 Jobs grün** – PHPUnit (PHP 8.3/8.4/8.5), PHPCS/PHPStan (PHP 8.3–8.6), E2E Chromium/Firefox/WebKit, Lint/Unit/Build, Paketbau mit Theme- und Plugin-Check, visuelle Prüfung gegen die übernommene Baseline, UX-Entwurf, MariaDB-Vorschau. (Der Commit enthielt versehentlich einen lokalen Symlink `node_modules`; im folgenden Commit entfernt, ohne Einfluss auf den Lauf.) |

**Abgleich mit den freigegebenen Entwürfen (Seite an Seite):**

| Bildschirm | Abweichung | Grund |
|---|---|---|
| Assistent | Seiten „Projekte“ und „Termine“ fehlen in der Auswahl | brauchen die Module (Phase 6) |
| Assistent | Schritt „Navigation“ zeigt bei vorhandenem Menü die Wahl „ergänzen / unverändert lassen“ | vorhandene Menüs werden nie ersetzt (A07.19) |
| Assistent | Zusammenfassung mit Ergebnisliste und Links zu den Entwürfen statt „Startseite ist veröffentlicht“ | neue Seiten sind Entwürfe; nichts wird automatisch veröffentlicht |
| Assistent | Vorschau zeigt das gewählte Design mit den veröffentlichten Inhalten, Farbset und Logo noch nicht | Vorschau ohne Schreibzugriff (ADR-028) |
| Bibliothek | zusätzlich Favoriten, „Zuletzt verwendet“, „Meine Vorlagen“, Startseiten; Live-Vorschau statt Bild | E03 vollständig |
| Seitenaufbau | zusätzlich „Als Vorlage speichern“, Revisionen-Einstieg, Layoutschutz-Schalter | E01.12, A35.07, A06.10 |
| Schnellstart, Hinweise vor dem Veröffentlichen, Bildhinweise | kein Entwurf in 4a; im Stil der freigegebenen Bildschirme gebaut | – |

---

## 5. Gefundene und behobene Fehler

| Fehler | Fundstelle | Status |
|---|---|---|
| Bibliothek fügte beim ersten Öffnen leere Abschnitte ein (Zwischenspeicher nach Name, Inhalte noch nicht geladen) | E2E `library` | behoben |
| Bibliothek fügte Blöcke mit denselben IDs wie die Vorschau ein | E2E `library` | behoben (Klonen) |
| **Aus 4b-1:** Der Link aus „Boxen“ öffnete die Seite, wählte das Element aber nicht aus | E2E `editor-help` | behoben |
| **Aus Phase 2:** Der Seitenaufbau öffnete sich im Einsteigermodus nicht zuverlässig (Beitragstyp beim Laden noch unbekannt) | E2E `referenzpfade` | behoben |
| Inhalte entstanden in der Sprache der angemeldeten Person; das Theme lud seine Übersetzung beim Sprachwechsel nicht nach; Vorlagentexte blieben in der Sprache der ersten Abfrage | Handtest, PHPUnit | behoben |
| Offener Entwurf der Vereinsdaten wurde immer angenommen | PHPUnit | behoben |
| Startseiten-Aufbauten erschienen als WordPress-Startmuster (doppelte Abfrage bei neuen Seiten) | Handtest | behoben |
| Hinweis im Website-Editor in der Übersicht unsichtbar | E2E | behoben (Snackbar) |
| Seitenlayouts: sichtbarer Text nicht Teil des zugänglichen Namens | axe | behoben |
| Eine neue Übersetzung hätte einen Text aus 4b-1 geändert („Eine frühere Version wiederherstellen“) | Durchsicht | behoben (Text aus 4b-1 bleibt) |

---

## 6. Verbleibende Einschränkungen

- **Nicht in 4b-2** (wie geplant):
  - Experteneinstellungen (Freigabe 8) → Phase 5
  - voller Mustersatz, statische Vorschaubilder, Abschnittsoptionen → Phase 5
  - Schnellstarts für Galerie (Phase 5) sowie Projekt, Veranstaltung, Vorstand, Spende und Kontakt (Phase 6)
- **Abweichend vom Umsetzungsplan noch offen:**
  - Hinweis zu Bildgröße beim Hochladen in der Mediathek (am Bild-Block vorhanden)
  - Links der Kontexthilfe zu Handbuchkapiteln (A39.10)
  - Wir-mittendrin-Kategorien im Core-Inserter stehen nicht zuerst (WordPress sortiert sie selbst; die eigene Bibliothek ist der vorgesehene Weg)
  - T-E2E-MEDIA-HINTS nur als Logiktest (Vitest), nicht mit einer echten großen Datei im Browser
- **Offene 4b-Einträge außerhalb des Plans 4b-2** (Vorschlag: Phase 5, siehe Abschnitt 8):
  - Mobile Navigation A15.23–32 und zweites Logo für dunkle Hintergründe A15.10 (Phase-3-Restpunkte)
  - einzelne Elemente im Fußbereich A16.09–22
  - Schieberegler mit Zahlenfeld A05.38
  - Überschreibbare Eigenschaften „Button-Stil“ und „Slideshow“ E04.10/12
- **Beobachtung aus den Ganzseiten-Aufnahmen:** Im Design „Tradition“ steht „Nach oben“ unterhalb der farbigen Fußbereichsfläche (in 4b-1 so in die Baseline übernommen) → Vorschlag: mit dem Fußbereich in Phase 5.
- **Seitenaufbau:**
  - Die Beispielinhalte aus Phase 3 tragen noch keine Abschnittsnamen („Gruppe“); Vorlagen aus der Bibliothek schon.
  - Im geschützten Abschnitt lassen sich keine neuen Blöcke einfügen, solange der Layoutschutz an ist.
- **Teststatus:** nur Playwright-Engines; keine Menschen, keine echten Geräte, kein Screenreader. Nutzertest-Runde 1 **nicht durchgeführt**.

---

## 7. Offene Anforderungen

| Bereich | Stand |
|---|---|
| A07 (ohne .13, .16, .22, .24–.28), E01 (ohne .15), E03 (ohne .02), E04.01–09/11/13–15, A03.39, A05.05/09/10, A06.09/10, A14.32, A29.25/27, A35.07, A39.14, E02.11/12, E05.08, Q1.05 | umgesetzt, Abnahme ausstehend |
| A07.13, A07.16, A09.01/02, A10.01/02, A14.31, A29.26, E03.02, A44.23/24, Q5.08 | teilweise (Rest Phase 5/6/7 bzw. Text- und Nutzertest) |
| A43.31–43, E11.02–10, A01.06–08, Q5.08 | Nutzertest-Runde 1 vorbereitet, **nicht durchgeführt** |
| A15.10, A15.23–32, A16.09–22, A05.38, E04.10/12, A39.10 | offen (Vorschlag Phase 5) |

**Backlog gesamt:** 1000 offen · 95 in Arbeit · 78 umgesetzt · 389 abgenommen (von 1562).

---

## 8. Nächste Schritte (nach deiner Freigabe)

1. **Nutzertest-Runde 1 durchführen:**
   - 3–5 Vereinsmitglieder ohne Vorkenntnisse, nach Leitfaden, auf der Testinstallation mit 0.4.0
   - Ich werte die Protokolle aus und lege Befunde als Backlog-Einträge an.
2. **Phase 5 (Seitenbaukasten) planen.** Laut Freigabe 7 darf sie parallel zur Runde 1 beginnen. Sie bekäme:
   - voller Mustersatz, Seitenvorlagen, 6 Startseiten
   - Hero, Boxen, Slider, Galerie
   - die Experteneinstellungen aus Freigabe 8 und – wenn du zustimmst – die Restpunkte aus Abschnitt 6

**Bitte prüfen und entscheiden:**
1. **Freigabe von 4b-2:** Probier Assistent, Schnellstart, Bibliothek und Seitenaufbau auf deiner Testinstallation aus (ZIP-Pakete 0.4.0 schicke ich dir mit diesem Bericht; am besten mit dem Startzustand „Leer“ beginnen). Passt es zu den Entwürfen und zu deinem Bild?
2. **Restpunkte nach Phase 5:** Sollen mobile Navigation, zweites Logo, Fußbereich-Elemente, Schieberegler mit Zahlenfeld und die beiden Vererbungs-Eigenschaften (Abschnitt 6) mit in Phase 5?
3. **ADR-028 und ADR-029:** Einverstanden, insbesondere mit „Assistent ändert erst beim Abschließen etwas“ und dem Layoutschutz über den Bearbeitungsmodus?
4. **Nutzertest-Runde 1:** Wer führt sie durch, und bis wann? Darf ich parallel Phase 5 planen?

---

## 9. Git-Commits (Branch `claude/phase-4b-einrichtung-editor`)

| Commit | Inhalt |
|---|---|
| `e6226c8` | Freigabe 8 dokumentiert (4b-1 abgenommen, ADR-027 entschieden, Experteneinstellungen nach Phase 5) |
| `d2db557` | Startsatz der Vorlagen, Register, Einrichtungsassistent, Schnellstart |
| `22d0214` | Vorlagenbibliothek im Editor, Seitenaufbau, Einführung, Verwendungsanzeige |
| `3cea9bc` | Prüfungen vor dem Veröffentlichen, Bildhinweise, Startseite und Seitenlayouts, Hinweis im Website-Editor, PHPUnit und Vitest |
| `f25ef7a` | E2E-Tests, Fehler aus den Tests behoben |
| `3eb2c78` | Nutzertest-Runde 1 vorbereitet, Seitenaufbau öffnet sich zuverlässig |
| `ff5d46b` | Version 0.4.0, visuelle Prüfung der Vorlagen, neue Bildschirme in T-VIS-ADMIN |
| `022c528` | Baseline, Layoutschutz-Test, Doku, ADR-028/029, Backlog, Bericht 4b-2 |
| (dieser) | Layoutschutz wirkt nur im Einsteigermodus (Fehler aus CI-Prüflauf 1), Test erweitert, ZIPs neu gebaut |
