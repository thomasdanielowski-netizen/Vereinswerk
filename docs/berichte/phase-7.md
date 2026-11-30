# Phasenbericht Phase 7 – Demoinhalte und Migration

| Feld | Wert |
|---|---|
| Phase | 7 – Demoinhalte und Migration (Plan §22; Plan Phase 7 mit Freigabe 14: Demos je Design, Feinschliff Tradition, Mapping der Referenzseite, Import und Export) |
| Zeitraum | 29.11.2026 |
| Branch | `claude/phase-7-demos` (von `claude/phase-6b-formulare` mit dem Importpaket aus `claude/migration-wir-mittendrin`) |
| Stand | Version **0.9.0**; CI-Lauf **46273668244** (Baseline neu, danach drei Befunde behoben) und Prüflauf **46277270037**: **17 von 17 Jobs grün**; Abschlusslauf **46299236219**: **17 von 17 Jobs grün** (Abschnitt 4) |
| Verfasst von | Claude (Projektteam) |
| Freigabe | **erteilt (Freigabe 15, 30.11.2026)**; Entscheidungen in `docs/projekt/ergaenzungen-freigaben.md`, Abschnitt „Freigabe 15 und Freigabe 18“ |

> **Hinweis zum Teststatus:** Alle Tests in diesem Bericht sind automatisiert. Sie liefen lokal (PHP 8.3, SQLite) und in der CI in nachgebildeten Browsern (Chromium, Firefox, WebKit), also „emuliert“. Es gab keine Tests mit Menschen, keine Screenreader und keine echten Geräte. Die Bewertungsbögen der Designs hat Claude **vorausgefüllt**; die Bewertung triffst du. Die Live-Seite www.wir-mittendrin.de wurde in Phase 7 **nicht** erneut abgerufen; verglichen wurde mit den gespeicherten Messwerten aus Phase 1b.

---

## Kurzfassung

- **Vier Demo-Webseiten**, eine je Design, jede ein erfundener Verein mit 15–16 Seiten, 3 Beiträgen, Terminen, Projekten, Team, Partnern, 2 Formularen und 32–33 Bildern. Die Fotos stammen aus dem WordPress-Fotoverzeichnis (CC0), mit Quelle je Bild. Wo kein passendes Foto da war, gibt es beschriftete Platzhalter.
- **Demo sicher importieren und entfernen** (ADR-021): Jeder Eintrag trägt Kennzeichen und Fingerabdruck. Entfernt wird nur, was unverändert ist und nirgends sonst verwendet wird. Vorher siehst du eine Vorschau. Inhalte kommen in den Papierkorb, Bilder erst nach zweiter Bestätigung. Ein Prüflauf über alle vier Demos (Import, Editor, Entfernen) fand **keine Reste**.
- **Import und Export** der Einstellungen, eines Designs oder eigener Muster als Datei: mit Prüfsumme, Vorschau, „Zusammenführen“ und Sicherung vor jedem Import.
- **Tradition näher an der Referenz:** Der Vergleich mit 16 Messpunkten auf 9 Seiten in 4 Breiten ergab 354 Abweichungen am Anfang und **32 am Ende, alle begründet**. Drei davon sind Vorschläge zur Entscheidung (A17–A19).
- **Ganzseiten-Abnahme:** 4 Designs × 19 Seitentypen × 4 Breiten, automatisch geprüft (Überlauf, fremde Hosts, kaputte Bilder, axe, eine H1) und in der CI als Bildvergleich. Die Bewertungsbögen sind vorausgefüllt.
- **Restpunkte:**
  - responsive Werte nur im Expertenmodus (A06.15);
  - lange Links brechen um;
  - „Uhr“ nur beim 24-Stunden-Format;
  - Weiterleitungen als CSV im Importpaket;
  - Unterlagen der Nutzertests auf 0.9.0.
