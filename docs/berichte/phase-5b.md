# Phasenbericht Phase 5b – Ganze Seiten und Abschluss von Phase 5

| Feld | Wert |
|---|---|
| Phase | 5b – zweiter Teil des Seitenbaukastens und Abschluss von Phase 5 (Plan §12, §22, §9.1–9.3, §15, §16; Plan „Teilphase 5b“ mit Freigabe 11) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-5b-seiten` (von `claude/phase-5a-bausteine`) |
| Stand | Version **0.6.0**; CI grün (Prüflauf 46194857033, Abschnitt 4) |
| Verfasst von | Claude (Projektteam) |
| Freigabe von 5b | ausstehend |

> **Hinweis zum Teststatus:** Alle Tests in diesem Bericht sind automatisiert und laufen in nachgebildeten Browsern (Chromium, Firefox, WebKit) – „emuliert“. Es gab keine Tests mit Menschen, keine Screenreader-Stichproben und keine echten Geräte.

---

## Kurzfassung

- **Ganze Seiten:** 17 Seitenvorlagen in der neuen Kategorie „Seiten“ (Über uns, Vereinsgeschichte, Unsere Ziele, Aktuelles, Blog, Mitglied werden, Spenden, Freunde und Förderer, Kontakt, Bildergalerie, Fragen und Antworten, Downloads, Tätigkeitsberichte, Impressum, Datenschutz, Leichte Sprache, Landingpage), dazu Suchergebnisse und 404 als Templates – zusammen die 20 Seiten aus dem Plan. Sie bestehen aus Abschnitten; Änderungen an einem Abschnitt kommen in allen Seiten an (ADR-033).
- **Startseiten:** fünf neue Aufbauten (emotional, Projekte, Spenden, Information, Gemeinschaft), zusammen mit den drei aus 4b-2 acht.
- **Vorschaubilder:** Jede der 113 Vorlagen hat ein Bild in der Bibliothek und im Schnellstart (0,55 MB); die CI prüft, dass kein Bild fehlt oder veraltet ist.
- **Blog:** Beitragsübersicht als Karten, Liste oder Magazin, Kategorien als Filter, Autor, ähnliche und neueste Beiträge, hervorgehobene Beiträge, neue Archiv-Templates.
- **Downloads:** neuer Block im Begleitplugin; Format, Größe, Datum und Beschreibung kommen aus der Mediathek, jede Angabe ist abschaltbar.
- **Restpunkte aus 4b und 5a:** mobile Navigation (vollflächig oder seitlich, Untermenüs aufklappbar), Logo für dunkle Hintergründe, alle Fußbereich-Elemente einzeln schaltbar (mit Öffnungszeiten, Social Media, Spenden, Newsletter, Partnerlogos), Spalten per Ziehen, Schieberegler mit Zahlenfeld, Vererbung von Button-Stil und Slider, Bereich „Erweitert“ im Einsteigermodus ausgeblendet, eigenes CSS nur im Expertenmodus, große Slide-Vorschau, Karten-Vorlagen auf dem Kartenraster.
- **Abnahme:** alle Seitenvorlagen, Startseiten und Archive in vier Designs und fünf Breiten ohne Überlauf, axe ohne schwere Verstöße, genau eine H1 und keine übersprungenen Überschriftenebenen.

---

## 1. Umgesetzte Funktionen

### 1.1 Seiten, Startseiten und Blog (Bildschirmfotos, Beispielverein, 1440 px, emuliert in Chromium)

| | |
|---|---|
| ![Mitglied werden, Gemeinschaft](phase-5b/01-seite-mitglied-werden-gemeinschaft.jpg) | ![Startseite Spenden, Lebensfreude](phase-5b/02-startseite-spenden-lebensfreude.jpg) |
| ![Startseite Projekte, Klarheit](phase-5b/03-startseite-projekte-klarheit.jpg) | ![Impressum (Vorlage), Tradition](phase-5b/04-seite-impressum-tradition.jpg) |
| ![Beitragsübersicht Magazin, Gemeinschaft](phase-5b/05-blog-magazin-gemeinschaft.jpg) | ![Beitragsübersicht Liste, Klarheit](phase-5b/06-blog-liste-klarheit.jpg) |
| ![Beitrag mit ähnlichen Beiträgen, Tradition](phase-5b/07-beitrag-tradition.jpg) | ![Leichte Sprache, Lebensfreude](phase-5b/08-leichte-sprache-lebensfreude.jpg) |
| ![Downloads, Klarheit](phase-5b/09-seite-downloads-klarheit.jpg) | ![Startseite Gemeinschaft, Tradition](phase-5b/10-startseite-gemeinschaft-tradition.jpg) |

Die Aufnahmen 01–10 stammen aus der CI (Lauf 46188690126, Ganzseiten-Aufnahmen der Abnahme).

### 1.2 Verwaltung, Editor und mobile Navigation

| | |
|---|---|
| ![Vorlagenbibliothek, Kategorie Seiten mit Vorschaubildern](phase-5b/24-bibliothek-seiten.jpg) | ![Schnellstart: Seitenvorlage wählen](phase-5b/23-schnellstart-seitenvorlage.jpg) |
| ![Webseite gestalten › Beiträge](phase-5b/20-verwaltung-beitraege.jpg) | ![Fußbereich: Elemente](phase-5b/21-verwaltung-fussbereich-elemente.jpg) |
| ![Kopfbereich: Menü auf Smartphones](phase-5b/22-verwaltung-mobile-navigation.jpg) | ![Mobile Navigation mit aufgeklapptem Untermenü, 390 px](phase-5b/25-mobile-navigation-390.jpg) |

**Was neu ist, im Überblick:**

| Bereich | Umfang |
|---|---|
| Vorlagenbibliothek | 113 Vorlagen (vorher 74): 17 ganze Seiten, 8 Startseiten, 88 Abschnitte; neue Kategorien „Seiten“ und „FAQ & Downloads“; Vorschaubild je Vorlage |
| Seitenvorlagen | Über uns, Vereinsgeschichte, Unsere Ziele, Aktuelles, Blog, Mitglied werden, Spenden, Freunde und Förderer, Kontakt, Bildergalerie, Fragen und Antworten, Downloads, Tätigkeitsberichte, Impressum, Datenschutz, Leichte Sprache, Landingpage; Suchergebnisse und 404 als Templates |
| Startseiten | klassisch, kompakt, ausführlich (4b-2), emotional, Projekte, Spenden, Information, Gemeinschaft |
| Templates | Seite ohne Titel, breite Seite, schmale Seite, Beitrag ohne Titelbild, Kategorie, Schlagwort, Autor, Datum (neben Seite, Beitrag, Startseite, Übersicht, Archiv, Suche, 404) |
| Blog | Karten, Liste, Magazin; Kategorien als Filter; Autor; ähnliche und neueste Beiträge; hervorgehobene Beiträge; Beitragsnavigation |
| Downloads | Block mit Angaben aus der Mediathek, fünf Abschnitte (Satzung, Anträge, Jahresberichte, Broschüren, Presse) |
| Schnellstart und Assistent | „Unterseite“ bietet die Seitenvorlagen an; der Assistent legt Über uns, Aktuelles, Spenden, Kontakt, Impressum und Datenschutz aus den Vorlagen an |
| Kopf und Navigation | Menü auf Smartphones vollflächig oder seitlich, Untermenüs aufklappbar; Logo für dunkle Hintergründe |
| Fußbereich | 7 feste und 5 zusätzliche Elemente einzeln schaltbar, Spalten per Ziehen |
| Editor | Prüfung auf Text- und Download-Platzhalter, große Slide-Vorschau, Vererbung Button-Stil/Slider, „Erweitert“ nur im Expertenmodus, Layoutschutz für Redakteure |

### 1.3 Serverseite und Schnittstellen

- Generator `tools/patterns/gen_pages.py` (Seiten, Startseiten, neue Abschnitte); `apply.py` schreibt Einsatzbeispiele und die Zuordnung Vorlage → Seiten-Template.
- `PatternLibrary`: Kategorien „Seiten“ und „FAQ & Downloads“, Sperre prüft aufgelöste Verweise, Felder `template` und `preview`.
- Neue Klassen im Theme: `Blog` (Darstellung, Abfragen 91/92, Hinweise, Filter), `MobileNav`, `FooterElements`; Erweiterungen in `Layout` (Logo für dunkle Hintergründe, `vw-bound-*`), `Media` (Tabellen), `EditorAssets` (`edit_css`, Layoutschutz).
- Plugin: Block `wir-mittendrin/downloads` mit Server-Ausgabe; große Slide-Vorschau.
- Werkzeuge: `tools/patterns/previews.mjs`, `check-previews.mjs` (in CI und `npm run check`).

### 1.4 Dokumentation und Projektpflege

- ADR-033 (vorgeschlagen), `docs/entwickler/schnittstellen.md`, Testinstallation, CHANGELOG 0.6.0, Lizenzregister (Vorschaubilder, Test-PDF), Backlog und Matrix, Testkatalog.

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| Ganze Seiten als Verweise auf Abschnitte; beim Anlegen aufgelöst | einmal pflegen, überall aktuell; gespeichert wird vollständiger Inhalt | ADR-033 Nr. 1, PageTemplatesTest |
| Seitenvorlagen ohne eigene H1; Landingpage bringt „Seite ohne Titel“ mit | der Seitentitel ist die H1, keine doppelte Hauptüberschrift | ADR-033 Nr. 1, T-VIS-PAGE-TEMPLATES |
| Beitragsdarstellung über eine Klasse am `<body>` statt eigener Templates je Darstellung | ein neuer Beitrag braucht keine Gestaltung; alle Archive gleich | ADR-033 Nr. 2, BlogTest, T-E2E-POSTS |
| Kategorien-Filter als Links (ohne JavaScript) statt eines eigenen Filterblocks (**Abweichung**: Backlog nannte `wir-mittendrin/query-filter`) | funktioniert ohne Skript, ist zugänglich, nutzt die Archive von WordPress | ADR-033, A19.14 |
| Downloads als Plugin-Block mit Linkliste | Inhalte bleiben ohne Plugin lesbar (ADR-031) | DownloadsTest, T-E2E-DOWNLOADS |
| Mobile Navigation auf dem Core-Overlay | Fokusfalle, Escape und Rückkehr des Fokus sind bereits barrierefrei gelöst | T-E2E-NAV-MOBILE in 3 Engines |
| Fußbereich-Elemente über Klassen ausblenden | sieben Varianten bleiben unverändert | FooterNavTest, T-E2E-FOOTER |
| Statische Vorschaubilder mit Prüfsumme | schnelle Übersicht; CI erzwingt Aktualität | ADR-033 Nr. 6, check-previews |
| `edit_css` über `map_meta_cap` an den Modus gebunden | gilt überall, wo WordPress eigenes CSS anbietet; gespeichertes CSS bleibt wirksam | FooterNavTest |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| PHPUnit | 140 Tests (neu: `PageTemplatesTest` 6, `BlogTest` 9, `DownloadsTest` 4, `FooterNavTest` 7; `AssistantTest` erweitert) | automatisiert |
| Vitest | 76 Tests (neu: Text- und Download-Platzhalter, Vererbung Button-Stil/Slider) | automatisiert |
| E2E neu (Chromium, Firefox, WebKit) | `seiten.spec.js` mit 8 Tests (× 3 Engines): Seitenvorlage über die Bibliothek, Beitragsübersicht/Autor/ähnliche Beiträge, Downloads, Fußbereich-Elemente, „Erweitert“ im Einsteigermodus und Schieberegler mit Zahlenfeld, Layoutschutz als Redakteur, mobile Navigation vollflächig und seitlich (Tastatur, Untermenü, Escape, Fokus, Zielgröße, Überlauf) | automatisiert, emuliert |
| E2E angepasst | `quick-start` (Seitenvorlage, Landingpage mit Template) | automatisiert, emuliert |
| T-VIS-PAGE-TEMPLATES / -STARTPAGES / -ARCHIVES | 25 Seiten und Startseiten + 7 Archivansichten × 4 Designs × 5 Breiten (1440/1024/768/390/320): Überlauf, fremde Hosts; axe bei 1440 und 390; genau eine H1 und keine Ebenensprünge; Pixelvergleich 390 px | automatisiert, emuliert |
| T-VIS-PATTERNS | 88 Abschnitte × 4 Designs (ohne ganze Seiten) | automatisiert, emuliert |
| Vorschaubilder | 113 vorhanden und aktuell, 0,58 MB (Budget 2 MB); Theme-ZIP 1,9 MB (Ziel < 3 MB) | automatisiert, gemessen |
| Bestehende Prüfungen | Lint, PHPCS, PHPStan, Kontrast, Theme- und Plugin-Check, Paketbau, UX-Entwurf, Projektprüfungen | automatisiert |
| Screenreader, echte Geräte, Designbewertung, Nutzertests | – | **nicht durchgeführt** |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | **140 / 140 bestanden** |
| Vitest lokal | **76 / 76 bestanden** |
| E2E lokal | Gesamtlauf in Chromium, Firefox und WebKit: 240 / 241, danach der eine WebKit-Fehler behoben (Abschnitt 5) und der Test in allen drei Engines grün |
| Abnahme lokal | T-VIS-PAGE-TEMPLATES in 4 Designs: nach den Korrekturen aus Abschnitt 5 ohne Befund; T-VIS-PATTERNS, T-VIS-DESIGNS, T-VIS-ADMIN grün |
| Paketprüfung lokal | Theme- und Plugin-Check nur mit der zugelassenen `Update URI`-Meldung; in der ZIP-Installation mit deutscher Webseite erscheinen Plugin- und Theme-Texte sowie die Namen der neuen Templates auf Deutsch; Theme-ZIP 1,9 MB, reproduzierbar (gleiche Prüfsummen bei zweitem Bau) |
| CI 1 (Baseline) | Lauf **46186265636** (Commit `49ae82d`, `[visual-baseline]`): **alle 16 Jobs grün**. Bei der Durchsicht der Referenzbilder fiel auf, dass „Was wir tun“ in einer 5a-Vorlage zu „Was wir machen“ geworden war (zwei Generatoren übersetzten denselben englischen Text verschieden, Abschnitt 5); Baseline deshalb nicht übernommen. |
| CI 2 (Baseline) | Lauf **46188690126** (Commit `c4174bc`, `[visual-baseline]`): **alle 16 Jobs grün**; daraus zunächst die Baseline übernommen (196 neue Referenzbilder für Seiten, Startseiten, Archive und neue Abschnitte; 286 geänderte, durchgesehen: neuer Menüpunkt „Beiträge“ in der Verwaltung, 404 mit Suche und Link zur Startseite, Karten-Vorlagen im Raster, sonst Verschiebungen um 1 px durch die Schriftdarstellung im CI-Bild). |
| CI 3 (Prüflauf) | Lauf **46191014133** (Commit `fc15505`): 15 von 16 Jobs grün. Rot: visuelle Prüfung – Abschnittsaufnahmen in Lebensfreude wichen ab, weil der fixierte Kopfbereich je nach Scrollposition über dem Abschnitt lag (Testablauf, keine Produktänderung). Test korrigiert. |
| CI 4 (Baseline) | Lauf **46192992112** (Commit `653b38b`, `[visual-baseline]`): **alle 16 Jobs grün**; 59 Referenzbilder geändert (Lebensfreude und Tradition ohne überdeckenden Kopfbereich, sonst < 0,1 %), durchgesehen und übernommen. |
| CI 5 (Prüflauf) | Lauf **46194857033** (Commit `a5e4ce7`): **alle 16 Jobs grün** – PHPUnit (PHP 8.3/8.4/8.5), PHPCS/PHPStan (PHP 8.3–8.6), E2E Chromium/Firefox/WebKit, Lint/Unit/Build, Paketbau mit Theme- und Plugin-Check, visuelle Prüfung gegen die übernommene Baseline (Designs, Vorlagen, Seiten und Archive, Verwaltung), UX-Entwurf, Projektprüfungen mit Vorschaubild-Prüfung, MariaDB-Vorschau. |

---

## 5. Gefundene und behobene Fehler

| Fehler | Fundstelle | Status |
|---|---|---|
| **Seit 4b-2:** Zeigt die Startseite „die neuesten Beiträge“, erschien nur ein einzelner Beitrag (WordPress nutzte `front-page.html`) | Sichtprüfung lokal | behoben (Template-Hierarchie), PHPUnit |
| **Seit der Umbenennung (0.4.1):** Vorlagen aus dem Theme wurden nie aus der Datei gelesen, sondern aus dem Zwischenspeicher (falsche Länge des Präfixes) – Texte konnten in der falschen Sprache erscheinen | Code-Durchsicht | behoben |
| Hero mit Infokarten, Spendenaufruf, Veranstaltungshinweis: H3 direkt nach H1 (Ebenensprung) | neue Überschriftenprüfung | behoben (H2 in Kartengröße) |
| Startseite „kompakt“ (4b-2) hatte keine Hauptüberschrift | T-VIS-PAGE-TEMPLATES | behoben (Kopfbereich ohne Bild) |
| Beitragsliste: Beitragstitel als H3 direkt nach dem Seitentitel | T-VIS-PAGE-TEMPLATES | behoben (H2) |
| Aktive Kategorie im Filter: Kontrast 3,25 : 1 in Tradition | axe in der Abnahme | behoben (fett wie Buttons) |
| Vier Texte aus 5b änderten bestehenden Wortlaut (u. a. „Was wir tun“ → „Was wir machen“), weil zwei Vorlagen-Generatoren denselben englischen Text verschieden übersetzten | Durchsicht der CI-Referenzbilder | behoben; `apply.py` meldet solche Konflikte jetzt |
| Karten-Vorlage mit sehr langem Wort: Bild ragte in WebKit aus der Karte (keine Silbentrennung unter Linux) | E2E WebKit | behoben |
| Titelbild „Spendenaufruf“: Karte „Spendenkonto“ wurde auf volle Spaltenhöhe gestreckt | Durchsicht der Bildschirmfotos | behoben |
| Ganzseiten-Aufnahme der Vorlagengalerie zu hoch für Chromium (nur Testwerkzeug) | visueller Lauf | behoben (in Teilen) |
| Fixierter Kopfbereich überdeckte Abschnittsaufnahmen, Ergebnis hing von der Scrollposition ab (nur Testwerkzeug) | CI-Prüflauf 46191014133 | behoben |
| Darstellung „Liste“: Bild stand über statt neben dem Text (der Kartenstil überschrieb das Raster) | Sichtprüfung während der Entwicklung | behoben |

---

## 6. Verbleibende Einschränkungen

- **Nicht in Phase 5** (wie mit Freigabe 10 vereinbart): sieben Seitenvorlagen, die Module brauchen (Vorstand, Team, Förderprojekte, Projekt- und Veranstaltungsseiten, Kalender, Partner) → Phase 6; Formulare (Kontakt, Mitgliedsantrag), Spendenblock und QR-Code, Partnerlogos aus einer Partnerliste → Phase 6.
- **Abweichungen:**
  - Kategorien-Filter als Links statt eines eigenen Blocks `wir-mittendrin/query-filter` (A19.14): ohne JavaScript, zugänglich, nutzt die Archive. Filter mehrerer Kriterien zugleich gibt es damit nicht.
  - Startseiten: acht statt sechs Aufbauten (die drei aus 4b-2 bleiben).
  - Die Vorschaubilder zeigen immer das Design „Gemeinschaft“ und deutsche Beispieltexte; die große Vorschau zeigt das aktive Design.
- **Noch offen in Phase 5, Entscheidung nötig:**
  - A06.15 „Erweiterte responsive Einstellungen“ im Expertenmodus: Core 7.1 bietet sie; ob sie im Einsteigermodus ausgeblendet sind, ist nicht eigens geprüft.
  - A27.08 Parallax (P2): nicht umgesetzt.
- **Nicht automatisiert prüfbar:** Screenreader, echte Smartphones und Tablets, Designbewertung, Prüfung der Leichten Sprache durch Betroffene, Nutzertests.
- **Rechtstexte:** Impressum und Datenschutz sind Vorlagen mit Platzhaltern, keine Rechtsberatung.

---

## 7. Offene Anforderungen

| Bereich | Stand nach 5b |
|---|---|
| A09 (ohne die sieben Modul-Seiten), A19, A26.01/05–17, A24.01–09/12, A23.01, A15.10/23–32, A16.09–23, A28 (ohne .14/.15), A34.20/21, A44.27/28, A03.20/35, A04.16/19/46, A05.38, A06.17–19, A10.55, A29.28, E04.10/12, E06.01/02/05/11 | umgesetzt, Abnahme ausstehend (155 Einträge fortgeschrieben, CI-Lauf 46188690126) |
| A29 (Barrierefreiheit gesamt) | automatisiert geprüft, „in Arbeit“ bis Phase 8 (Screenreader-Stichproben, Abschluss) |
| A28.14 (Formulare), A28.15 (echte Geräte), A14.01, A27.01, A10.56, A04.40, A04.93 | in Arbeit (Formulare in Phase 6; Geräte und Designbewertung nur durch Menschen) |
| A06.15, A27.08 | entschieden mit Freigabe 12: A06.15 Abschluss in Phase 7, A27.08 nach 1.1 verschoben |
| A09.07–10, A09.13/14/18 (Seiten mit Modulen), A03.29, A23/A24 (Formulare, Spendenblock) | Phase 6 |

**Backlog gesamt:** 598 offen · 109 in Arbeit · 134 umgesetzt · 721 abgenommen (von 1562). Teststatus: 589 automatisiert – bestanden, 1 manuell – bestanden, 862 geplant, 110 ohne Test („–“). Für Phase 5 sind außer A06.15 und A27.08 nur Einträge offen, die mehrere Phasen umfassen (Querschnittsanforderungen bis Phase 8/9).

---

## 8. Nächste Schritte (nach deiner Freigabe)

1. **Phase 6 planen** (Module): Veranstaltungen, Projekte, Personen/Team, Partner, Formulare, Spenden; die sieben modulabhängigen Seitenvorlagen.
2. Nutzertest-Runde 1 kann parallel laufen; die Seitenvorlagen eignen sich für Aufgabe „Eine Seite anlegen“.

**Bitte prüfen und entscheiden:**
1. **Freigabe von 5b und damit Phase 5:** Probier Schnellstart „Unterseite“ und „Startseite“, die Beitragsübersicht und das Menü auf dem Smartphone auf deiner Testinstallation aus (ZIP-Pakete 0.6.0 schicke ich mit diesem Bericht).
2. **ADR-033:** Einverstanden mit ganzen Seiten aus Abschnitten, Beitragsdarstellung über Klassen und statischen Vorschaubildern?
3. **Abweichung A19.14:** Reicht der Kategorien-Filter als Links, oder soll in Phase 6 ein Filterblock (mehrere Kriterien, ohne Neuladen) dazukommen?
4. **A06.15 und A27.08:** Vorschlag: A06.15 in Phase 7 (Feinschliff) prüfen; Parallax (P2) weglassen, solange niemand ihn braucht – beides nur mit deiner Zustimmung.

---

## 9. Git-Commits (Branch `claude/phase-5b-seiten`)

| Commit | Inhalt |
|---|---|
| `318ff78` | Freigabe 11 dokumentiert (5a abgenommen, ADR-031/032 entschieden, Restpunkte aus 4b nach Phase 5) |
| `aff713f` | 17 Seitenvorlagen, fünf Startseiten, Seiten-Templates, Platzhalterprüfung |
| `906bb87` | Beitragsübersicht als Karten/Liste/Magazin, Archiv-Templates, Block „Downloads“ |
| `73ba1c5` | Restpunkte: mobile Navigation, Logo für dunkle Hintergründe, Fußbereich-Elemente, Experten-CSS u. a. |
| `b22f201` | statische Vorschaubilder für alle 113 Vorlagen |
| `49ae82d` | Abnahmetests, Version 0.6.0, ADR-033, Doku |
| `c4174bc` | Übersetzungskonflikte, Spendenkonto-Karte, Vorschaubilder mit Beispieldaten |
| `e4c5dfb` | Backlog fortgeschrieben, Bericht |
| `fc15505` | Baseline aus Lauf 46188690126, Bildschirmfotos aus der CI |
| `653b38b` | visuelle Prüfung: Kopfbereich im Fluss |
| `a5e4ce7` | Baseline aus Lauf 46192992112, Bericht |
| (dieser) | Bericht abgeschlossen |
