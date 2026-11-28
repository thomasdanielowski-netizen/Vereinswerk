# Phasenbericht Phase 5b – Ganze Seiten und Abschluss von Phase 5

| Feld | Wert |
|---|---|
| Phase | 5b – zweiter Teil des Seitenbaukastens und Abschluss von Phase 5 (Plan §12, §22, §9.1–9.3, §15, §16; Plan „Teilphase 5b“ mit Freigabe 11) |
| Zeitraum | 28.11.2026 |
| Branch | `claude/phase-5b-seiten` (von `claude/phase-5a-bausteine`) |
| Stand | Version **0.6.0**; CI siehe Abschnitt 4 |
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

<!-- Bildschirmfotos folgen -->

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

<!-- Abschnitte 3–9 folgen nach den CI-Läufen -->