- **Neu gefunden beim Bericht:** Das Hauptmenü bricht in drei Demos in eine zweite Zeile um (OE-11, Abschnitt 6). Das ist nicht behoben; dafür braucht es eine Gestaltungsentscheidung.
- **Offen:** Bewertung der Designs, Nutzertests Runde 1 und 2, Screenreader, echte Geräte, Staging beim Verein.

---

## 1. Umgesetzte Funktionen

### 1.1 Demo-Webseiten (Startseite, links 1440 px, rechts 390 px; lokale Aufnahmen einer frischen Installation, emuliert in Chromium)

| Bild | Inhalt |
|---|---|
| ![Gemeinschaft](phase-7/01-demo-gemeinschaft.jpg) | **Gemeinschaft** – Nachbarschaftsverein Beispielstadt-Süd e. V.: Feste, Nachbarschaftshilfe, Gemeinschaftsgarten; Startseite mit Terminen im Mittelpunkt |
| ![Lebensfreude](phase-7/02-demo-lebensfreude.jpg) | **Lebensfreude** – Kinderkultur Beispielstadt e. V.: Theatergruppen, Ferienprogramm, Musikwerkstatt; bildstarke Startseite mit Stimmen |
| ![Klarheit](phase-7/03-demo-klarheit.jpg) | **Klarheit** – Förderverein Bürgerstiftung Beispielstadt e. V.: Förderbereiche, Transparenz, FAQ, Berichte |
| ![Tradition](phase-7/04-demo-tradition.jpg) | **Tradition** – Miteinander im Haus Beispielhof e. V.: Aufbau wie www.wir-mittendrin.de mit erfundenen Texten und gekennzeichneten Platzhalterbildern |

- **Seiten je Demo:**
  - Start, Über uns, Projekte (Übersicht und 3 Projekte), Aktuelles (3 Beiträge), Termine (Kalender);
  - Mitmachen mit Formular, Kontakt mit Formular, Spenden mit Spendenbox, Vorstand, Partner;
  - Galerie, FAQ, Downloads mit PDF-Beispielen, Impressum, Datenschutz;
  - bei Tradition zusätzlich „Haus Beispielhof“.
- **Bilder:**
  - je Set höchstens 2 MB (WebP);
  - Alternativtexte von Hand geschrieben;
  - Quellen und Lizenzen in `demo/<set>/medien/LIZENZEN.md` und `docs/projekt/lizenzen.md`;
  - Personen auf Teamseiten nur als Platzhalter mit leerem Alternativtext.

### 1.2 Verwaltung

| Bild | Inhalt |
|---|---|
| ![Werkzeuge](phase-7/05-werkzeuge-demo-webseiten.jpg) | Webseite verwalten › Werkzeuge › **Demo-Webseiten**: je Design ein Verein mit kurzer Beschreibung |
| ![Import-Dialog](phase-7/06-demo-import-dialog.jpg) | Vor dem Import: was angelegt wird, dass nichts überschrieben wird und dass Änderungen beim Entfernen stehen bleiben |
| ![Importiert](phase-7/07-demo-importiert.jpg) | Nach dem Import: „72 Einträge, davon 1 von dir geändert“ und „Entfernen …“ |
| ![Vorschau](phase-7/08-demo-entfernen-vorschau.jpg) | **Vorschau vor dem Entfernen:** unveränderte Einträge kommen in den Papierkorb; stehen bleiben „Über uns“ (von dir geändert) und die Seiten, auf die sie verlinkt |
| ![Import und Export](phase-7/09-import-export.jpg) | Webseite verwalten › **Import und Export**: Einstellungsbereiche wählen, Design oder eigene Muster als Datei sichern; Einspielen mit Vorschau |

- **Einrichtungsassistent:** In der Zusammenfassung lässt sich „Demo-Inhalte dieses Designs ergänzen“ wählen. Die Seiten des Assistenten haben Vorrang.
- **Entfernen:** Gelistet wird, was bleibt und warum („von dir geändert“, „verwendet in: …“). Bleibende Einträge lassen sich mit „Als eigene Inhalte übernehmen“ übernehmen. Dasselbe gilt für die Beispieldaten der Module.
- **Expertenmodus (A06.15):** Im Einsteigermodus blendet der Editor die responsiven Werte und die Zustände (z. B. „Hover“) aus. Gespeicherte Werte wirken weiter.

