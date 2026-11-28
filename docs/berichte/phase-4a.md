# Phasenbericht Phase 4a – UX-Entwürfe der Verwaltung

| Feld | Wert |
|---|---|
| Phase | 4a – UX-Entwürfe der Administrationsoberfläche (Plan §10, §10.1, §22, Q4/Q5) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-4a-ux-entwuerfe` (von `claude/phase-3-design-system`) |
| Stand | Commit `60415db` (Entwurf, Tests, Doku) + Abschlusscommit dieses Berichts; CI grün (Lauf 46134570158, 16/16 Jobs) |
| Verfasst von | Claude (Projektteam) |
| Klickbarer Entwurf | privates Artifact: <https://claude.ai/artifact/AnWD5doeqDBXKzEPmqUV9E> · im Repository: `docs/ux/entwurf/` (lokal: `npm run start:ux`) |
| Freigabe der Entwürfe (Beginn 4b) | **erteilt am 28.11.2026**; Nutzertest erst am Produkt in 4b (siehe `docs/projekt/ergaenzungen-freigaben.md`, Freigabe 6) |

> **Teststatus:** „Bestanden“ steht nur dort, wo ein Test tatsächlich gelaufen ist (lokal und/oder in der CI).
> - **Emuliert:** alle Prüfungen der Entwürfe (Chromium in Playwright, Bildschirmbreiten 1440/1024/768/390 px, Tastaturbedienung per Skript).
> - **Nicht durchgeführt:** die Bewertung durch dich (T-MAN-UX-REVIEW), der informelle Test mit 2–3 Personen, Screenreader-Tests und Tests auf echten Geräten.
> - Geprüft wurde der **Entwurf mit Beispieldaten**, nicht das Produkt. Der Entwurf speichert nichts.

---

## Kurzfassung

- **Klickbarer Entwurf der Verwaltung** mit 14 Bildschirmen, jeweils im Einsteiger- und im Expertenmodus:
  - Übersicht (Cockpit), Einrichtungsassistent
  - Webseite gestalten: Designs, Farben und Schriften, Kopfbereich, Boxen und Abschnitte (mit Vererbungsanzeige), Navigation
  - Editor (nachgebildet): Seitenaufbau, Vorlagenbibliothek, Slideshow
  - Inhalte pflegen, Webseite verwalten, Hilfe
- **Gebaut mit `@wordpress/components`** und dem neuen Paket **`@wir-mittendrin/admin-ui`** (16 Bedienbausteine, Admin-Tokens). Diese Bausteine verwendet 4b weiter.
- **Einheitliche Aktionslogik:** Entwurf → Vorschau → Veröffentlichen. Verwerfen ist ein Textlink, Löschen und Zurücksetzen stehen räumlich getrennt. Jede Änderung lässt sich rückgängig machen.
- **Prüfung:**
  - 119 automatisierte Prüfungen grün: axe, Überlauf und Konsolenfehler in 112 Kombinationen sowie 7 Tastaturabläufe.
  - Einsteiger-Checkliste: alle 12 Bildschirme erfüllt.
  - Abgleich mit den 22 Nutzerszenarien: 15 abgedeckt, 6 teilweise, 1 Lücke (spätere Module).
- **Dokumentation in `docs/ux/`:**
  - Gestaltungsrichtlinien und Benutzerflüsse
  - Szenario-Abgleich und Einsteiger-Checkliste
  - **Testleitfaden mit Protokollvorlage** für 2–3 Personen
- **ADRs:** ADR-026 (neu) und ADR-020 (fortgeschrieben).

---

## 1. Umgesetzte Funktionen

### 1.1 Bedienbausteine `packages/admin-ui` (ADR-026)

| Baustein | Zweck |
|---|---|
| `ActionBar` | Veröffentlichen (primär), Entwurf speichern, Vorschau, Verwerfen (Textlink); Zurücksetzen räumlich getrennt |
| `DraftBanner` | „Du siehst einen unveröffentlichten Entwurf (3 Änderungen).“ |
| `ColorField` + `ContrastLight` | Farbfeld mit Kontrastampel in Klartext („Gut lesbar“, „Nur für große Schrift geeignet“, „Schwer lesbar“) und Verhältnis; berechnet mit `packages/contrast` |
| `ChoiceTiles` | Auswahl über Bildkacheln (echte Radiogruppe), Kennzeichnung „Standard“/„Empfohlen“ |
| `SegmentedControl` | Umschalter (z. B. Einsteiger/Experte, Gerät), ersetzt die nur experimentell verfügbare `ToggleGroupControl` |
| `ToggleText` | Ein/Aus mit Klartext („Sichtbar“/„Ausgeblendet“) |
| `ResetToDefault` | „Standard: …“ je Einstellung |
| `Advanced` | Aufklappbereich „Erweitert“ |
| `WhereVisible` | „Sichtbar auf: allen Seiten im Kopfbereich – Zeigen“ |
| `InheritanceBadge` | „Global“/„Individuell“ + „Globale Einstellung verwenden“ |
| `HelpBlock` | Hilfe mit den fünf Fragen aus A39 |
| `EmptyState` | Illustration, Erklärung, genau eine nächste Aktion |
| `ConfirmDialog` | Sicherheitsabfrage mit Klartext über die Folgen |
| `PageHeader` | Seitenkopf mit Titel, Einleitung und Aktionen |
| `Notices` | barrierefreie Meldungen mit „Rückgängig“ (ersetzt die Snackbar, siehe Abschnitt 5) |
| `logic.js` | Kontrastbewertung, Suche mit Synonymen und Umlauten, Entwurfstexte (ohne React, Vitest) |

### 1.2 Klickbarer Entwurf `prototypes/admin`

**App-Hülle (Q4):**
- WP-Admin-Leiste bleibt sichtbar.
- Eigene Kopfzeile mit Vereinslogo, Design-Status, Suche (z. B. „Logo größer“ → Kopfbereich › Logo-Größe), Modus-Schalter, Vorschau und Veröffentlichen.
- Navigation: Übersicht · Inhalte pflegen · Webseite gestalten · Webseite verwalten · Hilfe.
- Eigener Hinweisbereich für Meldungen anderer Plugins.
- Eine Entwurfsleiste (nur im Entwurf) schaltet die Rolle um: Administration oder Redaktion. Die Redaktion sieht nur „Inhalte pflegen“ und die Hilfe.

**Bildschirme und Abläufe:**

| Bildschirm | Was du ausprobieren kannst | Szenarien |
|---|---|---|
| Übersicht | aktives Design, Einrichtungsfortschritt, „Fehlt noch“, Schnellaktionen, letzte Inhalte | 01, 06, 11 |
| Einrichtungsassistent | 9 Schritte (Verein → Logo → Design → Farben/Schrift → Kontakt → Seiten → Navigation → Startseite → Zusammenfassung); Zurück, Überspringen, später fortsetzen; Rückfrage „Startseite bereits vorhanden“ | 01 |
| Designs | Auswahl mit Vorschaubildern und Geräteumschalter; Wechseldialog „Bleibt gleich / Ändert sich / Frühere Anpassungen (Stand …)“; Tradition „Originalfarbe“ mit Kontrastwarnung; Rückgängig | 10, 21 |
| Farben und Schriften | Einsteiger: Farbsets und Schriftpaare als Kacheln. Experte: Einzelfarben mit Kontrastampel. Live-Vorschau, Entwurf, Veröffentlichen, Gestaltungsversionen | 03, 19, 21 |
| Kopfbereich | Logo und kompaktes Logo, Größe und Aufbau als Kacheln, Button, Fixierung, Wirkungsort, Smartphone-Vorschau | 02, 08 |
| Boxen und Abschnitte | globale Kartenstile; „Wird auf 3 Seiten individuell überschrieben“ mit „Globale Einstellung verwenden“ | 07, 16, 17 |
| Navigation | Seiten hinzufügen, Reihenfolge, Untermenü, Vorschau | 08 |
| Seitenaufbau (Editor) | Abschnitte verschieben, duplizieren, ausblenden, entfernen, hinzufügen; Rückgängig | 13, 14, 15, 19 |
| Vorlagenbibliothek | Kategorien, Suche, große Vorschau, „Einfügen“ (überschreibt nichts) | 13, 18 |
| Slideshow (Editor) | Bilder hinzufügen, sortieren, entfernen mit Rückgängig; Hinweis auf fehlende Bildbeschreibungen; Einsteiger: 4 Optionen, „Automatisch weiterblättern“ ist aus | 05, 20, 22 |
| Inhalte pflegen / Webseite verwalten | Einstiege und leere Zustände; Funktionen ein- und ausschalten (Inhalte bleiben erhalten) | 04, 06, 09 |
| Hilfe | durchsuchbare Anleitungen, Assistent erneut starten | alle |

### Bildschirmfotos (emuliert, Chromium, Beispieldaten)

Alle 56 Aufnahmen liegen in `docs/berichte/phase-4a/`: 14 Bildschirme × Einsteiger/Experte × 1440/768 px. Eine Auswahl:

| Einsteiger, 1440 px | Experte, 1440 px |
|---|---|
| ![Übersicht](phase-4a/cockpit-einsteiger-1440.jpg) | ![Übersicht, Experte](phase-4a/cockpit-experte-1440.jpg) |
| ![Designs](phase-4a/designs-einsteiger-1440.jpg) | ![Farben, Experte](phase-4a/farben-experte-1440.jpg) |
| ![Farben und Schriften](phase-4a/farben-einsteiger-1440.jpg) | ![Kopfbereich, Experte](phase-4a/kopfbereich-experte-1440.jpg) |
| ![Einrichtungsassistent](phase-4a/assistent-einsteiger-1440.jpg) | ![Boxen, Experte](phase-4a/boxen-experte-1440.jpg) |
| ![Seitenaufbau](phase-4a/seitenaufbau-einsteiger-1440.jpg) | ![Slideshow, Experte](phase-4a/slideshow-experte-1440.jpg) |
| ![Vorlagenbibliothek](phase-4a/vorlagen-einsteiger-1440.jpg) | ![Navigation, Experte](phase-4a/navigation-experte-1440.jpg) |

| Tablet, 768 px |  |
|---|---|
| ![Designs, Tablet](phase-4a/designs-einsteiger-768.jpg) | ![Seitenaufbau, Tablet](phase-4a/seitenaufbau-einsteiger-768.jpg) |

### 1.3 Dokumentation

| Datei | Inhalt |
|---|---|
| `docs/ux/README.md` | Überblick, Aufruf des Entwurfs |
| `docs/ux/richtlinien.md` | Gestaltungsrichtlinien: Typografie, Abstände, Farben, Zustände, Bewegung, Symbole, Aktionslogik, Tonalität (Du-Form, keine Fachbegriffe, keine Einheiten im Einsteigermodus), Fehlermeldungen, leere Zustände |
| `docs/ux/benutzerfluesse.md` | Abläufe der wichtigsten Szenarien als Diagramme mit Schrittzahl |
| `docs/ux/abgleich-nutzerszenarien.md` | 22 Szenarien × Bildschirme |
| `docs/ux/einsteiger-checkliste.md` | Q5-Checkliste je Bildschirm |
| `docs/ux/testleitfaden.md`, `testprotokoll-vorlage.md` | informeller Test mit 2–3 Personen: 6 Aufgaben aus den Szenarien 01, 03, 10, 13/15, 18, 20; Messgrößen Zeit, Fehlklicks, Hilfebedarf 0–3, Einfachheit (SEQ 1–7) |
| `docs/entwickler/admin-ui.md` | Entwicklerkapitel „Admin-Bausteine“ |

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| **ADR-026 (neu, vorgeschlagen):** eigenes Paket `@wir-mittendrin/admin-ui` mit Admin-Tokens `--vwa-*` | ein Bausteinsatz für Theme-Verwaltung, Editor-Panels und Plugin-Bereiche; einheitliche Aktionslogik | `docs/adr/ADR-026-admin-designsystem-bausteine.md` |
| Nur stabile Komponenten aus `@wordpress/components` | Experimentelle Komponenten können sich mit jedem Core-Update ändern; eigene schlanke Bausteine nur dort, wo nur Experimentelles existiert | ADR-026 Nr. 3 |
| Eigener Meldungsbaustein `Notices` | Die Snackbar aus `@wordpress/components` 45 verstößt gegen axe-Regeln (siehe Abschnitt 5) | ADR-026 Nr. 4 |
| Statischer Entwurf mit gebündelten WordPress-Paketen | läuft ohne WordPress, im Repository und als Artifact; in 4b ersetzen echte Daten die Beispieldaten | `tools/ux/build.mjs` |
| **ADR-020 fortgeschrieben:** Q4 und Q5 konkretisiert | Einsteiger-Regeln (≤ 5–7 Einstellungen, Standard zuerst, Bilder statt Zahlen, keine Einheiten, alles umkehrbar) als Checkliste je Bildschirm | ADR-020, Abschnitt „Phase 4a“ |
| Texte direkt auf Deutsch (Du-Form) | Vorlage für die Formulierungen; in 4b werden daraus englische Quelltexte mit Übersetzung (ADR-009) | – |

---

## 3. Durchgeführte Tests

| Test | Werkzeug | Umfang | Art |
|---|---|---|---|
| Barrierefreiheit der Entwürfe (Vorprüfung T-A11Y-ADMIN) | Playwright + axe | 14 Bildschirme × 2 Modi × 4 Breiten = 112; keine „serious“/„critical“ | automatisiert, emuliert |
| Überlauf und Konsolenfehler | Playwright | dieselben 112 Kombinationen | automatisiert, emuliert |
| Tastaturabläufe | Playwright | 7 Abläufe: Designwechsel mit Dialog und Rückgängig; Assistent komplett; Abschnitt ausblenden/verschieben und Rückgängig; Vorlage einfügen; Farbset als Entwurf und Veröffentlichen; Rollen; Suche | automatisiert, emuliert |
| Logik der Bausteine | Vitest | Kontrastampel, Suche, Entwurfstext | automatisiert |
| Bestehende Prüfungen | CI | Lint JS/CSS, PHP, PHPUnit, E2E (3 Engines), visuelle Designs, Pakete, Projektprüfungen | automatisiert |
| Einsteiger-Checkliste, Szenario-Abgleich | Selbstprüfung | 12 Bildschirme, 22 Szenarien | Review durch Claude |
| T-MAN-UX-REVIEW | – | – | **nicht durchgeführt** (deine Freigabe steht aus) |
| Informeller Nutzertest | Testleitfaden | – | **nicht durchgeführt** (Leitfaden liegt bereit) |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| `tests/ux` lokal | **119 / 119 bestanden** (emuliert) |
| Vitest | **24 / 24 bestanden** (davon neu: `admin-ui.test.js`) |
| `npm run lint:js`, `lint:css`, `check:backlog` | ohne Befund |
| CI | Lauf 46134570158 (Commit `0e22f04`, enthält `60415db`): **16 / 16 Jobs grün**, darunter erstmals „UX-Entwürfe (Build, axe, Tastaturabläufe)“. Die Läufe zu `fd517e8` und `60415db` wurden durch Folge-Pushes abgebrochen. |
| Einsteiger-Checkliste | 12 / 12 Bildschirme erfüllt (Selbstprüfung). Grenzfall: der Kopfbereich mit 6 Einstellungen |
| Szenario-Abgleich | 15 abgedeckt (9 davon automatisch geprüft), 6 teilweise, 1 Lücke |

**Teilweise abgedeckt bzw. Lücke** (diese Bereiche entstehen mit späteren Phasen, nutzen aber dieselben Bausteine):

| Szenario | Status | Grund / Phase |
|---|---|---|
| 04 Förderprojekt erstellen | teilweise | Projekt-Formular mit dem Modul (Phase 6) |
| 06 Beitrag veröffentlichen | teilweise | nativer Editor; Entwurfsliste in 4b |
| 07 Neue Box hinzufügen | teilweise | 18 Boxentypen in Phase 5 |
| 09 Veranstaltung erstellen | **Lücke** | Termin-Formular mit dem Modul (Phase 6) |
| 11 Inhalte wiederherstellen | teilweise | Revisionen-Einstieg im Editor (4b) |
| 22 Galerie erstellen | teilweise | Galerie-Block in Phase 5 |
| 16 Box individuell gestalten | teilweise | Vererbung im Editor-Panel (4b); im Entwurf über „Boxen und Abschnitte“ |

### Selbsteinschätzung durch Claude (ersetzt nicht deine Bewertung)

- **Q4 Premium-Wirkung:**
  - **Stärken:** ruhige Karten mit klarer Hierarchie; echte Vorschaubilder statt Platzhalter; Kontrastampel und Wechseldialog in Klartext.
  - **Schwächen:** Die Systemschrift wirkt nüchtern. Die Illustrationen für leere Zustände sind schlicht.
- **Q5 Einfachheit:** Im Einsteigermodus zeigt kein Bildschirm Einheiten. Jede Änderung hat einen sichtbaren Rückweg. Der Kopfbereich ist der dichteste Bildschirm.
- **Ob das trägt**, zeigen erst Menschen, die die Verwaltung nicht kennen. Dafür ist der Testleitfaden gedacht.

---

## 5. Gefundene und behobene Fehler

| Befund | Ursache | Behebung |
|---|---|---|
| axe `label-content-name-mismatch` bzw. Schaltfläche ohne passenden Namen an der Snackbar | `@wordpress/components` 45: Snackbar ist als Ganzes eine Schaltfläche („Dismiss this notice“); mit `explicitDismiss` passt das Label nicht zum sichtbaren „×“ | eigener Baustein `Notices` mit `aria-live`; Meldungen mit Aktion bleiben stehen (WCAG 2.2.1). Meldung an Gutenberg vorgesehen |
| Meldungen außerhalb des sichtbaren Bereichs | Meldungscontainer ohne Breite | feste Breite, zentriert |
| axe color-contrast im Markenwort der Farbvorschau | Akzentfarbe als Text zu hell | eigener Wert `accentText` je Farbset |
| axe `scrollable-region-focusable` im Editor-Canvas | scrollbarer Bereich nicht per Tastatur erreichbar | `tabIndex=0` |
| horizontaler Überlauf bei 390 px | Tabelle und Editor-Werkzeugleiste | Tabelle als Liste, Werkzeugleiste bricht um |
| Schriften im Build nicht gefunden | `url()` relativ zur Quelldatei | Schriften nach `prototypes/admin/fonts/` |
| CI-Lauf 46132945756 (Commit `e587389`) fehlgeschlagen | `lint:js` verwies auf `tests/ux`, das erst mit dem folgenden Commit hinzukam | mit Commit `a046a16` behoben (Zwischenstand, kein Codefehler) |
| Lint-Befunde (JSDoc, `no-nested-ternary`, Label-Zuordnung, fehlende Abhängigkeiten) | – | behoben, ohne Regeln abzuschalten (eine begründete Ausnahme für den fokussierbaren Canvas) |

---

## 6. Verbleibende Einschränkungen

- **Entwurf, kein Produkt:** Beispieldaten; nichts wird gespeichert. Editor-Bildschirme sind nachgebildet, nicht der echte Block-Editor.
- **Artifact privat:** Nur du kannst den Link öffnen. Für Testpersonen musst du ihn über „Teilen“ freigeben oder den Entwurf lokal zeigen (`npm run start:ux`). Kommentare im Artifact erreichen diese Sitzung nicht automatisch; schreib Änderungswünsche bitte hier.
- **Bundle-Größe:** etwa 1,1 MB JavaScript, weil die WordPress-Pakete mitgebündelt sind. In wp-admin lädt WordPress sie selbst; das ist nur im Entwurf so.
- **Nur Chromium geprüft:** Firefox, WebKit und echte Geräte folgen am Produkt in 4b.
- **Texte nur auf Deutsch**, bis 4b die englischen Quelltexte erzeugt.

---

## 7. Offene Anforderungen

| Bereich | Stand nach 4a |
|---|---|
| E05.13, E05.14, Q4.06 | umgesetzt; Abnahme durch dich steht aus |
| Q4.01–Q4.05, Q5.01–Q5.07 | in Arbeit: im Entwurf gezeigt; Umsetzung im Produkt in 4b |
| Q5.08 | offen: Messwerte aus Nutzertests (reale Personen) |
| A05, A06, A07, A08, A39, E05.01–E05.12 | offen: Umsetzung in 4b auf Grundlage der freigegebenen Entwürfe |
| Aus Phase 3 | zweites Logo-Feld (im Entwurf gezeigt), Menü-Umbruch Tradition, übersetzbare Manifest-Texte |

Backlog-Übersicht: 1279 offen · 69 in Arbeit · 3 umgesetzt · 211 abgenommen (von 1562).

---

## 8. Nächste Entwicklungsschritte (Phase 4b – Bedienoberfläche, nach deiner Freigabe)

1. **App-Hülle in wp-admin:**
   - Vollflächen-Layout, Navigation, Kopfzeile, Hinweisbereich für fremde Meldungen
   - Einsteiger/Experte pro Person gespeichert
   - Rollen und Rechte
2. **Echte Daten statt Beispieldaten:**
   - REST-Endpunkte und Settings-Registry
   - Design-Manager mit Wechseldialog
   - Entwurf, Vorschau und Veröffentlichen über `wp_global_styles`
3. **Weitere Bereiche:**
   - Cockpit mit echten „Fehlt noch“-Daten
   - Einrichtungsassistent mit echter Seitenanlage
   - Hilfe-System
4. **Editor:**
   - Seitenaufbau-Panel und Vorlagenbibliothek im echten Block-Editor
   - Vererbungsanzeige
5. **Tests am Produkt:**
   - T-VIS-ADMIN gegen die freigegebenen Entwürfe
   - T-A11Y-ADMIN
   - E2E in drei Engines
6. **Übersetzung:** englische Quelltexte und deutsche Übersetzung.

**Bitte prüfen und entscheiden:**
1. **Freigabe der Entwürfe:** Wirken Gestaltung (Q4) und Einfachheit (Q5) so, wie du dir die Verwaltung vorstellst? Was soll anders werden? Der Link steht oben, die Bildschirmfotos in Abschnitt 1.
2. **Informeller Nutzertest:** Möchtest du vor 4b 2–3 Personen mit dem Testleitfaden testen lassen, oder erst am Produkt in 4b? Ohne Protokolle bleibt der Test als „nicht durchgeführt“ markiert.
3. **Kopfbereich:** Die Seite liegt mit 6 Einstellungen an der Obergrenze. Einverstanden, dass weitere Optionen (z. B. Infoleiste) nur im Expertenmodus erscheinen?
4. **Eigener Meldungsbaustein** statt Snackbar (wegen der Barrierefreiheit). Einverstanden?
5. **Freigabe für Phase 4b.**

---

## 9. Git-Commits (Branch `claude/phase-4a-ux-entwuerfe`)

| Commit | Inhalt |
|---|---|
| `c789677` | Abschluss Phase 3 dokumentiert (Freigabe 5, A16, Designwechsel nur über Wir-mittendrin) |
| `e587389` | Bedienbausteine `packages/admin-ui` und klickbarer Verwaltungsentwurf |
| `a046a16` | Prüfung der Entwürfe (axe, Überlauf, Tastaturabläufe), barrierefreie Meldungen, CI-Job „ux“ |
| `207bd83` | Formatierung Build-Skript |
| `fd517e8` | UX-Dokumentation, ADR-026, ADR-020 fortgeschrieben |
| `60415db` | Artifact-Einstieg für den Entwurf, Seitenhintergrund |
| (dieser) | Backlog, Testkatalog, Phasenbericht 4a |
