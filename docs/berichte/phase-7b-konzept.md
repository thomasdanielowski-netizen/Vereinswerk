# Bericht Teilphase 7b-1 – Konzept und Entwürfe der Barrierefreiheits-Werkzeugleiste

| Feld | Wert |
|---|---|
| Phase | 7b-1 – technisches Konzept, ADR und klickbare Entwürfe der Werkzeugleiste für Besucher (Ergänzung W, Teil-Freigabe 15) |
| Zeitraum | 29.11.2026 |
| Branch | `claude/phase-7b-werkzeugleiste` (von `claude/phase-7-demos`) |
| Stand | Konzept `docs/konzepte/werkzeugleiste.md`, ADR-035 (vorgeschlagen), Entwürfe `docs/ux/werkzeugleiste/` und `docs/ux/entwurf/#/gestalten/werkzeugleiste`; UX-Tests 185/185 lokal grün; CI siehe Abschnitt 4 |
| Klickbarer Entwurf | [Artifact „Werkzeugleiste Entwurf 7b“](https://claude.ai/artifact/UD4dxRkCErgtL8GMs5ifjb) (privat); im Repository `docs/ux/artifact.html`, `docs/ux/werkzeugleiste/index.html` |
| Verfasst von | Claude (Projektteam) |
| Freigabe | **ausstehend (Freigabe 16)** – erst danach beginnt 7b-2 (Umsetzung, Version 0.10.0) |

> **Hinweis zum Teststatus:** Geprüft wurden nur die Entwürfe, automatisch in Chromium (emuliert): axe, Überlauf, Skriptfehler, Tastaturablauf, Speichern, Kontrast, Vorlesen mit **nachgebildeter** Sprachausgabe. Echte Stimmen, Screenreader, echte Geräte und Browser-Zoom bis 400 % sind nicht geprüft (Phase 8). Am Theme und am Plugin wurde in 7b-1 **nichts** geändert.

---

## Kurzfassung

- **Konzept** mit 17 Abschnitten. Es ordnet jeden der 171 Backlog-Einträge W01–W13 einem Abschnitt zu (Anhang A) und zeigt, worauf die Leiste im vorhandenen Code aufsetzt:
  - Einhängestellen im Kopfbereich, Design-Tokens, Einstellungs-Registry, Bausteine der Verwaltung, Cockpit- und Editor-Prüfungen, Seiten-Meta wie beim SEO-Feld.
- **ADR-035 (vorgeschlagen):**
  - Leiste und Darstellung im **Theme**, Sprachfassungen im **Plugin**.
  - Ein Einstellungsabschnitt `toolbar` ohne Doppelung mit „Barrierefreiheit“.
  - Zustand nur im Browser (Sitzung, dauerhaft nur nach Häkchen).
  - Kontrastmodi über die 22 gemeinsamen Farb-Tokens.
  - Vorlesen nur mit lokalen Stimmen; Online-Stimmen nur, wenn der Administrator sie erlaubt und der Besucher zustimmt.
- **Klickbare Entwürfe auf echten Demo-Seiten der vier Designs** (Start, Kontakt, Leichte Sprache):
  - Alle Hilfen wirken: Schrift 100–200 %, drei bzw. vier Kontrastmodi, Abstände, Links, Bewegung, Leselinie, Vorlesen mit den Stimmen des Browsers, Leichte Sprache, Merken, Zurücksetzen.
  - Alle vier Varianten und die Smartphone-Darstellung.
- **Einstellungsbereich in der Verwaltung** (Entwurf) mit Live-Vorschau in drei Gerätebreiten, Einsteiger- und Expertenmodus und Kontrastampel.
- **Tests:** 58 neue UX-Tests für die Leiste; der neue Verwaltungsbildschirm in 4 Breiten × 2 Modi; alle 185 UX-Tests grün.

---

## 1. Ergebnisse

### 1.1 Die Leiste in den vier Designs (Standard: Leiste über der Navigation, 1440 px)

| Bild | Inhalt |
|---|---|
| ![Gemeinschaft](phase-7b/01-leiste-gemeinschaft.jpg) | Gemeinschaft: Leiste in `base-alt`, Schrift „A− 100 % A+“, Hoher Kontrast, Vorlesen, „Leichte Sprache“ (Startseite hat eine Fassung), „Alle Hilfen“ |
| ![Lebensfreude](phase-7b/02-leiste-lebensfreude.jpg) | Lebensfreude: dieselbe Leiste in den Farben des Designs über dem dunklen Kopf |
| ![Klarheit](phase-7b/03-leiste-klarheit.jpg) | Klarheit: über der Infoleiste |
| ![Tradition](phase-7b/04-leiste-tradition.jpg) | Tradition: Pillenform der Buttons, Orange als Linkfarbe |
| ![Bedienfeld](phase-7b/05-bedienfeld-leiste.jpg) | „Alle Hilfen“: Gruppen Schrift, Kontrast, Lesen, Bewegung, Vorlesen, Sprache; „Einstellungen auf diesem Gerät merken“, „Alle Einstellungen zurücksetzen“, Hinweis „ersetzt keinen Screenreader“ |

### 1.2 Varianten und Smartphone

| Bild | Inhalt |
|---|---|
| ![Navigation](phase-7b/06-variante-navigation.jpg) | „In der Navigation“: Schaltfläche „Bedienungshilfen“ vor dem Spenden-Button (verstärkt den Menü-Umbruch, OE-11) |
| ![Seitlich](phase-7b/07-variante-seitlich.jpg) | „Seitlich aufklappbar“: Lasche am rechten Rand, Bedienfeld fährt ein (hier mit Modus „Gelb auf Schwarz“) |
| ![Symbol](phase-7b/08-variante-symbol.jpg) | „Symbol mit Menü“: Schaltfläche unten rechts, Bedienfeld darüber |
| ![Smartphone](phase-7b/09-smartphone-klarheit.jpg) | Smartphone (390 px): Schaltfläche „Hilfen“ am Rand; das Bedienfeld öffnet als Fläche von unten |

### 1.3 Wirkung der Hilfen

| Bild | Inhalt |
|---|---|
| ![Kontrast](phase-7b/10-kontrastmodi-gemeinschaft.jpg) | Kontrastmodi hell, dunkel, gelb (Gemeinschaft): Text ≥ 7 : 1, Links unterstrichen, Titelbild mit deckender Fläche, Fotos und Logo unverändert |
| ![200 %](phase-7b/11-schrift-200-tradition.jpg) | Schrift 200 % (Tradition): Leiste zweizeilig, Navigation zeigt den Menü-Button, kein Überlauf |
| ![Lesehilfen](phase-7b/12-lesehilfen-leichte-sprache.jpg) | Seite in Leichter Sprache mit Zeilen- und Wortabstand, hervorgehobenen Links und Leselinie; in der Leiste „Ausführliche Fassung“ |

### 1.4 Einstellungsbereich (Verwaltung)

| Bild | Inhalt |
|---|---|
| ![Einsteiger](phase-7b/13-verwaltung-einsteiger.jpg) | „Webseite gestalten › Barrierefreiheits-Werkzeugleiste“: Hilfe, Hinweis „kein Nachweis der WCAG-Konformität“, Schalter „Leiste zeigen“ (Standard aus), Darstellung mit Schemabildern, Live-Vorschau Computer/Tablet/Smartphone |
| ![Experte](phase-7b/14-verwaltung-experte-gestaltung.jpg) | Expertenmodus: Farben mit Kontrastampel, Größe, Abstände, Beschriftung (nie nur Symbol), Position, Scrollverhalten, Gelb-Modus, Online-Stimmen nach Rückfrage |

---

## 2. Technische Entscheidungen (Vorschlag ADR-035)

| Entscheidung | Begründung |
|---|---|
| Leiste und Darstellung im Theme, Sprachfassungen im Plugin (Filter `wir_mittendrin_language_versions`) | Darstellung hängt an Kopf, Tokens und Designs; Zuordnungen müssen einen Theme-Wechsel überstehen |
| Ein Abschnitt `toolbar`; „Barrierefreiheit“ bleibt Website-Standard | keine doppelten Einstellungen (W11.10); Schriftstufe × `type_scale` |
| Zustand als Attribute an `<html>`, gesetzt vor dem ersten Zeichnen | kein Aufblitzen (W08.03), Seiten-Caches bleiben gültig |
| `sessionStorage` nach einer Wahl, `localStorage` nur nach Häkchen; kein Cookie | ausdrücklich gewünschte Funktion; dauerhafte Speicherung nur auf eigenen Wunsch (§ 25 TDDDG; keine Rechtsberatung) |
| Kontrastmodi über die 22 gemeinsamen Farb-Slugs | eine Palette je Modus für alle Designs, keine Invertierung, Medien unverändert |
| Vorlesen nur mit `localService`-Stimmen; Online nur nach Wahl und Rückfrage | Teil-Freigabe 15 |
| Bedienmuster Aufklappen statt modalem Dialog | Besucher sehen die Wirkung sofort und lesen weiter; Escape schließt, Fokus zurück |
| Laden bei Bedarf | aus = nichts; Vorlesen, Leselinie, Kontrast-CSS erst bei Nutzung |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| `tests/ux/werkzeugleiste.spec.js` | 4 Designs × 4 Varianten × 3 Breiten (1440/768/390) mit offenem Bedienfeld: axe (WCAG 2.2 AA, schwere Verstöße), Überlauf, Skriptfehler | automatisiert, emuliert |
| ebenda, Abläufe | Tastatur (öffnen, 200 %, Kontrast dunkel, Escape mit Fokus zurück, Zurücksetzen löscht Speicher); Sitzung vs. „merken“; gesperrter Speicher; Kontrast dunkel (Farben, keine Bildfilter, axe); Sprachfassungen (nur vorhandene, Weg zurück); Vorlesen mit lokaler, nur Online- und erlaubter Online-Stimme (nachgebildet); ohne JavaScript keine Leiste; Übersicht (axe, Überlauf) | automatisiert, emuliert |
| `tests/ux/entwurf.spec.js` | neuer Bildschirm „Barrierefreiheits-Werkzeugleiste“ in 4 Breiten × 2 Modi (axe, Überlauf, Fehler) | automatisiert, emuliert |
| Sichtprüfung | 4 Designs, Varianten, Modi, 200 %, Smartphone (Bilder oben) | durch Claude, emuliert |
| Echte Stimmen, Screenreader, Geräte, Zoom 400 % | – | **nicht durchgeführt** (Phase 8) |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| UX-Tests lokal | **185 / 185 bestanden** (58 neu für die Leiste, 8 für den neuen Verwaltungsbildschirm) |
| Lint JS/CSS | ohne Fehler |
| `npm run check` | bestanden (Backlog mit W01–W13) |
| CI | Lauf 46306967172: UX-Job **fehlgeschlagen** (56 Tests, 404 und Skriptfehler: sieben gebaute WordPress-Dateien der Aufnahmen unter `build/` und `dist/` waren durch `.gitignore` nicht im Repository; lokal vorhanden). Behoben mit Ausnahmeregel in `.gitignore`, vorab in einer sauberen Kopie des Repository-Stands geprüft (185/185). Lauf 46308039796: **17 von 17 Jobs grün** |

---

## 5. Gefundene und behobene Fehler (in den Entwürfen)

| Fehler | Fundstelle | Status |
|---|---|---|
| Gewählter Zustand in Tradition: Weiß auf Orange 3,3 : 1 (axe) | UX-Tests | behoben (`primary-strong`, Konzept §17) |
| Bedienfeld in Tradition oval (Rundung der Pillen-Buttons) | Sichtprüfung | behoben (Rundung wie Karten) |
| Streifen von 24 px über dem Kopf (Blockabstand von WordPress) | Sichtprüfung | behoben |
| Schalter „Hoher Kontrast“ im dunklen Modus weiß auf weiß | Sichtprüfung | behoben |
| Bilder der Demos in der Aufnahme vertauscht (gleiche Dateinamen je Demo) | Sichtprüfung | behoben (Bilder je Design getrennt) |
| Link-Schaltfläche unter der Mindest-Zielgröße (WCAG 2.5.8) | UX-Tests | behoben |
| Gebaute WordPress-Dateien der Aufnahmen fehlten im Repository (`.gitignore`) | CI | behoben (Ausnahmeregel) |

---

## 6. Einschränkungen

- Die Entwürfe sind statische Aufnahmen; Links auf nicht aufgenommene Seiten führen ins Leere.
- Die Einstellungen der Verwaltung wirken im Entwurf über die Adresse der Vorschau, nicht über WordPress.
- Vorlesen hängt von den Stimmen des Browsers ab. In Chrome auf dem Computer gibt es oft nur Online-Stimmen; dann erscheint der Hinweis statt der Wiedergabe. Das ist gewollt (Teil-Freigabe 15).
- Nicht im Entwurf: Server-Ausgabe, `<noscript>`-Links, Cockpit- und Editor-Hinweise, Zuordnung der Sprachfassungen im Editor (Konzept §11–§13, Umsetzung 7b-2).
- Keine Tests mit Menschen, Screenreadern oder echten Geräten.

---

## 7. Offene Anforderungen

| Bereich | Stand nach 7b-1 |
|---|---|
| W13.01, W13.14 | umgesetzt (Teilphase 7b im Plan, Einordnung entschieden) |
| W13.12, W13.13 (Konzept, Entwürfe) | umgesetzt, Freigabe 16 ausstehend |
| W13.04 (ADR) | in Arbeit (ADR-035 vorgeschlagen) |
| W01–W12 | offen – Umsetzung in 7b-2 nach Freigabe 16 |

---

## 8. Nächste Schritte (nach deiner Freigabe)

1. **7b-2 Umsetzung** als Version 0.10.0, nach Konzept und deinen Entscheidungen.

**Bitte prüfen und entscheiden (Freigabe 16):**
1. **Entwürfe:** Probier die Leiste im Artifact aus: Design, Variante und Gerät wählen, Hilfen ein- und ausschalten, „Merken“ und „Zurücksetzen“, Vorlesen.
2. **Varianten und Gestaltung:** Passt die Standardleiste in allen vier Designs? Welche Variante sollen die Demo-Webseiten zeigen?
3. **Schmale Leiste:** Direkt sichtbar sind Schrift, Hoher Kontrast, Vorlesen, Sprache und „Alle Hilfen“. Passt das so?
4. **Kontrastmodi:** Paletten wie gezeigt (Konzept §8)? Soll „Gelb auf Schwarz“ standardmäßig angeboten werden?
5. **Navigation bei großer Schrift:** Menü-Button ab 150 % – einverstanden? Den gleichen Mechanismus auch für das zweizeilige Menü (OE-11)?
6. **Logo in den dunklen Modi:** Das vorhandene „Logo für dunkle Flächen“ zeigen?
7. **Smartphone:** Schaltfläche „Hilfen“ am Rand (überdeckt beim Lesen manchmal Inhalt) oder Eintrag im Menü als Standard?
8. **Text zum Speichern** („Einstellungen auf diesem Gerät merken – Nur in deinem Browser gespeichert, nicht an uns übertragen.“) und neue Vorlage „Seite in Einfacher Sprache“.
9. **ADR-035** so entscheiden?

Die offenen Punkte von Freigabe 15 (Phase 7, A17–A19, OE-11, Designbewertung, Nutzertests, Merge) bleiben davon unberührt.

---

## 9. Git-Commits (Branch `claude/phase-7b-werkzeugleiste`)

| Commit | Inhalt |
|---|---|
| `0907ff3` | Teil-Freigabe 15 dokumentiert, Entwicklungsplan §22, Backlog |
| `68fa362` | Technisches Konzept, ADR-035 |
| `56d5d27` | Klickbare Entwürfe (Leiste auf Demo-Seiten, Einstellungsbereich), UX-Tests |
| `cb14377` | Bericht mit Bildern, Testkatalog, Backlog, CHANGELOG; CI lädt beide Entwürfe hoch |
| `4f25094` | Fix: gebaute WordPress-Dateien der Aufnahmen aufnehmen (`.gitignore`) |
| `58ed002` und folgende | CI-Ergebnis und Commit-Liste nachgetragen |
