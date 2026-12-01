# Zwischenbericht Phase 8 – Pakete 8-0 bis 8-3, Nachtrag 8-1

| Feld | Wert |
|---|---|
| Stand | 01.12.2026, Branch `claude/phase-8-qualitaet` (Basis: Version 0.10.3, PR thomasdanielowski-netizen/Vereinswerk#1 noch nicht zusammengeführt) |
| Freigabe | Freigabe 19 (Plan Phase 8). Fragen in §6 am 01.12.2026 entschieden: **Freigabe 20** (`docs/projekt/ergaenzungen-freigaben.md`) |
| Version | unverändert 0.10.3 im Code. Version 0.11.0 folgt mit Paket 8-7 |
| Teststatus | automatisiert und **emuliert** (Playwright, Lighthouse). Keine manuellen Prüfungen, keine Nutzertests, keine echten Geräte |

## 1. Zusammenfassung

| Paket | Stand |
|---|---|
| 8-0 Start | erledigt: Freigabe 19 dokumentiert, Testmatrix `docs/tests/manuell.md` für alle 33 `T-MAN-*` und 22 Nutzertest-Szenarien |
| 8-1 Funktion und Regression | **erledigt** (Nachtrag §7): von 229 automatisierten Tests 212 belegt, 9 teilweise, 8 für Phase 9 oder später, keiner ohne Nachweis; Update-Test 0.9.0/0.10.3 → aktuell; 9 Befunde behoben (V-1 bis V-9). Demo-Hänger untersucht: Blockade im Browser, Umgehung im Test, Ursache im Browser offen |
| 8-2 Sicherheitsaudit | erledigt: 0 kritisch/hoch, 1 mittel, 3 niedrig, alle behoben und getestet; 7 Härtungen; CI-Job „Sicherheit“ ([Bericht](phase-8-sicherheitsaudit.md)) |
| 8-3 Performance | Messung und CI-Job eingerichtet; 4 Befunde behoben. Mobil erfüllen 7 von 16 Seiten alle Budgets, 9 Seiten mit großen Fotos verfehlen das LCP-Ziel ([Bericht](phase-8-performance.md)) |
| Vorbereitung 8-4 bis 8-6 | Testmatrix mit Kurzanleitungen für NVDA, VoiceOver, TalkBack und Zoom 400 %; Nutzertest-Runde 3 vorbereitet |

## 2. Gefundene und behobene Fehler

| ID | Bereich | Befund | Behebung |
|---|---|---|---|
| S-1 | Sicherheit (mittel) | Kontaktdaten von Personen über die Blockbindung `core/post-meta` ohne Freigabe sichtbar | Filter `block_bindings_source_value` |
| S-2 | Sicherheit | Kalenderdatei passwortgeschützter Termine mit Inhalt | `ics_allowed()` prüft das Passwort |
| S-3 | Sicherheit | Verwaltungshinweis zeigte fremde Titel | nur in der Liste, nur bearbeitbare Einträge |
| S-4 | Datenschutz | Deinstallation mit „Daten löschen“ ließ Einsendungen und Schlüssel zurück | `uninstall.php` vollständig |
| P-1 | Performance | Layoutverschiebung 0,38 am Computer (Menü-Messung zu früh) | Skript nach dem Kopfbereich |
| P-2/P-3 | Performance | Banner ohne Priorität; Demo-Bilder ohne Bild-ID (1,2 MB auf der Startseite) | Banner priorisiert, Demo-Bilder verknüpft, Laden bei Bedarf |
| P-4 | Performance | 8 blockierende Stylesheets | 2 kleine eingebettet |
| E-1 | Darstellung | Überlange Wörter im Fließtext: 1591 px seitlicher Überlauf bei 390 px | `overflow-wrap` für Fließtext |
| T-1 | Test | Demo-Bildvergleich hing in zwei CI-Läufen 20 Minuten (Lebensfreude) | Zeitgrenzen je Schritt mit Meldung, Serverprotokoll als Artefakt. Untersuchung und Umgehung in Paket 8-1, siehe §7 |
| A-1 | Barrierefreiheit | Design Tradition: Markenwort-Orange `#ea670c` in Überschriften auf hellgrauem Abschnitt `#f0f0f0` mit 2,85 : 1 (nötig 3 : 1 für große Schrift). Gefunden am 30.11.2026 beim Prüflauf des Importpakets; `tools/check-contrast.mjs` prüfte dieses Paar nicht | Neues Token `brandword.heading-alt` (Tradition: #B9520A auf „Abschnitt alternativ“), Paar in der Kontrastprüfung ergänzt; Gegenprobe ohne Token meldet 2,85 : 1 als Fehler |
| G-1 | Darstellung | Galerien: Bilder mit Bild-ID ab dem 4. Bild 0 px hoch (390 px, mit Bildunterschrift); im Stil „Masonry“ flach auf allen Breiten. Folge von P-3: Mit Bild-ID ergänzt WordPress `sizes="auto"`, der Browser setzt dafür `contain: size`, die Bilder haben in der Flex-Spalte von Core keine eigene Höhe mehr | Bild bestimmt seine Höhe aus Breite und Seitenverhältnis (schmale Bildschirme), Masonry behält das Seitenverhältnis aus width/height; Regressionstest `galerie-bildhoehen.spec.js` (Gegenprobe ohne Korrektur schlägt fehl) |
| T-2 | Test | Referenzbilder der Suchseiten zeigten das Datum der Seiten der Testseite, also den Tag des CI-Laufs. Ein Kontrolllauf an einem anderen Tag wäre deshalb fehlgeschlagen | Seiten der Testseite mit festem Datum (`seed-review-site.php`). Der Galerie-Test holt jedes Bild gezielt ins Bild, statt per Mausrad zu scrollen; das lud in Firefox und WebKit nicht alle Bilder |
| W-2 | Werkzeugleiste (Rückmeldung des Auftraggebers) | Auf einer Seite mit beiden Fassungen zeigte die Leiste nur „Leichte Sprache“ als Schnelllink. „Einfache Sprache“ stand nur unter „Alle Hilfen“ | Leiste zeigt jede vorhandene Fassung als Schnelllink; auf der Fassung nur „Ausführliche Fassung“; nur veröffentlichte Fassungen. Tests: PHPUnit und E2E (Chromium, Firefox, WebKit) mit allen geforderten Fällen, Gegenprobe ohne Änderung schlägt fehl |
| V-1 | Barrierefreiheit (Paket 8-1) | Akkordeon und Registerkarten von WordPress verbargen ohne JavaScript alle Antworten und Karteninhalte (`hidden` im Code) | `inc/Design/NoScript.php`: `<noscript>`-Stil zeigt alles, Kartenleiste aus, Beschriftung je Karte; mit JavaScript unverändert. Test `akkordeon-tabs.spec.js` (3 Browser), Gegenprobe ohne Korrektur schlägt fehl |
| V-2 | Barrierefreiheit (8-1) | Hauptmenü ohne zugänglichen Namen, Fußmenü „ 2“ (WordPress hängt bei gleichen Menütiteln eine Zahl an) | „Hauptmenü“ und „Menü im Fußbereich“, solange kein eigener Name gesetzt ist; Test in `seiten.spec.js` |
| V-3 | Hilfe (8-1) | 32 von 140 Einstellungen ohne Hilfetext; die Einstellungssuche durchsuchte keine Hilfetexte (A05.46) | Texte ergänzt (Deutsch in Du-Form), Suche bezieht Hilfetexte ein; `CompletenessTest`, Vitest (Gegenprobe schlägt fehl) |
| V-4 | Vereinsneutralität (8-1) | Fehlermeldung zur BIC nannte die BIC der Bank des Referenzvereins als Beispiel | Beispiel der Bundesbank; Prüfung `tools/check-no-hardcode.mjs` in der CI |
| V-5 | Dokumentation (8-1) | 8 Hooks ohne DocBlock; Lizenzregister ohne 6 Dateien (Design-Vorschaubilder, Theme-Bild, ein Partner-Logo) und 25 Abhängigkeiten | ergänzt; Prüfungen `check-hooks-doc.mjs` (mit Hook-Referenz) und `check-licenses.mjs` in der CI |
| V-6 | Paketbau (8-1) | Das ausgelieferte Core-Paket 0.10.3 wurde mit veraltetem Build gepackt: alle `block.json` tragen 0.10.0 (betrifft nur die Cache-Kennung der Block-Dateien) | `build-zip` bricht künftig ab, wenn Block-Version ≠ Paketversion (Gegenprobe: bricht ab) |
| V-7 | Projekt (8-1) | 93 automatisierte Tests ohne Ergebnisnachweis, 59 davon im Testcode nirgends; im Testkatalog stand seit Phase 3 „geplant“ statt „automatisiert – bestanden“ in der Statustabelle | Nachweis-Abgleich in `npm run check` und CI; Tests ergänzt (§7); Statustabelle korrigiert |
| V-8 | Darstellung (8-1) | Akkordeon: Lange Wörter in Fragen wurden mit den Textabständen nach WCAG 1.4.12 in WebKit abgeschnitten (Titel mit `overflow: hidden` von WordPress) | Titel bricht um (`overflow: visible`, `overflow-wrap: anywhere`, Silbentrennung); gefunden von `a11y-durchlauf.spec.js` |
| V-9 | Performance (8-1, eigener Fehler) | Erste Fassung von P-6 setzte `fetchpriority="auto"`. WordPress zählte diese Bilder nicht mehr mit und lud alle weiteren Bilder sofort statt bei Bedarf | Gefunden vom Galerie-Test in der CI (Lauf 46644345438). Neue Fassung entfernt nur die hohe Priorität; Regressionstest für das Laden bei Bedarf |
| V-10 | Darstellung (Freigabe 21 Teil) | Werkzeugleiste: Auf Seiten mit Fassungen in Einfacher oder Leichter Sprache stand zwischen Leiste und Kopfbereich ein Abstand von 1,5em. Das `<noscript>` mit den Links zu den Fassungen steht hinter der Leiste, darum griff die Regel „kein Blockabstand nach der Leiste“ nicht. Seit den Sprachfassungen (7b) | CSS-Regel auch nach dem `<noscript>`; Regressionstest in `toolbar.spec.js`, Gegenprobe ohne Korrektur: 24 px. Gefunden mit dem neuen Tradition-Vergleich |
| V-11 | Robustheit (Freigabe 21 Teil) | Gespeicherte Schriftpaare aus dem Assistenten (0.10.3 und älter) hätten nach der Teilung der Schriften auf Latin gezeigt; Zeichen wie Ł, Ž, Ş wären in einer Ersatzschrift erschienen | `Design/FontSubsets` ergänzt beim Ausliefern die Latin-Ext-Datei, die gespeicherten Daten bleiben unverändert; `FontSubsetsTest` |

## 3. Tests

| Prüfung | Ergebnis |
|---|---|
| PHPUnit | 340/340 (zusätzlich `ToolbarTest` +2: Schnelllinks, nur Veröffentlichtes) (neu: `SecurityAuditTest` 10, `HeroImageTest` 3, `SignatureVerifierTest` +2, `DemoTest` +Bild-IDs) |
| PHPCS, PHPStan, Lint, `npm run check` | bestanden |
| Vitest | 101/101 |
| E2E Chromium (lokal, neue und betroffene Specs) | `datenerhalt`, `extremdaten`, `design-roundtrip`: bestanden |
| Secret-Scan | 2968 Dateien, 34 Pakete ohne Fund |
| CI | Lauf mit `[visual-baseline]`: siehe §5 |

## 4. Was Menschen tun müssen (8-4 bis 8-6)

Der Auftraggeber organisiert Personen, Termine und Geräte (Freigabe 19).

- **Unterlagen:**
  - `docs/tests/manuell.md`: Matrix, Kurzanleitungen, Protokoll;
  - `docs/tests/nutzertests/runde-1` bis `runde-3`;
  - Testinstallation nach `docs/testinstallation/README.md`.
- **Mindestumfang für die Abnahme (§22):**
  - Screenreader-Stichproben mit NVDA, VoiceOver (macOS, iOS) und TalkBack;
  - Tastatur;
  - Zoom 400 %;
  - echte Android- und iOS-Geräte;
  - Nutzertest-Runde 3 mit 3–5 Vereinsmitgliedern.

## 5. CI

| Lauf | Commit | Ergebnis |
|---|---|---|
| 46584656065 `[visual-baseline]` | Galerie G-1, Kontrast A-1 | Pflicht-Jobs grün außer E2E Firefox/WebKit. Ursache: Der neue Galerie-Test lud Bilder per Mausrad, das ist dort unzuverlässig; behoben (T-2). Dazu je ein einmalig instabiler Test (T-E2E-LOCKING, T-E2E-FORM-BUILDER), lokal bestanden. Referenzbilder geprüft: 58 Abweichungen, alle erklärbar; die Suchseiten waren datumsabhängig (T-2) |
| 46589926221 `[visual-baseline]` | festes Seitendatum, Galerie-Test | **grün**. Gegenüber Lauf 46584656065 ändern sich nur die Suchseiten (festes Datum, beabsichtigt) und Kantenglättung. 77 Referenzbilder übernommen, nach Sichtprüfung aller Abweichungsgruppen |
| 46620129845 Kontrolllauf (ohne Marker) | Schnelllinks W-2, übernommene Referenzbilder | **grün**: alle 19 Pflicht-Jobs, darunter E2E Chromium/Firefox/WebKit, visuelle Prüfung, Demo-Webseiten. Rot nur der nicht blockierende Job „Performance“ (bekannte mobile LCP-Werte, Frage P-5 in §6) |

**Geprüfte Abweichungsgruppen der übernommenen Referenzbilder:**

- Galerien: sichtbar gleich, die Bilder sind jetzt in passenden Größen geladen (srcset).
- Demo-Seiten mit Fotos: Bildneuberechnung, sichtbar gleich.
- Suchseiten: festes Datum, Reihenfolge der Treffer jetzt stabil.
- Klarheit, Zeitraum im Projekt: passt durch E-1 (Umbruch langer Wörter, auch `dd`) in eine Zeile; die Daten sind maskiert.
- Logos und Knöpfe: 1–2 px Kantenglättung.

Darstellungsfehler habe ich keine gefunden.

## 6. Fragen zur Freigabe

1. **P-5, LCP mobil bei großen Fotos:** Nur die Demo-Medien stärker komprimieren (Empfehlung, betrifft keine eigenen Bilder), oder zusätzlich die Bildqualität für alle Uploads senken?
2. **P-6, hohe Priorität für Bilder:** Bei Seiten ohne Bild-Banner gibt WordPress dem ersten großen Bild hohe Priorität, auch wenn es weiter unten steht. Soll das Theme das auf Bilder im ersten Abschnitt beschränken (Eingriff in eine WordPress-Standardregel)?
3. **Lighthouse blockierend:** Soll der CI-Job „Performance“ blockieren, sobald die Budgets erreicht sind, oder dauerhaft nur berichten?
4. **Weiter mit 8-1:** Update-Test von 0.9 auf die aktuelle Version und die restlichen geplanten Tests aus dem Katalog. Einverstanden, das als Nächstes zu machen, während du die Termine für 8-4 bis 8-6 planst?
5. **PR #1:** Soll ich auf das Zusammenführen warten, bevor ein PR für Phase 8 entsteht? Oder soll der Phase-8-PR auf den Branch von PR #1 zielen?

**Entscheidungen (Freigabe 20, 01.12.2026):** 1. nur Demo-Fotos komprimieren; 2. hohe Ladepriorität auf den ersten Abschnitt beschränken; 3. Performance-Job blockierend, sobald die Budgets erreicht sind (Toleranz ±2 Punkte); 4. als Nächstes 8-1 mit P-5, P-6 und dem Performance-Job; 5. Entwurfs-PR auf den Branch von PR #1.

## 7. Nachtrag Paket 8-1 (01.12.2026, Freigabe 20)

### 7.1 Ergebnis

| Schritt | Ergebnis |
|---|---|
| Nachweis-Abgleich | 229 automatisierte Tests: **212 belegt**, 9 teilweise (mit benannter Lücke), 6 Phase 9, 2 später, **0 ohne Nachweis**. Prüfung `tools/projekt/check-testnachweise.py` in `npm run check` und CI |
| Lücken geschlossen | neue Tests (emuliert): Akkordeon und Registerkarten (Tastatur, ohne JavaScript), Vorschau unveröffentlichter Seiten, Kind-Theme, Rechts-nach-links, Barrierefreiheit im Durchlauf (Textabstände, Zielgrößen, Fokus, Tastaturfalle) in 4 Designs, Plugin mit Twenty Twenty-Five, Mitglied werden, Fußbereich je Design, Untermenü; PHPUnit `CompletenessTest` (Hilfetexte, Rollen, SQL-Injection, Brotkrumen, Maskierung aller Vorlagen, Designs per Filter); Prüfwerkzeuge für Vereinsdaten im Code, Lizenzregister, Hook-Dokumentation, Übersetzungen |
| Update-Test | 0.9.0 → aktuell und 0.10.3 → aktuell: Daten, Einstellungen, verschlüsselte Einsendung erhalten, Seiten ohne PHP-Fehler. Neuer CI-Job „Update-Test“ |
| P-5, P-6 | umgesetzt; P-6 nach einem eigenen Fehler korrigiert (V-9) |
| Performance-Job | 26 von 32 Messungen im Budget (vorher 24). Er bleibt berichtend, weil 6 Seiten mobil das LCP-Ziel verfehlen ([Performance-Bericht §7](phase-8-performance.md)) |
| Befunde | V-1 bis V-9 in §2, alle behoben und mit Test |

### 7.2 Demo-Hänger (T-1)

**Beobachtung:**
- CI: In 20 Läufen bis 30.11., 11:55 Uhr hing der Demo-Job nie, danach in 4 von 13 Läufen. Zwischen dem letzten guten und dem ersten hängenden Lauf änderten sich nur Referenzbilder; Browser (Chromium 153) und Runner-Image waren gleich.
- Lokal reproduziert, mit eigener Installation (`tools/demo/haenger-test.sh`): **12 Hänger in 90 Läufen**, nur im Design Lebensfreude, nur beim Scrollen durch die Seite, auf allen Breiten.

**Diagnose** (`WM_DEMO_TIMING=1`, `tools/demo/renderer-zustand.sh`):
- Die Seite antwortet nicht mehr: kein Skript, keine Bildschirmaufnahme, kein Anhalten im Debugger. Kein Dialog, kein Absturz, kein Skriptfehler, keine offene Anfrage.
- Betriebssystem: Der Haupt-Thread des Renderers wartet unbegrenzt auf ein Ereignis (Bedingungsvariable ohne Zeitlimit, 0 CPU). Alle übrigen Threads in Renderer, Browserprozess und GPU-Prozess sind untätig.
- Folgerung: Die Blockade sitzt im Browser selbst (eine Wartestelle, die nie geweckt wird), nicht in einem Skript der Seite. Ohne Symbole des Browsers lässt sich die Stelle nicht benennen. Welche Eigenschaft von Lebensfreude sie auslöst, ist offen. Silbentrennung und Werkzeugleiste kommen in allen Designs vor, und die Vorlesefunktion startet nur auf Klick.

**Umgehung im Test:** Blockiert eine Seite, öffnet der Demo-Test sie einmal in einem frischen Browserkontext neu und prüft sie dort vollständig. Erst ein zweiter Hänger lässt den Test scheitern. Lokal geprüft: Der zweite Versuch bestand, der Lauf ging weiter.

**Nachtrag 01.12.2026:** Im Kontrolllauf 46712486233 blockierte der Renderer erstmals bei der Demo **Tradition**, diesmal bei der Ganzseiten-Aufnahme statt beim Scrollen. Der zweite Versuch greift seitdem bei jeder Zeitüberschreitung eines Seitenschritts, nicht nur beim Scrollen.

**Offen:** Ob echte Browser auf echten Geräten betroffen sind, ist nicht bekannt. Prüfpunkt in `docs/tests/manuell.md` (T-MAN-VIEWPORTS): Lebensfreude zügig durchscrollen und auf Einfrieren achten.

### 7.3 Referenzbilder

Lauf 46650719521 (`[visual-baseline]`) brachte 74 geänderte Referenzbilder. Jede Gruppe ist geprüft und erklärbar:

| Gruppe | Bilder | Erklärung |
|---|---|---|
| Verwaltung „Bewegung“, „Schrift und Layout“ | 3 | neue Hilfetexte (V-3) |
| FAQ/Akkordeon 390 px | 7 | Kante von 1 px am ersten Buchstaben, Titel schneidet nicht mehr ab (V-8) |
| Beiträge/Slider 390 px | 8 | Text im Platzhalterfoto. Das Bild wechselt seit Wochen zwischen zwei Zuständen ohne zugehörige Codeänderung (bytegleich mit Commit 34cade6). Lokal ist es mit und ohne P-6 pixelgleich; unter der Toleranz |
| Lebensfreude Startseite, Tradition Projekte | 3 | höchstens 16 Tonwerte, Kantenglättung |
| Demo-Webseiten | 53 | Fotos mit Bildqualität 70 (P-5): sichtbar gleich, höchstens 0,01 % der Pixel deutlich verschieden |

Darstellungsfehler habe ich keine gefunden.

### 7.4 CI

| Lauf | Commit | Ergebnis |
|---|---|---|
| 46644345438 `[visual-baseline]` | 3851650 | E2E in allen drei Browsern rot: Der Galerie-Test fand V-9. „Installationspakete“ rot: Die neue Übersetzungsprüfung verglich Zeilenverweise; korrigiert |
| 46650719521 `[visual-baseline]` | e7fb866 | alle Pflicht-Jobs grün außer „Demo-Webseiten“ (T-1, Lebensfreude Kontakt 768 px). Visuelle Prüfung, Update-Test und E2E grün; Lighthouse 26/32 |
| 46668063631 Kontrolllauf (ohne Marker) | 163a857 | **grün**: alle 20 Pflicht-Jobs, darunter E2E Chromium/Firefox/WebKit, visuelle Prüfung, Demo-Webseiten (4/4, kein Hänger, Wiederholung nicht nötig), Update-Test. Rot nur der berichtende Job „Performance“ (6 Seiten LCP mobil, §7.1) |

**Statusspalten:** Im Testkatalog stehen 221 Tests auf „automatisiert – bestanden (CI-Lauf 46668063631)“; 9 davon mit dem Zusatz „teilweise“ und Verweis auf die Lücke. Im Backlog stehen 191 Zeilen auf „automatisiert – bestanden“, deren Tests alle belegt sind.

### 7.5 Fragen zur Freigabe 21

1. **LCP mobil auf 6 Seiten** (Projektlisten, Startseiten Gemeinschaft und Lebensfreude, Beitrag Lebensfreude): Kartenbilder auf Listen nach dem ersten erst bei Bedarf laden und die Schriften von Lebensfreude auf die benötigten Zeichen reduzieren? Erst dann kann der Performance-Job blockieren.
2. **`help_anchor`** (T-UNIT-HELP-INDEX): Das Feld ist bei keiner Einstellung gesetzt und wird nicht genutzt, die Hilfe steht direkt an der Einstellung. Feld streichen oder Sprungmarken in die Hilfeartikel einführen?
3. **Migrationsprüfung** (T-UNIT-MIGRATION-SCHEMA): Es gibt keinen Migrationsmechanismus, weil sich das Datenformat seit 0.9.0 nicht geändert hat; der Update-Test prüft den Datenerhalt. Test zurückstellen, bis die erste Formatänderung kommt?
4. **Design-Entwurf ohne If-Match** (T-UNIT-OPTIMISTIC-LOCK, teilweise): Konflikte fallen erst beim Veröffentlichen auf (409). Reicht das, oder soll jede Änderung am Entwurf schon geprüft werden?
5. **Weitere teilweise belegte Tests:** Sollen die übrigen sieben Lücken in 8-7 geschlossen werden oder mit Begründung offen bleiben?
   - Veröffentlichungsschutz aller Aktionen;
   - ZIP-Inhalt gegen Entwicklungsdateien;
   - Kartenauszug als Unit-Test;
   - JSON-Schema für `design.json`;
   - feste Farben in Patterns;
   - Versionsangaben in der Doku;
   - Tradition-Vergleich in der CI.
6. **T-1:** Die Umgehung im Test belassen und den Prüfpunkt an echten Geräten abwarten?

## 8. Nachtrag Freigabe 21 (Teil) (01.12.2026)

Antworten auf §7.5 (`docs/projekt/ergaenzungen-freigaben.md`): LCP-Maßnahmen umsetzen, `help_anchor` streichen, Migrationsprüfung zurückstellen, Design-Entwurf wie bisher, sieben Teilnachweise jetzt schließen, Demo-Hänger an echten Geräten prüfen. Nachfrage zu A39.10: Das Abnahmekriterium lautet jetzt „Link je Einstellungsbereich ins Handbuch“; umgesetzt wird es mit den Handbüchern in Phase 9.

### 8.1 Umgesetzt

| Punkt | Ergebnis |
|---|---|
| Kartenbilder auf Listen | Nur das erste Beitragsbild einer Abfrage-Schleife lädt sofort; PHPUnit mit Gegenprobe |
| Schriften | Latin und Latin-Ext getrennt (`unicode-range`). Vorgeladen wird nur Latin. Lebensfreude lädt anfangs 81 statt 135 kB. E2E in drei Browsern: deutscher Text lädt kein Latin-Ext, „Łódź, Žižkov, Şişli“ schon. Gespeicherte Schriftpaare werden ergänzt (V-11) |
| `help_anchor` | Feld entfernt (Registry, beide Kernkopien); A39.10 neu gefasst |
| Teilnachweise | alle sieben geschlossen. Neu: <br>– `check-patterns.mjs` <br>– `check-zip.mjs` <br>– `schemas/design.schema.json` und `DesignManifestTest` <br>– `CardExcerptTest` <br>– Versionsangaben in der Doku <br>– Veröffentlichungsschutz (E2E über alle Verwaltungsbildschirme und PHPUnit-Inventur aller 35 schreibenden Routen) <br>– Tradition-Vergleich in der CI |
| Nachweis-Abgleich | 229 automatisierte Tests: **221 belegt, 0 teilweise**, 6 Phase 9, 2 später (T-PERF-CACHE in 8-5; T-UNIT-MIGRATION-SCHEMA zurückgestellt) |

**Ergebnisse der neuen Prüfungen:**

- **Veröffentlichungsschutz:** 43 Aktionen auf 23 Bildschirmen geklickt, keine Veröffentlichung und keine Löschung ohne Bestätigung.
  - Löschen, Zurücksetzen, Wiederherstellen, Importieren und Veröffentlichen fragen nach.
  - „Entfernen“ in Navigation und Kopfbereich ändert nur den Entwurf.
- **Tradition-Vergleich:** 59 bekannte Abweichungen, davon 32 seit Phase 7. Die übrigen 27 sind Logo-Positionen: Das Logo sitzt genau um die Höhe der Werkzeugleiste tiefer (53 px Desktop, 105 px bei 1024 und 768 px). Die Leiste ist seit dem Importpaket 0.10.3.1 eingeschaltet. Die CI scheitert nur bei neuen Abweichungen.
- **Befund V-10** wurde dabei gefunden und behoben.

### 8.2 CI

| Lauf | Commit | Ergebnis |
|---|---|---|
| 46704790442 `[visual-baseline]` | 44976ca | Visuelle Prüfung, E2E und Demo-Webseiten grün. Rot waren: <br>– „Installationspakete“: Die CI lädt WP-CLI jeweils neu, und die neue Version 2.13 kennt `i18n make-json --no-purge` nicht mehr; jetzt fest auf 2.12.0. <br>– „Tradition-Vergleich“: Die Vereinsinhalte liegen nicht im Repository; nach deiner Entscheidung vergleicht die CI jetzt die Demo. <br>55 Referenzbilder geprüft und übernommen: Kartenbilder laden bei Bedarf, dadurch wird der Text im Platzhalterfoto anders verkleinert; sonst Kantenglättung ≤ 12 Tonwerte. Die Schriftteilung ändert die Darstellung nicht |
| 46712486233 Kontrolllauf | a011b07 | alle Pflicht-Jobs grün außer „Demo-Webseiten“: Der Renderer blockierte bei Tradition während der Ganzseiten-Aufnahme (T-1). Der zweite Versuch griff dort noch nicht; jetzt erweitert |
| 46718616302 Kontrolllauf | d1fae18 | **grün**: alle 20 Pflicht-Jobs, darunter die neuen Prüfungen (Vorlagen, ZIP-Inhalt, Tradition-Vergleich der Demo, Veröffentlichungsschutz in E2E). Rot nur der berichtende Job „Performance“ |

**Statusspalten:**
- Im Testkatalog stehen 11 Tests auf „automatisiert – bestanden (CI-Lauf 46718616302)“: die sieben bisher teilweise belegten, dazu Hilfetexte, optimistisches Sperren, Schriften und Sprachfassungen in der Werkzeugleiste.
- Keine Zeile ist mehr „teilweise“.
- Im Backlog wechseln 9 Zeilen auf „automatisiert – bestanden“. A39.10 bleibt „geplant“ (Phase 9).

### 8.3 Lighthouse

CI-Lauf 46704790442 ([Performance-Bericht §8](phase-8-performance.md)):
- **29 von 32** Messungen im Budget (vorher 26), alle Scores ≥ 96.
- Außerhalb liegt nur noch der LCP mobil auf drei Seiten:
  - Projekte Gemeinschaft: 2,71 s;
  - Startseite Lebensfreude: 2,63 s;
  - Projekte Klarheit: 2,63 s.
- Der Job bleibt berichtend.

### 8.4 Fragen zur Freigabe 21 (Abschluss Phase 8)

1. **LCP auf drei Seiten:** Kleinere Banner- und Kartenbilder für Smartphones (z. B. Bildgröße 640 px statt 768 px für die ersten Bilder) oder die Demo-Fotos der Listen mit Qualität 60? Erst bei 32 von 32 wird der Performance-Job blockierend.
2. **Tradition-Vergleich mit Vereinsinhalten:** Er läuft weiter nur lokal. Soll ich ihn vor jedem Release ausführen und das Ergebnis im Bericht festhalten?

**Entscheidungen (01.12.2026):**
1. LCP auf drei Seiten: so lassen. Das ist jetzt die bekannte Einschränkung BE-15; der Performance-Job bleibt dauerhaft berichtend.
2. Tradition-Vergleich mit Vereinsinhalten: nur auf Anfrage.
