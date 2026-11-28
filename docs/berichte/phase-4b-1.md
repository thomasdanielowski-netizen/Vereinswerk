# Phasenbericht Phase 4b-1 – Verwaltung in wp-admin

| Feld | Wert |
|---|---|
| Phase | 4b-1 – Verwaltung (erster Teil der Bedienoberfläche, Plan §10, §10.1, §8.2; Freigabe 7) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-4b-verwaltung` (von `claude/phase-4a-ux-entwuerfe`) |
| Stand | Version **0.3.0**; CI grün (Lauf 46142502926) |
| Verfasst von | Claude (Projektteam) |
| Referenz | freigegebene UX-Entwürfe aus Phase 4a (Freigabe 6), `docs/berichte/phase-4a/` |
| Freigabe von 4b-1 | **erteilt** am 28.11.2026 (Freigabe 8: „4b-1 freigegeben, ADR-027 einverstanden, plane 4b-2“) |

> **Teststatus:** „Bestanden“ steht nur dort, wo ein Test tatsächlich gelaufen ist (lokal und in der CI).
> - **Emuliert:** Bildschirmbreiten, Browser-Engines Chromium, Firefox und WebKit in Playwright, Tastaturbedienung per Skript.
> - **Nicht durchgeführt:** deine Bewertung (T-MAN-UX-REVIEW), Nutzertests mit Menschen (folgen am Produkt nach 4b-2), Screenreader-Tests, echte Geräte.

---

## Kurzfassung

- **Die Verwaltung „Wir-mittendrin“ läuft im Produkt** – mit echten Daten, nach den freigegebenen Entwürfen:
  - Übersicht, Inhalte pflegen
  - Webseite gestalten: Designs, Farben und Schriften, Kopfbereich, Fußbereich, Navigation, Boxen
  - Webseite verwalten: Vereinsdaten, Module, Einstellungen, Werkzeuge
  - Hilfe
- **Sicher bedienbar:**
  - Jede Änderung landet zuerst in einem Entwurf, der sich nach zwei Sekunden selbst speichert.
  - Sichtbar wird erst, was du veröffentlichst.
  - Rückgängig, Gestaltungsversionen und Sicherungen machen alles umkehrbar.
  - Konflikte mit dem Website-Editor oder einer zweiten Person werden erkannt und verständlich aufgelöst.
- **Rechte serverseitig:** Redaktion, Autorinnen und Mitarbeitende sehen nur Übersicht, Inhalte und Hilfe; die übrigen Bereiche sind auf dem Server gesperrt (geprüft für vier Rollen).
- **Designwechsel nach Plan §8.2 vollständig getestet:**
  - alle Wechselrichtungen
  - Plugin aus/an
  - fremdes Theme und zurück
  - kein Datenverlust
- **Komplett auf Deutsch (Du-Form)** – 465 Texte im Verwaltungs-Bundle.
- **Für deine Testinstallation:**
  - Anleitung
  - ZIP-Pakete
  - Hilfs-Plugin mit Beispielinhalten

---

## 1. Umgesetzte Funktionen

### 1.1 Bildschirme

| Bildschirm | Funktion (Auszug) |
|---|---|
| Übersicht | aktives Design, Zähler, zuletzt bearbeitet, Entwürfe, Einrichtungsstand, „Fehlt noch“ (Impressum, Datenschutz, Logo, Kontakt, Bilder ohne Beschreibung, Kontrast; für die Verwaltung zusätzlich PHP, Maildienst, Suchmaschinen), Schnellaktionen; Hinweise und Bereiche ausblendbar mit Rückgängig |
| Designs | Steckbriefe, **echte Vorschau mit deinen Inhalten** (Computer/Tablet/Smartphone, schreibt nichts), Wechsel mit „Bleibt gleich / Ändert sich / wird wiederhergestellt“, Rückgängig, Option „Originalfarbe“ mit Kontrastampel, Zurücksetzen mit automatischer Sicherung |
| Farben und Schriften | Einsteiger: Farbsets (je Design geprüft) und Schriftpaare; Experte: 12 Farbrollen mit Kontrastampel; Vorschau, Veröffentlichen, Verwerfen; **Gestaltungsversionen** zum Wiederherstellen |
| Kopfbereich | Logo (Mediathek), Logo-Größe, Aufbau als Bildkacheln (Empfehlung des Designs zuerst), hervorgehobener Button, Fixierung; Experte: kompaktes Logo für Smartphone und Scrollen |
| Fußbereich | Aufbau als Bildkacheln, Link „Nach oben“ |
| Navigation | vereinfachter Menü-Editor auf dem tatsächlich angezeigten Menü: Seiten hinzufügen, Reihenfolge, Untermenü, Entfernen mit Rückgängig; Experte: eigene Links und voller Editor |
| Boxen und Abschnitte | globales Aussehen, Ecken und Innenabstand aller Karten; **Vererbungsanzeige**: Seiten mit eigener Gestaltung, mit Link zur Seite |
| Vereinsdaten, Module, Einstellungen | Formulare aus der Registry mit Entwurf; Modus-Vorgabe je Rolle |
| Werkzeuge | Design-Sicherungen wiederherstellen; Einstellungs-Sicherungen als Entwurf laden |
| Hilfe | durchsuchbare Anleitungen, Erklärung der Modi; auf jeder Einstellungsseite „Hilfe zu dieser Seite“ mit den fünf Fragen |
| Hülle | Kopfzeile (Logo, Design-Status mit Entwurfszähler, **Suche mit Synonymen** z. B. „Logo größer“, Einsteiger/Experte, Vorschau, „Alles veröffentlichen“ mit Zusammenfassung), Navigation nach Rechten, **Hinweisbereich für WordPress und andere Plugins**, Hinweis „X hat diese Seite ebenfalls geöffnet“, Warnung beim Verlassen mit ungespeicherten Änderungen |

### 1.2 Bildschirmfotos (Produkt, deutsch, Beispielinhalte, emuliert in Chromium)

Alle 22 Aufnahmen: `docs/berichte/phase-4b-1/`.

| Einsteiger, 1440 px | |
|---|---|
| ![Übersicht](phase-4b-1/uebersicht-einsteiger-1440.jpg) | ![Designs](phase-4b-1/designs-einsteiger-1440.jpg) |
| ![Farben und Schriften](phase-4b-1/farben-einsteiger-1440.jpg) | ![Kopfbereich](phase-4b-1/kopfbereich-einsteiger-1440.jpg) |
| ![Navigation](phase-4b-1/navigation-einsteiger-1440.jpg) | ![Boxen](phase-4b-1/boxen-einsteiger-1440.jpg) |
| ![Werkzeuge](phase-4b-1/werkzeuge-einsteiger-1440.jpg) | ![Hilfe](phase-4b-1/hilfe-einsteiger-1440.jpg) |

| Experte, 1440 px | Tablet und Smartphone |
|---|---|
| ![Farben, Experte](phase-4b-1/farben-experte-1440.jpg) | ![Übersicht, 768 px](phase-4b-1/uebersicht-einsteiger-768.jpg) |
| ![Kopfbereich, Experte](phase-4b-1/kopfbereich-experte-1440.jpg) | ![Übersicht, 390 px](phase-4b-1/uebersicht-einsteiger-390.jpg) |

### 1.3 Serverseite

**REST-Routen** (alle mit Rechteprüfung und `no-store`, Doku: `docs/entwickler/schnittstellen.md`):
- Übersicht und Arbeitsstand: `/cockpit`, `/cockpit/preferences`, `/drafts`, `/usage`
- Designs: `/designs/{slug}/summary`, `/designs/versions` (+ Wiederherstellen), `/designs/backups` (+ Wiederherstellen), Veröffentlichen mit `force` nach ausdrücklicher Wahl
- Einstellungen: `/settings/{bereich}/backups`, `/settings/{bereich}/restore`

**Weitere Bausteine:**
- **Rechte-Matrix** `Admin\Capabilities` mit Filter `wir_mittendrin_capability_map`; weiche Sperre `Admin\EditingLock` (Heartbeat)
- **Mediathek-Filter** „Bilder ohne Beschreibung“
- **Neue Einstellungen:**
  - `layout`: Logo-Größe, Fixierung, „Nach oben“, Kartenaussehen, Ecken, Innenabstand – wirksam über Klassen bzw. Tokens, pro Design gesichert
  - `organization.logo_compact`
  - `admin.mode_*` (Modus-Vorgaben je Rolle)
- **Design-Manifeste:**
  - Farbsets (in der CI auf Kontrast geprüft), Schriftpaare, „Empfohlen“
  - übersetzbare Texte (`manifest-strings.php`, CI-geprüft)

### 1.4 Dokumentation und Projektpflege

- **ADR-027** „Architektur der Verwaltungs-App“ (neu, vorgeschlagen)
- **Entwicklerhandbuch:** Kapitel Verwaltungs-App, Schnittstellen
- **Testinstallation:** `docs/testinstallation/README.md`
- **Referenzpfade (OE-08, teilweise):** `docs/tests/nutzertests/referenzpfade.md`
- **Backlog und Testkatalog:**
  - Backlog: 175 Einträge umgesetzt, 86 in Arbeit (Übersicht neu berechnet)
  - Testkatalog: Plugin-/Theme-Wechsel-Tests auch in 4b
- **CHANGELOG** 0.3.0

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| Eine App für alle fünf Unterseiten, Hash-Routen; WordPress-Menü eingeklappt, Admin-Leiste bleibt | Hülle und Suche nur einmal; volle Fläche (Q4) | ADR-027 Nr. 1 |
| Rechte aus einer Quelle, serverseitig erzwungen | Plan §17; Ausblenden ist nur Komfort | ADR-027 Nr. 2, PHPUnit, E2E |
| React-Kontext statt `@wordpress/data`-Store (**Abweichung vom Plan**) | weniger Code; Bildschirmdaten bleiben bei den Bildschirmen; nachrüstbar | ADR-027 Nr. 3 |
| Entwurf mit Autospeichern (2 s), Veröffentlichen nur per Klick; Vorschau zeigt auch Einstellungs-Entwürfe | Plan §10.1, A35.10/11 | ADR-027 Nr. 4 |
| Konflikte mit zwei bewussten Wegen; weiche Sperre statt harter Sperre | kein Datenverlust, keine Blockade kleiner Teams | ADR-027 Nr. 5 |
| Fremde Hinweise unverändert im eigenen Bereich | Sicherheits- und Update-Hinweise müssen sichtbar bleiben | ADR-027 Nr. 7 |
| „Fehlt noch“: eine Methode je Prüfung (**Abweichung**: Plan nannte eine Klasse je Prüfung) | kleine Prüfungen; Erweiterung über Filter | ADR-027 Nr. 8 |
| Einstellungs-Sicherungen werden als Entwurf geladen | nichts wird ungefragt veröffentlicht | ADR-027 Nr. 9 |
| Beispielinhalte als Hilfs-Plugin statt WordPress-Importdatei (**Abweichung**) | Die Importdatei hätte Bilder auf `localhost` verlinkt; das Plugin bringt die Bilder mit | `tools/testinstallation/` |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| PHPUnit | 75 Tests (neu: `AdminRestTest` mit 19): Rechte-Matrix für 5 Rollen, Übersicht, Einstellungen je Benutzer, Filter, Steckbriefe, Wechselzusammenfassung, Sicherungen (inkl. 10er-Grenze), erzwungenes Veröffentlichen, Verwendungsanzeige, Modus je Rolle, Entwurfszähler, weiche Sperre, Wiederherstellen in den Entwurf, Body-Klassen, „Nach oben“, kompaktes Logo | automatisiert |
| Vitest | 31 Tests (neu: Menü-Editor 7) | automatisiert |
| E2E (Chromium, Firefox, WebKit) | `admin.spec` 7, `admin-design.spec` 7, `admin-settings.spec` 6, `design-roundtrip.spec` 3, bestehende Specs angepasst | automatisiert, emuliert |
| Barrierefreiheit | axe und Überlauf: 15 Bildschirme × Einsteiger/Experte × 1440/1024/768/390 px = 120 Prüfungen; Dialog-Fokus, Escape, Fokus-Rückgabe | automatisiert, emuliert |
| T-VIS-ADMIN | 14 Bildschirme × 2 Modi × 1440/768 px gegen die CI-Baseline (veränderliche Angaben maskiert) | automatisiert, emuliert |
| Bestehende Prüfungen | Lint, PHPCS, PHPStan, Kontrast (inkl. Farbsets), Theme-/Plugin-Check, visuelle Designs, UX-Entwurf | automatisiert |
| Testinstallation | Hilfs-Plugin auf frisch aufgesetzter Seite installiert: 6 Seiten, 3 Beiträge, 9 Bilder, Menü angelegt | manuell durch Claude, lokal |
| T-MAN-UX-REVIEW, Nutzertests | – | **nicht durchgeführt** |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | **75 / 75 bestanden** |
| Vitest lokal | **31 / 31 bestanden** |
| E2E Chromium lokal | **36 / 36 bestanden**; Rundreise, Dialog und Warnung zusätzlich in Firefox und WebKit lokal grün |
| axe/Überlauf Verwaltung | **120 / 120** ohne schwere Verstöße und ohne Überlauf |
| CI Baseline | Lauf **46141801597** (Commit `f5f1260`): **alle Jobs grün**; visuelle Baseline neu erzeugt (56 neue Verwaltungsaufnahmen; 4 geänderte: `klarheit-404-*`, gewollt, weil „Nach oben“ jetzt in der Fußbereichsfläche steht) |
| CI Prüflauf | Lauf **46142502926** (Commit `bb377ff`) gegen die übernommene Baseline: **alle 17 Jobs grün** – PHPUnit (PHP 8.3/8.4/8.5), PHPCS/PHPStan (PHP 8.3–8.6), E2E Chromium/Firefox/WebKit, visuelle Prüfung der Designs und der Verwaltung (T-VIS-ADMIN), UX-Entwürfe, Lint/Unit/Build, Pakete mit Theme Check und Plugin Check, MariaDB-Vorschau |

**Abgleich mit den freigegebenen Entwürfen (T-VIS-ADMIN, Seite an Seite):**

| Bildschirm | Abweichung | Grund |
|---|---|---|
| Hülle | keine Entwurfsleiste „Ansehen als“ und keine nachgebildete WordPress-Leiste | im Produkt echte Rollen und echte Admin-Leiste |
| Hülle | Statusband „unveröffentlichter Entwurf“ über den Aktionen statt am Seitenanfang; der Zähler steht zusätzlich in der Kopfzeile | Nähe zu „Veröffentlichen“ |
| Übersicht | ohne „Nächste Termine“ | Termine kommen mit dem Modul (Phase 6) |
| Übersicht | Schnellaktionen „Neues Projekt“ und „Termin anlegen“ fehlen | Termine kommen mit dem Modul (Phase 6) |
| Übersicht | „Einrichtung fortsetzen“ fehlt | Assistent (4b-2) |
| Designs | Vorschau mit echter Webseite (iframe) statt Bild; zusätzlich Tablet | echte Vorschau |
| Farben und Schriften | Farbsets je Design; erstes Set heißt „Originalfarben“ | Daten aus den Manifesten |
| Kopfbereich | Logo-Größe auch im Expertenmodus als vier Stufen statt Pixel-Regler | einfacher, ohne Einheiten |
| Kopfbereich | Smartphone-Schema entfällt; „Vorschau“ zeigt die echte Seite | echte Vorschau ersetzt das Schema |
| Boxen | „Alle auf globale Einstellung zurücksetzen“ ersetzt durch Links zur Seite | Inhalte werden nicht aus der Verwaltung verändert (Rückgängig und Revision gibt es dort im Editor) |
| Hilfe | „Assistent erneut starten“ fehlt | Assistent folgt in 4b-2 |
| Editor-Bildschirme | Seitenaufbau, Vorlagen und Slideshow nicht Teil von 4b-1 | 4b-2 bzw. Phase 5 |

---

## 5. Gefundene und behobene Fehler

| Befund | Ursache | Behebung |
|---|---|---|
| Link „Nach oben“ unter der farbigen Fläche des Fußbereichs (visuelle Prüfung) | Einfügen vor `</footer>` statt in die Fußbereich-Gruppe | Einfügen innerhalb der Gruppe; PHPUnit prüft die Position |
| Meldungen mit „Rückgängig“ verdeckten Schaltflächen am Seitenende | feste Position unten mittig | Platz unter dem Inhalt (E2E fand es) |
| „Entwurf automatisch gespeichert“ erschien vor dem Speichern | Speicherzustand auf „Farben und Schriften“ nicht durchgereicht | echter Zustand aus `useDesigns` |
| „Hier bleiben“ verlor Eingaben | Bildschirm wechselte vor der Rückfrage | Klicks auf App-Links werden vorher abgefangen; auch mit Textknoten als Klickziel (WebKit) |
| Entwurfsband fehlte auf Einstellungsseiten | nicht eingebunden | in die gemeinsamen Aktionen aufgenommen |
| Umschalter (Modus, Fixierung) ohne klar erkennbare Auswahl | zu schwacher Kontrast der Auswahl | Rahmen in Akzentfarbe und fette Schrift |
| Neue Benutzer sahen eine andere Sprache als erwartet | Seitensprache Deutsch, Tests auf Englisch | Testbenutzer explizit auf Englisch; Produkt bleibt unverändert |
| Lint und Formatierung (CI-Lauf 46137752506) | neue Werkzeuge | behoben |

---

## 6. Verbleibende Einschränkungen

- **Nicht in 4b-1** (wie geplant):
  - Einrichtungsassistent, Schnellstart
  - Seitenaufbau-Erweiterungen, Vorlagenbibliothek, Vererbungs-Panel-Erweiterungen im Editor
  - Prüfungen vor dem Veröffentlichen
  - → **4b-2**
- **Abweichend vom Umsetzungsplan noch offen** (ehrlich nachgetragen, Vorschlag: 4b-2):
  - Typografie im Expertenmodus: Schriftgrößen, Zeilenhöhe, Laufweite (A17.20–24)
  - globale Layoutwerte: Inhaltsbreite, Abschnittsabstände, Button- und Bildstil, reduzierte Animation (A17.27–30, 34, 35, 37)
  - Kopfbereich: Seitentitel/Untertitel, Infoleiste, Kontakt, Social, Suche, Brotkrumen als Einstellung (A15.12–19, 22)
  - Reihenfolge der Fußbereich-Elemente (A16.23)
  - „Zeigen“ beim Wirkungsort öffnet die Vorschau, springt aber noch nicht zur Stelle
- **Aus Phase 3 weiter offen:**
  - mobiler Menü-Umbruch für Tradition (1200 px)
  - zweites Logo für dunkle Hintergründe (A15.10; das kompakte Logo ist umgesetzt)
- **Konflikte und gleichzeitige Bearbeitung:**
  - „Alles veröffentlichen“ in der Kopfzeile übernimmt Eingaben, die jünger als zwei Sekunden sind, noch nicht; die Schaltfläche auf der Seite schon.
  - Die Anzeige „X hat diese Seite geöffnet“ erscheint je nach Heartbeat-Intervall verzögert.
- **Menü-Editor:** nur Seiten-Links mit einer Untermenü-Ebene; andere Menüs bleiben unverändert und werden an den Website-Editor verwiesen.
- **Teststatus:** nur Chromium, Firefox und WebKit in Playwright; keine echten Geräte, kein Screenreader, keine Menschen.

---

## 7. Offene Anforderungen

| Bereich | Stand |
|---|---|
| A04.94–99, A08, E02 (Verwaltungsteil), E05 (ohne Assistent), E09, Q1.01–04, Q3.03–05, Q4.01–05 | umgesetzt, Abnahme ausstehend |
| A05, A06, A35, A39 | überwiegend umgesetzt; Rest siehe Abschnitt 6 bzw. 4b-2 |
| A15, A16, A17 | Verwaltungsteil teilweise; offene Punkte siehe Abschnitt 6 |
| A07 (Assistent, Schnellstart), A09, A10, E01, E03, E04 (Editor), Q1.05, Q5 (Editor) | 4b-2 |
| A01.06–08, Q5.08, A43 | Nutzertests mit Menschen (Runde 1 nach 4b-2) |

**Backlog gesamt:** 1087 offen · 86 in Arbeit · 175 umgesetzt · 214 abgenommen (von 1562).

---

## 8. Nächste Schritte (Phase 4b-2, nach deiner Freigabe)

1. **Einrichtungsassistent** (13 Schritte, überschreibt nichts, Seiten als Entwurf) und **Schnellstart** (erste Startseite, Unterseite, Beitrag, Navigation).
2. **Editor:**
   - Seitenaufbau mit Bibliothek statt Core-Inserter
   - **Vorlagenbibliothek** (Kategorien, Suche, Favoriten, eigene Vorlagen)
   - Vererbungs-Panel mit „betrifft N Elemente“
   - Prüfungen vor dem Veröffentlichen (Alternativtext, Überschriften, Kontrast)
   - Revisionen-Einstieg
3. **Nachträge aus Abschnitt 6**, falls du zustimmst: Typografie- und Layout-Einstellungen für Experten, weitere Kopfbereich-Optionen, Reihenfolge im Fußbereich, „Zeigen“ mit Sprung zur Stelle.
4. **Nutzertest-Runde 1 vorbereiten:**
   - Testleitfaden auf das Produkt anpassen
   - Startzustand als Hilfs-Plugin
   - Referenzpfade für alle Szenarien
   - Protokollvorlage

**Bitte prüfen und entscheiden:**
1. **Freigabe von 4b-1:** Probier die Verwaltung auf deiner Testinstallation aus (`docs/testinstallation/README.md`; die Pakete schicke ich dir mit diesem Bericht). Passt sie zu den freigegebenen Entwürfen?
2. **Nachträge (Abschnitt 6):** Sollen die offenen Experten-Einstellungen (Typografie, Layoutwerte, weitere Kopfbereich-Optionen) in 4b-2 mit hinein, oder in Phase 5 zusammen mit dem Seitenbaukasten?
3. **ADR-027:** Einverstanden mit der Architektur, insbesondere mit dem Verzicht auf den zentralen Store und der weichen statt harten Sperre?
4. **Freigabe für die Planung von 4b-2.**

---

## 9. Git-Commits (Branch `claude/phase-4b-verwaltung`)

| Commit | Inhalt |
|---|---|
| `32ae3d6` | Freigabe 7 dokumentiert |
| `c8c9151`, `ab59838` | Bedienbausteine übersetzbar, Referenzfotos 4a geschützt |
| `c90c990`, `fdadbe0` | Serverseite: Rechte, Übersicht, Verwendung, Steckbriefe, Wechselzusammenfassung, Sicherungen, Farbsets |
| `a56957d` | Kopf-/Fußbereich- und Karten-Einstellungen, kompaktes Logo, Modus je Rolle, Entwürfe, weiche Sperre, Einstellungs-Sicherungen |
| `6d57fca` | Verwaltungs-App (alle Bildschirme, Übersetzung) |
| `b233914` | Tests (E2E, axe, Rundreise, visuell), ADR-027, Schnittstellen, Testinstallation |
| `f5f1260` | Version 0.3.0, Befunde behoben, Backlog, Referenzpfade, Beispielinhalte, Bildschirmfotos |
| (dieser) | Baseline aus CI-Lauf 46141801597, Phasenbericht 4b-1 |