### 1.3 Serverseite und Schnittstellen

- **Demo-Werkzeug** (`plugins/wir-mittendrin-core/src/Demo/`):
  - Klassen `Fingerprint`, `UsageCheck`, `DemoSets`, `Importer`, `Remover`, `DemoRest`;
  - REST: `GET /demo`, `POST /demo/{set}`, `GET /demo/{set}/removal`, `POST /demo/{set}/remove`, `POST /demo/{set}/remove-media` (nur mit `confirm: true`), `POST /demo/entries/adopt`;
  - Filter `wir_mittendrin_demo_set_dirs`;
  - ein erneuter Import desselben Sets wird mit 409 abgelehnt.
- **Verwendungsprüfung:** findet Blockverweise, Navigationen, Galerien, Beitragsbilder, Template-Teile, Logo, Einstellungen mit Verweis und Links auf die Adresse.
- **Fingerabdruck:** Titel, Inhalt, Auszug, Status, eigene Felder und Kategorien; bei Bildern zusätzlich der Alternativtext. Ältere Fingerabdrücke werden weiter erkannt.
- **Transfer:**
  - Datei mit Format, `schema_version`, Generator und sha256-Prüfsumme;
  - nur `json_decode`, keine serialisierten Objekte;
  - zu große, zu tief verschachtelte, fremde und veränderte Dateien werden abgelehnt;
  - Verweise (Bilder, Seiten) werden nie übertragen;
  - eigene Muster werden nur hinzugefügt und bereinigt.
- **Bau der Demos** (`tools/demo/`, `docs/entwickler/demo-sets.md`): Fotosuche mit Kontaktbögen, Abruf ausgewählter Fotos, Umwandlung in WebP mit Ausschnitt und Budget, Platzhalter, PDFs, Konfiguration, Bau der Sets aus den Theme-Vorlagen.

### 1.4 Migration „Wir mittendrin e. V.“

- **Importpaket 0.9.0** für Testinstallationen:
  - Markenwort „Mittendrin“ in Orange;
  - Rechtstexte ohne Banner;
  - Textspalten wie im Original;
  - **Weiterleitungen als CSV** für das Plugin „Redirection“: PDFs, Logo, Sitemap; alle 301.
- **Vergleich** `tools/migration/wir-mittendrin/compare.mjs`:
  - misst 16 Punkte (Schriften, Farben, Höhen, Abstände) gegen die Messwerte der Analyse;
  - Ergebnis in [`docs/designs/abnahme/tradition-vergleich/`](../designs/abnahme/tradition-vergleich/) mit Bildpaaren.

| Bild | Inhalt |
|---|---|
| ![Vergleich](../designs/abnahme/tradition-vergleich/startseite-1440.jpg) | Startseite 1440 px: links die Referenz (Aufnahme Phase 1b), rechts das Design Tradition mit dem Importpaket |

### 1.5 Dokumentation

- **ADRs und Bögen:**
  - ADR-011, ADR-021 und ADR-023 mit „Umsetzung (Phase 7)“;
  - Bewertungsbögen `docs/designs/abnahme/`;
  - `docs/designs/tradition.md` §12a/§13a (Abweichungen A1–A19).
- **Anleitungen:**
  - `docs/testinstallation/README.md` (Demo-Webseiten, Import und Export, Weiterleitungen);
  - `docs/migration/migration.md` (Schritte 6–8);
  - `docs/entwickler/demo-sets.md`.
