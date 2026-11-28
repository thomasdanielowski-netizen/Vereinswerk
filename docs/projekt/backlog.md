# Projekt-Backlog Vereinswerk

Stand: 27.11.2026 · Projektphase: 1b (Analyse) · Pflege gemäß Entwicklungsplan Abschnitt 27.1 (`docs/entwicklungsplan.md`)

Verwandte Dokumente: [Projektauftrag](projektauftrag.md) · [Ergänzungen und Freigaben](ergaenzungen-freigaben.md) · [Anforderungsmatrix](anforderungsmatrix.md) · [Testkatalog](../tests/testkatalog.md) · [Architekturentscheidungen](../adr/README.md) · [Entwicklungsplan](../entwicklungsplan.md)

## 1. Zweck

Dieses Backlog ist die **dauerhaft gepflegte, vollständige Liste aller vereinbarten Anforderungen** des Projekts Vereinswerk (Ergänzung 12). Es enthält

- jeden Aufzählungspunkt und jede einzelne Anforderung der Abschnitte 1–47 des ursprünglichen Projektauftrags als eigene Zeile (IDs `A01.01` …),
- die zwölf Ergänzungen aus Freigabe 1 (IDs `E01.01` …) und die sechs Qualitätspunkte aus Freigabe 2 (IDs `Q1.01` …), jeweils fein aufgeschlüsselt,
- je Zeile Priorität, Phase, Komponente(n), Abhängigkeiten, ein prüfbares Abnahmekriterium, die zugeordneten Test-IDs, den Teststatus, den Umsetzungsstatus sowie bekannte Einschränkungen und Entscheidungen,
- die offenen Entscheidungen (Abschnitt 8), die bekannten Einschränkungen (Abschnitt 9) und das Änderungsprotokoll (Abschnitt 10).

Die Zuordnung zu Komponenten, Phasen und Abnahmetests ist zusätzlich kompakt in der [Anforderungsmatrix](anforderungsmatrix.md) zusammengefasst; alle Test-IDs sind im [Testkatalog](../tests/testkatalog.md) beschrieben.

## 2. Regeln

1. **Keine Zeile wird gelöscht.** IDs sind stabil und werden nie neu vergeben. Erledigte, verschobene oder zurückgestellte Anforderungen bleiben mit ihrem Status stehen.
2. **Umfangsänderungen** (Entfernen, Zurückstellen, Verschieben in eine spätere Produktversion, inhaltliche Abschwächung) sind nur zulässig mit **Datum, Begründung und ausdrücklicher Zustimmung des Auftraggebers**. Sie werden in der Spalte „Einschränkungen/Entscheidungen“ der Zeile und im Änderungsprotokoll (Abschnitt 10) vermerkt.
3. **Neue Anforderungen** erhalten die nächste freie laufende Nummer ihres Bereichs; neue Bereiche (z. B. weitere Freigaben) eine neue Präfixgruppe.
4. **Statuswechsel** werden mit dem Phasenbericht nachgeführt (Plan §27.3). „abgenommen“ setzt die Freigabe des Auftraggebers voraus.
5. **Teststatus ehrlich kennzeichnen** (Plan §20, E11): Reale Nutzertests, Screenreader-Tests und Tests auf echten Mobilgeräten werden nur mit ausgefülltem Protokoll als bestanden geführt; emulierte Tests heißen „emuliert“.
6. **Konsistenz:** Jede Backlog-ID-Gruppe erscheint in der Anforderungsmatrix, jede Test-ID existiert im Testkatalog. In Phase 1b wird das per Skript geprüft, ab Phase 2 durch `tools/check-backlog` in der CI (Plan §27.2).

## 3. Legende

### 3.1 Felder

| Feld | Bedeutung |
|---|---|
| ID | Stabile Kennung: `Aaa.nn` = Projektauftrag Abschnitt aa, laufende Nummer nn (in Reihenfolge des Auftrags); `Eaa.nn` = Ergänzung aa aus Freigabe 1; `Qn.nn` = Qualitätspunkt n aus Freigabe 2 |
| Anforderung | Kurztext (deutsch); vorangestellte Gruppenbezeichnung (z. B. „Einstellung:“) entspricht der Zwischenüberschrift im Auftrag |
| Prio | P1, P2, P3 (siehe 3.4) |
| Phase | Entwicklungsphase(n) nach Plan §22; bei mehreren Phasen ist die erste die Umsetzungs- bzw. Startphase, „2–9“ bedeutet phasenübergreifend |
| Komponente(n) | Kategorie und Komponente (siehe 3.6), mehrere durch „;“ getrennt |
| Abhängigkeiten | Backlog-IDs, Bereichs-IDs (z. B. `Q5`) und ADRs, von denen die Anforderung abhängt |
| Abnahmekriterium | Kurz und prüfbar; Grundlage der Abnahme |
| Test-ID(s) | Abnahmetests aus dem Testkatalog; „–“ bei reinen Dokumentations- oder Prozesspunkten ohne eigenen Test |
| Teststatus | Siehe 3.3 |
| Status | Siehe 3.2 |
| Einschränkungen/Entscheidungen | Bekannte Einschränkungen, Hinweise, Verweise auf Plan/ADR, Umfangsvermerke mit Datum |

### 3.2 Status

| Status | Bedeutung |
|---|---|
| offen | noch nicht begonnen |
| in Arbeit | in Bearbeitung in der aktuellen Phase |
| umgesetzt | geliefert; Abnahme durch den Auftraggeber steht aus |
| abgenommen | durch den Auftraggeber abgenommen (Phasenfreigabe) |
| verschoben → Version | in eine spätere Produktversion verschoben (z. B. „verschoben → 1.1“); nur mit Datum, Begründung und Zustimmung |
| zurückgestellt (mit Abstimmung) | vorerst nicht verfolgt; nur mit Datum, Begründung und Zustimmung; bleibt im Backlog |

**Initialer Status (27.11.2026):** Anforderungen der Phase 1 (Planung, Architektur, Plan erstellt) = „umgesetzt“; Anforderungen der Phase 1b (Referenzanalyse, Versionsprüfung, Migrationsinventar, Projektsteuerungsdokumente) = „in Arbeit“; alle übrigen = „offen“.

### 3.3 Teststatus (Plan §20)

| Teststatus | Bedeutung |
|---|---|
| geplant | Test definiert, noch nicht durchgeführt |
| automatisiert – bestanden | automatisiert durchgeführt und bestanden (mit CI-Lauf/Commit) |
| automatisiert – fehlgeschlagen | automatisiert durchgeführt, fehlgeschlagen (mit CI-Lauf/Commit) |
| manuell – bestanden | manuell durchgeführt und bestanden (mit Person, Datum, Gerät/Browser/Hilfstechnik) |
| manuell – fehlgeschlagen | manuell durchgeführt, fehlgeschlagen (mit Person, Datum, Gerät/Browser/Hilfstechnik) |
| nicht durchgeführt | bewusst nicht durchgeführt (mit Grund) |
| – | reiner Dokumentations-/Prozesspunkt ohne eigenen Test (Abnahme über Review/Freigabe) |

Bei mehreren Test-IDs gilt der Teststatus der Zeile erst als „bestanden“, wenn alle zugeordneten Tests bestanden sind; Einzelergebnisse stehen im Testkatalog bzw. im Phasenbericht.

### 3.4 Priorität (Plan §22)

| Prio | Bedeutung |
|---|---|
| P1 | trägt die Abnahmekriterien aus Abschnitt 46 des Auftrags und gehört in Version 1.0 |
| P2 | Version 1.0 angestrebt, **verbindlicher Umfang**; Verschiebung nach 1.1 nur mit Dokumentation im Backlog und ausdrücklicher Abstimmung (Masonry, Collage, Galerie mit Kategorien/Filter, Vorher-Nachher, Parallax, Kalender-Monatsansicht, Proof-of-Work-Spamschutz) |
| P3 | Erweiterung außerhalb des Auftragsumfangs bzw. nach 1.0 (z. B. weitere Designs, WooCommerce-Styling, `de_DE_formal`) |

Die Priorität regelt nur die **Reihenfolge**; alle Anforderungen des Projektauftrags gehören zum Gesamtumfang.

### 3.5 Phasen (Plan §22)

| Phase | Inhalt |
|---|---|
| 1 | Planung (Entwicklungsplan, Architektur, Prioritäten) – freigegeben |
| 1b | Analyse: Referenzseite, Spezifikation Design 4, Migrationsinventar, Verifikation Versionen/Core-Funktionen, ADRs, Backlog, Matrix |
| 2 | Technisches Fundament (Monorepo, Build, CI, Grundgerüste, Registry, Spikes) |
| 3 | Design-System (Tokens, 4 Style Variations, Header/Footer, Typografie, Kontrast) |
| 4a | UX-Entwürfe der Administrationsoberfläche (Freigabe vor 4b) |
| 4b | Bedienoberfläche (Admin-Shell, Cockpit, Designs, Assistent, Modi, Hilfe, Seitenaufbau, Vorlagenbibliothek, Vererbung) |
| 5 | Seitenbaukasten (Patterns, Seitenvorlagen, Hero, Boxen, Slider, Galerien) |
| 6 | Funktionale Module (Projekte, Veranstaltungen, Team, Partner, Spenden, Mitgliedschaft, Formulare, Downloads, Datenschutz, SEO) |
| 7 | Demoinhalte und Migration (Demos, Feinschliff Tradition, Mapping, Import/Export) |
| 8 | Qualitätssicherung (Funktion, Security-Audit, A11y, Performance, Kompatibilität, Nutzertest-Runde 3) |
| 9 | Dokumentation und Release (Handbücher, ZIP-Builds, Release 1.0.0) |

### 3.6 Komponenten

| Kategorie | Verwendung (Namen gemäß Plan §4–§7, §9–§12) |
|---|---|
| Theme | Theme „vereinswerk“: theme.json, Style Variations (gemeinschaft, lebensfreude, klarheit, tradition), Templates, Template Parts (header-\*, footer-\*, top-bar), Patterns, Block-/Section Styles, Design-Manager, Einstellungs-Registry, Admin-Shell, Cockpit, Einrichtungsassistent, Einsteigermodus, Seitenaufbau-Panel, Vorlagenbibliothek (+ Metadaten-Register), Hilfe-System, Editor-Plugin „Vereinswerk-Hilfe“, Organisationskern, packages/admin-ui, Kontrast-Validator |
| Plugin (Modul X) | Plugin „Vereinswerk Core“: Module Projekte, Veranstaltungen, Personen, Partner, Formulare, Spenden, Mitgliedschaft, Downloads, SEO-Basis, Datenschutz-Einbettung, Demo, ImportExport; Blöcke `vereinswerk/slider`, `query-filter`, `event-list`, `event-calendar`, `event-ics`, `progress`, `donation`, `membership-tiers`, `downloads`, `form`, `gallery-lightbox`, `gallery-filter`, `before-after`, `privacy-embed`, `map-link`, `counter`, `tabs`; Block-Erweiterungen (Animation, Geräte-Sichtbarkeit, responsive Werte); Schnellstart-Assistenten, Cockpit-Widgets |
| Theme+Plugin | Zusammenspiel beider Pakete (z. B. Patterns mit Plugin-Blöcken, Integrationen, Update-Endpunkt) |
| Doku | Dokumente in `docs/` (Plan, ADRs, Analyse, Spezifikationen, Handbücher, Berichte) |
| Build/CI | `tools/`, GitHub Actions, wp-env, Lighthouse CI, Release-Pakete |
| Prozess | Vorgehen, Projektsteuerung, Nutzertests, Reviews, Freigaben |

Kurzverweise auf Module in der Spalte „Abhängigkeiten“ zeigen auf die jeweilige Modul-Anforderung (z. B. Modul Projekte = A18.01).


## 4. Übersicht

| Bereich | Thema | Einträge | P1 / P2 / P3 | Status | Teststatus |
|---|---|---|---|---|---|
| A01 | Projektbeschreibung und Zielsetzung | 10 | 10 / 0 / 0 | 8× offen · 1× in Arbeit · 1× umgesetzt | 9× geplant · 1× – |
| A02 | Vorgehensweise | 26 | 26 / 0 / 0 | 1× offen · 2× in Arbeit · 23× umgesetzt | 1× geplant · 25× – |
| A03 | Technische Grundarchitektur | 40 | 40 / 0 / 0 | 38× offen · 2× in Arbeit | 39× geplant · 1× – |
| A04 | Vier vollständig ausgearbeitete Design-Presets | 99 | 99 / 0 / 0 | 77× offen · 22× in Arbeit | 78× geplant · 21× – |
| A05 | Eigene Administrationsoberfläche | 51 | 51 / 0 / 0 | 51× offen | 51× geplant |
| A06 | Einsteiger- und Expertenmodus | 22 | 22 / 0 / 0 | 22× offen | 22× geplant |
| A07 | Schnellstart und Einrichtungsassistent | 30 | 30 / 0 / 0 | 30× offen | 30× geplant |
| A08 | Administrations-Cockpit | 23 | 23 / 0 / 0 | 23× offen | 23× geplant |
| A09 | Design- und Layoutbibliothek | 38 | 38 / 0 / 0 | 38× offen | 38× geplant |
| A10 | Modularer Seitenbaukasten | 56 | 56 / 0 / 0 | 56× offen | 56× geplant |
| A11 | Hero- und Kopfbereiche | 27 | 27 / 0 / 0 | 27× offen | 27× geplant |
| A12 | Professionelles Slideshow- und Karussellsystem | 44 | 44 / 0 / 0 | 44× offen | 44× geplant |
| A13 | Boxen- und Kartensystem | 46 | 46 / 0 / 0 | 46× offen | 46× geplant |
| A14 | Bilder, Galerien und Medien | 32 | 27 / 5 / 0 | 32× offen | 32× geplant |
| A15 | Kopfbereich und Navigation | 32 | 32 / 0 / 0 | 32× offen | 32× geplant |
| A16 | Fußbereich | 24 | 24 / 0 / 0 | 24× offen | 24× geplant |
| A17 | Farben, Typografie und globale Gestaltung | 37 | 37 / 0 / 0 | 37× offen | 37× geplant |
| A18 | Förderprojekte | 32 | 32 / 0 / 0 | 32× offen | 32× geplant |
| A19 | Aktuelles, Blog und Neuigkeiten | 19 | 19 / 0 / 0 | 19× offen | 19× geplant |
| A20 | Veranstaltungen | 30 | 29 / 1 / 0 | 30× offen | 30× geplant |
| A21 | Team, Vorstand und Ansprechpartner | 21 | 21 / 0 / 0 | 21× offen | 21× geplant |
| A22 | Partner, Sponsoren und Unterstützer | 14 | 14 / 0 / 0 | 14× offen | 14× geplant |
| A23 | Spenden und Unterstützung | 17 | 17 / 0 / 0 | 17× offen | 17× geplant |
| A24 | Mitgliedschaft | 13 | 13 / 0 / 0 | 13× offen | 13× geplant |
| A25 | Kontakt und Formulare | 36 | 35 / 1 / 0 | 36× offen | 36× geplant |
| A26 | FAQ, Downloads und Informationsbereiche | 17 | 17 / 0 / 0 | 17× offen | 17× geplant |
| A27 | Animationen und visuelle Effekte | 13 | 12 / 1 / 0 | 13× offen | 13× geplant |
| A28 | Responsive Design | 18 | 18 / 0 / 0 | 18× offen | 18× geplant |
| A29 | Barrierefreiheit | 30 | 30 / 0 / 0 | 30× offen | 30× geplant |
| A30 | Datenschutz und externe Dienste | 17 | 17 / 0 / 0 | 17× offen | 17× geplant |
| A31 | Suchmaschinenoptimierung und Social Media | 17 | 17 / 0 / 0 | 17× offen | 17× geplant |
| A32 | Performance | 18 | 18 / 0 / 0 | 18× offen | 18× geplant |
| A33 | Sicherheit | 18 | 18 / 0 / 0 | 18× offen | 18× geplant |
| A34 | Benutzerrollen und redaktionelle Pflege | 21 | 21 / 0 / 0 | 21× offen | 21× geplant |
| A35 | Vorschau und Schutz vor Fehlbedienung | 13 | 13 / 0 / 0 | 13× offen | 13× geplant |
| A36 | Import, Export und Übertragbarkeit | 14 | 14 / 0 / 0 | 14× offen | 14× geplant |
| A37 | Demoinhalte | 21 | 21 / 0 / 0 | 21× offen | 21× geplant |
| A38 | Migration der bestehenden Webseite | 17 | 17 / 0 / 0 | 3× offen · 14× in Arbeit | 6× geplant · 11× – |
| A39 | Integrierte Hilfe | 16 | 16 / 0 / 0 | 16× offen | 16× geplant |
| A40 | Dokumentation | 47 | 47 / 0 / 0 | 47× offen | 47× geplant |
| A41 | Erweiterbarkeit und Zukunftssicherheit | 18 | 18 / 0 / 0 | 18× offen | 18× geplant |
| A42 | Kompatibilität mit anderen Plugins | 14 | 13 / 0 / 1 | 14× offen | 14× geplant |
| A43 | Teststrategie und Qualitätssicherung | 44 | 44 / 0 / 0 | 43× offen · 1× umgesetzt | 43× geplant · 1× – |
| A44 | Entwicklungsphasen | 59 | 59 / 0 / 0 | 52× offen · 1× in Arbeit · 6× umgesetzt | 52× geplant · 7× – |
| A45 | Versionsverwaltung und Veröffentlichung | 15 | 15 / 0 / 0 | 13× offen · 1× in Arbeit · 1× umgesetzt | 14× geplant · 1× – |
| A46 | Verbindliche Qualitäts- und Abnahmekriterien | 39 | 39 / 0 / 0 | 39× offen | 39× geplant |
| A47 | Übergeordnete Entwicklungsgrundsätze | 24 | 24 / 0 / 0 | 21× offen · 1× in Arbeit · 2× umgesetzt | 21× geplant · 3× – |
| E01 | Vereinfachte visuelle Seitenverwaltung („Seitenaufbau“) | 16 | 16 / 0 / 0 | 16× offen | 16× geplant |
| E02 | Administrationsoberfläche nach Benutzeraufgaben | 29 | 29 / 0 / 0 | 29× offen | 29× geplant |
| E03 | Hochwertige visuelle Vorlagenbibliothek | 14 | 14 / 0 / 0 | 14× offen | 14× geplant |
| E04 | Globale und individuelle Einstellungen (Vererbung) | 15 | 15 / 0 / 0 | 15× offen | 15× geplant |
| E05 | Bedienkomfort und Fehlbedienungsschutz | 14 | 14 / 0 / 0 | 14× offen | 14× geplant |
| E06 | Slideshow, Galerien und Boxen | 11 | 11 / 0 / 0 | 11× offen | 11× geplant |
| E07 | Sicherheit und Formulardaten | 14 | 14 / 0 / 0 | 13× offen · 1× umgesetzt | 13× geplant · 1× – |
| E08 | Updates und Wiederherstellung | 12 | 12 / 0 / 0 | 12× offen | 12× geplant |
| E09 | Designwechsel und Vorlagen | 13 | 13 / 0 / 0 | 12× offen · 1× in Arbeit | 12× geplant · 1× – |
| E10 | Kompatibilität und technische Entscheidungen | 9 | 8 / 0 / 1 | 4× offen · 4× in Arbeit · 1× umgesetzt | 5× geplant · 4× – |
| E11 | Nutzertests und Abnahmekriterien | 13 | 13 / 0 / 0 | 12× offen · 1× in Arbeit | 13× geplant |
| E12 | Projektsteuerung | 35 | 35 / 0 / 0 | 35× in Arbeit | 3× geplant · 32× – |
| Q1 | Entwurfsebene kollidiert nicht mit dem Site Editor | 5 | 5 / 0 / 0 | 5× offen | 5× geplant |
| Q2 | Demo entfernen löscht nichts Produktives | 6 | 6 / 0 / 0 | 6× offen | 6× geplant |
| Q3 | Gleichzeitige Bearbeitung ohne stilles Überschreiben | 6 | 6 / 0 / 0 | 5× offen · 1× in Arbeit | 5× geplant · 1× – |
| Q4 | Administration als eigenständige Premium-Anwendung | 6 | 6 / 0 / 0 | 6× offen | 6× geplant |
| Q5 | Einsteigermodus konsequent für Laien | 8 | 8 / 0 / 0 | 8× offen | 8× geplant |
| Q6 | Designbewertung an vollständigen Webseiten | 7 | 7 / 0 / 0 | 7× offen | 7× geplant |
| **Summe** | | **1562** | 1552 / 8 / 2 | 1440× offen · 86× in Arbeit · 36× umgesetzt | 1452× geplant · 110× – |

## 5. Anforderungen aus dem Projektauftrag (A01–A47)

Ein Abschnitt je Auftragsabschnitt; je Aufzählungspunkt bzw. je einzelner Anforderung des Originaltexts eine Zeile, in der Reihenfolge des Auftrags.

### A01 – Projektbeschreibung und Zielsetzung

Quelle: Projektauftrag Abschnitt 1 · 10 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A01.01 | Hochwertiges, modernes, zukunftsorientiertes, modular aufgebautes Premium-Block-Theme für Vereine, Fördervereine, gemeinnützige Organisationen, soziale Einrichtungen, Stiftungen und Initiativen | P1 | 2–9 | Theme+Plugin | ADR-001 | Gesamtabnahme nach Plan 23 bestanden; modulare Architektur im Code-Review bestätigt | T-MAN-DESIGN-REVIEW, T-MAN-CODE-REVIEW | geplant | offen | – |
| A01.02 | Vorläufiger Projektname „Vereinswerk“ | P1 | 1 | Prozess | – | Projektname in Plan und Projektdokumenten festgelegt; Produktname in Theme-/Plugin-Header folgt mit Phase 2 | – | – | umgesetzt | – |
| A01.03 | Erster konkreter Anwendungsfall: Webseite „Wir mittendrin e. V.“ (www.wir-mittendrin.de) | P1 | 1b, 3, 7 | Theme (Style Variation tradition); Doku (docs/analyse/referenz-wir-mittendrin/) | A04.61, A38.01 | Referenzanalyse liegt vor; Design 4 und Demo bilden die Referenz nach (visueller Vergleich) | T-VIS-TRAD-COMPARE | geplant | in Arbeit | – |
| A01.04 | Universell einsetzbar, nicht ausschließlich für diesen Verein entwickelt | P1 | 2–9 | Theme+Plugin | A41.17 | Keine vereinsspezifischen Daten im Code; Designs 1–3 ohne Bezug zum Referenzverein nutzbar | T-UNIT-NO-HARDCODE, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A01.05 | Konkurrenzfähig zu kommerziellen Premium-Themes bei Gestaltung, Bedienkomfort, Funktionsumfang und Qualität | P1 | 8 | Theme+Plugin | – | Bewertungsbogen Q6 für alle 4 Designs mindestens „gut“ in allen Kriterien | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A01.06 | Wesentlich einfachere Bedienung als kommerzielle Premium-Themes | P1 | 4b, 8 | Prozess (Nutzertests) | – | Nutzertest-Ziele aus Plan 23 erreicht (≥ 80 % ohne Hilfe, SEQ ≥ 5,5) | T-USER-01, T-USER-10, T-USER-13 | geplant | offen | – |
| A01.07 | Bedienung ohne Programmierkenntnisse, ohne HTML, CSS oder JavaScript und ohne umfangreiche WordPress-Kenntnisse | P1 | 4b, 8 | Theme+Plugin | – | Alle Nutzerszenarien ohne Code-Eingabe lösbar; UX-Review ohne Befund „Fachwissen nötig“ | T-USER-01, T-MAN-UX-REVIEW | geplant | offen | – |
| A01.08 | Professionelle Webseite durch Laien erstellen, gestalten und dauerhaft pflegen | P1 | 4b, 6, 8 | Prozess (Nutzertests) | – | Szenarien Einrichtung, Pflege und Wiederherstellung von Laien ohne Hilfe gelöst | T-USER-01, T-USER-06, T-USER-11 | geplant | offen | – |
| A01.09 | Benutzerfreundlichkeit hat neben technischer und gestalterischer Qualität höchste Priorität | P1 | 2–9 | Prozess | – | Priorisierung in ADRs und Phasenberichten nachvollziehbar (Rangfolge A47) | T-MAN-UX-REVIEW, T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A01.10 | Leitgedanke: so viele Gestaltungsmöglichkeiten wie sinnvoll, so wenig Komplexität wie möglich | P1 | 2–9 | Prozess | A05.51, Q5 | Progressive Offenlegung und Einsteiger-Checkliste (Q5) in jedem Bildschirm erfüllt | T-MAN-UX-REVIEW | geplant | offen | – |

### A02 – Vorgehensweise

Quelle: Projektauftrag Abschnitt 2 · 26 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A02.01 | Nicht sofort mit der Implementierung beginnen | P1 | 1 | Prozess | – | Vor Freigabe kein Programmcode im Repository (nur Dokumentation) | – | – | umgesetzt | – |
| A02.02 | Entwicklungsplan: Technische Architektur | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Technische Architektur“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §4 |
| A02.03 | Entwicklungsplan: Analyse der bestehenden Referenzwebseite | P1 | 1b | Doku (docs/analyse/referenz-wir-mittendrin/) | – | Analysebericht mit Messwerten und Screenshots aller Seitentypen und Breakpoints liegt vor | – | – | umgesetzt | Plan §8.4; erfordert Netzwerkfreigabe |
| A02.04 | Entwicklungsplan: Funktionsübersicht | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Funktionsübersicht“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §3 |
| A02.05 | Entwicklungsplan: Verzeichnisstruktur | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Verzeichnisstruktur“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §5; ADR-003 |
| A02.06 | Entwicklungsplan: Theme- und Plugin-Architektur | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Theme- und Plugin-Architektur“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §6; ADR-001 |
| A02.07 | Entwicklungsplan: Datenmodell | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Datenmodell“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §7 |
| A02.08 | Entwicklungsplan: Konzept der vier Design-Presets | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Konzept der vier Design-Presets“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §8 |
| A02.09 | Entwicklungsplan: Konzept der Administrationsoberfläche | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Konzept der Administrationsoberfläche“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §10; ADR-020 |
| A02.10 | Entwicklungsplan: Benutzerführung | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Benutzerführung“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §11 |
| A02.11 | Entwicklungsplan: Gutenberg-Integration | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Gutenberg-Integration“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §9 |
| A02.12 | Entwicklungsplan: Übersicht der eigenen Blöcke und Block-Patterns | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Übersicht der eigenen Blöcke und Block-Patterns“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §12 |
| A02.13 | Entwicklungsplan: Sicherheitskonzept | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Sicherheitskonzept“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §13 |
| A02.14 | Entwicklungsplan: Datenschutzkonzept | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Datenschutzkonzept“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §14 |
| A02.15 | Entwicklungsplan: Barrierefreiheitskonzept | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Barrierefreiheitskonzept“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §15 |
| A02.16 | Entwicklungsplan: Performancekonzept | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Performancekonzept“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §16 |
| A02.17 | Entwicklungsplan: Teststrategie | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Teststrategie“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §20 |
| A02.18 | Entwicklungsplan: Dokumentationskonzept | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Dokumentationskonzept“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §21 |
| A02.19 | Entwicklungsplan: Entwicklungsphasen | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Entwicklungsphasen“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §22 |
| A02.20 | Entwicklungsplan: Abnahmekriterien | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Abnahmekriterien“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §22, §23 |
| A02.21 | Entwicklungsplan: Übersicht notwendiger technischer Entscheidungen | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Entwicklungsplan: Übersicht notwendiger technischer Entscheidungen“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §24 |
| A02.22 | Vorhandenes Repository und Entwicklungsumgebung analysieren | P1 | 1 | Doku (docs/entwicklungsplan.md) | – | Abschnitt „Vorhandenes Repository und Entwicklungsumgebung analysieren“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §1 |
| A02.23 | Prüfen, welche Funktionen WordPress nativ bereitstellt und welche individuell entwickelt werden müssen | P1 | 1 | Doku (docs/entwicklungsplan.md) | E10.01 | Abschnitt „Prüfen, welche Funktionen WordPress nativ bereitstellt und welche individuell entwickelt werden müssen“ im freigegebenen Entwicklungsplan enthalten | – | – | umgesetzt | Plan §3; Verifikation an Primärquellen in Phase 1b (E10) |
| A02.24 | Unnötige Parallelentwicklungen bestehender WordPress-Funktionen vermeiden | P1 | 2–9 | Prozess | – | Jede Eigenentwicklung mit Begründung „warum nicht Core“ (Plan §3 bzw. ADR) | T-MAN-CODE-REVIEW | geplant | offen | – |
| A02.25 | Wichtige Architekturentscheidungen dokumentieren und begründen | P1 | 1b | Doku (docs/adr/) | – | ADR-001 bis ADR-023 mit Status, Kontext, Alternativen und Begründung in docs/adr/ | – | – | umgesetzt | – |
| A02.26 | Nach Vorlage des Entwicklungsplans auf Freigabe warten | P1 | 1 | Prozess | – | Freigabe 1 und Freigabe 2 liegen vor (ergaenzungen-freigaben.md) | – | – | umgesetzt | – |

### A03 – Technische Grundarchitektur

Quelle: Projektauftrag Abschnitt 3 · 40 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A03.01 | Natives WordPress-Block-Theme auf Grundlage aktueller stabiler WordPress-Technologien | P1 | 2 | Theme | ADR-001 | Theme Check ohne Fehler; Block-Theme (theme.json, HTML-Templates) aktivierbar | T-UNIT-THEMECHECK, T-E2E-THEME-NO-PLUGIN | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.02 | Nutzung: Gutenberg Block Editor | P1 | 2 | Theme+Plugin | ADR-001 | „Gutenberg Block Editor“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.03 | Nutzung: WordPress Site Editor | P1 | 2 | Theme+Plugin | ADR-001 | „WordPress Site Editor“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.04 | Nutzung: theme.json | P1 | 2 | Theme+Plugin | ADR-001 | „theme.json“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-UNIT-THEMECHECK | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.05 | Nutzung: Globale Styles | P1 | 2 | Theme+Plugin | ADR-001 | „Globale Styles“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.06 | Nutzung: Style Variations | P1 | 2 | Theme+Plugin | ADR-001 | „Style Variations“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.07 | Nutzung: Block-Patterns | P1 | 2 | Theme+Plugin | ADR-001 | „Block-Patterns“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.08 | Nutzung: Template Parts | P1 | 2 | Theme+Plugin | ADR-001 | „Template Parts“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.09 | Nutzung: Native WordPress-Blöcke | P1 | 2 | Theme+Plugin | ADR-001 | „Native WordPress-Blöcke“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.10 | Nutzung: WordPress REST API, sofern erforderlich | P1 | 2 | Theme+Plugin | ADR-001 | „WordPress REST API, sofern erforderlich“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-SEC-REST-PERMISSIONS | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.11 | Nutzung: WordPress Media Library | P1 | 2 | Theme+Plugin | ADR-001 | „WordPress Media Library“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.12 | Nutzung: WordPress Rollen- und Berechtigungssystem | P1 | 2 | Theme+Plugin | ADR-001 | „WordPress Rollen- und Berechtigungssystem“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-UNIT-CAPABILITIES | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.13 | Nutzung: Offizielle WordPress APIs | P1 | 2 | Theme+Plugin | ADR-001 | „Offizielle WordPress APIs“ wird genutzt und ist in core-funktionen.md bzw. im Code-Review belegt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A03.14 | Aktuelle stabile WordPress- und PHP-Versionen zum Entwicklungszeitpunkt ermitteln | P1 | 1b | Doku (docs/projekt/core-funktionen.md) | ADR-002, E10.01 | Versionen mit Primärquelle (wordpress.org, php.net) belegt | – | – | umgesetzt | – |
| A03.15 | Nachvollziehbare Kompatibilitätsmatrix | P1 | 1b, 2 | Doku (Plan §2); Build/CI (tools/requirements.json) | ADR-002 | Matrix bestätigt oder per ADR angepasst; Werte genau einmal in requirements.json, CI prüft Konsistenz | T-UNIT-REQUIREMENTS-SYNC | geplant | in Arbeit | – |
| A03.16 | Keine Abhängigkeit von Elementor, Divi, WPBakery oder anderen proprietären Pagebuildern | P1 | 2 | Theme+Plugin | ADR-001 | Frische Installation nur mit Theme und Plugin voll funktionsfähig; keine Pagebuilder-Referenzen im Code | T-E2E-INSTALL-ZIP, T-MAN-CODE-REVIEW | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.17 | Keine zwingend erforderlichen kostenpflichtigen Plugins | P1 | 2 | Theme+Plugin | ADR-001 | Alle Funktionen ohne Drittplugins nutzbar; empfohlene Plugins sind kostenlos und optional | T-E2E-INSTALL-ZIP | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.18 | Konsequente Trennung von Darstellung und Funktionalität | P1 | 2 | Theme+Plugin | ADR-001 | Inhalte liegen im Plugin, Gestaltung im Theme; Theme- und Plugin-Wechseltests ohne Datenverlust | T-E2E-THEME-SWITCH, T-E2E-PLUGIN-DEACTIVATE | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.19 | Theme enthält: Gestaltung und Design-Presets | P1 | 3 | Theme (Style Variations, Design-Manager) | ADR-001 | „Gestaltung und Design-Presets“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-VIS-DESIGNS | geplant | offen | – |
| A03.20 | Theme enthält: Templates | P1 | 2, 5 | Theme (Templates) | ADR-001 | „Templates“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-E2E-THEME-NO-PLUGIN, T-VIS-PAGE-TEMPLATES | geplant | offen | – |
| A03.21 | Theme enthält: Template Parts | P1 | 3 | Theme (Template Parts) | ADR-001 | „Template Parts“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A03.22 | Theme enthält: Layouts | P1 | 5 | Theme (Patterns) | ADR-001 | „Layouts“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-VIS-PATTERNS | geplant | offen | – |
| A03.23 | Theme enthält: Globale Gestaltungseinstellungen | P1 | 3 | Theme (theme.json, Global Styles) | ADR-001 | „Globale Gestaltungseinstellungen“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A03.24 | Theme enthält: Darstellungsvarianten | P1 | 3 | Theme (Block-Styles, Section Styles) | ADR-001 | „Darstellungsvarianten“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-VIS-BOX | geplant | offen | – |
| A03.25 | Theme enthält: Block-Styles | P1 | 3 | Theme (Block-Styles) | ADR-001 | „Block-Styles“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-VIS-PATTERNS | geplant | offen | – |
| A03.26 | Theme enthält: Design-Patterns | P1 | 5 | Theme (Patterns) | ADR-001 | „Design-Patterns“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-VIS-PATTERNS | geplant | offen | – |
| A03.27 | Theme enthält: Responsive Darstellung | P1 | 3 | Theme | ADR-001 | „Responsive Darstellung“ im Theme vorhanden und in 4 Designs visuell abgenommen | T-VIS-RESPONSIVE | geplant | offen | – |
| A03.28 | Eigenständiges Begleitplugin „Vereinswerk Core“ für theme-unabhängige Funktionen | P1 | 2 | Plugin | ADR-001 | Plugin mit beliebigem Block-Theme lauffähig; Plugin Check ohne Fehler | T-E2E-PLUGIN-NO-THEME, T-UNIT-PLUGINCHECK | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.29 | Plugin enthält: Individuelle Gutenberg-Blöcke mit eigener Funktionalität | P1 | 5, 6 | Plugin (Blöcke vereinswerk/*) | ADR-001 | „Individuelle Gutenberg-Blöcke mit eigener Funktionalität“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-E2E-PATTERNS-INSERT, T-E2E-PLUGIN-NO-THEME | geplant | offen | – |
| A03.30 | Plugin enthält: Förderprojekte | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | „Förderprojekte“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-UNIT-CPT-PROJECT | geplant | offen | – |
| A03.31 | Plugin enthält: Veranstaltungen | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-001 | „Veranstaltungen“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-UNIT-CPT-EVENT | geplant | offen | – |
| A03.32 | Plugin enthält: Team- und Vorstandsdaten | P1 | 6 | Plugin (Modul Personen) | ADR-001 | „Team- und Vorstandsdaten“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-UNIT-CPT-PERSON | geplant | offen | – |
| A03.33 | Plugin enthält: Partner und Sponsoren | P1 | 6 | Plugin (Modul Partner) | ADR-001 | „Partner und Sponsoren“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-UNIT-CPT-PARTNER | geplant | offen | – |
| A03.34 | Plugin enthält: Formulare | P1 | 6 | Plugin (Modul Formulare) | ADR-001 | „Formulare“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A03.35 | Plugin enthält: Erweiterte Medienfunktionen | P1 | 5 | Plugin (vereinswerk/gallery-filter, before-after, Lightbox über Core seit 7.0) | ADR-001 | „Erweiterte Medienfunktionen“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-E2E-LIGHTBOX | geplant | offen | – |
| A03.36 | Plugin enthält: Weitere strukturierte Inhalte | P1 | 6 | Plugin (Module Downloads, Spenden, Mitgliedschaft) | ADR-001 | „Weitere strukturierte Inhalte“ als Modul/Block im Plugin, einzeln aktivierbar, Daten bleiben bei Theme-Wechsel erhalten | T-UNIT-DOWNLOADS, T-E2E-MODULES | geplant | offen | – |
| A03.37 | Kein Inhaltsverlust bei späterem Theme-Wechsel | P1 | 6, 8 | Theme+Plugin | ADR-001 | Wechsel auf Twenty Twenty-Five und zurück: Inhalte, Meta, Optionen unverändert | T-E2E-THEME-SWITCH, T-MAN-THEME-SWITCH | geplant | offen | – |
| A03.38 | Theme ohne aktiviertes Begleitplugin als vollwertiges WordPress-Theme verwendbar | P1 | 2 | Theme | ADR-001 | Alle Templates und Core-Patterns ohne Plugin fehlerfrei; keine PHP-Warnungen | T-E2E-THEME-NO-PLUGIN | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A03.39 | Plugin-abhängige Funktionen verfügbar, aber gekennzeichnet („Benötigt Vereinswerk Core“) | P1 | 4b | Theme (Vorlagenbibliothek, Admin-Shell) | ADR-001 | Ohne Plugin erscheinen plugin-abhängige Vorlagen/Bereiche mit Schloss und Erklärung | T-E2E-THEME-NO-PLUGIN, T-E2E-LIBRARY | geplant | offen | – |
| A03.40 | Alle Bestandteile modular, wartbar, dokumentiert und erweiterbar | P1 | 2–9 | Prozess | ADR-001 | Modulgrenzen, Hook-Referenz und Entwicklerhandbuch vorhanden | T-MAN-CODE-REVIEW, T-UNIT-HOOKS-DOC | geplant | offen | – |

### A04 – Vier vollständig ausgearbeitete Design-Presets

Quelle: Projektauftrag Abschnitt 4 · 99 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A04.01 | Vier vollständig ausgearbeitete, direkt auswählbare Design-Presets | P1 | 3 | Theme (Style Variations, Design-Manager) | ADR-001 | 4 Designs im Bereich „Designs“ auswählbar und als vollständige Designwelten abgenommen | T-VIS-DESIGNS, T-E2E-DESIGN-SWITCH | geplant | offen | – |
| A04.02 | Nicht lediglich unterschiedliche Farbschemata | P1 | 3 | Theme (Style Variations, design.json) | E09.01 | Designs unterscheiden sich in Header, Hero, Karten, Buttons, Bildstil, Übersichten und Footer (Q6-Bewertung) | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.03 | Gesamtkonzept je Design umfasst: Farbpalette | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Farbpalette“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-UNIT-CONTRAST | geplant | offen | – |
| A04.04 | Gesamtkonzept je Design umfasst: Typografie | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Typografie“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.05 | Gesamtkonzept je Design umfasst: Header | P1 | 3 | Theme (Template Parts header-\*) | ADR-001 | „Header“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.06 | Gesamtkonzept je Design umfasst: Navigation | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Navigation“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.07 | Gesamtkonzept je Design umfasst: Hero-Bereich | P1 | 3, 5 | Theme (Style Variations, design.json) | ADR-001 | „Hero-Bereich“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.08 | Gesamtkonzept je Design umfasst: Seitenbreiten | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Seitenbreiten“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.09 | Gesamtkonzept je Design umfasst: Abstände | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Abstände“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.10 | Gesamtkonzept je Design umfasst: Hintergrundflächen | P1 | 3 | Theme (Section Styles) | ADR-001 | „Hintergrundflächen“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.11 | Gesamtkonzept je Design umfasst: Schaltflächen | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Schaltflächen“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.12 | Gesamtkonzept je Design umfasst: Karten und Boxen | P1 | 3, 5 | Theme (Style Variations, design.json) | ADR-001 | „Karten und Boxen“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.13 | Gesamtkonzept je Design umfasst: Rahmen | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Rahmen“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.14 | Gesamtkonzept je Design umfasst: Bilddarstellung | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Bilddarstellung“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.15 | Gesamtkonzept je Design umfasst: Projektübersichten | P1 | 3, 6 | Theme (Style Variations, design.json) | A18.01 | „Projektübersichten“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.16 | Gesamtkonzept je Design umfasst: Beitragsübersichten | P1 | 3, 5 | Theme (Style Variations, design.json) | ADR-001 | „Beitragsübersichten“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.17 | Gesamtkonzept je Design umfasst: Footer | P1 | 3 | Theme (Template Parts footer-\*) | ADR-001 | „Footer“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.18 | Gesamtkonzept je Design umfasst: Mobile Darstellung | P1 | 3 | Theme (Style Variations, design.json) | ADR-001 | „Mobile Darstellung“ in allen 4 Designs eigenständig ausgeprägt (Style Variation/Manifest) und visuell abgenommen | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-VIS-RESPONSIVE | geplant | offen | – |
| A04.19 | Alle Designs unterstützen sämtliche vorgesehenen Templates und Komponenten | P1 | 5, 8 | Theme (Style Variations, design.json) | ADR-001 | Jedes Template und jedes Pattern in allen 4 Designs ohne Layoutbruch (visuelle Regression) | T-VIS-PAGE-TEMPLATES, T-VIS-PATTERNS | geplant | offen | – |
| A04.20 | Design 1 „Gemeinschaft“: Charakter warm, menschlich, modern, persönlich und einladend; für soziale Vereine und gemeinnützige Organisationen | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Charakter warm, menschlich, modern, persönlich und einladend; für soziale Vereine und gemeinnützige Organisationen“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.21 | Design 1 „Gemeinschaft“: Warme Creme- und Beigetöne | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Warme Creme- und Beigetöne“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.22 | Design 1 „Gemeinschaft“: Dunkelblaue Überschriften | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Dunkelblaue Überschriften“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.23 | Design 1 „Gemeinschaft“: Orangefarbene Akzente | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Orangefarbene Akzente“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.24 | Design 1 „Gemeinschaft“: Großzügige Weißräume | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Großzügige Weißräume“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.25 | Design 1 „Gemeinschaft“: Dezent abgerundete Elemente | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Dezent abgerundete Elemente“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.26 | Design 1 „Gemeinschaft“: Natürliche Bildsprache | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Natürliche Bildsprache“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.27 | Design 1 „Gemeinschaft“: Moderne, gut lesbare Typografie | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Moderne, gut lesbare Typografie“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | Vorschlag Figtree / Source Sans 3 (ADR-010) |
| A04.28 | Design 1 „Gemeinschaft“: Zweispaltige Hero-Bereiche | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Merkmal „Zweispaltige Hero-Bereiche“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.29 | Design 1 „Gemeinschaft“: Attraktive Projektkarten | P1 | 3 | Theme (Style Variation gemeinschaft) | A18.01 | Merkmal „Attraktive Projektkarten“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.30 | Design 1 „Gemeinschaft“: Beispielfarbe Dunkelblau #254B6D | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Token-Wert gesetzt; Kontrastpaare geprüft | T-UNIT-TOKENS, T-UNIT-CONTRAST | geplant | offen | – |
| A04.31 | Design 1 „Gemeinschaft“: Beispielfarbe Orange #E99438 | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Token-Wert gesetzt; Kontrastpaare geprüft | T-UNIT-TOKENS, T-UNIT-CONTRAST | geplant | offen | ≈ 2,4 : 1 auf Weiß: nur Flächen-/Dekorfarbe; Button-Text #1B2A3A, Textvariante #A85A12 (Plan 8.3) |
| A04.32 | Design 1 „Gemeinschaft“: Beispielfarbe Creme #F7F3ED | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Token-Wert gesetzt; Kontrastpaare geprüft | T-UNIT-TOKENS, T-UNIT-CONTRAST | geplant | offen | – |
| A04.33 | Design 1 „Gemeinschaft“: Beispielfarbe Hellblau #E5EDF2 | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Token-Wert gesetzt; Kontrastpaare geprüft | T-UNIT-TOKENS, T-UNIT-CONTRAST | geplant | offen | – |
| A04.34 | Design 1 „Gemeinschaft“: Beispielfarbe Weiß #FFFFFF | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Token-Wert gesetzt; Kontrastpaare geprüft | T-UNIT-TOKENS, T-UNIT-CONTRAST | geplant | offen | – |
| A04.35 | Design 1 „Gemeinschaft“: Farben auf ausreichende Kontraste prüfen und ggf. anpassen | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Alle Kontrastpaare ≥ WCAG AA; Anpassungen dokumentiert | T-UNIT-CONTRAST, T-A11Y-CONTRAST | geplant | offen | – |
| A04.36 | Design 1 „Gemeinschaft“: Empfohlenes Standarddesign | P1 | 3 | Theme (Style Variation gemeinschaft) | ADR-001 | Nach Erstaktivierung aktiv und im Assistenten als „empfohlen“ vorausgewählt | T-E2E-WIZARD, T-E2E-DESIGN-SWITCH | geplant | offen | – |
| A04.37 | Design 2 „Lebensfreude“: Modern, visuell ausdrucksstark, Fokus auf Fotografie und persönliche Geschichten; für Organisationen mit hochwertigem Bildmaterial | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Modern, visuell ausdrucksstark, Fokus auf Fotografie und persönliche Geschichten; für Organisationen mit hochwertigem Bildmaterial“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.38 | Design 2 „Lebensfreude“: Großformatige Hero-Bilder | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Großformatige Hero-Bilder“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-PERF-HERO-IMAGE | geplant | offen | – |
| A04.39 | Design 2 „Lebensfreude“: Vollflächige Bildbereiche | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Vollflächige Bildbereiche“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.40 | Design 2 „Lebensfreude“: Großzügige Bildgalerien | P1 | 3, 5 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Großzügige Bildgalerien“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.41 | Design 2 „Lebensfreude“: Emotionale Überschriften | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Emotionale Überschriften“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.42 | Design 2 „Lebensfreude“: Optionale Textüberlagerungen auf Bildern | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Optionale Textüberlagerungen auf Bildern“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-A11Y-CONTRAST | geplant | offen | – |
| A04.43 | Design 2 „Lebensfreude“: Wechselnde Bild-Text-Bereiche | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Wechselnde Bild-Text-Bereiche“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.44 | Design 2 „Lebensfreude“: Großformatige Projektvorschauen | P1 | 3 | Theme (Style Variation lebensfreude) | A18.01 | Merkmal „Großformatige Projektvorschauen“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.45 | Design 2 „Lebensfreude“: Moderne, kontrastreiche Farbgestaltung | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Moderne, kontrastreiche Farbgestaltung“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-UNIT-CONTRAST | geplant | offen | – |
| A04.46 | Design 2 „Lebensfreude“: Flexible visuelle Startseite | P1 | 3, 5 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Flexible visuelle Startseite“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.47 | Design 2 „Lebensfreude“: Dezente, optionale Animationen | P1 | 3 | Theme (Style Variation lebensfreude) | A27.09 | Merkmal „Dezente, optionale Animationen“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-E2E-ANIMATION | geplant | offen | – |
| A04.48 | Design 2 „Lebensfreude“: Bildorientierte Beitragsübersichten | P1 | 3 | Theme (Style Variation lebensfreude) | ADR-001 | Merkmal „Bildorientierte Beitragsübersichten“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.49 | Design 3 „Klarheit“: Besonders übersichtlich, ruhig, professionell; für informationsorientierte Vereine, Beratungsstellen und Einrichtungen mit hohem Wert auf Zugänglichkeit | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Besonders übersichtlich, ruhig, professionell; für informationsorientierte Vereine, Beratungsstellen und Einrichtungen mit hohem Wert auf Zugänglichkeit“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.50 | Design 3 „Klarheit“: Helle Hintergrundflächen | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Helle Hintergrundflächen“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.51 | Design 3 „Klarheit“: Klare Typografie | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Klare Typografie“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.52 | Design 3 „Klarheit“: Hohe Kontraste | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Alle Kontrastpaare ≥ AA, Fließtext ≥ 7 : 1 angestrebt | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-UNIT-CONTRAST | geplant | offen | – |
| A04.53 | Design 3 „Klarheit“: Reduzierte Gestaltung | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Reduzierte Gestaltung“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.54 | Design 3 „Klarheit“: Eindeutige visuelle Hierarchien | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Eindeutige visuelle Hierarchien“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.55 | Design 3 „Klarheit“: Wenige dekorative Elemente | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Wenige dekorative Elemente“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.56 | Design 3 „Klarheit“: Übersichtlich strukturierte Informationsbereiche | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Übersichtlich strukturierte Informationsbereiche“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.57 | Design 3 „Klarheit“: Dezente Rahmen | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Dezente Rahmen“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.58 | Design 3 „Klarheit“: Gut erkennbare Navigation | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Gut erkennbare Navigation“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.59 | Design 3 „Klarheit“: Hervorragende Lesbarkeit | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Merkmal „Hervorragende Lesbarkeit“ in Spezifikation (Plan 8.3) und gerenderter Demo nachweisbar | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A04.60 | Design 3 „Klarheit“: Geringere Abhängigkeit von hochwertigem Bildmaterial | P1 | 3 | Theme (Style Variation klarheit) | ADR-001 | Demo und Patterns wirken auch ohne Bilder vollständig (Test mit fehlenden Bildern) | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A04.61 | Design 4 „Tradition – Wir mittendrin“: Möglichst originalgetreue Nachbildung des aktuellen Erscheinungsbilds; Besucher finden nach dem Wechsel TYPO3 → WordPress ein vertrautes Bild vor | P1 | 3, 7 | Theme (Style Variation tradition, header-klassisch, footer-klassisch) | E09.13 | Seite-für-Seite-Vergleich (Screenshot-Paare + Overlay) mit dokumentierten, begründeten Abweichungen | T-VIS-TRAD-COMPARE, T-MAN-TRAD-REVIEW | geplant | offen | – |
| A04.62 | Design 4 „Tradition – Wir mittendrin“: Ausführliche Analyse der Referenzwebseite vor der Umsetzung, sämtliche relevanten Seitentypen in Desktop-, Tablet- und Smartphone-Darstellung | P1 | 1b | Doku (docs/analyse/referenz-wir-mittendrin/) | E09.13 | Analysebericht mit Screenshots aller Seitentypen bei 1440/1024/768/390 px | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.63 | Analyse Design 4 erfasst: Farbgebung | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.64 | Analyse Design 4 erfasst: Schriftarten und Schriftgrößen | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.65 | Analyse Design 4 erfasst: Logo-Positionierung | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.66 | Analyse Design 4 erfasst: Header | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.67 | Analyse Design 4 erfasst: Hauptnavigation | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.68 | Analyse Design 4 erfasst: Untermenüs | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.69 | Analyse Design 4 erfasst: Hintergrundflächen | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.70 | Analyse Design 4 erfasst: Seitenbreiten | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.71 | Analyse Design 4 erfasst: Positionierung der Inhaltsbereiche | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.72 | Analyse Design 4 erfasst: Abstände | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.73 | Analyse Design 4 erfasst: Bildgrößen | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.74 | Analyse Design 4 erfasst: Bildpositionierung | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.75 | Analyse Design 4 erfasst: Überschriften | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.76 | Analyse Design 4 erfasst: Textgestaltung | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.77 | Analyse Design 4 erfasst: Schaltflächen | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.78 | Analyse Design 4 erfasst: Linkgestaltung | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.79 | Analyse Design 4 erfasst: Rahmen | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.80 | Analyse Design 4 erfasst: Informationsboxen | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.81 | Analyse Design 4 erfasst: Footer | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.82 | Analyse Design 4 erfasst: Darstellung auf mobilen Endgeräten | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | Gemessener Wert bzw. Beschreibung mit Quelle (Seite, Element, Breakpoint) in tradition.md | – | – | umgesetzt | Erfordert Netzwerkfreigabe für wir-mittendrin.de |
| A04.83 | Design 4 „Tradition – Wir mittendrin“: Visuelle Nachbildung mit modernen WordPress-Technologien (Style Variation, Template Parts, Patterns) | P1 | 3, 7 | Theme (Style Variation tradition, header-klassisch, footer-klassisch) | A04.62 | Umsetzung ausschließlich über theme.json, Section Styles, Template-Part-Varianten und design.css (< 8 kB) | T-VIS-TRAD-COMPARE, T-MAN-TRAD-REVIEW | geplant | offen | – |
| A04.84 | Regel Design 4: Keine Übernahme des bestehenden TYPO3-Quellcodes | P1 | 3, 7 | Theme (Style Variation tradition) | A04.62 | Kein Markup/CSS/JS aus TYPO3 im Repository (Review) | T-MAN-CODE-REVIEW | geplant | offen | – |
| A04.85 | Regel Design 4: Keine dauerhafte Abhängigkeit von der Referenzwebseite | P1 | 3, 7 | Theme (Style Variation tradition) | A04.62 | Keine Anfragen an wir-mittendrin.de im Betrieb | T-E2E-NO-EXTERNAL | geplant | offen | – |
| A04.86 | Regel Design 4: Keine extern geladenen Originalressourcen | P1 | 3, 7 | Theme (Style Variation tradition) | A04.62 | 0 fremde Hosts beim Laden der Tradition-Demo | T-E2E-NO-EXTERNAL | geplant | offen | – |
| A04.87 | Regel Design 4: Keine ungeprüfte Übernahme urheberrechtlich geschützter Bilder oder Schriftarten | P1 | 3, 7 | Theme (Style Variation tradition) | A04.62 | Jede Ressource mit Rechtsnachweis im Lizenzregister; sonst Platzhalter | T-MAN-LICENSE-REVIEW, T-UNIT-LICENSE-REGISTER | geplant | offen | – |
| A04.88 | Regel Design 4: Logo und Originalbilder durch den Administrator rechtmäßig bereitstellbar | P1 | 3, 7 | Theme (Style Variation tradition) | A04.62 | Logo/Bilder über Assistent und Mediathek austauschbar, ohne Code | T-E2E-HEADER, T-E2E-WIZARD | geplant | offen | Ressourcen und Rechte muss der Verein bereitstellen |
| A04.89 | Regel Design 4: Geeignete Platzhalter bei nicht verfügbaren Ressourcen, Abweichungen dokumentiert | P1 | 3, 7 | Theme (Style Variation tradition) | A04.62 | Platzhalter eindeutig gekennzeichnet; Abweichungsliste in tradition.md | T-MAN-DEMO-REVIEW, T-MAN-TRAD-REVIEW | geplant | offen | – |
| A04.90 | Regel Design 4: Verbesserungen bei Barrierefreiheit, mobiler Bedienbarkeit, Ladezeiten und Sicherheit | P1 | 3, 7 | Theme (Style Variation tradition) | A04.62 | Design 4 erfüllt dieselben A11y-/Performance-Budgets wie Designs 1–3 | T-A11Y-TEMPLATES, T-PERF-LIGHTHOUSE | geplant | offen | – |
| A04.91 | Regel Design 4: Notwendige Abweichungen vom Original dokumentiert und begründet | P1 | 1b, 7 | Doku (docs/designs/tradition.md) | A04.62 | Abweichungsliste mit Grund (Barrierefreiheit, Mobile, Performance, Lizenz) | T-MAN-TRAD-REVIEW | geplant | in Arbeit | – |
| A04.92 | Design 4 nicht technisch getrennt: dieselbe Komponentenbibliothek und dieselben Funktionen wie Designs 1–3 | P1 | 3 | Theme (Style Variations, Section Styles) | ADR-001 | Keine designspezifischen Templates; identischer Token-Satz in allen Designs | T-UNIT-TOKENS, T-MAN-CODE-REVIEW | geplant | offen | – |
| A04.93 | Zusätzliche moderne Komponenten optisch passend zum traditionellen Design | P1 | 5, 7 | Theme (Style Variation tradition) | ADR-001 | Alle Patterns im Tradition-Stil visuell abgenommen | T-VIS-PATTERNS, T-MAN-TRAD-REVIEW | geplant | offen | – |
| A04.94 | Designwechsel: Administrator kann jederzeit zwischen den vier Designs wechseln | P1 | 4b | Theme (Design-Manager) | ADR-005, E09.01 | Wechsel über „Designs“ mit Vorschau und Bestätigung in allen 12 Richtungen | T-E2E-DESIGN-SWITCH, T-USER-10 | geplant | offen | – |
| A04.95 | Designwechsel: Kein Verlust von Inhalten, Medien, Menüs, Projekten, Beiträgen oder sonstigen Daten | P1 | 4b | Theme (Design-Manager) | ADR-005, E09.01 | Vorher-/Nachher-Vergleich von Inhalten, Menüs, Meta, Optionen identisch | T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT, T-MAN-DESIGN-SWITCH | geplant | offen | – |
| A04.96 | Designwechsel: Individuelle Einstellungen nach Möglichkeit pro Design gespeichert | P1 | 4b | Theme (Design-Manager) | ADR-005, E09.01 | Snapshot pro Design; Rückkehr stellt frühere Anpassungen wieder her | T-UNIT-DESIGN-SNAPSHOT, T-E2E-DESIGN-SWITCH | geplant | offen | – |
| A04.97 | Designwechsel: Nachvollziehbar, welche Einstellungen übernommen und welche designspezifisch angewendet werden | P1 | 4b | Theme (Design-Manager) | ADR-005, E09.01 | Übersicht „Bleibt gleich / Ändert sich / wird wiederhergestellt“ vor Aktivierung | T-E2E-DESIGN-SUMMARY | geplant | offen | – |
| A04.98 | Designwechsel: Vorschau vor der Aktivierung | P1 | 4b | Theme (Design-Manager) | ADR-005, E09.01 | Vorschau (Desktop/Tablet/Smartphone) ohne Datenbankänderung, nur für edit_theme_options | T-E2E-DESIGN-PREVIEW, T-SEC-PREVIEW | geplant | offen | – |
| A04.99 | Designwechsel: Zurücksetzen nur der Gestaltungseinstellungen eines Designs auf Werkseinstellungen, ohne Inhalte zu löschen | P1 | 4b | Theme (Design-Manager) | ADR-005, E09.01 | Reset nach Sicherheitsabfrage mit automatischem Backup; Inhalte unverändert | T-E2E-DESIGN-RESET, T-UNIT-DESIGN-RESET | geplant | offen | – |

### A05 – Eigene Administrationsoberfläche

Quelle: Projektauftrag Abschnitt 5 · 51 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A05.01 | Bedienung stützt sich nicht ausschließlich auf den WordPress Site Editor | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Alle Kernaufgaben der Nutzerszenarien über die Vereinswerk-Oberfläche lösbar | T-E2E-ADMIN-NAV, T-USER-01 | geplant | offen | – |
| A05.02 | Zentraler, übersichtlicher Administrationsbereich „Vereinswerk“ | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Ein Top-Level-Menü „Vereinswerk“ mit App-Hülle (Q4) | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.03 | Zentrale Anlaufstelle für Gestaltung und Einrichtung der Webseite | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Einrichtung und Gestaltung vollständig aus dem Bereich erreichbar | T-E2E-ADMIN-NAV, T-USER-01 | geplant | offen | – |
| A05.04 | Menübereich: Übersicht | P1 | 4b | Theme (Cockpit) | ADR-020, E02.01 | Bereich „Übersicht“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.05 | Menübereich: Schnellstart | P1 | 4b | Theme+Plugin (Einrichtungsassistent, Schnellstart-Assistenten) | ADR-020, E02.01 | Bereich „Schnellstart“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.06 | Menübereich: Designs | P1 | 4b | Theme (Design-Manager) | ADR-020, E02.01 | Bereich „Designs“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.07 | Menübereich: Farben und Schriften | P1 | 4b | Theme (Admin-Shell, Global Styles) | ADR-020, E02.01 | Bereich „Farben und Schriften“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.08 | Menübereich: Kopfbereich und Navigation | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Kopfbereich und Navigation“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.09 | Menübereich: Startseite | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-020, E02.01 | Bereich „Startseite“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.10 | Menübereich: Seiten und Layouts | P1 | 4b | Theme (Vorlagenbibliothek) | ADR-020, E02.01 | Bereich „Seiten und Layouts“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.11 | Menübereich: Boxen und Inhaltsblöcke | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Boxen und Inhaltsblöcke“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.12 | Menübereich: Bilder und Galerien | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Bilder und Galerien“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.13 | Menübereich: Projekte | P1 | 4b, 6 | Plugin (Modul Projekte) | ADR-020, E02.01 | Bereich „Projekte“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.14 | Menübereich: Aktuelles | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Aktuelles“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.15 | Menübereich: Veranstaltungen | P1 | 4b, 6 | Plugin (Modul Veranstaltungen) | ADR-020, E02.01 | Bereich „Veranstaltungen“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.16 | Menübereich: Team und Vorstand | P1 | 4b, 6 | Plugin (Modul Personen) | ADR-020, E02.01 | Bereich „Team und Vorstand“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.17 | Menübereich: Partner und Sponsoren | P1 | 4b, 6 | Plugin (Modul Partner) | ADR-020, E02.01 | Bereich „Partner und Sponsoren“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.18 | Menübereich: Spenden und Mitgliedschaft | P1 | 4b, 6 | Plugin (Module Spenden, Mitgliedschaft) | ADR-020, E02.01 | Bereich „Spenden und Mitgliedschaft“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | Lt. Plan §10 Inhalte über Vorlagen; Einstellungen unter „Webseite verwalten“ › Formulare bzw. Vereinsdaten |
| A05.19 | Menübereich: Kontakt und Formulare | P1 | 4b, 6 | Plugin (Modul Formulare) | ADR-020, E02.01 | Bereich „Kontakt und Formulare“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.20 | Menübereich: Fußbereich | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Fußbereich“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.21 | Menübereich: Mobile Darstellung | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Mobile Darstellung“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.22 | Menübereich: Barrierefreiheit | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Barrierefreiheit“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.23 | Menübereich: Datenschutz | P1 | 4b | Theme+Plugin (Admin-Shell, Modul Datenschutz-Einbettung) | ADR-020, E02.01 | Bereich „Datenschutz“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.24 | Menübereich: Suchmaschinen | P1 | 4b, 6 | Plugin (Modul SEO-Basis) | ADR-020, E02.01 | Bereich „Suchmaschinen“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.25 | Menübereich: Einstellungen | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Einstellungen“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.26 | Menübereich: Werkzeuge | P1 | 4b | Theme (Admin-Shell) | ADR-020, E02.01 | Bereich „Werkzeuge“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.27 | Menübereich: Hilfe und Dokumentation | P1 | 4b | Theme+Plugin (Hilfe-System) | ADR-020, E02.01 | Bereich „Hilfe und Dokumentation“ erreichbar, einem Aufgabenbereich (E02) zugeordnet, genau ein Ort pro Einstellung | T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.28 | Funktionale Menübereiche des Plugins bei Aktivierung sinnvoll integriert | P1 | 4b | Theme+Plugin (Admin-Shell, Filter vereinswerk_admin_sections) | ADR-020 | Plugin-Bereiche erscheinen an der vorgesehenen Stelle; ohne Plugin verschwinden sie ohne Fehler | T-E2E-ADMIN-NAV, T-E2E-PLUGIN-DEACTIVATE | geplant | offen | – |
| A05.29 | Keine doppelten Menüeinträge und keine widersprüchlichen Einstellungsmöglichkeiten | P1 | 4b | Theme (Einstellungs-Registry, Admin-Shell) | ADR-020 | CI-Test: kein Schlüssel doppelt registriert; Menü ohne Dubletten | T-UNIT-REGISTRY-OWNER, T-E2E-ADMIN-NAV | geplant | offen | – |
| A05.30 | Bedienoberfläche: Einheitliches, hochwertiges Design | P1 | 4b | Theme (packages/admin-ui) | Q4 | „Einheitliches, hochwertiges Design“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-VIS-ADMIN, T-MAN-UX-REVIEW | geplant | offen | – |
| A05.31 | Bedienoberfläche: Verständliche deutsche Bezeichnungen | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Verständliche deutsche Bezeichnungen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-MAN-TEXT-REVIEW, T-UNIT-I18N | geplant | offen | – |
| A05.32 | Bedienoberfläche: Klare visuelle Hierarchien | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Klare visuelle Hierarchien“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-VIS-ADMIN, T-MAN-UX-REVIEW | geplant | offen | – |
| A05.33 | Bedienoberfläche: Kurze Erklärungen zu jeder Einstellung | P1 | 4b | Theme (Einstellungs-Registry, Hilfe-System) | ADR-020 | Jede registrierte Einstellung hat Label und Hilfetext (CI-Test) | T-UNIT-HELP-INDEX | geplant | offen | – |
| A05.34 | Bedienoberfläche: Kontextbezogene Hilfetexte | P1 | 4b | Theme+Plugin (Hilfe-System) | ADR-020 | „Kontextbezogene Hilfetexte“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-HELP | geplant | offen | – |
| A05.35 | Bedienoberfläche: Visuelle Beispiele | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Visuelle Beispiele“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-MAN-UX-REVIEW | geplant | offen | – |
| A05.36 | Bedienoberfläche: Vorschaufunktionen | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Vorschaufunktionen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-DESIGN-PREVIEW, T-E2E-RESPONSIVE-PREVIEW | geplant | offen | – |
| A05.37 | Bedienoberfläche: Farbwähler | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Farbwähler“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-CONTROLS, T-MAN-UX-REVIEW | geplant | offen | – |
| A05.38 | Bedienoberfläche: Schieberegler mit zusätzlichen numerischen Eingabefeldern | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Schieberegler mit zusätzlichen numerischen Eingabefeldern“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-CONTROLS, T-MAN-UX-REVIEW | geplant | offen | – |
| A05.39 | Bedienoberfläche: Einfache Auswahlfelder | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Einfache Auswahlfelder“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-CONTROLS, T-MAN-UX-REVIEW | geplant | offen | – |
| A05.40 | Bedienoberfläche: Verständliche Ein- und Ausschalter | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Verständliche Ein- und Ausschalter“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-CONTROLS, T-MAN-UX-REVIEW | geplant | offen | – |
| A05.41 | Bedienoberfläche: Konsistente Schaltflächen | P1 | 4b | Theme (packages/admin-ui) | E05.01 | „Konsistente Schaltflächen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-CONTROLS, T-MAN-UX-REVIEW | geplant | offen | – |
| A05.42 | Bedienoberfläche: Eindeutige Speichermöglichkeiten | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Eindeutige Speichermöglichkeiten“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-SAVE | geplant | offen | – |
| A05.43 | Bedienoberfläche: Rückmeldung nach erfolgreichem Speichern | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Rückmeldung nach erfolgreichem Speichern“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-SAVE | geplant | offen | – |
| A05.44 | Bedienoberfläche: Warnung bei ungespeicherten Änderungen | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Warnung bei ungespeicherten Änderungen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-SAVE | geplant | offen | – |
| A05.45 | Bedienoberfläche: Sicherheitsabfragen bei destruktiven Aktionen | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Sicherheitsabfragen bei destruktiven Aktionen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-SAVE, T-A11Y-DIALOG | geplant | offen | – |
| A05.46 | Bedienoberfläche: Suche innerhalb der Einstellungen | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Suche innerhalb der Einstellungen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-SEARCH, T-UNIT-SEARCH-SETTINGS | geplant | offen | – |
| A05.47 | Bedienoberfläche: Zurücksetzen einzelner Einstellungen | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Zurücksetzen einzelner Einstellungen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-RESET-SETTING | geplant | offen | – |
| A05.48 | Bedienoberfläche: Verständliche Fehlermeldungen | P1 | 4b | Theme (packages/admin-ui) | ADR-020 | „Verständliche Fehlermeldungen“ in allen Admin-Bildschirmen umgesetzt (UX-Review-Checkliste) | T-E2E-ADMIN-SAVE, T-MAN-TEXT-REVIEW | geplant | offen | – |
| A05.49 | Möglichst wenige technische Fachbegriffe | P1 | 4b | Theme+Plugin (alle Oberflächentexte) | ADR-020 | Textreview ohne unerklärte Fachbegriffe | T-MAN-TEXT-REVIEW | geplant | offen | – |
| A05.50 | Erforderliche Fachbegriffe direkt an der Einstellung erklärt | P1 | 4b | Theme (Einstellungs-Registry, Hilfe-System) | ADR-020 | Fachbegriffe nur als Zusatz in Klammern, mit Erklärung | T-UNIT-HELP-INDEX, T-MAN-TEXT-REVIEW | geplant | offen | – |
| A05.51 | Progressive Offenlegung: zuerst die wichtigsten Einstellungen, erweiterte in optionalem Bereich | P1 | 4b | Theme (packages/admin-ui, Einsteigermodus) | Q5 | „Erweitert“-Bereiche standardmäßig zu; im Einsteigermodus max. 5–7 Optionen pro Bereich | T-E2E-MODE-SWITCH, T-MAN-UX-REVIEW | geplant | offen | – |

### A06 – Einsteiger- und Expertenmodus

Quelle: Projektauftrag Abschnitt 6 · 22 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A06.01 | Zwei Bedienmodi (Einsteiger, Experte) pro Benutzer | P1 | 2, 4b | Theme (Einsteigermodus) | ADR-013 | Modus pro Benutzer gespeichert (vereinswerk_mode); Umschalter in Admin und Editor | T-E2E-MODE-SWITCH, T-UNIT-MODE | automatisiert – bestanden | in Arbeit | Mechanik per Spike in Phase 2 (ADR-013); Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A06.02 | Einsteigermodus standardmäßig aktiviert | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | Neue Benutzer starten im Einsteigermodus | T-UNIT-MODE | geplant | offen | – |
| A06.03 | Einsteigermodus: Einfache Gestaltungsmöglichkeiten | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | „Einfache Gestaltungsmöglichkeiten“ im Einsteigermodus vorhanden (Admin und Editor), Begründung aus Nutzerszenario (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW | geplant | offen | – |
| A06.04 | Einsteigermodus: Wenige, verständliche Auswahloptionen | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | Max. 5–7 sichtbare Optionen pro Bereich (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW | geplant | offen | – |
| A06.05 | Einsteigermodus: Sinnvolle Standardwerte | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | „Sinnvolle Standardwerte“ im Einsteigermodus vorhanden (Admin und Editor), Begründung aus Nutzerszenario (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW, T-VIS-DESIGNS | geplant | offen | – |
| A06.06 | Einsteigermodus: Erklärungen mit Beispielen | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | „Erklärungen mit Beispielen“ im Einsteigermodus vorhanden (Admin und Editor), Begründung aus Nutzerszenario (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW, T-UNIT-HELP-INDEX | geplant | offen | – |
| A06.07 | Einsteigermodus: Visuelle Layoutauswahl | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | „Visuelle Layoutauswahl“ im Einsteigermodus vorhanden (Admin und Editor), Begründung aus Nutzerszenario (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW, T-E2E-LIBRARY | geplant | offen | – |
| A06.08 | Einsteigermodus: Vordefinierte Farbpaletten | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | „Vordefinierte Farbpaletten“ im Einsteigermodus vorhanden (Admin und Editor), Begründung aus Nutzerszenario (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A06.09 | Einsteigermodus: Vorgefertigte Inhaltsblöcke | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | „Vorgefertigte Inhaltsblöcke“ im Einsteigermodus vorhanden (Admin und Editor), Begründung aus Nutzerszenario (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW, T-E2E-LIBRARY | geplant | offen | – |
| A06.10 | Einsteigermodus: Schutz vor versehentlichen Layoutänderungen | P1 | 4b | Theme (Einsteigermodus) | ADR-013, Q5 | „Schutz vor versehentlichen Layoutänderungen“ im Einsteigermodus vorhanden (Admin und Editor), Begründung aus Nutzerszenario (Q5) | T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW, T-E2E-LOCKING | geplant | offen | – |
| A06.11 | Unerfahrener Anwender kann praktisch nichts falsch machen | P1 | 4b, 8 | Prozess (Nutzertests) | ADR-013 | Kein Nutzerszenario mit Datenverlust; jede Aktion umkehrbar | T-USER-11, T-USER-19, T-MAN-UX-REVIEW | geplant | offen | – |
| A06.12 | Expertenmodus optional aktivierbar | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | Umschalter pro Benutzer; Administratoren können Modus je Rolle vorgeben | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.13 | Expertenmodus: Individuelle Abstände | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | „Individuelle Abstände“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.14 | Expertenmodus: Detaillierte Typografie | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | „Detaillierte Typografie“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.15 | Expertenmodus: Erweiterte responsive Einstellungen | P1 | 4b | Plugin (Block-Erweiterung responsive Werte) | ADR-013 | „Erweiterte responsive Einstellungen“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | Nur falls Core das nicht leistet (Spike Phase 2) |
| A06.16 | Expertenmodus: Individuelle Layoutparameter | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | „Individuelle Layoutparameter“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.17 | Expertenmodus: Erweiterte Block-Einstellungen | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | „Erweiterte Block-Einstellungen“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.18 | Expertenmodus: Benutzerdefinierte CSS-Klassen | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | „Benutzerdefinierte CSS-Klassen“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.19 | Expertenmodus: Optionales individuelles CSS für berechtigte Administratoren | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | Nur mit edit_css; Speicherung über den Global-Styles-Mechanismus | T-E2E-EXPERT-CSS, T-SEC-CAPS | geplant | offen | – |
| A06.20 | Expertenmodus: Erweiterte Einstellungen für Header und Footer | P1 | 4b | Theme (Template Parts, Admin-Shell) | ADR-013 | „Erweiterte Einstellungen für Header und Footer“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.21 | Expertenmodus: Erweiterte Animationseinstellungen | P1 | 4b | Plugin (Block-Erweiterung Animation) | A27.09 | „Erweiterte Animationseinstellungen“ nur im Expertenmodus sichtbar und wirksam | T-E2E-MODE-SWITCH | geplant | offen | – |
| A06.22 | Wechsel zwischen den Modi löscht keine Einstellungen oder Inhalte | P1 | 4b | Theme (Einsteigermodus) | ADR-013 | Expertenwerte bleiben nach Wechsel zu Einsteiger erhalten und werden weiter gerendert | T-UNIT-MODE, T-E2E-MODE-SWITCH | geplant | offen | – |

### A07 – Schnellstart und Einrichtungsassistent

Quelle: Projektauftrag Abschnitt 7 · 30 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A07.01 | Geführter Einrichtungsassistent, nach erstmaliger Aktivierung angeboten (nicht erzwungen) | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Nach Theme-Aktivierung Hinweis mit Start-Button; Ablehnen möglich | T-E2E-WIZARD | geplant | offen | – |
| A07.02 | Assistent jederzeit erneut aufrufbar | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Start über Hilfe und Cockpit; Zustand wird fortgesetzt | T-E2E-WIZARD | geplant | offen | – |
| A07.03 | Einrichtungsschritt: 1 Name des Vereins oder der Organisation | P1 | 4b | Theme (Einrichtungsassistent, Organisationskern) | A06.01 | Schritt „1 Name des Vereins oder der Organisation“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.04 | Einrichtungsschritt: 2 Kurze Beschreibung | P1 | 4b | Theme (Einrichtungsassistent, Organisationskern) | A06.01 | Schritt „2 Kurze Beschreibung“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.05 | Einrichtungsschritt: 3 Logo hochladen | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Schritt „3 Logo hochladen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD, T-USER-02 | geplant | offen | – |
| A07.06 | Einrichtungsschritt: 4 Design auswählen | P1 | 4b | Theme (Einrichtungsassistent) | A04.01 | Schritt „4 Design auswählen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.07 | Einrichtungsschritt: 5 Farbgebung auswählen | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Schritt „5 Farbgebung auswählen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.08 | Einrichtungsschritt: 6 Schriftart auswählen | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Schritt „6 Schriftart auswählen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.09 | Einrichtungsschritt: 7 Kontaktdaten hinterlegen | P1 | 4b | Theme (Einrichtungsassistent, Organisationskern) | A06.01 | Schritt „7 Kontaktdaten hinterlegen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.10 | Einrichtungsschritt: 8 Benötigte Seiten auswählen | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Schritt „8 Benötigte Seiten auswählen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD, T-E2E-WIZARD-NO-OVERWRITE | geplant | offen | – |
| A07.11 | Einrichtungsschritt: 9 Navigation erstellen | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Schritt „9 Navigation erstellen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD, T-E2E-WIZARD-NO-OVERWRITE | geplant | offen | – |
| A07.12 | Einrichtungsschritt: 10 Startseitenlayout auswählen | P1 | 4b | Theme (Einrichtungsassistent) | A09.31 | Schritt „10 Startseitenlayout auswählen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.13 | Einrichtungsschritt: 11 Optional Demoinhalte importieren | P1 | 4b, 7 | Theme (Einrichtungsassistent) | A37.20 | Schritt „11 Optional Demoinhalte importieren“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.14 | Einrichtungsschritt: 12 Vorschau anzeigen | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Schritt „12 Vorschau anzeigen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.15 | Einrichtungsschritt: 13 Einrichtung abschließen | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Schritt „13 Einrichtung abschließen“ vorhanden, erklärt, überspringbar, Ergebnis gespeichert | T-E2E-WIZARD | geplant | offen | – |
| A07.16 | Verständliche Erklärungen im Assistenten | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Jeder Schritt mit Kurzerklärung ohne Fachbegriffe | T-MAN-TEXT-REVIEW, T-USER-01 | geplant | offen | – |
| A07.17 | Fortschrittsanzeige | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Fortschrittsbalken zeigt Schritt x von 13 | T-E2E-WIZARD | geplant | offen | – |
| A07.18 | Überspringen einzelner Schritte | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Jeder Schritt überspringbar; „Später fortsetzen“ speichert Zustand | T-E2E-WIZARD | geplant | offen | – |
| A07.19 | Bereits vorhandene Inhalte werden niemals ungefragt überschrieben | P1 | 4b | Theme (Einrichtungsassistent) | A06.01 | Bei vorhandenen Seiten/Menüs/Startseite Rückfrage „Vorhandene verwenden / Neue anlegen / Überspringen“ | T-E2E-WIZARD-NO-OVERWRITE | geplant | offen | – |
| A07.20 | Schnellstart-Assistent: Meine erste Startseite | P1 | 4b | Theme+Plugin (Schnellstart-Assistenten, Seitenaufbau-Panel) | A06.01 | Assistent „Meine erste Startseite“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART | geplant | offen | – |
| A07.21 | Schnellstart-Assistent: Meine erste Unterseite | P1 | 4b | Plugin (Schnellstart-Assistenten) | A06.01 | Assistent „Meine erste Unterseite“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART | geplant | offen | – |
| A07.22 | Schnellstart-Assistent: Mein erstes Förderprojekt | P1 | 6 | Plugin (Schnellstart-Assistenten) | A18.01 | Assistent „Mein erstes Förderprojekt“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART, T-USER-04 | geplant | offen | – |
| A07.23 | Schnellstart-Assistent: Mein erster Beitrag | P1 | 4b | Plugin (Schnellstart-Assistenten) | A06.01 | Assistent „Mein erster Beitrag“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART, T-USER-06 | geplant | offen | – |
| A07.24 | Schnellstart-Assistent: Meine erste Bildergalerie | P1 | 5 | Plugin (Schnellstart-Assistenten) | A06.01 | Assistent „Meine erste Bildergalerie“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART | geplant | offen | – |
| A07.25 | Schnellstart-Assistent: Meine erste Veranstaltung | P1 | 6 | Plugin (Schnellstart-Assistenten) | A20.01 | Assistent „Meine erste Veranstaltung“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART, T-USER-09 | geplant | offen | – |
| A07.26 | Schnellstart-Assistent: Mein erstes Vorstandsmitglied | P1 | 6 | Plugin (Schnellstart-Assistenten) | A21.01 | Assistent „Mein erstes Vorstandsmitglied“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART | geplant | offen | – |
| A07.27 | Schnellstart-Assistent: Meine Spendenseite | P1 | 6 | Plugin (Schnellstart-Assistenten) | A23.01 | Assistent „Meine Spendenseite“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART | geplant | offen | – |
| A07.28 | Schnellstart-Assistent: Meine Kontaktseite | P1 | 6 | Plugin (Schnellstart-Assistenten) | A25.01 | Assistent „Meine Kontaktseite“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART | geplant | offen | – |
| A07.29 | Schnellstart-Assistent: Meine Navigation bearbeiten | P1 | 4b | Plugin (Schnellstart-Assistenten) | A06.01 | Assistent „Meine Navigation bearbeiten“ führt in 2–4 Schritten zu einem verwendbaren Entwurf | T-E2E-QUICKSTART, T-USER-08 | geplant | offen | – |
| A07.30 | Jeder Assistent führt unmittelbar zu einem verwendbaren Ergebnis | P1 | 4b | Theme+Plugin (Einrichtungsassistent, Schnellstart-Assistenten) | A06.01 | Ergebnis ist ein fertiger Entwurf mit passendem Pattern, im Editor geöffnet | T-E2E-QUICKSTART, T-USER-01 | geplant | offen | – |

### A08 – Administrations-Cockpit

Quelle: Projektauftrag Abschnitt 8 · 23 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A08.01 | Übersichtliche Einstiegsseite für die Verwaltung der Webseite | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit als Startseite des Bereichs „Vereinswerk“ mit drei Aufgabenkacheln (E02) | T-E2E-COCKPIT | geplant | offen | – |
| A08.02 | Cockpit zeigt: Aktuell verwendetes Design | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Aktuell verwendetes Design“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.03 | Cockpit zeigt: Vorschau der Webseite | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Vorschau der Webseite“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.04 | Cockpit zeigt: Anzahl veröffentlichter Seiten | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Anzahl veröffentlichter Seiten“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.05 | Cockpit zeigt: Letzte Beiträge | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Letzte Beiträge“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.06 | Cockpit zeigt: Aktuelle Förderprojekte | P1 | 6 | Plugin (Cockpit-Widgets, Modul Projekte) | ADR-020 | Cockpit zeigt „Aktuelle Förderprojekte“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.07 | Cockpit zeigt: Kommende Veranstaltungen | P1 | 6 | Plugin (Cockpit-Widgets, Modul Veranstaltungen) | ADR-020 | Cockpit zeigt „Kommende Veranstaltungen“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.08 | Cockpit zeigt: Entwürfe | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Entwürfe“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.09 | Cockpit zeigt: Status der Ersteinrichtung | P1 | 4b | Theme (Cockpit) | A07.01 | Cockpit zeigt „Status der Ersteinrichtung“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.10 | Cockpit zeigt: Fehlende wichtige Einstellungen | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Fehlende wichtige Einstellungen“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.11 | Cockpit zeigt: Hinweise zu fehlenden Rechtstexten | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Hinweise zu fehlenden Rechtstexten“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT | geplant | offen | – |
| A08.12 | Cockpit zeigt: Hinweise zu fehlenden Bild-Alternativtexten | P1 | 4b | Theme (Cockpit) | ADR-020 | Cockpit zeigt „Hinweise zu fehlenden Bild-Alternativtexten“ korrekt an (E2E mit Testdaten) | T-E2E-COCKPIT, T-E2E-MEDIA-HINTS | geplant | offen | – |
| A08.13 | Cockpit zeigt: Relevante Systemhinweise | P1 | 4b | Theme (Cockpit) | ADR-020 | Hinweise zu PHP-Version, fehlendem SMTP-Plugin, Sichtbarkeit, Schlüsselverwaltung werden angezeigt | T-E2E-COCKPIT | geplant | offen | – |
| A08.14 | Schnellaktion: Seite erstellen | P1 | 4b | Theme (Cockpit) | ADR-020 | Schnellaktion „Seite erstellen“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.15 | Schnellaktion: Beitrag schreiben | P1 | 4b | Theme (Cockpit) | ADR-020 | Schnellaktion „Beitrag schreiben“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.16 | Schnellaktion: Projekt hinzufügen | P1 | 6 | Plugin (Cockpit-Widgets, Modul Projekte) | ADR-020 | Schnellaktion „Projekt hinzufügen“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.17 | Schnellaktion: Veranstaltung anlegen | P1 | 6 | Plugin (Cockpit-Widgets, Modul Veranstaltungen) | ADR-020 | Schnellaktion „Veranstaltung anlegen“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.18 | Schnellaktion: Bilder hochladen | P1 | 4b | Theme (Cockpit) | ADR-020 | Schnellaktion „Bilder hochladen“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.19 | Schnellaktion: Startseite bearbeiten | P1 | 4b | Theme (Cockpit) | ADR-020 | Schnellaktion „Startseite bearbeiten“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.20 | Schnellaktion: Design ändern | P1 | 4b | Theme (Cockpit) | ADR-020 | Schnellaktion „Design ändern“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.21 | Schnellaktion: Webseite ansehen | P1 | 4b | Theme (Cockpit) | ADR-020 | Schnellaktion „Webseite ansehen“ führt direkt zum Ziel | T-E2E-COCKPIT | geplant | offen | – |
| A08.22 | Cockpit optional deaktivierbar | P1 | 4b | Theme (Cockpit) | ADR-020 | Einstellung „Cockpit anzeigen“; bei Aus führt das Menü direkt zu den Aufgabenbereichen | T-E2E-COCKPIT | geplant | offen | – |
| A08.23 | Keine permanenten Werbehinweise oder aufdringlichen Benachrichtigungen | P1 | 4b | Theme (Cockpit) | ADR-020 | Keine Werbung; jeder Hinweis einzeln ausblendbar (vereinswerk_dismissed_hints) | T-E2E-COCKPIT, T-MAN-UX-REVIEW | geplant | offen | – |

### A09 – Design- und Layoutbibliothek

Quelle: Projektauftrag Abschnitt 9 · 38 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A09.01 | Visuelle Bibliothek mit vorgefertigten Seitenlayouts und Inhaltsabschnitten | P1 | 4b, 5 | Theme (Vorlagenbibliothek) | E03.01 | Bibliothek zeigt alle Seitenvorlagen und Abschnitte mit Vorschau | T-E2E-LIBRARY | geplant | offen | – |
| A09.02 | Vorschaugrafik zeigt, wie ein Layout aussieht | P1 | 4b, 5 | Theme (Vorlagenbibliothek) | E03.01 | Jede Vorlage mit Live-Vorschau im aktiven Design und statischer Vorschaugrafik | T-E2E-LIBRARY, T-VIS-PATTERNS | geplant | offen | – |
| A09.03 | Seitenvorlage: Startseite | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Startseite“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.04 | Seitenvorlage: Über uns | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Über uns“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.05 | Seitenvorlage: Vereinsgeschichte | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Vereinsgeschichte“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.06 | Seitenvorlage: Unsere Ziele | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Unsere Ziele“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.07 | Seitenvorlage: Vorstand | P1 | 5 | Theme (Patterns: Ganze Seiten) | A21.01 | Vorlage „Vorstand“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.08 | Seitenvorlage: Team | P1 | 5 | Theme (Patterns: Ganze Seiten) | A21.01 | Vorlage „Team“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.09 | Seitenvorlage: Förderprojekte | P1 | 5, 6 | Theme (Patterns: Ganze Seiten) | A18.01 | Vorlage „Förderprojekte“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.10 | Seitenvorlage: Projekt-Detailseite | P1 | 5, 6 | Theme (Templates single-vw_project) | A18.01 | Vorlage „Projekt-Detailseite“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.11 | Seitenvorlage: Aktuelles | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Aktuelles“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.12 | Seitenvorlage: Blog | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Blog“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.13 | Seitenvorlage: Veranstaltungskalender | P1 | 5, 6 | Theme (Patterns: Ganze Seiten) | A20.01 | Vorlage „Veranstaltungskalender“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.14 | Seitenvorlage: Veranstaltungsdetailseite | P1 | 5, 6 | Theme (Templates single-vw_event) | A20.01 | Vorlage „Veranstaltungsdetailseite“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.15 | Seitenvorlage: Mitglied werden | P1 | 5 | Theme (Patterns: Ganze Seiten) | A24.01 | Vorlage „Mitglied werden“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.16 | Seitenvorlage: Spenden | P1 | 5 | Theme (Patterns: Ganze Seiten) | A23.01 | Vorlage „Spenden“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.17 | Seitenvorlage: Freunde und Förderer | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Freunde und Förderer“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.18 | Seitenvorlage: Partner und Sponsoren | P1 | 5 | Theme (Patterns: Ganze Seiten) | A22.01 | Vorlage „Partner und Sponsoren“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.19 | Seitenvorlage: Kontakt | P1 | 5 | Theme (Patterns: Ganze Seiten) | A25.01 | Vorlage „Kontakt“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.20 | Seitenvorlage: Bildergalerie | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Bildergalerie“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.21 | Seitenvorlage: FAQ | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „FAQ“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.22 | Seitenvorlage: Downloads | P1 | 5 | Theme (Patterns: Ganze Seiten) | A26.05 | Vorlage „Downloads“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.23 | Seitenvorlage: Tätigkeitsberichte | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Tätigkeitsberichte“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.24 | Seitenvorlage: Impressum | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Impressum“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS, T-MAN-LEGAL-PLACEHOLDER | geplant | offen | Nur gekennzeichneter Platzhalter, keine Rechtsberatung |
| A09.25 | Seitenvorlage: Datenschutz | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Datenschutz“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS, T-MAN-LEGAL-PLACEHOLDER | geplant | offen | Nur gekennzeichneter Platzhalter, keine Rechtsberatung |
| A09.26 | Seitenvorlage: Seite für Leichte Sprache | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Seite für Leichte Sprache“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.27 | Seitenvorlage: Individuelle Landingpage | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Vorlage „Individuelle Landingpage“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.28 | Seitenvorlage: Suchergebnisse | P1 | 5 | Theme (Templates search) | E03.01 | Vorlage „Suchergebnisse“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.29 | Seitenvorlage: 404-Fehlerseite | P1 | 5 | Theme (Templates 404) | E03.01 | Vorlage „404-Fehlerseite“ in der Bibliothek, in 4 Designs visuell abgenommen, axe ohne Verstöße | T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.30 | Rechtstextvorlagen nur als gekennzeichnete Platzhalter, ohne Versprechen automatischer Rechtssicherheit | P1 | 5 | Theme (Patterns: Ganze Seiten) | E03.01 | Platzhalter deutlich markiert; Hinweis „keine Rechtsberatung“ | T-MAN-LEGAL-PLACEHOLDER | geplant | offen | – |
| A09.31 | Mindestens sechs unterschiedliche Startseitenstrukturen | P1 | 5 | Theme (Patterns: Startseiten) | E03.01 | 6 Startseiten-Patterns mit unterschiedlicher Struktur vorhanden | T-VIS-STARTPAGES | geplant | offen | – |
| A09.32 | Startseitenlayout: 1 Klassische Vereinsstartseite | P1 | 5 | Theme (Patterns: Startseiten) | E03.01 | Startseite „1 Klassische Vereinsstartseite“ als ganze Seite einfügbar, in 4 Designs abgenommen | T-VIS-STARTPAGES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.33 | Startseitenlayout: 2 Emotionale Startseite mit großem Hero-Bild | P1 | 5 | Theme (Patterns: Startseiten) | E03.01 | Startseite „2 Emotionale Startseite mit großem Hero-Bild“ als ganze Seite einfügbar, in 4 Designs abgenommen | T-VIS-STARTPAGES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.34 | Startseitenlayout: 3 Projektorientierte Startseite | P1 | 5 | Theme (Patterns: Startseiten) | A18.01 | Startseite „3 Projektorientierte Startseite“ als ganze Seite einfügbar, in 4 Designs abgenommen | T-VIS-STARTPAGES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.35 | Startseitenlayout: 4 Spendenorientierte Startseite | P1 | 5 | Theme (Patterns: Startseiten) | A23.01 | Startseite „4 Spendenorientierte Startseite“ als ganze Seite einfügbar, in 4 Designs abgenommen | T-VIS-STARTPAGES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.36 | Startseitenlayout: 5 Informationsorientierte Startseite | P1 | 5 | Theme (Patterns: Startseiten) | E03.01 | Startseite „5 Informationsorientierte Startseite“ als ganze Seite einfügbar, in 4 Designs abgenommen | T-VIS-STARTPAGES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.37 | Startseitenlayout: 6 Veranstaltungs- und Community-orientierte Startseite | P1 | 5 | Theme (Patterns: Startseiten) | A20.01 | Startseite „6 Veranstaltungs- und Community-orientierte Startseite“ als ganze Seite einfügbar, in 4 Designs abgenommen | T-VIS-STARTPAGES, T-A11Y-PATTERNS | geplant | offen | – |
| A09.38 | Alle Startseitenlayouts funktionieren mit allen vier Design-Presets | P1 | 5 | Theme (Patterns: Startseiten) | E03.01 | 6 × 4 Kombinationen ohne Layoutbruch (visuelle Regression) | T-VIS-STARTPAGES | geplant | offen | – |

### A10 – Modularer Seitenbaukasten

Quelle: Projektauftrag Abschnitt 10 · 56 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A10.01 | Seiten durch Einfügen, Verschieben, Duplizieren und Anpassen vorgefertigter Abschnitte gestalten | P1 | 4b, 5 | Theme (Seitenaufbau-Panel, Patterns) | E01.01 | Alle vier Aktionen im Seitenaufbau und im Editor verfügbar | T-E2E-PAGE-STRUCTURE, T-USER-13 | geplant | offen | – |
| A10.02 | Nativer Gutenberg-Editor mit ergänzender, besonders verständlicher Benutzerführung | P1 | 4b, 5 | Theme (Seitenaufbau-Panel) | ADR-016 | Seitenaufbau arbeitet auf dem Block-Editor-Store, kein eigener Editor | T-E2E-PAGE-STRUCTURE, T-MAN-UX-REVIEW | geplant | offen | – |
| A10.03 | Kein vollständiger proprietärer Pagebuilder, wenn native Technologien ausreichen | P1 | 5 | Prozess | ADR-016 | Kein zweites Datenmodell; Inhalte bleiben gültiges Block-Markup | T-MAN-CODE-REVIEW | geplant | offen | – |
| A10.04 | Inhaltsabschnitt: Hero-Bereich | P1 | 5 | Theme (Patterns) | A11.01 | Abschnitt „Hero-Bereich“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.05 | Inhaltsabschnitt: Hero mit Slideshow | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/slider) | E03.01 | Abschnitt „Hero mit Slideshow“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.06 | Inhaltsabschnitt: Überschrift mit Einleitung | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Überschrift mit Einleitung“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.07 | Inhaltsabschnitt: Vollflächiges Bild | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Vollflächiges Bild“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.08 | Inhaltsabschnitt: Bild mit Text | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Bild mit Text“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.09 | Inhaltsabschnitt: Text mit Bild | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Text mit Bild“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.10 | Inhaltsabschnitt: Zweispaltiger Text | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Zweispaltiger Text“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.11 | Inhaltsabschnitt: Mehrspaltiger Text | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Mehrspaltiger Text“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.12 | Inhaltsabschnitt: Informationsboxen | P1 | 5 | Theme (Patterns) | A13.01 | Abschnitt „Informationsboxen“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.13 | Inhaltsabschnitt: Kartenübersichten | P1 | 5 | Theme (Patterns) | A13.01 | Abschnitt „Kartenübersichten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.14 | Inhaltsabschnitt: Icon-Boxen | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Icon-Boxen“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.15 | Inhaltsabschnitt: Bildergalerien | P1 | 5 | Theme (Patterns) | A14.01 | Abschnitt „Bildergalerien“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.16 | Inhaltsabschnitt: Bilderkarussells | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/slider) | E03.01 | Abschnitt „Bilderkarussells“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.17 | Inhaltsabschnitt: Projektübersichten | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Projekte) | E03.01 | Abschnitt „Projektübersichten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.18 | Inhaltsabschnitt: Beitragsübersichten | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Beitragsübersichten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.19 | Inhaltsabschnitt: Veranstaltungsübersichten | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/event-list) | E03.01 | Abschnitt „Veranstaltungsübersichten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.20 | Inhaltsabschnitt: Teamübersichten | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Personen) | E03.01 | Abschnitt „Teamübersichten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.21 | Inhaltsabschnitt: Vorstandsübersichten | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Personen) | E03.01 | Abschnitt „Vorstandsübersichten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.22 | Inhaltsabschnitt: Sponsorenübersichten | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Partner) | E03.01 | Abschnitt „Sponsorenübersichten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.23 | Inhaltsabschnitt: Logo-Karussells | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/slider, Modul Partner) | E03.01 | Abschnitt „Logo-Karussells“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.24 | Inhaltsabschnitt: Zitate | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Zitate“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.25 | Inhaltsabschnitt: Erfahrungsberichte | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Erfahrungsberichte“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.26 | Inhaltsabschnitt: Kennzahlen | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/counter) | E03.01 | Abschnitt „Kennzahlen“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.27 | Inhaltsabschnitt: Zeitleisten | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Zeitleisten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.28 | Inhaltsabschnitt: Fortschrittsanzeigen | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/progress) | E03.01 | Abschnitt „Fortschrittsanzeigen“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS, T-UNIT-PROGRESS | geplant | offen | – |
| A10.29 | Inhaltsabschnitt: Spendenaufrufe | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/donation) | E03.01 | Abschnitt „Spendenaufrufe“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.30 | Inhaltsabschnitt: Mitgliedschaftsaufrufe | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/membership-tiers) | E03.01 | Abschnitt „Mitgliedschaftsaufrufe“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.31 | Inhaltsabschnitt: Downloadbereiche | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/downloads) | E03.01 | Abschnitt „Downloadbereiche“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.32 | Inhaltsabschnitt: Akkordeons | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Akkordeons“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS, T-A11Y-ACCORDION-TABS | geplant | offen | – |
| A10.33 | Inhaltsabschnitt: Registerkarten | P1 | 5 | Theme (Patterns, Core-Tabs-Block seit 7.1) | E03.01 | Abschnitt „Registerkarten“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS, T-A11Y-ACCORDION-TABS | geplant | offen | Eigener Block nur, falls kein Core-Block existiert (Spike Phase 2) |
| A10.34 | Inhaltsabschnitt: FAQ-Bereiche | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „FAQ-Bereiche“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS, T-A11Y-ACCORDION-TABS | geplant | offen | – |
| A10.35 | Inhaltsabschnitt: Kontaktinformationen | P1 | 5 | Theme (Patterns, Organisationskern) | E03.01 | Abschnitt „Kontaktinformationen“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.36 | Inhaltsabschnitt: Kontaktformulare | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/form) | E03.01 | Abschnitt „Kontaktformulare“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.37 | Inhaltsabschnitt: Videoabschnitte | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/privacy-embed) | E03.01 | Abschnitt „Videoabschnitte“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS, T-E2E-PRIVACY-EMBED | geplant | offen | – |
| A10.38 | Inhaltsabschnitt: Kartenlinks | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/map-link) | E03.01 | Abschnitt „Kartenlinks“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.39 | Inhaltsabschnitt: Trennbereiche | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Trennbereiche“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.40 | Inhaltsabschnitt: Individuelle Schaltflächen | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Individuelle Schaltflächen“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.41 | Inhaltsabschnitt: Call-to-Action-Bereiche | P1 | 5 | Theme (Patterns) | E03.01 | Abschnitt „Call-to-Action-Bereiche“ als Pattern in der Bibliothek, in 4 Designs abgenommen, axe ohne Verstöße | T-VIS-PATTERNS, T-A11Y-PATTERNS | geplant | offen | – |
| A10.42 | Abschnittsfunktion: Verschieben | P1 | 5 | Theme (Seitenaufbau-Panel) | E03.01 | „Verschieben“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| A10.43 | Abschnittsfunktion: Duplizieren | P1 | 5 | Theme (Seitenaufbau-Panel) | E03.01 | „Duplizieren“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| A10.44 | Abschnittsfunktion: Löschen | P1 | 5 | Theme (Seitenaufbau-Panel) | E03.01 | „Löschen“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| A10.45 | Abschnittsfunktion: Als wiederverwendbare Vorlage speichern | P1 | 5 | Theme (Seitenaufbau-Panel, Vorlagenbibliothek) | E03.01 | „Als wiederverwendbare Vorlage speichern“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-PAGE-STRUCTURE | geplant | offen | Nativer Pattern-Mechanismus (wp_block) |
| A10.46 | Abschnittsfunktion: Darstellung auf Desktop, Tablet und Smartphone konfigurieren | P1 | 5 | Plugin (Block-Erweiterung responsive Werte) | E03.01 | „Darstellung auf Desktop, Tablet und Smartphone konfigurieren“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS | geplant | offen | Nur falls Core das nicht leistet (Spike Phase 2) |
| A10.47 | Abschnittsfunktion: Hintergrundfarbe auswählen | P1 | 5 | Theme+Plugin (Block-Supports, Block-Erweiterungen) | E03.01 | „Hintergrundfarbe auswählen“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS | geplant | offen | – |
| A10.48 | Abschnittsfunktion: Hintergrundbild auswählen | P1 | 5 | Theme+Plugin (Block-Supports, Block-Erweiterungen) | E03.01 | „Hintergrundbild auswählen“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS | geplant | offen | – |
| A10.49 | Abschnittsfunktion: Innen- und Außenabstände konfigurieren | P1 | 5 | Theme+Plugin (Block-Supports, Block-Erweiterungen) | E03.01 | „Innen- und Außenabstände konfigurieren“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS | geplant | offen | – |
| A10.50 | Abschnittsfunktion: Inhaltsbreite auswählen | P1 | 5 | Theme+Plugin (Block-Supports, Block-Erweiterungen) | E03.01 | „Inhaltsbreite auswählen“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS | geplant | offen | – |
| A10.51 | Abschnittsfunktion: Ausrichtung konfigurieren | P1 | 5 | Theme+Plugin (Block-Supports, Block-Erweiterungen) | E03.01 | „Ausrichtung konfigurieren“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS | geplant | offen | – |
| A10.52 | Abschnittsfunktion: Rahmen und Ecken konfigurieren | P1 | 5 | Theme+Plugin (Block-Supports, Block-Erweiterungen) | E03.01 | „Rahmen und Ecken konfigurieren“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS | geplant | offen | – |
| A10.53 | Abschnittsfunktion: Sichtbarkeit pro Gerätetyp festlegen | P1 | 5 | Plugin (Block-Erweiterung Geräte-Sichtbarkeit) | E03.01 | „Sichtbarkeit pro Gerätetyp festlegen“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS, T-UNIT-VISIBILITY | geplant | offen | Core-Blocksichtbarkeit bevorzugt (Verifikation 1b, Spike Phase 2) |
| A10.54 | Abschnittsfunktion: Optionale Animation konfigurieren | P1 | 5 | Plugin (Block-Erweiterung Animation) | A27.09 | „Optionale Animation konfigurieren“ für jeden geeigneten Abschnitt verfügbar (nativ oder Block-Erweiterung), im Einsteigermodus vereinfacht | T-E2E-SECTION-SUPPORTS, T-E2E-ANIMATION | geplant | offen | – |
| A10.55 | Im Einsteigermodus nur die wichtigsten Optionen | P1 | 5 | Theme (Einsteigermodus) | ADR-013 | Erweiterte Abschnittsoptionen nur im Expertenmodus sichtbar | T-E2E-BEGINNER-EDITOR | geplant | offen | – |
| A10.56 | Sinnvolle Standardwerte für ein unmittelbar professionelles Erscheinungsbild | P1 | 5 | Theme (Patterns) | E03.01 | Unveränderte Patterns bestehen die Designbewertung ohne Nacharbeit | T-VIS-PATTERNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |

### A11 – Hero- und Kopfbereiche

Quelle: Projektauftrag Abschnitt 11 · 27 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A11.01 | Umfangreiche Auswahl an Hero-Layouts (mindestens 10) | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | 10 Hero-Patterns in der Kategorie „Kopfbereiche“ | T-VIS-HERO | geplant | offen | – |
| A11.02 | Hero-Layout: Großes vollflächiges Kopfbild | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | Hero-Pattern „Großes vollflächiges Kopfbild“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS, T-PERF-HERO-IMAGE | geplant | offen | – |
| A11.03 | Hero-Layout: Bild mit darüberliegendem Text | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | Hero-Pattern „Bild mit darüberliegendem Text“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS, T-A11Y-CONTRAST | geplant | offen | – |
| A11.04 | Hero-Layout: Bild links, Text rechts | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | Hero-Pattern „Bild links, Text rechts“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS | geplant | offen | – |
| A11.05 | Hero-Layout: Text links, Bild rechts | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | Hero-Pattern „Text links, Bild rechts“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS | geplant | offen | – |
| A11.06 | Hero-Layout: Hero ohne Bild | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | Hero-Pattern „Hero ohne Bild“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS | geplant | offen | – |
| A11.07 | Hero-Layout: Hero mit Slideshow | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/slider) | A12.01 | Hero-Pattern „Hero mit Slideshow“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS | geplant | offen | – |
| A11.08 | Hero-Layout: Hero mit mehreren Informationskarten | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | Hero-Pattern „Hero mit mehreren Informationskarten“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS | geplant | offen | – |
| A11.09 | Hero-Layout: Hero mit Spendenaufruf | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/donation) | – | Hero-Pattern „Hero mit Spendenaufruf“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS | geplant | offen | – |
| A11.10 | Hero-Layout: Hero mit Veranstaltungshinweis | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/event-list) | A20.01 | Hero-Pattern „Hero mit Veranstaltungshinweis“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HERO, T-A11Y-PATTERNS | geplant | offen | – |
| A11.11 | Hero-Layout: Hero mit Video, datenschutzfreundlich und optional | P1 | 5 | Theme+Plugin (Cover-Block, vereinswerk/privacy-embed) | – | Lokales Video im Cover-Block oder externes Video nur per Zwei-Klick-Platzhalter | T-VIS-HERO, T-A11Y-PATTERNS, T-E2E-PRIVACY-EMBED | geplant | offen | – |
| A11.12 | Hero-Eigenschaft: Höhe | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Höhe“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.13 | Hero-Eigenschaft: Mindesthöhe | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Mindesthöhe“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.14 | Hero-Eigenschaft: Bildposition | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Bildposition“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.15 | Hero-Eigenschaft: Bildausschnitt | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Bildausschnitt“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.16 | Hero-Eigenschaft: Individueller Bildfokus | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | E06.06 | Fokuspunkt getrennt für Desktop und Smartphone einstellbar (object-position je Breakpoint) | T-E2E-HERO | geplant | offen | – |
| A11.17 | Hero-Eigenschaft: Textposition | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Textposition“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.18 | Hero-Eigenschaft: Textbreite | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Textbreite“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.19 | Hero-Eigenschaft: Horizontale und vertikale Ausrichtung | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Horizontale und vertikale Ausrichtung“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.20 | Hero-Eigenschaft: Farbüberlagerung | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Farbüberlagerung“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.21 | Hero-Eigenschaft: Transparenz | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Transparenz“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.22 | Hero-Eigenschaft: Überschrift | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Überschrift“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.23 | Hero-Eigenschaft: Unterüberschrift | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Unterüberschrift“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.24 | Hero-Eigenschaft: Einleitungstext | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Einleitungstext“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.25 | Hero-Eigenschaft: Bis zu drei Schaltflächen | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | – | „Bis zu drei Schaltflächen“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO | geplant | offen | – |
| A11.26 | Hero-Eigenschaft: Individuelle Darstellung für Smartphone und Tablet | P1 | 5 | Theme+Plugin (Cover-Block, Block-Erweiterungen) | A10.46 | „Individuelle Darstellung für Smartphone und Tablet“ im Hero einstellbar, Wirkung im Frontend per E2E belegt | T-E2E-HERO, T-VIS-HERO | geplant | offen | – |
| A11.27 | Unterschiedliche Hero-Bereiche für unterschiedliche Seiten | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | Jede Seite kann ein eigenes Hero-Pattern mit eigenen Werten haben | T-E2E-HERO | geplant | offen | – |

### A12 – Professionelles Slideshow- und Karussellsystem

Quelle: Projektauftrag Abschnitt 12 · 44 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A12.01 | Wiederverwendbares, performantes und barrierearmes Slideshow-System | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Ein Slider-Block für alle Typen; axe ohne Verstöße; Assets nur bei Verwendung | T-E2E-SLIDER-CREATE, T-A11Y-SLIDER, T-PERF-CONDITIONAL-ASSETS | geplant | offen | – |
| A12.02 | Unterstützung unterschiedlicher Inhaltstypen, nicht nur Bilder | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Slides aus Bildern, freien Inhalten und Abfragen (Projekte, Beiträge, Termine, Personen, Partner) | T-E2E-SLIDER-QUERY | geplant | offen | – |
| A12.03 | Slideshow-Typ: Einfache Bild-Slideshow | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Typ „Einfache Bild-Slideshow“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-CREATE, T-VIS-SLIDER | geplant | offen | – |
| A12.04 | Slideshow-Typ: Hero-Slideshow | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, A11.01 | Typ „Hero-Slideshow“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.05 | Slideshow-Typ: Bild-Text-Slideshow | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Typ „Bild-Text-Slideshow“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.06 | Slideshow-Typ: Kartenkarussell | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Typ „Kartenkarussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.07 | Slideshow-Typ: Informationsboxen-Karussell | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Typ „Informationsboxen-Karussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.08 | Slideshow-Typ: Projektkarussell | P1 | 5, 6 | Plugin (vereinswerk/slider) | A12.01, A18.01 | Typ „Projektkarussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.09 | Slideshow-Typ: Beitragskarussell | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Typ „Beitragskarussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.10 | Slideshow-Typ: Veranstaltungskarussell | P1 | 5, 6 | Plugin (vereinswerk/slider) | A12.01, A20.01 | Typ „Veranstaltungskarussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.11 | Slideshow-Typ: Teamkarussell | P1 | 5, 6 | Plugin (vereinswerk/slider) | A12.01, A21.01 | Typ „Teamkarussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.12 | Slideshow-Typ: Sponsoren- und Logo-Karussell | P1 | 5, 6 | Plugin (vereinswerk/slider) | A12.01, A22.01 | Typ „Sponsoren- und Logo-Karussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER, T-VIS-LOGOS | geplant | offen | – |
| A12.13 | Slideshow-Typ: Zitatkarussell | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Typ „Zitatkarussell“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.14 | Slideshow-Typ: Erfahrungsberichte | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Typ „Erfahrungsberichte“ als Variante/Pattern des Slider-Blocks vorhanden und in 4 Designs abgenommen | T-E2E-SLIDER-QUERY, T-VIS-SLIDER | geplant | offen | – |
| A12.15 | Einstellung: Bilder per WordPress-Mediathek auswählen | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Bilder per WordPress-Mediathek auswählen“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CREATE | geplant | offen | – |
| A12.16 | Einstellung: Mehrfachauswahl | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Mehrfachauswahl“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CREATE | geplant | offen | – |
| A12.17 | Einstellung: Reihenfolge per Drag-and-drop | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Reihenfolge per Drag-and-drop“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CREATE, T-A11Y-KEYBOARD | geplant | offen | Zusätzlich per Buttons/Tastatur (E06) |
| A12.18 | Einstellung: Individuelle Überschriften | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Individuelle Überschriften“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.19 | Einstellung: Individuelle Texte | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Individuelle Texte“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.20 | Einstellung: Individuelle Schaltflächen | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Individuelle Schaltflächen“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.21 | Einstellung: Individuelle Links | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Individuelle Links“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.22 | Einstellung: Automatische Wiedergabe | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Automatische Wiedergabe“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG, T-UNIT-SLIDER-ATTR | geplant | offen | – |
| A12.23 | Einstellung: Wiedergabegeschwindigkeit | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Wiedergabegeschwindigkeit“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.24 | Einstellung: Übergangsdauer | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Übergangsdauer“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.25 | Einstellung: Einblend- oder Schiebeeffekt | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Einblend- oder Schiebeeffekt“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG, T-A11Y-REDUCED-MOTION | geplant | offen | – |
| A12.26 | Einstellung: Endlosschleife | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Endlosschleife“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.27 | Einstellung: Vor- und Zurück-Schaltflächen | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Vor- und Zurück-Schaltflächen“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG, T-A11Y-SLIDER | geplant | offen | – |
| A12.28 | Einstellung: Positionsindikatoren | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Positionsindikatoren“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG, T-A11Y-SLIDER | geplant | offen | – |
| A12.29 | Einstellung: Pause-Funktion | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Pause-Funktion“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG, T-A11Y-SLIDER | geplant | offen | – |
| A12.30 | Einstellung: Wischgesten | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Wischgesten“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG, T-MAN-MOBILE-DEVICES | geplant | offen | Automatisiert nur emuliert; echte Geräte durch Menschen |
| A12.31 | Einstellung: Tastatursteuerung | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Tastatursteuerung“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-KEYBOARD, T-A11Y-KEYBOARD | geplant | offen | – |
| A12.32 | Einstellung: Anzahl sichtbarer Elemente | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Anzahl sichtbarer Elemente“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.33 | Einstellung: Abstände zwischen Elementen | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Abstände zwischen Elementen“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.34 | Einstellung: Bildseitenverhältnis | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Bildseitenverhältnis“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.35 | Einstellung: Höhe | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Höhe“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| A12.36 | Einstellung: Darstellung auf verschiedenen Endgeräten | P1 | 5 | Plugin (vereinswerk/slider) | A12.01, E04.01 | Einstellung „Darstellung auf verschiedenen Endgeräten“ im Slider-Block vorhanden, mit Standardwert, Wirkung im Frontend belegt, globaler Standard überschreibbar | T-E2E-SLIDER-CONFIG, T-VIS-SLIDER | geplant | offen | – |
| A12.37 | Automatische Wiedergabe standardmäßig deaktiviert | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Standardwert autoplay = false (Unit-Test), auch bei geerbten globalen Standards | T-UNIT-SLIDER-ATTR | geplant | offen | – |
| A12.38 | WCAG-Anforderungen berücksichtigt | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Muster nach ARIA APG; axe ohne Verstöße; Screenreader-Stichprobe protokolliert | T-A11Y-SLIDER, T-MAN-SCREENREADER | geplant | offen | – |
| A12.39 | Sichtbare Fokusmarkierungen | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Fokus ≥ 2 px, Kontrast ≥ 3 : 1 auf allen Bedienelementen | T-A11Y-FOCUS | geplant | offen | – |
| A12.40 | Reduzierte Bewegung berücksichtigt | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Bei prefers-reduced-motion kein Autoplay und keine Übergangsanimation | T-A11Y-REDUCED-MOTION | geplant | offen | – |
| A12.41 | Klar erkennbare Pause-Funktion | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Pause-Button sichtbar, sobald Autoplay aktiv; keine Auto-Rotation bei Fokus/Hover | T-A11Y-SLIDER | geplant | offen | – |
| A12.42 | Inhalte ohne JavaScript sinnvoll zugänglich | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Ohne JS horizontale Scroll-Snap-Liste, alle Slides erreichbar | T-E2E-SLIDER-NOJS | geplant | offen | – |
| A12.43 | Keine unnötig großen Bibliotheken | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Keine Slider-Drittbibliothek; Interactivity API (ADR-008) | T-PERF-BUDGET-ASSETS | geplant | offen | – |
| A12.44 | Ressourcen nur auf Seiten laden, auf denen der Slider verwendet wird | P1 | 5 | Plugin (vereinswerk/slider) | ADR-008 | Seiten ohne Slider laden kein Slider-CSS/JS | T-PERF-CONDITIONAL-ASSETS | geplant | offen | – |

### A13 – Boxen- und Kartensystem

Quelle: Projektauftrag Abschnitt 13 · 46 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A13.01 | Besonders flexibles System für visuell ansprechende Boxen und Karten | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | 18 Boxentypen × Darstellungsvarianten in Bibliothek und Editor nutzbar | T-E2E-BOX, T-VIS-BOX, T-USER-07 | geplant | offen | – |
| A13.02 | Boxentyp: Einfache Textbox | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Einfache Textbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.03 | Boxentyp: Infobox | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Infobox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX, T-USER-07 | geplant | offen | – |
| A13.04 | Boxentyp: Hinweisbox | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Hinweisbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.05 | Boxentyp: Warnhinweis | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Warnhinweis“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX, T-A11Y-CONTRAST | geplant | offen | – |
| A13.06 | Boxentyp: Erfolgs- oder Bestätigungsbox | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Erfolgs- oder Bestätigungsbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.07 | Boxentyp: Bildbox | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Bildbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.08 | Boxentyp: Icon-Box | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Icon-Box“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | Icons lokal (Icon-API ab WP 7.1, Verifikation 1b) |
| A13.09 | Boxentyp: Bild-Text-Box | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Bild-Text-Box“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.10 | Boxentyp: Projektbox | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Projekte) | – | Boxentyp „Projektbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.11 | Boxentyp: Veranstaltungsbox | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Veranstaltungen) | – | Boxentyp „Veranstaltungsbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.12 | Boxentyp: Personenbox | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Personen) | – | Boxentyp „Personenbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX, T-SEC-PERSON-DATA | geplant | offen | – |
| A13.13 | Boxentyp: Kontaktbox | P1 | 5 | Theme (Patterns, Organisationskern) | – | Boxentyp „Kontaktbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.14 | Boxentyp: Spendenbox | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/donation) | – | Boxentyp „Spendenbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.15 | Boxentyp: Downloadbox | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/downloads) | – | Boxentyp „Downloadbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.16 | Boxentyp: Zitatbox | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Zitatbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.17 | Boxentyp: Statistikbox | P1 | 5 | Theme+Plugin (Patterns, vereinswerk/counter) | – | Boxentyp „Statistikbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.18 | Boxentyp: Partnerbox | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Partner) | – | Boxentyp „Partnerbox“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.19 | Boxentyp: Individuelle Call-to-Action-Box | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Boxentyp „Individuelle Call-to-Action-Box“ als Pattern/Section Style verfügbar und in 4 Designs abgenommen | T-E2E-BOX, T-VIS-BOX | geplant | offen | – |
| A13.20 | Darstellungsvariante: Ohne Rahmen | P1 | 5 | Theme (Block-Styles) | – | Variante „Ohne Rahmen“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.21 | Darstellungsvariante: Mit Rahmen | P1 | 5 | Theme (Block-Styles) | – | Variante „Mit Rahmen“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.22 | Darstellungsvariante: Mit Hintergrundfarbe | P1 | 5 | Theme (Block-Styles) | – | Variante „Mit Hintergrundfarbe“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.23 | Darstellungsvariante: Mit dezentem Schatten | P1 | 5 | Theme (Block-Styles) | – | Variante „Mit dezentem Schatten“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.24 | Darstellungsvariante: Mit abgerundeten Ecken | P1 | 5 | Theme (Block-Styles) | – | Variante „Mit abgerundeten Ecken“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.25 | Darstellungsvariante: Mit kantigem Design | P1 | 5 | Theme (Block-Styles) | – | Variante „Mit kantigem Design“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.26 | Darstellungsvariante: Bild oberhalb des Textes | P1 | 5 | Theme (Block-Styles) | – | Variante „Bild oberhalb des Textes“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.27 | Darstellungsvariante: Bild neben dem Text | P1 | 5 | Theme (Block-Styles) | – | Variante „Bild neben dem Text“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.28 | Darstellungsvariante: Text auf dem Bild | P1 | 5 | Theme (Block-Styles) | – | Variante „Text auf dem Bild“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX, T-A11Y-CONTRAST | geplant | offen | – |
| A13.29 | Darstellungsvariante: Icon oberhalb des Textes | P1 | 5 | Theme (Block-Styles) | – | Variante „Icon oberhalb des Textes“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.30 | Darstellungsvariante: Icon neben dem Text | P1 | 5 | Theme (Block-Styles) | – | Variante „Icon neben dem Text“ als Block-Style umschaltbar und mit allen Boxentypen kombinierbar | T-VIS-BOX | geplant | offen | – |
| A13.31 | Konfiguration: Anzahl der Spalten | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Anzahl der Spalten“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.32 | Konfiguration: Responsive Spaltenanzahl | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Responsive Spaltenanzahl“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX, T-VIS-RESPONSIVE | geplant | offen | – |
| A13.33 | Konfiguration: Gleiche oder individuelle Boxenhöhe | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Gleiche oder individuelle Boxenhöhe“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX, T-VIS-CARDS-EXTREME | geplant | offen | – |
| A13.34 | Konfiguration: Innenabstände | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Innenabstände“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.35 | Konfiguration: Außenabstände | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Außenabstände“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.36 | Konfiguration: Ausrichtung | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Ausrichtung“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.37 | Konfiguration: Hintergrund | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Hintergrund“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.38 | Konfiguration: Rahmenfarbe | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Rahmenfarbe“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.39 | Konfiguration: Rahmenstärke | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Rahmenstärke“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.40 | Konfiguration: Eckenradius | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Eckenradius“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.41 | Konfiguration: Schatten | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Schatten“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.42 | Konfiguration: Bildseitenverhältnis | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Bildseitenverhältnis“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.43 | Konfiguration: Schaltflächen | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Schaltflächen“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.44 | Konfiguration: Verlinkung | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Verlinkung“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX | geplant | offen | – |
| A13.45 | Konfiguration: Optionale Hover-Effekte | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E04.01 | „Optionale Hover-Effekte“ für Boxen/Kartenraster einstellbar; erbt den globalen Standard, Überschreibung markiert | T-E2E-BOX, T-A11Y-REDUCED-MOTION | geplant | offen | – |
| A13.46 | Unterschiedlich lange Inhalte führen nicht zu unprofessionell wirkenden Kartenübersichten | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | E06.10 | Subgrid-Ausrichtung; Titel, Pflichtangaben und Buttons nie abgeschnitten; Anreißer serverseitig auf Wortgrenze gekürzt | T-VIS-CARDS-EXTREME, T-UNIT-CARD-EXCERPT | geplant | offen | – |

### A14 – Bilder, Galerien und Medien

Quelle: Projektauftrag Abschnitt 14 · 32 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A14.01 | Bilddarstellung entspricht einem Premium-Theme | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | Bewertungskriterium „Bilder“ (Q6) in allen Designs erfüllt | T-VIS-GALLERY, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A14.02 | Galerievariante: Klassische Rastergalerie | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | Variante „Klassische Rastergalerie“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | – |
| A14.03 | Galerievariante: Masonry-Galerie | P2 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | Variante „Masonry-Galerie“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung |
| A14.04 | Galerievariante: Einheitliches Kachelraster | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | Variante „Einheitliches Kachelraster“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | – |
| A14.05 | Galerievariante: Collage | P2 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | Variante „Collage“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung |
| A14.06 | Galerievariante: Horizontale Bildergalerie | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | Variante „Horizontale Bildergalerie“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | – |
| A14.07 | Galerievariante: Slideshow | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Variante „Slideshow“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | – |
| A14.08 | Galerievariante: Karussell | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | Variante „Karussell“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | – |
| A14.09 | Galerievariante: Einzelbild mit Beschreibung | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | Variante „Einzelbild mit Beschreibung“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY, T-VIS-GALLERY | geplant | offen | – |
| A14.10 | Galerievariante: Vorher-Nachher-Vergleich | P2 | 5 | Plugin (vereinswerk/before-after) | – | Variante „Vorher-Nachher-Vergleich“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-BEFORE-AFTER, T-A11Y-KEYBOARD, T-VIS-GALLERY | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung |
| A14.11 | Galerievariante: Galerie mit Kategorien | P2 | 5 | Plugin (vereinswerk/gallery-filter) | – | Variante „Galerie mit Kategorien“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY-FILTER, T-VIS-GALLERY | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung |
| A14.12 | Galerievariante: Galerie mit Filterfunktion | P2 | 5 | Plugin (vereinswerk/gallery-filter) | – | Variante „Galerie mit Filterfunktion“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-GALLERY-FILTER, T-A11Y-KEYBOARD | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung |
| A14.13 | Galerievariante: Vollbild-Lightbox | P1 | 5 | Theme (Core-Lightbox seit 7.0, Styling) | – | Variante „Vollbild-Lightbox“ verfügbar, responsive und in 4 Designs abgenommen | T-E2E-LIGHTBOX, T-A11Y-LIGHTBOX | geplant | offen | – |
| A14.14 | Medienfunktion: Drag-and-drop-Sortierung | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Drag-and-drop-Sortierung“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-GALLERY | geplant | offen | Zusätzlich ohne Drag-and-drop bedienbar (E06) |
| A14.15 | Medienfunktion: Mehrfachauswahl | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Mehrfachauswahl“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-GALLERY | geplant | offen | – |
| A14.16 | Medienfunktion: Bildtitel | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Bildtitel“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-GALLERY | geplant | offen | – |
| A14.17 | Medienfunktion: Bildunterschriften | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Bildunterschriften“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-GALLERY | geplant | offen | – |
| A14.18 | Medienfunktion: Alternativtexte | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Alternativtexte“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-GALLERY, T-E2E-MEDIA-HINTS | geplant | offen | – |
| A14.19 | Medienfunktion: Fotografen- und Urheberangaben | P1 | 5 | Plugin (Medien-Metadaten Urheber) | – | Urheberfeld in der Mediathek; Ausgabe in Bildunterschrift/Lightbox | T-E2E-GALLERY | geplant | offen | – |
| A14.20 | Medienfunktion: Individuelle Bildfokuspunkte | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | E06.06 | „Individuelle Bildfokuspunkte“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-GALLERY | geplant | offen | – |
| A14.21 | Medienfunktion: Konfigurierbare Bildseitenverhältnisse | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Konfigurierbare Bildseitenverhältnisse“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-GALLERY | geplant | offen | – |
| A14.22 | Medienfunktion: Automatische responsive Bildgrößen | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Automatische responsive Bildgrößen“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-PERF-IMAGES | geplant | offen | – |
| A14.23 | Medienfunktion: Lazy Loading für geeignete Bilder | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Lazy Loading für geeignete Bilder“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-PERF-IMAGES | geplant | offen | – |
| A14.24 | Medienfunktion: Unterstützung von WebP und AVIF entsprechend der Serverumgebung | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Unterstützung von WebP und AVIF entsprechend der Serverumgebung“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-PERF-IMAGES | geplant | offen | AVIF abhängig von Server (Imagick/GD); Verifikation 1b |
| A14.25 | Medienfunktion: Vermeidung unnötig großer Bilddateien | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Vermeidung unnötig großer Bilddateien“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-PERF-IMAGES, T-E2E-MEDIA-HINTS | geplant | offen | – |
| A14.26 | Medienfunktion: Tastaturbedienbare Lightbox | P1 | 5 | Theme (Core-Lightbox seit 7.0, Styling) | – | „Tastaturbedienbare Lightbox“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-A11Y-LIGHTBOX | geplant | offen | – |
| A14.27 | Medienfunktion: Wischgesten auf Smartphones | P1 | 5 | Theme (Core-Lightbox seit 7.0, Styling) | – | „Wischgesten auf Smartphones“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-E2E-LIGHTBOX, T-MAN-MOBILE-DEVICES | geplant | offen | Automatisiert nur emuliert |
| A14.28 | Medienfunktion: Escape-Taste zum Schließen | P1 | 5 | Theme (Core-Lightbox seit 7.0, Styling) | – | „Escape-Taste zum Schließen“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-A11Y-LIGHTBOX | geplant | offen | – |
| A14.29 | Medienfunktion: Korrekte Fokussteuerung | P1 | 5 | Theme (Core-Lightbox seit 7.0, Styling) | – | „Korrekte Fokussteuerung“ in Galerie bzw. Mediathek verfügbar und per Test belegt | T-A11Y-LIGHTBOX | geplant | offen | – |
| A14.30 | Vorhandene WordPress-Mediathek nutzen, kein proprietäres paralleles Mediensystem | P1 | 5 | Prozess | – | Keine eigene Medientabelle; Metadaten als Attachment-Meta | T-MAN-CODE-REVIEW | geplant | offen | – |
| A14.31 | Verständliche Hinweise zu optimaler Bildgröße, Dateigröße und Bildformat | P1 | 4b, 5 | Theme+Plugin (Editor-Plugin „Vereinswerk-Hilfe“) | – | Hinweis an Upload/Bildauswahl mit empfohlenem Format und Größe je Einsatzort | T-E2E-MEDIA-HINTS | geplant | offen | – |
| A14.32 | Fehlende Alternativtexte als redaktioneller Hinweis | P1 | 4b, 5 | Theme (Editor-Plugin „Vereinswerk-Hilfe“, Cockpit) | – | Hinweis im Editor vor Veröffentlichung und Zähler im Cockpit | T-E2E-MEDIA-HINTS, T-E2E-PRE-PUBLISH-CHECKS | geplant | offen | – |

### A15 – Kopfbereich und Navigation

Quelle: Projektauftrag Abschnitt 15 · 32 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A15.01 | Flexibel konfigurierbarer Header | P1 | 3, 4b | Theme (Template Parts header-\*) | – | Header-Variante und -Funktionen unter „Kopfbereich“ wählbar | T-E2E-HEADER, T-VIS-HEADER-FOOTER | geplant | offen | – |
| A15.02 | Header-Layout: Logo links, Navigation rechts | P1 | 3 | Theme (Template Parts header-\*) | – | Template-Part-Variante „Logo links, Navigation rechts“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | header-links |
| A15.03 | Header-Layout: Zentriertes Logo mit Navigation darunter | P1 | 3 | Theme (Template Parts header-\*) | – | Template-Part-Variante „Zentriertes Logo mit Navigation darunter“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | header-zentriert |
| A15.04 | Header-Layout: Logo mittig mit geteilter Navigation | P1 | 3 | Theme (Template Parts header-\*) | – | Template-Part-Variante „Logo mittig mit geteilter Navigation“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | header-geteilt |
| A15.05 | Header-Layout: Zweizeiliger Header | P1 | 3 | Theme (Template Parts header-\*) | – | Template-Part-Variante „Zweizeiliger Header“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | header-zweizeilig |
| A15.06 | Header-Layout: Kompakter Header | P1 | 3 | Theme (Template Parts header-\*) | – | Template-Part-Variante „Kompakter Header“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | header-kompakt |
| A15.07 | Header-Layout: Transparenter Header über dem Hero-Bereich | P1 | 3 | Theme (Template Parts header-\*) | – | Template-Part-Variante „Transparenter Header über dem Hero-Bereich“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER, T-A11Y-CONTRAST | geplant | offen | header-transparent |
| A15.08 | Header-Layout: Klassischer Header entsprechend dem vierten Design | P1 | 3 | Theme (Template Parts header-\*) | A04.62 | Template-Part-Variante „Klassischer Header entsprechend dem vierten Design“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | header-klassisch |
| A15.09 | Header-Funktion: Logo hochladen | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Logo hochladen“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER, T-USER-02 | geplant | offen | – |
| A15.10 | Header-Funktion: Alternatives Logo für dunkle Hintergründe | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Alternatives Logo für dunkle Hintergründe“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.11 | Header-Funktion: Separate Logo-Größe für mobile Geräte | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Separate Logo-Größe für mobile Geräte“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.12 | Header-Funktion: Seitentitel optional anzeigen | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Seitentitel optional anzeigen“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.13 | Header-Funktion: Untertitel optional anzeigen | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Untertitel optional anzeigen“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.14 | Header-Funktion: Sticky Header | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Sticky Header“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER, T-A11Y-FOCUS | geplant | offen | scroll-padding-top gegen Fokusverdeckung |
| A15.15 | Header-Funktion: Optionale obere Informationsleiste | P1 | 3, 4b | Theme (Template Parts top-bar) | – | „Optionale obere Informationsleiste“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.16 | Header-Funktion: Telefonnummer | P1 | 3, 4b | Theme (Template Parts, Organisationskern) | – | „Telefonnummer“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.17 | Header-Funktion: E-Mail-Adresse | P1 | 3, 4b | Theme (Template Parts, Organisationskern) | – | „E-Mail-Adresse“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.18 | Header-Funktion: Social-Media-Verlinkungen | P1 | 3, 4b | Theme (Template Parts, Organisationskern) | – | „Social-Media-Verlinkungen“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | Icons lokal |
| A15.19 | Header-Funktion: Suchfunktion | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Suchfunktion“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.20 | Header-Funktion: Hervorgehobene Schaltfläche, beispielsweise „Spenden“ | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Hervorgehobene Schaltfläche, beispielsweise „Spenden““ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER | geplant | offen | – |
| A15.21 | Header-Funktion: Mehrstufige Navigation | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Mehrstufige Navigation“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-HEADER, T-A11Y-NAV | geplant | offen | – |
| A15.22 | Header-Funktion: Optionale Brotkrumennavigation | P1 | 3, 4b | Theme+Plugin (Core-Breadcrumbs-Block seit 7.0 mit Styling, JSON-LD im SEO-Modul) | – | „Optionale Brotkrumennavigation“ unter „Kopfbereich“ einstellbar und im Frontend wirksam | T-E2E-BREADCRUMBS | geplant | offen | Eigener Block nur, falls kein Core-Block existiert (Spike Phase 2) |
| A15.23 | Mobile Navigation: Modernes Hamburger-Menü | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Modernes Hamburger-Menü“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV | geplant | offen | – |
| A15.24 | Mobile Navigation: Gut erkennbare Schaltflächen | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Gut erkennbare Schaltflächen“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV, T-A11Y-TARGET-SIZE | geplant | offen | – |
| A15.25 | Mobile Navigation: Aufklappbare Untermenüs | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Aufklappbare Untermenüs“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV | geplant | offen | – |
| A15.26 | Mobile Navigation: Optionale seitlich einfahrende Navigation | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Optionale seitlich einfahrende Navigation“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV | geplant | offen | – |
| A15.27 | Mobile Navigation: Optionale vollflächige Navigation | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Optionale vollflächige Navigation“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV | geplant | offen | – |
| A15.28 | Mobile Navigation: Tastaturbedienbarkeit | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Tastaturbedienbarkeit“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV, T-A11Y-KEYBOARD | geplant | offen | – |
| A15.29 | Mobile Navigation: Korrekte Fokussteuerung | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Korrekte Fokussteuerung“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV | geplant | offen | – |
| A15.30 | Mobile Navigation: Schließen durch Escape | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Schließen durch Escape“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV | geplant | offen | – |
| A15.31 | Mobile Navigation: Keine horizontalen Überläufe | P1 | 3, 4b | Theme (Template Parts header-\*) | – | „Keine horizontalen Überläufe“ in allen Designs auf Smartphone/Tablet umgesetzt | T-E2E-NAV-MOBILE, T-A11Y-NAV, T-VIS-RESPONSIVE | geplant | offen | – |
| A15.32 | Mobile Navigation unabhängig vom Desktop-Layout gestaltbar | P1 | 3, 4b | Theme (Template Parts header-\*) | – | Mobile Menüvariante getrennt vom Desktop-Header wählbar | T-E2E-NAV-MOBILE | geplant | offen | – |

### A16 – Fußbereich

Quelle: Projektauftrag Abschnitt 16 · 24 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A16.01 | Flexibel konfigurierbarer Footer | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Footer-Variante und -Elemente unter „Fußbereich“ wählbar | T-E2E-FOOTER, T-VIS-HEADER-FOOTER | geplant | offen | – |
| A16.02 | Footer-Layout: Einspaltig | P1 | 3 | Theme (Template Parts footer-\*) | – | Template-Part-Variante „Einspaltig“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A16.03 | Footer-Layout: Zweispaltig | P1 | 3 | Theme (Template Parts footer-\*) | – | Template-Part-Variante „Zweispaltig“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A16.04 | Footer-Layout: Dreispaltig | P1 | 3 | Theme (Template Parts footer-\*) | – | Template-Part-Variante „Dreispaltig“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A16.05 | Footer-Layout: Vierspaltig | P1 | 3 | Theme (Template Parts footer-\*) | – | Template-Part-Variante „Vierspaltig“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A16.06 | Footer-Layout: Kompakt | P1 | 3 | Theme (Template Parts footer-\*) | – | Template-Part-Variante „Kompakt“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A16.07 | Footer-Layout: Umfangreich | P1 | 3 | Theme (Template Parts footer-\*) | – | Template-Part-Variante „Umfangreich“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A16.08 | Footer-Layout: Klassisch entsprechend dem Referenzdesign | P1 | 3 | Theme (Template Parts footer-\*) | A04.62 | Template-Part-Variante „Klassisch entsprechend dem Referenzdesign“ vorhanden, in 4 Designs × 4 Breiten abgenommen | T-VIS-HEADER-FOOTER | geplant | offen | footer-klassisch |
| A16.09 | Footer-Element: Logo | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Logo“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.10 | Footer-Element: Kurzbeschreibung | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Kurzbeschreibung“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.11 | Footer-Element: Kontaktdaten | P1 | 3, 4b | Theme (Template Parts, Organisationskern) | – | Element „Kontaktdaten“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.12 | Footer-Element: Adresse | P1 | 3, 4b | Theme (Template Parts, Organisationskern) | – | Element „Adresse“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.13 | Footer-Element: Öffnungszeiten | P1 | 3, 4b | Theme (Template Parts, Organisationskern) | – | Element „Öffnungszeiten“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.14 | Footer-Element: Navigation | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Navigation“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.15 | Footer-Element: Rechtliche Links | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Rechtliche Links“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.16 | Footer-Element: Social-Media-Links | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Social-Media-Links“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.17 | Footer-Element: Spendeninformationen | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Spendeninformationen“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.18 | Footer-Element: Bankverbindung | P1 | 3, 4b | Theme (Template Parts, Organisationskern) | – | Element „Bankverbindung“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.19 | Footer-Element: Partnerlogos | P1 | 3, 4b | Theme+Plugin (Template Parts, Modul Partner) | – | Element „Partnerlogos“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.20 | Footer-Element: Newsletter-Verlinkung | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Newsletter-Verlinkung“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.21 | Footer-Element: Copyright-Hinweis | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Copyright-Hinweis“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.22 | Footer-Element: Optionale Spenden-Schaltfläche | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Element „Optionale Spenden-Schaltfläche“ im Footer ein-/ausblendbar und befüllt aus Vereinsdaten bzw. Einstellungen | T-E2E-FOOTER | geplant | offen | – |
| A16.23 | Reihenfolge der Elemente einfach veränderbar | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Reihenfolge per Drag-and-drop und per Buttons änderbar | T-E2E-FOOTER | geplant | offen | – |
| A16.24 | Optionale Scroll-to-top-Schaltfläche, insbesondere auf mobilen Geräten | P1 | 3, 4b | Theme (Template Parts footer-\*) | – | Schaltfläche einschaltbar, tastaturbedienbar, verdeckt keine Inhalte | T-E2E-FOOTER, T-A11Y-KEYBOARD | geplant | offen | – |

### A17 – Farben, Typografie und globale Gestaltung

Quelle: Projektauftrag Abschnitt 17 · 37 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A17.01 | Verständliches globales Gestaltungssystem | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Farben, Schriften und Layout unter „Farben und Schriften“ ohne Fachwissen änderbar | T-E2E-GLOBAL-STYLES, T-USER-03 | geplant | offen | – |
| A17.02 | Farbeinstellung: Primärfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Primärfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.03 | Farbeinstellung: Sekundärfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Sekundärfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.04 | Farbeinstellung: Akzentfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Akzentfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.05 | Farbeinstellung: Hintergrundfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Hintergrundfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.06 | Farbeinstellung: Alternative Hintergrundfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Alternative Hintergrundfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.07 | Farbeinstellung: Textfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Textfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.08 | Farbeinstellung: Überschriftenfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Überschriftenfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.09 | Farbeinstellung: Linkfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Linkfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.10 | Farbeinstellung: Buttonfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Buttonfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.11 | Farbeinstellung: Rahmenfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Rahmenfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.12 | Farbeinstellung: Headerfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Headerfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.13 | Farbeinstellung: Footerfarbe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Semantischer Token für „Footerfarbe“ in allen Designs definiert und unter „Farben und Schriften“ änderbar | T-UNIT-TOKENS, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.14 | Semantische Farbwerte und globale Design-Tokens | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | Patterns/CSS nutzen nur Tokens (Pattern-Lint: keine hartcodierten Farben) | T-UNIT-TOKENS, T-UNIT-PATTERN-LINT | geplant | offen | – |
| A17.15 | Änderung einer globalen Farbe wirkt konsistent auf alle zugehörigen Komponenten | P1 | 3, 4b | Theme (theme.json, Global Styles) | E04.01 | Farbänderung sichtbar in allen Komponenten außer individuell überschriebenen | T-E2E-GLOBAL-STYLES, T-VIS-DESIGNS | geplant | offen | – |
| A17.16 | Kontrastprüfung mit verständlichen Warnhinweisen | P1 | 3, 4b | Theme (Kontrast-Validator packages/contrast, Admin-Shell) | ADR-019 | Kontrastampel am Farbfeld; Warnung in Klartext unter AA | T-UNIT-CONTRAST, T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.17 | Typografie: Auswahl hochwertiger Schriftkombinationen | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-010 | „Auswahl hochwertiger Schriftkombinationen“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.18 | Typografie: Separate Schrift für Überschriften | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Separate Schrift für Überschriften“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.19 | Typografie: Separate Schrift für Fließtexte | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Separate Schrift für Fließtexte“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.20 | Typografie: Schriftgrößen | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Schriftgrößen“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.21 | Typografie: Schriftgewicht | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Schriftgewicht“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.22 | Typografie: Zeilenhöhe | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Zeilenhöhe“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.23 | Typografie: Buchstabenabstände | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Buchstabenabstände“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.24 | Typografie: Responsive Schriftgrößen | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Responsive Schriftgrößen“ einstellbar (Einsteiger: kuratierte Auswahl, Experte: Detailwerte) | T-E2E-GLOBAL-STYLES, T-VIS-RESPONSIVE | geplant | offen | – |
| A17.25 | Mitgelieferte Schriften lokal eingebunden, mit passenden dokumentierten Lizenzen | P1 | 3 | Theme (theme.json, Global Styles) | ADR-010 | woff2 im Theme, Lizenzdatei je Familie, Eintrag in lizenzen.md | T-E2E-NO-EXTERNAL, T-UNIT-LICENSE-REGISTER | geplant | offen | – |
| A17.26 | Keine ungefragten Verbindungen zu Google Fonts oder anderen externen Schriftanbietern | P1 | 3 | Theme (theme.json, Global Styles) | ADR-019 | 0 Anfragen an Schriftanbieter auf allen Demoseiten | T-E2E-NO-EXTERNAL | geplant | offen | – |
| A17.27 | Globale Layout-Einstellung: Inhaltsbreite | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Inhaltsbreite“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.28 | Globale Layout-Einstellung: Maximale Seitenbreite | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Maximale Seitenbreite“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.29 | Globale Layout-Einstellung: Schmale, normale und breite Inhaltsbereiche | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Schmale, normale und breite Inhaltsbereiche“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.30 | Globale Layout-Einstellung: Globale Abschnittsabstände | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Globale Abschnittsabstände“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.31 | Globale Layout-Einstellung: Innenabstände | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Innenabstände“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.32 | Globale Layout-Einstellung: Eckenradius | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Eckenradius“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.33 | Globale Layout-Einstellung: Schattenstärke | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Schattenstärke“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.34 | Globale Layout-Einstellung: Button-Stil | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Button-Stil“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.35 | Globale Layout-Einstellung: Bildstil | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Bildstil“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.36 | Globale Layout-Einstellung: Kartenstil | P1 | 3, 4b | Theme (theme.json, Global Styles) | ADR-019 | „Kartenstil“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES | geplant | offen | – |
| A17.37 | Globale Layout-Einstellung: Optionale reduzierte Animationen | P1 | 3, 4b | Theme (theme.json, Global Styles) | A27.09 | „Optionale reduzierte Animationen“ global einstellbar und in allen Komponenten wirksam | T-E2E-GLOBAL-STYLES, T-E2E-ANIMATION | geplant | offen | – |

### A18 – Förderprojekte

Quelle: Projektauftrag Abschnitt 18 · 32 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A18.01 | Optionales Modul zur Verwaltung von Förderprojekten | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Modul einzeln aktivierbar; deaktiviert lädt es nichts, Daten bleiben erhalten | T-UNIT-CPT-PROJECT, T-E2E-MODULES | geplant | offen | – |
| A18.02 | Projekte als strukturierte WordPress-Inhalte statt manueller Textboxen | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Inhaltstyp vw_project mit typisierten Meta-Feldern und Taxonomien | T-UNIT-CPT-PROJECT | geplant | offen | – |
| A18.03 | Projektdaten: Titel | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Titel“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.04 | Projektdaten: Kurzbeschreibung | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Kurzbeschreibung“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.05 | Projektdaten: Ausführliche Beschreibung | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Ausführliche Beschreibung“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.06 | Projektdaten: Titelbild | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Titelbild“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.07 | Projektdaten: Bildergalerie | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Bildergalerie“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.08 | Projektdaten: Kategorie | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Kategorie“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.09 | Projektdaten: Projektstatus | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Projektstatus“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.10 | Projektdaten: Startdatum | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Startdatum“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.11 | Projektdaten: Abschlussdatum | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Abschlussdatum“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.12 | Projektdaten: Finanzierungsziel, optional | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Finanzierungsziel, optional“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.13 | Projektdaten: Bereits finanzierter Betrag, optional | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Bereits finanzierter Betrag, optional“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.14 | Projektdaten: Beteiligte Partner | P1 | 6 | Plugin (Modul Projekte) | A22.01 | Feld „Beteiligte Partner“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.15 | Projektdaten: Ansprechpartner | P1 | 6 | Plugin (Modul Projekte) | A21.01 | Feld „Ansprechpartner“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.16 | Projektdaten: Externe Links | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Externe Links“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.17 | Projektdaten: Individuelle Spendenverlinkung | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Individuelle Spendenverlinkung“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.18 | Projektdaten: Hervorgehobenes Projekt | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Feld „Hervorgehobenes Projekt“ im Projekt-Editor pflegbar, typisiert gespeichert, im REST-Schema und im Frontend verfügbar | T-UNIT-CPT-PROJECT, T-E2E-PROJECT | geplant | offen | – |
| A18.19 | Projektstatus: Geplant | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Fester, nicht löschbarer Status „Geplant“ in vw_project_status | T-UNIT-CPT-PROJECT | geplant | offen | – |
| A18.20 | Projektstatus: In Vorbereitung | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Fester, nicht löschbarer Status „In Vorbereitung“ in vw_project_status | T-UNIT-CPT-PROJECT | geplant | offen | – |
| A18.21 | Projektstatus: Laufend | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Fester, nicht löschbarer Status „Laufend“ in vw_project_status | T-UNIT-CPT-PROJECT | geplant | offen | – |
| A18.22 | Projektstatus: Abgeschlossen | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Fester, nicht löschbarer Status „Abgeschlossen“ in vw_project_status | T-UNIT-CPT-PROJECT | geplant | offen | – |
| A18.23 | Darstellung: Kartenraster | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Projekte) | ADR-001 | Darstellung „Kartenraster“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PROJECT, T-VIS-ARCHIVES | geplant | offen | – |
| A18.24 | Darstellung: Listenansicht | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Projekte) | ADR-001 | Darstellung „Listenansicht“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PROJECT, T-VIS-ARCHIVES | geplant | offen | – |
| A18.25 | Darstellung: Karussell | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Projekte) | A12.01 | Darstellung „Karussell“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PROJECT, T-VIS-ARCHIVES | geplant | offen | – |
| A18.26 | Darstellung: Hervorgehobenes Projekt | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Projekte) | ADR-001 | Darstellung „Hervorgehobenes Projekt“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PROJECT, T-VIS-ARCHIVES | geplant | offen | – |
| A18.27 | Darstellung: Automatische Projektübersicht | P1 | 5, 6 | Theme+Plugin (Templates archive-vw_project, Modul Projekte) | ADR-001 | Darstellung „Automatische Projektübersicht“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PROJECT, T-VIS-ARCHIVES | geplant | offen | – |
| A18.28 | Darstellung: Filter nach Kategorie und Status | P1 | 5, 6 | Plugin (vereinswerk/query-filter) | ADR-001 | Darstellung „Filter nach Kategorie und Status“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PROJECT, T-VIS-ARCHIVES, T-A11Y-KEYBOARD | geplant | offen | – |
| A18.29 | Darstellung: Projekt-Detailseiten | P1 | 5, 6 | Theme+Plugin (Templates single-vw_project, Modul Projekte) | ADR-001 | Darstellung „Projekt-Detailseiten“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PROJECT, T-VIS-ARCHIVES | geplant | offen | – |
| A18.30 | Darstellung: Optionale Fortschrittsanzeige | P1 | 5, 6 | Plugin (vereinswerk/progress) | ADR-001 | Darstellung „Optionale Fortschrittsanzeige“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-UNIT-PROGRESS, T-E2E-PROJECT | geplant | offen | – |
| A18.31 | Fortschrittsanzeigen ausschließlich auf tatsächlich hinterlegten Daten | P1 | 6 | Plugin (vereinswerk/progress) | ADR-001 | Ohne Ziel/Betrag keine Ausgabe; keine Schätz- oder Beispielwerte | T-UNIT-PROGRESS | geplant | offen | – |
| A18.32 | Neue Projekte erscheinen automatisch in den konfigurierten Übersichtsbereichen | P1 | 6 | Plugin (Modul Projekte) | ADR-001 | Neu veröffentlichtes Projekt erscheint ohne Nacharbeit in Übersicht, Karussell und Startseite | T-E2E-PROJECT, T-USER-04 | geplant | offen | – |

### A19 – Aktuelles, Blog und Neuigkeiten

Quelle: Projektauftrag Abschnitt 19 · 19 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A19.01 | Primär natives WordPress-Beitragssystem | P1 | 5 | Prozess | – | Kein eigener Inhaltstyp für Neuigkeiten | T-MAN-CODE-REVIEW | geplant | offen | – |
| A19.02 | Darstellungsmöglichkeiten sinnvoll erweitert | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | Karten-, Listen- und Magazin-Layouts in allen Designs | T-VIS-ARCHIVES | geplant | offen | – |
| A19.03 | Beitragsfunktion: Beitragskategorien | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Beitragskategorien“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.04 | Beitragsfunktion: Schlagwörter | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Schlagwörter“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.05 | Beitragsfunktion: Titelbilder | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Titelbilder“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.06 | Beitragsfunktion: Kurzbeschreibungen | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Kurzbeschreibungen“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.07 | Beitragsfunktion: Veröffentlichungsdatum | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Veröffentlichungsdatum“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.08 | Beitragsfunktion: Optionale Autorenanzeige | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Optionale Autorenanzeige“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.09 | Beitragsfunktion: Hervorgehobene Beiträge | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Hervorgehobene Beiträge“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.10 | Beitragsfunktion: Ähnliche Beiträge | P1 | 5 | Theme+Plugin (Patterns, Query Loop) | – | „Ähnliche Beiträge“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS, T-PERF-QUERIES | geplant | offen | – |
| A19.11 | Beitragsfunktion: Neueste Beiträge | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Neueste Beiträge“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.12 | Beitragsfunktion: Archiv | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Archiv“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.13 | Beitragsfunktion: Suchfunktion | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Suchfunktion“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.14 | Beitragsfunktion: Filtermöglichkeiten | P1 | 5 | Plugin (vereinswerk/query-filter) | – | „Filtermöglichkeiten“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.15 | Beitragsfunktion: Kartenlayouts | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Kartenlayouts“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS, T-VIS-ARCHIVES | geplant | offen | – |
| A19.16 | Beitragsfunktion: Listenlayouts | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Listenlayouts“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS, T-VIS-ARCHIVES | geplant | offen | – |
| A19.17 | Beitragsfunktion: Magazinlayout | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | „Magazinlayout“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS, T-VIS-ARCHIVES | geplant | offen | – |
| A19.18 | Beitragsfunktion: Beitragskarussell | P1 | 5 | Plugin (vereinswerk/slider) | A12.01 | „Beitragskarussell“ verfügbar (nativ bzw. Pattern/Template) und in 4 Designs abgenommen | T-E2E-POSTS | geplant | offen | – |
| A19.19 | Beitrag schreiben, ohne sich um die individuelle Gestaltung kümmern zu müssen | P1 | 5 | Theme (Templates, Patterns: Aktuelles) | – | Neuer Beitrag erscheint im Design-Layout ohne manuelle Gestaltung | T-USER-06, T-E2E-POSTS | geplant | offen | – |

### A20 – Veranstaltungen

Quelle: Projektauftrag Abschnitt 20 · 30 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A20.01 | Optionales Veranstaltungsmodul für typische Vereinsanforderungen | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Modul einzeln aktivierbar; vw_event + Termin-Tabelle | T-UNIT-CPT-EVENT, T-E2E-MODULES | geplant | offen | – |
| A20.02 | Veranstaltungsdaten: Titel | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Titel“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.03 | Veranstaltungsdaten: Beschreibung | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Beschreibung“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.04 | Veranstaltungsdaten: Datum | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Datum“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.05 | Veranstaltungsdaten: Beginn | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Beginn“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.06 | Veranstaltungsdaten: Ende | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Ende“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.07 | Veranstaltungsdaten: Ganztägige Veranstaltung | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Ganztägige Veranstaltung“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.08 | Veranstaltungsdaten: Veranstaltungsort | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Veranstaltungsort“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.09 | Veranstaltungsdaten: Adresse | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Adresse“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.10 | Veranstaltungsdaten: Veranstaltungsbild | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Veranstaltungsbild“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.11 | Veranstaltungsdaten: Veranstalter | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Veranstalter“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.12 | Veranstaltungsdaten: Ansprechpartner | P1 | 6 | Plugin (Modul Veranstaltungen) | A21.01 | Feld „Ansprechpartner“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.13 | Veranstaltungsdaten: Kosten | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Kosten“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.14 | Veranstaltungsdaten: Anmeldeinformationen | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Anmeldeinformationen“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.15 | Veranstaltungsdaten: Externer Anmeldelink | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Externer Anmeldelink“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.16 | Veranstaltungsdaten: Begrenzte Teilnehmerzahl als Information | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Begrenzte Teilnehmerzahl als Information“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | – |
| A20.17 | Veranstaltungsdaten: Veranstaltungsstatus | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Veranstaltungsstatus“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT | geplant | offen | Abbildung auf schema.org eventStatus |
| A20.18 | Veranstaltungsdaten: Wiederkehrende Veranstaltung | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Feld „Wiederkehrende Veranstaltung“ im Veranstaltungs-Editor pflegbar, typisiert gespeichert und im Frontend ausgegeben | T-UNIT-CPT-EVENT, T-E2E-EVENT, T-UNIT-EVENT-RECURRENCE | geplant | offen | – |
| A20.19 | Darstellung: Kalenderansicht | P2 | 5, 6 | Plugin (vereinswerk/event-calendar) | ADR-007 | Kalender-Monatsansicht serverseitig gerendert, tastaturbedienbar | T-E2E-EVENT-CALENDAR, T-A11Y-KEYBOARD, T-VIS-ARCHIVES | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung |
| A20.20 | Darstellung: Listenansicht | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/event-list) | ADR-007 | Darstellung „Listenansicht“ verfügbar und in 4 Designs abgenommen | T-E2E-EVENT, T-VIS-ARCHIVES | geplant | offen | – |
| A20.21 | Darstellung: Kartenansicht | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/event-list) | ADR-007 | Darstellung „Kartenansicht“ verfügbar und in 4 Designs abgenommen | T-E2E-EVENT, T-VIS-ARCHIVES | geplant | offen | – |
| A20.22 | Darstellung: Kommende Veranstaltungen | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/event-list) | ADR-007 | Darstellung „Kommende Veranstaltungen“ verfügbar und in 4 Designs abgenommen | T-E2E-EVENT, T-VIS-ARCHIVES | geplant | offen | – |
| A20.23 | Darstellung: Vergangene Veranstaltungen | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/event-list) | ADR-007 | Darstellung „Vergangene Veranstaltungen“ verfügbar und in 4 Designs abgenommen | T-E2E-EVENT, T-VIS-ARCHIVES | geplant | offen | – |
| A20.24 | Darstellung: Hervorgehobene Veranstaltung | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/event-list) | ADR-007 | Darstellung „Hervorgehobene Veranstaltung“ verfügbar und in 4 Designs abgenommen | T-E2E-EVENT, T-VIS-ARCHIVES | geplant | offen | – |
| A20.25 | Darstellung: Veranstaltungskarussell | P1 | 5, 6 | Plugin (vereinswerk/slider) | A12.01 | Darstellung „Veranstaltungskarussell“ verfügbar und in 4 Designs abgenommen | T-E2E-EVENT, T-VIS-ARCHIVES | geplant | offen | – |
| A20.26 | Darstellung: Veranstaltungsdetailseite | P1 | 5, 6 | Theme+Plugin (Templates single-vw_event, Modul Veranstaltungen) | ADR-007 | Darstellung „Veranstaltungsdetailseite“ verfügbar und in 4 Designs abgenommen | T-E2E-EVENT, T-VIS-ARCHIVES | geplant | offen | – |
| A20.27 | Download einzelner Termine als ICS-Datei | P1 | 6 | Plugin (vereinswerk/event-ics) | ADR-007 | ICS gültig (RFC 5545) mit VTIMEZONE/TZID | T-UNIT-EVENT-ICS, T-E2E-EVENT | geplant | offen | – |
| A20.28 | Zeitzonen und Sommerzeit korrekt berücksichtigt | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Tests an Sommerzeit-Grenzen (März/Oktober) grün | T-UNIT-EVENT-RECURRENCE, T-UNIT-EVENT-ICS | geplant | offen | – |
| A20.29 | Wiederkehrende Veranstaltungen nachvollziehbar bearbeitbar | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Serie bearbeitbar; Einzeltermin ablösbar (eigener Beitrag + Ausnahmedatum) | T-E2E-EVENT, T-UNIT-EVENT-RECURRENCE | geplant | offen | – |
| A20.30 | Erweiterungsmöglichkeit für Ticket-, Zahlungs- und Teilnehmerverwaltung statt eigenem Eventmanagement-System | P1 | 6 | Plugin (Modul Veranstaltungen) | ADR-007 | Filter vereinswerk_event_registration_providers dokumentiert; kein eigenes Ticketing | T-UNIT-HOOKS-DOC, T-MAN-PLUGIN-COMPAT | geplant | offen | – |

### A21 – Team, Vorstand und Ansprechpartner

Quelle: Projektauftrag Abschnitt 21 · 21 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A21.01 | Komfortable Verwaltung von Personen | P1 | 6 | Plugin (Modul Personen) | – | Inhaltstyp vw_person mit Seitenleiste „Personendaten“ | T-UNIT-CPT-PERSON, T-E2E-PERSON, T-E2E-MODULES | geplant | offen | – |
| A21.02 | Personendaten: Name | P1 | 6 | Plugin (Modul Personen) | – | Feld „Name“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON | geplant | offen | – |
| A21.03 | Personendaten: Funktion | P1 | 6 | Plugin (Modul Personen) | – | Feld „Funktion“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON | geplant | offen | – |
| A21.04 | Personendaten: Foto | P1 | 6 | Plugin (Modul Personen) | – | Feld „Foto“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON | geplant | offen | – |
| A21.05 | Personendaten: Kurzbeschreibung | P1 | 6 | Plugin (Modul Personen) | – | Feld „Kurzbeschreibung“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON | geplant | offen | – |
| A21.06 | Personendaten: Ausführliche Beschreibung | P1 | 6 | Plugin (Modul Personen) | – | Feld „Ausführliche Beschreibung“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON | geplant | offen | – |
| A21.07 | Personendaten: E-Mail-Adresse, optional | P1 | 6 | Plugin (Modul Personen) | – | Feld „E-Mail-Adresse, optional“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON, T-SEC-PERSON-DATA | geplant | offen | – |
| A21.08 | Personendaten: Telefonnummer, optional | P1 | 6 | Plugin (Modul Personen) | – | Feld „Telefonnummer, optional“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON, T-SEC-PERSON-DATA | geplant | offen | – |
| A21.09 | Personendaten: Reihenfolge | P1 | 6 | Plugin (Modul Personen) | – | Feld „Reihenfolge“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON | geplant | offen | – |
| A21.10 | Personendaten: Zugehörigkeit zu einer Gruppe | P1 | 6 | Plugin (Modul Personen) | – | Feld „Zugehörigkeit zu einer Gruppe“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PERSON, T-E2E-PERSON | geplant | offen | – |
| A21.11 | Gruppe: Vorstand | P1 | 6 | Plugin (Modul Personen) | – | Gruppe „Vorstand“ in vw_person_group vorbelegt bzw. anlegbar | T-UNIT-CPT-PERSON | geplant | offen | – |
| A21.12 | Gruppe: Team | P1 | 6 | Plugin (Modul Personen) | – | Gruppe „Team“ in vw_person_group vorbelegt bzw. anlegbar | T-UNIT-CPT-PERSON | geplant | offen | – |
| A21.13 | Gruppe: Ehrenamtliche | P1 | 6 | Plugin (Modul Personen) | – | Gruppe „Ehrenamtliche“ in vw_person_group vorbelegt bzw. anlegbar | T-UNIT-CPT-PERSON | geplant | offen | – |
| A21.14 | Gruppe: Ansprechpartner | P1 | 6 | Plugin (Modul Personen) | – | Gruppe „Ansprechpartner“ in vw_person_group vorbelegt bzw. anlegbar | T-UNIT-CPT-PERSON | geplant | offen | – |
| A21.15 | Gruppe: Weitere individuelle Gruppen | P1 | 6 | Plugin (Modul Personen) | – | Gruppe „Weitere individuelle Gruppen“ in vw_person_group vorbelegt bzw. anlegbar | T-UNIT-CPT-PERSON | geplant | offen | – |
| A21.16 | Darstellung: Personenraster | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Personen) | – | Darstellung „Personenraster“ verfügbar und in 4 Designs abgenommen | T-E2E-PERSON, T-VIS-ARCHIVES | geplant | offen | – |
| A21.17 | Darstellung: Listenansicht | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Personen) | – | Darstellung „Listenansicht“ verfügbar und in 4 Designs abgenommen | T-E2E-PERSON, T-VIS-ARCHIVES | geplant | offen | – |
| A21.18 | Darstellung: Kompakte Kontaktkarten | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Personen) | – | Darstellung „Kompakte Kontaktkarten“ verfügbar und in 4 Designs abgenommen | T-E2E-PERSON, T-VIS-ARCHIVES | geplant | offen | – |
| A21.19 | Darstellung: Karussell | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Personen) | A12.01 | Darstellung „Karussell“ verfügbar und in 4 Designs abgenommen | T-E2E-PERSON, T-VIS-ARCHIVES | geplant | offen | – |
| A21.20 | Darstellung: Individuelle Personendetailseite, optional | P1 | 5, 6 | Theme+Plugin (Templates single-vw_person, Modul Personen) | – | Darstellung „Individuelle Personendetailseite, optional“ verfügbar und in 4 Designs abgenommen | T-E2E-PERSON, T-VIS-ARCHIVES | geplant | offen | – |
| A21.21 | Personenbezogene Kontaktdaten nur bei ausdrücklicher Freigabe zur Veröffentlichung | P1 | 6 | Plugin (Modul Personen) | – | publish_email/publish_phone Standard aus; ohne Freigabe weder im HTML noch in REST/_embed | T-SEC-PERSON-DATA | geplant | offen | – |

### A22 – Partner, Sponsoren und Unterstützer

Quelle: Projektauftrag Abschnitt 22 · 14 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A22.01 | Optionales Modul zur Verwaltung von Partnern und Sponsoren | P1 | 6 | Plugin (Modul Partner) | – | Inhaltstyp vw_partner, Modul einzeln aktivierbar | T-UNIT-CPT-PARTNER, T-E2E-MODULES | geplant | offen | – |
| A22.02 | Partnerdaten: Name | P1 | 6 | Plugin (Modul Partner) | – | Feld „Name“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PARTNER, T-E2E-PARTNER | geplant | offen | – |
| A22.03 | Partnerdaten: Logo | P1 | 6 | Plugin (Modul Partner) | – | Feld „Logo“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PARTNER, T-E2E-PARTNER | geplant | offen | – |
| A22.04 | Partnerdaten: Beschreibung | P1 | 6 | Plugin (Modul Partner) | – | Feld „Beschreibung“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PARTNER, T-E2E-PARTNER | geplant | offen | – |
| A22.05 | Partnerdaten: Webseite | P1 | 6 | Plugin (Modul Partner) | – | Feld „Webseite“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PARTNER, T-E2E-PARTNER | geplant | offen | – |
| A22.06 | Partnerdaten: Kategorie | P1 | 6 | Plugin (Modul Partner) | – | Feld „Kategorie“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PARTNER, T-E2E-PARTNER | geplant | offen | – |
| A22.07 | Partnerdaten: Reihenfolge | P1 | 6 | Plugin (Modul Partner) | – | Feld „Reihenfolge“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PARTNER, T-E2E-PARTNER | geplant | offen | – |
| A22.08 | Partnerdaten: Hervorgehobener Partner | P1 | 6 | Plugin (Modul Partner) | – | Feld „Hervorgehobener Partner“ pflegbar, typisiert gespeichert, im Frontend ausgegeben | T-UNIT-CPT-PARTNER, T-E2E-PARTNER | geplant | offen | – |
| A22.09 | Darstellung: Logoraster | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Partner) | – | Darstellung „Logoraster“ verfügbar und in 4 Designs abgenommen | T-E2E-PARTNER, T-VIS-ARCHIVES | geplant | offen | – |
| A22.10 | Darstellung: Logo-Karussell | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Partner) | A12.01 | Darstellung „Logo-Karussell“ verfügbar und in 4 Designs abgenommen | T-E2E-PARTNER, T-VIS-ARCHIVES | geplant | offen | – |
| A22.11 | Darstellung: Partnerkarten | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Partner) | – | Darstellung „Partnerkarten“ verfügbar und in 4 Designs abgenommen | T-E2E-PARTNER, T-VIS-ARCHIVES | geplant | offen | – |
| A22.12 | Darstellung: Separate Partnerseite | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Partner) | A09.18 | Darstellung „Separate Partnerseite“ verfügbar und in 4 Designs abgenommen | T-E2E-PARTNER, T-VIS-ARCHIVES | geplant | offen | – |
| A22.13 | Darstellung: Optionale Verlinkung | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Partner) | – | Link pro Partner abschaltbar (link_enabled) | T-E2E-PARTNER, T-VIS-ARCHIVES | geplant | offen | – |
| A22.14 | Unterschiedliche Logogrößen optisch harmonisch dargestellt | P1 | 6 | Plugin (Modul Partner) | – | Logos mit stark unterschiedlichen Seitenverhältnissen wirken im Raster gleichgewichtig (visuelle Regression) | T-VIS-LOGOS | geplant | offen | – |

### A23 – Spenden und Unterstützung

Quelle: Projektauftrag Abschnitt 23 · 17 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A23.01 | Hochwertige Vorlagen für Spendenseiten und Spendenaufrufe | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/donation) | – | Spendenseite und Spenden-CTAs in 4 Designs abgenommen | T-VIS-PATTERNS, T-E2E-DONATION | geplant | offen | – |
| A23.02 | Spendenfunktion: Allgemeine Spendenaufrufe | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | „Allgemeine Spendenaufrufe“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.03 | Spendenfunktion: Projektbezogene Spendenaufrufe | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | A18.01 | „Projektbezogene Spendenaufrufe“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.04 | Spendenfunktion: Frei definierbare Beispielbeträge | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | Beispielbeträge frei pflegbar, nur als Links/Hinweise ausgegeben | T-E2E-DONATION | geplant | offen | – |
| A23.05 | Spendenfunktion: Darstellung von Bankverbindungen | P1 | 6 | Plugin (vereinswerk/donation, Organisationskern) | – | „Darstellung von Bankverbindungen“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.06 | Spendenfunktion: Kopierfunktion für IBAN | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | IBAN-Kopie per Button mit Rückmeldung; ohne JS markierbarer Text | T-E2E-DONATION, T-A11Y-KEYBOARD | geplant | offen | – |
| A23.07 | Spendenfunktion: Optionaler Verwendungszweck | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | „Optionaler Verwendungszweck“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.08 | Spendenfunktion: PayPal-Verlinkung | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | „PayPal-Verlinkung“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.09 | Spendenfunktion: Externe Spendenplattformen | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | „Externe Spendenplattformen“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.10 | Spendenfunktion: Spenden-QR-Code | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | ADR-008 | EPC-QR-Code (GiroCode) serverseitig erzeugt, gecacht, mit Klartextdaten daneben | T-E2E-DONATION, T-UNIT-DONATION | geplant | offen | – |
| A23.11 | Spendenfunktion: Hinweise zu Spendenbescheinigungen | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | „Hinweise zu Spendenbescheinigungen“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.12 | Spendenfunktion: Informationen zur Gemeinnützigkeit | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | „Informationen zur Gemeinnützigkeit“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.13 | Spendenfunktion: Fördermitgliedschaften | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | A24.01 | „Fördermitgliedschaften“ im Spendenblock/-pattern verfügbar und per E2E belegt | T-E2E-DONATION | geplant | offen | – |
| A23.14 | Beispielbeträge werden nicht als tatsächlich geleistete Spenden dargestellt | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | Keine Summen/Zähler aus Beispielbeträgen; Texte eindeutig als Vorschlag | T-UNIT-DONATION, T-MAN-TEXT-REVIEW | geplant | offen | – |
| A23.15 | Zahlungsinformationen eindeutig überprüfbar | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | IBAN-Prüfziffer validiert; Empfänger, IBAN, BIC und Zweck im Klartext sichtbar | T-UNIT-DONATION | geplant | offen | – |
| A23.16 | Keine Verarbeitung von Kreditkarten- oder anderen sensiblen Zahlungsdaten durch Theme/Plugin | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | Keine Zahlungsformulare; Code-Review und Suche nach Zahlungsfeldern ohne Befund | T-SEC-PAYMENT | geplant | offen | – |
| A23.17 | Unterstützung etablierter externer Spendenlösungen über sichere Schnittstellen oder Verlinkungen | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | Filter vereinswerk_donation_providers dokumentiert; Links mit rel="noopener" | T-UNIT-HOOKS-DOC, T-MAN-PLUGIN-COMPAT | geplant | offen | – |

### A24 – Mitgliedschaft

Quelle: Projektauftrag Abschnitt 24 · 13 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A24.01 | Vorlagen für eine attraktive Mitgliedergewinnung | P1 | 5, 6 | Theme+Plugin (Patterns, Modul Mitgliedschaft) | – | Mitgliedschaftsseite und -CTA in 4 Designs abgenommen | T-VIS-PATTERNS, T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.02 | Mitgliedschaft: Informationen zur Mitgliedschaft | P1 | 5, 6 | Plugin (Modul Mitgliedschaft) | – | „Informationen zur Mitgliedschaft“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.03 | Mitgliedschaft: Vorteile der Mitgliedschaft | P1 | 5, 6 | Plugin (Modul Mitgliedschaft) | – | „Vorteile der Mitgliedschaft“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.04 | Mitgliedschaft: Mitgliedsbeiträge | P1 | 5, 6 | Plugin (vereinswerk/membership-tiers) | – | „Mitgliedsbeiträge“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.05 | Mitgliedschaft: Unterschiedliche Mitgliedschaftsarten | P1 | 5, 6 | Plugin (vereinswerk/membership-tiers) | – | „Unterschiedliche Mitgliedschaftsarten“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.06 | Mitgliedschaft: Fördermitgliedschaft | P1 | 5, 6 | Plugin (Modul Mitgliedschaft) | – | „Fördermitgliedschaft“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.07 | Mitgliedschaft: Download des Mitgliedsantrags | P1 | 5, 6 | Plugin (vereinswerk/downloads) | A26.05 | „Download des Mitgliedsantrags“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.08 | Mitgliedschaft: Download der Satzung | P1 | 5, 6 | Plugin (vereinswerk/downloads) | A26.05 | „Download der Satzung“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.09 | Mitgliedschaft: Kontaktmöglichkeiten | P1 | 5, 6 | Plugin (Modul Mitgliedschaft) | – | „Kontaktmöglichkeiten“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.10 | Mitgliedschaft: Optionales digitales Mitgliedschaftsanfrageformular | P1 | 5, 6 | Plugin (Modul Formulare) | A25.01 | „Optionales digitales Mitgliedschaftsanfrageformular“ als Block/Pattern verfügbar und per E2E belegt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A24.11 | Unterscheidung zwischen unverbindlicher Mitgliedschaftsanfrage und verbindlichem Beitrittsantrag | P1 | 6 | Plugin (Modul Formulare, Modul Mitgliedschaft) | – | Getrennte form_kind-Werte mit unterschiedlichen Texten, Pflichtangaben und Bestätigungen | T-UNIT-MEMBERSHIP | geplant | offen | – |
| A24.12 | Komplexe Mitgliederverwaltung, Beitragsbuchhaltung und SEPA-Lastschrift nicht Bestandteil | P1 | 5, 6 | Prozess | – | Keine solchen Funktionen im Code; Abgrenzung in Doku | T-MAN-CODE-REVIEW | geplant | offen | – |
| A24.13 | Erweiterungspunkte für spezialisierte Mitgliederverwaltungs-Plugins | P1 | 6 | Plugin (Modul Mitgliedschaft) | – | Filter vereinswerk_membership_providers dokumentiert | T-UNIT-HOOKS-DOC | geplant | offen | – |

### A25 – Kontakt und Formulare

Quelle: Projektauftrag Abschnitt 25 · 36 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A25.01 | Einfache, datenschutzorientierte Formularlösung im Begleitplugin | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Formularmodul einzeln aktivierbar; Standard ohne Speicherung | T-E2E-FORM-SUBMIT, T-E2E-MODULES | geplant | offen | – |
| A25.02 | Formularart: Kontaktformular | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Formularart „Kontaktformular“ als Vorlage (form_kind) verfügbar und absendbar | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.03 | Formularart: Mitgliedschaftsanfrage | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | A24.01 | Formularart „Mitgliedschaftsanfrage“ als Vorlage (form_kind) verfügbar und absendbar | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.04 | Formularart: Veranstaltungsanfrage | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Formularart „Veranstaltungsanfrage“ als Vorlage (form_kind) verfügbar und absendbar | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.05 | Formularart: Anfrage zur ehrenamtlichen Mitarbeit | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Formularart „Anfrage zur ehrenamtlichen Mitarbeit“ als Vorlage (form_kind) verfügbar und absendbar | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.06 | Formularart: Allgemeines individuelles Formular | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Formularart „Allgemeines individuelles Formular“ als Vorlage (form_kind) verfügbar und absendbar | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.07 | Formularfeld: Textfeld | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Textfeld“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.08 | Formularfeld: Mehrzeiliges Textfeld | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Mehrzeiliges Textfeld“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.09 | Formularfeld: E-Mail | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „E-Mail“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.10 | Formularfeld: Telefonnummer | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Telefonnummer“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.11 | Formularfeld: Auswahlfeld | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Auswahlfeld“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.12 | Formularfeld: Mehrfachauswahl | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Mehrfachauswahl“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.13 | Formularfeld: Checkbox | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Checkbox“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.14 | Formularfeld: Datum | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Datum“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.15 | Formularfeld: Überschrift | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Überschrift“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.16 | Formularfeld: Informationstext | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldblock „Informationstext“ verfügbar, beschriftet, serverseitig validiert | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS | geplant | offen | – |
| A25.17 | Formularaufbau ohne Programmierkenntnisse | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Formular aus Vorlage per Feldblöcken im Editor zusammenstellbar | T-E2E-FORM-BUILDER, T-MAN-UX-REVIEW | geplant | offen | – |
| A25.18 | Formularanforderung: Drag-and-drop-Reihenfolge | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Feldreihenfolge im Editor per Drag-and-drop und per Buttons/Tastatur änderbar; Reihenfolge im Frontend übernommen | T-E2E-FORM-BUILDER | geplant | offen | Zusätzlich per Buttons/Tastatur (Editor-Standard) |
| A25.19 | Formularanforderung: Pflichtfelder | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Pflichtfeld markiert (sichtbar + programmatisch); Absenden ohne Wert serverseitig abgelehnt | T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION | geplant | offen | – |
| A25.20 | Formularanforderung: Verständliche Feldbeschriftungen | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Jedes Feld mit sichtbarem, verknüpftem Label; Vorlagen mit verständlichen Standardtexten | T-E2E-FORM-BUILDER, T-A11Y-FORMS | geplant | offen | – |
| A25.21 | Formularanforderung: Platzhalter | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Platzhalter je Feld pflegbar, ersetzt nie das Label | T-E2E-FORM-BUILDER | geplant | offen | – |
| A25.22 | Formularanforderung: Hilfetexte | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Hilfetext je Feld pflegbar, per aria-describedby verknüpft | T-E2E-FORM-BUILDER | geplant | offen | – |
| A25.23 | Formularanforderung: Serverseitige Validierung | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Alle Feldtypen serverseitig validiert, unabhängig von Browser-Validierung | T-UNIT-FORM-VALIDATION | geplant | offen | – |
| A25.24 | Formularanforderung: Schutz gegen Spam | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Honeypot, Mindestausfüllzeit (signierter Zeitstempel), Rate Limiting | T-UNIT-FORM-SPAM, T-SEC-FORMS | geplant | offen | – |
| A25.25 | Formularanforderung: Schutz gegen CSRF | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Absenden ohne gültiges Token (Nonce/HMAC) abgelehnt; mit Seiten-Cache funktionsfähig | T-SEC-NONCE-CSRF, T-E2E-FORM-CACHE | geplant | offen | – |
| A25.26 | Formularanforderung: Rate Limiting | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Begrenzung pro gehashter IP und Formular; verständliche Meldung | T-UNIT-FORM-RATELIMIT | geplant | offen | – |
| A25.27 | Formularanforderung: Datenschutzinformationen | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Datenschutzhinweis-Feld mit Link zur Datenschutzseite | T-E2E-FORM-BUILDER | geplant | offen | – |
| A25.28 | Formularanforderung: Individuelle Bestätigungsnachricht | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Bestätigungstext je Formular pflegbar und nach dem Absenden angezeigt | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.29 | Formularanforderung: Optionale Bestätigungs-E-Mail | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Bestätigungs-E-Mail an Absender ein-/ausschaltbar, Text pflegbar, ohne Header-Injection | T-E2E-FORM-SUBMIT, T-UNIT-MAIL-HEADER | geplant | offen | – |
| A25.30 | Formularanforderung: Konfigurierbare Empfänger | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Ein oder mehrere Empfänger je Formular; Zustellung in Mailpit nachgewiesen | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.31 | Formularanforderung: Verständliche Fehlermeldungen | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Fehlermeldung je Feld in Klartext, mit Feld verknüpft, Eingaben bleiben erhalten | T-E2E-FORM-BUILDER, T-A11Y-FORMS | geplant | offen | – |
| A25.32 | Formularanforderung: Testversand | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Button „Testnachricht senden“ zeigt Erfolg/Fehler verständlich an | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A25.33 | Formularanforderung: Optionale Speicherung mit konfigurierbaren Löschfristen | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-017, E07.02 | Speicherung Standard aus; verschlüsselt; Löschung per Cron nach Frist (Standard 90 Tage) | T-UNIT-FORM-RETENTION, T-UNIT-CRYPTO-KEYRING | geplant | offen | – |
| A25.34 | Datenschutzfreundliche Spamschutzmechanismen ohne externe Trackingdienste | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Kein reCAPTCHA o. Ä.; 0 externe Anfragen beim Formular | T-UNIT-FORM-SPAM, T-E2E-NO-EXTERNAL | geplant | offen | – |
| A25.35 | Optionale Proof-of-Work-Prüfung ohne externe Dienste | P2 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Optionale clientseitige Rechenaufgabe, serverseitig geprüft; ohne JS Fallback auf übrige Mechanismen | T-UNIT-FORM-SPAM, T-A11Y-FORMS | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung; Konkretisierung aus Plan §13 |
| A25.36 | SMTP-Versand über vorhandene geeignete WordPress-Lösungen unterstützt | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | ADR-006 | Versand über wp_mail; getestet mit WP Mail SMTP | T-E2E-PLUGIN-COMPAT, T-E2E-FORM-SUBMIT | geplant | offen | – |

### A26 – FAQ, Downloads und Informationsbereiche

Quelle: Projektauftrag Abschnitt 26 · 17 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A26.01 | Leicht verwendbare Inhaltskomponenten für Informationsbereiche | P1 | 5, 6 | Theme (Patterns) | – | Komponenten in der Bibliothek unter „FAQ & Downloads“ | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS | geplant | offen | – |
| A26.02 | Komponente: Häufig gestellte Fragen | P1 | 5 | Theme (Patterns) | – | Komponente „Häufig gestellte Fragen“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS, T-A11Y-ACCORDION-TABS | geplant | offen | Optional strukturierte Daten |
| A26.03 | Komponente: Akkordeons | P1 | 5 | Theme (Patterns) | – | Komponente „Akkordeons“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-ACCORDION-TABS, T-A11Y-ACCORDION-TABS | geplant | offen | – |
| A26.04 | Komponente: Registerkarten | P1 | 5 | Theme (Core-Tabs-Block seit 7.1, Styling und Patterns) | – | Komponente „Registerkarten“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-ACCORDION-TABS, T-A11Y-ACCORDION-TABS | geplant | offen | Eigener Block nur, falls kein Core-Block existiert (Spike Phase 2) |
| A26.05 | Komponente: Downloadlisten | P1 | 5, 6 | Plugin (Modul Downloads, vereinswerk/downloads) | – | Komponente „Downloadlisten“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-DOWNLOADS | geplant | offen | – |
| A26.06 | Komponente: Satzungen | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/downloads) | – | Komponente „Satzungen“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS | geplant | offen | – |
| A26.07 | Komponente: Mitgliedsanträge | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/downloads) | – | Komponente „Mitgliedsanträge“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS | geplant | offen | – |
| A26.08 | Komponente: Jahresberichte | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/downloads) | – | Komponente „Jahresberichte“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS | geplant | offen | – |
| A26.09 | Komponente: Informationsbroschüren | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/downloads) | – | Komponente „Informationsbroschüren“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS | geplant | offen | – |
| A26.10 | Komponente: Presseinformationen | P1 | 5, 6 | Theme+Plugin (Patterns, vereinswerk/downloads) | – | Komponente „Presseinformationen“ als Pattern/Block verfügbar und in 4 Designs abgenommen | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS | geplant | offen | – |
| A26.11 | Downloadkarte zeigt optional: Dokumenttitel | P1 | 5, 6 | Plugin (vereinswerk/downloads) | – | Angabe „Dokumenttitel“ einzeln ein-/ausblendbar, Werte automatisch aus der Mediathek | T-E2E-DOWNLOADS, T-UNIT-DOWNLOADS | geplant | offen | – |
| A26.12 | Downloadkarte zeigt optional: Beschreibung | P1 | 5, 6 | Plugin (vereinswerk/downloads) | – | Angabe „Beschreibung“ einzeln ein-/ausblendbar, Werte automatisch aus der Mediathek | T-E2E-DOWNLOADS, T-UNIT-DOWNLOADS | geplant | offen | – |
| A26.13 | Downloadkarte zeigt optional: Dateiformat | P1 | 5, 6 | Plugin (vereinswerk/downloads) | – | Angabe „Dateiformat“ einzeln ein-/ausblendbar, Werte automatisch aus der Mediathek | T-E2E-DOWNLOADS, T-UNIT-DOWNLOADS | geplant | offen | – |
| A26.14 | Downloadkarte zeigt optional: Dateigröße | P1 | 5, 6 | Plugin (vereinswerk/downloads) | – | Angabe „Dateigröße“ einzeln ein-/ausblendbar, Werte automatisch aus der Mediathek | T-E2E-DOWNLOADS, T-UNIT-DOWNLOADS | geplant | offen | – |
| A26.15 | Downloadkarte zeigt optional: Aktualisierungsdatum | P1 | 5, 6 | Plugin (vereinswerk/downloads) | – | Angabe „Aktualisierungsdatum“ einzeln ein-/ausblendbar, Werte automatisch aus der Mediathek | T-E2E-DOWNLOADS, T-UNIT-DOWNLOADS | geplant | offen | – |
| A26.16 | Downloadkarte zeigt optional: Download-Schaltfläche | P1 | 5, 6 | Plugin (vereinswerk/downloads) | – | Angabe „Download-Schaltfläche“ einzeln ein-/ausblendbar, Werte automatisch aus der Mediathek | T-E2E-DOWNLOADS, T-UNIT-DOWNLOADS | geplant | offen | – |
| A26.17 | Alle interaktiven Komponenten tastaturbedienbar und zugänglich | P1 | 5, 6 | Theme+Plugin | – | Tastaturtests aller interaktiven Komponenten grün; axe ohne Verstöße | T-A11Y-KEYBOARD, T-A11Y-ACCORDION-TABS | geplant | offen | – |

### A27 – Animationen und visuelle Effekte

Quelle: Projektauftrag Abschnitt 27 · 13 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A27.01 | Animationen tragen zur gestalterischen Qualität bei, ohne vom Inhalt abzulenken | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Designbewertung: Animationen dezent; Standardstufe je Design (Plan 8.3) | T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A27.02 | Optionaler Effekt: Dezentes Einblenden | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Effekt „Dezentes Einblenden“ pro Element wählbar, standardmäßig aus bzw. Designstufe, CSS-basiert | T-E2E-ANIMATION | geplant | offen | – |
| A27.03 | Optionaler Effekt: Sanftes Einschieben | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Effekt „Sanftes Einschieben“ pro Element wählbar, standardmäßig aus bzw. Designstufe, CSS-basiert | T-E2E-ANIMATION | geplant | offen | – |
| A27.04 | Optionaler Effekt: Leichte Hover-Effekte | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Effekt „Leichte Hover-Effekte“ pro Element wählbar, standardmäßig aus bzw. Designstufe, CSS-basiert | T-E2E-ANIMATION | geplant | offen | – |
| A27.05 | Optionaler Effekt: Dezenter Bildzoom | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Effekt „Dezenter Bildzoom“ pro Element wählbar, standardmäßig aus bzw. Designstufe, CSS-basiert | T-E2E-ANIMATION | geplant | offen | – |
| A27.06 | Optionaler Effekt: Animierte Kennzahlen | P1 | 5 | Plugin (vereinswerk/counter) | – | Zahl zählt optional hoch; ohne JS/Reduced Motion statisch | T-E2E-ANIMATION | geplant | offen | – |
| A27.07 | Optionaler Effekt: Sanfte Übergänge | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Effekt „Sanfte Übergänge“ pro Element wählbar, standardmäßig aus bzw. Designstufe, CSS-basiert | T-E2E-ANIMATION | geplant | offen | – |
| A27.08 | Optionaler Effekt: Optionaler Parallax-Effekt | P2 | 5 | Plugin (Block-Erweiterung Animation) | – | Effekt „Optionaler Parallax-Effekt“ pro Element wählbar, standardmäßig aus bzw. Designstufe, CSS-basiert | T-E2E-ANIMATION, T-PERF-LIGHTHOUSE | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung; auf Mobilgeräten standardmäßig aus |
| A27.09 | Animationen global deaktivierbar | P1 | 5 | Theme+Plugin (Einstellungs-Registry, Block-Erweiterung Animation) | – | Globaler Schalter deaktiviert alle Effekte sofort | T-E2E-ANIMATION | geplant | offen | – |
| A27.10 | Animationen pro Element deaktivierbar | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Einzelner Block kann Animation abschalten | T-E2E-ANIMATION | geplant | offen | – |
| A27.11 | Systemeinstellung „prefers-reduced-motion“ berücksichtigt | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Bei reduzierter Bewegung keine Bewegungseffekte | T-A11Y-REDUCED-MOTION | geplant | offen | – |
| A27.12 | Ressourcenintensive Effekte auf mobilen Geräten standardmäßig reduziert oder deaktiviert | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Parallax/Zoom mobil aus; mobile Lighthouse-Budgets erfüllt | T-E2E-ANIMATION, T-PERF-LIGHTHOUSE | geplant | offen | – |
| A27.13 | Keine automatisch ablaufenden, störenden oder für die Bedienung notwendigen Animationen | P1 | 5 | Plugin (Block-Erweiterung Animation) | – | Alle Inhalte ohne Animation vollständig bedienbar; keine Endlos-Animationen | T-A11Y-REDUCED-MOTION, T-MAN-UX-REVIEW | geplant | offen | – |

### A28 – Responsive Design

Quelle: Projektauftrag Abschnitt 28 · 18 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A28.01 | Gesamte Webseite auf Desktop, Laptop, Tablet und Smartphone hochwertig | P1 | 3, 5 | Theme | – | Visuelle Regression 1440/1024/768/390 px ohne Befund | T-VIS-DESIGNS, T-VIS-RESPONSIVE, T-MAN-VIEWPORTS | geplant | offen | – |
| A28.02 | Responsive Anforderung: Mobile-first-Grundprinzipien | P1 | 3, 5 | Theme | – | „Mobile-first-Grundprinzipien“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-MAN-CODE-REVIEW | geplant | offen | – |
| A28.03 | Responsive Anforderung: Flexible Raster | P1 | 3, 5 | Theme | – | „Flexible Raster“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE | geplant | offen | – |
| A28.04 | Responsive Anforderung: Responsive Typografie | P1 | 3, 5 | Theme | – | „Responsive Typografie“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE | geplant | offen | – |
| A28.05 | Responsive Anforderung: Responsive Bilder | P1 | 3, 5 | Theme | – | „Responsive Bilder“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-PERF-IMAGES | geplant | offen | – |
| A28.06 | Responsive Anforderung: Sinnvolle Umbrüche | P1 | 3, 5 | Theme | – | „Sinnvolle Umbrüche“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE | geplant | offen | – |
| A28.07 | Responsive Anforderung: Gut erreichbare Bedienelemente | P1 | 3, 5 | Theme | – | „Gut erreichbare Bedienelemente“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-A11Y-TARGET-SIZE | geplant | offen | – |
| A28.08 | Responsive Anforderung: Keine abgeschnittenen Inhalte | P1 | 3, 5 | Theme | – | „Keine abgeschnittenen Inhalte“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE | geplant | offen | – |
| A28.09 | Responsive Anforderung: Keine horizontalen Überläufe | P1 | 3, 5 | Theme | – | „Keine horizontalen Überläufe“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE | geplant | offen | – |
| A28.10 | Responsive Anforderung: Optimierte mobile Navigation | P1 | 3, 5 | Theme | – | „Optimierte mobile Navigation“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-E2E-NAV-MOBILE | geplant | offen | – |
| A28.11 | Responsive Anforderung: Individuelle mobile Bildausschnitte | P1 | 3, 5 | Theme | E06.06 | „Individuelle mobile Bildausschnitte“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-E2E-HERO | geplant | offen | – |
| A28.12 | Responsive Anforderung: Responsive Galerien | P1 | 3, 5 | Theme | – | „Responsive Galerien“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-VIS-GALLERY | geplant | offen | – |
| A28.13 | Responsive Anforderung: Responsive Tabellen | P1 | 3, 5 | Theme | – | „Responsive Tabellen“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE | geplant | offen | – |
| A28.14 | Responsive Anforderung: Mobile Formulare | P1 | 3, 5 | Theme+Plugin | – | „Mobile Formulare“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-A11Y-FORMS | geplant | offen | – |
| A28.15 | Responsive Anforderung: Optimierte Touch-Bedienung | P1 | 3, 5 | Theme | – | „Optimierte Touch-Bedienung“ in allen Templates und Patterns erfüllt (Viewport-Tests 320–1440 px) | T-VIS-RESPONSIVE, T-MAN-MOBILE-DEVICES | geplant | offen | Echte Geräte nur durch Menschen |
| A28.16 | Vorschauen für Desktop, Tablet und Smartphone für den Administrator | P1 | 4b | Theme (Admin-Shell, Design-Manager) | – | Geräteumschalter in Designvorschau, Seitenaufbau und Vorlagenbibliothek | T-E2E-RESPONSIVE-PREVIEW | geplant | offen | – |
| A28.17 | Layoutparameter pro Gerätetyp anpassbar, wo sinnvoll | P1 | 5 | Plugin (Block-Erweiterung responsive Werte) | A10.46 | Abstände, Spalten, Ausrichtung, Sichtbarkeit pro Gerät einstellbar (Expertenmodus) | T-E2E-SECTION-SUPPORTS | geplant | offen | – |
| A28.18 | Standardkonfiguration funktioniert ohne zusätzliche Anpassungen auf allen Geräten | P1 | 3, 5 | Theme | – | Frische Installation + Demo ohne Anpassung fehlerfrei auf allen Viewports | T-VIS-DESIGNS, T-MAN-VIEWPORTS | geplant | offen | – |

### A29 – Barrierefreiheit

Quelle: Projektauftrag Abschnitt 29 · 30 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A29.01 | Barrierefreiheit als zentrales Qualitätsmerkmal des gesamten Projekts | P1 | 2–9 | Prozess | – | A11y-Prüfung Teil der Definition of Done jeder Komponente | T-MAN-PROCESS-REVIEW, T-A11Y-TEMPLATES | geplant | offen | – |
| A29.02 | Orientierung an WCAG 2.2, Konformitätsstufe AA | P1 | 3, 5, 8 | Theme+Plugin | – | axe: 0 Verstöße „serious“/„critical“; manuelle Prüfungen protokolliert | T-A11Y-TEMPLATES, T-A11Y-PATTERNS, T-A11Y-ADMIN | geplant | offen | – |
| A29.03 | A11y-Anforderung: Semantisches HTML | P1 | 3, 5, 8 | Theme+Plugin | – | „Semantisches HTML“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-HEADINGS, T-A11Y-TEMPLATES | geplant | offen | – |
| A29.04 | A11y-Anforderung: Vollständige Tastaturbedienbarkeit | P1 | 3, 5, 8 | Theme+Plugin | – | „Vollständige Tastaturbedienbarkeit“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-KEYBOARD, T-MAN-KEYBOARD | geplant | offen | – |
| A29.05 | A11y-Anforderung: Sichtbare Fokusindikatoren | P1 | 3, 5, 8 | Theme+Plugin | – | „Sichtbare Fokusindikatoren“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-FOCUS | geplant | offen | – |
| A29.06 | A11y-Anforderung: Skip-to-content-Link | P1 | 3, 5, 8 | Theme+Plugin | – | Skip-Link als erstes fokussierbares Element in allen Templates | T-A11Y-HEADINGS | geplant | offen | – |
| A29.07 | A11y-Anforderung: Korrekte Überschriftenhierarchie | P1 | 3, 5, 8 | Theme+Plugin | – | Genau eine H1 pro Seite, keine Sprünge in Templates und Patterns | T-A11Y-HEADINGS | geplant | offen | – |
| A29.08 | A11y-Anforderung: Sinnvolle Landmark-Elemente | P1 | 3, 5, 8 | Theme+Plugin | – | „Sinnvolle Landmark-Elemente“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-HEADINGS | geplant | offen | – |
| A29.09 | A11y-Anforderung: Verständliche Linktexte | P1 | 3, 5, 8 | Theme+Plugin | – | „Verständliche Linktexte“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-TEMPLATES, T-E2E-PRE-PUBLISH-CHECKS | geplant | offen | – |
| A29.10 | A11y-Anforderung: Ausreichende Farbkontraste | P1 | 3, 5, 8 | Theme+Plugin | – | „Ausreichende Farbkontraste“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-CONTRAST, T-UNIT-CONTRAST | geplant | offen | – |
| A29.11 | A11y-Anforderung: Screenreader-Kompatibilität | P1 | 3, 5, 8 | Theme+Plugin | – | Stichproben NVDA/Firefox, VoiceOver/Safari, TalkBack protokolliert | T-MAN-SCREENREADER | geplant | offen | Screenreader-Tests nur durch Menschen; nicht von Claude durchführbar |
| A29.12 | A11y-Anforderung: Beschriftete Formularfelder | P1 | 3, 5, 8 | Plugin (vereinswerk/form) | – | „Beschriftete Formularfelder“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-FORMS | geplant | offen | – |
| A29.13 | A11y-Anforderung: Verständliche Fehlermeldungen | P1 | 3, 5, 8 | Theme+Plugin | – | „Verständliche Fehlermeldungen“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-FORMS | geplant | offen | – |
| A29.14 | A11y-Anforderung: Unterstützung von Alternativtexten | P1 | 3, 5, 8 | Theme+Plugin | – | „Unterstützung von Alternativtexten“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-E2E-MEDIA-HINTS, T-A11Y-TEMPLATES | geplant | offen | – |
| A29.15 | A11y-Anforderung: Zugängliche Navigation | P1 | 3, 5, 8 | Theme+Plugin | – | „Zugängliche Navigation“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-NAV | geplant | offen | – |
| A29.16 | A11y-Anforderung: Zugängliche Dialoge | P1 | 3, 5, 8 | Theme+Plugin | – | „Zugängliche Dialoge“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-DIALOG | geplant | offen | – |
| A29.17 | A11y-Anforderung: Zugängliche Slideshows | P1 | 3, 5, 8 | Plugin (vereinswerk/slider) | – | „Zugängliche Slideshows“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-SLIDER | geplant | offen | – |
| A29.18 | A11y-Anforderung: Zugängliche Akkordeons | P1 | 3, 5, 8 | Theme+Plugin | – | „Zugängliche Akkordeons“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-ACCORDION-TABS | geplant | offen | – |
| A29.19 | A11y-Anforderung: Zugängliche Lightboxen | P1 | 3, 5, 8 | Theme (Core-Lightbox seit 7.0, Styling) | – | „Zugängliche Lightboxen“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-LIGHTBOX | geplant | offen | – |
| A29.20 | A11y-Anforderung: Unterstützung reduzierter Bewegung | P1 | 3, 5, 8 | Theme+Plugin | – | „Unterstützung reduzierter Bewegung“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-REDUCED-MOTION | geplant | offen | – |
| A29.21 | A11y-Anforderung: Bedienbarkeit bei starker Vergrößerung | P1 | 3, 5, 8 | Theme+Plugin | – | 400 % Zoom bzw. 320 px ohne horizontales Scrollen; Textabstände anpassbar (WCAG 1.4.12) | T-A11Y-ZOOM | geplant | offen | – |
| A29.22 | A11y-Anforderung: Vermeidung unnötiger ARIA-Attribute bei vorhandenem semantischem HTML | P1 | 3, 5, 8 | Theme+Plugin | – | „Vermeidung unnötiger ARIA-Attribute bei vorhandenem semantischem HTML“ in allen Templates × 4 Designs × 4 Breiten erfüllt | T-A11Y-TEMPLATES, T-MAN-CODE-REVIEW | geplant | offen | – |
| A29.23 | Administrationshilfe: Hinweise auf fehlende Alternativtexte | P1 | 4b | Theme (Editor-Plugin „Vereinswerk-Hilfe“) | – | „Hinweise auf fehlende Alternativtexte“ im Editor (Pre-Publish-Prüfung/Seitenleiste) verfügbar | T-E2E-PRE-PUBLISH-CHECKS, T-E2E-MEDIA-HINTS | geplant | offen | – |
| A29.24 | Administrationshilfe: Hinweise auf problematische Farbkontraste | P1 | 4b | Theme (Editor-Plugin „Vereinswerk-Hilfe“) | – | „Hinweise auf problematische Farbkontraste“ im Editor (Pre-Publish-Prüfung/Seitenleiste) verfügbar | T-E2E-PRE-PUBLISH-CHECKS | geplant | offen | – |
| A29.25 | Administrationshilfe: Hinweise auf fehlerhafte Überschriftenhierarchien | P1 | 4b | Theme (Editor-Plugin „Vereinswerk-Hilfe“) | – | „Hinweise auf fehlerhafte Überschriftenhierarchien“ im Editor (Pre-Publish-Prüfung/Seitenleiste) verfügbar | T-E2E-PRE-PUBLISH-CHECKS | geplant | offen | – |
| A29.26 | Administrationshilfe: Erläuterungen zur verständlichen Textgestaltung | P1 | 4b | Theme (Editor-Plugin „Vereinswerk-Hilfe“) | – | „Erläuterungen zur verständlichen Textgestaltung“ im Editor (Pre-Publish-Prüfung/Seitenleiste) verfügbar | T-E2E-PRE-PUBLISH-CHECKS, T-E2E-HELP | geplant | offen | – |
| A29.27 | Administrationshilfe: Hinweise zur Zugänglichkeit von PDF-Dokumenten | P1 | 4b | Theme (Editor-Plugin „Vereinswerk-Hilfe“) | – | „Hinweise zur Zugänglichkeit von PDF-Dokumenten“ im Editor (Pre-Publish-Prüfung/Seitenleiste) verfügbar | T-E2E-PRE-PUBLISH-CHECKS | geplant | offen | – |
| A29.28 | Administrationshilfe: Vorlage für eine Seite in Leichter Sprache | P1 | 5 | Theme (Patterns: Ganze Seiten) | A09.26 | „Vorlage für eine Seite in Leichter Sprache“ im Editor (Pre-Publish-Prüfung/Seitenleiste) verfügbar | T-VIS-PAGE-TEMPLATES | geplant | offen | – |
| A29.29 | Keine Accessibility-Overlays als Ersatz für saubere Barrierefreiheit | P1 | 3, 5, 8 | Prozess | – | Kein Overlay-Skript im Code oder in Empfehlungen | T-E2E-NO-EXTERNAL, T-MAN-CODE-REVIEW | geplant | offen | – |
| A29.30 | Keine Behauptung vollständiger WCAG-Konformität ohne entsprechende Prüfungen | P1 | 8, 9 | Doku (Barrierefreiheitserklärung-Vorlage) | – | Doku/Produkttexte enthalten keine ungeprüfte Konformitätsaussage | T-MAN-DOC-REVIEW | geplant | offen | – |

### A30 – Datenschutz und externe Dienste

Quelle: Projektauftrag Abschnitt 30 · 17 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A30.01 | Privacy by Design als Leitprinzip | P1 | 2, 3, 6 | Prozess | – | Datenschutzfreundliche Standards in jedem Modul (Review-Checkliste) | T-MAN-CODE-REVIEW, T-E2E-NO-EXTERNAL | geplant | in Arbeit | – |
| A30.02 | Datenschutzanforderung: Keine ungefragten externen Datenübertragungen | P1 | 2, 3, 6 | Theme+Plugin | – | „Keine ungefragten externen Datenübertragungen“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-NO-EXTERNAL | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A30.03 | Datenschutzanforderung: Keine versteckte Telemetrie | P1 | 2, 3, 6 | Theme+Plugin | – | „Keine versteckte Telemetrie“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-NO-EXTERNAL, T-MAN-CODE-REVIEW | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A30.04 | Datenschutzanforderung: Keine Trackingdienste als Standard | P1 | 2, 3, 6 | Theme+Plugin | – | „Keine Trackingdienste als Standard“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-NO-EXTERNAL | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A30.05 | Datenschutzanforderung: Lokale Schriftarten | P1 | 3 | Theme (assets/fonts) | – | „Lokale Schriftarten“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-NO-EXTERNAL | geplant | offen | – |
| A30.06 | Datenschutzanforderung: Lokale Icons | P1 | 3 | Theme (assets/icons) | – | „Lokale Icons“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-NO-EXTERNAL | geplant | offen | – |
| A30.07 | Datenschutzanforderung: Lokale Skripte und Styles | P1 | 2, 3, 6 | Theme+Plugin | – | „Lokale Skripte und Styles“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-NO-EXTERNAL | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A30.08 | Datenschutzanforderung: Datenschutzfreundliche Formulare | P1 | 6 | Plugin (Modul Formulare) | – | „Datenschutzfreundliche Formulare“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-FORM-SUBMIT, T-E2E-NO-EXTERNAL | geplant | offen | – |
| A30.09 | Datenschutzanforderung: Datenminimierung | P1 | 2, 3, 6 | Theme+Plugin | – | Standardfelder sparsam; IP-Adressen nur gehasht und kurzlebig | T-MAN-CODE-REVIEW | geplant | offen | – |
| A30.10 | Datenschutzanforderung: Konfigurierbare Löschfristen für gespeicherte Formulardaten | P1 | 6 | Plugin (Modul Formulare) | – | „Konfigurierbare Löschfristen für gespeicherte Formulardaten“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-UNIT-FORM-RETENTION | geplant | offen | – |
| A30.11 | Datenschutzanforderung: WordPress-Datenschutz-APIs berücksichtigt | P1 | 6 | Plugin (Modul Formulare) | – | Exporter/Eraser registriert; Textvorschlag über wp_add_privacy_policy_content | T-UNIT-PRIVACY-API | geplant | offen | – |
| A30.12 | Datenschutzanforderung: Keine ungefragte Einbettung externer Medien | P1 | 6 | Plugin (Modul Datenschutz-Einbettung) | – | „Keine ungefragte Einbettung externer Medien“ bei Standardkonfiguration erfüllt (0 fremde Hosts auf allen Demoseiten) | T-E2E-PRIVACY-EMBED | geplant | offen | – |
| A30.13 | YouTube, Vimeo, Kartenanbieter und andere externe Dienste standardmäßig nur über datenschutzfreundliche Platzhalter oder Links | P1 | 6 | Plugin (Modul Datenschutz-Einbettung, vereinswerk/privacy-embed) | – | Zwei-Klick-Platzhalter lokal; vor Klick 0 Anfragen an den Dienst | T-E2E-PRIVACY-EMBED, T-E2E-NO-EXTERNAL | geplant | offen | – |
| A30.14 | Externe Einbettungen ausdrücklich aktivierbar und ggf. per Einwilligung abgesichert | P1 | 6 | Plugin (Modul Datenschutz-Einbettung) | – | Einbettungsmodus pro Dienst wählbar; Einwilligung vor Laden | T-E2E-PRIVACY-EMBED | geplant | offen | – |
| A30.15 | Kompatibilität mit etablierten Consent-Management-Plugins | P1 | 6 | Plugin (Modul Datenschutz-Einbettung) | ADR-015 | Delegation an Complianz und Real Cookie Banner getestet | T-E2E-PLUGIN-COMPAT | geplant | offen | Liste wird in Phase 6 verifiziert; Borlabs kostenpflichtig, nicht in CI |
| A30.16 | Kein eigenes komplexes Cookie-Consent-System | P1 | 2, 3, 6 | Prozess | – | Kein eigenes Cookie-Banner | T-MAN-CODE-REVIEW | geplant | offen | – |
| A30.17 | Verständliche Hinweise zur notwendigen Datenschutzkonfiguration ohne rechtliche Garantie | P1 | 4b, 6 | Theme+Plugin (Admin-Shell, Bereich Datenschutz) | – | Checkliste im Bereich „Datenschutz“ mit Hinweis „keine Rechtsberatung“ | T-E2E-ADMIN-NAV, T-MAN-LEGAL-PLACEHOLDER | geplant | offen | – |

### A31 – Suchmaschinenoptimierung und Social Media

Quelle: Projektauftrag Abschnitt 31 · 17 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A31.01 | Technisch saubere Grundlage für Suchmaschinenoptimierung | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | SEO-Basis-Modul aktivierbar; Templates semantisch | T-E2E-SEO | geplant | offen | – |
| A31.02 | SEO-Anforderung: Semantische Seitenstruktur | P1 | 3 | Theme (Templates) | ADR-014 | „Semantische Seitenstruktur“ erfüllt; keine Dubletten bei aktivem SEO-Plugin | T-A11Y-HEADINGS | geplant | offen | – |
| A31.03 | SEO-Anforderung: Saubere Überschriften | P1 | 3 | Theme (Templates, Patterns) | ADR-014 | „Saubere Überschriften“ erfüllt; keine Dubletten bei aktivem SEO-Plugin | T-A11Y-HEADINGS | geplant | offen | – |
| A31.04 | SEO-Anforderung: Aussagekräftige Seitentitel | P1 | 3, 6 | Theme (title-tag) | ADR-014 | Core-Titel-Tag aktiv, Titel je Seitentyp sinnvoll | T-E2E-SEO | geplant | offen | – |
| A31.05 | SEO-Anforderung: Unterstützung kanonischer URLs | P1 | 3, 6 | Theme (Core) | ADR-014 | Core-Canonical bleibt aktiv, keine Doppelausgabe | T-E2E-SEO | geplant | offen | – |
| A31.06 | SEO-Anforderung: Unterstützung von Meta-Beschreibungen | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | Meta-Description aus Auszug nur ohne SEO-Plugin | T-E2E-SEO | geplant | offen | – |
| A31.07 | SEO-Anforderung: Unterstützung von Open Graph | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | „Unterstützung von Open Graph“ erfüllt; keine Dubletten bei aktivem SEO-Plugin | T-E2E-SEO, T-UNIT-SEO-DETECT | geplant | offen | – |
| A31.08 | SEO-Anforderung: Unterstützung von Social-Media-Vorschaubildern | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | „Unterstützung von Social-Media-Vorschaubildern“ erfüllt; keine Dubletten bei aktivem SEO-Plugin | T-E2E-SEO, T-UNIT-SEO-DETECT | geplant | offen | – |
| A31.09 | SEO-Anforderung: Kompatibilität mit XML-Sitemaps | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | Core-Sitemaps enthalten öffentliche Inhaltstypen, nie Einsendungen | T-E2E-SEO, T-SEC-SUBMISSIONS-PRIVATE | geplant | offen | – |
| A31.10 | SEO-Anforderung: Strukturierte Daten, wo sinnvoll | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | „Strukturierte Daten, wo sinnvoll“ erfüllt; keine Dubletten bei aktivem SEO-Plugin | T-UNIT-SCHEMA-JSONLD | geplant | offen | – |
| A31.11 | SEO-Anforderung: Breadcrumbs | P1 | 3, 6 | Theme+Plugin (Core-Breadcrumbs-Block seit 7.0 mit Styling, JSON-LD im SEO-Modul) | ADR-014 | „Breadcrumbs“ erfüllt; keine Dubletten bei aktivem SEO-Plugin | T-E2E-BREADCRUMBS | geplant | offen | – |
| A31.12 | SEO-Anforderung: Saubere Permalinks | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | Sprechende Slugs für Inhaltstypen; Assistent setzt Permalink-Struktur ohne Rückfrage nach Technik | T-E2E-SEO | geplant | offen | – |
| A31.13 | SEO-Anforderung: Optimierte interne Verlinkung | P1 | 3, 6 | Theme+Plugin (Ähnliche Beiträge, Breadcrumbs) | ADR-014 | Ähnliche Inhalte und Breadcrumbs verlinken intern | T-E2E-SEO | geplant | offen | – |
| A31.14 | Strukturierte Daten für Organisationen, Beiträge, Veranstaltungen und Brotkrumennavigation | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | JSON-LD valide (Schema-Validator), nur ohne SEO-Plugin | T-UNIT-SCHEMA-JSONLD | geplant | offen | – |
| A31.15 | Kompatibilität mit verbreiteten SEO-Plugins | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014, ADR-015 | Mit Yoast SEO und Rank Math keine Konflikte | T-E2E-PLUGIN-COMPAT, T-UNIT-SEO-DETECT | geplant | offen | – |
| A31.16 | Keine doppelten Meta-Tags oder konkurrierenden strukturierten Daten | P1 | 3, 6 | Plugin (Modul SEO-Basis) | ADR-014 | Bei erkanntem SEO-Plugin gibt Vereinswerk keine OG/JSON-LD aus | T-UNIT-SEO-DETECT, T-E2E-SEO | geplant | offen | – |
| A31.17 | Keine unnötige vollständige Kopie eines etablierten SEO-Plugins | P1 | 3, 6 | Prozess | ADR-014 | Nur Basisfunktionen; keine Analyse-/Keyword-Funktionen | T-MAN-CODE-REVIEW | geplant | offen | – |

### A32 – Performance

Quelle: Projektauftrag Abschnitt 32 · 18 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A32.01 | Schnell und ressourcenschonend trotz umfangreichem Funktionsangebot | P1 | 2–8 | Theme+Plugin | ADR-008 | Budgets aus Plan §16 auf allen Demoseiten × 4 Designs erfüllt | T-PERF-LIGHTHOUSE, T-PERF-BUDGET-ASSETS | geplant | offen | – |
| A32.02 | Performance-Anforderung: Modulare CSS- und JavaScript-Dateien | P1 | 2–8 | Theme+Plugin | ADR-008 | „Modulare CSS- und JavaScript-Dateien“ umgesetzt und durch Messung belegt | T-PERF-CONDITIONAL-ASSETS | geplant | offen | – |
| A32.03 | Performance-Anforderung: Bedarfsabhängiges Laden von Ressourcen | P1 | 2–8 | Theme+Plugin | ADR-008 | „Bedarfsabhängiges Laden von Ressourcen“ umgesetzt und durch Messung belegt | T-PERF-CONDITIONAL-ASSETS | geplant | offen | – |
| A32.04 | Performance-Anforderung: Keine unnötigen JavaScript-Bibliotheken | P1 | 2–8 | Theme+Plugin | ADR-008 | JS < 30 kB auf Seiten ohne interaktive Blöcke; keine jQuery-/Slider-Bibliotheken | T-PERF-BUDGET-ASSETS | geplant | offen | – |
| A32.05 | Performance-Anforderung: Möglichst native Browserfunktionen | P1 | 2–8 | Theme+Plugin | ADR-008 | dialog, details, Scroll Snap, IntersectionObserver statt Bibliotheken | T-MAN-CODE-REVIEW | geplant | offen | – |
| A32.06 | Performance-Anforderung: Responsive Bildgrößen | P1 | 2–8 | Theme+Plugin | ADR-008 | „Responsive Bildgrößen“ umgesetzt und durch Messung belegt | T-PERF-IMAGES | geplant | offen | – |
| A32.07 | Performance-Anforderung: Sinnvolles Lazy Loading | P1 | 2–8 | Theme+Plugin | ADR-008 | „Sinnvolles Lazy Loading“ umgesetzt und durch Messung belegt | T-PERF-IMAGES | geplant | offen | – |
| A32.08 | Performance-Anforderung: Optimierung des Hero-Bildes | P1 | 2–8 | Theme+Plugin | ADR-008 | Erstes Bild fetchpriority="high", nicht lazy, korrekte sizes | T-PERF-HERO-IMAGE | geplant | offen | – |
| A32.09 | Performance-Anforderung: Vermeidung von Layoutverschiebungen | P1 | 2–8 | Theme+Plugin | ADR-008 | CLS < 0,1 auf allen Demoseiten | T-PERF-LIGHTHOUSE | geplant | offen | – |
| A32.10 | Performance-Anforderung: Effiziente Datenbankabfragen | P1 | 2–8 | Theme+Plugin | ADR-008 | „Effiziente Datenbankabfragen“ umgesetzt und durch Messung belegt | T-PERF-QUERIES | geplant | offen | – |
| A32.11 | Performance-Anforderung: Nutzung geeigneter WordPress-Caching-Mechanismen | P1 | 2–8 | Theme+Plugin | ADR-008 | Transients/Objekt-Cache für berechnete Daten; Meta-Cache-Priming | T-PERF-QUERIES | geplant | offen | – |
| A32.12 | Performance-Anforderung: Kompatibilität mit verbreiteten Caching-Lösungen | P1 | 2–8 | Theme+Plugin | ADR-008 | „Kompatibilität mit verbreiteten Caching-Lösungen“ umgesetzt und durch Messung belegt | T-PERF-CACHE, T-E2E-FORM-CACHE | geplant | offen | – |
| A32.13 | Performance-Anforderung: Keine unnötigen externen Anfragen | P1 | 2–8 | Theme+Plugin | ADR-008 | „Keine unnötigen externen Anfragen“ umgesetzt und durch Messung belegt | T-E2E-NO-EXTERNAL | geplant | offen | – |
| A32.14 | Performance-Anforderung: Optimierte Schriftdateien | P1 | 2–8 | Theme+Plugin | ADR-008 | Max. 2 Familien/4 Dateien, woff2, Subset Latin/Latin-Ext, font-display: swap, Preload | T-PERF-FONTS | geplant | offen | – |
| A32.15 | Performance-Anforderung: Minimale Abhängigkeiten | P1 | 2–8 | Theme+Plugin | ADR-008 | Jede Abhängigkeit im Lizenzregister mit Begründung | T-PERF-BUDGET-ASSETS, T-UNIT-LICENSE-REGISTER | geplant | offen | – |
| A32.16 | Orientierung an den Core Web Vitals | P1 | 2–8 | Theme+Plugin | ADR-008 | LCP < 2,5 s, CLS < 0,1, INP < 200 ms (Feldziel), Lighthouse ≥ 90 (mobil) | T-PERF-LIGHTHOUSE | geplant | offen | – |
| A32.17 | Reproduzierbares Performance-Testverfahren mit repräsentativen Demoseiten und dokumentierter Testumgebung | P1 | 2, 8 | Build/CI (Lighthouse CI); Doku (docs/tests/performance.md) | ADR-008 | Lighthouse CI gegen wp-env mit festen Demoinhalten; Umgebung dokumentiert | T-PERF-LIGHTHOUSE | geplant | offen | – |
| A32.18 | Nicht auf jeder Seite sämtliche Funktionen und Ressourcen laden | P1 | 2–8 | Theme+Plugin | ADR-008 | Asset-Inventar je Seite zeigt nur benötigte Block-Assets | T-PERF-CONDITIONAL-ASSETS | geplant | offen | – |

### A33 – Sicherheit

Quelle: Projektauftrag Abschnitt 33 · 18 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A33.01 | Aktuelle WordPress-Sicherheitsstandards konsequent umgesetzt | P1 | 2–8 | Theme+Plugin | – | PHPCS-Security-Sniffs und PHPStan ohne Befund; Audit ohne offene kritische/hohe Befunde | T-SEC-STATIC, T-MAN-SEC-AUDIT | geplant | offen | – |
| A33.02 | Sicherheitsanforderung: Eingabevalidierung | P1 | 2–8 | Theme+Plugin | – | „Eingabevalidierung“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-UNIT-REGISTRY, T-UNIT-FORM-VALIDATION | geplant | offen | – |
| A33.03 | Sicherheitsanforderung: Sanitizing | P1 | 2–8 | Theme+Plugin | – | „Sanitizing“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-UNIT-REGISTRY, T-SEC-STATIC | geplant | offen | – |
| A33.04 | Sicherheitsanforderung: Kontextbezogenes Escaping | P1 | 2–8 | Theme+Plugin | – | „Kontextbezogenes Escaping“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-UNIT-ESCAPING, T-SEC-XSS | geplant | offen | – |
| A33.05 | Sicherheitsanforderung: Nonces und CSRF-Schutz | P1 | 2–8 | Theme+Plugin | – | „Nonces und CSRF-Schutz“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-NONCE-CSRF | geplant | offen | – |
| A33.06 | Sicherheitsanforderung: Berechtigungsprüfungen | P1 | 2–8 | Theme+Plugin | – | „Berechtigungsprüfungen“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-CAPS | geplant | offen | – |
| A33.07 | Sicherheitsanforderung: Absicherung von REST-API-Endpunkten | P1 | 2–8 | Theme+Plugin | – | „Absicherung von REST-API-Endpunkten“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-REST-PERMISSIONS | geplant | offen | – |
| A33.08 | Sicherheitsanforderung: Sichere Datei-Uploads | P1 | 2–8 | Theme+Plugin | – | „Sichere Datei-Uploads“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-UPLOAD | geplant | offen | Keine Datei-Uploads in öffentlichen Formularen in 1.0 (ADR-006) |
| A33.09 | Sicherheitsanforderung: Kontrolle zulässiger Dateitypen | P1 | 2–8 | Theme+Plugin | – | „Kontrolle zulässiger Dateitypen“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-UPLOAD | geplant | offen | – |
| A33.10 | Sicherheitsanforderung: Schutz vor XSS | P1 | 2–8 | Theme+Plugin | – | „Schutz vor XSS“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-XSS | geplant | offen | – |
| A33.11 | Sicherheitsanforderung: Schutz vor SQL-Injection | P1 | 2–8 | Theme+Plugin | – | „Schutz vor SQL-Injection“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-SQLI | geplant | offen | – |
| A33.12 | Sicherheitsanforderung: Schutz vor unberechtigten Datenänderungen | P1 | 2–8 | Theme+Plugin | – | „Schutz vor unberechtigten Datenänderungen“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-CAPS, T-E2E-CONCURRENCY | geplant | offen | – |
| A33.13 | Sicherheitsanforderung: Keine sensiblen Daten in öffentlich zugänglichen Schnittstellen | P1 | 2–8 | Theme+Plugin | – | „Keine sensiblen Daten in öffentlich zugänglichen Schnittstellen“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-SUBMISSIONS-PRIVATE, T-SEC-PERSON-DATA | geplant | offen | – |
| A33.14 | Sicherheitsanforderung: Keine hartcodierten Zugangsdaten | P1 | 2–8 | Theme+Plugin | – | „Keine hartcodierten Zugangsdaten“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-SECRETS | geplant | offen | – |
| A33.15 | Sicherheitsanforderung: Keine ungeprüfte Ausführung importierter Inhalte | P1 | 2–8 | Theme+Plugin | – | „Keine ungeprüfte Ausführung importierter Inhalte“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-IMPORT | geplant | offen | – |
| A33.16 | Sicherheitsanforderung: Sichere Standardkonfiguration | P1 | 2–8 | Theme+Plugin | – | „Sichere Standardkonfiguration“ in allen Eingabe-/Ausgabepfaden umgesetzt und per Test belegt | T-SEC-DEFAULTS | geplant | offen | – |
| A33.17 | Umfassender Security-Audit vor einer stabilen Veröffentlichung | P1 | 8 | Prozess | – | Audit aller Eingabepfade (OWASP + WP-Checkliste) abgeschlossen | T-MAN-SEC-AUDIT | geplant | offen | – |
| A33.18 | Gefundene Schwachstellen und deren Behebung dokumentiert | P1 | 8 | Doku (docs/sicherheit/audit-1.0.md, SECURITY.md) | – | Auditbericht mit Befunden, Bewertung und Behebung; Meldeweg in SECURITY.md | T-MAN-SEC-AUDIT | geplant | offen | – |

### A34 – Benutzerrollen und redaktionelle Pflege

Quelle: Projektauftrag Abschnitt 34 · 21 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A34.01 | Pflege durch mehrere Vereinsmitglieder | P1 | 4b | Theme+Plugin (Capability-Matrix) | Q3 | Mehrere Benutzer arbeiten parallel ohne stilles Überschreiben | T-E2E-CONCURRENCY | geplant | offen | – |
| A34.02 | Klare Trennung zwischen technischer Administration und redaktioneller Bearbeitung | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Redaktion sieht/erreicht keine technischen Bereiche (serverseitig geprüft) | T-E2E-ADMIN-ROLES, T-SEC-CAPS | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A34.03 | Vorhandene WordPress-Rollen nutzen und nur notwendige Berechtigungen ergänzen | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Keine neuen Rollen; eigene Capabilities je Inhaltstyp; Filter vereinswerk_capability_map | T-UNIT-CAPABILITIES | geplant | offen | – |
| A34.04 | Administrator: Design ändern | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Administrator darf „Design ändern“; andere Rollen nicht (serverseitig geprüft) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A34.05 | Administrator: Globale Einstellungen | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Administrator darf „Globale Einstellungen“; andere Rollen nicht (serverseitig geprüft) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A34.06 | Administrator: Benutzerverwaltung | P1 | 2, 6 | Theme+Plugin (Core-Rollen) | – | Administrator darf „Benutzerverwaltung“; andere Rollen nicht (serverseitig geprüft) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | WordPress-Standard |
| A34.07 | Administrator: Technische Einstellungen | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Administrator darf „Technische Einstellungen“; andere Rollen nicht (serverseitig geprüft) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.08 | Administrator: Import und Export | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Administrator darf „Import und Export“; andere Rollen nicht (serverseitig geprüft) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.09 | Administrator: Plugins und Updates | P1 | 2, 6 | Theme+Plugin (Core-Rollen) | – | Administrator darf „Plugins und Updates“; andere Rollen nicht (serverseitig geprüft) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | WordPress-Standard |
| A34.10 | Redaktion: Seiteninhalte bearbeiten | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Rolle Redakteur darf „Seiteninhalte bearbeiten“, aber keine Gestaltung/Technik | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.11 | Redaktion: Beiträge veröffentlichen | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Rolle Redakteur darf „Beiträge veröffentlichen“, aber keine Gestaltung/Technik | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.12 | Redaktion: Projekte verwalten | P1 | 6 | Theme+Plugin (Capability-Matrix) | A18.01 | Rolle Redakteur darf „Projekte verwalten“, aber keine Gestaltung/Technik | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.13 | Redaktion: Veranstaltungen verwalten | P1 | 6 | Theme+Plugin (Capability-Matrix) | A20.01 | Rolle Redakteur darf „Veranstaltungen verwalten“, aber keine Gestaltung/Technik | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.14 | Redaktion: Bilder hochladen | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Rolle Redakteur darf „Bilder hochladen“, aber keine Gestaltung/Technik | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.15 | Redaktion: Team und Partner bearbeiten | P1 | 6 | Theme+Plugin (Capability-Matrix) | A21.01, A22.01 | Rolle Redakteur darf „Team und Partner bearbeiten“, aber keine Gestaltung/Technik | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.16 | Eingeschränkte Redaktion: Zugewiesene Inhalte bearbeiten | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Autor/Mitarbeiter: „Zugewiesene Inhalte bearbeiten“ wie in der Capability-Matrix (Plan §17) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.17 | Eingeschränkte Redaktion: Entwürfe erstellen | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Autor/Mitarbeiter: „Entwürfe erstellen“ wie in der Capability-Matrix (Plan §17) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.18 | Eingeschränkte Redaktion: Bilder hochladen, sofern erlaubt | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Autor/Mitarbeiter: „Bilder hochladen, sofern erlaubt“ wie in der Capability-Matrix (Plan §17) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | geplant | offen | – |
| A34.19 | Eingeschränkte Redaktion: Keine Änderungen am globalen Design | P1 | 2, 6 | Theme+Plugin (Capability-Matrix) | – | Autor/Mitarbeiter: „Keine Änderungen am globalen Design“ wie in der Capability-Matrix (Plan §17) | T-SEC-CAPS, T-E2E-ADMIN-ROLES | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A34.20 | Schutz wichtiger Layoutstrukturen durch Block-Locking und Content-only-Editing | P1 | 5 | Theme (Patterns, Templates) | – | Seitenvorlagen setzen contentOnly; Entsperren nur im Expertenmodus | T-E2E-LOCKING | geplant | offen | – |
| A34.21 | Redakteure bearbeiten Texte und Bilder, ohne versehentlich das Seitenlayout zu zerstören | P1 | 5 | Theme (Patterns, Einsteigermodus) | – | Als Redakteur keine Strukturänderung an gesperrten Abschnitten möglich | T-E2E-LOCKING, T-USER-19 | geplant | offen | – |

### A35 – Vorschau und Schutz vor Fehlbedienung

Quelle: Projektauftrag Abschnitt 35 · 13 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A35.01 | Möglichst sichere Bearbeitungsumgebung | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Kein Nutzerszenario führt zu Datenverlust | T-USER-11, T-USER-19 | geplant | offen | – |
| A35.02 | Schutzanforderung: Designvorschau vor Aktivierung | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Vorschau jedes Designs ohne Aktivierung und ohne Änderung der veröffentlichten Seite | T-E2E-DESIGN-PREVIEW, T-SEC-PREVIEW | geplant | offen | – |
| A35.03 | Schutzanforderung: Vorschau unveröffentlichter Inhalte | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Native Vorschau für Entwürfe aus Seitenaufbau und Cockpit erreichbar | T-E2E-PREVIEW-UNPUBLISHED | geplant | offen | – |
| A35.04 | Schutzanforderung: Verständliche Warnungen | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Warnungen in Klartext mit Folgen und Ausweg (Textreview) | T-MAN-TEXT-REVIEW | geplant | offen | – |
| A35.05 | Schutzanforderung: Bestätigungsdialoge bei Löschaktionen | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Jede Löschaktion fragt mit Klartext-Folgen nach; Abbrechen ist Standard | T-E2E-ADMIN-SAVE, T-A11Y-DIALOG | geplant | offen | – |
| A35.06 | Schutzanforderung: Nutzung der nativen WordPress-Revisionsfunktionen | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Revisionen für Seiten, Beiträge und alle Inhaltstypen aktiv; keine eigene Versionierung von Inhalten | T-E2E-REVISIONS | geplant | offen | – |
| A35.07 | Schutzanforderung: Wiederherstellung vorheriger Inhaltsversionen | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Frühere Version über „Frühere Version wiederherstellen“ mit Datum, Autor, Vorschau wiederherstellbar | T-E2E-REVISIONS, T-USER-11 | geplant | offen | – |
| A35.08 | Schutzanforderung: Sicherung globaler Gestaltungseinstellungen | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Bei jedem Veröffentlichen Revision bzw. Einstellungs-Backup („Gestaltungsversionen“) | T-UNIT-BACKUP-SETTINGS, T-E2E-REVISIONS | geplant | offen | – |
| A35.09 | Schutzanforderung: Rücksetzen einzelner Einstellungsbereiche | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Bereich (z. B. Kopfbereich) nach Rückfrage auf Standard; andere Bereiche unverändert | T-E2E-ADMIN-RESET-SETTING | geplant | offen | – |
| A35.10 | Schutzanforderung: Warnung vor Verlust ungespeicherter Änderungen | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Verlassen/Routenwechsel mit ungespeicherten Änderungen löst Warnung aus | T-E2E-ADMIN-SAVE | geplant | offen | – |
| A35.11 | Schutzanforderung: Keine ungefragte Veröffentlichung | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Assistenten, Importe und Entwürfe veröffentlichen nur nach ausdrücklicher Wahl | T-E2E-PUBLISH-GUARD, T-E2E-DRAFT-PUBLISH | geplant | offen | – |
| A35.12 | Schutzanforderung: Keine ungefragte Löschung bestehender Inhalte | P1 | 4b | Theme (Design-Manager, Admin-Shell) | – | Keine Funktion löscht vorhandene Inhalte ohne Bestätigung; Papierkorb statt endgültig | T-E2E-PUBLISH-GUARD | geplant | offen | – |
| A35.13 | Besonders kritische Aktionen eindeutig gekennzeichnet | P1 | 4b | Theme (packages/admin-ui) | E05.01 | Destruktive Aktionen rot, räumlich getrennt, mit Klartext-Folgen im Dialog | T-VIS-ADMIN, T-MAN-UX-REVIEW | geplant | offen | – |

### A36 – Import, Export und Übertragbarkeit

Quelle: Projektauftrag Abschnitt 36 · 14 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A36.01 | Sichere Werkzeuge zur Übertragung von Gestaltungseinstellungen | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | Export/Import unter „Webseite verwalten“ › Import und Export | T-E2E-IMPORT-EXPORT, T-SEC-IMPORT | geplant | offen | – |
| A36.02 | Funktion: Export der Theme-Einstellungen | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | „Export der Theme-Einstellungen“ verfügbar, Format versioniert (schema_version, Prüfsumme) | T-E2E-IMPORT-EXPORT, T-UNIT-EXPORT-FORMAT | geplant | offen | – |
| A36.03 | Funktion: Import der Theme-Einstellungen | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | „Import der Theme-Einstellungen“ verfügbar, Format versioniert (schema_version, Prüfsumme) | T-E2E-IMPORT-EXPORT, T-UNIT-EXPORT-FORMAT, T-UNIT-IMPORT-VALIDATION | geplant | offen | – |
| A36.04 | Funktion: Export einzelner Designkonfigurationen | P1 | 7 | Theme (Werkzeuge, Design-Export) | – | „Export einzelner Designkonfigurationen“ verfügbar, Format versioniert (schema_version, Prüfsumme) | T-E2E-IMPORT-EXPORT, T-UNIT-EXPORT-FORMAT | geplant | offen | – |
| A36.05 | Funktion: Import einzelner Designkonfigurationen | P1 | 7 | Theme (Werkzeuge, Design-Export) | – | „Import einzelner Designkonfigurationen“ verfügbar, Format versioniert (schema_version, Prüfsumme) | T-E2E-IMPORT-EXPORT, T-UNIT-EXPORT-FORMAT, T-UNIT-IMPORT-VALIDATION | geplant | offen | – |
| A36.06 | Funktion: Export wiederverwendbarer Block-Patterns | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | „Export wiederverwendbarer Block-Patterns“ verfügbar, Format versioniert (schema_version, Prüfsumme) | T-E2E-IMPORT-EXPORT, T-UNIT-EXPORT-FORMAT | geplant | offen | – |
| A36.07 | Funktion: Import wiederverwendbarer Block-Patterns | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | „Import wiederverwendbarer Block-Patterns“ verfügbar, Format versioniert (schema_version, Prüfsumme) | T-E2E-IMPORT-EXPORT, T-UNIT-EXPORT-FORMAT, T-UNIT-IMPORT-VALIDATION | geplant | offen | – |
| A36.08 | Funktion: Optionaler Import von Demoinhalten | P1 | 7 | Plugin (Modul Demo) | A37.20 | „Optionaler Import von Demoinhalten“ verfügbar, Format versioniert (schema_version, Prüfsumme) | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A36.09 | Funktion: Sicherung vor umfangreichen Einstellungsänderungen | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | Automatisches Einstellungs-Backup vor Import (letzte 10 behalten) | T-UNIT-BACKUP-SETTINGS | geplant | offen | – |
| A36.10 | Versionierte und validierte Importformate | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | JSON gegen versioniertes Schema; ungültige Dateien mit verständlicher Meldung abgelehnt | T-UNIT-IMPORT-VALIDATION | geplant | offen | – |
| A36.11 | Import überschreibt vorhandene Inhalte oder Einstellungen nicht ungefragt | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | Diff-Vorschau pro Bereich mit „Übernehmen / Überspringen / Zusammenführen“ | T-E2E-IMPORT-EXPORT | geplant | offen | – |
| A36.12 | Importdateien können keinen ausführbaren Programmcode einschleusen | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | Kein unserialize; Pattern-Markup durch wp_kses_post + Block-Parser; kein PHP/JS | T-SEC-IMPORT | geplant | offen | – |
| A36.13 | Vollständige Website-Migrationen über etablierte WordPress-Migrationslösungen | P1 | 9 | Doku (Administratorhandbuch) | – | Handbuch verweist auf etablierte Migrations-Plugins (keine Abhängigkeit) | T-MAN-DOC-REVIEW | geplant | offen | – |
| A36.14 | Kein konkurrierendes vollständiges Server-Backup-System | P1 | 7 | Prozess | – | Nur gezielte Sicherung eigener Einstellungen/Migrationsdaten | T-MAN-CODE-REVIEW | geplant | offen | – |

### A37 – Demoinhalte

Quelle: Projektauftrag Abschnitt 37 · 21 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A37.01 | Vollständig gestaltete Demo für jedes Design | P1 | 7 | Plugin (Modul Demo) | ADR-011 | 4 Demo-Sets importierbar und als vollständige Webseiten abgenommen (Q6) | T-E2E-DEMO-IMPORT, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A37.02 | Demos präsentieren die Möglichkeiten des Themes überzeugend | P1 | 7 | Plugin (Modul Demo) | ADR-011 | Designbewertung (Q6) „Gesamteindruck“ mindestens gut | T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A37.03 | Demoinhalt: Beispielverein | P1 | 7 | Plugin (Modul Demo) | ADR-011 | „Beispielverein“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.04 | Demoinhalt: Vollständig gestaltete Startseite | P1 | 7 | Plugin (Modul Demo) | ADR-011 | „Vollständig gestaltete Startseite“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.05 | Demoinhalt: Über-uns-Seite | P1 | 7 | Plugin (Modul Demo) | ADR-011 | „Über-uns-Seite“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.06 | Demoinhalt: Förderprojekte | P1 | 7 | Plugin (Modul Demo) | A18.01 | „Förderprojekte“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.07 | Demoinhalt: Aktuelle Beiträge | P1 | 7 | Plugin (Modul Demo) | ADR-011 | „Aktuelle Beiträge“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.08 | Demoinhalt: Veranstaltungen | P1 | 7 | Plugin (Modul Demo) | A20.01 | „Veranstaltungen“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.09 | Demoinhalt: Vorstand | P1 | 7 | Plugin (Modul Demo) | A21.01 | „Vorstand“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.10 | Demoinhalt: Partner | P1 | 7 | Plugin (Modul Demo) | A22.01 | „Partner“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.11 | Demoinhalt: Spendenseite | P1 | 7 | Plugin (Modul Demo) | A23.01 | „Spendenseite“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.12 | Demoinhalt: Mitgliedschaftsseite | P1 | 7 | Plugin (Modul Demo) | A24.01 | „Mitgliedschaftsseite“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.13 | Demoinhalt: Kontaktseite | P1 | 7 | Plugin (Modul Demo) | A25.01 | „Kontaktseite“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.14 | Demoinhalt: Beispielgalerien | P1 | 7 | Plugin (Modul Demo) | ADR-011 | „Beispielgalerien“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.15 | Demoinhalt: FAQ | P1 | 7 | Plugin (Modul Demo) | ADR-011 | „FAQ“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.16 | Demoinhalt: Downloadbereich | P1 | 7 | Plugin (Modul Demo) | A26.05 | „Downloadbereich“ in jedem Demo-Set enthalten und als Beispiel gekennzeichnet | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.17 | Separate Demo für Design 4 nahe an Layout und Erscheinungsbild von „Wir mittendrin“ | P1 | 7 | Plugin (Modul Demo) | A04.61 | Tradition-Demo folgt der Referenzstruktur, Medien als gekennzeichnete Platzhalter | T-VIS-SITE-TRADITION, T-MAN-TRAD-REVIEW | geplant | offen | – |
| A37.18 | Ausschließlich rechtmäßig nutzbare Demomedien | P1 | 7 | Plugin (Modul Demo) | ADR-011 | Nur CC0 oder selbst erstellt; jede Datei im Lizenzregister | T-UNIT-LICENSE-REGISTER, T-MAN-DEMO-REVIEW | geplant | offen | – |
| A37.19 | Alle Platzhalter und Beispieldaten eindeutig gekennzeichnet | P1 | 7 | Plugin (Modul Demo) | ADR-011 | Kennzeichnung „Beispiel“ in Inhalt und Admin-Liste | T-MAN-DEMO-REVIEW | geplant | offen | – |
| A37.20 | Demoimport optional | P1 | 7 | Plugin (Modul Demo) | ADR-011 | Assistent und Werkzeuge bieten Import an, nie automatisch | T-E2E-WIZARD, T-E2E-DEMO-IMPORT | geplant | offen | – |
| A37.21 | Demoinhalte getrennt identifizierbar und gezielt entfernbar | P1 | 7 | Plugin (Modul Demo) | Q2, ADR-021 | Kennzeichnung _vereinswerk_demo an Beiträgen, Begriffen und Medien; Entfernen per Werkzeug | T-E2E-DEMO-REMOVE, T-UNIT-DEMO-FINGERPRINT | geplant | offen | – |

### A38 – Migration der bestehenden Webseite

Quelle: Projektauftrag Abschnitt 38 · 17 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A38.01 | Spätere Migration der Referenzwebseite von TYPO3 nach WordPress vorbereiten | P1 | 1b, 7 | Doku (docs/migration/) | – | Inventar, Strukturvorschlag und URL-Mapping liegen vor; Umsetzung auf Staging in Phase 7 | T-MAN-MIGRATION | geplant | in Arbeit | – |
| A38.02 | Bestandsaufnahme der öffentlich zugänglichen Seiten, Inhalte und vorhandenen URLs | P1 | 1b | Doku (docs/migration/) | – | docs/migration/bestand.csv mit URL, Titel, Seitentyp, Bildern, Dokumenten, Links, HTTP-Status | – | – | umgesetzt | Nur öffentlicher, schonender Crawl |
| A38.03 | Dokumentiert: Alte Seitenstruktur | P1 | 1b | Doku (docs/migration/) | – | „Alte Seitenstruktur“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.04 | Dokumentiert: Vorgeschlagene neue Seitenstruktur | P1 | 1b | Doku (docs/migration/) | – | „Vorgeschlagene neue Seitenstruktur“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.05 | Dokumentiert: Zuordnung alter und neuer Seiten | P1 | 1b | Doku (docs/migration/) | – | „Zuordnung alter und neuer Seiten“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.06 | Dokumentiert: Vorhandene Bilder | P1 | 1b | Doku (docs/migration/) | – | „Vorhandene Bilder“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.07 | Dokumentiert: Vorhandene Dokumente | P1 | 1b | Doku (docs/migration/) | – | „Vorhandene Dokumente“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.08 | Dokumentiert: Benötigte Originalressourcen | P1 | 1b | Doku (docs/migration/) | – | „Benötigte Originalressourcen“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | Logo, Bilder, PDFs, Schriftlizenz muss der Verein bereitstellen |
| A38.09 | Dokumentiert: Möglicherweise veraltete Inhalte | P1 | 1b | Doku (docs/migration/) | – | „Möglicherweise veraltete Inhalte“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.10 | Dokumentiert: Fehlende Informationen | P1 | 1b | Doku (docs/migration/) | – | „Fehlende Informationen“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.11 | Dokumentiert: Erforderliche Weiterleitungen | P1 | 1b | Doku (docs/migration/) | – | „Erforderliche Weiterleitungen“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | Umsetzung über Plugin „Redirection“ (CSV) oder Serverregel; kein eigenes Modul |
| A38.12 | Dokumentiert: Technische Abhängigkeiten | P1 | 1b | Doku (docs/migration/) | – | „Technische Abhängigkeiten“ in docs/migration/ dokumentiert (Quelle: öffentlicher Crawl) | – | – | umgesetzt | – |
| A38.13 | Mapping-Tabelle für alte und neue URLs | P1 | 1b, 7 | Doku (docs/migration/) | – | docs/migration/url-mapping.csv (alt → neu → 301), auf Staging geprüft | T-MAN-MIGRATION | geplant | in Arbeit | – |
| A38.14 | Migration ohne Änderung der bisherigen Live-Webseite vorbereiten | P1 | 1b, 7 | Prozess | – | Nur lesender Zugriff; keine Formularabsendungen, keine Logins, niedrige Anfragerate | T-MAN-MIGRATION | geplant | in Arbeit | – |
| A38.15 | Separate Entwicklungs- oder Staging-Installation verwenden | P1 | 7 | Build/CI (wp-env, Staging) | – | Migration ausschließlich auf wp-env bzw. vom Verein bereitgestellter Staging-Instanz | T-MAN-MIGRATION | geplant | offen | – |
| A38.16 | Automatische Übernahme nicht öffentlicher Inhalte nur mit bereitgestellten Zugängen und Berechtigungen | P1 | 7 | Prozess | – | Ohne Zugänge keine Übernahme; Zugänge dokumentiert | T-MAN-MIGRATION | geplant | offen | Zugänge muss der Verein bereitstellen |
| A38.17 | Keine dauerhafte Abhängigkeit des Themes von der TYPO3-Installation | P1 | 7 | Theme+Plugin | – | Keine Laufzeitzugriffe auf TYPO3/Referenzseite | T-E2E-NO-EXTERNAL, T-MAN-CODE-REVIEW | geplant | offen | – |

### A39 – Integrierte Hilfe

Quelle: Projektauftrag Abschnitt 39 · 16 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A39.01 | Hilfe als wesentlicher Produktbestandteil, nicht erst am Ende ergänzt | P1 | 2–9 | Prozess | – | Definition of Done jeder Funktion enthält Hilfetext und Doku-Kapitel (Plan §21) | T-MAN-HELP-REVIEW, T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A39.02 | Einführung je Einstellungsseite: Was kann ich hier einstellen? | P1 | 4b | Theme (Hilfe-System, Einstellungs-Registry) | – | Jede Einstellungsseite beantwortet „Was kann ich hier einstellen?“ | T-UNIT-HELP-INDEX, T-MAN-HELP-REVIEW | geplant | offen | – |
| A39.03 | Einführung je Einstellungsseite: Welche Auswirkungen hat eine Änderung? | P1 | 4b | Theme (Hilfe-System, Einstellungs-Registry) | – | Jede Einstellungsseite beantwortet „Welche Auswirkungen hat eine Änderung?“ | T-UNIT-HELP-INDEX, T-MAN-HELP-REVIEW | geplant | offen | – |
| A39.04 | Einführung je Einstellungsseite: Welche Einstellung wird empfohlen? | P1 | 4b | Theme (Hilfe-System, Einstellungs-Registry) | – | Jede Einstellungsseite beantwortet „Welche Einstellung wird empfohlen?“ | T-UNIT-HELP-INDEX, T-MAN-HELP-REVIEW | geplant | offen | – |
| A39.05 | Einführung je Einstellungsseite: Wo wird die Änderung auf der Webseite sichtbar? | P1 | 4b | Theme (Hilfe-System, Einstellungs-Registry) | E05.04 | Jede Einstellungsseite beantwortet „Wo wird die Änderung auf der Webseite sichtbar?“ | T-UNIT-HELP-INDEX, T-MAN-HELP-REVIEW | geplant | offen | – |
| A39.06 | Einführung je Einstellungsseite: Wie kann ich die Änderung rückgängig machen? | P1 | 4b | Theme (Hilfe-System, Einstellungs-Registry) | – | Jede Einstellungsseite beantwortet „Wie kann ich die Änderung rückgängig machen?“ | T-UNIT-HELP-INDEX, T-MAN-HELP-REVIEW | geplant | offen | – |
| A39.07 | Hilfe-Ergänzung: Kontextbezogene Hilfe | P1 | 4b | Theme+Plugin (Hilfe-System) | – | „Kontextbezogene Hilfe“ im Hilfe-System verfügbar und per E2E belegt | T-E2E-HELP | geplant | offen | – |
| A39.08 | Hilfe-Ergänzung: Kurze Schritt-für-Schritt-Anleitungen | P1 | 4b | Theme+Plugin (Hilfe-System) | – | „Kurze Schritt-für-Schritt-Anleitungen“ im Hilfe-System verfügbar und per E2E belegt | T-E2E-HELP | geplant | offen | – |
| A39.09 | Hilfe-Ergänzung: Visuelle Beispiele | P1 | 4b | Theme+Plugin (Hilfe-System) | – | „Visuelle Beispiele“ im Hilfe-System verfügbar und per E2E belegt | T-E2E-HELP | geplant | offen | – |
| A39.10 | Hilfe-Ergänzung: Verlinkungen zu passenden Handbuchkapiteln | P1 | 4b | Theme+Plugin (Hilfe-System) | – | help_anchor jeder Einstellung führt zum passenden Kapitel | T-E2E-HELP | geplant | offen | – |
| A39.11 | Hilfe-Ergänzung: Suchfunktion innerhalb der Hilfe | P1 | 4b | Theme+Plugin (Hilfe-System) | – | „Suchfunktion innerhalb der Hilfe“ im Hilfe-System verfügbar und per E2E belegt | T-E2E-HELP | geplant | offen | – |
| A39.12 | Hilfe-Ergänzung: Hinweise auf häufige Fehler | P1 | 4b | Theme+Plugin (Hilfe-System) | – | „Hinweise auf häufige Fehler“ im Hilfe-System verfügbar und per E2E belegt | T-E2E-HELP | geplant | offen | – |
| A39.13 | Hilfe-Ergänzung: Verständliche Begriffe | P1 | 4b | Theme+Plugin (Hilfe-System) | – | „Verständliche Begriffe“ im Hilfe-System verfügbar und per E2E belegt | T-MAN-TEXT-REVIEW | geplant | offen | – |
| A39.14 | Hilfe-Ergänzung: Optional einblendbare Einführungshinweise | P1 | 4b | Theme+Plugin (Hilfe-System) | – | Hinweis-Tour optional, abschaltbar, merkt sich den Zustand | T-E2E-HELP | geplant | offen | – |
| A39.15 | Hilfetexte nach dem Vorbild „Höhe des Kopfbereichs“ (Nutzen und Wirkung statt Technik) | P1 | 4b | Theme+Plugin (Hilfe-System) | – | Textreview: Hilfetexte in Du-Form, beschreiben Wirkung und Empfehlung | T-MAN-TEXT-REVIEW | geplant | offen | – |
| A39.16 | Technische Bezeichnungen nur ergänzend angezeigt | P1 | 4b | Theme+Plugin (Hilfe-System) | – | Fachbegriff höchstens als Zusatz in Klammern | T-MAN-TEXT-REVIEW | geplant | offen | – |

### A40 – Dokumentation

Quelle: Projektauftrag Abschnitt 40 · 47 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A40.01 | Vollständige deutschsprachige Dokumentation | P1 | 9 | Doku | – | Anwender-, Administrator- und Entwicklerhandbuch vollständig (Review) | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.02 | Anwenderhandbuch für Personen ohne technische Vorkenntnisse | P1 | 9 | Doku (docs/anwender/) | – | Handbuch in docs/anwender/ und integriert unter „Hilfe“, ohne Fachjargon | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.03 | Anwenderhandbuch: Installation | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Installation“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.04 | Anwenderhandbuch: Ersteinrichtung | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Ersteinrichtung“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.05 | Anwenderhandbuch: Design auswählen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Design auswählen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.06 | Anwenderhandbuch: Farben ändern | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Farben ändern“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.07 | Anwenderhandbuch: Logo hochladen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Logo hochladen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.08 | Anwenderhandbuch: Startseite gestalten | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Startseite gestalten“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.09 | Anwenderhandbuch: Seiten erstellen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Seiten erstellen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.10 | Anwenderhandbuch: Navigation bearbeiten | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Navigation bearbeiten“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.11 | Anwenderhandbuch: Bilder hochladen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Bilder hochladen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.12 | Anwenderhandbuch: Galerien erstellen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Galerien erstellen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.13 | Anwenderhandbuch: Slideshows erstellen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Slideshows erstellen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.14 | Anwenderhandbuch: Boxen hinzufügen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Boxen hinzufügen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.15 | Anwenderhandbuch: Projekte veröffentlichen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Projekte veröffentlichen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.16 | Anwenderhandbuch: Veranstaltungen veröffentlichen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Veranstaltungen veröffentlichen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.17 | Anwenderhandbuch: Beiträge schreiben | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Beiträge schreiben“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.18 | Anwenderhandbuch: Vorstand bearbeiten | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Vorstand bearbeiten“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.19 | Anwenderhandbuch: Spendenseite erstellen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Spendenseite erstellen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.20 | Anwenderhandbuch: Formulare konfigurieren | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Formulare konfigurieren“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.21 | Anwenderhandbuch: Mobile Darstellung kontrollieren | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Mobile Darstellung kontrollieren“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.22 | Anwenderhandbuch: Häufige Probleme lösen | P1 | 9 | Doku (docs/anwender/) | – | Kapitel „Häufige Probleme lösen“ vorhanden, mit aktuellen Screenshots, im Admin durchsuchbar | T-MAN-DOC-REVIEW | geplant | offen | Kapitelentwürfe entstehen mit der jeweiligen Funktion (DoD) |
| A40.23 | Administratorhandbuch: Systemvoraussetzungen | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Systemvoraussetzungen“ vorhanden und aktuell | T-MAN-DOC-REVIEW, T-UNIT-REQUIREMENTS-SYNC | geplant | offen | – |
| A40.24 | Administratorhandbuch: Installation und Updates | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Installation und Updates“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.25 | Administratorhandbuch: Sicherheitskonfiguration | P1 | 9 | Doku (docs/administrator/) | E07.02 | Kapitel „Sicherheitskonfiguration“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.26 | Administratorhandbuch: Benutzerrollen | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Benutzerrollen“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.27 | Administratorhandbuch: Datenschutzkonfiguration | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Datenschutzkonfiguration“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.28 | Administratorhandbuch: Import und Export | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Import und Export“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.29 | Administratorhandbuch: Backup-Empfehlungen | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Backup-Empfehlungen“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.30 | Administratorhandbuch: Fehlerdiagnose | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Fehlerdiagnose“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.31 | Administratorhandbuch: Kompatibilität | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Kompatibilität“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.32 | Administratorhandbuch: Migration | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Migration“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.33 | Administratorhandbuch: Wiederherstellung | P1 | 9 | Doku (docs/administrator/) | – | Kapitel „Wiederherstellung“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.34 | Entwicklerhandbuch: Architektur | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Architektur“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.35 | Entwicklerhandbuch: Verzeichnisstruktur | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Verzeichnisstruktur“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.36 | Entwicklerhandbuch: Datenmodell | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Datenmodell“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.37 | Entwicklerhandbuch: Design-Tokens | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Design-Tokens“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.38 | Entwicklerhandbuch: Style Variations | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Style Variations“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.39 | Entwicklerhandbuch: Eigene Blöcke | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Eigene Blöcke“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.40 | Entwicklerhandbuch: Hooks und Filter | P1 | 9 | Doku (docs/entwickler/) | – | Hook-Referenz aus DocBlocks erzeugt und vollständig | T-MAN-DOC-REVIEW, T-UNIT-HOOKS-DOC | geplant | offen | – |
| A40.41 | Entwicklerhandbuch: REST-Schnittstellen | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „REST-Schnittstellen“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.42 | Entwicklerhandbuch: Erweiterungspunkte | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Erweiterungspunkte“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.43 | Entwicklerhandbuch: Testverfahren | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Testverfahren“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.44 | Entwicklerhandbuch: Build-Prozess | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Build-Prozess“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.45 | Entwicklerhandbuch: Release-Prozess | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Release-Prozess“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.46 | Entwicklerhandbuch: Coding-Standards | P1 | 9 | Doku (docs/entwickler/) | – | Kapitel „Coding-Standards“ vorhanden und aktuell | T-MAN-DOC-REVIEW | geplant | offen | – |
| A40.47 | Dokumentation während der Entwicklung aktuell halten | P1 | 2–9 | Prozess | – | Jeder Phasenbericht nennt aktualisierte Kapitel | T-MAN-DOC-REVIEW, T-MAN-PROCESS-REVIEW | geplant | offen | – |

### A41 – Erweiterbarkeit und Zukunftssicherheit

Quelle: Projektauftrag Abschnitt 41 · 18 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A41.01 | Langfristige Weiterentwicklung möglich | P1 | 2–9 | Prozess | – | Architektur-Review je Phase ohne Befund „Sackgasse“ | T-MAN-CODE-REVIEW | geplant | offen | – |
| A41.02 | Von Anfang an geplant: Modulare Architektur | P1 | 2 | Theme+Plugin | – | Module mit klaren Grenzen (Namespaces, eigene Verzeichnisse), einzeln deaktivierbar | T-MAN-CODE-REVIEW | geplant | in Arbeit | – |
| A41.03 | Von Anfang an geplant: Versionierte Einstellungen | P1 | 2 | Theme+Plugin | – | Alle Optionen mit schema_version und Migrationsroutinen | T-UNIT-MIGRATION-SCHEMA | automatisiert – bestanden | in Arbeit | Revisionen/ETag je Einstellungsbereich; Schema-Migrationen folgen mit erstem Datenwechsel; Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A41.04 | Von Anfang an geplant: Abwärtskompatibilität | P1 | 2, 9 | Theme+Plugin | – | Update von N-1/N-2 ohne Datenverlust; Lesecode unterstützt N-1 | T-E2E-UPDATE | geplant | offen | – |
| A41.05 | Von Anfang an geplant: Datenmigrationen bei Updates | P1 | 2 | Theme+Plugin | – | Versionierte, idempotente Migrationsroutinen mit Backup und Rollback je Schritt | T-UNIT-MIGRATION-SCHEMA | geplant | offen | – |
| A41.06 | Von Anfang an geplant: Dokumentierte Hooks und Filter | P1 | 2 | Theme+Plugin | – | Alle öffentlichen Hooks mit DocBlock; Hook-Referenz im Entwicklerhandbuch | T-UNIT-HOOKS-DOC | geplant | umgesetzt | – |
| A41.07 | Von Anfang an geplant: Austauschbare Komponenten | P1 | 2 | Theme+Plugin | – | Blöcke, Patterns, Designs und Provider über Filter ersetzbar, ohne Kernänderung | T-MAN-CODE-REVIEW | geplant | offen | – |
| A41.08 | Von Anfang an geplant: Erweiterbare Design-Presets | P1 | 2 | Theme+Plugin | – | Neues Design über Ordner + Manifest + Filter registrierbar | T-UNIT-DESIGN-MANIFEST | geplant | in Arbeit | – |
| A41.09 | Von Anfang an geplant: Erweiterbare Block-Patterns | P1 | 2 | Theme+Plugin | – | Filter vereinswerk_pattern_library und Pattern-Registrierung dokumentiert | T-UNIT-PATTERN-META | geplant | offen | – |
| A41.10 | Von Anfang an geplant: Übersetzbarkeit | P1 | 2 | Theme+Plugin | – | Alle Strings über Textdomain übersetzbar; POT im Build | T-UNIT-I18N | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A41.11 | Von Anfang an geplant: Kompatibilität mit mehrsprachigen WordPress-Lösungen | P1 | 6, 8 | Theme+Plugin | – | Mit Polylang getestet; WPML grundsätzlich möglich | T-E2E-PLUGIN-COMPAT | geplant | offen | – |
| A41.12 | Von Anfang an geplant: Unterstützung von RTL-Sprachen | P1 | 3, 8 | Theme | – | Templates mit logischen CSS-Eigenschaften; RTL-Screenshot-Test ohne Layoutbruch | T-VIS-RTL | geplant | offen | – |
| A41.13 | Von Anfang an geplant: Erweiterbare Inhaltstypen | P1 | 2 | Theme+Plugin | – | Inhaltstypen, Felder und Darstellungen über Filter erweiterbar und dokumentiert | T-UNIT-HOOKS-DOC | geplant | offen | – |
| A41.14 | Von Anfang an geplant: Child-Theme-Kompatibilität | P1 | 2 | Theme | – | Child-Theme überschreibt Templates/Styles ohne Fehler | T-E2E-CHILD-THEME | geplant | offen | – |
| A41.15 | Von Anfang an geplant: Nachvollziehbare öffentliche Schnittstellen | P1 | 2 | Theme+Plugin | – | REST-Namespace vereinswerk/v1 und Hooks versioniert dokumentiert | T-UNIT-HOOKS-DOC, T-SEC-REST-PERMISSIONS | geplant | offen | – |
| A41.16 | Fünftes oder sechstes Design ohne wesentlichen Systemumbau hinzufügbar | P1 | 2 | Theme (Design-Manager, design.json) | – | Testdesign per Ordner + Filter vereinswerk_designs registrierbar, ohne Kernänderung | T-UNIT-DESIGN-MANIFEST | geplant | in Arbeit | Weitere Designs selbst sind P3 |
| A41.17 | Kein Hardcoding des ersten Vereins | P1 | 2 | Theme+Plugin | – | CI-Suche: keine Vereinsnamen, Adressen, Farben der Referenz im Code | T-UNIT-NO-HARDCODE | geplant | in Arbeit | – |
| A41.18 | Alle Vereinsdaten, Farben, Texte, Logos und Kontaktinformationen konfigurierbar | P1 | 2 | Theme+Plugin (Organisationskern) | – | Vereinsdaten in vereinswerk_organization, über Assistent/Admin änderbar | T-UNIT-ORG, T-E2E-WIZARD | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |

### A42 – Kompatibilität mit anderen Plugins

Quelle: Projektauftrag Abschnitt 42 · 14 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A42.01 | Zusammenarbeit mit Plugins für: Suchmaschinenoptimierung | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-014, ADR-015 | Integration „Suchmaschinenoptimierung“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-E2E-PLUGIN-COMPAT | geplant | offen | Getestet: Yoast SEO, Rank Math |
| A42.02 | Zusammenarbeit mit Plugins für: Caching | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Caching“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-E2E-PLUGIN-COMPAT | geplant | offen | Getestet: WP Super Cache, LiteSpeed Cache |
| A42.03 | Zusammenarbeit mit Plugins für: Sicherheit | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Sicherheit“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-MAN-PLUGIN-COMPAT | geplant | offen | Konkretes Plugin für Tests noch nicht festgelegt (offene Entscheidung) |
| A42.04 | Zusammenarbeit mit Plugins für: Backups | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Backups“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-E2E-PLUGIN-COMPAT | geplant | offen | Getestet: UpdraftPlus |
| A42.05 | Zusammenarbeit mit Plugins für: SMTP-E-Mail-Versand | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „SMTP-E-Mail-Versand“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-E2E-PLUGIN-COMPAT | geplant | offen | Getestet: WP Mail SMTP |
| A42.06 | Zusammenarbeit mit Plugins für: Mehrsprachigkeit | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Mehrsprachigkeit“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-E2E-PLUGIN-COMPAT | geplant | offen | Getestet: Polylang; WPML grundsätzlich möglich |
| A42.07 | Zusammenarbeit mit Plugins für: Cookie-Einwilligung | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Cookie-Einwilligung“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-E2E-PLUGIN-COMPAT | geplant | offen | Getestet: Complianz, Real Cookie Banner; Borlabs grundsätzlich möglich |
| A42.08 | Zusammenarbeit mit Plugins für: Spenden | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Spenden“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-MAN-PLUGIN-COMPAT | geplant | offen | GiveWP grundsätzlich möglich |
| A42.09 | Zusammenarbeit mit Plugins für: Mitgliederverwaltung | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Mitgliederverwaltung“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-MAN-PLUGIN-COMPAT | geplant | offen | Konkretes Plugin noch nicht festgelegt (offene Entscheidung) |
| A42.10 | Zusammenarbeit mit Plugins für: Veranstaltungen | P1 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Integration „Veranstaltungen“ gemäß ADR-015 getestet bzw. als „grundsätzlich möglich“ dokumentiert | T-MAN-PLUGIN-COMPAT | geplant | offen | The Events Calendar als Alternative grundsätzlich möglich |
| A42.11 | Zusammenarbeit mit Plugins für: WooCommerce, sofern technisch sinnvoll | P3 | 6, 8 | Theme+Plugin (Integrationen) | ADR-015 | Aktives WooCommerce verursacht keine Fehler; Basis-Styling nach 1.0 | T-MAN-PLUGIN-COMPAT | geplant | offen | P3 lt. Plan 22 (WooCommerce-Styling nach 1.0) |
| A42.12 | Klar definiert, welche Integrationen getestet und unterstützt bzw. nur grundsätzlich möglich sind | P1 | 6, 9 | Doku (Administratorhandbuch, ADR-015) | ADR-015 | Liste „getestet / grundsätzlich möglich“ in Doku und readme.txt | T-MAN-DOC-REVIEW | geplant | offen | – |
| A42.13 | Keine unnötigen Funktionsüberschneidungen mit etablierten Plugins | P1 | 6, 8 | Prozess | ADR-015 | Erkennung aktiver Plugins deaktiviert überlappende Vereinswerk-Funktionen (z. B. SEO) | T-MAN-CODE-REVIEW | geplant | offen | – |
| A42.14 | Umfassende Shop-Funktionalität nicht in 1.0, spätere Erweiterung möglich | P1 | 6, 8 | Prozess | ADR-015 | Keine Architektur-Sperre für Shop; Erweiterungspunkte dokumentiert | T-MAN-CODE-REVIEW | geplant | offen | – |

### A43 – Teststrategie und Qualitätssicherung

Quelle: Projektauftrag Abschnitt 43 · 44 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A43.01 | Umfassende Teststrategie | P1 | 1 | Doku (Plan §20, docs/tests/testkatalog.md) | – | Teststrategie im Plan §20 und Testkatalog dokumentiert | – | – | umgesetzt | – |
| A43.02 | Automatisierter Test: Unit-Tests für geeignete Funktionen | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „Unit-Tests für geeignete Funktionen“ vorhanden, läuft bei jedem Push und ist grün | T-UNIT-REGISTRY, T-UNIT-CONTRAST | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A43.03 | Automatisierter Test: Integrationstests | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „Integrationstests“ vorhanden, läuft bei jedem Push und ist grün | T-UNIT-DESIGN-SNAPSHOT, T-UNIT-CPT-PROJECT | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A43.04 | Automatisierter Test: End-to-End-Tests | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „End-to-End-Tests“ vorhanden, läuft bei jedem Push und ist grün | T-E2E-DESIGN-SWITCH, T-E2E-WIZARD | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A43.05 | Automatisierter Test: PHP Coding Standards | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „PHP Coding Standards“ vorhanden, läuft bei jedem Push und ist grün | T-UNIT-LINT-PHP | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A43.06 | Automatisierter Test: JavaScript-Linting | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „JavaScript-Linting“ vorhanden, läuft bei jedem Push und ist grün | T-UNIT-LINT-JS | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A43.07 | Automatisierter Test: CSS-Linting | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „CSS-Linting“ vorhanden, läuft bei jedem Push und ist grün | T-UNIT-LINT-CSS | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A43.08 | Automatisierter Test: Theme-Check | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „Theme-Check“ vorhanden, läuft bei jedem Push und ist grün | T-UNIT-THEMECHECK, T-UNIT-PLUGINCHECK | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A43.09 | Automatisierter Test: Sicherheitsprüfungen | P1 | 2 | Build/CI (GitHub Actions) | – | CI-Job „Sicherheitsprüfungen“ vorhanden, läuft bei jedem Push und ist grün | T-SEC-STATIC, T-SEC-DEPS | geplant | in Arbeit | PHPCS-Sicherheitsregeln und composer audit lokal ohne Befund; npm audit und Security-Audit folgen (Phase 8) |
| A43.10 | Automatisierter Test: Automatisierte Barrierefreiheitsprüfungen | P1 | 3 | Build/CI (GitHub Actions) | – | CI-Job „Automatisierte Barrierefreiheitsprüfungen“ vorhanden, läuft bei jedem Push und ist grün | T-A11Y-TEMPLATES | geplant | offen | – |
| A43.11 | Automatisierter Test: Visuelle Regressionstests | P1 | 3 | Build/CI (GitHub Actions) | – | CI-Job „Visuelle Regressionstests“ vorhanden, läuft bei jedem Push und ist grün | T-VIS-DESIGNS | geplant | offen | – |
| A43.12 | Manueller Test: Aktuelle Versionen von Chrome, Firefox, Edge und Safari | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Aktuelle Versionen von Chrome, Firefox, Edge und Safari“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-BROWSER | geplant | offen | – |
| A43.13 | Manueller Test: Android und iOS | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Android und iOS“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-MOBILE-DEVICES | geplant | offen | Echte Geräte nur durch Menschen; Playwright-Emulation heißt „emuliert“ |
| A43.14 | Manueller Test: Desktop | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Desktop“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-VIEWPORTS | geplant | offen | – |
| A43.15 | Manueller Test: Tablet | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Tablet“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-VIEWPORTS, T-USER-12 | geplant | offen | – |
| A43.16 | Manueller Test: Smartphone | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Smartphone“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-VIEWPORTS, T-MAN-MOBILE-DEVICES | geplant | offen | – |
| A43.17 | Manueller Test: Tastaturbedienung | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Tastaturbedienung“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-KEYBOARD | geplant | offen | – |
| A43.18 | Manueller Test: Screenreader-Stichproben | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Screenreader-Stichproben“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-SCREENREADER | geplant | offen | Nur durch Menschen mit Hilfstechnik; nicht von Claude durchführbar |
| A43.19 | Manueller Test: Unterschiedliche Textlängen | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Unterschiedliche Textlängen“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A43.20 | Manueller Test: Unterschiedliche Bildformate | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Unterschiedliche Bildformate“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A43.21 | Manueller Test: Fehlende Bilder | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Fehlende Bilder“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A43.22 | Manueller Test: Fehlende Inhalte | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Fehlende Inhalte“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A43.23 | Manueller Test: Lange Menüs | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Lange Menüs“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A43.24 | Manueller Test: Viele Projekte | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Viele Projekte“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A43.25 | Manueller Test: Viele Beiträge | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Viele Beiträge“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-EXTREME-CONTENT | geplant | offen | – |
| A43.26 | Manueller Test: Designwechsel | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Designwechsel“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-DESIGN-SWITCH | geplant | offen | – |
| A43.27 | Manueller Test: Import und Export | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Import und Export“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-IMPORT-EXPORT | geplant | offen | – |
| A43.28 | Manueller Test: Updates | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Updates“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-UPDATE | geplant | offen | – |
| A43.29 | Manueller Test: Deaktivierung des Begleitplugins | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Deaktivierung des Begleitplugins“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-PLUGIN-DEACTIVATE | geplant | offen | – |
| A43.30 | Manueller Test: Wechsel zu einem anderen WordPress-Theme | P1 | 8 | Prozess (docs/tests/manuell.md) | – | Prüfung „Wechsel zu einem anderen WordPress-Theme“ nach Checkliste mit Person, Datum, Gerät/Browser protokolliert | T-MAN-THEME-SWITCH | geplant | offen | – |
| A43.31 | Nutzertest-Szenario: 1 Ein Vereinsmitglied richtet eine Webseite erstmals ein | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „1 Ein Vereinsmitglied richtet eine Webseite erstmals ein“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-01 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.32 | Nutzertest-Szenario: 2 Ein Vereinsmitglied ändert das Logo | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „2 Ein Vereinsmitglied ändert das Logo“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-02 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.33 | Nutzertest-Szenario: 3 Ein Vereinsmitglied verändert die Farben | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „3 Ein Vereinsmitglied verändert die Farben“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-03 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.34 | Nutzertest-Szenario: 4 Ein Vereinsmitglied erstellt ein Förderprojekt | P1 | 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „4 Ein Vereinsmitglied erstellt ein Förderprojekt“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-04 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.35 | Nutzertest-Szenario: 5 Ein Vereinsmitglied erstellt eine Slideshow | P1 | 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „5 Ein Vereinsmitglied erstellt eine Slideshow“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-05 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.36 | Nutzertest-Szenario: 6 Ein Vereinsmitglied veröffentlicht einen Beitrag | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „6 Ein Vereinsmitglied veröffentlicht einen Beitrag“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-06 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.37 | Nutzertest-Szenario: 7 Ein Vereinsmitglied fügt eine neue Box hinzu | P1 | 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „7 Ein Vereinsmitglied fügt eine neue Box hinzu“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-07 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.38 | Nutzertest-Szenario: 8 Ein Vereinsmitglied verändert die Navigation | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „8 Ein Vereinsmitglied verändert die Navigation“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-08 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.39 | Nutzertest-Szenario: 9 Ein Vereinsmitglied erstellt eine Veranstaltung | P1 | 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „9 Ein Vereinsmitglied erstellt eine Veranstaltung“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-09 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.40 | Nutzertest-Szenario: 10 Ein Vereinsmitglied wechselt zwischen den vier Designs | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „10 Ein Vereinsmitglied wechselt zwischen den vier Designs“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-10 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.41 | Nutzertest-Szenario: 11 Ein Vereinsmitglied stellt versehentlich geänderte Inhalte wieder her | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „11 Ein Vereinsmitglied stellt versehentlich geänderte Inhalte wieder her“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-11 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.42 | Nutzertest-Szenario: 12 Ein Vereinsmitglied bearbeitet die Webseite über ein Tablet | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „12 Ein Vereinsmitglied bearbeitet die Webseite über ein Tablet“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-12 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar; echtes Tablet erforderlich |
| A43.43 | Bewertung von Schrittzahl, Verständlichkeit, möglichen Fehlbedienungen und Ergebnisqualität | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Jedes Protokoll enthält Schritte, Zeit, Fehler, Hilfebedarf, SEQ und Ergebnisqualität | T-USER-01, T-USER-02, T-USER-03, T-USER-04, T-USER-05, T-USER-06, T-USER-07, T-USER-08, T-USER-09, T-USER-10, T-USER-11, T-USER-12 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| A43.44 | Automatisierte Tests ersetzen keine tatsächlichen Benutzertests | P1 | 2–8 | Prozess | – | Nutzertests werden nur mit ausgefülltem Protokoll als bestanden geführt (Plan §20) | T-MAN-PHASE-REPORT | geplant | offen | – |

### A44 – Entwicklungsphasen

Quelle: Projektauftrag Abschnitt 44 · 59 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A44.01 | Phase 1: Referenzwebseite analysieren | P1 | 1b | Prozess | A04.62 | Analysebericht und tradition.md liegen vor | – | – | umgesetzt | Nach Netzwerkfreigabe in Phase 1b |
| A44.02 | Phase 1: Architektur entwickeln | P1 | 1 | Prozess | – | „Architektur entwickeln“ im freigegebenen Plan dokumentiert | – | – | umgesetzt | Plan §4–7 |
| A44.03 | Phase 1: Anforderungen konsolidieren | P1 | 1 | Prozess | – | „Anforderungen konsolidieren“ im freigegebenen Plan dokumentiert | – | – | umgesetzt | Plan + Backlog |
| A44.04 | Phase 1: Entwicklungsplan erstellen | P1 | 1 | Prozess | – | „Entwicklungsplan erstellen“ im freigegebenen Plan dokumentiert | – | – | umgesetzt | – |
| A44.05 | Phase 1: Prioritäten definieren | P1 | 1 | Prozess | – | „Prioritäten definieren“ im freigegebenen Plan dokumentiert | – | – | umgesetzt | P1/P2/P3 (Plan §22) |
| A44.06 | Phase 1: Freigabe einholen | P1 | 1 | Prozess | – | „Freigabe einholen“ im freigegebenen Plan dokumentiert | – | – | umgesetzt | Freigabe 1 und 2 erteilt |
| A44.07 | Phase 2: Theme-Grundstruktur | P1 | 2 | Theme | – | „Theme-Grundstruktur“ geliefert; Abnahmekriterien Phase 2 (Plan §22) erfüllt | T-UNIT-THEMECHECK, T-E2E-THEME-NO-PLUGIN | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A44.08 | Phase 2: Begleitplugin-Grundstruktur | P1 | 2 | Plugin | – | „Begleitplugin-Grundstruktur“ geliefert; Abnahmekriterien Phase 2 (Plan §22) erfüllt | T-UNIT-PLUGINCHECK, T-E2E-PLUGIN-NO-THEME | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A44.09 | Phase 2: Design-Tokens | P1 | 2 | Theme (theme.json) | – | „Design-Tokens“ geliefert; Abnahmekriterien Phase 2 (Plan §22) erfüllt | T-UNIT-TOKENS | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A44.10 | Phase 2: Build-System | P1 | 2 | Build/CI | ADR-003 | „Build-System“ geliefert; Abnahmekriterien Phase 2 (Plan §22) erfüllt | T-UNIT-BUILD-ZIP | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A44.11 | Phase 2: Coding-Standards | P1 | 2 | Build/CI | – | „Coding-Standards“ geliefert; Abnahmekriterien Phase 2 (Plan §22) erfüllt | T-UNIT-LINT-PHP, T-UNIT-LINT-JS, T-UNIT-LINT-CSS | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A44.12 | Phase 2: Testumgebung | P1 | 2 | Build/CI (wp-env, CI) | – | „Testumgebung“ geliefert; Abnahmekriterien Phase 2 (Plan §22) erfüllt | T-MAN-PHASE-REPORT | geplant | umgesetzt | Docker-Daemon lief bei Planung nicht; Alternative WordPress Playground (Spike); ADR-024: lokal WordPress + SQLite, CI-Matrix; wp-env/MariaDB als nicht blockierender CI-Job |
| A44.13 | Phase 2: Grundlegende Templates | P1 | 2 | Theme (Templates) | – | „Grundlegende Templates“ geliefert; Abnahmekriterien Phase 2 (Plan §22) erfüllt | T-E2E-THEME-NO-PLUGIN | automatisiert – bestanden | umgesetzt | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| A44.14 | Phase 3: Komponentenbibliothek | P1 | 3 | Theme (Section Styles, Block-Styles) | – | „Komponentenbibliothek“ geliefert; Abnahmekriterien Phase 3 erfüllt | T-VIS-PATTERNS | geplant | offen | – |
| A44.15 | Phase 3: Vier Design-Presets | P1 | 3 | Theme (Style Variations) | A04.01 | „Vier Design-Presets“ geliefert; Abnahmekriterien Phase 3 erfüllt | T-VIS-DESIGNS | geplant | offen | – |
| A44.16 | Phase 3: Header | P1 | 3 | Theme (Template Parts header-\*) | – | „Header“ geliefert; Abnahmekriterien Phase 3 erfüllt | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A44.17 | Phase 3: Footer | P1 | 3 | Theme (Template Parts footer-\*) | – | „Footer“ geliefert; Abnahmekriterien Phase 3 erfüllt | T-VIS-HEADER-FOOTER | geplant | offen | – |
| A44.18 | Phase 3: Typografie | P1 | 3 | Theme (theme.json) | – | „Typografie“ geliefert; Abnahmekriterien Phase 3 erfüllt | T-E2E-GLOBAL-STYLES, T-PERF-FONTS | geplant | offen | – |
| A44.19 | Phase 3: Farben | P1 | 3 | Theme (theme.json) | – | „Farben“ geliefert; Abnahmekriterien Phase 3 erfüllt | T-UNIT-CONTRAST | geplant | offen | – |
| A44.20 | Phase 3: Responsive Layouts | P1 | 3 | Theme | – | „Responsive Layouts“ geliefert; Abnahmekriterien Phase 3 erfüllt | T-VIS-RESPONSIVE | geplant | offen | – |
| A44.21 | Phase 4: Administrationsbereich | P1 | 4b | Theme (Admin-Shell) | – | „Administrationsbereich“ geliefert; Abnahmekriterien Phase 4b erfüllt (nach Freigabe 4a) | T-E2E-ADMIN-NAV | geplant | offen | – |
| A44.22 | Phase 4: Cockpit | P1 | 4b | Theme (Cockpit) | – | „Cockpit“ geliefert; Abnahmekriterien Phase 4b erfüllt (nach Freigabe 4a) | T-E2E-COCKPIT | geplant | offen | – |
| A44.23 | Phase 4: Schnellstart | P1 | 4b | Plugin (Schnellstart-Assistenten) | – | „Schnellstart“ geliefert; Abnahmekriterien Phase 4b erfüllt (nach Freigabe 4a) | T-E2E-QUICKSTART | geplant | offen | – |
| A44.24 | Phase 4: Einrichtungsassistent | P1 | 4b | Theme (Einrichtungsassistent) | – | „Einrichtungsassistent“ geliefert; Abnahmekriterien Phase 4b erfüllt (nach Freigabe 4a) | T-E2E-WIZARD | geplant | offen | – |
| A44.25 | Phase 4: Einsteiger- und Expertenmodus | P1 | 4b | Theme (Einsteigermodus) | – | „Einsteiger- und Expertenmodus“ geliefert; Abnahmekriterien Phase 4b erfüllt (nach Freigabe 4a) | T-E2E-MODE-SWITCH | geplant | offen | – |
| A44.26 | Phase 4: Integrierte Hilfe | P1 | 4b | Theme+Plugin (Hilfe-System) | – | „Integrierte Hilfe“ geliefert; Abnahmekriterien Phase 4b erfüllt (nach Freigabe 4a) | T-E2E-HELP | geplant | offen | – |
| A44.27 | Phase 5: Block-Patterns | P1 | 5 | Theme (Patterns) | – | „Block-Patterns“ geliefert; Abnahmekriterien Phase 5 erfüllt | T-VIS-PATTERNS | geplant | offen | – |
| A44.28 | Phase 5: Seitenvorlagen | P1 | 5 | Theme (Patterns: Ganze Seiten) | – | „Seitenvorlagen“ geliefert; Abnahmekriterien Phase 5 erfüllt | T-VIS-PAGE-TEMPLATES | geplant | offen | – |
| A44.29 | Phase 5: Hero-Bereiche | P1 | 5 | Theme (Patterns: Kopfbereiche, Cover-Block) | – | „Hero-Bereiche“ geliefert; Abnahmekriterien Phase 5 erfüllt | T-VIS-HERO | geplant | offen | – |
| A44.30 | Phase 5: Boxensystem | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | „Boxensystem“ geliefert; Abnahmekriterien Phase 5 erfüllt | T-VIS-BOX | geplant | offen | – |
| A44.31 | Phase 5: Slideshows | P1 | 5 | Plugin (vereinswerk/slider) | – | „Slideshows“ geliefert; Abnahmekriterien Phase 5 erfüllt | T-E2E-SLIDER-CREATE | geplant | offen | – |
| A44.32 | Phase 5: Karussells | P1 | 5 | Plugin (vereinswerk/slider) | – | „Karussells“ geliefert; Abnahmekriterien Phase 5 erfüllt | T-E2E-SLIDER-QUERY | geplant | offen | – |
| A44.33 | Phase 5: Bildergalerien | P1 | 5 | Theme (Galerie-Block-Styles, Patterns) | – | „Bildergalerien“ geliefert; Abnahmekriterien Phase 5 erfüllt | T-E2E-GALLERY | geplant | offen | – |
| A44.34 | Phase 6: Förderprojekte | P1 | 6 | Plugin (Modul Projekte) | – | „Förderprojekte“ geliefert; Abnahmekriterien Phase 6 erfüllt | T-E2E-PROJECT | geplant | offen | – |
| A44.35 | Phase 6: Veranstaltungen | P1 | 6 | Plugin (Modul Veranstaltungen) | – | „Veranstaltungen“ geliefert; Abnahmekriterien Phase 6 erfüllt | T-E2E-EVENT | geplant | offen | – |
| A44.36 | Phase 6: Team | P1 | 6 | Plugin (Modul Personen) | – | „Team“ geliefert; Abnahmekriterien Phase 6 erfüllt | T-E2E-PERSON | geplant | offen | – |
| A44.37 | Phase 6: Partner | P1 | 6 | Plugin (Modul Partner) | – | „Partner“ geliefert; Abnahmekriterien Phase 6 erfüllt | T-E2E-PARTNER | geplant | offen | – |
| A44.38 | Phase 6: Spenden | P1 | 6 | Plugin (Modul Spenden, vereinswerk/donation) | – | „Spenden“ geliefert; Abnahmekriterien Phase 6 erfüllt | T-E2E-DONATION | geplant | offen | – |
| A44.39 | Phase 6: Mitgliedschaft | P1 | 6 | Plugin (Modul Mitgliedschaft) | – | „Mitgliedschaft“ geliefert; Abnahmekriterien Phase 6 erfüllt | T-E2E-MEMBERSHIP | geplant | offen | – |
| A44.40 | Phase 6: Kontakt und Formulare | P1 | 6 | Plugin (Modul Formulare, vereinswerk/form) | – | „Kontakt und Formulare“ geliefert; Abnahmekriterien Phase 6 erfüllt | T-E2E-FORM-SUBMIT | geplant | offen | – |
| A44.41 | Phase 7: Vier vollständige Design-Demos | P1 | 7 | Plugin (Modul Demo) | – | „Vier vollständige Design-Demos“ geliefert; Abnahmekriterien Phase 7 erfüllt | T-E2E-DEMO-IMPORT | geplant | offen | – |
| A44.42 | Phase 7: Referenzdesign verfeinern | P1 | 7 | Theme (Style Variation tradition) | – | „Referenzdesign verfeinern“ geliefert; Abnahmekriterien Phase 7 erfüllt | T-VIS-TRAD-COMPARE | geplant | offen | – |
| A44.43 | Phase 7: Migrationskonzept | P1 | 7 | Doku (docs/migration/) | A38.01 | „Migrationskonzept“ geliefert; Abnahmekriterien Phase 7 erfüllt | T-MAN-MIGRATION | geplant | offen | – |
| A44.44 | Phase 7: Import und Export | P1 | 7 | Plugin (ImportExport); Theme (Werkzeuge, Design-Export) | – | „Import und Export“ geliefert; Abnahmekriterien Phase 7 erfüllt | T-E2E-IMPORT-EXPORT | geplant | offen | – |
| A44.45 | Phase 8: Funktionstests | P1 | 8 | Prozess | – | „Funktionstests“ durchgeführt und dokumentiert; Abnahmekriterien Phase 8 erfüllt | T-MAN-PHASE-REPORT | geplant | offen | – |
| A44.46 | Phase 8: Security-Audit | P1 | 8 | Prozess | – | „Security-Audit“ durchgeführt und dokumentiert; Abnahmekriterien Phase 8 erfüllt | T-MAN-SEC-AUDIT | geplant | offen | – |
| A44.47 | Phase 8: Barrierefreiheit | P1 | 8 | Prozess | – | „Barrierefreiheit“ durchgeführt und dokumentiert; Abnahmekriterien Phase 8 erfüllt | T-A11Y-TEMPLATES, T-MAN-SCREENREADER | geplant | offen | – |
| A44.48 | Phase 8: Performance | P1 | 8 | Prozess | – | „Performance“ durchgeführt und dokumentiert; Abnahmekriterien Phase 8 erfüllt | T-PERF-LIGHTHOUSE | geplant | offen | – |
| A44.49 | Phase 8: Responsive Darstellung | P1 | 8 | Prozess | – | „Responsive Darstellung“ durchgeführt und dokumentiert; Abnahmekriterien Phase 8 erfüllt | T-VIS-RESPONSIVE, T-MAN-MOBILE-DEVICES | geplant | offen | – |
| A44.50 | Phase 8: Kompatibilität | P1 | 8 | Prozess | – | „Kompatibilität“ durchgeführt und dokumentiert; Abnahmekriterien Phase 8 erfüllt | T-E2E-PLUGIN-COMPAT, T-MAN-BROWSER | geplant | offen | – |
| A44.51 | Phase 8: Fehlerbehebung | P1 | 8 | Prozess | – | „Fehlerbehebung“ durchgeführt und dokumentiert; Abnahmekriterien Phase 8 erfüllt | T-MAN-PHASE-REPORT | geplant | offen | – |
| A44.52 | Phase 9: Anwenderhandbuch | P1 | 9 | Doku (docs/anwender/) | – | „Anwenderhandbuch“ geliefert; Abnahmekriterien Phase 9 erfüllt | T-MAN-DOC-REVIEW | geplant | offen | – |
| A44.53 | Phase 9: Administratorhandbuch | P1 | 9 | Doku (docs/administrator/) | – | „Administratorhandbuch“ geliefert; Abnahmekriterien Phase 9 erfüllt | T-MAN-DOC-REVIEW | geplant | offen | – |
| A44.54 | Phase 9: Entwicklerhandbuch | P1 | 9 | Doku (docs/entwickler/) | – | „Entwicklerhandbuch“ geliefert; Abnahmekriterien Phase 9 erfüllt | T-MAN-DOC-REVIEW | geplant | offen | – |
| A44.55 | Phase 9: Installationspakete | P1 | 9 | Build/CI (build-zip) | – | „Installationspakete“ geliefert; Abnahmekriterien Phase 9 erfüllt | T-UNIT-BUILD-ZIP, T-E2E-INSTALL-ZIP | geplant | offen | – |
| A44.56 | Phase 9: Versionsinformationen | P1 | 9 | Build/CI (requirements.json, CHANGELOG) | – | „Versionsinformationen“ geliefert; Abnahmekriterien Phase 9 erfüllt | T-UNIT-REQUIREMENTS-SYNC, T-MAN-RELEASE | geplant | offen | – |
| A44.57 | Phase 9: Release-Dokumentation | P1 | 9 | Doku (docs/entwickler/release.md) | – | „Release-Dokumentation“ geliefert; Abnahmekriterien Phase 9 erfüllt | T-MAN-RELEASE | geplant | offen | – |
| A44.58 | Jede Phase mit nachvollziehbaren Abnahmekriterien | P1 | 1 | Doku (Plan §22) | – | Abnahmekriterien je Phase im Plan §22 | – | – | umgesetzt | – |
| A44.59 | Nach jeder Phase relevante Tests durchführen | P1 | 2–9 | Prozess | – | Phasenbericht mit Tests und ehrlichem Teststatus je Phase | T-MAN-PHASE-REPORT | geplant | offen | – |

### A45 – Versionsverwaltung und Veröffentlichung

Quelle: Projektauftrag Abschnitt 45 · 15 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A45.01 | Git für die gesamte Entwicklung | P1 | 1b | Prozess | – | Alle Projektartefakte versioniert (Branch claude/entwicklungsplan); erste Commits mit Phase 1b | T-MAN-PROCESS-REVIEW | geplant | umgesetzt | – |
| A45.02 | Versionsanforderung: Nachvollziehbare Commits | P1 | 2–9 | Prozess | – | Kleine, thematische Commits je Backlog-Eintrag; Feature-Branches; Phasenbericht listet Commits | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A45.03 | Versionsanforderung: Sinnvolle Commit-Nachrichten | P1 | 2–9 | Prozess | – | Commit-Nachrichten beschreiben Was und Warum, mit Backlog-ID | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A45.04 | Versionsanforderung: Semantische Versionierung | P1 | 9 | Build/CI | – | Versionen nach SemVer; Auto-Update-Regel nutzt SemVer-Vergleich | T-MAN-RELEASE, T-UNIT-UPDATE-AUTO | geplant | offen | – |
| A45.05 | Versionsanforderung: Changelog | P1 | 9 | Doku (CHANGELOG.md) | – | CHANGELOG nach „Keep a Changelog“ je Release | T-MAN-RELEASE | geplant | offen | – |
| A45.06 | Versionsanforderung: Dokumentierte Releases | P1 | 9 | Doku (GitHub Releases, docs/entwickler/release.md) | – | Release-Notes je Version (GitHub Release) mit Änderungen, Migrationen, Sicherheitshinweisen | T-MAN-RELEASE | geplant | offen | – |
| A45.07 | Versionsanforderung: Reproduzierbarer Build-Prozess | P1 | 9 | Build/CI | – | Gleiche Eingabe ergibt gleiche ZIP-Inhalte (Prüfsummenvergleich) | T-UNIT-BUILD-ZIP | geplant | offen | – |
| A45.08 | Versionsanforderung: Installierbare ZIP-Datei des Themes | P1 | 9 | Build/CI | – | vereinswerk-x.y.z.zip in frischer Installation per Upload installierbar | T-UNIT-BUILD-ZIP, T-E2E-INSTALL-ZIP | geplant | offen | – |
| A45.09 | Versionsanforderung: Separate installierbare ZIP-Datei des Begleitplugins | P1 | 9 | Build/CI | – | vereinswerk-core-x.y.z.zip in frischer Installation per Upload installierbar | T-UNIT-BUILD-ZIP, T-E2E-INSTALL-ZIP | geplant | offen | – |
| A45.10 | Versionsanforderung: Ausschluss unnötiger Entwicklungsdateien aus den Installationspaketen | P1 | 9 | Build/CI | – | ZIPs ohne node_modules, Tests, Quellkarten, Konfigurationsdateien | T-UNIT-BUILD-ZIP | geplant | offen | – |
| A45.11 | Versionsanforderung: Keine Zugangsdaten oder Geheimnisse im Repository | P1 | 2–9 | Build/CI | – | Secret-Scan in CI ohne Befund | T-SEC-SECRETS | geplant | offen | – |
| A45.12 | Versionsanforderung: Dokumentation der Abhängigkeiten und Lizenzen | P1 | 2–9 | Doku (docs/projekt/lizenzen.md) | – | Lizenzregister enthält jede Abhängigkeit mit Version und Lizenz (CI-Prüfung) | T-UNIT-LICENSE-REGISTER | geplant | offen | – |
| A45.13 | Lizenzmodell vor Veröffentlichung festgelegt und auf WordPress- und Drittanbieter-Kompatibilität geprüft | P1 | 9 | Prozess | ADR-012 | Finale Lizenzentscheidung dokumentiert; Kompatibilität aller Abhängigkeiten geprüft | T-MAN-LICENSE-REVIEW | geplant | offen | GPL-2.0-or-later vorläufig bestätigt |
| A45.14 | GPL-kompatible Lizenzierung bevorzugt | P1 | 1 | Prozess | ADR-012 | GPL-2.0-or-later als vorläufige Lizenz bestätigt (ADR-012) | – | – | umgesetzt | Finale Prüfung in Phase 9 |
| A45.15 | Nachvollziehbarer Update-Prozess | P1 | 9 | Theme+Plugin (Update-Endpunkt); Build/CI (Release) | ADR-018, E08.01 | Updates über die native WP-Oberfläche mit signiertem Manifest | T-E2E-UPDATE | geplant | offen | – |

### A46 – Verbindliche Qualitäts- und Abnahmekriterien

Quelle: Projektauftrag Abschnitt 46 · 39 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A46.01 | Abschluss erst bei Qualität der vollständigen Umsetzung, nicht bei bloßem Vorhandensein der Funktionen | P1 | 8, 9 | Prozess | – | Abnahmebericht belegt alle Kriterien aus Plan §23 | T-MAN-PHASE-REPORT | geplant | offen | – |
| A46.02 | Funktionale Qualität: Alle vier Designs funktionieren vollständig | P1 | 8 | Prozess | – | „Alle vier Designs funktionieren vollständig“ in der Gesamtabnahme nachgewiesen | T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A46.03 | Funktionale Qualität: Ein Designwechsel führt nicht zu Datenverlust | P1 | 8 | Prozess | – | „Ein Designwechsel führt nicht zu Datenverlust“ in der Gesamtabnahme nachgewiesen | T-E2E-DESIGN-SWITCH, T-MAN-DESIGN-SWITCH | geplant | offen | – |
| A46.04 | Funktionale Qualität: Alle vorgesehenen Templates funktionieren | P1 | 8 | Prozess | – | „Alle vorgesehenen Templates funktionieren“ in der Gesamtabnahme nachgewiesen | T-E2E-THEME-NO-PLUGIN, T-VIS-PAGE-TEMPLATES | geplant | offen | – |
| A46.05 | Funktionale Qualität: Alle Komponenten sind mit allen vier Designs verwendbar | P1 | 8 | Prozess | – | „Alle Komponenten sind mit allen vier Designs verwendbar“ in der Gesamtabnahme nachgewiesen | T-VIS-PATTERNS | geplant | offen | – |
| A46.06 | Funktionale Qualität: Alle wesentlichen Einstellungen besitzen eine verständliche Beschreibung | P1 | 8 | Prozess | – | „Alle wesentlichen Einstellungen besitzen eine verständliche Beschreibung“ in der Gesamtabnahme nachgewiesen | T-UNIT-HELP-INDEX, T-MAN-HELP-REVIEW | geplant | offen | – |
| A46.07 | Funktionale Qualität: Inhalte bleiben bei einem Theme-Wechsel erhalten | P1 | 8 | Prozess | A03.37 | „Inhalte bleiben bei einem Theme-Wechsel erhalten“ in der Gesamtabnahme nachgewiesen | T-E2E-THEME-SWITCH, T-MAN-THEME-SWITCH | geplant | offen | – |
| A46.08 | Funktionale Qualität: Fehler werden verständlich kommuniziert | P1 | 8 | Prozess | – | „Fehler werden verständlich kommuniziert“ in der Gesamtabnahme nachgewiesen | T-MAN-TEXT-REVIEW | geplant | offen | – |
| A46.09 | Gestalterische Qualität: Professioneller Gesamteindruck | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Professioneller Gesamteindruck“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A46.10 | Gestalterische Qualität: Konsistente Typografie | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Konsistente Typografie“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A46.11 | Gestalterische Qualität: Harmonische Farbgebung | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Harmonische Farbgebung“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A46.12 | Gestalterische Qualität: Sinnvolle Abstände | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Sinnvolle Abstände“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A46.13 | Gestalterische Qualität: Einheitliche Schaltflächen | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Einheitliche Schaltflächen“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A46.14 | Gestalterische Qualität: Hochwertige Bilddarstellung | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Hochwertige Bilddarstellung“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A46.15 | Gestalterische Qualität: Konsistente Karten und Boxen | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Konsistente Karten und Boxen“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-VIS-BOX | geplant | offen | – |
| A46.16 | Gestalterische Qualität: Hervorragende mobile Darstellung | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Hervorragende mobile Darstellung“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-MAN-MOBILE-DEVICES | geplant | offen | – |
| A46.17 | Gestalterische Qualität: Keine ungewollten Layoutbrüche | P1 | 8 | Prozess | – | Bewertungsbogen (Q6): „Keine ungewollten Layoutbrüche“ in allen 4 Designs erfüllt | T-MAN-DESIGN-REVIEW, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-VIS-RESPONSIVE | geplant | offen | – |
| A46.18 | Benutzerfreundlichkeit (ohne externe Anleitung): Eine Webseite einrichten | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Eine Webseite einrichten“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-01 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.19 | Benutzerfreundlichkeit (ohne externe Anleitung): Ein Design auswählen | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Ein Design auswählen“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-10 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.20 | Benutzerfreundlichkeit (ohne externe Anleitung): Eine Seite bearbeiten | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Eine Seite bearbeiten“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-13, T-USER-14 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.21 | Benutzerfreundlichkeit (ohne externe Anleitung): Eine Slideshow erstellen | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Eine Slideshow erstellen“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-05, T-USER-20 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.22 | Benutzerfreundlichkeit (ohne externe Anleitung): Eine Galerie erstellen | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Eine Galerie erstellen“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-E2E-GALLERY, T-USER-22 | geplant | offen | Szenario T-USER-22 ergänzt (Zustimmung Auftraggeber 28.11.2026) |
| A46.23 | Benutzerfreundlichkeit (ohne externe Anleitung): Ein Förderprojekt veröffentlichen | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Ein Förderprojekt veröffentlichen“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-04 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.24 | Benutzerfreundlichkeit (ohne externe Anleitung): Einen Beitrag veröffentlichen | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Einen Beitrag veröffentlichen“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-06 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.25 | Benutzerfreundlichkeit (ohne externe Anleitung): Eine Veranstaltung erstellen | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Eine Veranstaltung erstellen“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-09 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.26 | Benutzerfreundlichkeit (ohne externe Anleitung): Eine Informationsbox hinzufügen | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Eine Informationsbox hinzufügen“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-07 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.27 | Benutzerfreundlichkeit (ohne externe Anleitung): Das Erscheinungsbild verändern | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Das Erscheinungsbild verändern“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-03, T-USER-10 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.28 | Benutzerfreundlichkeit (ohne externe Anleitung): Eine versehentliche Änderung nachvollziehen und korrigieren | P1 | 8 | Prozess (Nutzertests) | – | Laien schaffen „Eine versehentliche Änderung nachvollziehen und korrigieren“ ohne Hilfe (≥ 80 % der Testpersonen, SEQ ≥ 5,5) | T-USER-11, T-USER-19 | geplant | offen | Nachweis nur durch Protokolle realer Nutzertests; von Claude nicht durchführbar |
| A46.29 | Technische Qualität: Keine bekannten kritischen Sicherheitslücken | P1 | 8 | Prozess | – | „Keine bekannten kritischen Sicherheitslücken“ in der Gesamtabnahme nachgewiesen | T-MAN-SEC-AUDIT, T-SEC-DEPS | geplant | offen | – |
| A46.30 | Technische Qualität: Keine unnötigen PHP- oder JavaScript-Fehler | P1 | 8 | Prozess | – | 0 PHP-Notices/-Warnings bei WP_DEBUG, 0 JS-Konsolenfehler auf den Demoseiten | T-E2E-NO-ERRORS | geplant | offen | – |
| A46.31 | Technische Qualität: Keine unkontrollierten externen Datenübertragungen | P1 | 8 | Prozess | – | „Keine unkontrollierten externen Datenübertragungen“ in der Gesamtabnahme nachgewiesen | T-E2E-NO-EXTERNAL | geplant | offen | – |
| A46.32 | Technische Qualität: Saubere und dokumentierte Architektur | P1 | 8 | Prozess | – | „Saubere und dokumentierte Architektur“ in der Gesamtabnahme nachgewiesen | T-MAN-CODE-REVIEW, T-MAN-DOC-REVIEW | geplant | offen | – |
| A46.33 | Technische Qualität: Keine unnötigen Abhängigkeiten | P1 | 8 | Prozess | – | „Keine unnötigen Abhängigkeiten“ in der Gesamtabnahme nachgewiesen | T-UNIT-LICENSE-REGISTER, T-MAN-CODE-REVIEW | geplant | offen | – |
| A46.34 | Technische Qualität: Nachvollziehbare Updates | P1 | 8 | Prozess | – | „Nachvollziehbare Updates“ in der Gesamtabnahme nachgewiesen | T-E2E-UPDATE | geplant | offen | – |
| A46.35 | Technische Qualität: Gute Performance | P1 | 8 | Prozess | – | „Gute Performance“ in der Gesamtabnahme nachgewiesen | T-PERF-LIGHTHOUSE | geplant | offen | – |
| A46.36 | Technische Qualität: Erfolgreiche automatisierte Tests | P1 | 8 | Prozess | – | Alle CI-Jobs grün auf dem Release-Commit | T-MAN-PHASE-REPORT | geplant | offen | – |
| A46.37 | Technische Qualität: Dokumentierte manuelle Tests | P1 | 8 | Prozess | – | Manuelle Testmatrix vollständig protokolliert | T-MAN-PHASE-REPORT | geplant | offen | – |
| A46.38 | Qualität des Referenzdesigns: Prüfung von Design 4 anhand visueller Vergleiche mit der bestehenden Webseite | P1 | 7, 8 | Theme (Style Variation tradition); Doku (docs/designs/tradition.md) | A04.61 | Seite-für-Seite-Vergleich (Screenshot-Paare + Overlay) liegt vor | T-VIS-TRAD-COMPARE, T-MAN-TRAD-REVIEW | geplant | offen | – |
| A46.39 | Qualität des Referenzdesigns: Unterschiede und deren Gründe dokumentiert | P1 | 7, 8 | Theme (Style Variation tradition); Doku (docs/designs/tradition.md) | – | Abweichungsliste mit Begründung je Unterschied | T-MAN-TRAD-REVIEW | geplant | offen | – |

### A47 – Übergeordnete Entwicklungsgrundsätze

Quelle: Projektauftrag Abschnitt 47 · 24 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| A47.01 | Priorität 1: Benutzerfreundlichkeit | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „1: Benutzerfreundlichkeit“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.02 | Priorität 2: Professionelle gestalterische Qualität | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „2: Professionelle gestalterische Qualität“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.03 | Priorität 3: Sicherheit | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „3: Sicherheit“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.04 | Priorität 4: Barrierefreiheit | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „4: Barrierefreiheit“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.05 | Priorität 5: Datenschutz | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „5: Datenschutz“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.06 | Priorität 6: Stabilität | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „6: Stabilität“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.07 | Priorität 7: Performance | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „7: Performance“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.08 | Priorität 8: Wartbarkeit | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „8: Wartbarkeit“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.09 | Priorität 9: Zukunftssicherheit | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „9: Zukunftssicherheit“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.10 | Priorität 10: Funktionsumfang | P1 | 2–9 | Prozess | – | Rangfolge beachtet: „10: Funktionsumfang“; Zielkonflikte in ADRs nach Rangfolge begründet | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.11 | Keine Funktionen ausschließlich, weil sie technisch möglich sind | P1 | 2–9 | Prozess | – | Jede Funktion mit Bezug zu einer Auftragsanforderung im Backlog | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.12 | Jede Funktion besitzt einen nachvollziehbaren Nutzen für die Zielgruppe | P1 | 2–9 | Prozess | – | Nutzen im Backlog/ADR bzw. aus Nutzerszenario begründet (Q5) | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.13 | Komplexe Funktionen modular und bei Bedarf deaktivierbar | P1 | 2–9 | Plugin (Modulsystem) | – | Module einzeln deaktivierbar; deaktiviert keine Assets/Menüs, Daten bleiben | T-E2E-MODULES | geplant | offen | – |
| A47.14 | Benutzeroberfläche bleibt trotz Funktionsumfang übersichtlich | P1 | 2–9 | Theme (Admin-Shell) | – | UX-Review und Nutzertests ohne Befund „unübersichtlich“ | T-MAN-UX-REVIEW, T-USER-01 | geplant | offen | – |
| A47.15 | Bei mehreren Lösungswegen: langfristig wartbar, offene WordPress-Standards, einfachste Bedienung | P1 | 2–9 | Prozess | – | ADRs enthalten Alternativenvergleich mit diesen Kriterien | T-MAN-CODE-REVIEW | geplant | offen | – |
| A47.16 | Keine schwerwiegenden Architekturentscheidungen ohne nachvollziehbare Dokumentation | P1 | 2–9 | Doku (docs/adr/) | – | Jede wesentliche Entscheidung als ADR mit Status | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| A47.17 | Keine provisorischen Implementierungen als dauerhafte Lösungen | P1 | 2–9 | Prozess | – | Provisorien als Backlog-Eintrag mit Ablösung geführt | T-MAN-CODE-REVIEW | geplant | offen | – |
| A47.18 | Offene Punkte und Einschränkungen transparent gekennzeichnet | P1 | 1b | Doku (Backlog, Phasenberichte) | – | Abschnitte „Offene Entscheidungen“ und „Bekannte Einschränkungen“ im Backlog gepflegt | – | – | umgesetzt | – |
| A47.19 | Abschließende Anweisung: Ausgereiftes Premium-Produkt statt gewöhnlichem Theme mit Zusatzoptionen | P1 | 8 | Prozess | – | „Ausgereiftes Premium-Produkt statt gewöhnlichem Theme mit Zusatzoptionen“ in der Gesamtabnahme nachgewiesen | T-MAN-DESIGN-REVIEW | geplant | offen | – |
| A47.20 | Abschließende Anweisung: Laien erstellen selbstständig eine professionelle, moderne, individuelle und langfristig pflegbare Vereinswebseite | P1 | 8 | Prozess (Nutzertests) | – | „Laien erstellen selbstständig eine professionelle, moderne, individuelle und langfristig pflegbare Vereinswebseite“ in der Gesamtabnahme nachgewiesen | T-USER-01, T-USER-11 | geplant | offen | Nachweis nur durch reale Nutzertests |
| A47.21 | Abschließende Anweisung: Vier Design-Presets gestalterisch und technisch vollständig ausgearbeitet | P1 | 3, 8 | Theme (Style Variations) | – | „Vier Design-Presets gestalterisch und technisch vollständig ausgearbeitet“ in der Gesamtabnahme nachgewiesen | T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION | geplant | offen | – |
| A47.22 | Abschließende Anweisung: Design 4 originalgetreu, ohne Verzicht auf moderne Funktionen, Sicherheit, Barrierefreiheit und Zukunftssicherheit | P1 | 7, 8 | Theme (Style Variation tradition) | A04.61 | „Design 4 originalgetreu, ohne Verzicht auf moderne Funktionen, Sicherheit, Barrierefreiheit und Zukunftssicherheit“ in der Gesamtabnahme nachgewiesen | T-VIS-TRAD-COMPARE, T-A11Y-TEMPLATES | geplant | offen | – |
| A47.23 | Abschließende Anweisung: Mit der Analyse und der Erstellung eines ausführlichen Entwicklungsplans beginnen | P1 | 1 | Prozess | – | Entwicklungsplan erstellt und freigegeben | – | – | umgesetzt | – |
| A47.24 | Abschließende Anweisung: Keinen Programmcode implementieren, bevor der Entwicklungsplan geprüft und freigegeben wurde | P1 | 1 | Prozess | – | Freigabe 2 liegt vor; Code erst ab Phase 2 nach Freigabe der Ergebnisse von Phase 1b | – | – | umgesetzt | – |

## 6. Ergänzungen aus Freigabe 1 (E01–E12)

Feinaufschlüsselung der zwölf Ergänzungen aus Freigabe 1 (`docs/projekt/ergaenzungen-freigaben.md`). E12 enthält zusätzlich die Auflagen aus Freigabe 1 und 2 zur Projektsteuerung.

### E01 – Vereinfachte visuelle Seitenverwaltung („Seitenaufbau“)

Quelle: Ergänzung 1 (Freigabe 1) · 16 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E01.01 | Ergänzende, vereinfachte visuelle Abschnittsverwaltung auf Basis der Gutenberg-Blöcke, nicht nur Site Editor | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016, A05.01 | Panel „Seitenaufbau“ im Block-Editor, im Einsteigermodus standardmäßig offen | T-E2E-PAGE-STRUCTURE, T-USER-13 | geplant | offen | – |
| E01.02 | Alle Inhaltsabschnitte übersichtlich untereinander, insbesondere Startseite, möglichst alle Seiten | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Liste aller Blöcke der obersten Ebene für Startseite und alle Seiten (Beiträge optional) | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| E01.03 | Funktion je Abschnitt: Verständliche Bezeichnung | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | metadata.name bzw. Pattern-/Blocktitel als Name; umbenennbar | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| E01.04 | Funktion je Abschnitt: Kleine visuelle Vorschau | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Verkleinerte Live-Vorschau des echten Blocks im aktiven Design (lazy) | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| E01.05 | Funktion je Abschnitt: Kurze Inhaltszusammenfassung | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Erste Überschrift, Textanfang, Anzahl Bilder/Buttons | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| E01.06 | Funktion je Abschnitt: Bearbeiten | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Springt im Editor zum Block (selectBlock + Scroll) | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| E01.07 | Funktion je Abschnitt: Verschieben per Drag-and-drop | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | „Verschieben per Drag-and-drop“ je Abschnitt verfügbar; nutzt den Block-Editor-Store (Undo, Autosave, Revisionen greifen) | T-E2E-PAGE-STRUCTURE, T-USER-14 | geplant | offen | – |
| E01.08 | Funktion je Abschnitt: Alternativ Verschieben über tastaturbedienbare Schaltflächen | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Buttons „Nach oben / Nach unten / An Position …“ mit Ansage über aria-live | T-E2E-PAGE-STRUCTURE, T-A11Y-KEYBOARD, T-USER-14 | geplant | offen | – |
| E01.09 | Funktion je Abschnitt: Duplizieren | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | „Duplizieren“ je Abschnitt verfügbar; nutzt den Block-Editor-Store (Undo, Autosave, Revisionen greifen) | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| E01.10 | Funktion je Abschnitt: Ein- und Ausblenden | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Ausgeblendete Abschnitte nicht im Frontend, im Editor markiert, bleiben im Inhalt | T-E2E-PAGE-STRUCTURE, T-UNIT-VISIBILITY, T-USER-15 | geplant | offen | Core-Blocksichtbarkeit bevorzugt (Verifikation 1b) |
| E01.11 | Funktion je Abschnitt: Löschen nach Sicherheitsabfrage | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | „Löschen nach Sicherheitsabfrage“ je Abschnitt verfügbar; nutzt den Block-Editor-Store (Undo, Autosave, Revisionen greifen) | T-E2E-PAGE-STRUCTURE, T-A11Y-DIALOG | geplant | offen | – |
| E01.12 | Funktion je Abschnitt: Optional als wiederverwendbare Vorlage speichern | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Speichern als Pattern (wp_block), erscheint unter „Meine Vorlagen“ | T-E2E-PAGE-STRUCTURE | geplant | offen | – |
| E01.13 | Deutlich erkennbare Schaltfläche „Abschnitt hinzufügen“ öffnet die visuelle Vorlagenbibliothek | P1 | 4b | Theme (Seitenaufbau-Panel) | E03.01 | Button zwischen und unter Abschnitten öffnet die Bibliothek an der Position | T-E2E-PAGE-STRUCTURE, T-USER-13 | geplant | offen | – |
| E01.14 | Bearbeitung basiert auf echten Gutenberg-Blöcken, kein zweites proprietäres Datenmodell | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-016 | Kein eigenes Speicherformat; post_content bleibt einzige Quelle | T-E2E-PAGE-STRUCTURE, T-MAN-CODE-REVIEW | geplant | offen | – |
| E01.15 | Technischer Prototyp zur sinnvollsten Integration in den Block-Editor (Variante A/B) | P1 | 2 | Prozess (Spike) | ADR-016 | Spike-Ergebnis mit Bewertungskriterien als ADR-016 dokumentiert | T-MAN-PHASE-REPORT | geplant | umgesetzt | ADR-016: Variante A (Seitenleiste) + B (Direkteinstieg) entschieden |
| E01.16 | Startseite als normale statische Seite (Voraussetzung für Seitenaufbau und Revisionen) | P1 | 4b | Theme (Templates front-page, Einrichtungsassistent) | ADR-016 | Assistent richtet statische Startseite ein, ohne Bestehendes zu überschreiben | T-E2E-WIZARD-NO-OVERWRITE | geplant | offen | Konkretisierung aus Plan §9.1 |

### E02 – Administrationsoberfläche nach Benutzeraufgaben

Quelle: Ergänzung 2 (Freigabe 1) · 29 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E02.01 | Administration zusätzlich in drei verständliche Aufgabenbereiche unterteilt | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Navigation „Inhalte pflegen / Webseite gestalten / Webseite verwalten“ | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.02 | Inhalte pflegen: Seiten | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Seiten“ im Aufgabenbereich „Inhalte pflegen“ erreichbar (Redaktion + Administration) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.03 | Inhalte pflegen: Beiträge | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Beiträge“ im Aufgabenbereich „Inhalte pflegen“ erreichbar (Redaktion + Administration) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.04 | Inhalte pflegen: Projekte | P1 | 4b, 6 | Plugin (Modul Projekte) | ADR-020 | Eintrag „Projekte“ im Aufgabenbereich „Inhalte pflegen“ erreichbar (Redaktion + Administration) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.05 | Inhalte pflegen: Veranstaltungen | P1 | 4b, 6 | Plugin (Modul Veranstaltungen) | ADR-020 | Eintrag „Veranstaltungen“ im Aufgabenbereich „Inhalte pflegen“ erreichbar (Redaktion + Administration) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.06 | Inhalte pflegen: Bilder und Galerien | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Bilder und Galerien“ im Aufgabenbereich „Inhalte pflegen“ erreichbar (Redaktion + Administration) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.07 | Inhalte pflegen: Team und Vorstand | P1 | 4b, 6 | Plugin (Modul Personen) | ADR-020 | Eintrag „Team und Vorstand“ im Aufgabenbereich „Inhalte pflegen“ erreichbar (Redaktion + Administration) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.08 | Inhalte pflegen: Partner und Sponsoren | P1 | 4b, 6 | Plugin (Modul Partner) | ADR-020 | Eintrag „Partner und Sponsoren“ im Aufgabenbereich „Inhalte pflegen“ erreichbar (Redaktion + Administration) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.09 | Webseite gestalten: Designs | P1 | 4b | Theme (Design-Manager) | ADR-020 | Eintrag „Designs“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.10 | Webseite gestalten: Farben und Schriften | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Farben und Schriften“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.11 | Webseite gestalten: Startseite | P1 | 4b | Theme (Seitenaufbau-Panel) | ADR-020 | Eintrag „Startseite“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.12 | Webseite gestalten: Seitenlayouts | P1 | 4b | Theme (Vorlagenbibliothek) | ADR-020 | Eintrag „Seitenlayouts“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.13 | Webseite gestalten: Kopfbereich | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Kopfbereich“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.14 | Webseite gestalten: Navigation | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Vereinfachter Menü-Editor auf Basis von wp_navigation; voller Editor im Expertenmodus | T-E2E-ADMIN-NAV, T-E2E-NAV-SIMPLE-EDITOR | geplant | offen | – |
| E02.15 | Webseite gestalten: Fußbereich | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Fußbereich“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.16 | Webseite gestalten: Boxen und Inhaltsabschnitte | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Boxen und Inhaltsabschnitte“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.17 | Webseite gestalten: Mobile Darstellung | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Mobile Darstellung“ im Aufgabenbereich „Webseite gestalten“ (nur edit_theme_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.18 | Webseite verwalten: Module | P1 | 4b | Plugin (Modulsystem) | ADR-020 | Eintrag „Module“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV, T-E2E-MODULES | geplant | offen | – |
| E02.19 | Webseite verwalten: Datenschutz | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Datenschutz“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.20 | Webseite verwalten: Formulare | P1 | 4b, 6 | Plugin (Modul Formulare) | ADR-020 | Eintrag „Formulare“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.21 | Webseite verwalten: Suchmaschinen | P1 | 4b, 6 | Plugin (Modul SEO-Basis) | ADR-020 | Eintrag „Suchmaschinen“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.22 | Webseite verwalten: Einstellungen | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Einstellungen“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.23 | Webseite verwalten: Import und Export | P1 | 4b, 7 | Plugin (ImportExport) | ADR-020 | Eintrag „Import und Export“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.24 | Webseite verwalten: Updates | P1 | 4b, 9 | Theme+Plugin (Update-Endpunkt) | ADR-020 | Eintrag „Updates“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.25 | Webseite verwalten: Werkzeuge | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Eintrag „Werkzeuge“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.26 | Webseite verwalten: Hilfe | P1 | 4b | Theme+Plugin (Hilfe-System) | ADR-020 | Eintrag „Hilfe“ im Aufgabenbereich „Webseite verwalten“ (nur manage_options) | T-E2E-ADMIN-NAV | geplant | offen | – |
| E02.27 | Cockpit präsentiert die Bereiche durch große, verständliche Einstiegsmöglichkeiten | P1 | 4b | Theme (Cockpit) | A08.01 | Drei große Einstiegskacheln im Cockpit | T-E2E-COCKPIT | geplant | offen | – |
| E02.28 | Ursprüngliche Menüstruktur kann im Hintergrund bestehen, ohne unnötige Doppelungen | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Detailseiten als Unterseiten; jede Einstellung genau ein Ort | T-E2E-ADMIN-NAV, T-UNIT-REGISTRY-OWNER | geplant | offen | – |
| E02.29 | Redaktionelle Benutzer sehen standardmäßig nur die für sie relevanten Funktionen | P1 | 4b | Theme (Admin-Shell) | ADR-020 | Redakteur sieht Übersicht, Inhalte, Hilfe; Gestaltung/Verwaltung serverseitig gesperrt | T-E2E-ADMIN-ROLES, T-SEC-CAPS | geplant | offen | – |

### E03 – Hochwertige visuelle Vorlagenbibliothek

Quelle: Ergänzung 3 (Freigabe 1) · 14 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E03.01 | Visuelle Auswahloberfläche statt bloßer Liste von Block-Patterns | P1 | 4b | Theme (Vorlagenbibliothek) | – | Eigenes Modal im Editor und Seitenaufbau mit Kachelansicht | T-E2E-LIBRARY, T-USER-18 | geplant | offen | – |
| E03.02 | Auswahloberfläche mit: Vorschaugrafiken | P1 | 4b | Theme (Vorlagenbibliothek) | – | „Vorschaugrafiken“ in der Vorlagenbibliothek umgesetzt und per E2E belegt | T-E2E-LIBRARY, T-VIS-PATTERNS | geplant | offen | – |
| E03.03 | Auswahloberfläche mit: Kategorien | P1 | 4b | Theme (Vorlagenbibliothek) | – | „Kategorien“ in der Vorlagenbibliothek umgesetzt und per E2E belegt | T-E2E-LIBRARY | geplant | offen | – |
| E03.04 | Auswahloberfläche mit: Suchfunktion | P1 | 4b | Theme (Vorlagenbibliothek) | – | Suche über Name, Beschreibung, Suchbegriffe und Synonyme | T-E2E-LIBRARY | geplant | offen | – |
| E03.05 | Auswahloberfläche mit: Verständlichen Namen | P1 | 4b | Theme (Vorlagenbibliothek, Metadaten-Register) | – | „Verständlichen Namen“ in der Vorlagenbibliothek umgesetzt und per E2E belegt | T-E2E-LIBRARY, T-UNIT-PATTERN-META | geplant | offen | – |
| E03.06 | Auswahloberfläche mit: Kurzen Beschreibungen | P1 | 4b | Theme (Vorlagenbibliothek, Metadaten-Register) | – | „Kurzen Beschreibungen“ in der Vorlagenbibliothek umgesetzt und per E2E belegt | T-E2E-LIBRARY, T-UNIT-PATTERN-META | geplant | offen | – |
| E03.07 | Auswahloberfläche mit: Anwendungsbeispielen | P1 | 4b | Theme (Vorlagenbibliothek, Metadaten-Register) | – | „Anwendungsbeispielen“ in der Vorlagenbibliothek umgesetzt und per E2E belegt | T-E2E-LIBRARY, T-UNIT-PATTERN-META | geplant | offen | – |
| E03.08 | Auswahloberfläche mit: Favoriten | P1 | 4b | Theme (Vorlagenbibliothek) | – | Favoriten pro Benutzer gespeichert | T-E2E-LIBRARY | geplant | offen | – |
| E03.09 | Auswahloberfläche mit: Zuletzt verwendeten Vorlagen | P1 | 4b | Theme (Vorlagenbibliothek) | – | „Zuletzt verwendeten Vorlagen“ in der Vorlagenbibliothek umgesetzt und per E2E belegt | T-E2E-LIBRARY | geplant | offen | – |
| E03.10 | Auswahloberfläche mit: Optional eigenen gespeicherten Vorlagen | P1 | 4b | Theme (Vorlagenbibliothek) | – | Bereich „Meine Vorlagen“ zeigt eigene Patterns (wp_block) | T-E2E-LIBRARY | geplant | offen | – |
| E03.11 | Vorschauen nutzen Farben, Schriften und Gestaltung des aktiven Designs | P1 | 4b | Theme (Vorlagenbibliothek) | – | Live-Vorschau mit Global Styles des aktiven Designs | T-E2E-LIBRARY, T-VIS-PATTERNS | geplant | offen | – |
| E03.12 | Vorlage vor dem Einfügen betrachtbar | P1 | 4b | Theme (Vorlagenbibliothek) | – | Detailansicht mit großer Vorschau in Desktop/Tablet/Smartphone | T-E2E-LIBRARY, T-USER-18 | geplant | offen | – |
| E03.13 | Einfügen mit möglichst wenigen Klicks | P1 | 4b | Theme (Vorlagenbibliothek) | – | Ein Klick aus der Kachel bzw. zweiter Klick aus der Detailansicht | T-E2E-LIBRARY, T-USER-18 | geplant | offen | – |
| E03.14 | Benötigt eine Vorlage ein nicht aktiviertes Modul, wird verständlich erklärt, was fehlt und wie es aktiviert wird | P1 | 4b | Theme (Vorlagenbibliothek) | – | Schloss-Symbol + Erklärung; Administratoren „Modul aktivieren“, andere Hinweis an Administration | T-E2E-LIBRARY, T-E2E-THEME-NO-PLUGIN | geplant | offen | – |

### E04 – Globale und individuelle Einstellungen (Vererbung)

Quelle: Ergänzung 4 (Freigabe 1) · 15 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E04.01 | Nachvollziehbares Vererbungssystem für Gestaltungseinstellungen | P1 | 2, 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | Vier Ebenen (Design, global, Komponentenstil, Element); gespeichert wird nur die Überschreibung | T-UNIT-INHERITANCE, T-E2E-INHERITANCE | automatisiert – bestanden | in Arbeit | Spike Vererbungsanzeige in Phase 2; Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| E04.02 | Jede geeignete Komponente nutzt standardmäßig die globalen Gestaltungseinstellungen | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | Neue Komponenten ohne lokale Werte rendern über CSS-Variablen mit globalem Fallback | T-UNIT-INHERITANCE | geplant | offen | – |
| E04.03 | Einzelne Eigenschaften bei Bedarf individuell überschreibbar | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | Unterstützte Eigenschaften am Element überschreibbar; Wert wird nur dann gespeichert | T-E2E-INHERITANCE, T-USER-16 | geplant | offen | – |
| E04.04 | Überschreibbare Eigenschaft: Hintergrundfarbe | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Hintergrundfarbe“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.05 | Überschreibbare Eigenschaft: Schriftgröße | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Schriftgröße“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.06 | Überschreibbare Eigenschaft: Abstände | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Abstände“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.07 | Überschreibbare Eigenschaft: Eckenradius | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Eckenradius“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.08 | Überschreibbare Eigenschaft: Rahmen | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Rahmen“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.09 | Überschreibbare Eigenschaft: Schatten | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Schatten“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.10 | Überschreibbare Eigenschaft: Button-Stil | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Button-Stil“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.11 | Überschreibbare Eigenschaft: Bildseitenverhältnis | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | „Bildseitenverhältnis“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.12 | Überschreibbare Eigenschaft: Slideshow-Einstellungen | P1 | 4b | Plugin (vereinswerk/slider, Einstellungs-Registry) | A12.01 | „Slideshow-Einstellungen“ erbt global, ist individuell überschreibbar und per „Globale Einstellung verwenden“ zurücksetzbar | T-E2E-INHERITANCE | geplant | offen | – |
| E04.13 | Eindeutige Kennzeichnung, ob eine Einstellung global übernommen oder individuell überschrieben ist | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | Kennzeichen „Global“ (neutral) bzw. „Individuell“ (farbig mit Punkt) an jeder unterstützten Eigenschaft | T-E2E-INHERITANCE | geplant | offen | – |
| E04.14 | Bei jeder Überschreibung Aktion „Globale Einstellung verwenden“ | P1 | 4b | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry) | ADR-019 | Aktion entfernt das Attribut; Wert fällt auf global zurück | T-E2E-INHERITANCE, T-USER-17 | geplant | offen | – |
| E04.15 | Bei Änderungen globaler Eigenschaften klar erkennbar, welche Elemente betroffen sind | P1 | 4b | Theme+Plugin (Verwendungsindex) | ADR-019 | Hinweis „betrifft N Elemente auf M Seiten, Ausnahmen: …“ mit Links | T-UNIT-USAGE-INDEX, T-E2E-INHERITANCE | geplant | offen | – |

### E05 – Bedienkomfort und Fehlbedienungsschutz

Quelle: Ergänzung 5 (Freigabe 1) · 14 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E05.01 | Einheitliche Schaltflächen und konsistente Farblogik für Aktionen | P1 | 4b | Theme (packages/admin-ui, Admin-Shell) | – | Aktionskomponente aus packages/admin-ui überall verwendet (keine Einzelbuttons) | T-VIS-ADMIN, T-MAN-UX-REVIEW | geplant | offen | – |
| E05.02 | Eindeutige visuelle Unterscheidung zwischen Speichern, Veröffentlichen, Vorschau, Abbrechen und Löschen | P1 | 4b | Theme (packages/admin-ui, Admin-Shell) | – | Aktionslogik gemäß Plan §10.1 (primär, sekundär, tertiär, destruktiv) | T-VIS-ADMIN, T-E2E-ADMIN-SAVE | geplant | offen | – |
| E05.03 | Verständliche Erklärungen direkt an der jeweiligen Einstellung | P1 | 4b | Theme (Einstellungs-Registry, Hilfe-System) | – | Jede Einstellung zeigt Kurzerklärung direkt am Bedienelement (Registry-Hilfetext) | T-UNIT-HELP-INDEX, T-MAN-TEXT-REVIEW | geplant | offen | – |
| E05.04 | Hinweis, an welcher Stelle der Webseite sich eine Änderung auswirkt | P1 | 4b | Theme (packages/admin-ui, Admin-Shell) | – | „Sichtbar auf: …“ an jeder Einstellung; „Zeigen“ scrollt die Vorschau zur Stelle | T-E2E-WHERE-VISIBLE | geplant | offen | – |
| E05.05 | Automatische Speicherung von Entwürfen, soweit sinnvoll und von WordPress unterstützt | P1 | 4b | Theme (Einstellungs-Registry, Entwurfsebene) | – | Inhalte per Core-Autosave; Einstellungsentwürfe nach 2 s, nie automatisch veröffentlicht | T-E2E-DRAFT-PUBLISH | geplant | offen | – |
| E05.06 | Verständliche Wiederherstellung vorheriger Versionen | P1 | 4b | Theme (packages/admin-ui, Admin-Shell) | – | „Frühere Version wiederherstellen“ und „Gestaltungsversionen“ mit Vorschau | T-E2E-REVISIONS, T-USER-11 | geplant | offen | – |
| E05.07 | Leere Zustände mit Erklärung und passender nächster Aktion | P1 | 4b | Theme (packages/admin-ui, Admin-Shell) | – | Jeder leere Zustand mit Erklärung, Illustration und genau einer Aktion | T-E2E-EMPTY-STATES | geplant | offen | – |
| E05.08 | Geführte Ersteinrichtung ohne unnötige technische Entscheidungen | P1 | 4b | Theme (Einrichtungsassistent) | A07.01 | Assistent fragt nur Inhalte und Geschmack; Technik per Standard | T-E2E-WIZARD, T-MAN-UX-REVIEW | geplant | offen | – |
| E05.09 | Keine mehrfachen Einstellungsorte für dieselbe Eigenschaft | P1 | 4b | Theme (Einstellungs-Registry) | – | Registry kennt Eigentümer je Einstellung; CI-Test gegen Dubletten | T-UNIT-REGISTRY-OWNER | geplant | offen | – |
| E05.10 | Klare Unterscheidung zwischen Entwurf und veröffentlichter Änderung | P1 | 4b | Theme (Einstellungs-Registry, Entwurfsebene) | – | Statusband „unveröffentlichter Entwurf (n Änderungen)“ | T-E2E-DRAFT-PUBLISH, T-UNIT-REGISTRY-DRAFT | geplant | offen | – |
| E05.11 | Sichere Vorschau umfangreicher Designänderungen vor deren Veröffentlichung | P1 | 4b | Theme (Design-Manager) | ADR-005 | Design- und globale Änderungen in Vorschau prüfbar, öffentliche Seite unverändert bis „Veröffentlichen“ | T-E2E-DESIGN-PREVIEW, T-SEC-PREVIEW, T-USER-21 | geplant | offen | – |
| E05.12 | Oberfläche optisch auf dem Niveau eines Premium-Produkts | P1 | 4b | Theme (packages/admin-ui, Admin-Shell) | Q4 | Abnahme der Entwürfe in Phase 4a; visuelle Regression der Admin-App | T-VIS-ADMIN, T-MAN-UX-REVIEW | geplant | offen | – |
| E05.13 | Visuelle Entwürfe der wichtigsten Bereiche vor der endgültigen Implementierung | P1 | 4a | Doku (docs/ux/) | – | Klickbare HTML-Entwürfe (Cockpit, Designs, Farben/Schriften, Seitenaufbau, Bibliothek, Assistent, Slideshow, Einstellungsseite) freigegeben | T-MAN-UX-REVIEW | geplant | offen | – |
| E05.14 | Dokumentierte Benutzerführung | P1 | 4a | Doku (docs/ux/) | – | Benutzerflüsse, Gestaltungsrichtlinien und Abgleich mit Nutzerszenarien in docs/ux/ | T-MAN-UX-REVIEW | geplant | offen | – |

### E06 – Slideshow, Galerien und Boxen

Quelle: Ergänzung 6 (Freigabe 1) · 11 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E06.01 | Sämtliche Slideshow-, Galerie- und Boxenvarianten des Auftrags als verbindlicher Bestandteil bestätigt | P1 | 5 | Prozess | – | Alle Varianten als eigene Backlog-Zeilen (A12, A13, A14) geführt | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| E06.02 | Verschiebung einzelner Funktionen in spätere Phasen erlaubt, Verbleib im Backlog | P1 | 5 | Prozess | – | Verschiebung nur als Status „verschoben → Version“ mit Datum, Begründung, Zustimmung | T-MAN-PROCESS-REVIEW | geplant | offen | – |
| E06.03 | Ergänzung: Einfache Auswahl bestehender Bilder und Karten für Slideshows | P1 | 5 | Plugin (vereinswerk/slider) | – | Mediathek-Mehrfachauswahl, Suchauswahl vorhandener Inhalte, Übernahme bestehender Karten als Slide | T-E2E-SLIDER-QUERY, T-E2E-SLIDER-CREATE | geplant | offen | – |
| E06.04 | Ergänzung: Visuelle Sortierung | P1 | 5 | Plugin (vereinswerk/slider) | – | Miniaturleiste mit Drag-and-drop und Buttons | T-E2E-SLIDER-CREATE | geplant | offen | – |
| E06.05 | Ergänzung: Vorschau einzelner Slides | P1 | 5 | Plugin (vereinswerk/slider) | – | Einzelner Slide im Editor in Großansicht (Desktop/Smartphone) prüfbar | T-E2E-SLIDER-CREATE | geplant | offen | – |
| E06.06 | Ergänzung: Unterschiedliche Bildfokuspunkte für Desktop und Smartphone | P1 | 5 | Theme+Plugin (vereinswerk/slider, Cover-Block-Erweiterung) | – | focalPoint + focalPointMobile je Slide und im Hero; optional eigenes Smartphone-Bild | T-E2E-SLIDER-CONFIG, T-E2E-HERO | geplant | offen | – |
| E06.07 | Ergänzung: Möglichkeit zur individuellen Beschriftung | P1 | 5 | Plugin (vereinswerk/slider) | – | Überschrift, Text, bis zu zwei Buttons, Link, Bildunterschrift/Urheber je Slide | T-E2E-SLIDER-CONFIG | geplant | offen | – |
| E06.08 | Ergänzung: Automatische Übernahme globaler Design-Einstellungen | P1 | 5 | Plugin (vereinswerk/slider) | E04.01 | Neuer Slider übernimmt globale Slider-Standards; Abweichungen markiert und rücksetzbar | T-E2E-INHERITANCE, T-E2E-SLIDER-CONFIG | geplant | offen | – |
| E06.09 | Ergänzung: Zugängliche Bedienung ohne zwingende Drag-and-drop-Nutzung | P1 | 5 | Plugin (vereinswerk/slider) | – | Alle Sortier-/Auswahlaktionen per Tastatur und Buttons | T-A11Y-KEYBOARD, T-E2E-SLIDER-CREATE | geplant | offen | – |
| E06.10 | Ergänzung: Einheitliche Kartengestaltung bei unterschiedlich langen Texten, ohne wichtige Inhalte unzugänglich abzuschneiden | P1 | 5 | Theme (Patterns: Boxen, Section Styles) | – | Subgrid; Pflichtinhalte nie abgeschnitten; Editor warnt bei sehr langen Kartentexten | T-VIS-CARDS-EXTREME, T-UNIT-CARD-EXCERPT | geplant | offen | – |
| E06.11 | Masonry, Collagen, filterbare Galerien, Vorher-Nachher-Vergleiche und Kalender-Monatsansicht bleiben dauerhaft im Projektumfang | P1 | 5 | Prozess | A14.03, A14.05, A14.12, A14.11, A14.10, A20.19 | Zeilen bleiben im Backlog (P2); Entfernung nur mit dokumentierter Zustimmung | T-MAN-PROCESS-REVIEW | geplant | offen | P2: verbindlicher Umfang; Verschiebung nach 1.1 nur mit Abstimmung |

### E07 – Sicherheit und Formulardaten

Quelle: Ergänzung 7 (Freigabe 1) · 14 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E07.01 | Ableitung des Verschlüsselungsschlüssels aus wp_salt überprüft | P1 | 1 | Doku (Plan §13.1, ADR-017) | ADR-017 | Befund dokumentiert; wp_salt-Ansatz verworfen, Umschlagverschlüsselung vorgeschlagen | – | – | umgesetzt | – |
| E07.02 | Änderung der WordPress-Sicherheitsschlüssel führt nicht unkontrolliert zum Verlust der Entschlüsselbarkeit | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Test: Salts in wp-config ändern → Einsendungen bleiben entschlüsselbar | T-UNIT-CRYPTO-KEYRING | geplant | offen | – |
| E07.03 | Schlüsselverwaltung: Schlüsselrotation | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | KEK- und DEK-Rotation als Admin-Werkzeug (mit Bestätigung) und per WP-CLI; DEK-Rotation fortsetzbar im Hintergrund | T-UNIT-CRYPTO-KEYRING | geplant | offen | – |
| E07.04 | Schlüsselverwaltung: Wiederherstellung | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Wiederherstellungsschlüssel bei Aktivierung angeboten; Schlüsselbund damit wiederherstellbar; Prüfwert erkennt falschen KEK | T-UNIT-CRYPTO-KEYRING | geplant | offen | – |
| E07.05 | Schlüsselverwaltung: Migration bestehender Daten | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | schema_version an Schlüsselbund und Einsendungen; fortsetzbare Neu-Verschlüsselung mit Sicherung | T-UNIT-CRYPTO-KEYRING, T-UNIT-MIGRATION-SCHEMA | geplant | offen | – |
| E07.06 | Schlüsselverwaltung: Backup- und Restore-Verhalten | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Restore auf neuem Server mit Wiederherstellungsschlüssel erfolgreich | T-UNIT-CRYPTO-KEYRING, T-MAN-BACKUP-RESTORE | geplant | offen | – |
| E07.07 | Schlüsselverwaltung: Dokumentation für Administratoren | P1 | 6, 9 | Doku (Administratorhandbuch) | ADR-017 | Kapitel Schlüsselverwaltung: was zusammen gesichert werden muss, Wiederherstellung, Rotation | T-MAN-DOC-REVIEW | geplant | offen | – |
| E07.08 | Gespeicherte Formulardaten niemals versehentlich öffentlich erreichbar | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | vw_submission nicht öffentlich, nicht in REST, Suche, Feeds, Sitemaps, oEmbed, WXR | T-SEC-SUBMISSIONS-PRIVATE | geplant | offen | – |
| E07.09 | Prüfung: Alle REST-Endpunkte | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Negativtests (anonym, Mitarbeiter, Autor, Redakteur) für „Alle REST-Endpunkte“ ohne Zugriff und ohne Metadaten | T-SEC-SUBMISSIONS-PRIVATE, T-SEC-REST-PERMISSIONS | geplant | offen | – |
| E07.10 | Prüfung: Eingebettete Daten | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Negativtests (anonym, Mitarbeiter, Autor, Redakteur) für „Eingebettete Daten“ ohne Zugriff und ohne Metadaten | T-SEC-SUBMISSIONS-PRIVATE | geplant | offen | – |
| E07.11 | Prüfung: Exporte | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Negativtests (anonym, Mitarbeiter, Autor, Redakteur) für „Exporte“ ohne Zugriff und ohne Metadaten | T-SEC-SUBMISSIONS-PRIVATE | geplant | offen | – |
| E07.12 | Prüfung: Berechtigungen | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Negativtests (anonym, Mitarbeiter, Autor, Redakteur) für „Berechtigungen“ ohne Zugriff und ohne Metadaten | T-SEC-SUBMISSIONS-PRIVATE, T-SEC-CAPS | geplant | offen | – |
| E07.13 | Öffentliche Formulare bei aktiviertem Seiten-Cache mit und ohne JavaScript getestet | P1 | 6 | Plugin (Modul Formulare, Schlüsselverwaltung) | ADR-017 | Testmatrix Cache × JS × Token-Zustand grün (Plan §13.3) | T-E2E-FORM-CACHE | geplant | offen | – |
| E07.14 | Berechtigungen serverseitig durchgesetzt, nicht nur durch Ausblenden von Bedienelementen | P1 | 6 | Theme+Plugin (REST vereinswerk/v1, Admin-Shell) | ADR-017 | Jede Route mit permission_callback ≠ __return_true (CI); direkte Aufrufe ohne Recht abgelehnt | T-SEC-CAPS, T-SEC-REST-PERMISSIONS | geplant | offen | – |

### E08 – Updates und Wiederherstellung

Quelle: Ergänzung 8 (Freigabe 1) · 12 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E08.01 | Signierte Release-Manifeste zusätzlich zu SHA-256-Prüfsummen | P1 | 2, 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | release.json Ed25519-signiert; Paket-Hash geprüft | T-UNIT-UPDATE-SIGNATURE, T-UNIT-RELEASE-MANIFEST | automatisiert – bestanden | in Arbeit | Spike Core-Signaturprüfung in Phase 2; Prüfung umgesetzt (ADR-018); Signierung im Release-Prozess Phase 9; Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| E08.02 | Sichere Prüfung der Herkunft von Updates | P1 | 2, 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Fehlende/ungültige Signatur bricht Update mit verständlicher Meldung ab | T-UNIT-UPDATE-SIGNATURE, T-E2E-UPDATE-NEGATIVE | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| E08.03 | Gegenseitige Kompatibilitätsprüfung von Theme und Begleitplugin | P1 | 2, 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Integrations-API-Version und Versionsbereich beidseitig geprüft | T-UNIT-UPDATE-COMPAT | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| E08.04 | Verständliche Update-Hinweise | P1 | 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Deutsche Kurzinfo, Kennzeichnung Sicherheitsupdate, Hinweis bei Datenmigration | T-E2E-UPDATE, T-MAN-TEXT-REVIEW | geplant | offen | – |
| E08.05 | Anzeige der wichtigsten Änderungen | P1 | 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Änderungen aus Manifest im Update-Dialog und Cockpit | T-E2E-UPDATE | geplant | offen | – |
| E08.06 | Getrennt konfigurierbare automatische Updates | P1 | 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Native Schalter je Theme/Plugin; Option „nur Fehlerbehebungs- und Sicherheitsupdates“ | T-UNIT-UPDATE-AUTO | geplant | offen | – |
| E08.07 | Wiederherstellungsmöglichkeiten bei fehlgeschlagenen Updates oder Datenmigrationen | P1 | 2, 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Rollback des Migrationsschritts, „Erneut versuchen“, N-1-Lesecode; Downgrade dokumentiert | T-UNIT-MIGRATION-SCHEMA, T-E2E-UPDATE-NEGATIVE | geplant | offen | – |
| E08.08 | Tests für Updates von älteren Produktversionen | P1 | 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | E2E: Installation N-1 und N-2 per ZIP, Inhalte anlegen, Update, Prüfung | T-E2E-UPDATE, T-MAN-UPDATE | geplant | offen | – |
| E08.09 | Schutz vor inkompatiblen Versionskombinationen | P1 | 2, 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | upgrader_pre_install stoppt inkompatible Kombination mit Hinweis | T-UNIT-UPDATE-COMPAT, T-E2E-UPDATE-NEGATIVE | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| E08.10 | Möglichst native WordPress-Update-Mechanismen | P1 | 2, 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Update URI + update_themes_/update_plugins_{hostname}; kein eigener Installer | T-E2E-UPDATE | geplant | in Arbeit | – |
| E08.11 | Kein vollständiges eigenes Backup-System; Zusammenarbeit mit Backup-Lösungen dokumentiert | P1 | 9 | Doku (Administratorhandbuch) | ADR-018 | Checkliste vor Updates mit UpdraftPlus, BackWPup, Hoster-Backups | T-MAN-DOC-REVIEW | geplant | offen | – |
| E08.12 | Gezielte Sicherung der durch eigene Migrationen betroffenen Daten | P1 | 2, 9 | Theme+Plugin (Update-Endpunkt) | ADR-018 | Vor jedem Schritt betroffene Optionen/Meta/Zeilen in vw_migration_backup (mit Ablauf) | T-UNIT-MIGRATION-SCHEMA | geplant | offen | – |

### E09 – Designwechsel und Vorlagen

Quelle: Ergänzung 9 (Freigabe 1) · 13 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E09.01 | Designwechsel setzt die vorgesehene Designwelt um, nicht nur Farben und Schriften | P1 | 3, 4b | Theme (Design-Manager) | ADR-005 | Wechsel stellt Tokens, Section Styles, Header/Footer, Karten, Buttons, Hero, Übersichten, Navigation und Animationsstufe um | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| E09.02 | Vorhandene individuelle Anpassungen, Seiteninhalte und Navigationsstrukturen bleiben erhalten | P1 | 4b | Theme (Design-Manager) | ADR-005 | Vergleich vor/nach Wechsel: Inhalte, Menüs, Meta, Optionen, Template Parts unverändert | T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT | geplant | offen | – |
| E09.03 | Test: Wechsel zwischen sämtlichen vier Designs | P1 | 4b | Theme (Design-Manager) | ADR-005 | Alle 12 gerichteten Wechsel | T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT | geplant | offen | – |
| E09.04 | Test: Mehrfacher Wechsel in beide Richtungen | P1 | 4b | Theme (Design-Manager) | ADR-005 | Folgen 1→2→3→4→1 und 4→1→4 | T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT | geplant | offen | – |
| E09.05 | Test: Individuell bearbeitete Header und Footer | P1 | 4b | Theme (Design-Manager) | ADR-005 | Testfall „Individuell bearbeitete Header und Footer“ automatisiert und grün | T-E2E-DESIGN-CUSTOM-PARTS | geplant | offen | – |
| E09.06 | Test: Individuelle Seitenabschnitte | P1 | 4b | Theme (Design-Manager) | ADR-005 | Testfall „Individuelle Seitenabschnitte“ automatisiert und grün | T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT | geplant | offen | – |
| E09.07 | Test: Globale und lokale Gestaltungseinstellungen | P1 | 4b | Theme (Design-Manager) | ADR-005 | Testfall „Globale und lokale Gestaltungseinstellungen“ automatisiert und grün | T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT, T-E2E-INHERITANCE | geplant | offen | – |
| E09.08 | Test: Wiederherstellung designspezifischer Einstellungen | P1 | 4b | Theme (Design-Manager) | ADR-005 | Testfall „Wiederherstellung designspezifischer Einstellungen“ automatisiert und grün | T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT | geplant | offen | – |
| E09.09 | Test: Plugin-Deaktivierung und Reaktivierung | P1 | 4b | Theme (Design-Manager) | ADR-005 | Testfall „Plugin-Deaktivierung und Reaktivierung“ automatisiert und grün | T-E2E-PLUGIN-DEACTIVATE | geplant | offen | – |
| E09.10 | Test: Theme-Wechsel zu einem Fremd-Theme und zurück | P1 | 4b | Theme (Design-Manager) | ADR-005 | Testfall „Theme-Wechsel zu einem Fremd-Theme und zurück“ automatisiert und grün | T-E2E-THEME-SWITCH | geplant | offen | – |
| E09.11 | Designvorschau verursacht keine Änderungen an der veröffentlichten Webseite | P1 | 4b | Theme (Design-Manager) | ADR-005 | Vorschau ohne Schreibvorgänge; nicht cachebar, noindex | T-SEC-PREVIEW, T-UNIT-PREVIEW-NOWRITE | geplant | offen | – |
| E09.12 | Designvorschau macht keine vertraulichen Vorschaudaten öffentlich zugänglich | P1 | 4b | Theme (Design-Manager) | ADR-005 | Anonyme Anfrage mit Vorschauparametern liefert die veröffentlichte Seite; keine Entwurfsdaten in REST | T-SEC-PREVIEW | geplant | offen | – |
| E09.13 | Design 4 nach Freigabe des Netzwerkzugriffs auf Basis der bestehenden Webseite detailliert spezifiziert | P1 | 1b | Doku (docs/designs/tradition.md) | A04.62 | tradition.md mit Token-Tabelle, Komponentenspezifikation, Ressourcenliste, Abweichungen | – | – | umgesetzt | – |

### E10 – Kompatibilität und technische Entscheidungen

Quelle: Ergänzung 10 (Freigabe 1) · 9 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E10.01 | Geplante WordPress- und PHP-Mindestversionen anhand offizieller Primärquellen verifiziert | P1 | 1b | Doku (docs/projekt/core-funktionen.md) | ADR-002 | Versionen mit Primärquelle in core-funktionen.md; ADR-002 bestätigt oder angepasst | – | – | umgesetzt | – |
| E10.02 | Verfügbarkeit sämtlicher benötigter WordPress-Funktionen anhand von Primärquellen belegt | P1 | 1b | Doku (docs/projekt/core-funktionen.md) | ADR-002 | Funktionsliste mit Version und Quelle (Dev Note, Handbuch, Core-Tag) | – | – | umgesetzt | – |
| E10.03 | Entscheidung zwischen kompatiblem Fallback und Anhebung der Mindestversion nachvollziehbar | P1 | 1b, 2 | Doku (docs/projekt/core-funktionen.md) | ADR-002 | Entscheidungsregel (Plan §2) je betroffener Funktion angewendet und dokumentiert | – | – | in Arbeit | – |
| E10.04 | Tatsächliche Voraussetzungen in Dokumentation und Installationspaketen konsistent angegeben | P1 | 2, 9 | Build/CI (tools/requirements.json) | ADR-002 | CI-Prüfung: Header, readme.txt und Doku stimmen mit requirements.json überein | T-UNIT-REQUIREMENTS-SYNC | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| E10.05 | Englische Quellstrings mit vollständiger deutscher Übersetzung in Du-Form (bestätigt) | P1 | 2–9 | Theme+Plugin (languages/) | ADR-009 | Alle Strings übersetzbar; de_DE zu 100 % übersetzt, Du-Form | T-UNIT-I18N, T-MAN-TEXT-REVIEW | geplant | offen | – |
| E10.06 | Formelle Übersetzung de_DE_formal | P3 | 9 | Theme+Plugin (languages/) | ADR-009 | Optionale formelle Übersetzung nach 1.0 | T-UNIT-I18N | geplant | offen | P3: aus Plan ADR-009, keine Auftragsanforderung |
| E10.07 | GPL-2.0-or-later als vorläufige Lizenzierung des Codes bestätigt | P1 | 1 | Doku (ADR-012) | ADR-012, A45.13 | ADR-012 „bestätigt (vorläufig)“ | – | – | umgesetzt | – |
| E10.08 | Lizenzen aller Abhängigkeiten, Schriften, Icons und Demomedien dokumentiert | P1 | 1b, 3, 7, 9 | Doku (docs/projekt/lizenzen.md) | ADR-012 | Lizenzregister vollständig; CI prüft, dass jede Abhängigkeit eingetragen ist | T-UNIT-LICENSE-REGISTER, T-MAN-LICENSE-REVIEW | geplant | in Arbeit | – |
| E10.09 | Verzicht auf Datei-Uploads im öffentlichen Formularsystem in Version 1.0 (bestätigt) | P1 | 6 | Plugin (Modul Formulare) | ADR-006 | Kein Upload-Feldtyp im Formularbaukasten 1.0 | T-SEC-UPLOAD | geplant | offen | – |

### E11 – Nutzertests und Abnahmekriterien

Quelle: Ergänzung 11 (Freigabe 1) · 13 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E11.01 | Benutzerfreundlichkeit als eines der wichtigsten Qualitätsmerkmale | P1 | 2–9 | Prozess | – | Nutzertest-Ziele (Plan §23) Teil der Abnahme | T-MAN-UX-REVIEW | geplant | offen | – |
| E11.02 | Zusätzliches Nutzerszenario: Startseitenabschnitt hinzufügen | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Startseitenabschnitt hinzufügen“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-13 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.03 | Zusätzliches Nutzerszenario: Reihenfolge von Abschnitten verändern | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Reihenfolge von Abschnitten verändern“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-14 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.04 | Zusätzliches Nutzerszenario: Abschnitt vorübergehend ausblenden | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Abschnitt vorübergehend ausblenden“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-15 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.05 | Zusätzliches Nutzerszenario: Eine Box individuell gestalten | P1 | 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Eine Box individuell gestalten“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-16 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.06 | Zusätzliches Nutzerszenario: Globale Einstellungen einer Box wiederherstellen | P1 | 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Globale Einstellungen einer Box wiederherstellen“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-17 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.07 | Zusätzliches Nutzerszenario: Vorlage anhand einer Vorschau auswählen | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Vorlage anhand einer Vorschau auswählen“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-18 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.08 | Zusätzliches Nutzerszenario: Eine versehentliche Layoutänderung korrigieren | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Eine versehentliche Layoutänderung korrigieren“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-19 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.09 | Zusätzliches Nutzerszenario: Eine Slideshow ohne technische Vorkenntnisse erstellen | P1 | 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Eine Slideshow ohne technische Vorkenntnisse erstellen“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-20 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.10 | Zusätzliches Nutzerszenario: Eine Änderung zunächst nur in der Vorschau ansehen | P1 | 4b, 6, 8 | Prozess (docs/tests/nutzertests/) | – | Szenario „Eine Änderung zunächst nur in der Vorschau ansehen“ mit 3–5 Laien protokolliert; Ziel ≥ 80 % ohne Hilfe, SEQ ≥ 5,5 | T-USER-21 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |
| E11.11 | Dokumentation, welche Tests tatsächlich automatisiert oder manuell durchgeführt wurden | P1 | 2–9 | Prozess (docs/tests/nutzertests/) | – | Jeder Phasenbericht listet Tests mit Status, CI-Lauf bzw. Person/Datum/Gerät | T-MAN-PHASE-REPORT | geplant | offen | – |
| E11.12 | Geplante, aber noch nicht durchgeführte Tests eindeutig gekennzeichnet | P1 | 1b | Doku (Backlog, Testkatalog) | – | Teststatus-Werte gemäß Plan §20 in Backlog und Testkatalog; initial „geplant“ | T-MAN-PHASE-REPORT | geplant | umgesetzt | – |
| E11.13 | Reale Nutzertests, Screenreader-Tests und Tests auf echten Mobilgeräten nie ohne Durchführung als bestanden gekennzeichnet | P1 | 2–9 | Prozess (docs/tests/nutzertests/) | – | „bestanden“ nur mit ausgefülltem Protokoll; Emulation heißt „emuliert“ | T-MAN-PHASE-REPORT, T-MAN-SCREENREADER, T-MAN-MOBILE-DEVICES | geplant | offen | Claude kann diese Tests nicht selbst durchführen |

### E12 – Projektsteuerung

Quelle: Ergänzung 12 (Freigabe 1) · 35 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| E12.01 | Dauerhaft gepflegtes Projekt-Backlog | P1 | 1b | Doku (docs/projekt/backlog.md) | – | backlog.md im Repository, nach jeder Phase aktualisiert | – | – | umgesetzt | – |
| E12.02 | Backlog enthält: Sämtliche Anforderungen aus dem ursprünglichen Projektauftrag | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Jeder Aufzählungspunkt der Abschnitte 1–47 als eigene Zeile | – | – | umgesetzt | – |
| E12.03 | Backlog enthält: Status jeder Anforderung | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Backlog führt „Status jeder Anforderung“ für jede Zeile bzw. als eigenen Abschnitt | – | – | umgesetzt | – |
| E12.04 | Backlog enthält: Zuordnung zur Entwicklungsphase | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Backlog führt „Zuordnung zur Entwicklungsphase“ für jede Zeile bzw. als eigenen Abschnitt | – | – | umgesetzt | – |
| E12.05 | Backlog enthält: Abhängigkeiten | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Backlog führt „Abhängigkeiten“ für jede Zeile bzw. als eigenen Abschnitt | – | – | umgesetzt | – |
| E12.06 | Backlog enthält: Abnahmekriterien | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Backlog führt „Abnahmekriterien“ für jede Zeile bzw. als eigenen Abschnitt | – | – | umgesetzt | – |
| E12.07 | Backlog enthält: Testergebnisse | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Backlog führt „Testergebnisse“ für jede Zeile bzw. als eigenen Abschnitt | – | – | umgesetzt | – |
| E12.08 | Backlog enthält: Bekannte Einschränkungen | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Backlog führt „Bekannte Einschränkungen“ für jede Zeile bzw. als eigenen Abschnitt | – | – | umgesetzt | – |
| E12.09 | Backlog enthält: Offene Entscheidungen | P1 | 1b | Doku (docs/projekt/backlog.md) | – | Backlog führt „Offene Entscheidungen“ für jede Zeile bzw. als eigenen Abschnitt | – | – | umgesetzt | – |
| E12.10 | Keine ursprünglich vereinbarte Anforderung ohne Dokumentation und ausdrückliche Abstimmung entfernt | P1 | 1b, 2–9 | Prozess | – | Änderungsprotokoll: jede Umfangsänderung mit Datum, Begründung und Zustimmung; keine Zeile gelöscht | T-MAN-PROCESS-REVIEW | geplant | in Arbeit | – |
| E12.11 | Anforderungsmatrix: Auftrag → Komponenten, Entwicklungsphasen, Abnahmetests | P1 | 1b | Doku (docs/projekt/anforderungsmatrix.md) | – | Matrix deckt A01–A47, E01–E12, Q1–Q6 ab | – | – | umgesetzt | – |
| E12.12 | Konsistenzprüfung Backlog ↔ Matrix ↔ Testkatalog | P1 | 1b, 2 | Build/CI (tools/check-backlog) | – | Skript prüft: jede Backlog-ID in der Matrix, jede Test-ID im Testkatalog | T-UNIT-BACKLOG-CONSISTENCY | geplant | in Arbeit | Einmalige Prüfung in 1b per Skript; dauerhaftes CI-Werkzeug ab Phase 2 (Plan §27.2) |
| E12.13 | Phasenbericht enthält: Umgesetzte Funktionen | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Umgesetzte Funktionen“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.14 | Phasenbericht enthält: Technische Entscheidungen | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Technische Entscheidungen“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.15 | Phasenbericht enthält: Durchgeführte Tests | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Durchgeführte Tests“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.16 | Phasenbericht enthält: Testergebnisse | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Testergebnisse“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.17 | Phasenbericht enthält: Gefundene und behobene Fehler | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Gefundene und behobene Fehler“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.18 | Phasenbericht enthält: Verbleibende Einschränkungen | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Verbleibende Einschränkungen“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.19 | Phasenbericht enthält: Offene Anforderungen | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Offene Anforderungen“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.20 | Phasenbericht enthält: Nächste Entwicklungsschritte | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Nächste Entwicklungsschritte“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.21 | Phasenbericht enthält: Git-Commits | P1 | 1b | Doku (docs/berichte/) | – | Phasenbericht enthält Abschnitt „Git-Commits“ (Vorlage Plan §27.3) | – | – | umgesetzt | – |
| E12.22 | Vorlage für Phasenberichte | P1 | 1b | Doku (docs/berichte/vorlage-phasenbericht.md) | – | Vorlage mit den neun Abschnitten liegt vor | – | – | umgesetzt | – |
| E12.23 | Auflage aus Freigabe: Entwicklungsplan, Architekturentscheidungen und Backlog aktualisieren | P1 | 1b | Prozess | – | Auflage „Entwicklungsplan, Architekturentscheidungen und Backlog aktualisieren“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.24 | Auflage aus Freigabe: Vollständige Projektdokumentation im Repository anlegen | P1 | 1b | Prozess | – | Auflage „Vollständige Projektdokumentation im Repository anlegen“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.25 | Auflage aus Freigabe: Notwendige Netzwerkfreigaben beantragen | P1 | 1b | Prozess | – | Auflage „Notwendige Netzwerkfreigaben beantragen“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | Hosts: wir-mittendrin.de, wordpress.org, api/downloads/developer/make.wordpress.org, schemas.wp.org, php.net |
| E12.26 | Auflage aus Freigabe: Phase 1b vollständig durchführen | P1 | 1b | Prozess | – | Auflage „Phase 1b vollständig durchführen“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.27 | Auflage aus Freigabe: Bestehende Webseite inklusive Seitentypen und mobiler Darstellung analysieren | P1 | 1b | Prozess | A04.62 | Auflage „Bestehende Webseite inklusive Seitentypen und mobiler Darstellung analysieren“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.28 | Auflage aus Freigabe: Detaillierte Gestaltungsspezifikation für Design 4 erstellen | P1 | 1b | Prozess | E09.13 | Auflage „Detaillierte Gestaltungsspezifikation für Design 4 erstellen“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.29 | Auflage aus Freigabe: WordPress- und PHP-Versionen sowie benötigte Funktionen an Primärquellen verifizieren | P1 | 1b | Prozess | E10.01 | Auflage „WordPress- und PHP-Versionen sowie benötigte Funktionen an Primärquellen verifizieren“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.30 | Auflage aus Freigabe: Erkenntnisse, technische Entscheidungen, offene Punkte und Einschränkungen dokumentieren | P1 | 1b | Prozess | – | Auflage „Erkenntnisse, technische Entscheidungen, offene Punkte und Einschränkungen dokumentieren“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.31 | Auflage aus Freigabe: Ergebnisse committen und in das GitHub-Repository übertragen | P1 | 1b | Prozess | – | Auflage „Ergebnisse committen und in das GitHub-Repository übertragen“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.32 | Auflage aus Freigabe: Bestehende Live-Webseite nicht verändern | P1 | 1b, 7 | Prozess | – | Nur lesender, schonender Zugriff; keine Formularabsendungen, keine Logins | – | – | in Arbeit | – |
| E12.33 | Auflage aus Freigabe: Phasenbericht 1b mit Analyseergebnissen und Gestaltungsspezifikation vorlegen | P1 | 1b | Doku (docs/berichte/) | – | Auflage „Phasenbericht 1b mit Analyseergebnissen und Gestaltungsspezifikation vorlegen“ erfüllt und im Phasenbericht 1b belegt | – | – | umgesetzt | – |
| E12.34 | Auflage aus Freigabe: Vor Beginn von Phase 2 auf Freigabe warten | P1 | 1b | Prozess | – | Auflage „Vor Beginn von Phase 2 auf Freigabe warten“ erfüllt und im Phasenbericht 1b belegt | – | – | in Arbeit | – |
| E12.35 | Auflage aus Freigabe: Vereinbarter Funktionsumfang bleibt vollständig erhalten | P1 | 1b, 2–9 | Prozess | – | Keine Zeile gelöscht; Änderungsprotokoll ohne nicht abgestimmte Umfangsänderung | T-MAN-PROCESS-REVIEW | geplant | in Arbeit | – |

## 7. Qualitätspunkte aus Freigabe 2 (Q1–Q6)

Feinaufschlüsselung der sechs Qualitätspunkte aus Freigabe 2 nach dem Konzept in Plan §28; Gruppen-IDs `Q1` … `Q6`, Einträge `Q1.01` …

### Q1 – Entwurfsebene kollidiert nicht mit dem Site Editor

Quelle: Qualitätspunkt Q1 (Freigabe 2, Plan §28) · 5 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| Q1.01 | Entwurf speichert die Basis-Revision der Global Styles (ID, post_modified, Hash) | P1 | 2, 4b | Theme (Einstellungs-Registry, Design-Manager) | ADR-005 | Entwurfsdatensatz enthält ID, post_modified und Hash der Global-Styles-Basis | T-UNIT-REGISTRY-DRAFT, T-E2E-DRAFT-CONFLICT | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| Q1.02 | Beim Veröffentlichen Vergleich mit der Basis; bei Änderung im Site Editor wird nichts überschrieben | P1 | 2, 4b | Theme (Einstellungs-Registry, Design-Manager) | ADR-005 | Änderung im Site Editor nach Entwurfsbeginn bleibt beim Veröffentlichen erhalten | T-E2E-DRAFT-CONFLICT | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| Q1.03 | Verständliche Zusammenführung pro Eigenschaft | P1 | 2, 4b | Theme (Einstellungs-Registry, Design-Manager) | ADR-005 | Dialog nennt geänderte Eigenschaften beider Seiten und bietet Übernahme an | T-E2E-DRAFT-CONFLICT | automatisiert – bestanden | in Arbeit | Unabhängige Änderungen werden automatisch zusammengeführt; Oberfläche für Konflikte Phase 4b; Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| Q1.04 | Entwurf enthält nur Differenzen (geänderte Pfade), kein vollständiges Abbild | P1 | 2, 4b | Theme (Einstellungs-Registry, Design-Manager) | ADR-005 | Entwurf speichert ausschließlich geänderte Pfade (Unit-Test mit Fixture) | T-UNIT-REGISTRY-DRAFT | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| Q1.05 | Site Editor zeigt einen Hinweis, wenn ein Vereinswerk-Entwurf existiert | P1 | 2, 4b | Theme (Einstellungs-Registry, Design-Manager) | ADR-005 | Bei offenem Entwurf erscheint im Site Editor ein Hinweis mit Link zum Entwurf | T-E2E-DRAFT-CONFLICT | geplant | offen | – |

### Q2 – Demo entfernen löscht nichts Produktives

Quelle: Qualitätspunkt Q2 (Freigabe 2, Plan §28) · 6 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| Q2.01 | Beim Import pro Objekt Kennzeichnung _vereinswerk_demo und Fingerabdruck (Inhalts-/Datei-Hash, post_modified) | P1 | 7 | Plugin (Modul Demo) | ADR-021, A37.20 | Jedes importierte Objekt trägt Demo-Kennung und Fingerabdruck (Unit-Test) | T-UNIT-DEMO-FINGERPRINT | geplant | offen | – |
| Q2.02 | Entfernt wird nur, was unverändert ist und nirgends außerhalb von Demo-Inhalten verwendet wird | P1 | 7 | Plugin (Modul Demo) | ADR-021, A37.20 | Geänderte oder anderweitig verwendete Demo-Objekte bleiben beim Entfernen erhalten | T-UNIT-DEMO-USAGE, T-E2E-DEMO-REMOVE | geplant | offen | – |
| Q2.03 | Verwendungsprüfung umfasst Block-Referenzen, Beitragsbilder, Galerien, Menüs, Template Parts, Optionen, Patterns und Meta | P1 | 7 | Plugin (Modul Demo) | ADR-021, A37.20 | Für jede Referenzart erkennt die Prüfung die Verwendung (Fixture je Art) | T-UNIT-DEMO-USAGE | geplant | offen | – |
| Q2.04 | Verändertes oder Verwendetes wird behalten und aufgelistet, mit Option „als eigenen Inhalt übernehmen“ | P1 | 7 | Plugin (Modul Demo) | ADR-021, A37.20 | Ergebnisliste nennt behaltene Objekte mit Grund; Übernahme entfernt die Demo-Kennung | T-E2E-DEMO-REMOVE | geplant | offen | – |
| Q2.05 | Vorschau mit Liste vor dem Löschen | P1 | 7 | Plugin (Modul Demo) | ADR-021, A37.20 | Vor dem Entfernen Liste „wird entfernt / bleibt erhalten“ mit Bestätigung | T-E2E-DEMO-REMOVE | geplant | offen | – |
| Q2.06 | Inhalte wandern in den Papierkorb; Medien werden erst nach erneuter Bestätigung gelöscht | P1 | 7 | Plugin (Modul Demo) | ADR-021, A37.20 | Inhalte im Papierkorb wiederherstellbar; Medien erst nach zweiter Bestätigung gelöscht | T-E2E-DEMO-REMOVE | geplant | offen | – |

### Q3 – Gleichzeitige Bearbeitung ohne stilles Überschreiben

Quelle: Qualitätspunkt Q3 (Freigabe 2, Plan §28) · 6 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| Q3.01 | Inhalte: native Beitragssperre („wird gerade bearbeitet von …“) | P1 | 2, 4b | Theme+Plugin (Core-Beitragssperre) | ADR-022 | Zweiter Benutzer sieht Sperrhinweis und kann nicht unbemerkt überschreiben | T-E2E-CONCURRENCY | geplant | offen | – |
| Q3.02 | Echtzeit-Zusammenarbeit aus WordPress 7.0 prüfen | P1 | 1b | Doku (docs/projekt/core-funktionen.md) | ADR-022 | Verfügbarkeit und Eignung mit Primärquelle dokumentiert | – | – | umgesetzt | – |
| Q3.03 | Optimistisches Sperren für Vereinswerk-Einstellungen, Designs und Assistenten (revision/ETag, If-Match) | P1 | 2, 4b | Theme+Plugin (Einstellungs-Registry, REST vereinswerk/v1) | ADR-022 | Schreib-APIs lehnen Anfragen ohne aktuelle revision/ETag ab | T-UNIT-OPTIMISTIC-LOCK, T-E2E-CONCURRENCY | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| Q3.04 | Bei Abweichung HTTP 409 mit verständlicher Meldung und Zusammenführungsangebot | P1 | 2, 4b | Theme+Plugin (Einstellungs-Registry, REST vereinswerk/v1) | ADR-022 | Konfliktfall liefert 409; Oberfläche zeigt wer/wann geändert hat und bietet Ansehen/Zusammenführen | T-UNIT-OPTIMISTIC-LOCK, T-E2E-CONCURRENCY | automatisiert – bestanden | in Arbeit | Nachweis: lokaler Lauf 28.11.2026 (PHPUnit 43, Vitest 11, E2E 13), CI-Lauf siehe Phasenbericht 2 |
| Q3.05 | Weiche Sperre per Heartbeat-API mit Anzeige, wer einen Bereich geöffnet hat | P1 | 2, 4b | Theme+Plugin (Einstellungs-Registry, REST vereinswerk/v1) | ADR-022 | Zweiter Benutzer sieht, wer den Bereich gerade geöffnet hat | T-E2E-CONCURRENCY | geplant | offen | – |
| Q3.06 | Formular-, Projekt- und Termin-Meta über den Beitrags-Lock | P1 | 6 | Plugin (Module Formulare, Projekte, Veranstaltungen) | ADR-022 | Meta-Änderungen zweier Benutzer am selben Beitrag lösen den Core-Sperrhinweis aus | T-E2E-CONCURRENCY | geplant | offen | – |

### Q4 – Administration als eigenständige Premium-Anwendung

Quelle: Qualitätspunkt Q4 (Freigabe 2, Plan §28) · 6 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| Q4.01 | Eigene App-Hülle in wp-admin mit Vollflächen-Layout und eigener Navigation der drei Aufgabenbereiche | P1 | 4a, 4b | Theme (Admin-Shell, packages/admin-ui) | ADR-020, E02.01 | App-Hülle mit eigener Navigation; visuelle Regression gegen freigegebene Entwürfe | T-VIS-ADMIN | geplant | offen | – |
| Q4.02 | Eigene Kopfzeile mit Vereinslogo, Design-Status und Vorschau-/Veröffentlichen-Leiste | P1 | 4a, 4b | Theme (Admin-Shell, packages/admin-ui) | ADR-020 | Kopfzeile zeigt Logo, aktives Design, Entwurfsstatus und Aktionen auf allen App-Seiten | T-VIS-ADMIN | geplant | offen | – |
| Q4.03 | Eigenes Admin-Designsystem (Typografie, Abstände, Farben, Zustände, Mikroanimationen mit Reduced Motion, Illustrationen für leere Zustände) | P1 | 4a, 4b | Theme (Admin-Shell, packages/admin-ui) | ADR-020 | Gestaltungsrichtlinien dokumentiert und in allen App-Bildschirmen angewendet; axe ohne Verstöße | T-VIS-ADMIN, T-A11Y-ADMIN | geplant | offen | – |
| Q4.04 | Basis @wordpress/components für Barrierefreiheit und Core-Updates | P1 | 4a, 4b | Theme (Admin-Shell, packages/admin-ui) | ADR-020 | UI ausschließlich aus @wordpress/components + packages/admin-ui; kein eigenes UI-Framework | T-A11Y-ADMIN, T-MAN-CODE-REVIEW | geplant | offen | – |
| Q4.05 | WP-Admin-Menüleiste bleibt erreichbar; Hinweise anderer Plugins in eigenem Hinweisbereich | P1 | 4a, 4b | Theme (Admin-Shell, packages/admin-ui) | ADR-020 | Admin-Leiste sichtbar; fremde admin_notices erscheinen im Hinweisbereich statt im Layout | T-E2E-ADMIN-NAV | geplant | offen | – |
| Q4.06 | Abnahme der Qualität in Phase 4a anhand der Entwürfe | P1 | 4a | Doku (docs/ux/) | ADR-020 | Entwürfe vom Auftraggeber freigegeben, bevor 4b beginnt | T-MAN-UX-REVIEW | geplant | offen | – |

### Q5 – Einsteigermodus konsequent für Laien

Quelle: Qualitätspunkt Q5 (Freigabe 2, Plan §28) · 8 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| Q5.01 | Einsteigermodus aus den Nutzertests abgeleitet; jede Option mit Begründung aus einem Nutzerszenario | P1 | 4a, 4b, 8 | Theme (Einsteigermodus) | ADR-020, ADR-013 | „Einsteigermodus aus den Nutzertests abgeleitet; jede Option mit Begründung aus einem Nutzerszenario“ umgesetzt und per Review/Nutzertest belegt | T-MAN-UX-REVIEW | geplant | offen | – |
| Q5.02 | Standard zuerst | P1 | 4a, 4b, 8 | Theme (Einsteigermodus) | ADR-020, ADR-013 | „Standard zuerst“ umgesetzt und per Review/Nutzertest belegt | T-MAN-UX-REVIEW | geplant | offen | – |
| Q5.03 | Maximal 5–7 sichtbare Optionen pro Bereich | P1 | 4a, 4b, 8 | Theme (Einsteigermodus) | ADR-020, ADR-013 | „Maximal 5–7 sichtbare Optionen pro Bereich“ umgesetzt und per Review/Nutzertest belegt | T-MAN-UX-REVIEW, T-E2E-BEGINNER-EDITOR | geplant | offen | – |
| Q5.04 | Auswahl über Bilder statt Zahlen | P1 | 4a, 4b, 8 | Theme (Einsteigermodus) | ADR-020, ADR-013 | „Auswahl über Bilder statt Zahlen“ umgesetzt und per Review/Nutzertest belegt | T-MAN-UX-REVIEW | geplant | offen | – |
| Q5.05 | Keine Einheiten (px/rem) und keine Fachbegriffe | P1 | 4a, 4b, 8 | Theme (Einsteigermodus) | ADR-020, ADR-013 | „Keine Einheiten (px/rem) und keine Fachbegriffe“ umgesetzt und per Review/Nutzertest belegt | T-MAN-UX-REVIEW, T-MAN-TEXT-REVIEW | geplant | offen | – |
| Q5.06 | Jede Aktion umkehrbar | P1 | 4a, 4b, 8 | Theme (Einsteigermodus) | ADR-020, ADR-013 | „Jede Aktion umkehrbar“ umgesetzt und per Review/Nutzertest belegt | T-E2E-REVISIONS, T-MAN-UX-REVIEW | geplant | offen | – |
| Q5.07 | Prüfung über eine Einsteiger-Checkliste pro Bildschirm im UX-Review | P1 | 4a, 4b | Theme (Einsteigermodus) | ADR-020, ADR-013 | „Prüfung über eine Einsteiger-Checkliste pro Bildschirm im UX-Review“ umgesetzt und per Review/Nutzertest belegt | T-MAN-UX-REVIEW | geplant | offen | – |
| Q5.08 | Prüfung über Messwerte der Nutzertests (Fehlklicks, Hilfebedarf) | P1 | 4b, 6, 8 | Prozess (Nutzertests) | ADR-020, ADR-013 | „Prüfung über Messwerte der Nutzertests (Fehlklicks, Hilfebedarf)“ umgesetzt und per Review/Nutzertest belegt | T-USER-01, T-USER-13, T-USER-16, T-USER-18, T-USER-20 | geplant | offen | Reale Testpersonen erforderlich; von Claude nicht durchführbar |

### Q6 – Designbewertung an vollständigen Webseiten

Quelle: Qualitätspunkt Q6 (Freigabe 2, Plan §28) · 7 Einträge

| ID | Anforderung | Prio | Phase | Komponente(n) | Abhängigkeiten | Abnahmekriterium | Test-ID(s) | Teststatus | Status | Einschränkungen/Entscheidungen |
|---|---|---|---|---|---|---|---|---|---|---|
| Q6.01 | Abnahme jedes Designs an einer vollständig gerenderten Demowebsite | P1 | 7, 8 | Theme (Style Variations); Plugin (Modul Demo) | ADR-023 | Für jedes Design liegt eine vollständige Demowebsite mit Bewertung vor | T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| Q6.02 | Alle Seitentypen: Start, Über uns, Projekte (Übersicht, Detail), Aktuelles, Beitrag, Termine, Termin, Team, Partner, Spenden, Mitgliedschaft, Kontakt, Galerie, FAQ, Downloads, Suche, 404 | P1 | 7, 8 | Theme (Style Variations); Plugin (Modul Demo) | ADR-023 | Alle 17 Seitentypen je Design gerendert und bewertet | T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| Q6.03 | Ganzseiten-Screenshots in 1440/1024/768/390 px | P1 | 3, 7, 8 | Theme (Style Variations); Plugin (Modul Demo) | ADR-023 | Ganzseiten-Screenshots je Seitentyp × 4 Breakpoints × 4 Designs archiviert | T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| Q6.04 | Begehbare Instanz je Design (wp-env/Staging) | P1 | 7, 8 | Build/CI (wp-env, Staging) | ADR-023 | Instanz je Design für den Auftraggeber begehbar (Zugang dokumentiert) | T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-MAN-DESIGN-REVIEW | geplant | offen | – |
| Q6.05 | Bewertungsbogen: Gesamteindruck, Konsistenz, Typografie, Farben, Abstände, Bilder, Mobile | P1 | 7, 8 | Theme (Style Variations); Plugin (Modul Demo) | ADR-023 | Ausgefüllter Bewertungsbogen je Design mit allen sieben Kriterien | T-MAN-DESIGN-REVIEW | geplant | offen | – |
| Q6.06 | Einzelkomponenten-Tests ergänzen die Gesamtbewertung nur | P1 | 3, 7, 8 | Prozess | ADR-023 | Designabnahme stützt sich auf die Gesamtbewertung; Komponententests nur ergänzend aufgeführt | T-MAN-DESIGN-REVIEW, T-VIS-PATTERNS | geplant | offen | – |
| Q6.07 | Visuelle Baseline der vier Designs in Phase 3 | P1 | 3 | Theme (Style Variations); Plugin (Modul Demo) | ADR-023 | Baseline-Screenshots der 4 Designs × 4 Breiten in Phase 3 erstellt | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW | geplant | offen | – |

## 8. Offene Entscheidungen

Architekturentscheidungen mit Status „vorgeschlagen“ bzw. „Spike ausstehend“ (Quelle: `docs/adr/README.md`, Stand 27.11.2026) und weitere offene Punkte. Bestätigte bzw. entschiedene ADRs (ADR-001, ADR-004, ADR-006, ADR-009, ADR-020 Grundstruktur) sind hier nicht aufgeführt.

### 8.1 ADRs mit offenem Status

| ADR | Thema | Status | Betroffene Backlog-IDs | Klärung |
|---|---|---|---|---|
| ADR-002 | Kompatibilität (WP ≥ 7.0, PHP ≥ 8.3, `requirements.json`) | vorgeschlagen – Verifikation Phase 1b läuft | A03.14, A03.15, E10.01–E10.04 | Phase 1b (Primärquellen) |
| ADR-003 | Monorepo mit npm-Workspaces + Composer | vorgeschlagen | A44.10, A44.11 | Phase 2 |
| ADR-005 | Designwechsel: Snapshots, Global-Styles-Revisionen, Entwurfsebene, sichere Vorschau (inkl. Q1) | Spike in Phase 2 ausstehend | A04.94–A04.99, E09, Q1 | Spike Phase 2 |
| ADR-007 | Veranstaltungen: CPT + Termin-Tabelle, eigene Wiederholungsregeln | vorgeschlagen | A20 | Phase 6 |
| ADR-008 | Frontend-JS auf Interactivity API, keine Drittbibliotheken (Ausnahme QR-Bibliothek) | vorgeschlagen | A12, A23.10, A32 | Phase 2/5 |
| ADR-010 | Schriften lokal, OFL, Schriftpaare je Design | vorgeschlagen | A17.17, A17.25, A04.27 | Phase 3 |
| ADR-011 | Demomedien nur CC0 oder selbst erstellt | vorgeschlagen | A37 | Phase 7 |
| ADR-012 | Lizenz GPL-2.0-or-later (vorläufig), Lizenzregister | bestätigt (vorläufig) – finale Festlegung vor Release | A45.13, E10.07, E10.08 | Phase 9 |
| ADR-013 | Mechanik des Einsteigermodus | Spike in Phase 2 ausstehend | A06, A10.55, Q5 | Spike Phase 2 |
| ADR-014 | SEO-Basis nur ohne erkanntes SEO-Plugin | vorgeschlagen | A31 | Phase 6 |
| ADR-015 | Unterstützte Integrationen (getestet vs. grundsätzlich möglich) | vorgeschlagen | A42, A30.15, A31.15 | Phase 6/8 |
| ADR-016 | Seitenaufbau-Panel (Variante A/B), Startseite als statische Seite | Spike in Phase 2 ausstehend (Prototyp A/B) | E01, A10.01–A10.03 | Prototyp Phase 2 |
| ADR-017 | Schlüsselverwaltung für Formulardaten (Umschlagverschlüsselung) | vorgeschlagen | E07, A25.33 | Phase 6 |
| ADR-018 | Updates mit Ed25519-signierten Manifesten und Paketen | vorgeschlagen; Spike Signaturprüfung in Phase 2 | E08, A45.15 | Spike Phase 2 |
| ADR-019 | Vererbung globaler und individueller Gestaltung | vorgeschlagen | E04, A17 | Spike Phase 2 (Vererbungsanzeige), Phase 4b |
| ADR-020 | Admin-Informationsarchitektur – Ergänzungen Q4/Q5 | Grundstruktur bestätigt; Q4/Q5-Ergänzungen vorgeschlagen | Q4, Q5, E02 | Phase 4a (Entwürfe) |
| ADR-021 | Sicheres Entfernen von Demoinhalten (Q2) | vorgeschlagen | Q2, A37.21 | Phase 7 |
| ADR-022 | Gleichzeitige Bearbeitung, optimistisches Sperren (Q3) | vorgeschlagen | Q3, A34.01 | Phase 2 (Registry-API), 4b |
| ADR-023 | Designabnahme an vollständigen Webseiten (Q6) | vorgeschlagen | Q6, A46.02, A46.09–A46.17 | Phase 3/7/8 |

### 8.2 Weitere offene Punkte (ohne eigene ADR)

| Nr. | Offener Punkt | Betroffene Backlog-IDs | Klärung |
|---|---|---|---|
| OE-01 | Core-Verfügbarkeit von Registerkarten-, Breadcrumbs- und Accordion-Block sowie Blocksichtbarkeit (pro Gerät?) in WP 7.0/7.1 → eigener Block oder Core-Block | A26.04, A15.22, A10.33, A10.53, E01.10 | **Ergebnis 1b:** Accordion (6.9), Breadcrumbs (7.0), Icon (7.0), Tabs (7.1) sind Core-Blöcke → kein eigener Block; Blocksichtbarkeit ab 7.0 nur per CSS mit festen Breakpoints (Seitenaufbau-Ausblenden daher über eigenes Attribut, Spike Phase 2) |
| OE-02 | Liste der unterstützten Consent-Management-Plugins (Ziel: Complianz, Real Cookie Banner, Borlabs) | A30.15, A42.07 | Phase 6 |
| OE-03 | Echtzeit-Zusammenarbeit in WP 7.0 nutzbar? | Q3.02 | **Ergebnis 1b:** nicht im Core (aus 7.0 entfernt, 7.1 nicht aktiv, nicht auf 7.2-Roadmap) → optimistisches Sperren nach ADR-022 |
| OE-04 | Konkrete Plugins für Kompatibilitätstests „Sicherheit“ und „Mitgliederverwaltung“ noch nicht festgelegt | A42.03, A42.09 | Phase 6, Abstimmung mit Auftraggeber |
| OE-05 | Kein eigenes Nutzerszenario für „Galerie erstellen“ (Abnahmekriterium A46); Vorschlag: zusätzliches Szenario oder Teilaufgabe in T-USER-05 – nur mit Zustimmung | A46.22 | **Entschieden 28.11.2026:** Szenario T-USER-22 „Galerie erstellen“ aufgenommen (Zustimmung Auftraggeber) |
| OE-06 | Testumgebung: Docker-Daemon lief bei der Planung nicht; wp-env vs. WordPress Playground CLI | A44.12 | Spike Phase 2 |
| OE-07 | Originalschrift von „Wir mittendrin“: Lizenz nachgewiesen oder OFL-Alternative | A04.64, A04.87 | **Ergebnis 1b:** Referenz nutzt Open Sans (OFL-1.1) → wird aus offizieller Quelle neu eingebunden; erledigt |
| OE-08 | Referenzpfade (Soll-Schrittzahl) der Nutzerszenarien | T-USER-01 … T-USER-22 | nach Freigabe der UX-Entwürfe (Phase 4a) |
| OE-09 | Mindestversion: Fallback oder Anhebung für Funktionen erst ab WP 7.1 (z. B. Icon-API) | E10.03, A13.08 | **Entschieden 28.11.2026:** Minimum WP 7.1 (ADR-002, Zustimmung Auftraggeber) |

## 9. Bekannte Einschränkungen

| Nr. | Einschränkung | Betroffene Backlog-IDs | Umgang |
|---|---|---|---|
| BE-01 | **Reale Nutzertests** mit unerfahrenen Vereinsmitgliedern kann Claude nicht durchführen. | A43.31–A43.43, E11.02–E11.10, A46.18–A46.28, Q5.08 | Claude bereitet Protokolle, Startzustände und Testumgebung vor; Durchführung durch Menschen aus dem Verein; Status bleibt „geplant“ bis Protokoll vorliegt |
| BE-02 | **Screenreader-Tests** (NVDA, VoiceOver, TalkBack) kann Claude nicht durchführen. | A29.11, A43.18, A12.38 | Durchführung durch Testende mit Hilfstechnik; automatisierte axe-Tests ersetzen das nicht |
| BE-03 | **Tests auf echten Mobilgeräten und Tablets** (Touch, Wischgesten, iOS/Android) kann Claude nicht durchführen; Playwright-Geräte sind nur „emuliert“. | A43.13, A43.16, A43.42, A12.30, A14.27, A28.15 | Emulierte Tests als „emuliert“ kennzeichnen; echte Geräte durch Testende |
| BE-04 | **Manuelle Browsertests** in Safari/Edge auf echten Systemen sind in der Claude-Umgebung nicht möglich (nur Playwright-Engines Chromium/Firefox/WebKit). | A43.12 | Durchführung durch Testende; Playwright-WebKit nur als Näherung |
| BE-05 | **Originalressourcen der Referenzseite** (Logo, Bilder, PDFs, Schriftlizenz) müssen vom Verein rechtmäßig bereitgestellt werden; bis dahin gekennzeichnete Platzhalter. | A04.88, A04.89, A38.08, A37.17 | Ressourcenliste in Phase 1b; Platzhalter dokumentiert |
| BE-06 | **Nicht öffentliche TYPO3-Inhalte** können nur mit bereitgestellten Zugängen übernommen werden. | A38.16 | Zugänge durch den Verein; sonst nur öffentliche Inhalte |
| BE-07 | **Netzwerkzugriff**: Referenzanalyse und Primärquellen-Verifikation hängen von der Netzwerkfreigabe ab (wir-mittendrin.de, wordpress.org, php.net waren bei der Planung blockiert). | A02.03, A04.62–A04.82, E09.13, E10.01–E10.03, E12.25 | Freigabe beantragt (E12.25); Versionsangaben im Plan bis zur Verifikation vorläufig |
| BE-08 | **Live-Webseite** www.wir-mittendrin.de wird nicht verändert; Analyse nur lesend und schonend (keine Formulare, keine Logins). | A38.14, E12.32 | Verbindlich für alle Phasen |
| BE-09 | **Rechtstexte** werden nur als gekennzeichnete Platzhalter bereitgestellt; keine Rechtsberatung, keine Rechtssicherheit. | A09.24, A09.25, A09.30, A30.17 | Hinweis „keine Rechtsberatung“ |
| BE-10 | **Keine WCAG-Konformitätsbehauptung** ohne vollständige Prüfung (automatisierte Tests decken nur einen Teil ab). | A29.02, A29.30 | Barrierefreiheitserklärung als Vorlage, nur mit Prüfnachweis |
| BE-11 | **Keine Datei-Uploads** in öffentlichen Formularen in Version 1.0 (bestätigt). | E10.09, A33.08 | Bewusste Begrenzung (ADR-006) |
| BE-12 | **AVIF** hängt von der Serverumgebung (Imagick/GD) ab. | A14.24 | Hinweis im Admin; WebP als Fallback |
| BE-13 | **Borlabs Cookie** (kostenpflichtig) wird nicht in der CI getestet, nur „grundsätzlich möglich“. | A42.07 | Dokumentiert in ADR-015 |
| BE-14 | **Kompatibilität** wird nur für die in ADR-015 als „getestet“ aufgeführten Plugins zugesichert. | A42 | Liste in Doku und readme.txt |

## 10. Änderungsprotokoll

| Datum | Änderung | Begründung | Zustimmung Auftraggeber |
|---|---|---|---|
| 27.11.2026 | Erstanlage des Backlogs: alle Anforderungen aus Projektauftrag (A01–A47), Ergänzungen (E01–E12) und Qualitätspunkten (Q1–Q6) mit initialem Status und Teststatus „geplant“ | Ergänzung 12 und Freigabe 2, Schritt 2; Plan §27.1 | – (Erstanlage, keine Umfangsänderung) |
| 27.11.2026 | Statusaktualisierung nach Abschluss Phase 1b: reine Phase-1b-Einträge auf „umgesetzt“ (Abnahme durch den Auftraggeber steht aus); Komponentenzuordnung bei A03.35, A10.33, A14.13, A14.26–A14.29, A15.22, A26.04, A29.19, A31.11 auf Core-Blöcke (Lightbox seit 7.0, Tabs seit 7.1, Breadcrumbs seit 7.0) umgestellt; OE-01, OE-03, OE-07, OE-09 mit Ergebnis versehen; „3 Viewports“ → „4 Breiten“ (Q6) | Ergebnisse Phase 1b (`docs/projekt/core-funktionen.md`, `docs/designs/tradition.md`) | – (keine Umfangsänderung: alle Anforderungen bleiben, nur die Umsetzung erfolgt mit Core-Mitteln) |
| 28.11.2026 | Entscheidungen zu Phase 1b: Minimum WordPress 7.1 (ADR-002, OE-09 geschlossen); Design 4 A3 Standard `#B9520A` mit Originalfarbe als Option; Nutzerszenario T-USER-22 „Galerie erstellen“ ergänzt (A46.22, OE-05 geschlossen) | Phasenbericht 1b, Abschnitt 7 | **Zustimmung Auftraggeber 28.11.2026** |
| 28.11.2026 | Statusaktualisierung nach Phase 2: Phase-2-Anteile umgesetzt; Teststatus „automatisiert – bestanden“ nur dort, wo Tests tatsächlich gelaufen sind (lokal; CI-Ergebnis im Phasenbericht 2) | Phasenbericht 2 | – (keine Umfangsänderung) |
