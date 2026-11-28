# ADR-033: Ganze Seiten als zusammengesetzte Vorlagen, Beitragsdarstellung über Klassen, statische Vorschaubilder

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 12, 28.11.2026; vorgeschlagen in Teilphase 5b) |
| Datum | 28.11.2026 |
| Betrifft | Theme `tools/patterns/gen_pages.py`, `inc/Editor/PatternLibrary.php`, `inc/Design/Blog.php`, `inc/Design/MobileNav.php`, `inc/Design/FooterElements.php`, `templates/*`, `assets/previews/`; Plugin-Block `wir-mittendrin/downloads` |
| Bezug | ADR-001, ADR-013, ADR-019, ADR-025, ADR-029, ADR-031; A09, A19, A26, A15.10, A15.23–32, A16.09–23, A34.20/21, E03.02 |

## Kontext

- Phase 5 verlangt rund 20 ganze Seiten und mehrere Startseiten-Aufbauten (A09), wählbare Beitragsdarstellungen (A19.15–17), eine Downloadliste mit Angaben aus der Mediathek (A26) und Vorschaubilder in der Bibliothek (A09.02).
- Ganze Seiten als eigenständige Kopien der Abschnitte würden doppelte Pflege bedeuten; Änderungen an einem Abschnitt kämen in den Seiten nicht an.
- Eine Live-Vorschau jeder Vorlage (`BlockPreview`) ist bei über 100 Vorlagen langsam; die Bibliothek braucht trotzdem eine schnelle Übersicht.

## Entscheidung

1. **Ganze Seiten bestehen aus Verweisen** (`<!-- wp:pattern {"slug":…} /-->`) auf Abschnitte. `PatternLibrary::content()` löst sie beim Anlegen einer Seite auf; gespeichert wird immer der vollständige Blockinhalt (keine Abhängigkeit vom Theme zur Laufzeit).
   - Seitenvorlagen beginnen ohne eigene H1, weil das Template „Seite“ den Titel als H1 zeigt. Vorlagen mit eigener H1 (Landingpage) bringen das Template „Seite ohne Titel“ mit (Zuordnung in `inc/Editor/pattern-templates.php`, generiert).
   - Die Sperre „braucht das Begleitplugin“ prüft den aufgelösten Inhalt (ADR-031 Nr. 4).
   - Rechtstexte sind gekennzeichnete Platzhalter (`wm-placeholder`, Hinweis „keine Rechtsberatung“); die Prüfung vor dem Veröffentlichen meldet nicht ersetzte Platzhalter und Beispieleinträge in Downloadlisten.
2. **Beitragsübersicht: eine Schleife, drei Darstellungen.** Alle Archiv-Templates nutzen dieselbe Vorlage `hidden-post-loop`. Karten, Liste und Magazin unterscheiden sich nur über eine Klasse am `<body>` und CSS; Inhalte und Markup bleiben gleich, ein neuer Beitrag braucht keine Gestaltung (A19.19). Ähnliche und neueste Beiträge sind Query-Loops mit festen Abfrage-IDs (91, 92), deren Abfrage der Server einschränkt (eine Abfrage je Abschnitt, ohne Seitenzählung).
3. **Downloads** sind ein Plugin-Block nach ADR-031: gespeichert wird eine Linkliste; Format, Größe, Datum und Beschreibung ergänzt der Server beim Ausgeben aus der Mediathek, jede Angabe einzeln abschaltbar.
4. **Mobile Navigation** baut auf dem Overlay des Core-Navigationsblocks auf (Fokusfalle, Escape, Rückkehr des Fokus). Das Theme ergänzt nur Gestaltung (vollflächig oder seitlich), aufklappbare Untermenüs über ein kleines Skript (ohne JavaScript bleiben alle Einträge sichtbar).
5. **Fußbereich-Elemente** werden über Klassen ausgeblendet (`vw-bound-<schlüssel>` an jedem Wert aus den Vereinsdaten); zusätzliche Elemente erscheinen als Zeile über der Copyright-Zeile. Die sieben Varianten bleiben unverändert.
6. **Statische Vorschaubilder**: je Vorlage ein WebP (480 px, Design „Gemeinschaft“), erzeugt mit `tools/patterns/previews.mjs` in der lokalen Umgebung und im Theme mitgeliefert. Ein Manifest hält die Prüfsumme der Quelldateien fest (inklusive verwiesener Abschnitte); die CI prüft Vollständigkeit, Aktualität und das Budget von 2 MB. Die große Vorschau bleibt live im aktiven Design.
7. **Layoutschutz für Redakteure**: Im Einsteigermodus können nur Personen mit Gestaltungsrechten den Schutz abschalten; für Redakteure gilt er immer, entsperrt wird über den Expertenmodus (A34.20/21). Eigenes CSS (`edit_css`) gibt es nur im Expertenmodus (A06.19).

## Folgen

- Plus: Abschnitte werden einmal gepflegt; Seiten und Startseiten übernehmen Änderungen beim nächsten Anlegen.
- Plus: Beitragsdarstellung ist ohne Templatewechsel umschaltbar und gilt für alle Archive.
- Plus: Die Bibliothek zeigt sofort Bilder, ohne über 100 Vorschauen im Editor zu rendern.
- Minus: Vorschaubilder müssen nach Änderungen an Vorlagen neu erzeugt werden (die CI erzwingt es).
- Minus: Die Vorschaubilder zeigen immer das Design „Gemeinschaft“; das aktive Design zeigt erst die große Vorschau.
- Minus: Ausgeblendete Fußbereich-Elemente bleiben im HTML (nur per CSS verborgen, auch für Screenreader).

## Offene Punkte und Validierung

- Test-IDs: T-VIS-PAGE-TEMPLATES, T-VIS-STARTPAGES, T-VIS-ARCHIVES, T-E2E-POSTS, T-E2E-NAV-MOBILE, T-E2E-LOCKING; PHPUnit `PageTemplatesTest`, `BlogTest`, `DownloadsTest`, `FooterNavTest`.
- Nutzertests zu Seitenvorlagen und mobiler Navigation stehen aus (nicht durch die Entwicklung durchführbar).

## Verweise

- Plan Teilphase 5b, `docs/entwicklungsplan.md` §12, §22; ADR-029 (Vorlagenbibliothek), ADR-031 (Plugin-Blöcke).