- **Unterlagen der Nutzertests** Runde 1 und 2 auf 0.9.0 (`docs/tests/nutzertests/`, `docs/ux/testleitfaden.md`).
- **Projektdokumente:** CHANGELOG 0.9.0, readme-Dateien, Lizenzregister, Backlog, Matrix, Testkatalog.

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| Fotos aus dem **WordPress-Fotoverzeichnis** (CC0), ausgewählt über Kontaktbögen statt Suchtreffern | Openverse war nicht erreichbar; die Suchtreffer waren oft unpassend; CC0 ohne Namensnennungspflicht, Quelle trotzdem je Bild | ADR-011, `tools/demo/fetch-media.mjs`, LIZENZEN.md |
| Demo-Inhalte aus den **Theme-Vorlagen** gebaut, nicht von Hand geschrieben | dieselben Muster wie in der Vorlagenbibliothek; Änderungen an Vorlagen wirken auf die Demos | `tools/demo/build-sets.php` |
| Entfernen nur für **Unverändertes und nicht Verwendetes**; was eine geänderte Seite verlinkt, bleibt ebenfalls | nichts Produktives darf verloren gehen (Q2); lieber eine Seite zu viel stehen lassen | ADR-021, `DemoTest`, Bild 08 |
| Seitentitel und Vereinsdaten nur füllen, wo noch der Standard steht | ein Demo-Import darf eine eingerichtete Seite nicht umbenennen | `Importer::site_title()` |
| Ganzseiten-Abnahme in einem **eigenen CI-Job** auf frischer Installation | die Demos brauchen eine leere Seite; die übrigen visuellen Tests bleiben unberührt | Job „Demo-Webseiten“, `tests/visual/demo-sites.visual.js` |
| Tradition: Vergleich gegen **gespeicherte Messwerte** statt neuer Aufnahmen | Auflage „Live-Seite nicht verändern“; keine neuen Abrufe nötig | E12.32, `compare.mjs` |
| A06.15 über die Editor-Einstellungen von WordPress (`responsiveEditingEnabled`, `blockStatesEditingEnabled`) | Core 7.1 liefert die Werte; kein eigener Mechanismus nötig | `UserMode::editor_settings`, `KernelFeaturesTest` |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| PHPUnit | 290 Tests (neu: `TransferTest` 11, `DemoTest` 6; ergänzt: `EventsTest` „Uhr“, `KernelFeaturesTest` A06.15) | automatisiert, lokal und CI |
| Vitest | 87 Tests | automatisiert, lokal und CI |
| E2E | 106 Tests in Chromium (neu: `import-export.spec.js` 2, `demo.spec.js`); in der CI auch Firefox und WebKit | automatisiert, emuliert |
| Demo-Prüflauf `tools/demo/check.mjs` | je Demo: Import, jeden Inhalt im Block-Editor öffnen, Entfernen, Datenbank vorher/nachher vergleichen | automatisiert, lokal, emuliert ([Protokoll](phase-7/demo-check.txt)) |
| Ganzseiten-Abnahme `demo-sites.visual.js` | 4 Designs × 19 Seitentypen × 1440/1024/768/390 px: Status, Überlauf, fremde Hosts, kaputte Bilder, statische Startseite; bei 1440/390 px axe, genau eine H1, Ebenen, Bildvergleich des ersten Bildschirms | automatisiert, lokal und CI (eigener Job) |
| Vergleich Tradition ↔ Referenz | 9 Seiten × 4 Breiten × 16 Messpunkte, ±2 px, Farben exakt | automatisiert, lokal ([Messwerte](../designs/abnahme/tradition-vergleich/messwerte.md)) |
| Statische Prüfungen | Systemvoraussetzungen, Kernel, theme.json, Vorschaubilder, Manifest-Texte, Kontrast, Backlog (Phase 7); Lint JS/CSS, PHPCS, PHPStan | automatisiert, lokal und CI |
| Pakete | `check-packages.sh`: frische Installation, Theme Check, Plugin Check | automatisiert, lokal und CI |
| Sichtprüfung der Ganzseiten-Bilder | 4 × 76 Bilder, Bögen vorausgefüllt | durch Claude, emuliert |
| Nutzertests, Screenreader, echte Geräte, Designbewertung durch dich | – | **nicht durchgeführt** |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | **290 / 290 bestanden** |
| Vitest lokal | **87 / 87 bestanden** |
| E2E Chromium lokal | **106 / 106 bestanden**. Ein Fehlschlag in `editor-help.spec.js` lag an einer lokal gemerkten Einstellung; der Test setzt sie jetzt selbst. |
| `npm run check` (mit Backlog-Prüfung Phase 7), Lint JS/CSS, PHPCS, PHPStan | ohne Befund |
| Demo-Prüflauf | alle vier Sets ohne Hinweise importiert. Im Editor gültig: Gemeinschaft, Lebensfreude, Klarheit je 24 von 24 Inhalten, Tradition 25 von 25. Nach dem Entfernen **keine Reste**; es ändern sich nur die beim Import angelegten Sicherungen (Einstellungen, Design-Revisionen). |
| Ganzseiten-Abnahme lokal | 4 × 76 Aufnahmen bestanden |
| Vergleich Tradition | 354 → **32 Abweichungen, alle begründet** (`docs/designs/tradition.md` §13a). Drei davon sind Vorschläge zur Entscheidung: A17, A18, A19. |
| Pakete | `wir-mittendrin-0.9.0.zip` (494 Dateien, 2,3 MB), `wir-mittendrin-core-0.9.0.zip` (366 Dateien, 5,6 MB, mit 4 Demo-Sets), `wir-mittendrin-beispielinhalte-0.9.0.zip`, `wir-mittendrin-import-wir-mittendrin-0.9.0.zip` (10 Seiten, 48 Medien). Theme Check ohne Pflichtverstöße, Plugin Check ohne Fehler (außer der zugelassenen Meldung zu „Update URI“, ADR-004) |
| CI-Lauf 46273668244 (`[visual-baseline]`) | Baseline neu erzeugt: 928 Bilder aktualisiert (Kontur-Buttons, Galerie, Tradition), 152 neu für die Demo-Webseiten. Rot waren drei Prüfungen: PHPCS-Warnungen (reservierte Parameternamen, `posts_per_page`), Plugin Check (`suppress_filters`) und Theme Check (`_n()` mit Umwandlung). Alle drei behoben. |
| CI-Lauf 46277270037 (Prüflauf) | **17 von 17 Jobs grün** (früher als „18 von 18“ angegeben; die CI hat 17 Jobs): PHP 8.3–8.6, PHPUnit mit WP 7.1, JS/CSS, Pakete, wp-env mit MariaDB, E2E in Chromium, Firefox und WebKit, visuelle Prüfung, Demo-Webseiten |
| Abschluss 0.9.0, Läufe 46283186510 bis 46292602955 | je **16 von 17** grün; rot war jeweils ein anderer Test, keiner davon wegen eines Fehlers der Webseite (Abschnitt 5): die Suchseite der Tradition-Demo (Reihenfolge der Treffer), Formularaufbau in Firefox, Import und Export in WebKit (zweimal) |
| Lauf 46286070481 (`[visual-baseline]`) | 17 von 17 grün; daraus nur die 6 geänderten Referenzbilder der Suchseiten übernommen |
| **Abschlusslauf 46299236219** (Commit `b7c755c`) | **17 von 17 Jobs grün**: PHP 8.3–8.6, PHPUnit mit WP 7.1, JS/CSS, Projektprüfungen (mit Ergänzung W), Pakete, wp-env mit MariaDB, E2E in Chromium, Firefox und WebKit, visuelle Prüfung, Demo-Webseiten, UX-Entwürfe |

