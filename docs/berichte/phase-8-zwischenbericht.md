# Zwischenbericht Phase 8 – Pakete 8-0 bis 8-3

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
| 8-1 Funktion und Regression | **teilweise**: Datenerhalt der Module über Theme-Wechsel und Plugin-Aus, Extremdaten (ein Befund behoben). Offen: Update-Test 0.9 → aktuell, weitere geplante Tests aus dem Katalog, Ursache des Demo-Hängers |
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
| T-1 | Test | Demo-Bildvergleich hing in zwei CI-Läufen 20 Minuten (Lebensfreude) | Zeitgrenzen je Schritt mit Meldung, Serverprotokoll als Artefakt; Ursache offen |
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