---

## 5. Gefundene und behobene Fehler

| Fehler | Fundstelle | Status |
|---|---|---|
| Bildunterschriften der Galerie: der Verlauf für Desktop überdeckte die Unterschriften auf dem Smartphone | Ganzseiten-Abnahme | behoben (Verlauf nur ab 601 px) |
| Kontur-Button in Tradition mit Schriftstärke 600: Kontrast 4,31 : 1 auf Grau | axe in der Ganzseiten-Abnahme | behoben (Farbe `accent-strong`) |
| Spenden-Button im Kopfbereich brach um; Kontur-Buttons hatten andere Innenabstände als gefüllte | Ganzseiten-Abnahme | behoben (alle Designs) |
| Lange Links (z. B. E-Mail-Adressen) liefen auf dem Smartphone über den Rand | Ganzseiten-Abnahme | behoben (`overflow-wrap` in Fließtext) |
| „3:00 pm Uhr“ bei 12-Stunden-Format | Demo Lebensfreude | behoben, Test `EventsTest` |
| Tradition: Platzhalter-Beschriftung unter der Welle verdeckt | Sichtprüfung | behoben (Beschriftung rechts mittig) |
| `build-sets.php` brach still ab (Exit 255), weil es auch `suchbegriffe.json` und `*.credits.json` als Set las | Bau der Demos | behoben |
| Prüflauf `check.mjs`: verglich Zeitstempel statt Werte, übersah den Papierkorb eigener Inhaltstypen, wartete bei Personen und Partnern 60 s auf Blöcke | eigener Prüflauf | behoben |
| Visueller Test: `?wm-month` ließ die Startseite als Beitragsliste erscheinen; Neustart eines Workers führte zu 409 beim zweiten Import | Ganzseiten-Abnahme | behoben (Parameter nur auf Terminseiten, ein Test je Set mit Entfernen in `finally`) |
| PHPCS, Plugin Check und Theme Check (siehe Abschnitt 4) | CI-Lauf 46273668244 | behoben |
| Ein altes lokales Hilfsskript (`tools/_shots.mjs`, nicht im Repository) ließ den lokalen Lint scheitern | Abschlussprüfung | entfernt (die CI war nicht betroffen) |
| Suchseite der Demos: Die Demo-Seiten entstehen in derselben Sekunde, bei gleicher Relevanz war die Reihenfolge der Treffer zufällig | CI-Lauf 46283186510 (Bildvergleich Tradition) | Test sucht jetzt nach Titel sortiert; Referenzbilder neu |
| Test „Formular im Editor aufbauen“: In Firefox war der neue Feldblock nach dem Einfügen manchmal noch nicht ausgewählt | CI-Lauf 46289355775 | Test wählt den neuen Block ausdrücklich aus |
| Test „Import und Export“: zählte die Häkchen, bevor die Bereiche geladen waren, und exportierte dann alle Bereiche | CI-Läufe 46292602955 und 46296258043 (WebKit) | Test wartet auf die Bereiche. Meine erste Erklärung (verlorene Klicks im Produkt) war falsch; die Vorsorge im Produkt bleibt: Die Auswahl wird jetzt immer vom letzten Stand aus aktualisiert |

**Nicht behoben (neu beim Bericht gefunden):**
- Das Hauptmenü bricht in die zweite Zeile um: bei 1440 px in Gemeinschaft, Klarheit und Tradition, bei 1024 px in Gemeinschaft, Lebensfreude und Klarheit (OE-11, Abschnitt 6).
- In den CI-Bildern steht im Kopf „Wir-mittendrin Entwicklung“ statt des Vereinsnamens. Grund: Der Import überschreibt einen schon gesetzten Titel bewusst nicht. Die Bögen beruhen auf den lokalen Bildern mit Vereinsnamen; die CI-Umgebung wird in Phase 8 angeglichen.

---

## 6. Verbleibende Einschränkungen

- **Hauptmenü zweizeilig (OE-11):** Mit 7–8 Menüpunkten, Spenden-Button und Vereinsnamen reicht die Breite nicht. Einzelne Punkte stehen allein in der zweiten Zeile. Das ist kein Überlauf (die Tests sind grün), sieht aber unfertig an.
  - Bei echten Vereinen mit vielen Menüpunkten tritt das genauso auf.
  - Vorschläge: Menü-Button schon ab einer größeren Breite (abhängig von der Zahl der Punkte), kleinere Abstände oder kürzere Demo-Menüs. Die Tradition-Demo hätte wie die Referenz 5 Punkte.
- **Entfernen ist streng:** Ändert man eine Demo-Seite, bleiben auch alle Seiten stehen, auf die sie verlinkt (Bild 08). Das ist so gewollt (ADR-021); die übrigen lassen sich von Hand löschen.
- **Demo-Import im Assistenten** ist nicht eigens automatisiert geprüft. Der Import selbst ist über den Prüflauf und die CI belegt.
- **Bilder:** Nur CC0-Fotos und Platzhalter. Logo und Originalbilder für Tradition muss der Verein bereitstellen (A04.88).
- **Migration:** Erprobt auf lokalen Testinstallationen. Staging beim Verein, Zugänge zu nicht öffentlichen Inhalten und die Prüfung der Weiterleitungen dort stehen aus (A38.15, A38.16).
- **Nicht automatisiert prüfbar:** Bewertung der Designs, Nutzertests (Runde 1 und 2 vorbereitet), Screenreader, echte Smartphones und Tablets, Lighthouse (Phase 8).

---

## 7. Offene Anforderungen

| Bereich | Stand nach Phase 7 |
|---|---|
| A36 (13), A37 (21), Q2 (6), A44.41–44, E02.23, A06.15, A07.13, A01.03, A04.61/83–87/89/91/93, A38.01/13/14/17 | umgesetzt, Abnahme ausstehend (61 Einträge) |
| Q6.01–06, A46.38/39, A47.22 | für Phase 7 umgesetzt; Bewertung und Abnahme in Phase 8 |
| A04.90 | axe in den Demos bestanden; Lighthouse in Phase 8 |
| A04.88, A38.15, A38.16 | liegen beim Verein (Logo und Bilder, Staging, Zugänge) |
| E10.08, E12.32 | laufend (Lizenzregister bis Phase 9; Live-Seite unverändert) |
| OE-10 (A17–A19), OE-11 (Hauptmenü) | zur Entscheidung mit Freigabe 15 |
| W01–W13 (Ergänzung W, Barrierefreiheits-Werkzeugleiste) | neu aufgenommen am 29.11.2026: 171 Einträge, 22 Test-IDs; offen, Einordnung mit Freigabe 15 |

**Backlog gesamt:** 454 offen · 125 in Arbeit · 61 umgesetzt · 1092 abgenommen · 1 verschoben → 1.1 (von 1733, davon 171 aus Ergänzung W). Teststatus: 878 automatisiert – bestanden, 1 manuell – bestanden, 737 geplant, 117 ohne Test („–“).

---

## 8. Nächste Schritte (nach deiner Freigabe)

1. **Phase 8 planen:** Qualitätssicherung (Funktion, Sicherheitsaudit, Barrierefreiheit, Performance, Kompatibilität, Nutzertest-Runde 3) laut Plan §22.

**Bitte prüfen und entscheiden:**
1. **Freigabe von Phase 7.** Probier auf deiner Testinstallation (ZIP-Pakete 0.9.0 kommen mit diesem Bericht):
   - Webseite verwalten › Werkzeuge › Demo-Webseiten: eine Demo importieren, ansehen, eine Seite ändern, dann „Entfernen …“ und die Vorschau ansehen.
   - Webseite verwalten › Import und Export: Einstellungen exportieren, etwas ändern, die Datei wieder einspielen.
   - Importpaket „Wir mittendrin“ 0.9.0: „Weiterleitungen als CSV herunterladen“.
   - Anleitung: `docs/testinstallation/README.md` Abschnitt 4a/4b.
2. **Bewertung der Designs:** die vier Bögen in `docs/designs/abnahme/`, Spalte „Bewertung“.
3. **Tradition A17–A19 (OE-10):** Schleier 60 % auf dem Startseiten-Banner, Seitentitel in Dunkelorange, Spenden-Button zwischen 600 und 1199 px. Beibehalten?
4. **Hauptmenü (OE-11):** Menü-Button ab größerer Breite, kleinere Abstände oder kürzere Demo-Menüs?
5. **Offene Fragen aus den Bögen:**
   - Beitragstabelle der Klarheit-Demo auf dem Smartphone: so lassen oder als Karten?
   - Silbentrennung „au-ßen“ in der H1 der Tradition-Demo.
   - Der WordPress-Beispielbeitrag „Hello world!“ bleibt beim Import stehen. Soll der Import ihn ausblenden?
6. **Nutzertests Runde 1 und 2:** Termin und Testpersonen. Die Unterlagen sind auf 0.9.0.
7. **Branch:** `claude/phase-7-demos` nach `main` zusammenführen?
8. **Barrierefreiheits-Werkzeugleiste (Ergänzung W):** Deine Erweiterung vom 29.11.2026 ist wörtlich abgelegt (`docs/projekt/ergaenzungen-freigaben.md`, „Ergänzung W“) und im Backlog als W01–W13 aufgeschlüsselt. Mein Vorschlag:
   - **Teilphase 7b vor Phase 8:**
     - zuerst technisches Konzept, ADR und klickbare Entwürfe der Leiste (4 Designs, alle Varianten) und des Einstellungsbereichs, mit eigener Freigabe;
     - dann Umsetzung als 0.10.0;
     - Phase 8 prüft die Leiste mit (Screenreader, echte Geräte, Zoom 400 %).
   - **Zur Einordnung:**
     - Die Leiste ist mit A29.29 („keine Overlays“) vereinbar, solange sie nur die Darstellung auf Wunsch des Besuchers ändert.
     - Die Seite „Barrierefreiheit“ (gilt für die ganze Webseite) und die Leiste (Wahl des Besuchers) bekommen keine doppelten Einstellungen.
     - Vorlesen nur mit Stimmen, die der Browser als lokal meldet; sonst ein Hinweis.
   - Einverstanden mit Teilphase 7b, oder lieber in Phase 8 oder nach 1.0?

---

## 9. Git-Commits (Branch `claude/phase-7-demos`)

| Commit | Inhalt |
|---|---|
| `fbd8c18`, `f191964` | Freigabe 14 dokumentiert; Merge von 6b |
| `df1de38` | 7-1: Export und Import der Einstellungen |
| `e98fea9` | 7-2: Demo-Inhalte sicher entfernen (ADR-021), Demo-Import |
| `c517df0`, `6c6db63` | 7-3: vier Demo-Sets mit CC0-Fotos, Korrekturen |
| `e49782e` | 7-4: Vergleich Tradition ↔ Referenz, Korrekturen |
| `aa328a9`, `7566377`, `687bfde`, `b992a33`, `d7e32a7` | 7-5/7-6: Ganzseiten-Abnahme, Restpunkte, Befunde behoben, Bewertungsbögen |
| `037a080`, `a3be7f1`, `8ef4ee0`, `862ff2c` | 7-7: Prüfungen, Protokoll `check.mjs`, CI mit neuer Baseline |
| `fe561ab`, `8696061`, `3700b86` | Befunde aus CI-Lauf 46273668244, Referenzbilder, Prüflauf 46277270037 (in der Commit-Nachricht „18/18“, richtig: 17/17 grün) |
| `225af93` | 7-8: Version 0.9.0, Übersetzungen, Doku, Backlog, Matrix, Bericht |
| `e7863b4`, `4db8c21` | Suche der Demos nach Titel sortiert, neue Referenzbilder der Suchseiten |
| `aa9f393` | Ergänzung W (Barrierefreiheits-Werkzeugleiste) aufgenommen |
| `e735816`, `4223560`, `b7c755c` | Tests für Firefox und WebKit robuster; Auswahl bei Import und Export vom letzten Stand aus |
| (dieser) | Ergebnis des Abschlusslaufs 46299236219 im Bericht und Testkatalog |
